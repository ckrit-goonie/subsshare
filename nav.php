<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="main-nav">
    <a href="index.php">Home</a>
    <a href="share.php">Share</a>
    <a href="for-creators.php">For Creators</a>
    <a href="dashboard.php">Dashboard</a>
    <a href="contact.php">Contact</a>
    <a href="terms.php">Terms</a>
    <a href="privacy.php">Privacy</a>

    <?php if (isset($_SESSION['user_id'])): ?>
        <span class="nav-user">Hi, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="signup.php">Sign Up</a>
        <a href="login.php">Login</a>
    <?php endif; ?>
</nav>
