<?php
session_start();

if (!isset($_SESSION['email']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.html");
    exit();
}

include '../backend/config.php';

// Stats
$students = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE role='student'"));
$leaves = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM leave_requests"));
$visitors = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM visitors"));
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../css/dashboard.css">
    <title>Admin Dashboard</title>
</head>
<body>

<div class="dashboard">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>HLVMS</h2>
        <a href="#">Dashboard</a>
        <a href="../backend/logout.php">Logout</a>
    </div>

    <!-- Main -->
    <div class="main">

        <div class="topbar">
            <span>Admin Panel</span>
        </div>

        <div class="content">

            <!-- Stats -->
            <div class="cards">

                <div class="card">
                    <h3><?php echo $students; ?></h3>
                    <p>Total Students</p>
                </div>

                <div class="card">
                    <h3><?php echo $leaves; ?></h3>
                    <p>Total Leaves</p>
                </div>

                <div class="card">
                    <h3><?php echo $visitors; ?></h3>
                    <p>Total Visitors</p>
                </div>

            </div>

            <!-- Recent Leaves -->
            <div class="table-box">
                <h3>Recent Leave Requests</h3>

                <table border="1" cellpadding="10">
                    <tr>
                        <th>Name</th>
                        <th>Room</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Status</th>
                    </tr>

                    <?php
                    $recent = mysqli_query($conn, "SELECT * FROM leave_requests ORDER BY id DESC LIMIT 5");
                    while($row = mysqli_fetch_assoc($recent)) {
                    ?>
                    <tr>
                        <td><?php echo $row['student_name']; ?></td>
                        <td><?php echo $row['room']; ?></td>
                        <td><?php echo $row['from_date']; ?></td>
                        <td><?php echo $row['to_date']; ?></td>
                        <td><?php echo ucfirst($row['status']); ?></td>
                    </tr>
                    <?php } ?>

                </table>

            </div>

        </div>

    </div>

</div>

</body>
</html>