<?php
require_once '../includes/config.php';
if (!isset($_SESSION['userid'])) {
    header("Location: signin.php");
    exit();
}
$page_title = 'Search';
$base_url = '../';

$results = null;
$keyword = '';
if(isset($_GET['keyword'])){
    $keyword = mysqli_real_escape_string($con,trim($_GET['keyword']));
    if(!empty($keyword)){
        $results = mysqli_query($con,"SELECT c.*,cc.CrimeCategory,ps.PoliceStationName FROM tbl_criminal c LEFT JOIN tbl_crimecategory cc ON c.CrimeCategoryID=cc.id LEFT JOIN tbl_policestation ps ON c.PoliceStationID=ps.id WHERE c.CriminalName LIKE '%$keyword%' OR cc.CrimeCategory LIKE '%$keyword%' OR c.FIRNumber LIKE '%$keyword%' OR c.CaseStatus LIKE '%$keyword%'");
    }
}
include '../includes/user-header.php';
?>

<div class="card">
  <div class="card-title-bar">
    <span><i class="fas fa-search" style="color:#00abf0;margin-right:8px;"></i> Search Criminal Records</span>
  </div>
  <div class="card-body">
    <form method="GET" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
      <div style="flex:1;min-width:240px;max-width:440px;">
        <label class="form-label" for="search_keyword">Enter Criminal Name or Crime Category</label>
        <input type="text" id="search_keyword" name="keyword" class="form-control" placeholder="e.g. Robbery, Cybercrime, or Name..." value="<?php echo htmlspecialchars($keyword); ?>">
      </div>
      <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
      <?php if($keyword): ?><a href="search.php" class="btn btn-secondary">Reset</a><?php endif; ?>
    </form>
  </div>
</div>

<?php if($results !== null): ?>
<div class="card">
  <div class="card-title-bar">
    <span>Results (<?php echo mysqli_num_rows($results); ?> found)</span>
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
          </tr>
        </thead>
        <tbody>
          <?php $i=1; while($row=mysqli_fetch_assoc($results)):
            $cs = $row['CaseStatus'] ?: 'Under Investigation';
            $cs_cls = match($cs) { 'Arrested' => 'badge-active', 'Wanted' => 'badge-inactive', 'Closed' => 'badge-inprogress', default => 'badge-pending' };
          ?>
          <tr>
            <td class="sno"><?php echo $i++; ?></td>
            <td>
              <?php if($row['CriminalPhoto'] && file_exists('../images/criminals/'.$row['CriminalPhoto'])): ?>
                <img src="../images/criminals/<?php echo htmlspecialchars($row['CriminalPhoto']); ?>" class="criminal-photo" alt="Criminal Photo">
              <?php else: ?>
                <div style="width:40px;height:40px;border-radius:50%;background:rgba(0,171,240,0.16);border:1px solid rgba(0,171,240,0.35);display:flex;align-items:center;justify-content:center;color:#00abf0;"><i class="fas fa-user"></i></div>
              <?php endif; ?>
            </td>
            <td>
              <strong><?php echo htmlspecialchars($row['CriminalName']); ?></strong>
              <?php if(!empty($row['Gender'])): ?><div style="font-size:11px;color:#8aa5b8;"><?php echo htmlspecialchars($row['Gender']); ?></div><?php endif; ?>
            </td>
            <td style="white-space:nowrap;"><span class="badge badge-inprogress"><?php echo htmlspecialchars($row['FIRNumber'] ?: '-'); ?></span></td>
            <td><?php echo htmlspecialchars($row['CrimeCategory'] ?? '-'); ?></td>
            <td><?php echo htmlspecialchars($row['PoliceStationName'] ?? '-'); ?></td>
            <td style="white-space:nowrap;"><span class="badge <?php echo $cs_cls; ?>"><?php echo htmlspecialchars($cs); ?></span></td>
            <td style="white-space:nowrap;"><?php echo date('d M Y',strtotime($row['DateOfCrime'])); ?></td>
          </tr>
          <?php endwhile; ?>
          <?php if(mysqli_num_rows($results)==0): ?>
          <tr><td colspan="8" style="text-align:center;padding:28px;color:#a9c0d1;">No results found for "<?php echo htmlspecialchars($keyword); ?>"</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php endif; ?>

<?php include '../includes/user-footer.php'; ?>
