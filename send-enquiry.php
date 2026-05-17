<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'src/Exception.php';
require 'src/PHPMailer.php';
require 'src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST['name']);
    $phone = htmlspecialchars($_POST['phone']);
    $email = htmlspecialchars($_POST['email']);
    $service = htmlspecialchars($_POST['service']);
    $message = htmlspecialchars($_POST['message']);

    //SERVICE BASED EMAIL
    if ($service == "photography") {
        $toEmail = "22bca005@mscartsandscience-edu.in";
    } else if ($service == "makeup") {
        $toEmail = "claudegrok677@gmail.com";
    } else {
        $toEmail = "claudechat869@gmail.com";
    }

    $mail = new PHPMailer(true);

    try {

        // SMTP SETTINGS
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'aravindhana642@gmail.com';
        $mail->Password   = 'mlnezjzwnkwbqptr';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // FROM
        $mail->setFrom('aravindhana642@gmail.com', 'Whitenblack Studio');

        // TO
        $mail->addAddress($toEmail);

        // REPLY TO USER
        $mail->addReplyTo($email, $name);

        // EMAIL CONTENT
        $mail->isHTML(true);

        $mail->Subject = "New Enquiry - " . ucfirst($service);

        $mail->Body = "
            <h2>New Enquiry Received</h2>

            <p><strong>Name:</strong> {$name}</p>

            <p><strong>Phone:</strong> {$phone}</p>

            <p><strong>Email:</strong> {$email}</p>

            <p><strong>Service:</strong> {$service}</p>

            <p><strong>Message:</strong><br>{$message}</p>
        ";

        $mail->send();

        echo "
        <script>
            alert('Enquiry sent successfully!');
            window.location.href='index.html';
        </script>
        ";

    } catch (Exception $e) {

        echo "
        <script>
            alert('Message could not be sent.');
            window.history.back();
        </script>
        ";
    }
}

?>