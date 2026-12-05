<?php
session_start();
require_once 'config/database.php';

$error = "";

// Process login form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {

        $error = "Please enter your email and password.";

    } else {

        $sql = "SELECT id, name, email, password, role
                FROM users
                WHERE email = ?";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);

            if ($user = mysqli_fetch_assoc($result)) {

                if (password_verify($password, $user['password'])) {

                    session_regenerate_id(true);

                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['name'] = $user['name'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['role'] = $user['role'];

                    mysqli_stmt_close($stmt);

                    if ($user['role'] === 'admin') {
                        header("Location: admin_dashboard.php");
                    } else {
                        header("Location: dashboard.php");
                    }
                    exit();

                } else {

                    $error = "Incorrect email or password.";

                }

            } else {

                $error = "Incorrect email or password.";

            }

            mysqli_stmt_close($stmt);

        } else {

            $error = "Unable to process login. Please try again.";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | ClinicCare</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #27313B;
            font-family: Arial, sans-serif;
            color: #FFFFFF;
        }

        /* LOGIN CARD */
        .login-card {
            width: 100%;
            max-width: 480px;
            padding: 42px;
            background: #FFFFFF;
            border: 1px solid #DCE4E7;
            border-radius: 20px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.25);
            text-align: center;
        }

        /* BRAND */
        .brand-icon {
            width: 68px;
            height: 68px;
            background: #DCECEB;
            color: #00766F;
            border-radius: 18px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 15px;
            font-size: 30px;
        }

        .brand {
            font-size: 36px;
            font-weight: 900;
            color: #00766F;
            margin-bottom: 10px;
        }

        .subtitle {
            font-size: 15px;
            color: #71808A;
            margin-bottom: 32px;
        }

        /* FORM */
        .form-group {
            margin-bottom: 22px;
            text-align: left;
        }

        .form-group label {
            display: block;
            color: #27313B;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        .form-group input {
            width: 100%;
            padding: 14px;
            background: #F7FAFA;
            color: #27313B;
            border: 1px solid #DCE4E7;
            border-radius: 9px;
            font-size: 14px;
            outline: none;
        }

        .form-group input:focus {
            border-color: #00766F;
            box-shadow: 0 0 5px rgba(0, 118, 111, 0.2);
        }

        .form-group input::placeholder {
            color: #9AA6AD;
        }

        /* LOGIN BUTTON */
        .login-button {
            width: 100%;
            padding: 14px;
            background: #00766F;
            color: #FFFFFF;
            border: none;
            border-radius: 9px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 5px;
            transition: 0.3s;
        }

        .login-button:hover {
            background: #005F59;
        }

        /* LINKS */
        .links {
            margin-top: 25px;
        }

        .links a {
            display: block;
            margin: 16px 0;
            color: #00766F;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
        }

        .links a:hover {
            color: #005F59;
            text-decoration: underline;
        }

        /* ERROR MESSAGE */
        .error-message {
            background: #FBE0E0;
            color: #B42323;
            border: 1px solid #E8BABA;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        @media(max-width: 600px) {

            .login-card {
                padding: 30px 22px;
            }

            .brand {
                font-size: 31px;
            }

        }

    </style>

</head>

<body>

    <div class="login-card">

        <div class="brand-icon">
            ♥
        </div>

        <div class="brand">
            ClinicCare
        </div>

        <div class="subtitle">
            Login to your account
        </div>


        <?php if (!empty($error)): ?>

            <div class="error-message">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>


        <form method="POST" action="login.php">

            <div class="form-group">

                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email address"
                    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >

            </div>


            <button type="submit" class="login-button">
                Login
            </button>

        </form>


        <div class="links">

            <a href="register.php">
                Don't have an account? Register here
            </a>

            <a href="index.php">
                ← Back to Home
            </a>

        </div>

    </div>

</body>

</html>