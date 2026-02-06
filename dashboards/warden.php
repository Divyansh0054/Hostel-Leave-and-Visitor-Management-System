<?php
session_start();
if ($_SESSION['role'] != 'warden') {
    header("Location: ../index.html");
}
?>
<h1>Warden Dashboard</h1>
<p>Approve / Reject Leave</p>
