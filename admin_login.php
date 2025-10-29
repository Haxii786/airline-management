<?php
session_start();
include 'db_connect.php';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT admin_id, password_hash FROM admin_users WHERE username = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $row = $res->fetch_assoc();

        // ✅ Works with both hashed and plain text passwords
        if ($pass === $row['password_hash'] || password_verify($pass, $row['password_hash'])) {
            $_SESSION['admin_id'] = $row['admin_id'];
            header("Location: admin_dashboard.php");
            exit;
        } else {
            $err = "Invalid credentials.";
        }
    } else {
        $err = "Invalid credentials.";
    }
    $stmt->close();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="col-md-4 mx-auto">
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="mb-3 text-center text-primary">Admin Login</h5>
        <?php if($err): ?><div class="alert alert-danger"><?=$err?></div><?php endif; ?>
        <form method="POST">
          <div class="mb-2"><input name="username" class="form-control" placeholder="Username" required></div>
          <div class="mb-3"><input name="password" type="password" class="form-control" placeholder="Password" required></div>
          <button class="btn btn-primary w-100">Login</button>
        </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>
