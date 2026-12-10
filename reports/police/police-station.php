<?php
require_once '../includes/config.php';
if (!isset($_SESSION['policeid'])) {
  header("Location: login.php");
  exit();
}

$page_title = 'Police Station';
$base_url = '../';
$pid = (int) $_SESSION['policeid'];
$station_id = (int) $_SESSION['police_station'];
$msg = '';

// Allow officer to add a new station or update their assigned station details
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_my_station') {
  $name      = trim($_POST['name'] ?? '');
  $district  = trim($_POST['district'] ?? '');
  $city      = trim($_POST['city_taluk'] ?? '');
  $address   = trim($_POST['address'] ?? '');
  $contact   = trim($_POST['contact_number'] ?? '');
  $email     = trim($_POST['email'] ?? '');
  $inspector = trim($_POST['inspector_name'] ?? '');

  if ($name === '' || $district === '' || $city === '' || $address === '' || $contact === '' || $inspector === '') {
    $msg = "<div class='alert alert-danger'><i class='fas fa-times-circle'></i> All required fields must be filled.</div>";
  } elseif (!preg_match('/^([0-9]{10}|0[0-9]{2,4}-[0-9]{6,8})$/', $contact) || strlen(str_replace('-', '', $contact)) > 11) {
    $msg = "<div class='alert alert-danger'><i class='fas fa-times-circle'></i> Please enter a valid contact number (e.g. 08182-261414 or 10-digit mobile).</div>";
  } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $msg = "<div class='alert alert-danger'><i class='fas fa-times-circle'></i> Please enter a valid email address.</div>";
  } else {
    $email_val = $email !== '' ? $email : null;
    $upd = $con->prepare(
      "UPDATE tbl_policestation
             SET PoliceStationName = ?, District = ?, CityTaluk = ?, Address = ?,
                 ContactNumber = ?, Email = ?, InspectorName = ?
             WHERE id = ?"
    );
    $upd->bind_param("sssssssi", $name, $district, $city, $address, $contact, $email_val, $inspector, $station_id);
    $upd->execute();
    $upd->close();
    $msg = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Police station details updated successfully!</div>";
  }
}

$my_station = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM tbl_policestation WHERE id = $station_id"));

// Search / filter directory
$q = trim($_GET['q'] ?? '');
if ($q !== '') {
  $like = '%' . $q . '%';
  $stmt = $con->prepare(
    "SELECT * FROM tbl_policestation
         WHERE PoliceStationName LIKE ? OR PoliceStationCode LIKE ? OR District LIKE ? OR CityTaluk LIKE ?
         ORDER BY id ASC"
  );
  $stmt->bind_param("ssss", $like, $like, $like, $like);
  $stmt->execute();
  $all_stations = $stmt->get_result();
} else {
  $all_stations = mysqli_query($con, "SELECT * FROM tbl_policestation ORDER BY id ASC");
}

include '../includes/police-header.php';
?>

<?php echo $msg; ?>

<!-- Assigned Station Card (All 9 Fields) -->
<div class="card">
  <div class="card-title-bar">
    <span><i class="fas fa-building" style="color:#00abf0;margin-right:8px;"></i> My Assigned Police Station</span>
    <?php if ($my_station): ?>
      <?php if ((int)$my_station['Status'] === 1): ?>
        <span class="badge badge-active">Active</span>
      <?php else: ?>
        <span class="badge badge-inactive">Inactive</span>
      <?php endif; ?>
    <?php endif; ?>
  </div>
  <div class="card-body">
    <?php if (!$my_station): ?>
      <p style="color:#b8c9d6;">No police station assigned to your profile yet.</p>
    <?php else: ?>
      <form method="POST">
        <input type="hidden" name="action" value="update_my_station">

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Police Station Name <span class="req">*</span></label>
            <input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($my_station['PoliceStationName']); ?>">
          </div>
          <div class="form-group">
            <label class="form-label">Police Station Code</label>
            <input type="text" class="form-control" value="<?php echo htmlspecialchars($my_station['PoliceStationCode']); ?>" readonly>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label" for="police_district">District <span class="req">*</span></label>
            <select id="police_district" name="district" class="form-control" required>
              <option value="">-- Select District --</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label" for="police_city">City / Taluk <span class="req">*</span></label>
            <select id="police_city" name="city_taluk" class="form-control" required>
              <option value="">-- Select District First --</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Police Station Address <span class="req">*</span></label>
          <textarea name="address" class="form-control" rows="2" required placeholder="Full station address"><?php echo htmlspecialchars($my_station['Address'] ?? ''); ?></textarea>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Contact Number <span class="req">*</span></label>
            <input type="text" name="contact_number" class="form-control" required maxlength="12" minlength="10" pattern="([0-9]{10}|0[0-9]{2,4}-[0-9]{6,8})" inputmode="tel" title="Enter landline with STD code (e.g. 08182-261414) or 10-digit mobile" placeholder="e.g. 08182-261414" oninput="this.value=this.value.replace(/[^0-9-]/g,'').slice(0,12)" value="<?php echo htmlspecialchars($my_station['ContactNumber'] ?? ''); ?>">
          </div>
          <div class="form-group">
            <label class="form-label">Email Address <span style="color:#8aa5b8;font-weight:400;">(Optional)</span></label>
            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($my_station['Email'] ?? ''); ?>" placeholder="Station email">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Station In-charge / Inspector Name <span class="req">*</span></label>
            <input type="text" name="inspector_name" class="form-control" required value="<?php echo htmlspecialchars($my_station['InspectorName'] ?? ''); ?>" placeholder="Inspector Name">
          </div>
          <div class="form-group">
            <label class="form-label">Status</label>
            <input type="text" class="form-control" value="<?php echo (int)$my_station['Status'] === 1 ? 'Active' : 'Inactive'; ?>" readonly>
          </div>
        </div>

        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Station Details</button>
      </form>
    <?php endif; ?>
  </div>
