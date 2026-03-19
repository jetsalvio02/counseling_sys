<?php
require_once("../config/db.php");

// $decoded = [];
// $decodedFB = [];

if (isset($_GET["id"])) {
  $id = $_GET["id"];
  $query = "SELECT student_data.id, student_data.email, student_data.nationality, student_data.created_at, 
  student_data.student_id, student_inventory.personal_data, student_inventory.family_background, student_inventory.scholastic_record FROM student_data
  LEFT JOIN student_inventory ON student_data.student_id = student_inventory.id
  WHERE student_data.id = ?";
  $stmt = $conn->prepare($query);
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $result = $stmt->get_result();
  $data = $result->fetch_assoc();
}

$decoded = json_decode($data["personal_data"]);
$decoded_familyBg = json_decode($data["family_background"]);
$decoded_scholastic = json_decode($data["scholastic_record"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Profile</title>
  <?php include_once("../partials/html.head.php"); ?>
  <style>
    body {
      font-family: Arial, sans-serif;
      font-size: large;
      margin: auto;
    }

    .logo-img {
      width: 90px;
      height: 90px;
      object-fit: contain;
      margin-left: 120px;
      margin-bottom: 30px;
    }

    .header-section {
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 20px;
      margin-right: 170px;
    }

    .header-section .text-center {
      flex: 1;
    }

    @media print {
      .btn-print {
        display: none;
      }
    }
  </style>
</head>

<body>
  <div class="container">
    <section class="content">
      <div class="container-fluid">
        <form>
          <div class="card">
            <div class="card-body m-4">

              <!-- Header with Logo -->
              <div class="header-section">
                <img src="../assets/dist/img/INC logo.jpg" alt="School Logo" class="logo-img me-3">
                <div class="text-center">
                  <h5 class="mb-0">Immaculate Conception Academy of Danlacan, Inc.</h5>
                  <p class="mb-0">Danlacan, Ilog, Negros Occidental</p>
                  <p class="mb-1">Guidance Office</p>
                  <h6 class="mt-2"><strong>COUNSELEE'S DATA</strong></h6>
                </div>
              </div>

              <!-- Personal Information Section -->
              <p><strong>PERSONAL INFORMATION</strong></p>
              <div class="row col-4 mb-2">

                <p>Name: <?php echo $decoded->fullname; ?></p>
                <p>Grade Level and Section: <?php echo $decoded_scholastic->current_year_section ?> </p>

              </div>
              <div class="row">
                <div class="col-4 mb-3">
                  <p>Birthday: <?php echo $decoded->dob; ?></p>
                </div>
                <div class="col-4 mb-3">
                  <p>Age: <?php echo $decoded->age; ?></p>
                </div>
                <div class="col-4 mb-3">
                  <p>Birth Order: <?php echo $decoded_familyBg->birthOrder; ?> </p>
                </div>
              </div>
              <p>Address: <?php echo $decoded->presentAddress; ?></p>
              <div class="row">
                <div class="col-4 mb-3">
                  <p>Contact Number: <?php echo $decoded->studentContact; ?></p>
                </div>
                <div class="col-4 mb-3">
                  <p>Email Address: <?php echo $decoded->email; ?></p>
                </div>
              </div>
              <div class="row">
                <div class="col-4 mb-3">
                  <p>Gender:<?php echo $decoded->sex; ?></p>
                </div>
                <div class="col-4 mb-3">
                  <p>Nationality:<?php echo $decoded->presentAddress; ?></p>
                </div>
              </div>
              <p>Religion: <?php echo $decoded->religion; ?></p>
              <p>Who are you staying with: </p>

              <!-- Family Background -->
              <p><strong>FAMILY BACKGROUND</strong></p>
              <div class="row">
                <div class="col-4 mb-1">
                  <p>Father's Name: <?php echo $decoded_familyBg->fatherName; ?></p>
                </div>
                <div class="col-4 mb-1">
                  <p>Mother's Name: <?php echo $decoded_familyBg->motherName; ?></p>
                </div>
              </div>
              <div class="row">
                <div class="col-4 mb-2">
                  <p>Age: <?php echo $decoded_familyBg->fatherAge; ?></p>
                </div>
                <div class="col-4 mb-2">
                  <p>Age: <?php echo $decoded_familyBg->motherAge; ?></p>
                </div>
              </div>
              <div class="row">
                <div class="col-4 mb-1">
                  <p>Occupation: <?php echo $decoded_familyBg->fatherOccupation; ?></p>
                </div>
                <div class="col-4 mb-1">
                  <p>Occupation:<?php echo $decoded_familyBg->motherOccupation; ?></p>
                </div>
              </div>
              <div class="row">
                <div class="col-4 mb-1">
                  <p>Contact Number: <?php echo $decoded_familyBg->fatherContact; ?></p>
                </div>
                <div class="col-4 mb-1">
                  <p>Contact Number:<?php echo $decoded_familyBg->motherContact; ?> </p>
                </div>
              </div>
              <p>Monthly Family Income (Combined): <?php echo $decoded_familyBg->monthlyIncome; ?></p>
              <p>Parent’s Relationship Status: <?php echo $decoded_familyBg->parentStatus[0]; ?></p>

              <p><strong>You Are Responsible for:</strong></p>
              <ul class="bullet-list">
                <li>Treating the guidance and counseling office personnel with respect and consideration</li>
                <li>Maintaining confidentiality of others in group counseling sessions (if applicable).</li>
                <li>Helping us track your counseling experience meaningfully.</li>
                <li>Letting us know immediately about any concerns you have with our service.</li>
              </ul>
              <!-- Agreement Section -->
              <p class="mt-4">By signing this, I have read, understood and agreed to the provisions of this</p>
              <p> statement of confidentiality of the Guidance and Counseling Office.</p>

              <p><strong>PARENT’S SIGNATURE OVER PRINTED NAME:</strong>
                __________________________
              </p>


              <p><strong>DATE and TIME:</strong>

                __________________________
              </p>


              <div class="mt-3">
                <button onclick="window.print()" type="button" class="btn btn-outline-secondary btn-print">Print</button>
              </div>

            </div>
          </div>
        </form>
      </div>
    </section>
  </div>

  <?php include_once("../partials/footer.html.php"); ?>
</body>

</html>