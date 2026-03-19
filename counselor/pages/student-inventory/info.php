<?php
require_once dirname(dirname(__DIR__)) . "/../config/db.php";
require_once dirname(dirname(__DIR__)) . "/../config/constants.php";
require_once dirname(dirname(__DIR__)) . "/../config/helper.php";

if (!isset($_SESSION["user_id"])) {
    echo "<script>window.location.href='" . BASE_URL . "/auth/login.php';</script>";
    exit;
}

$user = getCurrentUser(htmlspecialchars($_SESSION["user_id"]));
if (!$user || $user["role"] !== "admin") {
    echo "<script>window.location.href='" . BASE_URL . "/auth/login.php';</script>";
    exit;
}

$id = $_GET["id"] ?? null;
if (!$id) {
    echo "Invalid ID";
    exit;
}

$query = "SELECT student_inventory.id, student_inventory.personal_id, 
        personal_data.id AS PERSONAL_DATA_ID, 
        personal_data.first_name, 
        personal_data.middle_name, 
        personal_data.last_name, 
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

/* --- JSON DECODING FIX --- */
$parent_status = json_decode($student["parent_status"] ?? "[]", true);
$living_with = json_decode($student["living_with"] ?? "[]", true);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Inventory Profile</title>
    <?php include APPROOT . "/counselor/partials/html.head.php"; ?>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: large;
            /* margin: auto; */
        }

        .logo-img {
            width: 90px;
            height: 90px;
            object-fit: contain;
            margin-left: 120px;
            margin-bottom: 30px;
        }

        .logo-header {
            text-align: center;
            /* Centers inline elements inside */
        }

        .logo-header img {
            display: block;
            /* Makes image block-level to respect margin auto */
            margin-left: 85px;
            /* Centers the image horizontally */
        }

        .logo-header h2 {
            margin-top: 10px;
            /* Optional spacing between image and text */
        }

        /* .header h3 {
            font-size: 25px;
        } */

        @media print {
            #print {
                display: none;
            }
        }
    </style>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/pages/referrals.css">
</head>

