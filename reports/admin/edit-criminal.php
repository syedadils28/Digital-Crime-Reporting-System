<?php
require_once '../includes/config.php';
$page_title = 'Edit Criminal';
$base_url = '../';
$breadcrumb = [['label'=>'View Criminals','url'=>'view-criminals.php'],['label'=>'Edit']];

$id = (int)($_GET['id']??0);
$criminal = mysqli_fetch_assoc(mysqli_query($con,"SELECT * FROM tbl_criminal WHERE id=$id"));
if(!$criminal){ header("Location: view-criminals.php"); exit(); }

$msg='';
$stations      = mysqli_query($con,"SELECT * FROM tbl_policestation WHERE Status=1 OR id=".(int)$criminal['PoliceStationID']." ORDER BY id ASC");
$categories    = mysqli_query($con,"SELECT * FROM tbl_crimecategory WHERE Status=1 OR id=".(int)$criminal['CrimeCategoryID']." ORDER BY id ASC");
$all_firs      = mysqli_query($con,"SELECT id, FIRSubject FROM tbl_fir ORDER BY id DESC LIMIT 100");
$case_statuses = ['Under Investigation', 'Arrested', 'Wanted', 'Closed'];

if($_SERVER['REQUEST_METHOD']==='POST'){
    $name        = trim($_POST['name'] ?? '');
    $gender      = trim($_POST['gender'] ?? '');
    $gender_val  = $gender !== '' ? $gender : null;
    $address     = trim($_POST['address'] ?? '');
    $cat_id      = (int)($_POST['category_id'] ?? 0);
    $fir_number  = strtoupper(trim($_POST['fir_number'] ?? ''));
    $station_id  = (int)($_POST['station_id'] ?? 0);
    $police_id   = (int)($_POST['police_id'] ?? 0);
    $case_status = in_array($_POST['case_status'] ?? '', $case_statuses, true) ? $_POST['case_status'] : 'Under Investigation';
    $doc         = trim($_POST['date_of_crime'] ?? '');
    $photo       = $criminal['CriminalPhoto'];

    if(isset($_FILES['photo']) && $_FILES['photo']['error']===0){
        $ext=strtolower(pathinfo($_FILES['photo']['name'],PATHINFO_EXTENSION));
        if(in_array($ext,['jpg','jpeg','png','gif','webp'])){
            $photo=$id.'_criminal.'.$ext;
            $dir='../images/criminals/';
            if(!is_dir($dir)) mkdir($dir,0755,true);
            move_uploaded_file($_FILES['photo']['tmp_name'],$dir.$photo);
        }
    }

    if($name===''||$address===''||!$cat_id||$fir_number===''||!$station_id||!$police_id||$doc===''){
        $msg="<div class='alert alert-danger'><i class='fas fa-times-circle'></i> All required fields must be filled!</div>";
    } else {
        $upd = $con->prepare(
            "UPDATE tbl_criminal
             SET CriminalName=?, CriminalPhoto=?, Gender=?, CriminalAddress=?, CrimeCategoryID=?,
                 FIRNumber=?, PoliceStationID=?, PoliceID=?, CaseStatus=?, DateOfCrime=?
             WHERE id=?"
        );
        $upd->bind_param("ssssisiissi", $name, $photo, $gender_val, $address, $cat_id, $fir_number, $station_id, $police_id, $case_status, $doc, $id);
        $upd->execute();
        $upd->close();
        $msg="<div class='alert alert-success'><i class='fas fa-check-circle'></i> Criminal updated successfully!</div>";
        $criminal = mysqli_fetch_assoc(mysqli_query($con,"SELECT * FROM tbl_criminal WHERE id=$id"));
    }
}

include '../includes/admin-header.php';
?>

