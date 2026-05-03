<?php
$pageTitle  = 'Faculty | ICE Department';
$activePage = 'faculty';
require_once 'includes/header.php';

$faculty = [
  ['Dr. Md. Anwar Hossain',              'Professor & Department Head',          'manwar.ice@pust.ac.bd',      'images/charmian.jpeg',             'https://pust.ac.bd/academic/departments/dept_teachers/dept_teachers_profile/100072', 'professor'],
  ['Dr. Md. Sarwar Hosain',              'Professor',                            'sarwar.ice@pust.ac.bd',      'images/sarwar sir.jpeg',           'https://pust.ac.bd/academic/departments/dept_teachers/dept_teachers_profile/100078', 'professor'],
  ['Dr. Md. Omar Faruk',                 'Professor',                            'fom_06@pust.ac.bd',          'images/mof sir.jpg',               'https://pust.ac.bd/academic/departments/dept_teachers/dept_teachers_profile/100073', 'professor'],
  ['Iffat Ara',                          'Associate Professor (On Study Leave)', 'iffat.ice@pust.ac.bd',       'images/iffat mam.jpg',             'https://pust.ac.bd/academic/departments/dept_teachers/dept_teachers_profile/100076', 'associate'],
  ['Dr. Pallab Kanti Podder',            'Associate Professor (On Study Leave)', 'pkpnext@pust.ac.bd',         'images/pollob sir.png',            'https://pust.ac.bd/academic/departments/dept_teachers/dept_teachers_profile/100071', 'associate'],
  ['Sohag Sarker',                       'Associate Professor',                  'sohagsarker5614@pust.ac.bd', 'images/sohaj sir.jpg',             'https://pust.ac.bd/academic/departments/dept_teachers/dept_teachers_profile/100077', 'associate'],
  ['Abul Fazal Mohammad Zainul Abadin',  'Associate Professor',                  'abadin.7@pust.ac.bd',        'images/zainul sir.jpg',            'https://pust.ac.bd/academic/departments/dept_teachers/dept_teachers_profile/100074', 'associate'],
  ['Dr. Md. Imran Hossain',             'Associate Professor',                  'imran05ice@pust.ac.bd',      'images/imarn sir.jpg',             'https://pust.ac.bd/academic/departments/dept_teachers/dept_teachers_profile/100075', 'associate'],
  ['Taskin Noor Turna',                  'Assistant Professor',                  'taskin.it1405@pust.ac.bd',   'images/placeholder-profile.svg',   'https://pust.ac.bd/academic/departments/dept_teachers/dept_teachers_profile/100080', 'assistant'],
  ['Md. Tofail Ahmed',                   'Assistant Professor (On Study Leave)', 'tofail.ru@pust.ac.bd',       'images/tofail sir.jpg',            'https://pust.ac.bd/academic/departments/dept_teachers/dept_teachers_profile/100201', 'assistant'],
  ['Tarun Debnath',                      'Assistant Professor',                  'iamtarun09@pust.ac.bd',      'images/tarun sir.jpg',             'https://pust.ac.bd/academic/departments/dept_teachers/dept_teachers_profile/100200', 'assistant'],
  ['Akif Mahdi',                         'Lecturer',                             'akif.mahdi@pust.ac.bd',      'images/afik sir.jpg',              'https://pust.ac.bd/academic/departments/dept_teachers/dept_teachers_profile/100221', 'lecturer'],
];

$cats = ['professor'=>'Professors','associate'=>'Associate','assistant'=>'Assistant','lecturer'=>'Lecturer'];
?>

<section class="page-header">
  <div class="container">
    <h1>Our Faculty</h1>
    <p>Expert educators shaping future engineers since 2010</p>
  </div>
</section>

<section class="faculty-section">
  <div class="container">
    <div class="section-header">
      <span class="section-label">Meet Our Team</span>
      <h2>Honorable Faculty Members</h2>
      <div class="section-divider"></div>
    </div>
    <div class="faculty-filters">
      <button class="filter-btn active" data-filter="all">All Faculty (<?= count($faculty) ?>)</button>
      <?php foreach($cats as $key=>$label): ?>
      <button class="filter-btn" data-filter="<?= $key ?>"><?= $label ?> (<?= count(array_filter($faculty, fn($f)=>$f[5]===$key)) ?>)</button>
      <?php endforeach; ?>
    </div>
    <div class="faculty-grid">
      <?php foreach($faculty as [$name,$pos,$email,$img,$profile,$cat]): ?>
      <div class="faculty-card" data-category="<?= $cat ?>">
        <div class="faculty-image">
          <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($name) ?>" class="faculty-photo" onerror="this.src='images/placeholder-profile.svg'">
        </div>
        <div class="faculty-info">
          <h3><?= htmlspecialchars($name) ?></h3>
          <p class="faculty-position"><?= htmlspecialchars($pos) ?></p>
          <a href="mailto:<?= htmlspecialchars($email) ?>" class="faculty-contact">✉ <?= htmlspecialchars($email) ?></a>
          <a href="<?= htmlspecialchars($profile) ?>" class="faculty-view-more" target="_blank">View More →</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Research Areas -->
<section class="research-section">
  <div class="container">
    <div class="section-header">
      <span class="section-label">Academic Excellence</span>
      <h2>Research Areas</h2>
      <div class="section-divider"></div>
    </div>
    <div class="research-grid">
      <?php foreach([['📡','5G & Beyond','Next generation wireless communication'],['🤖','AI & Machine Learning','Intelligent systems for networks'],['🌐','IoT & Embedded','Smart devices and sensor networks'],['🔒','Network Security','Cybersecurity for communication systems']] as [$icon,$title,$desc]): ?>
      <div class="research-card">
        <div class="research-icon"><?= $icon ?></div>
        <h3><?= $title ?></h3>
        <p><?= $desc ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="cta-section">
  <div class="container">
    <div class="cta-content">
      <h2>Interested in Collaboration?</h2>
      <p>Our faculty are open to research partnerships and industry collaborations</p>
      <div class="cta-buttons">
        <a href="contact.php" class="btn btn-primary btn-lg">Contact Faculty</a>
        <a href="programs.php" class="btn btn-secondary btn-lg">View Programs</a>
      </div>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
