<?php // includes/footer.php ?>
<footer class="main-footer">
  <div class="container">
    <div class="footer-content">
      <div class="footer-section">
        <h3>ICE Department</h3>
        <p>Information and Communication Engineering<br>Established 2010</p>
        <p class="footer-motto">"Innovating for Tomorrow"</p>
      </div>
      <div class="footer-section">
        <h3>Quick Links</h3>
        <ul>
          <?php foreach(['index.php'=>'Home','about.php'=>'About','faculty.php'=>'Faculty','programs.php'=>'Programs','alumni.php'=>'Alumni'] as $link=>$name): ?>
          <li><a href="<?= $link ?>"><?= $name ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="footer-section">
        <h3>Contact</h3>
        <p>Dept. of ICE, PUST, Pabna-6600<br>Email: chairman.ice@pust.ac.bd<br>Phone: +8802588844986</p>
      </div>
      <div class="footer-section">
        <h3>Follow Us</h3>
        <div class="social-icons">
          <a href="https://www.facebook.com/ice.pust.ac.bd" class="social-icon">f</a>
          <a href="#" class="social-icon">in</a>
          <a href="#" class="social-icon">X</a>
          <a href="#" class="social-icon">▶</a>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; <?= date('Y') ?> || All rights reserved by Yasir Arafat &amp; Mizanur Rahman</p>
    </div>
  </div>
</footer>
<script src="js/main.js"></script>
</body></html>
