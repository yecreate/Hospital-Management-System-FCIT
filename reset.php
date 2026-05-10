<?php
session_start();
require_once 'includes/db.php';

try {
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");

    $tables = ['Appointment', 'Medical_Record', 'Billing', 'Payment', 'Patient', 'Nurse', 'Staff', 'Department', 'Room'];
    foreach ($tables as $table) {
        $pdo->exec("TRUNCATE TABLE $table");
    }

    $pdo->exec("INSERT INTO Department (Department_ID, Name) VALUES 
        (1, 'Dental (اسنان)'), (2, 'Ortho (عظام)'), (3, 'Internal (بطنة)'), (4, 'Nursing'), (5, 'Reception')");

    // This creates a secure 60-character hash of 'password123'
    $hashedPassword = password_hash('password123', PASSWORD_DEFAULT);

    $sql = "INSERT INTO Staff (Doctor_ID, Fname, Lname, Email, Password, Role, Department_ID) 
            VALUES (24030126, 'Youssef', 'Noby', 'youssef.ahmed.24030126@iu.edu.eg', ?, 'Admin', 5)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$hashedPassword]);

    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

    session_unset();
    session_destroy();

    header("Location: login.php?reset=success");
    exit();

} catch (PDOException $e) {
    die("System Reset Failed: " . $e->getMessage());
}
?>