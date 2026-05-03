<?php
$pageTitle  = 'About - ICE Department | PUST';
$activePage = 'about';
require_once 'includes/header.php';
?>

<section class="page-header">
  <div class="container">
    <h1>ICE Department</h1>
    <p>Information and Communication Engineering since 2010</p>
  </div>
</section>

<section class="about-content">
  <div class="container">
    <div class="about-grid">
      <div class="about-text">
        <h2>Our History</h2>
        <p>Founded in 2010, the ICE Department has grown from a small program with 40 students to one of the premier engineering departments in the region, earning accreditation from major engineering bodies.</p>
        <h2>Our Mission</h2>
        <p>To provide world-class education in information and communication engineering that prepares students to become leaders in technology and innovation.</p>
      </div>
      <div class="about-image">
        <img src="images/u shape.JPG" alt="Department Building" style="width:100%;height:100%;object-fit:cover;border-radius:10px;">
      </div>
    </div>
  </div>
</section>

<section class="values">
  <div class="container">
    <h2 class="section-title">Our Core Values</h2>
    <div class="values-grid">
      <?php foreach([['💡','Innovation','Creative thinking and novel approaches.'],['🤝','Collaboration','Teamwork at the heart of everything we do.'],['📈','Excellence','Highest standards in teaching and research.'],['🧠','Integrity','Ethical behavior guides all our actions.']] as [$icon,$title,$desc]): ?>
      <div class="value-item">
        <div class="value-icon"><?= $icon ?></div>
        <h3><?= $title ?></h3>
        <p><?= $desc ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
