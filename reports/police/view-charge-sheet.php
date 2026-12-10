<?php
require_once '../includes/config.php';
$page_title = 'View Charge Sheet';
$base_url   = '../';
$breadcrumb = [['label' => 'Charge Sheet'], ['label' => 'View Charge Sheet']];

if (!isset($_SESSION['policeid'])) {
    header("Location: login.php");
    exit();
}
$pid        = (int) $_SESSION['policeid'];
$station_id = (int) $_SESSION['police_station'];
$statuses   = ['Draft', 'Pending', 'Submitted', 'Returned by Court'];

// Update submission status directly from modal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cs_id'])) {
    $csid       = (int) $_POST['update_cs_id'];
    $new_status = in_array($_POST['submission_status'] ?? '', $statuses, true) ? $_POST['submission_status'] : 'Draft';
    $sub_date   = trim($_POST['submission_date'] ?? '');
    $sub_val    = $sub_date !== '' ? $sub_date : null;
    $court_val  = trim($_POST['court_name'] ?? '');

    $upd = $con->prepare(
        "UPDATE tbl_chargesheet cs
         INNER JOIN tbl_fir f ON cs.FIRID = f.id
         SET cs.SubmissionStatus = ?, cs.SubmissionDate = ?, cs.CourtName = ?
         WHERE cs.id = ? AND f.PoliceStationID = ?"
    );
    $upd->bind_param("sssii", $new_status, $sub_val, $court_val, $csid, $station_id);
    $upd->execute();
    $upd->close();
    header("Location: view-charge-sheet.php?msg=updated");
    exit();
}

// Delete charge sheet
if (isset($_GET['del'])) {
    $delid = (int) $_GET['del'];
    $row = mysqli_fetch_assoc(mysqli_query($con, "SELECT ChargeSheetPDF FROM tbl_chargesheet WHERE id = $delid AND PoliceID = $pid"));
    if ($row && !empty($row['ChargeSheetPDF']) && file_exists('../uploads/chargesheets/' . $row['ChargeSheetPDF'])) {
        unlink('../uploads/chargesheets/' . $row['ChargeSheetPDF']);
    }
    mysqli_query($con, "DELETE FROM tbl_chargesheet WHERE id = $delid AND PoliceID = $pid");
    header("Location: view-charge-sheet.php?msg=deleted");
    exit();
}

$sheets = mysqli_query(
    $con,
    "SELECT cs.*, f.FIRSubject, f.FIRStatus, f.FIRDate, u.FullName AS UserName, u.MobileNumber AS UserMobile, ps.PoliceStationName
     FROM tbl_chargesheet cs
     LEFT JOIN tbl_fir f ON cs.FIRID = f.id
     LEFT JOIN tbl_user u ON cs.UserID = u.id
     LEFT JOIN tbl_policestation ps ON f.PoliceStationID = ps.id
     WHERE f.PoliceStationID = $station_id
     ORDER BY cs.id DESC"
);

include '../includes/police-header.php';
?>

<?php if (isset($_GET['msg'])): ?>
<div class="alert alert-success"><i class="fas fa-check-circle"></i> Charge sheet <?php echo htmlspecialchars($_GET['msg']); ?> successfully!</div>
<?php endif; ?>

