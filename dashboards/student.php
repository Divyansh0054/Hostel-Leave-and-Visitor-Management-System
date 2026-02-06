<?php
session_start();
if ($_SESSION['role'] != 'student') {
    header("Location: ../index.html");
}
?>
<h1>Student Dashboard</h1>
<p>Apply Leave | View Status | Visitor Info</p>
