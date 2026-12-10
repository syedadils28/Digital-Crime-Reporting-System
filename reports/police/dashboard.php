<?php
require_once '../includes/config.php';
$page_title = 'Dashboard';
$base_url   = '../';

if (!isset($_SESSION['policeid'])) {
  header("Location: login.php");
  exit();
}

$pid        = (int)$_SESSION['policeid'];
$station_id = (int)$_SESSION['police_station'];

$st_info     = mysqli_fetch_assoc(mysqli_query($con, "SELECT PoliceStationName, PoliceStationCode, District, CityTaluk, InspectorName, ContactNumber FROM tbl_policestation WHERE id=$station_id"));
$total_fir   = (int) mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM tbl_fir WHERE PoliceStationID=$station_id"))[0];
$pending_fir = (int) mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM tbl_fir WHERE PoliceStationID=$station_id AND FIRStatus='Pending'"))[0];
$inprog_fir  = (int) mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM tbl_fir WHERE PoliceStationID=$station_id AND FIRStatus='Inprogress'"))[0];
$solved_fir  = (int) mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM tbl_fir WHERE PoliceStationID=$station_id AND FIRStatus='Solved'"))[0];
$my_fir      = (int) mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM tbl_fir WHERE PoliceID=$pid"))[0];
$total_crim  = (int) mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM tbl_criminal WHERE PoliceStationID=$station_id"))[0];
$my_news     = (int) mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM news WHERE posted_by=$pid AND posted_by_role='police'"))[0];
$latest_news = mysqli_query($con, "SELECT * FROM news WHERE is_active=1 ORDER BY created_at DESC LIMIT 5");

