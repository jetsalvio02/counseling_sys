<?php
include_once("script.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Inventory</title>
    <?php include_once("../partials/html.head.php"); ?>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/plugins/bs-stepper/css/bs-stepper.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>student-inventory/styles.css">
</head>

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed">
    <div class="wrapper">

        <div class="preloader flex-column justify-content-center align-items-center">
            <img class="animation__shake" src="<?php echo BASE_URL; ?>assets/dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
        </div>

        <?php include_once("../partials/navbar.php"); ?>
        <?php include_once("../partials/sidebar.php"); ?>

        <div class="content-wrapper pt-3">
            <section class="content">
                <div class="container-fluid">
                    <form action="<?php echo BASE_URL; ?>student-inventory/script.php" method="POST">
                        <div class="card">
                            <h5 class="card-header">New Student</h5>
                            <div class="card-body">
                                <div class="bs-stepper-content">
                                    <!-- Step 1: Personal Data & Family Background -->
                                    <?php include_once("personal-data-insert.php"); ?>

                                    <!-- Step 2: Scholastic Record & Health Condition -->
                                    <?php include_once("scholastic-record-insert.php"); ?>

                                    <!-- Step 3: Social Relationship Data & Areas of Concern -->
                                    <?php include_once("social-relationship-data-insert.php"); ?>

                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </section>
        </div>

        <?php include_once("../partials/footer.html.php"); ?>

        <script>
            $(document).ready(function() {
                window.stepper = new Stepper(document.querySelector('.bs-stepper'))
            })
        </script>
    </div>
</body>

</html>