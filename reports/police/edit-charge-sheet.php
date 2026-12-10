<?php
require_once '../includes/config.php';
$page_title = 'Edit Charge Sheet';
$base_url   = '../';
$breadcrumb = [['label' => 'Charge Sheet'], ['label' => 'View Charge Sheet', 'url' => 'view-charge-sheet.php'], ['label' => 'Edit']];

if (!isset($_SESSION['policeid'])) {
    header("Location: login.php");
    exit();
}
$pid        = (int) $_SESSION['policeid'];
$station_id = (int) $_SESSION['police_station'];
$id         = (int) ($_GET['id'] ?? 0);

$stmt = $con->prepare(
    "SELECT cs.*
     FROM tbl_chargesheet cs
     INNER JOIN tbl_fir f ON cs.FIRID = f.id
     WHERE cs.id = ? AND f.PoliceStationID = ?"
);
$stmt->bind_param("ii", $id, $station_id);
$stmt->execute();
$cs = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$cs) {
    header("Location: view-charge-sheet.php");
    exit();
}

$firs = mysqli_query(
    $con,
    "SELECT f.id, f.FIRSubject, f.FIRStatus, f.FIRDate, u.FullName AS UserName, ps.PoliceStationName
     FROM tbl_fir f
     LEFT JOIN tbl_user u ON f.UserID = u.id
     LEFT JOIN tbl_policestation ps ON f.PoliceStationID = ps.id
     WHERE f.PoliceStationID = $station_id
     ORDER BY f.id DESC"
);

$submission_statuses = ['Draft', 'Pending', 'Submitted', 'Returned by Court'];
$msg = '';

