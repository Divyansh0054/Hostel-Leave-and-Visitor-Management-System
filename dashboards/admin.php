<?php
session_start();
if ($_SESSION['role'] != 'admin') {
    header("Location: ../index.html");
}
?>
<h1>Admin Dashboard</h1>
<p>Manage Users | Reports</p>
