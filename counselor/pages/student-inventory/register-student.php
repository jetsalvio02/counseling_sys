<?php
require_once dirname(dirname(__DIR__)) . "/../config/db.php";
require_once dirname(dirname(__DIR__)) . "/../config/constants.php";
require_once dirname(dirname(__DIR__)) . "/../config/helper.php";

if (!isset($_SESSION["user_id"])) {
    echo "<script>window.location.href = '" . BASE_URL . "/auth/login.php';</script>";
    exit;
}

$user = getCurrentUser(htmlspecialchars($_SESSION["user_id"]));

if (!$user || $user["role"] !== "admin") {
    echo "<script>window.location.href = '" . BASE_URL . "/auth/login.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo APP_NAME; ?> | Register Student</title>
    <?php include APPROOT . "/counselor/partials/html.head.php"; ?>
    <link href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css" rel="stylesheet" type="text/css" />
    <link href="https://db.onlinewebfonts.com/c/f3258385782c4c96aa24fe8b5d5f9782?family=Old+English+Text+MT" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');

        .header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .header-center {
            text-align: center;
            font-family: "Poppins", sans-serif !important;
            font-size: 20px;
            font-weight: 300;
            flex: 1;
        }


        .photo-box {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            line-height: 100px;
        }

        .photo-box .photo-text {
            text-align: center;
            font-size: 15px;
            font-weight: 600;
            font-family: "Poppins", sans-serif !important;
            letter-spacing: 1px;
        }

        .form-section {
            background-color: #f9f9f9;
            padding: 20px !important;
            margin-bottom: 20px;
            box-shadow: rgba(0, 0, 0, 0.12) 0px 1px 3px, rgba(0, 0, 0, 0.24) 0px 1px 2px;
            border-radius: 5px !important;
        }

        .form-section .section-title {
            background-color: #0056b3;
            color: white;
            padding: 8px 15px;
            font-weight: 600;
            margin-bottom: 10px;
            letter-spacing: 0.6px;
            border-radius: 3px;
        }


        .photo-upload {
            width: 120px;
            height: 120px;
            position: relative;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #f8f9fa;
            text-align: center;
            cursor: pointer;
            overflow: hidden;
        }

        .photo-upload input[type="file"] {
            opacity: 0;
            width: 100%;
            height: 100%;
            position: absolute;
            top: 0;
            left: 0;
            cursor: pointer;
        }

        .photo-preview {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }

        .photo-placeholder {
            position: absolute;
            width: 100%;
            height: 100%;
            line-height: 100px;
            font-size: 12px;
            color: #333;
        }


        .select2-selection__rendered .select2-selection__choice {
            background-color: #1871d1 !important;
            color: #fff !important;
            border: 0px !important;
            border-radius: 3px !important;
            padding: 3px 10px !important;
        }

        .select2-selection__rendered .select2-selection__choice .select2-selection__choice__remove {
            color: #fff !important;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed">
    <div class="wrapper">

        <?php include APPROOT . "/counselor/partials/navbar.php"; ?>
        <?php include APPROOT . "/counselor/partials/sidebar.php"; ?>

        <div class="content-wrapper pt-3">
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card" style="box-shadow: rgba(33, 35, 38, 0.1) 0px 10px 10px -10px;">
                                <div class="card-body m-3">
                                    <form id="student-form" autocomplete="off">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="header-row">
                                                    <img src="<?php echo BASE_URL; ?>/assets/dist/img/logo.svg" alt="Logo" width="120" height="120" />

                                                    <div class="header-center">
                                                        <h5 class="font-weight-bold mb-1"
                                                            style="font-size: 25px; font-family: 'Old English Text MT', sans-serif;">
                                                            Immaculate Conception Academy of Dancalan, Inc.
                                                        </h5>
                                                        <p class="mb-1"
                                                            style="font-size: 18px; font-weight: 400; font-family: 'Poppins', sans-serif;">
                                                            Dancalan, Ilog, Negros Occidental
                                                        </p>
                                                        <p class="mb-0"
                                                            style="font-size: 18px; font-weight: 400; font-family: 'Poppins', sans-serif;">
                                                            Guidance Office - Individual Inventory Record for JHS
                                                        </p>
                                                    </div>

                                                    <div class="photo-upload">
                                                        <input type="file" accept="image/*">
                                                        <div class="photo-box">
                                                            <span class="photo-text">1x1 Photo</span>
                                                        </div>
                                                        <img id="photoPreview" class="photo-preview" alt="Preview">
                                                    </div>
                                                </div>

                                                <p style="font-size: 18px; margin-top: 80px; font-family: 'Poppins'; line-height: 1.6; text-align: justify;">
                                                    <strong style="font-size: 18px; font-family: 'Poppins'; ">Instructions:</strong> Fill out the following data
                                                    <strong style="font-size: 18px; text-decoration: underline; font-family: 'Poppins';">HONESTLY</strong>. Don’t skip nor leave any blank. Just write
                                                    <strong style="font-size: 18px; text-decoration: underline; font-family: 'Poppins';">NA (not applicable)</strong> if the required data does not
                                                    apply to you. Rest assured that all information gathered from this form shall be dealt with utmost confidentiality. Thank you!
                                                </p>

                                                <!-- Personal data section -->
                                                <?php
                                                include APPROOT . "/counselor/pages/student-inventory/create/personal-data.php";
                                                ?>

                                                <!-- Family background section -->
                                                <?php
                                                include APPROOT . "/counselor/pages/student-inventory/create/family-background.php";
                                                ?>

                                                <!-- Schoolastic record section -->
                                                <?php
                                                include APPROOT . "/counselor/pages/student-inventory/create/scholastic-record.php";
                                                ?>

                                                <!-- Health condition section -->
                                                <?php
                                                include APPROOT . "/counselor/pages/student-inventory/create/health-condition.php";
                                                ?>

                                                <!-- Personality data section -->
                                                <?php
                                                include APPROOT . "/counselor/pages/student-inventory/create/personality-data.php";
                                                ?>

                                                <!-- Social relationships data section -->
                                                <?php
                                                include APPROOT . "/counselor/pages/student-inventory/create/social-relationship-data.php";
                                                ?>

                                                <!-- Areas of concern section -->
                                                <?php
                                                include APPROOT . "/counselor/pages/student-inventory/create/areas-concern.php";
                                                ?>

                                                <!-- narratives section -->
                                                <?php
                                                include APPROOT . "/counselor/pages/student-inventory/create/narratives.php";
                                                ?>
                                            </div>

                                            <div class="col-auto ml-auto">
                                                <button type="submit" class="btn btn-primary">
                                                    Register <i class="icon-base fas fa-file-import icon-sm ml-2"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
            </section>
        </div>
    </div>


    <?php include APPROOT . "/counselor/partials/html.footer.php"; ?>

    <script src="<?php echo BASE_URL; ?>/assets/plugins/tagify/tagify.js"></script>
    <script src="<?php echo BASE_URL; ?>/assets/plugins/tagify/tagify.polyfills.min.js"></script>

    <script>
        $(document).ready(function() {
            ["prev_honor_award", "best_subjects", "least_subjects", "allergies"]
            .forEach(name => new Tagify(document.querySelector(`input[name=${name}]`)));

            $("#parent-status").select2({
                placeholder: "Select parent status",
            });

            $("#illnesses").select2({
                placeholder: "Select illnesses",
            });

            $("#personality").select2({
                placeholder: "Select personality",
            });

            $("#home-terms").select2({
                placeholder: "Select terms",
            });

            $("#school-terms").select2({
                placeholder: "Select terms",
            });

            $("#living-with").on("change", function(e) {
                if (this.value === "other") {
                    $(this).addClass("d-none");
                    $("#other-living-with-div").removeClass("d-none").find("input").focus();
                }
            });


            $("#close-other-living-with").on("click", function(e) {
                e.preventDefault();
                $("#other-living-with").val("");
                $("#living-with").val("").removeClass("d-none");
                $("#other-living-with-div").addClass("d-none");
            });

            $("#birth-order").on("change", function(e) {
                e.preventDefault();
                if (this.value === "other") {
                    $(this).addClass("d-none");
                    $("#other-birth-order-div").removeClass("d-none").find("input").focus();
                }
            })

            $("#close-other-birth-order").on("click", function(e) {
                e.preventDefault();
                $("#other-birth-order").val("");
                $("#birth-order").val("").removeClass("d-none");
                $("#other-birth-order-div").addClass("d-none");
            });

            $("#areas-concerns").on("change", function(e) {
                e.preventDefault();
                if (this.value === "others") {
                    $(this).addClass("d-none");
                    $("#other-areas-concern-div").removeClass("d-none").find("input").focus();
                }
            })

            $("#close-other-areas-concern").on("click", function(e) {
                e.preventDefault();
                $("#other-birth-order").val("");
                $("#areas-concerns").val("").removeClass("d-none");
                $("#other-areas-concern-div").addClass("d-none");
            });

            $("#dob").on("input", function() {
                let d = new Date($(this).val()),
                    n = new Date();
                let age = n.getFullYear() - d.getFullYear() - (n < new Date(d.setFullYear(n.getFullYear())));
                $("#age").val(age || '');
            });



            $("#student-form").on("submit", async function(e) {
                e.preventDefault();

                // ✅ Collect multi-select and JSON fields
                const parentStatusArr = $("#parent-status").val() || [];

                const prevHonorAwards = JSON.parse($("#prev-honor-award").val() || "[]").map(i => i.value);
                const bestSubjects = JSON.parse($("#best-subjects").val() || "[]").map(i => i.value);
                const leastSubjects = JSON.parse($("#least-subjects").val() || "[]").map(i => i.value);

                const illnesses = $("#illnesses").val() || [];
                const allergies = JSON.parse($("#allergies").val() || "[]").map((i) => i.value);

                const personality = $("#personality").val() || [];

                const homeServices = $("#home-terms").val() || [];
                const schoolServices = $("#school-terms").val() || [];

                // ✅ Collect all form data
                const payload = {
                    // --- PERSONAL DATA ---
                    // full_name: $("#full-name").val(),
                    first_name: $("#first-name").val(),
                    middle_name: $("#middle-name").val(),
                    last_name: $("#last-name").val(),
                    age: $("#age").val(),
                    sex: $("#sex").val(),
                    religion: $("#religion").val(),
                    nickname: $("#nickname").val(),
                    contact_no: $("#contact-no").val(),
                    fb_account: $("#fb-account").val(),
                    dob: $("#dob").val(),
                    birth_place: $("#birth-place").val(),
                    present_address: $("#present-address").val(),
                    email: $("#email").val(),
                    nationality: $("#nationality").val(),

                    // --- FAMILY BACKGROUND ---
                    father_name: $("#father-name").val(),
                    father_age: $("#father-age").val(),
                    father_status: $("#father-status").val(),
                    father_occupation: $("#father-occupation").val(),
                    father_workplace: $("#father-workplace").val(),
                    father_edu_att: $("#father-edu-att").val(),
                    father_contact_no: $("#father-contact-no").val(),

                    mother_name: $("#mother-name").val(),
                    mother_age: $("#mother-age").val(),
                    mother_status: $("#mother-status").val(),
                    mother_occupation: $("#mother-occupation").val(),
                    mother_workplace: $("#mother-workplace").val(),
                    mother_edu_att: $("#mother-edu-att").val(),
                    mother_contact_no: $("#mother-contact-no").val(),

                    monthly_income: $("#monthly-income").val(),
                    parent_status: parentStatusArr,
                    living_with: $("#living-with").val() === "other" ? $("#other-living-with").val() : $("#living-with").val(),
                    father_attitude_values: $("#father-attitude-values").val(),
                    mother_attitude_values: $("#mother-attitude-values").val(),
                    family_members: $("#family-members").val(),
                    studying_members: $("#studying-members").val(),
                    birth_order: $("#birth-order").val() === "other" ? $("#other-birth-order").val() : $("#birth-order").val(),
                    guardian_name: $("#guardian-name").val(),
                    guardian_contact_no: $("#guardian-contact-no").val(),
                    relationship: $("#relationship").val(),
                    address: $("#address").val(),

                    //--- SCHOLASTIC RECORD ---
                    grade_six: $("#grade-six").val(),
                    school_address: $("#school-address").val(),
                    current_school_address: $("#current-school-address").val(),
                    current_year: $("#current-year").val(),
                    section: $("#section").val(),
                    school_last_att: $("#school-last-att").val(),
                    school_last_address: $("#school-last-address").val(),
                    prev_honor_award: prevHonorAwards,
                    best_subjects: bestSubjects,
                    least_subjects: leastSubjects,

                    // --- HEALTH CONDITION ---
                    illnesses: illnesses,
                    allergies: allergies,
                    concerns: $("#concerns").val(),
                    accidental: $("#accidental").val(),

                    // // --- PERSONALITY DATA ---
                    personality,
                    things_like: $("#things-like").val(),
                    things_hate: $("#things-hate").val(),
                    free_time: $("#free-time").val(),
                    talent_skills: $("#talent-skills").val(),

                    // // --- SOCIAL RELATIONSHIPS DATA ---
                    home_terms: homeServices,
                    school_terms: schoolServices,

                    // --- AREAS OF CONCERN ---
                    areas_concerns: $("#areas-concerns").val() === "others" ? $("#other-areas-concern").val() : $("#areas-concerns").val(),

                    // --- NARRATIVES ---
                    plans: $("#plans").val(),
                    future: $("#future").val(),
                };

                try {
                    const res = await fetch("<?php echo BASE_URL; ?>/api/students/register-student.php", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json"
                        },
                        body: JSON.stringify(payload),
                    });

                    const data = await res.json();

                    if (!res.ok) {
                        toastr.error(data.message, "Error");
                        return;
                    }

                    // toastr.success(data.message, "Success!");
                    $("#student-form")[0].reset();

                    // ✅ Reset select2 fields
                    $("#parent-status, #illnesses, #home-terms, #school-terms").val(null).trigger("change");
                    Swal.fire({
                        title: "Success!",
                        text: data.message,
                        icon: "success",
                        confirmButtonText: "Ok, go back",
                        allowOutsideClick: false
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "<?php echo BASE_URL; ?>/counselor/pages/student-inventory/student-inventory.php";
                        }
                    });

                } catch (error) {
                    console.error("Error submitting form:", error);
                    toastr.error("An unexpected error occurred.");
                }
            });
        });
    </script>
</body>

</html>