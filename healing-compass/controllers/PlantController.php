<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Unauthorized");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = $_POST['plant_name'];
        $scientific = $_POST['scientific_name'];
        $desc = $_POST['description'];
        $illness = $_POST['illness_treated'];
        $prep = $_POST['preparation_method'];

        // Handle File Upload
        $target_file = "";
        if (isset($_FILES['plant_image']) && $_FILES['plant_image']['error'] == 0) {
            $target_dir = "../uploads/";
            $file_ext = pathinfo($_FILES["plant_image"]["name"], PATHINFO_EXTENSION);
            $target_file = $target_dir . time() . "." . $file_ext;
            move_uploaded_file($_FILES["plant_image"]["tmp_name"], $target_file);
            $target_file = "uploads/" . time() . "." . $file_ext; // Relative path for DB
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO plants (plant_name, scientific_name, description, illness_treated, preparation_method, plant_image, is_approved) VALUES (?, ?, ?, ?, ?, ?, 1)");
            $stmt->execute([$name, $scientific, $desc, $illness, $prep, $target_file]);
            header("Location: ../admin-plants.php?success=added");
        } catch (PDOException $e) {
            die("Error: " . $e->getMessage());
        }
    }
}
?>
