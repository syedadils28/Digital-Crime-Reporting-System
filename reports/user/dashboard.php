<?php
require_once '../includes/config.php';
if (!isset($_SESSION['userid'])) {
  header("Location: signin.php");
  exit();
}

$page_title = 'Dashboard';
$base_url = '../';
$uid = (int) $_SESSION['userid'];

// Fetch logged-in user details
$user_info = mysqli_fetch_assoc(mysqli_query($con, "SELECT FullName, Email FROM tbl_user WHERE id=$uid"));

// Citizen FIR & Charge Sheet counts
$total_fir      = (int) mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM tbl_fir WHERE UserID=$uid"))[0];
$pending_fir    = (int) mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM tbl_fir WHERE UserID=$uid AND FIRStatus='Pending'"))[0];
$inprogress_fir = (int) mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM tbl_fir WHERE UserID=$uid AND FIRStatus='Inprogress'"))[0];
$solved_fir     = (int) mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM tbl_fir WHERE UserID=$uid AND FIRStatus='Solved'"))[0];
$total_cs       = (int) mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM tbl_chargesheet WHERE UserID=$uid AND SubmissionStatus != 'Draft'"))[0];

// Available stations & crime categories for quick citizen reference
$stations_list   = mysqli_query($con, "SELECT PoliceStationName, PoliceStationCode, District, CityTaluk FROM tbl_policestation WHERE Status=1 ORDER BY id ASC LIMIT 6");
$categories_list = mysqli_query($con, "SELECT CrimeCategory FROM tbl_crimecategory WHERE Status=1 ORDER BY id ASC LIMIT 10");

// Latest 5 active daily news items
$latest_news = mysqli_query($con, "SELECT * FROM news WHERE is_active=1 ORDER BY created_at DESC LIMIT 5");

include '../includes/user-header.php';
?>

<style>
  /* Hero Banner Card with Project Image */
  .citizen-hero-card {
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

  .citizen-hero-text h2 {
    font-size: 28px;
    font-weight: 700;
    color: #ffffff;
    -webkit-text-stroke: 0.8px black;
    margin-bottom: 8px;
  }

  .citizen-hero-text h2 span {
    color: #00abf0;
  }

  .citizen-hero-text p {
    font-size: 14px;
    line-height: 1.65;
    color: #d6e4ef;
    margin-bottom: 16px;
  }

  .citizen-meta-row {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
    margin-bottom: 20px;
    font-size: 13px;
    color: #b8c9d6;
  }

  .citizen-meta-row span {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(8, 27, 41, 0.65);
    border: 1px solid rgba(0, 171, 240, 0.3);
    padding: 5px 12px;
    border-radius: 6px;
  }

  .citizen-meta-row i {
    color: #00abf0;
  }

  .citizen-hero-actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
  }

  .citizen-hero-img {
    border-radius: 12px;
    overflow: hidden;
    border: 2px solid #00abf0;
    box-shadow: 0 0 16px rgba(0, 171, 240, 0.3);
  }

  .citizen-hero-img img {
    width: 100%;
    height: 215px;
    object-fit: cover;
    display: block;
  }

  /* 4 Stat Cards (Matches .services-box style) */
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
    font-size: 38px;
    color: #00abf0;
    margin-bottom: 10px;
  }

  .dash-stat-box.solved i {
    color: #00f9a6;
  }

  .dash-stat-box.pending i {
    color: #ffb74d;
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

  /* 2-Column Lower Info Grid */
  .info-grid-2 {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
  }

  .info-list {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 10px;
  }

  .info-list li {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 9px 12px;
    border-radius: 6px;
    background: rgba(8, 27, 41, 0.55);
    border: 1px solid rgba(0, 171, 240, 0.2);
    font-size: 13px;
    color: #e2edf5;
  }

  .info-list li .code-tag {
    font-size: 11px;
    font-weight: 600;
    color: #00f9a6;
    background: rgba(0, 249, 166, 0.12);
    padding: 2px 8px;
    border-radius: 4px;
  }

  .cat-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 14px;
  }

  .cat-tag {
    font-size: 12px;
    padding: 4px 10px;
    border-radius: 4px;
    background: rgba(0, 171, 240, 0.14);
    border: 1px solid rgba(0, 171, 240, 0.35);
    color: #9be0ff;
  }

  .helpline-num {
    font-size: 14px;
    font-weight: 700;
    color: #00f9a6;
  }

  .news-list-item {
    padding: 12px 0;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    display: flex;
    align-items: flex-start;
    gap: 14px;
  }

  .nw-thumb {
    width: 88px;
    height: 60px;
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
    padding: 28px 16px;
    color: #b8c9d6;
  }

  .empty-box i {
    font-size: 30px;
    color: #00abf0;
    margin-bottom: 10px;
    display: block;
  }

  .empty-box p {
    font-size: 13.5px;
    margin-bottom: 14px;
  }

  @media (max-width: 1050px) {
    .citizen-hero-card {
      grid-template-columns: 1fr;
    }

    .dash-stat-grid {
      grid-template-columns: repeat(2, 1fr);
    }

    .info-grid-2 {
      grid-template-columns: 1fr;
    }
  }

  @media (max-width: 600px) {
    .dash-stat-grid {
      grid-template-columns: 1fr;
    }

    .citizen-hero-card {
      padding: 20px 18px;
    }

    .citizen-hero-text h2 {
      font-size: 22px;
    }
  }
