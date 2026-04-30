<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = htmlspecialchars($_POST['name']);
    $email   = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    $to = "chris@subsshare.com";
    $headers = "From: $name <$email>\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    $emailBody = "New message from SubShare contact form:\n\n";
    $emailBody .= "Name: $name\n";
    $emailBody .= "Email: $email\n";
    $emailBody .= "Subject: $subject\n";
    $emailBody .= "Message:\n$message\n";

    if (mail($to, "Contact Form: $subject", $emailBody, $headers)) {
        echo "<h2>Thanks for reaching out, $name!</h2>";
        echo "<p>Your message has been sent to <strong>chris@subsshare.com</strong>.</p>";
        echo "<a href='contact.php'>Back to Contact Page</a>";
    } else {
        echo "<h3>Something went wrong. Please try again later.</h3>";
    }
} else {
    header("Location: contact.php");
    exit();
}
