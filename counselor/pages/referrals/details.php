<?php
require_once dirname(dirname(__DIR__)) . "/../config/db.php";
require_once dirname(dirname(__DIR__)) . "/../config/constants.php";
require_once dirname(dirname(__DIR__)) . "/../config/helper.php";

if (!isset($_SESSION["user_id"])) {
    echo "<script>window.location.href = '" . BASE_URL . "/auth/login.php';</script>";
    exit;
}

$user = getCurrentUser(htmlspecialchars($_SESSION["user_id"]));

if (!$user || $user["role"] !== "admin") {
    echo "<script>window.location.href = '" . BASE_URL . "/auth/login.php';</script>";
    exit;
}

// Get the student ID from URL
$id = $_GET["id"] ?? null;

if ($id) {
    $query = "SELECT student_inventory.id, student_inventory.personal_id, 
            personal_data.id AS PERSONAL_DATA_ID, 
            personal_data.full_name AS STUDENT_NAME, 
            personal_data.age,
            personal_data.sex, 
            personal_data.religion, 
            personal_data.nickname, 
            personal_data.contact_no, 
            personal_data.fb_account,
            personal_data.dob, 
            personal_data.birth_place, 
            personal_data.present_address, 
            student_inventory.family_background_id, 
            family_background.id AS FAMILY_BACKGROUND_ID, 
            family_background.father_name, 
            family_background.father_age,
            family_background.father_status,
            family_background.father_occupation,
            family_background.father_workplace,
            family_background.father_edu_att, 
            family_background.father_contact_no,
            family_background.mother_name,
            family_background.mother_age, 
            family_background.mother_status, 
            family_background.mother_occupation, 
            family_background.mother_workplace, 
            family_background.mother_edu_att, 
            family_background.mother_contact_no, 
            family_background.monthly_income, 
            family_background.parent_status, 
            family_background.living_with, 
            family_background.father_attitude_values, 
            family_background.mother_attitude_values, 
            student_inventory.scholastic_id, 
            scholastic_record.id AS SCHOLASTIC_RECORD_ID,
            scholastic_record.grade_six, 
            scholastic_record.school_address, 
            scholastic_record.current_school_address, 
            scholastic_record.current_year, 
            scholastic_record.section,
            scholastic_record.school_last_att, 
            scholastic_record.school_last_address, 
            scholastic_record.prev_honor_award, 
            scholastic_record.best_subjects, 
            scholastic_record.least_subjects, 
            student_inventory.health_condition_id,
            health_condition.id AS HEALTH_CONDITION_ID,
            health_condition.illnesses, 
            health_condition.allergies, 
            health_condition.concerns, 
            health_condition.accidental, 
            student_inventory.personality_id,
            personality_data.id AS PERSONALITY_DATA_ID, 
            personality_data.personality, 
            personality_data.things_like, 
            personality_data.things_hate, 
            personality_data.free_time, 
            personality_data.talent_skills, 
            student_inventory.social_relationships_id, 
            social_relationships_data.id AS SOCIAL_RELATIONSHIPS_DATA_ID,
            social_relationships_data.home_terms, 
            social_relationships_data.school_terms, 
            student_inventory.areas_concerns_id,
            areas_concerns.id AS AREAS_OF_CONCERN_ID, 
            areas_concerns.areas_concerns,
            student_inventory.narratives_id,
            narratives.id AS NARRATIVES_ID, 
            narratives.plans,
            narratives.future
            FROM student_inventory
            LEFT JOIN personal_data ON student_inventory.personal_id = personal_data.id
            LEFT JOIN family_background ON student_inventory.family_background_id = family_background.id
            LEFT JOIN scholastic_record ON student_inventory.scholastic_id = scholastic_record.id
            LEFT JOIN health_condition ON student_inventory.health_condition_id = health_condition.id
            LEFT JOIN personality_data ON student_inventory.personality_id = personality_data.id
            LEFT JOIN social_relationships_data ON student_inventory.social_relationships_id = social_relationships_data.id
            LEFT JOIN areas_concerns ON student_inventory.areas_concerns_id = areas_concerns.id
            LEFT JOIN narratives ON student_inventory.narratives_id = narratives.id
            WHERE student_inventory.id = :id";

    $stmt = $conn->prepare($query);
    $stmt->bindParam(":id", $id);
    $stmt->execute();
    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$student) {
        echo "Student record not found.";
        exit;
    }
}

