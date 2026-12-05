<?php
session_start();
require_once 'config/database.php';
$error = "";
$success = "";
$name = "";
$email = "";
$phone = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    if (empty($name) || empty($email) || empty($phone) ||
        empty($password) || empty($confirm_password)) {
        $error = "Please complete all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (!preg_match('/^\+?[0-9]{10,15}$/', $phone)) {
        $error = "Please enter a valid phone number.";
    } elseif (strlen($password) < 8) {
        $error = "Password must contain at least 8 characters.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check whether email already exists
        $check_sql = "SELECT id FROM users WHERE email = ?";
        $check_stmt = mysqli_prepare($conn, $check_sql);
        if ($check_stmt) {
            mysqli_stmt_bind_param($check_stmt, "s", $email);
            mysqli_stmt_execute($check_stmt);
            $check_result = mysqli_stmt_get_result($check_stmt);
            if (mysqli_num_rows($check_result) > 0) {
                $error = "An account with this email already exists.";
            } else {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $role = "patient";
                // Save registration details
                $insert_sql = "INSERT INTO users
                               (name, email, phone, password, role)
                               VALUES (?, ?, ?, ?, ?)";
                $insert_stmt = mysqli_prepare($conn, $insert_sql);
                if ($insert_stmt) {
                    mysqli_stmt_bind_param(
                        $insert_stmt,
                        "sssss",
                        $name,
                        $email,
                        $phone,
                        $hashed_password,
                        $role
                    );
                    if (mysqli_stmt_execute($insert_stmt)) {
                        $success = "Registration successful! You can now login.";
                        $name = "";
                        $email = "";
                        $phone = "";
                    } else {
                        $error = "Registration failed. Please try again.";
                    }
                    mysqli_stmt_close($insert_stmt);
                } else {
                    $error = "Unable to process registration. Please try again.";
                }
            }
            mysqli_stmt_close($check_stmt);
        } else {
            $error = "Unable to check your registration details.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | ClinicCare</title>
<style>
* {
    box-sizing: border-box;
}
body {
    margin: 0;
    padding: 35px 20px;
    min-height: 100vh;
    background: #27313B;
    font-family: Arial, sans-serif;
    color: #FFFFFF;
}
.register-card {
    width: 100%;
    max-width: 520px;
    padding: 38px 40px;
    margin: 0 auto;
    background: #FFFFFF;
    border: 1px solid #DCE4E7;
    border-radius: 20px;
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.25);
    text-align: center;
}
.brand-icon {
    width: 62px;
    height: 62px;
    background: #DCECEB;
    color: #00766F;
    border-radius: 17px;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0 auto 13px;
    font-size: 28px;
}
.brand {
    font-size: 32px;
    font-weight: 900;
    color: #00766F;
    margin-bottom: 8px;
}
.subtitle {
    font-size: 14px;
    color: #71808A;
    margin-bottom: 27px;
}
.form-group {
    margin-bottom: 18px;
    text-align: left;
}
.form-group label {
    display: block;
    color: #27313B;
    font-size: 13px;
    font-weight: bold;
    margin-bottom: 8px;
}
.form-group input {
    width: 100%;
    padding: 13px;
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
.password-wrapper {
    position: relative;
}
.password-wrapper input {
    padding-right: 75px;
}
.toggle-password {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    background: transparent;
    border: none;
    color: #00766F;
    font-size: 12px;
    font-weight: bold;
    cursor: pointer;
    padding: 7px 3px;
}
.toggle-password:hover {
    color: #005F59;
}
.password-note {
    color: #849199;
    font-size: 11px;
    margin-top: 6px;
}
.register-button {
    width: 100%;
    padding: 13px;
    background: #00766F;
    color: #FFFFFF;
    border: none;
    border-radius: 9px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 7px;
    transition: 0.3s;
}
.register-button:hover {
    background: #005F59;
}
.links {
    margin-top: 22px;
}
.links p {
    color: #71808A;
    font-size: 13px;
    margin-bottom: 15px;
}
.links a {
    color: #00766F;
    font-weight: bold;
    text-decoration: none;
}
.links a:hover {
    color: #005F59;
    text-decoration: underline;
}
.home-link {
    display: block;
    text-align: center;
    color: #D5DEE3;
    font-size: 13px;
    margin: 22px auto 5px;
}
.home-link:hover {
    color: #20B5A5;
}
.error-message,
.success-message {
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 18px;
    font-size: 13px;
}
.error-message {
    background: #FBE0E0;
    color: #B42323;
    border: 1px solid #E8BABA;
}
.success-message {
    background: #D9F2E5;
    color: #187448;
    border: 1px solid #A8DCC0;
}
@media(max-width: 600px) {
    body {
        padding: 20px 12px;
    }
    .register-card {
        padding: 30px 22px;
    }
    .brand {
        font-size: 29px;
    }
}
</style>
</head>
<body>
<div class="register-card">
    <div class="brand-icon">♥</div>
    <div class="brand">ClinicCare</div>
    <div class="subtitle">
        Create your account to get started
    </div>
    <?php if (!empty($error)): ?>
        <div class="error-message">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <div class="success-message">
            <?= htmlspecialchars($success) ?>
            <br><br>
            <a href="login.php">Proceed to Login</a>
        </div>
    <?php endif; ?>
    <form method="POST" action="register.php">
        <div class="form-group">
            <label for="name">Full Name</label>
            <input
                type="text"
                id="name"
                name="name"
                placeholder="Enter your full name"
                value="<?= htmlspecialchars($name) ?>"
                required
            >
        </div>
        <div class="form-group">
            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your email address"
                value="<?= htmlspecialchars($email) ?>"
                required
            >
        </div>
        <div class="form-group">
            <label for="phone">Phone Number</label>
            <input
                type="tel"
                id="phone"
                name="phone"
                placeholder="e.g. 0241234567"
                value="<?= htmlspecialchars($phone) ?>"
                pattern="\+?[0-9]{10,15}"
                title="Enter 10 to 15 digits, optionally beginning with +"
                required
            >
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <div class="password-wrapper">
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Create a password"
                    minlength="8"
                    required
                >
                <button
                    type="button"
                    class="toggle-password"
                    data-target="password"
                >
                    Show
                </button>
            </div>
            <div class="password-note">
                Password must contain at least 8 characters.
            </div>
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <div class="password-wrapper">
                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    placeholder="Re-enter your password"
                    minlength="8"
                    required
                >
                <button
                    type="button"
                    class="toggle-password"
                    data-target="confirm_password"
                >
                    Show
                </button>
            </div>
        </div>
        <button type="submit" class="register-button">
            Create Account
        </button>
    </form>
    <div class="links">
        <p>
            Already have an account?
            <a href="login.php">Login here</a>
        </p>
    </div>
</div>
<a href="index.php" class="home-link">
    ← Back to Home
</a>
<script>
document.querySelectorAll('.toggle-password').forEach(function(button) {
    button.addEventListener('click', function() {
        const targetId = this.getAttribute('data-target');
        const passwordInput = document.getElementById(targetId);
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            this.textContent = 'Hide';
        } else {
            passwordInput.type = 'password';
            this.textContent = 'Show';
        }
    });
});
</script>
</body>
</html>