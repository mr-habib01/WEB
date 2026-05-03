<?php
$pageTitle  = 'Contact | ICE Department';
$activePage = 'contact';

$db_ok = false; $pdo = null;
try { require_once 'config/database.php'; $db_ok = true; } catch (Throwable $e) {}

$success = $error = '';
$old = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $old = array_map('trim', [
    'name'    => $_POST['name']    ?? '',
    'email'   => $_POST['email']   ?? '',
    'phone'   => $_POST['phone']   ?? '',
    'subject' => $_POST['subject'] ?? '',
    'message' => $_POST['message'] ?? '',
  ]);

  $errs = [];
  if (!$old['name'])                                          $errs[] = 'Name is required.';
  if (!$old['email'])                                         $errs[] = 'Email is required.';
  elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL))  $errs[] = 'Invalid email address.';
  if (!$old['subject'])                                       $errs[] = 'Please select a subject.';
  if (!$old['message'])                                       $errs[] = 'Message cannot be empty.';
  elseif (strlen($old['message']) < 10)                       $errs[] = 'Message must be at least 10 characters.';

  if ($errs) {
    $error = implode('<br>', $errs);
  } elseif (!$db_ok || !$pdo) {
    $error = 'Database not connected. Check <code>config/database.php</code>.';
  } else {
    try {
      $pdo->prepare("INSERT INTO contact_messages (name,email,phone,subject,message,ip_address,submitted_at) VALUES (:name,:email,:phone,:subject,:message,:ip,NOW())")
          ->execute([':name'=>$old['name'],':email'=>$old['email'],':phone'=>$old['phone'],':subject'=>$old['subject'],':message'=>$old['message'],':ip'=>$_SERVER['REMOTE_ADDR']??null]);
      $success = 'Thank you, <strong>'.htmlspecialchars($old['name']).'</strong>! Your message has been received.';
      $old = [];
    } catch (PDOException $e) {
      $error = 'DB error: <code>'.htmlspecialchars($e->getMessage()).'</code>';
    }
  }
}
require_once 'includes/header.php';
?>

<section class="page-header">
  <div class="container"><h1>Contact Us</h1><p>Get in touch with the ICE Department</p></div>
</section>

<section class="contact-section">
  <div class="container">
    <div class="contact-grid">

      <!-- Form -->
      <div class="contact-form-wrapper">
        <div class="section-header" style="text-align:left;margin-bottom:30px;">
          <span class="section-label">Send Message</span><h2>Get in Touch</h2>
        </div>
        <?php if($success): ?><div class="alert alert-success" style="padding:15px;border-radius:8px;margin-bottom:20px;background:#c6f6d5;color:#276749;border:1px solid #9ae6b4;">✅ <?= $success ?></div><?php endif; ?>
        <?php if($error):   ?><div class="alert alert-error"   style="padding:15px;border-radius:8px;margin-bottom:20px;background:#fed7d7;color:#c53030;border:1px solid #fc8181;">⚠️ <?= $error ?></div><?php endif; ?>

        <form class="contact-form" id="contactForm" method="POST" action="contact.php" novalidate>
          <div class="form-row">
            <div class="form-group">
              <label for="name">Your Name *</label>
              <input type="text" id="name" name="name" placeholder="Full name" value="<?= htmlspecialchars($old['name']??'') ?>" required>
            </div>
            <div class="form-group">
              <label for="email">Email *</label>
              <input type="email" id="email" name="email" placeholder="Your email" value="<?= htmlspecialchars($old['email']??'') ?>" required>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label for="phone">Phone</label>
              <input type="tel" id="phone" name="phone" placeholder="Phone number" value="<?= htmlspecialchars($old['phone']??'') ?>">
            </div>
            <div class="form-group">
              <label for="subject">Subject *</label>
              <select id="subject" name="subject" required>
                <option value="">Select a subject</option>
                <?php foreach(['admission'=>'Admission Inquiry','program'=>'Program Information','research'=>'Research Collaboration','alumni'=>'Alumni Relations','other'=>'Other'] as $v=>$l): ?>
                <option value="<?= $v ?>" <?= ($old['subject']??'')===$v?'selected':'' ?>><?= $l ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label for="message">Message *</label>
            <textarea id="message" name="message" rows="5" placeholder="Write your message..." required><?= htmlspecialchars($old['message']??'') ?></textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-lg">Send Message</button>
        </form>
      </div>

      <!-- Info -->
      <div class="contact-info-wrapper">
        <div class="section-header" style="text-align:left;margin-bottom:30px;">
          <span class="section-label">Reach Us</span><h2>Contact Information</h2>
        </div>
        <div class="contact-cards">
          <div class="contact-card"><div class="contact-icon">📍</div><h3>Address</h3><p>Dept. of ICE, PUST<br>Pabna-6600, Bangladesh</p></div>
          <div class="contact-card"><div class="contact-icon">📞</div><h3>Phone</h3><p>+8802588844986<br>Sat-Wed, 9AM - 5PM</p></div>
          <div class="contact-card"><div class="contact-icon">✉</div><h3>Email</h3><p>chairman.ice@pust.ac.bd</p></div>
        </div>
        <div class="social-connect">
          <h3>Connect With Us</h3>
          <div class="social-icons">
            <a href="https://www.facebook.com/ice.pust.ac.bd" class="social-icon">f</a>
            <a href="#" class="social-icon">in</a>
            <a href="#" class="social-icon">X</a>
            <a href="#" class="social-icon">▶</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Map -->
<section class="map-section">
  <div class="container">
    <div class="map-placeholder">
      <div class="map-content">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3298.086360923214!2d89.27710627480003!3d24.013283778634314!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39fe84f0ec23a72b%3A0x775d6cd53cbdad8b!2sPabna%20University%20of%20Science%20and%20Technology!5e1!3m2!1sen!2sbd!4v1775499963855!5m2!1sen!2sbd"
          width="600" height="450" style="border:0;" allowfullscreen loading="lazy"></iframe>
        <h3>Department Location</h3>
        <p>Academic Building 3, Floor 8 — PUST, Pabna</p>
      </div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="faq-section">
  <div class="container">
    <div class="section-header">
      <span class="section-label">Common Questions</span>
      <h2>Frequently Asked Questions</h2>
      <div class="section-divider"></div>
    </div>
    <div class="faq-grid">
      <?php foreach([
        ['How do I apply for admission?','Apply through our online portal or visit the admission office. Required: transcripts, recommendation letters, personal statement.'],
        ['What are the admission requirements?','Minimum GPA 3.5 in HSC/A-Level with Physics, Chemistry, and Mathematics. An admission test is required.'],
        ['Are scholarships available?','Yes! Merit-based, need-based, and special scholarships for female students and underrepresented communities.'],
        ['What career opportunities are available?','Graduates work at Google, Microsoft, Samsung, Grameenphone, Robi, and many more. Many pursue higher studies abroad.'],
      ] as [$q,$a]): ?>
      <div class="faq-item">
        <div class="faq-question" onclick="toggleFaq(this)">
          <span><?= htmlspecialchars($q) ?></span><span class="faq-toggle">+</span>
        </div>
        <div class="faq-answer"><p><?= htmlspecialchars($a) ?></p></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
