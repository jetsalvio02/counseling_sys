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
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/pages/referrals.css">
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <?php include APPROOT . "/counselor/partials/navbar.php"; ?>
        <?php include APPROOT . "/counselor/partials/sidebar.php"; ?>

        <div class="content-wrapper pt-3">
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12 referral-form">
                            <div class="header">
                                <div class="logo-header">
                                    <img src="<?php echo BASE_URL; ?>/assets/dist/img/logo.svg" alt="Logo">
                                    <h2>Immaculate Conception Academy of Dancalan, Inc.</h2>
                                </div>
                                <h3>Dancalan, Ilog, Negros Occidental</h3>
                                <h3>Guidance Office</h3>
                                <h2 class="title">Guidance Counseling Referral Form</h2>
                            </div>

                            <div class="section">
                                <p style="font-weight: 500;">Name of Student: <span style="text-decoration: underline;">Juan Dela Cruz</span></p>
                                <p style="font-weight: 500;">Grade and Level: <span style="text-decoration: underline;">Grade 10 - St. Matthew</span></p>
                                <p style="font-weight: 500;">Gender: <span style="text-decoration: underline;">Male</span></p>
                                <p style="font-weight: 500;">Date of Referral:
                                    <span style="text-decoration: underline;">
                                        <?php echo date("F j, Y"); ?>
                                    </span>
                                </p>
                            </div>

                            <div class="section">
                                <label>Reason/s for Referral:</label>
                                <div class="textarea">
                                    Student has been consistently late for class and shows signs of disengagement during lessons.
                                </div>
                            </div>

                            <div class="section">
                                <label>Initial Actions Taken:</label>
                                <div class="textarea">
                                    The adviser spoke with the student regarding punctuality and classroom behavior. Parents were notified.
                                </div>
                            </div>

                            <div class="section">
                                <p style="font-weight: 500;">Did the Student agree to be referred to GCO:
                                    <span style="font-weight: 400;">[✓] YES [ ] NO</span>
                                </p>
                                <p>
                                    Parent/Guardian’s Name: <span style="text-decoration: underline;">Maria Dela Cruz</span>
                                </p>
                                <p>
                                    Parent/Guardian’s Contact Number: <span style="text-decoration: underline;">09123456789</span>
                                </p>
                                <p>
                                    Referred by: <span style="text-decoration: underline;">Mr. Jose Ramos</span>
                                </p>
                                <p>
                                    Designation: <span style="text-decoration: underline;">Class Adviser</span>
                                </p>
                                <p>
                                    Contact Number: <span style="text-decoration: underline;">09987654321</span>
                                </p>
                            </div>

                            <hr>

                            <div class="header">
                                <h2 class="title">Guidance Referral Acknowledgement Form</h2>
                            </div>

                            <div class="section">
                                <p>To: <span style="text-decoration: underline;">Mr. Jose Ramos</span> (Referring Person/Unit)</p>
                                <p>Designation/Department: <span style="text-decoration: underline;">Class Adviser - Grade 10</span></p>
                                <p>
                                    This is to confirm that <span style="text-decoration: underline;">Juan Dela Cruz</span> whom you referred to us on
                                    <span style="text-decoration: underline;">November 8, 2025</span> had started his/her session and is being attended by
                                    <span style="text-decoration: underline;">Ms. Ana Reyes</span>.
                                </p>
                            </div>

                            <div class="section">
                                <p style="font-weight: 500;">KINDLY REFER TO THE CHECKLIST BELOW ON THE STATUS OF THE CASE AT HAND.</p>
                                <div class="checkbox-list">
                                    <p>[ ] Closed at intake interview</p>
                                    <p>[✓] For Counseling</p>
                                    <p>[✓] Counseling sessions are on-going</p>
                                    <p>[ ] Parent/Guardian Conference Conducted</p>
                                    <p>[ ] Sessions Complete / Case Terminated</p>
                                    <p>[ ] Student did not show up</p>
                                    <p>[ ] Under Monitoring</p>
                                    <p>[ ] Number of follow up made by the Counselor: _____</p>
                                    <p>[ ] Referred to ____________________________</p>
                                </div>
                            </div>

                            <div class="footer">
                                <p class="mb-0">Thank you.<br>Always for the welfare of students</p>

                                <div class="signature mt-2">
                                    <p class="underline mb-0" style="width: 320px;"></p>
                                    <p class="mt-0"><strong>Attending Guidance Counselor</strong></p>
                                    <p class="mt-0" style="font-weight: 500;">Date:
                                        <span><?php echo date("F j, Y"); ?></span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <button type="button" title="Print Page" onclick="window.print()"
                class="btn btn-primary btn-lg rounded-circle shadow d-flex align-items-center justify-content-center d-print-none"
                style="position: fixed; bottom: 40px; right: 40px; width: 60px; height: 60px; z-index: 1050;">
                <i class="fa fa-print"></i>
            </button>
        </div>
    </div>

    <?php include APPROOT . "/counselor/partials/html.footer.php"; ?>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const id = <?php echo json_encode($_GET["id"] ?? null); ?>;
            if (!id) {
                Swal.fire({
                    title: "No student selected",
                    text: "Please select a student before proceeding this page.",
                    icon: "warning",
                    confirmButtonText: "Ok, go back",
                    allowOutsideClick: false,
                }).then(result => {
                    if (result.isConfirmed) {
                        window.location.href = "<?php echo BASE_URL; ?>/counselor/pages/referrals/referrals.php";
                    }
                });

                return;
            }

            window.print();
            window.onafterprint = function() {
                window.location.href = "<?php echo BASE_URL; ?>/counselor/pages/referrals/referrals.php";
            };

        })
    </script>
</body>

</html>