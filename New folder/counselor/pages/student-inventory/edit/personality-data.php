<?php
$personality = json_decode($student['personality'], true);
$things_like = json_decode($student['things_like'], true);
$things_hate = json_decode($student['things_hate'], true);
$free_time = json_decode($student['free_time'], true);
$talent_skills = json_decode($student['talent_skills'], true);
?>
<div class="form-section">
    <div class="section-title mb-3">V. PERSONALITY DATA</div>

    <div class="row">
        <div class="col-12 mb-3">
            <label for="personality" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Check those which you feel best describe your general personality make up: <span class="text-danger font-weight-bold">*</span>
            </label>
            <select class="select2" name="personality" id="personality" multiple="multiple"
                data-placeholder="Select option" style="width: 100%;">
                <option value="aggresive" <?= in_array('aggresive', $personality) ? 'selected' : '' ?>>Aggressive</option>
                <option value="confident" <?= in_array('confident', $personality) ? 'selected' : '' ?>>Confident</option>
                <option value="dull" <?= in_array('dull', $personality) ? 'selected' : '' ?>>Dull</option>
                <option value="feels inferior" <?= in_array('feels inferior', $personality) ? 'selected' : '' ?>>Feels inferior</option>
                <option value="irritable" <?= in_array('irritable', $personality) ? 'selected' : '' ?>>Irritable</option>
                <option value="lovable" <?= in_array('lovable', $personality) ? 'selected' : '' ?>>Lovable</option>
                <option value="optimistic" <?= in_array('optimistic', $personality) ? 'selected' : '' ?>>Optimistic</option>
                <option value="pessimistic" <?= in_array('pessimistic', $personality) ? 'selected' : '' ?>>Pessimistic</option>
                <option value="shy" <?= in_array('shy', $personality) ? 'selected' : '' ?>>Shy</option>
                <option value="talented" <?= in_array('talented', $personality) ? 'selected' : '' ?>>Talented</option>
                <option value="anxious" <?= in_array('anxious', $personality) ? 'selected' : '' ?>>Anxious</option>
                <option value="conscientious" <?= in_array('conscientious', $personality) ? 'selected' : '' ?>>Conscientious</option>
                <option value="easily confused" <?= in_array('easily confused', $personality) ? 'selected' : '' ?>>Easily confused</option>
                <option value="friendly" <?= in_array('friendly', $personality) ? 'selected' : '' ?>>Friendly</option>
                <option value="jealous" <?= in_array('jealous', $personality) ? 'selected' : '' ?>>Jealous</option>
                <option value="moody" <?= in_array('moody', $personality) ? 'selected' : '' ?>>Moody</option>
                <option value="passive" <?= in_array('passive', $personality) ? 'selected' : '' ?>>Passive</option>
                <option value="quiet" <?= in_array('quiet', $personality) ? 'selected' : '' ?>>Quiet</option>
                <option value="smart" <?= in_array('smart', $personality) ? 'selected' : '' ?>>Smart</option>
                <option value="talkative" <?= in_array('talkative', $personality) ? 'selected' : '' ?>>Talkative</option>
                <option value="calm" <?= in_array('calm', $personality) ? 'selected' : '' ?>>Calm</option>
                <option value="courteous" <?= in_array('courteous', $personality) ? 'selected' : '' ?>>Courteous</option>
                <option value="easily excited" <?= in_array('easily excited', $personality) ? 'selected' : '' ?>>Easily excited</option>
                <option value="honest" <?= in_array('honest', $personality) ? 'selected' : '' ?>>Honest</option>
                <option value="lacks motivation" <?= in_array('lacks motivation', $personality) ? 'selected' : '' ?>>Lacks motivation</option>
                <option value="neat" <?= in_array('neat', $personality) ? 'selected' : '' ?>>Neat</option>
                <option value="patient" <?= in_array('patient', $personality) ? 'selected' : '' ?>>Patient</option>
                <option value="sarcastic" <?= in_array('sarcastic', $personality) ? 'selected' : '' ?>>Sarcastic</option>
                <option value="stubborn" <?= in_array('stubborn', $personality) ? 'selected' : '' ?>>Stubborn</option>
                <option value="throughtful" <?= in_array('throughtful', $personality) ? 'selected' : '' ?>>Thoughtful</option>
                <option value="cheerful" <?= in_array('cheerful', $personality) ? 'selected' : '' ?>>Cheerful</option>
                <option value="depressed" <?= in_array('depressed', $personality) ? 'selected' : '' ?>>Depressed</option>
                <option value="easily tired" <?= in_array('easily tired', $personality) ? 'selected' : '' ?>>Easily tired</option>
                <option value="independent" <?= in_array('independent', $personality) ? 'selected' : '' ?>>Independent</option>
                <option value="lazy" <?= in_array('lazy', $personality) ? 'selected' : '' ?>>Lazy</option>
                <option value="nervous" <?= in_array('nervous', $personality) ? 'selected' : '' ?>>Nervous</option>
                <option value="persevering" <?= in_array('persevering', $personality) ? 'selected' : '' ?>>Persevering</option>
                <option value="sensitive" <?= in_array('sensitive', $personality) ? 'selected' : '' ?>>Sensitive</option>
                <option value="submissive" <?= in_array('submissive', $personality) ? 'selected' : '' ?>>Submissive</option>
                <option value="NA" <?= in_array('NA', $personality) ? 'selected' : '' ?>>N/A</option>
            </select>
        </div>

        <div class="col-12 mb-0">
            <p style="font-size: 18px;" class="mb-1">
                Write things about yourself <strong style="font-size: 18px; text-decoration: underline;">HONESTLY</strong>. Words, phrases, or
                sentences will do. Don't skip nor leave any blank.
            </p>
        </div>

        <div class="col-lg-6 col-12 mb-3">
            <label for="things_like" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                What are the things you like? <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="things_like" name="things_like" value="<?php echo isset($things_like) ? implode(', ', $things_like) : ''; ?>" />
        </div>

        <div class="col-lg-6 col-12 mb-3">
            <label for="things_hate" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                What are the things you hate? <span class="text-danger font-weight-bold">*</span>
            </label>
            <input class="form-control" type="text" id="things_hate" name="things_hate" value="<?php echo isset($things_hate) ? implode(', ', $things_hate) : ''; ?>">
        </div>

        <div class="col-lg-6 col-12 mb-2">
            <label for="free_time" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                What do you do during your free time? <span class="text-danger font-weight-bold">*</span>
            </label>
            <input class="form-control" type="text" id="free_time" name="free_time" value="<?php echo isset($free_time) ? implode(', ', $free_time) : ''; ?>">
        </div>

        <div class="col-lg-6 col-12 mb-2">
            <label for="talent_skills" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Talent/Skills <span class="text-danger font-weight-bold">*</span>
            </label>
            <input class="form-control" type="text" id="talent_skills" name="talent_skills" value="<?php echo isset($talent_skills) ? implode(', ', $talent_skills) : ''; ?>">
        </div>
    </div>
</div>