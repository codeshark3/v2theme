<?php
/**
 * Source library CPT, helpers, and meta boxes.
 *
 * @package v2theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Source type options for article references.
 *
 * @return array<string, string>
 */
function v2theme_get_source_type_options() {
	return array(
		'link'    => __( 'Link / Web page', 'v2theme' ),
		'book'    => __( 'Book', 'v2theme' ),
		'article' => __( 'Article / Journal', 'v2theme' ),
		'report'  => __( 'Report / Whitepaper', 'v2theme' ),
		'news'    => __( 'News article', 'v2theme' ),
		'dataset' => __( 'Dataset', 'v2theme' ),
		'other'   => __( 'Other', 'v2theme' ),
	);
}

add_action(
	'init',
	static function () {
		register_post_type(
			'source',
			array(
				'labels' => array(
					'name'          => __( 'Sources', 'v2theme' ),
					'singular_name' => __( 'Source', 'v2theme' ),
					'add_new_item'  => __( 'Add New Source', 'v2theme' ),
					'edit_item'     => __( 'Edit Source', 'v2theme' ),
				),
				'public'              => false,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_nav_menus'   => false,
				'show_in_admin_bar'   => true,
				'supports'            => array( 'title' ),
				'menu_position'       => 22,
				'menu_icon'           => 'dashicons-media-document',
				'exclude_from_search' => true,
				'publicly_queryable'  => false,
				'has_archive'         => false,
				'rewrite'             => false,
			)
		);
	}
);

/**
 * Normalize a source entry array.
 *
 * @param array<string, mixed> $entry Raw entry.
 * @return array<string, string>
 */
function v2theme_normalize_source_entry( $entry ) {
	$options = v2theme_get_source_type_options();
	$allowed = array_keys( $options );

	$type      = isset( $entry['type'] ) ? sanitize_key( (string) $entry['type'] ) : 'other';
	$title     = isset( $entry['title'] ) ? sanitize_text_field( (string) $entry['title'] ) : '';
	$author    = isset( $entry['author'] ) ? sanitize_text_field( (string) $entry['author'] ) : '';
	$publisher = isset( $entry['publisher'] ) ? sanitize_text_field( (string) $entry['publisher'] ) : '';
	$date      = isset( $entry['date'] ) ? sanitize_text_field( (string) $entry['date'] ) : '';
	$url       = isset( $entry['url'] ) ? esc_url_raw( (string) $entry['url'] ) : '';
	$notes     = isset( $entry['notes'] ) ? sanitize_text_field( (string) $entry['notes'] ) : '';

	if ( ! in_array( $type, $allowed, true ) ) {
		$type = 'other';
	}

	return array(
		'type'      => $type,
		'title'     => $title,
		'author'    => $author,
		'publisher' => $publisher,
		'date'      => $date,
		'url'       => $url,
		'notes'     => $notes,
	);
}

/**
 * Check if source row is empty.
 *
 * @param array<string, string> $source Source row.
 * @return bool
 */
function v2theme_is_empty_source_entry( $source ) {
	return '' === $source['title'] && '' === $source['author'] && '' === $source['publisher'] && '' === $source['date'] && '' === $source['url'] && '' === $source['notes'];
}

/**
 * Get selected source library IDs for a post.
 *
 * @param int $post_id Post ID.
 * @return array<int, int>
 */
function v2theme_get_post_selected_source_ids( $post_id ) {
	$raw = get_post_meta( $post_id, '_v2theme_source_ids', true );
	if ( ! is_array( $raw ) ) {
		return array();
	}

	$ids = array_map( 'absint', $raw );
	$ids = array_values( array_filter( $ids ) );

	return $ids;
}

/**
 * Get one source record from the source library post type.
 *
 * @param int $source_id Source post ID.
 * @return array<string, string>|null
 */
