<?php 
require_once 'includes/auth.php';
require_once 'includes/db.php'; 
include 'includes/header.php'; 

// Fetch Counts 
$patientCount = $pdo->query("SELECT COUNT(*) FROM Patient")->fetchColumn();
$staffCount = $pdo->query("SELECT COUNT(*) FROM Staff")->fetchColumn();
$roomCount = $pdo->query("SELECT COUNT(*) FROM Room WHERE Status = 'Available'")->fetchColumn();
$totalRooms = $pdo->query("SELECT COUNT(*) FROM Room")->fetchColumn() ?: 1; // Prevent division by zero
$totalRevenue = $pdo->query("SELECT SUM(Amount) FROM Payment")->fetchColumn() ?: 0;

// Chart 1: Staff Distribution (Bar Chart) 
$chartData = $pdo->query("SELECT d.Name, COUNT(s.Doctor_ID) as count FROM Department d LEFT JOIN Staff s ON d.Department_ID = s.Department_ID GROUP BY d.Name")->fetchAll(PDO::FETCH_ASSOC);
$labels = json_encode(array_column($chartData, 'Name'));
$counts = json_encode(array_column($chartData, 'count'));

// Chart 2: Room Occupancy (Doughnut Chart) 
$occupiedRooms = $totalRooms - $roomCount;
$roomStats = json_encode([$roomCount, $occupiedRooms]);
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .stat-card { transition: all 0.3s ease; border: none; border-radius: 15px; overflow: hidden; }
    .stat-card:hover { transform: translateY(-10px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
    .bg-gradient-primary { background: linear-gradient(45deg, #004a99, #007bff); }
    .bg-gradient-success { background: linear-gradient(45deg, #198754, #28a745); }
    .bg-gradient-info { background: linear-gradient(45deg, #0dcaf0, #31d2f2); }
    .bg-gradient-warning { background: linear-gradient(45deg, #ffc107, #ffdb70); }
    .icon-box { background: rgba(255,255,255,0.2); border-radius: 12px; padding: 15px; }
    .activity-item { border-left: 3px solid #004a99; padding-left: 20px; position: relative; }
    .activity-item::before { content: ''; position: absolute; left: -8px; top: 20px; width: 13px; height: 13px; background: #004a99; border-radius: 50%; border: 3px solid #fff; }
</style>

<div class="pt-3 pb-2 mb-4 border-bottom d-flex justify-content-between align-items-center">
    <h1 class="h2 text-primary fw-bold"><i class="fa-solid fa-gauge-high me-2"></i>Hospital Command Center</h1>
    <div class="btn-group">
        <a href="backup.php" class="btn btn-outline-dark btn-sm px-3 shadow-sm">
            <i class="fa-solid fa-database me-2"></i>Backup Data
        </a>
        <a href="reset.php" class="btn btn-danger btn-sm px-3 shadow-sm" 
           onclick="return confirm('CRITICAL WARNING: This will permanently DELETE all records. Only a default admin will remain. Proceed?')">
            <i class="fa-solid fa-trash-arrow-up me-2"></i>Reset System
        </a>
    </div>
</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] == 'reset_success'): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
        [cite_start]<i class="fa-solid fa-circle-check me-2"></i> <strong>System Reset!</strong> The database has been purged successfully[cite: 744, 762].
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <a href="patients.php" class="text-decoration-none">
            <div class="card stat-card bg-gradient-primary text-white p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="small text-uppercase opacity-75">Active Patients</h6>
                        <h2 class="fw-bold mb-0"><?php echo $patientCount; ?></h2>
                    </div>
                    <div class="icon-box"><i class="fa-solid fa-user-injured fa-2x"></i></div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <a href="rooms.php" class="text-decoration-none">
            <div class="card stat-card bg-gradient-success text-white p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="small text-uppercase opacity-75">Available Rooms</h6>
                        <h2 class="fw-bold mb-0"><?php echo $roomCount; ?></h2>
                    </div>
                    <div class="icon-box"><i class="fa-solid fa-bed fa-2x"></i></div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <a href="staff.php" class="text-decoration-none">
            <div class="card stat-card bg-gradient-info text-white p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="small text-uppercase opacity-75">Hospital Staff</h6>
                        <h2 class="fw-bold mb-0"><?php echo $staffCount; ?></h2>
                    </div>
                    <div class="icon-box"><i class="fa-solid fa-user-md fa-2x"></i></div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <a href="billing.php" class="text-decoration-none">
            <div class="card stat-card bg-gradient-warning text-dark p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="small text-uppercase opacity-75">Total Revenue</h6>
                        <h2 class="fw-bold mb-0"><?php echo number_format($totalRevenue, 0); ?> <small class="h6">EGP</small></h2>
                    </div>
                    <div class="icon-box" style="background: rgba(0,0,0,0.05);"><i class="fa-solid fa-coins fa-2x"></i></div>
                </div>
            </div>
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card shadow-sm border-0 h-100" style="border-radius: 15px;">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-chart-simple text-primary me-2"></i>Staff Distribution by Department</h6>
                <span class="badge bg-light text-dark">Live Data</span>
            </div>
            <div class="card-body">
                <div style="height: 300px;">
                    <canvas id="deptChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 mb-4">
        <div class="card shadow-sm border-0 h-100" style="border-radius: 15px;">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-hospital text-success me-2"></i>Room Capacity</h6>
            </div>
            <div class="card-body d-flex flex-column justify-content-center">
                <div style="height: 200px;">
                    <canvas id="roomChart"></canvas>
                </div>
                <div class="mt-4 text-center">
                    <small class="text-muted">Total Hospital Rooms: <strong><?php echo $totalRooms; ?></strong></small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-7 mb-4">
        <div class="card shadow-sm border-0" style="border-radius: 15px;">
            <div class="card-header bg-white py-3"><h6 class="mb-0 fw-bold"><i class="fa-solid fa-clock-rotate-left text-info me-2"></i>System Operations Feed</h6></div>
            <div class="card-body p-4">
                <?php
                $sql = "(SELECT 'Patient' as type, Fname as n1, Lname as n2, Registration_Date as dt FROM Patient)
                        UNION
                        (SELECT 'Payment' as type, Amount as n1, Method as n2, Date as dt FROM Payment)
                        ORDER BY dt DESC LIMIT 5";
                $activity = $pdo->query($sql);
                while($a = $activity->fetch()):
                    $isPatient = ($a['type'] == 'Patient');
                    $icon = $isPatient ? 'fa-user-plus text-primary' : 'fa-receipt text-success';
                    $msg = $isPatient ? "New Patient Admitted: <strong>{$a['n1']} {$a['n2']}</strong>" : "Payment Processed: <strong>{$a['n1']} EGP</strong> ({$a['n2']})";
                ?>
                    <div class="activity-item mb-4">
                        <div class="d-flex justify-content-between">
                            <span class="small fw-bold"><?php echo $msg; ?></span>
                            <span class="small text-muted"><?php echo date('M d, H:i', strtotime($a['dt'])); ?></span>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-5 mb-4">
        <div class="card shadow-sm border-0 bg-light" style="border-radius: 15px;">
            <div class="card-body p-4 text-center">
                <h6 class="fw-bold mb-3">Quick Operational Actions</h6>
                <div class="d-grid gap-2">
                    <a href="add_patient.php" class="btn btn-primary btn-lg shadow-sm"><i class="fa-solid fa-plus-circle me-2"></i>Register New Patient</a>
                    <a href="add_appointment.php" class="btn btn-outline-primary"><i class="fa-solid fa-calendar-check me-2"></i>Schedule Appointment</a>
                    <a href="create_bill.php" class="btn btn-outline-success"><i class="fa-solid fa-file-invoice-dollar me-2"></i>Generate New Invoice</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Chart 1: Staff 
new Chart(document.getElementById('deptChart'), {
    type: 'bar',
    data: {
        labels: <?php echo $labels; ?>,
        datasets: [{ label: 'Total Staff', data: <?php echo $counts; ?>, backgroundColor: '#004a99', borderRadius: 8 }]
    },
    options: {
        maintainAspectRatio: false,
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },
        plugins: { legend: { display: false } }
    }
});

// Chart 2: Rooms 
new Chart(document.getElementById('roomChart'), {
    type: 'doughnut',
    data: {
        labels: ['Available', 'Occupied'],
        datasets: [{ data: <?php echo $roomStats; ?>, backgroundColor: ['#198754', '#dc3545'], borderWeight: 0 }]
    },
    options: { maintainAspectRatio: false, cutout: '70%', plugins: { legend: { position: 'bottom' } } }
});
</script>

<?php include 'includes/footer.php'; ?>