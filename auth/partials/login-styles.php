<?php
// Lightweight styles for login page only
?>
<!-- Google Fonts (preconnect for faster loading) -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@300;400;600;700&display=swap"
    rel="stylesheet">

<!-- Font Awesome (CDN - faster loading) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Bootstrap 4 CSS (CDN - faster loading) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

<!-- Custom Login Styles -->
<link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/pages/login.css">

<!-- Favicon -->
<link rel="icon" href="<?php echo BASE_URL; ?>/assets/dist/img/logo.svg">

<style>
    /* Inline critical styles for faster initial render */
    body {
        font-family: 'Source Sans Pro', sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
    }

    .login-page {
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>