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
    <title>Counselee Data</title>
    <?php include APPROOT . "/counselor/partials/html.head.php"; ?>
    <style>
        .hidden {
            display: none;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        <?php include APPROOT . "/counselor/partials/navbar.php"; ?>
        <?php include APPROOT . "/counselor/partials/sidebar.php"; ?>


        <div class="content-wrapper pt-3">
            <section class="content">
                <div class="container-fluid">
                    <div class="d-flex justify-content-between mb-3">
                        <input type="text" id="searchInput" class="form-control" placeholder="Search" style="width: 500px;">
                        <a href="<?php echo BASE_URL; ?>counseling/insert.php" class="btn btn-primary">New</a>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Counselee Data Management</h3>
                                    <div id="searchResults" class="mt-2 d-none">
                                        <span class="badge badge-info">Showing results for: <span id="searchTerm"></span></span>
                                        <span class="badge badge-secondary"><span id="resultCount">0</span> result(s) found</span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <table id="studentTable" class="table table-bordered table-hover table-striped">
                                        <thead>
                                            <tr>
                                                <th class="align-middle" style="width: 10px">#</th>
                                                <th>Student Name</th>
                                                <th class="align-middle" style="width: 200px">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                    <div id="noResults" class="alert alert-info mt-3 d-none">
                                        No students match your search.
                                    </div>
                                </div>
                                <!-- /.card-body -->
                                <div class="card-footer clearfix">
                                    <ul class="pagination pagination-sm m-0 float-right">
                                        <li class="page-item"><a class="page-link" href="#">&laquo;</a></li>
                                        <li class="page-item"><a class="page-link" href="#">1</a></li>
                                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                                        <li class="page-item"><a class="page-link" href="#">&raquo;</a></li>
                                    </ul>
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
        document.getElementById("searchInput").addEventListener("keyup", function() {
            const searchTerm = this.value.toLowerCase().trim();
            const rows = document.querySelectorAll("#studentTable tbody tr");
            let matchCount = 0;

            rows.forEach(row => {
                const studentName = row.querySelector(".student-name")?.textContent.toLowerCase();
                const gradeLevel = row.querySelector(".grade-level")?.textContent.toLowerCase();

                if (studentName.includes(searchTerm) || gradeLevel.includes(searchTerm)) {
                    row.classList.remove("hidden");
                    matchCount++;
                } else {
                    row.classList.add("hidden");
                }
            });
        });
    </script>

</body>


</html>