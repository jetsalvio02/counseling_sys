<?php
require_once dirname(dirname(__DIR__)) . "/config/db.php";
require_once dirname(dirname(__DIR__)) . "/config/constants.php";
require_once dirname(dirname(__DIR__)) . "/config/helper.php";

if (!isset($_SESSION["user_id"])) {
  echo "<script>window.location.href = '" . BASE_URL . "/auth/login.php';</script>";
  exit;
}

$user = getCurrentUser(htmlspecialchars($_SESSION["user_id"]));

if (!$user || $user["role"] !== "admin") {
  echo "<script>window.location.href = '" . BASE_URL . "/auth/login.php';</script>";
  exit;
}

// Function to render small box
function renderSmallBox($count, $label, $bgColor = 'bg-warning', $icon = 'ion-person-add', $link = '#')
{
  return '
    <div class="col-lg-3 col-6">
        <div class="small-box ' . htmlspecialchars($bgColor) . '">
            <div class="inner">
                <h3>' . htmlspecialchars($count) . '</h3>
                <p>' . htmlspecialchars($label) . '</p>
            </div>
            <div class="icon">
                <i class="ion ' . htmlspecialchars($icon) . '"></i>
            </div>
            <a href="' . htmlspecialchars($link) . '" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>';
}

// Get totals
$totalStudents = 0;
$totalReferrals = 0;
$totalSessions = 0;

// Query for total students
$query = "SELECT COUNT(*) as total FROM student_inventory";
$stmt = $conn->prepare($query);
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if ($row) $totalStudents = $row['total'];

// Query for total referrals
$query = "SELECT COUNT(*) as total FROM referrals";
$stmt = $conn->prepare($query);
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if ($row) $totalReferrals = $row['total'];

// Query for total sessions
$query = "SELECT COUNT(*) as total FROM session_summaries";
$stmt = $conn->prepare($query);
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if ($row) $totalSessions = $row['total'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo APP_NAME; ?> | Dashboard</title>
  <?php include APPROOT . "/counselor/partials/html.head.php"; ?>
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">

    <?php include APPROOT . "/counselor/partials/navbar.php"; ?>
    <?php include APPROOT . "/counselor/partials/sidebar.php"; ?>

    <div class="content-wrapper pt-3">
      <section class="content">
        <div class="container-fluid">
          <!-- Small boxes (Stat box) -->
          <div class="row">
            <?php
            echo renderSmallBox($totalStudents, 'Total of Students', 'bg-warning', 'ion-person-add', BASE_URL . 'student-inventory/index.php');
            echo renderSmallBox($totalReferrals, 'Total Number of Referrals Made', 'bg-info', 'ion-clipboard', BASE_URL . 'counselor/pages/student-inventory/referrals.php');
            echo renderSmallBox($totalSessions, 'Total Number of Sessions Conducted', 'bg-success', 'ion-document-text', BASE_URL . 'counselor/pages/referrals/session-summaries.php');
            ?>
          </div>

          <!-- Chart Section -->
          <div class="row mt-4">
            <div class="col-12">
              <div class="card">
                <div class="card-header bg-primary text-white">
                  <h3 class="card-title"><i class="fas fa-chart-bar me-2"></i> Overview Chart</h3>
                </div>
                <div class="card-body">
                  <canvas id="varchart" height="120"></canvas>
                </div>
              </div>
            </div>
          </div>

        </div>
      </section>
    </div>

  </div>

  <?php include APPROOT . "/counselor/partials/html.footer.php"; ?>

  <!-- Chart Script -->
  <script>
    const ctx = document.getElementById('varchart').getContext('2d');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: ['Students', 'Referrals', 'Sessions'],
        datasets: [{
          label: 'Total Count',
          data: [<?php echo $totalStudents; ?>, <?php echo $totalReferrals; ?>, <?php echo $totalSessions; ?>],
          backgroundColor: [
            'rgba(255, 193, 7, 0.7)',   // yellow
            'rgba(23, 162, 184, 0.7)',  // blue
            'rgba(40, 167, 69, 0.7)'    // green
          ],
          borderColor: [
            'rgba(255, 193, 7, 1)',
            'rgba(23, 162, 184, 1)',
            'rgba(40, 167, 69, 1)'
          ],
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        scales: {
          y: { beginAtZero: true }
        },
        plugins: {
          legend: { display: false },
          tooltip: { enabled: true }
        }
      }
    });
  </script>
</body>
</html>
