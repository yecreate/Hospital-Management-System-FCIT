<?php require_once 'includes/auth.php'; ?>
<?php 
require_once 'includes/db.php'; 
include 'includes/header.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $sql = "INSERT INTO Medical_Record (Record_ID, Date, Diagnosis, Notes, Treatment, Patient_ID, Doctor_ID) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $_POST['rec_id'], date('Y-m-d'), $_POST['diagnosis'], 
            $_POST['notes'], $_POST['treatment'], $_POST['p_id'], $_POST['doc_id']
        ]);
        echo "<div class='alert alert-success'>Medical record saved! <a href='medical_records.php'>View History</a></div>";
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}

$patients = $pdo->query("SELECT Patient_ID, Fname, Lname FROM Patient")->fetchAll();
$doctors = $pdo->query("SELECT Doctor_ID, Fname, Lname FROM Staff WHERE Role = 'Doctor'")->fetchAll();
?>

<div class="card shadow-sm border-0 mx-auto" style="max-width: 800px;">
    <div class="card-body p-4">
        <h3 class="text-primary mb-4"><i class="fa-solid fa-notes-medical me-2"></i>Add Clinical Record</h3>
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Record ID</label>
                    <input type="number" name="rec_id" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Assigned Doctor</label>
                    <select name="doc_id" class="form-select" required>
                        <?php foreach($doctors as $d) echo "<option value='{$d['Doctor_ID']}'>Dr. {$d['Fname']} {$d['Lname']}</option>"; ?>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label>Patient</label>
                <select name="p_id" class="form-select" required>
                    <?php foreach($patients as $p) echo "<option value='{$p['Patient_ID']}'>{$p['Fname']} {$p['Lname']}</option>"; ?>
                </select>
            </div>

            <div class="mb-3">
                <label>Diagnosis</label>
                <input type="text" name="diagnosis" class="form-control" placeholder="Primary medical finding" required>
            </div>

            <div class="mb-3">
                <label>Treatment Plan</label>
                <textarea name="treatment" class="form-control" rows="2" placeholder="Prescribed actions or medication summary" required></textarea>
            </div>

            <div class="mb-4">
                <label>Private Clinical Notes</label>
                <textarea name="notes" class="form-control" rows="3" placeholder="Detailed observations..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary w-100">Save Record</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>