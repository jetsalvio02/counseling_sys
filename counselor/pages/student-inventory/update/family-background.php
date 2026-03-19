<div class="form-section">
    <div class="section-title mb-3">II. FAMILY BACKGROUND</div>

    <div class="row">
        <div class="col-lg-5 col-12 mb-3">
            <label for="father-name" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Father's Name: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="father-name" placeholder="Just write NA" />
        </div>
        <div class="col-lg-2 col-12 mb-3">
            <label for="father_age" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Age: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="father-age" placeholder="Just write NA" />
        </div>
        <div class="col-lg-2 col-12 mb-3">
            <label for="father-status" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Status: <span class="text-danger font-weight-bold">*</span>
            </label>
            <select class="form-control" id="father-status">
                <option value="">Select status</option>
                <option value="Living">Living</option>
                <option value="Deceased">Deceased</option>
                <option value="NA">NA</option>
            </select>
        </div>

        <div class="col-lg-3 col-12 mb-3">
            <label for="father-occupation" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Occupation: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="father-occupation" placeholder="Just write NA" />
        </div>

        <div class="col-lg-4 col-12 mb-3">
            <label for="father-workplace" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Workplace: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type=" text" class="form-control" id="father-workplace" placeholder="Just write NA" />
        </div>

        <div class="col-lg-4 col-12 mb-3">
            <label for="father-edu-att" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Highest Educational Attainment: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="father-edu-att" placeholder="Just write NA" />
        </div>

        <div class="col-lg-4 col-12 mb-3">
            <label for="father-contact-no" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Contact #: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="father-contact-no" placeholder="Just write NA" />
        </div>
    </div>

    <hr class="border border-dark my-4" />

    <div class="row">
        <div class="col-lg-5 col-12 mb-3">
            <label for="mother-name" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Mother's Name: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="mother-name" placeholder="Just write NA" />
        </div>

        <div class="col-lg-2 col-12 mb-3">
            <label for="mother-age" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Age: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="mother-age" placeholder="Just write NA" />
        </div>

        <div class="col-lg-2 col-12 mb-3">
            <label for="mother-status" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Status: <span class="text-danger font-weight-bold">*</span>
            </label>
            <select class="form-control" id="mother-status">
                <option value="" selected>Select status</option>
                <option value="Living">Living</option>
                <option value="Deceased">Deceased</option>
                <option value="NA">NA</option>
            </select>
        </div>

        <div class="col-lg-3 col-12 mb-3">
            <label for="mother-occupation" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Occupation: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="mother-occupation" placeholder="Just write NA" />
        </div>

        <div class="col-lg-4 col-12 mb-2">
            <label for="mother-workplace" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Workplace: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="mother-workplace" placeholder="Just write NA" />
        </div>

        <div class="col-lg-4 col-12 mb-2">
            <label for="mother-edu-att" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Highest Educational Attainment: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="mother-edu-att"
                placeholder="Just write NA" />
        </div>

        <div class="col-lg-4 col-12 mb-2">
            <label for="mother-contact-no" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Contact #: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="mother-contact-no" placeholder="Just write NA" />
        </div>
    </div>

    <hr class="border border-dark my-4" />

    <div class="row">
        <div class="col-lg-6 col-12 mb-3">
            <label for="monthly-income" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Estimated Monthly Income: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="monthly-income" placeholder="Just write NA" />
        </div>

        <div class="col-lg-6 col-12 mb-3">
            <label for="parent-status" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Select which of the following are applicable: <span class="text-danger font-weight-bold">*</span>
            </label>
            <select class="form-control select2" name="parent_status[]" id="parent-status" multiple="multiple" style="width: 100%;">
                <option value="Parents living together">Parents living together</option>
                <option value="Parents Working Abroad">Parents Working Abroad</option>
                <option value="Separated">Separated</option>
                <option value="Father re-married">Father re-married</option>
                <option value="Mother re-married">Mother re-married</option>
                <option value="Single parent">Single parent</option>
                <option value="Widow">Widow</option>
                <option value="NA">NA</option>
            </select>
        </div>

        <div class="col-lg-6 col-12 mb-3">
            <label for="living-with" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                You are living with whom now? <span class="text-danger font-weight-bold">*</span>
            </label>
            <select class="form-control" id="living-with">
                <option value="" selected>Select options</option>
                <option value="Parents">Parents</option>
                <option value="Father only">Father only</option>
                <option value="Mother only">Mother only</option>
                <option value="Grandparents">Grandparents</option>
                <option value="other">Others (specify)</option>
            </select>

            <div class="input-group d-none" id="other-living-with-div">
                <input type="text" class="form-control" name="other-living-with" id="other-living-with"
                    placeholder="Please specify or Just write NA">
                <div class="input-group-append" id="close-other-living-with" style="cursor: pointer;" title="Cancel">
                    <span class="input-group-text text-secondary">
                        <i class="fas fa-window-close "></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-lg-6 col-12 mb-3">
            <label for="father-attitude-values" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Describe your father's attitude & values: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input class="form-control" id="father-attitude-values" placeholder="Just write NA" />
        </div>

        <div class="col-lg-6 col-12 mb-3">
            <label for="mother-attitude-values" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Describe your mother's attitude & values: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input class="form-control" id="mother-attitude-values" placeholder="Just write NA" />
        </div>

        <div class="col-lg-3 col-12 mb-3">
            <label for="family-members" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Number of children in family: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="family-members" placeholder="Just write NA" />
        </div>

        <div class="col-lg-3 col-12 mb-3">
            <label for="studying-members" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                How many are studying? <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="studying-members" placeholder="Just write NA" />
        </div>



        <div class="col-lg-6 col-12 mb-3">
            <label for="birth-order" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Birth Order: <span class="text-danger font-weight-bold">*</span>
            </label>
            <select class="form-control" name="birth-order" id="birth-order">
                <option value="" selected>Select options</option>
                <option value="Eldest">Eldest</option>
                <option value="Second">Second</option>
                <option value="Youngest">Youngest</option>
                <option value="other">Others (specify)</option>
            </select>

            <div class="input-group d-none" id="other-birth-order-div">
                <input type="text" class="form-control" name="other-birth-order" id="other-birth-order"
                    placeholder="Please specify or Just write NA">
                <div class="input-group-append" id="close-other-birth-order" style="cursor: pointer;" title="Cancel">
                    <span class="input-group-text text-secondary">
                        <i class="fas fa-window-close "></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-lg-6 col-12 mb-3">
            <label for="guardian-name" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Guardian's Name: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" placeholder="Just write NA" id="guardian-name" />
        </div>

        <div class="col-lg-4 col-12 mb-2">
            <label for="guardian-contact-no" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Contact #: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" placeholder="Just write NA" id="guardian-contact-no" />
        </div>
        <div class="col-lg-4 col-12 mb-2">
            <label for="relationship" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Relationship: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" placeholder="Just write NA" id="relationship" />
        </div>

        <div class="col-lg-4 col-12 mb-2">
            <label for="address" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Address: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" placeholder="Just write NA" id="address" />
        </div>
    </div>
</div>