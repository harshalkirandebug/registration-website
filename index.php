<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Student registration form practical assignment.">
  <title>Student Registration</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="page-shell">
    <header class="page-header">
      <p class="eyebrow">Web Technology Practical</p>
      <h1>Student Registration</h1>
      <p class="intro">Enter the student details below. All fields are required.</p>
    </header>

    <form id="registration-form" action="process.php" method="post">
      <div class="form-grid">
        <div class="form-field">
          <label for="full-name">Full Name</label>
          <input id="full-name" name="full_name" type="text" autocomplete="name" minlength="2" maxlength="80" required>
        </div>

        <div class="form-field">
          <label for="email">Email Address</label>
          <input id="email" name="email" type="email" autocomplete="email" maxlength="254" required>
        </div>

        <div class="form-field">
          <label for="phone">Phone Number</label>
          <input id="phone" name="phone" type="tel" autocomplete="tel" inputmode="tel" pattern="\+?[0-9 ]{7,20}" title="Use 7 to 20 digits, optionally with a leading plus sign and spaces." required>
        </div>

        <div class="form-field">
          <label for="date-of-birth">Date of Birth</label>
          <input id="date-of-birth" name="date_of_birth" type="date" autocomplete="bday" required>
        </div>

        <div class="form-field">
          <label for="gender">Gender</label>
          <select id="gender" name="gender" required>
            <option value="" selected disabled>Select an option</option>
            <option value="Female">Female</option>
            <option value="Male">Male</option>
            <option value="Other">Other</option>
            <option value="Prefer not to say">Prefer not to say</option>
          </select>
        </div>

        <div class="form-field">
          <label for="course">Course</label>
          <input id="course" name="course" type="text" maxlength="100" placeholder="Enter course name" required>
        </div>

        <div class="form-field form-field-wide">
          <label for="address">Address</label>
          <textarea id="address" name="address" rows="4" maxlength="300" aria-describedby="address-help" required></textarea>
          <small id="address-help" class="field-help"><span id="address-count">0</span>/300 characters</small>
        </div>
      </div>

      <p id="form-status" class="form-status" role="status" aria-live="polite"></p>

      <div class="form-actions">
        <button class="button button-primary" type="submit">Submit Registration</button>
        <button class="button button-secondary" type="reset">Reset Form</button>
      </div>
    </form>

    <footer class="page-footer">
      <p>Your information is validated and displayed after submission. This assignment demo does not save it to a database.</p>
    </footer>
  </main>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="script.js"></script>
</body>
</html>
