<?php
require_once dirname(dirname(__DIR__)) . "/config/db.php";
require_once dirname(dirname(__DIR__)) . "/config/constants.php";
require_once dirname(dirname(__DIR__)) . "/config/helper.php";

if (!isset($_SESSION["user_id"])) {
    echo "<script>window.location.href = '" . BASE_URL . "/auth/login.php';</script>";
    exit;
}

$user = getCurrentUser(htmlspecialchars($_SESSION["user_id"]));

if (!$user || $user["role"] !== "admin") {
    echo "<script>window.location.href = '" . BASE_URL . "/auth/login.php';</script>";
    exit;
}

// $select_query = "SELECT id, referral_list FROM referral";
// $result = mysqli_query($conn, $select_query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Inventory</title>
    <?php include_once("../partials/html.head.php"); ?>
    <style>
        tr.hidden {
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
                        <!-- 🔍 Search input -->
                        <input type="text" class="form-control" id="searchInput" placeholder="Search" style="width: 500px;">
                        <a href="<?php echo BASE_URL; ?>referral/insert.php" class="btn btn-primary">New</a>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Referral Management</h3>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered table-hover table-striped" id="referralTable">
                                        <thead>
                                            <tr>
                                                <th class="align-middle" style="width: 10px">#</th>
                                                <th>Student Name</th>
                                                <th>Grade and Level</th>
                                                <th>Date of Referral</th>
                                                <th class="align-middle" style="width: 200px">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (mysqli_num_rows($result) > 0) : ?>
                                                <?php while ($row = $result->fetch_assoc()) : ?>
                                                    <?php $decoded = json_decode($row["referral_list"]); ?>
                                                    <tr>
                                                        <td class="align-middle"><?php echo $row["id"]; ?></td>
                                                        <td class="align-middle student-name"><?php echo $decoded->studentName; ?></td>
                                                        <td class="align-middle grade-level"><?php echo $decoded->gradeLevel; ?></td>
                                                        <td class="align-middle dor"><?php echo $decoded->dor; ?></td>
                                                        <td class="align-middle">
                                                            <a href="<?php echo BASE_URL ?>referral/edit.php?id=<?php echo $row["id"]; ?>" class="btn btn-success btn-sm">Edit</a>
                                                            <a href="<?php echo BASE_URL ?>referral/info.php?id=<?php echo $row["id"]; ?>" class="btn btn-secondary btn-sm">Print</a>
                                                            <a href="<?php echo BASE_URL ?>referral/delete.php?id=<?php echo $row["id"]; ?>" class="btn btn-danger btn-sm">Delete</a>
                                                        </td>
                                                    </tr>
                                                <?php endwhile; ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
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
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll("#referralTable tbody tr");

            rows.forEach(row => {
                const studentCell = row.querySelector(".student-name");
                const gradeCell = row.querySelector(".grade-level");
                const dorCell = row.querySelector(".dor");

                const student = studentCell ? studentCell.textContent.toLowerCase() : "";
                const grade = gradeCell ? gradeCell.textContent.toLowerCase() : "";
                const dor = dorCell ? dorCell.textContent.toLowerCase() : "";

                if (
                    student.includes(searchTerm) ||
                    grade.includes(searchTerm) ||
                    dor.includes(searchTerm)
                ) {
                    row.referralList.remove("hidden");
                } else {
                    row.referralList.add("hidden");
                }
            });
        });
    </script>

</body>

</html>