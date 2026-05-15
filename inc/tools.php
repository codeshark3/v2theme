<?php
/**
 * Shared tools definitions and grid renderer.
 *
 * @package v2theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shared tool definitions for home + tools page.
 *
 * @return array<int, array<string, string>>
 */
function v2theme_get_tools() {
	return array(
		array(
			'key'         => 'budget',
			'title'       => 'Budget Calculator',
			'description' => 'Track your income and expenses. See where your money goes every month.',
			'url'         => home_url( '/tools/budget/' ),
			'icon'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="16" height="20" x="4" y="2" rx="2"/><line x1="8" x2="16" y1="6" y2="6"/><line x1="16" x2="16" y1="14" y2="18"/><path d="M16 10h.01"/><path d="M12 10h.01"/><path d="M8 10h.01"/><path d="M12 14h.01"/><path d="M8 14h.01"/><path d="M12 18h.01"/><path d="M8 18h.01"/></svg>',
		),
		array(
			'key'         => 'savings',
			'title'       => 'Savings Planner',
			'description' => 'Set goals and watch your savings grow. Plan for what matters to you.',
			'url'         => home_url( '/tools/savings/' ),
			'icon'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 5c-1.5 0-2.8 1.4-3 2-3.5-1.5-11-.3-11 5 0 1.8 0 3 2 4.5V20h4v-2h3v2h4v-4c1-.5 1.7-1 2-2h2v-4h-2c0-1-.5-1.5-1-2h0V5z"/><path d="M2 9v1c0 1.1.9 2 2 2h1"/><path d="M16 11h.01"/></svg>',
		),
		array(
			'key'         => 'invest',
			'title'       => 'T-Bill Calculator',
			'description' => 'Calculate returns on Treasury Bills. Make your money work for you.',
			'url'         => home_url( '/tools/t-bill/' ),
			'icon'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>',
		),
	);
}

/**
 * Render shared tools card grid.
 *
 * @return void
 */
function v2theme_render_tools_grid() {
	$tools = v2theme_get_tools();
	?>
	<div class="tools-grid">
		<?php foreach ( $tools as $tool ) : ?>
			<div class="tool-card group">
				<div class="tool-card__bg tool-card__bg--<?php echo esc_attr( $tool['key'] ); ?>"></div>
				<div class="tool-card__icon tool-card__icon--<?php echo esc_attr( $tool['key'] ); ?>">
					<?php echo $tool['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
				<h3 class="tool-card__title"><?php echo esc_html( $tool['title'] ); ?></h3>
				<p class="tool-card__description"><?php echo esc_html( $tool['description'] ); ?></p>
				<a class="btn btn--ghost tool-card__link" href="<?php echo esc_url( $tool['url'] ); ?>">
					<?php esc_html_e( 'Try it now', 'v2theme' ); ?>
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-arrow-right"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
				</a>
			</div>
		<?php endforeach; ?>
	</div>
	<?php
}
