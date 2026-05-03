<?php
$pageTitle  = 'Alumni | ICE Department';
$activePage = 'alumni';
require_once 'includes/header.php';

$stories = [
  ['👨‍💼','Dr. Rahman Ahmed','Batch of 2012','Senior Research Scientist, Google AI',
   'The foundation I received at ICE helped me pursue my PhD at MIT and land my dream job at Google. The professors truly care about student success.',
   ['🏆 Best Researcher 2023','📚 50+ Publications']],
  ['👩‍💻','Sarah Khan','Batch of 2015','Founder & CEO, TechStart Bangladesh',
   'ICE gave me the technical skills and confidence to start my own company. Today TechStart employs 200+ engineers and has raised $10M in funding.',
   ['🚀 Forbes 30 Under 30','💰 $10M Funding']],
  ['👨‍🔬','Karim Hassan','Batch of 2010','Director of Engineering, Samsung Electronics',
   'Being part of the first batch at ICE was a privilege. The focus on practical learning prepared me for real industry challenges.',
   ['⭐ 15+ Years Experience','📱 20+ Patents']],
];

$alumni = [
  ['NA','Nafisa Akter',  '2013','2010-2015','Microsoft Corporation','Software Engineer',         'Seattle, USA'],
  ['TI','Tanvir Islam',  '2014','2010-2015','Grameenphone',         'Network Architect',          'Dhaka, Bangladesh'],
  ['RJ','Rima Jabeen',   '2017','2016-2020','Amazon Web Services',  'Cloud Solutions Architect',  'London, UK'],
  ['FM','Fahim Mahmud',  '2018','2016-2020','Robi Axiata',          'Telecom Specialist',         'Dhaka, Bangladesh'],
  ['AS','Arif Siddique', '2021','2021-2025','Meta Platforms',       'Data Engineer',              'California, USA'],
  ['SZ','Sadia Zaman',   '2022','2021-2025','Banglalink',           'IoT Engineer',               'Dhaka, Bangladesh'],
];

$events = [
  ['25','APR','Annual Alumni Reunion 2025',  '📍 University Campus | 🕐 2:00 PM - 8:00 PM', 'Grand reunion featuring keynote speeches, networking, and cultural performances.','Register Now'],
  ['15','MAY','Industry Leaders Summit',     '📍 Virtual Event | 🕐 10:00 AM - 4:00 PM',    'Day-long summit on AI, 5G, and the future of communication.','Join Online'],
  ['20','JUN','Mentorship Program Launch',   '📍 Department Building | 🕐 3:00 PM - 5:00 PM','Become a mentor to current students. Shape the next generation of ICE engineers.','Become a Mentor'],
];
?>

<section class="page-header">
  <div class="container">
    <h1>ICE Alumni Network</h1>
    <p>Connecting 400+ graduates worldwide</p>
  </div>
</section>

<!-- Stats -->
<section class="alumni-stats">
  <div class="container">
    <div class="stats-grid">
      <?php foreach([['🎓',150,'+','Alumni Worldwide'],['🌍',10,'+','Countries'],['🏢',15,'+','Partner Companies'],['🤝',13,'+','Annual Events']] as [$icon,$n,$sfx,$label]): ?>
      <div class="stat-item">
        <div class="stat-icon"><?= $icon ?></div>
        <span class="stat-number" data-count="<?= $n ?>" data-suffix="<?= $sfx ?>"><?= $n.$sfx ?></span>
        <span class="stat-label"><?= $label ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Success Stories -->
<section class="success-stories">
  <div class="container">
    <div class="section-header">
      <span class="section-label">Inspiring Journeys</span>
      <h2>Alumni Success Stories</h2>
      <div class="section-divider"></div>
    </div>
    <div class="stories-grid">
      <?php foreach($stories as [$icon,$name,$batch,$pos,$quote,$achievements]): ?>
      <div class="story-card">
        <div class="story-image"><div class="image-placeholder alumni-avatar"><span><?= $icon ?></span></div></div>
        <div class="story-content">
          <h3><?= htmlspecialchars($name) ?></h3>
          <p class="story-batch"><?= htmlspecialchars($batch) ?></p>
          <p class="story-position"><?= htmlspecialchars($pos) ?></p>
          <p class="story-text">"<?= htmlspecialchars($quote) ?>"</p>
          <div class="story-achievements">
            <?php foreach($achievements as $a): ?><span class="achievement-tag"><?= htmlspecialchars($a) ?></span><?php endforeach; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Directory -->
