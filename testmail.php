<?php
// Email details
$to      = 'jeniferdavid.zerosoft@hotmail.com';  // Recipient's email address
$subject = 'Test Email';  // Email subject
$message = 'This is a test email from PHP!';  // Email body content
$headers = 'From: noreply@sghometuitions.com' . "\r\n" .
           'Reply-To: noreply@sghometuitions.com' . "\r\n" .
           'X-Mailer: PHP/' . phpversion();

// Send the email
if(mail($to, $subject, $message, $headers)) {
    echo 'Email sent successfully!';
} else {
    echo 'Failed to send email.';
}
?>
