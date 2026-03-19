<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Information Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Student Data</h2>
        <form>
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name">
            </div>
            <div class="mb-3">
                <label for="gradeLevel" class="form-label">Grade Level and Section</label>
                <input type="text" class="form-control" id="gradeLevel" name="gradeLevel">
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="birthday" class="form-label">Birthday</label>
                    <input type="date" class="form-control" id="birthday" name="birthday">
                </div>
                <div class="col-md-6">
                    <label for="age" class="form-label">Age</label>
                    <input type="number" class="form-control" id="age" name="age">
                </div>
            </div>
            <div class="mb-3">
                <label for="birthOrder" class="form-label">Birth Order</label>
                <input type="text" class="form-control" id="birthOrder" name="birthOrder">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" name="email">
            </div>
            <div class="mb-3">
                <label class="form-label">Nationality</label>
                <select class="form-select" id="nationality" name="nationality">
                    <option value="Filipino">Filipino</option>
                    <option value="Foreigner">Foreigner</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="residence" class="form-label">Who do you live with?</label>
                <select class="form-select" id="residence" name="residence">
                    <option value="Own Family">Own Family</option>
                    <option value="Relatives">Relatives</option>
                    <option value="Alone/Dorm">Alone/Dorm</option>
                </select>
            </div>
            <h3 class="mt-4">Family Background</h3>
            <div class="mb-3">
                <label for="fatherName" class="form-label">Father's Name</label>
                <input type="text" class="form-control" id="fatherName" name="fatherName">
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="fatherAge" class="form-label">Age</label>
                    <input type="number" class="form-control" id="fatherAge" name="fatherAge">
                </div>
                <div class="col-md-6">
                    <label for="fatherOccupation" class="form-label">Occupation</label>
                    <input type="text" class="form-control" id="fatherOccupation" name="fatherOccupation">
                </div>
            </div>
            <div class="mb-3">
                <label for="fatherContact" class="form-label">Contact Number</label>
                <input type="text" class="form-control" id="fatherContact" name="fatherContact">
            </div>
            <div class="mb-3">
                <label for="motherName" class="form-label">Mother's Name</label>
                <input type="text" class="form-control" id="motherName" name="motherName">
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="motherAge" class="form-label">Age</label>
                    <input type="number" class="form-control" id="motherAge" name="motherAge">
                </div>
                <div class="col-md-6">
                    <label for="motherOccupation" class="form-label">Occupation</label>
                    <input type="text" class="form-control" id="motherOccupation" name="motherOccupation">
                </div>
            </div>
            <div class="mb-3">
                <label for="motherContact" class="form-label">Contact Number</label>
                <input type="text" class="form-control" id="motherContact" name="motherContact">
            </div>
            <h3 class="mt-4">Additional Information</h3>
            <div class="mb-3">
                <label for="familyIncome" class="form-label">Monthly Family Income (Combined)</label>
                <select class="form-select" id="familyIncome" name="familyIncome">
                    <option value="Below 10,000">Below 10,000</option>
                    <option value="10,000 - 30,000">10,000 - 30,000</option>
                    <option value="30,000 - 50,000">30,000 - 50,000</option>
                    <option value="Above 50,000">Above 50,000</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="parentStatus" class="form-label">Parent's Relationship Status</label>
                <select class="form-select" id="parentStatus" name="parentStatus">
                    <option value="Married and Living Together">Married and Living Together</option>
                    <option value="Married but Living Separately">Married but Living Separately</option>
                    <option value="Both with Other Partners">Both with Other Partners</option>
                    <option value="One with Other Partner">One with Other Partner</option>
                    <option value="Both without Parents">Both without Parents</option>
                    <option value="Deceased">Deceased</option>
                </select>
            </div>
            <!-- <div class="mb-3">
                <label for="parentConsent" class="form-label">Parent's Signature Over Printed Name</label>
                <input type="text" class="form-control" id="parentConsent" name="parentConsent">
            </div> -->
            <div class="mb-3">
                <label for="dateTime" class="form-label">Date and Time</label>
                <input type="datetime-local" class="form-control" id="dateTime" name="dateTime">
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