</style>

<!-- ===== HERO CARD WITH PROJECT IMAGE ===== -->
<div class="citizen-hero-card">
  <div class="citizen-hero-text">
    <h2>Welcome, <span><?php echo htmlspecialchars($user_info['FullName'] ?? ($_SESSION['user_name'] ?? 'Citizen')); ?></span></h2>
    <p>
      Welcome to the CrimeReport Citizen Portal. Here you can file a First Information Report (FIR), check officer remarks, download charge sheet updates, and view verified local safety news.
    </p>
    <div class="citizen-meta-row">
      <span><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($user_info['Email'] ?? ''); ?></span>
    </div>
    <div class="citizen-hero-actions">
      <a href="fir-form.php" class="btn btn-primary"><i class="fas fa-plus-circle"></i> File New FIR</a>
      <a href="fir-history.php" class="btn btn-secondary"><i class="fas fa-history"></i> View FIR History</a>
      <a href="profile.php" class="btn btn-secondary"><i class="fas fa-user-edit"></i> Edit Profile</a>
    </div>
  </div>

  <div class="citizen-hero-img">
    <img src="../../source/img/src2.jpg" alt="First Investigation Report Portal">
  </div>
</div>

<!-- ===== 4 CLASSIC STAT BOXES ===== -->
<div class="dash-stat-grid">
  <div class="dash-stat-box">
    <i class="fas fa-file-alt"></i>
    <h3><?php echo $total_fir; ?></h3>
    <p>Total FIRs Filed</p>
    <a href="fir-history.php">View All &rarr;</a>
  </div>

  <div class="dash-stat-box pending">
    <i class="fas fa-clock"></i>
    <h3><?php echo $pending_fir + $inprogress_fir; ?></h3>
    <p>Pending / In Progress</p>
    <a href="fir-history.php"><?php echo $pending_fir; ?> pending &bull; <?php echo $inprogress_fir; ?> active</a>
  </div>

  <div class="dash-stat-box solved">
    <i class="fas fa-check-circle"></i>
    <h3><?php echo $solved_fir; ?></h3>
    <p>Solved Cases</p>
    <a href="fir-history.php">Check Details &rarr;</a>
  </div>

  <div class="dash-stat-box sheets">
    <i class="fas fa-file-invoice"></i>
    <h3><?php echo $total_cs; ?></h3>
    <p>Charge Sheets</p>
    <a href="charge-sheet.php">View Sheets &rarr;</a>
  </div>
</div>

