# Inquiry メール配送

## 現在の挙動

`submit.php` は `OP\EMail` を通じて問い合わせメールを送信します。
`OP\EMail` は標準では PHP の `mail()` 関数を使用します。

production で使用するメールアドレスは次の通りです。

```text
Envelope/Header From: no-reply@onepiece-framework.com
To:                   info@onepiece-framework.com
Reply-To:             問い合わせフォームで検証済みの入力アドレス
```

問い合わせ入力者の名前は `Reply-To` の表示名に使用します。

入力者のメールアドレスを envelope sender に使用してはいけません。site が管理する
送信元を使用することで、設定済み mail relay との domain 整合性を保ちつつ、
受信担当者は入力者へ返信できます。

## 解決済みの配送問題

[DOC-ISSUE] 以前の module は `EMail::GetLocalAddress()` で送信元を生成していました。

対象環境では、次のようなローカル専用アドレスが生成されました。

```text
<local-user>@<local-host>
```

HTTPD から Postfix へのメール投入問題を修正した後、Postfix は Google Workspace
SMTP Relay への接続には成功しましたが、Google はこの送信元を拒否しました。

```text
550 5.7.1 Invalid credentials for relay
```

Google の応答では、envelope-from domain が Workspace SMTP Relay service に
登録された domain と一致していないことが示されました。これは Google に関連する
配送問題ですが、最初の HTTP timeout の原因ではありません。

timeout はローカル Postfix queue への投入前に発生していました。Google の拒否は、
最初の問題を修正した後で初めて確認できました。

## 解決方法

`submit.php` は現在、application の mail domain が所有する送信元を使用します。

```php
$from = 'no-reply@onepiece-framework.com';
$to   = 'info@onepiece-framework.com';

$email->From($from);
$email->ReplyTo($mail, $name);
$email->To($to);
```

この変更後、設定済み Google Workspace SMTP Relay は次の応答でメールを受理しました。

```text
250 2.0.0 OK
```

## 確認方法

問い合わせフォームの確認画面と最終送信画面を通して送信します。

次の項目をすべて確認します。

- 最終 request が短時間で完了し、完了画面が表示される
- Postfix log に期待する envelope sender と queue ID が記録される
- relay 接続が検証済み TLS を使用している
- 最終配送結果が `status=sent` になる
- `postqueue -p` に停止したメールが残らない
- 受信メールへ返信すると、検証済みの入力者アドレスが宛先になる

## 関連するサーバー設定

PHP の `mail()` 呼び出し自体が終了せず、Postfix queue ID も作成されない場合は、
最初に HTTPD/Postfix のメール投入経路を調査します。

server-level の権限問題は次の文書に記録しています。

```text
asset/docs/httpd/httpd-postfix-sendmail-permissions.md
```
