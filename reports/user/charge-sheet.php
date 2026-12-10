<?php
require_once '../includes/config.php';
if (!isset($_SESSION['userid'])) {
    header("Location: signin.php");
    exit();
}
$page_title = 'Charge Sheet';
$base_url = '../';
$uid = (int) $_SESSION['userid'];

$sheets = mysqli_query(
    $con,
    "SELECT cs.*, f.FIRSubject, f.FIRStatus, COALESCE(NULLIF(cs.OfficerName, ''), p.Name) AS InvestigatingOfficer, ps.PoliceStationName
     FROM tbl_chargesheet cs
     LEFT JOIN tbl_fir f ON cs.FIRID = f.id
     LEFT JOIN tbl_police p ON cs.PoliceID = p.id
     LEFT JOIN tbl_policestation ps ON f.PoliceStationID = ps.id
     WHERE cs.UserID = $uid AND cs.SubmissionStatus != 'Draft'
     ORDER BY cs.id DESC"
);
include '../includes/user-header.php';
?>

<div class="card">
  <div class="card-title-bar">
    <span><i class="fas fa-file-invoice" style="color:#00abf0;margin-right:8px;"></i> Charge Sheets (<?php echo mysqli_num_rows($sheets); ?>)</span>
  </div>
  <div class="card-body" style="padding:0;">
    <div class="table-wrapper">
      <table class="crms-table">
        <thead>
          <tr>
            <th class="sno">S.No</th>
            <th>CS Number</th>
            <th>FIR</th>
            <th>Police Station</th>
            <th>Officer</th>
            <th>Legal Sections</th>
            <th>Court &amp; Date</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php $i=1; while($row=mysqli_fetch_assoc($sheets)):
            $sub_st  = $row['SubmissionStatus'] ?: 'Submitted';
            $sub_cls = match ($sub_st) {
                'Submitted'         => 'badge-active',
                'Returned by Court' => 'badge-inactive',
                default             => 'badge-pending',
            };
            $sub_dt  = $row['SubmissionDate'] ? date('d M Y', strtotime($row['SubmissionDate'])) : date('d M Y', strtotime($row['ChargeSheetDate']));
            $cs_num  = $row['ChargeSheetNumber'] ?: ('CS-' . (int) $row['id']);
            $fir_num = $row['FIRNumber'] ?: ('FIR-' . (int) $row['FIRID']);
            $has_pdf = !empty($row['ChargeSheetPDF']) && file_exists('../uploads/chargesheets/' . $row['ChargeSheetPDF']);
          ?>
          <tr>
            <td class="sno"><?php echo $i++; ?></td>
            <td style="white-space:nowrap;"><span class="badge badge-inprogress"><?php echo htmlspecialchars($cs_num); ?></span></td>
            <td style="min-width:170px;">
              <strong style="color:#ffffff;"><?php echo htmlspecialchars($fir_num); ?></strong>
              <div style="font-size:11.5px;color:#8aa5b8;"><?php echo htmlspecialchars(mb_strimwidth($row['FIRSubject'] ?? '-', 0, 45, '...')); ?></div>
            </td>
            <td style="white-space:nowrap;"><?php echo htmlspecialchars($row['PoliceStationName'] ?? '-'); ?></td>
            <td style="white-space:nowrap;"><?php echo htmlspecialchars($row['InvestigatingOfficer'] ?? '-'); ?></td>
            <td style="min-width:150px;font-size:12.5px;color:#cfe0ec;"><?php echo htmlspecialchars(mb_strimwidth($row['LegalSections'] ?: $row['ChargeSheet'], 0, 45, '...')); ?></td>
            <td style="min-width:150px;">
              <div style="font-size:12.5px;color:#e2edf5;"><?php echo htmlspecialchars(mb_strimwidth($row['CourtName'] ?: '-', 0, 38, '...')); ?></div>
              <div style="font-size:11px;color:#8aa5b8;"><?php echo $sub_dt; ?></div>
            </td>
            <td style="white-space:nowrap;"><span class="badge <?php echo $sub_cls; ?>"><?php echo htmlspecialchars($sub_st); ?></span></td>
            <td style="white-space:nowrap;">
              <button type="button" class="btn btn-sm btn-view"
                data-csnum="<?php echo htmlspecialchars($cs_num, ENT_QUOTES); ?>"
                data-firnum="<?php echo htmlspecialchars($fir_num, ENT_QUOTES); ?>"
                data-subject="<?php echo htmlspecialchars($row['FIRSubject'] ?? '-', ENT_QUOTES); ?>"
                data-station="<?php echo htmlspecialchars($row['PoliceStationName'] ?? '-', ENT_QUOTES); ?>"
                data-officer="<?php echo htmlspecialchars($row['InvestigatingOfficer'] ?? '-', ENT_QUOTES); ?>"
                data-accused="<?php echo htmlspecialchars($row['AccusedName'] ?? '-', ENT_QUOTES); ?>"
                data-sections="<?php echo htmlspecialchars($row['LegalSections'] ?: '-', ENT_QUOTES); ?>"
                data-evidence="<?php echo htmlspecialchars($row['EvidenceSummary'] ?: $row['ChargeSheet'], ENT_QUOTES); ?>"
                data-witness="<?php echo htmlspecialchars($row['WitnessDetails'] ?? '-', ENT_QUOTES); ?>"
                data-court="<?php echo htmlspecialchars($row['CourtName'] ?? '-', ENT_QUOTES); ?>"
                data-subdate="<?php echo htmlspecialchars($sub_dt, ENT_QUOTES); ?>"
                data-status="<?php echo htmlspecialchars($sub_st, ENT_QUOTES); ?>"
                data-pdf="<?php echo $has_pdf ? htmlspecialchars($row['ChargeSheetPDF'], ENT_QUOTES) : ''; ?>"
                onclick="openUserCS(this)">View</button>
              <?php if ($has_pdf): ?>
                <a href="../uploads/chargesheets/<?php echo htmlspecialchars($row['ChargeSheetPDF']); ?>" target="_blank" class="btn btn-sm btn-primary" title="Download PDF">
                  <i class="fas fa-file-pdf"></i> PDF
                </a>
              <?php endif; ?>
            </td>
          </tr>
          <?php endwhile; ?>
          <?php if(mysqli_num_rows($sheets)==0): ?>
          <tr><td colspan="9" style="text-align:center;padding:28px;color:#a9c0d1;">No submitted charge sheets available yet.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- View Charge Sheet Modal -->
