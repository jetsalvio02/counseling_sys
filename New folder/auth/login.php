<?php
require_once dirname(__DIR__) . "/config/db.php";
require_once dirname(__DIR__) . "/config/constants.php";

if (isset($_SESSION["user_id"])) {
  echo "<script>window.location.href = '" . BASE_URL . "/counselor/pages/dashboard.php';</script>";
  exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo APP_NAME; ?> | Sign In</title>
  <?php include APPROOT . "/auth/partials/html.head.php"; ?>
</head>

<body class="hold-transition login-page">
  <div class="login-box px-lg-0 px-3" style="max-width: 450px; width: 100%;">
    <div class="card card-outline card-primary shadow-none">
      <div class="card-header text-center py-3">
        <a href="<?php echo BASE_URL; ?>/auth/login.php" class="h3"
          style="font-size: 30px; font-weight: 500;">
          Guidance Counseling
        </a>
      </div>
      <div class="card-body">
        <p class="login-box-msg" style="font-size: 16px;">
          Sign in to your account and using the app
        </p>

        <form id="login-form">
          <div class="row">
            <div class="col-12">
              <div class="form-group mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" name="username" id="username">
              </div>
            </div>

            <div class="col-12">
              <div class="form-group mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" name="password" id="password">
              </div>
            </div>

            <div class="col-12 py-2">
              <button type="submit" class="btn btn-primary btn-block">Sign In</button>
            </div>
          </div>

          <div class="row">
            <div class="col-12">
              <p class="my-2 text-center">
                Don't have an account? <a href="<?php echo BASE_URL; ?>/auth/register.php">Sign up</a>
              </p>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
  </div>


  <?php include APPROOT . "/auth/partials/html.footer.php"; ?>

  <script>
    $("#login-form").on("submit", async function(e) {
      e.preventDefault();

      try {
        const res = await fetch("<?php echo BASE_URL; ?>/api/users/login.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/json"
          },
          body: JSON.stringify({
            username: $("#username").val(),
            password: $("#password").val()
          })
        })

        if (!res.ok) {
          const error = await res.json();
          toastr.error(error.message, "Error");
          return;
        }

        const data = await res.json();
        if (data.success) {
          window.location.href = "<?php echo BASE_URL; ?>/counselor/pages/dashboard.php";
        }
      } catch (error) {
        console.log(error);
      }
    })
  </script>
</body>

</html>