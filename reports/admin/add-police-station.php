<?php
require_once '../includes/config.php';
if (!isset($_SESSION['adminid'])) {
  header("Location: login.php");
  exit();
}

$page_title = 'Add Police Station';
$base_url = '../';
$breadcrumb = [['label' => 'Manage'], ['label' => 'Add Police Station']];

$msg = '';
$form = [
  'name'           => '',
  'code'           => '',
  'district'       => '',
  'city_taluk'     => '',
  'address'        => '',
  'contact_number' => '',
  'email'          => '',
  'inspector_name' => '',
  'status'         => '1',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $form['name']           = trim($_POST['name'] ?? '');
  $form['code']           = strtoupper(trim($_POST['code'] ?? ''));
  $form['district']       = trim($_POST['district'] ?? '');
  $form['city_taluk']     = trim($_POST['city_taluk'] ?? '');
  $form['address']        = trim($_POST['address'] ?? '');
  $form['contact_number'] = trim($_POST['contact_number'] ?? '');
  $form['email']          = trim($_POST['email'] ?? '');
  $form['inspector_name'] = trim($_POST['inspector_name'] ?? '');
  $form['status']         = (isset($_POST['status']) && $_POST['status'] === '0') ? '0' : '1';

  if (
    $form['name'] === '' || $form['code'] === '' || $form['district'] === '' ||
    $form['city_taluk'] === '' || $form['address'] === '' || $form['contact_number'] === '' ||
    $form['inspector_name'] === ''
  ) {
    $msg = "<div class='alert alert-danger'><i class='fas fa-times-circle'></i> Please fill in all required fields marked with *.</div>";
  } elseif (!preg_match('/^([0-9]{10}|0[0-9]{2,4}-[0-9]{6,8})$/', $form['contact_number']) || strlen(str_replace('-', '', $form['contact_number'])) > 11) {
    $msg = "<div class='alert alert-danger'><i class='fas fa-times-circle'></i> Please enter a valid contact number (e.g. 08182-261414 or 10-digit mobile).</div>";
  } elseif ($form['email'] !== '' && !filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
    $msg = "<div class='alert alert-danger'><i class='fas fa-times-circle'></i> Please enter a valid email address.</div>";
  } else {
    $chk = $con->prepare("SELECT id FROM tbl_policestation WHERE PoliceStationCode = ?");
    $chk->bind_param("s", $form['code']);
    $chk->execute();
    $chk->store_result();

    if ($chk->num_rows > 0) {
      $msg = "<div class='alert alert-danger'><i class='fas fa-times-circle'></i> Police Station Code already exists! Please use a unique code.</div>";
    } else {
      $status_int = (int) $form['status'];
      $email_val  = $form['email'] !== '' ? $form['email'] : null;

      $ins = $con->prepare(
        "INSERT INTO tbl_policestation
                 (PoliceStationName, PoliceStationCode, District, CityTaluk, Address, ContactNumber, Email, InspectorName, Status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
      );
      $ins->bind_param(
        "ssssssssi",
        $form['name'],
        $form['code'],
        $form['district'],
        $form['city_taluk'],
        $form['address'],
        $form['contact_number'],
        $email_val,
        $form['inspector_name'],
        $status_int
      );

      if ($ins->execute()) {
        $msg = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Police station added successfully!</div>";
        $form = [
          'name' => '',
          'code' => '',
          'district' => '',
          'city_taluk' => '',
          'address' => '',
          'contact_number' => '',
          'email' => '',
          'inspector_name' => '',
          'status' => '1',
        ];
      } else {
        $msg = "<div class='alert alert-danger'><i class='fas fa-times-circle'></i> Could not save police station. Please try again.</div>";
      }
      $ins->close();
    }
    $chk->close();
  }
}

include '../includes/admin-header.php';
?>

<div class="card" style="max-width:920px;margin:10px auto 24px;">
  <div class="card-title-bar">
    <span><i class="fas fa-building" style="color:#00abf0;margin-right:8px;"></i> Add Police Station Details</span>
    <a href="manage-police-stations.php" class="btn btn-secondary btn-sm"><i class="fas fa-list"></i> Manage Stations</a>
  </div>
  <div class="card-body">
    <?php echo $msg; ?>

    <form method="POST" action="">
      <!-- 1. Basic Information -->
      <div class="form-section-title" style="color:#00abf0;border-bottom-color:rgba(0,171,240,0.25);">
        <i class="fas fa-info-circle" style="margin-right:6px;"></i> 1. Basic Information
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="ps_name">Police Station Name <span class="req">*</span></label>
          <input type="text" id="ps_name" name="name" class="form-control" required placeholder="e.g. Central City Police Station"
            value="<?php echo htmlspecialchars($form['name']); ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="ps_code">Police Station Code <span class="req">*</span></label>
          <input type="text" id="ps_code" name="code" class="form-control" required placeholder="e.g. PS-BLR-01"
            value="<?php echo htmlspecialchars($form['code']); ?>">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="ps_district">District <span class="req">*</span></label>
          <select id="ps_district" name="district" class="form-control" required>
            <option value="">-- Select District --</option>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="ps_city">City / Taluk <span class="req">*</span></label>
          <select id="ps_city" name="city_taluk" class="form-control" required>
            <option value="">-- Select District First --</option>
          </select>
        </div>
      </div>

      <!-- 2. Contact Information -->
      <div class="form-section-title" style="color:#00abf0;border-bottom-color:rgba(0,171,240,0.25);margin-top:8px;">
        <i class="fas fa-address-book" style="margin-right:6px;"></i> 2. Contact Information
      </div>
      <div class="form-group">
        <label class="form-label" for="ps_address">Police Station Address <span class="req">*</span></label>
        <textarea id="ps_address" name="address" class="form-control" rows="3" required placeholder="Full street address & landmark..."><?php echo htmlspecialchars($form['address']); ?></textarea>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="ps_contact">Contact Number <span class="req">*</span></label>
          <input type="text" id="ps_contact" name="contact_number" class="form-control" required maxlength="12" minlength="10" pattern="([0-9]{10}|0[0-9]{2,4}-[0-9]{6,8})" inputmode="tel" title="Enter landline with STD code (e.g. 08182-261414) or 10-digit mobile" placeholder="e.g. 08182-261414" oninput="this.value=this.value.replace(/[^0-9-]/g,'').slice(0,12)"
            value="<?php echo htmlspecialchars($form['contact_number']); ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="ps_email">Email Address <span style="color:#8aa5b8;font-weight:400;">(Optional)</span></label>
          <input type="email" id="ps_email" name="email" class="form-control" placeholder="e.g. centralps@police.gov.in"
            value="<?php echo htmlspecialchars($form['email']); ?>">
        </div>
      </div>

      <!-- 3. Additional Information -->
      <div class="form-section-title" style="color:#00abf0;border-bottom-color:rgba(0,171,240,0.25);margin-top:8px;">
        <i class="fas fa-user-shield" style="margin-right:6px;"></i> 3. Additional Information
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="ps_inspector">Station In-charge / Inspector Name <span class="req">*</span></label>
          <input type="text" id="ps_inspector" name="inspector_name" class="form-control" required placeholder="e.g. Inspector Rajesh Kumar"
            value="<?php echo htmlspecialchars($form['inspector_name']); ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="ps_status">Status <span class="req">*</span></label>
          <select id="ps_status" name="status" class="form-control" required>
            <option value="1" <?php echo $form['status'] === '1' ? 'selected' : ''; ?>>Active</option>
            <option value="0" <?php echo $form['status'] === '0' ? 'selected' : ''; ?>>Inactive</option>
          </select>
        </div>
      </div>

      <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:14px;padding-top:14px;border-top:1px solid rgba(0,171,240,0.2);">
        <a href="manage-police-stations.php" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Add Police Station</button>
      </div>
    </form>
  </div>
</div>

<script src="../js/districts.js"></script>
<script>
  initDistrictCity('ps_district', 'ps_city', <?php echo json_encode($form['district']); ?>, <?php echo json_encode($form['city_taluk']); ?>);
</script>

<?php include '../includes/admin-footer.php'; ?>