</div>

<!-- Jurisdiction Directory -->
<div class="card" style="margin-bottom:0;">
  <div class="card-title-bar" style="flex-wrap:wrap;gap:12px;">
    <span><i class="fas fa-map-marked-alt" style="color:#00abf0;margin-right:8px;"></i> Police Stations Jurisdiction Directory (<?php echo mysqli_num_rows($all_stations); ?>)</span>
    <form method="GET" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
      <input type="text" name="q" class="form-control" style="width:230px;padding:6px 12px;"
        placeholder="Filter district, city, code..." value="<?php echo htmlspecialchars($q); ?>">
      <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Search</button>
      <?php if ($q !== ''): ?>
        <a href="police-station.php" class="btn btn-secondary btn-sm">Reset</a>
      <?php endif; ?>
    </form>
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
            <th>Address</th>
            <th>Contact</th>
            <th>Inspector</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php $i = 1;
          while ($row = mysqli_fetch_assoc($all_stations)): ?>
            <tr>
              <td class="sno"><?php echo $i++; ?></td>
              <td style="min-width:190px;"><strong style="color:#ffffff;"><?php echo htmlspecialchars($row['PoliceStationName']); ?></strong></td>
              <td style="white-space:nowrap;"><span class="badge badge-inprogress"><?php echo htmlspecialchars($row['PoliceStationCode']); ?></span></td>
              <td style="white-space:nowrap;"><?php echo htmlspecialchars($row['District'] ?: '-'); ?></td>
              <td style="white-space:nowrap;"><?php echo htmlspecialchars($row['CityTaluk'] ?: '-'); ?></td>
              <td style="min-width:200px;font-size:12.5px;color:#b8c9d6;"><?php echo htmlspecialchars($row['Address'] ?: '-'); ?></td>
              <td>
                <div style="white-space:nowrap;"><?php echo htmlspecialchars($row['ContactNumber'] ?: '-'); ?></div>
                <?php if (!empty($row['Email'])): ?>
                  <div style="font-size:11px;color:#8aa5b8;white-space:nowrap;"><?php echo htmlspecialchars($row['Email']); ?></div>
                <?php endif; ?>
              </td>
              <td style="min-width:140px;"><?php echo htmlspecialchars($row['InspectorName'] ?: '-'); ?></td>
              <td style="white-space:nowrap;">
                <?php if ((int)$row['Status'] === 1): ?>
                  <span class="badge badge-active">Active</span>
                <?php else: ?>
                  <span class="badge badge-inactive">Inactive</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
          <?php if (mysqli_num_rows($all_stations) === 0): ?>
            <tr>
              <td colspan="9" style="text-align:center;padding:24px;color:#a9c0d1;">No police stations found.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="../js/districts.js"></script>
<script>
  if (document.getElementById('police_district')) {
    initDistrictCity('police_district', 'police_city', <?php echo json_encode($my_station['District'] ?? ''); ?>, <?php echo json_encode($my_station['CityTaluk'] ?? ''); ?>);
  }
</script>

<?php include '../includes/police-footer.php'; ?>