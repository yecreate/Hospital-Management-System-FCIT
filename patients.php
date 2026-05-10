<?php require_once 'includes/auth.php'; ?>
<?php 
require_once 'includes/db.php'; 
include 'includes/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2 text-primary"><i class="fa-solid fa-hospital-user me-2"></i> Patient Records</h1>
    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'updated'): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fa-solid fa-check-circle me-2"></i> Patient records updated successfully.
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
        <div class="alert alert-info alert-dismissible fade show shadow-sm" role="alert">
            <i class="fa-solid fa-trash-can me-2"></i> Patient record has been removed.
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error']) && $_GET['error'] == 'conflict'): ?>
        <div class="alert alert-warning alert-dismissible fade show shadow-sm border-warning" role="alert">
            <div class="d-flex">
                <i class="fa-solid fa-triangle-exclamation fa-2x me-3"></i>
                <div>
                    <h6 class="fw-bold mb-1">Cannot Delete Patient</h6>
                    <p class="mb-0 small text-muted">This patient has active <strong>appointments</strong> or <strong>medical records</strong>. Please delete their clinical history first to maintain database integrity.</p>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <a href="add_patient.php" class="btn btn-primary shadow-sm"><i class="fa-solid fa-plus me-1"></i> Register New Patient</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Patient ID</th>
                        <th>Name</th>
                        <th>Gender</th>
                        <th>Registration</th>
                        <th>Address</th>
                        <th>Room</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT p.*, r.Room_Type FROM Patient p LEFT JOIN Room r ON p.Room_ID = r.Room_ID";
                    $stmt = $pdo->query($sql);

                    while ($row = $stmt->fetch()) {
                        $genderBadge = ($row['Gender'] == 'M') ? 'bg-primary' : 'bg-danger';
                        // We store the data in 'data-' attributes so JavaScript can grab them for the Edit Modal
                        echo "<tr>
                                <td><strong>#{$row['Patient_ID']}</strong></td>
                                <td>{$row['Fname']} {$row['Lname']}</td>
                                <td><span class='badge $genderBadge'>{$row['Gender']}</span></td>
                                <td>" . date('M d, Y', strtotime($row['Registration_Date'])) . "</td>
                                <td>{$row['City']}</td>
                                <td>" . ($row['Room_Type'] ?: 'Outpatient') . "</td>
                                <td>
                                    <button class='btn btn-sm btn-outline-primary edit-btn' 
                                            data-id='{$row['Patient_ID']}' 
                                            data-fname='{$row['Fname']}' 
                                            data-lname='{$row['Lname']}' 
                                            data-city='{$row['City']}'>
                                        <i class='fa-solid fa-pen'></i>
                                    </button>
                                    <a href='delete_patient.php?id={$row['Patient_ID']}' 
                                    class='btn btn-sm btn-outline-danger' 
                                    onclick='return confirm(\"Are you sure you want to delete this patient?\")'>
                                        <i class='fa-solid fa-trash'></i>
                                    </a>
                                </td>
                            </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="update_patient.php" method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Patient Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="p_id" id="edit_id">
                <div class="mb-3">
                    <label>First Name</label>
                    <input type="text" name="fname" id="edit_fname" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Last Name</label>
                    <input type="text" name="lname" id="edit_lname" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>City</label>
                    <input type="text" name="city" id="edit_city" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('.edit-btn').forEach(button => {
    button.onclick = function() {
        document.getElementById('edit_id').value = this.dataset.id;
        document.getElementById('edit_fname').value = this.dataset.fname;
        document.getElementById('edit_lname').value = this.dataset.lname;
        document.getElementById('edit_city').value = this.dataset.city;
        new bootstrap.Modal(document.getElementById('editModal')).show();
    }
});
</script>
<?php include 'includes/footer.php'; ?>