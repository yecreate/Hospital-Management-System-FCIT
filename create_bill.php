<?php require_once 'includes/auth.php'; ?>
<?php 
require_once 'includes/db.php'; 
include 'includes/header.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Start a Transaction to ensure both tables update together
        $pdo->beginTransaction();

        // 1. Insert into Payment Table
        $sqlPay = "INSERT INTO Payment (Payment_ID, Amount, Method, Date) VALUES (?, ?, ?, ?)";
        $stmtPay = $pdo->prepare($sqlPay);
        $stmtPay->execute([$_POST['pay_id'], $_POST['amount'], $_POST['method'], date('Y-m-d')]);

        // 2. Insert into Billing Table
        $sqlBill = "INSERT INTO Billing (Bill_ID, Amount, Payment_Date, Payment_Method, Patient_ID, Payment_ID) 
                    VALUES (?, ?, ?, ?, ?, ?)";
        $stmtBill = $pdo->prepare($sqlBill);
        $stmtBill->execute([
            $_POST['bill_id'], $_POST['amount'], date('Y-m-d'), 
            $_POST['method'], $_POST['p_id'], $_POST['pay_id']
        ]);

        $pdo->commit();
        echo "<div class='alert alert-success'>Invoice generated and Payment recorded! <a href='billing.php'>View Ledger</a></div>";
    } catch (PDOException $e) {
        $pdo->rollBack();
        echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}

$patients = $pdo->query("SELECT Patient_ID, Fname, Lname FROM Patient")->fetchAll();
?>

<div class="card shadow-sm border-0 mx-auto" style="max-width: 700px;">
    <div class="card-body p-4">
        <h3 class="text-primary mb-4"><i class="fa-solid fa-file-invoice me-2"></i>Generate Patient Invoice</h3>
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Bill ID</label>
                    <input type="number" name="bill_id" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Payment Tracking ID</label>
                    <input type="number" name="pay_id" class="form-control" required>
                </div>
            </div>

            <div class="mb-3">
                <label>Select Patient</label>
                <select name="p_id" class="form-select" required>
                    <?php foreach($patients as $p) echo "<option value='{$p['Patient_ID']}'>{$p['Fname']} {$p['Lname']}</option>"; ?>
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Total Amount (EGP)</label>
                    <input type="number" step="0.01" name="amount" class="form-control" placeholder="0.00" required>
                </div>
                <div class="col-md-6 mb-4">
                    <label>Payment Method</label>
                    <select name="method" class="form-select" required>
                        <option value="Cash">Cash</option>
                        <option value="Credit Card">Credit Card</option>
                        <option value="Insurance Claim">Insurance Claim</option>
                        <option value="Bank Transfer">Bank Transfer</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-success w-100 py-2">
                <i class="fa-solid fa-check-double me-2"></i>Finalize Transaction
            </button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>