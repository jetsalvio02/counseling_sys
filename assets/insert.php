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

        <div class="preloader flex-column justify-content-center align-items-center">
            <img class="animation__shake" src="<?php echo BASE_URL; ?>assets/dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
        </div>

        <?php include_once("../partials/navbar.php"); ?>
        <?php include_once("../partials/sidebar.php"); ?>

        <div class="content-wrapper pt-3">
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <h5 class='card-header'>Student Data</h5>
                                <div class="card-body border m-4 rounded">
                                    <form action="<?php echo BASE_URL; ?>counseling/script.php" method="POST">
                                        <div class="row">
                                            <div class="mb-3 col-4">
                                                <label for="wholeName" class="form-label">Name</label>
                                                <input type="text" class="form-control" id="wholeName" name="wholeName">
                                            </div>
                                            <div class="mb-3 col-4">
                                                <label for="gradeLevel" class="form-label">Grade Level and Section</label>
                                                <input type="text" class="form-control" id="gradeLevel" name="gradeLevel">
                                            </div>
                                            <div class="col-4 mb-3">
                                                <label for="birthday" class="form-label">Birthday</label>
                                                <input type="date" class="form-control" id="birthday" name="birthday">
                                            </div>
                                            <div class="col-2 mb-3">
                                                <label for="age" class="form-label">Age</label>
                                                <input type="number" class="form-control" id="age" name="age">
                                            </div>

                                            <div class="col-2 mb-3">
                                                <label for="birthOrder" class="form-label">Birth Order</label>
                                                <input type="text" class="form-control" id="birthOrder" name="birthOrder">
                                            </div>
                                            <div class="col-4 mb-3">
                                                <label for="address" class="form-label">Address</label>
                                                <input type="text" class="form-control" id="address" name="address">
                                            </div>
                                            <div class="col-4 mb-3">
                                                <label for="contact" class="form-label">Contact Number</label>
                                                <input type="text" class="form-control" id="contact" name="contact">
                                            </div>
                                            <div class="col-4 mb-3">
                                                <label for="email" class="form-label">Email Address</label>
                                                <input type="email" class="form-control" id="email" name="email">
                                            </div>
                                            <div class="col-4 mb-3">
                                                <label class="form-label">Gender</label>
                                                <select class="form-control" id="gender" name="gender">
                                                    <option value="">Select Gender</option>
                                                    <option value="Male">Male</option>
                                                    <option value="Female">Female</option>
                                                </select>
                                            </div>
                                            <div class="col-4 mb-3">
                                                <label class="form-label">Nationality</label>
                                                <select class="form-control" id="nationality" name="nationality">
                                                    <option value="">Select Nationality</option>
                                                    <option value="Filipino">Filipino</option>
                                                    <option value="Foreigner">Foreigner</option>
                                                </select>
                                            </div>
                                            <div class="mb-3 col-4">
                                                <label for="religion" class="form-label">Religion</label>
                                                <input type="text" class="form-control" id="religion" name="religion">
                                            </div>

                                            <div class="col-4 mb-3">
                                                <label for="residence" class="form-label">Who are you staying with?</label>
                                                <select class="form-control" id="residence" name="residence">
                                                    <option value="">Select Residence</option>
                                                    <option value="Parents">Parents</option>
                                                    <option value="Own Family">Own Family</option>
                                                    <option value="Relatives">Relatives</option>
                                                    <option value="Alone/Dorm">Alone/Dorm</option>
                                                </select>
                                            </div>

                                            <div class="text-h6 mb-3 bg-primary w-100 py-2 pl-2 rounded-sm">II. Family Background</div>
                                            <div class="card-body border m-4 rounded">
                                                <div class="row">
                                                    <div class="col-6 mb-3">
                                                        <label class="form-label">Father's Name</label>
                                                        <input type="text" class="form-control" name="fatherName" />
                                                    </div>
                                                    <div class="col-6 mb-3">
                                                        <label class="form-label">Age</label>
                                                        <input type="number" class="form-control" name="fatherAge" />
                                                    </div>

                                                    <div class="col-6 mb-3">
                                                        <label class="form-label">Occupation</label>
                                                        <input type="text" class="form-control" name="fatherOccupation" />
                                                    </div>

                                                    <div class="col-6 mb-3">
                                                        <label for="phone" class="form-label">Contact#</label>
                                                        <input type="number" id="phone" name="phone" class="form-control" />
                                                    </div>

                                                    <div class="col-12 border border-dark mb-4"></div>

                                                    <div class="col-6 mb-3">
                                                        <label class="form-label">Mother's Name</label>
                                                        <input type="text" class="form-control" name="motherName" />
                                                    </div>
                                                    <div class="col-6 mb-3">
                                                        <label class="form-label">Age</label>
                                                        <input type="number" class="form-control" name="motherAge" />
                                                    </div>

                                                    <div class="col-6 mb-3">
                                                        <label class="form-label">Occupation</label>
                                                        <input type="text" class="form-control" name="motherOccupation" />
                                                    </div>
                                                    <div class="col-6 mb-3">
                                                        <label for="contactNum" class="form-label">Contact#</label>
                                                        <input type="number" id="contactNum" name="contactNum" class="form-control" />
                                                    </div>

                                                    <div class="col-12 border border-dark mb-4"></div>

                                                    <div class="col-4 mb-3">
                                                        <label for="familyIncome" class="form-label">Monthly Family Income: (Combined)</label>
                                                        <select class="form-control" id="familyIncome" name="familyIncome">
                                                            <option value="0">Select</option>
                                                            <option value="Below P10,000">Below P10,000</option>
                                                            <option value="P10,000 - P20,000">P10,000 - P20,000</option>
                                                            <option value="P20,000 - P30,000">P20,000 - P30,000</option>
                                                            <option value="Above P30,000">Above P30,000</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="row mt-0">
                                                    <div class="col-4 d-flex flex-column mt-3">
                                                        <div class="icheck-primary d-inline">
                                                            <input type="checkbox" name="choices[]" id="checkboxPrimary5" value="Parents living together">
                                                            <label for="checkboxPrimary5">Married and living together</label>
                                                        </div>

                                                        <div class="icheck-primary d-inline">
                                                            <input type="checkbox" id="checkboxPrimary6" value="Parent separated" name="choices[]">
                                                            <label for="checkboxPrimary6">Married but separated</label>
                                                        </div>

                                                        <div class="icheck-primary d-inline">
                                                            <input type="checkbox" id="checkboxPrimary7" value="Parents Working Abroad" name="choices[]">
                                                            <label for="checkboxPrimary7">Both with other partners</label>
                                                        </div>
                                                    </div>

                                                    <div class="col-4 d-flex flex-column mt-3">
                                                        <div class="icheck-primary d-inline">
                                                            <input type="checkbox" id="checkboxPrimary8" name="choices[]">
                                                            <label for="checkboxPrimary8">Father/Mother with another partner</label>
                                                        </div>

                                                        <div class="icheck-primary d-inline">
                                                            <input type="checkbox" id="checkboxPrimary9" name="choices[]">
                                                            <label for="checkboxPrimary9">Both without parents</label>
                                                        </div>

                                                        <div class="icheck-primary d-inline">
                                                            <input type="checkbox" id="checkboxPrimary10" name="choices[]">
                                                            <label for="checkboxPrimary10">Not married</label>
                                                        </div>
                                                    </div>

                                                    <div class="col-4 mb-3 d-flex align-items-center">
                                                        <div class="form-group ">
                                                            <label class="form-label">Deceased, pls. specify</label>
                                                            <select class="form-control select2" name="parentStatus">
                                                                <option selected="selected">Select</option>
                                                                <option value="father">Father</option>
                                                                <option value="mother">Mother</option>

                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="icheck-primary d-inline ml-2">
                                                        <input type="checkbox" id="checkboxPrimary12" name="choices[]">
                                                        <label for="checkboxPrimary12">N/A</label>
                                                    </div>

                                                </div>
                                            </div>

                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label">Parents Signiture Over Printed Name</label>
                                                <input type="text" class="form-control" name="signiture" />
                                            </div>

                                            <div class="col-md-6">
                                                <label for="dateTime" class="form-label">Date and Time</label>
                                                <input type="datetime-local" class="form-control" id="dateTime" name="dateTime">
                                            </div>
                                        </div>


                                        <div class="card-body">
                                            <button type="submit" name="btn-submit" class=" btn btn-primary">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <?php include_once("../partials/footer.html.php"); ?>
</body>

</html>