<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }
require_once "db.php";

$msg = "";
$msgType = "success";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $dept = trim($_POST['department'] ?? '');
    $salary = $_POST['salary'] ?? '';
    $phone = trim($_POST['phone'] ?? '');

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $dept === '' ||
        !is_numeric($salary) || (float)$salary <= 0 || $phone === '') {
        $msg = "Please enter valid information in all fields.";
        $msgType = "danger";
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO employees (full_name, email, department, salary, phone) VALUES (?, ?, ?, ?, ?)");
            $salaryValue = (float)$salary;
            $stmt->bind_param("sssds", $name, $email, $dept, $salaryValue, $phone);
            $stmt->execute();
            $msg = "Employee added successfully!";
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            $msg = ($e->getCode() == 1062) ? "An employee with that email already exists." : "Unable to save the employee. Please check your database.";
            $msgType = "danger";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Add Employee - EMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <script src="script.js" defer></script>
</head>
<body>
  <?php include "navbar.php"; ?>
  <div class="container mt-5">
    <?php if ($msg !== ""): ?><div class="alert alert-<?php echo $msgType; ?>"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">Add New Employee</div>
      <div class="card-body">
        <form id="employeeForm" method="POST">
          <div class="mb-3"><label class="form-label" for="full_name">Full Name</label><input id="full_name" type="text" class="form-control" name="full_name" required></div>
          <div class="mb-3"><label class="form-label" for="email">Email</label><input id="email" type="email" class="form-control" name="email" required></div>
          <div class="mb-3"><label class="form-label" for="department">Department</label><input id="department" type="text" class="form-control" name="department" required></div>
          <div class="mb-3"><label class="form-label" for="salary">Salary</label><input id="salary" type="number" min="0.01" step="0.01" class="form-control" name="salary" required></div>
          <div class="mb-3"><label class="form-label" for="phone">Phone</label><input id="phone" type="text" class="form-control" name="phone" required></div>
          <button type="submit" class="btn btn-success w-100">Submit</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
