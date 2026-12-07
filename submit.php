<?php
session_start();

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function failPage(string $message): void {
    http_response_code(400);
    ?>
    <!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Unable to submit | CareerConnect</title><link rel="stylesheet" href="assets/style.css"></head>
    <body class="result-body"><main class="result-card error-card"><div class="result-symbol error-symbol">!</div><div class="eyebrow">PLEASE CHECK</div><h1>Application not submitted</h1><p><?= e($message) ?></p><a class="back-link" href="index.php">← Return to application</a></main></body></html>
    <?php
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
    failPage('Your session has expired or the request could not be verified. Please return to the form and try again.');
}

$required = ['full_name','email','phone','city','job_role','work_type','availability','experience','qualification','institution','skills'];
$data = [];
foreach ($required as $key) {
    $data[$key] = trim((string)($_POST[$key] ?? ''));
    if ($data[$key] === '') failPage('Please complete all required fields.');
}
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) failPage('Please enter a valid email address.');
if (!preg_match('/^[0-9]{10}$/', $data['phone'])) failPage('Please enter a valid 10-digit mobile number.');
if (!empty($_POST['linkedin']) && !filter_var($_POST['linkedin'], FILTER_VALIDATE_URL)) failPage('Please enter a valid LinkedIn URL.');
if (!empty($_POST['dob'])) {
    $dob = DateTime::createFromFormat('Y-m-d', $_POST['dob']);
    if (!$dob || $dob->format('Y-m-d') !== $_POST['dob'] || $dob >= new DateTime('today')) failPage('Please enter a valid date of birth in the past.');
}
if (empty($_POST['declaration'])) failPage('Please accept the declaration before submitting.');

$optional = ['dob','linkedin','graduation_year','score','experience_details','cover_letter'];
foreach ($optional as $key) $data[$key] = trim((string)($_POST[$key] ?? ''));

if (!isset($_FILES['resume']) || $_FILES['resume']['error'] !== UPLOAD_ERR_OK) {
    failPage('Please choose a PDF resume smaller than 2 MB.');
}
$file = $_FILES['resume'];
if ($file['size'] > 2 * 1024 * 1024 || $file['size'] <= 0) failPage('Your resume must be 2 MB or smaller.');
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($file['tmp_name']);
if ($mime !== 'application/pdf') failPage('Only PDF resume files are accepted.');
if (strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) !== 'pdf') failPage('Please upload a file with the .pdf extension.');

$data['resume_name'] = basename($file['name']);
$data['application_no'] = 'CC' . date('ymd') . strtoupper(bin2hex(random_bytes(3)));
$data['submitted_at'] = date('d M Y, h:i A');
unset($_SESSION['csrf_token']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Application submitted | CareerConnect</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="result-body">
<main class="result-wrap">
  <div class="success-banner">
    <div class="result-symbol">✓</div>
    <div class="eyebrow">SUBMISSION SUCCESSFUL</div>
    <h1>Thank you, <?= e($data['full_name']) ?>!</h1>
    <p>Your application details have been processed and displayed below.</p>
  </div>
  <section class="result-card">
    <div class="receipt-head"><div><div class="eyebrow">APPLICATION RECEIPT</div><h2>Candidate details</h2></div><span class="received-pill">✓ Received</span></div>
    <div class="application-number"><span>APPLICATION NUMBER</span><strong><?= e($data['application_no']) ?></strong><small>Submitted on <?= e($data['submitted_at']) ?></small></div>

    <div class="result-section"><h3>Personal information</h3><div class="details-grid">
      <div><small>Full name</small><strong><?= e($data['full_name']) ?></strong></div>
      <div><small>Date of birth</small><strong><?= e($data['dob'] ?: 'Not provided') ?></strong></div>
      <div><small>Email address</small><strong><?= e($data['email']) ?></strong></div>
      <div><small>Mobile number</small><strong><?= e($data['phone']) ?></strong></div>
      <div><small>Current city</small><strong><?= e($data['city']) ?></strong></div>
      <div class="wide"><small>LinkedIn profile</small><strong><?= e($data['linkedin'] ?: 'Not provided') ?></strong></div>
    </div></div>

    <div class="result-section"><h3>Role preferences</h3><div class="details-grid">
      <div><small>Preferred job role</small><strong><?= e($data['job_role']) ?></strong></div>
      <div><small>Work preference</small><strong><?= e($data['work_type']) ?></strong></div>
      <div><small>Availability</small><strong><?= e($data['availability']) ?></strong></div>
      <div><small>Experience level</small><strong><?= e($data['experience']) ?></strong></div>
    </div></div>

    <div class="result-section"><h3>Education & skills</h3><div class="details-grid">
      <div><small>Highest qualification</small><strong><?= e($data['qualification']) ?></strong></div>
      <div><small>College / University</small><strong><?= e($data['institution']) ?></strong></div>
      <div><small>Year of graduation</small><strong><?= e($data['graduation_year'] ?: 'Not provided') ?></strong></div>
      <div><small>CGPA / Percentage</small><strong><?= e($data['score'] ?: 'Not provided') ?></strong></div>
      <div class="wide"><small>Skills</small><strong><?= nl2br(e($data['skills'])) ?></strong></div>
      <div class="wide"><small>Experience / internship details</small><strong><?= nl2br(e($data['experience_details'] ?: 'Not provided')) ?></strong></div>
    </div></div>

    <div class="result-section"><h3>Resume & introduction</h3><div class="details-grid">
      <div class="wide"><small>Uploaded resume</small><strong><?= e($data['resume_name']) ?> (received for this request only)</strong></div>
      <div class="wide"><small>Cover note</small><strong><?= nl2br(e($data['cover_letter'] ?: 'Not provided')) ?></strong></div>
    </div></div>

    <div class="receipt-actions"><button type="button" onclick="window.print()" class="print-btn">Print application ↗</button><a href="index.php" class="back-link">Submit another application</a></div>
  </section>
  <p class="receipt-foot">Demo only: no application details or uploaded resume are saved on the server. Keep a printed or PDF copy if needed.</p>
</main>
</body>
</html>
