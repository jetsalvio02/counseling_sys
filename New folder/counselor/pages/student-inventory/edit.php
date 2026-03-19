<?php
require_once("../config/db.php");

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
  $student = $result->fetch_assoc();

  if (!$student) {
    echo "No record found.";
    exit();
  }

  $personal_data = json_decode($student['personal_data'], true);
  $family_background = json_decode($student['family_background'], true);
  $scholastic_record = json_decode($student['scholastic_record'], true);
  $health_condition = json_decode($student['health_condition'], true);
  $personality_data = json_decode($student['personality_data'], true);

  $social_relationship_data = json_decode($student['social_relationship_data'], true);
  $areas_of_concern = json_decode($student['areas_of_concern'], true);
  $naratives = json_decode($student['naratives'], true);
  // die();
}

// Handle form submission
?>

<!-- HTML Form for Editing -->
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Student Edit Inventory</title>
  <?php require_once("../partials/html.head.php"); ?>
</head>




<body class="hold-transition sidebar-mini">
  <div class="wrapper">

    <div class="preloader flex-column justify-content-center align-items-center">
      <img class="animation__shake" src="<?php echo BASE_URL; ?>assets/dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
    </div>

    <?php require_once("../partials/navbar.php"); ?>
    <?php require_once("../partials/sidebar.php"); ?>

    <div class="content-wrapper pt-3">
      <section class="content">
        <div class="container-fluid">
          <form action="<?php echo BASE_URL; ?>student-inventory/script.php" method="POST">
            <input type="hidden" name="student_id" value="<?php echo $student_id; ?>">
            <div class="card">
              <h5 class="card-header">New student</h5>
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
                    <?php include_once("personal-data-edit.php"); ?>

                    <!-- Step 2: Scholastic Record & Health Condition -->
                    <div id="scholastic-health-part" class="content" role="tabpanel" aria-labelledby="scholastic-health-part-trigger">
                      <div class="card-body border m-4 rounded shadow-sm">
                        <div class="text-h6 mb-3 bg-primary w-100 py-2 pl-2 rounded-sm">III. Scholastic Record</div>
                        <div class="row">
                          <div class="col-md-6 mb-3">
                            <label for="grade6_school_attended" class="form-label">School Attended (Grade Six)</label>
                            <input type="text" class="form-control" name="grade6_school_attended" id="grade6_school_attended"
                              value="<?php echo $scholastic_record["grade_level"]; ?>" />
                          </div>
                          <div class="col-md-6 mb-3">
                            <label for="grade6_school_address" class="form-label">School Address</label>
                            <input type="text" class="form-control" name="school_address" id="school_address"
                              value="<?php echo $scholastic_record["school_address"]; ?>" />
                          </div>
                          <div class="col-md-6 mb-3">
                            <label for="current_school" class="form-label">Current School</label>
                            <input type="text" class="form-control" name="current_school" id="current_school"
                              value="<?php echo $scholastic_record["current_school"]; ?>" />
                          </div>
                          <div class="col-md-6 mb-3">
                            <label for="current_school_address" class="form-label">Current School Address</label>
                            <input type="text" class="form-control" name="current_school_address" id="current_school_address"
                              value="<?php echo $scholastic_record["current_school_address"]; ?>" />
                          </div>
                          <div class="col-md-6 mb-3">
                            <label for="current_year_section" class="form-label">Current Year and Section</label>
                            <input type="text" class="form-control" id="current_year_section" name="current_year_section"
                              value="<?php echo $scholastic_record["current_year_section"]; ?>" />
                          </div>
                          <div class="col-md-6 mb-3">
                            <label for="transfer_last_school" class="form-label">(For Transferees Only) School Last Attended</label>
                            <input type="text" class="form-control" id="transfer_last_school" name="transfer_last_school"
                              value="<?php echo $scholastic_record["transfer_last_school"]; ?>" />
                          </div>
                          <div class="col-md-6 mb-3">
                            <label for="transfer_school_address" class="form-label">(For Transferees Only) School Address</label>
                            <input type="text" class="form-control" id="transfer_school_address" name="transfer_school_address"
                              value="<?php echo $scholastic_record["transfer_school_address"]; ?>" />
                          </div>
                          <div class="col-md-6 mb-3">
                            <label for="honors_awards" class="form-label">Honor/s or Award/s Received in your previous grade</label>
                            <input type="text" class="form-control" id="honors_awards" name="honors_awards"
                              value="<?php echo $scholastic_record["honors_awards"]; ?>" />
                          </div>
                          <div class="col-md-6 mb-3">
                            <label for="best_subjects" class="form-label">Best liked subject/s</label>
                            <input type="text" class="form-control" id="best_subjects" name="best_subjects"
                              value="<?php echo $scholastic_record["best_subjects"]; ?>" />
                          </div>
                          <div class="col-md-6 mb-3">
                            <label for="least_subjects" class="form-label">Least liked subject/s</label>
                            <input type="text" class="form-control" id="least_subjects" name="least_subjects"
                              value="<?php echo $scholastic_record["least_subjects"]; ?>" />
                          </div>
                          <div class="col-md-12 mb-3">
                            <label for="academic_strand" class="form-label">What Academic strand are you taking, or do you intend to take in your K12 Program?</label>
                            <input type="text" class="form-control" id="academic_strand" name="academic_strand"
                              value="<?php echo $scholastic_record["academic_strand"]; ?>" />
                          </div>
                          <div class="col-md-4 mb-3">
                            <label for="course_choice_1" class="form-label">1st Choice</label>
                            <input type="text" class="form-control" id="course_choice_1" name="course_choice_1"
                              value="<?php echo $scholastic_record["course_choice_1"]; ?>" />
                          </div>
                          <div class="col-md-4 mb-3">
                            <label for="course_choice_2" class="form-label">2nd Choice</label>
                            <input type="text" class="form-control" id="course_choice_2" name="course_choice_2"
                              value="<?php echo $scholastic_record["course_choice_2"]; ?>" />
                          </div>
                          <div class="col-md-4 mb-3">
                            <label for="course_choice_3" class="form-label">3rd Choice</label>
                            <input type="text" class="form-control" id="course_choice_3" name="course_choice_3"
                              value="<?php echo $scholastic_record["course_choice_3"]; ?>" />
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
                                  <input type="checkbox" class="status-checkbox" id="checkboxPrimary20" name="medicalConditions[]" value="Asthma"
                                    <?php echo in_array("Asthma", $health_condition["medicalConditions"]) ? 'checked' : '' ?>>
                                  <label for="checkboxPrimary20">Asthma</label>
                                </div>
                                <div class="icheck-primary mr-4 mb-2">
                                  <input type="checkbox" class="status-checkbox" id="checkboxPrimary21" name="medicalConditions[]" value="Heart Diseases"
                                    <?php echo in_array("Heart Diseases", $health_condition["medicalConditions"]) ? 'checked' : '' ?>>
                                  <label for="checkboxPrimary21">Heart Diseases</label>
                                </div>
                                <div class="icheck-primary mr-4 mb-2">
                                  <input type="checkbox" class="status-checkbox" id="checkboxPrimary22" name="medicalConditions[]" value="Smallpox"
                                    <?php echo in_array("Smallpox", $health_condition["medicalConditions"]) ? 'checked' : '' ?>>
                                  <label for="checkboxPrimary22">Smallpox</label>
                                </div>
                                <div class="icheck-primary mr-4 mb-2">
                                  <input type="checkbox" class="status-checkbox" id="checkboxPrimary23" name="medicalConditions[]" value="Typhoid Fever"
                                    <?php echo in_array("Typhoid Fever", $health_condition["medicalConditions"]) ? 'checked' : '' ?>>
                                  <label for="checkboxPrimary23">Typhoid Fever</label>
                                </div>
                                <div class="icheck-primary mr-4 mb-2">
                                  <input type="checkbox" class="status-checkbox" id="checkboxPrimary24" name="medicalConditions[]" value="Hearing Defects"
                                    <?php echo in_array("Hearing Defects", $health_condition["medicalConditions"]) ? 'checked' : '' ?>>
                                  <label for="checkboxPrimary24">Hearing Defects</label>
                                </div>
                                <div class="icheck-primary mr-4 mb-2">
                                  <input type="checkbox" class="status-checkbox" id="checkboxPrimary25" name="medicalConditions[]" value="Pneumonia"
                                    <?php echo in_array("Pneumonia", $health_condition["medicalConditions"]) ? 'checked' : '' ?>>
                                  <label for="checkboxPrimary25">Pneumonia</label>
                                </div>
                                <div class="icheck-primary mr-4 mb-2">
                                  <input type="checkbox" class="status-checkbox" id="checkboxPrimary26" name="medicalConditions[]" value="Epilepsy"
                                    <?php echo in_array("Epilepsy", $health_condition["medicalConditions"]) ? 'checked' : '' ?>>
                                  <label for="checkboxPrimary26">Epilepsy</label>
                                </div>
                                <div class="icheck-primary mr-4 mb-2">
                                  <input type="checkbox" class="status-checkbox" id="checkboxPrimary27" name="medicalConditions[]" value="Frequent Headaches"
                                    <?php echo in_array("Frequent Headaches", $health_condition["medicalConditions"]) ? 'checked' : '' ?>>
                                  <label for="checkboxPrimary27">Frequent Headaches</label>
                                </div>
                                <div class="icheck-primary mr-4 mb-2">
                                  <input type="checkbox" class="status-checkbox" id="checkboxPrimary28" name="medicalConditions[]" value="Nervousness"
                                    <?php echo in_array("Nervousness", $health_condition["medicalConditions"]) ? 'checked' : '' ?>>
                                  <label for="checkboxPrimary28">Nervousness</label>
                                </div>
                                <div class="icheck-primary mr-4 mb-2">
                                  <input type="checkbox" class="status-checkbox" id="checkboxPrimary29" name="medicalConditions[]" value="Diabetes"
                                    <?php echo in_array("Diabetes", $health_condition["medicalConditions"]) ? 'checked' : '' ?>>
                                  <label for="checkboxPrimary29">Diabetes</label>
                                </div>
                                <div class="icheck-primary mr-4 mb-2">
                                  <input type="checkbox" class="status-checkbox" id="checkboxPrimary30" name="medicalConditions[]" value="Eye Defects"
                                    <?php echo in_array("Eye Defects", $health_condition["medicalConditions"]) ? 'checked' : '' ?>>
                                  <label for="checkboxPrimary30">Eye Defects</label>
                                </div>
                                <div class="icheck-primary mr-4 mb-2">
                                  <input type="checkbox" class="status-checkbox" id="checkboxPrimary31" name="medicalConditions[]" value="N/A"
                                    <?php echo in_array("NA", $health_condition["medicalConditions"]) ? 'checked' : '' ?>>
                                  <label for="checkboxPrimary31">N/A</label>
                                </div>
                              </div>
                            </div>
                          </div>

                          <div class="col-md-12 mb-3">
                            <label class="form-label">Do you have allergies (e.g. food, medicine, etc.)? Please specify.</label>
                            <textarea class="form-control" id="allergies" name="allergies" rows="2"><?php echo $health_condition["allergies"]; ?></textarea>
                          </div>

                          <div class="col-md-12 mb-3">
                            <label for="special_needs" class="form-label">Do you have other special needs or concerns? Please specify.</label>
                            <textarea class="form-control" id="special_needs" name="special_needs" rows="2"><?php echo $health_condition["special_needs"]; ?></textarea>
                          </div>

                          <div class="col-md-12 mb-3">
                            <label for="accident_history" class="form-label">Have you been involved in any serious accident? If so, please specify.</label>
                            <textarea class="form-control" id="accident_history" name="accident_history" rows="2"><?php echo $health_condition["accident_history"]; ?></textarea>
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
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary32" name="personalityTraits[]" value="Lovable"
                                      <?php echo in_array("Lovalble", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary32">Lovable</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary33" name="personalityTraits[]" value="Optimistic"
                                      <?php echo in_array("Optimistic", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary33">Optimistic</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary34" name="personalityTraits[]" value="Passive"
                                      <?php echo in_array("Passive", $personality_data["personalityTraits"]) ? 'checked' : ''; ?>>
                                    <label for="checkboxPrimary34">Passive</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary35" name="personalityTraits[]" value="Pessimistic"
                                      <?php echo in_array("Pessimistic", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary35">Pessimistic</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary36" name="personalityTraits[]" value="Quiet"
                                      <?php echo in_array("Quiet", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary36">Quiet</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary37" name="personalityTraits[]" value="Shy"
                                      <?php echo in_array("Shy", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary37">Shy</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary38" name="personalityTraits[]" value="Smart"
                                      <?php echo in_array("Smart", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary38">Smart</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary39" name="personalityTraits[]" value="Talented"
                                      <?php echo in_array("Talented", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary39">Talented</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary40" name="personalityTraits[]" value="Talkative"
                                      <?php echo in_array("Talkative", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary40">Talkative</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary41" name="personalityTraits[]" value="Moody"
                                      <?php echo in_array("Moody", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary41">Moody</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary42" name="personalityTraits[]" value="Neat"
                                      <?php echo in_array("Neat", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary42">Neat</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary43" name="personalityTraits[]" value="Patient"
                                      <?php echo in_array("Patient", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary43">Patient</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary44" name="personalityTraits[]" value="Persevering"
                                      <?php echo in_array("Persevering", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary44">Persevering</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary45" name="personalityTraits[]" value="Sarcastic"
                                      <?php echo in_array("Sarcastic", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary45">Sarcastic</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary46" name="personalityTraits[]" value="Sensitive"
                                      <?php echo in_array("Sensitive", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary46">Sensitive</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary47" name="personalityTraits[]" value="Stubborn"
                                      <?php echo in_array("Stubborn", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary47">Stubborn</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary48" name="personalityTraits[]" value="Submissive"
                                      <?php echo in_array("Submissive", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary48">Submissive</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary49" name="personalityTraits[]" value="Thoughtful"
                                      <?php echo in_array("Thoughtful", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary49">Thoughtful</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary50" name="personalityTraits[]" value="Nervous"
                                      <?php echo in_array("Nervous", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary50">Nervous</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary51" name="personalityTraits[]" value="Aggressive"
                                      <?php echo in_array("Aggressive", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary51">Aggressive</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary52" name="personalityTraits[]" value="Confident"
                                      <?php echo in_array("Confident", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary52">Confident</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary53" name="personalityTraits[]" value="Dull"
                                      <?php echo in_array("Dull", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary53">Dull</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary54" name="personalityTraits[]" value="Feels Inferior"
                                      <?php echo in_array("Feels Inferior", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary54">Feels Inferior</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary55" name="personalityTraits[]" value="Timid"
                                      <?php echo in_array("Timid", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary55">Timid</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary56" name="personalityTraits[]" value="Jealous"
                                      <?php echo in_array("Jealous", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary56">Jealous</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary57" name="personalityTraits[]" value="Friendly"
                                      <?php echo in_array("Friendly", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary57">Friendly</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary58" name="personalityTraits[]" value="Easily Confused"
                                      <?php echo in_array("Easily Confused", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary58">Easily Confused</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary59" name="personalityTraits[]" value="Conscientious"
                                      <?php echo in_array("Conscientious", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary59">Conscientious</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary60" name="personalityTraits[]" value="Anxious"
                                      <?php echo in_array("Anxious", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary60">Anxious</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary61" name="personalityTraits[]" value="Calm"
                                      <?php echo in_array("Calm", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary61">Calm</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary62" name="personalityTraits[]" value="Courteous"
                                      <?php echo in_array("Courteous", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary62">Courteous</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary63" name="personalityTraits[]" value="Easily Excited"
                                      <?php echo in_array("Easily Excited", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary63">Easily Excited</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary64" name="personalityTraits[]" value="Honest"
                                      <?php echo in_array("Honest", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary64">Honest</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary65" name="personalityTraits[]" value="Independent"
                                      <?php echo in_array("Independent", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary65">Independent</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary66" name="personalityTraits[]" value="Lazy"
                                      <?php echo in_array("Lazy", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary66">Lazy</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary67" name="personalityTraits[]" value="Lacks Motivation"
                                      <?php echo in_array("Lacks Motivation", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary67">Lacks Motivation</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary68" name="personalityTraits[]" value="Cheerful"
                                      <?php echo in_array("Cheerful", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary68">Cheerful</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary69" name="personalityTraits[]" value="Depressed"
                                      <?php echo in_array("Depressed", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary69">Depressed</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary70" name="personalityTraits[]" value="Easily Tired"
                                      <?php echo in_array("Easily Tired", $personality_data["personalityTraits"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary70">Easily Tired</label>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>

                      <button class="btn btn-secondary" type="button" onclick="stepper.previous()">Previous</button>
                      <button class="btn btn-primary float-right" type="button" onclick="stepper.next ()">Next</button>
                    </div>

                    <!-- Step 3: Social Relationship Data & Areas of Concern -->
                    <div id="social-areas-part" class="content" role="tabpanel" aria-labelledby="social-areas-part-trigger">
                      <div class="card-body border m-4 rounded shadow-sm">
                        <div class="text-h6 mb-3 bg-primary w-100 py-2 pl-2 rounded-sm text-white rounded">
                          V. Social Relationship Data
                        </div>
                        <div class="mt-3">
                          <label class="form-label fw-bold">
                            Write things about yourself <u>HONESTLY</u>. Words, phrases, or sentences will do.
                          </label>

                          <div class="mb-2">
                            <label for="things_you_like" class="form-label">What are the things you like?</label>
                            <textarea class="form-control" id="things_you_like" name="things_you_like" rows="2"><?php echo $personality_data["things_you_like"]; ?></textarea>
                          </div>

                          <div class="mb-2">
                            <label for="things_you_hate" class="form-label">What are the things you hate?</label>
                            <textarea class="form-control" id="things_you_hate" name="things_you_hate" rows="2"><?php echo $personality_data["things_you_hate"]; ?></textarea>
                          </div>

                          <div class="mb-2">
                            <label for="free_time_activities" class="form-label">
                              What do you do during your free time? Talent/Skills:
                            </label>
                            <textarea class="form-control" id="free_time_activities" name="free_time_activities" rows="2"><?php echo $personality_data["free_time_activities"]; ?></textarea>
                          </div>
                        </div>
                      </div>

                      <!-- Section VI: Social Relationships Data -->
                      <div class="card-body border m-4 rounded shadow-sm">
                        <div class="text-h6 mb-3 bg-primary w-100 py-2 pl-2 rounded-sm">VI. Social Relationships Data</div>
                        <p class="fw-bold">Please check any of the items that apply to you in terms of relationship with others:</p>
                        <label class="form-label fw-bold">At home:</label>
                        <div class="row mb-3">
                          <div class="col-12 mt-3">
                            <p class="text-bold">Check which of the following family relations are applicable:</p>
                            <div class="d-flex flex-wrap align-items-center">
                              <div class="icheck-primary mr-4 mb-2">
                                <input type="checkbox" class="status-checkbox" id="checkboxPrimary71" name="familyRelations[]" value="Discusses problems with father"
                                  <?php echo in_array("Discusses problems with father", $social_relationship_data["familyRelations"]) ? 'checked' : '';  ?>>
                                <label for="checkboxPrimary71">Discusses problems with father</label>
                              </div>
                              <div class="icheck-primary mr-4 mb-2">
                                <input type="checkbox" class="status-checkbox" id="checkboxPrimary72" name="familyRelations[]" value="Discusses problems with mother"
                                  <?php echo in_array("Discusses problems with mother", $social_relationship_data["familyRelations"]) ? 'checked' : '';  ?>>
                                <label for="checkboxPrimary72">Discusses problems with mother</label>
                              </div>
                              <div class="icheck-primary mr-4 mb-2">
                                <input type="checkbox" class="status-checkbox" id="checkboxPrimary73" name="familyRelations[]" value="Enjoys the company of siblings"
                                  <?php echo in_array("Enjoys the company of siblings", $social_relationship_data["familyRelations"]) ? 'checked' : '';  ?>>
                                <label for="checkboxPrimary73">Enjoys the company of siblings</label>
                              </div>
                              <div class="icheck-primary mr-4 mb-2">
                                <input type="checkbox" class="status-checkbox" id="checkboxPrimary74" name="familyRelations[]" value="Enjoys family outings/affairs"
                                  <?php echo in_array("Enjoys family outings/affairs", $social_relationship_data["familyRelations"]) ? 'checked' : '';  ?>>
                                <label for="checkboxPrimary74">Enjoys family outings/affairs</label>
                              </div>
                              <div class="icheck-primary mr-4 mb-2">
                                <input type="checkbox" class="status-checkbox" id="checkboxPrimary75" name="familyRelations[]" value="Helping in household chores voluntarily"
                                  <?php echo in_array("Helping in household chores voluntarily", $social_relationship_data["familyRelations"]) ? 'checked' : '';  ?>>
                                <label for="checkboxPrimary75">Helping in household chores voluntarily</label>
                              </div>
                              <div class="icheck-primary mr-4 mb-2">
                                <input type="checkbox" class="status-checkbox" id="checkboxPrimary76" name="familyRelations[]" value="Generous with his/her things"
                                  <?php echo in_array("Generous with his/her things", $social_relationship_data["familyRelations"]) ? 'checked' : '';  ?>>
                                <label for="checkboxPrimary76">Generous with his/her things</label>
                              </div>
                              <div class="icheck-primary mr-4 mb-2">
                                <input type="checkbox" class="status-checkbox" id="checkboxPrimary77" name="familyRelations[]" value="Demanding"
                                  <?php echo in_array("Demanding", $social_relationship_data["familyRelations"]) ? 'checked' : '';  ?>>
                                <label for="checkboxPrimary77">Demanding</label>
                              </div>
                              <div class="icheck-primary mr-4 mb-2">
                                <input type="checkbox" class="status-checkbox" id="checkboxPrimary78" name="familyRelations[]" value="Goes only with familiar people"
                                  <?php echo in_array("Goes only with familiar people", $social_relationship_data["familyRelations"]) ? 'checked' : '';  ?>>
                                <label for="checkboxPrimary78">Goes only with familiar people</label>
                              </div>
                              <div class="icheck-primary mr-4 mb-2">
                                <input type="checkbox" class="status-checkbox" id="checkboxPrimary79" name="familyRelations[]" value="Prefers to be left alone"
                                  <?php echo in_array("Prefers to be left alone", $social_relationship_data["familyRelations"]) ? 'checked' : '';  ?>>
                                <label for="checkboxPrimary79">Prefers to be left alone</label>
                              </div>
                              <div class="icheck-primary mr-4 mb-2">
                                <input type="checkbox" class="status-checkbox" id="checkboxPrimary80" name="familyRelations[]" value="Often fights with people in the house"
                                  <?php echo in_array("Often fights with people in the house", $social_relationship_data["familyRelations"]) ? 'checked' : '';  ?>>
                                <label for="checkboxPrimary80">Often fights with people in the house</label>
                              </div>
                              <div class="icheck-primary mr-4 mb-2">
                                <input type="checkbox" class="status-checkbox" id="checkboxPrimary81" name="familyRelations[]" value="Difficult to deal with"
                                  <?php echo in_array("Difficult to deal with", $social_relationship_data["familyRelations"]) ? 'checked' : '';  ?>>
                                <label for="checkboxPrimary81">Difficult to deal with</label>
                              </div>
                              <div class="icheck-primary mr-4 mb-2">
                                <input type="checkbox" class="status-checkbox" id="checkboxPrimary82" name="familyRelations[]" value="Always had conflict with other siblings"
                                  <?php echo in_array("Always had conflict with other siblings", $social_relationship_data["familyRelations"]) ? 'checked' : '';  ?>>
                                <label for="checkboxPrimary82">Always had conflict with other siblings</label>
                              </div>
                            </div>
                          </div>
                        </div>

                        <div class="mb-3">
                          <label class="form-label fw-bold">In school:</label>
                          <div class="row">
                            <div class="row mb-3">
                              <div class="col-12 mt-3">
                                <p class="text-bold">Check which of the following school relations are applicable:</p>
                                <div class="d-flex flex-wrap align-items-center">
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary83" name="schoolRelations[]" value="Would rather be a follower"
                                      <?php echo in_array("Would rather be a follower", $social_relationship_data["schoolRelations"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary83">Would rather be a follower</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary84" name="schoolRelations[]" value="Is looked as a leader"
                                      <?php echo in_array("Is looked as a leader", $social_relationship_data["schoolRelations"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary84">Is looked as a leader</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary85" name="schoolRelations[]" value="Friendly with people in school"
                                      <?php echo in_array("Friendly with people in school", $social_relationship_data["schoolRelations"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary85">Friendly with people in school</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary86" name="schoolRelations[]" value="Afraid of teachers/other students"
                                      <?php echo in_array("Afraid of teachers/other students", $social_relationship_data["schoolRelations"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary86">Afraid of teachers/other students</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary87" name="schoolRelations[]" value="Enjoys the company of classmates"
                                      <?php echo in_array("Enjoys the company of classmates", $social_relationship_data["schoolRelations"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary87">Enjoys the company of classmates</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary88" name="schoolRelations[]" value="Goes only with familiar people"
                                      <?php echo in_array("Goes only with familiar people", $social_relationship_data["schoolRelations"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary88">Goes only with familiar people</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary89" name="schoolRelations[]" value="Would rather be alone"
                                      <?php echo in_array("Would rather be alone", $social_relationship_data["schoolRelations"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary89">Would rather be alone</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary90" name="schoolRelations[]" value="Having trouble in initiating conversation"
                                      <?php echo in_array("Having trouble in initiating conversation", $social_relationship_data["schoolRelations"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary90">Having trouble in initiating conversation</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary91" name="schoolRelations[]" value="Interested in class activities"
                                      <?php echo in_array("Interested in class activities", $social_relationship_data["schoolRelations"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary91">Interested in class activities</label>
                                  </div>
                                  <div class="icheck-primary mr-4 mb-2">
                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary92" name="schoolRelations[]" value="Always in trouble with classmates"
                                      <?php echo in_array("Always in trouble with classmates", $social_relationship_data["schoolRelations"]) ? 'checked' : '';  ?>>
                                    <label for="checkboxPrimary92">Always in trouble with classmates</label>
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
                                <input type="checkbox" class="status-checkbox" id="checkboxPrimary93" name="developmentAreas[]" value="Personality Development"
                                  <?php echo in_array("Personality Development", $areas_of_concern["developmentAreas"]) ? 'checked' : '';  ?>>
                                <label for="checkboxPrimary93">Personality Development</label>
                              </div>
                              <div class="icheck-primary mr-4 mb-2">
                                <input type="checkbox" class="status-checkbox" id="checkboxPrimary94" name="developmentAreas[]" value="Social Relationships"
                                  <?php echo in_array("Social Relationships", $areas_of_concern["developmentAreas"]) ? 'checked' : '';  ?>>
                                <label for="checkboxPrimary94">Social Relationships</label>
                              </div>
                              <div class="icheck-primary mr-4 mb-2">
                                <input type="checkbox" class="status-checkbox" id="checkboxPrimary95" name="developmentAreas[]" value="Family Relationships"
                                  <?php echo in_array("Family Relationships", $areas_of_concern["developmentAreas"]) ? 'checked' : '';  ?>>
                                <label for="checkboxPrimary95">Family Relationships</label>
                              </div>
                              <div class="icheck-primary mr-4 mb-2">
                                <input type="checkbox" class="status-checkbox" id="checkboxPrimary96" name="developmentAreas[]" value="Academic Development"
                                  <?php echo in_array("Academic Development", $areas_of_concern["developmentAreas"]) ? 'checked' : '';  ?>>
                                <label for="checkboxPrimary96">Academic Development</label>
                              </div>
                            </div>
                          </div>
                        </div>

                        <div class="form-group mt-2">
                          <label for="otherConcern">Others (please specify):</label>
                          <input type="text" id="otherConcern" class="form-control" name="other_concern"
                            value="<?php echo $areas_of_concern["other_concern"]; ?>" />
                        </div>

                        <div class="card-body border m-4 rounded shadow-sm">
                          <div class="text-h6 mb-3 bg-primary w-100 py-2 pl-2 rounded-sm">VIII. Narratives</div>
                          <div class="mb-3">

                            <label for="after_graduation_plans" class="form-label">What is/are your plan/s after graduation?</label>
                            <textarea class="form-control" id="after_graduation_plans" name="after_graduation_plans" rows="3"><?php echo $naratives["after_graduation_plans"]; ?></textarea>
                          </div>
                          <div class="mb-3">
                            <label for="yourself_in_10_years" class="form-label">How do you see yourself 10 years from now?</label>
                            <textarea class="form-control" id="yourself_in_10_years" name="yourself_in_10_years" rows="3"><?php echo $naratives["yourself_in_10_years"]; ?></textarea>
                          </div>
                        </div>

                        <button class="btn btn-secondary" type="button" onclick="stepper.previous()">Previous</button>

                        <div>
                          <button type="update" name="btn-update" class="btn btn-success  float-right">Update</button>
                        </div>

                      </div>
                    </div>
                  </div>
                </div>
              </div>
          </form>
        </div>
      </section>
    </div>

    <?php require_once("../partials/footer.html.php"); ?>

    <script>
      $(document).ready(function() {
        window.stepper = new Stepper(document.querySelector('.bs-stepper'))
      })
    </script>
  </div>
</body>

</html>