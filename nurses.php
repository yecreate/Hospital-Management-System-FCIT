<?php require_once 'includes/auth.php'; ?>
<?php 
require_once 'includes/db.php'; 
include 'includes/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2 text-primary"><i class="fa-solid fa-user-nurse me-2"></i> Nursing Staff</h1>
    <a href="add_nurse.php" class="btn btn-primary shadow-sm">Add New Nurse</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Nurse ID</th>
                    <th>Full Name</th>
                    <th>Phone</th>
                    <th>Department</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT n.*, d.Name as DeptName FROM Nurse n 
                        JOIN Department d ON n.Department_ID = d.Department_ID";
                $stmt = $pdo->query($sql);
                while ($row = $stmt->fetch()) {
                    echo "<tr>
                            <td>{$row['Nurse_ID']}</td>
                            <td>{$row['Fname']} {$row['Lname']}</td>
                            <td>{$row['Phone']}</td>
                            <td>{$row['DeptName']}</td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>