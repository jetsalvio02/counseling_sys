<?php
require_once("../config/db.php");

$decoded = [];

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $query = "SELECT * FROM referral WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($id, $referral_list);

    if ($stmt->fetch()) {
        $decoded = json_decode($referral_list, true);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Counseling Referral Form</title>
  <?php include_once("../partials/html.head.php"); ?>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f4f4f4;
      font-size: large;
    }

    .logo-img {
      width: 90px;
      height: 90px;
      object-fit: contain;
      margin-left: 120px;
      margin-bottom: 50px;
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
      .btn-print {
        display: none;
      }
      .card-body {
        border: none;
      }
    }
  </style>
</head>

<body>

<div class="container">
  <section class="content">
    <div class="container-fluid">
      <form>
        <div class="card">
          <div class="card-body m-4">

            <!-- Header with Logo -->
            <div class="header-section">
              <img src="../assets/dist/img/INC logo.jpg" alt="School Logo" class="logo-img me-3">
              <div class="text-center">
                <h5 class="mb-0">Immaculate Conception Academy of Danlacan, Inc.</h5>
                <p class="mb-0">Danlacan, Ilog, Negros Occidental</p>
                <p class="mb-1">Guidance Office</p>
                <h6 class="mt-2"><strong>COUNSELING REFERRAL FORM</strong></h6>
              </div>
            </div>

            <!-- Referral Info -->
            <div class="row mb-2">
              <div class="col-6">Name of Student: <?= htmlspecialchars($decoded['studentName'] ?? '') ?></div>
            </div>
            <div class="row mb-2">
              <div class="col-6">Grade and Level: <?= htmlspecialchars($decoded['gradeLevel'] ?? '') ?></div>
            </div>
            <div class="row mb-2">
              <div class="col-6">Gender: <?= htmlspecialchars($decoded['gender'] ?? '') ?></div>
            </div>
            <div class="row mb-2">
              <div class="col-6">Date of Referral: <?= htmlspecialchars($decoded['dor'] ?? '') ?></div>
            </div>

            <div class="mb-2">Reason/s for Referral:<br>
              <?= htmlspecialchars($decoded['reasonReferral'] ?? '') ?>
            </div>

            <div class="mb-2">Initial Actions Taken:<br>
              <?= htmlspecialchars($decoded['actionsTaken'] ?? '') ?>
            </div>

            <div class="row mb-2">
              <div class="col-6">Did the Student agree to be referred to GCO?
                <strong>[<?= (strtolower($decoded['agreement'] ?? '') === 'yes') ? 'YES' : 'NO' ?>]</strong>
              </div>
            </div>
            <div class="row mb-2">
              <div class="col-6">Parent/Guardian’s Name: <?= htmlspecialchars($decoded['parentName'] ?? '') ?></div>
            </div>
            <div class="row mb-2">
              <div class="col-6">Parent/Guardian’s Contact Number: <?= htmlspecialchars($decoded['parentContact'] ?? '') ?></div>
            </div>
            <div class="row mb-2">
              <div class="col-6">Referred By: <?= htmlspecialchars($decoded['referredBy'] ?? '') ?></div>
            </div>
            <div class="row mb-2">
              <div class="col-6">Designation: <?= htmlspecialchars($decoded['designation'] ?? '') ?></div>
            </div>
            <div class="row mb-2">
              <div class="col-6">Contact Number: <?= htmlspecialchars($decoded['contactNumber'] ?? '') ?></div>
            </div>

            <hr>

            <!-- Acknowledgement Section -->
            <h6 class="text-center"><strong>COUNSELING REFERRAL ACKNOWLEDGEMENT FORM</strong></h6>

            <div class="row mb-2">
              <div class="col-6">To: <?= htmlspecialchars($decoded['referringPerson'] ?? '') ?>(Referring Person/Unit)</div>
            </div>
            <div class="row mb-2">
              <div class="col-6">Designation/Department: <?= htmlspecialchars($decoded['department'] ?? '') ?></div>
            </div>

            <p>This is to confirm that <?= htmlspecialchars($decoded['studentName'] ?? '') ?><br> whom you referred to us on
              <?= htmlspecialchars($decoded['dor'] ?? '') ?> had started his/her session and is being attended by
              <?= htmlspecialchars($decoded['confirmation'] ?? '') ?>.
            </p>

            <p><strong>KINDLY REFER TO THE CHECKLIST BELOW ON THE STATUS OF THE CASE AT HAND.</strong></p>
            <div class="d-flex flex-wrap align-items-center">
                          <div class="icheck-primary mr-4 mb-2">
                            <input type="checkbox" class="status-checkbox" id="checkboxPrimary1" name="caseStatus[]" value="Closed at intake interview"
                            <?php echo $referral_list["caseStatus"][0] == "Closed at intake interview" ? 'checked' : '';  ?>>
                            <label for="checkboxPrimary1">Closed at intake interview</label>
                          </div>
                          <div class="icheck-primary mr-4 mb-2">
                            <input type="checkbox" class="status-checkbox" id="checkboxPrimary2" name="caseStatus[]" value="For Counseling"
                            <?php echo $referral_list["caseStatus"][0] == "For Counseling" ? 'checked' : '';  ?>>
                            <label for="checkboxPrimary2">For Counseling</label>
                          </div>
                          <div class="icheck-primary mr-4 mb-2">
                            <input type="checkbox" class="status-checkbox" id="checkboxPrimary3" name="caseStatus[]" value="Counseling sessions are on-going"
                            <?php echo $referral_list["caseStatus"][0] == "Counseling sessions are on-going" ? 'checked' : '';  ?>>
                            <label for="checkboxPrimary3">Counseling sessions are on-going</label>
                          </div>
                          <div class="icheck-primary mr-4 mb-2">
                            <input type="checkbox" class="status-checkbox" id="checkboxPrimary4" name="caseStatus[]" value="Parent/Guardian Conference Conducted"
                            <?php echo $referral_list["caseStatus"][0] == "Parent/Guardian Conference Conducted" ? 'checked' : '';  ?>>
                            <label for="checkboxPrimary4">Parent/Guardian Conference Conducted</label>
                          </div>
                          <div class="icheck-primary mr-4 mb-2">
                            <input type="checkbox" class="status-checkbox" id="checkboxPrimary5" name="caseStatus[]" value="Sessions Complete/Case Terminated"
                            <?php echo $referral_list["caseStatus"][0] == "Sessions Complete/Case Terminated" ? 'checked' : '';  ?>>
                            <label for="checkboxPrimary5">Sessions Complete/Case Terminated</label>
                          </div>
                          <div class="icheck-primary mr-4 mb-2">
                            <input type="checkbox" class="status-checkbox" id="checkboxPrimary6" name="caseStatus[]" value="Student did not show up"
                            <?php echo $referral_list["caseStatus"][0] == "Student did not show up" ? 'checked' : '';  ?>>
                            <label for="checkboxPrimary6">Student did not show up</label>
                          </div>
                          <div class="icheck-primary mr-4 mb-2">
                            <input type="checkbox" class="status-checkbox" id="checkboxPrimary7" name="caseStatus[]" value="Under Monitoring"
                            <?php echo $referral_list["caseStatus"][0] == "Under Monitoring" ? 'checked' : '';  ?>>
                            <label for="checkboxPrimary7">Under Monitoring</label>
                          </div>
                          <div class="icheck-primary mr-4 mb-2">
                            <input type="checkbox" class="status-checkbox" id="checkboxPrimary8" name="caseStatus[]" value="Number of follow-up made by the Counselor">
                            <label for="checkboxPrimary8">Number of follow-up made by the Counselor</label>
                          </div>
                          <div class="icheck-primary mr-4 mb-2">
                            <input type="checkbox" class="status-checkbox" id="checkboxPrimary9" name="caseStatus[]" value="Referred to">
                            <label for="checkboxPrimary9">Referred to</label>
                          </div>
            <p>Thank you,<br>Always for the welfare of students</p>

            <p>Attending Guidance Counselor: <?= htmlspecialchars($decoded['counselorName'] ?? '') ?></p>
            <p>Date: <?= htmlspecialchars($decoded['date'] ?? '') ?></p>

            <div class="mt-3">
              <button onclick="window.print()" type="button" class="btn btn-outline-secondary btn-print">Print</button>
            </div>
          </div>
        </div>
      </form>
    </div>
  </section>
</div>

<?php include_once("../partials/footer.html.php"); ?>
</body>
</html>
