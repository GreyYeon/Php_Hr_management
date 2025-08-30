<?php
session_start();
include('db.php');

$error = '';

// login.php
if (isset($_POST['submit'])) {
    $email = $_POST['hremail'];
    $password = $_POST['hrpassword'];

    $query = mysqli_query($con, "SELECT id, name, email FROM login_tbl WHERE email='$email' && password='$password'");
    $ret = mysqli_fetch_array($query);

    if ($ret) {
        $_SESSION['aid'] = $ret['id']; // Store user ID in session
        $_SESSION['email'] = $ret['email']; // Store email in session
        $_SESSION['name'] = $ret['name']; // Store name in session
        header('location:dashboard.php');
        exit();
    } else {
        $error = "Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>HR Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <div class="bg-light min-vh-100 d-flex flex-column justify-content-center">
    
    <div class="text-center mb-4">
        <i class="fas fa-briefcase fa-2x text-muted"></i>
        <h2 class="mt-2">HR Management System</h2>
    </div>

    <div class="mx-auto p-4 bg-white rounded border" style="max-width:320px">
      <h5 class="text-center mb-3 text-muted">Sign in to your account</h5>
      <form method="post" action="login.php">
        <div class="mb-3">
          <input type="email" class="form-control" name="hremail" placeholder="Email" required>
        </div>
        <div class="mb-4">
          <input type="password" class="form-control" name="hrpassword" placeholder="Password" required>
        </div>
        <button type="submit" class="btn btn-dark w-100" name="submit">Sign In</button>
      </form>
      <?php if ($error != ''): ?>
        <div class="mt-3 alert alert-danger p-2 text-center small"><?php echo $error; ?></div>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
