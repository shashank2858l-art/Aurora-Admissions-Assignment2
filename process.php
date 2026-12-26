<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

function clean(string $v): string {
    return htmlspecialchars(trim($v), ENT_QUOTES, 'UTF-8');
}

date_default_timezone_set('Asia/Kolkata');

$name     = clean($_POST["name"] ?? "");
$usn      = strtoupper(clean($_POST["usn"] ?? ""));
$dob      = clean($_POST["dob"] ?? "");
$blood    = clean($_POST["blood"] ?? "");
$gender   = clean($_POST["gender"] ?? "");
$email    = clean($_POST["email"] ?? "");
$mobile   = clean($_POST["mobile"] ?? "");
$address  = clean($_POST["address"] ?? "");
$course   = clean($_POST["course"] ?? "");
$semester = clean($_POST["semester"] ?? "");
$club     = clean($_POST["club"] ?? "");

$slipNo = 'AIT/2026/' . strtoupper(substr(hash('crc32b', $usn . microtime()), 0, 5));
$today  = date('d F Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Slip — <?= $slipNo ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="slip-wrap">
        <article class="slip">
            <header class="slip-head">
                <div class="crest small">AI</div>
                <div>
                    <p class="kicker">OFFICIAL ACKNOWLEDGMENT SLIP</p>
                    <h1>Aurora Institute of Technology</h1>
                    <p class="slip-meta">Receipt No: <strong><?= $slipNo ?></strong> &nbsp;|&nbsp; Date: <strong><?= $today ?></strong></p>
                </div>
            </header>

            <p class="slip-lead">
                This certifies that the following student registration particulars have been submitted for the Academic Session 2026–2027.
            </p>

            <table class="slip-table">
                <tr><th>Full Name</th><td><?= $name ?></td><th>USN</th><td><?= $usn ?></td></tr>
                <tr><th>Date of Birth</th><td><?= $dob ?></td><th>Blood Group</th><td><?= $blood ?></td></tr>
                <tr><th>Gender</th><td><?= $gender ?></td><th>Preferred Club</th><td><?= $club ?></td></tr>
                <tr><th>Programme</th><td><?= $course ?></td><th>Semester</th><td><?= $semester ?></td></tr>
                <tr><th>Email</th><td><?= $email ?></td><th>Mobile</th><td><?= $mobile ?></td></tr>
                <tr><th>Mailing Address</th><td colspan="3"><?= $address ?></td></tr>
            </table>

            <div class="signatures">
                <div><span>_______________________</span><p>Student Signature</p></div>
                <div><span>_______________________</span><p>Academic Registrar</p></div>
            </div>
        </article>

        <div class="slip-actions no-print">
            <a href="index.php" class="btn-secondary link-btn">&larr; Back to Form</a>
            <button onclick="window.print()" class="btn-maroon">Print Official Slip</button>
        </div>
    </div>
</body>
</html>
