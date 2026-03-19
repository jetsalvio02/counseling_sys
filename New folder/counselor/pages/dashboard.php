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
    <div class="col-lg-4 col-12">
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

// Get total number of students
$totalStudents = 0;
$totalReferrals = 0;
$totalSessions = 0;

// Query for total students
$query = "SELECT COUNT(*) as total FROM student_inventory";
$stmt = $conn->prepare($query);
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if ($row) {
  $totalStudents = $row['total'];
}

// Query for total referrals
$query = "SELECT COUNT(*) as total FROM referrals";
$stmt = $conn->prepare($query);
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if ($row) {
  $totalReferrals = $row['total'];
}

// // Query for total sessions
// $query = "SELECT COUNT(*) as total FROM session_summaries";
// $stmt = $conn->prepare($query);
// $stmt->execute();
// $row = $stmt->fetch(PDO::FETCH_ASSOC);
// if ($row) {
//   $totalSessions = $row['total'];
// }

// Query for monthly referrals data
$monthlyCounts = array_fill(0, 12, 0);

$query = "SELECT 
            MONTH(date_submitted) as month,
            COUNT(*) as count 
          FROM referrals 
          WHERE YEAR(date_submitted) = YEAR(CURDATE())
          GROUP BY MONTH(date_submitted)
          ORDER BY month";

$stmt = $conn->prepare($query);
$stmt->execute();

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
  $monthIndex = $row['month'] - 1;
  $monthlyCounts[$monthIndex] = (int) $row['count'];
}

// Query for reasons distribution (for donut chart)
$query = "SELECT 
            reasons,
            COUNT(*) as count 
          FROM referrals 
          GROUP BY reasons
          ORDER BY count DESC
          LIMIT 5";

$stmt = $conn->prepare($query);
$stmt->execute();

$reasonsLabels = [];
$reasonsCounts = [];

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
  $reasonsLabels[] = $row['reasons'];
  $reasonsCounts[] = (int) $row['count'];
}

// If no data, provide default values
if (empty($reasonsLabels)) {
  $reasonsLabels = ['No data yet'];
  $reasonsCounts = [1];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo APP_NAME; ?> | Dashboard</title>
  <?php include APPROOT . "/counselor/partials/html.head.php"; ?>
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
            echo renderSmallBox($totalStudents, 'Total of Students', 'bg-warning', 'ion-person-add', BASE_URL . '/student-inventory/index.php');
            echo renderSmallBox($totalReferrals, 'Number of Referrals Made', 'bg-info', 'ion-clipboard', BASE_URL . '/counselor/pages/referrals.php');
            echo renderSmallBox($totalSessions, 'Number of Sessions Conducted', 'bg-success', 'ion-document-text', BASE_URL . '/counselor/pages/referrals/session-summaries.php');
            ?>
          </div>

          <!-- Bar Chart -->
          <div class="col-lg-12 col-md-12">
            <div class="card shadow-sm">
              <div class="card-header bg-primary text-white">
                <h3 class="card-title mb-0"><i class="fas fa-chart-bar mr-2"></i>Monthly Referrals</h3>
              </div>
              <div class="card-body">
                <div class="chart-container" style="position: relative; height: 300px;">
                  <canvas id="barChart"></canvas>
                </div>
              </div>
            </div>
          </div>

          <!-- Donut Chart Column -->
          <div class="col-lg-12 col-md-12">
            <div class="card shadow-sm">
              <div class="card-header bg-success text-white">
                <h3 class="card-title mb-0"><i class="fas fa-chart-pie mr-2"></i>Most Cases</h3>
              </div>
              <div class="card-body">
                <div class="chart-container" style="position: relative; height: 300px;">
                  <canvas id="donutChart"></canvas>
                </div>
              </div>
            </div>
          </div>

        </div>
      </section>
    </div>
  </div>

  <?php include APPROOT . "/counselor/partials/html.footer.php"; ?>

  <!-- ChartJS -->
  <script>
    document.addEventListener("DOMContentLoaded", function() {

      // ===== BAR CHART =====
      const barCtx = document.getElementById('barChart').getContext('2d');
      new Chart(barCtx, {
        type: 'bar',
        data: {
          labels: [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
          ],
          datasets: [{
            label: 'Referrals per Month',
            data: [
              <?php echo implode(',', $monthlyCounts); ?>
            ],
            backgroundColor: [
              'rgba(255, 193, 7, 0.7)', // yellow
              'rgba(23, 162, 184, 0.7)', // blue
              'rgba(40, 167, 69, 0.7)', // green
              'rgba(220, 53, 69, 0.7)', // red
              'rgba(111, 66, 193, 0.7)', // purple
              'rgba(0, 123, 255, 0.7)', // primary
              'rgba(108, 117, 125, 0.7)', // gray
              'rgba(255, 99, 132, 0.7)', // pink
              'rgba(255, 159, 64, 0.7)', // orange
              'rgba(75, 192, 192, 0.7)', // teal
              'rgba(54, 162, 235, 0.7)', // cyan
              'rgba(153, 102, 255, 0.7)' // violet
            ],
            borderColor: [
              'rgba(255, 193, 7, 1)',
              'rgba(23, 162, 184, 1)',
              'rgba(40, 167, 69, 1)',
              'rgba(220, 53, 69, 1)',
              'rgba(111, 66, 193, 1)',
              'rgba(0, 123, 255, 1)',
              'rgba(108, 117, 125, 1)',
              'rgba(255, 99, 132, 1)',
              'rgba(255, 159, 64, 1)',
              'rgba(75, 192, 192, 1)',
              'rgba(54, 162, 235, 1)',
              'rgba(153, 102, 255, 1)'
            ],
            borderWidth: 1
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          scales: {
            y: {
              beginAtZero: true
            }
          },
          plugins: {
            legend: {
              display: false
            },
            tooltip: {
              enabled: true
            }
          }
        }
      });

      // ===== DONUT CHART =====
      const donutCtx = document.getElementById("donutChart").getContext("2d");
      new Chart(donutCtx, {
        type: "doughnut",
        data: {
          labels: <?php echo json_encode($reasonsLabels); ?>,
          datasets: [{
            data: <?php echo json_encode($reasonsCounts); ?>,
            backgroundColor: [
              "#f56954", "#00a65a", "#f39c12", "#00c0ef", "#3c8dbc",
              "#d2d6de", "#605ca8", "#ff851b", "#01ff70", "#39cccc"
            ]
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: true,
              position: 'bottom'
            },
            tooltip: {
              enabled: true,
              callbacks: {
                label: function(context) {
                  let label = context.label || '';
                  if (label) {
                    label += ': ';
                  }
                  label += context.parsed + ' referrals';
                  return label;
                }
              }
            }
          }
        }
      });
    });
  </script>

</body>

</html>