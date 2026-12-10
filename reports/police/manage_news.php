<?php
require_once '../includes/config.php';

if (!isset($_SESSION['policeid'])) {
    header("Location: login.php");
    exit();
}

$police_id  = (int) $_SESSION['policeid'];
$station_id = isset($_SESSION['police_station']) ? (int) $_SESSION['police_station'] : 0;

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

// Handle delete — police can only delete their own news
if (isset($_GET['delete'])) {
    $id  = (int) $_GET['delete'];
    $res = mysqli_fetch_assoc(mysqli_query(
        $con,
        "SELECT * FROM news WHERE id=$id AND posted_by=$police_id AND posted_by_role='police'"
    ));
    if ($res) {
        if ($res['image'] && file_exists('../uploads/news/' . $res['image'])) {
            unlink('../uploads/news/' . $res['image']);
        }
        mysqli_query($con, "DELETE FROM news WHERE id=$id");
    }
    header("Location: manage_news.php?msg=deleted");
    exit();
}

$success = $error = "";
if (isset($_GET['msg']) && $_GET['msg'] === 'added') {
    $success = "News posted successfully!";
} elseif (isset($_GET['msg']) && $_GET['msg'] === 'deleted') {
    $success = "News deleted successfully.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['post_news'])) {
    $title        = trim($_POST['title'] ?? '');
    $content      = trim($_POST['content'] ?? '');
    $category     = trim($_POST['category'] ?? 'General');
    $is_active    = (isset($_POST['status']) && $_POST['status'] === '0') ? 0 : 1;
    $publish_date = $is_active === 1 ? date('Y-m-d H:i:s') : null;
    $name         = trim($_SESSION['police_name'] ?? 'Police');
    $sid          = $station_id ?: null;
    $image_name   = null;

    if ($title === '' || $category === '' || $content === '') {
        $error = "All required fields must be filled.";
    }

    if (empty($error) && !empty($_FILES['image']['name'])) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            $image_name = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['image']['name']));
            $dir = '../uploads/news/';
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            move_uploaded_file($_FILES['image']['tmp_name'], $dir . $image_name);
        } else {
            $error = "Invalid image format. Allowed: jpg, jpeg, png, gif, webp.";
        }
    }

    if (empty($error)) {
        $ins = $con->prepare(
            "INSERT INTO news (title, content, category, image, posted_by, posted_by_role, posted_by_name, station_id, is_active, publish_date)
             VALUES (?, ?, ?, ?, ?, 'police', ?, ?, ?, ?)"
        );
        $ins->bind_param("ssssisiis", $title, $content, $category, $image_name, $police_id, $name, $sid, $is_active, $publish_date);
        if ($ins->execute()) {
            $ins->close();
            header("Location: manage_news.php?msg=added");
            exit();
        } else {
            $error = $ins->error;
            $ins->close();
        }
    }
}

$result = mysqli_query(
    $con,
    "SELECT * FROM news WHERE posted_by=$police_id AND posted_by_role='police' ORDER BY COALESCE(publish_date, created_at) DESC, id DESC"
);

// All published Daily News (from Admin & Police) for display below
$cat_filter = trim($_GET['cat'] ?? '');
if ($cat_filter !== '') {
    $nf_stmt = $con->prepare("SELECT * FROM news WHERE is_active = 1 AND category = ? ORDER BY COALESCE(publish_date, created_at) DESC, id DESC");
    $nf_stmt->bind_param("s", $cat_filter);
    $nf_stmt->execute();
    $all_daily_news = $nf_stmt->get_result();
} else {
    $all_daily_news = mysqli_query($con, "SELECT * FROM news WHERE is_active = 1 ORDER BY COALESCE(publish_date, created_at) DESC, id DESC");
}

$page_title = 'Daily News';
$base_url   = '../';
$breadcrumb = [['label' => 'Daily News']];

include('../includes/police-header.php');
?>

