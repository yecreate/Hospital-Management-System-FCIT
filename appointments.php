<?php 
require_once 'includes/auth.php'; 
require_once 'includes/db.php'; 
include 'includes/header.php'; 

// Fetch Doctors and Rooms for the Edit Modal dropdowns
$doctors = $pdo->query("SELECT Doctor_ID, Fname, Lname FROM Staff WHERE Role = 'Doctor'")->fetchAll();
$rooms = $pdo->query("SELECT Room_ID, Room_Type FROM Room")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2 text-primary"><i class="fa-solid fa-calendar-check me-2"></i> Appointment Schedule</h1>
    <a href="add_appointment.php" class="btn btn-primary shadow-sm"><i class="fa-solid fa-plus me-1"></i> Book Appointment</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Date & Time</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Room</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Use LEFT JOIN so the row doesn't disappear if a relation is missing
                    $sql = "SELECT a.*, p.Fname as PFname, p.Lname as PLname, 
                                   s.Fname as DFname, s.Lname as DLname, r.Room_Type
                            FROM Appointment a
                            JOIN Patient p ON a.Patient_ID = p.Patient_ID
                            LEFT JOIN Staff s ON a.Doctor_ID = s.Doctor_ID
                            LEFT JOIN Room r ON a.Room_ID = r.Room_ID
                            ORDER BY a.Date DESC, a.Time DESC";
                    $stmt = $pdo->query($sql);

                    while ($row = $stmt->fetch()) {
                        $statusClass = ($row['Status'] == 'Completed') ? 'bg-success' : (($row['Status'] == 'Cancelled') ? 'bg-danger' : 'bg-primary');

                        echo "<tr>
                                <td>#{$row['Appointment_ID']}</td>
                                <td>
                                    <div class='fw-bold'>" . date('M d, Y', strtotime($row['Date'])) . "</div>
                                    <small class='text-muted'><i class='fa-regular fa-clock me-1'></i>" . date('h:i A', strtotime($row['Time'])) . "</small>
                                </td>
                                <td>{$row['PFname']} {$row['PLname']}</td>
                                <td>" . ($row['DFname'] ? "Dr. {$row['DFname']} {$row['DLname']}" : "<span class='text-muted'>Unassigned</span>") . "</td>
                                <td>" . ($row['Room_ID'] ? "Room {$row['Room_ID']} ({$row['Room_Type']})" : "<span class='text-muted'>No Room</span>") . "</td>
                                <td><span class='badge $statusClass'>{$row['Status']}</span></td>
                                <td>
                                    <a href='complete_appointment.php?id={$row['Appointment_ID']}' class='btn btn-sm btn-outline-success' title='Done'>
                                        <i class='fa-solid fa-check'></i>
                                    </a>
                                    <button class='btn btn-sm btn-outline-primary' onclick='editAppt(" . htmlspecialchars(json_encode($row)) . ")' title='Edit'>
                                        <i class='fa-solid fa-pen'></i>
                                    </button>
                                    <a href='delete_appointment.php?id={$row['Appointment_ID']}' class='btn btn-sm btn-outline-danger' onclick='return confirm(\"Delete this appointment?\")' title='Delete'>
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

<div class="modal fade" id="editApptModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="update_appointment.php" method="POST" class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Edit Appointment</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="edit_appt_id">
                <div class="mb-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" id="edit_appt_date" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Time</label>
                    <input type="time" name="time" id="edit_appt_time" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Assign Doctor</label>
                    <select name="doctor_id" id="edit_appt_doctor" class="form-select" required>
                        <?php foreach($doctors as $doc): ?>
                            <option value="<?= $doc['Doctor_ID'] ?>">Dr. <?= $doc['Fname'] . " " . $doc['Lname'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Assign Room</label>
                    <select name="room_id" id="edit_appt_room" class="form-select" required>
                        <?php foreach($rooms as $room): ?>
                            <option value="<?= $room['Room_ID'] ?>">Room <?= $room['Room_ID'] ?> (<?= $room['Room_Type'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" id="edit_appt_status" class="form-select">
                        <option value="Scheduled">Scheduled</option>
                        <option value="Completed">Completed</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Appointment</button>
            </div>
        </form>
    </div>
</div>

<script>
function editAppt(data) {
    document.getElementById('edit_appt_id').value = data.Appointment_ID;
    document.getElementById('edit_appt_date').value = data.Date;
    document.getElementById('edit_appt_time').value = data.Time;
    document.getElementById('edit_appt_doctor').value = data.Doctor_ID;
    document.getElementById('edit_appt_room').value = data.Room_ID;
    document.getElementById('edit_appt_status').value = data.Status;
    new bootstrap.Modal(document.getElementById('editApptModal')).show();
}
</script>

<?php include 'includes/footer.php'; ?>