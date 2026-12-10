<?php
require_once '../includes/config.php';
if (!isset($_SESSION['userid'])) {
  header("Location: signin.php");
  exit();
}
$page_title = 'Profile';
$base_url = '../';
$uid = (int) $_SESSION['userid'];
$user = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM tbl_user WHERE id=$uid"));

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name   = mysqli_real_escape_string($con, trim($_POST['name']));
  $email  = mysqli_real_escape_string($con, trim($_POST['email']));
  $mobile = mysqli_real_escape_string($con, trim($_POST['mobile']));
  mysqli_query($con, "UPDATE tbl_user SET FullName='$name',Email='$email',MobileNumber='$mobile' WHERE id=$uid");
  $_SESSION['user_name'] = $name;
  $_SESSION['user_email'] = $email;
  $msg = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Profile updated successfully!</div>";
  $user = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM tbl_user WHERE id=$uid"));
}
include '../includes/user-header.php';
?>

<div class="card" style="max-width:720px;margin:10px auto 24px;">
  <div class="card-title-bar">
    <span><i class="fas fa-user-circle" style="color:#00abf0;margin-right:8px;"></i> Citizen Profile</span>
    <a href="change-password.php" class="btn btn-secondary btn-sm"><i class="fas fa-key"></i> Change Password</a>
  </div>
  <div class="card-body">
    <?php echo $msg; ?>
    <form method="POST">
      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="prof_name">Full Name <span class="req">*</span></label>
          <input type="text" id="prof_name" name="name" class="form-control" required value="<?php echo htmlspecialchars($user['FullName']); ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="prof_email">Email Address <span class="req">*</span></label>
          <input type="email" id="prof_email" name="email" class="form-control" required value="<?php echo htmlspecialchars($user['Email']); ?>">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="prof_mobile">Contact Number</label>
          <input type="text" id="prof_mobile" name="mobile" class="form-control" maxlength="15" value="<?php echo htmlspecialchars($user['MobileNumber']); ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="prof_reg">Registration Date</label>
          <input type="text" id="prof_reg" class="form-control" value="<?php echo htmlspecialchars($user['RegistrationDate']); ?>" readonly>
        </div>
      </div>

      <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Profile</button>
    </form>
  </div>
</div>

<?php include '../includes/user-footer.php'; ?>