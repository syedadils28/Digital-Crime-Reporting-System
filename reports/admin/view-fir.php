<?php
require_once '../includes/config.php';
$page_title = 'View FIR';
$base_url = '../';

if (isset($_GET['del'])) {
  mysqli_query($con, "DELETE FROM tbl_fir WHERE id=" . (int)$_GET['del']);
  header("Location: view-fir.php?msg=deleted");
  exit();
}

// Update FIR status + remark
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fir_id'])) {
  $fid = (int)$_POST['fir_id'];
  $status = mysqli_real_escape_string($con, $_POST['status']);
  $remark = mysqli_real_escape_string($con, trim($_POST['remark']));
  $pid = (int)$_POST['police_id'];
  mysqli_query($con, "UPDATE tbl_fir SET FIRStatus='$status',PoliceRemark='$remark',PoliceID=$pid WHERE id=$fid");
  header("Location: view-fir.php?msg=updated");
  exit();
}

$firs = mysqli_query($con, "SELECT f.*,u.FullName as UserName,u.Email as UserEmail,cc.CrimeCategory,ps.PoliceStationName,ps.District,ps.CityTaluk FROM tbl_fir f LEFT JOIN tbl_user u ON f.UserID=u.id LEFT JOIN tbl_crimecategory cc ON f.CrimeCategoryID=cc.id LEFT JOIN tbl_policestation ps ON f.PoliceStationID=ps.id ORDER BY f.id DESC");
$police_list = mysqli_query($con, "SELECT p.id,p.Name,p.PoliceID,ps.PoliceStationName,ps.CityTaluk,ps.District FROM tbl_police p LEFT JOIN tbl_policestation ps ON p.PoliceStationID=ps.id WHERE p.Status=1 AND (ps.Status=1 OR ps.id IS NULL) ORDER BY ps.District,p.Name");

include '../includes/admin-header.php';
?>

<?php if (isset($_GET['msg'])): ?>
  <div class="alert alert-success"><i class="fas fa-check-circle"></i> FIR <?php echo $_GET['msg']; ?> successfully!</div>
<?php endif; ?>

<div class="card">
  <div class="card-title-bar">
    View FIR Records
    <div class="card-controls">
      <button><i class="fas fa-minus"></i></button>
      <button><i class="fas fa-times"></i></button>
    </div>
  </div>
  <div class="card-body" style="padding:0;">
    <div class="table-wrapper">
      <table class="crms-table">
        <thead>
          <tr>
            <th class="sno">S.No</th>
            <th>FIR ID</th>
            <th>Complainant</th>
            <th>Police Station</th>
            <th>Crime Category</th>
            <th>Subject</th>
            <th>Date</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php $i = 1;
          while ($row = mysqli_fetch_assoc($firs)):
            $badge = match ($row['FIRStatus']) {
              'Pending' => 'badge-pending',
              'Inprogress' => 'badge-inprogress',
              'Solved' => 'badge-solved',
              default => 'badge-pending'
            };
          ?>
            <tr>
              <td><?php echo $i++; ?></td>
              <td><strong>#<?php echo $row['id']; ?></strong></td>
              <td><?php echo htmlspecialchars($row['UserName']); ?></td>
              <td>
                <?php echo htmlspecialchars($row['PoliceStationName']); ?>
                <?php if (!empty($row['CityTaluk']) || !empty($row['District'])): ?>
                  <div style="font-size:11px;color:#8aa5b8;"><?php echo htmlspecialchars(trim(($row['CityTaluk'] ?? '') . ', ' . ($row['District'] ?? ''), ', ')); ?></div>
                <?php endif; ?>
              </td>
              <td><?php echo htmlspecialchars($row['CrimeCategory']); ?></td>
              <td><?php echo htmlspecialchars(substr($row['FIRSubject'], 0, 30)) . (strlen($row['FIRSubject']) > 30 ? '...' : ''); ?></td>
              <td><?php echo date('d M Y', strtotime($row['FIRDate'])); ?></td>
              <td><span class="badge <?php echo $badge; ?>"><?php echo $row['FIRStatus']; ?></span></td>
              <td>
                <button type="button" class="btn btn-sm btn-view"
                  data-id="<?php echo (int) $row['id']; ?>"
                  data-subject="<?php echo htmlspecialchars($row['FIRSubject'] ?? '', ENT_QUOTES); ?>"
                  data-detail="<?php echo htmlspecialchars($row['FIRDetail'] ?? '', ENT_QUOTES); ?>"
                  data-status="<?php echo htmlspecialchars($row['FIRStatus'] ?? 'Pending', ENT_QUOTES); ?>"
                  data-remark="<?php echo htmlspecialchars($row['PoliceRemark'] ?? '', ENT_QUOTES); ?>"
                  data-police="<?php echo (int) ($row['PoliceID'] ?? 0); ?>"
                  onclick="openFIR(this)">View</button>
                <a href="view-fir.php?del=<?php echo $row['id']; ?>" class="btn btn-sm btn-delete" onclick="return confirm('Delete FIR #<?php echo $row['id']; ?>?')">Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Update FIR Modal -->
