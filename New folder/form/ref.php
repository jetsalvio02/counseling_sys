<!DOCTYPE html>
<html>
<head>
    <title>Guidance Counseling Referral Acknowledgement Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }
        .container {
            width: 60%;
            margin: auto;
            border: 2px solid #000;
            padding: 20px;
            border-radius: 10px;
            background-color: #fff;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .label-text {
            font-weight: bold;
        }
        .blank-line {
            display: inline-block;
            width: 60%;
            border-bottom: 1px solid #000;
            height: 18px;
            vertical-align: bottom;
        }
        .btn-container {
            text-align: right;
            margin-top: 20px;
        }
        .btn-submit, .btn-print {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            margin-left: 10px;
        }
        .btn-submit:hover, .btn-print:hover {
            background-color: #45a049;
        }
        @media print {
            body {
                margin: 0;
                padding: 0;
                background: none;
            }
            .btn-container {
                display: none;
            }
            .container {
                border: none;
                width: 100%;
                margin: 0;
                padding: 0;
            }
        }
    </style>
</head>
<body>

<div class="container" id="printArea">
    <h2>GUIDANCE COUNSELING REFERRAL ACKNOWLEDGEMENT FORM</h2>

    <form method="POST" action="">
        <div class="form-group">
            <label class="label-text">To:</label>
            <span class="blank-line">
                <input type="text" name="referring_person" style="border: none; outline: none; width: 100%;" required>
            </span>
            <label class="label-text">Designation/Department:</label>
            <span class="blank-line">
                <input type="text" name="department" style="border: none; outline: none; width: 100%;" required>
            </span>
        </div>

        <div class="form-group">
            <label class="label-text">This is to confirm that:</label>
            <span class="blank-line">
                <input type="text" name="student_name" style="border: none; outline: none; width: 100%;" required>
            </span>
            <label class="label-text">whom you referred to us on:</label>
            <span class="blank-line">
                <input type="date" name="referral_date" style="border: none; outline: none; width: 100%;" required>
            </span>
        </div>

        <div class="form-group">
            <label class="label-text">is being attended by:</label>
            <span class="blank-line">
                <input type="text" name="attending_counselor" style="border: none; outline: none; width: 100%;" required>
            </span>
        </div>

        <div class="btn-container">
            <input type="submit" class="btn-submit" name="submit" value="Submit Form">
            <button type="button" class="btn-print" onclick="printForm()">Print Form</button>
        </div>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $referring_person = htmlspecialchars($_POST['referring_person']);
        $department = htmlspecialchars($_POST['department']);
        $student_name = htmlspecialchars($_POST['student_name']);
        $referral_date = htmlspecialchars($_POST['referral_date']);
        $attending_counselor = htmlspecialchars($_POST['attending_counselor']);

        echo "<hr>";
        echo "<h3>Submitted Data:</h3>";
        echo "<p><strong>To:</strong> <span class='blank-line'>$referring_person</span></p>";
        echo "<p><strong>Designation/Department:</strong> <span class='blank-line'>$department</span></p>";
        echo "<p><strong>Confirmed that:</strong> <span class='blank-line'>$student_name</span></p>";
        echo "<p><strong>Referral Date:</strong> <span class='blank-line'>$referral_date</span></p>";
        echo "<p><strong>Attended by:</strong> <span class='blank-line'>$attending_counselor</span></p>";
    }
    ?>
</div>

<script>
    function printForm() {
        window.print();
    }
</script>

</body>
</html>
