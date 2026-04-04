<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: ../index.html");
    exit();
}

if ($_SESSION['role'] != 'student') {
    header("Location: ../index.html");
    exit();
}

include '../backend/config.php';

$email = $_SESSION['email'];

// Fetch leave data (only this student)
$result = mysqli_query($conn, "SELECT * FROM leave_requests WHERE student_email='$email' ORDER BY id DESC");

// Fetch visitor data
$visitors = mysqli_query($conn, "SELECT * FROM visitors WHERE student_email='$email' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../css/dashboard.css">
    <title>Student Dashboard</title>
</head>
<body>

<div class="dashboard">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>HLVMS</h2>
        <a href="#">Apply Leave</a>
        <a href="#">My Leaves</a>
        <a href="../backend/logout.php">Logout</a>
    </div>

    <!-- Main -->
    <div class="main">

        <div class="topbar">
            <span>Student Panel</span>
        </div>

        <div class="content" style="flex-direction: column; align-items: center;">

            <!-- LEAVE FORM -->
            <div class="form-card">
                <h2>Apply for Leave</h2>

                <form action="../backend/apply_leave.php" method="POST">
                    <input type="text" name="student_name" placeholder="Enter your name" required><br><br>
                    <input type="text" name="room" placeholder="Room Number" required><br><br>

                    <input type="date" name="from_date" required>
                    <input type="date" name="to_date" required><br><br>

                    <button class="btn-primary">Apply Leave</button>
                </form>
            </div>

            <!-- LEAVE HISTORY -->
            <div class="table-box" style="margin-top:30px; width:100%; max-width:800px;">
                <h3>My Leave History</h3>

                <table border="1" cellpadding="10">
                    <tr>
                        <th>Name</th>
                        <th>Room</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Status</th>
                    </tr>

                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row['student_name']; ?></td>
                        <td><?php echo $row['room']; ?></td>
                        <td><?php echo $row['from_date']; ?></td>
                        <td><?php echo $row['to_date']; ?></td>
                        <td>
                            <?php
                            if ($row['status'] == 'approved') {
                                echo "<span style='color:green;'>Approved</span>";
                            } elseif ($row['status'] == 'rejected') {
                                echo "<span style='color:red;'>Rejected</span>";
                            } else {
                                echo "<span style='color:orange;'>Pending</span>";
                            }
                            ?>
                        </td>
                    </tr>
                    <?php } ?>
                </table>
            </div>

            <!-- VISITOR FORM -->
            <div class="form-card" style="margin-top:30px;">
                <h2>Add Visitor</h2>

                <form action="../backend/add_visitor.php" method="POST">
                    <input type="text" name="name" placeholder="Visitor Name" required><br><br>
                    <input type="text" name="phone" placeholder="Phone" required><br><br>
                    <input type="text" name="purpose" placeholder="Purpose"><br><br>

                    <button class="btn-primary">Add Visitor</button>
                </form>
            </div>

            <!-- VISITOR HISTORY -->
            <div class="table-box" style="margin-top:30px; width:100%; max-width:800px;">
                <h3>My Visitors</h3>

                <table border="1" cellpadding="10">
                    <tr>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Purpose</th>
                        <th>Entry</th>
                        <th>Exit</th>
                    </tr>

                    <?php while($v = mysqli_fetch_assoc($visitors)) { ?>
                    <tr>
                        <td><?php echo $v['name']; ?></td>
                        <td><?php echo $v['phone']; ?></td>
                        <td><?php echo $v['purpose']; ?></td>
                        <td><?php echo $v['entry_time'] ? $v['entry_time'] : 'Not Entered'; ?></td>
                        <td><?php echo $v['exit_time'] ? $v['exit_time'] : 'Not Exited'; ?></td>
                    </tr>
                    <?php } ?>
                </table>
            </div>

        </div>

    </div>

</div>

</body>
</html>