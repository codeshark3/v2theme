<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="site-header__container container">
        <div class="site-header__inner">
            <!-- Logo -->
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-header__brand" rel="home">
                <?php if ( has_custom_logo() ) : ?>
                    <?php
                    echo wp_get_attachment_image(
                        get_theme_mod( 'custom_logo' ),
                        'full',
                        false,
                        array(
                            'class' => 'site-header__logo-img',
                            'alt'   => get_bloginfo( 'name' ),
                        )
                    );
                    ?>
                <?php else : ?>
                    <div class="site-header__logo-icon">
                        <span>C</span>
                    </div>
                <?php endif; ?>
                <span class="site-header__logo-text">Cedisense</span>
            </a>

            <!-- Desktop Nav -->
            <nav class="site-header__nav">
                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'primary',
                        'container'      => false,
                        'menu_class'     => 'site-header__menu',
                        'fallback_cb'    => false,
                        'depth'          => 2,
                        'walker'         => new V2Theme_Primary_Nav_Walker(),
                    )
                );
                ?>
                <a href="#" class="btn btn--primary" data-open-cedisense-lead>Join the waitlist</a>
            </nav>

            <!-- Mobile Menu Toggle -->
            <button class="site-header__mobile-toggle" aria-label="Toggle menu" aria-expanded="false" data-menu-toggle>
                <svg class="icon-menu" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/>
                </svg>
                <svg class="icon-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;">
                    <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Nav -->
    <div class="site-header__mobile-nav" style="display: none;" data-mobile-menu>
        <div class="site-header__mobile-inner">
            <?php
            wp_nav_menu(
                array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'site-header__mobile-menu',
                    'fallback_cb'    => false,
                    'depth'          => 2,
                    'walker'         => new V2Theme_Primary_Nav_Walker(),
                )
            );
            ?>
            <a href="#" class="btn btn--primary btn--full" data-open-cedisense-lead>Join the waitlist</a>
        </div>
    </div>

    <div class="nav-dropdown-backdrop" data-nav-dropdown-backdrop hidden aria-hidden="true"></div>
</header>
<main class="site-main">
