<?php
require_once("../config/db.php");

$decoded = [];
$decodedFB = [];

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $query = "SELECT * FROM student_inventory WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($id, $personal_info, $family_background, $scholastic_record, $health_condition, $personality_data, $social_relationship_data, $areas_of_concern, $narratives);

    if ($stmt->fetch()) {
        $decoded = json_decode($personal_info, true);
        $decodedFB = json_decode($family_background, true);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Inventory Profile</title>
    <?php include_once("../partials/html.head.php"); ?>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: large;
            margin: auto;
        }

        .logo-img {
            width: 90px;
            height: 90px;
            object-fit: contain;
            margin-left: 120px;
            margin-bottom: 30px;
        }

        .header-section {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            margin-right: 170px;
        }

        .header-section .text-center {
            flex: 1;
        }

        @media print {
            #print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <section class="content">
            <div class="container-fluid">
                <div class="card my-3">
                    <div class="card-body m-4">
                        <div class="header-section">
                            <img src="<?php echo BASE_URL; ?>assets/dist/img/INC logo.jpg" alt="School Logo" class="logo-img me-3">
                            <div class="text-center">
                                <h5 class="mb-0">Immaculate Conception Academy of Danlacan, Inc.</h5>
                                <p class="mb-0">Danlacan, Ilog, Negros Occidental</p>
                                <p class="mb-1">Guidance Office</p>
                                <h6 class="mt-2"><strong>STUDENT INVENTORY DATA</strong></h6>
                            </div>
                        </div>

                        <!-- Personal Information Section -->
                        <p class="text-h6 mb-3 bg-primary w-500 py-2 pl-2 rounded-sm"><strong>PERSONAL INFORMATION</strong></p>
                        <div class="row">
                            <div class="col-3 mb-3">
                                <p>Name: <?= htmlspecialchars($decoded['fullname'] ?? '') ?></p>
                            </div>
                            <div class="col-3 mb-3">
                                <p>Age: <?= htmlspecialchars($decoded['age'] ?? '') ?></p>
                            </div>
                            <div class="col-3 mb-3">
                                <p>Sex: <?= htmlspecialchars($decoded['sex'] ?? '') ?></p>
                            </div>
                            <div class="col-3 mb-3">
                                <p>Religion: <?= htmlspecialchars($decoded['religion'] ?? '') ?></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-4 mb-3">
                                <p>Nickname: <?= htmlspecialchars($decoded['nickname'] ?? '') ?></p>
                            </div>
                            <div class="col-4 mb-3">
                                <p>Contact Number: <?= htmlspecialchars($decoded['studentContact'] ?? '') ?></p>
                            </div>
                            <div class="col-4 mb-3">
                                <p>Facebook Account: <?= htmlspecialchars($decoded['fbAccount'] ?? '') ?></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-4 mb-3">
                                <p>Date of Birth: <?= htmlspecialchars($decoded['dob'] ?? '') ?></p>
                            </div>
                            <div class="col-4 mb-3">
                                <p>Birthplace: <?= htmlspecialchars($decoded['birthPlace'] ?? '') ?></p>
                            </div>
                        </div>
                        <p>Present Address: <?= htmlspecialchars($decoded['presentAddress'] ?? '') ?></p>

                        <!-- Family Background -->
                        <p class="text-h6 mb-3 bg-primary w-500 py-2 pl-2 rounded-sm"><strong>FAMILY BACKGROUND</strong></p>
                        <div class="row">
                            <div class="col-4 mb-1">
                                <p>Father's Name: <?php echo $decodedFB['fatherName']; ?></p>
                            </div>
                            <div class="col-4 mb-2">
                                <p>Age: <?php echo $decodedFB['fatherAge']; ?></p>
                            </div>
                            <div class="col-4 mb-2">
                                <p>Status: <?php echo $decodedFB['fatherStatus']; ?></p>
                            </div>
                            <div class="col-4 mb-1">
                                <p>Occupation: <?php echo $decodedFB['fatherOccupation'] == "NA" ? "N/A" : "NA"; ?></p>
                            </div>
                            <div class="col-4 mb-1">
                                <p>Workplace: <?php echo $decodedFB['fatherWorkplace']; ?></p>
                            </div>
                            <div class="col-7 mb-1">
                                <p>
                                    Highest Educational Attainment: <?php echo $decodedFB['fatherEduAtt']; ?>
                                </p>
                            </div>
                            <div class="col-4 mb-1">
                                <p>
                                    Father's Contact: <?php echo $decodedFB['fatherContact']; ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-12 border border-dark mb-1"></div>
                        <div class="row">
                            <div class="col-4 mb-1">
                                <p>Mother's Name: <?php echo $decodedFB['motherName']; ?></p>
                            </div>
                            <div class="col-4 mb-2">
                                <p>Mother's Age: <?php echo $decodedFB['motherAge']; ?></p>
                            </div>
                            <div class="col-4 mb-2">
                                <p>Status: <?php echo $decodedFB['motherStatus'][0]; ?></p>
                            </div>
                            <div class="col-4 mb-1">
                                <p>Mother's Occupation: <?php echo $decodedFB['motherOccupation']; ?></p>
                            </div>
                            <div class="col-4 mb-1">
                                <p>Workplace: <?php echo $decodedFB['motherWorkplace'] ?? ''; ?></p>
                            </div>
                            <div class="col-7 mb-1">
                                <p>Highest Educational Attainment: <?php echo $decodedFB['motherEduAtt'] ?? ''; ?></p>
                            </div>
                            <div class="col-4 mb-1">
                                <p>Mother's Contact: <?php echo $decodedFB['motherContact'] ?? ''; ?></p>
                            </div>
                        </div>
                        <div class="col-12 border border-dark mb-4"></div>
                        <p>Monthly Family Income: <?php echo $decodedFB['monthlyIncome'] ?? ''; ?></p>
                        <p>Check which of the following are applicable:<?php echo implode(", ", $decodedFB["parentStatus"]); ?></p>
                        <div>
                            <p>You are living with whom now?<?php implode(", ", $decoded['livingWithOptions'] ?? []); ?></p>
                        </div>
                        <div>
                            <div>
                                <p>Describe your father's attitude and values: <?php echo $decodedFB['fatherAttitude'] ?? ''; ?></p>
                            </div>
                            <div>
                                <p>Describe your mother's attitude and values: <?php echo $decodedFB['motherAttitude'] ?? ''; ?></p>
                            </div>
                        </div>


                        <!-- Scholastic Record -->
                        <p><strong>SCHOLASTIC RECORD</strong></p>
                        <p>School Attended (Grade 6): <?php echo $decoded['grade6_school_attended'] ?? ''; ?></p>
                        <p>Current School: <?php echo $decoded['current_school'] ?? ''; ?></p>
                        <p>Current Year and Section: <?php echo $decoded['current_year_section'] ?? ''; ?></p>

                        <!-- Health Condition -->
                        <p><strong>HEALTH CONDITION</strong></p>
                        <p>Illnesses: <?php echo implode(", ", $decoded['illnesses'] ?? []); ?></p>
                        <p>Allergies: <?php echo $decoded['allergies'] ?? ''; ?></p>

                        <!-- Personality Data -->
                        <p><strong>PERSONALITY DATA</strong></p>
                        <p>Personality Traits: <?php echo implode(", ", $decoded['personalityTraits'] ?? []); ?></p>
                        <p>Things You Like: <?php echo $decoded['things_you_like'] ?? ''; ?></p>
                        <p>Things You Hate: <?php echo $decoded['things_you_hate'] ?? ''; ?></p>

                        <p><strong>SOCIAL RELATIONSHIPS</strong></p>
                        <p>Home Relationships: <?php echo implode(", ", $decoded['home_relationships'] ?? []); ?></p>
                        <p>School Relationships: <?php echo implode(", ", $decoded['school_relationships'] ?? []); ?></p>

                        <p><strong>AREAS OF CONCERN</strong></p>
                        <p>Concerns: <?php echo implode(", ", $decoded['areas_of_concern'] ?? []); ?></p>

                        <p><strong>NARRATIVES</strong></p>
                        <p>After Graduation Plans: <?php echo $decoded['after_graduation_plans'] ?? ''; ?></p>
                        <p>Yourself in 10 Years: <?php echo $decoded['yourself_in_10_years'] ?? ''; ?></p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <?php include_once("../partials/footer.html.php"); ?>
</body>

</html>