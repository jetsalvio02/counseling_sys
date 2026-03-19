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

$query = "SELECT referrals.id, referrals.designation, referrals.reffered_by, users.full_name AS REFERRED_BY FROM referrals
LEFT JOIN users ON referrals.reffered_by = users.user_id
WHERE referrals.id = :id";

$id = $_GET["id"] ?? null;

if ($id) {
    $stmt = $conn->prepare($query);
    $stmt->bindParam(":id", $id);
    $stmt->execute();
    $referral = $stmt->fetch(PDO::FETCH_ASSOC);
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
                                            <div class="col-lg-6 col-12">
                                                <label for="" class="form-label">To: (Referring Person/Unit) </label>
                                                <input type="text" class="form-control" value="<?php echo $referral["REFERRED_BY" ?? null]; ?>" readonly>
                                            </div>
                                            <div class="col-lg-6 col-12">
                                                <label for="" class="form-label">Designation/Department:</label>
                                                <input type="text" class="form-control" value="<?php echo $referral["designation" ?? null]; ?>" readonly>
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

        })
    </script>

</body>

</html>