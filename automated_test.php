<?php
echo "<h2>ClinicCare Automated Testing</h2>";
require_once 'config/database.php';
// TEST 1: Database Connection
if ($conn) {
    echo "<p style='color:green;'>PASS: Database connection successful.</p>";
} else {
    die("<p style='color:red;'>FAIL: Database connection failed.</p>");
}
// TEST 2: Users Table
$users = mysqli_query($conn, "SHOW TABLES LIKE 'users'");
if ($users && mysqli_num_rows($users) > 0) {
    echo "<p style='color:green;'>PASS: Users table exists.</p>";
} else {
    echo "<p style='color:red;'>FAIL: Users table not found.</p>";
}
// TEST 3: Appointments Table
$appointments = mysqli_query($conn, "SHOW TABLES LIKE 'appointments'");
if ($appointments && mysqli_num_rows($appointments) > 0) {
    echo "<p style='color:green;'>PASS: Appointments table exists.</p>";
} else {
    die("<p style='color:red;'>FAIL: Appointments table not found.</p>");
}
// TEST 4: Queue Number Generation
$sql = "SELECT COALESCE(MAX(queue_number), 0) + 1 AS next_queue
        FROM appointments
        WHERE appointment_date = CURDATE()";
$result = mysqli_query($conn, $sql);
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $next_queue = (int) $row['next_queue'];
    echo "<p style='color:green;'>PASS: Queue number calculated successfully. Next queue number: "
         . $next_queue . "</p>";
    // TEST 5: Queue Number Formatting
    $formatted_queue = str_pad($next_queue, 3, "0", STR_PAD_LEFT);
    if ($formatted_queue === sprintf("%03d", $next_queue)) {
        echo "<p style='color:green;'>PASS: Queue number formatting works. Display: "
             . $formatted_queue . "</p>";
    } else {
        echo "<p style='color:red;'>FAIL: Queue number formatting failed.</p>";
    }
} else {
    echo "<p style='color:red;'>FAIL: Queue number calculation failed. "
         . mysqli_error($conn) . "</p>";
}
mysqli_close($conn);
?>