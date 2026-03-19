<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <a href="<?php echo BASE_URL; ?>/counselor/pages/dashboard.php" class="brand-link">
    <img src="<?php echo BASE_URL; ?>/assets/dist/img/logo.svg" alt="logo" class="brand-image img-circle elevation-3"
      style="opacity: .8">
    <span class="brand-text font-weight-light">Guidance</span>
  </a>


  <div class="sidebar">
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <li class="nav-item">
          <a href="<?php echo BASE_URL; ?>/counselor/pages/dashboard.php" class="nav-link">
            <i class="nav-icon fas fa-th-large"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-users"></i>
            <p>
              Student Inventory
              <i class="fas fa-angle-left right"></i>
            </p>
          </a>


          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="<?php echo BASE_URL; ?>/counselor/pages/student-inventory/student-inventory.php"
                class="nav-link">
                <i class="nav-icon fas fa-cog" style="font-size: 13px;"></i>
                <p>Students</p>
              </a>
            </li>
            <!-- <li class="nav-item">
              <a href="<?php echo BASE_URL; ?>/counselor/pages/student-inventory/register-student.php" class="nav-link">
                <i class="nav-icon fas fa-cog" style="font-size: 13px;"></i>
                <p>Register</p>
              </a>
            </li> -->
            <!-- <li class="nav-item">
              <a class="nav-link" href="<?php echo BASE_URL; ?>/counselor/pages/student-inventory/update-student.php">
                <i class="nav-icon fas fa-cog" style="font-size: 13px;"></i>
                <p>Update</p>
              </a>
            </li> -->
          </ul>
        </li>

        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-share-square"></i>
            <p>Referrals
              <i class="fas fa-angle-left right"></i>
            </p>
          </a>

          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="<?php echo BASE_URL; ?>/counselor/pages/referrals.php" class="nav-link">
                <i class="nav-icon fas fa-folder-open" style="font-size: 13px;"></i>
                <p>Records</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="<?php echo BASE_URL; ?>/counselor/pages/referrals/acknowledgement.php" class="nav-link">
                <i class="nav-icon fas fa-pen" style="font-size: 13px;"></i>
                <p>Acknowledgement</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="<?php echo BASE_URL; ?>/counselor/pages/referrals/student_consent.php" class="nav-link">
                <i class="nav-icon fas fa-file-signature" style="font-size: 13px;"></i>
                <p>Consent Form</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="<?php echo BASE_URL; ?>/counselor/pages/referrals/session-summaries-table.php" class="nav-link">
                <i class="nav-icon fas fa-clipboard-list" style="font-size: 13px;"></i>
                <p>Session Summaries</p>
              </a>
            </li>
          </ul>
        </li>

        <!-- <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon fas fa-share-square"></i>
            <p>
              Users Management
              <i class="fas fa-angle-left right"></i>
            </p>
            <ul class="nav nav-trreeview">
              <li class="nav-item"></li>
            </ul>
          </a>
        </li> -->
        <li class="nav-item">
          <a href="<?php echo BASE_URL; ?>/counselor/pages/Users_Management/" class="nav-link">
            <i class="nav-icon fas fa-users-cog"></i>
            <p>Users Management</p>
          </a>
        </li>

    </nav>
  </div>

</aside>