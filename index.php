<?php
// Viranjana - Aurora Institute Editorial Admissions Sheet
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aurora Institute — Student Admissions Form</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
    <div class="page-frame">
        <aside class="sidebar">
            <div class="crest">AI</div>
            <h2 class="inst-name">Aurora Institute of Technology</h2>
            <p class="inst-sub">Office of Academic Affairs</p>

            <hr class="gold-rule">

            <h3>Before You Submit</h3>
            <ul class="checklist">
                <li>Use your exact name as on records.</li>
                <li>Enter USN in uppercase letters.</li>
                <li>Double-check email &amp; 10-digit mobile.</li>
                <li>Review the summary before confirming.</li>
            </ul>

            <div class="side-foot">
                <p><strong>Academic Session:</strong> 2026–2027</p>
                <p><strong>Designed by:</strong> Viranjana</p>
            </div>
        </aside>

        <section class="sheet">
            <div class="sheet-head">
                <p class="kicker">OFFICIAL ENROLLMENT SHEET</p>
                <h1>Student Registration Form</h1>
            </div>

            <form action="process.php" method="POST" id="auroraForm" novalidate>
                <fieldset>
                    <legend>I. Personal Particulars</legend>
                    <div class="two-col">
                        <div class="field">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" placeholder="As per SSLC marks card" required>
                        </div>
                        <div class="field">
                            <label for="usn">University Seat Number (USN) *</label>
                            <input type="text" id="usn" name="usn" placeholder="1AT23CS088" maxlength="12" required>
                        </div>
                        <div class="field">
                            <label for="dob">Date of Birth *</label>
                            <input type="date" id="dob" name="dob" required>
                        </div>
                        <div class="field">
                            <label for="blood">Blood Group *</label>
                            <select id="blood" name="blood" required>
                                <option value="">Select Group</option>
                                <option>A+</option><option>A-</option>
                                <option>B+</option><option>B-</option>
                                <option>O+</option><option>O-</option>
                                <option>AB+</option><option>AB-</option>
                            </select>
                        </div>
                    </div>

                    <div class="field">
                        <label>Gender *</label>
                        <div class="gender-line">
                            <label><input type="radio" name="gender" value="Female" required> Female</label>
                            <label><input type="radio" name="gender" value="Male"> Male</label>
                            <label><input type="radio" name="gender" value="Other"> Other</label>
                        </div>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>II. Correspondence Details</legend>
                    <div class="two-col">
                        <div class="field">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" placeholder="student@aurora.edu" required>
                        </div>
                        <div class="field">
                            <label for="mobile">Mobile Number *</label>
                            <input type="tel" id="mobile" name="mobile" placeholder="10-digit number" maxlength="10" required>
                        </div>
                    </div>
                    <div class="field">
                        <label for="address">Mailing Address *</label>
                        <textarea id="address" name="address" rows="2" placeholder="Street, Locality, City, State &amp; PIN" required></textarea>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>III. Programme Selection</legend>
                    <div class="three-col">
                        <div class="field">
                            <label for="course">Programme *</label>
                            <select id="course" name="course" required>
                                <option value="">Select</option>
                                <option value="CSE">B.E. — CSE</option>
                                <option value="AIML">B.E. — AIML</option>
                                <option value="ISE">B.E. — ISE</option>
                                <option value="ECE">B.E. — ECE</option>
                            </select>
                        </div>
                        <div class="field">
                            <label for="semester">Semester *</label>
                            <select id="semester" name="semester" required>
                                <option value="">Select</option>
                                <?php for ($i = 1; $i <= 8; $i++): ?>
                                    <?php $suf = $i === 1 ? 'st' : ($i === 2 ? 'nd' : ($i === 3 ? 'rd' : 'th')); ?>
                                    <option value="<?= $i . $suf ?>"><?= $i . $suf ?> Semester</option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="field">
                            <label for="club">Preferred Club *</label>
                            <select id="club" name="club" required>
                                <option value="">Select</option>
                                <option value="Cultural">Cultural</option>
                                <option value="Literary">Literary</option>
                                <option value="Coding">Coding</option>
                                <option value="Sports">Sports</option>
                                <option value="NSS">NSS</option>
                            </select>
                        </div>
                    </div>
                </fieldset>

                <p class="form-msg" id="formMsg"></p>

                <!-- Pre-submit Review Box -->
                <div class="review-box" id="reviewBox" hidden>
                    <h3>Review Your Application</h3>
                    <div id="reviewContent" class="review-grid"></div>
                    <div class="review-actions">
                        <button type="button" class="btn-secondary" id="editBtn">Edit Details</button>
                        <button type="submit" class="btn-maroon">Confirm &amp; Submit</button>
                    </div>
                </div>

                <div class="sheet-actions" id="initialActions">
                    <button type="reset" class="btn-secondary">Clear Sheet</button>
                    <button type="button" class="btn-maroon" id="reviewBtn">Review Application &rarr;</button>
                </div>
            </form>
        </section>
    </div>
</body>
</html>
