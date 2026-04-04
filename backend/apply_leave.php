<?php
session_start();
include 'config.php';

$name = $_POST['student_name'];
$room = $_POST['room'];
$from = $_POST['from_date'];
$to = $_POST['to_date'];
$email = $_SESSION['email']; // ✅ THIS IS THE KEY FIX

$query = "INSERT INTO leave_requests 
(student_name, room, from_date, to_date, status, student_email)
VALUES 
('$name', '$room', '$from', '$to', 'pending', '$email')";

mysqli_query($conn, $query);

header("Location: ../dashboards/student.php");
exit();
?>