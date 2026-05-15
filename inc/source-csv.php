<?php
/**
 * Source library CSV import/export.
 *
 * @package v2theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * CSV column headers for source library export/import.
 *
 * @return array<int, string>
 */
function v2theme_get_source_csv_headers() {
	return array( 'id', 'source_key', 'title', 'type', 'author', 'publisher', 'date', 'url', 'notes' );
}

/**
 * Find source post ID by stable source_key.
 *
 * @param string $source_key Source key.
 * @return int
 */
function v2theme_get_source_id_by_key( $source_key ) {
	$source_key = sanitize_title( $source_key );
	if ( '' === $source_key ) {
		return 0;
	}

	$posts = get_posts(
		array(
			'post_type'      => 'source',
			'post_status'    => array( 'publish', 'draft', 'private' ),
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_v2theme_source_key',
			'meta_value'     => $source_key,
		)
	);

	return ! empty( $posts ) ? (int) $posts[0] : 0;
}

/**
 * Build one CSV row from a source post.
 *
 * @param int $source_id Source post ID.
 * @return array<string, string>
 */
function v2theme_source_to_csv_row( $source_id ) {
	$item = v2theme_get_source_library_item( $source_id );
	if ( null === $item ) {
		return array();
	}

	return array(
		'id'          => (string) $source_id,
		'source_key'  => (string) get_post_meta( $source_id, '_v2theme_source_key', true ),
		'title'       => $item['title'],
		'type'        => $item['type'],
		'author'      => $item['author'],
		'publisher'   => $item['publisher'],
		'date'        => $item['date'],
		'url'         => $item['url'],
		'notes'       => $item['notes'],
	);
}

/**
 * Create or update a source from a CSV row.
 *
 * @param array<string, string> $row CSV row keyed by header.
 * @return int|WP_Error Source post ID or error.
 */
function v2theme_upsert_source_from_csv_row( $row ) {
	$source = v2theme_normalize_source_entry(
		array(
			'type'      => $row['type'] ?? 'other',
			'title'     => $row['title'] ?? '',
			'author'    => $row['author'] ?? '',
			'publisher' => $row['publisher'] ?? '',
			'date'      => $row['date'] ?? '',
			'url'       => $row['url'] ?? '',
			'notes'     => $row['notes'] ?? '',
		)
	);

	if ( v2theme_is_empty_source_entry( $source ) ) {
		return new WP_Error( 'empty_source', __( 'Source row is empty.', 'v2theme' ) );
	}

	$source_key = isset( $row['source_key'] ) ? sanitize_title( (string) $row['source_key'] ) : '';
	$source_id  = isset( $row['id'] ) ? absint( $row['id'] ) : 0;

	if ( $source_id > 0 ) {
		$existing = get_post( $source_id );
		if ( ! ( $existing instanceof WP_Post ) || 'source' !== $existing->post_type ) {
			$source_id = 0;
		}
	}

	if ( 0 === $source_id && '' !== $source_key ) {
		$source_id = v2theme_get_source_id_by_key( $source_key );
	}

	if ( 0 === $source_id ) {
		if ( '' === $source_key ) {
			$source_key = sanitize_title( $source['title'] );
		}
		if ( '' === $source_key ) {
			$source_key = 'source-' . wp_generate_password( 8, false, false );
		}

		$source_id = wp_insert_post(
			array(
				'post_type'   => 'source',
				'post_status' => 'publish',
				'post_title'  => $source['title'],
			),
			true
		);
		if ( is_wp_error( $source_id ) ) {
			return $source_id;
		}
	} else {
		wp_update_post(
			array(
				'ID'         => $source_id,
				'post_title' => $source['title'],
			)
		);
	}

	update_post_meta( $source_id, '_v2theme_source_key', $source_key );
	update_post_meta( $source_id, '_v2theme_source_type', $source['type'] );
	update_post_meta( $source_id, '_v2theme_source_author', $source['author'] );
	update_post_meta( $source_id, '_v2theme_source_publisher', $source['publisher'] );
	update_post_meta( $source_id, '_v2theme_source_date', $source['date'] );
	update_post_meta( $source_id, '_v2theme_source_url', $source['url'] );
	update_post_meta( $source_id, '_v2theme_source_notes', $source['notes'] );
	update_post_meta( $source_id, '_v2theme_source_title', $source['title'] );

	return (int) $source_id;
}

add_action(
	'admin_menu',
	static function () {
		add_submenu_page(
			'edit.php?post_type=source',
			__( 'Import / Export Sources', 'v2theme' ),
			__( 'Import / Export', 'v2theme' ),
			'edit_posts',
			'v2theme-sources-csv',
			'v2theme_render_sources_csv_page'
		);
	}
);

