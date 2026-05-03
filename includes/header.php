<?php
$pageTitle  = $pageTitle  ?? 'ICE Department | PUST';
$activePage = $activePage ?? '';
function nav($page, $active){ return $active===$page ? 'class="active"' : ''; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle) ?></title>
<link rel="stylesheet" href="css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<header class="main-header">
  <div class="container">
    <div class="logo"><a href="index.php"><img src="images/logo.jpeg" alt="ICE Logo" class="logo-img"></a></div>
    <nav class="main-nav">
      <ul>
        <li><a href="index.php"    <?= nav('home',     $activePage) ?>>Home</a></li>
        <li><a href="about.php"    <?= nav('about',    $activePage) ?>>About</a></li>
        <li><a href="faculty.php"  <?= nav('faculty',  $activePage) ?>>Faculty</a></li>
        <li><a href="programs.php" <?= nav('programs', $activePage) ?>>Programs</a></li>
        <li><a href="alumni.php"   <?= nav('alumni',   $activePage) ?>>Alumni</a></li>
        <li><a href="contact.php"  <?= nav('contact',  $activePage) ?>>Contact</a></li>
      </ul>
    </nav>
    <div class="mobile-menu-btn" onclick="toggleMenu()"><span></span><span></span><span></span></div>
  </div>
</header>
