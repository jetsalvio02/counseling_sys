<div class="form-section">
    <div class="section-title mb-3">II. FAMILY BACKGROUND</div>

    <input type="hidden" name="student_id" value="<?php echo $student['id']; ?>">

    <div class="row">
        <div class="col-lg-5 col-12 mb-3">
            <label for="father_name" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Father's Name: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="father_name" name="father_name"
                placeholder="Just write NA" value="<?php echo $student['father_name'] ?>" />
        </div>
        <div class="col-lg-2 col-12 mb-3">
            <label for="father_age" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Age: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="father_age" name="father_age" placeholder="Just write NA" value="<?php echo $student['father_age'] ?>" />
        </div>
        <div class="col-lg-2 col-12 mb-3">
            <label for="father_status" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Status: <span class="text-danger font-weight-bold">*</span>
            </label>
            <select class="form-control" name="father_status" id="father_status">
                <option value="">Select status</option>
                <option value="Living" <?= ($student['father_status'] == 'Living') ? 'selected' : '' ?>>Living</option>
                <option value="Deceased" <?= ($student['father_status'] == 'Deceased') ? 'selected' : '' ?>>Deceased</option>
                <option value="NA" <?= ($student['father_status'] == 'NA') ? 'selected' : '' ?>>N/A</option>
            </select>
        </div>

        <div class="col-lg-3 col-12 mb-3">
            <label for="father_occupation" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Occupation: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" name="father_occupation" id="father_occupation"
                placeholder="Just write NA" value="<?php echo $student['father_occupation'] ?>" />
        </div>

        <div class="col-lg-4 col-12 mb-3">
            <label for="father_workplace" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Workplace: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type=" text" class="form-control" id="father_workplace" name="father_workplace"
                placeholder="Just write NA" value="<?php echo $student['father_workplace'] ?>" />
        </div>

        <div class="col-lg-4 col-12 mb-3">
            <label for="father_edu_att" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Highest Educational Attainment: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="father_edu_att" name="father_edu_att"
                placeholder="Just write NA" value="<?php echo $student['father_edu_att'] ?>" />
        </div>

        <div class="col-lg-4 col-12 mb-3">
            <label for="father_contact_no" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Contact #: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="father_contact_no" name="father_contact_no"
                placeholder="Just write NA" value="<?php echo $student['father_contact_no'] ?>" />
        </div>
    </div>

    <hr class="border border-dark my-4" />

    <div class="row">
        <div class="col-lg-5 col-12 mb-3">
            <label for="mother_name" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Mother's Name: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" name="mother_name" id="mother_name"
                placeholder="Just write NA" value="<?php echo $student['mother_name'] ?>" />
        </div>

        <div class="col-lg-2 col-12 mb-3">
            <label for="mother_age" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Age: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" name="mother_age" id="mother_age"
                placeholder="Just write NA" value="<?php echo $student['mother_age'] ?>" />
        </div>

        <div class="col-lg-2 col-12 mb-3">
            <label for="mother_status" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Status: <span class="text-danger font-weight-bold">*</span>
            </label>
            <select class="form-control" name="mother_status" id="mother_status">
                <option value="" selected>Select status</option>
                <option value="Living" <?= ($student['mother_status'] == 'Living') ? 'selected' : '' ?>>Living</option>
                <option value="Deceased" <?= ($student['mother_status'] == 'Deceased') ? 'selected' : '' ?>>Deceased</option>
                <option value="NA" <?= ($student['mother_status'] == 'NA') ? 'selected' : '' ?>>N/A</option>
            </select>
        </div>

        <div class="col-lg-3 col-12 mb-3">
            <label for="mother_occupation" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Occupation: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" name="mother_occupation" id="mother_occupation"
                placeholder="Just write NA" value="<?php echo $student['mother_occupation'] ?>" />
        </div>

        <div class="col-lg-4 col-12 mb-2">
            <label for="mother_workplace" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Workplace: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" name="mother_workplace" id="mother_workplace" placeholder="Just write NA" value="<?php echo $student['mother_workplace'] ?>" />
        </div>

        <div class="col-lg-4 col-12 mb-2">
            <label for="mother_edu_att" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Highest Educational Attainment: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" name="mother_edu_att" id="mother_edu_att"
                placeholder="Just write NA" value="<?php echo $student['mother_edu_att'] ?>" />
        </div>

        <div class="col-lg-4 col-12 mb-2">
            <label for="mother_contact_no" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Contact #: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="mother_contact_no" name="mother_contact_no"
                placeholder="Just write NA" value="<?php echo $student['mother_contact_no'] ?>" />
        </div>
    </div>

    <hr class="border border-dark my-4" />

    <div class="row">
        <div class="col-lg-6 mb-3">
            <label for="monthly_income" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Estimated Monthly Income: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" name="monthly_income" id="monthly_income"
                placeholder="Just write NA" value="<?php echo $student['monthly_income'] ?>" />
        </div>

        <div class="col-lg-6 mb-3">
            <label for="parent_status" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Select which of the following are applicable: <span class="text-danger font-weight-bold">*</span>
            </label>
            <?php
            // Example: stored value from database
            // $student['parent_status'] = "Parents working abroad,Separated";
            // $parentStatuses = explode(',', $student['parent_status']); // convert string to array
            $parentStatuses = json_decode($student['parent_status'], true);
            ?>
            <select class="select2 form-control" name="parent_status[]" id="parent_status" multiple="multiple"
                data-placeholder="Select option" style="width: 100%;">
                <option value="Parents living together" <?= in_array('Parents living together', $parentStatuses) ? 'selected' : '' ?>>Parents living together</option>
                <option value="Parents working abroad" <?= in_array('Parents working abroad', $parentStatuses) ? 'selected' : '' ?>>Parents working abroad</option>
                <option value="Separated" <?= in_array('Separated', $parentStatuses) ? 'selected' : '' ?>>Separated</option>
                <option value="Father re-married" <?= in_array('Father re-married', $parentStatuses) ? 'selected' : '' ?>>Father re-married</option>
                <option value="Mother re-married" <?= in_array('Mother re-married', $parentStatuses) ? 'selected' : '' ?>>Mother re-married</option>
                <option value="Single parent" <?= in_array('Single parent', $parentStatuses) ? 'selected' : '' ?>>Single parent</option>
                <option value="Widow" <?= in_array('Widow', $parentStatuses) ? 'selected' : '' ?>>Widow</option>
                <option value="NA" <?= in_array('NA', $parentStatuses) ? 'selected' : '' ?>>N/A</option>
            </select>

        </div>

        <div class="col-lg-6 col-12 mb-3">
            <label for="living_with" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                You are living with whom now? <span class="text-danger font-weight-bold">*</span>
            </label>
            <select class="form-control" name="living_with" id="living_with">
                <option value="" selected>Select options</option>
                <option value="Parents" <?= ($student['living_with'] == 'Parents') ? 'selected' : '' ?>>Parents</option>
                <option value="Father only" <?= ($student['living_with'] == 'Father only') ? 'selected' : '' ?>>Father only</option>
                <option value="Mother only" <?= ($student['living_with'] == 'Mother only') ? 'selected' : '' ?>>Mother only</option>
                <option value="Grandparents" <?= ($student['living_with'] == 'Grandparents') ? 'selected' : '' ?>>Grandparents</option>
                <option value="other" <?= ($student['living_with'] == 'other') ? 'selected' : '' ?>>Others (specify)</option>
            </select>

            <div class="input-group d-none" id="otherLivingWithDiv">
                <input type="text" class="form-control" name="otherLivingWith" id="otherLivingWith"
                    placeholder="Please specify or Just write NA" value="<?php echo $student['otherLivingWith'] ?>">
                <div class="input-group-append" id="closeOtherLivingWith" style="cursor: pointer;">
                    <span class="input-group-text text-secondary">
                        <i class="fas fa-window-close "></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-lg-6 col-12 mb-3">
            <label for="father_attitude_values" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Describe your father's attitude & values: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" name="father_attitude_values" id="father_attitude_values"
                placeholder="Just write NA" value="<?php echo $student['father_attitude_values'] ?>" />
        </div>

        <div class="col-lg-6 col-12 mb-3">
            <label for="mother_attitude_values" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Describe your mother's attitude & values: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="mother_attitude_values" name="mother_attitude_values"
                placeholder="Just write NA" value="<?php echo $student['mother_attitude_values'] ?>" />
        </div>

        <div class="col-lg-3 col-12 mb-3">
            <label for="family_members" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Number of children in family: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" name="family_members" id="family_members" placeholder="Just write NA" value="<?php echo $student['family_members'] ?>" />
        </div>

        <div class="col-lg-3 col-12 mb-3">
            <label for="studying_members" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                How many are studying? <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="studying_members" name="studying_members" placeholder="Just write NA" value="<?php echo $student['studying_members'] ?>" />
        </div>


        <div class="col-lg-6 col-12 mb-3">
            <label for="birth_order" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Birth Order: <span class="text-danger font-weight-bold">*</span>
            </label>
            <select class="form-control" name="birth_order" id="birth_order">
                <option value="" selected>Select options</option>
                <option value="Eldest" <?= ($student['birth_order'] == 'Eldest') ? 'selected' : '' ?>>Eldest</option>
                <option value="Second" <?= ($student['birth_order'] == 'Second') ? 'selected' : '' ?>>Second</option>
                <option value="Youngest" <?= ($student['birth_order'] == 'Youngest') ? 'selected' : '' ?>>Youngest</option>
                <option value="other" <?= ($student['birth_order'] == 'other') ? 'selected' : '' ?>>Others (specify)</option>
            </select>
        </div>

        <div class="col-lg-6 col-12 mb-3">
            <label for="guardian_name" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Guardian's Name: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" placeholder="Just write NA"
                id="guardian_name" name="guardian_name" value="<?php echo $student['guardian_name'] ?>" />
        </div>

        <div class="col-lg-4 col-12 mb-2">
            <label for="guardian_contact_no" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Contact #: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" placeholder="Just write NA"
                id="guardian_contact_no" name="guardian_contact_no" value="<?php echo $student['guardian_contact_no'] ?>" />
        </div>
        <div class="col-lg-4 col-12 mb-2">
            <label for="relationship" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Relationship: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" placeholder="Just write NA"
                id="relationship" name="relationship" value="<?php echo $student['relationship'] ?>" />
        </div>

        <div class="col-lg-4 col-12 mb-2">
            <label for="address" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Address: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" placeholder="Just write NA"
                id="address" name="address" value="<?php echo $student['address'] ?>" />
        </div>
    </div>
</div>