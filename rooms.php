<?php require_once 'includes/auth.php'; ?>
<?php 
require_once 'includes/db.php'; 
include 'includes/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2 text-primary"><i class="fa-solid fa-door-open me-2"></i> Ward & Room Management</h1>
    <a href="add_room.php" class="btn btn-primary shadow-sm"><i class="fa-solid fa-plus me-1"></i> Add New Room</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Room ID</th>
                        <th>Type</th>
                        <th>Extension</th>
                        <th>Assigned Doctor</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // JOIN with Staff (Doctor) table to see the room's lead physician
                    $sql = "SELECT r.*, s.Fname, s.Lname 
                            FROM Room r 
                            LEFT JOIN Staff s ON r.Doctor_ID = s.Doctor_ID";
                    $stmt = $pdo->query($sql);

                    while ($row = $stmt->fetch()) {
                        // Professional Status Badges
                        $statusClass = 'bg-secondary';
                        if ($row['Status'] == 'Available') $statusClass = 'bg-success';
                        if ($row['Status'] == 'Occupied') $statusClass = 'bg-danger';
                        if ($row['Status'] == 'Under Maintenance') $statusClass = 'bg-warning text-dark';

                        echo "<tr>
                                <td><strong>#{$row['Room_ID']}</strong></td>
                                <td>{$row['Room_Type']}</td>
                                <td><i class='fa-solid fa-phone-volume me-2 text-muted'></i>{$row['Phone']}</td>
                                <td>" . ($row['Fname'] ? "Dr. {$row['Fname']} {$row['Lname']}" : "Unassigned") . "</td>
                                <td><span class='badge $statusClass'>{$row['Status']}</span></td>
                                <td>
                                    <button class='btn btn-sm btn-outline-primary'><i class='fa-solid fa-wrench'></i></button>
                                </td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>