<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="../css/dashboard.css">
  <title>Dashboard</title>
</head>
<body>

<div class="dashboard">

  <!-- Sidebar -->
  <div class="sidebar">
    <h2>HLVMS</h2>

    <a href="#">Dashboard</a>
    <a href="#">Leave Requests</a>
    <a href="#">Visitors</a>
    <a href="#">Logs</a>
    <a href="#">Logout</a>
  </div>

  <!-- Main Content -->
  <div class="main">
    <div class="topbar">
      <span>Welcome, <?php echo $_SESSION['role']; ?></span>
    </div>

    <div class="content">
      <!-- Dynamic content comes here -->
    </div>
  </div>

</div>

</body>
</html>