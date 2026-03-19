<nav class="main-header navbar navbar-expand navbar-white navbar-light">
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
    </li>
  </ul>

  <ul class="navbar-nav ml-auto">
    <li class="nav-item dropdown user-menu">
      <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
        <!-- <img src="<?php echo BASE_URL; ?>/assets/dist/img/user2-160x160.jpg" class="user-image img-circle elevation-2"
          alt="User Image"> -->
        <img src="<?php echo BASE_URL; ?>/assets/dist/img/default_avatar.png" class="user-image img-circle elevation-2"
          alt="User Image">
      </a>
      <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
        <!-- User image -->
        <li class="user-header bg-primary">
          <!-- <img src="<?php echo BASE_URL; ?>/assets/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image"> -->
          <img src="<?php echo BASE_URL; ?>/assets/dist/img/default_avatar.png" class="img-circle elevation-2"
            alt="User Image">

          <p>
            <?php //echo htmlspecialchars(strtoupper($user["username"]));  
            ?>
            Admin
            <small><?php //echo htmlspecialchars(ucfirst($user["role"]));  
            ?></small>
          </p>
        </li>

        <li class="user-footer">
          <a href="#" class="btn btn-default btn-flat">Profile</a>
          <a href="<?php echo BASE_URL; ?>/auth/logout.php" class="btn btn-default btn-flat float-right">Sign out</a>
        </li>
      </ul>
    </li>
  </ul>
</nav>