include '../includes/police-header.php';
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

  .dash-stat-box.pending i {
    color: #ffb74d;
  }

  .dash-stat-box.solved i {
    color: #00f9a6;
  }

  .dash-stat-box.crim i {
    color: #ff6b6b;
  }

  .dash-stat-box.mine i {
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
    align-items: flex-start;
    gap: 14px;
  }

  .nw-thumb {
    width: 84px;
    height: 58px;
    object-fit: contain;
    background: #081b29;
    border: 1px solid rgba(0, 171, 240, 0.35);
    border-radius: 6px;
    padding: 3px;
    flex-shrink: 0;
    display: block;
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
    <h2>Welcome, <span><?php echo htmlspecialchars($_SESSION['police_name'] ?? 'Officer'); ?></span></h2>
    <p>
      Police Officer Dashboard for the Crime Record Management System. Review station FIRs, update investigation remarks, file charge sheets, and maintain criminal records.
    </p>
    <div class="panel-meta-row">
      <span><i class="fas fa-building"></i> <?php echo htmlspecialchars($st_info['PoliceStationName'] ?? 'Police Station'); ?></span>
      <?php if (!empty($st_info['PoliceStationCode'])): ?>
        <span><i class="fas fa-hashtag"></i> Code: <?php echo htmlspecialchars($st_info['PoliceStationCode']); ?></span>
      <?php endif; ?>
      <?php if (!empty($st_info['CityTaluk']) || !empty($st_info['District'])): ?>
        <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars(trim(($st_info['CityTaluk'] ?? '') . ', ' . ($st_info['District'] ?? ''), ', ')); ?></span>
      <?php endif; ?>
      <?php if (!empty($st_info['InspectorName'])): ?>
        <span><i class="fas fa-user-shield"></i> <?php echo htmlspecialchars($st_info['InspectorName']); ?></span>
      <?php endif; ?>
    </div>
    <div class="panel-hero-actions">
      <a href="view-fir.php" class="btn btn-primary"><i class="fas fa-file-alt"></i> Review Station FIRs</a>
      <a href="police-station.php" class="btn btn-secondary"><i class="fas fa-building"></i> Station Details</a>
      <a href="add-charge-sheet.php" class="btn btn-secondary"><i class="fas fa-folder-plus"></i> Add Charge Sheet</a>
      <a href="manage_news.php" class="btn btn-secondary"><i class="fas fa-newspaper"></i> Manage News</a>
    </div>
  </div>

  <div class="panel-hero-img">
    <img src="../images/police-bg.jpg" alt="Police Portal">
  </div>
</div>

<!-- ===== STAT CARDS ===== -->
<div class="dash-stat-grid">
  <div class="dash-stat-box">
    <i class="fas fa-file-alt"></i>
    <h3><?php echo $total_fir; ?></h3>
    <p>Total FIRs at Station</p>
    <a href="view-fir.php">View All &rarr;</a>
  </div>

  <div class="dash-stat-box pending">
    <i class="fas fa-clock"></i>
    <h3><?php echo $pending_fir; ?></h3>
    <p>Pending FIRs</p>
    <a href="view-fir.php?status=Pending"><?php echo $inprog_fir; ?> in progress &rarr;</a>
  </div>

  <div class="dash-stat-box solved">
    <i class="fas fa-check-circle"></i>
    <h3><?php echo $solved_fir; ?></h3>
    <p>Solved FIRs</p>
    <a href="view-fir.php?status=Solved">View Solved &rarr;</a>
  </div>

  <div class="dash-stat-box mine">
    <i class="fas fa-user-tie"></i>
    <h3><?php echo $my_fir; ?></h3>
    <p>My Assigned FIRs</p>
    <a href="view-fir.php?mine=1">View Assigned &rarr;</a>
  </div>

  <div class="dash-stat-box crim">
    <i class="fas fa-users"></i>
    <h3><?php echo $total_crim; ?></h3>
    <p>Criminals at Station</p>
    <a href="view-criminals.php">View Records &rarr;</a>
  </div>

  <div class="dash-stat-box">
    <i class="fas fa-spinner"></i>
    <h3><?php echo $inprog_fir; ?></h3>
    <p>In-Progress FIRs</p>
    <a href="view-fir.php?status=Inprogress">Update Status &rarr;</a>
  </div>

  <div class="dash-stat-box">
    <i class="fas fa-newspaper"></i>
    <h3><?php echo $my_news; ?></h3>
    <p>My News Posts</p>
    <a href="manage_news.php">Manage News &rarr;</a>
  </div>

  <div class="dash-stat-box solved">
    <i class="fas fa-user-plus"></i>
    <h3>+</h3>
    <p>Add Criminal Record</p>
    <a href="add-criminal.php">Open Form &rarr;</a>
  </div>
</div>

<!-- ===== DAILY CRIME NEWS ===== -->
<div class="card" style="margin-bottom:0;">
  <div class="card-title-bar">
    <span><i class="fas fa-newspaper" style="color:#00abf0;margin-right:8px;"></i> Daily Crime News</span>
    <a href="manage_news.php" style="font-size:13px;color:#00abf0;">Manage My News &rarr;</a>
  </div>
  <div class="card-body">
    <?php if (mysqli_num_rows($latest_news) === 0): ?>
      <div class="empty-box">
        <i class="fas fa-bullhorn"></i>
        <p>No active crime news or advisories posted yet.</p>
        <a href="manage_news.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Post News</a>
      </div>
    <?php else: ?>
      <?php while ($nrow = mysqli_fetch_assoc($latest_news)): ?>
        <div class="news-list-item">
          <?php if (!empty($nrow['image'])): ?>
            <img src="../uploads/news/<?php echo htmlspecialchars($nrow['image']); ?>" alt="<?php echo htmlspecialchars($nrow['title']); ?>" class="nw-thumb">
          <?php endif; ?>
          <div style="flex:1;min-width:0;">
            <div class="nw-title">
              <span class="nw-badge"><?php echo htmlspecialchars($nrow['category']); ?></span>
              <?php echo htmlspecialchars($nrow['title']); ?>
            </div>
            <?php if (!empty($nrow['content'])): ?>
              <p style="font-size:13px;color:#cfe0ec;margin:4px 0 6px;line-height:1.55;">
                <?php echo htmlspecialchars(mb_substr(strip_tags($nrow['content']), 0, 160)); ?><?php echo strlen($nrow['content']) > 160 ? '...' : ''; ?>
              </p>
            <?php endif; ?>
            <div class="nw-meta">
              By <?php echo htmlspecialchars($nrow['posted_by_name']); ?> &bull; <?php echo date('d M Y', strtotime($nrow['publish_date'] ?: $nrow['created_at'])); ?>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php endif; ?>
  </div>
</div>

<?php include '../includes/police-footer.php'; ?>