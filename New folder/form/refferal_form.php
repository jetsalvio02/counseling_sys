<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Counseling Referral Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Guidance Referral Form</h2>
        <form>
            <div class="mb-3">
                <label for="studentName" class="form-label">Name of Student</label>
                <input type="text" class="form-control" id="studentName" name="studentName">
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="gradeLevel" class="form-label">Grade and Level</label>
                    <input type="text" class="form-control" id="gradeLevel" name="gradeLevel">
                </div>
                <div class="col-md-6">
                    <label for="gender" class="form-label">Gender</label>
                    <select class="form-select" id="gender" name="gender">
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label for="dateReferral" class="form-label">Date of Referral</label>
                <input type="date" class="form-control" id="dateReferral" name="dateReferral">
            </div>
            <div class="mb-3">
                <label for="reasonReferral" class="form-label">Reason(s) for Referral</label>
                <textarea class="form-control" id="reasonReferral" name="reasonReferral" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label for="actionsTaken" class="form-label">Initial Actions Taken</label>
                <textarea class="form-control" id="actionsTaken" name="actionsTaken" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Did the Student agree to be referred to GCO?</label>
                <div>
                    <input type="radio" id="agreeYes" name="studentAgreement" value="Yes"> <label for="agreeYes">Yes</label>
                    <input type="radio" id="agreeNo" name="studentAgreement" value="No"> <label for="agreeNo">No</label>
                </div>
            </div>
            <div class="mb-3">
                <label for="parentName" class="form-label">Parent/Guardian’s Name</label>
                <input type="text" class="form-control" id="parentName" name="parentName">
            </div>
            <div class="mb-3">
                <label for="parentContact" class="form-label">Parent/Guardian’s Contact Number</label>
                <input type="text" class="form-control" id="parentContact" name="parentContact">
            </div>
            <div class="mb-3">
                <label for="referredBy" class="form-label">Referred by</label>
                <input type="text" class="form-control" id="referredBy" name="referredBy">
            </div>
            <div class="mb-3">
                <label for="designation" class="form-label">Designation</label>
                <input type="text" class="form-control" id="designation" name="designation">
            </div>
            <div class="mb-3">
                <label for="contactNumber" class="form-label">Contact Number</label>
                <input type="text" class="form-control" id="contactNumber" name="contactNumber">
            </div>
            <h3 class="mt-4">Counseling Referral Acknowledgment Form</h3>
            <div class="mb-3">
                <label for="referringPerson" class="form-label">To (Referring Person/Unit)</label>
                <input type="text" class="form-control" id="referringPerson" name="referringPerson">
            </div>
            <div class="mb-3">
                <label for="department" class="form-label">Designation/Department</label>
                <input type="text" class="form-control" id="department" name="department">
            </div>
            <div class="mb-3">
                <label for="confirmation" class="form-label">Confirmation Statement</label>
                <textarea class="form-control" id="confirmation" name="confirmation" rows="2"></textarea>
            </div>
            <h4>Status of the Case</h4>
            <div class="mb-3">
                <select class="form-select" id="caseStatus" name="caseStatus">
                    <option value="Closed at intake interview">Closed at intake interview</option>
                    <option value="For Counseling">For Counseling</option>
                    <option value="Counseling sessions are on-going">Counseling sessions are on-going</option>
                    <option value="Parent/Guardian Conference Conducted">Parent/Guardian Conference Conducted</option>
                    <option value="Sessions Complete/Case Terminated">Sessions Complete/Case Terminated</option>
                    <option value="Student did not show up">Student did not show up</option>
                    <option value="Under Monitoring">Under Monitoring</option>
                    <option value="Number of follow-up made by the Counselor">Number of follow-up made by the Counselor</option>
                    <option value="Referred to">Referred to</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="counselorName" class="form-label">Attending Guidance Counselor</label>
                <input type="text" class="form-control" id="counselorName" name="counselorName">
            </div>
            <div class="mb-3">
                <label for="date" class="form-label">Date</label>
                <input type="date" class="form-control" id="date" name="date">
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
