<?php
require_once '../includes/config.php';
$page_title = 'View FIR';
$base_url   = '../';
$breadcrumb = [['label'=>'FIR'], ['label'=>'View FIR']];

if(!isset($_SESSION['policeid'])){ header("Location: login.php"); exit(); }
$pid        = $_SESSION['policeid'];
$station_id = $_SESSION['police_station'];

// Filters
$status_filter = isset($_GET['status']) ? mysqli_real_escape_string($con,$_GET['status']) : '';
$mine_filter   = isset($_GET['mine'])   ? 1 : 0;

$where = ["f.PoliceStationID=$station_id"];
if($status_filter) $where[] = "f.FIRStatus='$status_filter'";
if($mine_filter)   $where[] = "f.PoliceID=$pid";
$wc = 'WHERE '.implode(' AND ',$where);

$firs = mysqli_query($con,"SELECT f.*,u.FullName as UserName,u.MobileNumber as UserMobile,cc.CrimeCategory FROM tbl_fir f LEFT JOIN tbl_user u ON f.UserID=u.id LEFT JOIN tbl_crimecategory cc ON f.CrimeCategoryID=cc.id $wc ORDER BY f.id DESC");

include '../includes/police-header.php';
?>

<!-- Filter Bar -->
<div style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;">
  <a href="view-fir.php" class="btn btn-sm <?php echo !$status_filter&&!$mine_filter?'btn-primary':'btn-secondary'; ?>">All FIRs</a>
  <a href="view-fir.php?status=Pending"    class="btn btn-sm <?php echo $status_filter==='Pending'?'btn-primary':'btn-secondary'; ?>"><i class="fas fa-clock"></i> Pending</a>
  <a href="view-fir.php?status=Inprogress" class="btn btn-sm <?php echo $status_filter==='Inprogress'?'btn-primary':'btn-secondary'; ?>"><i class="fas fa-spinner"></i> In-Progress</a>
  <a href="view-fir.php?status=Solved"     class="btn btn-sm <?php echo $status_filter==='Solved'?'btn-primary':'btn-secondary'; ?>"><i class="fas fa-check"></i> Solved</a>
  <a href="view-fir.php?mine=1"            class="btn btn-sm <?php echo $mine_filter?'btn-primary':'btn-secondary'; ?>"><i class="fas fa-user-tie"></i> My FIRs</a>
</div>

<div class="card">
  <div class="card-title-bar">
    FIR Records (<?php echo mysqli_num_rows($firs); ?>)
    <div class="card-controls"><button><i class="fas fa-minus"></i></button><button><i class="fas fa-times"></i></button></div>
  </div>
  <div class="card-body" style="padding:0;">
    <div class="table-wrapper">
      <table class="crms-table">
        <thead>
          <tr>
            <th class="sno">S.No</th>
            <th>FIR ID</th>
            <th>Complainant</th>
            <th>Mobile</th>
            <th>Crime Category</th>
            <th>Subject</th>
            <th>Filed Date</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php $i=1; while($row=mysqli_fetch_assoc($firs)):
            $badge = match($row['FIRStatus']){
              'Pending'    => 'badge-pending',
              'Inprogress' => 'badge-inprogress',
              'Solved'     => 'badge-solved',
              default      => 'badge-pending'
            };
          ?>
          <tr>
            <td><?php echo $i++; ?></td>
            <td><strong>#<?php echo $row['id']; ?></strong></td>
            <td><?php echo htmlspecialchars($row['UserName']); ?></td>
            <td><?php echo htmlspecialchars($row['UserMobile']); ?></td>
            <td><?php echo htmlspecialchars($row['CrimeCategory']); ?></td>
            <td style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo htmlspecialchars($row['FIRSubject']); ?></td>
            <td><?php echo date('d M Y',strtotime($row['FIRDate'])); ?></td>
            <td><span class="badge <?php echo $badge; ?>"><?php echo $row['FIRStatus']; ?></span></td>
            <td style="white-space:nowrap;">
              <button type="button" class="btn btn-sm btn-view"
                data-id="<?php echo (int) $row['id']; ?>"
                data-user="<?php echo htmlspecialchars($row['UserName'] ?? '-', ENT_QUOTES); ?>"
                data-mobile="<?php echo htmlspecialchars($row['UserMobile'] ?? '-', ENT_QUOTES); ?>"
                data-category="<?php echo htmlspecialchars($row['CrimeCategory'] ?? '-', ENT_QUOTES); ?>"
                data-date="<?php echo htmlspecialchars(date('d M Y, h:i A', strtotime($row['FIRDate'])), ENT_QUOTES); ?>"
                data-subject="<?php echo htmlspecialchars($row['FIRSubject'] ?? '', ENT_QUOTES); ?>"
                data-detail="<?php echo htmlspecialchars($row['FIRDetail'] ?? '', ENT_QUOTES); ?>"
                data-status="<?php echo htmlspecialchars($row['FIRStatus'] ?? 'Pending', ENT_QUOTES); ?>"
                data-remark="<?php echo htmlspecialchars($row['PoliceRemark'] ?? '', ENT_QUOTES); ?>"
                onclick="openView(this)">
                <i class="fas fa-eye"></i> View
              </button>
              <a href="view-fir-detail.php?id=<?php echo (int) $row['id']; ?>" class="btn btn-sm btn-edit">
                <i class="fas fa-edit"></i> Update
              </a>
            </td>
          </tr>
          <?php endwhile; ?>
          <?php if(mysqli_num_rows($firs)==0): ?>
          <tr><td colspan="9" style="text-align:center;padding:20px;color:#aaa;">No FIR records found.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- View Modal -->
