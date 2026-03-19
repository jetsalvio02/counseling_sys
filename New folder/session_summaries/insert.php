<?php 
include_once("script.php"); 
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Session Inventory</title>
    <?php include_once("../partials/html.head.php"); ?>
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">

        <!-- Preloader -->
        <div class="preloader flex-column justify-content-center align-items-center">
            <img class="animation__shake" src="<?php echo BASE_URL; ?>assets/dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
        </div>

        <?php include_once("../partials/navbar.php"); ?>
        <?php include_once("../partials/sidebar.php"); ?>

        <!-- Main Content -->
        <div class="content-wrapper pt-3">
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <h5 class="card-header">New Session</h5>
                                <div class="card-body border m-4 rounded">
                                    
                                    <!-- Begin form -->
                                    <form method="post" action="">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label for="studentName" class="form-label">Student Name</label>
                                                <input type="text" class="form-control" id="studentName" name="studentName" >
                                            </div>
                                            <div class="col-md-6">
                                                <label for="yearSection" class="form-label">Year and Section</label>
                                                <input type="text" class="form-control" id="yearSection" name="yearSection" >
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label for="sessionNumber" class="form-label">Session Number</label>
                                                <input type="text" class="form-control" id="sessionNumber" name="sessionNumber" >
                                            </div>
                                            <div class="col-md-6">
                                                <label for="date" class="form-label">Date</label>
                                                <input type="date" class="form-control" id="date" name="date" >
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="problemStatement" class="form-label">Statement of the Problem</label>
                                            <textarea class="form-control" id="problemStatement" name="problemStatement" rows="3"></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label for="goal" class="form-label">Goal of the Session</label>
                                            <textarea class="form-control" id="goal" name="goal" rows="3"></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label for="technique" class="form-label">Technique Used</label>
                                            <textarea class="form-control" id="technique" name="technique" rows="3"></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label for="outcomes" class="form-label">Outcomes</label>
                                            <textarea class="form-control" id="outcomes" name="outcomes" rows="3"></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label for="plans" class="form-label">Plans to be Implemented</label>
                                            <textarea class="form-control" id="plans" name="plans" rows="3"></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label for="recommendations" class="form-label">Recommendations</label>
                                            <textarea class="form-control" id="recommendations" name="recommendations" rows="3"></textarea>
                                        </div>

                                        <button type="submit" name="btn-submit" class="btn btn-primary">Submit</button>
                                    </form>
                                    <!-- End form -->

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
