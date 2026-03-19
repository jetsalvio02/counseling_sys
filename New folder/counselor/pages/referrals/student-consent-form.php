<?php
require_once dirname(dirname(__DIR__)) . "/../config/db.php";
require_once dirname(dirname(__DIR__)) . "/../config/constants.php";
require_once dirname(dirname(__DIR__)) . "/../config/helper.php";

// Check if the referral ID is present in the URL
if (!isset($_GET['id'])) {
    die("<h3 style='color:red;'>Invalid referral ID.</h3>");
}

if (isset($_GET['autoprint']) && $_GET['autoprint'] === 'true') {
    echo "<script>window.onload = function() { window.print(); }</script>";
}

$id = intval($_GET['id']);

try {
    // Fetch referral record from database
    $stmt = $conn->prepare("SELECT referrals.id, CONCAT(referrals.grade, '-', referrals.level) AS GRADE_LEVEL, 
    personal_data.age, family_background.birth_order, personal_data.present_address, personal_data.contact_no, personal_data.sex, 
    referrals.reasons, referrals.initial_actions, referrals.student_agreement, referrals.guardian_name, personal_data.dob,
    referrals.guardian_contact_no, referrals.designation, referrals.contact_no, referrals.date_submitted, referrals.student_id, 
    student_inventory.personal_id, personal_data.religion, family_background.living_with, family_background.mother_name, family_background.mother_age,
    family_background.mother_occupation, family_background.mother_contact_no, family_background.monthly_income, family_background.parent_status,
    personal_data.full_name AS STUDENT_NAME, referrals.reffered_by, users.full_name AS REFERRED_BY, family_background.father_name,  
    family_background.father_age, family_background.father_occupation, family_background.father_contact_no,
    student_data.email, student_data.nationality
    FROM referrals
    LEFT JOIN student_inventory ON referrals.student_id = student_inventory.id
    LEFT JOIN personal_data ON student_inventory.personal_id = personal_data.id
    LEFT JOIN family_background ON student_inventory.family_background_id = family_background.id
    LEFT JOIN users ON referrals.reffered_by = users.user_id
    LEFT JOIN student_data ON student_inventory.id = student_data.student_id
    WHERE referrals.id = ?
    ORDER BY referrals.date_created DESC");
    $stmt->execute([$id]);
    $referral = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$referral) {
        die("<h3 style='color:red;'>Referral not found.</h3>");
    }
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Counselee's Data Form</title>
    <?php include APPROOT . "/counselor/partials/html.head.php"; ?>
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
        }
    </style>

