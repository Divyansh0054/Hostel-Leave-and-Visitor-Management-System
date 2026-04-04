<?php
session_start();
include '../backend/config.php';

if ($_SESSION['role'] != 'warden') {
    header("Location: ../index.html");
    exit();
}

// ✅ THIS WAS MISSING OR WRONG
$result = mysqli_query($conn, "SELECT * FROM leave_requests");
?>

<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="../css/dashboard.css">
  <title>Warden Dashboard</title>
</head>
<body>

<div class="content">

  <div class="table-box">
    <h3>Leave Requests</h3>

    <table>
      <tr>
        <th>Name</th>
        <th>Room</th>
        <th>From</th>
        <th>To</th>
        <th>Status</th>
        <th>Action</th>
      </tr>

      <?php while($row = mysqli_fetch_assoc($result)) { ?>
      <tr>
        <td><?php echo $row['student_name']; ?></td>
        <td><?php echo $row['room']; ?></td>
        <td><?php echo $row['from_date']; ?></td>
        <td><?php echo $row['to_date']; ?></td>

        <td>
          <span class="status <?php echo $row['status']; ?>">
            <?php echo ucfirst($row['status']); ?>
          </span>
        </td>

        <td>
          <a class="btn-approve" href="../backend/update_leave.php?id=<?php echo $row['id']; ?>&status=approved">Approve</a>
          <a class="btn-reject" href="../backend/update_leave.php?id=<?php echo $row['id']; ?>&status=rejected">Reject</a>
        </td>
      </tr>
      <?php } ?>

    </table>

  </div>

</div>

</body>
</html>