<section class="alumni-directory">
  <div class="container">
    <div class="section-header">
      <span class="section-label">Connect with Peers</span>
      <h2>Notable Alumni</h2>
      <div class="section-divider"></div>
    </div>
    <div class="directory-filters">
      <button class="filter-btn active" data-filter="all">All</button>
      <button class="filter-btn" data-filter="2010-2015">2010–2015</button>
      <button class="filter-btn" data-filter="2016-2020">2016–2020</button>
      <button class="filter-btn" data-filter="2021-2025">2021–2025</button>
    </div>
    <div class="directory-grid">
      <?php foreach($alumni as [$init,$name,$batch,$range,$company,$role,$loc]): ?>
      <div class="alumni-card" data-batch="<?= $range ?>">
        <div class="alumni-avatar-small"><?= htmlspecialchars($init) ?></div>
        <h4><?= htmlspecialchars($name) ?></h4>
        <p class="alumni-batch">Batch <?= $batch ?></p>
        <p class="alumni-company"><?= htmlspecialchars($company) ?></p>
        <p class="alumni-role"><?= htmlspecialchars($role) ?></p>
        <div class="alumni-location">📍 <?= htmlspecialchars($loc) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="directory-cta"><a href="#" class="btn btn-primary">View Full Directory</a></div>
  </div>
</section>

<!-- Events -->
<section class="alumni-events">
  <div class="container">
    <div class="section-header">
      <span class="section-label">Stay Connected</span>
      <h2>Upcoming Alumni Events</h2>
      <div class="section-divider"></div>
    </div>
    <div class="events-grid">
      <?php foreach($events as [$day,$mon,$title,$meta,$desc,$btn]): ?>
      <div class="event-card">
        <div class="event-date"><span class="day"><?= $day ?></span><span class="month"><?= $mon ?></span></div>
        <div class="event-details">
          <h3><?= htmlspecialchars($title) ?></h3>
          <p class="event-meta"><?= htmlspecialchars($meta) ?></p>
          <p class="event-desc"><?= htmlspecialchars($desc) ?></p>
          <a href="#" class="btn btn-outline btn-sm"><?= htmlspecialchars($btn) ?></a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Join Network -->
<section class="join-network">
  <div class="container">
    <div class="join-content">
      <div class="join-text">
        <h2>Join Our Alumni Network</h2>
        <p>Stay connected with your alma mater, network with fellow graduates, and access exclusive benefits.</p>
        <ul class="join-benefits">
          <?php foreach(['🎯 Access to exclusive job postings','🤝 Networking with 150+ alumni','📚 Free library and lab access','🎓 Continuing education discounts','📧 Monthly alumni newsletter'] as $b): ?>
          <li><?= $b ?></li>
          <?php endforeach; ?>
        </ul>
        <div class="join-buttons">
          <a href="#" class="btn btn-primary btn-lg">Register as Alumni</a>
          <a href="#" class="btn btn-secondary btn-lg">Update Profile</a>
        </div>
      </div>
      <div class="join-visual">
        <div class="image-placeholder"><span>🎓</span><p>Alumni Community</p></div>
      </div>
    </div>
  </div>
</section>

<!-- Donate -->
<section class="donate-section">
  <div class="container">
    <div class="donate-content">
      <h2>Give Back to ICE</h2>
      <p>Your contributions help provide scholarships, upgrade facilities, and support research initiatives.</p>
      <div class="donate-stats">
        <?php foreach([['2.5 lakh','Raised in 2024'],['5','Scholarships Awarded'],['2','New Labs Funded']] as [$n,$l]): ?>
        <div class="donate-item"><span class="donate-number"><?= $n ?></span><span class="donate-label"><?= $l ?></span></div>
        <?php endforeach; ?>
      </div>
      <a href="#" class="btn btn-primary btn-lg">Donate Now</a>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
