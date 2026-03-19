<?php
require_once dirname(dirname(__DIR__)) . "/../config/db.php";
require_once dirname(dirname(__DIR__)) . "/../config/constants.php";
require_once dirname(dirname(__DIR__)) . "/../config/helper.php";

// Check if the session ID is present in the URL
if (!isset($_GET['id'])) {
    die("<h3 style='color:red;'>Invalid session ID.</h3>");
}

if (isset($_GET['autoprint']) && $_GET['autoprint'] === 'true') {
    echo "<script>window.onload = function() { window.print(); }</script>";
}

$id = intval($_GET['id']);

try {
    // Fetch session summary with related data
    $stmt = $conn->prepare("SELECT 
        sessions_summaries.id,
        sessions_summaries.session_date,
        sessions_summaries.session_number,
        sessions_summaries.session_sop,
        sessions_summaries.session_goal,
        sessions_summaries.technique_used,
        sessions_summaries.session_outcomes,
        sessions_summaries.plans,
        sessions_summaries.recommendations,
        CONCAT(referrals.grade, '-', referrals.level) AS GRADE_LEVEL,
        personal_data.first_name,
        personal_data.middle_name,
        personal_data.last_name,
        personal_data.age,
        personal_data.sex,
        personal_data.contact_no,
        personal_data.present_address,
        referrals.reasons,
        users.full_name AS COUNSELOR_NAME
    FROM sessions_summaries
    LEFT JOIN referrals ON sessions_summaries.referral_id = referrals.id
    LEFT JOIN student_inventory ON referrals.student_id = student_inventory.id
    LEFT JOIN personal_data ON student_inventory.personal_id = personal_data.id
   LEFT JOIN users ON referrals.reffered_by = users.user_id
    WHERE sessions_summaries.id = ?");
    
    $stmt->execute([$id]);
    $session = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$session) {
        die("<h3 style='color:red;'>Session summary not found.</h3>");
    }
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session Summary Print - <?php echo htmlspecialchars($session['STUDENT_NAME']); ?></title>
    <?php include APPROOT . "/counselor/partials/html.head.php"; ?>
    <style>
        @page {
            size: A4 portrait;
            margin: 0.75in;
        }

        * {
            padding: 0;
            box-sizing: border-box;
        }

        body {
            line-height: 1.4;
            color: #333;
            background: white;
        }

        .page {
            font-family: 'Times New Roman', Times, serif;
            width: 210mm;
            min-height: 297mm;
            background-color: white;
            margin: 0 auto;
            padding: 60px 70px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo {
            width: 60px;
            height: 60px;
            margin: 0 auto 10px;
        }

        .school-name {
            font-size: 14pt;
            font-weight: bold;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .school-address {
            font-size: 10pt;
            color: #666;
            margin-bottom: 1px;
        }

        .office-name {
            font-size: 10pt;
            color: #666;
            margin-bottom: 15px;
        }

        .form-title {
            text-align: center;
            font-size: 13pt;
            font-weight: bold;
            letter-spacing: 1px;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .section-title {
            font-size: 11pt;
            font-weight: bold;
            margin-top: 20px;
            margin-bottom: 10px;
            text-transform: uppercase;
            border-bottom: 2px solid #333;
            padding-bottom: 5px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 15px;
        }

        .info-item {
            margin-bottom: 10px;
        }

        .info-label {
            font-weight: bold;
            margin-right: 5px;
        }

        .info-value {
            display: inline-block;
        }

        .content-section {
            margin-bottom: 20px;
        }

        .content-label {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .content-value {
            text-align: justify;
            line-height: 1.6;
            padding: 10px;
            background-color: #f9f9f9;
            border-left: 3px solid #333;
        }

        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
            padding-top: 20px;
        }

        .signature-field {
            flex: 1;
            text-align: center;
        }

        .signature-line {
            border-bottom: 1px solid #333;
            margin-bottom: 5px;
            min-height: 40px;
        }

        .signature-label {
            font-size: 10pt;
            font-weight: bold;
        }

        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }

        @media print {
            body {
                padding: 0;
                margin: 0;
            }

            .page {
                box-shadow: none;
                padding: 0.5in 0.75in;
            }

            .print-button {
                display: none;
            }

            .content-value {
                background-color: white !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>
    <button class="btn btn-primary print-button d-print-none" onclick="window.print()">
        <i class="fas fa-print mr-2"></i>Print
    </button>

    <div class="page">
        <div class="d-flex">
            <div class="d-flex justify-content-start me-3" style="width: 70px">
                <img src="<?php echo BASE_URL; ?>/assets/dist/img/logo.svg" alt=""
                    class="brand-image img-circle elevation-3"
                    style="width: 70px; height: 70px; object-fit: cover;">
            </div>
            <div class="header">
                <p class="school-name">Immaculate Conception Academy of Dancalan, Inc.</p>
                <p class="school-address">Dancalan, Ilog, Negros Occidental</p>
                <p class="office-name">Guidance Office</p>
            </div>
        </div>

        <div class="form-title">Counseling Session Summary</div>

        <div class="section-title">Student Information</div>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">Name:</span>
                <span class="info-value"><?= $session['first_name'] . ' ' . $session['middle_name'] . ' ' . $session['last_name']; ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Grade Level:</span>
                <span class="info-value"><?php echo htmlspecialchars($session['GRADE_LEVEL']); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Session Number:</span>
                <span class="info-value"><?php echo htmlspecialchars($session['session_number']); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Session Date:</span>
                <span class="info-value"><?php echo date('F d, Y', strtotime($session['session_date'])); ?></span>
            </div>
        </div>

        <div class="info-grid">
           
        </div>

        <div class="content-section">
            <div class="content-label">Statement of the Problem:</div>
            <div class="content-value">
                <?php echo nl2br(htmlspecialchars($session['session_sop'])); ?>
            </div>
        </div>

        <div class="content-section">
            <div class="content-label">Goal of the Session:</div>
            <div class="content-value">
                <?php echo nl2br(htmlspecialchars($session['session_goal'])); ?>
            </div>
        </div>

        <div class="content-section">
            <div class="content-label">Technique Used:</div>
            <div class="content-value">
                <?php echo nl2br(htmlspecialchars($session['technique_used'])); ?>
            </div>
        </div>

        <div class="content-section">
            <div class="content-label">Outcomes:</div>
            <div class="content-value">
                <?php echo nl2br(htmlspecialchars($session['session_outcomes'])); ?>
            </div>
        </div>

        <div class="content-section">
            <div class="content-label">Plans to be Implemented:</div>
            <div class="content-value">
                <?php echo nl2br(htmlspecialchars($session['plans'])); ?>
            </div>
        </div>

        <?php if (!empty($session['recommendations']) && $session['recommendations'] !== 'NA'): ?>
        <div class="content-section">
            <div class="content-label">Recommendations:</div>
            <div class="content-value">
                <?php echo nl2br(htmlspecialchars($session['recommendations'])); ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="signature-section">
            <div class="signature-field">
                <div class="signature-line"></div>
                <div class="signature-label">COUNSELOR'S SIGNATURE</div>
               
            </div>
            <div style="width: 30px;"></div>
            <div class="signature-field">
                <div class="signature-line"></div>
                <div class="signature-label">DATE</div>
            </div>
        </div>
    </div>
</body>

</html>