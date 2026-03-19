<div id="personal-family-part" class="content" role="tabpanel" aria-labelledby="personal-family-part-trigger">
    <div class="card-body border m-4 rounded shadow-sm">
        <div class="text-h6 mb-3 bg-primary w-100 py-2 pl-2 rounded-sm">I. Personal Data</div>
        <div class="row">

            <div class="col-4 mb-3">
                <label class="form-label" for="fullname">Student Name <span class="text-danger">&#42;</span></label>
                <input type="text" class="form-control" id="fullname" name="fullname">
            </div>

            <div class="col-4 mb-3">
                <label class="form-label" for="age">Age <span class="text-danger">&#42;</span></label>
                <input type="number" class="form-control" id="age" name="age">
            </div>

            <div class="col-4 mb-3">
                <div class="form-group">
                    <label class="form-label" for="sex">Sex <span class="text-danger">&#42;</span></label>
                    <select class="form-control select2" style="width: 100%;" name="sex" id="sex">
                        <option selected="selected">Select</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                </div>
            </div>

            <div class="col-4 mb-3">
                <label class="form-label" for="religion">Religion</label>
                <input type="text" class="form-control" id="religion" name="religion" />
            </div>

            <div class="col-4 mb-3">
                <label class="form-label" for="nickname">Nickname</label>
                <input type="text" class="form-control" id="nickname" name="nickname" placeholder="Just write N/A(not applicable)" />
            </div>


            <div class="col-4 mb-3">
                <label for="studentContact" class="form-label">Contact Number</label>
                <input type="number" id="studentContact" class="form-control" name="studentContact" />
            </div>

            <div class="col-6 mb-3">
                <label class="form-label" for="fbAccount">Facebook Account</label>
                <input type="text" class="form-control" id="fbAccount" name="fbAccount" />
            </div>

            <div class="col-6 mb-3">
                <label class="form-label" for="dob">Date of Birth</label>
                <input type="date" class="form-control" id="dob" name="dob" />
            </div>

            <div class="col-6 mb-3">
                <label class="form-label" for="birthPlace">Birthplace</label>
                <input type="text" class="form-control" id="birthPlace" name="birthPlace" />
            </div>

            <div class="col-6 mb-3">
                <label class="form-label" for="presentAddress">Present Address</label>
                <input type="text" class="form-control" id="presentAddress" name="presentAddress" />
            </div>

        </div>
    </div>

    <div class="card-body border m-4 rounded shadow-sm">
        <div class="text-h6 mb-3 bg-primary w-100 py-2 pl-2 rounded-sm">II. Family Background</div>
        <div class="row">

            <div class="col-5 mb-3">
                <label class="form-label" for="fatherName">Father's Name</label>
                <input type="text" class="form-control" id="fatherName" name="fatherName" />
            </div>

            <div class="col-5 mb-3">
                <label class="form-label" for="fatherAge">Age</label>
                <input type="number" class="form-control" id="fatherAge" name="fatherAge" />
            </div>

            <div class="col-2 d-flex align-items-center mt-3">
                <div class="icheck-primary d-inline">
                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary1" name="fatherStatus" value="Living">
                    <label for="checkboxPrimary1">Living</label>
                </div>
                <div class="icheck-primary d-inline ml-3">
                    <input type="checkbox" class="status-checkbox" id="checkboxPrimary2" name="fatherStatus" value="Deceased">
                    <label for="checkboxPrimary2">Deceased</label>
                </div>
            </div>

            <div class="col-6 mb-3">
                <label class="form-label" for="fatherOccupation">Occupation</label>
                <input type="text" class="form-control" name="fatherOccupation" id="fatherOccupation" />
            </div>

            <div class="col-6 mb-3">
                <label class="form-label" for="fatherWorkplace">Workplace</label>
                <input type="text" class="form-control" id="fatherWorkplace" name="fatherWorkplace" placeholder="Just write N/A(not applicable)" />
            </div>

            <div class="col-6 mb-3">
                <label class="form-label" for="fatherEduAtt">Highest Educational Attainment</label>
                <input type="text" class="form-control" id="fatherEduAtt" name="fatherEduAtt" />
            </div>

            <div class="col-6 mb-3">
                <label for="fatherContact" class="form-label">Contact#</label>
                <input type="number" id="fatherContact" name="fatherContact" class="form-control" />
            </div>

            <div class="col-12 border border-dark mb-4"></div>

            <div class="col-5 mb-3">
                <label for="motherName" class="form-label">Mother's Name</label>
                <input type="text" class="form-control" name="motherName" id="motherName" />
            </div>
            <div class="col-5 mb-3">
                <label for="motherAge" class="form-label">Age</label>
                <input type="number" class="form-control" name="motherAge" id="motherAge" />
            </div>

            <div class="col-2 d-flex align-items-center mt-3">
                <div class="icheck-primary d-inline">
                    <input type="checkbox" id="checkboxPrimary3" name="motherStatus" value="Living">
                    <label for="checkboxPrimary3">Living</label>
                </div>
                <div class="icheck-primary d-inline ml-3">
                    <input type="checkbox" id="checkboxPrimary4" name="motherStatus" value="Deceased">
                    <label for="checkboxPrimary4">Deceased</label>
                </div>
            </div>

            <div class="col-6 mb-3">
                <label for="motherOccupation" class="form-label">Occupation</label>
                <input type="text" class="form-control" name="motherOccupation" id="motherOccupation" />
            </div>

            <div class="col-6 mb-3">
                <label for="motherWorkplace" class="form-label">Workplace</label>
                <input type="text" class="form-control" name="motherWorkplace" id="motherWorkplace" placeholder="Just write N/A(not applicable)" />
            </div>

            <div class="col-6 mb-3">
                <label for="motherEduAtt" class="form-label">Highest Educational Attainment</label>
                <input type="text" class="form-control" name="motherEduAtt" id="motherEduAtt" />
            </div>

            <div class="col-6 mb-3">
                <label for="motherContact" class="form-label">Contact#</label>
                <input type="number" id="motherContact" name="motherContact" class="form-control" />
            </div>

            <div class="col-12 border border-dark mt-4"></div>

            <div class="col-6 mb-3">
                <label for="monthlyIncome" class="form-label">Estimated Monthly Income</label>
                <input type="number" class="form-control" name="monthlyIncome" id="monthlyIncome" />
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-12 mt-3">
                <p class="text-bold">Check which of the following are applicable:</p>
                <div class="d-flex flex-wrap align-items-center">
                    <div class="icheck-primary mr-4 mb-2">
                        <input type="checkbox" class="status-checkbox" id="checkboxPrimary5" name="parentStatus[]" value="Parents living together">
                        <label for="checkboxPrimary5">Parents living together</label>
                    </div>
                    <div class="icheck-primary mr-4 mb-2">
                        <input type="checkbox" class="status-checkbox" id="checkboxPrimary6" name="parentStatus[]" value="Parent separated">
                        <label for="checkboxPrimary6">Parent Separated</label>
                    </div>
                    <div class="icheck-primary mr-4 mb-2">
                        <input type="checkbox" class="status-checkbox" id="checkboxPrimary7" name="parentStatus[]" value="Parents Working Abroad">
                        <label for="checkboxPrimary7">Parents Working Abroad</label>
                    </div>
                    <div class="icheck-primary mr-4 mb-2">
                        <input type="checkbox" class="status-checkbox" id="checkboxPrimary8" name="parentStatus[]" value="Father re-married">
                        <label for="checkboxPrimary8">Father re-married</label>
                    </div>
                    <div class="icheck-primary mr-4 mb-2">
                        <input type="checkbox" class="status-checkbox" id="checkboxPrimary9" name="parentStatus[]" value="Mother re-married">
                        <label for="checkboxPrimary9">Mother re-married</label>
                    </div>
                    <div class="icheck-primary mr-4 mb-2">
                        <input type="checkbox" class="status-checkbox" id="checkboxPrimary10" name="parentStatus[]" value="Single Parent">
                        <label for="checkboxPrimary10">Single Parent</label>
                    </div>
                    <div class="icheck-primary mr-4 mb-2">
                        <input type="checkbox" class="status-checkbox" id="checkboxPrimary11" name="parentStatus[]" value="Widow">
                        <label for="checkboxPrimary11">Widow</label>
                    </div>
                    <div class="icheck-primary mr-4 mb-2">
                        <input type="checkbox" class="status-checkbox" id="checkboxPrimary12" name="parentStatus[]" value="NA">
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
                        <input type="checkbox" class="status-checkbox" id="checkboxPrimary13" name="livingWith[]" value="Parents">
                        <label for="checkboxPrimary13">Parents</label>
                    </div>
                    <div class="icheck-primary mr-4">
                        <input type="checkbox" class="status-checkbox" id="checkboxPrimary14" name="livingWith[]" value="Father only">
                        <label for="checkboxPrimary14">Father Only</label>
                    </div>
                    <div class="icheck-primary mr-4">
                        <input type="checkbox" class="status-checkbox" id="checkboxPrimary15" name="livingWith[]" value="Mother only">
                        <label for="checkboxPrimary15">Mother Only</label>
                    </div>
                    <div class="icheck-primary mr-4">
                        <input type="checkbox" class="status-checkbox" id="checkboxPrimary16" name="livingWith[]" value="Grandparents">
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
                <textarea class="form-control" id="fatherPersonality" name="fatherPersonality" rows="3"></textarea>
            </div>

            <div class="col-6 mb-3">
                <label for="motherAttitude" class="form-label">Describe your mother's attitude and values</label>
                <textarea class="form-control" id="motherPersonality" name="motherPersonality" rows="3"></textarea>
            </div>

            <div class="col-6 mb-3">
                <label for="familyMembers" class="form-label">Including yourself, how many children are there in your family?</label>
                <input type="number" class="form-control" name="familyMembers" id="familyMembers" />
            </div>

            <div class="col-6 mb-3">
                <label for="familyMembersStudying">How many are studying?</label>
                <input type="number" id="familyMembersStudying" class="form-control" name="familyMembersStudying" />
            </div>

            <div class="row">
                <div class="d-flex align-items-center ml-3 mt-3">
                    <p class="text-bold mt-2">Birth Order</p><br>
                    <div class="d-flex flex-wrap align-items-center">
                        <div class="icheck-primary ml-2">
                            <input type="checkbox" class="status-checkbox" id="checkboxPrimary17" name="birthOrder" value="Eldest">
                            <label for="checkboxPrimary17">Eldest</label>
                        </div>
                        <div class="icheck-primary ml-2">
                            <input type="checkbox" class="status-checkbox" id="checkboxPrimary18" name="birthOrder" value="Second">
                            <label for="checkboxPrimary18">Second</label>
                        </div>
                        <div class="icheck-primary ml-2">
                            <input type="checkbox" class="status-checkbox" id="checkboxPrimary19" name="birthOrder" value="Youngest">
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
                <input type="text" class="form-control" id="guardiansName" name="guardiansName">
            </div>

            <div class="col-6 mb-3">
                <label for="guardianContact">Contact#</label>
                <input type="number" class="form-control" id="guardianContact" name="guardiansContact">
            </div>

            <div class="col-6 mb-3">
                <label for="relationship">Relationship</label>
                <input type="text" class="form-control" id="relationship" name="relationship">
            </div>

            <div class="col-6 mb-3">
                <label for="address">Address</label>
                <input type="text" class="form-control" id="address" name="address">
            </div>

        </div>
        <button class="btn btn-primary float-right" type="button" onclick="stepper.next()">Next</button>
    </div>
</div>