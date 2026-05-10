<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM Appointment WHERE Appointment_ID = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    header("Location: appointments.php?status=deleted");
}
?>