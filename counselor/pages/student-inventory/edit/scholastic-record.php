<?php
// JSON
$least_liked_subjects = json_decode($student['least_subjects'], true);
$best_liked_subjects = json_decode($student['best_subjects'], true);
$honors_or_awards = json_decode($student['prev_honor_award'], true);
?>

<div class="form-section" id="sholastic">
    <div class="section-title mb-3">III. SCHOLASTIC RECORD</div>

    <div class="row">
        <div class="col-12 mb-1">
            <p class="mb-1" style="font-size: 18px; font-weight: 600;">School Attended:</p>
        </div>
        <div class="col-lg-6 col-12 mb-3">
            <label for="grade_six" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Grade Six: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="grade_six" name="grade_six"
                placeholder="Just write NA" value="<?php echo $student['grade_six'] ?>" />
        </div>
        <div class="col-lg-6 col-12 mb-3">
            <label for="school_address" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                School Address: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="school_address" name="school_address"
                placeholder="Just write NA" value="<?php echo $student['school_address'] ?>" />
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 col-12 mb-3">
            <label for="current_school_address" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Current School Address: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="current_school_address" name="current_school_address"
                placeholder="Just write NA" value="<?php echo $student['current_school_address'] ?>" />
        </div>
        <div class="col-lg-6 col-12 mb-3">
            <label for="current_year_section" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Current Year and Section: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="current_year_section" name="current_year_section"
                placeholder="Just write NA" value="<?php echo $student['current_year_section'] ?>" />
        </div>
    </div>

    <div class="row">
        <div class="col-12 mb-1">
            <p class="mb-1" style="font-size: 18px; font-weight: 600;">(For Transferees Only)</p>
        </div>
        <div class="col-lg-6 col-12 mb-2">
            <label for="school_last_att" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                School last attended: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="school_last_att" name="school_last_att"
                placeholder="Just write NA" value="<?php echo $student['school_last_att'] ?>" />
        </div>
        <div class="col-lg-6 col-12 mb-2">
            <label for="school_last_address" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                School Address: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="school_last_address" name="school_last_address"
                placeholder="Just write NA" value="<?php echo $student['school_last_address'] ?>" />
        </div>
    </div>

    <hr class="border border-dark my-4" />

    <div class="row">
        <div class="col-lg-12 col-12 mb-3">
            <label for="prev_honor_award" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Honor/s or Award/s Received in your previous grade: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="prev_honor_award" name="prev_honor_award"
                placeholder="Just write NA" value="<?php echo isset($honors_or_awards) ? implode(', ', $honors_or_awards) : ''; ?>" />
        </div>

        <div class="col-lg-12 col-12 mb-3">
            <label for="best_subjects" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Best liked subject/s: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input class="form-control" name="best_subjects" id="best_subjects" placeholder="Just write NA" value="<?php echo isset($best_liked_subjects) ? implode(', ', $best_liked_subjects) : ''; ?>">
        </div>

        <div class="col-lg-12 col-12 mb-2">
            <label for="least_subjects" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Least liked subject/s: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input class="form-control" name="least_subjects" id="least_subjects" placeholder="Just write NA" value="<?php echo isset($least_liked_subjects) ? implode(', ', $least_liked_subjects) : ''; ?>">
        </div>
    </div>
</div>