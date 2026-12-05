<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Administrators must use the all-patient administration dashboard.
if (($_SESSION['role'] ?? '') === 'admin') {
    header("Location: admin_dashboard.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'] ?? 'Patient';

/* TOTAL APPOINTMENTS */
$count_sql = "SELECT COUNT(*) AS total
              FROM appointments
              WHERE patient_id = ?";

$count_stmt = mysqli_prepare($conn, $count_sql);

if (!$count_stmt) {
    die("Unable to retrieve appointment count.");
}

mysqli_stmt_bind_param($count_stmt, "i", $user_id);
mysqli_stmt_execute($count_stmt);

$count_result = mysqli_stmt_get_result($count_stmt);
$count_data = mysqli_fetch_assoc($count_result);

$total_appointments = $count_data['total'] ?? 0;

mysqli_stmt_close($count_stmt);


/* RECENT APPOINTMENTS */
$sql = "SELECT appointment_date, appointment_time, reason,
               queue_number, status
        FROM appointments
        WHERE patient_id = ?
        ORDER BY appointment_date DESC, appointment_time DESC
        LIMIT 5";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Unable to retrieve appointments.");
}

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);


/* STATUS COLOUR */
function getStatusClass($status) {
    switch ($status) {
        case 'Booked':
            return 'status-booked';

        case 'Waiting':
            return 'status-waiting';

        case 'In Consultation':
            return 'status-consultation';

        case 'Completed':
            return 'status-completed';

        case 'Cancelled':
            return 'status-cancelled';

        default:
            return 'status-booked';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | ClinicCare</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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

        /* SIDEBAR */

        .sidebar {
            width: 260px;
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

        /* MAIN CONTENT */

        .main-content {
            margin-left: 260px;
            padding: 30px;
        }

        .topbar {
            margin-bottom: 25px;
        }

        .topbar h2 {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .topbar p {
            color: var(--secondary);
            font-size: 14px;
            margin: 0;
        }

        /* WELCOME BOARD */

        .welcome-board {
            background: linear-gradient(120deg, #006B65, #15968B);
            color: white;
            border-radius: 22px;
            padding: 30px 35px;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }

        .welcome-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.17);
            padding: 8px 15px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
            margin-bottom: 17px;
            letter-spacing: 0.5px;
        }

        .welcome-board h1 {
            font-size: 30px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .welcome-board p {
            font-size: 15px;
            line-height: 1.7;
            max-width: 650px;
            color: #F0FAF8;
            margin-bottom: 20px;
        }

        .welcome-btn {
            display: inline-block;
            background: #F4F2E9;
            color: #075B55;
            padding: 12px 23px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 800;
            font-size: 14px;
            transition: 0.3s;
        }

        .welcome-btn:hover {
            background: white;
            color: #004D48;
            transform: translateY(-2px);
        }

        /* DASHBOARD CARDS */

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
            margin-bottom: 35px;
        }

        .dashboard-card {
            background: var(--card);
            color: white;
            padding: 25px;
            border-radius: 17px;
            min-height: 170px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: 0.3s;
        }

        .dashboard-card:hover {
            transform: translateY(-4px);
        }

        .dashboard-card h4 {
            font-size: 16px;
            font-weight: 700;
            color: #DCE5E9;
            margin-bottom: 12px;
        }

        .dashboard-card h2 {
            font-size: 34px;
            font-weight: 800;
            margin: 0;
            color: white;
        }

        .dashboard-card p {
            color: #D4DEE4;
            font-size: 13px;
            margin-top: 8px;
            margin-bottom: 0;
        }

        .card-icon {
            width: 60px;
            height: 60px;
            background: #E3F2EF;
            color: var(--teal);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
        }

        .card-action {
            text-decoration: none;
            color: white;
            background: var(--teal);
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            display: inline-block;
            margin-top: 10px;
        }

        .card-action:hover {
            background: var(--teal-light);
            color: white;
        }

        /* RECENT APPOINTMENTS */

        .section-heading {
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .table-container {
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 22px;
            overflow-x: auto;
        }

        .table {
            margin-bottom: 0;
            vertical-align: middle;
            min-width: 650px;
        }

        .table thead th {
            background: #F0F5F7;
            color: #394955;
            font-size: 13px;
            font-weight: 800;
            padding: 14px;
            border-bottom: 1px solid var(--border);
        }

        .table tbody td {
            padding: 15px 14px;
            font-size: 13px;
            color: #45535D;
        }

        /* STATUS BADGES */

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status-booked {
            background: #FFF5D9;
            color: #D99400;
        }

        .status-waiting {
            background: #E4F0FF;
            color: #2878C7;
        }

        .status-consultation {
            background: #F0E8FF;
            color: #8050BD;
        }

        .status-completed {
            background: #E4F6EA;
            color: #23834A;
        }

        .status-cancelled {
            background: #FDE8E8;
            color: #C83D3D;
        }

        .view-all {
            display: inline-block;
            margin-top: 20px;
            color: var(--teal);
            font-size: 14px;
            font-weight: 800;
            text-decoration: none;
        }

        .view-all:hover {
            color: #00534D;
        }

        .empty-message {
            text-align: center;
            padding: 25px;
            color: var(--secondary);
            font-size: 14px;
        }

        /* RESPONSIVE DESIGN */

        @media (max-width: 900px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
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

            .welcome-board {
                padding: 25px 22px;
            }

            .welcome-board h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->

<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon">
            <i class="fas fa-heart-pulse"></i>
        </div>

        <h3>ClinicCare</h3>
    </div>

    <nav>

        <a href="index.php" class="nav-link">
            <i class="fas fa-house"></i>
            Home
        </a>

        <a href="book.php" class="nav-link">
            <i class="fas fa-calendar-plus"></i>
            Book Appointment
        </a>

        <a href="my_appointments.php" class="nav-link">
            <i class="fas fa-calendar-check"></i>
            My Appointments
        </a>

        <a href="services.php" class="nav-link">
            <i class="fas fa-stethoscope"></i>
            View Services
        </a>

        <a href="about.php" class="nav-link">
            <i class="fas fa-circle-info"></i>
            About ClinicCare
        </a>

        <a href="dashboard.php" class="nav-link active">
            <i class="fas fa-gauge"></i>
            Dashboard
        </a>

        <a href="logout.php" class="nav-link">
            <i class="fas fa-right-from-bracket"></i>
            Logout
        </a>

    </nav>

</aside>


<!-- MAIN CONTENT -->

<main class="main-content">

    <div class="topbar">
        <h2>Dashboard</h2>
        <p>Manage your clinic appointments in one place.</p>
    </div>


    <!-- WELCOME BOARD -->

    <section class="welcome-board">

        <div class="welcome-label">
            <i class="fas fa-heart"></i>
            YOUR HEALTHCARE, MADE EASIER
        </div>

        <h1>
            Welcome, <?php echo htmlspecialchars($name); ?>!
        </h1>

        <p>
            We're happy to have you here. Book your appointments
            and keep track of your clinic visits with ease.
        </p>

        <a href="book.php" class="welcome-btn">
            <i class="fas fa-calendar-plus me-2"></i>
            Book Appointment
        </a>

    </section>


    <!-- EXISTING DASHBOARD CARDS -->

    <div class="dashboard-grid">

        <div class="dashboard-card">

            <div>
                <h4>My Appointments</h4>

                <h2>
                    <?php echo (int)$total_appointments; ?>
                </h2>

                <p>Your total appointments</p>
            </div>

            <div class="card-icon">
                <i class="fas fa-calendar-check"></i>
            </div>

        </div>


        <div class="dashboard-card">

            <div>
                <h4>Book a Visit</h4>

                <p>
                    Schedule your next clinic appointment
                    conveniently.
                </p>

                <a href="book.php" class="card-action">
                    Book Now
                    <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="card-icon">
                <i class="fas fa-calendar-plus"></i>
            </div>

        </div>

    </div>


    <!-- RECENT APPOINTMENTS -->

    <section>

        <h3 class="section-heading">Recent Appointments</h3>

        <div class="table-container">

            <table class="table">

                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Reason</th>
                        <th>Queue Number</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (mysqli_num_rows($result) > 0): ?>

                    <?php while ($appointment = mysqli_fetch_assoc($result)): ?>

                        <tr>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    date('d M Y', strtotime($appointment['appointment_date']))
                                );
                                ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    date('h:i A', strtotime($appointment['appointment_time']))
                                );
                                ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($appointment['reason']); ?>
                            </td>

                            <td>
                                <strong>
                                    <?php
                                    echo str_pad(
                                        (string)$appointment['queue_number'],
                                        3,
                                        '0',
                                        STR_PAD_LEFT
                                    );
                                    ?>
                                </strong>
                            </td>

                            <td>
                                <span class="status-badge <?php
                                    echo getStatusClass($appointment['status']);
                                ?>">
                                    <?php echo htmlspecialchars($appointment['status']); ?>
                                </span>
                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" class="empty-message">
                            You have no appointments yet.
                            <br>
                            <a href="book.php" class="view-all">
                                Book your first appointment
                            </a>
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

            <a href="my_appointments.php" class="view-all">
                View All Appointments
                <i class="fas fa-arrow-right ms-1"></i>
            </a>

        </div>

    </section>

</main>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
?>