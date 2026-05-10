<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';

$user_id = $_SESSION['user_id'];
$message = '';

// 1. Fetch current staff data using the correct "Expert Way" primary key: Doctor_ID
$stmt = $pdo->prepare("SELECT * FROM Staff WHERE Doctor_ID = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// 2. Handle the Update Logic
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];
    $email = $_POST['email'];
    $new_password = $_POST['password'];

    // Update the database using professional Fname/Lname columns
    $update_stmt = $pdo->prepare("UPDATE Staff SET Fname = ?, Lname = ?, Email = ?, Password = ? WHERE Doctor_ID = ?");
    
    if ($update_stmt->execute([$fname, $lname, $email, $new_password, $user_id])) {
        // Sync the session memory so the header updates instantly
        $_SESSION['user_name'] = $fname . " " . $lname;
        
        $message = '<div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle me-2"></i>Profile updated successfully!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>';
        
        // Refresh local data for the form display
        $user['Fname'] = $fname;
        $user['Lname'] = $lname;
        $user['Email'] = $email;
        $user['Password'] = $new_password;
    } else {
        $message = '<div class="alert alert-danger">Error: Could not update the profile.</div>';
    }
}

include 'includes/header.php';
?>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0"><i class="fas fa-user-cog me-2"></i> Account Settings</h5>
                </div>
                <div class="card-body p-4">
                    <?php 
                    if (!$user) {
                        echo '<div class="alert alert-warning"><i class="fas fa-exclamation-triangle me-2"></i>Warning: Staff record not found for ID: ' . htmlspecialchars($user_id) . '. Please run the Rescue SQL query.</div>';
                    }
                    echo $message; 
                    ?>
                    <form method="POST">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-secondary">FIRST NAME</label>
                                <input type="text" name="first_name" class="form-control" 
                                       value="<?php echo htmlspecialchars($user['Fname'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-secondary">LAST NAME</label>
                                <input type="text" name="last_name" class="form-control" 
                                       value="<?php echo htmlspecialchars($user['Lname'] ?? ''); ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-secondary">EMAIL ADDRESS</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-envelope text-primary"></i></span>
                                <input type="email" name="email" class="form-control" 
                                       value="<?php echo htmlspecialchars($user['Email'] ?? ''); ?>" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-secondary">NEW PASSWORD</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-key text-primary"></i></span>
                                <input type="text" name="password" class="form-control" 
                                       value="<?php echo htmlspecialchars($user['Password'] ?? ''); ?>" required>
                            </div>
                            <small class="text-muted">For your demo, passwords are shown in plain text to verify the UPDATE works instantly.</small>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm" <?php echo !$user ? 'disabled' : ''; ?>>
                            <i class="fas fa-save me-2"></i> Save Changes
                        </button>
                    </form>
                </div>
            </div>
            <div class="text-center mt-3 text-secondary">
                <small>Staff ID: #<?php echo htmlspecialchars($user_id); ?> | Role: <?php echo htmlspecialchars($_SESSION['user_role'] ?? 'Unknown'); ?></small>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>