<?php
session_start();

if (!isset($_SESSION['email']) || $_SESSION['role'] != 'security') {
    header("Location: ../index.html");
    exit();
}

include '../backend/config.php';

$result = mysqli_query($conn, "SELECT * FROM visitors ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../css/dashboard.css">
    <title>Security Dashboard</title>
</head>
<body>

<div class="dashboard">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>HLVMS</h2>
        <a href="#">Visitors</a>
        <a href="../backend/logout.php">Logout</a>
    </div>

    <!-- Main -->
    <div class="main">

        <div class="topbar">
            <span>Security Panel</span>
        </div>

        <div class="content">

            <div class="table-box">
                <h3>Visitor Records</h3>

                <table border="1" cellpadding="10">
                    <tr>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Purpose</th>
                        <th>Entry</th>
                        <th>Exit</th>
                        <th>Action</th>
                    </tr>

                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['phone']; ?></td>
                        <td><?php echo $row['purpose']; ?></td>

                        <td>
                            <?php echo $row['entry_time'] ? $row['entry_time'] : 'Not Entered'; ?>
                        </td>

                        <td>
                            <?php echo $row['exit_time'] ? $row['exit_time'] : 'Not Exited'; ?>
                        </td>

                        <td>
                            <a href="../backend/update_visitor.php?id=<?php echo $row['id']; ?>&type=entry">Entry</a>
                            <a href="../backend/update_visitor.php?id=<?php echo $row['id']; ?>&type=exit">Exit</a>
                        </td>
                    </tr>
                    <?php } ?>

                </table>

            </div>

        </div>

    </div>

</div>

</body>
</html>