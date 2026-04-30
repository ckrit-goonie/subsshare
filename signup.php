<?php
require_once 'database.php';
include 'header.php';
include 'nav.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    if (empty($name) || empty($email) || empty($password) || empty($confirmPassword)) {
        $message = "<p style='color:red; font-weight:bold;'>All fields are required.</p>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "<p style='color:red; font-weight:bold;'>Please enter a valid email address.</p>";
    } elseif ($password !== $confirmPassword) {
        $message = "<p style='color:red; font-weight:bold;'>Passwords do not match.</p>";
    } else {
        $check = $db->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->rowCount() > 0) {
            $message = "<p style='color:red; font-weight:bold;'>That email is already registered.</p>";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $db->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $hashedPassword]);

            $message = "<p style='color:green; font-weight:bold;'>Account created successfully! You can log in next.</p>";
        }
    }
}
?>

<section class="signup-page">
    <h1>Create an Account</h1>

    <?php if (!empty($message)): ?>
        <?= $message ?>
    <?php endif; ?>

    <form action="signup.php" method="POST" class="signup-form">
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" name="name" id="name" required>
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" name="email" id="email" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
        </div>

        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <input type="password" name="confirm_password" id="confirm_password" required>
        </div>

        <button type="submit" class="cta-button">Sign Up</button>
    </form>
</section>

<?php include 'footer.php'; ?>

<style>
.signup-page {
    max-width: 700px;
    margin: 0 auto;
    padding: 2rem;
    font-family: Arial, sans-serif;
}

.signup-page h1 {
    margin-bottom: 1.5rem;
}

.signup-form {
    border: 2px solid #000;
    padding: 2rem;
    background: #fff;
}

.form-group {
    margin-bottom: 1.25rem;
}

.form-group label {
    display: block;
    font-weight: bold;
    margin-bottom: 0.5rem;
}

.form-group input {
    width: 100%;
    padding: 0.75rem;
    border: 2px solid #000;
    font-size: 1rem;
    box-sizing: border-box;
}

.cta-button {
    background: #000;
    color: #fff;
    border: 2px solid #000;
    padding: 0.75rem 1.5rem;
    font-weight: bold;
    text-transform: uppercase;
    cursor: pointer;
}

.cta-button:hover {
    background: #333;
}
</style>