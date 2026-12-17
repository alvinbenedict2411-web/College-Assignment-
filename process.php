<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $firstName = htmlspecialchars(trim($_POST["first_name"] ?? ""));
    $lastName = htmlspecialchars(trim($_POST["last_name"] ?? ""));
    $fullName = trim($firstName . " " . $lastName);
    $usn = htmlspecialchars(trim($_POST["usn"] ?? ""));
    $rawDob = trim($_POST["dob"] ?? "");
    $dobObj = DateTime::createFromFormat("Y-m-d", $rawDob);
    $dob = $dobObj ? $dobObj->format("d M Y") : htmlspecialchars($rawDob);
    $gender = htmlspecialchars(trim($_POST["gender"] ?? ""));

    $email = htmlspecialchars(trim($_POST["email"] ?? ""));
    $mobile = htmlspecialchars(trim($_POST["mobile"] ?? ""));
    $address = htmlspecialchars(trim($_POST["address"] ?? ""));
    $city = htmlspecialchars(trim($_POST["city"] ?? ""));
    $state = htmlspecialchars(trim($_POST["state"] ?? ""));
    $postalCode = htmlspecialchars(trim($_POST["postal_code"] ?? ""));
    $country = htmlspecialchars(trim($_POST["country"] ?? ""));

    $course = htmlspecialchars(trim($_POST["course"] ?? ""));
    $semester = htmlspecialchars(trim($_POST["semester"] ?? ""));
    $qualification = htmlspecialchars(trim($_POST["qualification"] ?? ""));
    $notes = nl2br(htmlspecialchars(trim($_POST["notes"] ?? "")));

    $rawInterests = $_POST["interests"] ?? [];
    $interests = [];
    if (is_array($rawInterests)) {
        foreach ($rawInterests as $item) {
            $cleaned = htmlspecialchars(trim((string)$item));
            if ($cleaned !== "") {
                $interests[] = $cleaned;
            }
        }
    }

} else {
    header("Location: index.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Confirmed — <?php echo $usn !== "" ? $usn : $fullName; ?></title>
    <link rel="stylesheet" href="style.css">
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

            <div class="verified-badge">
                <span class="verified-dot" aria-hidden="true"></span>
                <svg class="check-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
                <span>Submission Verified</span>
            </div>

            <h1 class="rail-title">Enrollment confirmed.</h1>
            <p class="rail-desc">
                Your registration record for <strong><?php echo $course; ?></strong> (<?php echo $semester; ?> semester) is ready. Print or save a copy for your records.
            </p>
        </div>

        <div class="progress-box">
            <div class="progress-head">
                <span>Completion</span>
                <span class="progress-count">100%</span>
            </div>
            <div class="progress-track" aria-hidden="true">
                <div class="progress-fill" style="width: 100%;"></div>
            </div>
        </div>
    </aside>

    <main class="canvas-main">

        <!-- Section 1: Personal Information -->
        <section class="form-section">
            <div class="section-head">
                <div>
                    <h2 class="section-title">Personal Information</h2>
                    <p class="section-sub">Recorded student identity details</p>
                </div>
                <span class="section-tag">Step 01</span>
            </div>

            <div class="summary-grid">
                <div class="summary-item">
                    <div class="summary-label">Full Name</div>
                    <div class="summary-value"><?php echo $fullName; ?></div>
                </div>

                <div class="summary-item">
                    <div class="summary-label">USN</div>
                    <div class="summary-value"><?php echo $usn; ?></div>
                </div>

                <div class="summary-item">
                    <div class="summary-label">Date of Birth</div>
                    <div class="summary-value"><?php echo $dob; ?></div>
                </div>

                <div class="summary-item">
                    <div class="summary-label">Gender</div>
                    <div class="summary-value"><?php echo $gender; ?></div>
                </div>
            </div>
        </section>

        <!-- Section 2: Contact & Address Details -->
        <section class="form-section">
            <div class="section-head">
                <div>
                    <h2 class="section-title">Contact &amp; Address Details</h2>
                    <p class="section-sub">Verified contact and location info</p>
                </div>
                <span class="section-tag">Step 02</span>
            </div>

            <div class="summary-grid">
                <div class="summary-item">
                    <div class="summary-label">Email Address</div>
                    <div class="summary-value"><?php echo $email; ?></div>
                </div>

                <div class="summary-item">
                    <div class="summary-label">Mobile Number</div>
                    <div class="summary-value"><?php echo $mobile; ?></div>
                </div>

                <div class="summary-item summary-item-full">
                    <div class="summary-label">Street Address</div>
                    <div class="summary-value"><?php echo $address; ?></div>
                </div>

                <div class="summary-item">
                    <div class="summary-label">City</div>
                    <div class="summary-value"><?php echo $city; ?></div>
                </div>

                <div class="summary-item">
                    <div class="summary-label">State / Province</div>
                    <div class="summary-value"><?php echo $state; ?></div>
                </div>

                <div class="summary-item">
                    <div class="summary-label">PIN / Postal Code</div>
                    <div class="summary-value"><?php echo $postalCode; ?></div>
                </div>

                <div class="summary-item">
                    <div class="summary-label">Country</div>
                    <div class="summary-value"><?php echo $country; ?></div>
                </div>
            </div>
        </section>

        <!-- Section 3: Academic & Program Details -->
        <section class="form-section">
            <div class="section-head">
                <div>
                    <h2 class="section-title">Academic &amp; Program Details</h2>
                    <p class="section-sub">Program enrollment and background</p>
                </div>
                <span class="section-tag">Step 03</span>
            </div>

            <div class="summary-grid">
                <div class="summary-item">
                    <div class="summary-label">Course / Program</div>
                    <div class="summary-value"><?php echo $course; ?></div>
                </div>

                <div class="summary-item">
                    <div class="summary-label">Semester</div>
                    <div class="summary-value"><?php echo $semester; ?></div>
                </div>

                <div class="summary-item summary-item-full">
                    <div class="summary-label">Highest Qualification</div>
                    <div class="summary-value"><?php echo $qualification; ?></div>
                </div>

                <?php if (!empty($interests)) : ?>
                <div class="summary-item summary-item-full">
                    <div class="summary-label">Areas of Interest</div>
                    <div class="tag-list">
                        <?php foreach ($interests as $interest) : ?>
                            <span class="tag-chip"><?php echo $interest; ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($notes !== "") : ?>
                <div class="summary-item summary-item-full">
                    <div class="summary-label">Additional Notes</div>
                    <div class="summary-value"><?php echo $notes; ?></div>
                </div>
                <?php endif; ?>
            </div>
        </section>

        <div class="actions-bar">
            <button type="button" class="btn btn-secondary" onclick="window.print()">Print Receipt</button>
            <button type="button" class="btn btn-primary" onclick="window.location.href='index.php'">Register Another Student</button>
        </div>

    </main>
</div>

</body>
</html>
