<?php
require_once("../config/db.php");

// Check if session is valid
if (!isset($_SESSION["user_id"])) {
    header("Location: " . BASE_URL . "auth/login.php");
    exit();
}

// Fetch session id from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Invalid session ID.";
    exit();
}

$id = intval($_GET['id']);

// Fetch the current session summary data
$query = "SELECT session_summary FROM session_summaries WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Session not found.";
    exit();
}

$row = $result->fetch_assoc();
$sessionData = json_decode($row['session_summary'], true);

// Update the session if the form is submitted
if (isset($_POST["btn-update"])) {
    // Get the updated form values
    $studentName = $_POST["studentName"];
    $yearSection = $_POST["yearSection"];
    $sessionNumber = $_POST["sessionNumber"];
    $date = $_POST["date"];
    $problemStatement = $_POST["problemStatement"];
    $goal = $_POST["goal"];
    $technique = $_POST["technique"];
    $outcomes = $_POST["outcomes"];
    $plans = $_POST["plans"];
    $recommendations = $_POST["recommendations"];

    $session_summary = [
        "studentName" => $studentName,
        "yearSection" => $yearSection,
        "sessionNumber" => $sessionNumber,
        "date" => $date,
        "problemStatement" => $problemStatement,
        "goal" => $goal,
        "technique" => $technique,
        "outcomes" => $outcomes,
        "plans" => $plans,
        "recommendations" => $recommendations,
    ];

    $sessionSummaryJson = json_encode($session_summary);

    // Update query
    $updateQuery = "UPDATE session_summaries SET session_summary = ? WHERE id = ?";
    $updateStmt = $conn->prepare($updateQuery);
    $updateStmt->bind_param("si", $sessionSummaryJson, $id);

    if ($updateStmt->execute()) {
        header("Location: " . BASE_URL . "session_summaries/");
        exit();
    } else {
        echo "Failed to update: " . $updateStmt->error;
    }

    $updateStmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Session</title>
    <?php include_once("../partials/html.head.php"); ?>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

    <?php include_once("../partials/navbar.php"); ?>
    <?php include_once("../partials/sidebar.php"); ?>

    <div class="content-wrapper pt-3">
        <section class="content">
            <div class="container-fluid">
                <div class="card">
                    <h5 class="card-header">Edit Session</h5>
                    <div class="card-body border m-4 rounded">
                        <form method="post">
                            <?php
                            // Function to create form fields
                            function field($label, $name, $type = "text", $value = '') {
                                echo <<<HTML
                                <div class="mb-3">
                                    <label for="$name" class="form-label">$label</label>
                                    <input type="$type" class="form-control" id="$name" name="$name" value="$value">
                                </div>
                                HTML;
                            }

                            // Function to create textarea fields
                            function textarea($label, $name, $value = '') {
                                echo <<<HTML
                                <div class="mb-3">
                                    <label for="$name" class="form-label">$label</label>
                                    <textarea class="form-control" id="$name" name="$name" rows="3">$value</textarea>
                                </div>
                                HTML;
                            }

                            // Populate the form with existing session data
                            field("Student Name", "studentName", "text", htmlspecialchars($sessionData['studentName'] ?? ''));
                            field("Year and Section", "yearSection", "text", htmlspecialchars($sessionData['yearSection'] ?? ''));
                            field("Session Number", "sessionNumber", "text", htmlspecialchars($sessionData['sessionNumber'] ?? ''));
                            field("Date", "date", "date", htmlspecialchars($sessionData['date'] ?? ''));

                            textarea("Statement of the Problem", "problemStatement", htmlspecialchars($sessionData['problemStatement'] ?? ''));
                            textarea("Goal of the Session", "goal", htmlspecialchars($sessionData['goal'] ?? ''));
                            textarea("Technique Used", "technique", htmlspecialchars($sessionData['technique'] ?? ''));
                            textarea("Outcomes", "outcomes", htmlspecialchars($sessionData['outcomes'] ?? ''));
                            textarea("Plans to be Implemented", "plans", htmlspecialchars($sessionData['plans'] ?? ''));
                            textarea("Recommendations", "recommendations", htmlspecialchars($sessionData['recommendations'] ?? ''));
                            ?>

                            <button type="submit" name="btn-update" class="btn btn-success">Update</button>
                            <a href="<?php echo BASE_URL . 'session_summaries/'; ?>" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <?php include_once("../partials/footer.html.php"); ?>
    </div>
</body>
</html>
