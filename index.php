<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>EMS - Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <?php include("navbar.php"); ?>

  <!-- Hero Section -->
  <header class="hero text-center">
    <div class="container">
      <h1 class="fw-bold">Welcome to Employee Management System</h1>
      <p class="lead">Manage your workforce efficiently with a modern, responsive dashboard.</p>
      <a href="add_employee.php" class="btn btn-light btn-lg mt-3">➕ Add New Employee</a>
    </div>
  </header>

  <!-- Features Section -->
  <section class="py-5">
    <div class="container">
      <div class="row text-center">
        <div class="col-md-4">
          <div class="card shadow-sm p-4">
            <h3>📋 View Records</h3>
            <p>Browse all employee details in a clean, searchable table.</p>
            <a href="view_employees.php" class="btn btn-outline-primary">View Employees</a>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card shadow-sm p-4">
            <h3>✏️ Edit Records</h3>
            <p>Update employee information quickly and securely.</p>
            <a href="view_employees.php" class="btn btn-outline-warning">Edit Employees</a>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card shadow-sm p-4">
            <h3>❌ Delete Records</h3>
            <p>Remove outdated or incorrect employee entries with ease.</p>
            <a href="view_employees.php" class="btn btn-outline-danger">Delete Employees</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Include JS -->
  <script src="script.js" defer></script>
</body>
</html>
