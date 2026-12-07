<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="CareerConnect job application portal">
  <title>CareerConnect | Job Application</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="assets/script.js" defer></script>
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.php"><span class="brand-mark">C</span><span>Career<span class="brand-accent">Connect</span></span></a>
  <span class="topbar-note"><span class="status-dot"></span> Applications open</span>
</header>

<main class="page-shell">
  <section class="intro">
    <div class="eyebrow">YOUR NEXT OPPORTUNITY</div>
    <h1>Make your next<br><span>move count.</span></h1>
    <p>Tell us about yourself, your experience and the role you're looking for. Complete the application below to take the next step in your career.</p>
    <div class="intro-points">
      <span><b>01</b> Your profile</span><span><b>02</b> Education & skills</span><span><b>03</b> Submit application</span>
    </div>
    <div class="intro-note"><span>✦</span><div><strong>A better way to get started</strong><small>Keep your details accurate and upload your latest resume in PDF format.</small></div></div>
  </section>

  <section class="form-card">
    <div class="form-heading">
      <div><div class="eyebrow">APPLICATION FORM</div><h2>Job application</h2><p>Fields marked with <em>*</em> are required.</p></div>
      <div class="form-icon">↗</div>
    </div>

    <form id="applicationForm" action="submit.php" method="POST" enctype="multipart/form-data" novalidate>
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

      <div class="section-title"><span>01</span><div><h3>Personal information</h3><p>Let's start with your basic details.</p></div></div>
      <div class="form-grid">
        <div class="field"><label for="full_name">Full name <em>*</em></label><input id="full_name" name="full_name" type="text" placeholder="As per your records" maxlength="100" required><small class="error"></small></div>
        <div class="field"><label for="dob">Date of birth</label><input id="dob" name="dob" type="date"><small class="error"></small></div>
        <div class="field"><label for="email">Email address <em>*</em></label><input id="email" name="email" type="email" placeholder="you@example.com" maxlength="150" required><small class="error"></small></div>
        <div class="field"><label for="phone">Mobile number <em>*</em></label><input id="phone" name="phone" type="tel" inputmode="numeric" placeholder="10-digit mobile number" maxlength="10" required><small class="error"></small></div>
        <div class="field"><label for="city">Current city <em>*</em></label><input id="city" name="city" type="text" placeholder="Your city" maxlength="80" required><small class="error"></small></div>
        <div class="field"><label for="linkedin">LinkedIn profile</label><input id="linkedin" name="linkedin" type="url" placeholder="https://linkedin.com/in/yourname"><small class="error"></small></div>
      </div>

      <div class="section-title section-gap"><span>02</span><div><h3>Role preferences</h3><p>Tell us what kind of opportunity you're interested in.</p></div></div>
      <div class="form-grid">
        <div class="field"><label for="job_role">Preferred job role <em>*</em></label><select id="job_role" name="job_role" required><option value="">Choose a role</option><option>Software Developer</option><option>Frontend Developer</option><option>Backend Developer</option><option>Full Stack Developer</option><option>Data Analyst</option><option>UI / UX Designer</option><option>QA / Test Engineer</option><option>Other</option></select><small class="error"></small></div>
        <div class="field"><label for="work_type">Work preference <em>*</em></label><select id="work_type" name="work_type" required><option value="">Select preference</option><option>On-site</option><option>Hybrid</option><option>Remote</option><option>Flexible</option></select><small class="error"></small></div>
        <div class="field"><label for="availability">Availability <em>*</em></label><select id="availability" name="availability" required><option value="">Select availability</option><option>Immediately</option><option>Within 15 days</option><option>Within 30 days</option><option>Within 2 months</option><option>Open to internships</option></select><small class="error"></small></div>
        <div class="field"><label for="experience">Experience level <em>*</em></label><select id="experience" name="experience" required><option value="">Select experience</option><option>Fresher</option><option>Internship experience</option><option>Less than 1 year</option><option>1–3 years</option><option>3–5 years</option><option>5+ years</option></select><small class="error"></small></div>
      </div>

      <div class="section-title section-gap"><span>03</span><div><h3>Education & skills</h3><p>Share your academic background and strengths.</p></div></div>
      <div class="form-grid">
        <div class="field"><label for="qualification">Highest qualification <em>*</em></label><select id="qualification" name="qualification" required><option value="">Select qualification</option><option>Diploma</option><option>Bachelor's degree</option><option>Master's degree</option><option>Doctorate</option><option>Other</option></select><small class="error"></small></div>
        <div class="field"><label for="institution">College / University <em>*</em></label><input id="institution" name="institution" type="text" placeholder="Name of institution" maxlength="150" required><small class="error"></small></div>
        <div class="field"><label for="graduation_year">Year of graduation</label><select id="graduation_year" name="graduation_year"><option value="">Select year</option><?php for ($year = (int)date('Y') - 20; $year <= (int)date('Y') + 8; $year++): ?><option value="<?= $year ?>"><?= $year ?></option><?php endfor; ?></select><small class="error"></small></div>
        <div class="field"><label for="score">CGPA / Percentage</label><input id="score" name="score" type="text" placeholder="e.g. 8.5 CGPA or 85% " maxlength="30"><small class="error"></small></div>
        <div class="field full"><label for="skills">Technical / professional skills <em>*</em></label><textarea id="skills" name="skills" rows="3" maxlength="1000" placeholder="e.g. Python, Java, HTML, CSS, React, communication..." required></textarea><small class="error"></small></div>
        <div class="field full"><label for="experience_details">Experience / internship details</label><textarea id="experience_details" name="experience_details" rows="3" maxlength="1500" placeholder="Mention your internships, projects or previous work (if any)."></textarea><small class="error"></small></div>
      </div>

      <div class="section-title section-gap"><span>04</span><div><h3>Resume & declaration</h3><p>Upload your latest resume and confirm your details.</p></div></div>
      <div class="form-grid">
        <div class="field full">
          <label for="resume">Upload resume (PDF, max 2 MB) <em>*</em></label>
          <div class="upload-box"><span class="upload-icon">↑</span><div><strong>Choose your resume</strong><small>PDF only · Maximum file size: 2 MB</small></div><input id="resume" name="resume" type="file" accept=".pdf,application/pdf" required></div>
          <small class="error"></small>
        </div>
        <div class="field full"><label for="cover_letter">Short introduction / cover note</label><textarea id="cover_letter" name="cover_letter" rows="4" maxlength="1500" placeholder="Briefly introduce yourself and explain why you're interested in this role."></textarea><small class="error"></small></div>
      </div>

      <div class="consent-row">
        <input type="checkbox" id="declaration" name="declaration" value="1" required>
        <label for="declaration">I confirm that the information provided is accurate and that I have permission to share the uploaded resume. <em>*</em></label>
      </div>
      <small class="error declaration-error"></small>
      <div class="form-footer"><p><span class="secure-icon">✓</span> Demo application · Your details are not stored in a database.</p><button type="submit" id="submitBtn">Submit application <span>→</span></button></div>
      <p class="form-note">Use sample information for testing. Do not upload documents containing sensitive identity or financial information.</p>
    </form>
  </section>
</main>
<footer><span>© <?= date('Y') ?> CareerConnect</span><span>Build your next opportunity.</span></footer>
</body>
</html>
