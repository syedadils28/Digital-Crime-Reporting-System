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
            <span><i class='bx bx-shield-quarter'></i> Secure Portal</span>
            <span><i class='bx bx-time-five'></i> 24/7 Access</span>
          </div>
        </div>

        <!-- Citizen Menu Column -->
        <div class="footer-col">
          <h4>Quick Links</h4>
          <ul class="footer-links">
            <li><a href="<?php echo $base_url ?? '../'; ?>user/dashboard.php"><i class='bx bx-chevron-right'></i> Dashboard</a></li>
            <li><a href="<?php echo $base_url ?? '../'; ?>user/fir-form.php"><i class='bx bx-chevron-right'></i> File New FIR</a></li>
            <li><a href="<?php echo $base_url ?? '../'; ?>user/fir-history.php"><i class='bx bx-chevron-right'></i> FIR History</a></li>
            <li><a href="<?php echo $base_url ?? '../'; ?>user/charge-sheet.php"><i class='bx bx-chevron-right'></i> Charge Sheets</a></li>
            <li><a href="<?php echo $base_url ?? '../'; ?>user/all_news.php"><i class='bx bx-chevron-right'></i> Daily News</a></li>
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
            <li><a href="<?php echo $base_url ?? '../'; ?>user/profile.php"><i class='bx bx-chevron-right'></i> My Profile</a></li>
          </ul>
        </div>

        <!-- Resources Column -->
        <div class="footer-col">
          <h4>Resources</h4>
          <ul class="footer-links">
            <li><a href="<?php echo $base_url ?? '../'; ?>../source/pdf/efir.pdf" download><i class='bx bx-download'></i> E-Crime Guide (PDF)</a></li>
            <li><a href="<?php echo $base_url ?? '../'; ?>user/search.php"><i class='bx bx-search'></i> Search Records</a></li>
            <li><a href="<?php echo $base_url ?? '../'; ?>user/change-password.php"><i class='bx bx-key'></i> Change Password</a></li>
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

<script src="<?php echo $base_url??'../';?>js/auth.js"></script>
<script>
window.addEventListener('scroll', function(){
  var hdr = document.querySelector('.top-header');
  if (hdr) hdr.classList.toggle('sticky', window.scrollY > 40);
});
function toggleUserDropdown(){
  var d=document.getElementById('userDropdown');
  if(d) d.classList.toggle('show');
}
var mobileToggle=document.getElementById('mobileNavToggle');
var mobileDrawer=document.getElementById('mobileNavDrawer');
if(mobileToggle && mobileDrawer){
  mobileToggle.addEventListener('click',function(){
    mobileDrawer.classList.toggle('open');
  });
}
document.addEventListener('click',function(e){
  var d=document.getElementById('userDropdown');
  if(d && !e.target.closest('.user-info') && !e.target.closest('#userDropdown')){
    d.classList.remove('show');
  }
  if(mobileDrawer && mobileToggle && !e.target.closest('#mobileNavDrawer') && !e.target.closest('#mobileNavToggle')){
    mobileDrawer.classList.remove('open');
  }
});
setTimeout(function(){
  document.querySelectorAll('.alert').forEach(function(a){
    a.style.transition='opacity 0.5s';
    a.style.opacity='0';
    setTimeout(function(){ a.remove(); },500);
  });
},4000);
</script>
</body>
</html>