$form = [
    'fir_id'              => (string) $cs['FIRID'],
    'officer_name'        => $cs['OfficerName'] ?? '',
    'accused_name'        => $cs['AccusedName'] ?? '',
    'legal_sections'      => $cs['LegalSections'] ?? '',
    'evidence_summary'    => $cs['EvidenceSummary'] ?: ($cs['ChargeSheet'] ?? ''),
    'witness_details'     => $cs['WitnessDetails'] ?? '',
    'charge_sheet_number' => $cs['ChargeSheetNumber'] ?: ('CS-' . date('Y') . '-' . str_pad((string) $id, 3, '0', STR_PAD_LEFT)),
    'submission_date'     => $cs['SubmissionDate'] ?? '',
    'court_name'          => $cs['CourtName'] ?? '',
    'submission_status'   => $cs['SubmissionStatus'] ?: 'Draft',
];
$existing_pdf = $cs['ChargeSheetPDF'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['fir_id']              = (string) (int) ($_POST['fir_id'] ?? 0);
    $form['officer_name']        = trim($_POST['officer_name'] ?? '');
    $form['accused_name']        = trim($_POST['accused_name'] ?? '');
    $form['legal_sections']      = trim($_POST['legal_sections'] ?? '');
    $form['evidence_summary']    = trim($_POST['evidence_summary'] ?? '');
    $form['witness_details']     = trim($_POST['witness_details'] ?? '');
    $form['charge_sheet_number'] = strtoupper(trim($_POST['charge_sheet_number'] ?? ''));
    $form['submission_date']     = trim($_POST['submission_date'] ?? '');
    $form['court_name']          = trim($_POST['court_name'] ?? '');
    $form['submission_status']   = in_array($_POST['submission_status'] ?? '', $submission_statuses, true) ? $_POST['submission_status'] : 'Draft';

    $fir_id     = (int) $form['fir_id'];
    $pdf_file   = $existing_pdf !== '' ? $existing_pdf : null;
    $upload_err = '';

    if (!empty($_FILES['charge_sheet_pdf']['name'])) {
        $ext = strtolower(pathinfo($_FILES['charge_sheet_pdf']['name'], PATHINFO_EXTENSION));
        if ($ext !== 'pdf') {
            $upload_err = 'Invalid file format. Please upload a PDF document only.';
        } else {
            $upload_dir = '../uploads/chargesheets/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            $new_pdf = time() . '_cs_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['charge_sheet_pdf']['name']));
            if (move_uploaded_file($_FILES['charge_sheet_pdf']['tmp_name'], $upload_dir . $new_pdf)) {
                if ($existing_pdf !== '' && file_exists($upload_dir . $existing_pdf)) {
                    unlink($upload_dir . $existing_pdf);
                }
                $pdf_file = $new_pdf;
            } else {
                $upload_err = 'Failed to upload PDF document.';
            }
        }
    }

    if ($upload_err !== '') {
        $msg = "<div class='alert alert-danger'><i class='fas fa-times-circle'></i> $upload_err</div>";
    } elseif (!$fir_id || $form['officer_name'] === '' || $form['legal_sections'] === '' || $form['evidence_summary'] === '') {
        $msg = "<div class='alert alert-danger'><i class='fas fa-times-circle'></i> Please fill in all required fields marked with *.</div>";
    } else {
        $fir_row = mysqli_fetch_assoc(mysqli_query(
            $con,
            "SELECT id, UserID, FIRDate FROM tbl_fir WHERE id = $fir_id AND PoliceStationID = $station_id"
        ));

        if (!$fir_row) {
            $msg = "<div class='alert alert-danger'><i class='fas fa-times-circle'></i> Invalid FIR selection for your station.</div>";
        } else {
            $uid      = (int) $fir_row['UserID'];
            $fir_num  = 'FIR-' . date('Y', strtotime($fir_row['FIRDate'])) . '-' . str_pad((string) $fir_id, 3, '0', STR_PAD_LEFT);
            $cs_num   = $form['charge_sheet_number'] !== '' ? $form['charge_sheet_number'] : ('CS-' . date('Y') . '-' . str_pad((string) $id, 3, '0', STR_PAD_LEFT));
            $accused  = $form['accused_name'] !== '' ? $form['accused_name'] : null;
            $witness  = $form['witness_details'] !== '' ? $form['witness_details'] : null;
            $sub_date = $form['submission_date'] !== '' ? $form['submission_date'] : null;
            $court    = $form['court_name'] !== '' ? $form['court_name'] : null;

            $summary_parts = [];
            $summary_parts[] = "Legal Sections: " . $form['legal_sections'];
            if ($accused) $summary_parts[] = "Accused: " . $accused;
            $summary_parts[] = "Evidence Summary: " . $form['evidence_summary'];
            if ($witness) $summary_parts[] = "Witness Details: " . $witness;
            if ($court)   $summary_parts[] = "Court: " . $court;
            $legacy_sheet = implode("\n", $summary_parts);

            $upd = $con->prepare(
                "UPDATE tbl_chargesheet cs
                 INNER JOIN tbl_fir f ON cs.FIRID = f.id
                 SET cs.FIRID = ?, cs.UserID = ?, cs.FIRNumber = ?, cs.OfficerName = ?, cs.AccusedName = ?,
                     cs.LegalSections = ?, cs.EvidenceSummary = ?, cs.WitnessDetails = ?, cs.ChargeSheet = ?,
                     cs.ChargeSheetNumber = ?, cs.SubmissionDate = ?, cs.CourtName = ?, cs.ChargeSheetPDF = ?,
                     cs.SubmissionStatus = ?
                 WHERE cs.id = ? AND f.PoliceStationID = ?"
            );
            $upd->bind_param(
                "iissssssssssssii",
                $fir_id, $uid, $fir_num, $form['officer_name'], $accused,
                $form['legal_sections'], $form['evidence_summary'], $witness, $legacy_sheet,
                $cs_num, $sub_date, $court, $pdf_file, $form['submission_status'], $id, $station_id
            );
            $upd->execute();
            $upd->close();

            header("Location: view-charge-sheet.php?msg=updated");
            exit();
        }
    }
}

