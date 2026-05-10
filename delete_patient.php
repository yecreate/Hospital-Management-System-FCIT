<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';

if (isset($_GET['id'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM Patient WHERE Patient_ID = ?");
        $stmt->execute([$_GET['id']]);
        header("Location: patients.php?msg=deleted");
        exit();
    } catch (PDOException $e) {
        // If the patient has appointments or bills, SQL will prevent deletion to protect data
        header("Location: patients.php?error=conflict");
        exit();
    }
}