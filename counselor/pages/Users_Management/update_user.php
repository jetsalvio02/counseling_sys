<?php
require_once dirname(dirname(__DIR__)) . "/../config/db.php";
require_once dirname(dirname(__DIR__)) . "/../config/constants.php";
require_once dirname(dirname(__DIR__)) . "/../config/helper.php";

// if (isset($_SESSION["user_id"])) {
//     echo "<script>window.location.href = '" . BASE_URL . "/counselor/pages/dashboard.php';</script>";
//     exit;
// }

$user = $_GET["id"];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php include APPROOT . "/counselor/partials/html.head.php"; ?>

</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
        <?php include APPROOT . "/counselor/partials/navbar.php"; ?>
        <?php include APPROOT . "/counselor/partials/sidebar.php"; ?>
        <div class="content-wrapper">
            <section class="content pt-3">
                <div class="container-fluid">
                    <div class="mx-auto" style=" max-width: 450px; width: 100%;">
                        <div class="card card-outline card-primary shadow-none">
                            <div class="card-header text-center py-3">
                                <a href="<?php echo BASE_URL; ?>/auth/login.php" class="h3"
                                    style="font-size: 30px; font-weight: 500;">
                                    Account Update
                                </a>
                            </div>
                            <div class="card-body">
                                <!-- <p class="login-box-msg" style="font-size: 16px;">
                                    Sign up to your account and start using the app
                                </p> -->
                                <form id="sign-up-form" autocomplete="off">
                                    <div class="mb-3">
                                        <label class="form-label">Full Name</label>
                                        <input type="text" id="full_name" value="<?php echo $user['full_name']; ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Username</label>
                                        <input type="text" id="username" value="<?php echo $user['username']; ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <input type="password" name="password" id="password" class="form-control" required>
                                    </div>
                                    <div class="col-12 py-2">
                                        <button type="submit" class="btn btn-success btn-block">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </section>
        </div>

        <?php include APPROOT . "/counselor/partials/html.footer.php"; ?>


        <script>
            $("#sign-up-form").on("submit", async function(e) {
                e.preventDefault();

                try {
                    const res = await fetch("<?php echo BASE_URL; ?>/api/users/update_users.php", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json"
                        },
                        body: JSON.stringify({
                            id: "<?php echo $_GET["id"] ?>",
                            full_name: $("#full_name").val(),
                            username: $("#username").val(),
                            password: $("#password").val()
                        })
                    });

                    const data = await res.json();

                    if (!res.ok || !data.success) {
                        toastr.error(data.message || "Update failed", "Error");
                        return;
                    }

                    Swal.fire({
                        icon: "success",
                        title: "Account Updated!",
                        text: "Your account has been successfully updated.",
                        confirmButtonText: "OK"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            location.reload();
                        }
                    });

                } catch (error) {
                    console.error(error);
                }
            });
        </script>

</body>

</html>