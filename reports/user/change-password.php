<?php
require_once '../includes/config.php';
if (!isset($_SESSION['userid'])) {
  header("Location: signin.php");
  exit();
}
$page_title = 'Change Password';
$base_url = '../';
$uid = (int) $_SESSION['userid'];

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $cur_raw = trim($_POST['current'] ?? '');
  $new     = trim($_POST['newpass'] ?? '');
  $con2    = trim($_POST['confirm'] ?? '');

  $stmt = $con->prepare("SELECT Password FROM tbl_user WHERE id=?");
  $stmt->bind_param("i", $uid);
  $stmt->execute();
  $res = $stmt->get_result();
  $row = $res->fetch_assoc();
  $stmt->close();

  $stored = $row['Password'] ?? '';
  $validCurrent = $stored !== '' && (password_verify($cur_raw, $stored) || md5($cur_raw) === $stored);

  if (!$validCurrent) {
    $msg = "<div class='alert alert-danger'><i class='fas fa-times-circle'></i> Current password is incorrect!</div>";
  } elseif ($new !== $con2) {
    $msg = "<div class='alert alert-danger'><i class='fas fa-times-circle'></i> New passwords do not match!</div>";
  } elseif (strlen($new) < 6) {
    $msg = "<div class='alert alert-danger'><i class='fas fa-times-circle'></i> Password must be at least 6 characters!</div>";
  } else {
    $hashed = password_hash($new, PASSWORD_DEFAULT);
    $upd = $con->prepare("UPDATE tbl_user SET Password=? WHERE id=?");
    $upd->bind_param("si", $hashed, $uid);
    $upd->execute();
    $upd->close();
    $msg = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Password changed successfully!</div>";
  }
}
include '../includes/user-header.php';
?>

<div class="card" style="max-width:560px;margin:10px auto 24px;">
  <div class="card-title-bar">
    <span><i class="fas fa-key" style="color:#00abf0;margin-right:8px;"></i> Change Password</span>
    <a href="profile.php" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back to Profile</a>
  </div>
  <div class="card-body">
    <?php echo $msg; ?>
    <form method="POST">
      <div class="form-group">
        <label class="form-label" for="cp_current">Current Password <span class="req">*</span></label>
        <div class="input-wrap">
          <input type="password" id="cp_current" name="current" class="form-control" placeholder="Enter current password" required>
          <button type="button" class="toggle-password" data-target="cp_current" aria-label="Show password">
            <i class="fas fa-eye"></i>
          </button>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="cp_new">New Password <span class="req">*</span></label>
        <div class="input-wrap">
          <input type="password" id="cp_new" name="newpass" class="form-control" placeholder="Minimum 6 characters" required minlength="6">
          <button type="button" class="toggle-password" data-target="cp_new" aria-label="Show password">
            <i class="fas fa-eye"></i>
          </button>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="cp_confirm">Confirm Password <span class="req">*</span></label>
        <div class="input-wrap">
          <input type="password" id="cp_confirm" name="confirm" class="form-control" placeholder="Re-enter new password" required>
          <button type="button" class="toggle-password" data-target="cp_confirm" aria-label="Show password">
            <i class="fas fa-eye"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Update Password</button>
    </form>
  </div>
</div>

<?php include '../includes/user-footer.php'; ?>