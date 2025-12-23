<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $phone = htmlspecialchars($_POST["phone"]);
    $position = htmlspecialchars($_POST["position"]);
    $city = htmlspecialchars($_POST["city"]);

    $fileTmpPath = $_FILES['cv']['tmp_name'];
    $fileName = $_FILES['cv']['name'];
    $fileSize = $_FILES['cv']['size'];
    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    $allowedExtensions = ['pdf', 'doc', 'docx'];
    $maxFileSize = 2 * 1024 * 1024;

    if ($fileSize > $maxFileSize) {
        die("❌ File is too large. Max 2 MB allowed.");
    }

    if (!in_array($fileExtension, $allowedExtensions)) {
        die("❌ Invalid file type.");
    }

    // Save uploaded file
    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $newFilePath = $uploadDir . time() . '_' . basename($fileName);
    move_uploaded_file($fileTmpPath, $newFilePath);

    // Create Mailer object
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'arsheencoder78618888@gmail.com'; // HR Gmail
        $mail->Password = 'lgwhwoxvcmyltnhg'; // Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true,
            ],
        ];

        // ➤ 1. Send email to HR with CV attached
        $mail->setFrom('arsheencoder78618888@gmail.com', 'Nutech Careers');
        $mail->addReplyTo('info@nutechcontracts.com', 'Nutech Contracts');
        $mail->addAddress('arsheencoder78618888@gmail.com', 'HR Team');
        $mail->addAddress('info@nutechcontracts.com', 'Nutech HR');

        $mail->isHTML(true);
        $mail->Subject = 'New Job Applications Received - Review Required';
        $mail->Body = "
            <p>Dear HR Team,</p>
            <p>We have received a new application for the <strong>$position</strong> position through the Nutech career page. The candidate's details are as follows:</p>
            <table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; font-family: Arial, sans-serif;'>
                <tr><th align='left'>Name</th><td>$name</td></tr>
                <tr><th align='left'>Mobile</th><td>$phone</td></tr>
                <tr><th align='left'>Email</th><td>$email</td></tr>
                <tr><th align='left'>Position Applied For</th><td>$position</td></tr>
                <tr><th align='left'>Location Applied For</th><td>$city</td></tr>
            </table>
            <p>CV is attached with this email.</p>
            <p>Regards,<br>Nutech Careers</p>
        ";
        $mail->addAttachment($newFilePath, $fileName);
        $mail->send();

        // ➤ 2. Send thank-you message to the applicant (no attachment)
        $mail->clearAddresses();
        $mail->clearAttachments();

        $mail->addAddress($email, $name);
        $mail->Subject = 'Acknowledgement of Your Job Application';
        $mail->Body = "
            <p>Dear $name,</p>
            <p>Thank you for applying for the <strong>$position</strong> position at Nutech Contracts Private Limited. We appreciate the time and effort you took to submit your application.</p>
            <p>We have received your resume and credentials, and our hiring team is currently reviewing all applications. If your qualifications align with our requirements, we will contact you shortly to discuss the next steps in the hiring process.</p>
            <p>Please note that due to the volume of applications we receive, the review process may take some time. We appreciate your patience and will be sure to update you on the status of your application.</p>
            <p>Should you have any questions in the meantime, feel free to reach out to us at <a href='mailto:info@nutechcontracts.com'>info@nutechcontracts.com</a> or call +91-98100 45028.</p>
            <p>Thank you again for your interest in joining our team.</p>
            <p>
                Best regards,<br>
                HR Team<br>
                Nutech Contracts Private Limited<br>
                <a href='https://nutechcontracts.com/'>https://nutechcontracts.com/</a>
            </p>
        ";
        $mail->send();
         header("Location: thank-you.html");
    exit();
        // echo "✅ Application submitted successfully!";
    } catch (Exception $e) {
        echo "❌ Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>
