<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'] ?? 'Patient';

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $appointment_date = trim($_POST['appointment_date'] ?? '');
    $appointment_time = trim($_POST['appointment_time'] ?? '');
    $reason = trim($_POST['reason'] ?? '');

    if (empty($appointment_date) || empty($appointment_time) || empty($reason)) {
        $error = "Please complete all the required fields.";
    } elseif ($appointment_date < date('Y-m-d')) {
        $error = "Please select today or a future date.";
    } else {

        mysqli_begin_transaction($conn);

        try {
            // Get the next queue number for the selected date.
            $queue_sql = "
                SELECT COALESCE(MAX(queue_number), 0) + 1 AS next_queue
                FROM appointments
                WHERE appointment_date = ?
                FOR UPDATE
            ";

            $queue_stmt = mysqli_prepare($conn, $queue_sql);

            if (!$queue_stmt) {
                throw new Exception("Unable to calculate queue number.");
            }

            mysqli_stmt_bind_param($queue_stmt, "s", $appointment_date);
            mysqli_stmt_execute($queue_stmt);

            $queue_result = mysqli_stmt_get_result($queue_stmt);
            $queue_data = mysqli_fetch_assoc($queue_result);

            $queue_number = (int)$queue_data['next_queue'];

            mysqli_stmt_close($queue_stmt);

            // Save the appointment.
            $insert_sql = "
                INSERT INTO appointments
                (patient_id, appointment_date, appointment_time,
                 reason, queue_number)
                VALUES (?, ?, ?, ?, ?)
            ";

            $insert_stmt = mysqli_prepare($conn, $insert_sql);

            if (!$insert_stmt) {
                throw new Exception("Unable to prepare appointment booking.");
            }

            mysqli_stmt_bind_param(
                $insert_stmt,
                "isssi",
                $user_id,
                $appointment_date,
                $appointment_time,
                $reason,
                $queue_number
            );

            if (!mysqli_stmt_execute($insert_stmt)) {
                throw new Exception("Unable to save your appointment.");
            }

            mysqli_stmt_close($insert_stmt);

            mysqli_commit($conn);

            $success = "Your appointment has been booked successfully. Your queue number is " .
                       str_pad((string)$queue_number, 3, '0', STR_PAD_LEFT) . ".";

        } catch (Exception $e) {
            mysqli_rollback($conn);
            $error = $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Book Appointment | ClinicCare</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --background: #EAF1F4;
            --sidebar: #27313B;
            --card: #303943;
            --teal: #00766F;
            --teal-light: #15968B;
            --heading: #202A35;
            --secondary: #657581;
            --border: #D4DEE4;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: var(--background);
            color: var(--heading);
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--sidebar);
            padding: 25px 18px;
            color: white;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 40px;
            padding-left: 8px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            background: var(--teal);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .brand h3 {
            font-size: 22px;
            font-weight: 800;
            margin: 0;
            color: white;
        }

        .sidebar nav {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .nav-link {
            color: #D7E0E5;
            text-decoration: none;
            padding: 13px 14px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            gap: 13px;
            font-size: 14px;
            transition: 0.3s;
        }

        .nav-link i {
            width: 19px;
            text-align: center;
        }

        .nav-link:hover,
        .nav-link.active {
            background: var(--teal);
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h2 {
            font-size: 26px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .page-heading p {
            color: var(--secondary);
            font-size: 14px;
        }

        .booking-card {
            max-width: 850px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 30px;
        }

        .booking-card h3 {
            font-size: 21px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .booking-description {
            color: var(--secondary);
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-label {
            font-size: 14px;
            font-weight: 700;
            color: var(--heading);
            margin-bottom: 8px;
        }

        .form-control {
            padding: 12px 14px;
            border: 1px solid #C8D4DA;
            border-radius: 9px;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 3px rgba(0,118,111,0.12);
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .submit-btn {
            background: var(--teal);
            color: white;
            border: none;
            border-radius: 9px;
            padding: 13px 22px;
            font-size: 14px;
            font-weight: 800;
            transition: 0.3s;
        }

        .submit-btn:hover {
            background: var(--teal-light);
        }

        .alert {
            border-radius: 10px;
            font-size: 14px;
        }

        .alert-success {
            background: #E4F6EA;
            color: #23834A;
            border-color: #B9E5C7;
        }

        .alert-danger {
            background: #FDE8E8;
            color: #C83D3D;
            border-color: #F4C2C2;
        }

        .booking-note {
            background: #EAF4F3;
            color: #17645F;
            border-radius: 10px;
            padding: 15px;
            margin-top: 22px;
            font-size: 13px;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .booking-card {
                padding: 22px;
            }
        }
        .main-content {
    margin-left: 250px;
    padding: 30px;
    min-height: 100vh;
}

.page-heading {
    text-align: center;
}

.booking-card {
    width: 100%;
    max-width: 750px;
    margin: 25px auto;
}
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon">
            <i class="fas fa-heart-pulse"></i>
        </div>
        <h3>ClinicCare</h3>
    </div>

    <nav>
        <a href="index.php" class="nav-link">
            <i class="fas fa-house"></i> Home
        </a>

        <a href="book.php" class="nav-link active">
            <i class="fas fa-calendar-plus"></i> Book Appointment
        </a>

        <a href="my_appointments.php" class="nav-link">
            <i class="fas fa-calendar-check"></i> My Appointments
        </a>

        <a href="services.php" class="nav-link">
            <i class="fas fa-stethoscope"></i> View Services
        </a>

        <a href="about.php" class="nav-link">
            <i class="fas fa-circle-info"></i> About ClinicCare
        </a>

        <a href="dashboard.php" class="nav-link">
            <i class="fas fa-gauge"></i> Dashboard
        </a>

        <a href="logout.php" class="nav-link">
            <i class="fas fa-right-from-bracket"></i> Logout
        </a>
    </nav>

</aside>


<main class="main-content">

    <div class="page-heading">
        <h2>Book an Appointment</h2>
        <p>Schedule your clinic visit with ease.</p>
    </div>

    <div class="booking-card">

        <h3>Appointment Details</h3>

        <p class="booking-description">
            Hello, <?php echo htmlspecialchars($name); ?>.
            Please provide your appointment details below.
        </p>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                <i class="fas fa-circle-check me-2"></i>
                <?php echo htmlspecialchars($success); ?>
                <br>
                <a href="my_appointments.php" class="alert-link">
                    View your appointments
                </a>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <i class="fas fa-circle-exclamation me-2"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="book.php">

            <div class="mb-4">
                <label for="appointment_date" class="form-label">
                    Appointment Date
                </label>

                <input
                    type="date"
                    name="appointment_date"
                    id="appointment_date"
                    class="form-control"
                    min="<?php echo date('Y-m-d'); ?>"
                    value="<?php echo htmlspecialchars($_POST['appointment_date'] ?? ''); ?>"
                    required
                >
            </div>

            <div class="mb-4">
                <label for="appointment_time" class="form-label">
                    Appointment Time
                </label>

                <input
                    type="time"
                    name="appointment_time"
                    id="appointment_time"
                    class="form-control"
                    value="<?php echo htmlspecialchars($_POST['appointment_time'] ?? ''); ?>"
                    required
                >
            </div>

            <div class="mb-4">
                <label for="reason" class="form-label">
                    Reason for Appointment
                </label>

                <textarea
                    name="reason"
                    id="reason"
                    class="form-control"
                    placeholder="Briefly explain the reason for your visit..."
                    required
                ><?php echo htmlspecialchars($_POST['reason'] ?? ''); ?></textarea>
            </div>

            <button type="submit" class="submit-btn">
                <i class="fas fa-calendar-check me-2"></i>
                Confirm Appointment
            </button>

        </form>

        <div class="booking-note">
            <i class="fas fa-circle-info me-2"></i>
            Your queue number will be assigned automatically after
            a successful booking.
        </div>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>