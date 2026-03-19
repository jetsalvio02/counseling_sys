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
    <title><?php echo APP_NAME; ?> | Update Student</title>
    <?php include APPROOT . "/counselor/partials/html.head.php"; ?>
    <link href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css" rel="stylesheet" />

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
                                    <form id="update-student-form" autocomplete="off">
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
                                                <input type="hidden" id="personal-data-id">
                                                <?php
                                                include APPROOT . "/counselor/pages/student-inventory/update/personal-data.php";
                                                ?>

                                                <!-- Family background section -->
                                                <input type="hidden" id="family-background-id">
                                                <?php
                                                include APPROOT . "/counselor/pages/student-inventory/update/family-background.php";
                                                ?>

                                                <!-- Schoolastic record section -->
                                                <input type="hidden" id="scholastic-record-id">
                                                <?php
                                                include APPROOT . "/counselor/pages/student-inventory/update/scholastic-record.php";
                                                ?>

                                                <!-- Health condition section -->
                                                <input type="hidden" id="health-condition-id">
                                                <?php
                                                include APPROOT . "/counselor/pages/student-inventory/update/health-condition.php";
                                                ?>

                                                <!-- Personality data section -->
                                                <input type="hidden" id="personality-data-id">
                                                <?php
                                                include APPROOT . "/counselor/pages/student-inventory/update/personality-data.php";
                                                ?>

                                                <!-- Social relationships data section -->
                                                <input type="hidden" id="social-relationship-data-id">
                                                <?php
                                                include APPROOT . "/counselor/pages/student-inventory/update/social-relationship-data.php";
                                                ?>

                                                <!-- Areas of concern section -->
                                                <input type="hidden" id="areas-concerns-id">
                                                <?php
                                                include APPROOT . "/counselor/pages/student-inventory/update/areas-concern.php";
                                                ?>

                                                <!-- narratives section -->
                                                <input type="hidden" id="narratives-id">
                                                <?php
                                                include APPROOT . "/counselor/pages/student-inventory/update/narratives.php";
                                                ?>
                                            </div>

                                            <div class="col-auto ml-auto">
                                                <button type="submit" class="btn btn-success">
                                                    Update <i class="icon-base fas fa-file-import icon-sm ml-2"></i>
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
            let tagify;
            let savedAreasConcernValue = null;
            let savedLivingWithValue = null;
            let savedBirthOrderValue = null;

            ["prev_honor_award", "best_subjects", "least_subjects", "allergies"]
            .forEach(name => new Tagify(document.querySelector(`input[name=${name}]`)));

            $("#parent-status").select2({
                placeholder: "Select parent status"
            });
            $("#illnesses").select2({
                placeholder: "Select illnesses"
            });
            $("#personality").select2({
                placeholder: "Select personality"
            });
            $("#home-terms").select2({
                placeholder: "Select terms"
            });
            $("#school-terms").select2({
                placeholder: "Select terms"
            });

            // === LIVING WITH ===
            $("#living-with").on("change", function() {
                const val = this.value;
                if (val === "other") {
                    $(this).addClass("d-none");
                    $("#other-living-with-div").removeClass("d-none").find("input").focus();
                } else {
                    savedLivingWithValue = val;
                }
            });

            $("#close-other-living-with").on("click", function(e) {
                e.preventDefault();
                $("#other-living-with").val("");
                $("#other-living-with-div").addClass("d-none");
                $("#living-with").removeClass("d-none").val(savedLivingWithValue || "").trigger("change");
            });

            // === BIRTH ORDER ===
            $("#birth-order").on("change", function() {
                const val = this.value;
                if (val === "other") {
                    $(this).addClass("d-none");
                    $("#other-birth-order-div").removeClass("d-none").find("input").focus();
                } else {
                    savedBirthOrderValue = val;
                }
            });


            $("#close-other-birth-order").on("click", function(e) {
                e.preventDefault();
                $("#other-birth-order").val("");
                $("#other-birth-order-div").addClass("d-none");
                $("#birth-order").removeClass("d-none").val(savedBirthOrderValue || "").trigger("change");
            });

            // === AREAS OF CONCERN ===
            $("#areas-concerns").on("change", function() {
                const val = this.value;
                if (val === "others") {
                    $(this).addClass("d-none");
                    $("#other-areas-concern-div").removeClass("d-none").find("input").focus();
                } else {
                    savedAreasConcernValue = val;
                }
            });

            $("#close-other-areas-concern").on("click", function(e) {
                e.preventDefault();
                $("#other-areas-concern").val("");
                $("#other-areas-concern-div").addClass("d-none");
                $("#areas-concerns").removeClass("d-none").val(savedAreasConcernValue || "").trigger("change");
            });

            // === AUTO AGE COMPUTE ===
            $("#dob").on("input", function() {
                let d = new Date($(this).val()),
                    n = new Date();
                let age = n.getFullYear() - d.getFullYear() - (n < new Date(d.setFullYear(n.getFullYear())));
                $("#age").val(age || '');
            });

            // === FETCH STUDENT DATA ===
            async function fetchOnlyOneStudent(id) {
                try {
                    const res = await fetch(`<?php echo BASE_URL; ?>/api/students/read-one-student.php?id=${id}`);
                    const data = await res.json();

                    if (!res.ok) throw new Error("Failed to fetch student");

                    let found = false;

                    // PERSONAL DATA
                    $("#personal-data-id").val(data.PERSONAL_DATA_ID);
                    $("#first-name").val(data.first_name);
                    $("#middle-name").val(data.middle_name);
                    $("#last-name").val(data.last_name);
                    $("#age").val(data.age);
                    $("#sex").val(data.sex);
                    $("#religion").val(data.religion);
                    $("#nickname").val(data.nickname);
                    $("#contact-no").val(data.contact_no);
                    $("#fb-account").val(data.fb_account);
                    $("#dob").val(data.dob);
                    $("#birth-place").val(data.birth_place);
                    $("#present-address").val(data.present_address);
                    $("#email").val(data.email_address);
                    $("#nationality").val(data.nationality);

                    // FAMILY BACKGROUND
                    $("#family-background-id").val(data.FAMILY_BACKGROUND_ID);
                    $("#father-name").val(data.father_name);
                    $("#father-age").val(data.father_age);
                    $("#father-status").val(data.father_status);
                    $("#father-occupation").val(data.father_occupation);
                    $("#father-workplace").val(data.father_workplace);
                    $("#father-edu-att").val(data.father_edu_att);
                    $("#father-contact-no").val(data.father_contact_no);
                    $("#mother-name").val(data.mother_name);
                    $("#mother-age").val(data.mother_age);
                    $("#mother-status").val(data.mother_status);
                    $("#mother-occupation").val(data.mother_occupation);
                    $("#mother-workplace").val(data.mother_workplace);
                    $("#mother-edu-att").val(data.mother_edu_att);
                    $("#mother-contact-no").val(data.mother_contact_no);
                    $("#monthly-income").val(data.monthly_income);
                    $("#parent-status").val(data.parent_status).trigger("change");
                    $("#living-with option").each(function() {
                        if ($(this).val() === data.living_with) {
                            found = true;
                            return false;
                        }
                    });
                    if (found) {
                        $("#living-with").removeClass("d-none").val(data.living_with);
                        $("#other-living-with-div").addClass("d-none");
                    } else {
                        $("#living-with").addClass("d-none");
                        $("#other-living-with-div").removeClass("d-none");
                        $("#other-living-with").val(data.living_with);
                    }
                    savedLivingWithValue = data.living_with;
                    $("#father-attitude-values").val(data.father_attitude_values);
                    $("#mother-attitude-values").val(data.mother_attitude_values);
                    $("#family-members").val(data.family_members);
                    $("#studying-members").val(data.studying_members);
                    $("#birth-order option").each(function() {
                        if ($(this).val() === data.birth_order) {
                            found = true;
                            return false;
                        }
                    });
                    if (found) {
                        $("#birth-order").removeClass("d-none").val(data.birth_order);
                        $("#other-birth-order-div").addClass("d-none");
                    } else {
                        $("#birth-order").addClass("d-none");
                        $("#other-birth-order-div").removeClass("d-none");
                        $("#other-birth-order").val(data.birth_order);
                    }
                    savedBirthOrderValue = data.birth_order;
                    $("#guardian-name").val(data.guardian_name);
                    $("#guardian-contact-no").val(data.guardian_contact_no);
                    $("#relationship").val(data.relationship);
                    $("#address").val(data.address);

                    // SCHOLASTIC RECORD
                    $("#scholastic-record-id").val(data.SCHOLASTIC_RECORD_ID);
                    $("#grade-six").val(data.grade_six);
                    $("#school-address").val(data.school_address);
                    $("#current-school-address").val(data.current_school_address);
                    $("#current-year").val(data.current_year);
                    $("#section").val(data.section);
                    $("#school-last-att").val(data.school_last_att);
                    $("#school-last-address").val(data.school_last_address);
                    $("#prev-honor-award").val(data.prev_honor_award);
                    $("#best-subjects").val(data.best_subjects);
                    $("#least-subjects").val(data.least_subjects);

                    // HEALTH CONDITION
                    $("#health-condition-id").val(data.HEALTH_CONDITION_ID);
                    $("#illnesses").val(data.illnesses).trigger("change");
                    $("#allergies").val(data.allergies);
                    $("#concerns").val(data.concerns);
                    $("#accidental").val(data.accidental);

                    // PERSONALITY DATA
                    $("#personality-data-id").val(data.PERSONALITY_DATA_ID);
                    $("#personality").val(data.personality).trigger("change");
                    $("#things-like").val(data.things_like);
                    $("#things-hate").val(data.things_hate);
                    $("#free-time").val(data.free_time);
                    $("#talent-skills").val(data.talent_skills);

                    // SOCIAL RELATIONSHIPS
                    $("#social-relationship-data-id").val(data.SOCIAL_RELATIONSHIPS_DATA_ID);
                    $("#home-terms").val(data.home_terms).trigger("change");
                    $("#school-terms").val(data.school_terms).trigger("change");

                    // === AREAS OF CONCERN ===
                    $("#areas-concerns-id").val(data.AREAS_OF_CONCERN_ID);
                    $("#areas-concerns option").each(function() {
                        if ($(this).val() === data.areas_concerns) {
                            found = true;
                            return false;
                        }
                    });
                    if (found) {
                        $("#areas-concerns").removeClass("d-none").val(data.areas_concerns);
                        $("#other-areas-concern-div").addClass("d-none");
                    } else {
                        $("#areas-concerns").addClass("d-none");
                        $("#other-areas-concern-div").removeClass("d-none");
                        $("#other-areas-concern").val(data.areas_concerns);
                    }
                    savedAreasConcernValue = data.areas_concerns;

                    // === NARRATIVES ===
                    $("#narratives-id").val(data.NARRATIVES_ID);
                    $("#plans").val(data.plans);
                    $("#future").val(data.future);
                } catch (error) {
                    console.error(error);
                }
            }

            $("#update-student-form").on("submit", async function(e) {
                e.preventDefault();

                const personalDataId = $("#personal-data-id").val();
                const familyBackgroundId = $("#family-background-id").val();
                const scholasticRecordId = $("#scholastic-record-id").val();
                const healthConditionId = $("#health-condition-id").val();
                const personalityDataId = $("#personality-data-id").val();
                const socialRelationshipDataId = $("#social-relationship-data-id").val();
                const areasConcernsId = $("#areas-concerns-id").val();
                const narrativesId = $("#narratives-id").val();

                if (!personalDataId || !familyBackgroundId || !scholasticRecordId || !healthConditionId || !personalityDataId || !socialRelationshipDataId || !areasConcernsId || !narrativesId) {
                    toastr.error("Missing student IDs — cannot update record.");
                    return;
                }

                const parentStatusArr = $("#parent-status").val() || [];
                const prevHonorAwards = JSON.parse($("#prev-honor-award").val() || "[]").map(i => i.value);
                const bestSubjects = JSON.parse($("#best-subjects").val() || "[]").map(i => i.value);
                const leastSubjects = JSON.parse($("#least-subjects").val() || "[]").map(i => i.value);
                const illnesses = $("#illnesses").val() || [];
                const allergies = JSON.parse($("#allergies").val() || "[]").map((i) => i.value);
                const personality = $("#personality").val() || [];
                const homeServices = $("#home-terms").val() || [];
                const schoolServices = $("#school-terms").val() || [];

                const areasConcernValue = $("#areas-concerns").is(":visible") && $("#areas-concerns").val() !== "others" ? $("#areas-concerns").val() : $("#other-areas-concern").val();

                const payload = {
                    personal_data_id: personalDataId,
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
                    family_background_id: familyBackgroundId,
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
                    living_with: $("#living-with").val() === "other" ? $("#other-living-with").val() || "" : $("#living-with").val(),
                    father_attitude_values: $("#father-attitude-values").val(),
                    mother_attitude_values: $("#mother-attitude-values").val(),
                    family_members: $("#family-members").val(),
                    studying_members: $("#studying-members").val(),
                    birth_order: $("#birth-order").val() === "other" ? $("#other-birth-order").val() || "" : $("#birth-order").val(),
                    guardian_name: $("#guardian-name").val(),
                    guardian_contact_no: $("#guardian-contact-no").val(),
                    relationship: $("#relationship").val(),
                    address: $("#address").val(),
                    scholastic_record_id: scholasticRecordId,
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
                    health_condition_id: healthConditionId,
                    illnesses: illnesses,
                    allergies: allergies,
                    concerns: $("#concerns").val(),
                    accidental: $("#accidental").val(),
                    personality_data_id: personalityDataId,
                    personality: personality,
                    things_like: $("#things-like").val(),
                    things_hate: $("#things-hate").val(),
                    free_time: $("#free-time").val(),
                    talent_skills: $("#talent-skills").val(),
                    social_relationships_data_id: socialRelationshipDataId,
                    home_terms: homeServices,
                    school_terms: schoolServices,
                    areas_concerns_id: areasConcernsId,
                    areas_concerns: areasConcernValue,
                    narratives_id: narrativesId,
                    plans: $("#plans").val(),
                    future: $("#future").val(),
                };

                const url = "<?php echo BASE_URL; ?>/api/students/update-student.php";

                try {
                    const res = await fetch(url, {
                        method: "PUT",
                        headers: {
                            "Content-Type": "application/json"
                        },
                        body: JSON.stringify(payload),
                    });

                    const data = await res.json();

                    if (!res.ok) {
                        toastr.error(data.message || "Failed to update student record.", "Error");
                        return;
                    }

                    Swal.fire({
                        title: "Success!",
                        text: data.message,
                        icon: "success",
                        confirmButtonText: "OK",
                        allowOutsideClick: false,
                    }).then(result => {
                        window.location.href = "<?php echo BASE_URL; ?>/counselor/pages/student-inventory/student-inventory.php";
                    });

                } catch (error) {
                    console.error("Update failed:", error);
                    toastr.error("An unexpected error occurred while updating.", "Error");
                }
            });

            // === INITIAL FETCH ===
            const id = <?php echo json_encode($_GET["id"] ?? null); ?>;
            if (id) {
                fetchOnlyOneStudent(id);
            } else {
                Swal.fire({
                    title: "No student selected",
                    text: "Please select a student before proceeding this page.",
                    icon: "warning",
                    confirmButtonText: "Ok, go back",
                    allowOutsideClick: false,
                }).then(result => {
                    if (result.isConfirmed) {
                        window.location.href = "<?php echo BASE_URL; ?>/counselor/pages/student-inventory/student-inventory.php";
                    }
                });
            }
        });
    </script>
</body>

</html>