<?php
declare(strict_types=1);

function clean_string($value): string {
    return is_string($value) ? trim($value) : '';
}
function valid_date(string $date): bool {
    $d = DateTime::createFromFormat('!Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date && $date >= '1900-01-01' && $date <= date('Y-m-d');
}
function redirect_to_form(array $old, array $errors): void {
    // Re-render the form with submitted values and server-side errors.
    require __DIR__ . '/index.php';
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$allowed = [
    'gender' => ['Male','Female','Other'],
    'branch' => ['Computer Science and Engineering','Information Science and Engineering','Electronics and Communication Engineering','Electrical and Electronics Engineering','Mechanical Engineering','Civil Engineering','Other'],
    'semester' => ['1st Semester','2nd Semester','3rd Semester','4th Semester','5th Semester','6th Semester','7th Semester','8th Semester'],
    'application_type' => ['Internship','Workshop','Training Programme','Other'],
    'domain' => ['Web Development','Artificial Intelligence and Machine Learning','Data Science','Cybersecurity','Cloud Computing','App Development'],
    'skills' => ['C','C++','Java','Python','HTML','CSS','JavaScript','SQL','Other']
];

$old = [
    'full_name' => clean_string($_POST['full_name'] ?? ''),
    'usn' => strtoupper(clean_string($_POST['usn'] ?? '')),
    'dob' => clean_string($_POST['dob'] ?? ''),
    'gender' => clean_string($_POST['gender'] ?? ''),
    'email' => clean_string($_POST['email'] ?? ''),
    'mobile' => clean_string($_POST['mobile'] ?? ''),
    'address' => clean_string($_POST['address'] ?? ''),
    'college' => clean_string($_POST['college'] ?? ''),
    'branch' => clean_string($_POST['branch'] ?? ''),
    'semester' => clean_string($_POST['semester'] ?? ''),
    'tenth' => clean_string($_POST['tenth'] ?? ''),
    'puc' => clean_string($_POST['puc'] ?? ''),
    'cgpa' => clean_string($_POST['cgpa'] ?? ''),
    'application_type' => clean_string($_POST['application_type'] ?? ''),
    'domain' => clean_string($_POST['domain'] ?? ''),
    'skills' => is_array($_POST['skills'] ?? null) ? array_values(array_filter($_POST['skills'], 'is_string')) : [],
    'reason' => clean_string($_POST['reason'] ?? ''),
    'declaration' => clean_string($_POST['declaration'] ?? '')
];

$errors = [];
if (!preg_match('/^[\p{L} ]{3,50}$/u', $old['full_name'])) $errors['full_name'] = 'Enter 3–50 letters and spaces only.';
if (!preg_match('/^1BI[0-9]{2}(CS|IS|EC|EE|ME|CV)[0-9]{3}$/', $old['usn'])) $errors['usn'] = 'Enter a valid USN, e.g. 1BI24CS233.';
if (!valid_date($old['dob'])) $errors['dob'] = 'Enter a valid date between 01-01-1900 and today.';
if (!in_array($old['gender'], $allowed['gender'], true)) $errors['gender'] = 'Select a gender.';
if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || strlen($old['email']) > 254 || preg_match('/\s/', $old['email'])) $errors['email'] = 'Enter a valid email address.';
if (!preg_match('/^[6-9][0-9]{9}$/', $old['mobile'])) $errors['mobile'] = 'Enter a valid 10-digit mobile number starting with 6–9.';
if (mb_strlen($old['address']) < 10 || mb_strlen($old['address']) > 200 || preg_match('/<\s*script/i', $old['address'])) $errors['address'] = 'Address must be 10–200 characters and contain no script tags.';
if (mb_strlen($old['college']) < 3 || mb_strlen($old['college']) > 100) $errors['college'] = 'College name must be 3–100 characters.';
if (!in_array($old['branch'], $allowed['branch'], true)) $errors['branch'] = 'Select a valid department.';
if (!in_array($old['semester'], $allowed['semester'], true)) $errors['semester'] = 'Select a valid semester.';
foreach (['tenth'=>'10th percentage','puc'=>'12th / PUC percentage'] as $key=>$label) {
    if ($old[$key] === '' || !is_numeric($old[$key]) || (float)$old[$key] < 0 || (float)$old[$key] > 100 || !preg_match('/^\d{1,3}(\.\d{1,2})?$/', $old[$key])) $errors[$key] = "$label must be between 0 and 100 with up to 2 decimal places.";
}
if ($old['cgpa'] === '' || !is_numeric($old['cgpa']) || (float)$old['cgpa'] < 0 || (float)$old['cgpa'] > 10 || !preg_match('/^\d{1,2}(\.\d{1,2})?$/', $old['cgpa'])) $errors['cgpa'] = 'CGPA must be between 0 and 10 with up to 2 decimal places.';
if (!in_array($old['application_type'], $allowed['application_type'], true)) $errors['application_type'] = 'Select a valid application type.';
if (!in_array($old['domain'], $allowed['domain'], true)) $errors['domain'] = 'Select a valid domain.';
$skills = array_values(array_unique($old['skills']));
if (!$skills || count(array_diff($skills, $allowed['skills'])) > 0) $errors['skills'] = 'Select at least one valid technical skill.';
if (mb_strlen($old['reason']) < 20 || mb_strlen($old['reason']) > 500 || preg_match('/<\s*script/i', $old['reason'])) $errors['reason'] = 'Your reason must be 20–500 characters and contain no script tags.';
if ($old['declaration'] !== 'yes') $errors['declaration'] = 'You must accept the declaration.';

// Reject unexpected POST keys and malformed skill input.
$expected = ['full_name','usn','dob','gender','email','mobile','address','college','branch','semester','tenth','puc','cgpa','application_type','domain','skills','reason','declaration'];
if (array_diff(array_keys($_POST), $expected)) $errors['_general'] = 'The submitted form contains unexpected fields. Please reload and try again.';
if ($errors) redirect_to_form($old, $errors);

function h($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
$reference = 'APP-' . strtoupper(bin2hex(random_bytes(4)));
$submittedAt = date('d M Y, h:i A');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Application Submitted | Student Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="result-body">
<header class="topbar no-print"><a class="brand" href="index.php"><span class="brand-mark">S</span><span>STUDENT<span class="brand-light">PORTAL</span></span></a><span class="topbar-note">APPLICATION CONFIRMATION</span></header>
<main class="result-wrap">
  <section class="success-banner">
    <div class="success-icon">✓</div>
    <div class="eyebrow success-eyebrow">SUBMISSION COMPLETE</div>
    <h1>Application Submitted <span>Successfully!</span></h1>
    <p>Your application details have been received and processed.</p>
    <div class="reference-box"><small>APPLICATION REFERENCE NUMBER</small><strong><?= h($reference) ?></strong><small>Submitted on <?= h($submittedAt) ?></small></div>
  </section>
  <section class="result-card">
    <div class="result-heading"><div><h2>Application Summary</h2><p>Please review the information you submitted.</p></div><span class="status-pill">Submitted</span></div>
    <div class="summary-section"><h3><span>01</span> Personal Information</h3><div class="summary-grid">
      <?php foreach (['Full Name'=>'full_name','USN / Student ID'=>'usn','Date of Birth'=>'dob','Gender'=>'gender','Email Address'=>'email','Mobile Number'=>'mobile','Address'=>'address'] as $label=>$key): ?><div class="summary-item"><small><?= h($label) ?></small><strong><?= h($old[$key]) ?></strong></div><?php endforeach; ?>
    </div></div>
    <div class="summary-section"><h3><span>02</span> Academic Information</h3><div class="summary-grid">
      <?php foreach (['College Name'=>'college','Branch / Department'=>'branch','Current Semester'=>'semester','10th Percentage'=>'tenth','12th / PUC Percentage'=>'puc','Current CGPA'=>'cgpa'] as $label=>$key): ?><div class="summary-item"><small><?= h($label) ?></small><strong><?= h($old[$key]) ?></strong></div><?php endforeach; ?>
    </div></div>
    <div class="summary-section"><h3><span>03</span> Application Details</h3><div class="summary-grid">
      <div class="summary-item"><small>Application Type</small><strong><?= h($old['application_type']) ?></strong></div>
      <div class="summary-item"><small>Preferred Domain</small><strong><?= h($old['domain']) ?></strong></div>
      <div class="summary-item full"><small>Technical Skills</small><strong><?= h(implode(', ', $skills)) ?></strong></div>
      <div class="summary-item full"><small>Why are you applying?</small><strong class="normal-weight"><?= nl2br(h($old['reason'])) ?></strong></div>
    </div></div>
    <div class="declaration-confirm"><span>✓</span><p><strong>Declaration confirmed</strong><br>The applicant confirmed that the information provided is true and correct.</p></div>
    <div class="result-actions no-print"><button type="button" class="submit-btn" onclick="window.print()">Print Application <span>↗</span></button><a class="secondary-btn" href="index.php">Submit Another Application</a></div>
  </section>
  <p class="result-footnote no-print">Keep your application reference number for your records.</p>
</main>
<footer class="footer no-print"><span>© <?= date('Y') ?> Student Application Portal</span><span>Thank you for applying</span></footer>
</body>
</html>
