<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }
require_once "db.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { header("Location: view_employees.php"); exit(); }

$stmt = $conn->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$row) { http_response_code(404); exit("Employee not found."); }

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $dept = trim($_POST['department'] ?? '');
    $salary = $_POST['salary'] ?? '';
    $phone = trim($_POST['phone'] ?? '');

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $dept === '' ||
        !is_numeric($salary) || (float)$salary <= 0 || $phone === '') {
        $error = "Please enter valid information in all fields.";
    } else {
        try {
            $salaryValue = (float)$salary;
            $update = $conn->prepare("UPDATE employees SET full_name=?, email=?, department=?, salary=?, phone=? WHERE id=?");
            $update->bind_param("sssdsi", $name, $email, $dept, $salaryValue, $phone, $id);
            $update->execute();
            $update->close();
            header("Location: view_employees.php?msg=updated");
            exit();
        } catch (mysqli_sql_exception $e) {
            $error = ($e->getCode() == 1062) ? "That email address is already assigned to another employee." : "Unable to update employee.";
        }
    }
}
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Employee - EMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <script src="script.js" defer></script>
</head>
<body>
  <?php include "navbar.php"; ?>
  <div class="container mt-5">
    <h2>Edit Employee</h2>
    <?php if ($error !== ""): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?>
    <form method="POST">
      <input type="text" name="full_name" value="<?php echo e($row['full_name']); ?>" class="form-control mb-3" required>
      <input type="email" name="email" value="<?php echo e($row['email']); ?>" class="form-control mb-3" required>
      <input type="text" name="department" value="<?php echo e($row['department']); ?>" class="form-control mb-3" required>
      <input type="number" min="0.01" step="0.01" name="salary" value="<?php echo e($row['salary']); ?>" class="form-control mb-3" required>
      <input type="text" name="phone" value="<?php echo e($row['phone']); ?>" class="form-control mb-3" required>
      <button type="submit" class="btn btn-primary">Update</button>
      <a href="view_employees.php" class="btn btn-secondary">Cancel</a>
    </form>
  </div>
</body>
</html>
