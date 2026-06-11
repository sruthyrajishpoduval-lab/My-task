<?php get_header(); ?>

<?php

$show_message = false;

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_tax_form'])){

    $show_message = true;

}

?>

<!-- HERO SECTION -->

<section class="hero-section">

    <div class="overlay"></div>

    <div class="container hero-content">

        <!-- LEFT CONTENT -->

        <div class="hero-left">

            <h1>
                Take The Right Step
                For Your Business
            </h1>

            <p>
                Tax Associate is a leading consultancy firm that provides simple,
                effective company registration, and accounting solutions to
                enterprises in Ireland.
            </p>

            <a href="#" class="hero-btn">
                Get Started
            </a>

        </div>

        <!-- RIGHT FORM -->

      <div class="hero-form">

    <h2>Apply For Tax Rebate Now</h2>

    <?php echo do_shortcode('[contact-form-7 id="1d654d6" title="Contact form 1"]'); ?>

</div>

    </div>

</section>

<!-- SERVICES SECTION -->

<section class="services-section">

    <div class="container services-grid">

        <!-- BOX 1 -->

        <div class="service-box">

            <div class="service-icon">

                <img src="http://localhost/matsiodevelopertask/wp-content/uploads/2026/05/service1.png" alt="">

            </div>

            <h3>Start Up Services</h3>

            <p>
                We support entrepreneurs to build their businesses by providing
                them with the ideal company formation legal services.
            </p>

        </div>

        <!-- BOX 2 -->

        <div class="service-box">

            <div class="service-icon">

                <img src="http://localhost/matsiodevelopertask/wp-content/uploads/2026/05/service2.png" alt="">

            </div>

            <h3>Finance & Accounting</h3>

            <p>
                We provide our clients with the best in the market, accounting,
                and financial services to help accelerate their business growth.
            </p>

        </div>

        <!-- BOX 3 -->

        <div class="service-box">

            <div class="service-icon">

                <img src="http://localhost/matsiodevelopertask/wp-content/uploads/2026/05/service3.png" alt="">

            </div>

            <h3>Risk & Assurance</h3>

            <p>
                We offer risk and assurance services for new as well as
                established businesses to help them reduce risks and overcome
                any disruption.
            </p>

        </div>

    </div>

</section>

<?php get_footer(); ?>