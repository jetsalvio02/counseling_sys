<?php
require_once dirname(dirname(__DIR__)) . "/../config/db.php";
require_once dirname(dirname(__DIR__)) . "/../config/constants.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo APP_NAME; ?> | Register Student</title>
    <?php include APPROOT . "/counselor/partials/html.head.php"; ?>
    <link href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css" rel="stylesheet" type="text/css" />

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
            background-color: #f5f6f7;
            padding: 20px !important;
            margin-bottom: 20px;
            border: 1px solid rgb(232, 235, 237);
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
                            <div class="card border-0 shadow-none" style="box-shadow: rgba(0, 0, 0, 0.04) 0px 3px 5px;">
                                <div class="card-body">
                                    <form id="student-form">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="header-row">
                                                    <img src="<?php echo BASE_URL; ?>/assets/dist/img/logo.svg" alt="Logo" width="120" height="120" />

                                                    <div class="header-center">
                                                        <h5 class="font-weight-bold mb-1" style="font-size: 18px; font-weight: 500;">
                                                            Immaculate Conception Academy of Dancalan, Inc.
                                                        </h5>
                                                        <p class="mb-1" style="font-size: 15px; font-weight: 500;">Dancalan, Ilog, Negros Occidental</p>
                                                        <p class="mb-0" style="font-size: 15px; font-weight: 500;">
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
            $("#student-form").on("submit", async function(e) {
                e.preventDefault();

                // ✅ Collect multi-select and JSON fields
                const parentStatusArr = $("#parent_status").val() || [];
                const prevHonorAwards = JSON.parse($("#prev_honor_award").val() || "[]").map(i => i.value);
                const bestSubjects = JSON.parse($("#best_subjects").val() || "[]").map(i => i.value);
                const leastSubjects = JSON.parse($("#least_subjects").val() || "[]").map(i => i.value);
                const illnesses = $("#illnesses").val() || [];
                const allergies = JSON.parse($("#allergies").val() || "[]").map(i => i.value);
                const concerns = JSON.parse($("#concerns").val() || "[]").map(i => i.value);
                const accidental = JSON.parse($("#accidental").val() || "[]").map(i => i.value);
                const homeServices = $("#home_terms").val() || [];
                const schoolServices = $("#school_terms").val() || [];
                const personality = $("#personality").val() || [];
                const thingsLike = JSON.parse($("#things_like").val() || "[]").map(i => i.value);
                const thingsHate = JSON.parse($("#things_hate").val() || "[]").map(i => i.value);
                const freeTime = JSON.parse($("#free_time").val() || "[]").map(i => i.value);
                const talentSkills = JSON.parse($("#talent_skills").val() || "[]").map(i => i.value);
                const nationality = JSON.parse($("#nationality").val() || "[]").map(i => i.value);

                // ✅ Collect all form data
                const studentData = {
                    // --- PERSONAL DATA ---
                    full_name: $("#full_name").val(),
                    age: $("#age").val(),
                    sex: $("#sex").val(),
                    religion: $("#religion").val(),
                    nickname: $("#nickname").val(),
                    contact_no: $("#contact_no").val(),
                    fb_account: $("#fb_account").val(),
                    dob: $("#dob").val(),
                    birth_place: $("#birth_place").val(),
                    present_address: $("#present_address").val(),
                    email_address: $("#email_address").val(),
                    nationality: $("#nationality").val(),

                    // --- FAMILY BACKGROUND ---
                    father_name: $("#father_name").val(),
                    father_age: $("#father_age").val(),
                    father_status: $("#father_status").val(),
                    father_occupation: $("#father_occupation").val(),
                    father_workplace: $("#father_workplace").val(),
                    father_edu_att: $("#father_edu_att").val(),
                    father_contact_no: $("#father_contact_no").val(),

                    mother_name: $("#mother_name").val(),
                    mother_age: $("#mother_age").val(),
                    mother_status: $("#mother_status").val(),
                    mother_occupation: $("#mother_occupation").val(),
                    mother_workplace: $("#mother_workplace").val(),
                    mother_edu_att: $("#mother_edu_att").val(),
                    mother_contact_no: $("#mother_contact_no").val(),

                    monthly_income: $("#monthly_income").val(),
                    parent_status: parentStatusArr,
                    living_with: $("#living_with").val(),
                    father_attitude_values: $("#father_attitude_values").val(),
                    mother_attitude_values: $("#mother_attitude_values").val(),
                    family_members: $("#family_members").val(),
                    family_members_studying: $("#family_members").val(), // ✅ fixed
                    birth_order: $("#birth_order").val(),
                    guardian_name: $("#guardian_name").val(),
                    guardian_contact_no: $("#guardian_contact_no").val(),
                    relationship: $("#relationship").val(),
                    address: $("#address").val(),

                    // --- SCHOLASTIC RECORD ---
                    grade_six: $("#grade_six").val(),
                    school_address: $("#school_address").val(),
                    current_school_address: $("#current_school_address").val(),
                    current_year_section: $("#current_year_section").val(),
                    school_last_att: $("#school_last_att").val(),
                    school_last_address: $("#school_last_address").val(),
                    prev_honor_award: prevHonorAwards,
                    best_subjects: bestSubjects,
                    least_subjects: leastSubjects,

                    // --- HEALTH CONDITION ---
                    illnesses,
                    allergies,
                    concerns,
                    accidental,

                    // --- PERSONALITY DATA ---
                    personality,
                    things_like: thingsLike,
                    things_hate: thingsHate,
                    free_time: freeTime,
                    talent_skills: talentSkills,

                    // --- SOCIAL RELATIONSHIPS DATA ---
                    home_terms: homeServices,
                    school_terms: schoolServices,

                    // --- AREAS OF CONCERN ---
                    areas_concerns: $("#areas_concerns").val(),

                    // --- NARRATIVES ---
                    plans: $("#plans").val(), // ✅ fixed
                    future: $("#future").val(),
                };

                try {
                    const res = await fetch("<?php echo BASE_URL; ?>/api/students/register_student.php", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json"
                        },
                        body: JSON.stringify(studentData),
                    });

                    const data = await res.json();

                    if (!res.ok) {
                        toastr.error(data.message, "Error");
                        return;
                    }

                    // toastr.success(data.message, "Success!");
                    $("#student-form")[0].reset();

                    // ✅ Reset select2 fields
                    $("#parent_status, #illnesses, #home_terms, #school_terms, #nationality").val(null).trigger("change");
                    window.location.href = "<?php echo BASE_URL; ?>/counselor/pages/student-inventory/student_inventory.php";
                } catch (error) {
                    console.error("Error submitting form:", error);
                    toastr.error("An unexpected error occurred.");
                }
            });

        });
    </script>


    <script>
        $(function() {
            ["best_subjects", "least_subjects", "prev_honor_award", "allergies", "concerns", "accidental", "things_like", "things_hate", "free_time", "talent_skills"]
            .forEach((n) => new Tagify(document.querySelector(`input[name=${n}]`)));

            $(".select2").select2();

            $("#dob").on("input", function() {
                let d = new Date($(this).val()),
                    n = new Date();
                let age = n.getFullYear() - d.getFullYear() - (n < new Date(d.setFullYear(n.getFullYear())));
                $("#age").val(age || '');
            });

            $("#living_with").on('change', function() {
                if (this.value === "other") $(this).addClass("d-none"), $("#otherLivingWithDiv").removeClass("d-none").find("input").focus();
            });

            $("#closeOtherLivingWith").on("click", function(e) {
                e.preventDefault();
                $("#otherLivingWith").val("");
                $("#living_with").val("").removeClass("d-none");
                $("#otherLivingWithDiv").addClass("d-none");
            });

            $("#areas_concern").on('change', function() {
                if (this.value === "others") $(this).addClass("d-none"), $("#otherAreasConcernDiv").removeClass("d-none").find("input").focus();
            });

            $("#closeOtherAreasConcern").on("click", function(e) {
                e.preventDefault();
                $("#otherAreasConcern").val("");
                $("#areas_concern").val("").removeClass("d-none");
                $("#otherAreasConcernDiv").addClass("d-none");
            });

        });
    </script>
</body>

</html>