<?php
/**
 * Archive template.
 */

get_header();
?>

<section class="learn-section">
	<div class="learn-section__container container" data-blog-filters>
		<?php
		$filter_terms    = get_categories(
			array(
				'hide_empty' => true,
			)
		);
		?>
		<div class="learn-section__header">
			<div class="section-header">
				<h1 class="section-header__title">
					<?php echo esc_html( is_home() ? __( 'Blog', 'v2theme' ) : get_the_archive_title() ); ?>
				</h1>
				<?php
				$archive_description = get_the_archive_description();
				if ( $archive_description ) :
					?>
					<p class="section-header__description">
						<?php echo wp_kses_post( $archive_description ); ?>
					</p>
				<?php else : ?>
					<p class="section-header__description">
						<?php esc_html_e( 'Financial knowledge made simple and practical.', 'v2theme' ); ?>
					</p>
				<?php endif; ?>
			</div>
		</div>

		<div class="learn-section__filters">
			<div class="learn-section__search-wrap">
				<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
				<input
					type="search"
					data-blog-search
					placeholder="<?php esc_attr_e( 'Search articles, guides, tutorials...', 'v2theme' ); ?>"
					class="learn-section__search-input"
				/>
			</div>

			<div class="learn-section__topics">
				<span class="learn-section__topics-label"><?php esc_html_e( 'Filter by:', 'v2theme' ); ?></span>
				<button type="button" class="learn-section__topic-pill is-active" data-blog-topic="all">
					<?php esc_html_e( 'All', 'v2theme' ); ?>
				</button>
				<?php foreach ( $filter_terms as $term ) : ?>
					<button type="button" class="learn-section__topic-pill" data-blog-topic="<?php echo esc_attr( $term->slug ); ?>">
						<?php echo esc_html( $term->name ); ?>
					</button>
				<?php endforeach; ?>
			</div>
		</div>

		<?php if ( have_posts() ) : ?>
			<div class="articles-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					$excerpt      = has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( get_the_content() ), 22 );
					$word_count   = str_word_count( wp_strip_all_tags( get_the_content() ) );
					$read_minutes = max( 1, (int) ceil( $word_count / 200 ) );
					$terms        = get_the_category();
					$primary_term = null;
					$term_name    = __( 'Article', 'v2theme' );
					$badge_class  = 'article-card__badge--article';

					if ( ! empty( $terms ) ) {
						foreach ( $terms as $term_item ) {
							if ( 'uncategorized' !== $term_item->slug ) {
								$primary_term = $term_item;
								break;
							}
						}

						if ( ! $primary_term ) {
							$primary_term = $terms[0];
						}

						$term_name = $primary_term->name;
						$term_slug = $primary_term->slug;

						switch ( $term_slug ) {
							case 'guides':
								$badge_class = 'article-card__badge--guide';
								break;
							case 'explainers':
								$badge_class = 'article-card__badge--explainer';
								break;
							case 'use-cases':
								$badge_class = 'article-card__badge--use-case';
								break;
							case 'articles':
								$badge_class = 'article-card__badge--article';
								break;
							case 'uncategorized':
								$term_name   = __( 'Article', 'v2theme' );
								$badge_class = 'article-card__badge--article';
								break;
							default:
								$badge_class = 'article-card__badge--tutorial';
								break;
						}
					}
					?>
					<article class="article-card group" data-article-card data-article-category="<?php echo esc_attr( $primary_term ? $primary_term->slug : 'uncategorized' ); ?>">
						<div class="article-card__image-wrapper">
							<a href="<?php the_permalink(); ?>" class="article-card__image-link" aria-label="<?php echo esc_attr( get_the_title() ?: __( 'Read article', 'v2theme' ) ); ?>">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'large', array( 'class' => 'article-card__image' ) ); ?>
								<?php else : ?>
									<img src="https://images.unsplash.com/photo-1574607383476-f517f260d30b?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1080" alt="<?php echo esc_attr( get_the_title() ?: __( 'Article image', 'v2theme' ) ); ?>" class="article-card__image" loading="lazy">
								<?php endif; ?>
								<div class="article-card__overlay"></div>
								<div class="article-card__badge <?php echo esc_attr( $badge_class ); ?>"><?php echo esc_html( $term_name ); ?></div>
							</a>
						</div>
						<div class="article-card__content">
							<h2 class="article-card__title">
								<a href="<?php the_permalink(); ?>"><?php echo esc_html( get_the_title() ?: __( 'Untitled article', 'v2theme' ) ); ?></a>
							</h2>
							<p class="article-card__excerpt"><?php echo esc_html( $excerpt ); ?></p>
							<div class="article-card__meta">
								<div class="article-card__author">
									<div class="article-card__author-avatar">
										<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
									</div>
									<div class="article-card__author-info">
										<span class="article-card__author-name"><?php echo esc_html( get_the_author() ); ?></span>
										<span class="article-card__date"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
									</div>
								</div>
								<div class="article-card__read-time">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
									<span><?php echo esc_html( $read_minutes ); ?> min read</span>
								</div>
							</div>
						</div>
						<span class="screen-reader-text" data-article-search-text>
							<?php echo esc_html( strtolower( get_the_title() . ' ' . $excerpt . ' ' . $term_name . ' ' . get_the_author() ) ); ?>
						</span>
					</article>
				<?php endwhile; ?>
			</div>
			<p class="learn-section__no-results" data-blog-no-results hidden><?php esc_html_e( 'No matching articles found.', 'v2theme' ); ?></p>

			<div style="margin-top: 2rem;">
				<?php the_posts_pagination(); ?>
			</div>
		<?php else : ?>
			<p><?php esc_html_e( 'No articles found yet.', 'v2theme' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
