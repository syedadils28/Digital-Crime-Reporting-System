<?php
require_once '../includes/config.php';
$page_title = 'Add Police';
$base_url = '../';
$breadcrumb = [['label'=>'Add'],['label'=>'Police']];

$msg = '';
if (isset($_GET['msg']) && $_GET['msg'] === 'added') {
    $msg = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Police officer added successfully!</div>";
}
$form = [
    'station_id' => '',
    'police_id'  => '',
    'name'       => '',
    'email'      => '',
    'mobile'     => '',
    'address'    => '',
];
$stations = mysqli_query($con,"SELECT * FROM tbl_policestation WHERE Status=1 ORDER BY id ASC");

if($_SERVER['REQUEST_METHOD']==='POST'){
    $form['station_id'] = (string) (int) ($_POST['station_id'] ?? 0);
    $form['police_id']  = trim($_POST['police_id'] ?? '');
    $form['name']       = trim($_POST['name'] ?? '');
    $form['email']      = trim($_POST['email'] ?? '');
    $form['mobile']     = trim($_POST['mobile'] ?? '');
    $form['address']    = trim($_POST['address'] ?? '');
    $station_id         = (int) $form['station_id'];
    $police_id          = $form['police_id'];
    $name               = $form['name'];
    $email              = $form['email'];
    $mobile_raw         = $form['mobile'];
    $address            = $form['address'];
    $plain_pwd          = trim($_POST['password'] ?? '');

    if(!$station_id || $police_id === '' || $name === '' || $mobile_raw === '' || $address === '' || $plain_pwd === ''){
        $msg="<div class='alert alert-danger'><i class='fas fa-times-circle'></i> All required fields must be filled!</div>";
    } elseif(!preg_match('/^[0-9]{10}$/', $mobile_raw)){
        $msg="<div class='alert alert-danger'><i class='fas fa-times-circle'></i> Please enter a valid 10-digit mobile number!</div>";
    } elseif($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)){
        $msg="<div class='alert alert-danger'><i class='fas fa-times-circle'></i> Please enter a valid email address!</div>";
    } else {
        $chk = $con->prepare("SELECT id FROM tbl_police WHERE PoliceID = ?");
        $chk->bind_param("s", $police_id);
        $chk->execute();
        $chk->store_result();
        if($chk->num_rows > 0){
            $msg="<div class='alert alert-danger'><i class='fas fa-times-circle'></i> Police ID already exists!</div>";
        } else {
            $password_md5 = md5($plain_pwd);
            $password_enc = crms_encrypt_pwd($plain_pwd);
            $ins = $con->prepare("INSERT INTO tbl_police (PoliceStationID, PoliceID, Name, Email, MobileNumber, Address, Password, PasswordEnc, Status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)");
            $ins->bind_param("isssssss", $station_id, $police_id, $name, $email, $mobile_raw, $address, $password_md5, $password_enc);
            $ins->execute();
            $ins->close();
            $chk->close();
            header("Location: add-police.php?msg=added");
            exit();
        }
        $chk->close();
    }
}

include '../includes/admin-header.php';
?>

<div class="card" style="max-width:860px;margin:10px auto 24px;">
  <div class="card-title-bar">
    <span><i class="fas fa-user-plus" style="color:#00abf0;margin-right:8px;"></i> Add Police Detail</span>
    <a href="manage-police.php" class="btn btn-secondary btn-sm"><i class="fas fa-list"></i> Manage Police</a>
  </div>
  <div class="card-body" style="padding:26px 28px;">
    <?php echo $msg; ?>
    <form method="POST" action="" autocomplete="off">
      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="ap_station">Police Station <span class="req">*</span></label>
          <select id="ap_station" name="station_id" class="form-control" required>
            <option value="">-- Select Police Station --</option>
            <?php while($s=mysqli_fetch_assoc($stations)): ?>
            <option value="<?php echo $s['id']; ?>" <?php echo ($form['station_id'] !== '' && (int)$form['station_id'] === (int)$s['id'])?'selected':''; ?>>
              <?php echo htmlspecialchars($s['PoliceStationName'].' ('.$s['PoliceStationCode'].')'); ?>
            </option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="ap_police_id">Police ID <span class="req">*</span></label>
          <input type="text" id="ap_police_id" name="police_id" class="form-control" required autocomplete="off"
                 placeholder="e.g. POL-SMG-001" value="<?php echo htmlspecialchars($form['police_id']); ?>">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="ap_name">Officer Name <span class="req">*</span></label>
          <input type="text" id="ap_name" name="name" class="form-control" required autocomplete="off"
                 placeholder="e.g. Sagar D P" value="<?php echo htmlspecialchars($form['name']); ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="ap_mobile">Mobile Number <span class="req">*</span></label>
          <input type="text" id="ap_mobile" name="mobile" class="form-control" required maxlength="10" minlength="10"
                 pattern="[0-9]{10}" inputmode="numeric" autocomplete="off"
                 title="Enter a 10-digit mobile number" placeholder="10-digit mobile number"
                 oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,10)"
                 value="<?php echo htmlspecialchars($form['mobile']); ?>">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="ap_email">Email Address <span style="color:#8aa5b8;font-weight:400;">(Optional)</span></label>
          <input type="email" id="ap_email" name="email" class="form-control" autocomplete="off"
                 placeholder="e.g. officer@police.gov.in" value="<?php echo htmlspecialchars($form['email']); ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="add_police_password">Password <span class="req">*</span></label>
          <div class="input-wrap">
            <input type="password" id="add_police_password" name="password" class="form-control" required
                   minlength="6" autocomplete="new-password" placeholder="Enter password">
            <button type="button" class="toggle-password" data-target="add_police_password" aria-label="Show password">
              <i class="fas fa-eye"></i>
            </button>
          </div>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="ap_address">Address <span class="req">*</span></label>
        <textarea id="ap_address" name="address" class="form-control" required rows="3"
                  placeholder="Enter full residential or station address..."><?php echo htmlspecialchars($form['address']); ?></textarea>
      </div>

      <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:14px;padding-top:14px;border-top:1px solid rgba(0,171,240,0.2);">
        <a href="manage-police.php" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Add Police</button>
      </div>
    </form>
  </div>
</div>

<?php include '../includes/admin-footer.php'; ?>