<div id="firModal" onclick="if(event.target===this)this.style.display='none'" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.7);z-index:3000;align-items:center;justify-content:center;padding:20px;">
  <div style="background:#112e42;border:1.5px solid #00abf0;color:#ededed;border-radius:10px;width:540px;max-width:100%;max-height:90vh;overflow-y:auto;box-shadow:0 12px 32px rgba(0,0,0,0.55);">
    <div style="background:#081b29;color:#fff;padding:14px 18px;font-size:15px;font-weight:600;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid rgba(0,171,240,0.3);">
      <span><i class="fas fa-file-alt" style="color:#00abf0;margin-right:8px;"></i> FIR #<span id="f_id_label"></span></span>
      <button type="button" onclick="document.getElementById('firModal').style.display='none'" style="background:none;border:none;color:#fff;cursor:pointer;font-size:20px;line-height:1;">&times;</button>
    </div>
    <div style="padding:18px 20px 0;">
      <div style="background:rgba(8,27,41,0.55);border:1px solid rgba(0,171,240,0.2);border-radius:8px;padding:12px 14px;margin-bottom:14px;">
        <div style="font-weight:600;color:#ffffff;font-size:14px;margin-bottom:4px;" id="f_subject"></div>
        <div style="font-size:13px;color:#cfe0ec;line-height:1.55;white-space:pre-wrap;" id="f_detail"></div>
      </div>
    </div>
    <form method="POST" style="padding:0 20px 20px;">
      <input type="hidden" name="fir_id" id="fir_id">
      <div class="form-group">
        <label class="form-label">Assign Police Officer</label>
        <select name="police_id" id="fpolice" class="form-control">
          <option value="0">-- Unassigned --</option>
          <?php
          mysqli_data_seek($police_list, 0);
          while ($p = mysqli_fetch_assoc($police_list)):
            $ploc = trim(($p['CityTaluk'] ?? '') . ', ' . ($p['District'] ?? ''), ', ');
            $plabel = $p['Name'] . ' (' . $p['PoliceID'] . ')' . ($p['PoliceStationName'] ? ' — ' . $p['PoliceStationName'] : '') . ($ploc !== '' ? " ($ploc)" : '');
          ?>
            <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($plabel); ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">FIR Status</label>
        <select name="status" id="fstatus" class="form-control">
          <option value="Pending">Pending</option>
          <option value="Inprogress">Inprogress</option>
          <option value="Solved">Solved</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Police Remark</label>
        <textarea name="remark" id="fremark" class="form-control" rows="3"></textarea>
      </div>
      <div style="display:flex;gap:10px;">
        <button type="submit" class="btn btn-primary">Update FIR</button>
        <button type="button" onclick="document.getElementById('firModal').style.display='none'" class="btn btn-secondary">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script>
  function openFIR(btn) {
    var d = btn.dataset;
    document.getElementById('fir_id').value = d.id;
    document.getElementById('f_id_label').textContent = d.id;
    document.getElementById('f_subject').textContent = d.subject;
    document.getElementById('f_detail').textContent = d.detail;
    document.getElementById('fstatus').value = d.status;
    document.getElementById('fremark').value = d.remark;
    document.getElementById('fpolice').value = d.police;
    document.getElementById('firModal').style.display = 'flex';
  }
</script>

<?php include '../includes/admin-footer.php'; ?>