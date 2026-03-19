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
                            <div class="card">
                                <h5 class="card-header">Acknowledgement</h5>
                                <div class="card-body">
                                    <form>
                                        <div class="row">
                                            <div class="col-lg-6 col-12 mb-3">
                                                <label for="" class="form-label">To: (Referring Person/Unit) </label>
                                                <input type="text" id="referred-to" class="form-control" readonly>
                                            </div>
                                            <div class="col-lg-6 col-12 mb-3">
                                                <label for="" class="form-label">Designation/Department:</label>
                                                <input type="text" id="designation-department" class="form-control" readonly>
                                            </div>

                                            <div class="col-lg-6 col-12 mb-3">
                                                <label for="" class="form-label">Date:</label>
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
        document.addEventListener("DOMContentLoaded", function() {
            const id = <?php echo json_encode($_GET["id"] ?? null); ?>;

            async function readReferralAcknowlegement() {
                try {
                    const res = await fetch(`<?php echo BASE_URL; ?>/api/referrals/read-referral-acknowledgement.php?id=${id}`);

                    if (!res.ok) {
                        throw new Error("Failed to fetch data");
                    }

                    const data = await res.json();

                    $("#referred-to").val(data.REFERRED_BY || null);
                    $("#designation-department").val(data.designation || null);
                } catch (error) {
                    console.error(error);
                    throw error;
                }
            }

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
            }

            readReferralAcknowlegement();
        })
    </script>

</body>

</html>