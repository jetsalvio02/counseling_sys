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
                        <div class="col-12">
                            <div class="card" style="box-shadow: rgba(33, 35, 38, 0.1) 0px 10px 10px -10px;">
                                <h5 class="card-header text-white bg-dark py-3 d-flex align-items-center"
                                    style="letter-spacing: 0.5px;">
                                    <i class="fas fa-folder mr-2" style="font-size: 25px;"></i> Users
                                </h5>

                                <div class="card-body py-3">
                                    <div class="row align-items-center justify-content-between">
                                        <div class="col-lg-4 mb-lg-0 col-12 mb-3">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fa fa-search"></i></span>
                                                </div>
                                                <input type="search" class="form-control" id="searchInput"
                                                    placeholder="Search users...">
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-12 mb-lg-0 mb-3">
                                            <div class="row align-items-center">
                                                <span>Filter by role:</span>
                                                <div class="col-md-6">
                                                    <select class="form-control" id="roleFilter">
                                                        <option value="">All Users</option>
                                                        <option value="admin">Admin</option>
                                                        <option value="teacher">Teacher</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-12">
                                            <div class="row align-items-center">
                                                <span>Filter by status:</span>
                                                <div class="col-md-6">
                                                    <select class="form-control" id="statusFilter">
                                                        <option value="">All Status</option>
                                                        <option value="1">Approved</option>
                                                        <option value="0">Pending</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body py-0">
                                    <table class="table table-bordered table-hover table-striped">
                                        <thead>
                                            <tr class="text-uppercase">
                                                <th class="align-middle text-center" style="width: 50px">#</th>
                                                <th class="align-middle text-left">Name</th>
                                                <th class="align-middle text-left">User Name</th>
                                                <th class="align-middle text-center">Role</th>
                                                <th class="align-middle text-center">Status</th>
                                                <th class="align-middle text-center" style="width: 200px">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="users-table"></tbody>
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
        <!--  -->
    </div>

    <?php include APPROOT . "/counselor/partials/html.footer.php"; ?>

    <script>
        let currentRole = "";
        let searchTerm = "";
        let currentStatus = "";

        $(document).ready(function () {
            // Role filter dropdown change handler
            $("#roleFilter").on("change", function () {
                currentRole = $(this).val();
                fetchUsers();
            });

            // Status filter dropdown change handler
            $("#statusFilter").on("change", function () {
                currentStatus = $(this).val();
                fetchUsers();
            });

            // Filter button click handler
            $(".filter-btn").on("click", function () {
                $(".filter-btn").removeClass("active");
                $(this).addClass("active");
                currentRole = $(this).data("role");
                fetchUsers();
            });

            // Search input handler
            $("#searchInput").on("input", function () {
                searchTerm = $(this).val().toLowerCase();
                fetchUsers();
            });

            // Approve user button click handler
            $(document).on('click', '.approve-user', function () {
                const userId = this.getAttribute('data-id');
                const userName = this.getAttribute('data-name');

                Swal.fire({
                    title: 'Approve User',
                    text: `Do you want to approve user: ${userName}?`,
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745', // green for approve
                    cancelButtonColor: '#3085d6', // blue for cancel
                    confirmButtonText: 'Yes, approve it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Perform AJAX request
                        $.ajax({
                            url: "<?php echo BASE_URL; ?>/api/users/approve_user.php",
                            type: "POST",
                            data: {
                                id: userId
                            },
                            dataType: "json",
                            success: function (response) {
                                if (response.success) {
                                    Swal.fire(
                                        'Approved!',
                                        response.message,
                                        'success'
                                    ).then(() => {
                                        fetchUsers();
                                    });
                                } else {
                                    Swal.fire(
                                        'Error!',
                                        response.message,
                                        'error'
                                    );
                                }
                            },
                            error: function (xhr, status, error) {
                                Swal.fire(
                                    'Error!',
                                    'Something went wrong: ' + error,
                                    'error'
                                );
                            }
                        });
                    }
                });
            });

            $(document).on('click', '.delete-user', function () {
                const userId = this.getAttribute('data-id');
                const userName = this.getAttribute('data-name');

                Swal.fire({
                    title: 'Are you sure?',
                    text: `Do you want to delete user: ${userName}?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33', // red for delete
                    cancelButtonColor: '#3085d6', // blue for cancel
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Perform AJAX request
                        $.ajax({
                            url: "<?php echo BASE_URL; ?>/api/users/delete_user.php",
                            type: "POST",
                            data: {
                                id: userId
                            },
                            dataType: "json",
                            success: function (response) {
                                if (response.success) {
                                    Swal.fire(
                                        'Deleted!',
                                        response.message,
                                        'success'
                                    ).then(() => {
                                        fetchUsers();
                                    });
                                } else {
                                    Swal.fire(
                                        'Error!',
                                        response.message,
                                        'error'
                                    );
                                }
                            },
                            error: function (xhr, status, error) {
                                Swal.fire(
                                    'Error!',
                                    'Something went wrong: ' + error,
                                    'error'
                                );
                            }
                        });
                    }
                });
            });

            async function fetchUsers() {
                try {
                    let url = "<?php echo BASE_URL; ?>/api/users/read-all-users.php";

                    // Add role parameter if filtering
                    if (currentRole) {
                        url += "?role=" + currentRole;
                    }

                    const res = await fetch(url);
                    let data = await res.json();

                    console.table(data);

                    if (!res.ok) throw new Error("Failed to fetch users");

                    // Filter by status
                    if (currentStatus !== "") {
                        data = data.filter(user => 
                            user.is_approved.toString() === currentStatus
                        );
                    }

                    // Filter by search term client-side
                    if (searchTerm) {
                        data = data.filter(user =>
                            user.full_name.toLowerCase().includes(searchTerm) ||
                            user.username.toLowerCase().includes(searchTerm)
                        );
                    }

                    $("#users-table").empty();

                    if (data.length > 0) {
                        data.forEach((user, index) => {
                            const roleBadge = user.role === "admin"
                                ? '<span class="badge badge-primary">Admin</span>'
                                : '<span class="badge badge-info">Teacher</span>';

                            // Status badge
                            const statusBadge = user.is_approved == 1
                                ? '<span class="badge badge-success">Approved</span>'
                                : '<span class="badge badge-warning">Pending</span>';

                            // Approve button (only show for pending users)
                            const approveBtn = user.is_approved == 0
                                ? `<button class="btn btn-sm btn-info approve-user"
                                        data-id="${user.user_id}"
                                        data-name="${user.full_name}">
                                        <i class="fas fa-check"></i> Approve
                                    </button>`
                                : '';

                            const row = `
                                <tr>
                                    <td class="align-middle text-center">${index + 1}</td>
                                    <td class="align-middle text-start">${user.full_name}</td>
                                    <td class="align-middle text-start">${user.username}</td>
                                    <td class="align-middle text-center">${roleBadge}</td>
                                    <td class="align-middle text-center">${statusBadge}</td>
                                    <td class="align-middle text-center">
                                        <a href="<?php echo BASE_URL; ?>/counselor/pages/Users_Management/update_user.php?id=${user.user_id}" 
                                            class="btn btn-success btn-sm" title='Update'>
                                           <i class="fas fa-edit mx-1"></i> Update
                                        </a>
                                        ${approveBtn}
                                        <button class="btn btn-sm btn-danger delete-user"
                                                data-id="${user.user_id}"
                                                data-name="${user.full_name}">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                    </td>
                                </tr>
                            `;
                            $("#users-table").append(row);
                        })
                    } else {
                        const row = `
                            <tr>
                                <td class="align-middle text-center" colspan="6">No Available Users</td>
                            </tr>
                        `;
                        $("#users-table").append(row);
                    }
                } catch (error) {
                    console.error(error);
                    throw error;
                }
            }

            fetchUsers();

            // Optional: Auto-refresh every 30 seconds
            setInterval(() => {
                fetchUsers();
            }, 30000);
        })
    </script>
</body>

</html>