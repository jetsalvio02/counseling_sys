<?php
require_once("../config/db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit();
}

$select_query = "SELECT student_data.id, student_data.email, student_data.nationality, student_data.created_at, student_data.student_id, student_inventory.personal_data FROM student_data
LEFT JOIN student_inventory ON student_data.student_id = student_inventory.id";
$result = mysqli_query($conn, $select_query);

?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Counselee Data</title>
    <?php include_once("../partials/html.head.php"); ?>
    <style>
        .hidden {
            display: none;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        <?php include_once("../partials/navbar.php"); ?>
        <?php include_once("../partials/sidebar.php"); ?>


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
                                            <?php if (mysqli_num_rows($result) > 0) : ?>

                                                <?php while ($row = $result->fetch_assoc()) : ?>
                                                    <?php $decoded = json_decode($row["personal_data"]); ?>
                                                    <tr>
                                                        <td class="align-middle"><?php echo  $row["id"]; ?></td>
                                                        <td class="student-name align-middle"><?php echo $decoded->fullname  ?? null; ?></td>
                                                        <td class="align-middle">
                                                            <a href="<?php echo BASE_URL ?>counseling/edit.php?id=<?php echo $row["id"]; ?>" class="btn btn-success btn-sm">Edit</a>
                                                            <a href="<?php echo BASE_URL ?>counseling/info.php?id=<?php echo $row["id"]; ?>" class="btn btn-secondary btn-sm">Print</a>
                                                            <a href="<?php echo BASE_URL ?>counseling/delete.php?id=<?php echo $row["id"]; ?>" class="btn btn-danger btn-sm">Delete</a>
                                                        </td>
                                                    </tr>
                                                <?php endwhile; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="4" class="text-center">No records found</td>
                                                </tr>
                                            <?php endif; ?>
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

    <?php include_once("../partials/footer.html.php"); ?>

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