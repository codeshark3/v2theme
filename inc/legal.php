<?php
/**
 * Legal page helpers and enquiries block.
 *
 * @package v2theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Page slugs that show the legal enquiries contact block.
 *
 * @return array<int, string>
 */
function v2theme_get_legal_page_slugs() {
	return array( 'privacy-policy', 'terms-of-service', 'financial-disclaimer', 'disclaimer' );
}

/**
 * Whether the current page is a legal/policy page.
 *
 * @return bool
 */
function v2theme_is_legal_page() {
	return is_page( v2theme_get_legal_page_slugs() );
}

/**
 * Enquiries email for legal pages.
 *
 * @return string
 */
function v2theme_get_enquiries_email() {
	return apply_filters( 'v2theme_enquiries_email', 'hello@cedisense.com' );
}

/**
 * Render contact-for-enquiries block on legal pages.
 *
 * @return void
 */
function v2theme_render_legal_enquiries_block() {
	$email        = v2theme_get_enquiries_email();
	$contact_url  = home_url( '/contact/' );
	$contact_page = get_page_by_path( 'contact' );
	if ( $contact_page instanceof WP_Post ) {
		$contact_url = get_permalink( $contact_page );
	}
	?>
	<aside class="page-default__enquiries" aria-labelledby="page-enquiries-title">
		<div class="page-default__enquiries-inner">
			<div class="page-default__enquiries-head">
				<div class="page-default__enquiries-badge">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
					<span><?php esc_html_e( 'We\'re here to help', 'v2theme' ); ?></span>
				</div>
				<h2 id="page-enquiries-title" class="page-default__enquiries-title"><?php esc_html_e( 'Contact for enquiries', 'v2theme' ); ?></h2>
				<p class="page-default__enquiries-text">
					<?php esc_html_e( 'Questions about this page, your data, or our terms? Reach out and we\'ll get back to you.', 'v2theme' ); ?>
				</p>
			</div>

			<div class="page-default__enquiries-grid">
				<a class="page-default__enquiries-card" href="mailto:<?php echo esc_attr( $email ); ?>">
					<span class="page-default__enquiries-card-icon page-default__enquiries-card-icon--email" aria-hidden="true">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
					</span>
					<span class="page-default__enquiries-card-label"><?php esc_html_e( 'Email us', 'v2theme' ); ?></span>
					<span class="page-default__enquiries-card-value"><?php echo esc_html( $email ); ?></span>
				</a>
				<a class="page-default__enquiries-card" href="<?php echo esc_url( $contact_url ); ?>">
					<span class="page-default__enquiries-card-icon page-default__enquiries-card-icon--form" aria-hidden="true">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
					</span>
					<span class="page-default__enquiries-card-label"><?php esc_html_e( 'Contact form', 'v2theme' ); ?></span>
					<span class="page-default__enquiries-card-value"><?php esc_html_e( 'Send us a message', 'v2theme' ); ?></span>
				</a>
			</div>

			<?php if ( v2theme_has_social_links() ) : ?>
				<div class="page-default__enquiries-social">
					<p class="page-default__enquiries-social-label"><?php esc_html_e( 'Follow CediSense', 'v2theme' ); ?></p>
					<?php
					v2theme_render_social_links(
						array(
							'wrapper_class' => 'page-default__enquiries-social-links',
							'link_class'    => 'page-default__enquiries-social-link',
						)
					);
					?>
				</div>
			<?php endif; ?>
		</div>
	</aside>
	<?php
}
