    </div><!-- end page-body -->
    </div><!-- end workspace-container -->

    <!-- ================================ Footer section (matches main index.php) ================================-->
    <footer class="footer">
      <div class="footer-container">
        <div class="footer-grid">
          <!-- Brand Column -->
          <div class="footer-col footer-brand">
            <a href="<?php echo $base_url ?? '../'; ?>../index.php" class="footer-logo">
              <img src="<?php echo $base_url ?? '../'; ?>../source/img/logo.jfif" alt="CrimeReport Logo" onerror="this.style.display='none'">
              <span>CRIME<span>REPORT</span></span>
            </a>
            <p class="footer-desc">
              A secure digital platform empowering citizens to report incidents, track FIR progress, and collaborate with
              law enforcement for safer communities.
            </p>
            <div class="footer-badges">
              <span><i class='bx bx-shield-quarter'></i> Police Portal</span>
              <span><i class='bx bx-time-five'></i> 24/7 Access</span>
            </div>
          </div>

          <!-- Police Menu Column -->
          <div class="footer-col">
            <h4>Quick Links</h4>
            <ul class="footer-links">
              <li><a href="<?php echo $base_url ?? '../'; ?>police/dashboard.php"><i class='bx bx-chevron-right'></i> Dashboard</a></li>
              <li><a href="<?php echo $base_url ?? '../'; ?>police/police-station.php"><i class='bx bx-chevron-right'></i> Police Station</a></li>
              <li><a href="<?php echo $base_url ?? '../'; ?>police/manage-crime-categories.php"><i class='bx bx-chevron-right'></i> Crime Categories</a></li>
              <li><a href="<?php echo $base_url ?? '../'; ?>police/view-fir.php"><i class='bx bx-chevron-right'></i> View FIRs</a></li>
              <li><a href="<?php echo $base_url ?? '../'; ?>police/view-criminals.php"><i class='bx bx-chevron-right'></i> View Criminals</a></li>
              <li><a href="<?php echo $base_url ?? '../'; ?>police/view-charge-sheet.php"><i class='bx bx-chevron-right'></i> Charge Sheets</a></li>
              <li><a href="<?php echo $base_url ?? '../'; ?>police/manage_news.php"><i class='bx bx-chevron-right'></i> Manage News</a></li>
            </ul>
          </div>

          <!-- Portals & Website Column -->
          <div class="footer-col">
            <h4>Portals &amp; Access</h4>
            <ul class="footer-links">
              <li><a href="<?php echo $base_url ?? '../'; ?>../index.php#home"><i class='bx bx-chevron-right'></i> Main Home</a></li>
              <li><a href="<?php echo $base_url ?? '../'; ?>../index.php#about"><i class='bx bx-chevron-right'></i> About Us</a></li>
              <li><a href="<?php echo $base_url ?? '../'; ?>../index.php#services"><i class='bx bx-chevron-right'></i> Services</a></li>
              <li><a href="<?php echo $base_url ?? '../'; ?>index.php"><i class='bx bx-chevron-right'></i> Portal Overview</a></li>
              <li><a href="<?php echo $base_url ?? '../'; ?>police/my-profile.php"><i class='bx bx-chevron-right'></i> My Profile</a></li>
            </ul>
          </div>

          <!-- Resources Column -->
          <div class="footer-col">
            <h4>Resources</h4>
            <ul class="footer-links">
              <li><a href="<?php echo $base_url ?? '../'; ?>../source/pdf/efir.pdf" download><i class='bx bx-download'></i> E-Crime Guide (PDF)</a></li>
              <li><a href="<?php echo $base_url ?? '../'; ?>police/search-fir.php"><i class='bx bx-search'></i> Search FIR</a></li>
              <li><a href="<?php echo $base_url ?? '../'; ?>police/change-password.php"><i class='bx bx-key'></i> Change Password</a></li>
              <li><a href="<?php echo $base_url ?? '../'; ?>logout.php"><i class='bx bx-log-out'></i> Logout</a></li>
            </ul>
          </div>
        </div>

        <div class="footer-bottom">
          <p>Copyright &copy; <?php echo date('Y'); ?> <span class="footer-span">CrimeReport</span>. All Rights Reserved.</p>
          <p class="footer-tagline">Digitalization of Crime Report System</p>
        </div>
      </div>
    </footer>
    </div><!-- end main-content -->

    <script src="<?php echo $base_url ?? '../'; ?>js/auth.js"></script>
    <script>
      window.addEventListener('scroll', function() {
        var hdr = document.querySelector('.top-header');
        if (hdr) hdr.classList.toggle('sticky', window.scrollY > 40);
      });

      function togglePoliceDropdown() {
        var d = document.getElementById('policeDropdown');
        if (d) d.classList.toggle('show');
      }
      var mobileToggle = document.getElementById('mobileNavToggle');
      var mobileDrawer = document.getElementById('mobileNavDrawer');
      if (mobileToggle && mobileDrawer) {
        mobileToggle.addEventListener('click', function() {
          mobileDrawer.classList.toggle('open');
        });
      }
      document.querySelectorAll('.nav-drop-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
          e.stopPropagation();
          var p = this.parentElement,
            isOpen = p.classList.contains('open');
          document.querySelectorAll('.nav-drop').forEach(function(x) {
            x.classList.remove('open');
          });
          if (!isOpen) p.classList.add('open');
        });
      });
      document.addEventListener('click', function(e) {
        var d = document.getElementById('policeDropdown');
        if (d && !e.target.closest('.user-info') && !e.target.closest('#policeDropdown')) d.classList.remove('show');
        if (!e.target.closest('.nav-drop')) document.querySelectorAll('.nav-drop').forEach(function(x) {
          x.classList.remove('open');
        });
        if (mobileDrawer && mobileToggle && !e.target.closest('#mobileNavDrawer') && !e.target.closest('#mobileNavToggle')) {
          mobileDrawer.classList.remove('open');
        }
      });
      setTimeout(function() {
        document.querySelectorAll('.alert').forEach(function(a) {
          a.style.transition = 'opacity 0.5s';
          a.style.opacity = '0';
          setTimeout(function() {
            a.remove();
          }, 500);
        });
      }, 4000);
    </script>
    </body>

    </html>