function v2theme_get_source_library_item( $source_id ) {
	$post = get_post( $source_id );
	if ( ! ( $post instanceof WP_Post ) || 'source' !== $post->post_type ) {
		return null;
	}

	$entry = array(
		'type'      => get_post_meta( $source_id, '_v2theme_source_type', true ),
		'title'     => '' !== trim( (string) $post->post_title ) ? $post->post_title : get_post_meta( $source_id, '_v2theme_source_title', true ),
		'author'    => get_post_meta( $source_id, '_v2theme_source_author', true ),
		'publisher' => get_post_meta( $source_id, '_v2theme_source_publisher', true ),
		'date'      => get_post_meta( $source_id, '_v2theme_source_date', true ),
		'url'       => get_post_meta( $source_id, '_v2theme_source_url', true ),
		'notes'     => get_post_meta( $source_id, '_v2theme_source_notes', true ),
	);
	$entry = v2theme_normalize_source_entry( $entry );

	if ( v2theme_is_empty_source_entry( $entry ) ) {
		return null;
	}

	return $entry;
}

/**
 * Return normalized post sources.
 *
 * @param int $post_id Post ID.
 * @return array<int, array<string, string>>
 */
function v2theme_get_post_sources( $post_id ) {
	$selected_ids = v2theme_get_post_selected_source_ids( $post_id );
	$library_rows = array();

	foreach ( $selected_ids as $source_id ) {
		$item = v2theme_get_source_library_item( $source_id );
		if ( null !== $item ) {
			$library_rows[] = $item;
		}
	}

	if ( ! empty( $library_rows ) ) {
		return $library_rows;
	}

	$stored = get_post_meta( $post_id, '_v2theme_post_sources', true );
	if ( ! is_array( $stored ) ) {
		return array();
	}

	$rows = array();

	foreach ( $stored as $entry ) {
		if ( ! is_array( $entry ) ) {
			continue;
		}

		$source = v2theme_normalize_source_entry( $entry );
		if ( v2theme_is_empty_source_entry( $source ) ) {
			continue;
		}
		$rows[] = $source;
	}

	return $rows;
}

add_action(
	'add_meta_boxes',
	static function () {
		add_meta_box(
			'v2theme_post_sources',
			__( 'Sources', 'v2theme' ),
			'v2theme_render_sources_meta_box',
			'post',
			'normal',
			'high',
			array(
				'__block_editor_compatible_meta_box' => true,
			)
		);
	}
);

/**
 * Render post sources meta box.
 *
 * @param WP_Post $post Post object.
 * @return void
 */
