<?php
require_once '../includes/config.php';
$page_title = 'View Criminals';
$base_url = '../';

if(isset($_GET['del'])){
    $id=(int)$_GET['del'];
    // Delete photo
    $row=mysqli_fetch_assoc(mysqli_query($con,"SELECT CriminalPhoto FROM tbl_criminal WHERE id=$id"));
    if($row && $row['CriminalPhoto'] && file_exists('../images/criminals/'.$row['CriminalPhoto'])){
        unlink('../images/criminals/'.$row['CriminalPhoto']);
    }
    mysqli_query($con,"DELETE FROM tbl_criminal WHERE id=$id");
    header("Location: view-criminals.php?msg=deleted");
    exit();
}

$criminals = mysqli_query($con,"SELECT c.*,cc.CrimeCategory,ps.PoliceStationName,p.Name as OfficerName FROM tbl_criminal c LEFT JOIN tbl_crimecategory cc ON c.CrimeCategoryID=cc.id LEFT JOIN tbl_policestation ps ON c.PoliceStationID=ps.id LEFT JOIN tbl_police p ON c.PoliceID=p.id ORDER BY c.id DESC");
include '../includes/admin-header.php';
?>

<?php if(isset($_GET['msg'])): ?>
<div class="alert alert-success"><i class="fas fa-check-circle"></i> Record <?php echo $_GET['msg']; ?> successfully!</div>
<?php endif; ?>

<div style="margin-bottom:12px;">
  <a href="add-criminal.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Criminal</a>
</div>

<div class="card">
  <div class="card-title-bar">
    View Criminals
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
            <th>Photo</th>
            <th>Criminal Name</th>
            <th>FIR No.</th>
            <th>Crime Category</th>
            <th>Police Station</th>
            <th>Case Status</th>
            <th>Date of Crime</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php $i=1; while($row=mysqli_fetch_assoc($criminals)):
            $cs = $row['CaseStatus'] ?: 'Under Investigation';
            $cs_cls = match($cs) { 'Arrested' => 'badge-active', 'Wanted' => 'badge-inactive', 'Closed' => 'badge-inprogress', default => 'badge-pending' };
          ?>
          <tr>
            <td class="sno"><?php echo $i++; ?></td>
            <td>
              <?php if($row['CriminalPhoto'] && file_exists('../images/criminals/'.$row['CriminalPhoto'])): ?>
                <img src="../images/criminals/<?php echo htmlspecialchars($row['CriminalPhoto']); ?>" class="criminal-photo">
              <?php else: ?>
                <div style="width:40px;height:40px;border-radius:50%;background:rgba(0,171,240,0.16);border:1px solid rgba(0,171,240,0.35);display:flex;align-items:center;justify-content:center;color:#00abf0;"><i class="fas fa-user"></i></div>
              <?php endif; ?>
            </td>
            <td>
              <strong><?php echo htmlspecialchars($row['CriminalName']); ?></strong>
              <?php if(!empty($row['Gender'])): ?><div style="font-size:11px;color:#8aa5b8;"><?php echo htmlspecialchars($row['Gender']); ?></div><?php endif; ?>
            </td>
            <td style="white-space:nowrap;"><span class="badge badge-inprogress"><?php echo htmlspecialchars($row['FIRNumber'] ?: '-'); ?></span></td>
            <td><?php echo htmlspecialchars($row['CrimeCategory']); ?></td>
            <td><?php echo htmlspecialchars($row['PoliceStationName']); ?></td>
            <td style="white-space:nowrap;"><span class="badge <?php echo $cs_cls; ?>"><?php echo htmlspecialchars($cs); ?></span></td>
            <td style="white-space:nowrap;"><?php echo date('d M Y',strtotime($row['DateOfCrime'])); ?></td>
            <td style="white-space:nowrap;">
              <a href="edit-criminal.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-edit">Edit</a>
              <a href="view-criminals.php?del=<?php echo $row['id']; ?>" class="btn btn-sm btn-delete" onclick="return confirm('Delete?')">Delete</a>
            </td>
          </tr>
          <?php endwhile; ?>
          <?php if(mysqli_num_rows($criminals)===0): ?>
          <tr><td colspan="9" style="text-align:center;padding:24px;color:#a9c0d1;">No criminal records added yet.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include '../includes/admin-footer.php'; ?>
