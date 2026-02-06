<?php
session_start();
include 'config.php';

$email = $_POST['email'];
$password = $_POST['password'];

$query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 1) {
    $user = mysqli_fetch_assoc($result);
    $_SESSION['role'] = $user['role'];

    if ($user['role'] == 'student') {
        header("Location: ../dashboards/student.php");
    } elseif ($user['role'] == 'warden') {
        header("Location: ../dashboards/warden.php");
    } elseif ($user['role'] == 'admin') {
        header("Location: ../dashboards/admin.php");
    } else {
        header("Location: ../dashboards/security.php");
    }
} else {
    echo "Invalid email or password";
}
?>