add_action(
	'admin_init',
	static function () {
		if ( ! is_admin() || ! current_user_can( 'edit_posts' ) ) {
			return;
		}

		if ( isset( $_GET['v2theme_export_sources'] ) && '1' === (string) $_GET['v2theme_export_sources'] ) {
			check_admin_referer( 'v2theme_export_sources' );

			$source_ids = get_posts(
				array(
					'post_type'      => 'source',
					'post_status'    => array( 'publish', 'draft', 'private' ),
					'posts_per_page' => -1,
					'fields'         => 'ids',
					'orderby'        => 'title',
					'order'          => 'ASC',
				)
			);

			$filename = 'cedisense-sources-' . gmdate( 'Y-m-d' ) . '.csv';
			header( 'Content-Type: text/csv; charset=utf-8' );
			header( 'Content-Disposition: attachment; filename=' . $filename );
			header( 'Pragma: no-cache' );
			header( 'Expires: 0' );

			$output = fopen( 'php://output', 'w' );
			if ( false === $output ) {
				exit;
			}

			$headers = v2theme_get_source_csv_headers();
			fputcsv( $output, $headers );

			foreach ( $source_ids as $source_id ) {
				$row = v2theme_source_to_csv_row( (int) $source_id );
				if ( empty( $row ) ) {
					continue;
				}
				$ordered = array();
				foreach ( $headers as $header ) {
					$ordered[] = $row[ $header ] ?? '';
				}
				fputcsv( $output, $ordered );
			}

			fclose( $output );
			exit;
		}

		if ( isset( $_GET['v2theme_export_post_sources'] ) && '1' === (string) $_GET['v2theme_export_post_sources'] ) {
			check_admin_referer( 'v2theme_export_post_sources' );

			$post_ids = get_posts(
				array(
					'post_type'      => 'post',
					'post_status'    => array( 'publish', 'draft', 'future', 'private' ),
					'posts_per_page' => -1,
					'fields'         => 'ids',
				)
			);

			$filename = 'cedisense-post-sources-' . gmdate( 'Y-m-d' ) . '.csv';
			header( 'Content-Type: text/csv; charset=utf-8' );
			header( 'Content-Disposition: attachment; filename=' . $filename );
			header( 'Pragma: no-cache' );
			header( 'Expires: 0' );

			$output = fopen( 'php://output', 'w' );
			if ( false === $output ) {
				exit;
			}

			fputcsv( $output, array( 'post_id', 'post_slug', 'source_ids', 'source_keys' ) );

			foreach ( $post_ids as $post_id ) {
				$post_id = (int) $post_id;
				$ids     = v2theme_get_post_selected_source_ids( $post_id );
				if ( empty( $ids ) ) {
					continue;
				}

				$keys = array();
				foreach ( $ids as $source_id ) {
					$key = (string) get_post_meta( $source_id, '_v2theme_source_key', true );
					if ( '' !== $key ) {
						$keys[] = $key;
					}
				}

				fputcsv(
					$output,
					array(
						(string) $post_id,
						(string) get_post_field( 'post_name', $post_id ),
						implode( '|', $ids ),
						implode( '|', $keys ),
					)
				);
			}

			fclose( $output );
			exit;
		}
	}
);

