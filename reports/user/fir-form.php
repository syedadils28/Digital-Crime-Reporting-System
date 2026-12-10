<?php
require_once '../includes/config.php';
if (!isset($_SESSION['userid'])) {
  header("Location: signin.php");
  exit();
}
$page_title = 'FIR Form';
$base_url = '../';
$uid = (int) $_SESSION['userid'];

$stations   = mysqli_query($con, "SELECT * FROM tbl_policestation WHERE Status = 1 ORDER BY id ASC");
$categories = mysqli_query($con, "SELECT * FROM tbl_crimecategory WHERE Status = 1 ORDER BY id ASC");

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $station_id = (int)$_POST['station_id'];
  $cat_id     = (int)$_POST['category_id'];
  $subject    = mysqli_real_escape_string($con, trim($_POST['subject']));
  $detail     = mysqli_real_escape_string($con, trim($_POST['detail']));

  $st_chk  = mysqli_fetch_row(mysqli_query($con, "SELECT id FROM tbl_policestation WHERE id=$station_id AND Status=1"));
  $cat_chk = mysqli_fetch_row(mysqli_query($con, "SELECT id FROM tbl_crimecategory WHERE id=$cat_id AND Status=1"));

  if (empty($subject) || empty($detail) || !$station_id || !$cat_id) {
    $msg = "<div class='alert alert-danger'><i class='fas fa-times-circle'></i> All fields are required!</div>";
  } elseif (!$st_chk) {
    $msg = "<div class='alert alert-danger'><i class='fas fa-times-circle'></i> Selected police station is inactive or invalid. Please choose an active station.</div>";
  } elseif (!$cat_chk) {
    $msg = "<div class='alert alert-danger'><i class='fas fa-times-circle'></i> Selected crime category is inactive or invalid. Please choose an active category.</div>";
  } else {
    mysqli_query($con, "INSERT INTO tbl_fir (UserID,PoliceStationID,CrimeCategoryID,FIRSubject,FIRDetail) VALUES($uid,$station_id,$cat_id,'$subject','$detail')");
    $msg = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> FIR filed successfully! We will process your request.</div>";
  }
}
include '../includes/user-header.php';
?>

<div class="card" style="max-width:860px;margin:10px auto 24px;">
  <div class="card-title-bar">
    <span><i class="fas fa-file-medical" style="color:#00abf0;margin-right:8px;"></i> File New FIR (First Information Report)</span>
  </div>
  <div class="card-body">
    <?php echo $msg; ?>
    <form method="POST">
      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="station_id">Police Station (Jurisdiction) <span class="req">*</span></label>
          <select id="station_id" name="station_id" class="form-control" required onchange="showStationInfo(this)">
            <option value="">-- Select Police Station --</option>
            <?php while ($s = mysqli_fetch_assoc($stations)):
              $loc = trim(($s['CityTaluk'] ?? '') . ', ' . ($s['District'] ?? ''), ', ');
              $label = $s['PoliceStationName'] . ($loc !== '' ? " — $loc" : '') . " ({$s['PoliceStationCode']})";
            ?>
              <option value="<?php echo (int)$s['id']; ?>"
                data-address="<?php echo htmlspecialchars($s['Address'] ?? '', ENT_QUOTES); ?>"
                data-contact="<?php echo htmlspecialchars($s['ContactNumber'] ?? '', ENT_QUOTES); ?>"
                data-inspector="<?php echo htmlspecialchars($s['InspectorName'] ?? '', ENT_QUOTES); ?>"
                data-jurisdiction="<?php echo htmlspecialchars($loc, ENT_QUOTES); ?>">
                <?php echo htmlspecialchars($label); ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="category_id">Crime Category <span class="req">*</span></label>
          <select id="category_id" name="category_id" class="form-control" required>
            <option value="">-- Select Category --</option>
            <?php while ($c = mysqli_fetch_assoc($categories)): ?>
              <option value="<?php echo (int)$c['id']; ?>"><?php echo htmlspecialchars($c['CrimeCategory']); ?></option>
            <?php endwhile; ?>
          </select>
        </div>
      </div>

      <div id="stationPreview" style="display:none;margin-bottom:16px;padding:12px 14px;border-radius:8px;background:rgba(8,27,41,0.55);border:1px solid rgba(0,171,240,0.3);font-size:13px;color:#cfe0ec;">
        <div style="color:#00abf0;font-weight:600;margin-bottom:4px;"><i class="fas fa-map-marker-alt"></i> Station Jurisdiction &amp; Contact</div>
        <div id="spJurisdiction"></div>
        <div id="spAddress"></div>
        <div id="spContact"></div>
      </div>

      <div class="form-group">
        <label class="form-label" for="fir_subject">FIR Subject <span class="req">*</span></label>
        <input type="text" id="fir_subject" name="subject" class="form-control" required placeholder="Brief subject of the incident">
      </div>

      <div class="form-group">
        <label class="form-label" for="fir_detail">Incident Details <span class="req">*</span></label>
        <textarea id="fir_detail" name="detail" class="form-control" rows="6" required placeholder="Provide complete date, time, location, and description of the incident..."></textarea>
      </div>

      <div style="display:flex;gap:12px;align-items:center;margin-top:8px;">
        <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Submit FIR</button>
        <a href="fir-history.php" class="btn btn-secondary"><i class="fas fa-history"></i> View FIR History</a>
      </div>
    </form>
  </div>
</div>

<script>
  function showStationInfo(sel) {
    var box = document.getElementById('stationPreview');
    var opt = sel.options[sel.selectedIndex];
    if (!sel.value || !opt) {
      box.style.display = 'none';
      return;
    }
    var j = opt.dataset.jurisdiction || '-';
    var a = opt.dataset.address || '-';
    var c = opt.dataset.contact || '-';
    var ins = opt.dataset.inspector || '-';
    document.getElementById('spJurisdiction').innerHTML = '<strong>Jurisdiction:</strong> ' + j + ' &bull; <strong>In-charge:</strong> ' + ins;
    document.getElementById('spAddress').innerHTML = '<strong>Address:</strong> ' + a;
    document.getElementById('spContact').innerHTML = '<strong>Contact:</strong> ' + c;
    box.style.display = 'block';
  }
</script>

<?php include '../includes/user-footer.php'; ?>