<style>
.news-section { display: grid; grid-template-columns: 1fr 1fr; gap: 22px; margin-bottom: 22px; }
@media (max-width: 900px) { .news-section { grid-template-columns: 1fr; } }
.news-item { border-bottom: 1px solid rgba(255,255,255,0.08); padding: 14px 0; display: flex; gap: 12px; align-items: flex-start; }
.news-item:last-child { border: none; padding-bottom: 0; }
.news-item:first-child { padding-top: 0; }
.nw-mini-thumb {
  width: 82px; height: 56px; object-fit: contain; background: #081b29;
  border: 1px solid rgba(0,171,240,0.35); border-radius: 6px; padding: 3px; flex-shrink: 0; cursor: zoom-in;
}
.feed-filters { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px; }
.feed-filter-btn {
  padding: 5px 13px; border-radius: 20px; font-size: 12px; font-weight: 500; text-decoration: none;
  background: rgba(8, 27, 41, 0.7); color: #b8c9d6; border: 1px solid rgba(0, 171, 240, 0.25); transition: 0.2s;
}
.feed-filter-btn.active, .feed-filter-btn:hover {
  background: #00abf0; color: #081b29; border-color: #00abf0; font-weight: 600;
}
.feed-card {
  background: rgba(8, 27, 41, 0.55); border: 1px solid rgba(0, 171, 240, 0.2); border-radius: 10px;
  overflow: hidden; margin-bottom: 14px;
}
.feed-card:last-child { margin-bottom: 0; }
.feed-card.has-image { display: grid; grid-template-columns: 260px 1fr; align-items: stretch; }
.feed-media {
  background: #081b29; display: flex; align-items: center; justify-content: center;
  padding: 10px; border-right: 1px solid rgba(0, 171, 240, 0.16);
}
.feed-media img {
  width: 100%; height: auto; max-height: 170px; object-fit: contain; border-radius: 6px; cursor: zoom-in;
}
@media (max-width: 780px) {
  .feed-card.has-image { grid-template-columns: 1fr; }
  .feed-media { border-right: none; border-bottom: 1px solid rgba(0, 171, 240, 0.16); }
}
</style>