<div id="viewModal" onclick="if(event.target===this)this.style.display='none'" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.7);z-index:3000;align-items:center;justify-content:center;padding:20px;">
  <div style="background:#112e42;border:1.5px solid #00abf0;color:#ededed;border-radius:10px;width:620px;max-width:100%;max-height:90vh;overflow-y:auto;box-shadow:0 12px 32px rgba(0,0,0,0.55);">
    <div style="background:#081b29;color:#fff;padding:14px 18px;font-size:15px;font-weight:600;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid rgba(0,171,240,0.3);position:sticky;top:0;">
      <span><i class="fas fa-file-alt" style="color:#00abf0;margin-right:8px;"></i> FIR Detail — <span id="mv_id"></span></span>
      <button type="button" onclick="document.getElementById('viewModal').style.display='none'" style="background:none;border:none;color:#fff;cursor:pointer;font-size:20px;line-height:1;">&times;</button>
    </div>
    <div style="padding:22px;">
      <table style="width:100%;font-size:13.5px;border-collapse:collapse;">
        <tr><td style="padding:8px 4px;color:#8aa5b8;width:140px;vertical-align:top;">Complainant</td><td style="padding:8px 4px;color:#fff;font-weight:500;" id="mv_user"></td></tr>
        <tr style="border-top:1px solid rgba(255,255,255,0.08);"><td style="padding:8px 4px;color:#8aa5b8;">Crime Category</td><td style="padding:8px 4px;color:#e2edf5;" id="mv_category"></td></tr>
        <tr style="border-top:1px solid rgba(255,255,255,0.08);"><td style="padding:8px 4px;color:#8aa5b8;">Filed Date</td><td style="padding:8px 4px;color:#e2edf5;" id="mv_date"></td></tr>
        <tr style="border-top:1px solid rgba(255,255,255,0.08);"><td style="padding:8px 4px;color:#8aa5b8;vertical-align:top;">Subject</td><td style="padding:8px 4px;font-weight:600;color:#ffffff;" id="mv_subject"></td></tr>
        <tr style="border-top:1px solid rgba(255,255,255,0.08);"><td style="padding:8px 4px;color:#8aa5b8;vertical-align:top;">Incident Detail</td><td style="padding:8px 4px;line-height:1.65;color:#cfe0ec;white-space:pre-wrap;" id="mv_detail"></td></tr>
        <tr style="border-top:1px solid rgba(255,255,255,0.08);"><td style="padding:8px 4px;color:#8aa5b8;">Status</td><td style="padding:8px 4px;" id="mv_status"></td></tr>
        <tr style="border-top:1px solid rgba(255,255,255,0.08);"><td style="padding:8px 4px;color:#8aa5b8;vertical-align:top;">Police Remark</td><td style="padding:8px 4px;color:#cfe0ec;white-space:pre-wrap;" id="mv_remark"></td></tr>
      </table>
      <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:16px;padding-top:12px;border-top:1px solid rgba(0,171,240,0.2);">
        <button type="button" onclick="document.getElementById('viewModal').style.display='none'" class="btn btn-secondary btn-sm">Close</button>
        <a id="mv_update_link" href="#" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i> Update FIR</a>
      </div>
    </div>
  </div>
</div>

<script>
function openView(btn) {
  var d = btn.dataset;
  document.getElementById('mv_id').textContent       = '#' + d.id;
  document.getElementById('mv_user').textContent     = d.user + ' (' + d.mobile + ')';
  document.getElementById('mv_category').textContent = d.category;
  document.getElementById('mv_date').textContent     = d.date;
  document.getElementById('mv_subject').textContent  = d.subject;
  document.getElementById('mv_detail').textContent   = d.detail;
  var badges = {'Pending':'badge-pending','Inprogress':'badge-inprogress','Solved':'badge-solved'};
  var stSpan = document.createElement('span');
  stSpan.className = 'badge ' + (badges[d.status] || 'badge-pending');
  stSpan.textContent = d.status;
  var stCell = document.getElementById('mv_status');
  stCell.innerHTML = '';
  stCell.appendChild(stSpan);
  document.getElementById('mv_remark').textContent   = d.remark || 'No remarks yet.';
  document.getElementById('mv_update_link').href     = 'view-fir-detail.php?id=' + d.id;
  document.getElementById('viewModal').style.display = 'flex';
}
</script>

<?php include '../includes/police-footer.php'; ?>
