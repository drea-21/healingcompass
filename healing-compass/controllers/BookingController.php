<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    die("Not authorized");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $healer_id = $_POST['healer_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    try {
        $stmt = $pdo->prepare("INSERT INTO appointments (user_id, healer_id, appointment_date, appointment_time, status) VALUES (?, ?, ?, ?, 'pending')");
        $stmt->execute([$user_id, $healer_id, $date, $time]);
        
        header("Location: ../dashboard.php?booking=submitted");
    } catch (PDOException $e) {
        die("Booking failed: " . $e->getMessage());
    }
}
?>
