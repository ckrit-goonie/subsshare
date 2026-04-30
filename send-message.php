<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = htmlspecialchars($_POST['name']);
    $email   = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    // You can later add emailing or store to a database
    echo "<h2>Thanks, $name! Your message has been received.</h2>";
    echo "<p>We'll get back to you at <strong>$email</strong> as soon as possible.</p>";
} else {
    header("Location: contact.php");
    exit();
}
?>
