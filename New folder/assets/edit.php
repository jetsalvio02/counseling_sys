<?php
require_once("../config/db.php");

// Redirect to login if user is not authenticated
if (!isset($_SESSION["user_id"])) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit();
}

// Initialize variables
$student_data = [];
$student_id = null;

if (isset($_GET["id"])) {
    $student_id = $_GET["id"];

    // Fetch existing data
    $query = "SELECT * FROM student_inventory WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $student_data = $result->fetch_assoc();

    if (!$student_data) {
        echo "No record found.";
        exit();
    }

    // Decode JSON data
    $personal_data = json_decode($student_data['personal_data'], true);
    $family_background = json_decode($student_data['family_background'], true);
    $scholastic_record = json_decode($student_data['scholastic_record'], true);
    $health_condition = json_decode($student_data['health_condition'], true);
    $personality_data = json_decode($student_data['personality_data'], true);
    $social_relationship_data = json_decode($student_data['social_relationship_data'], true);
    $areas_of_concern = json_decode($student_data['areas_of_concern'], true);
    $naratives = json_decode($student_data['naratives'], true);
}

// Handle form submission
if (isset($_POST["btn-update"])) {
    // Personal Data
    $fullname = htmlspecialchars(trim($_POST["fullname"] ?? ''));
    $age = intval($_POST["age"] ?? 0);
    $sex = htmlspecialchars(trim($_POST["sex"] ?? ''));
    $religion = htmlspecialchars(trim($_POST["religion"] ?? ''));
    $nickname = htmlspecialchars(trim($_POST["nickname"] ?? ''));
    $StudentContact = htmlspecialchars(trim($_POST["StudentContact"] ?? ''));
    $fbAccount = htmlspecialchars(trim($_POST["fbAccount"] ?? ''));
    $dob = htmlspecialchars(trim($_POST["dob"] ?? ''));
    $birthPlace = htmlspecialchars(trim($_POST["birthPlace"] ?? ''));
    $presentAddress = htmlspecialchars(trim($_POST["presentAddress"] ?? ''));

    // Family Background
    $fatherName = htmlspecialchars(trim($_POST["fatherName"] ?? ''));
    $fatherAge = intval($_POST["fatherAge"] ?? 0);
    $fatherStatus = htmlspecialchars(trim($_POST["fatherStatus"] ?? ''));
    $fatherOccupation = htmlspecialchars(trim($_POST["fatherOccupation"] ?? ''));
    $fatherWorkplace = htmlspecialchars(trim($_POST["fatherWorkplace"] ?? ''));
    $fatherEduAtt = htmlspecialchars(trim($_POST["fatherEduAtt"] ?? ''));
    $fatherContact = htmlspecialchars(trim($_POST["fatherContact"] ?? ''));

    $motherName = htmlspecialchars(trim($_POST["motherName"] ?? ''));
    $motherAge = intval($_POST["motherAge"] ?? 0);
    $motherStatus = htmlspecialchars(trim($_POST["motherStatus"] ?? ''));
    $motherOccupation = htmlspecialchars(trim($_POST["motherOccupation"] ?? ''));
    $motherWorkplace = htmlspecialchars(trim($_POST["motherWorkplace"] ?? ''));
    $motherEduAtt = htmlspecialchars(trim($_POST["motherEduAtt"] ?? ''));
    $motherContact = htmlspecialchars(trim($_POST["motherContact"] ?? ''));

    $monthlyIncome = intval($_POST["monthlyIncome"] ?? 0);
    $parentsStatus = $_POST["parentsStatus"] ?? [];
    $livingWithOptions = $_POST["livingWithOptions"] ?? [];
    $familyMembers = intval($_POST["familyMembers"] ?? 0);
    $familyMembersStudying = intval($_POST["familyMembersStudying"] ?? 0);
    $guardianName = htmlspecialchars(trim($_POST["guardianName"] ?? ''));
    $guardianContact = htmlspecialchars(trim($_POST["guardianContact"] ?? ''));
    $guardianAddress = htmlspecialchars(trim($_POST["guardianAddress"] ?? ''));

    // Scholastic Record
    $grade6_school_attended = htmlspecialchars(trim($_POST["grade6_school_attended"] ?? ''));
    $grade6_school_address = htmlspecialchars(trim($_POST["grade6_school_address"] ?? ''));
    $current_school = htmlspecialchars(trim($_POST["current_school"] ?? ''));
    $current_school_address = htmlspecialchars(trim($_POST["current_school_address"] ?? ''));
    $current_year_section = htmlspecialchars(trim($_POST["current_year_section"] ?? ''));
    $transfer_last_school = htmlspecialchars(trim($_POST["transfer_last_school"] ?? ''));
    $transfer_school_address = htmlspecialchars(trim($_POST["transfer_school_address"] ?? ''));
    $honors_awards = htmlspecialchars(trim($_POST["honors_awards"] ?? ''));
    $best_subjects = htmlspecialchars(trim($_POST["best_subjects"] ?? ''));
    $least_subjects = htmlspecialchars(trim($_POST["least_subjects"] ?? ''));
    $academic_strand = htmlspecialchars(trim($_POST["academic_strand"] ?? ''));
    $course_choice_1 = htmlspecialchars(trim($_POST["course_choice_1"] ?? ''));
    $course_choice_2 = htmlspecialchars(trim($_POST["course_choice_2"] ?? ''));
    $course_choice_3 = htmlspecialchars(trim($_POST["course_choice_3"] ?? ''));

    // Health Condition
    $illnesses = $_POST["illnesses"] ?? [];
    $allergies = htmlspecialchars(trim($_POST["allergies"] ?? ''));
    $special_needs = htmlspecialchars(trim($_POST["special_needs"] ?? ''));
    $accident_history = htmlspecialchars(trim($_POST["accident_history"] ?? ''));

    // Personality Data
    $personalityTraits = $_POST["personalityTraits"] ?? [];
    $things_you_like = htmlspecialchars(trim($_POST["things_you_like"] ?? ''));
    $things_you_hate = htmlspecialchars(trim($_POST["things_you_hate"] ?? ''));
    $free_time_activities = htmlspecialchars(trim($_POST["free_time_activities"] ?? ''));

    // Social Relationships Data
    $home_relationships = $_POST["home_relationships"] ?? [];
    $school_relationships = $_POST["school_relationships"] ?? [];

    // Area of Concern
    $concerns = $_POST["concerns"] ?? [];
    $other_concern = htmlspecialchars(trim($_POST["other_concern"] ?? ''));

    // Narrative
    $after_graduation_plans = htmlspecialchars(trim($_POST["after_graduation_plans"] ?? ''));
    $yourself_in_10_years = htmlspecialchars(trim($_POST["yourself_in_10_years"] ?? ''));

    // Prepare data for JSON encoding
    $personal_data = [
        "fullname" => $fullname,
        "age" => $age,
        "sex" => $sex,
        "religion" => $religion,
        "nickname" => $nickname,
        "contactNumber" => $StudentContact,
        "fbAccount" => $fbAccount,
        "dob" => $dob,
        "birthPlace" => $birthPlace,
        "presentAddress" => $presentAddress,
    ];

    $family_background = [
        "fatherName" => $fatherName,
        "fatherAge" => $fatherAge,
        "fatherStatus" => $fatherStatus,
        "fatherOccupation" => $fatherOccupation,
        "fatherWorkplace" => $fatherWorkplace,
        "fatherEduAtt" => $fatherEduAtt,
        "fatherContact" => $fatherContact,
        "motherName" => $motherName,
        "motherAge" => $motherAge,
        "motherStatus" => $motherStatus,
        "motherOccupation" => $motherOccupation,
        "motherWorkplace" => $motherWorkplace,
        "motherEduAtt" => $motherEduAtt,
        "motherContact" => $motherContact,
        "monthlyIncome" => $monthlyIncome,
        "parentsStatus" => $parentsStatus,
        "livingWithOptions" => $livingWithOptions,
        "familyMembers" => $familyMembers,
        "familyMembersStudying" => $familyMembersStudying,
        "guardianName" => $guardianName,
        "guardianContact" => $guardianContact,
        "guardianAddress" => $guardianAddress,
    ];

    $scholastic_record = [
        "grade6_school_attended" => $grade6_school_attended,
        "grade6_school_address" => $grade6_school_address,
        "current_school" => $current_school,
        "current_school_address" => $current_school_address,
        "current_year_section" => $current_year_section,
        "transfer_last_school" => $transfer_last_school,
        "transfer_school_address" => $transfer_school_address,
        "honors_awards" => $honors_awards,
        "best_subjects" => $best_subjects,
        "least_subjects" => $least_subjects,
        "academic_strand" => $academic_strand,
        "course_choice_1" => $course_choice_1,
        "course_choice_2" => $course_choice_2,
        "course_choice_3" => $course_choice_3,
    ];

    $health_condition = [
        "illnesses" => $illnesses,
        "allergies" => $allergies,
        "special_needs" => $special_needs,
        "accident_history" => $accident_history,
    ];

    $personality_data = [
        "personalityTraits" => $personalityTraits,
        "things_you_like" => $things_you_like,
        "things_you_hate" => $things_you_hate,
        "free_time_activities" => $free_time_activities,
    ];

    $social_relationship_data = [
        "home_relationships" => $home_relationships,
        "school_relationships" => $school_relationships,
    ];

    $areas_of_concern = [
        "concerns" => $concerns,
        "other_concern" => $other_concern,
    ];

    $naratives = [
        "after_graduation_plans" => $after_graduation_plans,
        "yourself_in_10_years" => $yourself_in_10_years,
    ];

    // JSON encode the data
    $personalDataJson = json_encode($personal_data);
    $familyBackgroundJson = json_encode($family_background);
    $scholasticRecordJson = json_encode($scholastic_record);
    $healthConditionJson = json_encode($health_condition);
    $personalityDataJson = json_encode($personality_data);
    $socialRelationshipDataJson = json_encode($social_relationship_data);
    $areasOfConcernJson = json_encode($areas_of_concern);
    $narativesJson = json_encode($naratives);

    // Prepare the SQL query for update
    $query = "UPDATE student_inventory SET personal_data = ?, family_background = ?, scholastic_record = ?, 
    health_condition = ?, personality_data = ?, social_relationship_data = ?, areas_of_concern = ?, naratives = ? WHERE id = ?";

    $stmt = $conn->prepare($query);
    $stmt->bind_param(
        "ssssssssi",
        $personalDataJson,
        $familyBackgroundJson,
        $scholasticRecordJson,
        $healthConditionJson,
        $personalityDataJson,
        $socialRelationshipDataJson,
        $areasOfConcernJson,
        $narativesJson,
        $student_id
    );

    if ($stmt->execute()) {
        header("Location: " . BASE_URL . "student-inventory/");
        exit();
    } else {
        echo "Failed to update: " . $stmt->error; // Provide error details
    }

    $stmt->close();
}
?>

