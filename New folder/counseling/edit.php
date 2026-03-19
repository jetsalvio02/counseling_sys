<?php
require_once("../config/db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit();
}

// Validate ID from GET
if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $query = "SELECT student_data.id, student_data.email, student_data.nationality, student_data.created_at, 
    student_data.student_id, student_inventory.personal_data, student_inventory.family_background FROM student_data
    LEFT JOIN student_inventory ON student_data.student_id = student_inventory.id
    WHERE student_data.id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $personalInfo = json_decode($row["personal_data"]);
    $familyBackground = json_decode($row["family_background"]);
}

$query = "SELECT * FROM student_inventory";
$students = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Student Info</title>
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
                                <h5 class='card-header'>Edit Student Information</h5>
                                <div class="card-body">
                                    <form action="<?php echo BASE_URL; ?>counseling/script.php" method="POST">
                                        <input type="hidden" name="couselee_id" value="<?php echo $row["id"]; ?>">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="student" class="form-label">Students</label>
                                                    <select class="form-control select2bs4" name="student_id" style="width: 100%;">
                                                        <?php while ($student = $students->fetch_assoc()) : ?>
                                                            <?php
                                                            $decoded = json_decode($student["personal_data"]);
                                                            $selected = ($student["id"] == $row["student_id"]) ? "selected" : "";
                                                            ?>
                                                            <option value="<?php echo $student["id"]; ?>" <?php echo $selected; ?>>
                                                                <?php echo htmlspecialchars($decoded->fullname ?? 'Unknown'); ?>
                                                            </option>
                                                        <?php endwhile; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label for="email" class="form-label">Email Address</label>
                                                <input type="email" class="form-control" id="email" name="email" value="<?php echo $row["email"] ?>">
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="form-label">Nationality</label>
                                                <select class="form-control" id="nationality" name="nationality">
                                                    <option selected disabled>Select Nationality</option>
                                                    <option value="Filipino" <?php echo $row["nationality"] ==  "Filipino" ? "selected" : ""; ?>>Filipino</option>
                                                    <option value="Foreigner" <?php echo $row["nationality"] ==  "Foreigner" ? "selected" : ""; ?>>Foreigner</option>
                                                </select>
                                            </div>

                                            <div class="col-auto ml-auto">
                                                <button type="submit" name="update-student-data" class=" btn btn-primary">Submit</button>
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

        <?php include_once("../partials/footer.html.php"); ?>
    </div>
</body>

</html>