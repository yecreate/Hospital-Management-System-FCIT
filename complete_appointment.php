<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "UPDATE Appointment SET Status = 'Completed' WHERE Appointment_ID = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    header("Location: appointments.php?status=completed");
}
?>