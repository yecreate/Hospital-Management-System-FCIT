<?php
session_start();
require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $doctor_id = $_POST['id'];
    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];
    $email = $_POST['email'];
    $specialization = $_POST['specialization'];
    $role = $_POST['role'];

    try {
        $sql = "UPDATE Staff SET Fname = ?, Lname = ?, Email = ?, Specialization = ?, Role = ? WHERE Doctor_ID = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$fname, $lname, $email, $specialization, $role, $doctor_id]);

        // If the updated staff member is the one currently logged in, update their session name
        if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $doctor_id) {
            $_SESSION['user_name'] = $fname . " " . $lname;
        }
        // ------------------------------

        header("Location: staff.php?status=updated");
        exit();
    } catch (PDOException $e) {
        die("Update Failed: " . $e->getMessage());
    }
}
?>