<body>
    <div class="container">
        <section class="content">
            <div class="container-fluid">
                <div class="card my-3">
                    <div class="card-body m-4">

                        <!-- HEADER -->

                        <center>
                            <div class="header">
                                <div class="logo-header">
                                    <img src="<?php echo BASE_URL; ?>/assets/dist/img/logo.svg" alt="Logo">
                                    <h2>Immaculate Conception Academy of Dancalan, Inc.</h2>
                                </div>

                            </div>
                            <div>
                                <h5>Dancalan, Ilog, Negros Occidental</h5>
                                <h5>Guidance Office</h5>
                                <h5>Individual Inventory Record for JHS/SHS</h5>
                            </div>
                        </center>


                        <!-- PERSONAL INFORMATION -->
                        <p class="text-h6 mb-3 bg-primary py-2 pl-2 rounded-sm"><strong>PERSONAL INFORMATION</strong></p>

                        <div class="row">
                            <div class="col-3">
                                <p>Name: <?= $student['first_name'] . ' ' . $student['middle_name'] . ' ' . $student['last_name']; ?></p>
                            </div>
                            <div class="col-3">
                                <p>Age: <?= $student['age']; ?></p>
                            </div>
                            <div class="col-3">
                                <p>Sex: <?= ucfirst($student['sex']); ?></p>
                            </div>
                            <div class="col-3">
                                <p>Religion: <?= ucfirst($student['religion']); ?></p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-4">
                                <p>Nickname: <?= $student['nickname']; ?></p>
                            </div>
                            <div class="col-4">
                                <p>Contact Number: <?= $student['contact_no']; ?></p>
                            </div>
                            <div class="col-4">
                                <p>Facebook Account: <?= $student['fb_account']; ?></p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-4">
                                <p>Date of Birth: <?= date("m/d/Y", strtotime($student['dob'])); ?></p>
                            </div>
                            <div class="col-4">
                                <p>Birthplace: <?= $student['birth_place']; ?></p>
                            </div>
                        </div>

                        <p>Present Address: <?= $student['present_address']; ?></p>

                        <!-- FAMILY BACKGROUND -->
                        <p class="text-h6 mb-3 bg-primary py-2 pl-2 rounded-sm"><strong>FAMILY BACKGROUND</strong></p>

                        <div class="row">
                            <div class="col-4">
                                <p>Father's Name: <?= $student['father_name']; ?></p>
                            </div>
                            <div class="col-4">
                                <p>Age: <?= $student['father_age']; ?></p>
                            </div>
                            <div class="col-4">
                                <p>Status: <?= $student['father_status']; ?></p>
                            </div>

                            <div class="col-4">
                                <p>Occupation: <?= $student['father_occupation'] === "NA" ? "N/A" : $student['father_occupation']; ?></p>
                            </div>
                            <div class="col-4">
                                <p>Workplace: <?= $student['father_workplace']; ?></p>
                            </div>
                            <div class="col-7">
                                <p>Highest Educational Attainment: <?= $student['father_edu_att']; ?></p>
                            </div>
                            <div class="col-4">
                                <p>Father's Contact: <?= $student['father_contact_no']; ?></p>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-4">
                                <p>Mother's Name: <?= $student['mother_name']; ?></p>
                            </div>
                            <div class="col-4">
                                <p>Age: <?= $student['mother_age']; ?></p>
                            </div>
                            <div class="col-4">
                                <p>Status: <?= $student['mother_status']; ?></p>
                            </div>

                            <div class="col-4">
                                <p>Occupation: <?= $student['mother_occupation']; ?></p>
                            </div>
                            <div class="col-4">
                                <p>Workplace: <?= $student['mother_workplace']; ?></p>
                            </div>
                            <div class="col-7">
                                <p>Highest Educational Attainment: <?= $student['mother_edu_att']; ?></p>
                            </div>
                            <div class="col-4">
                                <p>Mother's Contact: <?= $student['mother_contact_no']; ?></p>
                            </div>
                        </div>

                        <hr>

                        <p>Monthly Family Income: <?= $student['monthly_income']; ?></p>

                        <p>Parent Status:</p>
                        <ul>
                            <?php foreach ($parent_status as $item): ?>
                                <li><?= htmlspecialchars($item); ?></li>
                            <?php endforeach; ?>
                        </ul>

                        <p>You are living with whom now: <?= $student["living_with"]; ?></p>

                        <p>Father's Attitude & Values: <?= $student['father_attitude_values']; ?></p>
                        <p>Mother's Attitude & Values: <?= $student['mother_attitude_values']; ?></p>

                        <!-- SCHOLASTIC RECORD -->
                        <p class="text-h6 mb-3 bg-primary py-2 pl-2 rounded-sm"><strong>SCHOLASTIC RECORD</strong></p>

                        <div class="row">
                            <div class="col-6">
                                <p>Grade 6 General Average: <?= $student['grade_six']; ?></p>
                            </div>
                            <div class="col-6">
                                <p>School Address: <?= $student['school_address']; ?></p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <p>Current School Address: <?= $student['current_school_address']; ?></p>
                            </div>
                            <div class="col-3">
                                <p>Current Year: <?= $student['current_year']; ?></p>
                            </div>
                            <div class="col-3">
                                <p>Section: <?= $student['section']; ?></p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <p>School Last Attended: <?= $student['school_last_att']; ?></p>
                            </div>
                            <div class="col-6">
                                <p>School Address: <?= $student['school_last_address']; ?></p>
                            </div>
                        </div>

                        <p>Previous Honors/Awards:
                            <?php
                            $honors = $student['prev_honor_award'] ?? '';

                            if (!empty($honors) && is_string($honors)) {
                                $decoded = json_decode($honors, true);
                                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                    echo implode(", ", $decoded);
                                } else {
                                    echo htmlspecialchars($honors); // fallback if not JSON array
                                }
                            } else {
                                echo "None";
                            }
                            ?>
                        </p>

                        <p>Best Subjects:
                            <?php
                            $best = $student['best_subjects'] ?? '';

                            $decodedBest = json_decode($best, true);
                            echo (json_last_error() === JSON_ERROR_NONE && is_array($decodedBest))
                                ? implode(", ", $decodedBest)
                                : htmlspecialchars($best);
                            ?>
                        </p>

                        <p>Least Favorite Subjects:
                            <?php
                            $least = $student['least_subjects'] ?? '';

                            $decodedLeast = json_decode($least, true);
                            echo (json_last_error() === JSON_ERROR_NONE && is_array($decodedLeast))
                                ? implode(", ", $decodedLeast)
                                : htmlspecialchars($least);
                            ?>
                        </p>


                        <!-- HEALTH CONDITION -->
                        <p class="text-h6 mb-3 bg-primary py-2 pl-2 rounded-sm"><strong>HEALTH CONDITION</strong></p>

                        <p>Illnesses:
                            <?php
                            $illnesses = $student['illnesses'] ?? '';
                            $decodedIllnesses = json_decode($illnesses, true);
                            echo (json_last_error() === JSON_ERROR_NONE && is_array($decodedIllnesses))
                                ? implode(", ", $decodedIllnesses)
                                : htmlspecialchars($illnesses ?: 'None');
                            ?>
                        </p>

                        <p>Allergies:
                            <?php
                            $allergies = $student['allergies'] ?? '';
                            $decodedAllergies = json_decode($allergies, true);
                            echo (json_last_error() === JSON_ERROR_NONE && is_array($decodedAllergies))
                                ? implode(", ", $decodedAllergies)
                                : htmlspecialchars($allergies ?: 'None');
                            ?>
                        </p>

                        <p>Health Concerns: <?= $student['concerns']; ?></p>
                        <p>Accidental Experiences: <?= $student['accidental']; ?></p>

                        <!-- PERSONALITY -->
                        <p class="text-h6 mb-3 bg-primary py-2 pl-2 rounded-sm"><strong>PERSONALITY</strong></p>

                        <p>Personality Description:
                            <?php
                            $personality = $student['personality'] ?? '';
                            $decodedPersonality = json_decode($personality, true);
                            echo (json_last_error() === JSON_ERROR_NONE && is_array($decodedPersonality))
                                ? implode(", ", $decodedPersonality)
                                : htmlspecialchars($personality ?: 'None');
                            ?>
                        </p>

                        <p>Things I Like: <?= $student['things_like']; ?></p>
                        <p>Things I Hate: <?= $student['things_hate']; ?></p>
                        <p>Free Time Activities: <?= $student['free_time']; ?></p>
                        <p>Talents & Skills: <?= $student['talent_skills']; ?></p>

                        <!-- SOCIAL RELATIONSHIPS -->
                        <p class="text-h6 mb-3 bg-primary py-2 pl-2 rounded-sm"><strong>SOCIAL RELATIONSHIPS</strong></p>

                        <p>Terms with Family at Home:
                            <?php
                            $homeTerms = $student['home_terms'] ?? '';
                            $decodedHome = json_decode($homeTerms, true);
                            echo (json_last_error() === JSON_ERROR_NONE && is_array($decodedHome))
                                ? implode(", ", $decodedHome)
                                : htmlspecialchars($homeTerms ?: 'None');
                            ?>
                        </p>

                        <p>Terms with Classmates/Friends at School:
                            <?php
                            $schoolTerms = $student['school_terms'] ?? '';
                            $decodedSchool = json_decode($schoolTerms, true);
                            echo (json_last_error() === JSON_ERROR_NONE && is_array($decodedSchool))
                                ? implode(", ", $decodedSchool)
                                : htmlspecialchars($schoolTerms ?: 'None');
                            ?>
                        </p>


                        <!-- AREAS OF CONCERNS -->
                        <p class="text-h6 mb-3 bg-primary py-2 pl-2 rounded-sm"><strong>AREAS OF CONCERNS</strong></p>

                        <p><?= $student['areas_concerns']; ?></p>

                        <!-- NARRATIVES -->
                        <p class="text-h6 mb-3 bg-primary py-2 pl-2 rounded-sm"><strong>NARRATIVES</strong></p>

                        <p>Plans after Graduation: <?= $student['plans']; ?></p>
                        <p>Future Aspirations: <?= $student['future']; ?></p>

                        <!-- PRINT BUTTON -->
                        <div class="text-center mt-4" id="print">
                            <button class="btn btn-primary" onclick="window.print()">
                                <i class="fas fa-print"></i> Print Profile
                            </button>
                            <a href="<?= BASE_URL; ?>./counselor/pages/student-inventory/student-inventory.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to List
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </div>

    <?php include APPROOT . "/counselor/partials/html.footer.php"; ?>
</body>

</html>