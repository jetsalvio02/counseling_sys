<?php
require_once dirname(dirname(__DIR__)) . "/../config/db.php";
require_once dirname(dirname(__DIR__)) . "/../config/constants.php";
require_once dirname(dirname(__DIR__)) . "/../config/helper.php";

// $referral_id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo APP_NAME; ?> | New Session</title>
    <?php include APPROOT . "/counselor/partials/html.head.php"; ?>
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css"
        rel="stylesheet" />
    <style>
        @page {
            size: A4 portrait;
            /* margin: 0.75in 0.75in 0.75in 0.75in; */
        }

        * {
            /* margin: 0; */
            padding: 0;
            box-sizing: border-box;
        }

        body {
            /* font-family: 'Times New Roman', Times, serif; */
            /* font-size: 14pt; */
            line-height: 1.4;
            color: #333;
            background: white;
            /* padding: 0.5in 0.75in;
            max-width: 8.27in; */
            /* margin: 0 auto; */
        }

        .page {
            font-family: 'Times New Roman', Times, serif;
            width: 210mm;
            min-height: 297mm;
            background-color: white;
            margin: 0 auto;
            padding: 60px 70px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            /* font-size: 14pt; */
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            margin: auto;
        }

        .logo {
            width: 60px;
            height: 60px;
            margin: 0 auto 10px;
            border: 2px solid #333;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8pt;
        }

        .school-name {
            font-size: 14pt;
            font-weight: normal;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .school-address {
            font-size: 10pt;
            color: #666;
            margin-bottom: 1px;
        }

        .office-name {
            font-size: 10pt;
            color: #666;
            margin-bottom: 15px;
        }

        .form-number {
            text-align: right;
            font-size: 10pt;
            font-style: italic;
            margin-bottom: 5px;
        }

        .form-title {
            text-align: center;
            font-size: 13pt;
            font-weight: bold;
            letter-spacing: 1px;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 11pt;
            font-weight: bold;
            margin-top: 15px;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .form-row {
            display: flex;
            gap: 15px;
            margin-bottom: 10px;
            align-items: baseline;
        }

        .form-field {
            flex: 1;
            display: flex;
            align-items: baseline;
        }

        .form-field label {
            white-space: nowrap;
            margin-right: 5px;
        }

        .form-field .line {
            flex: 1;
            border-bottom: 1px solid #333;
            min-width: 100px;
            height: 14px;
        }

        .date-format {
            font-size: 10pt;
            color: #666;
            margin-left: 5px;
        }

        .checkbox-group {
            display: flex;
            gap: 25px;
            align-items: center;
            margin-bottom: 8px;
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .checkbox {
            width: 12px;
            height: 12px;
            border: 1px solid #333;
            border-radius: 50%;
            display: inline-block;
        }

        .two-column {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 15px;
        }

        .column-header {
            font-size: 11pt;
            text-align: center;
            margin-bottom: 8px;
        }

        .income-options {
            margin-left: 40px;
            margin-top: 5px;
            margin-bottom: 10px;
        }

        .relationship-options {
            margin-left: 40px;
            margin-top: 5px;
        }

        .option-row {
            display: flex;
            align-items: center;
            margin-bottom: 4px;
        }

        .responsibilities {
            margin-top: 15px;
            margin-bottom: 15px;
        }

        .responsibilities ul {
            margin-left: 20px;
            margin-top: 5px;
        }

        .responsibilities li {
            margin-bottom: 5px;
            line-height: 1.3;
        }

        .agreement {
            margin-top: 20px;
            margin-bottom: 25px;
            text-align: justify;
            font-size: 10pt;
            line-height: 1.4;
        }

        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            padding-top: 10px;
        }

        .signature-field {
            flex: 1;
            text-align: center;
        }

        .signature-line {
            border-bottom: 1px solid #333;
            margin-bottom: 3px;
            min-height: 25px;
        }

        .signature-label {
            font-size: 10pt;
            font-weight: bold;
        }

        .brand-link img {
            /* width: 70px;
            height: 70px; */
            object-fit: cover;
            border-radius: 50%;
        }

        .school-name {
            font-size: 18px;
            margin: 0;
        }

        .school-address,
        .office-name {
            margin: 0;
            font-size: 14px;
        }


        @media print {
            body {
                font-family: 'Times New Roman', Times, serif;
                padding: 0;
                margin: 0;
            }

            .print-btn,
            .main-sidebar,
            .main-header,
            .navbar,
            .sidebar,
            .footer {
                display: none !important;
            }
        }

        .print-btn {
            margin: 20px 0;
            text-align: center;
        }

        .print-btn button {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 8px 15px;
            font-size: 14px;
            border-radius: 5px;
            cursor: pointer;
        }

        .print-btn button:hover {
            background-color: #218838;
            /* darker green on hover */
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <?php include APPROOT . "/counselor/partials/navbar.php"; ?>
    <?php include APPROOT . "/counselor/partials/sidebar.php"; ?>

    <div class="wrapper">
        <div class="content-wrapper pt-3">
            <div class="content">
                <div class="container-fluid" id="printArea">
                    <div class="d-flex flex-column justify-content-center">
                        <!-- ✅ Print Button -->
                        <div class="d-flex flex-column justify-content-start">
                            <div class="print-btn">
                                <button onclick="printDiv('printArea')">🖨️ Print Form</button>
                            </div>
                        </div>
                        <div class="page">
                            <div class="d-flex">
                                <div class="d-flex justify-content-start me-3" style="width: 70px">
                                    <img src="<?php echo BASE_URL; ?>/assets/dist/img/logo.svg" alt=""
                                        class="brand-image img-circle elevation-3"
                                        style="width: 70px; height: 70px; object-fit: cover;">
                                </div>
                                <div class="header">
                                    <div>
                                        <p class=" school-name"><strong>Immaculate Conception Academy of Dancalan,
                                                Inc.</strong>
                                        </p>
                                        <p class="school-address">Dancalan, Ilog, Negros Occidental</p>
                                        <p class="office-name">Guidance Office</p>
                                    </div>
                                </div>
                            </div>

                            <div class="form-title mt-4">SESSION SUMMARIES</div>

                            <div class="d-flex justify-content-around">
                                <div class="field-group w-50">
                                    <span class="field-label">Student Name: </span>
                                    <span class="field-value"></span>
                                </div>
                                <div class="field-group w-50">
                                    <span class="field-label">Year and Section: </span>
                                    <span class="field-value"></span>
                                </div>
                            </div>

                            <div class="d-flex justify-content-around mt-3">
                                <div class="field-group w-50">
                                    <span class="field-label">Session Number: </span>
                                    <span class="field-value"></span>
                                </div>
                                <div class="field-group w-50">
                                    <span class="field-label">Date: </span>
                                    <span class="field-value"></span>
                                </div>
                            </div>

                            <hr class="my-4">

                            <div class="mb-3">
                                <label for="session-sop" class="form-label">
                                    Statement of the Problem <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control" id="session-sop" rows="4"></textarea>
                                <small class="form-text text-muted">
                                    Clear description of the issue or concern being addressed
                                </small>
                            </div>

                            <div class="mb-3">
                                <label for="session-goal" class="form-label">
                                    Goal of the Session <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control" id="session-goal" rows="3"></textarea>
                                <small class="form-text text-muted">
                                    What you aim to achieve in this session
                                </small>
                            </div>

                            <div class="mb-3">
                                <label for="technique-used" class="form-label">
                                    Technique Used <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control" id="technique-used" rows="3"></textarea>
                                <small class="form-text text-muted">
                                    Counseling techniques or approaches applied
                                </small>
                            </div>

                            <div class="mb-3">
                                <label for="session-outcomes" class="form-label">
                                    Outcomes <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control" id="session-outcomes" rows="3"></textarea>
                                <small class="form-text text-muted">
                                    Results and observations from the session
                                </small>
                            </div>

                            <div class="mb-3">
                                <label for="plans" class="form-label">
                                    Plans to be Implemented <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control" id="plans" rows="3"></textarea>
                                <small class="form-text text-muted">
                                    Action steps and strategies moving forward
                                </small>
                            </div>

                            <div class="mb-3">
                                <label for="recommendations" class="form-label">
                                    Recommendations
                                </label>
                                <textarea class="form-control" id="recommendations" rows="3"></textarea>
                                <small class="form-text text-muted">
                                    Additional suggestions or referrals (optional)
                                </small>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php include APPROOT . "/counselor/partials/html.footer.php"; ?>

        <script>
            $(document).ready(function() {
                const referralId = new URLSearchParams(window.location.search).get('id');
                const sessionNumber = new URLSearchParams(window.location.search).get('session_number');

                console.log(referralId)

                if (referralId) {
                    $.ajax({
                        url: `<?php echo BASE_URL; ?>/api/sessions_summaries/single-session-summaries.php?id=${referralId}`,
                        type: "GET",
                        contentType: "application/json",
                        data: JSON.stringify({
                            referral_id: referralId,
                            session_number: sessionNumber
                        }),
                        success: function(response) {
                            if (response.data) {
                                const data = response.data;

                                // ✅ Prefill all session fields
                                $("#session-sop").val(data.session_sop);
                                $("#session-goal").val(data.session_goal);
                                $("#technique-used").val(data.technique_used);
                                $("#session-outcomes").val(data.session_outcomes);
                                $("#plans").val(data.plans);
                                $("#recommendations").val(data.recommendations);

                                // ✅ Prefill top header fields (optional)
                                $(".field-value.student-name").text(data.student_name);
                                $(".field-value.year-section").text(data.year_section);
                                $(".field-value.session-number").text(data.session_number);
                                $(".field-value.session-date").text(data.session_date);
                            } else {
                                alert("No session data found.");
                            }
                        },
                        error: function(err) {
                            console.error(err);
                        }
                    });
                }
            });

            function printDiv(divId) {
                var content = document.getElementById(divId).innerHTML;
                // Get screen dimensions
                var screenWidth = window.screen.width;
                var screenHeight = window.screen.height;

                var styles = '';

                // Get all styles and linked CSS from current page
                document.querySelectorAll('style, link[rel="stylesheet"]').forEach(node => {
                    styles += node.outerHTML;
                });


                // Open a new fullscreen-like window
                var printWindow = window.open(
                    '',
                    '',
                    `top=0,left=0,width=${screenWidth},height=${screenHeight},fullscreen=yes`
                );
                printWindow.document.write(`
                <html>
                    <head>
                        ${styles}
                    </head>
                    <body onload="window.print(); window.close();">
                        ${content}
                    </body>
                </html>
            `);
                printWindow.document.close();
            }
        </script>
</body>

</html>