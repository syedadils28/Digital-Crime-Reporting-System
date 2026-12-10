<?php
if (!isset($_SESSION['userid'])) {
  header("Location: ../user/signin.php");
  exit();
}
$user_name  = $_SESSION['user_name']  ?? 'User';
$user_email = $_SESSION['user_email'] ?? '';
$uid = (int) $_SESSION['userid'];
$current_page = basename($_SERVER['PHP_SELF']);
$base = $base_url ?? '../';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' | ' : ''; ?>CrimeReport | Citizen Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo $base; ?>css/style.css">
  <link rel="stylesheet" href="<?php echo $base; ?>css/user-theme.css?v=12">
</head>

<body class="user-panel portal-panel">

  <!-- TOP NAVBAR -->
  <header class="top-header">
    <div class="panel-brand-wrap">
      <button type="button" class="nav-toggle-btn" id="mobileNavToggle" aria-label="Toggle Navigation">
        <i class="fas fa-bars"></i>
      </button>
      <a href="<?php echo $base; ?>user/dashboard.php" class="panel-brand">
        <img src="<?php echo $base; ?>../source/img/logo.jfif" alt="CrimeReport Logo" onerror="this.style.display='none'">
        <div class="panel-brand-title">CRIME<span>REPORT</span></div>
      </a>
    </div>

    <nav class="top-nav-links" aria-label="Primary Navigation">
      <a href="<?php echo $base; ?>user/dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
        <i class='bx bx-grid-alt'></i> Dashboard
      </a>
      <a href="<?php echo $base; ?>user/all_news.php" class="<?php echo $current_page == 'all_news.php' ? 'active' : ''; ?>">
        <i class='bx bx-news'></i> Daily News
      </a>
      <a href="<?php echo $base; ?>user/fir-form.php" class="<?php echo $current_page == 'fir-form.php' ? 'active' : ''; ?>">
        <i class='bx bx-file'></i> File FIR
      </a>
      <a href="<?php echo $base; ?>user/fir-history.php" class="<?php echo $current_page == 'fir-history.php' ? 'active' : ''; ?>">
        <i class='bx bx-history'></i> FIR History
      </a>
      <a href="<?php echo $base; ?>user/charge-sheet.php" class="<?php echo $current_page == 'charge-sheet.php' ? 'active' : ''; ?>">
        <i class='bx bx-folder'></i> Charge Sheet
      </a>
      <a href="<?php echo $base; ?>user/search.php" class="<?php echo $current_page == 'search.php' ? 'active' : ''; ?>">
        <i class='bx bx-search'></i> Search
      </a>
    </nav>

    <div class="top-actions">
      <a href="<?php echo $base; ?>user/fir-history.php" class="notif-bell" title="FIR Updates">
        <i class="fas fa-bell"></i>
        <?php
        $notif_count = (int) mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM tbl_fir WHERE UserID=$uid AND FIRStatus IN ('Inprogress','Solved')"))[0];
        if ($notif_count > 0): ?>
          <span class="badge-notif"><?php echo $notif_count; ?></span>
        <?php endif; ?>
      </a>

      <div class="user-info" onclick="toggleUserDropdown()">
        <img src="<?php echo $base; ?>images/user.png" onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 40 40%22><circle cx=%2220%22 cy=%2220%22 r=%2220%22 fill=%22%2300abf0%22/><text x=%2250%25%22 y=%2255%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%23081b29%22 font-weight=%22bold%22 font-size=%2218%22><?php echo strtoupper(substr($user_name, 0, 1)); ?></text></svg>'">
        <div>
          <div class="uname"><?php echo htmlspecialchars($user_name); ?></div>
          <div class="uemail"><?php echo htmlspecialchars($user_email); ?></div>
        </div>
        <i class="fas fa-chevron-down" style="font-size:10px;color:#b8c9d6;margin-left:2px;"></i>
      </div>
      <div class="user-dropdown" id="userDropdown">
        <a href="<?php echo $base; ?>user/profile.php"><i class="fas fa-user" style="width:16px;"></i> My Profile</a>
        <a href="<?php echo $base; ?>user/change-password.php"><i class="fas fa-key" style="width:16px;"></i> Change Password</a>
        <a href="<?php echo $base; ?>../index.php"><i class="fas fa-globe" style="width:16px;"></i> Main Website</a>
        <a href="<?php echo $base; ?>logout.php"><i class="fas fa-sign-out-alt" style="width:16px;"></i> Logout</a>
      </div>
    </div>
  </header>

  <!-- MOBILE NAV DRAWER -->
  <nav class="mobile-nav-drawer" id="mobileNavDrawer" aria-label="Mobile Navigation">
    <a href="<?php echo $base; ?>user/dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>"><i class='bx bx-grid-alt'></i> Dashboard</a>
    <a href="<?php echo $base; ?>user/all_news.php" class="<?php echo $current_page == 'all_news.php' ? 'active' : ''; ?>"><i class='bx bx-news'></i> Daily News</a>
    <a href="<?php echo $base; ?>user/fir-form.php" class="<?php echo $current_page == 'fir-form.php' ? 'active' : ''; ?>"><i class='bx bx-file'></i> File New FIR</a>
    <a href="<?php echo $base; ?>user/fir-history.php" class="<?php echo $current_page == 'fir-history.php' ? 'active' : ''; ?>"><i class='bx bx-history'></i> FIR History</a>
    <a href="<?php echo $base; ?>user/charge-sheet.php" class="<?php echo $current_page == 'charge-sheet.php' ? 'active' : ''; ?>"><i class='bx bx-folder'></i> Charge Sheet</a>
    <a href="<?php echo $base; ?>user/search.php" class="<?php echo $current_page == 'search.php' ? 'active' : ''; ?>"><i class='bx bx-search'></i> Search Records</a>
    <a href="<?php echo $base; ?>user/profile.php" class="<?php echo $current_page == 'profile.php' ? 'active' : ''; ?>"><i class='bx bx-user'></i> My Profile</a>
    <a href="<?php echo $base; ?>../index.php"><i class='bx bx-globe'></i> Main Website</a>
  </nav>

  <div class="main-content">
    <div class="workspace-container">
      <div class="workspace-topbar">
        <div class="workspace-title-group">
          <h4><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Dashboard'; ?></h4>
        </div>
        <div class="breadcrumb-bar">
          <a href="<?php echo $base; ?>user/dashboard.php"><i class="fas fa-home"></i></a>
          <span>/</span>
          <span>Citizen</span>
          <?php if (isset($page_title)): ?>
            <span>/</span>
            <span><?php echo htmlspecialchars($page_title); ?></span>
          <?php endif; ?>
          <button class="back-btn" onclick="history.back()" title="Go Back"><i class="fas fa-arrow-left"></i></button>
        </div>
      </div>
      <div class="page-body">