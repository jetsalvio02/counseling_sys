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
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo APP_NAME; ?> | Referral</title>
    <?php include APPROOT . "/counselor/partials/html.head.php"; ?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <?php include APPROOT . "/counselor/partials/navbar.php"; ?>
        <?php include APPROOT . "/counselor/partials/sidebar.php"; ?>

        <div class="content-wrapper pt-3">
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-8 col-12">
                            <div class="card" style="box-shadow: rgba(33, 35, 38, 0.1) 0px 10px 10px -10px;">
                                <h5 class="card-header text-white bg-dark py-3 d-flex align-items-center"
                                    style="letter-spacing: 0.5px;">
                                    <i class="far fa-folder-open mr-2" style="font-size: 25px;"></i> Create Referral
                                </h5>

                                <div class="card-body py-3">
                                    <form id="create-referral" autocomplete="off">
                                        <div class="row">
                                            <div class="col-12 mb-lg-4">
                                                <div class="row">
                                                    <div class="col-lg-4 col-12 mb-lg-0 mb-3">
                                                        <label for="grade" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                                                            Grade
                                                        </label>
                                                        <input type="text" class="form-control" id="grade" value="Grade" readonly>
                                                    </div>

                                                    <div class="col-lg-4 col-12 mb-lg-0 mb-3">
                                                        <label for="level" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                                                            Year Level
                                                        </label>
                                                        <select id="level" class="form-control">
                                                            <option value="" selected>Select Level</option>
                                                            <option value="7">7</option>
                                                            <option value="8">8</option>
                                                            <option value="9">9</option>
                                                            <option value="10">10</option>
                                                            <option value="11">11</option>
                                                            <option value="12">12</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-lg-4 col-12 mb-lg-0 mb-3">
                                                        <label for="date-of-referral" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                                                            Date of Referral
                                                        </label>

                                                        <input type="date" value="<?php echo date('Y-m-d'); ?>" class="form-control" id="date-of-referral" readonly>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-12 mb-4">
                                                <label for="students" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                                                    Students
                                                </label>

                                                <select class="select2" id="students">
                                                    <option value="" selected>Select a student</option>
                                                </select>
                                            </div>


                                            <div class="col-12 mb-4">
                                                <label for="reasons" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                                                    Reason/s for Referral:
                                                </label>

                                                <textarea class="form-control" id="reasons" rows="3" placeholder="Enter your reasons"></textarea>
                                            </div>

                                            <div class="col-12 mb-4">
                                                <label for="initial-actions" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                                                    Initial Actions Taken:
                                                </label>
                                                <textarea class="form-control" id="initial-actions" rows="3" placeholder="Enter initial actions"></textarea>
                                            </div>

                                            <div class="col-lg-4 col-12 mb-4">
                                                <label for="student-agreement" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                                                    Did the Student agree to be reffered to GCO:
                                                </label>
                                                <select id="student-agreement" class="form-control">
                                                    <option value="" selected>Select an option</option>
                                                    <option value="Yes">Yes</option>
                                                    <option value="No">No</option>
                                                </select>
                                            </div>

                                            <div class="col-lg-4 col-12 mb-4">
                                                <label for="guardian-name" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                                                    Parent/Guardian's Name:
                                                </label>
                                                <input type="text" class="form-control" id="guardian-name" placeholder="Enter guardian name">
                                            </div>

                                            <div class="col-lg-4 col-12 mb-4">
                                                <label for="guardian-contact-no" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                                                    Parent/Guardian's Contact Number:
                                                </label>
                                                <input type="tel" class="form-control" id="guardian-contact-no" placeholder="Enter contact number">
                                            </div>


                                            <div class="col-lg-4 col-12 mb-4">
                                                <label for="reffered-by" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                                                    Reffered By:
                                                </label>
                                                <input type="tel" class="form-control" id="reffered-by">
                                            </div>

                                            <div class="col-lg-4 col-12 mb-4">
                                                <label for="designation" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                                                    Designation:
                                                </label>
                                                <input type="tel" class="form-control" id="designation" placeholder="Enter the designation">
                                            </div>

                                            <div class="col-lg-4 col-12 mb-4">
                                                <label for="contact-no" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                                                    Contact Number:
                                                </label>
                                                <input type="tel" class="form-control" id="contact-no" placeholder="Enter the designation">
                                            </div>
                                        </div>

                                        <div class="row mb-2">
                                            <div class="col-auto ml-auto">
                                                <button class="btn btn-primary text-uppercase">
                                                    Submit <i class="fas fa-arrow-right ml-1"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <?php include APPROOT . "/counselor/partials/html.footer.php"; ?>


    <script>
        $(document).ready(function() {
            async function fetchAllStudents() {
                try {
                    const res = await fetch("<?php echo BASE_URL; ?>/api/students/read-students-on-referral.php");
                    const data = await res.json();
                    console.log(data);

                    const student = data.map((student) => ({
                        id: student.id,
                        text: student.STUDENT_NAME
                    }));

                    $("#students").select2({
                        theme: "bootstrap4",
                        placeholder: "Select a student",
                        width: "100%",
                        data: student,
                    })
                } catch (error) {
                    console.error(error);
                    throw error;
                }
            }

            $("#create-referral").on("submit", async function(e) {
                e.preventDefault();
                try {
                    const res = await fetch("<?php echo BASE_URL; ?>/api/referrals/create-referral.php", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json"
                        },
                        body: JSON.stringify({
                            grade: $("#grade").val(),
                            level: $("#level").val(),
                            reasons: $("#reasons").val(),
                            initial_actions: $("#initial-actions").val(),
                            student_agreement: $("#student-agreement").val(),
                            guardian_name: $("#guardian-name").val(),
                            guardian_contact_no: $("#guardian-contact-no").val(),
                            designation: $("#designation").val(),
                            contact_no: $("#contact-no").val(),
                            date_submitted: $("#date-of-referral").val(),
                            student_id: $("#students").val(),
                            reffered_by: $("#reffered-by").val()
                        })
                    });

                    const data = await res.json();

                    if (!res.ok) {
                        toastr.error(data.message, "Error");
                        return;
                    }

                    $("#create-referral")[0].reset();

                    window.location.href = "<?php echo BASE_URL; ?>/counselor/pages/referrals/referral.php";
                } catch (error) {
                    console.error(error);
                    throw error;
                }
            })


            fetchAllStudents();
        })
    </script>

</body>

</html>