function v2theme_render_sources_meta_box( $post ) {
	$sources             = v2theme_get_post_sources( $post->ID );
	$options             = v2theme_get_source_type_options();
	$selected_source_ids = v2theme_get_post_selected_source_ids( $post->ID );
	$library_sources     = get_posts(
		array(
			'post_type'      => 'source',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => 'title',
			'order'          => 'ASC',
		)
	);

	if ( empty( $sources ) ) {
		$sources = array(
			array(
				'type'      => 'link',
				'title'     => '',
				'author'    => '',
				'publisher' => '',
				'date'      => '',
				'url'       => '',
				'notes'     => '',
			),
		);
	}

	wp_nonce_field( 'v2theme_save_post_sources', 'v2theme_post_sources_nonce' );
	?>
	<p><?php esc_html_e( 'Select references from Source Library. Legacy manual rows remain as fallback.', 'v2theme' ); ?></p>
	<p>
		<a class="button button-secondary" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=source' ) ); ?>" target="_blank" rel="noopener noreferrer">
			<?php esc_html_e( 'Add New Library Source', 'v2theme' ); ?>
		</a>
	</p>
	<?php if ( ! empty( $library_sources ) ) : ?>
		<div style="margin:0 0 16px;padding:12px;border:1px solid #dcdcde;border-radius:6px;max-height:220px;overflow:auto;">
			<?php foreach ( $library_sources as $library_source ) : ?>
				<label style="display:block;margin-bottom:8px;">
					<input
						type="checkbox"
						name="v2theme_source_ids[]"
						value="<?php echo esc_attr( (string) $library_source->ID ); ?>"
						<?php checked( in_array( (int) $library_source->ID, $selected_source_ids, true ) ); ?>
					/>
					<?php
					$key_label = (string) get_post_meta( $library_source->ID, '_v2theme_source_key', true );
					echo esc_html( get_the_title( $library_source ) );
					echo ' (ID: ' . esc_html( (string) $library_source->ID ) . ')';
					if ( '' !== $key_label ) {
						echo ' — ' . esc_html( $key_label );
					}
					?>
				</label>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
	<details style="margin-bottom:12px;">
		<summary><strong><?php esc_html_e( 'Legacy Manual Sources', 'v2theme' ); ?></strong></summary>
		<p><?php esc_html_e( 'Used only when no Source Library items are selected for this post.', 'v2theme' ); ?></p>
	<div id="v2theme-sources-wrap">
		<?php foreach ( $sources as $i => $source ) : ?>
			<div class="v2theme-source-row" style="margin-bottom:12px;padding:12px;border:1px solid #dcdcde;border-radius:6px;">
				<p>
					<label>
						<strong><?php esc_html_e( 'Type', 'v2theme' ); ?></strong><br />
						<select name="v2theme_sources[<?php echo esc_attr( (string) $i ); ?>][type]">
							<?php foreach ( $options as $key => $label ) : ?>
								<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $source['type'], $key ); ?>><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
					</label>
				</p>
				<p>
					<label><strong><?php esc_html_e( 'Title', 'v2theme' ); ?></strong><br />
						<input type="text" class="widefat" name="v2theme_sources[<?php echo esc_attr( (string) $i ); ?>][title]" value="<?php echo esc_attr( $source['title'] ); ?>" />
					</label>
				</p>
				<p>
					<label><strong><?php esc_html_e( 'Author / Institution', 'v2theme' ); ?></strong><br />
						<input type="text" class="widefat" name="v2theme_sources[<?php echo esc_attr( (string) $i ); ?>][author]" value="<?php echo esc_attr( $source['author'] ); ?>" />
					</label>
				</p>
				<p>
					<label><strong><?php esc_html_e( 'Publisher / Site / Journal', 'v2theme' ); ?></strong><br />
						<input type="text" class="widefat" name="v2theme_sources[<?php echo esc_attr( (string) $i ); ?>][publisher]" value="<?php echo esc_attr( $source['publisher'] ); ?>" />
					</label>
				</p>
				<p>
					<label><strong><?php esc_html_e( 'Date', 'v2theme' ); ?></strong><br />
						<input type="text" class="widefat" name="v2theme_sources[<?php echo esc_attr( (string) $i ); ?>][date]" value="<?php echo esc_attr( $source['date'] ); ?>" placeholder="<?php esc_attr_e( 'e.g. 2025 or 12 Mar 2025', 'v2theme' ); ?>" />
					</label>
				</p>
				<p>
					<label><strong><?php esc_html_e( 'URL (optional)', 'v2theme' ); ?></strong><br />
						<input type="url" class="widefat" name="v2theme_sources[<?php echo esc_attr( (string) $i ); ?>][url]" value="<?php echo esc_attr( $source['url'] ); ?>" />
					</label>
				</p>
				<p>
					<label><strong><?php esc_html_e( 'Notes (optional)', 'v2theme' ); ?></strong><br />
						<input type="text" class="widefat" name="v2theme_sources[<?php echo esc_attr( (string) $i ); ?>][notes]" value="<?php echo esc_attr( $source['notes'] ); ?>" placeholder="<?php esc_attr_e( 'e.g. Accessed 04 May 2026', 'v2theme' ); ?>" />
					</label>
				</p>
				<p><button type="button" class="button-link-delete v2theme-source-remove"><?php esc_html_e( 'Remove source', 'v2theme' ); ?></button></p>
			</motion>
		<?php endforeach; ?>
	</div>
	<p><button type="button" class="button" id="v2theme-source-add"><?php esc_html_e( 'Add source', 'v2theme' ); ?></button></p>
	</details>
	<script>
	(function () {
		const wrap = document.getElementById('v2theme-sources-wrap');
		const addBtn = document.getElementById('v2theme-source-add');
		if (!wrap || !addBtn) {
			return;
		}
		function bindRemove(context) {
			const buttons = context.querySelectorAll('.v2theme-source-remove');
			buttons.forEach((button) => {
				button.addEventListener('click', function () {
					const row = this.closest('.v2theme-source-row');
					if (row) {
						row.remove();
					}
				});
			});
		}
		bindRemove(wrap);
		addBtn.addEventListener('click', function () {
			const index = wrap.querySelectorAll('.v2theme-source-row').length;
			const row = document.createElement('div');
			row.className = 'v2theme-source-row';
			row.style.cssText = 'margin-bottom:12px;padding:12px;border:1px solid #dcdcde;border-radius:6px;';
			row.innerHTML = <?php echo wp_json_encode( sprintf( '<p><label><strong>%s</strong><br /><select name="v2theme_sources[__INDEX__][type]">%s</select></label></p><p><label><strong>%s</strong><br /><input type="text" class="widefat" name="v2theme_sources[__INDEX__][title]" value="" /></label></p><p><label><strong>%s</strong><br /><input type="text" class="widefat" name="v2theme_sources[__INDEX__][author]" value="" /></label></p><p><label><strong>%s</strong><br /><input type="text" class="widefat" name="v2theme_sources[__INDEX__][publisher]" value="" /></label></p><p><label><strong>%s</strong><br /><input type="text" class="widefat" name="v2theme_sources[__INDEX__][date]" value="" placeholder="%s" /></label></p><p><label><strong>%s</strong><br /><input type="url" class="widefat" name="v2theme_sources[__INDEX__][url]" value="" /></label></p><p><label><strong>%s</strong><br /><input type="text" class="widefat" name="v2theme_sources[__INDEX__][notes]" value="" placeholder="%s" /></label></p><p><button type="button" class="button-link-delete v2theme-source-remove">%s</button></p>', esc_html__( 'Type', 'v2theme' ), implode( '', array_map( static function ( $value, $label ) { return '<option value="' . esc_attr( (string) $value ) . '">' . esc_html( (string) $label ) . '</option>'; }, array_keys( $options ), $options ) ), esc_html__( 'Title', 'v2theme' ), esc_html__( 'Author / Institution', 'v2theme' ), esc_html__( 'Publisher / Site / Journal', 'v2theme' ), esc_html__( 'Date', 'v2theme' ), esc_attr__( 'e.g. 2025 or 12 Mar 2025', 'v2theme' ), esc_html__( 'URL (optional)', 'v2theme' ), esc_html__( 'Notes (optional)', 'v2theme' ), esc_attr__( 'e.g. Accessed 04 May 2026', 'v2theme' ), esc_html__( 'Remove source', 'v2theme' ) ) ); ?>.replaceAll('__INDEX__', String(index));
			wrap.appendChild(row);
			bindRemove(row);
		});
	})();
	</script>
	<?php
}

