<?php
require_once dirname(dirname(__DIR__)) . "/../config/db.php";
require_once dirname(dirname(__DIR__)) . "/../config/constants.php";
require_once dirname(dirname(__DIR__)) . "/../config/helper.php";

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo APP_NAME; ?> | New Session</title>
    <?php include APPROOT . "/counselor/partials/html.head.php"; ?>
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css"
        rel="stylesheet" />
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <?php include APPROOT . "/counselor/partials/navbar.php"; ?>
    <?php include APPROOT . "/counselor/partials/sidebar.php"; ?>

    <div class="wrapper">
        <div class="content-wrapper">
            <div class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card mt-4" style="box-shadow: rgba(33, 35, 38, 0.1) 0px 10px 10px -10px;">
                                <h5 class="card-header text-white bg-dark py-3 d-flex align-items-center"
                                    style="letter-spacing: 0.5px;">
                                    <i class="fas fa-folder mr-2" style="font-size: 25px;"></i> Session Summaries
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
                                            <a href="<?php echo BASE_URL; ?>/counselor/pages/referrals/session-summaries-form.php"
                                                class="btn btn-primary btn-block">
                                                <i class="far fa-calendar-plus mr-1"></i> New Session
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
                                                <th class="align-middle text-left">Date of Session</th>
                                                <th class="align-middle text-center" style="width: 200px">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="session-summaries-table"></tbody>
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

    <?php include APPROOT . "/counselor/partials/html.footer.php"; ?>

    <script>
        // Updated JavaScript for session-summaries-table.php
        // Updated JavaScript for session-summaries-table.php

        $(document).ready(function() {
            async function fetchAllSessionSummaries() {
                try {
                    const res = await fetch("<?php echo BASE_URL; ?>/api/sessions_summaries/all-session-summaries.php");

                    if (!res.ok) {
                        throw new Error("Failed to fetch all session summaries");
                    }

                    const summaries = await res.json();
                    console.table(summaries);

                    $("#session-summaries-table").empty();

                    if (summaries.length === 0) {
                        $("#session-summaries-table").append(`
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            <i class="fas fa-inbox fa-3x mb-3"></i>
                            <p>No session summaries found</p>
                        </td>
                    </tr>
                `);
                        return;
                    }

                    summaries.forEach((summary, index) => {
                        const row = `
                    <tr>
                        <td class="text-center">${index + 1}</td>
                        <td>${summary.first_name} ${summary.middle_name}. ${summary.last_name}</td>
                        <td>${summary.GRADE_LEVEL || 'N/A'}</td>
                        <td>${new Date(summary.session_date).toLocaleDateString("en-US", {
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric'
                        })}</td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <button type="button" 
                                        class="btn btn-success btn-sm print-btn" 
                                        data-id="${summary.id}"
                                        title="Print Session">
                                    <i class="fas fa-print"></i>
                                </button>
                                <button type="button" 
                                        class="btn btn-warning btn-sm edit-btn" 
                                        data-id="${summary.id}"
                                        title="Edit Session">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" 
                                        class="btn btn-danger btn-sm delete-btn" 
                                        data-id="${summary.id}"
                                        title="Delete Session">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;

                        $("#session-summaries-table").append(row);
                    });
                } catch (error) {
                    console.error(error);
                    toastr.error('Failed to load session summaries');
                    $("#session-summaries-table").append(`
                <tr>
                    <td colspan="5" class="text-center text-danger py-4">
                        <i class="fas fa-exclamation-triangle fa-3x mb-3"></i>
                        <p>Error loading session summaries</p>
                    </td>
                </tr>
            `);
                }
            }

            // Print button handler
            $(document).on('click', '.print-btn', function() {
                const sessionId = $(this).data('id');
                window.open(
                    `<?php echo BASE_URL; ?>/counselor/pages/referrals/session-summaries-print.php?id=${sessionId}&autoprint=true`,
                    '_blank'
                );
            });

            // Edit button handler - FIXED PATH
            $(document).on('click', '.edit-btn', function() {
                const sessionId = $(this).data('id');
                console.log('Editing session ID:', sessionId);
                // Use the correct path based on your file structure
                window.location.href = `<?php echo BASE_URL; ?>/counselor/pages/referrals/edit-session-summaries.php?id=${sessionId}`;
            });

            // Delete button handler
            $(document).on('click', '.delete-btn', function() {
                const sessionId = $(this).data('id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        deleteSession(sessionId);
                    }
                });
            });

            // Delete function
            async function deleteSession(id) {
                try {
                    const url = `<?php echo BASE_URL; ?>/api/sessions_summaries/delete-session-summaries.php?id=${id}`;
                    console.log('Deleting session from:', url);

                    const res = await fetch(url, {
                        method: 'DELETE'
                    });

                    console.log('Delete response status:', res.status);

                    // Check if response is JSON
                    const contentType = res.headers.get("content-type");
                    if (!contentType || !contentType.includes("application/json")) {
                        const text = await res.text();
                        console.error('Non-JSON response:', text);
                        throw new Error('Server returned an invalid response. Check console for details.');
                    }

                    const result = await res.json();

                    if (!res.ok) {
                        toastr.error(result.message || 'Failed to delete session', "Error");
                        return;
                    }

                    Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: 'Session has been deleted successfully.',
                        timer: 2000,
                        showConfirmButton: false
                    });

                    // Reload the table
                    fetchAllSessionSummaries();

                } catch (error) {
                    console.error('Delete error:', error);
                    toastr.error(error.message || 'An error occurred while deleting the session.');
                }
            }

            // Initial load
            fetchAllSessionSummaries();
        });
    </script>
</body>

</html>