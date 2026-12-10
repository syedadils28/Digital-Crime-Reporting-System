<?php
require_once '../includes/config.php';
$page_title = 'Change Password';
$base_url = '../';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $cur = md5(trim($_POST['current']));
  $new = trim($_POST['newpass']);
  $con2 = trim($_POST['confirm']);
  $id = $_SESSION['adminid'];
  $chk = mysqli_fetch_row(mysqli_query($con, "SELECT id FROM tbl_admin WHERE id=$id AND Password='$cur'"));
  if (!$chk) {
    $msg = "<div class='alert alert-danger'><i class='fas fa-times-circle'></i> Current password is incorrect!</div>";
  } elseif ($new !== $con2) {
    $msg = "<div class='alert alert-danger'><i class='fas fa-times-circle'></i> New passwords do not match!</div>";
  } elseif (strlen($new) < 6) {
    $msg = "<div class='alert alert-danger'><i class='fas fa-times-circle'></i> Password must be at least 6 characters!</div>";
  } else {
    mysqli_query($con, "UPDATE tbl_admin SET Password='" . md5($new) . "' WHERE id=$id");
    $msg = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Password changed successfully!</div>";
  }
}
include '../includes/admin-header.php';
?>

<div class="card" style="max-width:560px;margin:10px auto 24px;">
  <div class="card-title-bar">
    Change Password
    <div class="card-controls">
      <button><i class="fas fa-minus"></i></button>
      <button><i class="fas fa-times"></i></button>
    </div>
  </div>
  <div class="card-body">
    <?php echo $msg; ?>
    <form method="POST">
      <table style="width:100%;border-collapse:collapse;">
        <tr>
          <td style="padding:9px 0;width:200px;font-size:13.5px;color:#ededed;font-weight:500;">Current Password <span class="req">*</span></td>
          <td style="padding:9px 0;">
            <div class="input-wrap">
              <input type="password" id="admin_cp_current" name="current" class="form-control" required>
              <button type="button" class="toggle-password" data-target="admin_cp_current" aria-label="Show password"><i class="fas fa-eye"></i></button>
            </div>
          </td>
        </tr>
        <tr>
          <td style="padding:9px 0;font-size:13.5px;color:#ededed;font-weight:500;">New Password <span class="req">*</span></td>
          <td style="padding:9px 0;">
            <div class="input-wrap">
              <input type="password" id="admin_cp_new" name="newpass" class="form-control" required minlength="6">
              <button type="button" class="toggle-password" data-target="admin_cp_new" aria-label="Show password"><i class="fas fa-eye"></i></button>
            </div>
          </td>
        </tr>
        <tr>
          <td style="padding:9px 0;font-size:13.5px;color:#ededed;font-weight:500;">Confirm Password <span class="req">*</span></td>
          <td style="padding:9px 0;">
            <div class="input-wrap">
              <input type="password" id="admin_cp_confirm" name="confirm" class="form-control" required>
              <button type="button" class="toggle-password" data-target="admin_cp_confirm" aria-label="Show password"><i class="fas fa-eye"></i></button>
            </div>
          </td>
        </tr>
        <tr>
          <td></td>
          <td style="padding-top:12px;"><button type="submit" class="btn btn-primary">Update</button></td>
        </tr>
      </table>
    </form>
  </div>
</div>

<?php include '../includes/admin-footer.php'; ?>