<div class="card">
  <div class="card-title-bar">
    <span><i class="fas fa-file-invoice" style="color:#00abf0;margin-right:8px;"></i> Charge Sheet Records (<?php echo mysqli_num_rows($sheets); ?>)</span>
    <a href="add-charge-sheet.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Charge Sheet</a>
  </div>
  <div class="card-body" style="padding:0;">
    <div class="table-wrapper">
      <table class="crms-table">
        <thead>
          <tr>
            <th class="sno">S.No</th>
            <th>CS Number</th>
            <th>FIR</th>
            <th>Officer &amp; Accused</th>
            <th>Legal Sections</th>
            <th>Court &amp; Date</th>
            <th>Status</th>
            <th>PDF</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php $i = 1; while ($row = mysqli_fetch_assoc($sheets)):
            $sub_st = $row['SubmissionStatus'] ?: 'Submitted';
            $sub_cls = match ($sub_st) {
                'Submitted'         => 'badge-active',
                'Returned by Court' => 'badge-inactive',
                default             => 'badge-pending',
            };
            $fir_num = $row['FIRNumber'] ?: ('FIR-' . (int) $row['FIRID']);
            $cs_num  = $row['ChargeSheetNumber'] ?: ('CS-' . (int) $row['id']);
            $sub_dt  = $row['SubmissionDate'] ? date('d M Y', strtotime($row['SubmissionDate'])) : date('d M Y', strtotime($row['ChargeSheetDate']));
          ?>
          <tr>
            <td class="sno"><?php echo $i++; ?></td>
            <td style="white-space:nowrap;"><span class="badge badge-inprogress"><?php echo htmlspecialchars($cs_num); ?></span></td>
            <td style="min-width:180px;">
              <strong style="color:#ffffff;"><?php echo htmlspecialchars($fir_num); ?></strong>
              <div style="font-size:11.5px;color:#8aa5b8;"><?php echo htmlspecialchars(mb_strimwidth($row['FIRSubject'] ?? '', 0, 48, '...')); ?></div>
            </td>
            <td style="min-width:150px;">
              <div><?php echo htmlspecialchars($row['OfficerName'] ?: '-'); ?></div>
              <?php if (!empty($row['AccusedName'])): ?>
                <div style="font-size:11px;color:#8aa5b8;">Accused: <?php echo htmlspecialchars($row['AccusedName']); ?></div>
              <?php endif; ?>
            </td>
            <td style="min-width:160px;font-size:12.5px;color:#cfe0ec;"><?php echo htmlspecialchars(mb_strimwidth($row['LegalSections'] ?: '-', 0, 50, '...')); ?></td>
            <td style="min-width:150px;">
              <div><?php echo htmlspecialchars(mb_strimwidth($row['CourtName'] ?: '-', 0, 36, '...')); ?></div>
              <div style="font-size:11px;color:#8aa5b8;"><?php echo $sub_dt; ?></div>
            </td>
            <td style="white-space:nowrap;"><span class="badge <?php echo $sub_cls; ?>"><?php echo htmlspecialchars($sub_st); ?></span></td>
            <td style="white-space:nowrap;">
              <?php if (!empty($row['ChargeSheetPDF']) && file_exists('../uploads/chargesheets/' . $row['ChargeSheetPDF'])): ?>
                <a href="../uploads/chargesheets/<?php echo htmlspecialchars($row['ChargeSheetPDF']); ?>" target="_blank" class="btn btn-sm btn-secondary" title="Open PDF">
                  <i class="fas fa-file-pdf" style="color:#ff8a80;"></i> PDF
                </a>
              <?php else: ?>
                <span style="color:#7f97aa;font-size:11.5px;">-</span>
              <?php endif; ?>
            </td>
            <td style="white-space:nowrap;">
              <button type="button" class="btn btn-sm btn-view"
                data-csnum="<?php echo htmlspecialchars($cs_num, ENT_QUOTES); ?>"
                data-firnum="<?php echo htmlspecialchars($fir_num, ENT_QUOTES); ?>"
                data-subject="<?php echo htmlspecialchars($row['FIRSubject'] ?? '', ENT_QUOTES); ?>"
                data-station="<?php echo htmlspecialchars($row['PoliceStationName'] ?? '', ENT_QUOTES); ?>"
                data-user="<?php echo htmlspecialchars($row['UserName'] ?? '', ENT_QUOTES); ?>"
                data-officer="<?php echo htmlspecialchars($row['OfficerName'] ?? '', ENT_QUOTES); ?>"
                data-accused="<?php echo htmlspecialchars($row['AccusedName'] ?? '-', ENT_QUOTES); ?>"
                data-sections="<?php echo htmlspecialchars($row['LegalSections'] ?? '-', ENT_QUOTES); ?>"
                data-evidence="<?php echo htmlspecialchars($row['EvidenceSummary'] ?: $row['ChargeSheet'], ENT_QUOTES); ?>"
                data-witness="<?php echo htmlspecialchars($row['WitnessDetails'] ?? '-', ENT_QUOTES); ?>"
                data-court="<?php echo htmlspecialchars($row['CourtName'] ?? '-', ENT_QUOTES); ?>"
                data-subdate="<?php echo htmlspecialchars($sub_dt, ENT_QUOTES); ?>"
                data-status="<?php echo htmlspecialchars($sub_st, ENT_QUOTES); ?>"
                data-pdf="<?php echo htmlspecialchars($row['ChargeSheetPDF'] ?? '', ENT_QUOTES); ?>"
                onclick="openCS(this)">View</button>
              <a href="edit-charge-sheet.php?id=<?php echo (int) $row['id']; ?>" class="btn btn-sm btn-edit">Edit</a>
              <button type="button" class="btn btn-sm btn-secondary"
                data-id="<?php echo (int) $row['id']; ?>"
                data-csnum="<?php echo htmlspecialchars($cs_num, ENT_QUOTES); ?>"
                data-status="<?php echo htmlspecialchars($sub_st, ENT_QUOTES); ?>"
                data-subdate="<?php echo htmlspecialchars($row['SubmissionDate'] ?? date('Y-m-d'), ENT_QUOTES); ?>"
                data-court="<?php echo htmlspecialchars($row['CourtName'] ?? '', ENT_QUOTES); ?>"
                onclick="openStatusModal(this)">Status</button>
              <a href="view-charge-sheet.php?del=<?php echo (int) $row['id']; ?>" class="btn btn-sm btn-delete" onclick="return confirm('Delete this charge sheet?')">Delete</a>
            </td>
          </tr>
          <?php endwhile; ?>
          <?php if (mysqli_num_rows($sheets) === 0): ?>
          <tr><td colspan="9" style="text-align:center;padding:28px;color:#a9c0d1;">No charge sheets found. <a href="add-charge-sheet.php" style="color:#00abf0;font-weight:600;">Add your first charge sheet &rarr;</a></td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- View Charge Sheet Modal -->
