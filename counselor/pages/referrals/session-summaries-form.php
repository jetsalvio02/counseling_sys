<?php
require_once dirname(dirname(__DIR__)) . "/../config/db.php";
require_once dirname(dirname(__DIR__)) . "/../config/constants.php";
require_once dirname(dirname(__DIR__)) . "/../config/helper.php";

if (!isset($_SESSION["user_id"])) {
    echo "<script>window.location.href = '" . BASE_URL . "/auth/login.php';</script>";
    exit;
}

$user = getCurrentUser(htmlspecialchars($_SESSION["user_id"]));

if (!$user || !in_array($user["role"], ["admin", "counselor"])) {
    echo "<script>window.location.href = '" . BASE_URL . "/auth/login.php';</script>";
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo APP_NAME; ?> | Add Session</title>
    <?php include APPROOT . "/counselor/partials/html.head.php"; ?>
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css"
        rel="stylesheet" />

    <style>
        .select2-container--bootstrap4 .select2-selection {
            height: calc(2.25rem + 2px) !important;
        }

        .select2-container--bootstrap4 .select2-selection__rendered {
            line-height: calc(2.25rem) !important;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <?php include APPROOT . "/counselor/partials/navbar.php"; ?>
        <?php include APPROOT . "/counselor/partials/sidebar.php"; ?>

        <!-- Main Content -->
        <div class="content-wrapper pt-3">
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <h5 class="card-header bg-primary text-white">
                                    <i class="fas fa-plus mr-2"></i>
                                    Add New Session
                                </h5>

                                <div class="card-body border m-4 rounded">
                                    <form method="post" id="session-form">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label for="referral-id" class="form-label">
                                                    Student Name <span class="text-danger">*</span>
                                                </label>
                                                <select class="form-control select2" id="referral-id" style="width: 100%;">
                                                    <option value="">Select a student...</option>
                                                </select>
                                                <small class="form-text text-muted">
                                                    Search and select student from referrals
                                                </small>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="year-section" class="form-label">
                                                    Year and Section <span class="text-danger">*</span>
                                                </label>
                                                <input type="text" class="form-control" id="year-section" readonly>
                                                <small class="form-text text-muted">
                                                    Auto-filled from referral data
                                                </small>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label for="session-no" class="form-label">
                                                    Session Number <span class="text-danger">*</span>
                                                </label>
                                                <input type="number" class="form-control" id="session-no" min="1" value="1">
                                                <small class="form-text text-muted">
                                                    Sequential session number for this student
                                                </small>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="session-date" class="form-label">
                                                    Date <span class="text-danger">*</span>
                                                </label>
                                                <input type="date" class="form-control" id="session-date">
                                                <small class="form-text text-muted">
                                                    Date of the counseling session
                                                </small>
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

                                        <hr class="my-4">

                                        <div class="d-flex justify-content-between">
                                            <a href="<?php echo BASE_URL; ?>/counselor/pages/referrals/session-summaries-table.php"
                                                class="btn btn-secondary">
                                                <i class="fas fa-arrow-left mr-1"></i> Cancel
                                            </a>
                                            <button type="submit" name="btn-submit" class="btn btn-primary">
                                                <i class="fas fa-save mr-1"></i> Save Session
                                            </button>
                                        </div>
                                    </form>
                                    <!-- End form -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <?php include APPROOT . "/counselor/partials/html.footer.php"; ?>

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            let studentList = [];

            // 🧩 1️⃣ Load students from API
            async function loadStudents() {
                try {
                    const res = await fetch(`<?php echo BASE_URL; ?>/api/referrals/read-referrals-on-sessions.php`);
                    const data = await res.json();
                    console.log()

                    if (!res.ok) throw new Error('Failed to load students');

                    // 🧠 Map data for Select2 and store full records
                    studentList = data.map(student => ({
                        id: String(student.id),
                        text: student.STUDENT,
                        grade_level: student.GRADE_LEVEL,
                    }));

                    // 🧩 2️⃣ Initialize Select2
                    $("#referral-id").select2({
                        theme: "bootstrap4",
                        placeholder: "Select a student",
                        width: "100%",
                        data: studentList
                    });

                } catch (error) {
                    console.error(error);
                    toastr.error('Error loading students');
                }
            }

            // 🧩 2️⃣ Handle student selection change
            $("#referral-id").on("change", function() {
                const selectedId = $(this).val();
                const selected = studentList.find((s) => s.id === selectedId);

                if (selected) {
                    $("#year-section").val(selected.grade_level);
                } else {
                    $("#year-section").val("");
                }
            });

            // 🧩 3️⃣ Submit form (CREATE)
            $('#session-form').on('submit', async function(e) {
                e.preventDefault();

                // Validate required fields
                const referralId = $("#referral-id").val();
                const sessionDate = $("#session-date").val();
                const sessionNo = $("#session-no").val();
                const sessionSop = $("#session-sop").val();
                const sessionGoal = $("#session-goal").val();
                const techniqueUsed = $("#technique-used").val();
                const sessionOutcomes = $("#session-outcomes").val();
                const plans = $("#plans").val();

                if (!referralId || !sessionDate || !sessionNo || !sessionSop || !sessionGoal ||
                    !techniqueUsed || !sessionOutcomes || !plans) {
                    toastr.error('Please fill in all required fields');
                    return;
                }

                try {
                    const payload = {
                        session_date: sessionDate,
                        session_number: sessionNo,
                        session_sop: sessionSop,
                        session_goal: sessionGoal,
                        technique_used: techniqueUsed,
                        session_outcomes: sessionOutcomes,
                        plans: plans,
                        recommendations: $("#recommendations").val() || "NA",
                        referral_id: referralId
                    };

                    const res = await fetch(`<?php echo BASE_URL; ?>/api/sessions_summaries/create-session-summaries.php`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    });

                    const result = await res.json();

                    if (!res.ok) {
                        toastr.error(result.message || 'Failed to create session', "Error");
                        return;
                    }

                    toastr.success("Session created successfully!");
                    setTimeout(() => {
                        window.location.href = "<?php echo BASE_URL; ?>/counselor/pages/referrals/session-summaries-table.php";
                    }, 1500);

                } catch (error) {
                    console.error(error);
                    toastr.error('An error occurred while creating the session.');
                }
            });

            // 🧩 4️⃣ Auto-resize textareas
            $('textarea').each(function() {
                this.setAttribute('style', 'height:' + (this.scrollHeight) + 'px;overflow-y:hidden;');
            }).on('input', function() {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });

            // Set today's date as default
            const today = new Date().toISOString().split('T')[0];
            $("#session-date").val(today);

            // Initialize
            loadStudents();
        });
    </script>

</body>

</html>