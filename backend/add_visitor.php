<?php
session_start();
include("config.php");

if (!isset($_SESSION['email'])) {
    header("Location: ../index.html");
    exit();
}

$name = $_POST['name'];
$phone = $_POST['phone'];
$purpose = $_POST['purpose'];
$student = $_SESSION['email'];

$sql = "INSERT INTO visitors (name, phone, purpose, student_email)
VALUES ('$name', '$phone', '$purpose', '$student')";

if ($conn->query($sql)) {
    header("Location: ../dashboards/student.php");
    exit(); // ✅ IMPORTANT
} else {
    echo "Error";
}
?>