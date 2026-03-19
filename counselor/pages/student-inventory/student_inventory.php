<?php
require_once dirname(dirname(__DIR__)) . "/../config/db.php";
require_once dirname(dirname(__DIR__)) . "/../config/constants.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: " . BASE_URL . "/dashboard");
    exit;
}

$isPrintMode = isset($_GET['print']) && $_GET['print'] == 'true';

?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo APP_NAME; ?> | Student Inventory</title>

    <?php include APPROOT . "/counselor/partials/html.head.php"; ?>
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">

        <?php include APPROOT . "/counselor/partials/navbar.php"; ?>
        <?php include APPROOT . "/counselor/partials/sidebar.php"; ?>

        <div class="content-wrapper pt-3">
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card shadow-sm">
                                <div class="card-header bg-navy py-3">
                                    <h3 class="card-title text-white" style="letter-spacing: 0.6px;">
                                        Student Inventory
                                    </h3>
                                </div>

                                <div class="card-body py-3">
                                    <div class="row">
                                        <div class="col-4">
                                            <input type="text" id="search-student" class="form-control" placeholder="Search">

                                        </div>

                                        <div class="col-auto ml-auto">
                                            <a href="<?php echo BASE_URL; ?>/counselor/pages/student-inventory/register_student.php" class="btn btn-primary btn-block">
                                                <i class="fas fa-plus mr-1"></i> New
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body py-0">
                                    <table class="table table-bordered table-hover table-striped">
                                        <thead>
                                            <tr>
                                                <th class="align-middle text-center" style="width: 10px">#</th>
                                                <th class="align-middle text-left">Name</th>
                                                <th class="align-middle text-center" style="width: 100px">Grade Level</th>"></th>
                                                <th class="align-middle text-center" style="width: 200px">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="table-students"></tbody>
                                    </table>
                                </div>

                                <div class="card-body pb-4">
                                    <ul class="pagination pagination-sm m-0 float-right">
                                        <li class="page-item"><a class="page-link" href="#">&laquo;</a></li>
                                        <li class="page-item"><a class="page-link" href="#">1</a></li>
                                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                                        <li class="page-item"><a class="page-link" href="#">&raquo;</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <?php include APPROOT . "/counselor/partials/html.footer.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // $(document).ready(function() {
        //     let all_students = []
        //     async function fetchAllStudents() {
        //         try {
        //             const res = await fetch("<?php echo BASE_URL; ?>/api/students/read_registered_students.php");
        //             const results = await res.json();
        //             all_students = results;
        //             console.log(results);

        //             renderTable(all_students);

        //             if (!res.ok) throw new Error("Failed to fetch students");

        //             $("#table-students").empty();

        //             results.forEach((student, index) => {
        //                 const row = `
        //                     <tr>
        //                         <td class="align-middle text-center">${index + 1}</td>
        //                         <td class="align-middle text-left">${student.STUDENT_NAME}</td>
        //                         <td class="align-middle text-center">
        //                             <a href="<?php echo BASE_URL; ?>/counselor/pages/student-inventory/edit_student.php?id=${student.id}" class="btn btn-success btn-sm mr-1">
        //                                 <i class="fas fa-edit mr-1"></i> Edit
        //                             </a>
        //                             <a data-id="${student.id}" class="btn btn-danger btn-sm delete-btn">
        //                                 <i class="fas fa-trash mr-1"></i> Delete
        //                             </a>
        //                         </td>
        //                     </tr>`;

        //                 $("#table-students").append(row);
        //             });

        //             // ✅ Attach delete event with SweetAlert
        //             $(".delete-btn").on("click", async function() {
        //                 const id = $(this).data("id");
        //                 const row = $(this).closest("tr");

        //                 // SweetAlert confirmation
        //                 const confirmDelete = await Swal.fire({
        //                     title: "Delete Student?",
        //                     text: "This action cannot be undone.",
        //                     icon: "warning",
        //                     showCancelButton: true,
        //                     confirmButtonColor: "#d33",
        //                     cancelButtonColor: "#3085d6",
        //                     confirmButtonText: "Yes, delete it!",
        //                     cancelButtonText: "Cancel"
        //                 });

        //                 if (!confirmDelete.isConfirmed) return;

        //                 try {
        //                     const res = await fetch(`<?php echo BASE_URL; ?>/api/students/delete_student.php?id=${id}`, {
        //                         method: "DELETE"
        //                     });

        //                     const data = await res.json();

        //                     if (res.ok) {
        //                         await Swal.fire({
        //                             title: "Deleted!",
        //                             text: data.message || "Student record deleted successfully.",
        //                             icon: "success",
        //                             timer: 2000,
        //                             showConfirmButton: false
        //                         });
        //                         row.remove();
        //                     } else {
        //                         Swal.fire("Error", data.message || "Failed to delete student.", "error");
        //                     }

        //                 } catch (err) {
        //                     console.error("Delete error:", err);
        //                     Swal.fire("Error", "An error occurred while deleting the student.", "error");
        //                 }
        //             });
        //         } catch (error) {
        //             console.error(error);
        //             Swal.fire("Error", "Failed to fetch students.", "error");
        //             throw error;
        //         }
        //     }


        //     // Function to render the table
        //     function renderTable(students) {
        //         $("#table-students").empty();

        //         students.forEach((student, index) => {
        //             const row = `
        //     <tr>
        //         <td class="align-middle text-center">${index + 1}</td>
        //         <td class="align-middle text-left">${student.STUDENT_NAME}</td>
        //         <td class="align-middle text-center">
        //             <a href="<?php echo BASE_URL; ?>/counselor/pages/student-inventory/edit_student.php?id=${student.id}" class="btn btn-success btn-sm mr-1">
        //                 <i class="fas fa-edit mr-1"></i> Edit
        //             </a>
        //             <a data-id="${student.id}" class="btn btn-danger btn-sm delete-btn">
        //                 <i class="fas fa-trash mr-1"></i> Delete
        //             </a>
        //         </td>
        //     </tr>`;
        //             $("#table-students").append(row);
        //         });

        //         attachDeleteEvents();
        //     }

        //     // Reattach delete button events
        //     function attachDeleteEvents() {
        //         $(".delete-btn").off("click").on("click", async function() {
        //             const id = $(this).data("id");
        //             const row = $(this).closest("tr");

        //             const confirmDelete = await Swal.fire({
        //                 title: "Delete Student?",
        //                 text: "This action cannot be undone.",
        //                 icon: "warning",
        //                 showCancelButton: true,
        //                 confirmButtonColor: "#d33",
        //                 cancelButtonColor: "#3085d6",
        //                 confirmButtonText: "Yes, delete it!",
        //                 cancelButtonText: "Cancel"
        //             });

        //             if (!confirmDelete.isConfirmed) return;

        //             try {
        //                 const res = await fetch(`<?php echo BASE_URL; ?>/api/students/delete_student.php?id=${id}`, {
        //                     method: "DELETE"
        //                 });

        //                 const data = await res.json();

        //                 if (res.ok) {
        //                     await Swal.fire({
        //                         title: "Deleted!",
        //                         text: data.message || "Student record deleted successfully.",
        //                         icon: "success",
        //                         timer: 2000,
        //                         showConfirmButton: false
        //                     });
        //                     row.remove();
        //                 } else {
        //                     Swal.fire("Error", data.message || "Failed to delete student.", "error");
        //                 }

        //             } catch (err) {
        //                 console.error("Delete error:", err);
        //                 Swal.fire("Error", "An error occurred while deleting the student.", "error");
        //             }
        //         });
        //     }


        //     // Filter as user types
        //     $("#search-student").on("keyup", function() {
        //         const query = $(this).val().toLowerCase();
        //         const filtered = allStudents.filter(student =>
        //             student.STUDENT_NAME.toLowerCase().includes(query)
        //         );
        //         renderTable(filtered);
        //     });

        //     // Initial fetch
        //     fetchAllStudents();

        // })

        $(document).ready(function() {
            let all_students = [];

            async function fetchAllStudents() {
                try {
                    const res = await fetch("<?php echo BASE_URL; ?>/api/students/read_registered_students.php");

                    if (!res.ok) throw new Error("Failed to fetch students");

                    const results = await res.json();
                    all_students = results; // store for filtering
                    renderTable(all_students);
                } catch (error) {
                    console.error(error);
                    Swal.fire("Error", "Failed to fetch students.", "error");
                }
            }

            function renderTable(students) {
                $("#table-students").empty();

                students.forEach((student, index) => {
                    const row = `
                <tr>
                    <td class="align-middle text-center">${index + 1}</td>
                    <td class="align-middle text-left">${student.STUDENT_NAME}</td>
                    <td class="align-middle text-center">
                        <div class="d-inline-flex gap-1">
                            <a href="<?php echo BASE_URL; ?>/counselor/pages/student-inventory/edit_student.php?id=${student.id}" class="btn btn-success btn-sm mr-1">
                                <i class="fas fa-edit mr-1"></i> Edit
                            </a>
                            <a data-id="${student.id}" class="btn btn-danger btn-sm delete-btn mr-1">
                                <i class="fas fa-trash mr-1"></i> Delete
                            </a>
                            <a data-id="${student.id}" class="btn btn-success btn-sm print-btn mr-1">
                                <i class="fas fa-print mr-1"></i> Print
                            </a>
                        </div>
                    </td>
                </tr>`;
                    $("#table-students").append(row);
                });

                attachDeleteEvents();
            }

            function attachDeleteEvents() {
                $(".delete-btn").off("click").on("click", async function() {
                    const id = $(this).data("id");
                    const row = $(this).closest("tr");

                    const confirmDelete = await Swal.fire({
                        title: "Delete Student?",
                        text: "This action cannot be undone.",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#d33",
                        cancelButtonColor: "#3085d6",
                        confirmButtonText: "Yes, delete it!",
                        cancelButtonText: "Cancel"
                    });

                    if (!confirmDelete.isConfirmed) return;

                    try {
                        const res = await fetch(`<?php echo BASE_URL; ?>/api/students/delete_student.php?id=${id}`, {
                            method: "DELETE"
                        });

                        const data = await res.json();

                        if (res.ok) {
                            await Swal.fire({
                                title: "Deleted!",
                                text: data.message || "Student record deleted successfully.",
                                icon: "success",
                                timer: 2000,
                                showConfirmButton: false
                            });
                            row.remove();
                        } else {
                            Swal.fire("Error", data.message || "Failed to delete student.", "error");
                        }

                    } catch (err) {
                        console.error("Delete error:", err);
                        Swal.fire("Error", "An error occurred while deleting the student.", "error");
                    }
                });
            }

            // Filter as user types
            $("#search-student").on("keyup", function() {
                const query = $(this).val().toLowerCase();
                const filtered = all_students.filter(student =>
                    student.STUDENT_NAME.toLowerCase().includes(query)
                );
                renderTable(filtered);
            });

            // Initial fetch
            fetchAllStudents();
        });

        // Handle print button click
        $(document).on("click", ".print-btn", function() {
            const studentId = $(this).data("id");

            // Open the student's edit page in a new tab, with print mode enabled
            const printUrl = `<?php echo BASE_URL; ?>/counselor/pages/student-inventory/edit_student.php?id=${studentId}&print=true`;
            // const printWindow = window.open(printUrl, "_blank");
            window.location.href = printUrl;

            // Optional: auto-print once loaded
            printWindow.onload = function() {
                printWindow.focus();
                printWindow.print();
            };
        });
    </script>
</body>

</html>