<!-- HTML Form for Editing -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Edit Inventory</title>
    <?php include_once("../partials/html.head.php"); ?>
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">

        <?php include_once("../partials/navbar.php"); ?>
        <?php include_once("../partials/sidebar.php"); ?>

        <div class="content-wrapper pt-3">
            <section class="content">
                <div class="container-fluid">
                    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'] . '?id=' . $student_id); ?>" method="POST">
                        <div class="card">
                            <h5 class="card-header">Edit Student</h5>
                            <div class="card-body">
                                <div class="bs-stepper" id="stepper">
                                    <div class="bs-stepper-header" role="tablist">
                                        <div class="step" data-target="#personal-family-part">
                                            <button type="button" class="step-trigger" role="tab" aria-controls="personal-family-part" id="personal-family-part-trigger">
                                                <span class="bs-stepper-circle">1</span>
                                                <span class="bs-stepper-label">Personal Data</span>
                                            </button>
                                        </div>
                                        <div class="line"></div>
                                        <div class="step" data-target="#scholastic-health-part">
                                            <button type="button" class="step-trigger" role="tab" aria-controls="scholastic-health-part" id="scholastic-health-part-trigger">
                                                <span class="bs-stepper-circle">2</span>
                                                <span class="bs-stepper-label">Scholastic</span>
                                            </button>
                                        </div>
                                        <div class="line"></div>
                                        <div class="step" data-target="#social-areas-part">
                                            <button type="button" class="step-trigger" role="tab" aria-controls="social-areas-part" id="social-areas-part-trigger">
                                                <span class="bs-stepper-circle">3</span>
                                                <span class="bs-stepper-label">Social Relationship Data</span>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="bs-stepper-content">
                                        <!-- Step 1: Personal Data & Family Background -->
                                        <div id="personal-family-part" class="content" role="tabpanel" aria-labelledby="personal-family-part-trigger">
                                            <div class="card-body border m-4 rounded shadow-sm">
                                                <div class="text-h6 mb-3 bg-primary w-100 py-2 pl-2 rounded-sm">I. Personal Data</div>
                                                <div class="row">
                                                    <div class="col-4 mb-3">
                                                        <label class="form-label" for="fullname">Student Name</label>
                                                        <input type="text" class="form-control" id="fullname" name="fullname" value="<?php echo htmlspecialchars($personal_data['fullname'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-4 mb-3">
                                                        <label class="form-label" for="age">Age</label>
                                                        <input type="number" class="form-control" id="age" name="age" value="<?php echo htmlspecialchars($personal_data['age'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-4 mb-3">
                                                        <div class="form-group">
                                                            <label class="form-label" for="sex">Sex</label>
                                                            <select class="form-control select2" style="width: 100%;" name="sex" id="sex">
                                                                <option value="" disabled>Select</option>
                                                                <option value="male" <?php echo (isset($personal_data['sex']) && $personal_data['sex'] == 'male') ? 'selected' : ''; ?>>Male</option>
                                                                <option value="female" <?php echo (isset($personal_data['sex']) && $personal_data['sex'] == 'female') ? 'selected' : ''; ?>>Female</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-4 mb-3">
                                                        <label class="form-label" for="religion">Religion</label>
                                                        <input type="text" class="form-control" id="religion" name="religion" value="<?php echo htmlspecialchars($personal_data['religion'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-4 mb-3">
                                                        <label class="form-label" for="nickname">Nickname</label>
                                                        <input type="text" class="form-control" id="nickname" name="nickname" value="<?php echo htmlspecialchars($personal_data['nickname'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-4 mb-3">
                                                        <label for="StudentContact" class="form-label">Contact Number</label>
                                                        <input type="text" id="StudentContact" class="form-control" name="StudentContact" value="<?php echo htmlspecialchars($personal_data['contactNumber'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-6 mb-3">
                                                        <label class="form-label" for="fbAccount">Facebook Account</label>
                                                        <input type="text" class="form-control" id="fbAccount" name="fbAccount" value="<?php echo htmlspecialchars($personal_data['fbAccount'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-6 mb-3">
                                                        <label class="form-label" for="dob">Date of Birth</label>
                                                        <input type="date" class="form-control" id="dob" name="dob" value="<?php echo htmlspecialchars($personal_data['dob'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-6 mb-3">
                                                        <label class="form-label" for="birthPlace">Birthplace</label>
                                                        <input type="text" class="form-control" id="birthPlace" name="birthPlace" value="<?php echo htmlspecialchars($personal_data['birthPlace'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-6 mb-3">
                                                        <label class="form-label" for="presentAddress">Present Address</label>
                                                        <input type="text" class="form-control" id="presentAddress" name="presentAddress" value="<?php echo htmlspecialchars($personal_data['presentAddress'] ?? ''); ?>" />
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="card-body border m-4 rounded shadow-sm">
                                                <div class="text-h6 mb-3 bg-primary w-100 py-2 pl-2 rounded-sm">II. Family Background</div>
                                                <div class="row">
                                                    <div class="col-5 mb-3">
                                                        <label class="form-label" for="fatherName">Father's Name</label>
                                                        <input type="text" class="form-control" id="fatherName" name="fatherName" value="<?php echo htmlspecialchars($family_background['fatherName'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-5 mb-3">
                                                        <label class="form-label" for="fatherAge">Age</label>
                                                        <input type="number" class="form-control" id="fatherAge" name="fatherAge" value="<?php echo htmlspecialchars($family_background['fatherAge'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-2 d-flex align-items-center mt-3">
                                                        <div class="icheck-primary d-inline">
                                                            <input type="checkbox" class="status-checkbox" id="fatherStatusLiving" name="fatherStatus" value="Living" <?php echo (isset($family_background['fatherStatus']) && $family_background['fatherStatus'] == 'Living') ? 'checked' : ''; ?>>
                                                            <label for="fatherStatusLiving">Living</label>
                                                        </div>
                                                        <div class="icheck-primary d-inline ml-3">
                                                            <input type="checkbox" class="status-checkbox" id="fatherStatusDeceased" name="fatherStatus" value="Deceased" <?php echo (isset($family_background['fatherStatus']) && $family_background['fatherStatus'] == 'Deceased') ? 'checked' : ''; ?>>
                                                            <label for="fatherStatusDeceased">Deceased</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-6 mb-3">
                                                        <label class="form-label" for="fatherOccupation">Occupation</label>
                                                        <input type="text" class="form-control" name="fatherOccupation" id="fatherOccupation" value="<?php echo htmlspecialchars($family_background['fatherOccupation'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-6 mb-3">
                                                        <label class="form-label" for="fatherWorkplace">Workplace</label>
                                                        <input type="text" class="form-control" id="fatherWorkplace" name="fatherWorkplace" value="<?php echo htmlspecialchars($family_background['fatherWorkplace'] ?? ''); ?>" placeholder="Just write N/A(not applicable)" />
                                                    </div>
                                                    <div class="col-6 mb-3">
                                                        <label class="form-label" for="fatherEduAtt">Highest Educational Attainment</label>
                                                        <input type="text" class="form-control" id="fatherEduAtt" name="fatherEduAtt" value="<?php echo htmlspecialchars($family_background['fatherEduAtt'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-6 mb-3">
                                                        <label for="fatherContact" class="form-label">Contact#</label>
                                                        <input type="text" id="fatherContact" name="fatherContact" class="form-control" value="<?php echo htmlspecialchars($family_background['fatherContact'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-12 border border-dark mb-4"></div>

                                                    <div class="col-5 mb-3">
                                                        <label for="motherName" class="form-label">Mother's Name</label>
                                                        <input type="text" class="form-control" name="motherName" id="motherName" value="<?php echo htmlspecialchars($family_background['motherName'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-5 mb-3">
                                                        <label for="motherAge" class="form-label">Age</label>
                                                        <input type="number" class="form-control" name="motherAge" id="motherAge" value="<?php echo htmlspecialchars($family_background['motherAge'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-2 d-flex align-items-center mt-3">
                                                        <div class="icheck-primary d-inline">
                                                            <input type="checkbox" id="status-checkbox" name="motherStatus" value="Living" <?php echo (isset($family_background['motherStatus']) && $family_background['motherStatus'] == 'Living') ? 'checked' : ''; ?>>
                                                            <label for="motherStatusLiving">Living</label>
                                                        </div>
                                                        <div class="icheck-primary d-inline ml-3">
                                                            <input type="checkbox" id="status-checkbox" name="motherStatus" value="Deceased" <?php echo (isset($family_background['motherStatus']) && $family_background['motherStatus'] == 'Deceased') ? 'checked' : ''; ?>>
                                                            <label for="motherStatusDeceased">Deceased</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-6 mb-3">
                                                        <label for="motherOccupation" class="form-label">Occupation</label>
                                                        <input type="text" class="form-control" name="motherOccupation" id="motherOccupation" value="<?php echo htmlspecialchars($family_background['motherOccupation'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-6 mb-3">
                                                        <label for="motherWorkplace" class="form-label">Workplace</label>
                                                        <input type="text" class="form-control" name="motherWorkplace" id="motherWorkplace" value="<?php echo htmlspecialchars($family_background['motherWorkplace'] ?? ''); ?>" placeholder="Just write N/A(not applicable)" />
                                                    </div>
                                                    <div class="col-6 mb-3">
                                                        <label for="motherEduAtt" class="form-label">Highest Educational Attainment</label>
                                                        <input type="text" class="form-control" name="motherEduAtt" id="motherEduAtt" value="<?php echo htmlspecialchars($family_background['motherEduAtt'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-6 mb-3">
                                                        <label for="motherContact" class="form-label">Contact#</label>
                                                        <input type="text" id="motherContact" name="motherContact" class="form-control" value="<?php echo htmlspecialchars($family_background['motherContact'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-12 border border-dark mt-4"></div>

                                                    <div class="col-6 mb-3">
                                                        <label for="monthlyIncome" class="form-label">Estimated Monthly Income</label>
                                                        <input type="number" class="form-control" name="monthlyIncome" id="monthlyIncome" value="<?php echo htmlspecialchars($family_background['monthlyIncome'] ?? ''); ?>" />
                                                    </div>
                                                </div>
                                                <div class="">
                                                    <span class="fs-4"><b>Check which of the following are applicable:</b></span>
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-12 mt-3">
                                                        <p class="text-bold">Check which of the following are applicable:</p>
                                                        <div class="d-flex flex-wrap align-items-center">
                                                            <div class="icheck-primary mr-4 mb-2">
                                                                <input type="checkbox" class="status-checkbox" id="ParentsLivingTogether" name="parentsStatus[]" value="Parents living together"
                                                                    <?php echo (isset($family_background['parentsStatus']) && in_array('Parents living together', (array)$family_background['parentsStatus'])) ? 'checked' : ''; ?>>
                                                                <label for="ParentsLivingTogether">Parents living together</label>
                                                            </div>
                                                            <div class="icheck-primary mr-4 mb-2">
                                                                <input type="checkbox" class="status-checkbox" id="ParentSeparated" name="parentsStatus[]" value="Parent separated"
                                                                    <?php echo (isset($family_background['parentsStatus']) && in_array('Parent separated', (array)$family_background['parentsStatus'])) ? 'checked' : ''; ?>>
                                                                <label for="ParentSeparated">Parent Separated</label>
                                                            </div>
                                                            <div class="icheck-primary mr-4 mb-2">
                                                                <input type="checkbox" class="status-checkbox" id="ParentsWorkingAbroad" name="parentsStatus[]" value="Parents Working Abroad"
                                                                    <?php echo (isset($family_background['parentsStatus']) && in_array('Parents Working Abroad', (array)$family_background['parentsStatus'])) ? 'checked' : ''; ?>>
                                                                <label for="ParentsWorkingAbroad">Parents Working Abroad</label>
                                                            </div>
                                                            <div class="icheck-primary mr-4 mb-2">
                                                                <input type="checkbox" class="status-checkbox" id="FatherRemarried" name="parentsStatus[]" value="Father re-married"
                                                                    <?php echo (isset($family_background['parentsStatus']) && in_array('Father re-married', (array)$family_background['parentsStatus'])) ? 'checked' : ''; ?>>
                                                                <label for="FatherRemarried">Father re-married</label>
                                                            </div>
                                                            <div class="icheck-primary mr-4 mb-2">
                                                                <input type="checkbox" class="status-checkbox" id="MotherRemarried" name="parentsStatus[]" value="Mother re-married"
                                                                    <?php echo (isset($family_background['parentsStatus']) && in_array('Mother re-married', (array)$family_background['parentsStatus'])) ? 'checked' : ''; ?>>
                                                                <label for="MotherRemarried">Mother re-married</label>
                                                            </div>
                                                            <div class="icheck-primary mr-4 mb-2">
                                                                <input type="checkbox" class="status-checkbox" id="SingleParent" name="parentsStatus[]" value="Single Parent"
                                                                    <?php echo (isset($family_background['parentsStatus']) && in_array('Single Parent', (array)$family_background['parentsStatus'])) ? 'checked' : ''; ?>>
                                                                <label for="SingleParent">Single Parent</label>
                                                            </div>
                                                            <div class="icheck-primary mr-4 mb-2">
                                                                <input type="checkbox" class="status-checkbox" id="Widow" name="parentsStatus[]" value="Widow"
                                                                    <?php echo (isset($family_background['parentsStatus']) && in_array('Widow', (array)$family_background['parentsStatus'])) ? 'checked' : ''; ?>>
                                                                <label for="Widow">Widow</label>
                                                            </div>
                                                            <div class="icheck-primary mr-4 mb-2">
                                                                <input type="checkbox" class="status-checkbox" id="NA" name="parentsStatus[]" value="N/A"
                                                                    <?php echo (isset($family_background['parentsStatus']) && in_array('N/A', (array)$family_background['parentsStatus'])) ? 'checked' : ''; ?>>
                                                                <label for="NA">N/A</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-12 mt-3">
                                                        <p class="text-bold">You are living with whom now?</p>
                                                        <div class="d-flex flex-wrap align-items-center">
                                                            <div class="icheck-primary mr-4">
                                                                <input type="checkbox" class="status-checkbox" id="withParents" name="livingWith[]" value="Parents"
                                                                    <?php echo in_array("Parents", $familyBackground["livingWith"]) ? 'checked' : ''; ?>>
                                                                <label for="withParents">Parents</label>
                                                            </div>
                                                            <div class="icheck-primary mr-4">
                                                                <input type="checkbox" class="status-checkbox" id="withFather" name="livingWith[]" value="Father only"
                                                                    <?php echo in_array("Father only", $familyBackground["livingWith"]) ? 'checked' : ''; ?>>
                                                                <label for="withFather">Father Only</label>
                                                            </div>
                                                            <div class="icheck-primary mr-4">
                                                                <input type="checkbox" class="status-checkbox" id="withMother" name="livingWith[]" value="Mother only"
                                                                    <?php echo in_array("Mother only", $familyBackground["livingWith"]) ? 'checked' : ''; ?>>
                                                                <label for="withMother">Mother Only</label>
                                                            </div>
                                                            <div class="icheck-primary mr-4">
                                                                <input type="checkbox" class="status-checkbox" id="withGrandParents" name="livingWith[]" value="Grandparents"
                                                                    <?php echo in_array("Grandparents", $familyBackground["livingWith"]) ? 'checked' : ''; ?>>
                                                                <label for="withGrandParents">Grandparents</label>
                                                            </div>
                                                            <div class="form-group row ml-3 mt-3 align-items-center">
                                                                <label for="Other" class="col-auto col-form-label pr-2">Others, specify:</label>
                                                                <div class="col">
                                                                    <input type="text" class="form-control form-control-sm" id="livingWith" name="livingWith[]" placeholder="Enter Living with whom">
                                                                    <?php echo in_array("Enter Living with whom", $familyBackground["livingWith"]) ? 'checked' : ''; ?>>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row mt-4">
                                                    <div class="col-6 mb-3 ">
                                                        <label for="fatherAttitude" class="form-label">Describe your father's attitude and values</label>
                                                        <textarea class="form-control" id="fatherAttitude" name="fatherAttitude" rows="3"><?php echo htmlspecialchars($family_background['fatherAttitude'] ?? ''); ?></textarea>
                                                    </div>

                                                    <div class="col-6 mb-3">
                                                        <label for="motherAttitude" class="form-label">Describe your mother's attitude and values</label>
                                                        <textarea class="form-control" id="motherAttitude" name="motherAttitude" rows="3"><?php echo htmlspecialchars($family_background['motherAttitude'] ?? ''); ?></textarea>
                                                    </div>

                                                    <div class="col-6 mb-3">
                                                        <label for="familyMembers " class="form-label">Including yourself, how many children are there in your family?</label>
                                                        <input type="number" class="form-control" name="familyMembers" id="familyMembers" value="<?php echo htmlspecialchars($family_background['familyMembers'] ?? ''); ?>" />
                                                    </div>

                                                    <div class="col-6 mb-3">
                                                        <label for="familyMembersStudying">How many are studying?</label>
                                                        <input type="number" id="familyMembersStudying" class="form-control" name="familyMembersStudying" value="<?php echo htmlspecialchars($family_background['familyMembersStudying'] ?? ''); ?>" />
                                                    </div>

                                                    <div class="col-12 border border-dark mb-4"></div>

                                                    <div class="col-6 mb-3">
                                                        <label for="guardianName" class="form-label">Guardian’s Name</label>
                                                        <input type="text" class="form-control" id="guardianName" name="guardianName" value="<?php echo htmlspecialchars($family_background['guardianName'] ?? ''); ?>" />
                                                    </div>

                                                    <div class="col-6 mb-3">
                                                        <label for="guardianContact">Contact#</label>
                                                        <input type="text" class="form-control" id="guardianContact" name="guardianContact" value="<?php echo htmlspecialchars($family_background['guardianContact'] ?? ''); ?>" />
                                                    </div>

                                                    <div class="col-6 mb-3">
                                                        <label for="relationship">Relationship</label>
                                                        <input type="text" class="form-control" id="relationship" name="relationship" value="<?php echo htmlspecialchars($family_background['relationship'] ?? ''); ?>" />
                                                    </div>

                                                    <div class="col-6 mb-3">
                                                        <label for="guardianAddress">Address</label>
                                                        <input type="text" class="form-control" id="guardianAddress" name="guardianAddress" value="<?php echo htmlspecialchars($family_background['guardianAddress'] ?? ''); ?>" />
                                                    </div>
                                                </div>
                                                <button class="btn btn-primary float-right" type="button" onclick="stepper.next()">Next</button>
                                            </div>
                                        </div>

                                        <!-- Step 2: Scholastic Record & Health Condition -->
                                        <div id="scholastic-health-part" class="content" role="tabpanel" aria-labelledby="scholastic-health-part-trigger">
                                            <div class="card-body border m-4 rounded shadow-sm">
                                                <div class="text-h6 mb-3 bg-primary w-100 py-2 pl-2 rounded-sm">III. Scholastic Record</div>
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="grade6_school_attended" class="form-label">School Attended (Grade Six)</label>
                                                        <input type="text" class="form-control" name="grade6_school_attended" id="grade6_school_attended" value="<?php echo htmlspecialchars($scholastic_record['grade6_school_attended'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="grade6_school_address" class="form-label">School Address</label>
                                                        <input type="text" class="form-control" name="grade6_school_address" id="grade6_school_address" value="<?php echo htmlspecialchars($scholastic_record['grade6_school_address'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="current_school" class="form-label">Current School</label>
                                                        <input type="text" class="form-control" name="current_school" id="current_school" value="<?php echo htmlspecialchars($scholastic_record['current_school'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="current_school_address" class="form-label">Current School Address</label>
                                                        <input type="text" class="form-control" name="current_school_address" id="current_school_address" value="<?php echo htmlspecialchars($scholastic_record['current_school_address'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="current_year_section" class="form-label">Current Year and Section</label>
                                                        <input type="text" class="form-control" id="current_year_section" name="current_year_section" value="<?php echo htmlspecialchars($scholastic_record['current_year_section'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="transfer_last_school" class="form-label">(For Transferees Only) School Last Attended</label>
                                                        <input type="text" class="form-control" id="transfer_last_school" name="transfer_last_school" value="<?php echo htmlspecialchars($scholastic_record['transfer_last_school'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="transfer_school_address" class="form-label">(For Transferees Only) School Address</label>
                                                        <input type="text" class="form-control" id="transfer_school_address" name="transfer_school_address" value="<?php echo htmlspecialchars($scholastic_record['transfer_school_address'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="honors_awards" class="form-label">Honor/s or Award/s Received in your previous grade</label>
                                                        <input type="text" class="form-control" id="honors_awards" name="honors_awards" value="<?php echo htmlspecialchars($scholastic_record['honors_awards'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="best_subjects" class="form-label">Best liked subject/s</label>
                                                        <input type="text" class="form-control" id="best_subjects" name="best_subjects" value="<?php echo htmlspecialchars($scholastic_record['best_subjects'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="least_subjects" class="form-label">Least liked subject/s</label>
                                                        <input type="text" class="form-control" id="least_subjects" name="least_subjects" value="<?php echo htmlspecialchars($scholastic_record['least_subjects'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-md-12 mb-3">
                                                        <label for="academic_strand" class="form-label">What Academic strand are you taking, or do you intend to take in your K12 Program?</label>
                                                        <input type="text" class="form-control" id="academic_strand" name="academic_strand" value="<?php echo htmlspecialchars($scholastic_record['academic_strand'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label for="course_choice_1" class="form-label">1st Choice</label>
                                                        <input type="text" class="form-control" id="course_choice_1" name="course_choice_1" value="<?php echo htmlspecialchars($scholastic_record['course_choice_1'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label for="course_choice_2" class="form-label">2nd Choice</label>
                                                        <input type="text" class="form-control" id="course_choice_2" name="course_choice_2" value="<?php echo htmlspecialchars($scholastic_record['course_choice_2'] ?? ''); ?>" />
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label for="course_choice_3" class="form-label">3rd Choice</label>
                                                        <input type="text" class="form-control" id="course_choice_3" name="course_choice_3" value="<?php echo htmlspecialchars($scholastic_record['course_choice_3'] ?? ''); ?>" />
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Section IV: Health Condition -->
                                            <div class="card-body border m-4 rounded shadow-sm">
                                                <div class="text-h6 mb-3 bg-primary w-100 py-2 pl-2 rounded-sm">IV. Health Condition</div>
                                                <div class="row">
                                                    <div class="row mb-3">
                                                        <div class="col-12 mt-3">
                                                            <p class="text-bold">Check which of the following medical conditions are applicable:</p>
                                                            <div class="d-flex flex-wrap align-items-center">
                                                                <div class="icheck-primary mr-4 mb-2">
                                                                    <input type="checkbox" class="condition-checkbox" id="Asthma" name="medicalConditions[]" value="Asthma" <?php echo (isset($medicalConditions) && in_array("Asthma", $medicalConditions)) ? 'checked' : ''; ?>>
                                                                    <label for="Asthma">Asthma</label>
                                                                </div>
                                                                <div class="icheck-primary mr-4 mb-2">
                                                                    <input type="checkbox" class="condition-checkbox" id="HeartDiseases" name="medicalConditions[]" value="Heart Diseases" <?php echo (isset($medicalConditions) && in_array("Heart Diseases", $medicalConditions)) ? 'checked' : ''; ?>>
                                                                    < label for="HeartDiseases">Heart Diseases</label>
                                                                </div>
                                                                <div class="icheck-primary mr-4 mb-2">
                                                                    <input type="checkbox" class="condition-checkbox" id="Smallpox" name="medicalConditions[]" value="Smallpox" <?php echo (isset($medicalConditions) && in_array("Smallpox", $medicalConditions)) ? 'checked' : ''; ?>>
                                                                    <label for="Smallpox">Smallpox</label>
                                                                </div>
                                                                <div class="icheck-primary mr-4 mb-2">
                                                                    <input type="checkbox" class="condition-checkbox" id="TyphoidFever" name="medicalConditions[]" value="Typhoid Fever" <?php echo (isset($medicalConditions) && in_array("Typhoid Fever", $medicalConditions)) ? 'checked' : ''; ?>>
                                                                    <label for="TyphoidFever">Typhoid Fever</label>
                                                                </div>
                                                                <div class="icheck-primary mr-4 mb-2">
                                                                    <input type="checkbox" class="condition-checkbox" id="HearingDefects" name="medicalConditions[]" value="Hearing Defects" <?php echo (isset($medicalConditions) && in_array("Hearing Defects", $medicalConditions)) ? 'checked' : ''; ?>>
                                                                    <label for="HearingDefects">Hearing Defects</label>
                                                                </div>
                                                                <div class="icheck-primary mr-4 mb-2">
                                                                    <input type="checkbox" class="condition-checkbox" id="Pneumonia" name="medicalConditions[]" value="Pneumonia" <?php echo (isset($medicalConditions) && in_array("Pneumonia", $medicalConditions)) ? 'checked' : ''; ?>>
                                                                    <label for="Pneumonia">Pneumonia</label>
                                                                </div>
                                                                <div class="icheck-primary mr-4 mb-2">
                                                                    <input type="checkbox" class="condition-checkbox" id="Epilepsy" name="medicalConditions[]" value="Epilepsy" <?php echo (isset($medicalConditions) && in_array("Epilepsy", $medicalConditions)) ? 'checked' : ''; ?>>
                                                                    <label for="Epilepsy">Epilepsy</label>
                                                                </div>
                                                                <div class="icheck-primary mr-4 mb-2">
                                                                    <input type="checkbox" class="condition-checkbox" id="FrequentHeadaches" name="medicalConditions[]" value="Frequent Headaches" <?php echo (isset($medicalConditions) && in_array("Frequent Headaches", $medicalConditions)) ? 'checked' : ''; ?>>
                                                                    <label for="FrequentHeadaches">Frequent Headaches</label>
                                                                </div>
                                                                <div class="icheck-primary mr-4 mb-2">
                                                                    <input type="checkbox" class="condition-checkbox" id="Nervousness" name="medicalConditions[]" value="Nervousness" <?php echo (isset($medicalConditions) && in_array("Nervousness", $medicalConditions)) ? 'checked' : ''; ?>>
                                                                    <label for="Nervousness">Nervousness</label>
                                                                </div>
                                                                <div class="icheck-primary mr-4 mb-2">
                                                                    <input type="checkbox" class="condition-checkbox" id="Diabetes" name="medicalConditions[]" value="Diabetes" <?php echo (isset($medicalConditions) && in_array("Diabetes", $medicalConditions)) ? 'checked' : ''; ?>>
                                                                    <label for="Diabetes">Diabetes</label>
                                                                </div>
                                                                <div class="icheck-primary mr-4 mb-2">
                                                                    <input type="checkbox" class="condition-checkbox" id="EyeDefects" name="medicalConditions[]" value="Eye Defects" <?php echo (isset($medicalConditions) && in_array("Eye Defects", $medicalConditions)) ? 'checked' : ''; ?>>
                                                                    <label for="EyeDefects">Eye Defects</label>
                                                                </div>
                                                                <div class="icheck-primary mr-4 mb-2">
                                                                    <input type="checkbox" class="condition-checkbox" id="MedicalNA" name="medicalConditions[]" value="N/A" <?php echo (isset($medicalConditions) && in_array("N/A", $medicalConditions)) ? 'checked' : ''; ?>>
                                                                    <label for="MedicalNA">N/A</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12 mb-3">
                                                        <div class="col-md-12 mb-3">
                                                            <label class="form-label">Do you have allergies (e.g. food, medicine, etc.)? Please specify.</label>
                                                            <textarea class="form-control" name="allergies" rows="2"><?php echo htmlspecialchars($health_condition['allergies'] ?? ''); ?></textarea>
                                                        </div>

                                                        <div class="col-md-12 mb-3">
                                                            <label for="special_needs" class="form-label">Do you have other special needs or concerns? Please specify.</label>
                                                            <textarea class="form-control" id="special_needs" name="special_needs" rows="2"><?php echo htmlspecialchars($health_condition['special_needs'] ?? ''); ?></textarea>
                                                        </div>

                                                        <div class="col-md-12 mb-3">
                                                            <label for="accident_history" class="form-label">Have you been involved in any serious accident? If so, please specify.</label>
                                                            <textarea class="form-control" id="accident_history" name="accident_history" rows="2"><?php echo htmlspecialchars($health_condition['accident_history'] ?? ''); ?></textarea>
                                                        </div>

                                                        <div class="row mb-3">
                                                            <div class="col-12">
                                                                <label class="form-label fw-bold">
                                                                    Check those which you feel best describe your general personality make up:
                                                                </label>
                                                            </div>
                                                            <div class="row mb-3">
                                                                <div class="col-12 mt-3">
                                                                    <p class="text-bold">Check which of the following personality traits are applicable:</p>
                                                                    <div class="d-flex flex-wrap align-items-center">
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Lovable" name="personalityTraits[]" value="Lovable" <?php echo in_array("Lovable", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Lovable">Lovable</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Optimistic" name="personalityTraits[]" value="Optimistic" <?php echo in_array("Optimistic", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Optimistic">Optimistic</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Passive" name="personalityTraits[]" value="Passive" <?php echo in_array("Passive", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Passive">Passive</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Pessimistic" name="personalityTraits[]" value="Pessimistic" <?php echo in_array("Pessimistic", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Pessimistic">Pessimistic</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Quiet" name="personalityTraits[]" value="Quiet" <?php echo in_array("Quiet", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Quiet">Quiet</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Shy" name="personalityTraits[]" value="Shy" <?php echo in_array("Shy", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Shy">Shy</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Smart" name="personalityTraits[]" value="Smart" <?php echo in_array("Smart", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Smart">Smart</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Talented" name="personalityTraits[]" value="Talented" <?php echo in_array("Talented", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Talented">Talented</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Talkative" name="personalityTraits[]" value="Talkative" <?php echo in_array("Talkative", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Talkative">Talkative</label>
                                                                            </ ```php
                                                                                <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Moody" name="personalityTraits[]" value="Moody" <?php echo in_array("Moody", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Moody">Moody</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Neat" name="personalityTraits[]" value="Neat" <?php echo in_array("Neat", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Neat">Neat</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Patient" name="personalityTraits[]" value="Patient" <?php echo in_array("Patient", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Patient">Patient</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Persevering" name="personalityTraits[]" value="Persevering" <?php echo in_array("Persevering", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Persevering">Persevering</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Sarcastic" name="personalityTraits[]" value="Sarcastic" <?php echo in_array("Sarcastic", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Sarcastic">Sarcastic</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Sensitive" name="personalityTraits[]" value="Sensitive" <?php echo in_array("Sensitive", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Sensitive">Sensitive</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Stubborn" name="personalityTraits[]" value="Stubborn" <?php echo in_array("Stubborn", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Stubborn">Stubborn</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Submissive" name="personalityTraits[]" value="Submissive" <?php echo in_array("Submissive", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Submissive">Submissive</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Thoughtful" name="personalityTraits[]" value="Thoughtful" <?php echo in_array("Thoughtful", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Thoughtful">Thoughtful</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Nervous" name="personalityTraits[]" value="Nervous" <?php echo in_array("Nervous", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Nervous">Nervous</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Aggressive" name="personalityTraits[]" value="Aggressive" <?php echo in_array("Aggressive", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Aggressive">Aggressive</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Confident" name="personalityTraits[]" value="Confident" <?php echo in_array("Confident", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Confident">Confident</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Dull" name="personalityTraits[]" value="Dull" <?php echo in_array("Dull", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Dull">Dull</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="FeelsInferior" name="personalityTraits[]" value="Feels Inferior" <?php echo in_array("Feels Inferior", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="FeelsInferior">Feels Inferior</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Timid" name="personalityTraits[]" value="Timid" <?php echo in_array("Timid", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Timid">Timid</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Jealous" name="personalityTraits[]" value="Jealous" <?php echo in_array("Jealous", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Jealous">Jealous</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Friendly" name="personalityTraits[]" value="Friendly" <?php echo in_array("Friendly", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Friendly">Friendly</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="EasilyConfused" name="personalityTraits[]" value="Easily Confused" <?php echo in_array("Easily Confused", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="EasilyConfused">Easily Confused</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Conscientious" name="personalityTraits[]" value="Conscientious" <?php echo in_array("Conscientious", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Conscientious">Conscientious</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Anxious" name="personalityTraits[]" value="Anxious" <?php echo in_array("Anxious", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Anxious">Anxious</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Calm" name="personalityTraits[]" value="Calm" <?php echo in_array("Calm", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Calm">Calm</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Courteous" name="personalityTraits[]" value="Courteous" <?php echo in_array("Courteous", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Courteous">Courteous</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="EasilyExcited" name="personalityTraits[]" value="Easily Excited" <?php echo in_array("Easily Excited", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="EasilyExcited">Easily Excited</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Honest" name="personalityTraits[]" value="Honest" <?php echo in_array("Honest", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Honest">Honest</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Independent" name="personalityTraits[]" value="Independent" <?php echo in_array("Independent", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Independent">Independent</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Lazy" name="personalityTraits[]" value="Lazy" <?php echo in_array("Lazy", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Lazy">Lazy</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="LacksMotivation" name="personalityTraits[]" value="Lacks Motivation" <?php echo in_array("Lacks Motivation", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="LacksMotivation">Lacks Motivation</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Cheerful" name="personalityTraits[]" value="Cheerful" <?php echo in_array("Cheerful", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Cheerful">Cheerful</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="Depressed" name="personalityTraits[]" value="Depressed" <?php echo in_array("Depressed", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="Depressed">Depressed</label>
                                                                        </div>
                                                                        <div class="icheck-primary mr-4 mb-2">
                                                                            <input type="checkbox" class="trait-checkbox" id="EasilyTired" name="personalityTraits[]" value="Easily Tired" <?php echo in_array("Easily Tired", $personalityTraits) ? 'checked' : ''; ?>>
                                                                            <label for="EasilyTired">Easily Tired</label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <button class="btn btn-secondary" type="button" onclick="stepper.previous()">Previous</button>
                                            <button class="btn btn-primary float-right" type="button" onclick="stepper.next()">Next</button>
                                        </div>

                                        <!-- Step 3: Social Relationship Data & Areas of Concern -->
                                        <div id="social-areas-part" class="content" role="tabpanel" aria-labelledby="social-areas-part-trigger">
                                            <div class="card-body border m-4 rounded shadow-sm">
                                                <div class="text-h6 mb-3 bg-primary w-100 py-2 pl-2 rounded-sm">V. Social Relationship Data</div>
                                                <div class="mt-3">
                                                    <label class="form-label fw-bold">
                                                        Write things about yourself <u>HONESTLY</u>. Words, phrases, or sentences will do.
                                                    </label>

                                                    <div class="mb-2">
                                                        <label for="things_you_like" class="form-label">What are the things you like?</label>
                                                        <textarea class="form-control" id="things_you_like" name="things_you_like" rows="2"><?php echo htmlspecialchars($social_relationship_data['things_you_like'] ?? ''); ?></textarea>
                                                    </div>

                                                    <div class="mb-2">
                                                        <label for="things_you_hate" class="form-label">What are the things you hate?</label>
                                                        <textarea class="form-control" id="things_you_hate" name="things_you_hate" rows="2"><?php echo htmlspecialchars($social_relationship_data['things_you_hate'] ?? ''); ?></textarea>
                                                    </div>

                                                    <div class="mb-2">
                                                        <label for="free_time_activities" class="form-label">
                                                            What do you do during your free time? Talent/Skills:
                                                        </label>
                                                        <textarea class="form-control" id="free_time_activities" name="free_time_activities" rows="2"><?php echo htmlspecialchars($social_relationship_data['free_time_activities'] ?? ''); ?></textarea>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Section VI: Social Relationships Data -->
                                            <div class="card-body border m-4 rounded shadow-sm">
                                                <div class="text-h6 mb-3 bg-primary w-100 py-2 pl-2 rounded-sm">VI. Social Relationships Data</div>
                                                <p class="fw-bold">Please check any of the items that apply to you in terms of relationship with others:</p>
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">At home:</ ```php
                                                            </label>
                                                        <div class="row mb-3">
                                                            <div class="col-12 mt-3">
                                                                <p class="text-bold">Check which of the following family relations are applicable:</p>
                                                                <div class="d-flex flex-wrap align-items-center">
                                                                    <div class="icheck-primary mr-4 mb-2">
                                                                        <input type="checkbox" class="family-checkbox" id="DiscussesFather" name="familyRelations[]" value="Discusses problems with father" <?php echo in_array("Discusses problems with father", $familyRelations) ? 'checked' : ''; ?>>
                                                                        <label for="DiscussesFather">Discusses problems with father</label>
                                                                    </div>
                                                                    <div class="icheck-primary mr-4 mb-2">
                                                                        <input type="checkbox" class="family-checkbox" id="DiscussesMother" name="familyRelations[]" value="Discusses problems with mother" <?php echo in_array("Discusses problems with mother", $familyRelations) ? 'checked' : ''; ?>>
                                                                        <label for="DiscussesMother">Discusses problems with mother</label>
                                                                    </div>
                                                                    <div class="icheck-primary mr-4 mb-2">
                                                                        <input type="checkbox" class="family-checkbox" id="EnjoysSiblings" name="familyRelations[]" value="Enjoys the company of siblings" <?php echo in_array("Enjoys the company of siblings", $familyRelations) ? 'checked' : ''; ?>>
                                                                        <label for="EnjoysSiblings">Enjoys the company of siblings</label>
                                                                    </div>
                                                                    <div class="icheck-primary mr-4 mb-2">
                                                                        <input type="checkbox" class="family-checkbox" id="EnjoysFamilyOutings" name="familyRelations[]" value="Enjoys family outings/affairs" <?php echo in_array("Enjoys family outings/affairs", $familyRelations) ? 'checked' : ''; ?>>
                                                                        <label for="EnjoysFamilyOutings">Enjoys family outings/affairs</label>
                                                                    </div>
                                                                    <div class="icheck-primary mr-4 mb-2">
                                                                        <input type="checkbox" class="family-checkbox" id="HelpsHousehold" name="familyRelations[]" value="Helping in household chores voluntarily" <?php echo in_array("Helping in household chores voluntarily", $familyRelations) ? 'checked' : ''; ?>>
                                                                        <label for="HelpsHousehold">Helping in household chores voluntarily</label>
                                                                    </div>
                                                                    <div class="icheck-primary mr-4 mb-2">
                                                                        <input type="checkbox" class="family-checkbox" id="Generous" name="familyRelations[]" value="Generous with his/her things" <?php echo in_array("Generous with his/her things", $familyRelations) ? 'checked' : ''; ?>>
                                                                        <label for="Generous">Generous with his/her things</label>
                                                                    </div>
                                                                    <div class="icheck-primary mr-4 mb-2">
                                                                        <input type="checkbox" class="family-checkbox" id="Demanding" name="familyRelations[]" value="Demanding" <?php echo in_array("Demanding", $familyRelations) ? 'checked' : ''; ?>>
                                                                        <label for="Demanding">Demanding</label>
                                                                    </div>
                                                                    <div class="icheck-primary mr-4 mb-2">
                                                                        <input type="checkbox" class="family-checkbox" id="FamiliarPeopleOnly" name="familyRelations[]" value="Goes only with familiar people" <?php echo in_array("Goes only with familiar people", $familyRelations) ? 'checked' : ''; ?>>
                                                                        <label for="FamiliarPeopleOnly">Goes only with familiar people</label>
                                                                    </div>
                                                                    <div class="icheck-primary mr-4 mb-2">
                                                                        <input type="checkbox" class="family-checkbox" id="PrefersSolitude" name="familyRelations[]" value="Prefers to be left alone" <?php echo in_array("Prefers to be left alone", $familyRelations) ? 'checked' : ''; ?>>
                                                                        <label for="PrefersSolitude">Prefers to be left alone</label>
                                                                    </div>
                                                                    <div class="icheck-primary mr-4 mb-2">
                                                                        <input type="checkbox" class="family-checkbox" id="OftenFights" name="familyRelations[]" value="Often fights with people in the house" <?php echo in_array("Often fights with people in the house", $familyRelations) ? 'checked' : ''; ?>>
                                                                        <label for="OftenFights">Often fights with people in the house</label>
                                                                    </div>
                                                                    <div class="icheck-primary mr-4 mb-2">
                                                                        <input type="checkbox" class="family-checkbox" id="DifficultToDeal" name="familyRelations[]" value="Difficult to deal with" <?php echo in_array("Difficult to deal with", $familyRelations) ? 'checked' : ''; ?>>
                                                                        <label for="DifficultToDeal">Difficult to deal with</label>
                                                                    </div>
                                                                    <div class="icheck-primary mr-4 mb-2">
                                                                        <input type="checkbox" class="family-checkbox" id="SiblingConflicts" name="familyRelations[]" value="Always had conflict with other siblings" <?php echo in_array("Always had conflict with other siblings", $familyRelations) ? 'checked' : ''; ?>>
                                                                        <label for="SiblingConflicts">Always had conflict with other siblings</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-bold">In school:</label>
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">In school:</label>
                                                    <div class="row">
                                                        <div class="row mb-3">
                                                            <div class="col-12 mt-3">
                                                                <p class="text-bold">Check which of the following school relations are applicable:</p>
                                                                <div class="d-flex flex-wrap align-items-center">
                                                                    <div class="icheck-primary mr-4 mb-2">
                                                                        <input type="checkbox" class="status-checkbox" id="PreferFollower" name="schoolRelations[]" value="Would rather be a follower" <?php echo in_array("Would rather be a follower", $schoolRelations) ? 'checked' : ''; ?>>
                                                                        <label for="PreferFollower">Would rather be a follower</label>
                                                                    </div>
                                                                    <div class="icheck-primary mr-4 mb-2">
                                                                        <input type="checkbox" class="status-checkbox" id="LookedAsLeader" name="schoolRelations[]" value="Is looked as a leader" <?php echo in_array("Is looked as a leader", $schoolRelations) ? 'checked' : ''; ?>>
                                                                        <label for="LookedAsLeader">Is looked as a leader</label>
                                                                    </div>
                                                                    <div class="icheck-primary mr-4 mb-2">
                                                                        <input type="checkbox" class="status-checkbox" id="FriendlyAtSchool" name="schoolRelations[]" value="Friendly with people in school" <?php echo in_array("Friendly with people in school", $schoolRelations) ? 'checked' : ''; ?>>
                                                                        <label for="FriendlyAtSchool">Friendly with people in school</label>
                                                                    </div>
                                                                    <div class="icheck-primary mr-4 mb-2">
                                                                        <input type="checkbox" class="status-checkbox" id="AfraidOfTeachers" name="schoolRelations[]" value="Afraid of teachers/other students" <?php echo in_array("Afraid of teachers/other students", $schoolRelations) ? 'checked' : ''; ?>>
                                                                        <label for="AfraidOfTeachers">Afraid of teachers/other students</label>
                                                                    </div>
                                                                    <div class="icheck-primary mr-4 mb-2">
                                                                        <input type="checkbox" class="status-checkbox" id="EnjoysClassmates" name="schoolRelations[]" value="Enjoys the company of classmates" <?php echo in_array("Enjoys the company of classmates", $schoolRelations) ? 'checked' : ''; ?>>
                                                                        <label for="EnjoysClassmates">Enjoys the company of classmates</label>
                                                                    </div>
                                                                    <div class="icheck-primary mr-4 mb-2">
                                                                        <input type="checkbox" class="status-checkbox" id="FamiliarPeopleOnly" name="schoolRelations[]" value="Goes only with familiar people" <?php echo in_array("Goes only with familiar people", $schoolRelations) ? 'checked' : ''; ?>>
                                                                        <label for="FamiliarPeopleOnly">Goes only with familiar people</label>
                                                                    </div>
                                                                    <div class="icheck-primary mr-4 mb-2">
                                                                        <input type="checkbox" class="status-checkbox" id="PreferAlone" name="schoolRelations[]" value="Would rather be alone" <?php echo in_array("Would rather be alone", $schoolRelations) ? 'checked' : ''; ?>>
                                                                        <label for="PreferAlone">Would rather be alone</label>
                                                                    </div>
                                                                    <div class="icheck-primary mr-4 mb-2">
                                                                        <input type="checkbox" class="status-checkbox" id="ConversationTrouble" name="schoolRelations[]" value="Having trouble in initiating conversation" <?php echo in_array("Having trouble in initiating conversation", $schoolRelations) ? 'checked' : ''; ?>>
                                                                        <label for="ConversationTrouble">Having trouble in initiating conversation</label>
                                                                    </div>
                                                                    <div class="icheck-primary mr-4 mb- 2">
                                                                        <input type="checkbox" class="status-checkbox" id="InterestedInClass" name="schoolRelations[]" value="Interested in class activities" <?php echo in_array("Interested in class activities", $schoolRelations) ? 'checked' : ''; ?>>
                                                                        <label for="InterestedInClass">Interested in class activities</label>
                                                                    </div>
                                                                    <div class="icheck-primary mr-4 mb-2">
                                                                        <input type="checkbox" class="status-checkbox" id="TroubleWithClassmates" name="schoolRelations[]" value="Always in trouble with classmates" <?php echo in_array("Always in trouble with classmates", $schoolRelations) ? 'checked' : ''; ?>>
                                                                        <label for="TroubleWithClassmates">Always in trouble with classmates</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Section VII: Areas of Concern -->
                                            <div class="card-body border m-4 rounded shadow-sm">
                                                <div class="text-h6 mb-3 bg-primary w-100 py-2 pl-2 rounded-sm">VII. Areas of Concern</div>
                                                <p>In what areas of concern do you want the guidance office to help you?</p>
                                                <div class="row mb-3">
                                                    <div class="col-12 mt-3">
                                                        <p class="text-bold">Check which of the following development areas are applicable:</p>
                                                        <div class="d-flex flex-wrap align-items-center">
                                                            <div class="icheck-primary mr-4 mb-2">
                                                                <input type="checkbox" class="status-checkbox" id="PersonalityDevelopment" name="developmentAreas[]" value="Personality Development" <?php echo in_array("Personality Development", $developmentAreas) ? 'checked' : ''; ?>>
                                                                <label for="PersonalityDevelopment">Personality Development</label>
                                                            </div>
                                                            <div class="icheck-primary mr-4 mb-2">
                                                                <input type="checkbox" class="status-checkbox" id="SocialRelationships" name="developmentAreas[]" value="Social Relationships" <?php echo in_array("Social Relationships", $developmentAreas) ? 'checked' : ''; ?>>
                                                                <label for="SocialRelationships">Social Relationships</label>
                                                            </div>
                                                            <div class="icheck-primary mr-4 mb-2">
                                                                <input type="checkbox" class="status-checkbox" id="FamilyRelationships" name="developmentAreas[]" value="Family Relationships" <?php echo in_array("Family Relationships", $developmentAreas) ? 'checked' : ''; ?>>
                                                                <label for="FamilyRelationships">Family Relationships</label>
                                                            </div>
                                                            <div class="icheck-primary mr-4 mb-2">
                                                                <input type="checkbox" class="status-checkbox" id="AcademicDevelopment" name="developmentAreas[]" value="Academic Development" <?php echo in_array("Academic Development", $developmentAreas) ? 'checked' : ''; ?>>
                                                                <label for="AcademicDevelopment">Academic Development</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group mt-2">
                                                    <label for="otherConcern">Others (please specify):</label>
                                                    <input type="text" id="otherConcern" class="form-control" name="other_concern" value="<?php echo htmlspecialchars($areas_of_concern['other_concern'] ?? ''); ?>" />
                                                </div>
                                            </div>

                                            <!-- Section VIII: Narratives -->
                                            <div class="card-body border m-4 rounded shadow-sm">
                                                <div class="text-h6 mb-3 bg-primary w-100 py-2 pl-2 rounded-sm">VIII. Narratives</div>
                                                <div class="mb-3">
                                                    <label for="after_graduation_plans" class="form-label">What is/are your plan/s after graduation?</label>
                                                    <textarea class="form-control" id="after_graduation_plans" name="after_graduation_plans" rows="3"><?php echo htmlspecialchars($naratives['after_graduation_plans'] ?? ''); ?></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="yourself_in_10_years" class="form-label">How do you see yourself 10 years from now?</label>
                                                    <textarea class="form-control" id="yourself_in_10_years" name="yourself_in_10_years" rows="3"><?php echo htmlspecialchars($naratives['yourself_in_10_years'] ?? ''); ?></textarea>
                                                </div>
                                            </div>

                                            <button class="btn btn-secondary" type="button" onclick="stepper.previous()">Previous</button>
                                            <button type="submit" name="btn-update" class="btn btn-success float-right">Update</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </section>
        </div>

        <?php include_once("../partials/footer.html.php"); ?>

        <!-- Stepper Script -->
        <script src="<?php echo BASE_URL; ?>assets/plugins/bs-stepper/js/bs-stepper.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                window.stepper = new Stepper(document.querySelector('#stepper'));
            });
        </script>

    </div>
</body>

</html>