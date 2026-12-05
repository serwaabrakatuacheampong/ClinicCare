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
    <title>Our Services | ClinicCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            background: #EAF1F4;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #202A35;
        }
        /* SIDEBAR */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #27313B;
            position: fixed;
            top: 0;
            left: 0;
            padding: 28px 18px;
            z-index: 10;
        }
        .brand {
            color: white;
            font-size: 25px;
            font-weight: 800;
            text-align: center;
            margin-bottom: 42px;
            letter-spacing: .5px;
        }
        .brand i {
            color: #20B5A5;
            margin-right: 8px;
        }
        .sidebar nav a {
            display: block;
            color: #DCE4E9;
            text-decoration: none;
            padding: 14px 15px;
            margin-bottom: 10px;
            border-radius: 10px;
            transition: .3s ease;
            font-size: 14px;
        }
        .sidebar nav a i {
            width: 25px;
        }
        .sidebar nav a:hover,
        .sidebar nav a.active {
            background: linear-gradient(135deg, #00766F, #15968B);
            color: white;
            transform: translateX(4px);
        }
        /* MAIN PAGE */
        .main-content {
            margin-left: 250px;
            padding: 30px 40px 45px;
            min-height: 100vh;
        }
        .topbar {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 25px;
            color: #35434D;
            font-weight: 600;
            font-size: 14px;
        }
        .topbar i {
            color: #00877E;
            margin-right: 7px;
            font-size: 17px;
        }
        /* INTRODUCTION BANNER */
        .intro-banner {
            max-width: 1050px;
            margin: 10px auto 35px;
            padding: 38px 25px;
            text-align: center;
            border-radius: 22px;
            background:
                radial-gradient(circle at 10% 20%, rgba(255,255,255,.13) 0 2px, transparent 3px),
                radial-gradient(circle at 90% 75%, rgba(255,255,255,.12) 0 3px, transparent 4px),
                linear-gradient(120deg, #006B65, #008D83, #15968B);
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 12px 28px rgba(0, 118, 111, .18);
        }
        .intro-banner::before,
        .intro-banner::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 50%;
        }
        .intro-banner::before {
            width: 190px;
            height: 190px;
            right: -60px;
            top: -100px;
        }
        .intro-banner::after {
            width: 130px;
            height: 130px;
            left: -45px;
            bottom: -75px;
        }
        .intro-icon {
            width: 52px;
            height: 52px;
            background: rgba(255,255,255,.17);
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 23px;
        }
        .intro-banner h1 {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 10px;
            position: relative;
        }
        .intro-label {
            display: inline-block;
            margin-top: 18px;
            padding: 7px 16px;
            border: 1px solid rgba(255,255,255,.35);
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .7px;
        }
        /* SECTION HEADING */
        .section-heading {
            text-align: center;
            margin: 0 auto 28px;
        }
        .section-heading span {
            color: #00877E;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        .section-heading h2 {
            font-size: 25px;
            font-weight: 800;
            margin: 7px 0;
            color: #25333D;
        }
        /* SERVICE CARDS */
        .services-container {
            max-width: 1050px;
            margin: auto;
        }
        .service-card {
            background: #FFFFFF;
            color: #27313B;
            border-radius: 18px;
            padding: 32px 23px;
            min-height: 235px;
            height: 100%;
            text-align: center;
            position: relative;
            overflow: hidden;
            border: 1px solid #D5E5E3;
            border-top: 4px solid #15968B;
            box-shadow: 0 7px 20px rgba(39, 49, 59, 0.07);
            transition: transform .3s ease, box-shadow .3s ease;
        }
        .service-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 14px 25px rgba(0, 118, 111, 0.13);
        }
        .service-icon {
            width: 68px;
            height: 68px;
            margin: 0 auto 19px;
            border-radius: 50%;
            background: #E0F2EF;
            border: 1px solid #B9DFD9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            color: #00766F;
        }
        .service-card h4 {
            font-size: 18px;
            font-weight: 750;
            margin-bottom: 12px;
            color: #27313B;
        }
        .service-card p {
            color: #657581;
            font-size: 13.5px;
            line-height: 1.75;
            margin: 0;
        }
        /* CLOSING MESSAGE */
        .closing-note {
            max-width: 1050px;
            margin: 35px auto 0;
            padding: 20px;
            background: #DCECEB;
            border: 1px solid #C8E1DE;
            border-radius: 15px;
            text-align: center;
            color: #285B58;
            font-size: 14px;
        }
        .closing-note i {
            color: #00877E;
            margin-right: 7px;
        }
        /* MOBILE */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }
            .brand {
                margin-bottom: 20px;
            }
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            .intro-banner {
                padding: 30px 18px;
            }
            .intro-banner h1 {
                font-size: 25px;
            }
            .section-heading h2 {
                font-size: 22px;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                transition: none !important;
            }
        }
    </style>
