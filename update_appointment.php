<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $doctor = $_POST['doctor_id'];
    $room = $_POST['room_id'];
    $status = $_POST['status'];

    try {
        $sql = "UPDATE Appointment SET Date = ?, Time = ?, Doctor_ID = ?, Room_ID = ?, Status = ? WHERE Appointment_ID = ?";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$date, $time, $doctor, $room, $status, $id])) {
            header("Location: appointments.php?status=updated");
        } else {
            header("Location: appointments.php?status=error");
        }
    } catch (PDOException $e) {
        header("Location: appointments.php?status=error&msg=" . urlencode($e->getMessage()));
    }
    exit();
}
?>