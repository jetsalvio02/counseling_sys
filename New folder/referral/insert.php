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
                    <div class="row">
                      <div class="col-6 mb-3">
                        <label class="form-label">Name of Student</label>
                        <input type="text" class="form-control" name="studentName" required />
                      </div>
                      <div class="col-6 mb-3">
                        <label class="form-label">Grade and Level</label>
                        <input type="text" class="form-control" name="gradeLevel" required />
                      </div>
                      <div class="col-6 mb-3">
                        <label class="form-label">Gender</label>
                        <select class="form-control select2" name="sex">
                          <option selected disabled>Select</option>
                          <option value="male">Male</option>
                          <option value="female">Female</option>
                        </select>
                      </div>
                      <div class="col-6 mb-3">
                        <label class="form-label">Date of Referral</label>
                        <input type="date" class="form-control" name="dor" required />
                      </div>
                    </div>

                    <div class="mb-3">
                      <label for="reasonReferral" class="form-label">Reason(s) for Referral</label>
                      <textarea class="form-control" id="reasonReferral" name="reasonReferral" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                      <label for="actionsTaken" class="form-label">Initial Actions Taken</label>
                      <textarea class="form-control" id="actionsTaken" name="actionsTaken" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                      <label class="form-label">Did the Student agree to be referred to GCO?</label><br>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="agreement" id="agreeYes" value="yes">
                        <label class="form-check-label" for="agreeYes">Yes</label>
                      </div>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="agreement" id="agreeNo" value="no">
                        <label class="form-check-label" for="agreeNo">No</label>
                      </div>
                    </div>

                    <div class="row">
                      <div class="mb-3 col-6">
                        <label for="parentName" class="form-label">Parent/Guardian’s Name</label>
                        <input type="text" class="form-control" id="parentName" name="parentName" required>
                      </div>
                      <div class="mb-3 col-6">
                        <label for="parentContact" class="form-label">Parent/Guardian’s Contact Number</label>
                        <input type="text" class="form-control" id="parentContact" name="parentContact" required>
                      </div>
                      <div class="mb-3 col-6">
                        <label for="referredBy" class="form-label">Referred by</label>
                        <input type="text" class="form-control" id="referredBy" name="referredBy" required>
                      </div>
                      <div class="mb-3 col-6">
                        <label for="designation" class="form-label">Designation</label>
                        <input type="text" class="form-control" id="designation" name="designation" required>
                      </div>
                      <div class="mb-3 col-6">
                        <label for="contactNumber" class="form-label">Contact Number</label>
                        <input type="text" class="form-control" id="contactNumber" name="contactNumber" required>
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