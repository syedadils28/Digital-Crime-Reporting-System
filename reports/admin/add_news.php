<?php
require_once '../includes/config.php';
$page_title = 'Post News';
$base_url   = '../';
$breadcrumb = [['label' => 'Daily News'], ['label' => 'Post News']];

if (!isset($_SESSION['adminid'])) {
    header("Location: login.php");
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

$success = $error = "";
if (isset($_GET['msg']) && $_GET['msg'] === 'added') {
    $success = "News posted successfully!";
}

$form = [
    'title'    => '',
    'category' => 'General',
    'content'  => '',
    'status'   => '1',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['title']    = trim($_POST['title'] ?? '');
    $form['category'] = trim($_POST['category'] ?? 'General');
    $form['content']  = trim($_POST['content'] ?? '');
    $form['status']   = (isset($_POST['status']) && $_POST['status'] === '0') ? '0' : '1';
    $posted_by        = (int) $_SESSION['adminid'];
    $posted_by_name   = trim($_SESSION['admin_name'] ?? 'Admin');
    $is_active        = (int) $form['status'];
    $publish_date     = $is_active === 1 ? date('Y-m-d H:i:s') : null;
    $image_name       = null;

    if ($form['title'] === '' || $form['category'] === '' || $form['content'] === '') {
        $error = "Please fill in all required fields marked with *.";
    }

    if (empty($error) && !empty($_FILES['image']['name'])) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $image_name = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['image']['name']));
            $upload_dir = '../uploads/news/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
            move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image_name);
        } else {
            $error = "Invalid image format. Use JPG, PNG, GIF or WEBP.";
        }
    }

    if (empty($error)) {
        $ins = $con->prepare(
            "INSERT INTO news (title, content, category, image, posted_by, posted_by_role, posted_by_name, is_active, publish_date)
             VALUES (?, ?, ?, ?, ?, 'admin', ?, ?, ?)"
        );
        $ins->bind_param("ssssisis", $form['title'], $form['content'], $form['category'], $image_name, $posted_by, $posted_by_name, $is_active, $publish_date);
        if ($ins->execute()) {
            $ins->close();
            header("Location: add_news.php?msg=added");
            exit();
        } else {
            $error = "Database error: " . $ins->error;
            $ins->close();
        }
    }
}

include '../includes/admin-header.php';
?>

<div class="card" style="max-width:820px;margin:10px auto 24px;">
  <div class="card-title-bar">
    <span><i class="fas fa-bullhorn" style="color:#00abf0;margin-right:8px;"></i> Post News</span>
    <a href="manage_news.php" class="btn btn-secondary btn-sm"><i class="fas fa-list"></i> Manage News</a>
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
        <label class="form-label" for="news_title">News Title <span class="req">*</span></label>
        <input type="text" id="news_title" name="title" class="form-control"
               placeholder="Enter news headline..." required maxlength="255"
               value="<?= htmlspecialchars($form['title']) ?>">
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="news_category">Category <span class="req">*</span></label>
          <select id="news_category" name="category" class="form-control" required>
            <?php foreach ($news_categories as $cat): ?>
              <option value="<?= htmlspecialchars($cat) ?>" <?= $form['category'] === $cat ? 'selected' : '' ?>>
                <?= htmlspecialchars($cat) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="news_status">Status <span class="req">*</span></label>
          <select id="news_status" name="status" class="form-control" required>
            <option value="1" <?= $form['status'] === '1' ? 'selected' : '' ?>>Published (Visible to Citizens)</option>
            <option value="0" <?= $form['status'] === '0' ? 'selected' : '' ?>>Draft (Hidden)</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="news_content">Content <span class="req">*</span></label>
        <textarea id="news_content" name="content" class="form-control" rows="6"
                  placeholder="Write full news content here..." required><?= htmlspecialchars($form['content']) ?></textarea>
      </div>

      <div class="form-group">
        <label class="form-label" for="news_image">Image <span style="color:#8aa5b8;font-weight:400;">(Optional — JPG, PNG, GIF, WEBP)</span></label>
        <input type="file" id="news_image" name="image" class="form-control" accept="image/*">
      </div>

      <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-top:14px;padding-top:14px;border-top:1px solid rgba(0,171,240,0.2);">
        <a href="manage_news.php" style="color:#00abf0;font-size:13.5px;font-weight:500;">View All News &rarr;</a>
        <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Post News</button>
      </div>
    </form>
  </div>
</div>

<?php include '../includes/admin-footer.php'; ?>