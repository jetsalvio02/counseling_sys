<?php
require_once dirname(dirname(__DIR__)) . "/config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: " . BASE_URL . "/auth/login.php");
    exit();
}

// Get the month from query string
$selectedMonth = isset($_GET['month']) ? $_GET['month'] : date('Y-m');
$selectedDate = DateTime::createFromFormat('Y-m', $selectedMonth);
$displayMonth = $selectedDate ? $selectedDate->format('F Y') : date('F Y');
?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Counseling | Cases - <?php echo htmlspecialchars($displayMonth); ?></title>
    <?php include_once("../partials/html.head.php"); ?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <div class="preloader flex-column justify-content-center align-items-center">
            <img class="animation__shake" src="<?php echo BASE_URL; ?>assets/dist/img/AdminLTELogo.png"
                alt="AdminLTELogo" height="60" width="60">
        </div>

        <?php include_once("../partials/navbar.php"); ?>

        <?php include_once("../partials/sidebar.php"); ?>


        <div class="content-wrapper pt-3">
            <section class="content">
                <div class="container-fluid">
                    <!-- Page Header -->
                    <div class="row mb-3">
                        <div class="col-12 d-flex justify-content-between align-items-center">
                            <h2 class="mb-0">Cases - <?php echo htmlspecialchars($displayMonth); ?></h2>
                            <a href="<?php echo BASE_URL; ?>/dashboard/index.php" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left mr-1"></i> Back to Dashboard
                            </a>
                        </div>
                    </div>

                    <!-- Month Filter -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="card" style="box-shadow: rgba(33, 35, 38, 0.1) 0px 10px 10px -10px;">
                                <div class="card-body py-2">
                                    <div class="row align-items-center">
                                        <div class="col-lg-3 col-12">
                                            <label for="month-filter" class="mb-0">Filter by Month:</label>
                                        </div>
                                        <div class="col-lg-4 col-12">
                                            <input type="month" id="month-filter" class="form-control"
                                                value="<?php echo htmlspecialchars($selectedMonth); ?>">
                                        </div>
                                        <div class="col-lg-5 col-12 mt-lg-0 mt-2">
                                            <button id="apply-filter" class="btn btn-primary btn-sm">
                                                <i class="fas fa-filter mr-1"></i> Apply Filter
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cases Table -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card" style="box-shadow: rgba(33, 35, 38, 0.1) 0px 10px 10px -10px;">
                                <h5 class="card-header text-white bg-dark py-3 d-flex align-items-center"
                                    style="letter-spacing: 0.5px;">
                                    <i class="fas fa-folder-open mr-2" style="font-size: 25px;"></i> Referral Cases
                                </h5>

                                <div class="card-body py-3">
                                    <table class="table table-bordered table-hover table-striped" id="cases-table">
                                        <thead>
                                            <tr class="text-uppercase">
                                                <th class="align-middle text-center" style="width: 50px">#</th>
                                                <th class="align-middle text-left">Student Name</th>
                                                <th class="align-middle text-left">Grade Level</th>
                                                <th class="align-middle text-left">Reasons</th>
                                                <th class="align-middle text-left">Referred By</th>
                                                <th class="align-middle text-left">Date Submitted</th>
                                                <th class="align-middle text-center" style="width: 100px">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody id="cases-table-body">
                                            <!-- Data will be loaded via JavaScript -->
                                        </tbody>
                                    </table>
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
        $(document).ready(function () {
            var selectedMonth = "<?php echo $selectedMonth; ?>";

            // Fetch cases by month
            async function fetchCasesByMonth(month) {
                try {
                    var res = await fetch("<?php echo BASE_URL; ?>/api/referrals/get-cases-by-month.php?month=" + month);
                    var data = await res.json();

                    if (!res.ok) throw new Error(data.message || "Failed to fetch cases");

                    displayCases(data);
                } catch (error) {
                    console.error(error);
                    $("#cases-table-body").html(
                        '<tr><td class="text-center text-danger" colspan="7">Error loading cases: ' + error.message + '</td></tr>'
                    );
                }
            }

            // Display cases in table
            function displayCases(cases) {
                $("#cases-table-body").empty();

                if (cases.length > 0) {
                    cases.forEach(function (referral, index) {
                        var studentName = referral.STUDENT_NAME || 'N/A';
                        var gradeLevel = referral.level ? 'Grade ' + referral.level : 'N/A';
                        var reasons = referral.reasons || 'N/A';
                        var referredBy = referral.REFERRED_BY || 'N/A';
                        var dateSubmitted = referral.date_submitted ? new Date(referral.date_submitted).toLocaleDateString("en-US") : 'N/A';
                        var status = referral.status == 1 ?
                            '<span class="badge badge-success">Approved</span>' :
                            '<span class="badge badge-warning">Pending</span>';

                        var row =
                            '<tr>' +
                            '<td class="align-middle text-center">' + (index + 1) + '</td>' +
                            '<td class="align-middle text-start">' + studentName + '</td>' +
                            '<td class="align-middle text-start">' + gradeLevel + '</td>' +
                            '<td class="align-middle text-start">' + reasons.substring(0, 50) + (reasons.length > 50 ? '...' : '') + '</td>' +
                            '<td class="align-middle text-start">' + referredBy + '</td>' +
                            '<td class="align-middle text-start">' + dateSubmitted + '</td>' +
                            '<td class="align-middle text-center">' + status + '</td>' +
                            '</tr>';
                        $("#cases-table-body").append(row);
                    });
                } else {
                    $("#cases-table-body").html(
                        '<tr><td class="text-center" colspan="7">No cases found for this month</td></tr>'
                    );
                }
            }

            // Month filter change
            $("#apply-filter").on("click", function () {
                var month = $("#month-filter").val();
                if (month) {
                    window.location.href = "<?php echo BASE_URL; ?>/dashboard/cases.php?month=" + month;
                }
            });

            // Load initial data
            fetchCasesByMonth(selectedMonth);
        });
    </script>
</body>

</html>