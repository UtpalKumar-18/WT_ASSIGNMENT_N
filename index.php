<?php
$old = $old ?? [];
$errors = $errors ?? [];
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function val($key, $old) { return e($old[$key] ?? ''); }
$today = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Online Student Application Portal">
  <title>Student Application Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script defer src="script.js"></script>
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.php" aria-label="Student Portal home">
    <span class="brand-mark">S</span><span>STUDENT<span class="brand-light">PORTAL</span></span>
  </a>
  <span class="topbar-note">ONLINE APPLICATION</span>
</header>

<main class="page-wrap">
  <section class="intro">
    <div class="eyebrow"><span></span> APPLICATION 2026–27</div>
    <h1>Student Application <span>Form</span></h1>
    <p>Complete the form below with accurate information. Fields marked with <b>*</b> are mandatory.</p>
    <div class="steps" aria-label="Application sections">
      <span class="step active"><i>01</i> Personal</span>
      <span class="step"><i>02</i> Academics</span>
      <span class="step"><i>03</i> Application</span>
      <span class="step"><i>04</i> Declaration</span>
    </div>
  </section>

  <?php if (!empty($errors['_general'])): ?>
    <div class="alert alert-error" role="alert"><?= e($errors['_general']) ?></div>
  <?php endif; ?>

  <form id="applicationForm" action="process.php" method="POST" novalidate>
    <section class="form-card">
      <div class="section-heading"><span class="section-icon">01</span><div><h2>Personal Information</h2><p>Tell us a little about yourself.</p></div></div>
      <div class="form-grid">
        <div class="field"><label for="full_name">Full Name <b>*</b></label><input id="full_name" name="full_name" type="text" placeholder="Enter your full name" minlength="3" maxlength="50" value="<?= val('full_name',$old) ?>" required autocomplete="name"><small class="hint">Letters and spaces only.</small><small class="error"><?= e($errors['full_name'] ?? '') ?></small></div>
        <div class="field"><label for="usn">USN / Student ID <b>*</b></label><input id="usn" name="usn" type="text" placeholder="IBI24CS134" maxlength="10" value="<?= val('usn',$old) ?>" required autocapitalize="characters"><small class="hint">Example format: 1BI24CS233.</small><small class="error"><?= e($errors['usn'] ?? '') ?></small></div>
        <div class="field"><label for="dob">Date of Birth <b>*</b></label><input id="dob" name="dob" type="date" min="1900-01-01" max="<?= $today ?>" value="<?= val('dob',$old) ?>" required><small class="error"><?= e($errors['dob'] ?? '') ?></small></div>
        <div class="field"><label>Gender <b>*</b></label><div class="radio-row">
          <?php foreach (['Male','Female','Other'] as $g): ?><label class="choice"><input type="radio" name="gender" value="<?= e($g) ?>" <?= (($old['gender'] ?? '') === $g) ? 'checked' : '' ?>><span><?= e($g) ?></span></label><?php endforeach; ?>
        </div><small class="error"><?= e($errors['gender'] ?? '') ?></small></div>
        <div class="field"><label for="email">Email Address <b>*</b></label><input id="email" name="email" type="email" placeholder="you@example.com" maxlength="254" value="<?= val('email',$old) ?>" required autocomplete="email"><small class="error"><?= e($errors['email'] ?? '') ?></small></div>
        <div class="field"><label for="mobile">Mobile Number <b>*</b></label><input id="mobile" name="mobile" type="tel" inputmode="numeric" placeholder="10-digit mobile number" maxlength="10" value="<?= val('mobile',$old) ?>" required autocomplete="tel"><small class="hint">Enter a 10-digit Indian mobile number.</small><small class="error"><?= e($errors['mobile'] ?? '') ?></small></div>
        <div class="field full"><label for="address">Address <b>*</b></label><textarea id="address" name="address" rows="3" minlength="10" maxlength="200" placeholder="House number, street, city, state..." required><?= val('address',$old) ?></textarea><small class="hint">10–200 characters.</small><small class="error"><?= e($errors['address'] ?? '') ?></small></div>
      </div>
    </section>

    <section class="form-card">
      <div class="section-heading"><span class="section-icon">02</span><div><h2>Academic Information</h2><p>Share your current educational details.</p></div></div>
      <div class="form-grid">
        <div class="field"><label for="college">College Name <b>*</b></label><input id="college" name="college" type="text" minlength="3" maxlength="100" placeholder="Enter your college name" value="<?= val('college',$old) ?>" required><small class="error"><?= e($errors['college'] ?? '') ?></small></div>
        <div class="field"><label for="branch">Branch / Department <b>*</b></label><select id="branch" name="branch" required><option value="">Select your department</option><?php foreach (['Computer Science and Engineering','Information Science and Engineering','Electronics and Communication Engineering','Electrical and Electronics Engineering','Mechanical Engineering','Civil Engineering','Other'] as $v): ?><option value="<?= e($v) ?>" <?= (($old['branch'] ?? '') === $v) ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select><small class="error"><?= e($errors['branch'] ?? '') ?></small></div>
        <div class="field"><label for="semester">Current Semester <b>*</b></label><select id="semester" name="semester" required><option value="">Select semester</option><?php for($i=1;$i<=8;$i++): $s=$i . ($i===1?'st':($i===2?'nd':($i===3?'rd':'th'))) . ' Semester'; ?><option value="<?= e($s) ?>" <?= (($old['semester'] ?? '') === $s) ? 'selected' : '' ?>><?= e($s) ?></option><?php endfor; ?></select><small class="error"><?= e($errors['semester'] ?? '') ?></small></div>
        <div class="field"><label for="tenth">10th Percentage <b>*</b></label><input id="tenth" name="tenth" type="number" min="0" max="100" step="0.01" placeholder="99%" value="<?= val('tenth',$old) ?>" required><small class="error"><?= e($errors['tenth'] ?? '') ?></small></div>
        <div class="field"><label for="puc">12th / PUC Percentage <b>*</b></label><input id="puc" name="puc" type="number" min="0" max="100" step="0.01" placeholder="87%" value="<?= val('puc',$old) ?>" required><small class="error"><?= e($errors['puc'] ?? '') ?></small></div>
        <div class="field"><label for="cgpa">Current CGPA <b>*</b></label><input id="cgpa" name="cgpa" type="number" min="0" max="10" step="0.01" placeholder="9.31" value="<?= val('cgpa',$old) ?>" required><small class="error"><?= e($errors['cgpa'] ?? '') ?></small></div>
      </div>
    </section>

    <section class="form-card">
      <div class="section-heading"><span class="section-icon">03</span><div><h2>Application Details</h2><p>Choose the opportunity that interests you.</p></div></div>
      <div class="form-grid">
        <div class="field"><label for="application_type">Application Type <b>*</b></label><select id="application_type" name="application_type" required><option value="">Select application type</option><?php foreach (['Internship','Workshop','Training Programme','Other'] as $v): ?><option value="<?= e($v) ?>" <?= (($old['application_type'] ?? '') === $v) ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select><small class="error"><?= e($errors['application_type'] ?? '') ?></small></div>
        <div class="field"><label for="domain">Preferred Domain <b>*</b></label><select id="domain" name="domain" required><option value="">Select preferred domain</option><?php foreach (['Web Development','Artificial Intelligence and Machine Learning','Data Science','Cybersecurity','Cloud Computing','App Development'] as $v): ?><option value="<?= e($v) ?>" <?= (($old['domain'] ?? '') === $v) ? 'selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select><small class="error"><?= e($errors['domain'] ?? '') ?></small></div>
        <div class="field full"><label>Technical Skills <b>*</b></label><div class="skills-grid"><?php foreach (['C','C++','Java','Python','HTML','CSS','JavaScript','SQL','Other'] as $skill): ?><label class="skill-choice"><input type="checkbox" name="skills[]" value="<?= e($skill) ?>" <?= in_array($skill, $old['skills'] ?? [], true) ? 'checked' : '' ?>><span><?= e($skill) ?></span></label><?php endforeach; ?></div><small class="hint">Select at least one skill.</small><small class="error"><?= e($errors['skills'] ?? '') ?></small></div>
        <div class="field full"><label for="reason">Why are you applying? <b>*</b></label><textarea id="reason" name="reason" rows="4" minlength="20" maxlength="500" placeholder="Briefly explain your interest and what you hope to learn..." required><?= val('reason',$old) ?></textarea><div class="textarea-meta"><small class="hint">Write between 20 and 500 characters.</small><small id="reasonCount">0 / 500</small></div><small class="error"><?= e($errors['reason'] ?? '') ?></small></div>
      </div>
    </section>

    <section class="form-card declaration-card">
      <div class="section-heading"><span class="section-icon">04</span><div><h2>Declaration</h2><p>Please confirm your information before submitting.</p></div></div>
      <label class="declaration-choice"><input type="checkbox" id="declaration" name="declaration" value="yes" <?= (($old['declaration'] ?? '') === 'yes') ? 'checked' : '' ?>><span>I hereby declare that all the information provided above is true and correct to the best of my knowledge. <b>*</b></span></label>
      <small class="error"><?= e($errors['declaration'] ?? '') ?></small>
    </section>

    <div class="submit-area">
      <p>Your information will be validated before the application is processed.</p>
      <button class="submit-btn" type="submit">Submit Application <span aria-hidden="true">→</span></button>
    </div>
  </form>
</main>
<footer class="footer"><span>© <?= date('Y') ?> Student Application Portal</span><span>Designed for academic application purposes</span></footer>
</body>
</html>