// Get referral data if exists
$referral = null;
if ($id) {
    $referralQuery = "SELECT * FROM referrals WHERE student_id = :id ORDER BY created_at DESC LIMIT 1";
    $referralStmt = $conn->prepare($referralQuery);
    $referralStmt->bindParam(":id", $id);
    $referralStmt->execute();
    $referral = $referralStmt->fetch(PDO::FETCH_ASSOC);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo APP_NAME; ?> | Referral</title>
    <?php include APPROOT . "/counselor/partials/html.head.php"; ?>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/pages/referrals.css">
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <?php include APPROOT . "/counselor/partials/navbar.php"; ?>
        <?php include APPROOT . "/counselor/partials/sidebar.php"; ?>

        <div class="content-wrapper pt-3">
            <section class="content">
                <div class="container-fluid">
                    <div class="row" id="printDiv">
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
                                <p style="font-weight: 500;">Name of Student: 
                                    <span style="text-decoration: underline;">
                                        <?= htmlspecialchars($student['STUDENT_NAME'] ?? 'N/A'); ?>
                                    </span>
                                </p>
                                <p style="font-weight: 500;">Grade and Level: 
                                    <span style="text-decoration: underline;">
                                        <?= htmlspecialchars($student['current_year'] ?? 'N/A'); ?>
                                        <?= !empty($student['section']) ? ' - ' . htmlspecialchars($student['section']) : ''; ?>
                                    </span>
                                </p>
                                <p style="font-weight: 500;">Gender: 
                                    <span style="text-decoration: underline;">
                                        <?= ucfirst(htmlspecialchars($student['sex'] ?? 'N/A')); ?>
                                    </span>
                                </p>
                                <p style="font-weight: 500;">Date of Referral:
                                    <span style="text-decoration: underline;">
                                        <?php echo $referral ? date("F j, Y", strtotime($referral['referral_date'])) : date("F j, Y"); ?>
                                    </span>
                                </p>
                            </div>

                            <div class="section">
                                <label>Reason/s for Referral:</label>
                                <div class="textarea">
                                    <?= nl2br(htmlspecialchars($referral['reason'] ?? 'N/A')); ?>
                                </div>
                            </div>

                            <div class="section">
                                <label>Initial Actions Taken:</label>
                                <div class="textarea">
                                    <?= nl2br(htmlspecialchars($referral['initial_actions'] ?? 'N/A')); ?>
                                </div>
                            </div>

                            <div class="section">
                                <p style="font-weight: 500;">Did the Student agree to be referred to GCO:
                                    <span style="font-weight: 400;">
                                        <?php 
                                        $agreed = $referral['student_agreed'] ?? 'yes';
                                        echo ($agreed === 'yes') ? '[✓] YES [ ] NO' : '[ ] YES [✓] NO';
                                        ?>
                                    </span>
                                </p>
                                <p>
                                    Parent/Guardian's Name: 
                                    <span style="text-decoration: underline;">
                                        <?= htmlspecialchars($referral['guardian_name'] ?? 'N/A'); ?>
                                    </span>
                                </p>
                                <p>
                                    Parent/Guardian's Contact Number: 
                                    <span style="text-decoration: underline;">
                                    <?= htmlspecialchars($referral['guardian_contact_no'] ?? 'N/A'); ?>
                                    </span>
                                </p>
                                <p>
                                    Referred by: 
                                    <span style="text-decoration: underline;">
                                        <?= htmlspecialchars($referral['referred_by'] ?? 'N/A'); ?>
                                    </span>
                                </p>
                                <p>
                                    Designation: 
                                    <span style="text-decoration: underline;">
                                        <?= htmlspecialchars($referral['designation'] ?? 'N/A'); ?>
                                    </span>
                                </p>
                                <p>
                                    Contact Number: 
                                    <span style="text-decoration: underline;">
                                        <?= htmlspecialchars($referral['referrer_contact'] ?? 'N/A'); ?>
                                    </span>
                                </p>
                            </div>

                            <hr>

                            <div class="header">
                                <h2 class="title">Guidance Referral Acknowledgement Form</h2>
                            </div>

                            <div class="section">
                                <p>To: 
                                    <span style="text-decoration: underline;">
                                        <?= htmlspecialchars($referral['referred_by'] ?? 'N/A'); ?>
                                    </span> (Referring Person/Unit)
                                </p>
                                <p>Designation/Department: 
                                    <span style="text-decoration: underline;">
                                        <?= htmlspecialchars($referral['designation'] ?? 'N/A'); ?>
                                        <?= !empty($referral['department']) ? ' - ' . htmlspecialchars($referral['department']) : ''; ?>
                                    </span>
                                </p>
                                <p>
                                    This is to confirm that 
                                    <span style="text-decoration: underline;">
                                        <?= htmlspecialchars($student['firt_name, middle_name, last_name'] ?? 'N/A'); ?>
                                    </span> 
                                    whom you referred to us on
                                    <span style="text-decoration: underline;">
                                        <?php echo $referral ? date("F j, Y", strtotime($referral['referral_date'])) : date("F j, Y"); ?>
                                    </span> 
                                    had started his/her session and is being attended by
                                    <span style="text-decoration: underline;">
                                        <?= htmlspecialchars($referral['counselor_name'] ?? $user['full_name'] ?? 'N/A'); ?>
                                    </span>.
                                </p>
                            </div>

                            <div class="section">
                                <p style="font-weight: 500;">KINDLY REFER TO THE CHECKLIST BELOW ON THE STATUS OF THE CASE AT HAND.</p>
                                <div class="checkbox-list">
                                    <?php
                                    $status = $referral['status'] ?? '';
                                    $statuses = [
                                        'closed_intake' => 'Closed at intake interview',
                                        'for_counseling' => 'For Counseling',
                                        'ongoing' => 'Counseling sessions are on-going',
                                        'parent_conference' => 'Parent/Guardian Conference Conducted',
                                        'terminated' => 'Sessions Complete / Case Terminated',
                                        'no_show' => 'Student did not show up',
                                        'monitoring' => 'Under Monitoring'
                                    ];
                                    
                                    foreach ($statuses as $key => $label) {
                                        $checked = ($status === $key) ? '✓' : ' ';
                                        echo "<p>[{$checked}] {$label}</p>";
                                    }
                                    ?>
                                    <p>[ ] Number of follow up made by the Counselor: 
                                        <?= isset($referral['followup_count']) ? htmlspecialchars($referral['followup_count']) : '_____'; ?>
                                    </p>
                                    <p>[ ] Referred to 
                                        <?= isset($referral['referred_to']) ? htmlspecialchars($referral['referred_to']) : '____________________________'; ?>
                                    </p>
                                </div>
                            </div>

                            <div class="footer">
                                <p class="mb-0">Thank you.<br>Always for the welfare of students</p>

                                <div class="signature mt-2">
                                    <p class="underline mb-0" style="width: 320px;"></p>
                                    <p class="mt-0"><strong>Attending Guidance Counselor</strong></p>
                                    <p class="mt-0" style="font-weight: 500;">Date:
                                        <span><?php echo date("F j, Y"); ?></span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <button type="button" title="Print Page" onclick="printDiv('printDiv')"
                class="btn btn-primary btn-lg rounded-circle shadow d-flex align-items-center justify-content-center d-print-none"
                style="position: fixed; bottom: 40px; right: 40px; width: 60px; height: 60px; z-index: 1050;">
                <i class="fa fa-print"></i>
            </button>
        </div>
    </div>

    <?php include APPROOT . "/counselor/partials/html.footer.php"; ?>

    <script>
        function getStylesheets() {
            let styles = '';
            const styleSheets = document.styleSheets;
            
            for (let i = 0; i < styleSheets.length; i++) {
                try {
                    if (styleSheets[i].href) {
                        styles += `<link rel="stylesheet" href="${styleSheets[i].href}">`;
                    }
                } catch (e) {
                    console.warn('Could not access stylesheet:', e);
                }
            }
            
            return styles;
        }

        function printDiv(divId) {
            const printContent = document.getElementById(divId);
            const iframe = document.createElement('iframe');
            iframe.style.position = 'absolute';
            iframe.style.width = '0px';
            iframe.style.height = '0px';
            iframe.style.border = 'none';

            document.body.appendChild(iframe);
            const iframeDoc = iframe.contentWindow.document;

            iframeDoc.open();
            iframeDoc.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <meta charset="utf-8">
                    <title>Print Referral Form</title>
                    ${getStylesheets()}
                    <style>
                        body {
                            margin: 0;
                            padding: 20px;
                            font-family: Arial, sans-serif;
                        }
                        @media print {
                            body { margin: 0; padding: 0; }
                            .d-print-none { display: none !important; }
                        }
                    </style>
                </head>
                <body>
                    ${printContent.innerHTML}
                </body>
                </html>
            `);
            iframeDoc.close();

            iframe.contentWindow.focus();
            setTimeout(() => {
                iframe.contentWindow.print();
                setTimeout(() => {
                    document.body.removeChild(iframe);
                }, 100);
            }, 500);
        }

        document.addEventListener("DOMContentLoaded", function() {
            const id = <?php echo json_encode($_GET["id"] ?? null); ?>;
            if (!id) {
                Swal.fire({
                    title: "No student selected",
                    text: "Please select a student before proceeding to this page.",
                    icon: "warning",
                    confirmButtonText: "Ok, go back",
                    allowOutsideClick: false,
                }).then(result => {
                    if (result.isConfirmed) {
                        window.location.href = "<?php echo BASE_URL; ?>/counselor/pages/referrals/referrals.php";
                    }
                });
            }
        });
    </script>
</body>

</html>