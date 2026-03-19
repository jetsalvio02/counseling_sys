<?php
require_once dirname(dirname(__DIR__)) . "/../config/db.php";
require_once dirname(dirname(__DIR__)) . "/../config/constants.php";
require_once dirname(dirname(__DIR__)) . "/../config/helper.php";

if (!isset($_SESSION["user_id"])) {
    echo "<script>window.location.href = '" . BASE_URL . "/auth/login.php';</script>";
    exit;
}

$user = getCurrentUser($_SESSION["user_id"]);

if (!$user || $user["role"] !== "teacher") {
    echo "<script>window.location.href = '" . BASE_URL . "/auth/login.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo APP_NAME; ?> | Dashboard</title>
    <?php include APPROOT . "/teachers/partials/html.head.php"; ?>
</head>

<body class="hold-transition layout-top-nav layout-navbar-fixed">
    <div class="wrapper">

        <?php include APPROOT . "/teachers/partials/navbar.php"; ?>

        <div class="content-wrapper">
            <div class="content">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="card mt-4" style="box-shadow: rgba(33, 35, 38, 0.1) 0px 10px 10px -10px;">
                                <h5 class="card-header text-white bg-dark py-3 d-flex align-items-center"
                                    style="letter-spacing: 0.5px;">
                                    <i class="fas fa-folder mr-2" style="font-size: 25px;"></i> Manage Referrals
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
                                            <a href="<?php echo BASE_URL; ?>/teachers/pages/referrals/create.php"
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
                                                <th class="align-middle text-left">Grade & Section</th>
                                                <th class="align-middle text-left">Date of Referral</th>
                                                <th class="align-middle text-center" style="width: 200px;">Status</th>
                                                <th class="align-middle text-center" style="width: 200px;">Actions</th>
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
            </div>
        </div>
    </div>

    <?php include APPROOT . "/teachers/partials/html.footer.php"; ?>

    <script>
        $(document).ready(function () {

            async function fetchAllReferrals() {
                try {
                    const res = await fetch("<?php echo BASE_URL; ?>/api/referrals/read-all-referrals.php?reffered_by=<?php echo $user["user_id"] ?? null; ?>");
                    const data = await res.json();
                    console.log(data)

                    if (!res.ok) throw new Error("Failed to fetch referrals");

                    $("#referral-table").empty();

                    if (data.length > 0) {
                        data.forEach((referral, index) => {
                            const row = `
                            <tr>
                                <td class="align-middle text-center">${index + 1}</td>
                                <td class="align-middle text-start">${referral.first_name} ${referral.middle_name}. ${referral.last_name}</td>
                                <td class="align-middle text-start">${referral.level}</td>
                                <td class="align-middle text-start">
                                    ${new Date(referral.date_submitted).toLocaleDateString("en-US")}
                                </td>
                                <td class="align-middle text-center">
                                    ${referral.status == 1
                                    ? "<span class='badge badge-success px-2 py-2'>Approved</span>"
                                    : "<span class='badge badge-danger px-2 py-2'>Pending</span>"
                                }
                                </td>
                                <td class="align-middle text-center">
                                    <!-- <a href="<?php echo BASE_URL; ?>/teachers/pages/acknowledgement/acknowledgement.php?id=${referral.id}" class="btn btn-secondary btn-sm" title="Acknowledgement">
                                         Acknowledgement
                                    </a> -->
                                    <a href="<?php echo BASE_URL; ?>/teachers/pages/referrals/view_referral.php?id=${referral.id}" class="btn btn-primary btn-sm mx-1" title="View">
                                        <i class="far fa-eye"></i>
                                    </a>
                                    <a href="<?php echo BASE_URL; ?>/teachers/pages/referrals/update_referral.php?id=${referral.id}" 
                                        class="btn btn-success btn-sm" title="Edit">
                                        <i class="far fa-edit"></i>
                                    </a>
                                    <button onclick="deleteReferral(${referral.id})" class="btn btn-danger btn-sm" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    <a href="#"
                                        class="btn btn-secondary btn-sm ${referral.has_acknowledge == 0 ? 'disabled' : ''}"
                                        style="${referral.has_acknowledge === 0 ? 'cursor:not-allowed; opacity:0.6;' : ''}"
                                        title="Acknowledgement">
                                        <i class="fas fa-clipboard-check mx-1"></i> 
                                        ${referral.has_acknowledge == 1 ? '<span class="badge badge-success mr-1">1</span>' : ''}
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

            // Delete function
            window.deleteReferral = async function (id) {
                // SweetAlert2 Confirmation dialog
                const result = await Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                });

                // If user cancels, stop execution
                if (!result.isConfirmed) {
                    return;
                }

                try {
                    const res = await fetch(`<?php echo BASE_URL; ?>/api/referrals/delete-referral.php?id=${id}`, {
                        method: 'DELETE'
                    });

                    const data = await res.json();

                    if (res.ok && data.success) {
                        // Success alert
                        await Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: 'Referral has been deleted successfully.',
                            confirmButtonColor: '#3085d6'
                        });
                        fetchAllReferrals(); // Refresh the table
                    } else {
                        // Error alert
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: data.message || 'Failed to delete referral',
                            confirmButtonColor: '#3085d6'
                        });
                    }
                } catch (error) {
                    console.error(error);
                    // Error alert
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'An error occurred while deleting the referral',
                        confirmButtonColor: '#3085d6'
                    });
                }
            }

            fetchAllReferrals();

            setInterval(() => {
                fetchAllReferrals();
            }, 3000);
        })
    </script>
</body>

</html>