<?php 
require_once 'includes/auth.php'; 
require_once 'includes/db.php'; 

$bill_id = $_GET['id'];
$sql = "SELECT b.*, p.Fname, p.Lname, p.City, p.Street, pay.Amount as PaidAmount, pay.Method
        FROM Billing b
        JOIN Patient p ON b.Patient_ID = p.Patient_ID
        JOIN Payment pay ON b.Payment_ID = pay.Payment_ID
        WHERE b.Bill_ID = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$bill_id]);
$bill = $stmt->fetch();

if (!$bill) { die("Invoice not found."); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice_#<?php echo $bill['Bill_ID']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: white; padding: 50px; font-family: 'Segoe UI', sans-serif; }
        .invoice-box { border: 1px solid #eee; padding: 30px; max-width: 800px; margin: auto; }
        .dev-credits { margin-top: 50px; padding-top: 20px; border-top: 1px dashed #ddd; font-size: 0.75rem; color: #777; }
        @media print { .no-print { display: none; } body { padding: 0; } .invoice-box { border: none; } }
    </style>
</head>
<body onload="window.print()">

    <div class="invoice-box shadow-sm">
        <div class="row mb-4">
            <div class="col-6"><img src="assets/img/innovation-university-Logo-448x142.png" style="width: 200px;"></div>
            <div class="col-6 text-end">
                <h2 class="text-primary fw-bold">INVOICE</h2>
                <p class="text-muted small">Bill ID: #<?php echo $bill['Bill_ID']; ?><br>Date: <?php echo date('M d, Y', strtotime($bill['Payment_Date'])); ?></p>
            </div>
        </div>

        <hr>

        <div class="row my-4">
            <div class="col-6">
                <p class="small text-uppercase fw-bold text-muted mb-1">Billed To:</p>
                <h5 class="fw-bold"><?php echo $bill['Fname'] . " " . $bill['Lname']; ?></h5>
                <p class="small text-muted"><?php echo $bill['Street'] . ", " . $bill['City']; ?></p>
            </div>
            <div class="col-6 text-end">
                <p class="small text-uppercase fw-bold text-muted mb-1">Hospital Information:</p>
                <h5 class="fw-bold">HMS Professional</h5>
                <p class="small text-muted">Innovation University | FCIT</p>
            </div>
        </div>

        <table class="table table-bordered mt-5">
            <thead class="table-light"><tr><th>Description</th><th class="text-end">Amount</th></tr></thead>
            <tbody>
                <tr><td>Medical Services and Consultation</td><td class="text-end"><?php echo number_format($bill['Amount'], 2); ?> EGP</td></tr>
                <tr><td class="fw-bold">Total Amount</td><td class="text-end fw-bold text-primary"><?php echo number_format($bill['Amount'], 2); ?> EGP</td></tr>
            </tbody>
        </table>

        <div class="dev-credits">
            <p class="fw-bold mb-1 text-uppercase">System Development Team (FCIT - Level 2):</p>
            <div class="row">
                <div class="col-6">
                    • Youssef Sameh Ahmed Noby (youssef.ahmed.24030126@iu.edu.eg)<br>
                    • Ahmed Hesham Ramadan Ismail (ahmed.ramadan.24030005@iu.edu.eg)<br>
                    • Eyad Ayman Mohamed Talaat (eyad.mohamed.24030150@iu.edu.eg)
                </div>
                <div class="col-6">
                    • Moatasem Mohamed Mostafa Saied (moatasem.mostafa.24030055@iu.edu.eg)<br>
                    • Marwan Bahaa Mohammed Elsayed (marwan.mohammed.24030006@iu.edu.eg)<br>
                    • Youssef Wael Atef Mohamed (youssef.atef.24030217@iu.edu.eg)
                </div>
            </div>
        </div>

        <div class="text-center mt-5 no-print">
            <button onclick="window.print()" class="btn btn-primary btn-sm">Print Official Invoice</button>
            <a href="billing.php" class="btn btn-link text-muted btn-sm">Return to Billing</a>
        </div>
    </div>
</body>
</html>