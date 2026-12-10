<?php
if (!isset($_SESSION['policeid'])) {
  header("Location: ../police/login.php");
  exit();
}
$police_name    = $_SESSION['police_name']    ?? 'Officer';
$police_station = (int) ($_SESSION['police_station'] ?? 0);
$police_id_num  = (int) ($_SESSION['policeid']       ?? 0);
$current_page   = basename($_SERVER['PHP_SELF']);
$base           = $base_url ?? '../';

$st = mysqli_fetch_assoc(mysqli_query($con, "SELECT PoliceStationName FROM tbl_policestation WHERE id=$police_station"));
$station_name = $st ? $st['PoliceStationName'] : '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' | ' : ''; ?>CrimeReport | Police Panel</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo $base; ?>css/style.css">
  <link rel="stylesheet" href="<?php echo $base; ?>css/user-theme.css?v=12">
</head>

<body class="police-panel portal-panel">

  <!-- TOP NAVBAR -->
  <header class="top-header">
    <div class="panel-brand-wrap">
      <button type="button" class="nav-toggle-btn" id="mobileNavToggle" aria-label="Toggle Navigation">
        <i class="fas fa-bars"></i>
      </button>
      <a href="<?php echo $base; ?>police/dashboard.php" class="panel-brand">
        <img src="<?php echo $base; ?>../source/img/logo.jfif" alt="CrimeReport Logo" onerror="this.style.display='none'">
        <div class="panel-brand-title">CRIME<span>REPORT</span></div>
      </a>
    </div>

    <nav class="top-nav-links" aria-label="Police Navigation">
      <a href="<?php echo $base; ?>police/dashboard.php" class="<?php echo $current_page === 'dashboard.php' ? 'active' : ''; ?>">
        <i class='bx bx-grid-alt'></i> Dashboard
      </a>
      <a href="<?php echo $base; ?>police/view-fir.php" class="<?php echo in_array($current_page, ['view-fir.php', 'view-fir-detail.php']) ? 'active' : ''; ?>">
        <i class='bx bx-file'></i> FIRs
      </a>

      <div class="nav-drop">
        <button type="button" class="nav-drop-btn <?php echo in_array($current_page, ['add-criminal.php', 'view-criminals.php', 'edit-criminal.php']) ? 'active' : ''; ?>">
          <i class='bx bx-user-x'></i> Criminals <i class='bx bx-chevron-down'></i>
        </button>
        <div class="top-nav-dropdown nav-drop-menu">
          <a href="<?php echo $base; ?>police/add-criminal.php" class="<?php echo $current_page === 'add-criminal.php' ? 'active' : ''; ?>"><i class='bx bx-plus-circle'></i> Add Criminal</a>
          <a href="<?php echo $base; ?>police/view-criminals.php" class="<?php echo in_array($current_page, ['view-criminals.php', 'edit-criminal.php']) ? 'active' : ''; ?>"><i class='bx bx-list-ul'></i> View Criminals</a>
        </div>
      </div>

      <div class="nav-drop">
        <button type="button" class="nav-drop-btn <?php echo in_array($current_page, ['add-charge-sheet.php', 'view-charge-sheet.php', 'charge-sheet.php']) ? 'active' : ''; ?>">
          <i class='bx bx-folder'></i> Charge Sheet <i class='bx bx-chevron-down'></i>
        </button>
        <div class="top-nav-dropdown nav-drop-menu">
          <a href="<?php echo $base; ?>police/add-charge-sheet.php" class="<?php echo $current_page === 'add-charge-sheet.php' ? 'active' : ''; ?>"><i class='bx bx-plus-circle'></i> Add Charge Sheet</a>
          <a href="<?php echo $base; ?>police/view-charge-sheet.php" class="<?php echo $current_page === 'view-charge-sheet.php' ? 'active' : ''; ?>"><i class='bx bx-list-ul'></i> View Charge Sheet</a>
        </div>
      </div>

      <a href="<?php echo $base; ?>police/manage_news.php" class="<?php echo in_array($current_page, ['manage_news.php', 'edit_news.php']) ? 'active' : ''; ?>">
        <i class='bx bx-news'></i> Daily News
      </a>

      <div class="nav-drop">
        <button type="button" class="nav-drop-btn <?php echo in_array($current_page, ['police-station.php', 'add-crime-category.php', 'manage-crime-categories.php']) ? 'active' : ''; ?>">
          <i class='bx bx-buildings'></i> Manage <i class='bx bx-chevron-down'></i>
        </button>
        <div class="top-nav-dropdown nav-drop-menu">
          <a href="<?php echo $base; ?>police/police-station.php" class="<?php echo $current_page === 'police-station.php' ? 'active' : ''; ?>"><i class='bx bx-building'></i> Police Station</a>
          <a href="<?php echo $base; ?>police/add-crime-category.php" class="<?php echo $current_page === 'add-crime-category.php' ? 'active' : ''; ?>"><i class='bx bx-tag'></i> Add Crime Category</a>
          <a href="<?php echo $base; ?>police/manage-crime-categories.php" class="<?php echo $current_page === 'manage-crime-categories.php' ? 'active' : ''; ?>"><i class='bx bx-category'></i> View Crime Categories</a>
        </div>
      </div>

      <div class="nav-drop">
        <button type="button" class="nav-drop-btn <?php echo in_array($current_page, ['search-criminal.php', 'search-fir.php', 'search.php']) ? 'active' : ''; ?>">
          <i class='bx bx-search'></i> Search <i class='bx bx-chevron-down'></i>
        </button>
        <div class="top-nav-dropdown nav-drop-menu">
          <a href="<?php echo $base; ?>police/search-criminal.php" class="<?php echo $current_page === 'search-criminal.php' ? 'active' : ''; ?>"><i class='bx bx-user-pin'></i> Search Criminal</a>
          <a href="<?php echo $base; ?>police/search-fir.php" class="<?php echo $current_page === 'search-fir.php' ? 'active' : ''; ?>"><i class='bx bx-file-find'></i> Search FIR</a>
        </div>
      </div>
    </nav>

    <div class="top-actions">
      <div class="user-info" onclick="togglePoliceDropdown()">
        <img src="<?php echo $base; ?>images/admin.png"
          onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 40 40%22><circle cx=%2220%22 cy=%2220%22 r=%2220%22 fill=%22%2300abf0%22/><text x=%2250%25%22 y=%2255%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%23081b29%22 font-weight=%22bold%22 font-size=%2218%22><?php echo strtoupper(substr($police_name, 0, 1)); ?></text></svg>'">
        <div>
          <div class="uname"><?php echo htmlspecialchars($police_name); ?></div>
          <div class="uemail"><?php echo htmlspecialchars($station_name ?: 'Police Panel'); ?></div>
        </div>
        <i class="fas fa-chevron-down" style="font-size:10px;color:#b8c9d6;margin-left:2px;"></i>
      </div>
      <div class="user-dropdown" id="policeDropdown">
        <a href="<?php echo $base; ?>police/my-profile.php"><i class="fas fa-user" style="width:16px;"></i> My Profile</a>
        <a href="<?php echo $base; ?>police/change-password.php"><i class="fas fa-key" style="width:16px;"></i> Change Password</a>
        <a href="<?php echo $base; ?>../index.php"><i class="fas fa-globe" style="width:16px;"></i> Main Website</a>
        <a href="<?php echo $base; ?>logout.php"><i class="fas fa-sign-out-alt" style="width:16px;"></i> Logout</a>
      </div>
    </div>
  </header>

  <!-- MOBILE NAV DRAWER -->
  <nav class="mobile-nav-drawer" id="mobileNavDrawer" aria-label="Mobile Navigation">
    <a href="<?php echo $base; ?>police/dashboard.php" class="<?php echo $current_page === 'dashboard.php' ? 'active' : ''; ?>"><i class='bx bx-grid-alt'></i> Dashboard</a>
    <a href="<?php echo $base; ?>police/view-fir.php" class="<?php echo in_array($current_page, ['view-fir.php', 'view-fir-detail.php']) ? 'active' : ''; ?>"><i class='bx bx-file'></i> View FIRs</a>
    <a href="<?php echo $base; ?>police/add-criminal.php" class="<?php echo $current_page === 'add-criminal.php' ? 'active' : ''; ?>"><i class='bx bx-plus-circle'></i> Add Criminal</a>
    <a href="<?php echo $base; ?>police/view-criminals.php" class="<?php echo in_array($current_page, ['view-criminals.php', 'edit-criminal.php']) ? 'active' : ''; ?>"><i class='bx bx-user-x'></i> View Criminals</a>
    <a href="<?php echo $base; ?>police/add-charge-sheet.php" class="<?php echo $current_page === 'add-charge-sheet.php' ? 'active' : ''; ?>"><i class='bx bx-folder-plus'></i> Add Charge Sheet</a>
    <a href="<?php echo $base; ?>police/view-charge-sheet.php" class="<?php echo $current_page === 'view-charge-sheet.php' ? 'active' : ''; ?>"><i class='bx bx-folder'></i> View Charge Sheet</a>
    <a href="<?php echo $base; ?>police/manage_news.php" class="<?php echo in_array($current_page, ['manage_news.php', 'edit_news.php']) ? 'active' : ''; ?>"><i class='bx bx-news'></i> Manage News</a>
    <a href="<?php echo $base; ?>police/police-station.php" class="<?php echo $current_page === 'police-station.php' ? 'active' : ''; ?>"><i class='bx bx-building'></i> Police Station</a>
    <a href="<?php echo $base; ?>police/add-crime-category.php" class="<?php echo $current_page === 'add-crime-category.php' ? 'active' : ''; ?>"><i class='bx bx-tag'></i> Add Crime Category</a>
    <a href="<?php echo $base; ?>police/manage-crime-categories.php" class="<?php echo $current_page === 'manage-crime-categories.php' ? 'active' : ''; ?>"><i class='bx bx-category'></i> View Crime Categories</a>
    <a href="<?php echo $base; ?>police/search-criminal.php"><i class='bx bx-user-pin'></i> Search Criminal</a>
    <a href="<?php echo $base; ?>police/search-fir.php"><i class='bx bx-file-find'></i> Search FIR</a>
    <a href="<?php echo $base; ?>police/my-profile.php"><i class='bx bx-user'></i> My Profile</a>
    <a href="<?php echo $base; ?>../index.php"><i class='bx bx-globe'></i> Main Website</a>
  </nav>

  <div class="main-content">
    <div class="workspace-container">
      <div class="workspace-topbar">
        <div class="workspace-title-group">
          <h4><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Dashboard'; ?></h4>
        </div>
        <div class="breadcrumb-bar">
          <a href="<?php echo $base; ?>police/dashboard.php"><i class="fas fa-home"></i></a>
          <span>/</span>
          <span>Police</span>
          <?php if (isset($page_title)): ?>
            <span>/</span>
            <span><?php echo htmlspecialchars($page_title); ?></span>
          <?php endif; ?>
          <button class="back-btn" onclick="history.back()" title="Go Back"><i class="fas fa-arrow-left"></i></button>
        </div>
      </div>
      <div class="page-body">