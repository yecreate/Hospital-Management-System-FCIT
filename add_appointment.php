<?php require_once 'includes/auth.php'; ?>
<?php 
require_once 'includes/db.php'; 
include 'includes/header.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $sql = "INSERT INTO Appointment (Appointment_ID, Date, Time, Status, Patient_ID, Room_ID, Doctor_ID) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $_POST['app_id'], $_POST['date'], $_POST['time'], 
            $_POST['status'], $_POST['p_id'], $_POST['room_id'], $_POST['doc_id']
        ]);
        echo "<div class='alert alert-success'>Appointment booked! <a href='appointments.php'>View Schedule</a></div>";
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}

// Fetch Data for Dropdowns
$patients = $pdo->query("SELECT Patient_ID, Fname, Lname FROM Patient")->fetchAll();
$doctors = $pdo->query("SELECT Doctor_ID, Fname, Lname FROM Staff WHERE Role = 'Doctor'")->fetchAll();
$rooms = $pdo->query("SELECT Room_ID, Room_Type FROM Room")->fetchAll();
?>

<div class="card shadow-sm border-0 mx-auto" style="max-width: 800px;">
    <div class="card-body p-4">
        <h3 class="text-primary mb-4"><i class="fa-solid fa-calendar-plus me-2"></i>Book New Appointment</h3>
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Appointment ID</label>
                    <input type="number" name="app_id" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Status</label>
                    <select name="status" class="form-select">
                        <option value="Scheduled">Scheduled</option>
                        <option value="Completed">Completed</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3"><label>Date</label><input type="date" name="date" class="form-control" required></div>
                <div class="col-md-6 mb-3"><label>Time</label><input type="time" name="time" class="form-control" required></div>
            </div>

            <div class="mb-3">
                <label>Select Patient</label>
                <select name="p_id" class="form-select" required>
                    <?php foreach($patients as $p) echo "<option value='{$p['Patient_ID']}'>{$p['Fname']} {$p['Lname']} (#{$p['Patient_ID']})</option>"; ?>
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Assign Doctor</label>
                    <select name="doc_id" class="form-select" required>
                        <?php foreach($doctors as $d) echo "<option value='{$d['Doctor_ID']}'>Dr. {$d['Fname']} {$d['Lname']}</option>"; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-4">
                    <label>Location (Room)</label>
                    <select name="room_id" class="form-select" required>
                        <?php foreach($rooms as $r) echo "<option value='{$r['Room_ID']}'>Room {$r['Room_ID']} - {$r['Room_Type']}</option>"; ?>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Confirm Appointment</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>