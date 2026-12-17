<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Portal</title>
    <link rel="stylesheet" href="style.css">

    <!-- jQuery library -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js" defer></script>
</head>

<body>

<div class="layout-split">
    <aside class="rail-sidebar">
        <div>
            <div class="brand-row">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                        <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                    </svg>
                </span>
                <span class="brand-name">Student Enrollment</span>
            </div>

            <h1 class="rail-title">Register for the semester.</h1>
            <p class="rail-desc">
                Complete the three sections to generate your official student enrollment record.
            </p>

            <nav class="step-nav" aria-label="Form sections">
                <a href="#section-personal" class="step-item is-active" data-step="section-personal">
                    <span class="step-num">01</span>
                    <span class="step-label">Personal Information</span>
                </a>
                <a href="#section-contact" class="step-item" data-step="section-contact">
                    <span class="step-num">02</span>
                    <span class="step-label">Contact &amp; Address</span>
                </a>
                <a href="#section-academic" class="step-item" data-step="section-academic">
                    <span class="step-num">03</span>
                    <span class="step-label">Academic &amp; Interests</span>
                </a>
            </nav>
        </div>

        <div class="progress-box">
            <div class="progress-head">
                <span>Required fields</span>
                <span class="progress-count" id="progressCount">0 of 15</span>
            </div>
            <div class="progress-track" aria-hidden="true">
                <div class="progress-fill" id="progressFill"></div>
            </div>
        </div>
    </aside>

    <main class="canvas-main">
        <div class="form-alert" id="formAlert" role="alert" aria-live="polite">
            <span id="formAlertText">Please review the highlighted fields below.</span>
        </div>

        <form action="process.php" method="POST" id="regForm" novalidate>

            <!-- Section 1: Personal Information -->
            <fieldset class="form-section" id="section-personal">
                <div class="section-head">
                    <div>
                        <h2 class="section-title">Personal Information</h2>
                        <p class="section-sub">Your legal name, university seat number, and identity details</p>
                    </div>
                    <span class="section-tag">Step 01</span>
                </div>

                <div class="form-grid">
                    <div class="field" data-field="first_name">
                        <label for="firstName">First Name <span class="req">*</span></label>
                        <input type="text" name="first_name" id="firstName" placeholder="e.g. Aarav" autocomplete="given-name" required>
                        <span class="error-text">Enter your first name.</span>
                    </div>

                    <div class="field" data-field="last_name">
                        <label for="lastName">Last Name <span class="req">*</span></label>
                        <input type="text" name="last_name" id="lastName" placeholder="e.g. Sharma" autocomplete="family-name" required>
                        <span class="error-text">Enter your last name.</span>
                    </div>

                    <div class="field" data-field="usn">
                        <label for="usn">
                            <span>USN <span class="req">*</span></span>
                            <span class="field-hint">University Seat No.</span>
                        </label>
                        <input type="text" name="usn" id="usn" placeholder="e.g. 1MS23CS042" required>
                        <span class="error-text">Enter your USN.</span>
                    </div>

                    <div class="field" data-field="dob">
                        <label for="dob">Date of Birth <span class="req">*</span></label>
                        <input type="date" name="dob" id="dob" max="<?php echo date('Y-m-d'); ?>" required>
                        <span class="error-text">Select your date of birth.</span>
                    </div>

                    <div class="field field-full" data-field="gender">
                        <span class="field-label">Gender <span class="req">*</span></span>
                        <div class="radio-group" role="radiogroup" aria-label="Gender">
                            <label class="radio-pill">
                                <input type="radio" name="gender" value="Male" required>
                                <span>Male</span>
                            </label>
                            <label class="radio-pill">
                                <input type="radio" name="gender" value="Female">
                                <span>Female</span>
                            </label>
                            <label class="radio-pill">
                                <input type="radio" name="gender" value="Other">
                                <span>Other</span>
                            </label>
                        </div>
                        <span class="error-text">Select a gender option.</span>
                    </div>
                </div>
            </fieldset>

            <!-- Section 2: Contact & Address Details -->
            <fieldset class="form-section" id="section-contact">
                <div class="section-head">
                    <div>
                        <h2 class="section-title">Contact &amp; Address Details</h2>
                        <p class="section-sub">Where we can reach you and your current residential address</p>
                    </div>
                    <span class="section-tag">Step 02</span>
                </div>

                <div class="form-grid">
                    <div class="field" data-field="email">
                        <label for="email">Email Address <span class="req">*</span></label>
                        <input type="email" name="email" id="email" placeholder="student@university.edu" autocomplete="email" required>
                        <span class="error-text">Enter a valid email address.</span>
                    </div>

                    <div class="field" data-field="mobile">
                        <label for="mobile">
                            <span>Mobile Number <span class="req">*</span></span>
                            <span class="field-hint">10 digits</span>
                        </label>
                        <input type="tel" name="mobile" id="mobile" pattern="[0-9]{10}" maxlength="10" inputmode="numeric" placeholder="9876543210" autocomplete="tel" required>
                        <span class="error-text">Enter a valid 10-digit mobile number.</span>
                    </div>

                    <div class="field field-full" data-field="address">
                        <label for="address">Street Address <span class="req">*</span></label>
                        <input type="text" name="address" id="address" placeholder="House / Flat No., Street, Locality" autocomplete="street-address" required>
                        <span class="error-text">Enter your street address.</span>
                    </div>

                    <div class="field" data-field="city">
                        <label for="city">City <span class="req">*</span></label>
                        <input type="text" name="city" id="city" placeholder="e.g. Bengaluru" autocomplete="address-level2" required>
                        <span class="error-text">Enter your city.</span>
                    </div>

                    <div class="field" data-field="state">
                        <label for="state">State / Province <span class="req">*</span></label>
                        <input type="text" name="state" id="state" placeholder="e.g. Karnataka" autocomplete="address-level1" required>
                        <span class="error-text">Enter your state or province.</span>
                    </div>

                    <div class="field" data-field="postal_code">
                        <label for="postalCode">PIN / Postal Code <span class="req">*</span></label>
                        <input type="text" name="postal_code" id="postalCode" placeholder="e.g. 560001" maxlength="10" inputmode="numeric" autocomplete="postal-code" required>
                        <span class="error-text">Enter your PIN / postal code.</span>
                    </div>

                    <div class="field" data-field="country">
                        <label for="country">Country <span class="req">*</span></label>
                        <select name="country" id="country" required>
                            <option value="">Select Country</option>
                            <option value="India" selected>India</option>
                            <option value="United States">United States</option>
                            <option value="United Kingdom">United Kingdom</option>
                            <option value="Canada">Canada</option>
                            <option value="Australia">Australia</option>
                            <option value="Other">Other</option>
                        </select>
                        <span class="error-text">Select your country.</span>
                    </div>
                </div>
            </fieldset>

            <!-- Section 3: Academic & Program Details -->
            <fieldset class="form-section" id="section-academic">
                <div class="section-head">
                    <div>
                        <h2 class="section-title">Academic &amp; Program Details</h2>
                        <p class="section-sub">Your enrolled program, semester, and technical interests</p>
                    </div>
                    <span class="section-tag">Step 03</span>
                </div>

                <div class="form-grid">
                    <div class="field" data-field="course">
                        <label for="course">Course / Program <span class="req">*</span></label>
                        <select name="course" id="course" required>
                            <option value="">Select Course</option>
                            <option value="CSE">CSE — Computer Science</option>
                            <option value="AIML">AIML — AI &amp; Machine Learning</option>
                            <option value="ECE">ECE — Electronics &amp; Comm.</option>
                            <option value="ISE">ISE — Information Science</option>
                            <option value="BCA">BCA — Computer Applications</option>
                            <option value="MCA">MCA — Master of Computer Apps</option>
                        </select>
                        <span class="error-text">Select your course.</span>
                    </div>

                    <div class="field" data-field="semester">
                        <label for="semester">Semester <span class="req">*</span></label>
                        <select name="semester" id="semester" required>
                            <option value="">Select Semester</option>
                            <option value="1st">1st Semester</option>
                            <option value="2nd">2nd Semester</option>
                            <option value="3rd">3rd Semester</option>
                            <option value="4th">4th Semester</option>
                            <option value="5th">5th Semester</option>
                            <option value="6th">6th Semester</option>
                            <option value="7th">7th Semester</option>
                            <option value="8th">8th Semester</option>
                        </select>
                        <span class="error-text">Select your semester.</span>
                    </div>

                    <div class="field field-full" data-field="qualification">
                        <label for="qualification">Highest Qualification <span class="req">*</span></label>
                        <select name="qualification" id="qualification" required>
                            <option value="">Select Qualification</option>
                            <option value="High School / 12th Grade">High School / 12th Grade</option>
                            <option value="Diploma">Diploma</option>
                            <option value="Undergraduate Degree">Undergraduate Degree</option>
                            <option value="Postgraduate Degree">Postgraduate Degree</option>
                        </select>
                        <span class="error-text">Select your highest qualification.</span>
                    </div>

                    <div class="field field-full">
                        <span class="field-label">
                            <span>Areas of Interest</span>
                            <span class="field-hint">Optional — select all that apply</span>
                        </span>
                        <div class="checkbox-grid">
                            <label class="check-pill">
                                <input type="checkbox" name="interests[]" value="Web Development">
                                <span>Web Development</span>
                            </label>
                            <label class="check-pill">
                                <input type="checkbox" name="interests[]" value="App Development">
                                <span>App Development</span>
                            </label>
                            <label class="check-pill">
                                <input type="checkbox" name="interests[]" value="AI & Machine Learning">
                                <span>AI &amp; Machine Learning</span>
                            </label>
                            <label class="check-pill">
                                <input type="checkbox" name="interests[]" value="Data Science">
                                <span>Data Science</span>
                            </label>
                            <label class="check-pill">
                                <input type="checkbox" name="interests[]" value="Cloud Computing">
                                <span>Cloud Computing</span>
                            </label>
                            <label class="check-pill">
                                <input type="checkbox" name="interests[]" value="Cybersecurity">
                                <span>Cybersecurity</span>
                            </label>
                            <label class="check-pill">
                                <input type="checkbox" name="interests[]" value="UI/UX Design">
                                <span>UI/UX Design</span>
                            </label>
                        </div>
                    </div>

                    <div class="field field-full">
                        <label for="notes">
                            <span>Additional Notes</span>
                            <span class="field-hint">Optional</span>
                        </label>
                        <textarea name="notes" id="notes" maxlength="400" placeholder="Share any relevant background, goals, or remarks (max 400 characters)..."></textarea>
                        <div class="field-meta">
                            <span>Optional statement</span>
                            <span id="notesCount">0 / 400</span>
                        </div>
                    </div>
                </div>
            </fieldset>

            <!-- Declaration -->
            <div class="declaration-box" data-field="declaration">
                <label class="declaration-label">
                    <input type="checkbox" id="declaration" name="declaration" value="Agreed" required>
                    <span>I confirm that the information provided above is accurate and complete to the best of my knowledge. <span class="req">*</span></span>
                </label>
                <span class="error-text">Please confirm the declaration before submitting.</span>
            </div>

            <div class="actions-bar">
                <button type="reset" class="btn btn-ghost-danger">Clear Form</button>
                <button type="submit" class="btn btn-primary">Submit Registration</button>
            </div>

        </form>
    </main>
</div>

</body>
</html>
