<?php
/**	op-module-inquiry:/inquiry.form.php
 *
 * @created    2024-04-28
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

//	Form
$form = [];
$form['name']  = 'inquiry';
$form['class'] = '';
//	Input - nickname
$form['input'][] = [
	'label'  => 'Your name',
	'type'   => 'text',
	'name'   => 'name',
	'rule'   => 'required',
	'errors' => [
		'required' => '$label is $rule.',
	],
];
//	Input - mailaddr
$form['input'][] = [
	'label' => 'Your EMail address',
	'type'  => 'email',
	'name'  => 'mail',
	'rule'  => 'required, email',
	'errors' => [
		'required' => '$label is $rule.',
		'email'    => '$label is not correct. ($value)',
	],
];
//	Input - message
$form['input'][] = [
	'label' => 'Message',
	'type'  => 'textarea',
	'name'  => 'text',
	'rule'  => 'required',
	'errors' => [
		'required' => '$label is $rule.',
	],
];
//	Input - Submit
$form['input'][] = [
	'label' => 'Confirm',
	'type'  => 'button',
	'name'  => 'send',
	'value' => 'confirm',
];
//	...
return $form;
