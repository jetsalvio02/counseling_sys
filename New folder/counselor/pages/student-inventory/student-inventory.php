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
    <title><?php echo APP_NAME; ?> | Student Inventory</title>

    <?php include APPROOT . "/counselor/partials/html.head.php"; ?>
</head>

<body class="hold-transition sidebar-mini">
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
                                    <i class="fas fa-users mr-2"></i> Student Inventory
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
                                            <a href="<?php echo BASE_URL; ?>/counselor/pages/student-inventory/register-student.php" class="btn btn-primary btn-block">
                                                <i class="fas fa-user-plus mr-1"></i> Register
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body py-0">
                                    <table class="table table-bordered table-hover table-striped">
                                        <thead>
                                            <tr class="text-uppercase">
                                                <th class="align-middle text-center" style="width: 50px">#</th>
                                                <th class="align-middle text-left">Name</th>
                                                <th class="align-middle text-center" style="width: 200px">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="table-students"></tbody>
                                    </table>
                                </div>

                                <div class="card-body py-3 d-flex justify-content-end">
                                    <nav aria-label="Rounded pagination">
                                        <ul class="pagination pagination-sm mb-0">
                                            <li class="page-item disabled">
                                                <a class="page-link bg-light text-secondary border rounded-circle mr-1 d-flex align-items-center justify-content-center"
                                                    href="#" tabindex="-1" aria-disabled="true" style="width: 30px; height: 30px;">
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

    <script>
        $(document).ready(function() {
            async function fetchAllStudents() {
                try {
                    const res = await fetch("<?php echo BASE_URL; ?>/api/students/read-all-students.php");
                    const results = await res.json();
                    console.log(results);

                    if (!res.ok) throw new Error("Failed to fetch students");

                    $("#table-students").empty();

                    results.forEach((student, index) => {
                        const row = `
                            <tr>
                                <td class="align-middle text-center">${index + 1}</td>
                                <td class="align-middle text-left">${student.STUDENT_NAME}</td>
                                <td class="align-middle text-center">
                                    <a class="btn btn-success btn-sm mr-1" 
                                        href="<?php echo BASE_URL; ?>/counselor/pages/student-inventory/update-student.php?id=${student.id}">
                                        <i class="fas fa-edit mr-1"></i>Edit
                                    </a>
                                    <a href="#" class="btn btn-secondary btn-sm">
                                       <i class="fas fa-info-circle mr-1"></i>Info
                                    </a>
                                </td>
                            </tr>`;

                        $("#table-students").append(row);
                    });
                } catch (error) {
                    console.error(error);
                    throw error;
                }
            }

            fetchAllStudents();
        })
    </script>
</body>

</html>