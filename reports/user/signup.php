<?php
require_once '../includes/config.php';
if(isset($_SESSION['userid'])){ header("Location: dashboard.php"); exit(); }

$msg='';
$success = false;

if($_SERVER['REQUEST_METHOD']==='POST'){
    $name   = trim($_POST['name']);
    $email  = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $pass   = trim($_POST['password']);
    $cpass  = trim($_POST['confirm_password']);

    if(empty($name)||empty($email)||empty($mobile)||empty($pass)||empty($cpass)){
        $msg="<div class='alert alert-danger'><i class='fas fa-times-circle'></i> All fields are required!</div>";
    } elseif($pass !== $cpass){
        $msg="<div class='alert alert-danger'><i class='fas fa-times-circle'></i> Passwords do not match!</div>";
    } else {
        $chk_stmt = $con->prepare("SELECT id FROM tbl_user WHERE Email=?");
        $chk_stmt->bind_param("s", $email);
        $chk_stmt->execute();
        $chk_stmt->store_result();

        if($chk_stmt->num_rows > 0){
            $msg="<div class='alert alert-danger'><i class='fas fa-times-circle'></i> Email already registered!</div>";
        } else {
            $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
            $ins_stmt = $con->prepare("INSERT INTO tbl_user (FullName,Email,MobileNumber,Password,Status) VALUES(?,?,?,?,1)");
            $ins_stmt->bind_param("ssss", $name, $email, $mobile, $hashed_pass);

            if($ins_stmt->execute()){
                $success = true; // ← trigger popup
            } else {
                $msg="<div class='alert alert-danger'><i class='fas fa-times-circle'></i> Registration failed. Please try again.</div>";
            }
        }
        $chk_stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Citizen Sign Up | CrimeReport</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
<link rel="stylesheet" href="../css/auth-theme.css?v=2">
</head>
<body class="page-signup">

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

<!-- SUCCESS POPUP -->
<div class="popup-overlay <?php echo $success ? 'active' : ''; ?>" id="successPopup">
  <div class="popup-box">
    <div class="popup-icon">
      <i class="fas fa-check"></i>
    </div>
    <h2>Registration Successful!</h2>
    <p>Your account has been created.<br>Redirecting you to Sign In...</p>
    <div class="popup-timer">Redirecting in <span id="countdown">4</span> seconds</div>
    <a href="signin.php" class="popup-btn"><i class="fas fa-sign-in-alt"></i> Sign In Now</a>
  </div>
</div>

<main class="auth-wrapper">
  <div class="auth-card-box signup-box">
    <div class="auth-card-header">
      <h1>Citizen <span>Sign Up</span></h1>
      <p>Create your account to file and track online FIRs</p>
    </div>

    <?php echo $msg; ?>

    <form method="POST" id="signupForm">
      <div class="form-row-2">
        <div class="form-group">
          <label class="auth-label" for="signup-name">Full Name</label>
          <div class="input-wrap">
            <input type="text" id="signup-name" name="name" class="auth-input" placeholder="Full Name" required
              value="<?php echo isset($_POST['name'])?htmlspecialchars($_POST['name']):''; ?>">
            <i class="fas fa-user input-icon"></i>
          </div>
        </div>

        <div class="form-group">
          <label class="auth-label" for="signup-mobile">Mobile Number</label>
          <div class="input-wrap">
            <input type="text" id="signup-mobile" name="mobile" class="auth-input" placeholder="Mobile Number" required maxlength="15"
              value="<?php echo isset($_POST['mobile'])?htmlspecialchars($_POST['mobile']):''; ?>">
            <i class="fas fa-phone input-icon"></i>
          </div>
        </div>
      </div>

      <div class="form-group">
        <label class="auth-label" for="signup-email">Email Address</label>
        <div class="input-wrap">
          <input type="email" id="signup-email" name="email" class="auth-input" placeholder="Enter your email" required
            value="<?php echo isset($_POST['email'])?htmlspecialchars($_POST['email']):''; ?>">
          <i class="fas fa-envelope input-icon"></i>
        </div>
      </div>

      <div class="form-row-2">
        <div class="form-group">
          <label class="auth-label" for="signup-password">Password</label>
          <div class="input-wrap">
            <input type="password" id="signup-password" name="password" class="auth-input" placeholder="Password" required>
            <button type="button" class="toggle-password" data-target="signup-password" aria-label="Show password">
              <i class="fas fa-eye"></i>
            </button>
          </div>
        </div>

        <div class="form-group">
          <label class="auth-label" for="signup-confirm">Confirm Password</label>
          <div class="input-wrap">
            <input type="password" id="signup-confirm" name="confirm_password" class="auth-input" placeholder="Confirm Password" required>
            <button type="button" class="toggle-password" data-target="signup-confirm" aria-label="Show password">
              <i class="fas fa-eye"></i>
            </button>
          </div>
        </div>
      </div>

      <button type="submit" class="btn-submit">
        <i class="fas fa-user-plus"></i> Sign Up
      </button>
    </form>

    <div class="auth-divider">or</div>
    <div class="auth-switch">
      Already have an account? <a href="signin.php">Sign In</a>
    </div>
  </div>
</main>

<script src="../js/auth.js"></script>
<script>
  // Auto-redirect countdown if popup is active
  <?php if($success): ?>
  let seconds = 4;
  const countdown = document.getElementById('countdown');
  const timer = setInterval(() => {
    seconds--;
    countdown.textContent = seconds;
    if(seconds <= 0){
      clearInterval(timer);
      window.location.href = 'signin.php';
    }
  }, 1000);
  <?php endif; ?>
</script>
</body>
</html>