<?php $isPrintMode = isset($_GET['print']) && $_GET['print'] == 'true'; ?>

<?php if ($isPrintMode): ?>
    <style>

    </style>
<?php endif; ?>


<div class="form-section" id="per_mar">
    <div class="section-title mb-3">I. PERSONAL DATA</div>

    <div class="row">
        <input type="hidden" name="student_id" value="<?php echo $student['id']; ?>">

        <div class="col-lg-6 col-12 mb-3">
            <label for="full_name" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Name: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" value="<?php echo $student['STUDENT_NAME'] ?>" class="form-control" id="full_name" placeholder="Enter your full name" />
        </div>

        <div class="col-lg-2 col-12 mb-3">
            <label for="age" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Age: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="number" value="<?php echo $student['age'] ?>" class="form-control" id="age" readonly />
        </div>

        <div class="col-lg-2 col-12 mb-3">
            <label for="sex" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Sex: <span class="text-danger font-weight-bold">*</span>
            </label>
            <select class="form-control" id="sex">
                <option value="">Select sex</option>
                <option value="male" <?php if ($student['sex'] == 'male') echo 'selected'; ?>>Male</option>
                <option value="female" <?php if ($student['sex'] == 'female') echo 'selected'; ?>>Female</option>
            </select>
        </div>

        <div class="col-lg-2 col-12 mb-3">
            <label for="religion" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Religion: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="religion" placeholder="Just write NA" value="<?php echo $student['religion'] ?>" />
        </div>

        <div class="col-lg-6 col-12 mb-3">
            <label for="nickname" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Nickname: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="nickname" placeholder="Just write NA" value="<?php echo $student['nickname'] ?>" />
        </div>
        <div class="col-lg-6 col-12 mb-3">
            <label for="contact_no" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Contact No. <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="tel" class="form-control" id="contact_no" placeholder="Just write NA" value="<?php echo $student['contact_no'] ?>" />
        </div>

        <div class="col-lg-6 col-12 mb-3">
            <label for="fb_account" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Facebook Account: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="fb_account" placeholder="Just write NA" value="<?php echo $student['fb_account'] ?>">
        </div>

        <div class="col-lg-6 col-12 mb-3">
            <label for="dob" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Date of Birth: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="date" class="form-control" id="dob" value="<?php echo $student['dob'] ?>" />
        </div>

        <div class="col-lg-6 col-12 mb-3">
            <label for="birth_place" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Birthplace: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="birth_place" placeholder="Just write NA" value="<?php echo $student['birth_place'] ?>" />
        </div>

        <div class="col-lg-6 col-12 mb-3">
            <label for="present_address" class="form-label mb-1" style="font-size: 15px; font-weight: 500;">
                Present Address: <span class="text-danger font-weight-bold">*</span>
            </label>
            <input type="text" class="form-control" id="present_address" placeholder="Just write NA" value="<?php echo $student['present_address'] ?>" />
        </div>

        <div class="col-lg-6 col-12 mb-3">
            <label for="email">Email Address <span class="text-danger">*</span></label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Enter email address" required>
        </div>

        <div class="col-lg-6 col-12 mb-3">
            <label for="nationality">Nationality <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="nationality" placeholder="Enter nationality" required>
        </div>
    </div>
</div>
</div>