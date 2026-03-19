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
    <title><?php echo APP_NAME; ?> | Session Inventory</title>
    <?php include APPROOT . "/counselor/partials/html.head.php"; ?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <?php include APPROOT . "/counselor/partials/navbar.php"; ?>
        <?php include APPROOT . "/counselor/partials/sidebar.php"; ?>

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <!-- Page Header -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2 align-items-center">
                        <div class="col-sm-6">
                            <h4 class="m-0 text-dark">
                                <i class="ion ion-clipboard mr-2"></i> Session Inventory
                            </h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">

                            <div class="card mt-2" style="box-shadow: rgba(33, 35, 38, 0.1) 0px 10px 10px -10px;">
                                <h5 class="card-header bg-dark text-white py-3 d-flex align-items-center"
                                    style="letter-spacing: 0.5px;">
                                    <i class="ion ion-clipboard mr-2" style="font-size: 22px;"></i>
                                    New Counseling Session
                                </h5>

                                <div class="card-body">
                                    <form method="post" action="">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label for="studentName" class="form-label">Student Name</label>
                                                <input type="text" class="form-control" id="studentName" name="studentName" placeholder="Enter student name" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="yearSection" class="form-label">Year & Section</label>
                                                <input type="text" class="form-control" id="yearSection" name="yearSection" placeholder="e.g. Grade 10 - St. Peter" required>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label for="sessionNumber" class="form-label">Session Number</label>
                                                <input type="number" class="form-control" id="sessionNumber" name="sessionNumber" placeholder="e.g. 1" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="date" class="form-label">Date</label>
                                                <input type="date" class="form-control" id="date" name="date" required>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="problemStatement" class="form-label">Statement of the Problem</label>
                                            <textarea class="form-control" id="problemStatement" name="problemStatement" rows="3" placeholder="Describe the issue or concern"></textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label for="goal" class="form-label">Goal of the Session</label>
                                            <textarea class="form-control" id="goal" name="goal" rows="3" placeholder="Define the session objectives"></textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label for="technique" class="form-label">Technique Used</label>
                                            <textarea class="form-control" id="technique" name="technique" rows="3" placeholder="List counseling techniques applied"></textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label for="outcomes" class="form-label">Outcomes</label>
                                            <textarea class="form-control" id="outcomes" name="outcomes" rows="3" placeholder="Summarize outcomes and insights"></textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label for="plans" class="form-label">Plans to be Implemented</label>
                                            <textarea class="form-control" id="plans" name="plans" rows="3" placeholder="State next steps or follow-up plans"></textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label for="recommendations" class="form-label">Recommendations</label>
                                            <textarea class="form-control" id="recommendations" name="recommendations" rows="3" placeholder="Add any counselor recommendations"></textarea>
                                        </div>

                                        <div class="d-flex justify-content-end">
                                            <button type="submit" name="btn-submit" class="btn btn-primary">
                                                <i class="fas fa-save mr-1"></i> Submit
                                            </button>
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
</body>
</html>
