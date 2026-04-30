<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<?php
session_start();
require_once 'database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $subscription_id = $_POST['subscription_id'];

    // Check if this user already requested this subscription
    $check = $db->prepare("SELECT * FROM requests WHERE subscription_id = ? AND user_id = ?");
    $check->execute([$subscription_id, $user_id]);

    if ($check->rowCount() > 0) {
        header("Location: browse.php?request=exists");
        exit();
    }

    $stmt = $db->prepare("INSERT INTO requests (subscription_id, user_id) VALUES (?, ?)");
    $stmt->execute([$subscription_id, $user_id]);

    header("Location: browse.php?request=sent");
    exit();
}
?>