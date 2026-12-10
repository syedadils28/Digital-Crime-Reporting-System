<?php
require_once '../includes/config.php';
$page_title = 'Edit News';
$base_url   = '../';
$breadcrumb = [['label' => 'Daily News'], ['label' => 'Edit News']];

$is_admin  = isset($_SESSION['adminid']);
$is_police = isset($_SESSION['policeid']);

if (!$is_admin && !$is_police) {
    header("Location: login.php");
    exit();
}

$id = (int) ($_GET['id'] ?? 0);
if (!$id) {
    header("Location: manage_news.php");
    exit();
}

if ($is_police) {
    $pid   = (int) $_SESSION['policeid'];
    $check = mysqli_fetch_assoc(mysqli_query(
        $con,
        "SELECT * FROM news WHERE id=$id AND posted_by=$pid AND posted_by_role='police'"
    ));
    if (!$check) {
        header("Location: manage_news.php");
        exit();
    }
}

$news = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM news WHERE id=$id"));
if (!$news) {
    header("Location: manage_news.php");
    exit();
}

$news_categories = [
    'General',
    'Crime Alert',
    'Police Announcement',
    'Missing Person',
    'Cyber Crime Awareness',
    'Public Safety',
    'Traffic Alert',
    'Wanted Person',
    'Emergency Notice',
    'Community Awareness',
];
if (!empty($news['category']) && !in_array($news['category'], $news_categories, true)) {
    $news_categories[] = $news['category'];
}

$success = $error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title      = trim($_POST['title'] ?? '');
    $content    = trim($_POST['content'] ?? '');
    $category   = trim($_POST['category'] ?? 'General');
    $is_active  = (isset($_POST['status']) && $_POST['status'] === '0') ? 0 : 1;
    $image_name = $news['image'];
    $pub_date   = ($is_active === 1 && empty($news['publish_date'])) ? date('Y-m-d H:i:s') : $news['publish_date'];

    if ($title === '' || $category === '' || $content === '') {
        $error = "Please fill in all required fields marked with *.";
    }

    if (empty($error) && !empty($_FILES['image']['name'])) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            if ($image_name && file_exists('../uploads/news/' . $image_name)) {
                unlink('../uploads/news/' . $image_name);
            }
            $image_name = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['image']['name']));
            $upload_dir = '../uploads/news/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image_name);
        } else {
            $error = "Invalid image format. Use JPG, PNG, GIF or WEBP.";
        }
    }

    if (empty($error)) {
        $upd = $con->prepare(
            "UPDATE news SET title = ?, content = ?, category = ?, image = ?, is_active = ?, publish_date = ? WHERE id = ?"
        );
        $upd->bind_param("ssssisi", $title, $content, $category, $image_name, $is_active, $pub_date, $id);
        if ($upd->execute()) {
            $success = "News updated successfully!";
            $news = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM news WHERE id=$id"));
        } else {
            $error = "Database error: " . $upd->error;
        }
        $upd->close();
    }
}

include '../includes/admin-header.php';
?>

<div class="card" style="max-width:820px;margin:10px auto 24px;">
  <div class="card-title-bar">
    <span><i class="fas fa-edit" style="color:#00abf0;margin-right:8px;"></i> Edit News</span>
    <a href="manage_news.php" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Manage News</a>
  </div>
  <div class="card-body" style="padding:26px 28px;">
    <?php if ($success): ?>
      <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="alert alert-danger"><i class="fas fa-times-circle"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
      <div class="form-group">
        <label class="form-label" for="edit_news_title">News Title <span class="req">*</span></label>
        <input type="text" id="edit_news_title" name="title" class="form-control"
               value="<?= htmlspecialchars($news['title']) ?>" required maxlength="255">
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="edit_news_category">Category <span class="req">*</span></label>
          <select id="edit_news_category" name="category" class="form-control" required>
            <?php foreach ($news_categories as $cat): ?>
              <option value="<?= htmlspecialchars($cat) ?>" <?= $news['category'] === $cat ? 'selected' : '' ?>>
                <?= htmlspecialchars($cat) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="edit_news_status">Status <span class="req">*</span></label>
          <select id="edit_news_status" name="status" class="form-control" required>
            <option value="1" <?= (int) $news['is_active'] === 1 ? 'selected' : '' ?>>Published (Visible to Citizens)</option>
            <option value="0" <?= (int) $news['is_active'] === 0 ? 'selected' : '' ?>>Draft (Hidden)</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="edit_news_content">Content <span class="req">*</span></label>
        <textarea id="edit_news_content" name="content" class="form-control" rows="6" required><?= htmlspecialchars($news['content']) ?></textarea>
      </div>

      <div class="form-group">
        <label class="form-label" for="edit_news_image">Image <span style="color:#8aa5b8;font-weight:400;">(leave blank to keep existing)</span></label>
        <?php if (!empty($news['image'])): ?>
          <div style="margin:6px 0 10px;">
            <img src="../uploads/news/<?= htmlspecialchars($news['image']) ?>" alt="Current image"
                 style="max-height:130px;border-radius:8px;border:1px solid rgba(0,171,240,0.35);display:block;">
          </div>
        <?php endif; ?>
        <input type="file" id="edit_news_image" name="image" class="form-control" accept="image/*">
      </div>

      <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:14px;padding-top:14px;border-top:1px solid rgba(0,171,240,0.2);">
        <a href="manage_news.php" class="btn btn-secondary">Back</a>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update News</button>
      </div>
    </form>
  </div>
</div>

<?php include '../includes/admin-footer.php'; ?>