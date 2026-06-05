</main><!-- /.site-main -->

<footer class="site-footer">
    <div class="site-footer__container container">
        <div class="site-footer__grid">
            <div class="site-footer__brand-col">
                <div class="site-footer__brand">
                    <?php
                    $footer_logo_id = get_theme_mod( 'footer_logo' );
                    if ( $footer_logo_id ) :
                        $footer_logo_url = wp_get_attachment_image_url( $footer_logo_id, 'full' );
                        ?>
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                            <img src="<?php echo esc_url( $footer_logo_url ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="custom-logo">
                        </a>
                    <?php elseif ( has_custom_logo() ) : ?>
                        <?php the_custom_logo(); ?>
                    <?php else : ?>
                        <div class="site-footer__logo-icon">
                            <span>C</span>
                        </div>
                        <span class="site-footer__logo-text">CediSense</span>
                    <?php endif; ?>
                </div>
                <p class="site-footer__description">
                    Making personal finance simple and accessible for young Ghanaians. Take control of your money today.
                </p>
                <?php
                v2theme_render_social_links(
                    array(
                        'wrapper_class' => 'site-footer__socials',
                        'link_class'    => 'site-footer__social-link',
                    )
                );
                ?>
            </div>

            <div class="site-footer__nav-col">
                <p class="site-footer__nav-title"><?php esc_html_e( 'Tools', 'v2theme' ); ?></p>
                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'footer_tools',
                        'container'      => false,
                        'menu_class'     => 'site-footer__nav-list',
                        'fallback_cb'    => false,
                        'depth'          => 1,
                    )
                );
                ?>
            </div>

            <div class="site-footer__nav-col">
                <p class="site-footer__nav-title"><?php esc_html_e( 'Blog', 'v2theme' ); ?></p>
                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'footer_blog',
                        'container'      => false,
                        'menu_class'     => 'site-footer__nav-list',
                        'fallback_cb'    => false,
                        'depth'          => 1,
                    )
                );
                ?>
            </div>

            <div class="site-footer__nav-col">
                <p class="site-footer__nav-title"><?php esc_html_e( 'Company', 'v2theme' ); ?></p>
                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'footer_company',
                        'container'      => false,
                        'menu_class'     => 'site-footer__nav-list',
                        'fallback_cb'    => false,
                        'depth'          => 1,
                    )
                );
                ?>
            </div>
        </div>

        <div class="site-footer__bottom">
            <p class="site-footer__copyright">
                &copy; <?php echo date('Y'); ?> CediSense. All rights reserved.
            </p>
            <div class="site-footer__legal-links">
                <a href="<?php echo home_url('/disclaimer'); ?>">Disclaimer</a>
                <a href="<?php echo home_url('/terms-of-service'); ?>">Terms of Service</a>
                <a href="<?php echo home_url('/privacy-policy'); ?>">Privacy Policy</a>
            </div>
            <?php if ( function_exists( 'cs_tools_render_site_disclaimer' ) ) : ?>
                <?php cs_tools_render_site_disclaimer(); ?>
            <?php endif; ?>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
