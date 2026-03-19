<script src="<?php echo BASE_URL; ?>assets/plugins/jquery/jquery.min.js"></script>
<script src="<?php echo BASE_URL; ?>assets/plugins/jquery-ui/jquery-ui.min.js"></script>
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<script src="<?php echo BASE_URL; ?>assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo BASE_URL; ?>assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<script src="<?php echo BASE_URL; ?>assets/dist/js/adminlte.js"></script>
<script src="<?php echo BASE_URL; ?>assets/plugins/select2/js/select2.full.min.js"></script>
<script src="<?php echo BASE_URL; ?>assets/plugins/bs-stepper/js/bs-stepper.min.js"></script>
<script>
  var url = window.location;

  // for sidebar menu entirely but not cover treeview
  $('ul.nav-sidebar a').filter(function() {
    if (this.href) {
      return this.href == url || url.href.indexOf(this.href) == 0;
    }
  }).addClass('active');

  // for the treeview
  $('ul.nav-treeview a').filter(function() {
    if (this.href) {
      return this.href == url || url.href.indexOf(this.href) == 0;
    }
  }).parentsUntil(".nav-sidebar > .nav-treeview").addClass('menu-open').prev('a').addClass('active');
</script>