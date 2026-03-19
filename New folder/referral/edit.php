<?php
include_once("script.php");

if (!isset($_SESSION["user_id"])) {
  header("Location: " . BASE_URL . "auth/login.php");
  exit();
}

$referral_id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;

// Fetch referral data
$query = "SELECT referral_list FROM referral WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $referral_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  echo "Referral not found.";
  exit();
}

$row = $result->fetch_assoc();
$data = json_decode($row["referral_list"], true);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>Edit Referral Form</title>
  <?php include_once("../partials/html.head.php"); ?>
</head>

<body class="hold-transition sidebar-mini">
  <div class="wrapper">

    <?php include_once("../partials/navbar.php"); ?>
    <?php include_once("../partials/sidebar.php"); ?>

    <div class="content-wrapper pt-3">
      <section class="content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-12">
              <div class="card">
                <h5 class='card-header'>Edit Referral</h5>
                <div class="card-body border m-4 rounded">

                  <form action="update.php" method="POST">
                    <input type="hidden" name="id" value="<?= $referral_id ?>">

                    <div class="row">
                      <div class="col-6 mb-3">
                        <label class="form-label">Name of Student</label>
                        <input type="text" class="form-control" name="studentName" value="<?= htmlspecialchars($data['studentName']) ?>" />
                      </div>
                      <div class="col-6 mb-3">
                        <label class="form-label">Grade and Level</label>
                        <input type="text" class="form-control" name="gradeLevel" value="<?= htmlspecialchars($data['gradeLevel']) ?>" />
                      </div>

                      <div class="col-6 mb-3">
                        <label class="form-label">Gender</label>
                        <select class="form-control select2" name="sex">
                          <option disabled>Select</option>
                          <option value="male" <?= $data['sex'] == 'male' ? 'selected' : '' ?>>Male</option>
                          <option value="female" <?= $data['sex'] == 'female' ? 'selected' : '' ?>>Female</option>
                        </select>
                      </div>

                      <div class="col-6 mb-3">
                        <label class="form-label">Date of Referral</label>
                        <input type="date" class="form-control" name="dor" value="<?= $data['dor'] ?>" />
                      </div>
                    </div>

                    <div class="mb-3">
                      <label class="form-label">Reason(s) for Referral</label>
                      <textarea class="form-control" name="reasonReferral"><?= htmlspecialchars($data['reasonReferral']) ?></textarea>
                    </div>

                    <div class="mb-3">
                      <label class="form-label">Initial Actions Taken</label>
                      <textarea class="form-control" name="actionsTaken"><?= htmlspecialchars($data['actionsTaken']) ?></textarea>
                    </div>

                    <div class="mb-3">
                      <label class="form-label">Did the Student agree to be referred to GCO?</label><br>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="agreement" value="yes" <?= $data['agreement'] == 'yes' ? 'checked' : '' ?>>
                        <label class="form-check-label">Yes</label>
                      </div>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="agreement" value="no" <?= $data['agreement'] == 'no' ? 'checked' : '' ?>>
                        <label class="form-check-label">No</label>
                      </div>
                    </div>

                    <div class="mb-3">
                      <label class="form-label">Parent/Guardian’s Name</label>
                      <input type="text" class="form-control" name="parentName" value="<?= htmlspecialchars($data['parentName']) ?>">
                    </div>

                    <div class="mb-3">
                      <label class="form-label">Parent/Guardian’s Contact Number</label>
                      <input type="text" class="form-control" name="parentContact" value="<?= htmlspecialchars($data['parentContact']) ?>">
                    </div>

                    <div class="mb-3">
                      <label class="form-label">Referred by</label>
                      <input type="text" class="form-control" name="referredBy" value="<?= htmlspecialchars($data['referredBy']) ?>">
                    </div>

                    <div class="mb-3">
                      <label class="form-label">Designation</label>
                      <input type="text" class="form-control" name="designation" value="<?= htmlspecialchars($data['designation']) ?>">
                    </div>

                    <div class="mb-3">
                      <label class="form-label">Contact Number</label>
                      <input type="text" class="form-control" name="contactNumber" value="<?= htmlspecialchars($data['contactNumber']) ?>">
                    </div>

                    <h3 class="mt-4">Counseling Referral Acknowledgment Form</h3>
                    <div class="mb-3">
                      <label class="form-label">To (Referring Person/Unit)</label>
                      <input type="text" class="form-control" name="referringPerson" value="<?= htmlspecialchars($data['referringPerson']) ?>">
                    </div>

                    <div class="mb-3">
                      <label class="form-label">Designation/Department</label>
                      <input type="text" class="form-control" name="department" value="<?= htmlspecialchars($data['department']) ?>">
                    </div>

                    <div class="mb-3">
                      <label class="form-label">Confirmation Statement</label>
                      <textarea class="form-control" name="confirmation"><?= htmlspecialchars($data['confirmation']) ?></textarea>
                    </div>

                    <h4>Status of the Case</h4>
                    <div class="row mt-0">
                      <div class="col-4 d-flex flex-column mt-3">
                        <div class="icheck-primary d-inline">
                          <input type="checkbox" id="checkboxPrimary1" name="caseStatus[]" value="Closed at intake interview" <?php echo in_array("Closed at intake interview", $caseStatus ?? []) ? 'checked' : ''; ?>>
                          <label for="checkboxPrimary1">Closed at intake interview</label>
                        </div>
                        <div class="icheck-primary d-inline">
                          <input type="checkbox" id="checkboxPrimary2" name="caseStatus[]" value="For Counseling" <?php echo in_array("For Counseling", $caseStatus ?? []) ? 'checked' : ''; ?>>
                          <label for="checkboxPrimary2">For Counseling</label>
                        </div>
                        <div class="icheck-primary d-inline">
                          <input type="checkbox" id="checkboxPrimary3" name="caseStatus[]" value="Counseling sessions are on-going" <?php echo in_array("Counseling sessions are on-going", $caseStatus ?? []) ? 'checked' : ''; ?>>
                          <label for="checkboxPrimary3">Counseling sessions are on-going</label>
                        </div>
                      </div>

                      <div class="col-4 d-flex flex-column mt-3">
                        <div class="icheck-primary d-inline">
                          <input type="checkbox" id="checkboxPrimary4" name="caseStatus[]" value="Parent/Guardian Conference Conducted" <?php echo in_array("Parent/Guardian Conference Conducted", $caseStatus ?? []) ? 'checked' : ''; ?>>
                          <label for="checkboxPrimary4">Parent/Guardian Conference Conducted</label>
                        </div>
                        <div class="icheck-primary d-inline">
                          <input type="checkbox" id="checkboxPrimary5" name="caseStatus[]" value="Sessions Complete/Case Terminated" <?php echo in_array("Sessions Complete/Case Terminated", $caseStatus ?? []) ? 'checked' : ''; ?>>
                          <label for="checkboxPrimary5">Sessions Complete/Case Terminated</label>
                        </div>
                        <div class="icheck-primary d-inline">
                          <input type="checkbox" id="checkboxPrimary6" name="caseStatus[]" value="Student did not show up" <?php echo in_array("Student did not show up", $caseStatus ?? []) ? 'checked' : ''; ?>>
                          <label for="checkboxPrimary6">Student did not show up</label>
                        </div>
                      </div>

                      <div class="col-4 d-flex flex-column mt-3">
                        <div class="icheck-primary d-inline">
                          <input type="checkbox" id="checkboxPrimary7" name="caseStatus[]" value="Under Monitoring" <?php echo in_array("Under Monitoring", $caseStatus ?? []) ? 'checked' : ''; ?>>
                          <label for="checkboxPrimary7">Under Monitoring</label>
                        </div>
                        <div class="icheck-primary d-inline">
                          <input type="checkbox" id="checkboxPrimary8" name="caseStatus[]" value="Number of follow-up made by the Counselor" <?php echo in_array("Number of follow-up made by the Counselor", $caseStatus ?? []) ? 'checked' : ''; ?>>
                          <label for="checkboxPrimary8">Number of follow-up made by the Counselor</label>
                        </div>
                        <div class="icheck-primary d-inline">
                          <input type="checkbox" id="checkboxPrimary9" name="caseStatus[]" value="Referred to" <?php echo in_array("Referred to", $caseStatus ?? []) ? 'checked' : ''; ?>>
                          <label for="checkboxPrimary9">Referred to</label>
                        </div>
                      </div>
                    </div>


                    <div class="row">
                      <div class="mb-3 col-6">
                        <label class="form-label">Attending Guidance Counselor</label>
                        <input type="text" class="form-control" name="counselorName" value="<?= htmlspecialchars($data['counselorName']) ?>">
                      </div>

                      <div class="mb-3 col-6">
                        <label class="form-label">Date</label>
                        <input type="date" class="form-control" name="date" value="<?= $data['date'] ?>">
                      </div>
                    </div>

                    <div class="card-body">
                      <button type="submit" name="btn-update" class="btn btn-success">Update</button>
                    </div>
                  </form>

                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>

    <?php include_once("../partials/footer.html.php"); ?>
  </div>
</body>

</html>