<div class="card" style="max-width:860px;margin:10px auto 24px;">
  <div class="card-title-bar">
    <span><i class="fas fa-user-edit" style="color:#00abf0;margin-right:8px;"></i> Edit Criminal Detail</span>
    <a href="view-criminals.php" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
  </div>
  <div class="card-body" style="padding:26px 28px;">
    <?php echo $msg; ?>
    <form method="POST" enctype="multipart/form-data">
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Criminal Name <span class="req">*</span></label>
          <input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($criminal['CriminalName']); ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Gender <span style="color:#8aa5b8;font-weight:400;">(Optional)</span></label>
          <select name="gender" class="form-control">
            <option value="">-- Select Gender (Optional) --</option>
            <?php foreach(['Male','Female','Other'] as $g): ?>
              <option value="<?php echo $g; ?>" <?php echo ($criminal['Gender'] ?? '')===$g?'selected':''; ?>><?php echo $g; ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">FIR Number <span class="req">*</span></label>
          <input type="text" name="fir_number" class="form-control" required maxlength="50" list="admin_edit_fir_list"
                 value="<?php echo htmlspecialchars($criminal['FIRNumber'] ?? ''); ?>">
          <datalist id="admin_edit_fir_list">
            <?php while($f=mysqli_fetch_assoc($all_firs)): ?>
              <option value="FIR-<?php echo (int)$f['id']; ?>"><?php echo htmlspecialchars('FIR-'.(int)$f['id'].' — '.$f['FIRSubject']); ?></option>
            <?php endwhile; ?>
          </datalist>
        </div>
        <div class="form-group">
          <label class="form-label">Crime Category <span class="req">*</span></label>
          <select name="category_id" class="form-control" required>
            <?php while($c=mysqli_fetch_assoc($categories)): ?>
              <option value="<?php echo $c['id']; ?>" <?php echo $criminal['CrimeCategoryID']==$c['id']?'selected':''; ?>><?php echo htmlspecialchars($c['CrimeCategory']); ?></option>
            <?php endwhile; ?>
          </select>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Police Station <span class="req">*</span></label>
          <select name="station_id" class="form-control" required onchange="loadPolice(this.value)">
            <?php while($s=mysqli_fetch_assoc($stations)): ?>
              <option value="<?php echo $s['id']; ?>" <?php echo $criminal['PoliceStationID']==$s['id']?'selected':''; ?>><?php echo htmlspecialchars($s['PoliceStationName']); ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Police Officer <span class="req">*</span></label>
          <select name="police_id" id="police_select" class="form-control" required>
            <?php
            $cops=mysqli_query($con,"SELECT id,Name,PoliceID FROM tbl_police WHERE PoliceStationID=".(int)$criminal['PoliceStationID']." AND Status=1");
            while($cop=mysqli_fetch_assoc($cops)):
            ?>
              <option value="<?php echo $cop['id']; ?>" <?php echo $criminal['PoliceID']==$cop['id']?'selected':''; ?>><?php echo htmlspecialchars($cop['Name'].' ('.$cop['PoliceID'].')'); ?></option>
            <?php endwhile; ?>
          </select>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Case Status <span class="req">*</span></label>
          <select name="case_status" class="form-control" required>
            <?php foreach($case_statuses as $cs): ?>
              <option value="<?php echo $cs; ?>" <?php echo ($criminal['CaseStatus'] ?? 'Under Investigation')===$cs?'selected':''; ?>><?php echo $cs; ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Date of Crime <span class="req">*</span></label>
          <input type="date" name="date_of_crime" class="form-control" required max="<?php echo date('Y-m-d'); ?>" value="<?php echo htmlspecialchars($criminal['DateOfCrime']); ?>">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Criminal Photo <span style="color:#8aa5b8;font-weight:400;">(Leave blank to keep existing)</span></label>
        <?php if($criminal['CriminalPhoto'] && file_exists('../images/criminals/'.$criminal['CriminalPhoto'])): ?>
          <img src="../images/criminals/<?php echo htmlspecialchars($criminal['CriminalPhoto']); ?>" style="width:65px;height:65px;object-fit:cover;border-radius:6px;margin-bottom:8px;display:block;border:1.5px solid #00abf0;">
        <?php endif; ?>
        <input type="file" name="photo" class="form-control" accept="image/*">
      </div>

      <div class="form-group">
        <label class="form-label">Last Known Address <span class="req">*</span></label>
        <textarea name="address" class="form-control" required rows="3"><?php echo htmlspecialchars($criminal['CriminalAddress']); ?></textarea>
      </div>

      <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:14px;padding-top:14px;border-top:1px solid rgba(0,171,240,0.2);">
        <a href="view-criminals.php" class="btn btn-secondary">Back</a>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Criminal</button>
      </div>
    </form>
  </div>
</div>

<script>
function loadPolice(stationId){
  fetch('ajax-get-police.php?station_id='+stationId)
    .then(r=>r.json()).then(data=>{
      var sel=document.getElementById('police_select');
      sel.innerHTML='<option value="">-- Select --</option>';
      data.forEach(function(p){ sel.innerHTML+='<option value="'+p.id+'">'+p.Name+' ('+p.PoliceID+')</option>'; });
    });
}
</script>

<?php include '../includes/admin-footer.php'; ?>
