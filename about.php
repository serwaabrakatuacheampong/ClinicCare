<?php
session_start();

$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['name'] ?? 'Guest';
$dashboardLink = $isLoggedIn ? 'dashboard.php' : 'login.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About ClinicCare</title>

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
            margin-bottom: 28px;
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

        /* ABOUT INTRODUCTION */
        .about-hero {
            background: linear-gradient(120deg, #00766F, #15968B);
            border-radius: 18px;
            padding: 45px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
            overflow: hidden;
            margin-bottom: 30px;
        }

        .hero-text {
            max-width: 650px;
        }

        .hero-label {
            display: inline-block;
            background: rgba(255,255,255,0.16);
            padding: 7px 14px;
            border-radius: 20px;
            font-size: 11px;
            letter-spacing: 1.5px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .about-hero h1 {
            font-size: 35px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .about-hero p {
            font-size: 15px;
            line-height: 1.8;
            margin: 0;
            color: #E9FFFF;
        }

        .hero-icon {
            width: 125px;
            height: 125px;
            min-width: 125px;
            border-radius: 50%;
            background: rgba(255,255,255,0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 55px;
        }

        /* WHO WE ARE */
        .about-intro {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 22px;
            margin-bottom: 30px;
        }

        .intro-card {
            background: white;
            border-radius: 15px;
            padding: 27px;
            box-shadow: 0 4px 15px rgba(39,49,59,0.04);
        }

        .section-label {
            color: #00766F;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1.5px;
            margin-bottom: 9px;
        }

        .intro-card h2 {
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 13px;
        }

        .intro-card p {
            color: #64717A;
            font-size: 14px;
            line-height: 1.9;
            margin-bottom: 0;
        }

        .intro-highlight {
            background: #DCECEB;
            border-radius: 15px;
            padding: 27px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .intro-highlight i {
            color: #00766F;
            font-size: 30px;
            margin-bottom: 15px;
        }

        .intro-highlight h3 {
            font-size: 19px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .intro-highlight p {
            font-size: 14px;
            line-height: 1.8;
            color: #52616A;
            margin: 0;
        }

        /* MISSION AND VISION */
        .section-heading {
            text-align: center;
            margin: 35px 0 20px;
        }

        .section-heading h2 {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .section-heading p {
            color: #71808A;
            font-size: 14px;
        }

        .purpose-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        .purpose-card {
            background: white;
            border-radius: 15px;
            padding: 27px;
            border-left: 5px solid #00766F;
            box-shadow: 0 4px 15px rgba(39,49,59,0.04);
        }

        .purpose-icon {
            width: 48px;
            height: 48px;
            border-radius: 13px;
            background: #DCECEB;
            color: #00766F;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            margin-bottom: 17px;
        }

        .purpose-card h3 {
            font-size: 19px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .purpose-card p {
            color: #64717A;
            font-size: 14px;
            line-height: 1.8;
            margin: 0;
        }

        /* CORE VALUES */
        .values-section {
            margin-top: 40px;
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .value-card {
            background: #DCECEB;
            border-radius: 13px;
            padding: 22px 15px;
            text-align: center;
        }

        .value-card i {
            color: #00766F;
            font-size: 25px;
            margin-bottom: 13px;
        }

        .value-card h4 {
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .value-card p {
            color: #64717A;
            font-size: 12px;
            line-height: 1.7;
            margin: 0;
        }

        /* CLOSING MESSAGE */
        .closing-message {
            margin-top: 35px;
            background: #27313B;
            border-radius: 15px;
            padding: 28px;
            text-align: center;
            color: white;
        }

        .closing-message i {
            color: #20B5A5;
            font-size: 25px;
            margin-bottom: 12px;
        }

        .closing-message h3 {
            font-size: 21px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .closing-message p {
            color: #D5DEE3;
            font-size: 14px;
            margin: 0;
        }

        .footer {
            text-align: center;
            padding: 25px 0 5px;
            color: #7B8991;
            font-size: 12px;
        }

        /* RESPONSIVE DESIGN */
        @media (max-width: 900px) {
            .main-content {
                padding: 25px;
            }

            .values-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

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

            .about-hero {
                padding: 28px;
            }

            .about-hero h1 {
                font-size: 27px;
            }

            .hero-icon {
                display: none;
            }

            .about-intro,
            .purpose-grid {
                grid-template-columns: 1fr;
            }

            .values-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .topbar {
                gap: 10px;
                flex-wrap: wrap;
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

    <a href="my_appointments.php">
        <i class="fas fa-calendar-check"></i> My Appointments
    </a>

    <a href="services.php">
        <i class="fas fa-stethoscope"></i> View Services
    </a>

    <a href="about.php" class="active">
        <i class="fas fa-circle-info"></i> About ClinicCare
    </a>

    <a href="<?php echo htmlspecialchars($dashboardLink); ?>">
        <i class="fas fa-chart-line"></i> Dashboard
    </a>

    <?php if ($isLoggedIn): ?>
        <a href="logout.php">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    <?php else: ?>
        <a href="login.php">
            <i class="fas fa-sign-in-alt"></i> Login / Register
        </a>
    <?php endif; ?>

</div>


<!-- MAIN CONTENT -->
<div class="main-content">

    <div class="topbar">
        <h5>About ClinicCare</h5>

        <div class="user-info">
            <i class="fas fa-user-circle"></i>
            <?php echo htmlspecialchars($userName); ?>
        </div>
    </div>


    <!-- INTRODUCTION BANNER -->
    <section class="about-hero">

        <div class="hero-text">

            <span class="hero-label">
                GET TO KNOW US
            </span>

            <h1>About ClinicCare</h1>

            <p>
                Making clinic appointments easier, improving queue
                organisation and creating a smoother experience for patients.
            </p>

        </div>

        <div class="hero-icon">
            <i class="fas fa-heart-pulse"></i>
        </div>

    </section>


    <!-- WHO WE ARE -->
    <section class="about-intro">

        <div class="intro-card">

            <div class="section-label">OUR STORY</div>

            <h2>Who We Are</h2>

            <p>
                ClinicCare is a clinic appointment and queue management
                system designed to make the process of visiting a clinic
                more organised and convenient. It allows patients to
                book appointments, view their appointment details and
                follow their queue information. The system also supports
                better organisation of appointments within the clinic.
            </p>

        </div>


        <div class="intro-highlight">

            <i class="fas fa-hand-holding-medical"></i>

            <h3>Putting Patients First</h3>

            <p>
                We believe that accessing healthcare should be a simple
                and organised experience. ClinicCare aims to reduce
                unnecessary delays and make appointment management easier.
            </p>

        </div>

    </section>


    <!-- MISSION AND VISION -->
    <div class="section-heading">

        <h2>Our Purpose</h2>

        <p>What guides the work we do.</p>

    </div>


    <section class="purpose-grid">

        <div class="purpose-card">

            <div class="purpose-icon">
                <i class="fas fa-bullseye"></i>
            </div>

            <h3>Our Mission</h3>

            <p>
                To provide a simple and organised platform that helps
                patients manage clinic appointments and allows clinics
                to handle their queues more effectively.
            </p>

        </div>


        <div class="purpose-card">

            <div class="purpose-icon">
                <i class="fas fa-eye"></i>
            </div>

            <h3>Our Vision</h3>

            <p>
                To support a better clinic experience where appointments
                are easier to manage, waiting processes are more organised
                and patients receive convenient service.
            </p>

        </div>

    </section>


    <!-- CORE VALUES -->
    <section class="values-section">

        <div class="section-heading">

            <h2>Our Core Values</h2>

            <p>The principles behind ClinicCare.</p>

        </div>


        <div class="values-grid">

            <div class="value-card">
                <i class="fas fa-heart"></i>
                <h4>Patient Care</h4>
                <p>We place patients and their experience at the centre of our work.</p>
            </div>


            <div class="value-card">
                <i class="fas fa-shield-halved"></i>
                <h4>Trust</h4>
                <p>We value responsible handling of patient information.</p>
            </div>


            <div class="value-card">
                <i class="fas fa-clock"></i>
                <h4>Efficiency</h4>
                <p>We encourage better organisation of appointments and queues.</p>
            </div>


            <div class="value-card">
                <i class="fas fa-handshake"></i>
                <h4>Convenience</h4>
                <p>We aim to make appointment management easier for patients.</p>
            </div>

        </div>

    </section>


    <!-- CLOSING MESSAGE -->
    <section class="closing-message">

        <i class="fas fa-heart"></i>

        <h3>Your Health Matters to Us</h3>

        <p>
            ClinicCare is committed to making clinic appointment
            management a more organised and convenient experience.
        </p>

    </section>


    <div class="footer">
        &copy; 2026 ClinicCare. All Rights Reserved.
    </div>

</div>

</body>
</html>