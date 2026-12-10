<?php
require_once '../includes/config.php';
$page_title = 'Manage Police';
$base_url = '../';
$breadcrumb = [['label' => 'Manage'], ['label' => 'Police']];
$err = '';

if (isset($_GET['del'])) {
  $id = (int)$_GET['del'];
  mysqli_query($con, "DELETE FROM tbl_police WHERE id=$id");
  header("Location: manage-police.php?msg=deleted");
  exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editid'])) {
  $id = (int)$_POST['editid'];
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $mobile_raw = trim($_POST['mobile'] ?? '');
  $address = trim($_POST['address'] ?? '');
  $status = (isset($_POST['status']) && $_POST['status'] === '0') ? 0 : 1;
  $newpass = trim($_POST['password'] ?? '');

  if ($name === '' || $mobile_raw === '' || $address === '') {
    $err = 'Name, Mobile Number, and Address are required.';
  } elseif (!preg_match('/^[0-9]{10}$/', $mobile_raw)) {
    $err = 'Please enter a valid 10-digit mobile number.';
  } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $err = 'Please enter a valid email address.';
  } elseif ($newpass !== '' && strlen($newpass) < 6) {
    $err = 'New password must be at least 6 characters.';
  } else {
    if ($newpass !== '') {
      $hashed = md5($newpass);
      $enc = crms_encrypt_pwd($newpass);
      $upd = $con->prepare("UPDATE tbl_police SET Name=?, Email=?, MobileNumber=?, Address=?, Status=?, Password=?, PasswordEnc=? WHERE id=?");
      $upd->bind_param("ssssissi", $name, $email, $mobile_raw, $address, $status, $hashed, $enc, $id);
    } else {
      $upd = $con->prepare("UPDATE tbl_police SET Name=?, Email=?, MobileNumber=?, Address=?, Status=? WHERE id=?");
      $upd->bind_param("ssssii", $name, $email, $mobile_raw, $address, $status, $id);
    }
    $upd->execute();
    $upd->close();
    header("Location: manage-police.php?msg=updated");
    exit();
  }
}

$police = mysqli_query($con, "SELECT p.*,ps.PoliceStationName FROM tbl_police p LEFT JOIN tbl_policestation ps ON p.PoliceStationID=ps.id ORDER BY p.id");
include '../includes/admin-header.php';
?>

<?php if (isset($_GET['msg'])): ?>
  <div class="alert alert-success"><i class="fas fa-check-circle"></i> Record <?php echo htmlspecialchars($_GET['msg']); ?> successfully!</div>
