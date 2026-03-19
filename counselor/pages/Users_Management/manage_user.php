<?php
require_once dirname(dirname(__DIR__)) . "/../config/db.php";
require_once dirname(dirname(__DIR__)) . "/../config/constants.php";
require_once dirname(dirname(__DIR__)) . "/../config/helper.php";

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');

    if ($_POST['action'] === 'add') {
        $full_name = $_POST['full_name'];
        $username = $_POST['username'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $role = $_POST['role'];

        try {
            $stmt = $conn->prepare("INSERT INTO users (full_name, username, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$full_name, $username, $password, $role]);
            echo json_encode(['success' => true, 'message' => 'User added successfully']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error adding user: ' . $e->getMessage()]);
        }
        exit;
    }

    if ($_POST['action'] === 'edit') {
        $user_id = $_POST['user_id'];
        $full_name = $_POST['full_name'];
        $username = $_POST['username'];
        $role = $_POST['role'];

        try {
            if (!empty($_POST['password'])) {
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET full_name=?, username=?, password=?, role=? WHERE user_id=?");
                $stmt->execute([$full_name, $username, $password, $role, $user_id]);
            } else {
                $stmt = $conn->prepare("UPDATE users SET full_name=?, username=?, role=? WHERE user_id=?");
                $stmt->execute([$full_name, $username, $role, $user_id]);
            }
            echo json_encode(['success' => true, 'message' => 'User updated successfully']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error updating user: ' . $e->getMessage()]);
        }
        exit;
    }

    if ($_POST['action'] === 'delete') {
        $user_id = $_POST['user_id'];

        try {
            $stmt = $conn->prepare("DELETE FROM users WHERE user_id=?");
            $stmt->execute([$user_id]);
            echo json_encode(['success' => true, 'message' => 'User deleted successfully']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error deleting user: ' . $e->getMessage()]);
        }
        exit;
    }
}

// Fetch all users
$users_query = "SELECT * FROM users ORDER BY user_id DESC";
$users_result = $conn->query($users_query);
$users = $users_result->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo APP_NAME; ?> | Users Management</title>
    <?php include APPROOT . "/counselor/partials/html.head.php"; ?>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <?php include APPROOT . "/counselor/partials/navbar.php"; ?>
    <?php include APPROOT . "/counselor/partials/sidebar.php"; ?>

    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Users Management</h1>
                    </div>
                    <!-- <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active">Manage Users</li>
                        </ol>
                    </div> -->
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                <div class="card">
                    <!-- <div class="card-header">
                        <h2 class="card-title">Users List</h2>
                        <div class="card-tools">
                            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addUserModal">
                                <i class="fas fa-plus"></i> Add New User
                            </button>
                        </div>
                    </div> -->
                    <div class="card-body">
                        <table id="usersTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Full Name</th>
                                    <th>Username</th>
                                    <th>Role</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td><?php echo $user['user_id']; ?></td>
                                        <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                                        <td>
                                            <span
                                                class="badge badge-<?php echo $user['role'] === 'admin' ? 'danger' : 'info'; ?>">
                                                <?php echo ucfirst($user['role']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-info view-user"
                                                data-id="<?php echo $user['user_id']; ?>"
                                                data-name="<?php echo htmlspecialchars($user['full_name']); ?>"
                                                data-username="<?php echo htmlspecialchars($user['username']); ?>"
                                                data-role="<?php echo $user['role']; ?>">
                                                <i class="fas fa-eye"></i> View
                                            </button>

                                            <button class="btn btn-sm btn-danger delete-user"
                                                data-id="<?php echo $user['user_id']; ?>"
                                                data-name="<?php echo htmlspecialchars($user['full_name']); ?>">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <!-- Edit User Modal -->
    <div class="modal fade" id="editUserModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit User</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form id="editUserForm">
                    <input type="hidden" name="user_id" id="edit_user_id">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="full_name" id="edit_full_name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" id="edit_username" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Password (leave blank to keep current)</label>
                            <input type="password" name="password" id="edit_password" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Role</label>
                            <select name="role" id="edit_role" class="form-control" required>
                                <option value="admin">Admin</option>
                                <option value="teacher">Teacher</option>
                                <option value="counselor">Counselor</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View User Modal -->
    <div class="modal fade" id="viewUserModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h5 class="modal-title text-white">User Account Details</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-4"><strong>User ID:</strong></div>
                        <div class="col-8" id="view_user_id"></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-4"><strong>Full Name:</strong></div>
                        <div class="col-8" id="view_full_name"></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-4"><strong>Username:</strong></div>
                        <div class="col-8" id="view_username"></div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-4"><strong>Role:</strong></div>
                        <div class="col-8">
                            <span class="badge badge-lg" id="view_role_badge"></span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <?php include APPROOT . "/counselor/partials/html.footer.php"; ?>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>

    <script>
        $(document).ready(function () {
            // Initialize DataTable
            $('#usersTable').DataTable({
                "responsive": true,
                "lengthChange": true,
                "autoWidth": false,
            });

            // Add User Form Submit
            $('#addUserForm').on('submit', function (e) {
                e.preventDefault();
                $.ajax({
                    url: '',
                    type: 'POST',
                    data: $(this).serialize() + '&action=add',
                    dataType: 'json',
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $('#addUserModal').modal('hide');
                            location.reload();
                        } else {
                            toastr.error(response.message);
                        }
                    }
                });
            });

            // View User Button Click - Using event delegation for DataTables
            $(document).on('click', '.view-user', function () {
                $('#view_user_id').text($(this).data('id'));
                $('#view_full_name').text($(this).data('name'));
                $('#view_username').text($(this).data('username'));
                $('#view_password').val($(this).data('password'));

                const role = $(this).data('role');
                const badgeClass = role === 'admin' ? 'badge-danger' : 'badge-info';
                $('#view_role_badge').text(role.charAt(0).toUpperCase() + role.slice(1))
                    .removeClass('badge-danger badge-info')
                    .addClass(badgeClass);

                $('#viewUserModal').modal('show');
            });

            // Toggle Password Visibility
            $('#togglePassword').on('click', function () {
                const passwordField = $('#view_password');
                const icon = $('#toggleIcon');

                if (passwordField.attr('type') === 'password') {
                    passwordField.attr('type', 'text');
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    passwordField.attr('type', 'password');
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });

            // Edit User Form Submit
            $('#editUserForm').on('submit', function (e) {
                e.preventDefault();
                $.ajax({
                    url: '',
                    type: 'POST',
                    data: $(this).serialize() + '&action=edit',
                    dataType: 'json',
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $('#editUserModal').modal('hide');
                            location.reload();
                        } else {
                            toastr.error(response.message);
                        }
                    }
                });
            });

            // Delete User Button Click - Using event delegation for DataTables
            // $(document).on('click', '.delete-user', function() {
            //     const userId = $(this).data('id');
            //     const userName = $(this).data('name');

            //     if (confirm('Are you sure you want to delete user: ' + userName + '?')) {
            //         $.ajax({
            //             url: '',
            //             type: 'POST',
            //             data: {
            //                 action: 'delete',
            //                 user_id: userId
            //             },
            //             dataType: 'json',
            //             success: function(response) {
            //                 if (response.success) {
            //                     toastr.success(response.message);
            //                     location.reload();
            //                 } else {
            //                     toastr.error(response.message);
            //                 }
            //             }
            //         });
            //     }
            // });
            $(document).on('click', '.delete-user', function () {
                const userId = $(this).data('id');
                const userName = $(this).data('name');

                Swal.fire({
                    title: 'Are you sure?',
                    text: `Do you want to delete user: ${userName}?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33', // red for delete
                    cancelButtonColor: '#3085d6', // blue for cancel
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Perform AJAX request
                        $.ajax({
                            url: '', // your delete URL
                            type: 'POST',
                            data: {
                                action: 'delete',
                                user_id: userId
                            },
                            dataType: 'json',
                            success: function (response) {
                                if (response.success) {
                                    Swal.fire(
                                        'Deleted!',
                                        response.message,
                                        'success'
                                    ).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire(
                                        'Error!',
                                        response.message,
                                        'error'
                                    );
                                }
                            },
                            error: function (xhr, status, error) {
                                Swal.fire(
                                    'Error!',
                                    'Something went wrong: ' + error,
                                    'error'
                                );
                            }
                        });
                    }
                });
            });
        });
    </script>
</body>

</html>