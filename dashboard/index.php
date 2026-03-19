<?php
require_once("../config/db.php");

if (!isset($_SESSION["user_id"])) {
  header("Location: " . BASE_URL . "/auth/login.php");
  exit();
}

// Get current month for default filter
$currentMonth = date('Y-m');
?>

<!DOCTYPE html>

<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Counseling | Dashboard</title>
  <?php include_once("../partials/html.head.php"); ?>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">

    <div class="preloader flex-column justify-content-center align-items-center">
      <img class="animation__shake" src="<?php echo BASE_URL; ?>assets/dist/img/AdminLTELogo.png" alt="AdminLTELogo"
        height="60" width="60">
    </div>


    <?php include_once("../partials/navbar.php"); ?>

    <?php include_once("../partials/sidebar.php"); ?>


    <div class="content-wrapper pt-3">
      <section class="content">
        <div class="container-fluid">
          <!-- Small boxes (Stat box) -->
          <div class="row">
            <div class="col-lg-3 col-6">
              <!-- small box -->
              <div class="small-box bg-info">
                <div class="inner">
                  <h3 id="total-referrals">0</h3>

                  <p>Total Referrals</p>
                </div>
                <div class="icon">
                  <i class="ion ion-bag"></i>
                </div>
                <a href="<?php echo BASE_URL; ?>/dashboard/cases.php?month=<?php echo $currentMonth; ?>"
                  class="small-box-footer">View Cases <i class="fas fa-arrow-circle-right"></i></a>
              </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-3 col-6">
              <!-- small box -->
              <div class="small-box bg-success">
                <div class="inner">
                  <h3 id="approved-referrals">0</h3>

                  <p>Approved Cases</p>
                </div>
                <div class="icon">
                  <i class="ion ion-stats-bars"></i>
                </div>
                <a href="<?php echo BASE_URL; ?>/dashboard/cases.php?month=<?php echo $currentMonth; ?>"
                  class="small-box-footer">View Cases <i class="fas fa-arrow-circle-right"></i></a>
              </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-3 col-6">
              <!-- small box -->
              <div class="small-box bg-warning">
                <div class="inner">
                  <h3 id="pending-referrals">0</h3>

                  <p>Pending Cases</p>
                </div>
                <div class="icon">
                  <i class="ion ion-person-add"></i>
                </div>
                <a href="<?php echo BASE_URL; ?>/dashboard/cases.php?month=<?php echo $currentMonth; ?>"
                  class="small-box-footer">View Cases <i class="fas fa-arrow-circle-right"></i></a>
              </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-3 col-6">
              <!-- small box -->
              <div class="small-box bg-danger">
                <div class="inner">
                  <h3 id="sessions-count">0</h3>

                  <p>Sessions Conducted</p>
                </div>
                <div class="icon">
                  <i class="ion ion-pie-graph"></i>
                </div>
                <a href="<?php echo BASE_URL; ?>/dashboard/cases.php?month=<?php echo $currentMonth; ?>"
                  class="small-box-footer">View Cases <i class="fas fa-arrow-circle-right"></i></a>
              </div>
            </div>
            <!-- ./col -->
          </div>

          <!-- Monthly Filter -->
          <div class="row mb-3">
            <div class="col-12">
              <div class="card" style="box-shadow: rgba(33, 35, 38, 0.1) 0px 10px 10px -10px;">
                <div class="card-body py-2">
                  <div class="row align-items-center">
                    <div class="col-lg-2 col-12">
                      <label for="month-filter" class="mb-0 font-weight-bold">Filter by Month:</label>
                    </div>
                    <div class="col-lg-4 col-12">
                      <input type="month" id="month-filter" class="form-control" value="<?php echo $currentMonth; ?>">
                    </div>
                    <div class="col-lg-6 col-12 mt-lg-0 mt-2">
                      <button id="apply-filter" class="btn btn-primary btn-sm">
                        <i class="fas fa-filter mr-1"></i> Apply Filter
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
  </div>

  <?php include_once("../partials/footer.html.php"); ?>

  <script>
    $(document).ready(function () {
      var currentMonth = "<?php echo $currentMonth; ?>";

      // Fetch dashboard statistics
      async function fetchDashboardStats(month) {
        try {
          var year = month.split('-')[0];
          var res = await fetch("<?php echo BASE_URL; ?>/api/referrals/get-monthly-stats.php");
          var data = await res.json();

          if (!res.ok) throw new Error(data.message || "Failed to fetch stats");

          // Update the stat boxes with current month data
          var monthNum = parseInt(month.split('-')[1]);
          var monthData = data.monthly_data[monthNum - 1];

          $("#total-referrals").text(monthData ? monthData.referrals : 0);
          $("#approved-referrals").text(data.approved_referrals);
          $("#pending-referrals").text(data.pending_referrals);
          $("#sessions-count").text(monthData ? monthData.sessions : 0);

          // Update the href links with the selected month
          updateLinks(month);

        } catch (error) {
          console.error(error);
        }
      }

      // Update the links with the selected month
      function updateLinks(month) {
        $(".small-box-footer").each(function () {
          var href = $(this).attr("href");
          var baseUrl = href.split("?")[0];
          $(this).attr("href", baseUrl + "?month=" + month);
        });
      }

      // Month filter change
      $("#apply-filter").on("click", function () {
        var month = $("#month-filter").val();
        if (month) {
          fetchDashboardStats(month);
        }
      });

      // Initialize with current month
      fetchDashboardStats(currentMonth);
    });
  </script>
</body>

</html>