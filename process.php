<?php

declare(strict_types=1);

function post_value(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

function escape_output(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$errors = [];
$student = [
    'full_name' => '',
    'email' => '',
    'phone' => '',
    'date_of_birth' => '',
    'gender' => '',
    'course' => '',
    'address' => '',
];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    $errors[] = 'Please use the registration form to submit your information.';
} else {
    foreach ($student as $field => $value) {
        $student[$field] = post_value($field);
    }

    if (strlen($student['full_name']) < 2 || strlen($student['full_name']) > 80) {
        $errors[] = 'Full name must be between 2 and 80 characters.';
    }

    if (!filter_var($student['email'], FILTER_VALIDATE_EMAIL) || strlen($student['email']) > 254) {
        $errors[] = 'Enter a valid email address.';
    }

    $phone_digits = preg_replace('/\D/', '', $student['phone']);
    if (!preg_match('/^\+?[0-9\s().-]{7,20}$/', $student['phone']) || strlen($phone_digits) < 7 || strlen($phone_digits) > 15) {
        $errors[] = 'Enter a valid phone number containing 7 to 15 digits.';
    }

    $birth_date = DateTimeImmutable::createFromFormat('!Y-m-d', $student['date_of_birth']);
    $date_is_valid = $birth_date !== false && $birth_date->format('Y-m-d') === $student['date_of_birth'];
    if (!$date_is_valid || $birth_date > new DateTimeImmutable('today')) {
        $errors[] = 'Enter a valid date of birth that is not in the future.';
    }

    $allowed_genders = ['Female', 'Male', 'Other', 'Prefer not to say'];
    if (!in_array($student['gender'], $allowed_genders, true)) {
        $errors[] = 'Select one of the listed gender options.';
    }

    if ($student['course'] === '' || strlen($student['course']) > 100) {
        $errors[] = 'Course is required and must be 100 characters or fewer.';
    }

    if ($student['address'] === '' || strlen($student['address']) > 300) {
        $errors[] = 'Address is required and must be 300 characters or fewer.';
    }
}

?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $errors === [] ? 'Registration Submitted' : 'Check Your Details'; ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="page-shell result-shell">
    <?php if ($errors !== []): ?>
      <section class="result-header error-header" aria-labelledby="result-title">
        <p class="eyebrow">Registration Not Submitted</p>
        <h1 id="result-title">Please check your details</h1>
        <p class="intro">Some information needs your attention:</p>
      </section>

      <ul class="error-list">
        <?php foreach ($errors as $error): ?>
          <li><?php echo escape_output($error); ?></li>
        <?php endforeach; ?>
      </ul>

      <a class="button button-primary link-button" href="index.php">Return to the form</a>
    <?php else: ?>
      <section class="result-header success-header" aria-labelledby="result-title">
        <p class="eyebrow">Registration Complete</p>
        <h1 id="result-title">Submitted successfully</h1>
        <p class="intro">The information below passed validation. It is displayed for this assignment and is not stored.</p>
      </section>

      <section class="submitted-details" aria-labelledby="details-title">
        <h2 id="details-title">Submitted Student Details</h2>
        <dl class="details-list">
          <div><dt>Full Name</dt><dd><?php echo escape_output($student['full_name']); ?></dd></div>
          <div><dt>Email Address</dt><dd><?php echo escape_output($student['email']); ?></dd></div>
          <div><dt>Phone Number</dt><dd><?php echo escape_output($student['phone']); ?></dd></div>
          <div><dt>Date of Birth</dt><dd><?php echo escape_output($student['date_of_birth']); ?></dd></div>
          <div><dt>Gender</dt><dd><?php echo escape_output($student['gender']); ?></dd></div>
          <div><dt>Course</dt><dd><?php echo escape_output($student['course']); ?></dd></div>
          <div><dt>Address</dt><dd><?php echo nl2br(escape_output($student['address'])); ?></dd></div>
        </dl>
      </section>

      <a class="button button-primary link-button" href="index.php">Register another student</a>
    <?php endif; ?>
  </main>
</body>
</html>
