<?php
$home_terms = json_decode($student['home_terms'], true);
$school_terms = json_decode($student['school_terms'], true);
?>
<div class="form-section" id="social_relationship">
    <div class="section-title mb-3">VI. SOCIAL RELATIONSHIPS DATA</div>

    <p class="text-left mt-2" style="font-size: 18px;">
        Please select any of the items that apply to you in terms of relationship with others:
    </p>
    <div class="row">
        <div class="col-12 mb-3">
            <label for="home_terms" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                At home: <span class="text-danger font-weight-bold">*</span>
            </label>
            <select class="select2" name="home_terms" id="home_terms" multiple="multiple" data-placeholder="Select option" style="width: 100%;">
                <option value="discusses problem with father" <?php echo in_array("discusses problem with father", $home_terms) ? 'selected' : ''; ?>>discusses problem with father</option>
                <option value="enjoys the company of siblings" <?php echo in_array("enjoys the company of siblings", $home_terms) ? 'selected' : ''; ?>>enjoys the company of siblings</option>
                <option value="helping in household chores voluntarily" <?php echo in_array("helping in household chores voluntarily", $home_terms) ? 'selected' : ''; ?>>helping in household chores voluntarily</option>
                <option value="demanding" <?php echo in_array("demanding", $home_terms) ? 'selected' : ''; ?>>demanding</option>
                <option value="prefers to be left alone" <?php echo in_array("prefers to be left alone", $home_terms) ? 'selected' : ''; ?>>prefers to be left alone</option>
                <option value="difficult to deal with" <?php echo in_array("difficult to deal with", $home_terms) ? 'selected' : ''; ?>>difficult to deal with</option>
                <option value="discusses problem with mother" <?php echo in_array("discusses problem with mother", $home_terms) ? 'selected' : ''; ?>>discusses problem with mother</option>
                <option value="enjoys family outings/affairs" <?php echo in_array("enjoys family outings/affairs", $home_terms) ? 'selected' : ''; ?>>enjoys family outings/affairs</option>
                <option value="generous with his/her things" <?php echo in_array("generous with his/her things", $home_terms) ? 'selected' : ''; ?>>generous with his/her things</option>
                <option value="goes only with familiar people" <?php echo in_array("goes only with familiar people", $home_terms) ? 'selected' : ''; ?>>goes only with familiar people</option>
                <option value="often fights with people in the house" <?php echo in_array("often fights with people in the house", $home_terms) ? 'selected' : ''; ?>>often fights with people in the house</option>
                <option value="always had conflict with other siblings" <?php echo in_array("always had conflict with other siblings", $home_terms) ? 'selected' : ''; ?>>always had conflict with other siblings</option>
                <option value="NA" <?php echo in_array("NA", $home_terms) ? 'selected' : ''; ?>>NA</option>
            </select>
        </div>
    </div>

    <div class="row">
        <div class="col-12 mb-2">
            <label for="school_terms" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                At school: <span class="text-danger font-weight-bold">*</span>
            </label>
            <select class="select2" id="school_terms" name="school_terms" multiple="multiple"
                data-placeholder="Select option" style="width: 100%;">
                <option value="would rather be a follower" <?php echo in_array("would rather be a follower", $school_terms) ? 'selected' : ''; ?>>would rather be a follower</option>
                <option value="friendly with people in school" <?php echo in_array("friendly with people in school", $school_terms) ? 'selected' : ''; ?>>friendly with people in school</option>
                <option value="enjoy the company of classmates" <?php echo in_array("enjoy the company of classmates", $school_terms) ? 'selected' : ''; ?>>enjoy the company of classmates</option>
                <option value="would rather be alone" <?php echo in_array("would rather be alone", $school_terms) ? 'selected' : ''; ?>>would rather be alone</option>
                <option value="interested in class activities" <?php echo in_array("interested in class activities", $school_terms) ? 'selected' : ''; ?>>interested in class activities</option>
                <option value="always in trouble with classmates" <?php echo in_array("always in trouble with classmates", $school_terms) ? 'selected' : ''; ?>>always in trouble with classmates</option>
                <option value="NA" <?php echo in_array("NA", $school_terms) ? 'selected' : ''; ?>>NA</option>
            </select>
        </div>
    </div>
</div>