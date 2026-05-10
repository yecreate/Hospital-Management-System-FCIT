<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';

if (isset($_GET['id'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM Staff WHERE Doctor_ID = ?");
        $stmt->execute([$_GET['id']]);
        header("Location: staff.php?msg=deleted");
    } catch (PDOException $e) {
        header("Location: staff.php?error=conflict");
    }
    exit();
}