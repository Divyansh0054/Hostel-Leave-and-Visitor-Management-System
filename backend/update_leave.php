<?php
include 'config.php';

$id = $_GET['id'];
$status = $_GET['status'];

$query = "UPDATE leave_requests SET status='$status' WHERE id=$id";

mysqli_query($conn, $query);

header("Location: ../dashboards/warden.php");
?>