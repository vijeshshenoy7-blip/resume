<?php
function clean($value) {
    return htmlspecialchars(trim((string)$value), ENT_QUOTES, 'UTF-8');
}

$submitted = ($_SERVER["REQUEST_METHOD"] === "POST");
$data = [
    "full_name" => "",
    "email" => "",
    "phone" => "",
    "dob" => "",
    "gender" => "",
    "course" => "",
    "address" => ""
];
$errors = [];

if ($submitted) {
    foreach ($data as $key => $value) {
        $data[$key] = trim($_POST[$key] ?? "");
    }

    if ($data["full_name"] === "") $errors[] = "Full name is required.";
    if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) $errors[] = "Enter a valid email address.";
    if (!preg_match('/^[0-9]{10}$/', $data["phone"])) $errors[] = "Enter a valid 10-digit phone number.";
    if ($data["dob"] === "") $errors[] = "Date of birth is required.";
    if (!in_array($data["gender"], ["Male", "Female", "Other"], true)) $errors[] = "Select a valid gender.";
    if ($data["course"] === "") $errors[] = "Please select a course.";
    if ($data["address"] === "") $errors[] = "Address is required.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Student Registration</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js" defer></script>
</head>
<body>
<div class="ambient ambient-one"></div>
<div class="ambient ambient-two"></div>
<main class="container">
    <section class="form-card">
        <div class="heading">
            <span class="eyebrow">ONLINE APPLICATION</span>
            <h1>Student Registration</h1>
            <p>Complete the form below to submit your application.</p>
        </div>

        <?php if ($submitted && !$errors): ?>
            <section class="success-card" aria-live="polite">
                <div class="success-icon">✓</div>
                <div class="document-header">
                    <span class="document-kicker">APPLICATION RECEIPT</span>
                    <h2>Application submitted successfully!</h2>
                    <p class="success-note">Your registration details are listed below.</p>
                </div>
                <div class="document-meta"><span>STUDENT REGISTRATION</span><span>SUBMISSION CONFIRMATION</span></div>
                <div class="details">
                    <div><span>Full name</span><strong><?= clean($data["full_name"]) ?></strong></div>
                    <div><span>Email</span><strong><?= clean($data["email"]) ?></strong></div>
                    <div><span>Phone</span><strong><?= clean($data["phone"]) ?></strong></div>
                    <div><span>Date of birth</span><strong><?= clean($data["dob"]) ?></strong></div>
                    <div><span>Gender</span><strong><?= clean($data["gender"]) ?></strong></div>
                    <div><span>Selected course</span><strong><?= clean($data["course"]) ?></strong></div>
                    <div class="address-row"><span>Address</span><strong><?= nl2br(clean($data["address"])) ?></strong></div>
                </div>
                <button class="primary-btn print-btn" type="button" onclick="window.print()"><span class="button-icon">▤</span> Print / Save as PDF</button>
                <a class="reset-link" href="index.php">Submit another application</a>
            </section>
        <?php else: ?>
            <?php if ($errors): ?>
                <div class="error-box" role="alert">
                    <strong>Please correct the following:</strong>
                    <ul><?php foreach ($errors as $error): ?><li><?= clean($error) ?></li><?php endforeach; ?></ul>
                </div>
            <?php endif; ?>

            <form id="registrationForm" method="POST" action="index.php" novalidate>
                <div class="field">
                    <label for="full_name">Full name</label>
                    <input type="text" id="full_name" name="full_name" placeholder="Enter your full name" value="<?= clean($data["full_name"]) ?>">
                    <small class="field-error"></small>
                </div>
                <div class="two-columns">
                    <div class="field">
                        <label for="email">Email address</label>
                        <input type="email" id="email" name="email" placeholder="you@example.com" value="<?= clean($data["email"]) ?>">
                        <small class="field-error"></small>
                    </div>
                    <div class="field">
                        <label for="phone">Phone number</label>
                        <input type="tel" id="phone" name="phone" maxlength="10" placeholder="10-digit number" value="<?= clean($data["phone"]) ?>">
                        <small class="field-error"></small>
                    </div>
                </div>
                <div class="two-columns">
                    <div class="field">
                        <label for="dob">Date of birth</label>
                        <input type="date" id="dob" name="dob" value="<?= clean($data["dob"]) ?>">
                        <small class="field-error"></small>
                    </div>
                    <div class="field">
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender">
                            <option value="">Choose an option</option>
                            <?php foreach (["Male", "Female", "Other"] as $gender): ?>
                                <option value="<?= $gender ?>" <?= $data["gender"] === $gender ? "selected" : "" ?>><?= $gender ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="field-error"></small>
                    </div>
                </div>
                <div class="field">
                    <label for="course">Course applying for</label>
                    <select id="course" name="course">
                        <option value="">Select a course</option>
                        <?php foreach (["Computer Science", "Information Science", "Electronics and Communication", "Mechanical Engineering", "Business Administration"] as $course): ?>
                            <option value="<?= $course ?>" <?= $data["course"] === $course ? "selected" : "" ?>><?= $course ?></option>
                        <?php endforeach; ?>
                    </select>
                    <small class="field-error"></small>
                </div>
                <div class="field">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" rows="3" placeholder="Enter your full address"><?= clean($data["address"]) ?></textarea>
                    <small class="field-error"></small>
                </div>
                <button class="primary-btn" type="submit">Submit application <span>→</span></button>
                <p class="form-footnote">Your information will be displayed after successful submission.</p>
            </form>
        <?php endif; ?>
    </section>
    <footer>Student Registration Portal · Programming Assignment 2</footer>
</main>
</body>
</html>
