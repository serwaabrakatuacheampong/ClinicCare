<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: dashboard.php');
    exit();
}

// Protect status changes against cross-site request forgery.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = '';
$message_type = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    $appointment_id = filter_input(INPUT_POST, 'appointment_id', FILTER_VALIDATE_INT);
    $status = $_POST['status'] ?? '';
    $allowed_statuses = ['Booked', 'Waiting', 'In Consultation', 'Completed', 'Cancelled'];

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $message = 'Your session could not be verified. Please refresh and try again.';
        $message_type = 'danger';
    } elseif (!$appointment_id || !in_array($status, $allowed_statuses, true)) {
        $message = 'Invalid appointment information.';
        $message_type = 'danger';
    } else {
        $update = mysqli_prepare($conn, 'UPDATE appointments SET status = ? WHERE id = ?');
        if ($update) {
            mysqli_stmt_bind_param($update, 'si', $status, $appointment_id);
            if (mysqli_stmt_execute($update) && mysqli_stmt_affected_rows($update) >= 0) {
                $message = 'Appointment status updated.';
            } else {
                $message = 'Could not update the appointment status.';
                $message_type = 'danger';
            }
            mysqli_stmt_close($update);
        } else {
            $message = 'Could not prepare the status update.';
            $message_type = 'danger';
        }
    }
}

// Admin overview counts all appointments, not just the logged-in user's.
$count_result = mysqli_query($conn, "SELECT
    COUNT(*) AS total,
    SUM(appointment_date = CURDATE()) AS today_total,
    SUM(status = 'Waiting') AS waiting_total,
    SUM(status = 'Completed') AS completed_total
    FROM appointments");
$counts = $count_result ? mysqli_fetch_assoc($count_result) : [];

$sql = "SELECT a.id, a.appointment_date, a.appointment_time, a.queue_number,
               a.reason, a.status, u.name AS patient_name, u.email, u.phone
        FROM appointments a
        INNER JOIN users u ON a.patient_id = u.id
        ORDER BY a.appointment_date DESC, a.appointment_time DESC, a.queue_number ASC";
$result = mysqli_query($conn, $sql);
if (!$result) {
    die('Unable to retrieve appointments. Please check the appointments and users table structure.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | ClinicCare</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root{--navy:#27313B;--teal:#00766F;--bg:#EAF1F4}body{background:var(--bg);font-family:Arial,sans-serif;color:#202a35}.navbar{background:var(--navy)}.page-wrap{max-width:1250px}.stat-card,.table-card{background:#fff;border:1px solid #d4dee4;border-radius:14px;padding:20px;box-shadow:0 4px 14px rgba(20,40,50,.05)}.stat-number{font-size:28px;font-weight:700;color:var(--teal)}.table thead th{white-space:nowrap;background:#f4f7f8}.status-form{min-width:185px}.brand{color:#fff;text-decoration:none;font-weight:700}.btn-teal{background:var(--teal);color:white}.btn-teal:hover{background:#005f59;color:white}
</style>
</head>
<body>
<nav class="navbar navbar-dark"><div class="container-fluid page-wrap"><a class="brand" href="admin_dashboard.php">ClinicCare · Admin</a><div class="d-flex align-items-center gap-3 text-white"><span>Welcome, <?= htmlspecialchars($_SESSION['name'] ?? 'Administrator') ?></span><a class="btn btn-outline-light btn-sm" href="staff_queue.php">Today's Queue</a><a class="btn btn-light btn-sm" href="logout.php">Logout</a></div></div></nav>
<main class="container page-wrap py-4">
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4"><div><h2 class="mb-1">Administrator Dashboard</h2><p class="text-muted mb-0">View and manage appointments booked by all patients.</p></div><span class="badge text-bg-secondary">All patients</span></div>
<?php if ($message !== ''): ?><div class="alert alert-<?= htmlspecialchars($message_type) ?>"><?= htmlspecialchars($message) ?></div><?php endif; ?>
<div class="row g-3 mb-4">
<div class="col-6 col-lg-3"><div class="stat-card"><div class="text-muted">Total appointments</div><div class="stat-number"><?= (int)($counts['total'] ?? 0) ?></div></div></div>
<div class="col-6 col-lg-3"><div class="stat-card"><div class="text-muted">Today's appointments</div><div class="stat-number"><?= (int)($counts['today_total'] ?? 0) ?></div></div></div>
<div class="col-6 col-lg-3"><div class="stat-card"><div class="text-muted">Waiting</div><div class="stat-number"><?= (int)($counts['waiting_total'] ?? 0) ?></div></div></div>
<div class="col-6 col-lg-3"><div class="stat-card"><div class="text-muted">Completed</div><div class="stat-number"><?= (int)($counts['completed_total'] ?? 0) ?></div></div></div>
</div>
<div class="table-card"><div class="d-flex flex-wrap justify-content-between align-items-center mb-3"><h5 class="mb-0">All Patient Appointments</h5><span class="text-muted small">Newest appointments appear first</span></div>
<div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>Queue</th><th>Patient</th><th>Contact</th><th>Date</th><th>Time</th><th>Reason</th><th>Status</th><th>Update status</th></tr></thead><tbody>
<?php if (mysqli_num_rows($result) > 0): while ($row = mysqli_fetch_assoc($result)): ?>
<tr><td class="fw-bold">Q<?= str_pad((string)$row['queue_number'], 3, '0', STR_PAD_LEFT) ?></td><td><?= htmlspecialchars($row['patient_name']) ?></td><td><div><?= htmlspecialchars($row['phone'] ?? '') ?></div><small class="text-muted"><?= htmlspecialchars($row['email'] ?? '') ?></small></td><td><?= htmlspecialchars($row['appointment_date']) ?></td><td><?= htmlspecialchars($row['appointment_time']) ?></td><td><?= htmlspecialchars($row['reason']) ?></td><td><span class="badge text-bg-secondary"><?= htmlspecialchars($row['status']) ?></span></td><td><form method="POST" class="status-form d-flex gap-2"><input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"><input type="hidden" name="appointment_id" value="<?= (int)$row['id'] ?>"><select name="status" class="form-select form-select-sm"><option value="Booked" <?= $row['status']==='Booked'?'selected':'' ?>>Booked</option><option value="Waiting" <?= $row['status']==='Waiting'?'selected':'' ?>>Waiting</option><option value="In Consultation" <?= $row['status']==='In Consultation'?'selected':'' ?>>In Consultation</option><option value="Completed" <?= $row['status']==='Completed'?'selected':'' ?>>Completed</option><option value="Cancelled" <?= $row['status']==='Cancelled'?'selected':'' ?>>Cancelled</option></select><button class="btn btn-teal btn-sm" type="submit">Save</button></form></td></tr>
<?php endwhile; else: ?><tr><td colspan="8" class="text-center text-muted py-4">No appointments have been booked yet.</td></tr><?php endif; ?>
</tbody></table></div></div>
</main>
</body>
</html>
