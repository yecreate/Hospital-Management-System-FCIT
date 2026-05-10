<?php 
require_once 'includes/auth.php'; 
require_once 'includes/db.php'; 
include 'includes/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2 text-primary"><i class="fa-solid fa-file-medical me-2"></i> Medical Records</h1>
    <a href="add_record.php" class="btn btn-primary shadow-sm">New Clinical Entry</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Diagnosis</th>
                        <th>Treatment</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Retrieve medical records with patient and doctor details
                    $sql = "SELECT mr.*, p.Fname as PFname, p.Lname as PLname, s.Fname as DFname, s.Lname as DLname 
                            FROM Medical_Record mr
                            JOIN Patient p ON mr.Patient_ID = p.Patient_ID
                            JOIN Staff s ON mr.Doctor_ID = s.Doctor_ID
                            ORDER BY mr.Date DESC";
                    $stmt = $pdo->query($sql);

                    while ($row = $stmt->fetch()) {
                        echo "<tr>
                                <td>" . date('M d, Y', strtotime($row['Date'])) . "</td>
                                <td><strong>{$row['PFname']} {$row['PLname']}</strong></td>
                                <td>Dr. {$row['DFname']} {$row['DLname']}</td>
                                <td><span class='text-danger fw-bold'>{$row['Diagnosis']}</span></td>
                                <td>{$row['Treatment']}</td>
                                <td>
                                    <a href='print_prescription.php?id={$row['Record_ID']}' target='_blank' class='btn btn-sm btn-outline-primary' title='Print Prescription'>
                                        <i class='fa-solid fa-print'></i>
                                    </a>
                                </td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>