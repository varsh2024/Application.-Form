<?php
function clean_input($key) {
    return htmlspecialchars(trim($_POST[$key] ?? ''), ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$fullname = clean_input('fullname');
$dob = clean_input('dob');
$email = clean_input('email');
$phone = clean_input('phone');
$course = clean_input('course');
$qualification = clean_input('qualification');
$address = clean_input('address');
$declaration = isset($_POST['declaration']);

$errors = [];
if ($fullname === '') $errors[] = 'Full name is required.';
if (!filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
if (!preg_match('/^[0-9]{10}$/', $_POST['phone'] ?? '')) $errors[] = 'Mobile number must contain exactly 10 digits.';
if (!$declaration) $errors[] = 'Please accept the declaration.';

if ($errors) {
    http_response_code(400);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Application status | BrightPath</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="result-body">
  <header class="topbar">
    <a class="brand" href="index.php"><span class="brand-icon">✦</span> BrightPath</a>
    <span class="top-note">Application portal</span>
  </header>
  <main class="result-wrap">
    <?php if ($errors): ?>
      <section class="result-card error-card">
        <div class="success-icon">!</div>
        <span class="section-tag">PLEASE CHECK</span>
        <h1>Application not submitted</h1>
        <p>Some information needs your attention:</p>
        <ul class="error-list">
          <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
          <?php endforeach; ?>
        </ul>
        <a class="submit-btn link-button" href="index.php">Go back to form ↗</a>
      </section>
    <?php else: ?>
      <section class="result-card">
        <div class="success-icon">✓</div>
        <span class="section-tag">SUBMISSION COMPLETE</span>
        <h1>You're on your way, <?= $fullname ?>!</h1>
        <p class="result-lead">Your application has been submitted successfully. Here is a copy of the information you provided.</p>
        <div class="reference">APPLICATION RECEIVED <strong>BP-<?= date('ymd') ?>-<?= strtoupper(substr(bin2hex(random_bytes(3)), 0, 6)) ?></strong></div>
        <div class="details-grid">
          <div><small>FULL NAME</small><strong><?= $fullname ?></strong></div>
          <div><small>DATE OF BIRTH</small><strong><?= $dob ?></strong></div>
          <div><small>EMAIL ADDRESS</small><strong><?= $email ?></strong></div>
          <div><small>MOBILE NUMBER</small><strong><?= $phone ?></strong></div>
          <div><small>PROGRAMME</small><strong><?= $course ?></strong></div>
          <div><small>QUALIFICATION</small><strong><?= $qualification ?></strong></div>
          <div class="detail-wide"><small>ADDRESS</small><strong><?= nl2br($address) ?></strong></div>
        </div>
        <div class="success-message">✦ Thank you! Keep your application reference for future communication.</div>
        <div class="result-actions">
          <button class="submit-btn" onclick="window.print()">Print application <span>⎙</span></button>
          <a class="back-link" href="index.php">Submit another application</a>
        </div>
      </section>
    <?php endif; ?>
  </main>
  <footer>© 2026 BrightPath Application Portal <span>Designed with care ✦</span></footer>
</body>
</html>
