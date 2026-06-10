<?php
/**	op-module-inquiry:/index.php
 *
 * @created    2024-04-28
 * @version    1.0
 * @package    op-module-inquiry
 * @copyright  Tomoaki Nagahara
 */

/**	Declare strict type
 *
 */
declare(strict_types=1);

/**	Namespace
 *
 */
namespace OP;

//	...
if(!file_exists( OP()->Path('asset:/config/inquiry.php') ) ){
	OP()->Template('index.phtml');
	return;
}

//	...
D( OP()->Env()->isAdmin() );

//	...
OP()->Unit()->WebPack('inquiry.css');

//	...
OP()->Unit()->Form()->Config('inquiry.form.php');

//	...
$send = OP()->Unit()->Form()->GetValue('send');
if(!OP()->Unit()->Form()->isValidate() ){
	$send = '';
}

//	...
switch( $send ){
	//	...
	case 'submit':
		OP()->Template('submit.php');
		break;

	//	...
	case 'confirm':
		OP()->Template('confirm.phtml');
		break;

	default:
		OP()->Template('form.phtml');
}
