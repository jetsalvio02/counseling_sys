<?php
require_once dirname(dirname(__DIR__)) . "/../config/db.php";
require_once dirname(dirname(__DIR__)) . "/../config/constants.php";
require_once dirname(dirname(__DIR__)) . "/../config/helper.php";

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
            /* display: flex;
            flex-direction: column;
            justify-content: center; */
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

        .print-btn {
            margin: 20px 0;
            text-align: center;
        }

        .print-btn button {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 8px 15px;
            font-size: 14px;
            border-radius: 5px;
            cursor: pointer;
        }

        .print-btn button:hover {
            background-color: #218838;
        }

        @media print {

            .print-btn,
            .main-sidebar,
            .main-header,
            .navbar,
            .sidebar,
            .footer {
                display: none !important;
            }

            body {
                background-color: white;
            }

            @page {
                margin: 10mm;
            }

            .page {
                /* height: 297mm; */
                /* margin: 0; */
                box-shadow: none;
                /* page-break-after: always; */
            }
        }
    </style>
    <?php include APPROOT . "/teachers/partials/html.head.php"; ?>
</head>

<body class="hold-transition layout-top-nav layout-navbar-fixed">
    <div class="wrapper">
        <?php include APPROOT . "/teachers/partials/navbar.php"; ?>
        <div class="wrapper-content ">
            <section class="content pt-3">
                <div class="container-fluid" id="printArea">
                    <div class="d-flex flex-column justify-content-center ">
                        <!-- ✅ Print Button -->
                        <!-- <div class="print-btn">
                            <button onclick="printDiv('printArea')">🖨️ Print Form</button>
                        </div> -->
                        <!-- ✅ Printable Section -->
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
                                    This is to confirm that <span
                                        class="confirmation-line"><?= htmlspecialchars($referral['STUDENT_NAME']) ?></span>
                                    whom you referred to
                                </div>
                                <div class="confirmation-text">
                                    us on <span
                                        class="confirmation-line-date"><?= htmlspecialchars(date("F d, Y", strtotime($referral['date_submitted']))) ?></span>
                                    had started his/her session and is being
                                </div>
                                <div class="confirmation-text">
                                    attended by <span class="confirmation-line"></span>.
                                </div>
                            </div>
                            <div class="checklist-title">
                                KINDLY REFER TO THE CHECKLIST BELOW ON THE STATUS OF THE CASE AT HAND.
                            </div>
                            <div class="checklist">
                                <div class="checklist-item"><span class="checkbox"></span> Closed at intake interview</div>
                                <div class="checklist-item"><span class="checkbox"></span> For Counseling</div>
                                <div class="checklist-item"><span class="checkbox"></span> Counseling sessions are on-going</div>
                                <div class="checklist-item"><span class="checkbox"></span> Parent/Guardian Conference Conducted</div>
                                <div class="checklist-item"><span class="checkbox"></span> Sessions Complete/Case Terminated</div>
                                <div class="checklist-item"><span class="checkbox"></span> Student did not show up</div>
                                <div class="checklist-item"><span class="checkbox"></span> Under Monitoring</div>
                                <div class="checklist-item"><span class="checkbox"></span> Number of follow-ups made by the Counselor: _____</div>
                                <div class="checklist-item">
                                    <span class="checkbox"></span> Referred to <span
                                        style="border-bottom: 1px solid #666; display: inline-block; width: 250px;"></span>
                                </div>
                            </div>
                            <div class="closing">
                                <div>Thank you.</div>
                                <div>Always for the welfare of students</div>
                            </div>
                            <div class="signature-section">
                                <div class="signature-line"></div>
                                <div class="signature-label">Attending Guidance Counselor</div>
                                <div class="signature-label" style="margin-top: 20px;">Date:</div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <?php include APPROOT . "/teachers/partials/html.footer.php"; ?>

    <script>
        function printDiv(divId) {
            var content = document.getElementById(divId).innerHTML;
            // Get screen dimensions
            var screenWidth = window.screen.width;
            var screenHeight = window.screen.height;

            var styles = '';

            // Get all styles and linked CSS from current page
            document.querySelectorAll('style, link[rel="stylesheet"]').forEach(node => {
                styles += node.outerHTML;
            });


            // Open a new fullscreen-like window
            var printWindow = window.open(
                '',
                '',
                `top=0,left=0,width=${screenWidth},height=${screenHeight},fullscreen=yes`
            );
            printWindow.document.write(`
                <html>
                    <head>
                        ${styles}
                    </head>
                    <body onload="window.print(); window.close();">
                        ${content}
                    </body>
                </html>
            `);
            printWindow.document.close();
        }
    </script>
</body>

</html>