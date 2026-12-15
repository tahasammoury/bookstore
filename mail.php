<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if (isset($_POST['name'], $_POST['email'], $_POST['subject'], $_POST['message'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $mail = new PHPMailer(true);

    try {
        //Server settings
        $mail->isSMTP();                                            // Send using SMTP
        $mail->Host       = 'smtp.gmail.com';                       // Set the SMTP server to send through
        $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
        $mail->Username   = getenv('SMTP_USER') ?: 'your-email@gmail.com';  // SMTP username
        $mail->Password   = getenv('SMTP_PASS') ?: 'your-gmail-app-password'; // SMTP app password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
        $mail->Port       = 587;                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

        //Recipients
        $fromEmail = getenv('SMTP_USER') ?: 'your-email@gmail.com';
        $mail->setFrom($fromEmail, 'Bookstore Contact Form');
        $mail->addAddress($fromEmail, 'Admin');     // Add a recipient
        $mail->addReplyTo($email, $name); // User's email goes here so you can reply to them

        // Content
        $mail->isHTML(true);                                  // Set email format to HTML
        $mail->Subject = $subject;
        $mail->Body    = "Name: $name <br> Email: $email <br> Message: $message";

        $mail->send();
        echo "<script>alert('Message has been sent');window.location.href='contact.php';</script>";
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
} else {
    header("location: contact.php");
}
?>
