<?php
require_once dirname(__DIR__) . "/config/db.php";
require_once dirname(__DIR__) . "/config/constants.php";

// if (isset($_SESSION["user_id"])) {
//     echo "<script>window.location.href = '" . BASE_URL . "/counselor/pages/dashboard.php';</script>";
//     exit;
// }

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <?php include APPROOT . "/auth/partials/login-styles.php"; ?>
    <?php include APPROOT . "/auth/partials/html.head.php"; ?>
</head>

<body class="hold-transition login-page">
    <!-- <div class="container mt-5">
        <div class="card shadow p-4" style="max-width: 500px; margin: auto;">
            <h3 class="text-center mb-4">User Sign Up</h3>

            <?php //echo $message; 
            ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select" required>
                        <option value="">Select Role</option>
                        <option value="admin">Admin</option>
                        <option value="teacher">Teacher</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary w-100">Sign Up</button>
            </form>
        </div>
    </div> -->
    <div class="login-box px-lg-0 px-3" style="max-width: 550px; width: 100%;">
        <div class="card card-outline card-primary shadow-none">
            <div class="card-header text-center py-3 d-flex flex-column align-items-center">
                <div style="width: 70px; margin-bottom: 10px;">
                    <img src="<?php echo BASE_URL; ?>/assets/dist/img/logo.svg" alt=""
                        class="brand-image img-circle elevation-3"
                        style="width: 70px; height: 70px; object-fit: cover;">
                </div>
                <a href="<?php echo BASE_URL; ?>/auth/login.php" class="h3"
                    style="font-size: 30px; font-weight: 500; text-align: center;">
                    Guidance Counseling
                </a>
            </div>

            <div class="card-body">

                <form id="sign-up-form" autocomplete="off">
                    <!-- <div class="row">
                        <div class="col-12">
                            <div class="form-group mb-3">
                                <label for="username" class="form-label mb-1" style="font-size: 17px; font-weight: 500;">Username</label>
                                <input type="text" class="form-control" id="username" placeholder="Enter your username">
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group mb-3">
                                <label for="password" class="form-label mb-1" style="font-size: 17px; font-weight: 500;">Password</label>
                                <input type="password" class="form-control" id="password" placeholder="Enter your password">
                            </div>
                        </div>

                        <div class="col-12 py-2">
                            <button type="submit" class="btn btn-primary btn-block">Sign up</button>
                        </div>
                    </div> -->

                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" id="full_name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" id="username" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" id="role" class="form-select" required>
                            <option value="">Select Role</option>
                            <option value="admin">Admin</option>
                            <option value="teacher">Teacher</option>
                        </select>
                    </div>

                    <div class="col-12 py-2">
                        <button type="submit" class="btn btn-primary btn-block">Sign Up</button>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <p class="my-2 text-center">
                                Don't have an account? <a href="<?php echo BASE_URL; ?>/auth/login.php">Sign in</a>
                            </p>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </div>

    <?php include APPROOT . "/auth/partials/html.footer.php"; ?>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $("#sign-up-form").on("submit", async function (e) {
            e.preventDefault();

            try {
                const res = await fetch("<?php echo BASE_URL; ?>/api/users/register.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                        full_name: $("#full_name").val(),
                        username: $("#username").val(),
                        password: $("#password").val(),
                        role: $("#role").val()
                    })
                })

                const data = await res.json();

                if (!res.ok || !data.success) {
                    toastr.error(data.message || "Sign up failed", "Error");
                    return;
                }

                // ✅ Show success message
                // toastr.success("Account created successfully! Redirecting to login...", "Success");
                // ✅ SWEETALERT SUCCESS POPUP
                Swal.fire({
                    icon: "success",
                    title: "Account Created!",
                    title: "Account Created!",
                    text: "Your account has been successfully registered. Please wait for the admin to approve your account before you can log in.",
                    confirmButtonText: "OK"
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "<?php echo BASE_URL; ?>/auth/login.php";
                    }
                });
            } catch (error) {
                console.log(error);
            }
        })
    </script>
</body>

</html>