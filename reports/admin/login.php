<?php
require_once '../includes/config.php';
if(isset($_SESSION['adminid'])){
    header("Location: dashboard.php");
    exit();
}
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $user = mysqli_real_escape_string($con, trim($_POST['username']));
    $pass = md5(trim($_POST['password']));
    $q = mysqli_query($con,"SELECT * FROM tbl_admin WHERE UserName='$user' AND Password='$pass'");
    if(mysqli_num_rows($q)===1){
        $row=mysqli_fetch_assoc($q);
        $_SESSION['adminid']=$row['id'];
        $_SESSION['admin_name']=$row['FullName'];
        $_SESSION['admin_email']=$row['AdminEmail'];
        header("Location: dashboard.php");
        exit();
    } else {
        $err="Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Login | CrimeReport</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
<link rel="stylesheet" href="../css/auth-theme.css?v=3">
</head>
<body class="page-admin">

<header class="auth-topbar">
  <a href="../../index.php" class="auth-brand">
    <img src="../../source/img/logo.jfif" alt="CrimeReport Logo" onerror="this.style.display='none'">
    <div class="auth-brand-name">CRIME<span>REPORT</span></div>
  </a>
  <nav class="auth-nav">
    <a href="../index.php"><i class='bx bx-grid-alt'></i> Portals</a>
    <a href="../../index.php"><i class='bx bx-home'></i> Home</a>
  </nav>
</header>

<main class="auth-wrapper">
  <div class="auth-card-box">
    <div class="auth-card-header">
      <h1>Admin <span>Login</span></h1>
      <p>Sign in to manage stations, officers, and FIRs</p>
    </div>

    <?php if($err): ?>
      <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $err; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="form-group">
        <label class="auth-label" for="admin-username">Username</label>
        <div class="input-wrap">
          <input type="text" id="admin-username" name="username" class="auth-input" placeholder="Enter username" required
            value="<?php echo isset($_POST['username'])?htmlspecialchars($_POST['username']):''; ?>">
          <i class="fas fa-user-cog input-icon"></i>
        </div>
      </div>

      <div class="form-group">
        <label class="auth-label" for="admin-password">Password</label>
        <div class="input-wrap">
          <input type="password" id="admin-password" name="password" class="auth-input" placeholder="Enter password" required>
          <button type="button" class="toggle-password" data-target="admin-password" aria-label="Show password">
            <i class="fas fa-eye"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn-submit">
        <i class="fas fa-lock"></i> Login
      </button>
    </form>

    <div class="auth-demo-note">
      Default: <strong>admin</strong> / <strong>Test@12345</strong>
    </div>
  </div>
</main>

<script src="../js/auth.js"></script>
</body>
</html>
