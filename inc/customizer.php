<?php
/**
 * Theme Customizer settings.
 *
 * @package v2theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'customize_register',
	static function ( WP_Customize_Manager $wp_customize ) {
		$wp_customize->get_section( 'title_tagline' )->priority = 10;

		// Footer logo setting.
		$wp_customize->add_setting(
			'footer_logo',
			array(
				'default'           => '',
				'sanitize_callback' => 'absint',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				'footer_logo',
				array(
					'label'     => __( 'Footer Logo', 'v2theme' ),
					'section'   => 'title_tagline',
					'mime_type' => 'image',
				)
			)
		);

		$wp_customize->add_section(
			'v2theme_social_links',
			array(
				'title'    => __( 'Social Links', 'v2theme' ),
				'priority' => 120,
			)
		);

		foreach ( v2theme_get_social_networks() as $slug => $label ) {
			$setting_id = 'social_' . $slug . '_url';

			$wp_customize->add_setting(
				$setting_id,
				array(
					'default'           => '',
					'sanitize_callback' => 'esc_url_raw',
				)
			);

			$wp_customize->add_control(
				$setting_id,
				array(
					'label'       => $label,
					'description' => __( 'Leave empty to hide this icon site-wide.', 'v2theme' ),
					'section'     => 'v2theme_social_links',
					'type'        => 'url',
				)
			);
		}
	}
);
