<?php
require_once '../includes/config.php';
$page_title = 'Manage News';
$base_url   = '../';
$breadcrumb = [['label' => 'Daily News'], ['label' => 'Manage News']];

if (!isset($_SESSION['adminid'])) {
    header("Location: login.php");
    exit();
}

// Handle delete
if (isset($_GET['delete'])) {
    $id  = (int) $_GET['delete'];
    $res = mysqli_query($con, "SELECT image FROM news WHERE id=$id");
    if ($row = mysqli_fetch_assoc($res)) {
        if ($row['image'] && !in_array($row['image'], ['news-banking-fraud.jpg', 'news-public-safety.jpg', 'news-traffic-safety.jpg'], true)) {
            $imgpath = '../uploads/news/' . $row['image'];
            if (file_exists($imgpath)) unlink($imgpath);
        }
    }
    mysqli_query($con, "DELETE FROM news WHERE id=$id");
    header("Location: manage_news.php?msg=deleted");
    exit();
}

// Handle publish / draft toggle
if (isset($_GET['toggle'])) {
    $id = (int) $_GET['toggle'];
    mysqli_query(
        $con,
        "UPDATE news
         SET is_active = 1 - is_active,
             publish_date = IF(is_active = 0 AND publish_date IS NULL, NOW(), publish_date)
         WHERE id=$id"
    );
    header("Location: manage_news.php?msg=updated");
    exit();
}

$result = mysqli_query($con, "SELECT * FROM news ORDER BY COALESCE(publish_date, created_at) DESC, id DESC");

include '../includes/admin-header.php';
?>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
  <div class="alert alert-success"><i class="fas fa-check-circle"></i> News item deleted successfully.</div>
<?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'updated'): ?>
  <div class="alert alert-success"><i class="fas fa-check-circle"></i> News status updated successfully.</div>
<?php endif; ?>

<div class="card">
  <div class="card-title-bar">
    <span><i class="fas fa-newspaper" style="color:#00abf0;margin-right:8px;"></i> Manage News (<?= mysqli_num_rows($result) ?>)</span>
    <a href="add_news.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Post News</a>
  </div>
  <div class="card-body" style="padding:0;">
    <div class="table-wrapper">
      <table class="crms-table">
        <thead>
          <tr>
            <th class="sno">#</th>
            <th>Image</th>
            <th>Title &amp; Preview</th>
            <th>Category</th>
            <th>Posted By</th>
            <th>Publish Date</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($result) === 0): ?>
            <tr>
              <td colspan="8" style="text-align:center;color:#a9c0d1;padding:28px;">
                No news found. <a href="add_news.php" style="color:#00abf0;font-weight:600;">Post your first news &rarr;</a>
              </td>
            </tr>
          <?php else:
            $i = 1;
            while ($row = mysqli_fetch_assoc($result)):
              $pub = $row['publish_date'] ?: $row['created_at'];
          ?>
            <tr>
              <td class="sno"><?= $i++ ?></td>
              <td>
                <?php if (!empty($row['image'])): ?>
                  <img src="../uploads/news/<?= htmlspecialchars($row['image']) ?>"
                       style="width:58px;height:40px;object-fit:cover;border-radius:6px;border:1px solid rgba(0,171,240,0.3);" alt="News">
                <?php else: ?>
                  <span style="color:#7f97aa;font-size:11px;">No image</span>
                <?php endif; ?>
              </td>
              <td style="min-width:220px;">
                <strong style="color:#ffffff;"><?= htmlspecialchars($row['title']) ?></strong>
                <div style="font-size:11.5px;color:#8aa5b8;margin-top:2px;">
                  <?= htmlspecialchars(mb_strimwidth(strip_tags($row['content']), 0, 75, '...')) ?>
                </div>
              </td>
              <td style="white-space:nowrap;">
                <span class="badge badge-inprogress"><?= htmlspecialchars($row['category']) ?></span>
              </td>
              <td style="white-space:nowrap;"><?= htmlspecialchars($row['posted_by_name']) ?> <span style="font-size:11px;color:#8aa5b8;">(<?= ucfirst(htmlspecialchars($row['posted_by_role'])) ?>)</span></td>
              <td style="white-space:nowrap;">
                <?= (int) $row['is_active'] === 1 ? date('d M Y', strtotime($pub)) : '<span style="color:#8aa5b8;">Unpublished</span>' ?>
              </td>
              <td style="white-space:nowrap;">
                <?php if ((int) $row['is_active'] === 1): ?>
                  <span class="badge badge-active">Published</span>
                <?php else: ?>
                  <span class="badge badge-pending">Draft</span>
                <?php endif; ?>
              </td>
              <td style="white-space:nowrap;">
                <a href="edit_news.php?id=<?= (int) $row['id'] ?>" class="btn btn-sm btn-edit">Edit</a>
                <a href="?toggle=<?= (int) $row['id'] ?>" class="btn btn-sm btn-warning">
                  <?= (int) $row['is_active'] === 1 ? 'Draft' : 'Publish' ?>
                </a>
                <a href="?delete=<?= (int) $row['id'] ?>" class="btn btn-sm btn-delete"
                   onclick="return confirm('Are you sure you want to delete this news?')">Delete</a>
              </td>
            </tr>
          <?php endwhile; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include '../includes/admin-footer.php'; ?>