add_action(
	'admin_post_v2theme_import_sources_csv',
	static function () {
		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_die( esc_html__( 'You do not have permission to import sources.', 'v2theme' ) );
		}

		check_admin_referer( 'v2theme_import_sources_csv' );

		if ( empty( $_FILES['sources_csv']['tmp_name'] ) ) {
			wp_safe_redirect(
				add_query_arg(
					array(
						'post_type' => 'source',
						'page'      => 'v2theme-sources-csv',
						'import'    => 'missing_file',
					),
					admin_url( 'edit.php' )
				)
			);
			exit;
		}

		$handle = fopen( (string) $_FILES['sources_csv']['tmp_name'], 'r' );
		if ( false === $handle ) {
			wp_safe_redirect(
				add_query_arg(
					array(
						'post_type' => 'source',
						'page'      => 'v2theme-sources-csv',
						'import'    => 'read_error',
					),
					admin_url( 'edit.php' )
				)
			);
			exit;
		}

		$headers  = fgetcsv( $handle );
		$expected = v2theme_get_source_csv_headers();
		if ( ! is_array( $headers ) ) {
			fclose( $handle );
			wp_safe_redirect(
				add_query_arg(
					array(
						'post_type' => 'source',
						'page'      => 'v2theme-sources-csv',
						'import'    => 'invalid_csv',
					),
					admin_url( 'edit.php' )
				)
			);
			exit;
		}

		$headers = array_map(
			static function ( $value ) {
				return sanitize_key( strtolower( trim( (string) $value ) ) );
			},
			$headers
		);

		$created = 0;
		$updated = 0;
		$skipped = 0;
		$errors  = 0;

		while ( ( $line = fgetcsv( $handle ) ) !== false ) {
			if ( ! is_array( $line ) || empty( array_filter( $line, static fn( $cell ) => '' !== trim( (string) $cell ) ) ) ) {
				continue;
			}

			$row = array_fill_keys( $expected, '' );
			foreach ( $headers as $index => $key ) {
				if ( in_array( $key, $expected, true ) ) {
					$row[ $key ] = isset( $line[ $index ] ) ? trim( (string) $line[ $index ] ) : '';
				}
			}

			$existing_id = isset( $row['id'] ) ? absint( $row['id'] ) : 0;
			if ( 0 === $existing_id && '' !== ( $row['source_key'] ?? '' ) ) {
				$existing_id = v2theme_get_source_id_by_key( $row['source_key'] );
			}

			$result = v2theme_upsert_source_from_csv_row( $row );
			if ( is_wp_error( $result ) ) {
				++$skipped;
				continue;
			}

			if ( $existing_id > 0 ) {
				++$updated;
			} else {
				++$created;
			}
		}

		fclose( $handle );

		wp_safe_redirect(
			add_query_arg(
				array(
					'post_type' => 'source',
					'page'      => 'v2theme-sources-csv',
					'import'    => 'success',
					'created'   => $created,
					'updated'   => $updated,
					'skipped'   => $skipped,
					'errors'    => $errors,
				),
				admin_url( 'edit.php' )
			)
		);
		exit;
	}
);

add_action(
	'admin_post_v2theme_import_post_sources_csv',
	static function () {
		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_die( esc_html__( 'You do not have permission to import post source links.', 'v2theme' ) );
		}

		check_admin_referer( 'v2theme_import_post_sources_csv' );

		if ( empty( $_FILES['post_sources_csv']['tmp_name'] ) ) {
			wp_safe_redirect(
				add_query_arg(
					array(
						'post_type' => 'source',
						'page'      => 'v2theme-sources-csv',
						'link_import' => 'missing_file',
					),
					admin_url( 'edit.php' )
				)
			);
			exit;
		}

		$handle = fopen( (string) $_FILES['post_sources_csv']['tmp_name'], 'r' );
		if ( false === $handle ) {
			wp_safe_redirect(
				add_query_arg(
					array(
						'post_type' => 'source',
						'page'      => 'v2theme-sources-csv',
						'link_import' => 'read_error',
					),
					admin_url( 'edit.php' )
				)
			);
			exit;
		}

		$headers = fgetcsv( $handle );
		if ( ! is_array( $headers ) ) {
			fclose( $handle );
			wp_safe_redirect(
				add_query_arg(
					array(
						'post_type' => 'source',
						'page'      => 'v2theme-sources-csv',
						'link_import' => 'invalid_csv',
					),
					admin_url( 'edit.php' )
				)
			);
			exit;
		}

		$headers = array_map(
			static function ( $value ) {
				return sanitize_key( strtolower( trim( (string) $value ) ) );
			},
			$headers
		);

		$linked = 0;
		$skipped = 0;

		while ( ( $line = fgetcsv( $handle ) ) !== false ) {
			if ( ! is_array( $line ) ) {
				continue;
			}

			$row = array();
			foreach ( $headers as $index => $key ) {
				$row[ $key ] = isset( $line[ $index ] ) ? trim( (string) $line[ $index ] ) : '';
			}

			$post_id = isset( $row['post_id'] ) ? absint( $row['post_id'] ) : 0;
			if ( 0 === $post_id && ! empty( $row['post_slug'] ) ) {
				$post = get_page_by_path( sanitize_title( $row['post_slug'] ), OBJECT, 'post' );
				if ( $post instanceof WP_Post ) {
					$post_id = (int) $post->ID;
				}
			}

			if ( 0 === $post_id ) {
				++$skipped;
				continue;
			}

			$source_ids = array();
			if ( ! empty( $row['source_ids'] ) ) {
				$source_ids = array_values( array_filter( array_map( 'absint', explode( '|', $row['source_ids'] ) ) ) );
			}

			if ( empty( $source_ids ) && ! empty( $row['source_keys'] ) ) {
				$keys = array_filter( array_map( 'trim', explode( '|', $row['source_keys'] ) ) );
				foreach ( $keys as $key ) {
					$resolved = v2theme_get_source_id_by_key( $key );
					if ( $resolved > 0 ) {
						$source_ids[] = $resolved;
					}
				}
			}

			$source_ids = array_values( array_unique( array_filter( $source_ids ) ) );
			if ( empty( $source_ids ) ) {
				++$skipped;
				continue;
			}

			update_post_meta( $post_id, '_v2theme_source_ids', $source_ids );
			++$linked;
		}

		fclose( $handle );

		wp_safe_redirect(
			add_query_arg(
				array(
					'post_type'   => 'source',
					'page'        => 'v2theme-sources-csv',
					'link_import' => 'success',
					'linked'      => $linked,
					'skipped'     => $skipped,
				),
				admin_url( 'edit.php' )
			)
		);
		exit;
	}
);

