<?php require_once 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CrimeReport | Portal Access</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <style>
    :root {
      --bg-color: #081b29;
      --second-bg-color: #112e42;
      --card-bg: rgba(17, 46, 66, 0.72);
      --text-color: #ededed;
      --muted-text: #a9c0d1;
      --main-color: #00abf0;
      --accent-green: #00f9a6;
      --border-subtle: rgba(0, 171, 240, 0.22);
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      font-family: 'Poppins', sans-serif;
      background:
        linear-gradient(rgba(8, 27, 41, 0.72), rgba(8, 27, 41, 0.86)),
        url("../source/img/pexels-mediocrememories-2157191.jpg") no-repeat center center/cover fixed;
      color: var(--text-color);
    }

    a {
      text-decoration: none;
      color: inherit;
    }

    /* Top Navigation (matches main site header) */
    .topbar {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      z-index: 1000;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 12px 4%;
      background: rgba(8, 27, 41, 0.4);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .brand img {
      width: 78px;
      height: 78px;
      margin: 0;
      border-radius: 50%;
      object-fit: cover;
    }

    .brand-name {
      color: #dc0606;
      font-size: 50px;
      font-weight: 600;
      text-transform: uppercase;
      line-height: 1;
    }

    .brand-name span {
      color: #7fffd4;
      transition: all 0.3s ease;
    }

    .navbar-home {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 20px;
      color: var(--text-color);
      font-weight: 500;
      transition: 0.3s;
    }

    .navbar-home:hover {
      color: var(--main-color);
    }

    /* Main Section */
    .portal-main {
      min-height: 100vh;
      width: 100%;
      max-width: 1180px;
      margin: 0 auto;
      padding: 130px 24px 60px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .portal-header {
      text-align: center;
      margin: 0 auto 48px;
    }

    .portal-header h1 {
      font-size: clamp(32px, 4.5vw, 48px);
      font-weight: 700;
      line-height: 1.2;
      color: #ffffff;
      -webkit-text-stroke: 1.5px black;
      margin-bottom: 10px;
    }

    .portal-header h1 span {
      color: var(--main-color);
    }

    .portal-header p {
      font-size: 16px;
      color: #d6e4ef;
      text-shadow: 0 1px 4px rgba(0, 0, 0, 0.7);
    }

    /* Cards Grid (matches main site .services-box style) */
    .portal-grid {
      display: flex;
      justify-content: center;
      align-items: stretch;
      flex-wrap: wrap;
      gap: 24px;
    }

    .portal-card {
      flex: 1 1 300px;
      max-width: 360px;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      background: rgba(17, 46, 66, 0.88);
      padding: 36px 26px 34px;
      border-radius: 20px;
      border: 2px solid var(--bg-color);
      box-shadow: 0 0 13px rgba(255, 255, 255, 0.45);
      transition: 0.4s ease;
    }

    .portal-card:hover {
      border-color: var(--main-color);
      box-shadow: 0 0 25px rgba(0, 171, 240, 0.6);
      transform: translateY(-10px);
    }

    .portal-card .card-icon {
      font-size: 58px;
      color: var(--main-color);
      margin-bottom: 14px;
      line-height: 1;
    }

    .portal-card h2 {
      font-size: 25px;
      font-weight: 700;
      color: #ffffff;
      margin-bottom: 12px;
    }

    .portal-card p {
      font-size: 15px;
      line-height: 1.65;
      color: #d6e4ef;
      margin-bottom: 26px;
      flex: 1;
    }

    .card-actions {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 12px;
      width: 100%;
    }

    .btn-portal {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      padding: 10px 30px;
      background: var(--main-color);
      border-radius: 50px;
      border: 1px solid black;
      box-shadow: 0 0 10px var(--main-color);
      font-size: 16px;
      color: var(--second-bg-color);
      letter-spacing: 0.5px;
      font-weight: 600;
      transition: 0.4s ease;
    }

    .btn-portal:hover {
      box-shadow: none;
      color: #ffffff;
    }

    .register-link {
      font-size: 14px;
      color: var(--accent-green);
      font-weight: 500;
      transition: 0.25s ease;
    }

    .register-link:hover {
      color: var(--main-color);
      text-decoration: underline;
    }

    /* Footer */
    .footer {
      background: var(--bg-color);
      border-top: 1px solid rgba(0, 171, 240, 0.22);
      padding: 50px 9% 24px;
      color: var(--text-color);
    }

    .footer-container {
      max-width: 1300px;
      margin: 0 auto;
    }

    .footer-grid {
      display: grid;
      grid-template-columns: 1.6fr 1fr 1fr 1fr;
      gap: 40px;
      padding-bottom: 35px;
    }

    .footer-logo {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 14px;
    }

    .footer-logo img {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      object-fit: cover;
      border: 1.5px solid rgba(0, 171, 240, 0.45);
    }

    .footer-logo > span {
      font-size: 24px;
      font-weight: 700;
      color: #dc0606;
      letter-spacing: 0.4px;
      line-height: 1;
    }

    .footer-logo > span span {
      color: #7fffd4;
    }

    .footer-desc {
      font-size: 14.5px;
      line-height: 1.7;
      color: #b8c9d6;
      max-width: 340px;
      margin-bottom: 18px;
    }

    .footer-badges {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
    }

    .footer-badges span {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 5.5px 12px;
      font-size: 12.5px;
      font-weight: 500;
      color: var(--main-color);
      background: rgba(0, 171, 240, 0.1);
      border: 1px solid rgba(0, 171, 240, 0.3);
      border-radius: 999px;
    }

    .footer-badges span i {
      font-size: 15px;
      color: var(--accent-green);
    }

    .footer-col h4 {
      position: relative;
      font-size: 18px;
      font-weight: 600;
      color: #ffffff;
      margin-bottom: 18px;
      padding-bottom: 8px;
    }

    .footer-col h4::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: 0;
      width: 36px;
      height: 2px;
      background: linear-gradient(90deg, var(--main-color), var(--accent-green));
      border-radius: 2px;
    }

    .footer-links {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .footer-links a {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 14.5px;
      color: #b8c9d6;
      transition: color 0.25s ease, transform 0.25s ease;
    }

    .footer-links a i {
      font-size: 16px;
      color: var(--main-color);
      transition: transform 0.25s ease;
    }

    .footer-links a:hover {
      color: var(--main-color);
      transform: translateX(4px);
    }

    .footer-links a:hover i {
      color: var(--accent-green);
    }

    .footer-bottom {
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      padding-top: 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
      font-size: 14px;
      color: #9bb1c2;
    }

    .footer-bottom .footer-span {
      color: var(--accent-green);
      font-weight: 600;
    }

    .footer-tagline {
      color: #7f97aa;
      font-size: 13.5px;
    }

    @media (max-width: 960px) {
      .portal-grid {
        flex-direction: column;
        align-items: center;
      }

      .portal-card {
        width: 100%;
        max-width: 420px;
      }

      .footer-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
      }

      .footer-bottom {
        flex-direction: column;
        text-align: center;
      }
    }

    @media (max-width: 600px) {
      .topbar {
        padding: 10px 4%;
      }

      .brand img {
        width: 52px;
        height: 52px;
      }

      .brand-name {
        font-size: 26px;
      }

      .navbar-home {
        font-size: 17px;
      }

      .footer {
        padding: 35px 5% 20px;
      }

      .footer-grid {
        grid-template-columns: 1fr;
        gap: 25px;
      }
    }
  </style>
</head>

<body>

  <!-- Top Navigation -->
  <header class="topbar">
    <a href="../index.php" class="brand">
      <img src="../source/img/logo.jfif" alt="CrimeReport Logo" onerror="this.style.display='none'">
      <div class="brand-name">CRIME<span>REPORT</span></div>
    </a>

    <nav>
      <a href="../index.php" class="navbar-home"><i class='bx bx-home'></i> Home</a>
    </nav>
  </header>

  <!-- Main Portal Selector -->
  <main class="portal-main">
    <div class="portal-header">
      <h1>Login <span>Portals</span></h1>
      <p>Select your role below to sign in to the Crime Record Management System.</p>
    </div>

    <div class="portal-grid">
      <!-- Citizen / User Portal -->
      <article class="portal-card">
        <i class='bx bx-user card-icon'></i>
        <h2>Citizen Portal</h2>
        <p>File online FIR complaints, check case progress, and view daily safety updates.</p>
        <div class="card-actions">
          <a href="user/signin.php" class="btn-portal">Citizen Login</a>
          <a href="user/signup.php" class="register-link">New User? Register Here</a>
        </div>
      </article>

      <!-- Police Portal -->
      <article class="portal-card">
        <i class='bx bx-shield-quarter card-icon'></i>
        <h2>Police Portal</h2>
        <p>Manage assigned FIRs, add investigation remarks, and submit charge sheets.</p>
        <div class="card-actions">
          <a href="police/login.php" class="btn-portal">Police Login</a>
        </div>
      </article>

      <!-- Admin Portal -->
      <article class="portal-card">
        <i class='bx bx-lock-alt card-icon'></i>
        <h2>Admin Portal</h2>
        <p>Manage police stations, officers, crime categories, and daily news alerts.</p>
        <div class="card-actions">
          <a href="admin/login.php" class="btn-portal">Admin Login</a>
        </div>
      </article>
    </div>
  </main>

  <!-- Footer -->
  <footer class="footer">
    <div class="footer-container">
      <div class="footer-grid">
        <!-- Brand Column -->
        <div class="footer-col footer-brand">
          <a href="../index.php" class="footer-logo">
            <img src="../source/img/logo.jfif" alt="CrimeReport Logo" onerror="this.style.display='none'">
            <span>CRIME<span>REPORT</span></span>
          </a>
          <p class="footer-desc">
            A secure digital platform empowering citizens to report incidents, track FIR progress, and collaborate with
            law enforcement for safer communities.
          </p>
          <div class="footer-badges">
            <span><i class='bx bx-shield-quarter'></i> Secure Portal</span>
            <span><i class='bx bx-time-five'></i> 24/7 Access</span>
          </div>
        </div>

        <!-- Quick Links Column -->
        <div class="footer-col">
          <h4>Quick Links</h4>
          <ul class="footer-links">
            <li><a href="../index.php#home"><i class='bx bx-chevron-right'></i> Home</a></li>
            <li><a href="../index.php#about"><i class='bx bx-chevron-right'></i> About Us</a></li>
            <li><a href="../index.php#services"><i class='bx bx-chevron-right'></i> Services</a></li>
            <li><a href="../index.php#portfolio"><i class='bx bx-chevron-right'></i> Crime Gallery</a></li>
            <li><a href="../index.php#contact"><i class='bx bx-chevron-right'></i> Contact Us</a></li>
          </ul>
        </div>

        <!-- Portals Column -->
        <div class="footer-col">
          <h4>Portals &amp; Access</h4>
          <ul class="footer-links">
            <li><a href="index.php"><i class='bx bx-chevron-right'></i> Portal Overview</a></li>
            <li><a href="user/signin.php"><i class='bx bx-chevron-right'></i> Citizen Sign In</a></li>
            <li><a href="user/signup.php"><i class='bx bx-chevron-right'></i> Citizen Register</a></li>
            <li><a href="police/login.php"><i class='bx bx-chevron-right'></i> Police Portal</a></li>
            <li><a href="admin/login.php"><i class='bx bx-chevron-right'></i> Admin Portal</a></li>
          </ul>
        </div>

        <!-- Resources Column -->
        <div class="footer-col">
          <h4>Resources</h4>
          <ul class="footer-links">
            <li><a href="../source/pdf/efir.pdf" download><i class='bx bx-download'></i> E-Crime Guide (PDF)</a></li>
            <li><a href="user/signin.php"><i class='bx bx-file'></i> File Online FIR</a></li>
            <li><a href="../index.php#contact"><i class='bx bx-envelope'></i> Send a Message</a></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <p>Copyright &copy; <?php echo date('Y'); ?> <span class="footer-span">CrimeReport</span>. All Rights Reserved.</p>
        <p class="footer-tagline">Digitalization of Crime Report System</p>
      </div>
    </div>
  </footer>

</body>

</html>
