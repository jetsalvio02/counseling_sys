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

$query = "SELECT referrals.id, CONCAT(referrals.grade, '-', referrals.level) AS GRADE_LEVEL, referrals.reasons, 
referrals.initial_actions, referrals.student_agreement, referrals.guardian_name, 
referrals.guardian_contact_no, referrals.designation, referrals.contact_no, referrals.date_submitted, 
referrals.student_id, student_inventory.personal_id, personal_data.full_name AS STUDENT_NAME, 
referrals.reffered_by, users.full_name AS REFERRED_BY
FROM referrals
LEFT JOIN student_inventory ON referrals.student_id = student_inventory.id
LEFT JOIN personal_data ON student_inventory.personal_id = personal_data.id
LEFT JOIN users ON referrals.reffered_by = users.user_id
WHERE referrals.id = :id";

$id = $_GET["id"] ?? null;
$stmt = $conn->prepare($query);
$stmt->bindParam(":id", $id);
$stmt->execute();
$referral = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo APP_NAME; ?> | Referral</title>
    <?php include APPROOT . "/counselor/partials/html.head.php"; ?>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

        @font-face {
            font-family: "Old English Text MT";
            src: url("../../../assets/fonts/old-english/Canterbury.ttf") format("truetype");
        }

        .school-name {
            font-family: "Old English Text MT";
            letter-spacing: 1px;
            font-size: 25px;
        }

        .school-address {
            font-family: 'Poppins', sans-serif;
            font-size: 18px;
            font-weight: 400;
        }

        .school-office {
            font-family: 'Poppins', sans-serif;
            font-size: 18px;
            font-weight: 400;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <?php include APPROOT . "/counselor/partials/navbar.php"; ?>
        <?php include APPROOT . "/counselor/partials/sidebar.php"; ?>

        <div class="content-wrapper pt-3">
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card" style="box-shadow: rgba(33, 35, 38, 0.1) 0px 10px 10px -10px;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center justify-content-center" style="gap: 20px; margin-bottom: 20px;">
                                        <img src="<?php echo BASE_URL; ?>/assets/dist/img/logo.svg" alt="Logo"
                                            width="90" height="90" class="img-fluid" />

                                        <div class="text-center">
                                            <h5 class="font-weight-bold mb-1 school-name">
                                                Immaculate Conception Academy of Dancalan, Inc.
                                            </h5>
                                            <p class="mb-1 school-address">
                                                Dancalan, Ilog, Negros Occidental
                                            </p>
                                            <p class="mb-0 school-office">
                                                Guidance Office
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <table class="table table-bordered table-striped">
                                                <tbody>
                                                    <tr>
                                                        <th scope="row" class="text-center align-middle" style="width: 400px;">
                                                            Name of Student
                                                        </th>
                                                        <td class="text-center align-middle">
                                                            <?php echo $referral["STUDENT_NAME"] ?? null; ?>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row" class="text-center align-middle" style="width: 400px;">
                                                            Grade and Level
                                                        </th>
                                                        <td class="text-start align-middle">
                                                            <?php echo $referral["GRADE_LEVEL"] ?? null; ?>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row" class="text-center align-middle" style="width: 400px;">
                                                            Gender
                                                        </th>
                                                        <td class="text-start align-middle">Male</td>
                                                    </tr>

                                                    <tr>
                                                        <th scope="row" class="text-center align-middle" style="width: 400px;">
                                                            Reason/s for Referral
                                                        </th>
                                                        <td class="text-start align-middle">
                                                            <?php echo $referral["reasons"] ?? null; ?>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <th scope="row" class="text-center align-middle" style="width: 400px;">
                                                            Initial Actions Taken:
                                                        </th>
                                                        <td class="text-start align-middle">
                                                            <?php echo $referral["initial_actions"] ?? null; ?>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <th scope="row" class="text-center align-middle" style="width: 400px;">
                                                            Did the student agree to be referred to GCO:
                                                        </th>
                                                        <td class="text-start align-middle">
                                                            <?php echo strtoupper($referral["student_agreement"] ?? null); ?>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <th scope="row" class="text-center align-middle" style="width: 400px;">
                                                            Parent/Guardian's Name:
                                                        </th>
                                                        <td class="text-start align-middle">
                                                            <?php echo $referral["guardian_name"] ?? null; ?>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <th scope="row" class="text-center align-middle" style="width: 400px;">
                                                            Parent/Guardian's Contact Number:
                                                        </th>
                                                        <td class="text-start align-middle">
                                                            <?php echo $referral["guardian_contact_no"] ?? null; ?>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <th scope="row" class="text-center align-middle" style="width: 400px;">
                                                            Referred By:
                                                        </th>
                                                        <td class="text-start align-middle">
                                                            <?php echo $referral["REFERRED_BY"] ?? null; ?>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <th scope="row" class="text-center align-middle" style="width: 400px;">
                                                            Designation:
                                                        </th>
                                                        <td class="text-start align-middle">
                                                            <?php echo $referral["designation"] ?? null; ?>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <th scope="row" class="text-center align-middle" style="width: 400px;">
                                                            Contact Number:
                                                        </th>
                                                        <td class="text-start align-middle">
                                                            <?php echo $referral["contact_no"] ?? null; ?>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <button type="button" title="Print Page" onclick="window.print()"
            class="btn btn-primary btn-lg rounded-circle shadow d-flex align-items-center justify-content-center d-print-none"
            style="position: fixed; bottom: 40px; right: 40px; width: 60px; height: 60px; z-index: 1050;">
            <i class="fa fa-print"></i>
        </button>
    </div>

    <?php include APPROOT . "/counselor/partials/html.footer.php"; ?>

    <script>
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
    </script>
</body>

</html>