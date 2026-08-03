<?php

//echo $_SERVER['DOCUMENT_ROOT']

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// 設置した場所のパスを指定する
require($_SERVER['DOCUMENT_ROOT'] . '/lib/PHPMailer/src/PHPMailer.php');
require($_SERVER['DOCUMENT_ROOT'] . '/lib/PHPMailer/src/Exception.php');
require($_SERVER['DOCUMENT_ROOT'] . '/lib/PHPMailer/src/SMTP.php');

// 続きの処理
// 文字エンコードを指定
mb_language('uni');
mb_internal_encoding('UTF-8');

// インスタンスを生成（true指定で例外を有効化）
// Instantiation and passing `true` enables exceptions
$mail = new PHPMailer;

try {
    //Server settings
    echo '<pre class="log">';
    echo 'SMTPでメール配信' . PHP_EOL;

    $mail->SMTPDebug = 2;                                       // Enable verbose debug output
    $mail->isSMTP();                                            // Set mailer to use SMTP
    $mail->Host       = 'maildev';  // Specify main and backup SMTP servers
    // $mail->SMTPAuth   = false;                                   // Enable SMTP authentication
    // $mail->Username   = 'user@example.com';                     // SMTP username
    // $mail->Password   = 'secret';                               // SMTP password
    $mail->SMTPSecure = false;                                  // Enable TLS encryption, `ssl` also accepted
    $mail->SMTPAutoTLS = false;
    $mail->Port       = 25;                                    // TCP port to connect to

    //Recipients
    $mail->setFrom('from@example.com');
    $mail->addAddress('smtp@example.net');     // Add a recipient

    // Attachments
    // $mail->addAttachment('/var/www/html/index.php');         // Add attachments
    $mail->addAttachment('/var/www/html/img.jpg', 'img.jpg');    // Optional name

    // // Content
    // $mail->isHTML(true);                                  // Set email format to HTML
    // $mail->Subject = 'Here is the subject';
    // $mail->Body    = 'This is the HTML message body <b>in bold!</b>';
    // $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

    $mail->Subject = mb_encode_mimeheader('日本語サブジェクト(SMTP)');
    $mail->Encoding = '7bit';
    $mail->CharSet = 'ISO-2022-JP';

    $mailBody = <<< EOL
日本語のメールのテストです。

改行も問題ないと思います。

SMTPで配信しています。
EOL;

    $mail->Body = mb_convert_encoding($mailBody, "JIS", "UTF-8");

    $mail->send();
    echo 'Message has been sent';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
echo '</pre>';
