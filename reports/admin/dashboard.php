<?php
require_once '../includes/config.php';
$page_title = 'Dashboard';
$base_url = '../';

if (!isset($_SESSION['adminid'])) {
  header("Location: login.php");
  exit();
}

$total_criminals = (int) mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM tbl_criminal"))[0];
$total_police    = (int) mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM tbl_police"))[0];
$total_category  = (int) mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM tbl_crimecategory"))[0];
$total_stations  = (int) mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM tbl_policestation"))[0];
$total_fir       = (int) mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM tbl_fir"))[0];
$pending_fir     = (int) mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM tbl_fir WHERE FIRStatus='Pending'"))[0];
$solved_fir      = (int) mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM tbl_fir WHERE FIRStatus='Solved'"))[0];
$total_users     = (int) mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM tbl_user"))[0];

// Fetch latest 5 news for widget
$latest_news = mysqli_query($con, "SELECT * FROM news WHERE is_active=1 ORDER BY created_at DESC LIMIT 5");

include '../includes/admin-header.php';
?>

<style>
  .panel-hero-card {
    display: grid;
    grid-template-columns: 1.5fr 1fr;
    gap: 26px;
    align-items: center;
    background: rgba(17, 46, 66, 0.92);
    border: 2px solid #081b29;
    box-shadow: 0 0 14px rgba(255, 255, 255, 0.2);
    border-radius: 16px;
    padding: 26px 28px;
    margin-bottom: 24px;
  }

  .panel-hero-text h2 {
    font-size: 28px;
    font-weight: 700;
    color: #ffffff;
    -webkit-text-stroke: 0.8px black;
    margin-bottom: 8px;
  }

  .panel-hero-text h2 span {
    color: #00abf0;
  }

  .panel-hero-text p {
    font-size: 14px;
    line-height: 1.65;
    color: #d6e4ef;
    margin-bottom: 16px;
  }

  .panel-meta-row {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 18px;
    font-size: 13px;
    color: #b8c9d6;
  }

  .panel-meta-row span {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(8, 27, 41, 0.65);
    border: 1px solid rgba(0, 171, 240, 0.3);
    padding: 5px 12px;
    border-radius: 6px;
  }

  .panel-meta-row i {
    color: #00abf0;
  }

  .panel-hero-actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
  }

  .panel-hero-img {
    border-radius: 12px;
    overflow: hidden;
    border: 2px solid #00abf0;
    box-shadow: 0 0 16px rgba(0, 171, 240, 0.3);
  }

  .panel-hero-img img {
    width: 100%;
    height: 210px;
    object-fit: cover;
    display: block;
  }

  .dash-stat-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 24px;
  }

  .dash-stat-box {
    background: rgba(17, 46, 66, 0.92);
    border: 2px solid #081b29;
    border-radius: 14px;
    box-shadow: 0 0 12px rgba(255, 255, 255, 0.18);
    padding: 22px 18px 16px;
    text-align: center;
    transition: 0.35s ease;
  }

  .dash-stat-box:hover {
    border-color: #00abf0;
    box-shadow: 0 0 22px rgba(0, 171, 240, 0.45);
    transform: translateY(-6px);
  }

  .dash-stat-box i {
    font-size: 36px;
    color: #00abf0;
    margin-bottom: 10px;
  }

  .dash-stat-box.solved i {
    color: #00f9a6;
  }

  .dash-stat-box.pending i {
    color: #ffb74d;
  }

  .dash-stat-box.crim i {
    color: #ff6b6b;
  }

  .dash-stat-box.sheets i {
    color: #ce93d8;
  }

  .dash-stat-box h3 {
    font-size: 28px;
    font-weight: 700;
    color: #ffffff;
    line-height: 1.1;
    margin-bottom: 4px;
  }

  .dash-stat-box p {
    font-size: 13.5px;
    color: #b8c9d6;
    margin-bottom: 12px;
  }

  .dash-stat-box a {
    display: inline-block;
    font-size: 12.5px;
    color: #00abf0;
    font-weight: 500;
  }

  .dash-stat-box a:hover {
    color: #00f9a6;
    text-decoration: underline;
  }

  .news-list-item {
    padding: 12px 0;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 14px;
    flex-wrap: wrap;
  }

  .news-list-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
  }

  .news-list-item .nw-title {
    font-size: 13.5px;
    font-weight: 600;
    color: #ffffff;
    margin-bottom: 3px;
  }

  .news-list-item .nw-meta {
    font-size: 11.5px;
    color: #9bb5c7;
  }

  .nw-badge {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 10.5px;
    font-weight: 600;
    margin-right: 6px;
    background: rgba(0, 171, 240, 0.18);
    color: #4fc3f7;
  }

  .nw-actions {
    display: flex;
    gap: 8px;
    flex-shrink: 0;
  }

  .empty-box {
    text-align: center;
    padding: 24px 16px;
    color: #b8c9d6;
  }

  .empty-box i {
    font-size: 28px;
    color: #00abf0;
    margin-bottom: 10px;
    display: block;
  }

  @media (max-width: 1050px) {
    .panel-hero-card {
      grid-template-columns: 1fr;
    }

    .dash-stat-grid {
      grid-template-columns: repeat(2, 1fr);
    }
  }

  @media (max-width: 600px) {
    .dash-stat-grid {
      grid-template-columns: 1fr;
    }
  }
