<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>

    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>

<!-- TOP HEADER -->

<div class="top-header">

    <div class="container top-header-flex">

        <div class="top-left">

            <div class="top-item">
                <span class="top-icon">
                    <i class="fas fa-phone-alt"></i>
                </span>
                <span>087 245 0049 / 01 8137811</span>
            </div>

            <div class="top-item desktop-only">
                <span class="top-icon">
                    <i class="fas fa-envelope"></i>
                </span>
                <span>contact@sample.ie</span>
            </div>

            <div class="top-item desktop-only">
                <span class="top-icon">
                    <i class="far fa-clock"></i>
                </span>
                <span>Mon-Thu: 8:00 am to 9:00 pm</span>
            </div>

        </div>

        <div class="top-right">

            <a href="#">
                <img src="http://localhost/matsiodevelopertask/wp-content/uploads/2026/05/fb.png" alt="">
            </a>

            <a href="#">
                <img src="https://cdn-icons-png.flaticon.com/512/733/733579.png" alt="">
            </a>

            <a href="#">
                <img src="http://localhost/matsiodevelopertask/wp-content/uploads/2026/05/ln.png" alt="">
            </a>

        </div>

    </div>

</div>

<!-- MAIN HEADER -->

<header class="main-header">

    <div class="container header-flex">

        <div class="logo">
            <img src="http://localhost/matsiodevelopertask/wp-content/uploads/2026/05/Group-5870.png" alt="Logo">
        </div>

        <div class="hamburger" onclick="toggleMenu()">
            <i class="fas fa-bars"></i>
        </div>

        <nav class="main-menu" id="mainMenu">

            <ul>

                <li><a href="#">Home</a></li>
                <li><a href="#">Services</a></li>
                <li><a href="#">About Us</a></li>
                <li><a href="#">Order Company</a></li>
                <li><a href="#">Apply For Tax Rebate</a></li>
                <li><a href="#">Blog</a></li>
                <li><a href="#">Contact Us</a></li>

            </ul>

        </nav>

    </div>

</header>

<script>
function toggleMenu() {
    document.getElementById("mainMenu").classList.toggle("active");
}
</script>