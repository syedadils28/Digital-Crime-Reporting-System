<?php
require_once '../includes/config.php';
if (!isset($_SESSION['adminid'])) {
    header("Location: login.php");
    exit();
}

$page_title = 'Registered Users';
$base_url = '../';
$breadcrumb = [['label' => 'Manage'], ['label' => 'Registered Users']];
$err = '';

// Edit User
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editid'])) {
    $uid     = (int) $_POST['editid'];
    $name    = trim($_POST['fullname'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $mobile  = trim($_POST['mobile'] ?? '');
    $status  = (isset($_POST['status']) && $_POST['status'] === '0') ? 0 : 1;
    $newpass = trim($_POST['new_password'] ?? '');

    if ($name === '' || $email === '' || $mobile === '') {
        $err = 'Full Name, Email, and Mobile Number are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err = 'Please enter a valid email address.';
    } elseif ($newpass !== '' && strlen($newpass) < 6) {
        $err = 'New password must be at least 6 characters.';
    } else {
        $chk = $con->prepare("SELECT id FROM tbl_user WHERE Email = ? AND id != ?");
        $chk->bind_param("si", $email, $uid);
        $chk->execute();
        $chk->store_result();

        if ($chk->num_rows > 0) {
            $err = 'Email is already registered to another user.';
        } else {
            if ($newpass !== '') {
                $hashed = password_hash($newpass, PASSWORD_DEFAULT);
                $upd = $con->prepare("UPDATE tbl_user SET FullName = ?, Email = ?, MobileNumber = ?, Status = ?, Password = ? WHERE id = ?");
                $upd->bind_param("sssisi", $name, $email, $mobile, $status, $hashed, $uid);
            } else {
                $upd = $con->prepare("UPDATE tbl_user SET FullName = ?, Email = ?, MobileNumber = ?, Status = ? WHERE id = ?");
                $upd->bind_param("sssii", $name, $email, $mobile, $status, $uid);
            }
            $upd->execute();
            $upd->close();
            $chk->close();
            header("Location: view-users.php?msg=updated");
            exit();
        }
        $chk->close();
    }
}

// Toggle Active/Inactive Status
if (isset($_GET['toggle'])) {
    $uid = (int) $_GET['toggle'];
    $stmt = $con->prepare("UPDATE tbl_user SET Status = IF(Status = 1, 0, 1) WHERE id = ?");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $stmt->close();
    header("Location: view-users.php?msg=updated");
    exit();
}

// Delete User
if (isset($_GET['del'])) {
    $uid = (int) $_GET['del'];
    $stmt = $con->prepare("DELETE FROM tbl_user WHERE id = ?");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $stmt->close();
    header("Location: view-users.php?msg=deleted");
    exit();
}

// Summary stats
$total_users    = (int) mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM tbl_user"))[0];
$active_users   = (int) mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM tbl_user WHERE Status = 1"))[0];
$inactive_users = (int) mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM tbl_user WHERE Status = 0"))[0];

// Search filter
$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $like = '%' . $search . '%';
    $stmt = $con->prepare(
        "SELECT u.id, u.FullName, u.Email, u.MobileNumber, u.Status, u.RegistrationDate,
                COUNT(f.id) AS fir_count
         FROM tbl_user u
         LEFT JOIN tbl_fir f ON f.UserID = u.id
         WHERE u.FullName LIKE ? OR u.Email LIKE ? OR u.MobileNumber LIKE ?
         GROUP BY u.id
         ORDER BY u.id DESC"
    );
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $users = $stmt->get_result();
} else {
    $users = mysqli_query(
        $con,
        "SELECT u.id, u.FullName, u.Email, u.MobileNumber, u.Status, u.RegistrationDate,
                COUNT(f.id) AS fir_count
         FROM tbl_user u
         LEFT JOIN tbl_fir f ON f.UserID = u.id
         GROUP BY u.id
         ORDER BY u.id DESC"
    );
}

include '../includes/admin-header.php';
?>

<style>
.user-summary-row {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 18px;
  margin-bottom: 22px;
}

