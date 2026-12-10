<?php
require_once '../includes/config.php';
if (!isset($_SESSION['adminid'])) {
  header("Location: login.php");
  exit();
}

$page_title = 'Manage Police Stations';
$base_url = '../';
$breadcrumb = [['label' => 'Manage'], ['label' => 'Police Stations']];
$err = '';

// Toggle Active / Inactive
if (isset($_GET['toggle'])) {
  $id = (int) $_GET['toggle'];
  $stmt = $con->prepare("UPDATE tbl_policestation SET Status = IF(Status = 1, 0, 1) WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $stmt->close();
  header("Location: manage-police-stations.php?msg=updated");
  exit();
}

// Delete
if (isset($_GET['del'])) {
  $id = (int) $_GET['del'];
  $stmt = $con->prepare("DELETE FROM tbl_policestation WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $stmt->close();
  header("Location: manage-police-stations.php?msg=deleted");
  exit();
}

// Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editid'])) {
  $id        = (int) $_POST['editid'];
  $name      = trim($_POST['name'] ?? '');
  $code      = strtoupper(trim($_POST['code'] ?? ''));
  $district  = trim($_POST['district'] ?? '');
  $city      = trim($_POST['city_taluk'] ?? '');
  $address   = trim($_POST['address'] ?? '');
  $contact   = trim($_POST['contact_number'] ?? '');
  $email     = trim($_POST['email'] ?? '');
  $inspector = trim($_POST['inspector_name'] ?? '');
  $status    = (isset($_POST['status']) && $_POST['status'] === '0') ? 0 : 1;

  if ($name === '' || $code === '' || $district === '' || $city === '' || $address === '' || $contact === '' || $inspector === '') {
    $err = "All required fields must be filled.";
  } elseif (!preg_match('/^([0-9]{10}|0[0-9]{2,4}-[0-9]{6,8})$/', $contact) || strlen(str_replace('-', '', $contact)) > 11) {
    $err = "Please enter a valid contact number (e.g. 08182-261414 or 10-digit mobile).";
  } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $err = "Please enter a valid email address.";
  } else {
    $chk = $con->prepare("SELECT id FROM tbl_policestation WHERE PoliceStationCode = ? AND id != ?");
    $chk->bind_param("si", $code, $id);
    $chk->execute();
    $chk->store_result();

    if ($chk->num_rows > 0) {
      $err = "Police Station Code already exists for another station!";
    } else {
      $email_val = $email !== '' ? $email : null;
      $upd = $con->prepare(
        "UPDATE tbl_policestation
                 SET PoliceStationName = ?, PoliceStationCode = ?, District = ?, CityTaluk = ?,
                     Address = ?, ContactNumber = ?, Email = ?, InspectorName = ?, Status = ?
                 WHERE id = ?"
      );
      $upd->bind_param("ssssssssii", $name, $code, $district, $city, $address, $contact, $email_val, $inspector, $status, $id);
      $upd->execute();
      $upd->close();
      $chk->close();
      header("Location: manage-police-stations.php?msg=updated");
      exit();
    }
    $chk->close();
  }
}

$stations = mysqli_query($con, "SELECT * FROM tbl_policestation ORDER BY id ASC");
include '../includes/admin-header.php';
?>

<?php if (isset($_GET['msg'])): ?>
  <div class="alert alert-success"><i class="fas fa-check-circle"></i> Station <?php echo htmlspecialchars($_GET['msg']); ?> successfully!</div>
