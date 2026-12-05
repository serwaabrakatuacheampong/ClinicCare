<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$userName = $_SESSION['name'] ?? 'Patient';

$message = "";
$messageType = "";

/* CANCEL APPOINTMENT */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_appointment'])) {

    $appointment_id = filter_var($_POST['appointment_id'] ?? '', FILTER_VALIDATE_INT);

    if ($appointment_id) {

        $cancel_sql = "UPDATE appointments
                       SET status = 'Cancelled'
                       WHERE id = ?
                       AND patient_id = ?
                       AND status IN ('Booked', 'Waiting')";

        $cancel_stmt = mysqli_prepare($conn, $cancel_sql);

        if ($cancel_stmt) {
            mysqli_stmt_bind_param($cancel_stmt, "ii", $appointment_id, $user_id);

            if (mysqli_stmt_execute($cancel_stmt) && mysqli_stmt_affected_rows($cancel_stmt) > 0) {
                $message = "Your appointment has been cancelled successfully.";
                $messageType = "success";
            } else {
                $message = "This appointment cannot be cancelled. It may already have been updated.";
                $messageType = "warning";
            }

            mysqli_stmt_close($cancel_stmt);
        } else {
            $message = "Unable to process your request. Please try again.";
            $messageType = "danger";
        }

    } else {
        $message = "Invalid appointment selected.";
        $messageType = "danger";
    }
}