.user-sum-box {
  background: rgba(17, 46, 66, 0.92);
  border: 2px solid #081b29;
  border-radius: 12px;
  box-shadow: 0 0 12px rgba(255, 255, 255, 0.16);
  padding: 18px 20px;
  display: flex;
  align-items: center;
  gap: 14px;
}

.user-sum-box i {
  font-size: 30px;
  color: #00abf0;
}

.user-sum-box.active i   { color: #00f9a6; }
.user-sum-box.inactive i { color: #ff8a80; }

.user-sum-box h3 {
  font-size: 24px;
  font-weight: 700;
  color: #ffffff;
  line-height: 1.1;
}

.user-sum-box p {
  font-size: 13px;
  color: #b8c9d6;
}

.search-bar-form {
  display: flex;
  gap: 10px;
  align-items: center;
  flex-wrap: wrap;
}

@media (max-width: 768px) {
  .user-summary-row {
    grid-template-columns: 1fr;
  }
}
</style>

<?php if (isset($_GET['msg'])): ?>
  <div class="alert alert-success"><i class="fas fa-check-circle"></i> User <?php echo htmlspecialchars($_GET['msg']); ?> successfully!</div>
<?php endif; ?>
<?php if ($err !== ''): ?>
  <div class="alert alert-danger"><i class="fas fa-times-circle"></i> <?php echo htmlspecialchars($err); ?></div>
<?php endif; ?>

<!-- Summary Cards -->
<div class="user-summary-row">
  <div class="user-sum-box">
    <i class="fas fa-users"></i>
    <div>
      <h3><?php echo $total_users; ?></h3>
      <p>Total Registered Citizens</p>
    </div>
  </div>

  <div class="user-sum-box active">
    <i class="fas fa-user-check"></i>
    <div>
      <h3><?php echo $active_users; ?></h3>
      <p>Active Accounts</p>
    </div>
  </div>

  <div class="user-sum-box inactive">
    <i class="fas fa-user-times"></i>
    <div>
      <h3><?php echo $inactive_users; ?></h3>
      <p>Inactive Accounts</p>
    </div>
  </div>
</div>

<!-- Registered Users Table -->
<div class="card">
  <div class="card-title-bar" style="flex-wrap:wrap;gap:12px;">
    <span><i class="fas fa-users" style="color:#00abf0;margin-right:8px;"></i> Registered Citizens (<?php echo mysqli_num_rows($users); ?>)</span>
    <form method="GET" class="search-bar-form">
      <input type="text" name="q" class="form-control" style="width:240px;padding:6px 12px;"
             placeholder="Search name, email, mobile..." value="<?php echo htmlspecialchars($search); ?>">
      <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Search</button>
      <?php if ($search !== ''): ?>
        <a href="view-users.php" class="btn btn-secondary btn-sm">Reset</a>
      <?php endif; ?>
    </form>
  </div>
  <div class="card-body" style="padding:0;">
    <div class="table-wrapper">
      <table class="crms-table">
        <thead>
          <tr>
            <th class="sno">S.No</th>
            <th>User ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Mobile Number</th>
            <th>FIRs Filed</th>
            <th>Status</th>
            <th>Registered On</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php $i = 1; while ($row = mysqli_fetch_assoc($users)): ?>
          <tr>
            <td><?php echo $i++; ?></td>
            <td><strong>#<?php echo (int) $row['id']; ?></strong></td>
            <td><?php echo htmlspecialchars($row['FullName']); ?></td>
            <td><?php echo htmlspecialchars($row['Email']); ?></td>
            <td><?php echo htmlspecialchars($row['MobileNumber']); ?></td>
            <td><span class="badge badge-inprogress"><?php echo (int) $row['fir_count']; ?></span></td>
            <td>
              <?php if ((int) $row['Status'] === 1): ?>
                <span class="badge badge-active">Active</span>
              <?php else: ?>
                <span class="badge badge-inactive">Inactive</span>
              <?php endif; ?>
            </td>
            <td><?php echo date('d M Y', strtotime($row['RegistrationDate'])); ?></td>
            <td style="white-space:nowrap;">
              <button type="button" class="btn btn-sm btn-edit"
                data-id="<?php echo (int) $row['id']; ?>"
                data-name="<?php echo htmlspecialchars($row['FullName'], ENT_QUOTES); ?>"
                data-email="<?php echo htmlspecialchars($row['Email'], ENT_QUOTES); ?>"
                data-mobile="<?php echo htmlspecialchars($row['MobileNumber'], ENT_QUOTES); ?>"
                data-status="<?php echo (int) $row['Status']; ?>"
                onclick="openUserEdit(this)">Edit</button>
              <a href="view-users.php?toggle=<?php echo (int) $row['id']; ?>" class="btn btn-sm btn-warning">
                <?php echo (int) $row['Status'] === 1 ? 'Deactivate' : 'Activate'; ?>
              </a>
              <a href="view-users.php?del=<?php echo (int) $row['id']; ?>" class="btn btn-sm btn-delete"
                 onclick="return confirm('Delete this user account?')">Delete</a>
            </td>
          </tr>
          <?php endwhile; ?>
          <?php if (mysqli_num_rows($users) === 0): ?>
          <tr>
            <td colspan="9" style="text-align:center;padding:28px;color:#a9c0d1;">
              No registered users found<?php echo $search !== '' ? ' matching "' . htmlspecialchars($search) . '"' : ''; ?>.
            </td>
          </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Edit User Modal -->
<div id="editUserModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.65);z-index:3000;align-items:center;justify-content:center;padding:20px;">
  <div style="background:#112e42;border:1.5px solid #00abf0;color:#ededed;border-radius:10px;width:540px;max-width:100%;max-height:90vh;overflow-y:auto;box-shadow:0 12px 32px rgba(0,0,0,0.55);">
    <div style="background:#081b29;color:#fff;padding:14px 18px;font-size:15px;font-weight:600;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid rgba(0,171,240,0.3);">
      <span><i class="fas fa-user-edit" style="color:#00abf0;margin-right:8px;"></i> Edit Citizen Details</span>
      <button type="button" onclick="closeUserEdit()" style="background:none;border:none;color:#fff;cursor:pointer;font-size:20px;line-height:1;">&times;</button>
    </div>
    <form method="POST" action="" style="padding:20px;">
      <input type="hidden" name="editid" id="edit_user_id">

      <div class="form-group">
        <label class="form-label" for="edit_user_name">Full Name <span class="req">*</span></label>
        <input type="text" name="fullname" id="edit_user_name" class="form-control" required>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="edit_user_email">Email Address <span class="req">*</span></label>
          <input type="email" name="email" id="edit_user_email" class="form-control" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="edit_user_mobile">Mobile Number <span class="req">*</span></label>
          <input type="text" name="mobile" id="edit_user_mobile" class="form-control" required maxlength="15">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="edit_user_status">Status <span class="req">*</span></label>
          <select name="status" id="edit_user_status" class="form-control" required>
            <option value="1">Active</option>
            <option value="0">Inactive</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label" for="edit_user_pass">Reset Password <span style="color:#8aa5b8;font-weight:400;">(Optional)</span></label>
          <div class="input-wrap">
            <input type="password" name="new_password" id="edit_user_pass" class="form-control" minlength="6" placeholder="Leave blank to keep">
            <button type="button" class="toggle-password" data-target="edit_user_pass" aria-label="Show password">
              <i class="fas fa-eye"></i>
            </button>
          </div>
        </div>
      </div>

      <div style="display:flex;gap:10px;margin-top:8px;">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update User</button>
        <button type="button" onclick="closeUserEdit()" class="btn btn-secondary">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script>
function openUserEdit(btn) {
  document.getElementById('edit_user_id').value = btn.dataset.id;
  document.getElementById('edit_user_name').value = btn.dataset.name;
  document.getElementById('edit_user_email').value = btn.dataset.email;
  document.getElementById('edit_user_mobile').value = btn.dataset.mobile;
  document.getElementById('edit_user_status').value = btn.dataset.status;
  document.getElementById('edit_user_pass').value = '';
  document.getElementById('editUserModal').style.display = 'flex';
}
function closeUserEdit() {
  document.getElementById('editUserModal').style.display = 'none';
}
</script>

<?php include '../includes/admin-footer.php'; ?>