<div id="userCsModal" onclick="if(event.target===this)this.style.display='none'" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.7);z-index:3000;align-items:center;justify-content:center;padding:20px;">
  <div style="background:#112e42;border:1.5px solid #00abf0;color:#ededed;border-radius:10px;width:640px;max-width:100%;max-height:90vh;overflow-y:auto;box-shadow:0 12px 32px rgba(0,0,0,0.55);">
    <div style="background:#081b29;color:#fff;padding:14px 18px;font-size:15px;font-weight:600;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid rgba(0,171,240,0.3);position:sticky;top:0;">
      <span><i class="fas fa-file-invoice" style="color:#00abf0;margin-right:8px;"></i> Charge Sheet — <span id="ucs_title"></span></span>
      <div style="display:flex;gap:8px;align-items:center;">
        <button type="button" onclick="window.print()" class="btn btn-secondary btn-sm"><i class="fas fa-print"></i> Print</button>
        <button type="button" onclick="document.getElementById('userCsModal').style.display='none'" style="background:none;border:none;color:#fff;cursor:pointer;font-size:20px;line-height:1;">&times;</button>
      </div>
    </div>
    <div style="padding:22px;">
      <table style="width:100%;font-size:13.5px;border-collapse:collapse;margin-bottom:14px;">
        <tr><td style="padding:6px 4px;color:#8aa5b8;width:160px;">FIR Number</td><td style="padding:6px 4px;color:#fff;font-weight:600;" id="ucs_firnum"></td></tr>
        <tr style="border-top:1px solid rgba(255,255,255,0.08);"><td style="padding:6px 4px;color:#8aa5b8;">FIR Subject</td><td style="padding:6px 4px;color:#e2edf5;" id="ucs_subject"></td></tr>
        <tr style="border-top:1px solid rgba(255,255,255,0.08);"><td style="padding:6px 4px;color:#8aa5b8;">Police Station</td><td style="padding:6px 4px;color:#e2edf5;" id="ucs_station"></td></tr>
        <tr style="border-top:1px solid rgba(255,255,255,0.08);"><td style="padding:6px 4px;color:#8aa5b8;">Investigating Officer</td><td style="padding:6px 4px;color:#e2edf5;" id="ucs_officer"></td></tr>
        <tr style="border-top:1px solid rgba(255,255,255,0.08);"><td style="padding:6px 4px;color:#8aa5b8;">Accused Person</td><td style="padding:6px 4px;color:#e2edf5;" id="ucs_accused"></td></tr>
        <tr style="border-top:1px solid rgba(255,255,255,0.08);"><td style="padding:6px 4px;color:#8aa5b8;vertical-align:top;">Legal Sections</td><td style="padding:6px 4px;color:#00f9a6;" id="ucs_sections"></td></tr>
        <tr style="border-top:1px solid rgba(255,255,255,0.08);"><td style="padding:6px 4px;color:#8aa5b8;vertical-align:top;">Court &amp; Date</td><td style="padding:6px 4px;color:#e2edf5;" id="ucs_court_date"></td></tr>
        <tr style="border-top:1px solid rgba(255,255,255,0.08);"><td style="padding:6px 4px;color:#8aa5b8;">Status</td><td style="padding:6px 4px;font-weight:600;" id="ucs_status"></td></tr>
      </table>

      <div style="border-top:1px solid rgba(0,171,240,0.25);padding-top:12px;margin-bottom:12px;">
        <div style="font-size:12px;color:#00abf0;font-weight:600;text-transform:uppercase;margin-bottom:4px;">Evidence Summary</div>
        <div id="ucs_evidence" style="font-size:13.5px;line-height:1.65;color:#cfe0ec;white-space:pre-wrap;"></div>
      </div>

      <div style="border-top:1px solid rgba(0,171,240,0.25);padding-top:12px;">
        <div style="font-size:12px;color:#00abf0;font-weight:600;text-transform:uppercase;margin-bottom:4px;">Witness Details</div>
        <div id="ucs_witness" style="font-size:13.5px;line-height:1.65;color:#cfe0ec;white-space:pre-wrap;"></div>
      </div>

      <div id="ucs_pdf_wrap" style="display:none;margin-top:14px;padding-top:12px;border-top:1px solid rgba(0,171,240,0.25);">
        <a id="ucs_pdf_link" href="#" target="_blank" class="btn btn-primary btn-sm"><i class="fas fa-file-pdf"></i> Open Charge Sheet PDF</a>
      </div>
    </div>
  </div>
</div>

<script>
function openUserCS(btn) {
  var d = btn.dataset;
  document.getElementById('ucs_title').textContent      = d.csnum;
  document.getElementById('ucs_firnum').textContent     = d.firnum;
  document.getElementById('ucs_subject').textContent    = d.subject;
  document.getElementById('ucs_station').textContent    = d.station;
  document.getElementById('ucs_officer').textContent    = d.officer;
  document.getElementById('ucs_accused').textContent    = d.accused;
  document.getElementById('ucs_sections').textContent   = d.sections;
  document.getElementById('ucs_court_date').textContent = d.court + ' (' + d.subdate + ')';
  document.getElementById('ucs_status').textContent     = d.status;
  document.getElementById('ucs_evidence').textContent   = d.evidence;
  document.getElementById('ucs_witness').textContent    = d.witness;
  var pdfWrap = document.getElementById('ucs_pdf_wrap');
  if (d.pdf) {
    document.getElementById('ucs_pdf_link').href = '../uploads/chargesheets/' + d.pdf;
    pdfWrap.style.display = 'block';
  } else {
    pdfWrap.style.display = 'none';
  }
  document.getElementById('userCsModal').style.display = 'flex';
}
</script>

<?php include '../includes/user-footer.php'; ?>
