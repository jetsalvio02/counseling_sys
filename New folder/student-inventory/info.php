<?php
require_once("../config/db.php");

if (isset($_GET["id"])) {
    $id = $_GET["id"];

    $query = "SELECT * FROM student_inventory WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $stmt->bind_result($id, $personal_data, $family_background);
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Info</title>
    <?php include_once("../partials/html.head.php"); ?>
    <style>
        table thead th {
            border: none;
        }

        @media print {
            .btn-print {
                display: none;
            }

            .card-body {
                border: none;
            }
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
                    <form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="POST">
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body m-4">
                                        <div class="text-h6 mb-3 bg-primary w-100 py-2 pl-2 rounded-sm">I. Personal Data</div>
                                        <div class="row">
                                            <div class="col-12">
                                                <table class="table ">
                                                    <thead>
                                                        <tr>
                                                            <th>Student Name</th>
                                                            <th>Age</th>
                                                            <th>Sex</th>
                                                            <th>Father's Name</th>
                                                            <th>Father's Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                        <?php if ($stmt->fetch()) : ?>
                                                            <?php
                                                            $decoded = json_decode($personal_data, true);
                                                            $decodedFB = json_decode($family_background, true);
                                                            ?>
                                                            <tr>
                                                                <td><?php echo $decoded["fullname"]; ?></td>
                                                                <td><?php echo $decoded["age"]; ?></td>
                                                                <td><?php echo ucfirst($decoded["sex"]); ?></td>
                                                                <td><?php echo $decodedFB["fatherName"]; ?></td>
                                                                <td><?php echo $decodedFB["fatherStatus"]; ?></td>
                                                            </tr>
                                                        <?php endif; ?>
                                                    </tbody>
                                                </table>
                                            </div>

                                            <!-- <div class="col-12">
                                                <table class="table">
                                                    <thead>
                                                        <tr>
                                                            <th></th>
                                                            <th>Age</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td><?php echo $decoded->fullname; ?></td>
                                                            <td><?php echo $decoded->age; ?></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div> -->


                                            <div class="col-12">
                                                <button onclick="window.print()" class="btn btn-outline-secondary btn-print">Print</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </div>

    <?php include_once("../partials/footer.html.php"); ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            window.stepper = new Stepper(document.querySelector('.bs-stepper'))
        })
    </script>

</body>

</html>