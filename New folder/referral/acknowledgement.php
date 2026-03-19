<?php
include_once("script.php");
?>



<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Guidance Referral Form</title>
  <?php include_once("../partials/html.head.php"); ?>
</head>

<body class="hold-transition sidebar-mini">
  <div class="wrapper">

    <div class="preloader flex-column justify-content-center align-items-center">
      <img class="animation__shake" src="<?php echo BASE_URL; ?>assets/dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
    </div>

    <?php include_once("../partials/navbar.php"); ?>
    <?php include_once("../partials/sidebar.php"); ?>

    <div class="content-wrapper pt-3">
      <section class="content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-12">
              <div class="card">
                <h5 class='card-header'>New Referral</h5>
                <div class="card-body border m-4 rounded">
                  <!-- START OF FORM -->
                  <form action="<?php echo BASE_URL; ?>referral/script.php" method="POST">
                    
                    <h3 class="mt-4">Counseling Referral Acknowledgment Form</h3>
                    <div class="mb-3">
                      <label for="referringPerson" class="form-label">To (Referring Person/Unit)</label>
                      <input type="text" class="form-control" id="referringPerson" name="referringPerson" required>
                    </div>
                    <div class="mb-3">
                      <label for="department" class="form-label">Designation/Department</label>
                      <input type="text" class="form-control" id="department" name="department" required>
                    </div>
                    <div class="mb-3">
                      <label for="confirmation" class="form-label">Confirmation Statement</label>
                      <textarea class="form-control" id="confirmation" name="confirmation" rows="2"></textarea>
                    </div>

                    <h4>Status of the Case</h4>
                    <div class="row mb-3">
                      <div class="col-12 mt-3">
                        <p class="text-bold">Check which of the following case status options are applicable:</p>
                        <div class="d-flex flex-wrap align-items-center">
                          <div class="icheck-primary mr-4 mb-2">
                            <input type="checkbox" class="status-checkbox" id="checkboxPrimary1" name="caseStatus[]" value="Closed at intake interview">
                            <label for="checkboxPrimary1">Closed at intake interview</label>
                          </div>
                          <div class="icheck-primary mr-4 mb-2">
                            <input type="checkbox" class="status-checkbox" id="checkboxPrimary2" name="caseStatus[]" value="For Counseling">
                            <label for="checkboxPrimary2">For Counseling</label>
                          </div>
                          <div class="icheck-primary mr-4 mb-2">
                            <input type="checkbox" class="status-checkbox" id="checkboxPrimary3" name="caseStatus[]" value="Counseling sessions are on-going">
                            <label for="checkboxPrimary3">Counseling sessions are on-going</label>
                          </div>
                          <div class="icheck-primary mr-4 mb-2">
                            <input type="checkbox" class="status-checkbox" id="checkboxPrimary4" name="caseStatus[]" value="Parent/Guardian Conference Conducted">
                            <label for="checkboxPrimary4">Parent/Guardian Conference Conducted</label>
                          </div>
                          <div class="icheck-primary mr-4 mb-2">
                            <input type="checkbox" class="status-checkbox" id="checkboxPrimary5" name="caseStatus[]" value="Sessions Complete/Case Terminated">
                            <label for="checkboxPrimary5">Sessions Complete/Case Terminated</label>
                          </div>
                          <div class="icheck-primary mr-4 mb-2">
                            <input type="checkbox" class="status-checkbox" id="checkboxPrimary6" name="caseStatus[]" value="Student did not show up">
                            <label for="checkboxPrimary6">Student did not show up</label>
                          </div>
                          <div class="icheck-primary mr-4 mb-2">
                            <input type="checkbox" class="status-checkbox" id="checkboxPrimary7" name="caseStatus[]" value="Under Monitoring">
                            <label for="checkboxPrimary7">Under Monitoring</label>
                          </div>
                          <div class="icheck-primary mr-4 mb-2">
                            <input type="checkbox" class="status-checkbox" id="checkboxPrimary8" name="caseStatus[]" value="Number of follow-up made by the Counselor">
                            <label for="checkboxPrimary8">Number of follow-up made by the Counselor</label>
                          </div>
                          <div class="icheck-primary mr-4 mb-2">
                            <input type="checkbox" class="status-checkbox" id="checkboxPrimary9" name="caseStatus[]" value="Referred to" placeholder="________">
                            <label for="checkboxPrimary9">Referred to</label>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="mt-3 col-6">
                        <label for="counselorName" class="form-label">Attending Guidance Counselor</label>
                        <input type="text" class="form-control" id="counselorName" name="counselorName" required>
                      </div>

                      <div class="mt-3 col-6">
                        <label for="date" class="form-label">Date</label>
                        <input type="date" class="form-control" id="date" name="date" required>
                      </div>
                    </div>


                    <div class="card-body">
                      <button type="submit" name="btn-submit" class="btn btn-primary">Submit</button>
                    </div>
                  </form>
                  <!-- END OF FORM -->
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
  </div>

  <?php include_once("../partials/footer.html.php"); ?>
</body>

</html>