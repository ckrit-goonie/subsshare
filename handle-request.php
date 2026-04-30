<?php
session_start();
require_once 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $request_id = $_POST['request_id'];
    $action = $_POST['action'];

    // Get request info
    $stmt = $db->prepare("
        SELECT * FROM requests WHERE id = ?
    ");
    $stmt->execute([$request_id]);
    $request = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$request) {
        die("Request not found.");
    }

    $subscription_id = $request['subscription_id'];

    if ($action === 'accept') {

        // Decrease available seats
        $db->prepare("
            UPDATE subscriptions 
            SET available_seats = available_seats - 1
            WHERE id = ? AND available_seats > 0
        ")->execute([$subscription_id]);

        // Delete request (or later: mark as accepted)
        $db->prepare("DELETE FROM requests WHERE id = ?")
           ->execute([$request_id]);

    } elseif ($action === 'deny') {

        // Just delete request
        $db->prepare("DELETE FROM requests WHERE id = ?")
           ->execute([$request_id]);
    }

    header("Location: dashboard.php");
    exit();
}
?>