<?php
session_start();

$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['name'] ?? '';

$dashboardLink = $isLoggedIn ? 'dashboard.php' : 'login.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ClinicCare | Clinic Appointment and Queue System</title>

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
            --text: #FFFFFF;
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
            width: 250px;
            height: 100vh;
            background: var(--sidebar);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 18px;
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
            justify-content: center;
            align-items: center;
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
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .topbar h2 {
            font-size: 25px;
            font-weight: 800;
            margin: 0;
        }

        .topbar p {
            color: var(--secondary);
            margin: 5px 0 0;
            font-size: 14px;
        }

        /* WELCOME BOARD */

        .welcome-board {
            background: linear-gradient(120deg, #006B65, #15968B);
            color: white;
            border-radius: 22px;
            padding: 30px 35px;
            margin-bottom: 35px;
            position: relative;
            overflow: hidden;
            max-width: 100%;
        }

        .welcome-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.17);
            padding: 8px 15px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.5px;
            margin-bottom: 17px;
        }

        .welcome-board h1 {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 10px;
            line-height: 1.3;
        }

        .welcome-board p {
            font-size: 15px;
            line-height: 1.7;
            max-width: 650px;
            margin-bottom: 20px;
            color: #F0FAF8;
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

        /* WHAT WE OFFER */

        .section-heading {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 22px;
            color: var(--heading);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .feature-card {
            background: var(--card);
            color: white;
            border-radius: 17px;
            padding: 24px 20px;
            min-height: 210px;
            transition: 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .feature-icon {
            width: 55px;
            height: 55px;
            background: #E3F2EF;
            color: var(--teal);
            border-radius: 13px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 23px;
            margin-bottom: 18px;
        }

        .feature-card h4 {
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .feature-card p {
            font-size: 13px;
            color: #D4DEE4;
            line-height: 1.6;
            margin-bottom: 0;
        }

        /* ABOUT SECTION */

        .about-section {
            background: white;
            border: 1px solid var(--border);
            border-radius: 17px;
            padding: 28px;
            margin-bottom: 30px;
        }

        .about-section h2 {
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 13px;
        }

        .about-section p {
            color: #586773;
            line-height: 1.8;
            font-size: 14px;
            margin-bottom: 0;
        }

        /* FOOTER */

        footer {
            text-align: center;
            padding: 20px 10px;
            color: var(--secondary);
            font-size: 13px;
            border-top: 1px solid var(--border);
        }

        /* RESPONSIVE DESIGN */

        @media (max-width: 1100px) {
            .features-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .sidebar nav {
                gap: 5px;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .welcome-board {
                padding: 25px 22px;
            }

            .welcome-board h1 {
                font-size: 26px;
            }

            .features-grid {
                grid-template-columns: 1fr;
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

        <a href="index.php" class="nav-link active">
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

        <a href="#about" class="nav-link">
            <i class="fas fa-circle-info"></i>
            About ClinicCare
        </a>

        <a href="<?= htmlspecialchars($dashboardLink) ?>" class="nav-link">
            <i class="fas fa-gauge"></i>
            Dashboard
        </a>

        <?php if ($isLoggedIn): ?>

            <a href="logout.php" class="nav-link">
                <i class="fas fa-right-from-bracket"></i>
                Logout
            </a>

        <?php else: ?>

            <a href="login.php" class="nav-link">
                <i class="fas fa-user"></i>
                Login / Register
            </a>

        <?php endif; ?>

    </nav>

</aside>


<!-- MAIN CONTENT -->

<main class="main-content">

    <!-- TOP BAR -->

    <div class="topbar">

        <div>
            <h2>Welcome to ClinicCare</h2>
            <p>Your healthcare appointment partner</p>
        </div>

    </div>


    <!-- WELCOME BOARD -->

    <section class="welcome-board">

        <div class="welcome-label">
            <i class="fas fa-heart"></i>
            YOUR HEALTHCARE, MADE EASIER
        </div>

        <h1>
            Welcome to ClinicCare!
        </h1>

        <p>
            Book appointments, track your queue and receive SMS updates
            — all in one place. Your health matters to us.
        </p>

        <a href="book.php" class="welcome-btn">
            <i class="fas fa-calendar-plus me-2"></i>
            Book Appointment
        </a>

    </section>


    <!-- WHAT WE OFFER -->

    <section>

        <h2 class="section-heading">What We Offer</h2>

        <div class="features-grid">

            <div class="feature-card">

                <div class="feature-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>

                <h4>Appointment Booking</h4>

                <p>
                    Book your clinic appointments easily and conveniently
                    without unnecessary waiting.
                </p>

            </div>


            <div class="feature-card">

                <div class="feature-icon">
                    <i class="fas fa-users"></i>
                </div>

                <h4>Queue Management</h4>

                <p>
                    Receive your queue number and keep track of your
                    appointment progress.
                </p>

            </div>


            <div class="feature-card">

                <div class="feature-icon">
                    <i class="fas fa-comment-alt"></i>
                </div>

                <h4>SMS Notifications</h4>

                <p>
                    Receive important SMS updates about your appointments
                    and queue information.
                </p>

            </div>


            <div class="feature-card">

                <div class="feature-icon">
                    <i class="fas fa-heart-pulse"></i>
                </div>

                <h4>Quality Care</h4>

                <p>
                    ClinicCare helps make your healthcare appointment
                    experience easier and more organised.
                </p>

            </div>

        </div>

    </section>


    <!-- ABOUT CLINICCARE -->

    <section class="about-section" id="about">

        <h2>About ClinicCare</h2>

        <p>
            ClinicCare is a clinic appointment and queue management system
            designed to make the appointment process easier for patients.
            It allows patients to book appointments, receive queue numbers
            and get important SMS notifications. Our goal is to improve
            convenience and help make clinic visits more organised.
        </p>

    </section>


    <!-- FOOTER -->

    <footer>
        &copy; 2026 ClinicCare. All Rights Reserved.
    </footer>

</main>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>