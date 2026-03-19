<?php
require_once dirname(__DIR__) . "/config/db.php";
require_once dirname(__DIR__) . "/config/constants.php";

if (isset($_SESSION["user_id"])) {
    echo "<script>window.location.href = '" . BASE_URL . "/counselor/pages/dashboard.php';</script>";
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo APP_NAME; ?> | Pending Approval</title>
    <?php include APPROOT . "/auth/partials/login-styles.php"; ?>
</head>

<body class="login-page">
    <div class="login-box px-lg-0 px-3" style="max-width: 450px; width: 100%;">
        <div class="card card-outline card-primary shadow-none">
            <div class="card-header text-center py-3 d-flex flex-column align-items-center">
                <div style="width: 70px; margin-bottom: 10px;">
                    <img src="<?php echo BASE_URL; ?>/assets/dist/img/logo.svg" alt=""
                        class="brand-image img-circle elevation-3"
                        style="width: 70px; height: 70px; object-fit: cover;">
                </div>
                <a href="<?php echo BASE_URL; ?>/auth/login.php" class="h3"
                    style="font-size: 30px; font-weight: 500; text-align: center;">
                    Guidance Counseling
                </a>
            </div>

            <div class="card-body">
                <div class="text-center py-4">
                    <div class="mb-4">
                        <i class="fas fa-clock" style="font-size: 60px; color: #ffc107;"></i>
                    </div>
                    <h4 class="mb-3" style="font-weight: 600;">Account Pending Approval</h4>
                    <p class="text-muted mb-4" style="line-height: 1.6;">
                        Your account has been successfully registered but is still pending approval by the
                        administrator.
                    </p>
                    <p class="text-muted" style="font-size: 14px;">
                        You will be able to log in once your account has been approved. Please check back later or
                        contact the administrator for more information.
                    </p>
                </div>

                <div class="row">
                    <div class="col-12 py-2">
                        <a href="<?php echo BASE_URL; ?>/auth/login.php" class="btn btn-primary btn-block">
                            <i class="fas fa-arrow-left mr-2"></i> Back to Login
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include APPROOT . "/auth/partials/login-footer.php"; ?>
</body>

</html>