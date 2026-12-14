<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

if (isset($_POST["send"])) {

    // Get form data
    $name = trim($_POST["name"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $message = trim($_POST["message"] ?? '');

    // Check if fields are empty
    if (empty($name) || empty($email) || empty($message)) {
        echo "<script>
                alert('Please fill in all fields.');
                window.history.back();
              </script>";
        exit;
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>
                alert('Please enter a valid email address.');
                window.history.back();
              </script>";
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        // SMTP Settings
        $mail->isSMTP();
        $mail->Host = "smtp.gmail.com";
        $mail->SMTPAuth = true;

        // DEMO SETTINGS - replace with your own SMTP account before use
        // Your Gmail Address
        $mail->Username = "your-email@example.com";

        // Gmail App Password (create one at https://myaccount.google.com/apppasswords)
        $mail->Password = "your-app-password";

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = 465;

        // Sender
        $mail->setFrom("your-email@example.com", "Website Contact Form");

        // Receiver
        $mail->addAddress("your-email@example.com");

        // Reply to visitor
        $mail->addReplyTo($email, $name);

        // Email Content
        $mail->isHTML(true);
        $mail->Subject = "New Contact Form Message";

        $mail->Body = "
        <h2>New Contact Form Submission</h2>
        <table border='1' cellpadding='10' cellspacing='0' width='100%'>
            <tr>
                <th align='left'>Name</th>
                <td>" . htmlspecialchars($name) . "</td>
            </tr>
            <tr>
                <th align='left'>Email</th>
                <td>" . htmlspecialchars($email) . "</td>
            </tr>
            <tr>
                <th align='left'>Message</th>
                <td>" . nl2br(htmlspecialchars($message)) . "</td>
            </tr>
        </table>
        ";

        $mail->AltBody = "Name: $name\nEmail: $email\n\nMessage:\n$message";

        $mail->send();

        echo "<script>
                alert('Message sent successfully!');
                window.location.href='index.php';
              </script>";

    } catch (Exception $e) {
        $error_msg = addslashes($mail->ErrorInfo ?: $e->getMessage());
        echo "<script>
                alert('Message could not be sent. Error: {$error_msg}');
                window.history.back();
              </script>";
    } catch (\Throwable $e) {
        $error_msg = addslashes($e->getMessage());
        echo "<script>
                alert('System error sending message: {$error_msg}');
                window.history.back();
              </script>";
    }
} else {
    // If accessed directly without POST, redirect back to contactus.php
    header("Location: contactus.php");
    exit;
}
?>