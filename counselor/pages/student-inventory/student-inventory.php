<?php
require_once dirname(dirname(__DIR__)) . "/../config/db.php";
require_once dirname(dirname(__DIR__)) . "/../config/constants.php";
require_once dirname(dirname(__DIR__)) . "/../config/helper.php";

if (!isset($_SESSION["user_id"])) {
    echo "<script>window.location.href = '" . BASE_URL . "/auth/login.php';</script>";
    exit;
}
$user = getCurrentUser(htmlspecialchars($_SESSION["user_id"]));

if (!$user || $user["role"] !== "admin") {
    echo "<script>window.location.href = '" . BASE_URL . "/auth/login.php';</script>";
    exit;
}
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
                            <div class="card" style="box-shadow: rgba(33, 35, 38, 0.1) 0px 10px 10px -10px;">
                                <h5 class="card-header text-white bg-dark py-3 d-flex align-items-center"
                                    style="letter-spacing: 0.5px;">
                                    <i class="fas fa-users mr-2"></i> Student Inventory
                                </h5>

                                <div class="card-body py-3">
                                    <div class="row align-items-center mb-3">
                                        <div class="col-lg-5 mb-lg-0 col-12 mb-3">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fa fa-search"></i></span>
                                                </div>
                                                <input type="search" id="search-input" class="form-control" placeholder="Search by name">
                                            </div>
                                        </div>

                                        <div class="col-lg-auto ml-lg-auto d-grid">
                                            <a href="<?php echo BASE_URL; ?>/counselor/pages/student-inventory/register-student.php" class="btn btn-primary btn-block">
                                                <i class="fas fa-user-plus mr-1"></i> Register
                                            </a>
                                        </div>
                                    </div>

                                    <!-- Filter Section -->
                                    <div class="row">
                                        <div class="col-md-3 col-sm-6 mb-2">
                                            <select id="filter-grade" class="form-control form-control-sm">
                                                <option value="">All Grades</option>
                                                <option value="7">Grade 7</option>
                                                <option value="8">Grade 8</option>
                                                <option value="9">Grade 9</option>
                                                <option value="10">Grade 10</option>
                                                <option value="11">Grade 11</option>
                                                <option value="12">Grade 12</option>
                                            </select>
                                        </div>

                                        <div class="col-md-3 col-sm-6 mb-2">
                                            <select id="filter-section" class="form-control form-control-sm">
                                                <option value="">All Sections</option>
                                            </select>
                                        </div>



                                        <div class="col-md-3 col-sm-6 mb-2">
                                            <button id="btn-reset-filters" class="btn btn-secondary btn-sm btn-block">
                                                <i class="fas fa-redo mr-1"></i> Reset Filters
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Results Count -->
                                    <div class="row mt-2">
                                        <div class="col-12">
                                            <small class="text-muted">
                                                Showing <span id="results-count">0</span> student(s)
                                            </small>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-body py-0">
                                    <table class="table table-bordered table-hover table-striped">
                                        <thead>
                                            <tr class="text-uppercase">
                                                <th class="align-middle text-center" style="width: 50px">#</th>
                                                <th class="align-middle text-left">Name</th>
                                                <th class="align-middle text-center" style="width: 150px">Grade-Section</th>
                                                <th class="align-middle text-center" style="width: 200px">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="table-students"></tbody>
                                    </table>
                                </div>

                                <div class="card-body py-3 d-flex justify-content-end">
                                    <nav aria-label="Rounded pagination">
                                        <ul class="pagination pagination-sm mb-0">
                                            <li class="page-item disabled">
                                                <a class="page-link bg-light text-secondary border rounded-circle mr-1 d-flex align-items-center justify-content-center"
                                                    href="#" tabindex="-1" aria-disabled="true" style="width: 30px; height: 30px;">
                                                    &laquo;
                                                </a>
                                            </li>

                                            <li class="page-item active">
                                                <a class="page-link border rounded-circle mr-1 d-flex align-items-center justify-content-center"
                                                    href="#" style="width: 30px; height: 30px;">
                                                    1
                                                </a>
                                            </li>
                                            <li class="page-item">
                                                <a class="page-link border text-secondary rounded-circle mr-1 d-flex align-items-center justify-content-center"
                                                    href="#" style="width: 30px; height: 30px;">
                                                    2
                                                </a>
                                            </li>
                                            <li class="page-item">
                                                <a class="page-link border text-secondary rounded-circle d-flex align-items-center justify-content-center"
                                                    href="#" style="width: 30px; height: 30px;">
                                                    3
                                                </a>
                                            </li>

                                            <li class="page-item">
                                                <a class="page-link bg-light text-secondary border rounded-circle mx-1 d-flex align-items-center justify-content-center"
                                                    href="#" style="width:28px; height:28px;">
                                                    &raquo;
                                                </a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <?php include APPROOT . "/counselor/partials/html.footer.php"; ?>

    <script>
        $(document).ready(function() {
            let allStudents = [];
            let filteredStudents = [];

            async function fetchAllStudents() {
                try {
                    const res = await fetch("<?php echo BASE_URL; ?>/api/students/read-all-students.php");
                    const results = await res.json();
                    console.log(results);

                    if (!res.ok) throw new Error("Failed to fetch students");

                    allStudents = results;
                    populateSectionFilter();
                    applyFilters();
                } catch (error) {
                    console.error(error);
                    throw error;
                }
            }

            function populateSectionFilter() {
                const sections = [...new Set(allStudents.map(s => s.section))].sort();
                const $sectionFilter = $("#filter-section");

                $sectionFilter.find('option:not(:first)').remove();

                sections.forEach(section => {
                    if (section) {
                        $sectionFilter.append(`<option value="${section}">${section}</option>`);
                    }
                });
            }

            function applyFilters() {
                const searchTerm = $("#search-input").val().toLowerCase().trim();
                const gradeFilter = $("#filter-grade").val();
                const sectionFilter = $("#filter-section").val();
                const sortBy = $("#sort-by").val();

                filteredStudents = allStudents.filter(student => {
                    const matchesSearch = !searchTerm ||
                        student.first_name.toLowerCase().includes(searchTerm) ||
                        student.last_name.toLowerCase().includes(searchTerm) ||
                        student.middle_name.toLowerCase().includes(searchTerm);

                    const matchesGrade = !gradeFilter || student.current_year == gradeFilter;
                    const matchesSection = !sectionFilter || student.section === sectionFilter;

                    return matchesSearch && matchesGrade && matchesSection;
                });

                sortStudents(sortBy);
                displayStudents(filteredStudents);
                updateResultsCount();
            }

            function sortStudents(sortBy) {
                switch (sortBy) {
                    case 'name-asc':
                        filteredStudents.sort((a, b) =>
                            `${a.last_name} ${a.first_name}`.localeCompare(`${b.last_name} ${b.first_name}`)
                        );
                        break;
                    case 'name-desc':
                        filteredStudents.sort((a, b) =>
                            `${b.last_name} ${b.first_name}`.localeCompare(`${a.last_name} ${a.first_name}`)
                        );
                        break;
                    case 'grade-asc':
                        filteredStudents.sort((a, b) => a.current_year - b.current_year);
                        break;
                    case 'grade-desc':
                        filteredStudents.sort((a, b) => b.current_year - a.current_year);
                        break;
                }
            }

            function displayStudents(students) {
                $("#table-students").empty();

                if (students.length === 0) {
                    $("#table-students").append(`
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">
                                <i class="fas fa-search mr-2"></i>No students found
                            </td>
                        </tr>
                    `);
                    return;
                }

                students.forEach((student, index) => {
                    const row = `
                        <tr>
                            <td class="align-middle text-center">${index + 1}</td>
                            <td class="align-middle text-left">
                                ${student.first_name} ${student.middle_name}. ${student.last_name}
                            </td>
                            <td class="align-middle text-center">
                                grade ${student.current_year} - ${student.section}
                            </td>
                            <td class="align-middle text-center">
                                <a class="btn btn-success btn-sm mr-1" 
                                   href="<?php echo BASE_URL; ?>/counselor/pages/student-inventory/update-student.php?id=${student.id}"
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?php echo BASE_URL; ?>/counselor/pages/student-inventory/info.php?id=${student.id}" 
                                   class="btn btn-secondary btn-sm mr-1"
                                   title="Info">
                                    <i class="fas fa-print"></i>
                                </a>
                                <a href="#" 
                                   class="btn btn-danger btn-sm btn-delete" 
                                   data-id="${student.id}"
                                   title="Delete">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>`;
                    $("#table-students").append(row);
                });
            }

            function updateResultsCount() {
                $("#results-count").text(filteredStudents.length);
            }

            // Event Listeners
            $("#search-input").on("input", applyFilters);
            $("#filter-grade").on("change", applyFilters);
            $("#filter-section").on("change", applyFilters);
            $("#sort-by").on("change", applyFilters);

            $("#btn-reset-filters").on("click", function() {
                $("#search-input").val("");
                $("#filter-grade").val("");
                $("#filter-section").val("");
                $("#sort-by").val("name-asc");
                applyFilters();
            });

            // Initial fetch
            fetchAllStudents();

            // DELETE STUDENT
            $(document).on("click", ".btn-delete", async function(e) {
                e.preventDefault();

                const id = $(this).data("id");

                Swal.fire({
                    title: "Are you sure?",
                    text: "This student will be permanently deleted.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#3085d6",
                    confirmButtonText: "Yes, delete it!",
                    cancelButtonText: "Cancel"
                }).then(async (result) => {
                    if (result.isConfirmed) {
                        try {
                            const res = await fetch("<?php echo BASE_URL; ?>/api/students/delete_student.php", {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/json"
                                },
                                body: JSON.stringify({
                                    id
                                })
                            });

                            const data = await res.json();
                            console.log(data);

                            if (data.success) {
                                Swal.fire({
                                    icon: "success",
                                    title: "Deleted!",
                                    text: "Student has been deleted.",
                                    timer: 1500,
                                    showConfirmButton: false
                                });

                                fetchAllStudents();
                            } else {
                                Swal.fire({
                                    icon: "error",
                                    title: "Failed!",
                                    text: "Unable to delete student."
                                });
                            }
                        } catch (err) {
                            console.error(err);
                            Swal.fire({
                                icon: "error",
                                title: "Error",
                                text: "An error occurred. Check console."
                            });
                        }
                    }
                });
            });
        });
    </script>

</body>

</html>