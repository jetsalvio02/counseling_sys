<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session Summary Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Session Summaries</h2>
        <form>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="studentName" class="form-label">Student Name</label>
                    <input type="text" class="form-control" id="studentName" name="studentName">
                </div>
                <div class="col-md-6">
                    <label for="yearSection" class="form-label">Year and Section</label>
                    <input type="text" class="form-control" id="yearSection" name="yearSection">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="sessionNumber" class="form-label">Session Number</label>
                    <input type="text" class="form-control" id="sessionNumber" name="sessionNumber">
                </div>
                <div class="col-md-6">
                    <label for="date" class="form-label">Date</label>
                    <input type="date" class="form-control" id="date" name="date">
                </div>
            </div>
            <div class="mb-3">
                <label for="problemStatement" class="form-label">Statement of the Problem</label>
                <textarea class="form-control" id="problemStatement" name="problemStatement" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label for="goal" class="form-label">Goal of the Session</label>
                <textarea class="form-control" id="goal" name="goal" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label for="technique" class="form-label">Technique Used</label>
                <textarea class="form-control" id="technique" name="technique" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label for="outcomes" class="form-label">Outcomes</label>
                <textarea class="form-control" id="outcomes" name="outcomes" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label for="plans" class="form-label">Plans to be Implemented</label>
                <textarea class="form-control" id="plans" name="plans" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label for="recommendations" class="form-label">Recommendations</label>
                <textarea class="form-control" id="recommendations" name="recommendations" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
