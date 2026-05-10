<?php 
require_once 'includes/auth.php'; 
require_once 'includes/db.php'; 

$record_id = $_GET['id'];
$sql = "SELECT mr.*, p.Fname as PFname, p.Lname as PLname, p.Gender, s.Fname as DFname, s.Lname as DLname, s.Specialization
        FROM Medical_Record mr
        JOIN Patient p ON mr.Patient_ID = p.Patient_ID
        JOIN Staff s ON mr.Doctor_ID = s.Doctor_ID
        WHERE mr.Record_ID = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$record_id]);
$record = $stmt->fetch();

if (!$record) { die("Clinical record not found."); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Prescription_#<?php echo $record_id; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; padding: 40px; font-family: 'Segoe UI', sans-serif; }
        .prescription-card { background: white; border: 2px solid #004a99; max-width: 850px; margin: auto; padding: 40px; position: relative; }
        .dev-footer { margin-top: 40px; padding-top: 15px; border-top: 1px solid #eee; font-size: 0.7rem; color: #999; }
        @media print { .no-print { display: none; } body { padding: 0; } .prescription-card { border: none; width: 100%; } }
    </style>
</head>
<body onload="window.print()">

    <div class="prescription-card shadow-lg">
        <div class="row align-items-center border-bottom pb-3 mb-4">
            <div class="col-7">
                <img src="assets/img/innovation-university-Logo-448x142.png" style="height: 50px;" class="mb-2">
                <h5 class="mb-0 fw-bold text-primary">HMS Professional Clinic</h5>
                <small class="text-muted">Innovation University | FCIT</small>
            </div>
            <div class="col-5 text-end">
                <h6 class="fw-bold mb-1">Dr. <?php echo $record['DFname'] . " " . $record['DLname']; ?></h6>
                <p class="small text-muted mb-0"><?php echo $record['Specialization'] ?: 'General Physician'; ?></p>
                <small class="text-muted">Date: <?php echo date('d M, Y', strtotime($record['Date'])); ?></small>
            </div>
        </div>

        <div class="row mb-5 bg-light p-3 rounded">
            <div class="col-6"><small class="text-muted fw-bold d-block">Patient</small><span class="fw-bold h5"><?php echo $record['PFname'] . " " . $record['PLname']; ?></span></div>
            <div class="col-6 text-end"><small class="text-muted fw-bold d-block">Record ID</small><span class="fw-bold">#<?php echo $record_id; ?></span></div>
        </div>

        <div class="mb-4">
            <h6 class="text-primary fw-bold border-bottom pb-2 mb-3">Diagnosis</h6>
            <p><?php echo nl2br(htmlspecialchars($record['Diagnosis'])); ?></p>
        </div>

        <div class="mb-5">
            <h6 class="text-primary fw-bold border-bottom pb-2 mb-3">Treatment</h6>
            <div style="min-height: 100px;"><?php echo nl2br(htmlspecialchars($record['Treatment'])); ?></div>
        </div>

        <div class="dev-footer row text-center">
            <div class="col-12 mb-2 fw-bold text-uppercase">Project Developed By:</div>
            <div class="col-4">Youssef Ahmed Noby<br>Ahmed Hesham Ramadan</div>
            <div class="col-4">Eyad Ayman Mohamed<br>Moatasem Mohamed Mostafa</div>
            <div class="col-4">Marwan Bahaa Mohammed<br>Youssef Wael Atef</div>
            <div class="col-12 mt-2">Innovation University | Faculty of Computers & IT | Spring 2026</div>
        </div>

        <div class="text-center mt-4 no-print">
            <hr><button onclick="window.print()" class="btn btn-primary">Print Prescription</button>
            <a href="medical_records.php" class="btn btn-outline-secondary ms-2">Back to Records</a>
        </div>
    </div>
</body>
</html>