/**
 * Render import/export admin page.
 *
 * @return void
 */
function v2theme_render_sources_csv_page() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}

	$import_status = isset( $_GET['import'] ) ? sanitize_key( wp_unslash( $_GET['import'] ) ) : '';
	$link_status   = isset( $_GET['link_import'] ) ? sanitize_key( wp_unslash( $_GET['link_import'] ) ) : '';
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Source Library — Import / Export', 'v2theme' ); ?></h1>

		<?php if ( 'success' === $import_status ) : ?>
			<div class="notice notice-success is-dismissible">
				<p>
					<?php
					printf(
						/* translators: 1: created count, 2: updated count, 3: skipped count */
						esc_html__( 'Sources import complete. Created: %1$d, Updated: %2$d, Skipped: %3$d.', 'v2theme' ),
						isset( $_GET['created'] ) ? absint( $_GET['created'] ) : 0,
						isset( $_GET['updated'] ) ? absint( $_GET['updated'] ) : 0,
						isset( $_GET['skipped'] ) ? absint( $_GET['skipped'] ) : 0
					);
					?>
				</p>
			</div>
		<?php endif; ?>

		<?php if ( 'success' === $link_status ) : ?>
			<div class="notice notice-success is-dismissible">
				<p>
					<?php
					printf(
						/* translators: 1: linked posts count, 2: skipped count */
						esc_html__( 'Post source links import complete. Linked posts: %1$d, Skipped: %2$d.', 'v2theme' ),
						isset( $_GET['linked'] ) ? absint( $_GET['linked'] ) : 0,
						isset( $_GET['skipped'] ) ? absint( $_GET['skipped'] ) : 0
					);
					?>
				</p>
			</div>
		<?php endif; ?>

		<h2><?php esc_html_e( 'Export', 'v2theme' ); ?></h2>
		<p><?php esc_html_e( 'Download your source library for editing in Sheets/Excel or agent workflows.', 'v2theme' ); ?></p>
		<p>
			<a class="button button-primary" href="<?php echo esc_url( wp_nonce_url( add_query_arg( 'v2theme_export_sources', '1', admin_url( 'edit.php?post_type=source&page=v2theme-sources-csv' ) ), 'v2theme_export_sources' ) ); ?>">
				<?php esc_html_e( 'Download Sources CSV', 'v2theme' ); ?>
			</a>
			<a class="button" href="<?php echo esc_url( wp_nonce_url( add_query_arg( 'v2theme_export_post_sources', '1', admin_url( 'edit.php?post_type=source&page=v2theme-sources-csv' ) ), 'v2theme_export_post_sources' ) ); ?>">
				<?php esc_html_e( 'Download Post → Source Links CSV', 'v2theme' ); ?>
			</a>
		</p>

		<h2><?php esc_html_e( 'Import Sources', 'v2theme' ); ?></h2>
		<p><?php esc_html_e( 'Match by id or source_key to update. Leave id empty to create new sources.', 'v2theme' ); ?></p>
		<p><code><?php echo esc_html( implode( ',', v2theme_get_source_csv_headers() ) ); ?></code></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data">
			<?php wp_nonce_field( 'v2theme_import_sources_csv' ); ?>
			<input type="hidden" name="action" value="v2theme_import_sources_csv" />
			<input type="file" name="sources_csv" accept=".csv,text/csv" required />
			<?php submit_button( __( 'Import Sources CSV', 'v2theme' ) ); ?>
		</form>

		<h2><?php esc_html_e( 'Import Post → Source Links', 'v2theme' ); ?></h2>
		<p><?php esc_html_e( 'Columns: post_id, post_slug, source_ids, source_keys (pipe-separated lists).', 'v2theme' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data">
			<?php wp_nonce_field( 'v2theme_import_post_sources_csv' ); ?>
			<input type="hidden" name="action" value="v2theme_import_post_sources_csv" />
			<input type="file" name="post_sources_csv" accept=".csv,text/csv" required />
			<?php submit_button( __( 'Import Post Source Links CSV', 'v2theme' ) ); ?>
		</form>
	</div>
	<?php
}
