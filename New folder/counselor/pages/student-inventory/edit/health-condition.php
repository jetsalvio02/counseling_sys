<?php
// JSON
$allergies  = json_decode($student['allergies'], true);
$concerns = json_decode($student['concerns'], true);
$accidental = json_decode($student['accidental'], true);
?>
<div class="form-section" id="health_condition">
    <div class="section-title mb-3">IV. HEALTH CONDITION</div>

    <div class="row">
        <div class="col-12 mb-3">
            <label for="illnesses" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Do you have any of the following illnesses&#63, Please. Check those that have affected you for the past 5 years up to the present&#63 <span class="text-danger font-weight-bold">*</span>
            </label>
            <?php $illnesses = json_decode($student['illnesses'], true) ?>
            <select class="select2" id="illnesses" name="illnesses" multiple="multiple" data-placeholder="Select option" style="width: 100%;">
                <option value="Asthma" <?= in_array('Asthma', $illnesses) ? 'selected' : '' ?>>Asthma</option>
                <option value="Hearth Disease" <?= in_array('Hearth Disease', $illnesses) ? 'selected' : '' ?>>Heart Disease</option>
                <option value="Smallpox" <?= in_array('Smallpox', $illnesses) ? 'selected' : '' ?>>Smallpox</option>
                <option value="Typhoid Fever" <?= in_array('Typhoid Fever', $illnesses) ? 'selected' : '' ?>>Typhoid Fever</option>
                <option value="Hearing Defects" <?= in_array('Hearing Defects', $illnesses) ? 'selected' : '' ?>>Hearing Defects</option>
                <option value="Pneumonia" <?= in_array('Pneumonia', $illnesses) ? 'selected' : '' ?>>Pneumonia</option>
                <option value="Epilepsy" <?= in_array('Epilepsy', $illnesses) ? 'selected' : '' ?>>Epilepsy</option>
                <option value="Frequent Headaches" <?= in_array('Frequent Headaches', $illnesses) ? 'selected' : '' ?>>Frequent Headaches</option>
                <option value="Nervousness" <?= in_array('Nervousness', $illnesses) ? 'selected' : '' ?>>Nervousness</option>
                <option value="Diabetes" <?= in_array('Diabetes', $illnesses) ? 'selected' : '' ?>>Diabetes</option>
                <option value="Eye Defects" <?= in_array('Eye Defects', $illnesses) ? 'selected' : '' ?>>Eye Defects</option>
                <option value="NA" <?= in_array('NA', $illnesses) ? 'selected' : '' ?>>N/A</option>
            </select>
        </div>

        <div class="col-12 mb-3">
            <label for="allergies" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Do you have allergies (e.g. food, medicine, etc.)? Please specify. <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="allergies" name="allergies" value="<?php echo isset($allergies) ? implode(', ', $allergies) : ''; ?>" />
        </div>


        <div class="col-12 mb-3">
            <label for="concerns" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Do you have special needs and concerns (e.g. cannot read well, cannot comprehend well, etc.)? Please specify. <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="concerns" name="concerns" value="<?php echo isset($concerns) ? implode(', ', $concerns) : ''; ?>" />
        </div>

        <div class="col-12 mb-2">
            <label for="accidental" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Have you been involved in any serious accidental? If so, Please specify. <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="accidental" name="accidental" value="<?php echo isset($accidental) ? implode(', ', $accidental) : ''; ?>" />
        </div>
    </div>
</div>