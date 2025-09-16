<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once 'PHPMailer/src/Exception.php';
require_once 'PHPMailer/src/PHPMailer.php';
require_once 'PHPMailer/src/SMTP.php';



if ($db_success) {   // Only send email if DB insert was successful
    if (isset($_POST['name'], $_POST['email'], $_POST['subject'], $_POST['message'])) {
        $name    = $_POST['name'];
        $email   = $_POST['email'];
        $subject = $_POST['subject'];
        $message = $_POST['message'];

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'ashishpundir.mca23038@imsnoida.com';
            $mail->Password   = 'neoamuevbovhhzpe'; // Gmail App Password
            $mail->SMTPSecure = "tls";
            $mail->Port       = 587;

            $mail->setFrom('ashishpundir.mca23038@imsnoida.com', 'Website Contact');
            $mail->addAddress('ashishpundir.conceptualise@gmail.com');

            if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == UPLOAD_ERR_OK) {
                $fileTmp  = $_FILES['attachment']['tmp_name'];
                $fileName = $_FILES['attachment']['name'];
                $fileSize = $_FILES['attachment']['size'];
                $fileType = mime_content_type($fileTmp);

                // Check size (2MB = 2 * 1024 * 1024 bytes)
                if ($fileSize > 2 * 1024 * 1024) {
                    $mail_success = false;
                    $mail_error = "File size must not exceed 2 MB.";
                }
                // Check type (only PDF)
                elseif ($fileType !== 'application/pdf') {
                    $mail_success = false;
                    $mail_error = "Only PDF files are allowed.";
                } else {
                    // Safe to attach
                    $mail->addAttachment($fileTmp, $fileName);
                }
            }

            if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == UPLOAD_ERR_OK) {
                $fileTmp  = $_FILES['attachment']['tmp_name'];
                $fileName = $_FILES['attachment']['name'];
                $fileSize = $_FILES['attachment']['size'];
                $fileType = mime_content_type($fileTmp);

                if ($fileSize > 2 * 1024 * 1024) {
                    throw new Exception("File size must not exceed 2 MB.");
                } elseif ($fileType !== 'application/pdf') {
                    throw new Exception("Only PDF files are allowed.");
                } else {
                    $mail->addAttachment($fileTmp, $fileName);
                }
            }

            $mail->isHTML(true);
            $mail->Subject = "New Contact Form Submission from $name (" . date("Y-m-d H:i:s") . ")";
            $mail->Body    = "Name: $name <br>Email: $email <br>Subject: $subject <br>Message: $message";
            $mail->MessageID = "<" . md5(uniqid(time())) . "@gmail.com>";

            $mail->send();
            $mail_success = true;
        } catch (Exception $e) {
            $mail_success = false;
            $mail_error = "Mail Error: {$mail->ErrorInfo}";
        }
    }
}
