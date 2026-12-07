<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BrightPath | Online Registration</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
  <div class="background-shape shape-one"></div>
  <div class="background-shape shape-two"></div>

  <header class="topbar">
    <a class="brand" href="index.php"><span class="brand-icon">✦</span> BrightPath</a>
    <span class="top-note">Your next chapter starts here</span>
  </header>

  <main class="page-wrap">
    <section class="intro">
      <div class="eyebrow"><span></span> APPLICATION PORTAL</div>
      <h1>Make your <span>next move</span><br>with confidence.</h1>
      <p>Complete the form below to submit your application. Your details will be displayed in a clean confirmation page after successful submission.</p>
      <div class="intro-points">
        <div><b>01</b><span>Fill in your details</span></div>
        <div><b>02</b><span>Review your information</span></div>
        <div><b>03</b><span>Submit successfully</span></div>
      </div>
      <div class="decor-card">
        <div class="decor-stars">✦ ✧ ✦</div>
        <strong>Every great journey<br>begins with one step.</strong>
        <small>We're excited to hear from you.</small>
      </div>
    </section>

    <section class="form-card">
      <div class="card-heading">
        <div>
          <span class="section-tag">LET'S GET STARTED</span>
          <h2>Application form</h2>
        </div>
        <div class="form-symbol">✎</div>
      </div>

      <form id="registrationForm" action="submit.php" method="POST">
        <div class="form-grid">
          <div class="field">
            <label for="fullname">Full name <em>*</em></label>
            <input type="text" id="fullname" name="fullname" placeholder="e.g. Ananya Rao" required>
          </div>
          <div class="field">
            <label for="dob">Date of birth <em>*</em></label>
            <input type="date" id="dob" name="dob" required>
          </div>
          <div class="field">
            <label for="email">Email address <em>*</em></label>
            <input type="email" id="email" name="email" placeholder="you@example.com" required>
          </div>
          <div class="field">
            <label for="phone">Mobile number <em>*</em></label>
            <input type="tel" id="phone" name="phone" placeholder="10-digit mobile number" pattern="[0-9]{10}" maxlength="10" required>
          </div>
          <div class="field">
            <label for="course">Applying for <em>*</em></label>
            <select id="course" name="course" required>
              <option value="">Choose a programme</option>
              <option>B.E. Computer Science</option>
              <option>B.E. Information Science</option>
              <option>B.E. Electronics & Communication</option>
              <option>BCA</option>
              <option>MCA</option>
              <option>Other</option>
            </select>
          </div>
          <div class="field">
            <label for="qualification">Highest qualification <em>*</em></label>
            <select id="qualification" name="qualification" required>
              <option value="">Select qualification</option>
              <option>SSLC / 10th</option>
              <option>PUC / 12th</option>
              <option>Diploma</option>
              <option>Undergraduate</option>
              <option>Postgraduate</option>
            </select>
          </div>
          <div class="field full">
            <label for="address">Address <em>*</em></label>
            <textarea id="address" name="address" rows="3" placeholder="House number, street, city, state and PIN code" required></textarea>
          </div>
          <div class="field full">
            <label class="check-line"><input type="checkbox" id="declaration" name="declaration" value="yes" required> I confirm that the information provided is correct.</label>
          </div>
        </div>
        <div class="form-footer">
          <p><span class="required-dot">*</span> Required fields</p>
          <button type="submit" class="submit-btn">Submit application <span>↗</span></button>
        </div>
        <p id="formMessage" class="form-message" aria-live="polite"></p>
      </form>
      <div class="privacy-note">🔒 Your information is used only for this application demonstration.</div>
    </section>
  </main>

  <footer>© 2026 BrightPath Application Portal <span>Designed with care ✦</span></footer>
  <script src="script.js"></script>
</body>
</html>
