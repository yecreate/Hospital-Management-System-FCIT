<?php require_once 'includes/auth.php'; ?>
<?php 
require_once 'includes/db.php'; 
include 'includes/header.php'; 

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $sql = "INSERT INTO Nurse (Nurse_ID, Fname, Lname, Phone, Department_ID) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $_POST['nurse_id'], 
            $_POST['fname'], 
            $_POST['lname'], 
            $_POST['phone'], 
            $_POST['dept_id']
        ]);
        $message = "<div class='alert alert-success'>Nurse registered successfully! <a href='nurses.php'>View List</a></div>";
    } catch (PDOException $e) {
        $message = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}

// Fetch only the Nursing department for this form
$dept_stmt = $pdo->query("SELECT * FROM Department WHERE Name = 'Nursing'");
$nursing_dept = $dept_stmt->fetch();
?>

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2 text-primary"><i class="fa-solid fa-plus-circle me-2"></i>Register Nurse</h1>
            <a href="nurses.php" class="btn btn-outline-secondary btn-sm">Back to List</a>
        </div>

        <?php echo $message; ?>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nurse ID</label>
                        <input type="number" name="nurse_id" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">First Name</label>
                            <input type="text" name="fname" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="lname" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Contact Phone</label>
                        <input type="text" name="phone" class="form-control" placeholder="01xxxxxxxxx" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Assigned Department</label>
                        <select name="dept_id" class="form-select" readonly>
                            <option value="<?php echo $nursing_dept['Department_ID']; ?>">
                                <?php echo $nursing_dept['Name']; ?> (Default)
                            </option>
                        </select>
                        <small class="text-muted">Nurses are automatically assigned to the central Nursing department.</small>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">Confirm Registration</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>