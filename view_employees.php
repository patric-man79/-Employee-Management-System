<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }
require_once "db.php";
$result = $conn->query("SELECT id, full_name, email, department, salary, phone FROM employees ORDER BY id DESC");
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>View Employees - EMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <script src="script.js" defer></script>
</head>
<body>
  <?php include "navbar.php"; ?>
  <div class="container mt-5">
    <h2>Employee Records</h2>
    <?php if (isset($_GET['msg'])): ?>
      <div class="alert alert-success"><?php echo $_GET['msg'] === 'deleted' ? 'Employee deleted.' : 'Employee updated.'; ?></div>
    <?php endif; ?>
    <div class="table-responsive">
      <table class="table table-hover table-bordered">
        <thead class="table-dark"><tr><th>ID</th><th>Full Name</th><th>Email</th><th>Department</th><th>Salary</th><th>Phone</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if ($result->num_rows === 0): ?>
          <tr><td colspan="7" class="text-center">No employee records found.</td></tr>
        <?php else: while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo e($row['id']); ?></td><td><?php echo e($row['full_name']); ?></td>
            <td><?php echo e($row['email']); ?></td><td><?php echo e($row['department']); ?></td>
            <td><?php echo 'E' . number_format((float)$row['salary'], 2); ?></td><td><?php echo e($row['phone']); ?></td>
            <td class="text-nowrap">
              <a href="edit_employee.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
              <form method="POST" action="delete_employee.php" class="d-inline" onsubmit="return confirm('Delete this employee?');">
                <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
              </form>
            </td>
          </tr>
        <?php endwhile; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
