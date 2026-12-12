<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}
include("db.php");

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $currentPassword = $_POST['current_password'];
  $newPassword = $_POST['new_password'];
  $confirmPassword = $_POST['confirm_password'];

  // Fetch current user
  $sql = "SELECT * FROM users WHERE username = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("s", $_SESSION['username']);
  $stmt->execute();
  $result = $stmt->get_result();
  $row = $result->fetch_assoc();
  $stmt->close();

  if ($row && password_verify($currentPassword, $row['password'])) {
    if ($newPassword === $confirmPassword) {
      $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

      $updateSql = "UPDATE users SET password = ? WHERE username = ?";
      $updateStmt = $conn->prepare($updateSql);
      $updateStmt->bind_param("ss", $hashedPassword, $_SESSION['username']);
      if ($updateStmt->execute()) {
        $msg = "<div class='alert alert-success'>Password updated successfully!</div>";
      } else {
        $msg = "<div class='alert alert-danger'>Error updating password.</div>";
      }
      $updateStmt->close();
    } else {
      $msg = "<div class='alert alert-danger'>New passwords do not match!</div>";
    }
  } else {
    $msg = "<div class='alert alert-danger'>Current password is incorrect!</div>";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Change Password - EMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <?php include("navbar.php"); ?>
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow-sm">
          <div class="card-header bg-primary text-white text-center">
            <h4>Change Password</h4>
          </div>
          <div class="card-body">
            <?php echo $msg; ?>
            <form method="POST">
              <div class="mb-3">
                <label class="form-label">Current Password</label>
                <input type="password" name="current_password" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">New Password</label>
                <input type="password" name="new_password" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Confirm New Password</label>
                <input type="password" name="confirm_password" class="form-control" required>
              </div>
              <button type="submit" class="btn btn-success w-100">Update Password</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="script.js" defer></script>
</body>
</html>