<!-- ===== DAILY CRIME NEWS ===== -->
<div class="card">
  <div class="card-title-bar">
    <span><i class="fas fa-newspaper" style="color:#00abf0;margin-right:8px;"></i> Daily Crime News</span>
    <a href="all_news.php" style="font-size:13px;color:#00abf0;">View All News &rarr;</a>
  </div>
  <div class="card-body">
    <?php if (mysqli_num_rows($latest_news) === 0): ?>
      <div class="empty-box">
        <i class="fas fa-bullhorn"></i>
        <p>No daily crime news or safety alerts posted yet.</p>
        <a href="all_news.php" class="btn btn-primary btn-sm"><i class="fas fa-newspaper"></i> Open News Archive</a>
      </div>
    <?php else: ?>
      <?php while ($nrow = mysqli_fetch_assoc($latest_news)): ?>
        <div class="news-list-item">
          <?php if (!empty($nrow['image'])): ?>
            <a href="all_news.php" title="View in Daily News">
              <img src="../uploads/news/<?php echo htmlspecialchars($nrow['image']); ?>" alt="<?php echo htmlspecialchars($nrow['title']); ?>" class="nw-thumb">
            </a>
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

<!-- ===== 2 PROJECT DETAIL CARDS ===== -->
<div class="info-grid-2">
  <!-- Police Stations & Categories -->
  <div class="card" style="margin-bottom:0;">
    <div class="card-title-bar">
      <span><i class="fas fa-building" style="color:#00abf0;margin-right:8px;"></i> Stations &amp; Categories</span>
      <a href="fir-form.php" style="font-size:12px;color:#00abf0;">File FIR &rarr;</a>
    </div>
    <div class="card-body">
      <ul class="info-list">
        <?php if (mysqli_num_rows($stations_list) === 0): ?>
          <li><span>No police stations added yet.</span></li>
        <?php else: ?>
          <?php while ($st = mysqli_fetch_assoc($stations_list)): ?>
            <li>
              <span>
                <?php echo htmlspecialchars($st['PoliceStationName']); ?>
                <?php if (!empty($st['CityTaluk']) || !empty($st['District'])): ?>
                  <small style="color:#8aa5b8;display:block;font-size:11px;"><?php echo htmlspecialchars(trim(($st['CityTaluk'] ?? '') . ', ' . ($st['District'] ?? ''), ', ')); ?></small>
                <?php endif; ?>
              </span>
              <span class="code-tag"><?php echo htmlspecialchars($st['PoliceStationCode']); ?></span>
            </li>
          <?php endwhile; ?>
        <?php endif; ?>
      </ul>

      <?php if (mysqli_num_rows($categories_list) > 0): ?>
        <div class="cat-tags">
          <?php while ($cat = mysqli_fetch_assoc($categories_list)): ?>
            <span class="cat-tag"><?php echo htmlspecialchars($cat['CrimeCategory']); ?></span>
          <?php endwhile; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Emergency Helplines & Quick Shortcuts -->
  <div class="card" style="margin-bottom:0;">
    <div class="card-title-bar">
      <span><i class="fas fa-phone-alt" style="color:#00abf0;margin-right:8px;"></i> Emergency Helplines</span>
      <a href="search.php" style="font-size:12px;color:#00abf0;">Search Records &rarr;</a>
    </div>
    <div class="card-body">
      <ul class="info-list">
        <li>
          <span><i class="fas fa-shield-alt" style="color:#00abf0;margin-right:6px;"></i> National Emergency</span>
          <span class="helpline-num">112</span>
        </li>
        <li>
          <span><i class="fas fa-user-shield" style="color:#00abf0;margin-right:6px;"></i> Police Control Room</span>
          <span class="helpline-num">100</span>
        </li>
        <li>
          <span><i class="fas fa-laptop-code" style="color:#00abf0;margin-right:6px;"></i> Cyber Crime Helpline</span>
          <span class="helpline-num">1930</span>
        </li>
        <li>
          <span><i class="fas fa-hands-helping" style="color:#00abf0;margin-right:6px;"></i> Women Helpline</span>
          <span class="helpline-num">1091</span>
        </li>
      </ul>
      <div style="margin-top:16px;display:flex;gap:10px;flex-wrap:wrap;">
        <a href="search.php" class="btn btn-secondary btn-sm" style="flex:1;justify-content:center;"><i class="fas fa-search"></i> Search Criminal</a>
        <a href="change-password.php" class="btn btn-secondary btn-sm" style="flex:1;justify-content:center;"><i class="fas fa-key"></i> Password</a>
      </div>
    </div>
  </div>
</div>

<?php include '../includes/user-footer.php'; ?>