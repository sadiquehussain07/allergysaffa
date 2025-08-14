<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php wp_title('|', true, 'right'); ?><?php bloginfo('name'); ?></title>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="header-container">
        <div class="site-logo">
            <h1><a href="<?php echo esc_url(home_url('/')); ?>">Allergy<span>Saffa</span></a></h1>
        </div>
        <div class="contact-info">
            <p>Expert Allergy & Immunology Care</p>
            <p class="phone-number">(555) 123-4567</p>
            <p>Mon-Fri: 8AM-5PM</p>
        </div>
    </div>
</header>

<nav class="main-navigation">
    <div class="nav-container">
        <ul class="main-menu">
            <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
            <li><a href="#services">Services</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#contact">Contact</a></li>
            <li><a href="<?php echo esc_url(home_url('/appointments')); ?>">Appointments</a></li>
        </ul>
    </div>
</nav>