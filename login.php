<?php
require_once 'database.php';
session_start();

include 'header.php';
include 'nav.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        header("Location: index.php");
        exit();
    } else {
        $message = "<p style='color:red; font-weight:bold;'>Invalid email or password.</p>";
    }
}
?>

<section class="login-page">
    <h1>Login</h1>

    <?php if (!empty($message)): ?>
        <?= $message ?>
    <?php endif; ?>

    <form method="POST" class="login-form">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" class="cta-button">Login</button>
    </form>
</section>

<?php include 'footer.php'; ?>