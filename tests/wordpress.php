<?php
require_once ABSPATH . WPINC . '/PHPMailer/PHPMailer.php';
$mail = new PHPMailer\PHPMailer\PHPMailer();
$mail->From = 'wordpress@example.test';
$mail->Sender = '';
do_action_ref_array('phpmailer_init', [&$mail]);
if ($mail->Sender !== $mail->From) throw new RuntimeException('No envelope sender was supplied');
$mail->Sender = 'bounces@example.test';
do_action_ref_array('phpmailer_init', [&$mail]);
if ($mail->Sender !== 'bounces@example.test') throw new RuntimeException('Existing envelope sender was overwritten');
$mail->Sender = 'invalid';
do_action_ref_array('phpmailer_init', [&$mail]);
if ($mail->Sender !== $mail->From) throw new RuntimeException('Invalid envelope sender was preserved');
