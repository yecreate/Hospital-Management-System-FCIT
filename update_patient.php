<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "UPDATE Patient SET Fname = ?, Lname = ?, City = ? WHERE Patient_ID = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['fname'], $_POST['lname'], $_POST['city'], $_POST['p_id']]);
    header("Location: patients.php?msg=updated");
}