<?php endif; ?>
<?php if ($err !== ''): ?>
  <div class="alert alert-danger"><i class="fas fa-times-circle"></i> <?php echo htmlspecialchars($err); ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-title-bar">
    <span><i class="fas fa-building" style="color:#00abf0;margin-right:8px;"></i> Manage Police Stations (<?php echo mysqli_num_rows($stations); ?>)</span>
    <a href="add-police-station.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Police Station</a>
  </div>
  <div class="card-body" style="padding:0;">
    <div class="table-wrapper">
      <table class="crms-table">
        <thead>
          <tr>
            <th class="sno">S.No</th>
            <th>Station Name</th>
            <th>Code</th>
            <th>District</th>
            <th>City / Taluk</th>
            <th>Contact</th>
            <th>Inspector</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php $i = 1;
          while ($row = mysqli_fetch_assoc($stations)): ?>
            <tr id="row<?php echo (int)$row['id']; ?>">
              <td class="sno"><?php echo $i++; ?></td>
              <td style="min-width:230px;">
                <strong style="display:block;white-space:nowrap;color:#ffffff;"><?php echo htmlspecialchars($row['PoliceStationName']); ?></strong>
                <?php if (!empty($row['Address'])): ?>
                  <div style="font-size:11.5px;color:#8aa5b8;line-height:1.35;margin-top:2px;max-width:260px;" title="<?php echo htmlspecialchars($row['Address'], ENT_QUOTES); ?>">
                    <?php echo htmlspecialchars(mb_strimwidth($row['Address'], 0, 68, '...')); ?>
                  </div>
                <?php endif; ?>
              </td>
              <td style="white-space:nowrap;"><span class="badge badge-inprogress"><?php echo htmlspecialchars($row['PoliceStationCode']); ?></span></td>
              <td style="white-space:nowrap;"><?php echo htmlspecialchars($row['District'] ?: '-'); ?></td>
              <td style="white-space:nowrap;"><?php echo htmlspecialchars($row['CityTaluk'] ?: '-'); ?></td>
              <td>
                <div style="white-space:nowrap;"><?php echo htmlspecialchars($row['ContactNumber'] ?: '-'); ?></div>
                <?php if (!empty($row['Email'])): ?>
                  <div style="font-size:11px;color:#8aa5b8;white-space:nowrap;"><?php echo htmlspecialchars($row['Email']); ?></div>
                <?php endif; ?>
              </td>
              <td style="min-width:155px;"><?php echo htmlspecialchars($row['InspectorName'] ?: '-'); ?></td>
              <td style="white-space:nowrap;">
                <?php if ((int)$row['Status'] === 1): ?>
                  <span class="badge badge-active">Active</span>
                <?php else: ?>
                  <span class="badge badge-inactive">Inactive</span>
                <?php endif; ?>
              </td>
              <td style="white-space:nowrap;">
                <button type="button" class="btn btn-sm btn-edit"
                  data-id="<?php echo (int)$row['id']; ?>"
                  data-name="<?php echo htmlspecialchars($row['PoliceStationName'], ENT_QUOTES); ?>"
                  data-code="<?php echo htmlspecialchars($row['PoliceStationCode'], ENT_QUOTES); ?>"
                  data-district="<?php echo htmlspecialchars($row['District'] ?? '', ENT_QUOTES); ?>"
                  data-city="<?php echo htmlspecialchars($row['CityTaluk'] ?? '', ENT_QUOTES); ?>"
                  data-address="<?php echo htmlspecialchars($row['Address'] ?? '', ENT_QUOTES); ?>"
                  data-contact="<?php echo htmlspecialchars($row['ContactNumber'] ?? '', ENT_QUOTES); ?>"
                  data-email="<?php echo htmlspecialchars($row['Email'] ?? '', ENT_QUOTES); ?>"
                  data-inspector="<?php echo htmlspecialchars($row['InspectorName'] ?? '', ENT_QUOTES); ?>"
                  data-status="<?php echo (int)$row['Status']; ?>"
                  onclick="openEdit(this)">Edit</button>
                <a href="manage-police-stations.php?toggle=<?php echo (int)$row['id']; ?>" class="btn btn-sm btn-warning">
                  <?php echo (int)$row['Status'] === 1 ? 'Deactivate' : 'Activate'; ?>
                </a>
                <a href="manage-police-stations.php?del=<?php echo (int)$row['id']; ?>" class="btn btn-sm btn-delete" onclick="return confirm('Delete this station?')">Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
          <?php if (mysqli_num_rows($stations) === 0): ?>
            <tr>
              <td colspan="9" style="text-align:center;padding:28px;color:#a9c0d1;">No police stations added yet. <a href="add-police-station.php" style="color:#00abf0;font-weight:600;">Add your first police station &rarr;</a></td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div id="editModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.65);z-index:3000;align-items:center;justify-content:center;padding:20px;">
  <div style="background:#112e42;border:1.5px solid #00abf0;color:#ededed;border-radius:10px;width:640px;max-width:100%;max-height:90vh;overflow-y:auto;box-shadow:0 12px 32px rgba(0,0,0,0.55);">
    <div style="background:#081b29;color:#fff;padding:14px 18px;font-size:15px;font-weight:600;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid rgba(0,171,240,0.3);">
      <span>Edit Police Station</span>
      <button type="button" onclick="closeEdit()" style="background:none;border:none;color:#fff;cursor:pointer;font-size:20px;line-height:1;">&times;</button>
    </div>
    <form method="POST" action="" style="padding:20px;">
      <input type="hidden" name="editid" id="editid">
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Police Station Name <span class="req">*</span></label>
          <input type="text" name="name" id="editname" class="form-control" required>
        </div>
        <div class="form-group">
          <label class="form-label">Police Station Code <span class="req">*</span></label>
          <input type="text" name="code" id="editcode" class="form-control" required>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="editdistrict">District <span class="req">*</span></label>
          <select name="district" id="editdistrict" class="form-control" required>
            <option value="">-- Select District --</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label" for="editcity">City / Taluk <span class="req">*</span></label>
          <select name="city_taluk" id="editcity" class="form-control" required>
            <option value="">-- Select District First --</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Police Station Address <span class="req">*</span></label>
        <textarea name="address" id="editaddress" class="form-control" rows="2" required></textarea>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Contact Number <span class="req">*</span></label>
          <input type="text" name="contact_number" id="editcontact" class="form-control" required maxlength="12" minlength="10" pattern="([0-9]{10}|0[0-9]{2,4}-[0-9]{6,8})" inputmode="tel" title="Enter landline with STD code (e.g. 08182-261414) or 10-digit mobile" placeholder="e.g. 08182-261414" oninput="this.value=this.value.replace(/[^0-9-]/g,'').slice(0,12)">
        </div>
        <div class="form-group">
          <label class="form-label">Email Address</label>
          <input type="email" name="email" id="editemail" class="form-control">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Inspector Name <span class="req">*</span></label>
          <input type="text" name="inspector_name" id="editinspector" class="form-control" required>
        </div>
        <div class="form-group">
          <label class="form-label">Status <span class="req">*</span></label>
          <select name="status" id="editstatus" class="form-control" required>
            <option value="1">Active</option>
            <option value="0">Inactive</option>
          </select>
        </div>
      </div>

      <div style="display:flex;gap:10px;margin-top:6px;">
        <button type="submit" class="btn btn-primary">Update Station</button>
        <button type="button" onclick="closeEdit()" class="btn btn-secondary">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script src="../js/districts.js"></script>
<script>
  initDistrictCity('editdistrict', 'editcity', '', '');

  function openEdit(btn) {
    document.getElementById('editid').value = btn.dataset.id;
    document.getElementById('editname').value = btn.dataset.name;
    document.getElementById('editcode').value = btn.dataset.code;
    setDistrictCity('editdistrict', 'editcity', btn.dataset.district, btn.dataset.city);
    document.getElementById('editaddress').value = btn.dataset.address;
    document.getElementById('editcontact').value = btn.dataset.contact;
    document.getElementById('editemail').value = btn.dataset.email;
    document.getElementById('editinspector').value = btn.dataset.inspector;
    document.getElementById('editstatus').value = btn.dataset.status;
    document.getElementById('editModal').style.display = 'flex';
  }

  function closeEdit() {
    document.getElementById('editModal').style.display = 'none';
  }
</script>

<?php include '../includes/admin-footer.php'; ?>