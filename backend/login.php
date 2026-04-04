<?php
session_start();
include 'config.php';

$email = $_POST['email'];
$password = $_POST['password'];
$role = $_POST['role']; // from buttons

// Simple query (matches email + password + role)
$query = "SELECT * FROM users WHERE email='$email' AND password='$password' AND role='$role'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 1) {

    $user = mysqli_fetch_assoc($result);

    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['email'] = $user['email'];

    // Redirect based on role
    if ($role == 'student') {
        header("Location: ../dashboards/student.php");
    } elseif ($role == 'warden') {
        header("Location: ../dashboards/warden.php");
    } elseif ($role == 'admin') {
        header("Location: ../dashboards/admin.php");
    } elseif ($role == 'security') {
        header("Location: ../dashboards/security.php");
    }

    exit();

} else {
    echo "Invalid email, password, or role";
}
?>