</style>

<!-- ===== HERO CARD ===== -->
<div class="panel-hero-card">
  <div class="panel-hero-text">
    <h2>Welcome, <span><?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Administrator'); ?></span></h2>
    <p>
      Admin Command Dashboard for the Crime Record Management System. Oversee police stations, officers, crime categories, FIR assignments, criminal records, and public news alerts.
    </p>
    <div class="panel-meta-row">
      <span><i class="fas fa-users"></i> <?php echo $total_users; ?> Registered Citizens</span>
      <span><i class="fas fa-clock"></i> <?php echo $pending_fir; ?> Pending FIRs</span>
      <span><i class="fas fa-check-circle"></i> <?php echo $solved_fir; ?> Solved FIRs</span>
    </div>
    <div class="panel-hero-actions">
      <a href="view-fir.php" class="btn btn-primary"><i class="fas fa-file-alt"></i> Manage FIRs</a>
      <a href="view-users.php" class="btn btn-secondary"><i class="fas fa-users"></i> Registered Users</a>
      <a href="manage-police.php" class="btn btn-secondary"><i class="fas fa-user-shield"></i> Manage Police</a>
      <a href="add_news.php" class="btn btn-secondary"><i class="fas fa-plus"></i> Post News</a>
    </div>
  </div>

  <div class="panel-hero-img">
    <img src="../images/admin-bg.jpg" alt="Admin Command Center">
  </div>
</div>

