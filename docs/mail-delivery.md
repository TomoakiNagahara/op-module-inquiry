# Inquiry Mail Delivery

## Current Behavior

`submit.php` sends an inquiry through `OP\EMail`, which uses PHP's `mail()`
function by default.

The production message addresses are:

```text
Envelope/Header From: no-reply@onepiece-framework.com
To:                   info@onepiece-framework.com
Reply-To:             the validated address entered in the inquiry form
```

The visitor's name is included in the `Reply-To` display name.

The visitor-provided address must not be used as the envelope sender. Keeping a
site-controlled sender preserves alignment with the configured mail relay while
still allowing an operator to reply to the visitor.

## Resolved Delivery Problem

[DOC-ISSUE] The module previously generated its sender with
`EMail::GetLocalAddress()`.

In the affected deployment this produced a local-only address similar to:

```text
<local-user>@<local-host>
```

After the HTTPD-to-Postfix submission problem was fixed, Postfix successfully
connected to Google Workspace SMTP Relay, but Google rejected this sender:

```text
550 5.7.1 Invalid credentials for relay
```

Google reported that the envelope-from domain did not match the domain
registered for the Workspace SMTP Relay service. This was a Google-related
delivery problem, but it was not the cause of the original HTTP timeout.

The timeout occurred before local Postfix queue submission. The Google rejection
became visible only after that first problem was fixed.

## Resolution

`submit.php` now uses a sender owned by the application's mail domain:

```php
$from = 'no-reply@onepiece-framework.com';
$to   = 'info@onepiece-framework.com';

$email->From($from);
$email->ReplyTo($mail, $name);
$email->To($to);
```

The configured Google Workspace SMTP Relay then accepted the message with:

```text
250 2.0.0 OK
```

## Verification

Submit the inquiry form through both the confirmation and final submission
steps.

Verify all of the following:

- The final request returns promptly with the finished page.
- Postfix logs a queue ID with the expected envelope sender.
- The relay connection uses verified TLS.
- The final delivery status is `status=sent`.
- `postqueue -p` does not show a stuck message.
- Replying to the received inquiry targets the visitor's validated address.

## Related Server Configuration

If PHP's `mail()` call itself does not return and no Postfix queue ID is created,
inspect the HTTPD/Postfix submission path first.

The server-level permission issue is documented in:

```text
asset/docs/httpd/httpd-postfix-sendmail-permissions.md
```