<div id="csModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.7);z-index:3000;align-items:center;justify-content:center;padding:20px;">
  <div style="background:#112e42;border:1.5px solid #00abf0;color:#ededed;border-radius:10px;width:660px;max-width:100%;max-height:90vh;overflow-y:auto;box-shadow:0 12px 32px rgba(0,0,0,0.55);">
    <div style="background:#081b29;color:#fff;padding:14px 18px;font-size:15px;font-weight:600;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid rgba(0,171,240,0.3);position:sticky;top:0;z-index:1;">
      <span><i class="fas fa-file-invoice" style="color:#00abf0;margin-right:8px;"></i> Charge Sheet — <span id="cs_title"></span></span>
      <div style="display:flex;gap:8px;align-items:center;">
        <button type="button" onclick="window.print()" class="btn btn-secondary btn-sm"><i class="fas fa-print"></i> Print</button>
        <button type="button" onclick="document.getElementById('csModal').style.display='none'" style="background:none;border:none;color:#fff;cursor:pointer;font-size:20px;line-height:1;">&times;</button>
      </div>
    </div>
    <div style="padding:24px;" id="cs_print_area">
      <table style="width:100%;font-size:13.5px;border-collapse:collapse;margin-bottom:16px;">
        <tr><td style="padding:6px 0;color:#8aa5b8;width:165px;">FIR Number</td><td style="padding:6px 0;font-weight:600;color:#fff;" id="cs_firnum"></td></tr>
        <tr><td style="padding:6px 0;color:#8aa5b8;">FIR Subject</td><td style="padding:6px 0;" id="cs_subject"></td></tr>
        <tr><td style="padding:6px 0;color:#8aa5b8;">Police Station</td><td style="padding:6px 0;" id="cs_station"></td></tr>
        <tr><td style="padding:6px 0;color:#8aa5b8;">Complainant</td><td style="padding:6px 0;" id="cs_user"></td></tr>
        <tr><td style="padding:6px 0;color:#8aa5b8;">Investigating Officer</td><td style="padding:6px 0;" id="cs_officer"></td></tr>
        <tr><td style="padding:6px 0;color:#8aa5b8;">Accused Person</td><td style="padding:6px 0;" id="cs_accused"></td></tr>
        <tr><td style="padding:6px 0;color:#8aa5b8;">Legal Sections</td><td style="padding:6px 0;color:#00f9a6;" id="cs_sections"></td></tr>
        <tr><td style="padding:6px 0;color:#8aa5b8;">Court &amp; Date</td><td style="padding:6px 0;" id="cs_court_date"></td></tr>
        <tr><td style="padding:6px 0;color:#8aa5b8;">Submission Status</td><td style="padding:6px 0;font-weight:600;" id="cs_status"></td></tr>
      </table>

      <div style="border-top:1px solid rgba(0,171,240,0.25);padding-top:14px;margin-bottom:14px;">
        <div style="font-size:12px;color:#00abf0;font-weight:600;text-transform:uppercase;margin-bottom:6px;">Evidence Summary</div>
        <div id="cs_evidence" style="font-size:13.5px;line-height:1.7;color:#e2edf5;white-space:pre-wrap;"></div>
      </div>

      <div style="border-top:1px solid rgba(0,171,240,0.25);padding-top:14px;">
        <div style="font-size:12px;color:#00abf0;font-weight:600;text-transform:uppercase;margin-bottom:6px;">Witness Details</div>
        <div id="cs_witness" style="font-size:13.5px;line-height:1.7;color:#e2edf5;white-space:pre-wrap;"></div>
      </div>

      <div id="cs_pdf_wrap" style="display:none;margin-top:16px;padding-top:12px;border-top:1px solid rgba(0,171,240,0.25);">
        <a id="cs_pdf_link" href="#" target="_blank" class="btn btn-primary btn-sm"><i class="fas fa-file-pdf"></i> Open Uploaded PDF</a>
      </div>
    </div>
  </div>
