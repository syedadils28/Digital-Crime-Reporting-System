<?php
require_once '../includes/config.php';
if (!isset($_SESSION['userid'])) {
    header("Location: signin.php");
    exit();
}
$page_title = 'FIR History';
$base_url = '../';
$uid = (int) $_SESSION['userid'];

$firs = mysqli_query($con,"SELECT f.*,cc.CrimeCategory,ps.PoliceStationName,p.Name as OfficerName FROM tbl_fir f LEFT JOIN tbl_crimecategory cc ON f.CrimeCategoryID=cc.id LEFT JOIN tbl_policestation ps ON f.PoliceStationID=ps.id LEFT JOIN tbl_police p ON f.PoliceID=p.id WHERE f.UserID=$uid ORDER BY f.id DESC");
include '../includes/user-header.php';
?>

<div class="card">
  <div class="card-title-bar">
    <span><i class="fas fa-history" style="color:#00abf0;margin-right:8px;"></i> My FIR History</span>
    <a href="fir-form.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> File New FIR</a>
  </div>
  <div class="card-body" style="padding:0;">
    <div class="table-wrapper">
      <table class="crms-table">
        <thead>
          <tr>
            <th class="sno">S.No</th>
            <th>FIR ID</th>
            <th>Police Station</th>
            <th>Crime Category</th>
            <th>Subject</th>
            <th>Officer</th>
            <th>Filed Date</th>
            <th>Status</th>
            <th>Police Remark</th>
          </tr>
        </thead>
        <tbody>
          <?php $i=1; while($row=mysqli_fetch_assoc($firs)):
            $badge=match($row['FIRStatus']){'Pending'=>'badge-pending','Inprogress'=>'badge-inprogress','Solved'=>'badge-solved',default=>'badge-pending'};
          ?>
          <tr>
            <td><?php echo $i++; ?></td>
            <td><strong>#<?php echo (int)$row['id']; ?></strong></td>
            <td><?php echo htmlspecialchars($row['PoliceStationName'] ?? '-'); ?></td>
            <td><?php echo htmlspecialchars($row['CrimeCategory'] ?? '-'); ?></td>
            <td><?php echo htmlspecialchars(substr($row['FIRSubject'],0,35)); ?></td>
            <td><?php echo $row['OfficerName'] ? htmlspecialchars($row['OfficerName']) : '<span style="color:#8aa5b8;">Pending Assignment</span>'; ?></td>
            <td><?php echo date('d M Y',strtotime($row['FIRDate'])); ?></td>
            <td><span class="badge <?php echo $badge; ?>"><?php echo htmlspecialchars($row['FIRStatus']); ?></span></td>
            <td><?php echo $row['PoliceRemark'] ? htmlspecialchars($row['PoliceRemark']) : '<span style="color:#8aa5b8;">-</span>'; ?></td>
          </tr>
          <?php endwhile; ?>
          <?php if(mysqli_num_rows($firs)==0): ?>
          <tr><td colspan="9" style="text-align:center;padding:28px;color:#a9c0d1;">No FIRs filed yet. <a href="fir-form.php" style="color:#00abf0;font-weight:600;">File your first FIR &rarr;</a></td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include '../includes/user-footer.php'; ?>