<!-- ===== STAT CARDS ===== -->
<div class="dash-stat-grid">
  <div class="dash-stat-box crim">
    <i class="fas fa-users"></i>
    <h3><?php echo $total_criminals; ?></h3>
    <p>Total Criminals</p>
    <a href="view-criminals.php">View All &rarr;</a>
  </div>

  <div class="dash-stat-box">
    <i class="fas fa-user-shield"></i>
    <h3><?php echo $total_police; ?></h3>
    <p>Total Police Officers</p>
    <a href="manage-police.php">Manage &rarr;</a>
  </div>

  <div class="dash-stat-box solved">
    <i class="fas fa-tags"></i>
    <h3><?php echo $total_category; ?></h3>
    <p>Crime Categories</p>
    <a href="manage-crime-categories.php">View All &rarr;</a>
  </div>

  <div class="dash-stat-box sheets">
    <i class="fas fa-building"></i>
    <h3><?php echo $total_stations; ?></h3>
    <p>Police Stations</p>
    <a href="manage-police-stations.php">View All &rarr;</a>
  </div>

  <div class="dash-stat-box">
    <i class="fas fa-file-alt"></i>
    <h3><?php echo $total_fir; ?></h3>
    <p>Total FIRs</p>
    <a href="view-fir.php">View All &rarr;</a>
  </div>

  <div class="dash-stat-box pending">
    <i class="fas fa-clock"></i>
    <h3><?php echo $pending_fir; ?></h3>
    <p>Pending FIRs</p>
    <a href="view-fir.php">Assign / Review &rarr;</a>
  </div>

  <div class="dash-stat-box solved">
    <i class="fas fa-check-circle"></i>
    <h3><?php echo $solved_fir; ?></h3>
    <p>Solved Cases</p>
    <a href="report-fir.php">View Reports &rarr;</a>
  </div>

  <div class="dash-stat-box sheets">
    <i class="fas fa-user-check"></i>
    <h3><?php echo $total_users; ?></h3>
    <p>Registered Citizens</p>
    <a href="view-users.php">View Users &rarr;</a>
  </div>
</div>

<!-- ===== DAILY CRIME NEWS WIDGET ===== -->
<div class="card" style="margin-bottom:0;">
  <div class="card-title-bar">
    <span><i class="fas fa-newspaper" style="color:#00abf0;margin-right:8px;"></i> Daily Crime News</span>
    <div style="display:flex;gap:14px;align-items:center;">
      <a href="add_news.php" style="font-size:13px;color:#00f9a6;">+ Post News</a>
      <a href="manage_news.php" style="font-size:13px;color:#00abf0;">Manage All &rarr;</a>
    </div>
  </div>
  <div class="card-body">
    <?php if (mysqli_num_rows($latest_news) === 0): ?>
      <div class="empty-box">
        <i class="fas fa-bullhorn"></i>
        <p>No news posted yet.</p>
        <a href="add_news.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Post Your First News</a>
      </div>
    <?php else: ?>
      <?php while ($nrow = mysqli_fetch_assoc($latest_news)): ?>
        <div class="news-list-item">
          <?php if (!empty($nrow['image'])): ?>
            <img src="../uploads/news/<?php echo htmlspecialchars($nrow['image']); ?>" alt="<?php echo htmlspecialchars($nrow['title']); ?>"
                 style="width:76px;height:52px;object-fit:contain;background:#081b29;border:1px solid rgba(0,171,240,0.35);border-radius:6px;padding:3px;flex-shrink:0;">
          <?php endif; ?>
          <div style="flex:1;min-width:0;">
            <div class="nw-title">
              <span class="nw-badge"><?php echo htmlspecialchars($nrow['category']); ?></span>
              <?php echo htmlspecialchars($nrow['title']); ?>
            </div>
            <div class="nw-meta">
              By <?php echo htmlspecialchars($nrow['posted_by_name']); ?>
              &bull; <?php echo date('d M Y', strtotime($nrow['publish_date'] ?: $nrow['created_at'])); ?>
              &bull; <?php echo $nrow['is_active'] ? '<span style="color:#00f9a6;">Published</span>' : '<span style="color:#ffb74d;">Draft</span>'; ?>
            </div>
          </div>
          <div class="nw-actions">
            <a href="edit_news.php?id=<?php echo (int)$nrow['id']; ?>" class="btn btn-edit btn-sm"><i class="fas fa-edit"></i> Edit</a>
            <a href="manage_news.php?delete=<?php echo (int)$nrow['id']; ?>" class="btn btn-delete btn-sm"
              onclick="return confirm('Delete this news?')"><i class="fas fa-trash"></i> Delete</a>
          </div>
        </div>
      <?php endwhile; ?>
    <?php endif; ?>
  </div>
</div>

<?php include '../includes/admin-footer.php'; ?>