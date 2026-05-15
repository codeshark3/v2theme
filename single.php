<?php
/**
 * The template for displaying all single posts
 */

get_header(); ?>

<article class="article-detail">
    <div class="article-detail__container container">
        <div class="article-detail__header">
            <?php
            // Output category badge
            $categories = get_the_category();
            if ( ! empty( $categories ) ) {
                echo '<span class="article-detail__badge">' . esc_html( $categories[0]->name ) . '</span>';
            }
            ?>

            <h1 class="article-detail__title"><?php the_title(); ?></h1>

            <?php if ( has_excerpt() ) : ?>
                <p class="article-detail__excerpt"><?php echo get_the_excerpt(); ?></p>
            <?php endif; ?>

            <div class="article-detail__meta">
                <?php if ( false ) : // Temporarily hidden article meta author block. ?>
                    <div class="article-detail__author">
                        <div class="article-detail__author-avatar">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </div>
                        <div class="article-detail__author-info">
                            <p class="article-detail__author-name"><?php the_author(); ?></p>
                            <p class="article-detail__author-role">Financial Writer</p>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="article-detail__meta-right">
                    <div class="article-detail__read-time">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <span>5 min read</span>
                    </div>
                    <span class="article-detail__meta-dot">•</span>
                    <span class="article-detail__date"><?php echo get_the_date(); ?></span>

                    <div class="article-detail__actions">
                        <button class="btn btn--ghost" aria-label="Bookmark">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/></svg>
                        </button>
                        <button class="btn btn--ghost" aria-label="Share">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"/><line x1="15.41" x2="8.59" y1="6.51" y2="10.49"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <?php if ( has_post_thumbnail() ) : ?>
            <div class="article-detail__featured-image">
                <?php the_post_thumbnail('large'); ?>
            </div>
        <?php endif; ?>

        <div class="article-detail__content prose">
            <?php
            while ( have_posts() ) :
                the_post();
                the_content();
            endwhile;
            ?>
            
            <!-- Tip Box Example (Would normally be a block pattern or custom block) -->
            <!--
            <div class="article-detail__tip">
                <p class="article-detail__tip-title">💡 Pro Tip:</p>
                <p class="article-detail__tip-text">Set aside 10 minutes every evening...</p>
            </div>
            -->

            <!-- Bottom Line Example -->
            <!--
            <div class="article-detail__bottom-line">
                <h3 class="article-detail__bottom-line-title">The Bottom Line</h3>
                <p class="article-detail__bottom-line-text">Saving money isn't about depriving yourself...</p>
            </div>
            -->
        </div>

        <?php
        $sources      = function_exists( 'v2theme_get_post_sources' ) ? v2theme_get_post_sources( get_the_ID() ) : array();
        $source_types = function_exists( 'v2theme_get_source_type_options' ) ? v2theme_get_source_type_options() : array();
        ?>
        <?php if ( ! empty( $sources ) ) : ?>
            <section class="article-detail__sources" aria-labelledby="article-sources-title">
                <h3 id="article-sources-title" class="article-detail__sources-title"><?php esc_html_e( 'Sources', 'v2theme' ); ?></h3>
                <ol class="article-detail__sources-list">
                    <?php foreach ( $sources as $source ) : ?>
                        <?php
                        $type_label = isset( $source['type'], $source_types[ $source['type'] ] ) ? $source_types[ $source['type'] ] : __( 'Other', 'v2theme' );
                        ?>
                        <li class="article-detail__sources-item">
                            <span class="article-detail__sources-type"><?php echo esc_html( $type_label ); ?></span>
                            <?php if ( ! empty( $source['author'] ) ) : ?>
                                <span class="article-detail__sources-author"><?php echo esc_html( $source['author'] ); ?></span>
                            <?php endif; ?>
                            <?php if ( ! empty( $source['title'] ) ) : ?>
                                <?php if ( ! empty( $source['url'] ) ) : ?>
                                    <a class="article-detail__sources-link" href="<?php echo esc_url( $source['url'] ); ?>" target="_blank" rel="noopener noreferrer">
                                        <?php echo esc_html( $source['title'] ); ?>
                                    </a>
                                <?php else : ?>
                                    <span class="article-detail__sources-text"><?php echo esc_html( $source['title'] ); ?></span>
                                <?php endif; ?>
                            <?php endif; ?>
                            <?php if ( ! empty( $source['publisher'] ) ) : ?>
                                <span class="article-detail__sources-publisher"><?php echo esc_html( $source['publisher'] ); ?></span>
                            <?php endif; ?>
                            <?php if ( ! empty( $source['date'] ) ) : ?>
                                <span class="article-detail__sources-date"><?php echo esc_html( $source['date'] ); ?></span>
                            <?php endif; ?>
                            <?php if ( ! empty( $source['notes'] ) ) : ?>
                                <span class="article-detail__sources-notes"><?php echo esc_html( $source['notes'] ); ?></span>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>

        <div class="article-detail__share-section">
            <h3 class="article-detail__share-title">Share this article</h3>
            <div class="article-detail__share-buttons">
                <button class="btn btn--outline article-detail__share-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                    Facebook
                </button>
                <button class="btn btn--outline article-detail__share-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"/></svg>
                    Twitter
                </button>
                <button class="btn btn--outline article-detail__share-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/></svg>
                    LinkedIn
                </button>
            </div>
        </div>

        <?php if ( false ) : // Temporarily hidden author box. ?>
            <div class="article-detail__author-box">
                <div class="article-detail__author-box-inner">
                    <div class="article-detail__author-box-avatar">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </div>
                    <div class="article-detail__author-box-content">
                        <h4 class="article-detail__author-box-title">About <?php the_author(); ?></h4>
                        <p class="article-detail__author-box-bio">
                            <?php echo get_the_author_meta('description') ? get_the_author_meta('description') : 'Kwame is a financial writer and educator based in Accra. He\'s passionate about helping young Ghanaians understand money and make better financial decisions.'; ?>
                        </p>
                        <button class="btn btn--outline btn--sm">
                            Follow <?php the_author(); ?>
                        </button>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="article-detail__related">
        <div class="article-detail__related-container container">
            <h2 class="article-detail__related-title">Related Articles</h2>
            <?php
            $related_query = new WP_Query(
                array(
                    'post_type'           => 'post',
                    'posts_per_page'      => 3,
                    'post__not_in'        => array( get_the_ID() ),
                    'ignore_sticky_posts' => true,
                    'no_found_rows'       => true,
                )
            );
            ?>
            <div class="articles-grid">
                <?php if ( $related_query->have_posts() ) : ?>
                    <?php while ( $related_query->have_posts() ) : $related_query->the_post(); ?>
                        <?php
                        $related_content  = (string) get_post_field( 'post_content', get_the_ID() );
                        $related_excerpt  = has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( $related_content ), 16 );
                        $related_words    = str_word_count( wp_strip_all_tags( $related_content ) );
                        $related_read_mins = max( 1, (int) ceil( $related_words / 200 ) );
                        ?>
                        <article class="article-card group">
                            <div class="article-card__image-wrapper">
                                <a href="<?php the_permalink(); ?>" class="article-card__image-link" aria-label="<?php echo esc_attr( get_the_title() ?: __( 'Read article', 'v2theme' ) ); ?>">
                                    <?php if ( has_post_thumbnail() ) : ?>
                                        <?php
                                        the_post_thumbnail(
                                            'large',
                                            array(
                                                'class'         => 'article-card__image',
                                                'loading'       => 'lazy',
                                                'decoding'      => 'async',
                                                'fetchpriority' => 'low',
                                            )
                                        );
                                        ?>
                                    <?php else : ?>
                                        <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 675'%3E%3Crect width='1200' height='675' fill='%23e5edf2'/%3E%3C/svg%3E" alt="<?php echo esc_attr( get_the_title() ?: __( 'Article image', 'v2theme' ) ); ?>" class="article-card__image" loading="lazy" decoding="async">
                                    <?php endif; ?>
                                    <div class="article-card__overlay"></div>
                                </a>
                            </div>
                            <div class="article-card__content">
                                <h3 class="article-card__title"><a href="<?php the_permalink(); ?>"><?php echo esc_html( get_the_title() ?: __( 'Untitled article', 'v2theme' ) ); ?></a></h3>
                                <p class="article-card__excerpt"><?php echo esc_html( $related_excerpt ); ?></p>
                                <div class="article-card__meta">
                                    <div class="article-card__read-time">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                        <span><?php echo esc_html( $related_read_mins ); ?> min read</span>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                <?php else : ?>
                    <p><?php esc_html_e( 'No related articles yet.', 'v2theme' ); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</article>

<?php get_footer(); ?>
