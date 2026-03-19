<?php
require_once dirname(dirname(__DIR__)) . "/config/db.php";
require_once dirname(dirname(__DIR__)) . "/config/constants.php";
require_once dirname(dirname(__DIR__)) . "/config/helper.php";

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
    <title><?php echo APP_NAME; ?> | Referral</title>
    <?php include APPROOT . "/counselor/partials/html.head.php"; ?>

</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <?php include APPROOT . "/counselor/partials/navbar.php"; ?>
        <?php include APPROOT . "/counselor/partials/sidebar.php"; ?>

        <div class="content-wrapper pt-3">
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card" style="box-shadow: rgba(33, 35, 38, 0.1) 0px 10px 10px -10px;">
                                <h5 class="card-header text-white bg-dark py-3 d-flex align-items-center"
                                    style="letter-spacing: 0.5px;">
                                    <i class="fas fa-folder mr-2" style="font-size: 25px;"></i> Manage Referrals
                                </h5>

                                <div class="card-body py-3">
                                    <div class="row align-items-center">
                                        <div class="col-lg-5 mb-lg-0 col-12 mb-3">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fa fa-search"></i></span>
                                                </div>
                                                <input type="search" class="form-control" placeholder="Search">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body py-0">
                                    <table class="table table-bordered table-hover table-striped">
                                        <thead>
                                            <tr class="text-uppercase">
                                                <th class="align-middle text-center" style="width: 50px">#</th>
                                                <th class="align-middle text-left">Student</th>
                                                <th class="align-middle text-left">Grade & Level</th>
                                                <th class="align-middle text-left">Reasons for Referral</th>
                                                <th class="align-middle text-left">Referred By</th>
                                                <th class="align-middle text-left">Date of Referral</th>
                                                <th class="align-middle text-center" style="width: 200px">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="referral-table"></tbody>
                                    </table>
                                </div>

                                <div class="card-body py-3 d-flex justify-content-end">
                                    <nav aria-label="Rounded pagination">
                                        <ul class="pagination pagination-sm mb-0">
                                            <li class="page-item disabled">
                                                <a class="page-link bg-light text-secondary border rounded-circle mr-1 d-flex align-items-center justify-content-center"
                                                    href="#" tabindex="-1" aria-disabled="true"
                                                    style="width: 30px; height: 30px;">
                                                    &laquo;
                                                </a>
                                            </li>

                                            <li class="page-item active">
                                                <a class="page-link border rounded-circle mr-1 d-flex align-items-center justify-content-center"
                                                    href="#" style="width: 30px; height: 30px;">
                                                    1
                                                </a>
                                            </li>
                                            <li class="page-item">
                                                <a class="page-link border text-secondary rounded-circle mr-1 d-flex align-items-center justify-content-center"
                                                    href="#" style="width: 30px; height: 30px;">
                                                    2
                                                </a>
                                            </li>
                                            <li class="page-item">
                                                <a class="page-link border text-secondary rounded-circle d-flex align-items-center justify-content-center"
                                                    href="#" style="width: 30px; height: 30px;">
                                                    3
                                                </a>
                                            </li>

                                            <li class="page-item">
                                                <a class="page-link bg-light text-secondary border rounded-circle mx-1 d-flex align-items-center justify-content-center"
                                                    href="#" style="width:28px; height:28px;">
                                                    &raquo;
                                                </a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <div class="modal fade" id="acknowledgement-modal" data-backdrop="static" data-keyboard="false" tabindex="-1"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Acknowledgement Form</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        <form id="acknowledgement-form" autocomplete="off">
                            <input type="hidden" id="referral-id">
                            <div class="mb-3">
                                <p class="mb-1"><strong>To:</strong> <span id="referred-to"></span></p>
                                <p class="mb-1"><strong>Designation/Department:</strong>
                                    <span id="designation-department"></span>
                                </p>

                                <p class="mt-3">
                                    This is to confirm that <strong id="student-name"></strong> whom you referred to us
                                    on
                                    <strong id="date-submitted"></strong> had started his/her session and is being
                                    attended by <strong><?php echo $user["full_name"] ?? null; ?></strong>
                                    <input type="hidden" value="<?php echo $user['user_id']; ?>">
                                </p>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold">
                                    KINDLY REFER TO THE CHECKLIST BELOW ON THE STATUS OF THE CASE AT HAND.
                                </label>

                                <div class="form-check">
                                    <input class="form-check-input case-status" type="checkbox" id="chk1"
                                        value="Closed at intake interview">
                                    <label class="form-check-label" for="chk1">Closed at intake interview</label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input case-status" type="checkbox" id="chk2"
                                        value="For Counseling">
                                    <label class="form-check-label" for="chk2">For Counseling</label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input case-status" type="checkbox" id="chk3"
                                        value="Counseling sessions are on-going">
                                    <label class="form-check-label" for="chk3">Counseling sessions are on-going</label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input case-status" type="checkbox" id="chk4"
                                        value="Parent/Guardian Conference Conducted">
                                    <label class="form-check-label" for="chk4">Parent/Guardian Conference
                                        Conducted</label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input case-status" type="checkbox" id="chk5"
                                        value="Sessions Complete/Case Terminated">
                                    <label class="form-check-label" for="chk5">Sessions Complete/Case Terminated</label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input case-status" type="checkbox" id="chk6"
                                        value="Student did not show up">
                                    <label class="form-check-label" for="chk6">Student did not show up</label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input case-status" type="checkbox" id="chk7"
                                        value="Under Monitoring">
                                    <label class="form-check-label" for="chk7">Under Monitoring</label>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="followUps">Number of follow-ups made by the Counselor:</label>
                                    <input type="number" class="form-control" id="followUps">
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="referredTo">Referred to:</label>
                                    <input type="text" class="form-control" id="referredTo">
                                </div>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">Create Acknowledgement</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <?php include APPROOT . "/counselor/partials/html.footer.php"; ?>


    <script>
        $(document).ready(function () {
            async function fetchAllReferrals() {
                try {

                    const res = await fetch("<?php echo BASE_URL; ?>/api/referrals/read-all-referrals-on-counselor.php");
                    const data = await res.json();
                    if (!res.ok) throw new Error("Failed to fetch referrals");

                    $("#referral-table").empty();

                    if (data.length > 0) {
                        data.forEach((referral, index) => {
                            const row = `
                                <tr>
                                    <td class="align-middle text-center">${index + 1}</td>
                                    <td class="align-middle text-start">${referral.first_name} ${referral.middle_name}. ${referral.last_name}</td></td>
                                    <td class="align-middle text-start">${referral.level}</td></td>
                                    <td class="align-middle text-start">${referral.reasons}</td></td>
                                    <td class="align-middle text-start">${referral.REFERRED_BY}</td></td>
                                    <td class="align-middle text-start">
                                        ${new Date(referral.date_submitted).toLocaleDateString("en-US")}
                                    </td>
                                    <td class="align-middle text-center">
                                       <button type="button" class="btn btn-${referral.status === 1 ? 'secondary' : 'success'} btn-sm btn-approve" 
                                            style='font-size: 15px;' title='Approval'
                                            data-id="${referral.id}"
                                            ${referral.status === 1 ? 'disabled' : ''}
                                       >
                                           <i class="fas ${referral.status === 0 ? 'fa-thumbs-up' : 'fa-thumbs-down'} mx-2"></i>
                                        </button>
                                        <a href="<?php echo BASE_URL; ?>/counselor/pages/acknowledgements/acknowledgement.php.php?id=${referral.id}" 
                                            class="btn btn-primary btn-sm" style='font-size: 15px;' title='Print'>
                                           <i class="fas fa-eye mx-1"></i>
                                        </a>
                                       <button type="button" 
                                            class="btn btn-secondary btn-sm btn-acknowledgement ${referral.has_acknowledge === 1 ? 'disabled' : ''}"
                                            ${referral.has_acknowledge === 1 ? 'disabled' : ''}
                                            style='font-size: 15px;' 
                                            title='Acknowledgement' 
                                            data-id="${referral.id}">
                                            <i class="fas fa-clipboard-check mx-1"></i>
                                        </button>
                                    </td>
                                </tr>
                            `;
                            $("#referral-table").append(row);
                        })
                    } else {
                        const row = `
                            <tr>
                                <td class="align-middle text-center" colspan="6">No Available Referrals</td>
                            </tr>
                        `;
                        $("#referral-table").append(row);
                    }
                } catch (error) {
                    console.error(error);
                    throw error;
                }
            }

            function formatDate(date) {
                return new Date(date).toLocaleDateString("en-US", {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
            }

            function getCheckedCaseStatus() {
                const selected = [];
                $(".case-status:checked").each(function () {
                    selected.push($(this).val());
                });
                return selected;
            }


            $("#referral-table").on("click", ".btn-acknowledgement", function (e) {
                e.preventDefault();

                const id = $(this).data("id");

                Swal.fire({
                    title: "Create Acknowledgement?",
                    text: "Proceed with creating the acknowledgement?",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonText: "Yes, Continue",
                    cancelButtonText: "No, Cancel",
                    allowOutsideClick: false
                }).then(async (result) => {

                    if (!result.isConfirmed) return;

                    try {
                        const res = await fetch(`<?php echo BASE_URL; ?>/api/referrals/read-referral-acknowledgement.php?id=${id}`);
                        const data = await res.json();

                        console.log(data)

                        if (!res.ok) throw new Error("Failed to fetch referral");

                        $("#acknowledgement-modal #referral-id").val(data.id || null);
                        $("#acknowledgement-modal #referred-to").text(data.REFERRED_BY || null);
                        $("#acknowledgement-modal #designation-department").text(data.designation || null);
                        $("#acknowledgement-modal #student-name").text(data.STUDENT_NAME || null);
                        $("#acknowledgement-modal #date-submitted").text(formatDate(data.date_submitted));

                        $("#acknowledgement-modal").modal("show");

                    } catch (error) {
                        console.error(error);
                        throw error;
                    }

                });
            });


            $("#acknowledgement-form").on("submit", async function (e) {
                e.preventDefault();

                const caseStatus = getCheckedCaseStatus();
                const followUps = $("#followUps").val();
                const referredTo = $("#referredTo").val();
                const referralId = $("#referral-id").val();

                try {
                    const res = await fetch("<?php echo BASE_URL; ?>/api/referrals/acknowledgement.php", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json"
                        },
                        body: JSON.stringify({
                            case_status: caseStatus,
                            follow_ups: followUps,
                            referred_to: referredTo,
                            referral_id: referralId
                        })
                    })

                    const data = await res.json();
                    if (!res.ok) {
                        toastr.error(data.message, "Error");
                        return;
                    };

                    toastr.success(data.message, "Success");
                    $("#acknowledgement-form")[0].reset();
                    $("#acknowledgement-modal").modal("hide");
                } catch (error) {
                    console.error(error);
                    throw error;
                }
            })

            // APPROVAL BUTTON EVENT
            $("#referral-table").on("click", ".btn-approve", function (e) {
                e.preventDefault();

                const id = $(this).data("id");

                Swal.fire({
                    title: "Approve Referral?",
                    text: "Are you sure you want to approve this referral?",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonColor: "#28a745",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, Approve"
                }).then(async (result) => {

                    if (!result.isConfirmed) return;

                    try {
                        const res = await fetch("<?php echo BASE_URL; ?>/api/referrals/referral-approval.php", {
                            method: "PUT",
                            headers: {
                                "Content-Type": "application/json"
                            },
                            body: JSON.stringify({
                                id: id
                            })
                        });

                        const data = await res.json();

                        if (!res.ok) {
                            Swal.fire("Error", data.message, "error");
                            return;
                        }

                        toastr.success(data.message, "Success");

                        fetchAllReferrals();

                    } catch (error) {
                        console.error(error);
                        Swal.fire("Error", "Something went wrong.", "error");
                    }

                });
            });


            fetchAllReferrals();

            setInterval(() => {
                fetchAllReferrals();
            }, 3000);
        })
    </script>

</body>

</html>