<div class="form-section">
    <div class="section-title mb-3">VIII. NARRATIVES</div>

    <input type="hidden" name="student_id" value="<?php echo $student['id']; ?>">

    <div class="row">
        <div class="col-12 mb-3">
            <label for="plans" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                What is/are your plan/s after graduation? <span class="text-danger font-weight-bold">*</span>
            </label>
            <textarea class="form-control" rows="2" name="plans" id="plans"><?php echo htmlspecialchars($student['plans'] ?? ''); ?></textarea>
        </div>

        <div class="col-12 mb-2">
            <label for="future" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                How do you see yourself 10 years from now? <span class="text-danger font-weight-bold">*</span>
            </label>
            <textarea class="form-control" rows="2" name="future" id="future"><?php echo htmlspecialchars($student['future'] ?? ''); ?></textarea>
        </div>
    </div>
</div>