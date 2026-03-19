<div class="form-section">
    <div class="section-title mb-3">VII. AREAS OF CONCERN</div>

    <div class="row">
        <div class="col-12 mb-2">
            <label for="areas_concerns" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                In what areas of concern do you want the guidance office to help you? <span class="text-danger font-weight-bold">*</span>
            </label>
            <select name="areas_concerns" id="areas_concerns" class="form-control">
                <option value="" selected>Select option</option>
                <option value="Personality Development">Personality Development</option>
                <option value="Family Relationships">Family Relationships</option>
                <option value="Social Relationships">Social Relationships</option>
                <option value="Academic Development">Academic Development</option>
                <option value="others">others</option>
            </select>

            <div class="input-group d-none" id="otherAreasConcernDiv">
                <input type="text" class="form-control" name="otherAreasConcern" id="otherAreasConcern"
                    placeholder="Please specify">
                <div class="input-group-append" id="closeOtherAreasConcern" style="cursor: pointer;">
                    <span class="input-group-text text-secondary">
                        <i class="fas fa-window-close "></i>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>