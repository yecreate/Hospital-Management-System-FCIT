<?php require_once 'includes/auth.php'; ?>
<?php 
require_once 'includes/db.php'; 
include 'includes/header.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $sql = "INSERT INTO Patient (Patient_ID, Registration_Date, Fname, Lname, Gender, Date_of_Birth, City, Street, Building, Room_ID) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $_POST['p_id'], date('Y-m-d'), $_POST['fname'], $_POST['lname'], 
            $_POST['gender'], $_POST['dob'], $_POST['city'], $_POST['street'], 
            $_POST['building'], $_POST['room_id']
        ]);
        echo "<div class='alert alert-success'>Patient registered successfully!</div>";
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}

// Fetch Available Rooms
$rooms = $pdo->query("SELECT * FROM Room WHERE Status = 'Available'")->fetchAll();
?>

<div class="card shadow-sm border-0 mx-auto" style="max-width: 900px;">
    <div class="card-body p-4">
        <h3 class="text-primary mb-4"><i class="fa-solid fa-user-plus me-2"></i>New Patient Admission</h3>
        <form method="POST">
            <div class="row">
                <div class="col-md-4 mb-3"><label>Patient ID</label><input type="number" name="p_id" class="form-control" required></div>
                <div class="col-md-4 mb-3"><label>First Name</label><input type="text" name="fname" class="form-control" required></div>
                <div class="col-md-4 mb-3"><label>Last Name</label><input type="text" name="lname" class="form-control" required></div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>Gender</label>
                    <select name="gender" class="form-select" required>
                        <option value="M">Male</option>
                        <option value="F">Female</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3"><label>Date of Birth</label><input type="date" name="dob" class="form-control" required></div>
                <div class="col-md-4 mb-3">
                    <label>Assign Room</label>
                    <select name="room_id" class="form-select">
                        <option value="">None (Outpatient)</option>
                        <?php foreach($rooms as $r) echo "<option value='{$r['Room_ID']}'>Room {$r['Room_ID']} ({$r['Room_Type']})</option>"; ?>
                    </select>
                </div>
            </div>
            <h5 class="text-muted mt-3 mb-3 border-bottom pb-2">Address Details</h5>
            <div class="row">
                <div class="col-md-4 mb-3"><label>City</label><input type="text" name="city" class="form-control" required></div>
                <div class="col-md-4 mb-3"><label>Street</label><input type="text" name="street" class="form-control" required></div>
                <div class="col-md-4 mb-4"><label>Building</label><input type="text" name="building" class="form-control" required></div>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2">Complete Admission</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>