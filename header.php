<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class( 'fitness-wow' ); ?>>
<?php wp_body_open(); ?>

<!-- Skip to content — a11y -->
<a href="#main-content" class="skip-link">Przejdź do treści</a>

<!-- Scroll progress bar -->
<div class="scroll-progress" aria-hidden="true"></div>

<!-- ================================================================
     HEADER — Sticky with auto-hide
     ================================================================ -->
<header class="site-header" id="site-header">
    <div class="header-inner">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo" aria-label="FitForma Studio — Strona główna">
            <span class="logo-mark">FF</span>
            <span class="logo-text">FitForma</span>
        </a>

        <nav class="main-nav" aria-label="Nawigacja główna">
            <ul>
                <li><a href="<?php echo esc_url( home_url( '/#uslugi' ) ); ?>">Zajęcia</a></li>
                <li><a href="<?php echo esc_url( home_url( '/#o-nas' ) ); ?>">O nas</a></li>
                <li><a href="<?php echo esc_url( home_url( '/#cennik' ) ); ?>">Cennik</a></li>
                <li><a href="<?php echo esc_url( home_url( '/#faq' ) ); ?>">FAQ</a></li>
            </ul>
        </nav>

        <a href="<?php echo esc_url( home_url( '/#kontakt' ) ); ?>" class="header-cta btn btn-accent btn-sm">Pierwszy trening gratis</a>

        <button class="nav-toggle" aria-label="Otwórz menu" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

<!-- Mobile nav overlay -->
<div class="mobile-nav" id="mobile-nav" aria-hidden="true">
    <nav aria-label="Menu mobilne">
        <ul>
            <li><a href="<?php echo esc_url( home_url( '/#uslugi' ) ); ?>">Zajęcia</a></li>
            <li><a href="<?php echo esc_url( home_url( '/#o-nas' ) ); ?>">O nas</a></li>
            <li><a href="<?php echo esc_url( home_url( '/#cennik' ) ); ?>">Cennik</a></li>
            <li><a href="<?php echo esc_url( home_url( '/#faq' ) ); ?>">FAQ</a></li>
        </ul>
        <a href="<?php echo esc_url( home_url( '/#kontakt' ) ); ?>" class="btn btn-accent btn-block">Pierwszy trening gratis</a>
    </nav>
</div>

<main id="main-content">
