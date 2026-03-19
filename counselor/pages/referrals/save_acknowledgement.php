<?php
require_once dirname(dirname(__DIR__)) . "/../config/db.php";
require_once dirname(dirname(__DIR__)) . "/../config/constants.php";
require_once dirname(dirname(__DIR__)) . "/../config/helper.php";

// Start session for messages
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Validate referral ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("<h3 style='color:red;'>Invalid referral ID.</h3>");
}

$id = intval($_GET['id']);

try {
    // Fetch referral record
    $stmt = $conn->prepare("
        SELECT 
            r.id, 
            CONCAT(r.grade, '-', r.level) AS GRADE_LEVEL, 
            p.full_name AS STUDENT_NAME,
            p.sex, 
            p.age, 
            p.present_address, 
            p.contact_no AS student_contact,
            p.dob, 
            p.religion,
            f.father_name, f.mother_name, 
            f.parent_status, 
            f.living_with,
            r.reasons, 
            r.initial_actions, 
            r.student_agreement, 
            r.guardian_name, 
            r.guardian_contact_no, 
            r.designation, 
            r.date_submitted, 
            r.reffered_by,
            u.full_name AS REFERRED_BY
        FROM referrals r
        LEFT JOIN student_inventory s ON r.student_id = s.id
        LEFT JOIN personal_data p ON s.personal_id = p.id
        LEFT JOIN family_background f ON s.family_background_id = f.id
        LEFT JOIN users u ON r.reffered_by = u.user_id
        WHERE r.id = ?
        LIMIT 1
    ");
    $stmt->execute([$id]);
    $referral = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$referral) {
        die("<h3 style='color:red;'>Referral not found.</h3>");
    }

    // Check if acknowledgement data exists
    $ackStmt = $conn->prepare("SELECT * FROM acknowledgement WHERE referral_id = ? LIMIT 1");
    $ackStmt->execute([$id]);
    $acknowledgement = $ackStmt->fetch(PDO::FETCH_ASSOC);
    $acknowledgement_exists = ($acknowledgement !== false);

    // Map case status to text
    $caseStatusMap = [
        1 => 'Closed at intake interview',
        2 => 'For Counseling',
        3 => 'Counseling sessions are on-going',
        4 => 'Parent/Guardian Conference Conducted',
        5 => 'Sessions Complete/Case Terminated',
        6 => 'Student did not show up',
        7 => 'Under Monitoring',
        8 => 'Number of follow-ups made by the Counselor',
        9 => 'Referred to'
    ];
} catch (PDOException $e) {
    die("<h3 style='color:red;'>Database error:</h3> " . htmlspecialchars($e->getMessage()));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Counseling Referral Acknowledgement Form</title>
    <?php include APPROOT . "/counselor/partials/html.head.php"; ?>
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
            width: 210mm;
            min-height: 297mm;
            background-color: white;
            margin: 0 auto;
            padding: 60px 70px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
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
            position: relative;
        }

        .checkbox.checked::after {
            content: '✓';
            position: absolute;
            top: -2px;
            left: 3px;
            font-size: 16px;
            font-weight: bold;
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
            min-height: 20px;
            padding: 0 5px;
        }

        .signature-label {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .print-btn {
            margin: 20px 0;
            text-align: center;
        }

        .print-btn button {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 14px;
            border-radius: 5px;
            cursor: pointer;
        }

        .print-btn button:hover {
            background-color: #218838;
        }

        .edit-btn {
            background-color: #007bff !important;
            margin-left: 10px;
        }

        .edit-btn:hover {
            background-color: #0056b3 !important;
        }

        @media print {

            .print-btn,
            .main-sidebar,
            .main-header,
            .navbar,
            .sidebar,
            .footer,
            .alert {
                display: none !important;
            }

            body {
                background-color: white;
            }

            @page {
                margin: 10mm;
            }

            .page {
                box-shadow: none;
            }
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <?php include APPROOT . "/counselor/partials/navbar.php"; ?>
    <?php include APPROOT . "/counselor/partials/sidebar.php"; ?>

    <div class="wrapper">
        <div class="wrapper-content">
            <section class="content pt-3">
                <div class="container-fluid" id="printArea">
                    <!-- Success/Error Messages -->
                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            <i class="fas fa-check-circle"></i> <?= $_SESSION['success'];
                                                                unset($_SESSION['success']); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            <i class="fas fa-exclamation-circle"></i> <?= $_SESSION['error'];
                                                                        unset($_SESSION['error']); ?>
                        </div>
                    <?php endif; ?>

                    <div class="d-flex flex-column justify-content-center">
                        <!-- Print Button -->
                        <div class="print-btn">
                            <button onclick="printDiv('printArea')">🖨️ Print Form</button>
                            <?php if ($acknowledgement_exists): ?>
                                <button class="edit-btn" onclick="$('#acknowledgementModal').modal('show')">
                                    ✏️ Edit Details
                                </button>
                            <?php endif; ?>
                        </div>

                        <!-- Printable Section -->
                        <div class="page">
                            <div class="header">
                                <h1>GUIDANCE</h1>
                                <h2>COUNSELING REFERRAL ACKNOWLEDGEMENT FORM</h2>
                            </div>

                            <div class="field-group">
                                <span class="field-label">To: </span>
                                <span class="field-value"><?= htmlspecialchars($referral['REFERRED_BY']) ?></span>
                                <span style="color: #999;"> (Referring Person/Unit)</span>
                            </div>

                            <div class="field-group">
                                <span class="field-label">Designation/Department: </span>
                                <span class="field-value"><?= htmlspecialchars($referral['designation'] ?? 'N/A') ?></span>
                            </div>

                            <div style="margin-top: 40px; margin-bottom: 40px;">
                                <div class="confirmation-text">
                                    This is to confirm that <span class="confirmation-line"><?= htmlspecialchars($referral['STUDENT_NAME']) ?></span> whom you referred to
                                </div>
                                <div class="confirmation-text">
                                    us on <span class="confirmation-line-date"><?= htmlspecialchars(date("F d, Y", strtotime($referral['date_submitted']))) ?></span> had started his/her session and is being
                                </div>
                                <div class="confirmation-text">
                                    attended by <span class="confirmation-line"><?= $acknowledgement_exists ? htmlspecialchars($acknowledgement['attended_by']) : '' ?></span>.
                                </div>
                            </div>

                            <div class="checklist-title">
                                KINDLY REFER TO THE CHECKLIST BELOW ON THE STATUS OF THE CASE AT HAND.
                            </div>

                            <div class="checklist">
                                <?php for ($i = 1; $i <= 9; $i++): ?>
                                    <div class="checklist-item">
                                        <span class="checkbox <?= ($acknowledgement_exists && $acknowledgement['case_at_hand'] == $i) ? 'checked' : '' ?>"></span>
                                        <?php if ($i == 8): ?>
                                            Number of follow-ups made by the Counselor:
                                            <?= ($acknowledgement_exists && $acknowledgement['case_at_hand'] == 8) ? htmlspecialchars($acknowledgement['followup_count']) : '_____' ?>
                                        <?php elseif ($i == 9): ?>
                                            Referred to
                                            <span style="border-bottom: 1px solid #666; display: inline-block; width: 250px;">
                                                <?= ($acknowledgement_exists && $acknowledgement['case_at_hand'] == 9) ? htmlspecialchars($acknowledgement['referred_to']) : '' ?>
                                            </span>
                                        <?php else: ?>
                                            <?= $caseStatusMap[$i] ?>
                                        <?php endif; ?>
                                    </div>
                                <?php endfor; ?>
                            </div>

                            <div class="closing">
                                <div>Thank you.</div>
                                <div>Always for the welfare of students</div>
                            </div>

                            <div class="signature-section">
                                <div class="signature-line">
                                    <?= $acknowledgement_exists ? htmlspecialchars($acknowledgement['attending_counselor']) : '' ?>
                                </div>
                                <div class="signature-label">Attending Guidance Counselor</div>
                                <div class="signature-label" style="margin-top: 20px;">
                                    Date: <?= $acknowledgement_exists ? date('F d, Y', strtotime($acknowledgement['date'])) : '' ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <!-- Acknowledgement Data Modal -->
    <div class="modal fade" id="acknowledgementModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-file-signature"></i> Complete Acknowledgement Form
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form id="acknowledgementForm" method="POST" action="save_acknowledgement.php">
                    <div class="modal-body">
                        <input type="hidden" name="referral_id" value="<?= $id ?>">

                        <div class="form-group">
                            <label for="attended_by">Attended By <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="attended_by" name="attended_by"
                                value="<?= $acknowledgement_exists ? htmlspecialchars($acknowledgement['attended_by']) : '' ?>"
                                placeholder="Enter counselor name who attended the session" required>
                        </div>

                        <div class="form-group">
                            <label for="case_at_hand">Case Status <span class="text-danger">*</span></label>
                            <select class="form-control" id="case_at_hand" name="case_at_hand" required>
                                <option value="">-- Select Status --</option>
                                <?php for ($i = 1; $i <= 9; $i++): ?>
                                    <option value="<?= $i ?>" <?= ($acknowledgement_exists && $acknowledgement['case_at_hand'] == $i) ? 'selected' : '' ?>>
                                        <?= $caseStatusMap[$i] ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div class="form-group" id="followup_group" style="display: <?= ($acknowledgement_exists && $acknowledgement['case_at_hand'] == 8) ? 'block' : 'none' ?>;">
                            <label for="followup_count">Number of Follow-ups</label>
                            <input type="number" class="form-control" id="followup_count" name="followup_count"
                                value="<?= $acknowledgement_exists ? htmlspecialchars($acknowledgement['followup_count']) : '' ?>"
                                min="0" max="99" placeholder="Enter number">
                        </div>

                        <div class="form-group" id="referred_to_group" style="display: <?= ($acknowledgement_exists && $acknowledgement['case_at_hand'] == 9) ? 'block' : 'none' ?>;">
                            <label for="referred_to">Referred To</label>
                            <input type="text" class="form-control" id="referred_to" name="referred_to"
                                value="<?= $acknowledgement_exists ? htmlspecialchars($acknowledgement['referred_to']) : '' ?>"
                                placeholder="Enter department/unit name">
                        </div>

                        <div class="form-group">
                            <label for="attending_counselor">Attending Guidance Counselor <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="attending_counselor" name="attending_counselor"
                                value="<?= $acknowledgement_exists ? htmlspecialchars($acknowledgement['attending_counselor']) : '' ?>"
                                placeholder="Full name and signature" required>
                        </div>

                        <div class="form-group">
                            <label for="acknowledgement_date">Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="acknowledgement_date" name="acknowledgement_date"
                                value="<?= $acknowledgement_exists ? $acknowledgement['date'] : date('Y-m-d') ?>" required>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> <strong>Note:</strong> This information will be saved and used to complete the acknowledgement form.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save & Continue
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include APPROOT . "/counselor/partials/html.footer.php"; ?>

    <script>
        // Show/hide conditional fields
        document.getElementById('case_at_hand').addEventListener('change', function() {
            const followupGroup = document.getElementById('followup_group');
            const referredToGroup = document.getElementById('referred_to_group');

            followupGroup.style.display = 'none';
            referredToGroup.style.display = 'none';

            if (this.value == '8') {
                followupGroup.style.display = 'block';
                document.getElementById('followup_count').required = true;
            } else {
                document.getElementById('followup_count').required = false;
            }

            if (this.value == '9') {
                referredToGroup.style.display = 'block';
                document.getElementById('referred_to').required = true;
            } else {
                document.getElementById('referred_to').required = false;
            }
        });

        // Show modal if no acknowledgement data exists
        <?php if (!$acknowledgement_exists): ?>
            $(document).ready(function() {
                $('#acknowledgementModal').modal({
                    backdrop: 'static',
                    keyboard: false
                });
            });
        <?php endif; ?>

        function printDiv(divId) {
            <?php if (!$acknowledgement_exists): ?>
                alert('Please complete the acknowledgement form first.');
                $('#acknowledgementModal').modal('show');
                return false;
            <?php endif; ?>

            var content = document.getElementById(divId).innerHTML;
            var screenWidth = window.screen.width;
            var screenHeight = window.screen.height;
            var styles = '';

            document.querySelectorAll('style, link[rel="stylesheet"]').forEach(node => {
                styles += node.outerHTML;
            });

            var printWindow = window.open('', '', `top=0,left=0,width=${screenWidth},height=${screenHeight},fullscreen=yes`);
            printWindow.document.write(`
                <html>
                    <head>${styles}</head>
                    <body onload="window.print(); window.close();">${content}</body>
                </html>
            `);
            printWindow.document.close();
        }
    </script>
</body>

</html>