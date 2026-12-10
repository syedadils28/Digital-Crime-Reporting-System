<?php
require_once '../includes/config.php';
if(isset($_SESSION['policeid'])){ header("Location: dashboard.php"); exit(); }

$msg = '';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $police_id = mysqli_real_escape_string($con, trim($_POST['police_id']));
    $password  = md5(trim($_POST['password']));
    $q = mysqli_query($con,"SELECT * FROM tbl_police WHERE PoliceID='$police_id' AND Password='$password' AND Status=1");
    if(mysqli_num_rows($q)===1){
        $row = mysqli_fetch_assoc($q);
        $_SESSION['policeid']       = $row['id'];
        $_SESSION['police_name']    = $row['Name'];
        $_SESSION['police_email']   = $row['Email'];
        $_SESSION['police_station'] = $row['PoliceStationID'];
        header("Location: dashboard.php");
        exit();
    } else {
        $msg = "<div class='alert alert-danger'><i class='fas fa-times-circle'></i> Invalid Police ID or password!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Police Login | CrimeReport</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
<link rel="stylesheet" href="../css/auth-theme.css?v=4">
</head>
<body class="page-police">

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
      <h1>Police <span>Login</span></h1>
      <p>Sign in to review FIRs and manage case updates</p>
    </div>

    <?php echo $msg; ?>

    <form method="POST" action="">
      <div class="form-group">
        <label class="auth-label" for="police-id">Police ID</label>
        <div class="input-wrap">
          <input type="text" id="police-id" name="police_id" class="auth-input" placeholder="Enter Police ID" required autocomplete="username"
            value="<?php echo isset($_POST['police_id'])?htmlspecialchars($_POST['police_id']):''; ?>">
          <i class="fas fa-id-badge input-icon"></i>
        </div>
      </div>

      <div class="form-group">
        <label class="auth-label" for="police-password">Password</label>
        <div class="input-wrap">
          <input type="password" id="police-password" name="password" class="auth-input" placeholder="Enter password" required autocomplete="current-password">
          <button type="button" class="toggle-password" data-target="police-password" aria-label="Show password">
            <i class="fas fa-eye"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn-submit">
        <i class="fas fa-shield-alt"></i> Login
      </button>
    </form>
  </div>
</main>

<script src="../js/auth.js"></script>
</body>
</html>