/* FETCH PATIENT APPOINTMENTS */
$sql = "SELECT id, appointment_date, appointment_time, reason,
               queue_number, status
        FROM appointments
        WHERE patient_id = ?
        ORDER BY appointment_date DESC, appointment_time DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$totalAppointments = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Appointments | ClinicCare</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #EAF1F4;
            color: #27313B;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #27313B;
            padding: 25px 15px;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px;
            margin-bottom: 35px;
            color: white;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            background: #00766F;
            border-radius: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 20px;
        }

        .brand h4 {
            font-weight: bold;
            margin: 0;
            font-size: 21px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #D5DEE3;
            text-decoration: none;
            padding: 13px 15px;
            margin-bottom: 8px;
            border-radius: 9px;
            font-size: 14px;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #00766F;
            color: white;
        }

        .sidebar a i {
            width: 20px;
            text-align: center;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 250px;
            padding: 30px 40px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .topbar h5 {
            font-weight: bold;
            margin: 0;
        }

        .user-info {
            background: white;
            padding: 9px 16px;
            border-radius: 30px;
            font-size: 14px;
        }

        .user-info i {
            color: #00766F;
            margin-right: 7px;
        }

        /* PAGE INTRODUCTION */
        .page-banner {
            background: white;
            border-radius: 16px;
            padding: 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            border-left: 5px solid #00766F;
            margin-bottom: 25px;
        }

        .page-banner h1 {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .page-banner p {
            color: #71808A;
            font-size: 14px;
            margin: 0;
        }

        .banner-icon {
            width: 65px;
            height: 65px;
            min-width: 65px;
            background: #DCECEB;
            color: #00766F;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 16px;
            font-size: 27px;
        }

        /* APPOINTMENT COUNT */
        .appointment-summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #27313B;
            color: white;
            border-radius: 14px;
            padding: 20px 25px;
            margin-bottom: 25px;
        }

        .summary-label {
            font-size: 13px;
            color: #D5DEE3;
            margin-bottom: 5px;
        }

        .summary-number {
            font-size: 27px;
            font-weight: bold;
        }

        .summary-icon {
            font-size: 30px;
            color: #20B5A5;
        }

        /* APPOINTMENT LIST */
        .appointment-section {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(39,49,59,0.04);
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 10px;
        }

        .section-heading h3 {
            font-size: 19px;
            font-weight: bold;
            margin: 0;
        }

        .section-heading span {
            font-size: 12px;
            color: #71808A;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 720px;
        }

        thead {
            background: #EAF1F4;
        }

        th {
            color: #52616A;
            font-size: 12px;
            font-weight: bold;
            padding: 15px 12px;
            text-align: left;
            white-space: nowrap;
        }

        td {
            padding: 17px 12px;
            font-size: 13px;
            border-bottom: 1px solid #EDF1F3;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #F7FAFA;
        }

        .queue-number {
            display: inline-block;
            background: #DCECEB;
            color: #00766F;
            padding: 7px 12px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 13px;
        }

        /* STATUS BADGES */
        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status-booked {
            background: #DCEBFA;
            color: #2563A6;
        }

        .status-waiting {
            background: #FFF2CC;
            color: #9A6A00;
        }

        .status-in-consultation {
            background: #E9DDF8;
            color: #7040A0;
        }

        .status-completed {
            background: #D9F2E5;
            color: #187448;
        }

        .status-cancelled {
            background: #FBE0E0;
            color: #B42323;
        }

        .cancel-btn {
            border: 1px solid #E8BABA;
            background: white;
            color: #B42323;
            border-radius: 7px;
            padding: 7px 10px;
            font-size: 11px;
            transition: 0.3s;
        }

        .cancel-btn:hover {
            background: #B42323;
            color: white;
        }

        .cancel-disabled {
            color: #9AA4AA;
            font-size: 12px;
        }

        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 55px 20px;
        }

        .empty-icon {
            width: 75px;
            height: 75px;
            margin: 0 auto 18px;
            border-radius: 50%;
            background: #DCECEB;
            color: #00766F;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
        }

        .empty-state h4 {
            font-weight: bold;
            font-size: 19px;
        }

        .empty-state p {
            color: #71808A;
            font-size: 14px;
        }

        .book-btn {
            display: inline-block;
            background: #00766F;
            color: white;
            text-decoration: none;
            padding: 11px 20px;
            border-radius: 8px;
            font-size: 13px;
            margin-top: 10px;
        }

        .book-btn:hover {
            background: #005F59;
            color: white;
        }

        .footer {
            text-align: center;
            padding: 25px 0 5px;
            color: #7B8991;
            font-size: 12px;
        }

        /* RESPONSIVE */
        @media (max-width: 650px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .sidebar a {
                display: inline-flex;
                margin: 3px;
                padding: 10px;
            }

            .brand {
                margin-bottom: 15px;
            }

            .main-content {
                margin-left: 0;
                padding: 18px;
            }

            .topbar {
                gap: 10px;
                flex-wrap: wrap;
            }

            .page-banner {
                padding: 20px;
            }

            .page-banner h1 {
                font-size: 21px;
            }

            .appointment-section {
                padding: 17px;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="brand">
        <div class="brand-icon">
            <i class="fas fa-heartbeat"></i>
        </div>
        <h4>ClinicCare</h4>
    </div>

    <a href="index.php">
        <i class="fas fa-home"></i> Home
    </a>

    <a href="book.php">
        <i class="fas fa-calendar-plus"></i> Book Appointment
    </a>

    <a href="my_appointments.php" class="active">
        <i class="fas fa-calendar-check"></i> My Appointments
    </a>

    <a href="services.php">
        <i class="fas fa-stethoscope"></i> View Services
    </a>

    <a href="about.php">
        <i class="fas fa-circle-info"></i> About ClinicCare
    </a>

    <a href="dashboard.php">
        <i class="fas fa-chart-line"></i> Dashboard
    </a>

    <a href="logout.php">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>

</div>


<!-- MAIN CONTENT -->
<div class="main-content">

    <div class="topbar">
        <h5>My Appointments</h5>

        <div class="user-info">
            <i class="fas fa-user-circle"></i>
            <?php echo htmlspecialchars($userName); ?>
        </div>
    </div>


    <!-- PAGE BANNER -->
    <section class="page-banner">

        <div>
            <h1>Your Appointment History</h1>

            <p>
                Keep track of your clinic visits, appointment details
                and queue numbers in one place.
            </p>
        </div>

        <div class="banner-icon">
            <i class="fas fa-calendar-check"></i>
        </div>

    </section>


    <!-- APPOINTMENT COUNT -->
    <section class="appointment-summary">

        <div>
            <div class="summary-label">Total Appointments</div>

            <div class="summary-number">
                <?php echo $totalAppointments; ?>
            </div>
        </div>

        <div class="summary-icon">
            <i class="fas fa-clipboard-list"></i>
        </div>

    </section>


    <!-- ALERT MESSAGE -->
    <?php if (!empty($message)): ?>

        <div class="alert alert-<?php echo htmlspecialchars($messageType); ?> alert-dismissible fade show" role="alert">

            <?php echo htmlspecialchars($message); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

        </div>

    <?php endif; ?>


    <!-- APPOINTMENTS TABLE -->
    <section class="appointment-section">

        <div class="section-heading">

            <h3>Appointment Records</h3>

            <span>
                Your personal appointment details
            </span>

        </div>


        <?php if ($totalAppointments > 0): ?>

            <div class="table-responsive">

                <table>

                    <thead>
                        <tr>
                            <th>DATE</th>
                            <th>TIME</th>
                            <th>REASON</th>
                            <th>QUEUE NO.</th>
                            <th>STATUS</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php while ($row = mysqli_fetch_assoc($result)): ?>

                        <?php
                            $status = $row['status'] ?? 'Booked';

                            $statusClass = 'status-booked';

                            switch ($status) {
                                case 'Waiting':
                                    $statusClass = 'status-waiting';
                                    break;

                                case 'In Consultation':
                                    $statusClass = 'status-in-consultation';
                                    break;

                                case 'Completed':
                                    $statusClass = 'status-completed';
                                    break;

                                case 'Cancelled':
                                    $statusClass = 'status-cancelled';
                                    break;
                            }

                            $queueNumber = str_pad(
                                (string)($row['queue_number'] ?? 0),
                                3,
                                '0',
                                STR_PAD_LEFT
                            );
                        ?>

                        <tr>

                            <td>
                                <?php echo htmlspecialchars($row['appointment_date']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['appointment_time']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['reason']); ?>
                            </td>

                            <td>
                                <span class="queue-number">
                                    #<?php echo htmlspecialchars($queueNumber); ?>
                                </span>
                            </td>

                            <td>
                                <span class="status <?php echo $statusClass; ?>">
                                    <?php echo htmlspecialchars($status); ?>
                                </span>
                            </td>

                            <td>

                                <?php if (in_array($status, ['Booked', 'Waiting'], true)): ?>

                                    <form method="POST"
                                          onsubmit="return confirm('Are you sure you want to cancel this appointment?');">

                                        <input type="hidden"
                                               name="appointment_id"
                                               value="<?php echo (int)$row['id']; ?>">

                                        <button type="submit"
                                                name="cancel_appointment"
                                                class="cancel-btn">

                                            <i class="fas fa-times"></i>
                                            Cancel

                                        </button>

                                    </form>

                                <?php else: ?>

                                    <span class="cancel-disabled">Not available</span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="empty-state">

                <div class="empty-icon">
                    <i class="fas fa-calendar-xmark"></i>
                </div>

                <h4>No Appointments Yet</h4>

                <p>
                    You have not booked any appointments.
                    Your appointment records will appear here.
                </p>

                <a href="book.php" class="book-btn">
                    <i class="fas fa-plus"></i>
                    Book an Appointment
                </a>

            </div>

        <?php endif; ?>

    </section>


    <div class="footer">
        &copy; 2026 ClinicCare. All Rights Reserved.
    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
?>