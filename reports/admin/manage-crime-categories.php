<?php
require_once '../includes/config.php';
if (!isset($_SESSION['adminid'])) {
    header("Location: login.php");
    exit();
}

$page_title = 'Manage Crime Categories';
$base_url = '../';
$breadcrumb = [['label' => 'Manage'], ['label' => 'Crime Categories']];
$err = '';

// Toggle Active / Inactive
if (isset($_GET['toggle'])) {
    $id = (int) $_GET['toggle'];
    $stmt = $con->prepare("UPDATE tbl_crimecategory SET Status = IF(Status = 1, 0, 1) WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage-crime-categories.php?msg=updated");
    exit();
}

// Delete (blocked if linked to FIR records)
if (isset($_GET['del'])) {
    $id = (int) $_GET['del'];
    $fchk = $con->prepare("SELECT COUNT(*) FROM tbl_fir WHERE CrimeCategoryID = ?");
    $fchk->bind_param("i", $id);
    $fchk->execute();
    $fchk->bind_result($fir_cnt);
    $fchk->fetch();
    $fchk->close();

    if ($fir_cnt > 0) {
        $err = "Cannot delete this crime category because $fir_cnt FIR record(s) are linked to it. You can deactivate it instead.";
    } else {
        $del = $con->prepare("DELETE FROM tbl_crimecategory WHERE id = ?");
        $del->bind_param("i", $id);
        $del->execute();
        $del->close();
        header("Location: manage-crime-categories.php?msg=deleted");
        exit();
    }
}

// Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editid'])) {
    $id     = (int) $_POST['editid'];
    $cat    = trim($_POST['category'] ?? '');
    $desc   = trim($_POST['description'] ?? '');
    $status = (isset($_POST['status']) && $_POST['status'] === '0') ? 0 : 1;

    if ($cat === '') {
        $err = 'Crime Category Name is required.';
    } else {
        $chk = $con->prepare("SELECT id FROM tbl_crimecategory WHERE LOWER(CrimeCategory) = LOWER(?) AND id != ?");
        $chk->bind_param("si", $cat, $id);
        $chk->execute();
        $chk->store_result();

        if ($chk->num_rows > 0) {
            $err = 'Crime category name already exists!';
        } else {
            $desc_val = $desc !== '' ? $desc : null;
            $upd = $con->prepare("UPDATE tbl_crimecategory SET CrimeCategory = ?, Description = ?, Status = ? WHERE id = ?");
            $upd->bind_param("ssii", $cat, $desc_val, $status, $id);
            $upd->execute();
            $upd->close();
            $chk->close();
            header("Location: manage-crime-categories.php?msg=updated");
            exit();
        }
        $chk->close();
    }
}

$cats = mysqli_query(
    $con,
    "SELECT cc.*, COUNT(f.id) AS fir_count
     FROM tbl_crimecategory cc
     LEFT JOIN tbl_fir f ON f.CrimeCategoryID = cc.id
     GROUP BY cc.id
     ORDER BY cc.id ASC"
);
include '../includes/admin-header.php';
?>

