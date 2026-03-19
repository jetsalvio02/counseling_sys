<?php
require_once dirname(dirname(__DIR__)) . "/../config/db.php";
require_once dirname(dirname(__DIR__)) . "/../config/constants.php";
require_once dirname(dirname(__DIR__)) . "/../config/helper.php";


// Validate referral ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("<h3 style='color:red;'>Invalid referral ID.</h3>");
}

if (isset($_GET['autoprint']) && $_GET['autoprint'] === 'true') {
    echo "<script>window.onload = function() { window.print(); }</script>";
}

$id = intval($_GET['id']);

try {
    $query = "
    SELECT 
        referrals.id AS REFERRAL_ID,
        referrals.student_id AS STUDENT_ID,
        
        -- Grade & Level
        referrals.grade,
        referrals.level,
        CONCAT(referrals.grade, '-', referrals.level) AS GRADE_LEVEL,

        -- Personal Data
        personal_data.id AS PERSONAL_DATA_ID,
        personal_data.first_name,
        personal_data.middle_name,
        personal_data.last_name,
        personal_data.sex,
        personal_data.age,
        personal_data.present_address,
        personal_data.contact_no AS STUDENT_CONTACT,
        personal_data.dob,
        personal_data.religion,

        -- Family Background
        family_background.id AS FAMILY_BACKGROUND_ID,
        family_background.guardian_name,
        family_background.guardian_contact_no,
        family_background.parent_status,
        family_background.living_with,

        -- Referral Information
        referrals.reasons,
        referrals.initial_actions,
        referrals.student_agreement,
        referrals.guardian_name,
        referrals.guardian_contact_no,
        referrals.designation,
        referrals.date_submitted,
        referrals.reffered_by,
        referrals.contact_no,

        -- Referred By (User Table)
        users.full_name AS REFERRED_BY_NAME

    FROM referrals
    LEFT JOIN student_inventory 
        ON referrals.student_id = student_inventory.id
    LEFT JOIN personal_data 
        ON student_inventory.personal_id = personal_data.id
    LEFT JOIN family_background 
        ON student_inventory.family_background_id = family_background.id
    LEFT JOIN users 
        ON referrals.reffered_by = users.user_id
    
    WHERE referrals.id = :id
    LIMIT 1
";

    $stmt = $conn->prepare($query);
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();

    // Fetch record
    $referral = $stmt->fetch(PDO::FETCH_ASSOC);

    // var_dump($referral);

    // Check if referral exists
    if (!$referral) {
        echo "<h3 style='color:red;'>Referral record not found.</h3>";
        exit;
    }
} catch (PDOException $e) {
    echo "<h3 style='color:red;'>Database error:</h3> " . htmlspecialchars($e->getMessage());
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Counseling Referral Acknowledgement Form</title>
    <?php include APPROOT . "/counselor/partials/html.head.php"; ?>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/pages/referrals.css">
    <style>
        @page {
            size: A4 portrait;
            margin: 0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            background-color: #f5f5f5;
        }

        .page {
            width: 270mm;
            min-height: 297mm;
            background-color: white;
            margin: 0 auto;
            padding: 60px 70px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .header {
            text-align: center;
            margin-bottom: 50px;
        }

        .header h1 {
            font-size: 16px;
            letter-spacing: 2px;
        }

        .header h2 {
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 3px;
        }

        .field-group {
            margin-bottom: 25px;
            font-size: 14px;
        }

        .field-label {
            display: inline-block;
            font-weight: bold;
        }

        .field-value {
            display: inline-block;
            border-bottom: 1px solid #666;
            min-width: 250px;
            padding: 0 5px;
        }

        .confirmation-text {
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 10px;
        }

        .confirmation-line {
            border-bottom: 1px solid #666;
            display: inline-block;
            min-width: 300px;
        }

        .confirmation-line-date {
            border-bottom: 1px solid #666;
            display: inline-block;
            min-width: 200px;
        }

        .checklist-title {
            font-size: 14px;
            font-weight: bold;
            margin: 40px 0 20px 0;
        }

        .checklist {
            margin-left: 60px;
        }

        .checklist-item {
            margin-bottom: 8px;
            display: flex;
            font-size: 14px;
        }

        .checkbox {
            width: 18px;
            height: 18px;
            border: 1px solid #666;
            margin-right: 10px;
        }

        .closing {
            margin-top: 50px;
            font-size: 14px;
        }

        .signature-section {
            margin-top: 60px;
        }

        .signature-line {
            border-bottom: 1px solid #666;
            width: 400px;
            margin-bottom: 5px;
        }

        .signature-label {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        @page {
            size: A4 portrait;
        }
    </style>
    <?php include APPROOT . "/counselor/partials/navbar.php"; ?>
    <?php include APPROOT . "/counselor/partials/sidebar.php"; ?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <section class="content pt-3">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 referral-form">
                    <div class="header">
                        <div class="logo-header">
                            <img src="<?php echo BASE_URL; ?>/assets/dist/img/logo.svg" alt="Logo">
                            <h2>Immaculate Conception Academy of Dancalan, Inc.</h2>
                        </div>
                        <h3>Dancalan, Ilog, Negros Occidental</h3>
                        <h3>Guidance Office</h3>
                        <h2 class="title">Guidance Counseling Referral Form</h2>
                    </div>

                    <div class="section">
                        <p style="font-weight: 400;">
                            Name of Student:
                            <span style="text-decoration: underline;">
                                <?= htmlspecialchars($referral['first_name'] . ' ' . $referral['middle_name'] . ' ' . $referral['last_name']); ?>
                            </span>
                        </p>
                        <p style="font-weight: 400;">
                            Grade and Level:
                            <span style="text-decoration: underline;"><?= htmlspecialchars($referral['GRADE_LEVEL']) ?></span>
                        </p>
                        <p style="font-weight: 400;">
                            Gender:
                            <span style="text-decoration: underline;"><?= htmlspecialchars($referral['sex']) ?></span>
                        </p>
                        <p style="font-weight: 400;">
                            Date of Referral:
                            <span style="text-decoration: underline;">
                                <?= htmlspecialchars(date("F j, Y", strtotime($referral['date_submitted']))) ?>
                            </span>
                        </p>
                    </div>

                    <div class="section">
                        <label>Reason/s for Referral:</label>
                        <div class="textarea">
                            <?= nl2br(htmlspecialchars($referral['reasons'])) ?>
                        </div>
                    </div>

                    <div class="section">
                        <label>Initial Actions Taken:</label>
                        <div class="textarea">
                            <?= nl2br(htmlspecialchars($referral['initial_actions'])) ?>
                        </div>
                    </div>

                    <div class="section">
                        <p style="font-weight: 400;">
                            Did the Student agree to be referred to GCO:
                            <span style="font-weight: 400;">
                                <?php if ($referral['student_agreement'] == 1 || strtolower($referral['student_agreement']) == 'yes'): ?>
                                    [✓] YES [ ] NO
                                <?php else: ?>
                                    [ ] YES [✓] NO
                                <?php endif; ?>
                            </span>
                        </p>
                        <p style="font-weight: 400;">
                            Parent/Guardian's Name:
                            <span style="text-decoration: underline; font-weight: 400;">
                                <?= htmlspecialchars($referral['guardian_name'] ?? 'N/A') ?>
                            </span>
                        </p>
                        <p style="font-weight: 400;">
                            Parent/Guardian's Contact Number:
                            <span style="text-decoration: underline; font-weight: 400;">
                                <?= htmlspecialchars($referral['guardian_contact_no'] ?? 'N/A') ?>
                            </span>
                        </p>
                        <p style="font-weight: 400;">
                            Referred by:
                            <span style="text-decoration: underline;">
                                <?= htmlspecialchars($referral['REFERRED_BY_NAME'] ?? 'N/A') ?>
                            </span>
                        </p>
                        <p>
                            Designation:
                            <span style="text-decoration: underline;"><?= htmlspecialchars($referral['designation'] ?? 'N/A') ?></span>
                        </p>
                        <p>
                            Contact Number:
                            <span style="text-decoration: underline;"><?= htmlspecialchars($referral['contact_no'] ?? 'N/A') ?></span>
                        </p>
                    </div>

                    <hr>

                    <div class="header">
                        <h2 class="title">Guidance Referral Acknowledgement Form</h2>
                    </div>

                    <div class="section">
                        <p>
                            To:
                            <span style="text-decoration: underline;"><?= htmlspecialchars($referral['REFERRED_BY_NAME'] ?? 'N/A') ?></span>
                            (Referring Person/Unit)
                        </p>
                        <p>
                            Designation/Department:
                            <span style="text-decoration: underline;"><?= htmlspecialchars($referral['designation'] ?? 'N/A') ?></span>
                        </p>
                        <p>
                            This is to confirm that
                            <span style="text-decoration: underline;">
                                <?= htmlspecialchars($referral['first_name'] . ' ' . $referral['middle_name'] . ' ' . $referral['last_name']); ?>
                            </span>
                            whom you referred to us on
                            <span style="text-decoration: underline;">
                                <?= htmlspecialchars(date("F j, Y", strtotime($referral['date_submitted']))) ?>
                            </span>
                            had started his/her session and is being attended by
                            <span style="text-decoration: underline;">_______________________</span>.
                        </p>
                    </div>

                    <div class="section">
                        <p style="font-weight: 500;">KINDLY REFER TO THE CHECKLIST BELOW ON THE STATUS OF THE CASE AT HAND.</p>
                        <div class="checkbox-list">
                            <?php
                            // Use the REFERRAL_ID from fetched data
                            $referral_id = $referral['REFERRAL_ID'];

                            $ack_query = "SELECT * FROM acknowledgement WHERE referral_id = :referral_id LIMIT 1";
                            $ack_stmt = $conn->prepare($ack_query);
                            $ack_stmt->bindParam(':referral_id', $referral_id, PDO::PARAM_INT);
                            $ack_stmt->execute();
                            $acknowledgement = $ack_stmt->fetch(PDO::FETCH_ASSOC);

                            // Decode the case_status JSON array
                            $case_statuses = [];
                            if ($acknowledgement && isset($acknowledgement['case_status'])) {
                                $case_statuses = json_decode($acknowledgement['case_status'], true);
                                if (!is_array($case_statuses)) {
                                    $case_statuses = [];
                                }
                            }

                            // Helper function to check if status is selected
                            function isStatusChecked($status, $case_statuses)
                            {
                                return in_array($status, $case_statuses);
                            }
                            ?>

                            <p><?= isStatusChecked('Closed at intake interview', $case_statuses) ? '[✓]' : '[ ]'; ?> Closed at intake interview</p>
                            <p><?= isStatusChecked('For Counseling', $case_statuses) ? '[✓]' : '[ ]'; ?> For Counseling</p>
                            <p><?= isStatusChecked('Counseling sessions are on-going', $case_statuses) ? '[✓]' : '[ ]'; ?> Counseling sessions are on-going</p>
                            <p><?= isStatusChecked('Parent/Guardian Conference Conducted', $case_statuses) ? '[✓]' : '[ ]'; ?> Parent/Guardian Conference Conducted</p>
                            <p><?= isStatusChecked('Sessions Complete / Case Terminated', $case_statuses) ? '[✓]' : '[ ]'; ?> Sessions Complete / Case Terminated</p>
                            <p><?= isStatusChecked('Student did not show up', $case_statuses) ? '[✓]' : '[ ]'; ?> Student did not show up</p>
                            <p><?= isStatusChecked('Under Monitoring', $case_statuses) ? '[✓]' : '[ ]'; ?> Under Monitoring</p>

                            <p>
                                [ ] Number of follow up made by the Counselor:
                                <span style="font-weight: 400;">
                                    <?= $acknowledgement && !empty($acknowledgement['follow_ups']) ? htmlspecialchars($acknowledgement['follow_ups']) : '_________'; ?>
                                </span>
                            </p>
                            <p>
                                [ ] Referred to
                                <span style="font-weight: 400;">
                                    <?= $acknowledgement && !empty($acknowledgement['referred_to']) ? htmlspecialchars($acknowledgement['referred_to']) : '____________________________'; ?>
                                </span>
                            </p>
                        </div>
                    </div>

                    <div class="footer">
                        <p class="mb-0">Thank you.<br>Always for the welfare of students</p>

                        <div class="signature mt-2">
                            <p class="underline mb-0" style="width: 320px;"></p>
                            <p class="mt-0"><strong>Attending Guidance Counselor</strong></p>
                            <p class="mt-0" style="font-weight: 500;">
                                Date:
                                <span><?= date('Y-m-d'); ?></span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include APPROOT . "/counselor/partials/html.footer.php"; ?>
</body>

<!-- <center>
    <div class="print-button-container">
        <button class="print-button" onclick="window.print()">
            <i class="fas fa-print"></i> Print Consent Form
        </button>
    </div>
</center> -->

</html>