<?php if ($success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><i class="fas fa-times-circle"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="news-section">
  <!-- POST FORM -->
  <div class="card">
    <div class="card-title-bar">
      <span><i class="fas fa-bullhorn" style="color:#00abf0;margin-right:8px;"></i> Post News</span>
    </div>
    <div class="card-body">
      <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
          <label class="form-label">News Title <span class="req">*</span></label>
          <input type="text" name="title" class="form-control" placeholder="News headline..." required maxlength="255">
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Category <span class="req">*</span></label>
            <select name="category" class="form-control" required>
              <?php foreach ($news_categories as $cat): ?>
                <option value="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Status <span class="req">*</span></label>
            <select name="status" class="form-control" required>
              <option value="1">Published</option>
              <option value="0">Draft</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Content <span class="req">*</span></label>
          <textarea name="content" class="form-control" rows="5" placeholder="Write news details..." required></textarea>
        </div>
        <div class="form-group">
          <label class="form-label">Image <span style="color:#8aa5b8;font-weight:400;">(Optional)</span></label>
          <input type="file" name="image" class="form-control" accept="image/*">
        </div>
        <button type="submit" name="post_news" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Post News</button>
      </form>
    </div>
  </div>

  <!-- MY NEWS LIST -->
  <div class="card">
    <div class="card-title-bar">
      <span><i class="fas fa-list" style="color:#00abf0;margin-right:8px;"></i> My Posted News (<?= mysqli_num_rows($result) ?>)</span>
    </div>
    <div class="card-body">
      <?php if (mysqli_num_rows($result) === 0): ?>
        <p style="color:#a9c0d1;font-size:13.5px;">No news posted yet.</p>
      <?php else: ?>
        <?php while ($row = mysqli_fetch_assoc($result)):
          $pub = $row['publish_date'] ?: $row['created_at'];
        ?>
          <div class="news-item">
            <?php if (!empty($row['image'])): ?>
              <img src="../uploads/news/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['title']) ?>"
                   class="nw-mini-thumb" onclick="openPoliceNewsImg(this.src, this.alt)">
            <?php endif; ?>
            <div style="flex:1;min-width:0;">
              <div style="font-weight:600;font-size:14.5px;color:#ffffff;margin-bottom:6px;"><?= htmlspecialchars($row['title']) ?></div>
              <div style="display:flex;align-items:center;flex-wrap:wrap;gap:8px;font-size:12px;color:#8aa5b8;margin-bottom:10px;">
                <span class="badge badge-inprogress"><?= htmlspecialchars($row['category']) ?></span>
                <span><?= date('d M Y', strtotime($pub)) ?></span>
                <?php if ((int) $row['is_active'] === 1): ?>
                  <span class="badge badge-active">Published</span>
                <?php else: ?>
                  <span class="badge badge-pending">Draft</span>
                <?php endif; ?>
              </div>
              <a href="edit_news.php?id=<?= (int) $row['id'] ?>" class="btn btn-sm btn-edit">Edit</a>
              <a href="?delete=<?= (int) $row['id'] ?>" class="btn btn-sm btn-delete"
                 onclick="return confirm('Delete this news?')">Delete</a>
            </div>
          </div>
        <?php endwhile; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- ALL PUBLISHED DAILY NEWS BELOW -->
<div class="card" style="margin-bottom:0;">
  <div class="card-title-bar">
    <span><i class="fas fa-newspaper" style="color:#00abf0;margin-right:8px;"></i> All Daily Crime News &amp; Safety Alerts (<?= mysqli_num_rows($all_daily_news) ?>)</span>
  </div>
  <div class="card-body">
    <div class="feed-filters">
      <a href="manage_news.php" class="feed-filter-btn <?= $cat_filter === '' ? 'active' : '' ?>">All</a>
      <?php foreach ($news_categories as $c): ?>
        <a href="?cat=<?= urlencode($c) ?>" class="feed-filter-btn <?= $cat_filter === $c ? 'active' : '' ?>"><?= htmlspecialchars($c) ?></a>
      <?php endforeach; ?>
    </div>

    <?php if (mysqli_num_rows($all_daily_news) === 0): ?>
      <p style="color:#a9c0d1;font-size:13.5px;text-align:center;padding:24px 0;">No published daily news found<?= $cat_filter !== '' ? ' in "' . htmlspecialchars($cat_filter) . '"' : '' ?>.</p>
    <?php else: ?>
      <?php while ($drow = mysqli_fetch_assoc($all_daily_news)):
        $dpub = $drow['publish_date'] ?: $drow['created_at'];
      ?>
        <div class="feed-card <?= !empty($drow['image']) ? 'has-image' : '' ?>">
          <?php if (!empty($drow['image'])): ?>
            <div class="feed-media">
              <img src="../uploads/news/<?= htmlspecialchars($drow['image']) ?>"
                   alt="<?= htmlspecialchars($drow['title']) ?>"
                   title="Click to view full image"
                   onclick="openPoliceNewsImg(this.src, this.alt)">
            </div>
          <?php endif; ?>
          <div style="padding:16px 20px;display:flex;flex-direction:column;justify-content:center;">
            <div style="display:flex;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:6px;">
              <span class="badge badge-inprogress"><?= htmlspecialchars($drow['category']) ?></span>
              <strong style="color:#ffffff;font-size:15px;"><?= htmlspecialchars($drow['title']) ?></strong>
            </div>
            <div style="font-size:12px;color:#8aa5b8;margin-bottom:8px;">
              By <?= htmlspecialchars($drow['posted_by_name']) ?> (<?= ucfirst(htmlspecialchars($drow['posted_by_role'])) ?>)
              &bull; <?= date('d M Y, h:i A', strtotime($dpub)) ?>
            </div>
            <div style="font-size:13px;color:#cfe0ec;line-height:1.6;">
              <?= nl2br(htmlspecialchars($drow['content'])) ?>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php endif; ?>
  </div>
</div>

<!-- Lightbox -->
<div id="policeNewsImgModal" onclick="if(event.target===this)this.style.display='none'"
     style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.85);z-index:3500;align-items:center;justify-content:center;padding:24px;">
  <div style="position:relative;max-width:95vw;max-height:92vh;text-align:center;">
    <button type="button" onclick="document.getElementById('policeNewsImgModal').style.display='none'"
            style="position:absolute;top:-14px;right:-14px;width:34px;height:34px;border-radius:50%;border:1px solid #00abf0;background:#081b29;color:#fff;font-size:18px;cursor:pointer;line-height:1;">&times;</button>
    <img id="policeNewsImgPreview" src="" alt="" style="max-width:92vw;max-height:85vh;border-radius:8px;border:1.5px solid #00abf0;object-fit:contain;background:#081b29;">
    <div id="policeNewsImgCaption" style="color:#ededed;font-size:13px;margin-top:8px;"></div>
  </div>
</div>

<script>
function openPoliceNewsImg(src, alt) {
  document.getElementById('policeNewsImgPreview').src = src;
  document.getElementById('policeNewsImgCaption').textContent = alt || '';
  document.getElementById('policeNewsImgModal').style.display = 'flex';
}
</script>

<?php include('../includes/police-footer.php'); ?>