<?php
require_once '../includes/config.php';
$page_title = 'Daily News';
$base_url = '../';

// Session check - using your actual session variable
if (!isset($_SESSION['userid']) && !isset($_SESSION['police_id']) && !isset($_SESSION['admin_id'])) {
    header("Location: ../signin.php");
    exit();
}

$is_police = isset($_SESSION['police_id']);
$is_admin  = isset($_SESSION['admin_id']);

// Filter by category
$cat_filter = isset($_GET['cat']) ? mysqli_real_escape_string($con, $_GET['cat']) : '';
$where = "WHERE is_active=1";
if ($cat_filter) $where .= " AND category='$cat_filter'";

$result   = mysqli_query($con, "SELECT * FROM news $where ORDER BY COALESCE(publish_date, created_at) DESC, id DESC");
$categories = [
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

include '../includes/user-header.php';
?>

<style>
.news-filters {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 24px;
}
.filter-btn {
    padding: 7px 16px;
    border-radius: 20px;
    font-size: 12.5px;
    font-weight: 500;
    text-decoration: none;
    background: rgba(17, 46, 66, 0.85);
    color: #b8c9d6;
    border: 1px solid rgba(0, 171, 240, 0.25);
    cursor: pointer;
    transition: all 0.2s;
}
.filter-btn.active, .filter-btn:hover {
    background: #00abf0;
    color: #081b29;
    border-color: #00abf0;
    font-weight: 600;
}
.news-card {
    background: #112e42;
    border: 1px solid rgba(0, 171, 240, 0.22);
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 8px 22px rgba(2, 10, 18, 0.35);
    margin-bottom: 20px;
    transition: border-color 0.2s, transform 0.2s;
}
.news-card.has-image {
    display: grid;
    grid-template-columns: 360px 1fr;
    align-items: stretch;
}
.news-card:hover {
    border-color: #00abf0;
    transform: translateY(-2px);
}
.news-media {
    background: #081b29;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 12px;
    border-right: 1px solid rgba(0, 171, 240, 0.18);
}
.news-media img {
    width: 100%;
    height: auto;
    max-height: 240px;
    object-fit: contain;
    border-radius: 6px;
    cursor: zoom-in;
    display: block;
}
.news-card-body  { padding: 20px 24px; display: flex; flex-direction: column; justify-content: center; }
@media (max-width: 820px) {
    .news-card.has-image { grid-template-columns: 1fr; }
    .news-media { border-right: none; border-bottom: 1px solid rgba(0, 171, 240, 0.18); }
    .news-media img { max-height: 280px; }
}
.news-card-title { font-size: 16px; font-weight: 600; color: #ffffff; margin-bottom: 5px; }
.news-card-meta  { font-size: 12px; color: #8aa5b8; margin-bottom: 10px; }
.news-card-text  { font-size: 13.5px; color: #cfe0ec; line-height: 1.7; }
.news-badge {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    margin-right: 8px;
    vertical-align: middle;
}
.nb-general { background: rgba(0, 171, 240, 0.16); color: #4fc3f7; }
.nb-crime   { background: rgba(255, 77, 77, 0.18); color: #ff8a80; }
.nb-missing { background: rgba(255, 152, 0, 0.18); color: #ffb74d; }
.nb-notice  { background: rgba(0, 249, 166, 0.16); color: #00f9a6; }
.nb-update  { background: rgba(171, 71, 188, 0.18); color: #ce93d8; }
.read-more  { display:inline-block; margin-top:10px; color:#00abf0; font-size:13px; text-decoration:none; font-weight:500; }
.read-more:hover { color:#00f9a6; text-decoration:underline; }
.no-news    {
    text-align:center;
    color:#a9c0d1;
    padding:50px 20px;
    font-size:14px;
    background:#112e42;
    border:1px solid rgba(0, 171, 240, 0.22);
    border-radius:10px;
}
.news-page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
}
.news-page-header h2 { margin: 0; font-size: 20px; color: #ffffff; }
.btn-manage {
    background: #00abf0;
    color: #081b29;
    padding: 8px 18px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
}
</style>

<div class="news-page-header">
    <h2><i class="fas fa-newspaper" style="color:#00abf0;margin-right:8px;"></i> Daily News &amp; Safety Alerts</h2>
    <?php if ($is_police): ?>
        <a href="../police/manage_news.php" class="btn-manage">+ Post / Manage My News</a>
    <?php elseif ($is_admin): ?>
        <a href="../admin/news/add_news.php" class="btn-manage">+ Post News</a>
    <?php endif; ?>
</div>

<!-- Category filters -->
<div class="news-filters">
    <a href="all_news.php" class="filter-btn <?= !$cat_filter ? 'active' : '' ?>">All</a>
    <?php foreach ($categories as $c): ?>
        <a href="?cat=<?= urlencode($c) ?>"
           class="filter-btn <?= $cat_filter === $c ? 'active' : '' ?>"><?= $c ?></a>
    <?php endforeach; ?>
</div>

<!-- News list -->
<?php if (mysqli_num_rows($result) === 0): ?>
    <div class="no-news">📭 No news available right now. Check back later.</div>
<?php else: ?>
    <?php while ($row = mysqli_fetch_assoc($result)):
        $cat_cls = match($row['category']) {
            'Crime Alert', 'Wanted Person', 'Emergency Notice' => 'crime',
            'Missing Person', 'Traffic Alert'                  => 'missing',
            'Police Announcement', 'Public Safety', 'Notice'   => 'notice',
            'Cyber Crime Awareness', 'Community Awareness', 'Update' => 'update',
            default                                            => 'general'
        };
        $can_manage = $is_admin ||
            ($is_police && $_SESSION['police_id'] == $row['posted_by'] && $row['posted_by_role'] === 'police');
    ?>
    <div class="news-card <?= !empty($row['image']) ? 'has-image' : '' ?>">
        <?php if (!empty($row['image'])): ?>
            <div class="news-media">
                <img src="../uploads/news/<?= htmlspecialchars($row['image']) ?>"
                     alt="<?= htmlspecialchars($row['title']) ?>"
                     title="Click to view full image"
                     onclick="openNewsImg(this.src, this.alt)">
            </div>
        <?php endif; ?>
        <div class="news-card-body">
            <?php if ($can_manage): ?>
                <div style="float:right;">
                    <a href="<?= $is_admin ? '../admin/edit_news.php' : '../police/edit_news.php' ?>?id=<?= $row['id'] ?>"
                       style="padding:4px 10px;border-radius:4px;font-size:12px;background:#ffc107;color:#000;text-decoration:none;">Edit</a>
                    &nbsp;
                    <a href="<?= $is_admin ? '../admin/manage_news.php' : '../police/manage_news.php' ?>?delete=<?= $row['id'] ?>"
                       style="padding:4px 10px;border-radius:4px;font-size:12px;background:#dc3545;color:#fff;text-decoration:none;"
                       onclick="return confirm('Delete this news?')">Delete</a>
                </div>
            <?php endif; ?>
            <div>
                <span class="news-badge nb-<?= $cat_cls ?>"><?= htmlspecialchars($row['category']) ?></span>
                <span class="news-card-title"><?= htmlspecialchars($row['title']) ?></span>
                <div class="news-card-meta">
                    By <?= htmlspecialchars($row['posted_by_name']) ?> (<?= ucfirst($row['posted_by_role']) ?>)
                    &bull; <?= date('d M Y, h:i A', strtotime($row['publish_date'] ?: $row['created_at'])) ?>
                </div>
                <?php $is_long = mb_strlen($row['content']) > 320; ?>
                <div class="news-card-text">
                    <?php if ($is_long): ?>
                        <span class="news-short"><?= nl2br(htmlspecialchars(mb_substr($row['content'], 0, 320))) ?>...</span>
                        <span class="news-full" style="display:none;"><?= nl2br(htmlspecialchars($row['content'])) ?></span>
                    <?php else: ?>
                        <?= nl2br(htmlspecialchars($row['content'])) ?>
                    <?php endif; ?>
                </div>
                <?php if ($is_long): ?>
                    <a href="javascript:void(0)" class="read-more" onclick="toggleNewsText(this)">Read more &rarr;</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
<?php endif; ?>

<!-- Lightbox for full-size image viewing -->
<div id="newsImgModal" onclick="if(event.target===this)this.style.display='none'"
     style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.85);z-index:3500;align-items:center;justify-content:center;padding:24px;">
  <div style="position:relative;max-width:95vw;max-height:92vh;text-align:center;">
    <button type="button" onclick="document.getElementById('newsImgModal').style.display='none'"
            style="position:absolute;top:-14px;right:-14px;width:34px;height:34px;border-radius:50%;border:1px solid #00abf0;background:#081b29;color:#fff;font-size:18px;cursor:pointer;line-height:1;">&times;</button>
    <img id="newsImgPreview" src="" alt="" style="max-width:92vw;max-height:85vh;border-radius:8px;border:1.5px solid #00abf0;object-fit:contain;background:#081b29;">
    <div id="newsImgCaption" style="color:#ededed;font-size:13px;margin-top:8px;"></div>
  </div>
</div>

<script>
function openNewsImg(src, alt) {
  document.getElementById('newsImgPreview').src = src;
  document.getElementById('newsImgCaption').textContent = alt || '';
  document.getElementById('newsImgModal').style.display = 'flex';
}
function toggleNewsText(link) {
  var box = link.previousElementSibling;
  var s = box.querySelector('.news-short');
  var f = box.querySelector('.news-full');
  if (!s || !f) return;
  if (f.style.display === 'none') {
    f.style.display = 'inline';
    s.style.display = 'none';
    link.textContent = 'Show less';
  } else {
    f.style.display = 'none';
    s.style.display = 'inline';
    link.innerHTML = 'Read more &rarr;';
  }
}
</script>

<?php include '../includes/user-footer.php'; ?>