</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <?php include APPROOT . "/counselor/partials/navbar.php"; ?>
    <?php include APPROOT . "/counselor/partials/sidebar.php"; ?>
    <div class="wrapper">
        <div class="content-wrapper">
            <section class="content pt-3">
                <div class="container-fluid">
                    <div>
                        <?php if (empty($referral['email']) || empty($referral['nationality'])): ?>
                            <div class="alert alert-warning mt-2 d-print-none">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                <strong>Missing Information:</strong> Email or Nationality is not provided.
                                <button type="button" class="btn btn-sm btn-primary ml-3" data-toggle="modal" data-target="#addStudentDataModal">
                                    <i class="fas fa-plus mr-1"></i> Add Now
                                </button>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info mt-2 d-print-none">
                                <i class="fas fa-user-edit mr-2"></i>
                                <strong>Student Data Available:</strong> You can update the student’s email or nationality.
                                <button type="button" class="btn btn-sm btn-success ml-3" data-toggle="modal" data-target="#addStudentDataModal">
                                    <i class="fas fa-edit mr-1"></i> Edit Info
                                </button>
                            </div>
                        <?php endif; ?>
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

                        <div class="form-title">CONSENT FORM</div>

                        <div class="section-title">PERSONAL INFORMATION</div>

                        <div class="two-column">
                            <div>
                                <div class="column-header"><strong>Student Information</strong></div>

                                <div class="form-row">
                                    <div class="form-field">
                                        <label>Name:</label>
                                        <div><?php echo htmlspecialchars($referral['STUDENT_NAME']); ?></div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-field">
                                        <label>Grade Level and Section:</label>
                                        <div><?php echo htmlspecialchars($referral['GRADE_LEVEL']); ?></div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-field">
                                        <label>Birthday:</label>
                                        <div><?php echo htmlspecialchars($referral['dob']); ?></div>
                                        <span class="date-format">(Year/Day/Month)</span>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-field">
                                        <label>Age:</label>
                                        <div><?php echo htmlspecialchars($referral['age']); ?></div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-field">
                                        <label>Birth Order:</label>
                                        <div><?php echo htmlspecialchars($referral['birth_order']); ?></div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-field">
                                        <label>Address:</label>
                                        <div><?php echo htmlspecialchars($referral['present_address']); ?></div>
                                    </div>
                                </div>

                            </div>

                            <div class="" style="margin-top: 30px;">
                                <div class="form-row">
                                    <div class="form-field">
                                        <label>Contact Number:</label>
                                        <div><?php echo htmlspecialchars($referral['contact_no']); ?></div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-field">
                                        <label>Email Address:</label>
                                        <div>
                                            <?php
                                            if (!empty($referral['email'])) {
                                                echo htmlspecialchars($referral['email']);
                                            } else {
                                                echo '<span class="text-muted">Not provided</span>';
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>


                                <div class="form-row">
                                    <div class="form-field">
                                        <label>Gender:</label>
                                        <div><?php echo htmlspecialchars($referral['sex']); ?></div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-field">
                                        <label>Nationality:</label>
                                        <div>
                                            <?php
                                            if (!empty($referral['nationality'])) {
                                                echo htmlspecialchars($referral['nationality']);
                                            } else {
                                                echo '<span class="text-muted">Not provided</span>';
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-field">
                                        <label>Religion:</label>
                                        <div><?php echo htmlspecialchars($referral['religion']); ?></div>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-field">
                                        <label>Who are you staying with?</label>
                                        <div><?php echo htmlspecialchars($referral['living_with']); ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <center>
                            <div class="section-title" style="margin-top: 1px;">FAMILY BACKGROUND</div>
                        </center>


                        <div class="two-column">
                            <div>
                                <div class="column-header"><strong>Father</strong></div>
                                <div class="form-row">
                                    <div class="form-field">
                                        <label>Name:</label>
                                        <div class=""><?php echo htmlspecialchars($referral['father_name']); ?></div>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-field">
                                        <label>Age:</label>
                                        <div class=""><?php echo htmlspecialchars($referral['father_age']); ?></div>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-field">
                                        <label>Occupation:</label>
                                        <div class=""><?php echo htmlspecialchars($referral['father_occupation']); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-field">
                                        <label>Contact Number:</label>
                                        <div class=""><?php echo htmlspecialchars($referral['father_contact_no']); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="column-header"><strong>Mother</strong></div>
                                <div class="form-row">
                                    <div class="form-field">
                                        <label>Name:</label>
                                        <div class=""><?php echo htmlspecialchars($referral['mother_name']); ?></div>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-field">
                                        <label>Age:</label>
                                        <div class=""><?php echo htmlspecialchars($referral['mother_age']); ?></div>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-field">
                                        <label>Occupation:</label>
                                        <div class=""><?php echo htmlspecialchars($referral['mother_occupation']); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-field">
                                        <label>Contact Number:</label>
                                        <div class=""><?php echo htmlspecialchars($referral['mother_contact_no']); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="two-column" style="margin-top: 20px;">
                            <div>
                                <div class="column-header"><strong>Family Financial Information</strong></div>

                                <div class="form-row">
                                    <div class="form-field">
                                        <label>Monthly Family Income (Combined):</label>
                                        <div><?php echo htmlspecialchars($referral['monthly_income']); ?></div>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <div class="column-header"><strong>Parent’s Relationship Status</strong></div>

                                <div class="form-row">
                                    <div class="form-field">
                                        <?php
                                        $parentStatus = $referral['parent_status'];
                                        if (!empty($parentStatus)) {
                                            $statuses = json_decode($parentStatus, true);
                                            if (is_array($statuses)) {
                                                $parentStatus = implode(', ', $statuses);
                                            }
                                        }
                                        ?>
                                        <div><?php echo htmlspecialchars($parentStatus); ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="responsibilities">
                            <strong>You are responsible for:</strong>
                            <ul>
                                <li>Treating the guidance and counseling office personnel with respect and
                                    consideration.</li>
                                <li>Maintaining the confidentiality of others in group counseling sessions (if
                                    applicable).</li>
                                <li>Helping to make your counseling experience meaningful; and</li>
                                <li>Letting us know immediately about any concern(s) you may have with our service.</li>
                            </ul>
                        </div>

                        <div class="agreement">
                            <strong>By signing this</strong>, I have read, understood and agreed to the provisions of
                            this Statement of
                            Confidentiality of the Guidance and Counseling Office.
                        </div>

                        <div class="signature-section" style="margin-bottom: 100px;">
                            <div class="signature-field" style="flex: 2;">
                                <div class="signature-line"><?php echo htmlspecialchars($referral['guardian_name']); ?>
                                </div>
                                <div class="signature-label">PARENT'S SIGNATURE OVER PRINTED NAME</div>
                            </div>
                            <div style="width: 30px;"></div>
                            <div class="signature-field" style="flex: 1;">
                                <div class="signature-line"></div>
                                <div class="signature-label">DATE and TIME</div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <?php include APPROOT . "/counselor/partials/html.footer.php"; ?>
</body>

<!-- Add this modal before the closing </body> tag in student-consent-form.php -->

<!-- Modal for Adding Nationality and Email -->
<div class="modal fade" id="addStudentDataModal" tabindex="-1" role="dialog" aria-labelledby="addStudentDataModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="addStudentDataModalLabel">
                    <i class="fas fa-user-plus mr-2"></i>Add Student Data
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addStudentDataForm">
                <div class="modal-body">
                    <input type="hidden" id="student_id" name="student_id" value="<?php echo htmlspecialchars($referral['student_id']); ?>">

                    <div class="form-group">
                        <label for="email">Email Address <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter email address" required>
                        <small class="form-text text-muted">Please enter a valid email address</small>
                    </div>

                    <div class="form-group">
                        <label for="nationality">Nationality <span class="text-danger">*</span></label>
                        <select class="form-control" id="nationality" name="nationality" required>
                            <option value="">-- Select Nationality --</option>
                            <option value="Filipino">Filipino</option>
                            <option value="American">American</option>
                            <option value="Chinese">Chinese</option>
                            <option value="Japanese">Japanese</option>
                            <option value="Korean">Korean</option>
                            <option value="Indian">Indian</option>
                            <option value="British">British</option>
                            <option value="Australian">Australian</option>
                            <option value="Canadian">Canadian</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="form-group" id="otherNationalityGroup" style="display: none;">
                        <label for="other_nationality">Specify Nationality <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="other_nationality" name="other_nationality" placeholder="Enter nationality">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i>Save Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Show/hide other nationality input
        $('#nationality').on('change', function() {
            if ($(this).val() === 'Other') {
                $('#otherNationalityGroup').show();
                $('#other_nationality').prop('required', true);
            } else {
                $('#otherNationalityGroup').hide();
                $('#other_nationality').prop('required', false);
            }
        });

        // Auto open modal if email or nationality is missing
        <?php if (empty($referral['email']) || empty($referral['nationality'])): ?>
            $('#addStudentDataModal').modal('show');
        <?php endif; ?>

        // Prefill modal when editing existing data
        $('#addStudentDataModal').on('show.bs.modal', function() {
            const email = "<?php echo htmlspecialchars($referral['email'] ?? ''); ?>";
            const nationality = "<?php echo htmlspecialchars($referral['nationality'] ?? ''); ?>";

            $('#email').val(email);
            $('#nationality').val(nationality);

            if (nationality === 'Other' || (nationality && !$('#nationality option[value="' + nationality + '"]').length)) {
                $('#nationality').val('Other');
                $('#otherNationalityGroup').show();
                $('#other_nationality').val(nationality);
                $('#other_nationality').prop('required', true);
            } else {
                $('#otherNationalityGroup').hide();
                $('#other_nationality').prop('required', false);
                $('#other_nationality').val('');
            }
        });


        // Handle form submission
        $('#addStudentDataForm').on('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            // If "Other" is selected, use the custom nationality
            if ($('#nationality').val() === 'Other') {
                formData.set('nationality', $('#other_nationality').val());
            }

            $.ajax({
                url: '<?php echo BASE_URL; ?>/api/student-data/insert-student-data.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // Show success message
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: 'Student data has been added successfully',
                            timer: 2000,
                            showConfirmButton: false
                        });

                        // Close modal and reset form
                        $('#addStudentDataModal').modal('hide');
                        $('#addStudentDataForm')[0].reset();

                        // Reload page to show updated data
                        setTimeout(function() {
                            location.reload();
                        }, 2000);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: response.message || 'Failed to add student data'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'An error occurred while adding student data'
                    });
                }
            });
        });
    });
</script>

</html>