</div>

<!-- Update Status Modal -->
<div id="csStatusModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.7);z-index:3000;align-items:center;justify-content:center;padding:20px;">
  <div style="background:#112e42;border:1.5px solid #00abf0;color:#ededed;border-radius:10px;width:460px;max-width:100%;box-shadow:0 12px 32px rgba(0,0,0,0.55);">
    <div style="background:#081b29;color:#fff;padding:14px 18px;font-size:15px;font-weight:600;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid rgba(0,171,240,0.3);">
      <span>Update Submission Status — <span id="st_cs_num"></span></span>
      <button type="button" onclick="document.getElementById('csStatusModal').style.display='none'" style="background:none;border:none;color:#fff;cursor:pointer;font-size:20px;line-height:1;">&times;</button>
    </div>
    <form method="POST" style="padding:20px;">
      <input type="hidden" name="update_cs_id" id="st_cs_id">
      <div class="form-group">
        <label class="form-label">Submission Status <span class="req">*</span></label>
        <select name="submission_status" id="st_cs_status" class="form-control" required>
          <?php foreach ($statuses as $st): ?>
            <option value="<?php echo $st; ?>"><?php echo $st; ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Submission Date</label>
        <input type="date" name="submission_date" id="st_cs_date" class="form-control">
      </div>
      <div class="form-group">
        <label class="form-label">Court Name</label>
        <input type="text" name="court_name" id="st_cs_court" class="form-control" maxlength="200">
      </div>
      <div style="display:flex;gap:10px;margin-top:8px;">
        <button type="submit" class="btn btn-primary">Save Status</button>
        <button type="button" onclick="document.getElementById('csStatusModal').style.display='none'" class="btn btn-secondary">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script>
function openCS(btn) {
  var d = btn.dataset;
  document.getElementById('cs_title').textContent      = d.csnum;
  document.getElementById('cs_firnum').textContent     = d.firnum;
  document.getElementById('cs_subject').textContent    = d.subject;
  document.getElementById('cs_station').textContent    = d.station;
  document.getElementById('cs_user').textContent       = d.user;
  document.getElementById('cs_officer').textContent    = d.officer;
  document.getElementById('cs_accused').textContent    = d.accused;
  document.getElementById('cs_sections').textContent   = d.sections;
  document.getElementById('cs_court_date').textContent = d.court + ' (' + d.subdate + ')';
  document.getElementById('cs_status').textContent     = d.status;
  document.getElementById('cs_evidence').textContent   = d.evidence;
  document.getElementById('cs_witness').textContent    = d.witness;
  var pdfWrap = document.getElementById('cs_pdf_wrap');
  if (d.pdf) {
    document.getElementById('cs_pdf_link').href = '../uploads/chargesheets/' + d.pdf;
    pdfWrap.style.display = 'block';
  } else {
    pdfWrap.style.display = 'none';
  }
  document.getElementById('csModal').style.display = 'flex';
}

function openStatusModal(btn) {
  document.getElementById('st_cs_id').value     = btn.dataset.id;
  document.getElementById('st_cs_num').textContent = btn.dataset.csnum;
  document.getElementById('st_cs_status').value = btn.dataset.status;
  document.getElementById('st_cs_date').value   = btn.dataset.subdate;
  document.getElementById('st_cs_court').value  = btn.dataset.court;
  document.getElementById('csStatusModal').style.display = 'flex';
}
</script>

<?php include '../includes/police-footer.php'; ?>
