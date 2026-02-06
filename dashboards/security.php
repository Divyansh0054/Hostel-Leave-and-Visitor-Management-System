<?php
session_start();
if ($_SESSION['role'] != 'security') {
    header("Location: ../index.html");
}
?>
<h1>Security Dashboard</h1>
<p>Visitor Entry / Exit</p>