$firs_arr = [];
while ($f = mysqli_fetch_assoc($firs)) {
    $f['FIRNumberDisplay'] = 'FIR-' . date('Y', strtotime($f['FIRDate'])) . '-' . str_pad((string) $f['id'], 3, '0', STR_PAD_LEFT);
    $f['FIRDateDisplay']   = date('d M Y', strtotime($f['FIRDate']));
    $firs_arr[] = $f;
}

include '../includes/police-header.php';
?>

<div class="card" style="max-width:940px;margin:10px auto 24px;">
  <div class="card-title-bar">
    <span><i class="fas fa-edit" style="color:#00abf0;margin-right:8px;"></i> Edit Charge Sheet — <?php echo htmlspecialchars($form['charge_sheet_number']); ?></span>
    <a href="view-charge-sheet.php" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back to Charge Sheets</a>
  </div>
  <div class="card-body" style="padding:26px 28px;">
    <?php echo $msg; ?>
    <form method="POST" enctype="multipart/form-data">
      <!-- 1. FIR Information -->
      <div class="form-section-title" style="color:#00abf0;border-bottom-color:rgba(0,171,240,0.25);">
        <i class="fas fa-file-alt" style="margin-right:6px;"></i> 1. FIR Information
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="cs_fir_id">Select FIR <span class="req">*</span></label>
          <select id="cs_fir_id" name="fir_id" class="form-control" required onchange="loadFIRInfo(this.value)">
            <option value="">-- Select Registered FIR --</option>
            <?php foreach ($firs_arr as $f): ?>
              <option value="<?php echo (int) $f['id']; ?>" <?php echo ((int) $form['fir_id'] === (int) $f['id']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($f['FIRNumberDisplay'] . ' — ' . $f['FIRSubject'] . ' (' . $f['UserName'] . ')'); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="cs_fir_number">FIR Number <span style="color:#8aa5b8;font-weight:400;">(Auto-filled)</span></label>
          <input type="text" id="cs_fir_number" class="form-control" readonly placeholder="Select FIR to auto-fill">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="cs_station">Police Station <span style="color:#8aa5b8;font-weight:400;">(Auto-filled)</span></label>
          <input type="text" id="cs_station" class="form-control" readonly placeholder="Auto-filled from FIR">
        </div>

        <div class="form-group">
          <label class="form-label" for="cs_fir_date">Date of FIR <span style="color:#8aa5b8;font-weight:400;">(Auto-filled)</span></label>
          <input type="text" id="cs_fir_date" class="form-control" readonly placeholder="Auto-filled from FIR">
        </div>
      </div>

      <!-- 2. Investigation Information -->
      <div class="form-section-title" style="color:#00abf0;border-bottom-color:rgba(0,171,240,0.25);margin-top:8px;">
        <i class="fas fa-search" style="margin-right:6px;"></i> 2. Investigation Information
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="cs_officer">Investigating Officer Name <span class="req">*</span></label>
          <input type="text" id="cs_officer" name="officer_name" class="form-control" required
                 placeholder="e.g. Inspector Rajesh Kumar" value="<?php echo htmlspecialchars($form['officer_name']); ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="cs_accused">Accused Person Name <span style="color:#8aa5b8;font-weight:400;">(Optional)</span></label>
          <input type="text" id="cs_accused" name="accused_name" class="form-control"
                 placeholder="e.g. Ramesh Kumar" value="<?php echo htmlspecialchars($form['accused_name']); ?>">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="cs_sections">Applicable Legal Sections <span class="req">*</span></label>
        <input type="text" id="cs_sections" name="legal_sections" class="form-control" required maxlength="255"
               placeholder="e.g. BNS Section 303(2) — Theft / IT Act Section 66C" value="<?php echo htmlspecialchars($form['legal_sections']); ?>">
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="cs_evidence">Evidence Summary <span class="req">*</span></label>
          <textarea id="cs_evidence" name="evidence_summary" class="form-control" rows="4" required
                    placeholder="Summarize CCTV footage, seized items, forensic findings..."><?php echo htmlspecialchars($form['evidence_summary']); ?></textarea>
        </div>

        <div class="form-group">
          <label class="form-label" for="cs_witness">Witness Details <span style="color:#8aa5b8;font-weight:400;">(Optional)</span></label>
          <textarea id="cs_witness" name="witness_details" class="form-control" rows="4"
                    placeholder="e.g. Witness 1 – Suresh (Shop Owner), Statement recorded..."><?php echo htmlspecialchars($form['witness_details']); ?></textarea>
        </div>
      </div>

      <!-- 3. Charge Sheet Submission -->
      <div class="form-section-title" style="color:#00abf0;border-bottom-color:rgba(0,171,240,0.25);margin-top:8px;">
        <i class="fas fa-gavel" style="margin-right:6px;"></i> 3. Charge Sheet Submission
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="cs_number">Charge Sheet Number</label>
          <input type="text" id="cs_number" name="charge_sheet_number" class="form-control" maxlength="80"
                 placeholder="e.g. CS-2026-001" value="<?php echo htmlspecialchars($form['charge_sheet_number']); ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="cs_sub_date">Date of Submission</label>
          <input type="date" id="cs_sub_date" name="submission_date" class="form-control"
                 value="<?php echo htmlspecialchars($form['submission_date']); ?>">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="cs_court">Court Name</label>
          <input type="text" id="cs_court" name="court_name" class="form-control" maxlength="200"
                 placeholder="e.g. Jurisdictional Magistrate Court" value="<?php echo htmlspecialchars($form['court_name']); ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="cs_status">Submission Status <span class="req">*</span></label>
          <select id="cs_status" name="submission_status" class="form-control" required>
            <?php foreach ($submission_statuses as $ss): ?>
              <option value="<?php echo $ss; ?>" <?php echo $form['submission_status'] === $ss ? 'selected' : ''; ?>><?php echo $ss; ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="cs_pdf">Charge Sheet Document (PDF) <span style="color:#8aa5b8;font-weight:400;">(Optional — upload to replace current PDF)</span></label>
        <input type="file" id="cs_pdf" name="charge_sheet_pdf" class="form-control" accept="application/pdf,.pdf">
        <?php if ($existing_pdf !== '' && file_exists('../uploads/chargesheets/' . $existing_pdf)): ?>
          <div style="margin-top:8px;font-size:12.5px;">
            Current PDF:
            <a href="../uploads/chargesheets/<?php echo htmlspecialchars($existing_pdf); ?>" target="_blank" style="color:#00abf0;font-weight:600;">
              <i class="fas fa-file-pdf" style="color:#ff8a80;"></i> <?php echo htmlspecialchars($existing_pdf); ?>
            </a>
          </div>
        <?php endif; ?>
      </div>

      <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:16px;padding-top:14px;border-top:1px solid rgba(0,171,240,0.2);">
        <a href="view-charge-sheet.php" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Charge Sheet</button>
      </div>
    </form>
  </div>
</div>

<script>
var firData = <?php echo json_encode($firs_arr); ?>;
function loadFIRInfo(firId) {
  var numInput = document.getElementById('cs_fir_number');
  var stInput  = document.getElementById('cs_station');
  var dtInput  = document.getElementById('cs_fir_date');
  if (!firId) {
    numInput.value = '';
    stInput.value  = '';
    dtInput.value  = '';
    return;
  }
  var fir = firData.find(function(f) { return String(f.id) === String(firId); });
  if (fir) {
    numInput.value = fir.FIRNumberDisplay || ('FIR-' + fir.id);
    stInput.value  = fir.PoliceStationName || '';
    dtInput.value  = fir.FIRDateDisplay || '';
  }
}
document.addEventListener('DOMContentLoaded', function() {
  var sel = document.getElementById('cs_fir_id');
  if (sel && sel.value) loadFIRInfo(sel.value);
});
</script>

<?php include '../includes/police-footer.php'; ?>
