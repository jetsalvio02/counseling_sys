<?php
$areas_concerns = json_decode($student['areas_concerns'], true);
?>
<div class="form-section">
    <div class="section-title mb-3">VII. AREAS OF CONCERN</div>

    <div class="row">
        <div class="col-12 mb-2">
            <label for="areas_concerns" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                In what areas of concern do you want the guidance office to help you? <span class="text-danger font-weight-bold">*</span>
            </label>
            <select name="areas_concerns" id="areas_concerns" class="form-control">
                <option value="Personality Development" <?= ($student['areas_concerns'] == 'Personality Development') ? 'selected' : '' ?>>Personality Development</option>
                <option value="Family Relationships" <?= ($student['areas_concerns'] == 'Family Relationships') ? 'selected' : '' ?>>Family Relationships</option>
                <option value="Social Relationships" <?= ($student['areas_concerns'] == 'Social Relationships') ? 'selected' : '' ?>>Social Relationships</option>
                <option value="Academic Development" <?= ($student['areas_concerns'] == 'Academic Development') ? 'selected' : '' ?>>Academic Development</option>
                <option value="others" <?= ($student['areas_concerns'] == 'others') ? 'selected' : '' ?>>Others</option>
            </select>

            <div class="input-group d-none" id="otherAreasConcernDiv">
                <input type="text" class="form-control mt-2" name="areas_concerns_other" id="areas_concerns_other"
                    placeholder="Please specify"
                    value="<?= htmlspecialchars($student['areas_concerns_other'] ?? '') ?>"
                    style="display: none;">
                <div class="input-group-append" id="closeOtherAreasConcern" style="cursor: pointer;">
                    <span class="input-group-text text-secondary">
                        <i class="fas fa-window-close "></i>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const areaSelect = document.getElementById('areas_concerns');
    const otherInput = document.getElementById('areas_concerns_other');
    const otherDiv = document.getElementById('otherAreasConcernDiv'); // so you can unhide the wrapper too

    function toggleOtherField() {
        if (areaSelect.value === 'others') {
            otherDiv.classList.remove('d-none');
            otherInput.style.display = 'block';
        } else {
            otherDiv.classList.add('d-none');
            otherInput.style.display = 'none';
        }
    }

    // 1️⃣ Run this once when the page loads
    document.addEventListener('DOMContentLoaded', toggleOtherField);

    // 2️⃣ Also run it when the user changes the select
    areaSelect.addEventListener('change', toggleOtherField);
</script>