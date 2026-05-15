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
 * Social profiles for enquiries/footer-style blocks.
 *
 * @return array<int, array<string, string>>
 */
function v2theme_get_social_links() {
	return apply_filters(
		'v2theme_social_links',
		array(
			array(
				'label' => __( 'Facebook', 'v2theme' ),
				'url'   => '#',
			),
			array(
				'label' => __( 'Twitter', 'v2theme' ),
				'url'   => '#',
			),
			array(
				'label' => __( 'Instagram', 'v2theme' ),
				'url'   => '#',
			),
			array(
				'label' => __( 'LinkedIn', 'v2theme' ),
				'url'   => '#',
			),
		)
	);
}

/**
 * Render a social icon SVG by network name.
 *
 * @param string $network Network key.
 * @return void
 */
function v2theme_render_social_icon_svg( $network ) {
	switch ( $network ) {
		case 'Facebook':
			?>
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
			<?php
			break;
		case 'Twitter':
			?>
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"/></svg>
			<?php
			break;
		case 'Instagram':
			?>
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
			<?php
			break;
		case 'LinkedIn':
			?>
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/></svg>
			<?php
			break;
	}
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
	$social_links = v2theme_get_social_links();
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

			<?php if ( ! empty( $social_links ) ) : ?>
				<div class="page-default__enquiries-social">
					<p class="page-default__enquiries-social-label"><?php esc_html_e( 'Follow CediSense', 'v2theme' ); ?></p>
					<div class="page-default__enquiries-social-links">
						<?php foreach ( $social_links as $social ) : ?>
							<?php if ( empty( $social['url'] ) || empty( $social['label'] ) ) : ?>
								<?php continue; ?>
							<?php endif; ?>
							<a
								class="page-default__enquiries-social-link"
								href="<?php echo esc_url( $social['url'] ); ?>"
								aria-label="<?php echo esc_attr( $social['label'] ); ?>"
								<?php echo ( 0 === strpos( $social['url'], '#' ) ) ? '' : 'target="_blank" rel="noopener noreferrer"'; ?>
							>
								<?php v2theme_render_social_icon_svg( $social['label'] ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</aside>
	<?php
}
