<?php
require_once("../config/db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit();
}
?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Guidance Refferal Form</title>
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
                                <h5 class='card-header'>New Refferal</h5>
                                <div class="card-body border  m-4 rounded">
                                    
                                    <div class="row">
                                        <div class="col-4 mb-3">
                                            <label class="form-label">Name of Student</label>
                                            <input type="text" class="form-control" />
                                        </div>
                                        <div class="col-4 mb-3">
                                            <label class="form-label">Grade and Level</label>
                                            <input type="text" class="form-control" />
                                        </div>
                                        <div class="col-4 mb-3">
                                            <div class="form-group">
                                                <label class="form-label">Gender</label>
                                                <select class="form-control select2">
                                                    <option selected="selected">Select</option>
                                                    <option value="male">Male</option>
                                                    <option value="female">Female</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-4 mb-3">
                                            <label class="form-label">Date of Refferal</label>
                                            <input type="date" class="form-control"/>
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

                                            <div class="mb-3 d-flex align-items-center ">
                                                <label class="form-label">Did the Student agree to be referred to GCO?</label>
                                                <div class="col-2  mb-3.5">
                                            <div class="icheck-primary d-inline ">
                                                <input type="checkbox" id="checkboxPrimary1">
                                                <label for="checkboxPrimary1">
                                                    Yes
                                                </label>
                                            </div>

                                            <div class="icheck-primary d-inline ml-3">
                                                <input type="checkbox" id="checkboxPrimary2">
                                                <label for="checkboxPrimary2">
                                                 No
                                                </label>
                                            </div>
                                        </div>
                                            </div>
                                            <div class="mb-3">
                                                <label for="parentName" class="form-label">Parent/Guardian’s Name</label>
                                                <input type="text" class="form-control" id="parentName" name="parentName">
                                            </div>
                                            <div class="mb-3">
                                                <label for="parentContact" class="form-label">Parent/Guardian’s Contact Number</label>
                                                <input type="text" class="form-control" id="parentContact" name="parentContact">
                                            </div>
                                            <div class="mb-3">
                                                <label for="referredBy" class="form-label">Referred by</label>
                                                <input type="text" class="form-control" id="referredBy" name="referredBy">
                                            </div>
                                            <div class="mb-3">
                                                <label for="designation" class="form-label">Designation</label>
                                                <input type="text" class="form-control" id="designation" name="designation">
                                            </div>
                                            <div class="mb-3">
                                                <label for="contactNumber" class="form-label">Contact Number</label>
                                                <input type="text" class="form-control" id="contactNumber" name="contactNumber">
                                            </div>
                                            <h3 class="mt-4">Counseling Referral Acknowledgment Form</h3>
                                                <div class="mb-3">
                                                    <label for="referringPerson" class="form-label">To (Referring Person/Unit)</label>
                                                    <input type="text" class="form-control" id="referringPerson" name="referringPerson">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="department" class="form-label">Designation/Department</label>
                                                    <input type="text" class="form-control" id="department" name="department">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="confirmation" class="form-label">Confirmation Statement</label>
                                                    <textarea class="form-control" id="confirmation" name="confirmation" rows="2"></textarea>
                                                </div>
                                                <h4>Status of the Case</h4>
                                                <div class="mb-3">
                                                    <select class="form-control select" id="caseStatus" name="caseStatus">
                                                    <option value="Select">Select</option>
                                                        <option value="Closed at intake interview">Closed at intake interview</option>
                                                        <option value="For Counseling">For Counseling</option>
                                                        <option value="Counseling sessions are on-going">Counseling sessions are on-going</option>
                                                        <option value="Parent/Guardian Conference Conducted">Parent/Guardian Conference Conducted</option>
                                                        <option value="Sessions Complete/Case Terminated">Sessions Complete/Case Terminated</option>
                                                        <option value="Student did not show up">Student did not show up</option>
                                                        <option value="Under Monitoring">Under Monitoring</option>
                                                        <option value="Number of follow-up made by the Counselor">Number of follow-up made by the Counselor</option>
                                                        <option value="Referred to">Referred to</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="counselorName" class="form-label">Attending Guidance Counselor</label>
                                                    <input type="text" class="form-control" id="counselorName" name="counselorName">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="date" class="form-label">Date</label>
                                                    <input type="date" class="form-control" id="date" name="date">
                                                </div>

                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <?php include_once("../partials/footer.html.php"); ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            window.stepper = new Stepper(document.querySelector('.bs-stepper'))
        })
    </script>

</body>

</html>