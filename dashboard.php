<!DOCTYPE html>
<html>
<head>
  <title>Hospital Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
  <h2>Hospital MS</h2>
  <a href="dashboard.php">Dashboard</a>
  <a href="doctor.php">Doctors</a>
  <a href="staff.php">Staff</a>
  <a href="patients.php">Patients</a>
  <a href="reports.php">Reports</a>
  <a href="appointments.php">Appointments</a>
  <a href="logout.php">Logout</a>
</div>

<div class="main">
  <div class="cards">
    <div class="card">
      <h3>Total Doctors</h3>
      <p>4</p>
    </div>
    <div class="card">
      <h3>Total Staff</h3>
      <p>4</p>
    </div>
    <div class="card">
      <h3>Total Patients</h3>
      <p>4</p>
    </div>
    <div class="card">
      <h3>Upcoming Appointments</h3>
      <p>3</p>
    </div>
  </div>
  
  <div class="table-section">
    <!-- Table from doctor.php / staff.php / reports.php / appointments.php goes here -->
  </div>
</div>

</body>
</html>
