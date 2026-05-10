<?php 
require_once 'includes/auth.php'; 
require_once 'includes/db.php'; 
include 'includes/header.php'; 
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2 text-primary"><i class="fa-solid fa-users-gear me-2"></i> Hospital Staff</h1>
    <a href="add_staff.php" class="btn btn-primary shadow-sm"><i class="fa-solid fa-plus me-1"></i> Add Staff Member</a>
</div>

<?php if (isset($_GET['status']) && $_GET['status'] == 'updated'): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="fa-solid fa-check-circle me-2"></i> Staff records updated successfully.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Department</th>
                        <th>Specialization</th>
                        <th>Email</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Fixed query logic
                    $sql = "SELECT s.*, d.Name as DeptName FROM Staff s 
                            JOIN Department d ON s.Department_ID = d.Department_ID";
                    $stmt = $pdo->query($sql);

                    while ($row = $stmt->fetch()) {
                        $roleBadge = ($row['Role'] == 'Doctor') ? 'bg-primary' : 'bg-info text-dark';
                        echo "<tr>
                                <td>#{$row['Doctor_ID']}</td>
                                <td><strong>{$row['Fname']} {$row['Lname']}</strong></td>
                                <td><span class='badge $roleBadge'>{$row['Role']}</span></td>
                                <td>{$row['DeptName']}</td>
                                <td>" . ($row['Specialization'] ?: '<span class="text-muted">General</span>') . "</td>
                                <td>{$row['Email']}</td>
                                <td class='text-center'>
                                    <button class='btn btn-sm btn-outline-primary edit-staff-btn' 
                                            data-id='{$row['Doctor_ID']}' 
                                            data-fname='{$row['Fname']}' 
                                            data-lname='{$row['Lname']}' 
                                            data-role='{$row['Role']}'
                                            data-spec='{$row['Specialization']}'
                                            data-email='{$row['Email']}'>
                                        <i class='fa-solid fa-pen'></i>
                                    </button>
                                    <a href='delete_staff.php?id={$row['Doctor_ID']}' 
                                       class='btn btn-sm btn-outline-danger' 
                                       onclick='return confirm(\"Are you sure you want to delete this staff member?\")'>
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

<div class="modal fade" id="editStaffModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="update_staff.php" method="POST" class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Update Staff Member</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="staff_id">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">First Name</label>
                        <input type="text" name="first_name" id="staff_fname" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Last Name</label>
                        <input type="text" name="last_name" id="staff_lname" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Email Address</label>
                    <input type="email" name="email" id="staff_email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Specialization</label>
                    <input type="text" name="specialization" id="staff_spec" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Role</label>
                    <select name="role" id="staff_role" class="form-select" required>
                        <option value="Doctor">Doctor</option>
                        <option value="Receptionist">Receptionist</option>
                        <option value="Admin">Admin</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
// Logic to populate the modal with staff data
document.querySelectorAll('.edit-staff-btn').forEach(button => {
    button.onclick = function() {
        document.getElementById('staff_id').value = this.dataset.id;
        document.getElementById('staff_fname').value = this.dataset.fname;
        document.getElementById('staff_lname').value = this.dataset.lname;
        document.getElementById('staff_email').value = this.dataset.email;
        document.getElementById('staff_spec').value = this.dataset.spec;
        document.getElementById('staff_role').value = this.dataset.role;
        new bootstrap.Modal(document.getElementById('editStaffModal')).show();
    }
});
</script>

<?php include 'includes/footer.php'; ?>