add_action(
	'add_meta_boxes',
	static function () {
		add_meta_box(
			'v2theme_source_fields',
			__( 'Source Details', 'v2theme' ),
			'v2theme_render_source_fields_meta_box',
			'source',
			'normal',
			'high'
		);
	}
);

/**
 * Render source fields for source library item.
 *
 * @param WP_Post $post Source post object.
 * @return void
 */
function v2theme_render_source_fields_meta_box( $post ) {
	$options = v2theme_get_source_type_options();
	wp_nonce_field( 'v2theme_save_source_fields', 'v2theme_source_fields_nonce' );
	?>
	<p>
		<label><strong><?php esc_html_e( 'Source Key (stable ID for CSV/agents)', 'v2theme' ); ?></strong><br />
			<input type="text" class="widefat" name="v2theme_source[source_key]" value="<?php echo esc_attr( (string) get_post_meta( $post->ID, '_v2theme_source_key', true ) ); ?>" placeholder="<?php esc_attr_e( 'e.g. bank-of-ghana-tbills', 'v2theme' ); ?>" />
		</label>
	</p>
	<p>
		<label><strong><?php esc_html_e( 'Type', 'v2theme' ); ?></strong><br />
			<select name="v2theme_source[type]">
				<?php foreach ( $options as $key => $label ) : ?>
					<option value="<?php echo esc_attr( $key ); ?>" <?php selected( sanitize_key( (string) get_post_meta( $post->ID, '_v2theme_source_type', true ) ), $key ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</label>
	</p>
	<p>
		<label><strong><?php esc_html_e( 'Author / Institution', 'v2theme' ); ?></strong><br />
			<input type="text" class="widefat" name="v2theme_source[author]" value="<?php echo esc_attr( (string) get_post_meta( $post->ID, '_v2theme_source_author', true ) ); ?>" />
		</label>
	</p>
	<p>
		<label><strong><?php esc_html_e( 'Publisher / Site / Journal', 'v2theme' ); ?></strong><br />
			<input type="text" class="widefat" name="v2theme_source[publisher]" value="<?php echo esc_attr( (string) get_post_meta( $post->ID, '_v2theme_source_publisher', true ) ); ?>" />
		</label>
	</p>
	<p>
		<label><strong><?php esc_html_e( 'Date', 'v2theme' ); ?></strong><br />
			<input type="text" class="widefat" name="v2theme_source[date]" value="<?php echo esc_attr( (string) get_post_meta( $post->ID, '_v2theme_source_date', true ) ); ?>" placeholder="<?php esc_attr_e( 'e.g. 2025 or 12 Mar 2025', 'v2theme' ); ?>" />
		</label>
	</p>
	<p>
		<label><strong><?php esc_html_e( 'URL (optional)', 'v2theme' ); ?></strong><br />
			<input type="url" class="widefat" name="v2theme_source[url]" value="<?php echo esc_attr( (string) get_post_meta( $post->ID, '_v2theme_source_url', true ) ); ?>" />
		</label>
	</p>
	<p>
		<label><strong><?php esc_html_e( 'Notes (optional)', 'v2theme' ); ?></strong><br />
			<input type="text" class="widefat" name="v2theme_source[notes]" value="<?php echo esc_attr( (string) get_post_meta( $post->ID, '_v2theme_source_notes', true ) ); ?>" />
		</label>
	</p>
	<?php
}

add_action(
	'save_post_post',
	static function ( $post_id ) {
		if ( ! isset( $_POST['v2theme_post_sources_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['v2theme_post_sources_nonce'] ) ), 'v2theme_save_post_sources' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$selected_ids = isset( $_POST['v2theme_source_ids'] ) ? (array) wp_unslash( $_POST['v2theme_source_ids'] ) : array();
		$selected_ids = array_values( array_filter( array_map( 'absint', $selected_ids ) ) );
		if ( empty( $selected_ids ) ) {
			delete_post_meta( $post_id, '_v2theme_source_ids' );
		} else {
			update_post_meta( $post_id, '_v2theme_source_ids', $selected_ids );
		}

		$raw = isset( $_POST['v2theme_sources'] ) ? wp_unslash( $_POST['v2theme_sources'] ) : array();
		if ( ! is_array( $raw ) ) {
			delete_post_meta( $post_id, '_v2theme_post_sources' );
			return;
		}

		$clean = array();
		foreach ( $raw as $entry ) {
			if ( ! is_array( $entry ) ) {
				continue;
			}
			$source = v2theme_normalize_source_entry( $entry );
			if ( v2theme_is_empty_source_entry( $source ) ) {
				continue;
			}
			$clean[] = $source;
		}

		if ( empty( $clean ) ) {
			delete_post_meta( $post_id, '_v2theme_post_sources' );
			return;
		}
		update_post_meta( $post_id, '_v2theme_post_sources', $clean );
	}
);

add_action(
	'save_post_source',
	static function ( $post_id ) {
		if ( ! isset( $_POST['v2theme_source_fields_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['v2theme_source_fields_nonce'] ) ), 'v2theme_save_source_fields' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$raw = isset( $_POST['v2theme_source'] ) ? wp_unslash( $_POST['v2theme_source'] ) : array();
		if ( ! is_array( $raw ) ) {
			return;
		}
		$source = v2theme_normalize_source_entry( $raw );

		$source_key = isset( $raw['source_key'] ) ? sanitize_title( (string) $raw['source_key'] ) : '';
		if ( '' !== $source_key ) {
			update_post_meta( $post_id, '_v2theme_source_key', $source_key );
		}

		update_post_meta( $post_id, '_v2theme_source_type', $source['type'] );
		update_post_meta( $post_id, '_v2theme_source_author', $source['author'] );
		update_post_meta( $post_id, '_v2theme_source_publisher', $source['publisher'] );
		update_post_meta( $post_id, '_v2theme_source_date', $source['date'] );
		update_post_meta( $post_id, '_v2theme_source_url', $source['url'] );
		update_post_meta( $post_id, '_v2theme_source_notes', $source['notes'] );
		if ( '' !== $source['title'] ) {
			update_post_meta( $post_id, '_v2theme_source_title', $source['title'] );
		}
	}
);

