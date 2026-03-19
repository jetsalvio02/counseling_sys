<div id="personal-family-part" class="content" role="tabpanel" aria-labelledby="personal-family-part-trigger">
    <div class="card-body border m-4 rounded shadow-sm">
        <div class="text-h6 mb-3 bg-primary w-100 py-2 pl-2 rounded-sm">I. Personal Data</div>
        <div class="row">

            <div class="col-4 mb-3">
                <label class="form-label" for="fullname">Student Name</label>
                <input type="text" class="form-control" id="fullname" name="fullname" value="<?php echo $personal_data["fullname"]; ?>">
            </div>

            <div class="col-4 mb-3">
                <label class="form-label" for="age">Age</label>
                <input type="number" class="form-control" id="age" name="age" value="<?php echo $personal_data["age"]; ?>">
            </div>

            <div class="col-4 mb-3">
                <div class="form-group">
                    <label class="form-label" for="sex">Sex</label>
                    <select class="form-control select2" style="width: 100%;" name="sex" id="sex">
                        <option selected>Select</option>
                        <option value="male" <?php echo $personal_data['sex'] == 'male' ? 'selected' : ''; ?>>Male</option>
                        <option value="female" <?php echo $personal_data['sex'] == 'female' ? 'selected' : ''; ?>>Female</option>
                    </select>
                </div>
            </div>

            <div class="col-4 mb-3">
                <label class="form-label" for="religion">Religion</label>
                <input type="text" class="form-control" id="religion" name="religion" value="<?php echo $personal_data["religion"]; ?>" />
            </div>

            <div class="col-4 mb-3">
                <label class="form-label" for="nickname">Nickname</label>
                <input type="text" class="form-control" id="nickname" name="nickname" value="<?php echo $personal_data["nickname"]; ?>" />
            </div>


            <div class="col-4 mb-3">
                <label for="studentContact" class="form-label">Contact Number</label>
                <input type="number" id="studentContact" class="form-control" name="studentContact" value="<?php echo $personal_data["studentContact"] ?? ""; ?>" />
            </div>

            <div class="col-6 mb-3">
                <label class="form-label" for="fbAccount">Facebook Account</label>
                <input type="text" class="form-control" id="fbAccount" name="fbAccount" value="<?php echo $personal_data["fbAccount"]; ?>" />
            </div>

            <div class="col-6 mb-3">
                <label class="form-label" for="dob">Date of Birth</label>
                <input type="date" class="form-control" id="dob" name="dob" value="<?php echo $personal_data["dob"]; ?>" />
            </div>

            <div class="col-6 mb-3">
                <label class="form-label" for="birthPlace">Birthplace</label>
                <input type="text" class="form-control" id="birthPlace" name="birthPlace" value="<?php echo $personal_data["birthPlace"]; ?>" />
            </div>

            <div class="col-6 mb-3">
                <label class="form-label" for="presentAddress">Present Address</label>
                <input type="text" class="form-control" id="presentAddress" name="presentAddress" value="<?php echo $personal_data["presentAddress"]; ?>" />
            </div>

        </div>
    </div>

    <div class="card-body border m-4 rounded shadow-sm">
        <div class="text-h6 mb-3 bg-primary w-100 py-2 pl-2 rounded-sm">II. Family Background</div>
        <div class="row">

            <div class="col-5 mb-3">
                <label class="form-label" for="fatherName">Father's Name</label>
                <input type="text" class="form-control" id="fatherName" name="fatherName" value="<?php echo $family_background["fatherName"]; ?>" />
            </div>

            <div class="col-5 mb-3">
                <label class="form-label" for="fatherAge">Age</label>
                <input type="number" class="form-control" id="fatherAge" name="fatherAge" value="<?php echo $family_background["fatherAge"]; ?>" />
            </div>

            <div class="col-2 d-flex align-items-center mt-3">
                <div class="icheck-primary d-inline">
                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary1" name="fatherStatus" value="Living"
                        <?php echo $family_background["fatherStatus"] == "Living" ? 'checked' : '';  ?>>
                    <label for="checkboxPrimary1">Living</label>
                </div>
                <div class="icheck-primary d-inline ml-3">
                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary2" name="fatherStatus" value="Deceased"
                        <?php echo $family_background["fatherStatus"] == "Deceased" ? 'checked' : '';  ?>>
                    <label for="checkboxPrimary2">Deceased</label>
                </div>
            </div>

            <div class="col-6 mb-3">
                <label class="form-label" for="fatherOccupation">Occupation</label>
                <input type="text" class="form-control" name="fatherOccupation" id="fatherOccupation" value="<?php echo $family_background["fatherOccupation"]; ?> " />
            </div>

            <div class=" col-6 mb-3">
                <label class="form-label" for="fatherWorkplace">Workplace</label>
                <input type="text" class="form-control" id="fatherWorkplace" name="fatherWorkplace" placeholder="Just write N/A(not applicable)"
                    value="<?php echo $family_background["fatherWorkplace"]; ?> " />
            </div>

            <div class="col-6 mb-3">
                <label class="form-label" for="fatherEduAtt">Highest Educational Attainment</label>
                <input type="text" class="form-control" id="fatherEduAtt" name="fatherEduAtt" value="<?php echo $family_background["fatherEduAtt"]; ?> " />
            </div>

            <div class="col-6 mb-3">
                <label for="fatherContact" class="form-label">Contact#</label>
                <input type="number" id="fatherContact" name="fatherContact" class="form-control"
                    value="<?php echo $family_background["fatherContact"]; ?>" />
            </div>

            <div class="col-12 border border-dark mb-4"></div>

            <div class="col-5 mb-3">
                <label for="motherName" class="form-label">Mother's Name</label>
                <input type="text" class="form-control" name="motherName" id="motherName"
                    value="<?php echo $family_background["motherName"]; ?>" />
            </div>
            <div class="col-5 mb-3">
                <label for="motherAge" class="form-label">Age</label>
                <input type="number" class="form-control" name="motherAge" id="motherAge"
                    value="<?php echo $family_background["motherAge"]; ?>" />
            </div>

            <div class="col-2 d-flex align-items-center mt-3">
                <div class="icheck-primary d-inline">
                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary3" name="motherStatus" value="Living"
                        <?php echo $family_background["motherStatus"] == "Living" ? 'checked' : '';  ?>>
                    <label for="checkboxPrimary3">Living</label>
                </div>
                <div class="icheck-primary d-inline ml-3">
                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary4" name="motherStatus" value="Deceased"
                        <?php echo $family_background["motherStatus"] == "Deceased" ? 'checked' : '';  ?>>
                    <label for="checkboxPrimary4">Deceased</label>
                </div>
            </div>
            <div class="col-6 mb-3">
                <label for="motherOccupation" class="form-label">Occupation</label>
                <input type="text" class="form-control" name="motherOccupation" id="motherOccupation"
                    value="<?php echo $family_background["motherOccupation"]; ?>" />
            </div>

            <div class="col-6 mb-3">
                <label for="motherWorkplace" class="form-label">Workplace</label>
                <input type="text" class="form-control" name="motherWorkplace" id="motherWorkplace" placeholder="Just write N/A(not applicable)"
                    value="<?php echo $family_background["motherWorkplace"]; ?>" />
            </div>

            <div class="col-6 mb-3">
                <label for="motherEduAtt" class="form-label">Highest Educational Attainment</label>
                <input type="text" class="form-control" name="motherEduAtt" id="motherEduAtt"
                    value="<?php echo $family_background["motherEduAtt"]; ?>" />
            </div>

            <div class="col-6 mb-3">
                <label for="motherContact" class="form-label">Contact#</label>
                <input type="number" id="motherContact" name="motherContact" class="form-control"
                    value="<?php echo $family_background["motherContact"]; ?>" />
            </div>

            <div class="col-12 border border-dark mt-4"></div>

            <div class="col-6 mb-3">
                <label for="monthlyIncome" class="form-label">Estimated Monthly Income</label>
                <input type="number" class="form-control" name="monthlyIncome" id="monthlyIncome"
                    value="<?php echo $family_background["monthlyIncome"]; ?>" />
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-12 mt-3">
                <p class="text-bold">Check which of the following are applicable:</p>
                <div class="d-flex flex-wrap align-items-center">
                    <div class="icheck-primary mr-4 mb-2">
                        <input type="checkbox" class="status-checkbox" id="checkboxPrimary5" name="parentStatus[]" value="Parents living together"
                            <?php echo in_array("Parents living together", $family_background["parentStatus"]) ? 'checked' : '';  ?>>
                        <label for="checkboxPrimary5">Parents living together</label>
                    </div>
                    <div class="icheck-primary mr-4 mb-2">
                        <input type="checkbox" class="status-checkbox" id="checkboxPrimary6" name="parentStatus[]" value="Parent separated"
                            <?php echo $family_background["parentStatus"][0] == "Parent separated" ? 'checked' : '';  ?>>
                        <label for="checkboxPrimary6">Parent Separated</label>
                    </div>
                    <div class="icheck-primary mr-4 mb-2">
                        <input type="checkbox" class="status-checkbox" id="checkboxPrimary7" name="parentStatus[]" value="Parents Working Abroad"
                            <?php echo $family_background["parentStatus"][0] == "Parents Working Abroad" ? 'checked' : '';  ?>>
                        <label for="checkboxPrimary7">Parents Working Abroad</label>
                    </div>
                    <div class="icheck-primary mr-4 mb-2">
                        <input type="checkbox" class="status-checkbox" id="checkboxPrimary8" name="parentStatus[]" value="Father re-married"
                            <?php echo $family_background["parentStatus"][0] == "Father re-married" ? 'checked' : '';  ?>>
                        <label for="checkboxPrimary8">Father re-married</label>
                    </div>
                    <div class="icheck-primary mr-4 mb-2">
                        <input type="checkbox" class="status-checkbox" id="checkboxPrimary9" name="parentStatus[]" value="Mother re-married"
                            <?php echo $family_background["parentStatus"][0] == "Mother re-married" ? 'checked' : '';  ?>>
                        <label for="checkboxPrimary9">Mother re-married</label>
                    </div>
                    <div class="icheck-primary mr-4 mb-2">
                        <input type="checkbox" class="status-checkbox" id="checkboxPrimary10" name="parentStatus[]" value="Single Parent"
                            <?php echo $family_background["parentStatus"][0] == "Single Parent" ? 'checked' : '';  ?>>
                        <label for="checkboxPrimary10">Single Parent</label>
                    </div>
                    <div class="icheck-primary mr-4 mb-2">
                        <input type="checkbox" class="status-checkbox" id="checkboxPrimary11" name="parentStatus[]" value="Widow"
                            <?php echo in_array("Widow", $family_background["parentStatus"]) ? 'checked' : '';  ?>>
                        <label for="checkboxPrimary11">Widow</label>
                    </div>
                    <div class="icheck-primary mr-4 mb-2">
                        <input type="checkbox" class="status-checkbox" id="checkboxPrimary12" name="parentStatus[]" value="NA"
                            <?php echo in_array("NA", $family_background["parentStatus"]) ? 'checked' : '';  ?>>
                        <label for="checkboxPrimary12">N/A</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-12 mt-3">
                <p class="text-bold">You are living with whom now?</p>
                <div class="d-flex flex-wrap align-items-center">
                    <div class="icheck-primary mr-4">
                        <input type="checkbox" class="status-checkbox" id="checkboxPrimary13" name="livingWith[]" value="Parents"
                            <?php echo in_array("Parents", $family_background["livingWith"]) ? 'checked' : ''; ?>>
                        <label for="checkboxPrimary13">Parents</label>
                    </div>
                    <div class="icheck-primary mr-4">
                        <input type="checkbox" class="status-checkbox" id="checkboxPrimary14" name="livingWith[]" value="Father only"
                            <?php echo in_array("Father only", $family_background["livingWith"]) ? 'checked' : ''; ?>>
                        <label for="checkboxPrimary14">Father Only</label>
                    </div>
                    <div class="icheck-primary mr-4">
                        <input type="checkbox" class="status-checkbox" id="checkboxPrimary15" name="livingWith[]" value="Mother only"
                            <?php echo in_array("Mother only", $family_background["livingWith"]) ? 'checked' : ''; ?>>
                        <label for="checkboxPrimary15">Mother Only</label>
                    </div>
                    <div class="icheck-primary mr-4">
                        <input type="checkbox" class="status-checkbox" id="checkboxPrimary16" name="livingWith[]" value="Grandparents"
                            <?php echo in_array("Grandparents", $family_background["livingWith"]) ? 'checked' : ''; ?>>
                        <label for="checkboxPrimary16">Grandparents</label>
                    </div>
                    <div class="form-group row ml-3 mt-3 align-items-center">
                        <label for="Other" class="col-auto col-form-label pr-2">Others, specify:</label>
                        <div class="col">
                            <input type="text" class="form-control form-control-sm" id="livingWith" name="livingWith[]" placeholder="Enter Living with whom">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-6 mb-3 ">
                <label for="fatherAttitude" class="form-label">Describe your father's attitude and values</label>
                <textarea type="text" id="fatherPersonality" name="fatherPersonality" class="form-control" rows="3"><?php echo $family_background["fatherPersonality"]; ?></textarea>
            </div>

            <div class="col-6 mb-3">
                <label for="motherAttitude" class="form-label">Describe your mother's attitude and values</label>
                <textarea class="form-control" id="motherPersonality" name="motherPersonality" rows="3"><?php echo $family_background["motherPersonality"]; ?></textarea>
            </div>

            <div class="col-6 mb-3">
                <label for="familyMembers" class="form-label">Including yourself, how many children are there in your family?</label>
                <input type="text" id="familyMembers" name="familyMembers" class="form-control" value="<?php echo $family_background["familyMembers"]; ?>" />
            </div>

            <div class="col-6 mb-3">
                <label for="familyMembersStudying">How many are studying?</label>
                <input type="number" id="familyMembersStudying" name="familyMembersStudying" class="form-control" value="<?php echo $family_background["familyMembersStudying"]; ?>" />
            </div>

            <div class="row">
                <div class="d-flex align-items-center ml-3 mt-3">
                    <p class="text-bold mt-2">Birth Order</p><br>
                    <div class="d-flex flex-wrap align-items-center">
                        <div class="icheck-primary ml-2">
                            <input type="checkbox" class="status-checkbox" id="checkboxPrimary17" name="birthOrder" value="Eldest"
                                <?php echo $family_background["birthOrder"] == "Eldest" ? 'checked' : '';  ?>>
                            <label for="checkboxPrimary17">Eldest</label>
                        </div>
                        <div class="icheck-primary ml-2">
                            <input type="checkbox" class="status-checkbox" id="checkboxPrimary18" name="birthOrder" value="Second"
                                <?php echo $family_background["birthOrder"] == "Second" ? 'checked' : '';  ?>>
                            <label for="checkboxPrimary18">Second</label>
                        </div>
                        <div class="icheck-primary ml-2">
                            <input type="checkbox" class="status-checkbox" id="checkboxPrimary19" name="birthOrder" value="Youngest"
                                <?php echo $family_background["birthOrder"] == "Youngest" ? 'checked' : '';  ?>>
                            <label for="checkboxPrimary19">Youngest</label>
                        </div>
                        <div class="form-group row ml-3 mt-3 align-items-center">
                            <label for="birthOther" class="col-auto col-form-label pr-2">Others, specify:</label>
                            <div class="col">
                                <input type="text" class="form-control form-control-sm" id="birthOther" name="birthOrderOther" placeholder="Enter other birth order">
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-12 border border-dark mb-4"></div>

            <div class="col-6 mb-3">
                <label for="guardiansName" class="form-label">Guardian's Name</label>
                <input type="text" class="form-control" id="guardiansName" name="guardiansName"
                    value="<?php echo $family_background["guardiansName"]; ?>">
            </div>

            <div class="col-6 mb-3">
                <label for="guardianContact">Contact#</label>
                <input type="number" class="form-control" id="guardiansContact" name="guardiansContact"
                    value="<?php echo $family_background["guardiansContact"]; ?>">
            </div>

            <div class="col-6 mb-3">
                <label for="relationship">Relationship</label>
                <input type="text" class="form-control" id="relationship" name="relationship"
                    value="<?php echo $family_background["relationship"]; ?>">
            </div>

            <div class="col-6 mb-3">
                <label for="address">Address</label>
                <input type="text" class="form-control" id="address" name="address"
                    value="<?php echo $family_background["address"]; ?>">
            </div>

        </div>
        <button class="btn btn-primary float-right" type="button" onclick="stepper.next()">Next</button>
    </div>
</div>