<?php if (isset($_GET['msg'])): ?>
<div class="alert alert-success"><i class="fas fa-check-circle"></i> Category <?php echo htmlspecialchars($_GET['msg']); ?> successfully!</div>
<?php endif; ?>
<?php if ($err !== ''): ?>
<div class="alert alert-danger"><i class="fas fa-times-circle"></i> <?php echo htmlspecialchars($err); ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-title-bar">
    <span><i class="fas fa-tags" style="color:#00abf0;margin-right:8px;"></i> Manage Crime Categories (<?php echo mysqli_num_rows($cats); ?>)</span>
    <a href="add-crime-category.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Crime Category</a>
  </div>
  <div class="card-body" style="padding:0;">
    <div class="table-wrapper">
      <table class="crms-table">
        <thead>
          <tr>
            <th class="sno">S.No</th>
            <th>Crime Category</th>
            <th>Description</th>
            <th>Linked FIRs</th>
            <th>Status</th>
            <th>Creation Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php $i = 1; while ($row = mysqli_fetch_assoc($cats)): ?>
          <tr>
            <td class="sno"><?php echo $i++; ?></td>
            <td style="white-space:nowrap;"><strong><?php echo htmlspecialchars($row['CrimeCategory']); ?></strong></td>
            <td style="min-width:220px;color:#b8c9d6;font-size:12.5px;">
              <?php echo !empty($row['Description']) ? htmlspecialchars($row['Description']) : '<span style="color:#7f97aa;">-</span>'; ?>
            </td>
            <td><span class="badge badge-inprogress"><?php echo (int) $row['fir_count']; ?></span></td>
            <td style="white-space:nowrap;">
              <?php if ((int) $row['Status'] === 1): ?>
                <span class="badge badge-active">Active</span>
              <?php else: ?>
                <span class="badge badge-inactive">Inactive</span>
              <?php endif; ?>
            </td>
            <td style="white-space:nowrap;"><?php echo date('d M Y', strtotime($row['CreationDate'])); ?></td>
            <td style="white-space:nowrap;">
              <button type="button" class="btn btn-sm btn-edit"
                data-id="<?php echo (int) $row['id']; ?>"
                data-category="<?php echo htmlspecialchars($row['CrimeCategory'], ENT_QUOTES); ?>"
                data-description="<?php echo htmlspecialchars($row['Description'] ?? '', ENT_QUOTES); ?>"
                data-status="<?php echo (int) $row['Status']; ?>"
                onclick="openEdit(this)">Edit</button>
              <a href="manage-crime-categories.php?toggle=<?php echo (int) $row['id']; ?>" class="btn btn-sm btn-warning">
                <?php echo (int) $row['Status'] === 1 ? 'Deactivate' : 'Activate'; ?>
              </a>
              <a href="manage-crime-categories.php?del=<?php echo (int) $row['id']; ?>" class="btn btn-sm btn-delete"
                 onclick="return confirm('Delete this crime category?')">Delete</a>
            </td>
          </tr>
          <?php endwhile; ?>
          <?php if (mysqli_num_rows($cats) === 0): ?>
          <tr><td colspan="7" style="text-align:center;padding:28px;color:#a9c0d1;">No crime categories added yet. <a href="add-crime-category.php" style="color:#00abf0;font-weight:600;">Add your first crime category &rarr;</a></td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div id="editModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.65);z-index:3000;align-items:center;justify-content:center;padding:20px;">
  <div style="background:#112e42;border:1.5px solid #00abf0;color:#ededed;border-radius:10px;width:480px;max-width:100%;max-height:90vh;overflow-y:auto;box-shadow:0 12px 32px rgba(0,0,0,0.55);">
    <div style="background:#081b29;color:#fff;padding:14px 18px;font-size:15px;font-weight:600;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid rgba(0,171,240,0.3);">
      <span>Edit Crime Category</span>
      <button type="button" onclick="closeEdit()" style="background:none;border:none;color:#fff;cursor:pointer;font-size:20px;line-height:1;">&times;</button>
    </div>
    <form method="POST" style="padding:20px;">
      <input type="hidden" name="editid" id="editid">
      <div class="form-group">
        <label class="form-label" for="ecat">Crime Category Name <span class="req">*</span></label>
        <input type="text" name="category" id="ecat" class="form-control" required maxlength="200">
      </div>
      <div class="form-group">
        <label class="form-label" for="edesc">Crime Category Description <span style="color:#8aa5b8;font-weight:400;">(Optional)</span></label>
        <textarea name="description" id="edesc" class="form-control" rows="3"></textarea>
      </div>
      <div class="form-group">
        <label class="form-label" for="estatus">Status</label>
        <select name="status" id="estatus" class="form-control">
          <option value="1">Active</option>
          <option value="0">Inactive</option>
        </select>
      </div>
      <div style="display:flex;gap:10px;margin-top:8px;">
        <button type="submit" class="btn btn-primary">Update</button>
        <button type="button" onclick="closeEdit()" class="btn btn-secondary">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script>
function openEdit(btn) {
  document.getElementById('editid').value  = btn.dataset.id;
  document.getElementById('ecat').value    = btn.dataset.category;
  document.getElementById('edesc').value   = btn.dataset.description;
  document.getElementById('estatus').value = btn.dataset.status;
  document.getElementById('editModal').style.display = 'flex';
}
function closeEdit() {
  document.getElementById('editModal').style.display = 'none';
}
</script>

<?php include '../includes/admin-footer.php'; ?>
