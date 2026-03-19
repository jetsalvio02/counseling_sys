<?php
include_once("script.php");
?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Inventory</title>
    <?php include_once("../partials/html.head.php"); ?>
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        <?php include_once("../partials/navbar.php"); ?>
        <?php include_once("../partials/sidebar.php"); ?>


        <div class="content-wrapper pt-3">
            <section class="content">
                <div class="container-fluid">
                    <form action="<?php echo BASE_URL; ?>/student-inventory/script.php" method="POST">
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <h5 class='card-header'>New Student</h5>
                                    <div class="card-body border m-4 rounded shadow-sm">
                                        <div class="text-h6 mb-3 bg-primary w-100 py-2 pl-2 rounded-sm">I. Personal Data</div>
                                        <div class="row">
                                            <div class="col-4 mb-3">
                                                <label class="form-label">Student Name</label>
                                                <input type="text" class="form-control" name="fullname" />
                                            </div>
                                            <div class="col-4 mb-3">
                                                <label class="form-label">Age</label>
                                                <input type="number" class="form-control" name="age" />
                                            </div>
                                            <div class="col-4 mb-3">
                                                <div class="form-group">
                                                    <label class="form-label">Sex</label>
                                                    <select class="form-control select2" style="width: 100%; " name="sex">
                                                        <option selected="selected">Select</option>
                                                        <option value="male">Male</option>
                                                        <option value="female">Female</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-4 mb-3">
                                                <label class="form-label">Religion</label>
                                                <input type="text" class="form-control" name="religion" />
                                            </div>

                                            <div class="col-4 mb-3">
                                                <label class="form-label">Nickname</label>
                                                <input type="text" class="form-control" name="nickname" />
                                            </div>

                                            <div class="col-4 mb-3">
                                                <label for="phone" class="form-label">Contact Number</label>
                                                <input type="number" id="phone" class="form-control" name="contactNumber" />
                                            </div>

                                            <div class="col-6 mb-3">
                                                <label class="form-label">Facebook Account</label>
                                                <input type="text" class="form-control" name="fbAccount" />
                                            </div>

                                            <div class="col-6 mb-3">
                                                <label class="form-label">Date of Birth</label>
                                                <input type="date" class="form-control" name="dob" />
                                            </div>

                                            <div class="col-6 mb-3">
                                                <label class="form-label">Birthplace</label>
                                                <input type="text" class="form-control" name="birthPlace" />
                                            </div>

                                            <div class="col-6 mb-3">
                                                <label class="form-label">Present Address</label>
                                                <input type="text" class="form-control" name="presentAddress" />
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card-body border m-4 rounded shadow-sm">
                                        <div class="text-h6 mb-3 bg-primary w-100 py-2 pl-2 rounded-sm">II. Family Background</div>
                                        <div class="row">
                                            <div class="col-5 mb-3">
                                                <label class="form-label">Father' s Name</label>
                                                <input type="text" class="form-control" name="fatherName" />
                                            </div>
                                            <div class="col-5 mb-3">
                                                <label class="form-label">Age</label>
                                                <input type="number" class="form-control" name="fatherAge" />
                                            </div>
                                            <div class="col-2 d-flex align-items-center mt-3">
                                                <div class="icheck-primary d-inline">
                                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary1" name="fatherStatus" value="Living">
                                                    <label for="checkboxPrimary1">
                                                        Living
                                                    </label>
                                                </div>

                                                <div class="icheck-primary d-inline ml-3">
                                                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary2" name="fatherStatus" value="Deceased">
                                                    <label for="checkboxPrimary2">
                                                        Deceased
                                                    </label>
                                                </div>
                                            </div>

                                            <div class="col-6 mb-3">
                                                <label class="form-label">Occupation</label>
                                                <input type="text" class="form-control" name="fatherOccupation" />
                                            </div>

                                            <div class="col-6 mb-3">
                                                <label class="form-label">Workplace</label>
                                                <input type="text" class="form-control" name="fatherWorkplace"
                                                    placeholder="Just write N/A(not applicable)" />
                                            </div>

                                            <div class="col-6 mb-3">
                                                <label class="form-label">Highest Educational Attainment</label>
                                                <input type="text" class="form-control" name="fatherEduAtt" />
                                            </div>


                                            <div class="col-6 mb-3">
                                                <label for="phone" class="form-label">Contact#</label>
                                                <input type="number" id="phoneNumber" name="phoneNumber" class="form-control" />
                                            </div>

                                            <div class="col-12 border border-dark mb-4"></div>

                                            <div class="col-5 mb-3">
                                                <label class="form-label">Mother' s Name</label>
                                                <input type="text" class="form-control" name="motherName" />
                                            </div>
                                            <div class="col-5 mb-3">
                                                <label class="form-label">Age</label>
                                                <input type="number" class="form-control" name="fatherAge" />
                                            </div>
                                            <div class="col-2 d-flex align-items-center mt-3">
                                                <div class="icheck-primary d-inline ">
                                                    <input type="checkbox" id="checkboxPrimary3" name="motherStatus" value="Living">
                                                    <label for="checkboxPrimary3">
                                                        Living
                                                    </label>
                                                </div>

                                                <div class="icheck-primary d-inline ml-3">
                                                    <input type="checkbox" id="checkboxPrimary4" name="motherStatus" value="Deceased">
                                                    <label for="checkboxPrimary4">
                                                        Deceased
                                                    </label>
                                                </div>
                                            </div>

                                            <div class="col-6 mb-3">
                                                <label class="form-label">Occupation</label>
                                                <input type="text" class="form-control" name="motherOccupation" />
                                            </div>

                                            <div class="col-6 mb-3">
                                                <label class="form-label">Workplace</label>
                                                <input type="text" class="form-control" name="motherWorkplace"
                                                    placeholder="Just write N/A(not applicable)" />
                                            </div>

                                            <div class="col-6 mb-3">
                                                <label class="form-label">Highest Educational Attainment</label>
                                                <input type="text" class="form-control" name="motherEduAtt" />
                                            </div>


                                            <div class="col-6 mb-3">
                                                <label for="phone" class="form-label">Contact#</label>
                                                <input type="number" id="phone" name="phone" class="form-control" />
                                            </div>

                                            <div class="col-12 border border-dark mb-4"></div>

                                            <div class="col-6 mb-3">
                                                <label class="form-label">Estimated Monthly Income</label>
                                                <input type="number" class="form-control" name="monthlyIncome" />
                                            </div>
                                        </div>
                                        <div class="">
                                            <span class="fs-4"><b>Check which of the following are applicable:</b></span>
                                        </div>
                                        <div class="row mt-0">
                                            <div class="col-4 d-flex flex-column mt-3">
                                                <div class="icheck-primary d-inline">
                                                    <input type="checkbox" name="choices[]" id="checkboxPrimary5" name="parentStatus"
                                                        value="Parents living together">
                                                    <label for="checkboxPrimary5">
                                                        Parents living together
                                                    </label>
                                                </div>

                                                <div class="icheck-primary d-inline">
                                                    <input type="checkbox" id="checkboxPrimary6" name="parentStatus" value="Parent separated">
                                                    <label for="checkboxPrimary6">Parent separated</label>
                                                </div>

                                                <div>
                                                    <div class="icheck-primary d-inline">
                                                        <input type="checkbox" id="checkboxPrimary7" name="parentStatus" value="Parents Working Abroad">
                                                        <label for="checkboxPrimary7">Parents Working Abroad</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-4 d-flex flex-column mt-3">
                                                <div class="icheck-primary d-inline">
                                                    <input type="checkbox" id="checkboxPrimary8" name="parentStatus" value="Father re-married">
                                                    <label for="checkboxPrimary8">
                                                        Father re-married
                                                    </label>
                                                </div>

                                                <div class="icheck-primary d-inline">
                                                    <input type="checkbox" id="checkboxPrimary9" name="parentStatus" value="Mother re-married">
                                                    <label for="checkboxPrimary9"> Mother re-married
                                                    </label>
                                                </div>
                                                <div class="icheck-primary d-inline">
                                                    <input type="checkbox" id="checkboxPrimary10" name="parentStatus" value="Single Parent">
                                                    <label for="checkboxPrimary10"> Single Parent
                                                    </label>
                                                </div>
                                            </div>

                                            <div class="col-4 d-flex flex-column mt-3">
                                                <div class="icheck-primary d-inline">
                                                    <input type="checkbox" id="checkboxPrimary11" name="parentStatus" value="Widow">
                                                    <label for="checkboxPrimary11">
                                                        Widow
                                                    </label>
                                                </div>

                                                <div class="icheck-primary d-inline">
                                                    <input type="checkbox" id="checkboxPrimary12" name="parentStatus" value="N/A">
                                                    <label for="checkboxPrimary12"> N/A </label>
                                                </div>

                                            </div>
                                        </div>

                                    </div>

                                    <div class="card-body">
                                        <button type="submit" name="btn-submit" class=" btn btn-primary">Submit</button>
                                    </div>
                                </div>
                            </div>
                    </form>
                </div>
            </section>
        </div>
    </div>

    <?php include_once("../partials/footer.html.php"); ?>

    <script>
        $('.status-checkbox').on('change', function() {
            $('.status-checkbox').not(this).prop('checked', false);
        });
    </script>

</body>

</html>