<?php endif; ?>
<?php if ($err !== ''): ?>
  <div class="alert alert-danger"><i class="fas fa-times-circle"></i> <?php echo htmlspecialchars($err); ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-title-bar">
    <span><i class="fas fa-user-shield" style="color:#00abf0;margin-right:8px;"></i> Manage Police (<?php echo mysqli_num_rows($police); ?>)</span>
    <a href="add-police.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Police</a>
  </div>
  <div class="card-body" style="padding:0;">
    <div class="table-wrapper">
      <table class="crms-table">
        <thead>
          <tr>
            <th class="sno">S.No</th>
            <th>Police ID</th>
            <th>Name(s)</th>
            <th>Police Station</th>
            <th>Mobile Number</th>
            <th>Email</th>
            <th>Password</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php $i = 1;
          while ($row = mysqli_fetch_assoc($police)): ?>
            <tr>
              <td class="sno"><?php echo $i++; ?></td>
              <td style="white-space:nowrap;"><span class="badge badge-inprogress"><?php echo htmlspecialchars($row['PoliceID']); ?></span></td>
              <td><strong><?php echo htmlspecialchars($row['Name']); ?></strong></td>
              <td><?php echo htmlspecialchars($row['PoliceStationName'] ?: '-'); ?></td>
              <td style="white-space:nowrap;"><?php echo htmlspecialchars($row['MobileNumber']); ?></td>
              <td><?php echo htmlspecialchars($row['Email'] ?: '-'); ?></td>
              <td style="white-space:nowrap;">
                <?php $plain_pwd = !empty($row['PasswordEnc']) ? crms_decrypt_pwd($row['PasswordEnc']) : null; ?>
                <?php if ($plain_pwd !== null && $plain_pwd !== ''): ?>
                  <div style="display:inline-flex;align-items:center;gap:8px;">
                    <span class="pwd-mask" style="font-family:monospace;font-size:13px;letter-spacing:1.5px;color:#e2edf5;" data-pwd="<?php echo htmlspecialchars($plain_pwd, ENT_QUOTES); ?>">&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;</span>
                    <button type="button" onclick="toggleRowPwd(this)" aria-label="Show password" title="Show / Hide Password"
                      style="background:transparent;border:none;color:#00abf0;cursor:pointer;font-size:14px;padding:2px 4px;">
                      <i class="fas fa-eye"></i>
                    </button>
                  </div>
                <?php else: ?>
                  <span style="letter-spacing:2px;color:#8aa5b8;" title="Saved before encryption support — set a new password via Edit to view">&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;</span>
                  <span style="font-size:11px;color:#8aa5b8;margin-left:4px;">(Set via Edit)</span>
                <?php endif; ?>
              </td>
              <td style="white-space:nowrap;">
                <!-- FIX: Use data-* attributes instead of inline JS arguments -->
                <!-- This prevents breakage when Name/Address contain quotes or special chars -->
                <button class="btn btn-sm btn-edit"
                  data-id="<?php echo $row['id']; ?>"
                  data-name="<?php echo htmlspecialchars($row['Name'], ENT_QUOTES); ?>"
                  data-email="<?php echo htmlspecialchars($row['Email'], ENT_QUOTES); ?>"
                  data-mobile="<?php echo htmlspecialchars($row['MobileNumber'], ENT_QUOTES); ?>"
                  data-address="<?php echo htmlspecialchars($row['Address'], ENT_QUOTES); ?>"
                  data-status="<?php echo (int)$row['Status']; ?>"
                  data-curpwd="<?php echo htmlspecialchars($plain_pwd ?? '', ENT_QUOTES); ?>"
                  onclick="openEdit(this)">Edit</button>
                <a href="manage-police.php?del=<?php echo $row['id']; ?>" class="btn btn-sm btn-delete" onclick="return confirm('Delete?')">Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
          <?php if (mysqli_num_rows($police) === 0): ?>
            <tr>
              <td colspan="8" style="text-align:center;padding:28px;color:#a9c0d1;">No police officers added yet. <a href="add-police.php" style="color:#00abf0;font-weight:600;">Add your first police officer &rarr;</a></td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div id="editModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.65);z-index:3000;align-items:center;justify-content:center;padding:20px;">
  <div style="background:#112e42;border:1.5px solid #00abf0;color:#ededed;border-radius:10px;width:480px;max-width:100%;max-height:90vh;overflow-y:auto;box-shadow:0 12px 32px rgba(0,0,0,0.55);">
    <div style="background:#081b29;color:#fff;padding:14px 18px;font-size:15px;font-weight:600;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid rgba(0,171,240,0.3);position:sticky;top:0;">
      <span>Edit Police</span>
      <button type="button" onclick="closeEdit()" style="background:none;border:none;color:#fff;cursor:pointer;font-size:20px;line-height:1;">&times;</button>
    </div>
    <form method="POST" action="" style="padding:20px;">
      <input type="hidden" name="editid" id="editid">
      <div class="form-group">
        <label class="form-label">Name <span class="req">*</span></label>
        <input type="text" name="name" id="ename" class="form-control" required>
      </div>
      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" name="email" id="eemail" class="form-control">
      </div>
      <div class="form-group">
        <label class="form-label">Mobile Number <span class="req">*</span></label>
        <input type="text" name="mobile" id="emobile" class="form-control" required maxlength="10" minlength="10" pattern="[0-9]{10}" inputmode="numeric" title="Enter a 10-digit mobile number" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)">
      </div>
      <div class="form-group">
        <label class="form-label">Address <span class="req">*</span></label>
        <textarea name="address" id="eaddress" class="form-control" required></textarea>
      </div>
      <div class="form-group">
        <label class="form-label" for="ecurpassword">Current Password</label>
        <div class="input-wrap">
          <input type="password" id="ecurpassword" class="form-control" readonly placeholder="Set a new password below to enable view">
          <button type="button" class="toggle-password" id="ecurpwdtoggle" data-target="ecurpassword" aria-label="Show password">
            <i class="fas fa-eye"></i>
          </button>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="epassword">New Password <span style="color:#8aa5b8;font-weight:400;">(Optional)</span></label>
          <div class="input-wrap">
            <input type="password" name="password" id="epassword" class="form-control" minlength="6" placeholder="Leave blank to keep">
            <button type="button" class="toggle-password" data-target="epassword" aria-label="Show password">
              <i class="fas fa-eye"></i>
            </button>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label" for="estatus">Status</label>
          <select name="status" id="estatus" class="form-control">
            <option value="1">Active</option>
            <option value="0">Inactive</option>
          </select>
        </div>
      </div>
      <button type="submit" class="btn btn-primary">Update</button>
      <button type="button" onclick="closeEdit()" class="btn btn-secondary" style="margin-left:8px;">Cancel</button>
    </form>
  </div>
