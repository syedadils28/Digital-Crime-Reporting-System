<?php
require_once '../includes/config.php';
if (!isset($_SESSION['policeid'])) {
    header("Location: login.php");
    exit();
}

$page_title = 'Add Crime Category';
$base_url = '../';
$breadcrumb = [['label' => 'Manage'], ['label' => 'Add Crime Category']];

$msg = '';
if (isset($_GET['msg']) && $_GET['msg'] === 'added') {
    $msg = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Crime category added successfully!</div>";
}

$form = [
    'category'    => '',
    'description' => '',
    'status'      => '1',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['category']    = trim($_POST['category'] ?? '');
    $form['description'] = trim($_POST['description'] ?? '');
    $form['status']      = (isset($_POST['status']) && $_POST['status'] === '0') ? '0' : '1';

    if ($form['category'] === '') {
        $msg = "<div class='alert alert-danger'><i class='fas fa-times-circle'></i> Crime Category Name is required!</div>";
    } else {
        $chk = $con->prepare("SELECT id FROM tbl_crimecategory WHERE LOWER(CrimeCategory) = LOWER(?)");
        $chk->bind_param("s", $form['category']);
        $chk->execute();
        $chk->store_result();

        if ($chk->num_rows > 0) {
            $msg = "<div class='alert alert-danger'><i class='fas fa-times-circle'></i> Crime category already exists! Please enter a unique category name.</div>";
        } else {
            $desc_val   = $form['description'] !== '' ? $form['description'] : null;
            $status_int = (int) $form['status'];

            $ins = $con->prepare("INSERT INTO tbl_crimecategory (CrimeCategory, Description, Status) VALUES (?, ?, ?)");
            $ins->bind_param("ssi", $form['category'], $desc_val, $status_int);
            $ins->execute();
            $ins->close();
            $chk->close();
            header("Location: add-crime-category.php?msg=added");
            exit();
        }
        $chk->close();
    }
}

include '../includes/police-header.php';

$preset_categories = [
    ['name' => 'Theft',              'desc' => "Stealing someone else's property"],
    ['name' => 'Robbery',            'desc' => 'Taking property using force or threats'],
    ['name' => 'Cyber Crime',        'desc' => 'Online fraud, hacking and digital scams'],
    ['name' => 'Assault',            'desc' => 'Physical attack or causing bodily harm'],
    ['name' => 'Murder',             'desc' => 'Unlawful killing of a person'],
    ['name' => 'Kidnapping',         'desc' => 'Unlawful taking or confinement of a person'],
    ['name' => 'Fraud',              'desc' => 'Deception for financial or personal gain'],
    ['name' => 'Domestic Violence',  'desc' => 'Violence or abuse within a domestic relationship'],
    ['name' => 'Sexual Offences',    'desc' => 'Crimes involving sexual misconduct'],
    ['name' => 'Burglary',           'desc' => 'Unlawful entry into a building with criminal intent'],
    ['name' => 'Drug-Related Crime', 'desc' => 'Illegal drug possession or trafficking'],
    ['name' => 'Vandalism',          'desc' => 'Deliberate damage to property'],
    ['name' => 'Missing Person',     'desc' => 'Report concerning a person whose whereabouts are unknown'],
    ['name' => 'Vehicle Theft',      'desc' => 'Theft of cars, bikes or other vehicles'],
    ['name' => 'Extortion',          'desc' => 'Obtaining money or property through threats'],
];

$existing_cats = [];
$ex_res = mysqli_query($con, "SELECT CrimeCategory FROM tbl_crimecategory");
while ($ex_row = mysqli_fetch_assoc($ex_res)) {
    $existing_cats[strtolower(trim($ex_row['CrimeCategory']))] = true;
}
?>

<style>
.cc-name-row {
  display: grid;
  grid-template-columns: 2fr 1fr;
  gap: 16px;
}
@media (max-width: 768px) {
  .cc-name-row {
    grid-template-columns: 1fr;
  }
}
</style>

<div class="card" style="max-width:780px;margin:10px auto 24px;">
  <div class="card-title-bar">
    <span><i class="fas fa-tags" style="color:#00abf0;margin-right:8px;"></i> Add Crime Category Detail</span>
    <a href="manage-crime-categories.php" class="btn btn-secondary btn-sm"><i class="fas fa-list"></i> View Categories</a>
  </div>
  <div class="card-body" style="padding:26px 28px;">
    <?php echo $msg; ?>
    <form method="POST" action="">
      <div class="form-group">
        <label class="form-label" for="cc_preset">Preloaded Crime Categories <span style="color:#8aa5b8;font-weight:400;">(Select to auto-fill or enter manually below)</span></label>
        <select id="cc_preset" class="form-control" onchange="applyPresetCategory(this)">
          <option value="">-- Select Preloaded Category or Other (Manual) --</option>
          <?php foreach ($preset_categories as $idx => $p):
            $already = isset($existing_cats[strtolower($p['name'])]);
          ?>
            <option value="<?php echo $idx + 1; ?>"
              data-name="<?php echo htmlspecialchars($p['name'], ENT_QUOTES); ?>"
              data-desc="<?php echo htmlspecialchars($p['desc'], ENT_QUOTES); ?>"
              <?php echo (strtolower($form['category']) === strtolower($p['name'])) ? 'selected' : ''; ?>>
              <?php echo ($idx + 1) . '. ' . htmlspecialchars($p['name']) . ($already ? ' (Already Added)' : ''); ?>
            </option>
          <?php endforeach; ?>
          <option value="__other__">16. Other (Write / Enter Manually)</option>
        </select>
      </div>

      <div class="cc-name-row">
        <div class="form-group">
          <label class="form-label" for="cc_name">Crime Category Name <span class="req">*</span></label>
          <input type="text" id="cc_name" name="category" class="form-control" required maxlength="200"
                 placeholder="e.g. Cyber Crime, Theft, Robbery" value="<?php echo htmlspecialchars($form['category']); ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="cc_status">Status</label>
          <select id="cc_status" name="status" class="form-control">
            <option value="1" <?php echo $form['status'] === '1' ? 'selected' : ''; ?>>Active</option>
            <option value="0" <?php echo $form['status'] === '0' ? 'selected' : ''; ?>>Inactive</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="cc_desc">Crime Category Description <span style="color:#8aa5b8;font-weight:400;">(Optional)</span></label>
        <textarea id="cc_desc" name="description" class="form-control" rows="3"
                  placeholder="Brief description of offenses covered under this category..."><?php echo htmlspecialchars($form['description']); ?></textarea>
      </div>

      <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:14px;padding-top:14px;border-top:1px solid rgba(0,171,240,0.2);">
        <a href="manage-crime-categories.php" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Add Crime Category</button>
      </div>
    </form>
  </div>
</div>

<script>
function applyPresetCategory(sel) {
  var nameInput = document.getElementById('cc_name');
  var descInput = document.getElementById('cc_desc');
  var opt = sel.options[sel.selectedIndex];
  if (!opt || sel.value === '') return;

  if (sel.value === '__other__') {
    nameInput.value = '';
    descInput.value = '';
    nameInput.placeholder = 'Write custom crime category name manually...';
    descInput.placeholder = 'Write description for this custom category (optional)...';
    nameInput.focus();
    return;
  }

  nameInput.placeholder = 'e.g. Cyber Crime, Theft, Robbery';
  descInput.placeholder = 'Brief description of offenses covered under this category...';
  nameInput.value = opt.dataset.name || '';
  descInput.value = opt.dataset.desc || '';
}
</script>

<?php include '../includes/police-footer.php'; ?>
