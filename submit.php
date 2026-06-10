<?php
/**	op-module-inquiry:/submit.php
 *
 * @created    2024-05-01
 * @version    1.0
 * @package    op-module-inquiry
 * @copyright  Tomoaki Nagahara
 */

/**	Declare strict
 *
 */
declare(strict_types=1);

/**	namespace
 *
 */
namespace OP;

//	...
$values = OP()->Unit()->Form()->Values();

//	...
$name = $values['name'];
$mail = $values['mail'];
$text = $values['text'];

//	...
$Content  = "name: {$name}\n";
$Content .= "mail: {$mail}\n";
$Content .= "text: {$text}\n";

//	...
$from = EMail::GetLocalAddress();
$to   = OP()->Env()->isLocalhost() ? $from: 'info@onepiece-framework.com';

//	...
$email = new EMail();
$email->From($from);
$email->To($to);
$email->Subject('Domain Auction');
$email->Content($Content, 'text/plain');
$email->Send();

//	...
OP()->Template('thanks.phtml');

//	...
OP()->Unit()->Form()->Clear();
