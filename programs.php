<?php
$pageTitle  = 'Programs - ICE Department | PUST';
$activePage = 'programs';
require_once 'includes/header.php';

$programs = [
  ['undergraduate','Undergraduate','B.Sc. Engineering','4 Years','160 Credits',
   'Core Areas:',['Telecommunication Systems','Computer Networks','Signal Processing','Electronics & Circuits','Software Engineering','Wireless Communication']],
  ['graduate','Graduate','M.Sc. Engineering','3 Years','90 Credits',
   'Research Areas:',['Artificial Intelligence','Internet of Things (IoT)','5G/6G Communications','Signal Processing','Embedded Systems','Network Security']],
];
?>

<section class="page-header">
  <div class="container">
    <h1>Academic Programs</h1>
    <p>Information and Communication Engineering - Est. 2010</p>
  </div>
</section>

<section class="programs-section">
  <div class="container">
    <div class="program-tabs">
      <button class="tab-btn active" data-tab="all">All</button>
      <button class="tab-btn" data-tab="undergraduate">Undergraduate</button>
      <button class="tab-btn" data-tab="graduate">Graduate</button>
    </div>
    <div class="programs-grid">
      <?php foreach($programs as [$type,$label,$name,$years,$credits,$heading,$topics]): ?>
      <div class="program-card" data-type="<?= $type ?>">
        <div class="program-header">
          <span class="program-badge <?= $type ?>"><?= $label ?></span>
          <h3><?= $name ?></h3>
          <div class="program-meta"><span>⏱ <?= $years ?></span><span>📝 <?= $credits ?></span></div>
        </div>
        <div class="program-body">
          <div class="program-courses">
            <h4><?= $heading ?></h4>
            <ul><?php foreach($topics as $t): ?><li><?= htmlspecialchars($t) ?></li><?php endforeach; ?></ul>
          </div>
        </div>
        <div class="program-footer">
          <a href="contact.php" class="btn btn-primary">Apply Now</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
