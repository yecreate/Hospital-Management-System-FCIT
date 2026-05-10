<?php require_once 'includes/auth.php'; ?>
<?php 
require_once 'includes/db.php'; 
include 'includes/header.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $sql = "INSERT INTO Room (Room_ID, Phone, Status, Room_Type, Doctor_ID) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $_POST['room_id'], $_POST['phone'], $_POST['status'], 
            $_POST['type'], $_POST['doctor_id'] ?: null
        ]);
        echo "<div class='alert alert-success'>Room added successfully! <a href='rooms.php'>View Rooms</a></div>";
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}

// Fetch only staff with the 'Doctor' role for the dropdown
$doctors = $pdo->query("SELECT * FROM Staff WHERE Role = 'Doctor'")->fetchAll();
?>

<div class="card shadow-sm border-0 mx-auto" style="max-width: 700px;">
    <div class="card-body p-4">
        <h3 class="text-primary mb-4"><i class="fa-solid fa-bed me-2"></i>Setup New Hospital Room</h3>
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Room Number / ID</label>
                    <input type="number" name="room_id" class="form-control" placeholder="e.g. 201" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Internal Phone Extension</label>
                    <input type="text" name="phone" class="form-control" placeholder="e.g. ext-201" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label>Room Type</label>
                <select name="type" class="form-select" required>
                    <option value="Single - VIP">Single - VIP</option>
                    <option value="Double - Standard">Double - Standard</option>
                    <option value="ICU - Critical Care">ICU - Critical Care</option>
                    <option value="Operation Theater">Operation Theater</option>
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Initial Status</label>
                    <select name="status" class="form-select" required>
                        <option value="Available">Available</option>
                        <option value="Under Maintenance">Under Maintenance</option>
                        <option value="Occupied">Occupied</option>
                    </select>
                </div>
                <div class="col-md-6 mb-4">
                    <label>Lead Physician (Optional)</label>
                    <select name="doctor_id" class="form-select">
                        <option value="">No Doctor Assigned</option>
                        <?php foreach($doctors as $doc) echo "<option value='{$doc['Doctor_ID']}'>Dr. {$doc['Fname']} {$doc['Lname']}</option>"; ?>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Register Room</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>