<?php
require_once("../config/db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit();
}

$select_query = "SELECT id, personal_data FROM student_inventory";
$result = mysqli_query($conn, $select_query);

?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Inventory</title>
    <?php include_once("../partials/html.head.php"); ?>
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        <?php include_once("../partials/navbar.php"); ?>
        <?php include_once("../partials/sidebar.php"); ?>


        <div class="content-wrapper pt-3">
            <section class="content">
                <div class="container-fluid">
                    <div class="d-flex justify-content-between mb-3">
                        <input type="text" class="form-control" placeholder="Search" style="width: 500px;">
                        <a href="<?php echo BASE_URL; ?>student-inventory/insert.php" class="btn btn-primary">New</a>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Student Management</h3>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered table-hover table-striped">
                                        <thead>
                                            <tr>
                                                <th class="align-middle" style="width: 10px">#</th>
                                                <th>Student Name</th>
                                                <th>Age</th>
                                                <th class="align-middle" style="width: 200px">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (mysqli_num_rows($result) > 0) : ?>

                                                <?php while ($row = $result->fetch_assoc()) : ?>
                                                    <?php $decoded = json_decode($row["personal_data"]); ?>
                                                    <tr>
                                                        <td class="align-middle"><?php echo $row["id"]; ?></td>
                                                        <td class="align-middle"><?php echo $decoded->fullname; ?></td>
                                                        <td class="align-middle"><?php echo $decoded->age; ?></td>
                                                        <td class="align-middle">
                                                            <a href="#" class="btn btn-success btn-sm">Edit</a>
                                                            <a href="<?php echo BASE_URL ?>student-inventory/info.php?id=<?php echo $row["id"]; ?>" class="btn btn-secondary btn-sm">View</a>
                                                            <a href="#" class="btn btn-danger btn-sm">Delete</a>
                                                        </td>
                                                    </tr>
                                                <?php endwhile; ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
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
</body>

</html>