<?php
require_once("../config/db.php");

$decoded = [];

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $query = "SELECT * FROM session_summaries WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($id, $session_summary);

    if ($stmt->fetch()) {
        $decoded = json_decode($session_summary, true);
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Session Summary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .header-flex {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
        }

        .logo-img {
            width: 65px;
            height: 65px;
            margin-right: 23px;
        }

        .header-text {
            text-align: left;
        }

        .header-text h3,
        .header-text p {
            margin: 0;
            padding: 0;
        }

        .title {
            text-align: center;
            font-weight: bold;
            margin: 25px 0 20px;
            font-size: 13px;
        }

        .container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
        }

        .info-table,
        .text-box {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .info-table td {
            padding: 0px;
        }

        .label {
            font-weight: bold;
        }

        .text-box td {
            border: 1px solid #000;
            padding: 5px;
            vertical-align: top;
            height: 65px;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <form>
                <div class="header-flex">
                    <div class="logo">
                        <img src="../assets/dist/img/INC logo.jpg" alt="School Logo" class="logo-img">
                    </div>
                    <div class="header-text">
                        <h4>Immaculate Conception Academy of Dancalan, Inc.</h4>
                        <center>
                            <p>Dancalan, Ilog, Negros Occidental</p>
                        </center>
                        <center>
                            <p>Guidance Office</p>
                        </center>
                    </div>
                </div>
        </div>

        <div class="title">SESSION SUMMARIES</div>

        <table class="info-table">
            <tr>
                <td class="label">Student Name:</td>
                <td><?= htmlspecialchars($decoded["studentName"] ?? "") ?></td>
                <td class="label">Year and Section:</td>
                <td><?= htmlspecialchars($decoded["yearSection"] ?? "") ?></td>
            </tr>
            <tr>
                <td class="label">Session Number:</td>
                <td><?= htmlspecialchars($decoded["sessionNumber"] ?? "") ?></td>
                <td class="label">Date:</td>
                <td><?= htmlspecialchars($decoded["date"] ?? "") ?></td>
            </tr>
        </table>

        <table class="text-box">
            <tr><strong>Statement of the Problem:</strong><br>
                <td><?= nl2br(htmlspecialchars($decoded["problemStatement"] ?? "")) ?></td>
            </tr>
        </table>

        <table class="text-box">
            <tr><strong>Goal of the Session:</strong><br>
                <td><?= nl2br(htmlspecialchars($decoded["goal"] ?? "")) ?></td>
            </tr>
        </table>

        <table class="text-box">
            <tr><strong>Technique Used:</strong><br>
                <td><?= nl2br(htmlspecialchars($decoded["technique"] ?? "")) ?></td>
            </tr>
        </table>

        <table class="text-box">
            <tr><strong>Outcomes:</strong><br>
                <td><?= nl2br(htmlspecialchars($decoded["outcomes"] ?? "")) ?></td>
            </tr>
        </table>

        <table class="text-box">
            <tr><strong>Plans to be Implemented:</strong>
                <td><br><?= nl2br(htmlspecialchars($decoded["plans"] ?? "")) ?></td>
            </tr>
        </table>

        <table class="text-box">
            <tr><strong>Recommendations:</strong><br>
                <td><?= nl2br(htmlspecialchars($decoded["recommendations"] ?? "")) ?></td>
            </tr>
        </table>

        <div class="no-print text-center mt-4">
            <button class="btn btn-success" onclick="window.print()">Print</button>
        </div>
        </form>
    </div>

    <?php include_once("../partials/footer.html.php"); ?>
</body>

</html>