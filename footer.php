</main><!-- /.site-main -->

<footer class="site-footer">
    <div class="site-footer__container container">
        <div class="site-footer__grid">
            <div class="site-footer__brand-col">
                <div class="site-footer__brand">
                    <div class="site-footer__logo-icon">
                        <span>C</span>
                    </div>
                    <span class="site-footer__logo-text">CediSense</span>
                </div>
                <p class="site-footer__description">
                    Making personal finance simple and accessible for young Ghanaians. Take control of your money today.
                </p>
                <div class="site-footer__socials">
                    <a href="#" class="site-footer__social-link" aria-label="Facebook">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                    </a>
                    <a href="#" class="site-footer__social-link" aria-label="Twitter">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"/></svg>
                    </a>
                    <a href="#" class="site-footer__social-link" aria-label="Instagram">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
                    </a>
                    <a href="#" class="site-footer__social-link" aria-label="LinkedIn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/></svg>
                    </a>
                </div>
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
