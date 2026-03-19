<?php
include_once("script.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit();
}


$query = "SELECT * FROM student_inventory";
$students = mysqli_query($conn, $query);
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
                    <div class="row">
                        <div class="col-6">
                            <div class="card">
                                <h5 class='card-header'>Student Data</h5>
                                <div class="card-body">
                                    <form action="<?php echo BASE_URL; ?>counseling/script.php" method="POST">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="student" class="form-label">Students</label>
                                                    <select class="form-control select2bs4" name="student_id" style="width: 100%;">
                                                        <?php while ($row = $students->fetch_assoc()) : ?>
                                                            <?php $decoded = json_decode($row["personal_data"]); ?>
                                                            <option value="<?php echo $row["id"];  ?>">
                                                                <?php echo $decoded->fullname; ?>
                                                            </option>
                                                        <?php endwhile; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label for="email" class="form-label">Email Address</label>
                                                <input type="email" class="form-control" id="email" name="email">
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="form-label">Nationality</label>
                                                <select class="form-control" id="nationality" name="nationality">
                                                    <option selected disabled>Select Nationality</option>
                                                    <option value="Filipino">Filipino</option>
                                                    <option value="Foreigner">Foreigner</option>
                                                </select>
                                            </div>

                                            <div class="col-auto ml-auto">
                                                <button type="submit" name="create-student-data" class=" btn btn-primary">Submit</button>
                                            </div>
                                        </div>
                                    </form>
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
        $(document).ready(function() {
            $('.select2').select2()

            $('.select2bs4').select2({
                theme: 'bootstrap4'
            })
        })
    </script>
</body>

</html>