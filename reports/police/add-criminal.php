<?php
require_once '../includes/config.php';
$page_title = 'Add Criminal';
$base_url   = '../';
$breadcrumb = [['label' => 'Criminals'], ['label' => 'Add Criminal']];
if (!isset($_SESSION['policeid'])) { header("Location: login.php"); exit(); }
$pid = (int) $_SESSION['policeid'];
$station_id = (int) $_SESSION['police_station'];

$categories = mysqli_query($con, "SELECT * FROM tbl_crimecategory WHERE Status = 1 ORDER BY id ASC");
$stations   = mysqli_query($con, "SELECT * FROM tbl_policestation WHERE Status = 1 ORDER BY id ASC");
$station_firs = mysqli_query($con, "SELECT id, FIRSubject FROM tbl_fir ORDER BY id DESC LIMIT 100");

$case_statuses = ['Under Investigation', 'Arrested', 'Wanted', 'Closed'];
$msg = '';
if (isset($_GET['msg']) && $_GET['msg'] === 'added') {
    $msg = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Criminal record added successfully!</div>";
}

$form = [
    'name'          => '',
    'gender'        => '',
    'address'       => '',
    'category_id'   => '',
    'fir_number'    => '',
    'station_id'    => (string) $station_id,
    'case_status'   => 'Under Investigation',
    'date_of_crime' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['name']          = trim($_POST['name'] ?? '');
    $form['gender']        = trim($_POST['gender'] ?? '');
    $form['address']       = trim($_POST['address'] ?? '');
    $form['category_id']   = (string) (int) ($_POST['category_id'] ?? 0);
    $form['fir_number']    = strtoupper(trim($_POST['fir_number'] ?? ''));
    $form['station_id']    = (string) (int) ($_POST['station_id'] ?? $station_id);
    $form['case_status']   = in_array($_POST['case_status'] ?? '', $case_statuses, true) ? $_POST['case_status'] : 'Under Investigation';
    $form['date_of_crime'] = trim($_POST['date_of_crime'] ?? '');

    $cat_id      = (int) $form['category_id'];
    $sel_station = (int) $form['station_id'];
    $gender      = $form['gender'] !== '' ? $form['gender'] : null;
    $photo   = '';
    $upload_err = '';

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            $photo = time() . '_p_criminal.' . $ext;
            $dir = '../images/criminals/';
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            move_uploaded_file($_FILES['photo']['tmp_name'], $dir . $photo);
        } else {
            $upload_err = 'Invalid photo format. Use JPG, PNG, GIF or WEBP.';
        }
    }

    if ($upload_err !== '') {
        $msg = "<div class='alert alert-danger'><i class='fas fa-times-circle'></i> $upload_err</div>";
    } elseif ($form['name'] === '' || $form['address'] === '' || !$cat_id || !$sel_station || $form['fir_number'] === '' || $form['date_of_crime'] === '') {
        $msg = "<div class='alert alert-danger'><i class='fas fa-times-circle'></i> All required fields marked with * must be filled!</div>";
    } else {
        $ins = $con->prepare(
            "INSERT INTO tbl_criminal (CriminalName, CriminalPhoto, Gender, CriminalAddress, CrimeCategoryID, FIRNumber, PoliceStationID, PoliceID, CaseStatus, DateOfCrime)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $ins->bind_param(
            "ssssisiiss",
            $form['name'], $photo, $gender, $form['address'], $cat_id,
            $form['fir_number'], $sel_station, $pid, $form['case_status'], $form['date_of_crime']
        );
        $ins->execute();
        $ins->close();
        header("Location: add-criminal.php?msg=added");
        exit();
    }
}

include '../includes/police-header.php';
?>