</head>
<body>
<aside class="sidebar">
    <div class="brand">
        <i class="fas fa-heart-pulse"></i> ClinicCare
    </div>
    <nav>
        <a href="index.php">
            <i class="fas fa-house"></i> Home
        </a>
        <a href="book.php">
            <i class="fas fa-calendar-plus"></i> Book Appointment
        </a>
        <a href="my_appointments.php">
            <i class="fas fa-calendar-check"></i> My Appointments
        </a>
        <a href="services.php" class="active">
            <i class="fas fa-stethoscope"></i> View Services
        </a>
        <a href="about.php">
            <i class="fas fa-circle-info"></i> About ClinicCare
        </a>
        <a href="<?= htmlspecialchars($dashboardLink) ?>">
            <i class="fas fa-gauge"></i> Dashboard
        </a>
        <?php if ($isLoggedIn): ?>
            <a href="logout.php">
                <i class="fas fa-right-from-bracket"></i> Logout
            </a>
        <?php else: ?>
            <a href="login.php">
                <i class="fas fa-user"></i> Login / Register
            </a>
        <?php endif; ?>
    </nav>
</aside>
<main class="main-content">
    <div class="topbar">
        <span>
            <i class="fas fa-user-circle"></i>
            Welcome, <?= htmlspecialchars($userName) ?>
        </span>
    </div>
    <section class="intro-banner">
        <div class="intro-icon">
            <i class="fas fa-heart-pulse"></i>
        </div>
        <h1>Healthcare Made Easier</h1>
        <div class="intro-label">
            <i class="fas fa-heart"></i> YOUR HEALTH MATTERS TO US
        </div>
    </section>
    <section class="section-heading">
        <span>What We Offer</span>
        <h2>Our Healthcare Services</h2>
    </section>
    <section class="services-container">
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-stethoscope"></i>
                    </div>
                    <h4>General Consultation</h4>
                    <p>
                        Meet with healthcare professionals for
                        medical examinations, diagnosis and
                        advice about your health.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-user-doctor"></i>
                    </div>
                    <h4>Surgical Services</h4>
                    <p>
                        Access minor surgical procedures and
                        appropriate care before and after
                        treatment.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-flask"></i>
                    </div>
                    <h4>Laboratory Services</h4>
                    <p>
                        Get medical tests and laboratory analysis
                        to help healthcare professionals assess
                        your health.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-pills"></i>
                    </div>
                    <h4>Pharmacy Services</h4>
                    <p>
                        Access prescribed medicines and
                        guidance on their proper use.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-baby"></i>
                    </div>
                    <h4>Maternity Care</h4>
                    <p>
                        Receive pregnancy-related care,
                        antenatal support and guidance
                        throughout maternity.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-truck-medical"></i>
                    </div>
                    <h4>Emergency Care</h4>
                    <p>
                        Receive initial medical attention
                        and support for urgent health
                        conditions.
                    </p>
                </div>
            </div>
        </div>
    </section>
    <div class="closing-note">
        <i class="fas fa-heart"></i>
        Thank you for choosing ClinicCare. Your comfort and convenience matter to us.
    </div>
</main>
</body>
</html>