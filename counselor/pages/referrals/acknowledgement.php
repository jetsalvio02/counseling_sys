<?php
require_once dirname(dirname(__DIR__)) . "/../config/db.php";
require_once dirname(dirname(__DIR__)) . "/../config/constants.php";
require_once dirname(dirname(__DIR__)) . "/../config/helper.php";

if (!isset($_SESSION["user_id"])) {
    echo "<script>window.location.href = '" . BASE_URL . "/../auth/login.php';</script>";
    exit;
}

$user = getCurrentUser(htmlspecialchars($_SESSION["user_id"]));
if (!$user || $user["role"] !== "admin") {
    echo "<script>window.location.href = '" . BASE_URL . "/../auth/login.php';</script>";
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
    <?php include APPROOT . "/counselor/partials/navbar.php"; ?>
    <?php include APPROOT . "/counselor/partials/sidebar.php"; ?>
    <div class="wrapper">
        <div class="content-wrapper pt-3">
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card" style="box-shadow: rgba(33, 35, 38, 0.1) 0px 10px 10px -10px;">
                                <h5 class="card-header text-white bg-dark py-3 d-flex align-items-center"
                                    style="letter-spacing: 0.5px;">
                                    <i class="fas fa-folder mr-2" style="font-size: 25px;"></i> Acknowledgement
                                </h5>

                                <div class="card-body py-3">
                                    <div class="row align-items-center">
                                        <div class="col-lg-5 mb-lg-0 col-12 mb-3">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fa fa-search"></i></span>
                                                </div>
                                                <input type="search" class="form-control" placeholder="Search">
                                            </div>
                                        </div>
                                        <div class="col-lg-auto ml-lg-auto d-grid">
                                            <a href="<?php echo BASE_URL; ?>/counselor/pages/acknowledgements/create_acknowledgement.php"
                                                class="btn btn-primary btn-block">
                                                <i class="far fa-calendar-plus mr-1"></i> Create
                                            </a>
                                        </div>
                                    </div>
                                </div>


                                <div class="card-body py-0">
                                    <table class="table table-bordered table-hover table-striped">
                                        <thead>
                                            <tr class="text-uppercase">
                                                <th class="align-middle text-center" style="width: 50px">#</th>
                                                <th class="align-middle text-left">Student</th>
                                                <th class="align-middle text-left">Grade & Level</th>
                                                <th class="align-middle text-left">Reffered By</th>
                                                <th class="align-middle text-left">Date of Referral</th>
                                                <th class="align-middle text-center" style="width: 200px">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="referral-table"></tbody>
                                    </table>
                                </div>

                                <div class="card-body py-3 d-flex justify-content-end">
                                    <nav aria-label="Rounded pagination">
                                        <ul class="pagination pagination-sm mb-0">
                                            <li class="page-item disabled">
                                                <a class="page-link bg-light text-secondary border rounded-circle mr-1 d-flex align-items-center justify-content-center"
                                                    href="#" tabindex="-1" aria-disabled="true"
                                                    style="width: 30px; height: 30px;">
                                                    &laquo;
                                                </a>
                                            </li>

                                            <li class="page-item active">
                                                <a class="page-link border rounded-circle mr-1 d-flex align-items-center justify-content-center"
                                                    href="#" style="width: 30px; height: 30px;">
                                                    1
                                                </a>
                                            </li>
                                            <li class="page-item">
                                                <a class="page-link border text-secondary rounded-circle mr-1 d-flex align-items-center justify-content-center"
                                                    href="#" style="width: 30px; height: 30px;">
                                                    2
                                                </a>
                                            </li>
                                            <li class="page-item">
                                                <a class="page-link border text-secondary rounded-circle d-flex align-items-center justify-content-center"
                                                    href="#" style="width: 30px; height: 30px;">
                                                    3
                                                </a>
                                            </li>

                                            <li class="page-item">
                                                <a class="page-link bg-light text-secondary border rounded-circle mx-1 d-flex align-items-center justify-content-center"
                                                    href="#" style="width:28px; height:28px;">
                                                    &raquo;
                                                </a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <?php include APPROOT . "/counselor/partials/html.footer.php"; ?>

    <center>
        <div class="print-button-container">
            <button class="print-button" onclick="window.print()">
                <i class="fas fa-print"></i> Print Consent Form
            </button>
        </div>
    </center>

    <script>
        $(document).ready(function () {

            async function fetchAllReferrals() {
                try {
                    const res = await fetch("<?php echo BASE_URL; ?>/api/referrals/read-all-referrals-on-counselor.php");
                    const data = await res.json();

                    if (!res.ok) throw new Error("Failed to fetch referrals");

                    $("#referral-table").empty();

                    if (data.length > 0) {
                        data.forEach((referral, index) => {
                            const row = `
                            <tr>
                                <td class="align-middle text-center">${index + 1}</td>
                                <td class="align-middle text-start">${referral.first_name} ${referral.middle_name.charAt(0)}. ${referral.last_name}</td></td>
                                <td class="align-middle text-start">${referral.level}</td>
                                <td class="align-middle text-start">${referral.REFERRED_BY}</td>
                                <td class="align-middle text-start">
                                    ${new Date(referral.date_submitted).toLocaleDateString("en-US")}
                                </td>
                                <td class="align-middle text-center">
                                    <a href="<?php echo BASE_URL; ?>/counselor/pages/acknowledgements/edit_acknowledgement.php?id=${referral.id}"
                                        class="btn btn-success btn-sm">
                                        <i class="fas fa-edit mr-1"></i> Edit
                                    </a>
                                    <button class="btn btn-danger btn-sm" onclick="deleteReferral(${referral.id})">
                                        <i class="fas fa-trash mr-1"></i> Delete
                                    </button>
                                    <a href="<?php echo BASE_URL; ?>/counselor/pages/acknowledgements/acknowledgement.php?id=${referral.id}"
                                        class="btn btn-primary btn-sm">
                                        <i class="fas fa-print mr-1"></i> Print
                                    </a>
                                </td>
                            </tr>
                        `;

                            $("#referral-table").append(row);
                        })
                    } else {
                        const row = `
                            <tr>
                                <td class="align-middle text-center" colspan="6">No Available Referrals</td>
                            </tr>
                        `;
                        $("#referral-table").append(row);
                    }
                } catch (error) {
                    console.error(error);
                    throw error;
                }
            }

            fetchAllReferrals();
            setInterval(fetchAllReferrals, 1000); // Refresh every 30 seconds
        });

        function autoPrint(id) {
            const url = `<?php echo BASE_URL; ?>/counselor/pages/referrals/acknowledgement-form.php?id=${id}&autoprint=true`;
            const win = window.open(url, '_blank');
            win.focus();
        }

        async function deleteReferral(id) {
            if (!confirm("Are you sure you want to delete this referral?")) {
                return;
            }

            try {
                const res = await fetch(`<?php echo BASE_URL; ?>/api/referrals/delete-referral.php?id=${id}`, {
                    method: 'POST'
                });
                const data = await res.json();

                if (res.ok && data.success) {
                    toastr.success("Referral deleted successfully", "Success");
                    fetchAllReferrals();
                } else {
                    toastr.error(data.message || "Failed to delete referral", "Error");
                }
            } catch (error) {
                console.error(error);
                toastr.error("An error occurred while deleting the referral", "Error");
            }
        }
    </script>
</body>

</html>