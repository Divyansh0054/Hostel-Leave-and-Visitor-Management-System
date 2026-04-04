<?php
include 'config.php';

$id = $_GET['id'];
$type = $_GET['type'];

if ($type == 'entry') {
    $query = "UPDATE visitors SET entry_time = NOW() WHERE id=$id";
} else {
    $query = "UPDATE visitors SET exit_time = NOW() WHERE id=$id";
}

mysqli_query($conn, $query);

header("Location: ../dashboards/security.php");
exit();
?>