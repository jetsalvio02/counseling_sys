<?php
require_once dirname(dirname(__DIR__)) . "/../config/db.php";
require_once dirname(dirname(__DIR__)) . "/../config/constants.php";
require_once dirname(dirname(__DIR__)) . "/../config/helper.php";

if (!isset($_SESSION["user_id"])) {
    echo "<script>window.location.href = '" . BASE_URL . "/auth/login.php';</script>";
    exit;
}

$user = getCurrentUser($_SESSION["user_id"]);

// Get referral ID from URL
$referral_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$referral_id) {
    echo "<script>window.location.href = '" . BASE_URL . "/counselor/pages/referrals/acknowledgement.php';</script>";
    exit;
}

// Fetch existing referral data
try {
    $query = "SELECT * FROM referrals WHERE id = :id";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(":id", $referral_id, PDO::PARAM_INT);
    $stmt->execute();
    $referral = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$referral) {
        echo "<script>window.location.href = '" . BASE_URL . "/counselor/pages/referrals/acknowledgement.php';</script>";
        exit;
    }
} catch (PDOException $e) {
    echo "<script>window.location.href = '" . BASE_URL . "/counselor/pages/referrals/acknowledgement.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?php echo APP_NAME; ?> | Edit Referral
    </title>
    <?php include APPROOT . "/counselor/partials/html.head.php"; ?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
        <?php include APPROOT . "/counselor/partials/navbar.php"; ?>
        <?php include APPROOT . "/counselor/partials/sidebar.php"; ?>

        <div class="content-wrapper">
            <div class="content">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-10 col-12">
                            <div class="card mt-4" style="box-shadow: rgba(33, 35, 38, 0.1) 0px 10px 10px -10px;">
                                <h5 class="card-header text-white bg-dark py-3 d-flex align-items-center"
                                    style="letter-spacing: 0.5px;">
                                    <i class="fas fa-edit mr-2" style="font-size: 25px;"></i> Edit Referral
                                </h5>

                                <div class="card-body py-3">
                                    <form id="edit-referral" autocomplete="off">
                                        <input type="hidden" id="referral-id"
                                            value="<?php echo htmlspecialchars($referral['id']); ?>">
                                        <div class="row">
                                            <div class="col-12 mb-lg-4">
                                                <div class="row">
                                                    <div class="col-lg-6 col-12 mb-lg-0 mb-3">
                                                        <label for="level" class="form-label mb-1"
                                                            style="font-size: 15px; font-weight: 500;">
                                                            Year Level
                                                        </label>
                                                        <input class="form-control" id="level"
                                                            value="<?php echo htmlspecialchars($referral['level']); ?>"
                                                            readonly>
                                                    </div>

                                                    <div class="col-lg-6 col-12 mb-lg-0 mb-3">
                                                        <label for="date-of-referral" class="form-label mb-1"
                                                            style="font-size: 15px; font-weight: 500;">
                                                            Date of Referral
                                                        </label>

                                                        <input type="date"
                                                            value="<?php echo htmlspecialchars($referral['date_submitted']); ?>"
                                                            class="form-control" id="date-of-referral" readonly>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-12 mb-4">
                                                <label for="reasons" class="form-label mb-1"
                                                    style="font-size: 15px; font-weight: 500;">
                                                    Reason/s for Referral:
                                                </label>

                                                <textarea class="form-control" id="reasons" rows="3"
                                                    placeholder="Enter your reasons"><?php echo htmlspecialchars($referral['reasons']); ?></textarea>
                                            </div>

                                            <div class="col-12 mb-4">
                                                <label for="initial-actions" class="form-label mb-1"
                                                    style="font-size: 15px; font-weight: 500;">
                                                    Initial Actions Taken:
                                                </label>
                                                <textarea class="form-control" id="initial-actions" rows="3"
                                                    placeholder="Enter initial actions"><?php echo htmlspecialchars($referral['initial_actions']); ?></textarea>
                                            </div>

                                            <div class="col-lg-4 col-12 mb-4">
                                                <label for="student-agreement" class="form-label mb-1"
                                                    style="font-size: 15px; font-weight: 500;">
                                                    Did the Student agree to be reffered to GCO:
                                                </label>
                                                <select id="student-agreement" class="form-control">
                                                    <option value="Yes" <?php echo $referral['student_agreement'] === 'Yes' ? 'selected' : ''; ?>>Yes
                                                    </option>
                                                    <option value="No" <?php echo $referral['student_agreement'] === 'No' ? 'selected' : ''; ?>>No</option>
                                                </select>
                                            </div>

                                            <div class="col-lg-4 col-12 mb-4">
                                                <label for="guardian-name" class="form-label mb-1"
                                                    style="font-size: 15px; font-weight: 500;">
                                                    Parent/Guardian's Name:
                                                </label>
                                                <input type="text" class="form-control" id="guardian-name"
                                                    placeholder="Enter guardian name"
                                                    value="<?php echo htmlspecialchars($referral['guardian_name']); ?>">
                                            </div>

                                            <div class="col-lg-4 col-12 mb-4">
                                                <label for="guardian-contact-no" class="form-label mb-1"
                                                    style="font-size: 15px; font-weight: 500;">
                                                    Parent/Guardian's Contact Number:
                                                </label>
                                                <input type="tel" class="form-control" id="guardian-contact-no"
                                                    placeholder="Enter contact number"
                                                    value="<?php echo htmlspecialchars($referral['guardian_contact_no']); ?>">
                                            </div>


                                            <div class="col-lg-4 col-12 mb-4">
                                                <label for="reffered-by" class="form-label mb-1"
                                                    style="font-size: 15px; font-weight: 500;">
                                                    Referred By:
                                                </label>
                                                <input type="text" class="form-control" id="reffered-by" readonly
                                                    value="<?php echo htmlspecialchars($user['full_name']); ?>">
                                                <input type="hidden" id="reffered-by-id"
                                                    value="<?php echo $user['user_id']; ?>">
                                            </div>

                                            <div class="col-lg-4 col-12 mb-4">
                                                <label for="designation" class="form-label mb-1"
                                                    style="font-size: 15px; font-weight: 500;">
                                                    Designation:
                                                </label>
                                                <input type="text" class="form-control" id="designation"
                                                    placeholder="Enter the designation"
                                                    value="<?php echo htmlspecialchars($referral['designation']); ?>">
                                            </div>

                                            <div class="col-lg-4 col-12 mb-4">
                                                <label for="contact-no" class="form-label mb-1"
                                                    style="font-size: 15px; font-weight: 500;">
                                                    Contact Number:
                                                </label>
                                                <input type="tel" class="form-control" id="contact-no"
                                                    placeholder="Enter the designation"
                                                    value="<?php echo htmlspecialchars($referral['contact_no']); ?>">
                                            </div>
                                        </div>

                                        <div class="row mb-2">
                                            <div class="col-auto">
                                                <a href="<?php echo BASE_URL; ?>/counselor/pages/referrals/acknowledgement.php"
                                                    class="btn btn-secondary text-uppercase">
                                                    <i class="fas fa-arrow-left mr-1"></i> Back
                                                </a>
                                            </div>
                                            <div class="col-auto ml-auto">
                                                <button class="btn btn-primary text-uppercase">
                                                    Update <i class="fas fa-save ml-1"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include APPROOT . "/counselor/partials/html.footer.php"; ?>

    <script>
        $(document).ready(function () {
            $("#edit-referral").on("submit", async function (e) {
                e.preventDefault();
                try {
                    const referralId = $("#referral-id").val();

                    const res = await fetch("<?php echo BASE_URL; ?>/api/referrals/update-referral.php", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json"
                        },
                        body: JSON.stringify({
                            referral_id: referralId,
                            level: $("#level").val(),
                            reasons: $("#reasons").val(),
                            initial_actions: $("#initial-actions").val(),
                            student_agreement: $("#student-agreement").val(),
                            guardian_contact_no: $("#guardian-contact-no").val(),
                            guardian_name: $("#guardian-name").val(),
                            designation: $("#designation").val(),
                            contact_no: $("#contact-no").val(),
                            date_submitted: $("#date-of-referral").val(),
                            student_id: <?php echo $referral['student_id']; ?>,
                            reffered_by: $("#reffered-by-id").val()
                        })
                    });

                    const data = await res.json();

                    if (!res.ok) {
                        toastr.error(data.message, "Error");
                        return;
                    }

                    toastr.success("Referral updated successfully", "Success");

                    setTimeout(() => {
                        window.location.href = "<?php echo BASE_URL; ?>/counselor/pages/referrals/acknowledgement.php";
                    }, 1500);
                } catch (error) {
                    console.error(error);
                    toastr.error("An error occurred while updating the referral", "Error");
                }
            })
        })
    </script>
</body>

</html>