<?php require_once 'includes/auth.php'; ?>
<?php 
require_once 'includes/db.php'; 
include 'includes/header.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $sql = "INSERT INTO Staff (Doctor_ID, Fname, Lname, Role, Specialization, Email, Salary, Department_ID) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $_POST['staff_id'], $_POST['fname'], $_POST['lname'], 
            $_POST['role'], $_POST['specialization'], $_POST['email'], 
            $_POST['salary'], $_POST['dept_id']
        ]);
        echo "<div class='alert alert-success'>Staff added! <a href='staff.php'>View List</a></div>";
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}
$depts = $pdo->query("SELECT * FROM Department")->fetchAll();
?>

<div class="card shadow-sm border-0 mx-auto" style="max-width: 800px;">
    <div class="card-body p-4">
        <h3 class="text-primary mb-4">Register Staff Member</h3>
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Staff ID</label>
                    <input type="number" name="staff_id" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Role</label>
                    <select name="role" class="form-select" required>
                        <option value="Doctor">Doctor</option>
                        <option value="Receptionist">Receptionist</option>
                        <option value="Admin">Admin</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3"><label>First Name</label><input type="text" name="fname" class="form-control" required></div>
                <div class="col-md-6 mb-3"><label>Last Name</label><input type="text" name="lname" class="form-control" required></div>
            </div>
            <div class="mb-3">
                <label>Department</label>
                <select name="dept_id" class="form-select" required>
                    <?php foreach($depts as $d) echo "<option value='{$d['Department_ID']}'>{$d['Name']}</option>"; ?>
                </select>
            </div>
            <div class="mb-3"><label>Specialization (Leave blank for non-medical)</label><input type="text" name="specialization" class="form-control"></div>
            <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
            <div class="mb-4"><label>Salary (EGP)</label><input type="number" step="0.01" name="salary" class="form-control" required></div>
            <button type="submit" class="btn btn-primary w-100">Save Staff Profile</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>