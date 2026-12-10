<?php
require_once '../includes/config.php';
if(isset($_SESSION['userid'])){ header("Location: dashboard.php"); exit(); }

$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $email = trim($_POST['email']);

    // Fetch user by email only first
    $stmt = $con->prepare("SELECT * FROM tbl_user WHERE Email=? AND Status=1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 1){
        $row = $result->fetch_assoc();

        // Now verify password using password_verify()
        if(password_verify(trim($_POST['password']), $row['Password'])){
            $_SESSION['userid']     = $row['id'];
            $_SESSION['user_name']  = $row['FullName'];
            $_SESSION['user_email'] = $row['Email'];
            header("Location: dashboard.php");
            exit();
        } else {
            $msg="<div class='alert alert-danger'><i class='fas fa-times-circle'></i> Invalid email or password!</div>";
        }
    } else {
        $msg="<div class='alert alert-danger'><i class='fas fa-times-circle'></i> Invalid email or password!</div>";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Citizen Sign In | CrimeReport</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
<link rel="stylesheet" href="../css/auth-theme.css?v=2">
</head>
<body class="page-signin">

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
      <h1>Citizen <span>Sign In</span></h1>
      <p>Sign in to file FIRs and track case updates</p>
    </div>

    <?php echo $msg; ?>

    <form method="POST">
      <div class="form-group">
        <label class="auth-label" for="signin-email">Email Address</label>
        <div class="input-wrap">
          <input type="email" id="signin-email" name="email" class="auth-input" placeholder="Enter your email" required
            value="<?php echo isset($_POST['email'])?htmlspecialchars($_POST['email']):''; ?>">
          <i class="fas fa-envelope input-icon"></i>
        </div>
      </div>

      <div class="form-group">
        <div class="form-label-row">
          <label class="auth-label" for="signin-password">Password</label>
          <a href="forgot-password.php" class="lost-pwd">Forgot Password?</a>
        </div>
        <div class="input-wrap">
          <input type="password" id="signin-password" name="password" class="auth-input" placeholder="Enter your password" required>
          <button type="button" class="toggle-password" data-target="signin-password" aria-label="Show password">
            <i class="fas fa-eye"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn-submit">
        <i class="fas fa-right-to-bracket"></i> Sign In
      </button>
    </form>

    <div class="auth-divider">or</div>
    <div class="auth-switch">
      Not registered yet? <a href="signup.php">Create an Account</a>
    </div>
  </div>
</main>

<script src="../js/auth.js"></script>
</body>
</html>