</div>

<script>
  // FIX: Accept the button element itself, read values from data-* attributes
  // dataset automatically decodes HTML entities, so special chars work perfectly
  function openEdit(btn) {
    document.getElementById('editid').value = btn.dataset.id;
    document.getElementById('ename').value = btn.dataset.name;
    document.getElementById('eemail').value = btn.dataset.email;
    document.getElementById('emobile').value = btn.dataset.mobile;
    document.getElementById('eaddress').value = btn.dataset.address;
    document.getElementById('estatus').value = btn.dataset.status;

    var curPwInput = document.getElementById('ecurpassword');
    var curPwToggle = document.getElementById('ecurpwdtoggle');
    var curIcon = curPwToggle ? curPwToggle.querySelector('i') : null;
    curPwInput.type = 'password';
    if (curIcon) {
      curIcon.classList.add('fa-eye');
      curIcon.classList.remove('fa-eye-slash');
    }
    if (btn.dataset.curpwd) {
      curPwInput.value = btn.dataset.curpwd;
      if (curPwToggle) curPwToggle.style.display = 'inline-block';
    } else {
      curPwInput.value = '';
      if (curPwToggle) curPwToggle.style.display = 'none';
    }

    var pwInput = document.getElementById('epassword');
    pwInput.value = '';
    pwInput.type = 'password';
    var toggleIcon = pwInput.parentElement.querySelector('.toggle-password i');
    if (toggleIcon) {
      toggleIcon.classList.add('fa-eye');
      toggleIcon.classList.remove('fa-eye-slash');
    }
    document.getElementById('editModal').style.display = 'flex';
  }

  function closeEdit() {
    document.getElementById('editModal').style.display = 'none';
  }

  function toggleRowPwd(btn) {
    var span = btn.parentElement.querySelector('.pwd-mask');
    var icon = btn.querySelector('i');
    if (!span || !icon) return;
    if (span.dataset.shown === '1') {
      span.textContent = '\u2022\u2022\u2022\u2022\u2022\u2022\u2022\u2022';
      span.style.letterSpacing = '1.5px';
      span.style.color = '#e2edf5';
      span.dataset.shown = '0';
      icon.classList.add('fa-eye');
      icon.classList.remove('fa-eye-slash');
      btn.setAttribute('aria-label', 'Show password');
    } else {
      span.textContent = span.dataset.pwd;
      span.style.letterSpacing = '0.3px';
      span.style.color = '#00f9a6';
      span.dataset.shown = '1';
      icon.classList.remove('fa-eye');
      icon.classList.add('fa-eye-slash');
      btn.setAttribute('aria-label', 'Hide password');
    }
  }
</script>

<?php include '../includes/admin-footer.php'; ?>