<div class="card" style="max-width:860px;margin:10px auto 24px;">
  <div class="card-title-bar">
    <span><i class="fas fa-user-secret" style="color:#00abf0;margin-right:8px;"></i> Add Criminal Detail</span>
    <a href="view-criminals.php" class="btn btn-secondary btn-sm"><i class="fas fa-list"></i> View Criminals</a>
  </div>
  <div class="card-body" style="padding:26px 28px;">
    <?php echo $msg; ?>
    <form method="POST" enctype="multipart/form-data">
      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="crim_name">Criminal Name <span class="req">*</span></label>
          <input type="text" id="crim_name" name="name" class="form-control" required
                 placeholder="Enter full name or alias" value="<?php echo htmlspecialchars($form['name']); ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="crim_gender">Gender <span style="color:#8aa5b8;font-weight:400;">(Optional)</span></label>
          <select id="crim_gender" name="gender" class="form-control">
            <option value="">-- Select Gender (Optional) --</option>
            <?php foreach (['Male', 'Female', 'Other'] as $g): ?>
              <option value="<?php echo $g; ?>" <?php echo $form['gender'] === $g ? 'selected' : ''; ?>><?php echo $g; ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="crim_fir">FIR Number <span class="req">*</span></label>
          <input type="text" id="crim_fir" name="fir_number" class="form-control" required maxlength="50"
                 list="station_fir_list" placeholder="e.g. FIR-2026-001" value="<?php echo htmlspecialchars($form['fir_number']); ?>">
          <datalist id="station_fir_list">
            <?php while ($f = mysqli_fetch_assoc($station_firs)): ?>
              <option value="FIR-<?php echo (int) $f['id']; ?>"><?php echo htmlspecialchars('FIR-' . (int) $f['id'] . ' — ' . $f['FIRSubject']); ?></option>
            <?php endwhile; ?>
          </datalist>
        </div>

        <div class="form-group">
          <label class="form-label" for="crim_cat">Crime Category <span class="req">*</span></label>
          <select id="crim_cat" name="category_id" class="form-control" required>
            <option value="">-- Select Category --</option>
            <?php while ($c = mysqli_fetch_assoc($categories)): ?>
              <option value="<?php echo (int) $c['id']; ?>" <?php echo ($form['category_id'] !== '' && (int) $form['category_id'] === (int) $c['id']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($c['CrimeCategory']); ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="crim_status">Case Status <span class="req">*</span></label>
          <select id="crim_status" name="case_status" class="form-control" required>
            <?php foreach ($case_statuses as $cs): ?>
              <option value="<?php echo $cs; ?>" <?php echo $form['case_status'] === $cs ? 'selected' : ''; ?>><?php echo $cs; ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="crim_date">Date of Crime <span class="req">*</span></label>
          <input type="date" id="crim_date" name="date_of_crime" class="form-control" required
                 max="<?php echo date('Y-m-d'); ?>" value="<?php echo htmlspecialchars($form['date_of_crime']); ?>">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="crim_station">Police Station <span class="req">*</span></label>
          <select id="crim_station" name="station_id" class="form-control" required>
            <option value="">-- Select Police Station --</option>
            <?php while ($st = mysqli_fetch_assoc($stations)): ?>
              <option value="<?php echo (int) $st['id']; ?>" <?php echo ((int) $form['station_id'] === (int) $st['id']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($st['PoliceStationName'] . ' (' . $st['PoliceStationCode'] . ')'); ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="crim_photo">Criminal Photo <span style="color:#8aa5b8;font-weight:400;">(Optional)</span></label>
          <input type="file" id="crim_photo" name="photo" class="form-control" accept="image/*">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="crim_address">Last Known Address <span class="req">*</span></label>
        <textarea id="crim_address" name="address" class="form-control" rows="3" required
                  placeholder="Enter last known residential address &amp; landmark..."><?php echo htmlspecialchars($form['address']); ?></textarea>
      </div>

      <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:14px;padding-top:14px;border-top:1px solid rgba(0,171,240,0.2);">
        <a href="view-criminals.php" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Add Criminal</button>
      </div>
    </form>
  </div>
</div>

<?php include '../includes/police-footer.php'; ?>
