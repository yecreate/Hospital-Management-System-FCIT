<?php 
require_once 'includes/auth.php'; 
require_once 'includes/db.php'; 
include 'includes/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2 text-primary"><i class="fa-solid fa-cash-register me-2"></i> Billing Management</h1>
    <a href="create_bill.php" class="btn btn-primary shadow-sm">Generate New Bill</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Bill ID</th>
                        <th>Patient</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Retrieve billing records joined with patient names
                    $sql = "SELECT b.*, p.Fname, p.Lname FROM Billing b JOIN Patient p ON b.Patient_ID = p.Patient_ID ORDER BY b.Payment_Date DESC";
                    $stmt = $pdo->query($sql);

                    while ($row = $stmt->fetch()) {
                        echo "<tr>
                                <td>#{$row['Bill_ID']}</td>
                                <td>{$row['Fname']} {$row['Lname']}</td>
                                <td><strong>" . number_format($row['Amount'], 2) . " EGP</strong></td>
                                <td>" . date('M d, Y', strtotime($row['Payment_Date'])) . "</td>
                                <td><span class='badge bg-light text-dark border'>{$row['Payment_Method']}</span></td>
                                <td><span class='badge bg-success'>Paid</span></td>
                                <td>
                                    <a href='print_bill.php?id={$row['Bill_ID']}' target='_blank' class='btn btn-sm btn-outline-dark'>
                                        <i class='fa-solid fa-file-pdf me-1'></i> Print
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