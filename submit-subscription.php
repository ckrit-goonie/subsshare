<?php
session_start();
require_once 'database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name           = trim($_POST['subscriptionName']);
    $type           = trim($_POST['subscriptionType']);
    $totalSeats     = (int) $_POST['totalSeats'];
    $availableSeats = (int) $_POST['availableSeats'];
    $pricePerSeat   = (float) $_POST['pricePerSeat'];
    $freq           = trim($_POST['sharingFrequency']);
    $location       = trim($_POST['location']);
    $details        = trim($_POST['subscriptionDetails']);

    if ($totalSeats < 1) {
        die("Total seats must be at least 1.");
    }

    if ($availableSeats < 1) {
        die("Available seats must be at least 1.");
    }

    if ($availableSeats > $totalSeats) {
        die("Available seats cannot be greater than total seats.");
    }

    if ($pricePerSeat <= 0) {
        die("Price per seat must be greater than 0.");
    }

    try {
        $stmt = $db->prepare("
            INSERT INTO subscriptions
            (name, type, total_seats, available_seats, price_per_seat, frequency, location, details, user_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $name,
            $type,
            $totalSeats,
            $availableSeats,
            $pricePerSeat,
            $freq,
            $location,
            $details,
            $user_id
        ]);

        header("Location: dashboard.php?shared=success");
        exit();
    } catch (PDOException $e) {
        echo "Insert failed: " . $e->getMessage();
    }
} else {
    echo "Invalid form submission.";
}
?>