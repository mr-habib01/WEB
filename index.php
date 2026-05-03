<?php
$pageTitle  = 'Information and Communication Engineering | Home';
$activePage = 'home';
require_once 'includes/header.php';
?>

<section class="hero ice-hero">
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <div class="welcome-badge">Est. 2010</div>
    <h1>Welcome to <span class="highlight">Information and Communication</span> Engineering</h1>
    <p class="hero-subtitle">Building the Future of Technology Since 2010</p>
    <p class="hero-description">Empowering students with cutting-edge knowledge in ICT to shape tomorrow's digital world.</p>
    <div class="hero-buttons">
      <a href="programs.php" class="btn btn-primary">Explore Programs</a>
      <a href="about.php" class="btn btn-secondary">Learn More</a>
    </div>
  </div>
  <div class="scroll-indicator"><span>Scroll Down</span><div class="scroll-arrow"></div></div>
</section>

<!-- Chairman Message -->
<section class="chairman-section">
  <div class="container">
    <div class="section-header">
      <span class="section-label">Message from Leadership</span>
      <h2>Chairman's Message</h2>
      <div class="section-divider"></div>
    </div>
    <div class="chairman-content">
      <div class="chairman-image-wrapper">
        <div class="chairman-image">
          <div class="image-placeholder chairman-placeholder">
            <img src="images/charmian.jpeg" alt="Prof. Dr. Md. Anwar Hossain">
          </div>
        </div>
        <div class="chairman-title">
          <h3>Prof. Dr. Md. Anwar Hossain</h3>
          <p>Chairman, Department of ICE</p>
        </div>
      </div>
      <div class="chairman-message">
        <div class="quote-icon">❝</div>
        <blockquote>
          <p>Welcome to the Department of Information and Communication Engineering. Since our establishment in 2010, we have been committed to providing quality education and fostering innovation in ICT.</p>
          <p>We believe in creating an environment where students can explore, innovate, and grow. Our dedicated faculty and state-of-the-art facilities ensure the best education possible.</p>
          <p>I invite you to join us in this journey of learning and discovery. Together, let us build a brighter future through technology.</p>
        </blockquote>
        <div class="signature">
          <p class="sign-name">Prof. Dr. Md. Anwar Hossain</p>
          <p class="sign-title">Chairman, ICE Department</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Notice Board -->
<section class="notice-section">
  <div class="container">
    <div class="notice-grid">
      <?php
      $notices = [
        ['ICE Department Notices', '📋', 'ice-notice', [
          ['05','APR','urgent','Urgent','Mid-term Examination Schedule Published','All students are requested to check their examination schedule...'],
          ['03','APR','new','New','Workshop on AI &amp; Machine Learning','A 3-day workshop on AI &amp; ML will be held next week...'],
          ['01','APR','','','Project Submission Deadline Extended','The deadline for final year project submission has been extended...'],
        ],'btn-view-all','View All Notices'],
        ['ICE Alumni Notice Board', '🎓', 'alumni-notice', [
          ['10','APR','event','Event','Annual Alumni Reunion 2025','Join us for the grand alumni reunion on April 25, 2025...'],
          ['08','APR','job','Job','Job Opportunity at Tech Corp','Looking for fresh graduates for software engineering positions...'],
          ['05','APR','success','Success','Alumni Achievement: Dr. Rahman','Our alumnus Dr. Rahman has been awarded the Best Researcher...'],
        ],'btn-view-all alumni-btn','View All Alumni News'],
      ];
      foreach ($notices as [$title, $icon, $cls, $items, $btnCls, $btnText]):
      ?>
      <div class="notice-board <?= $cls ?>">
        <div class="notice-header"><div class="notice-icon"><?= $icon ?></div><h3><?= $title ?></h3></div>
        <div class="notice-list">
          <?php foreach ($items as [$day,$mon,$badgeCls,$badge,$heading,$desc]): ?>
          <div class="notice-item <?= $badgeCls ?>">
            <div class="notice-date"><span class="day"><?= $day ?></span><span class="month"><?= $mon ?></span></div>
            <div class="notice-content">
              <?php if($badge): ?><span class="notice-badge <?= $badgeCls ?>"><?= $badge ?></span><?php endif; ?>
              <h4><?= $heading ?></h4>
              <p><?= $desc ?></p>
              <a href="#" class="read-more">Read More →</a>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <a href="#" class="btn <?= $btnCls ?>"><?= $btnText ?></a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Stats -->
<section class="ice-stats">
  <div class="container">
    <div class="stats-grid">
      <?php foreach([['📅',17,'','Years of Excellence'],['👨‍🎓',160,'+','Students Enrolled'],['👨‍🏫',12,'','Expert Faculty'],['🎓',100,'+','Alumni Worldwide'],['🏢',92,'%','Placement Rate']] as [$icon,$n,$sfx,$label]): ?>
      <div class="stat-item">
        <div class="stat-icon"><?= $icon ?></div>
        <span class="stat-number" data-count="<?= $n ?>" data-suffix="<?= $sfx ?>"><?= $n.$sfx ?></span>
        <span class="stat-label"><?= $label ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Programs -->
<section class="featured-programs">
  <div class="container">
    <div class="section-header">
      <span class="section-label">Academic Excellence</span>
      <h2>Our Programs</h2>
      <div class="section-divider"></div>
    </div>
    <div class="programs-grid">
      <?php foreach([['Undergraduate','B.Sc. Engineering','4 Years','160 Credits','4-year program covering networking, telecom, electronics, and software engineering.'],['Graduate','M.Sc. Engineering','3 Years','90 Credits','3-year advanced program with research in AI, IoT, 5G, and embedded systems.']] as [$badge,$name,$dur,$cred,$desc]): ?>
      <div class="program-card featured">
        <div class="program-badge"><?= $badge ?></div>
        <h3><?= $name ?></h3>
        <div class="program-meta"><span>⏱️ <?= $dur ?></span><span>📚 <?= $cred ?></span></div>
        <p><?= $desc ?></p>
        <a href="programs.php" class="btn btn-outline">Learn More</a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <div class="container">
    <div class="cta-content">
      <h2>Join the ICE Family</h2>
      <p>Be part of a community dedicated to excellence in ICT</p>
      <div class="cta-buttons">
        <a href="contact.php" class="btn btn-primary btn-lg">Apply Now</a>
        <a href="contact.php" class="btn btn-secondary btn-lg">Contact Us</a>
      </div>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
