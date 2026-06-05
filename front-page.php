<?php
/**
 * Template Name: Front Page
 */

get_header(); ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-section__bg"></div>
    <div class="hero-section__blur hero-section__blur--top"></div>
    <div class="hero-section__blur hero-section__blur--bottom"></div>

    <div class="hero-section__container container">
        <div class="hero-section__grid">
            <div class="hero-section__content">
                <div class="hero-section__badge">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="hero-section__badge-icon"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg>
                    <span class="hero-section__badge-text">Built for Ghanaians</span>
                </div>

                <h1 class="hero-section__title">
                    Making money <span class="text-gradient">simple</span> for Ghanaians
                </h1>

                <p class="hero-section__description">
                    No complicated finance jargon. Just practical tools and insights to help you understand your money and make better decisions.
                </p>

                <div class="hero-section__actions">
                    <a class="btn btn--primary btn--lg group" href="#" data-open-cedisense-lead>
                        Join the waitlist
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-arrow-right"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                    <a class="btn btn--outline btn--lg" href="<?php echo esc_url( home_url( '/tools/' ) ); ?>">
                        Explore Tools
                    </a>
                </div>
            </div>

            <div class="hero-section__visual">
                <div class="budget-card">
                    <div class="budget-card__header">
                        <span class="budget-card__label">Your Budget</span>
                        <span class="budget-card__total">GH₵ 2,450</span>
                    </div>

                    <div class="budget-card__row">
                        <div class="budget-card__row-header">
                            <span class="budget-card__row-label">Income</span>
                            <span class="budget-card__row-amount">GH₵ 3,500</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-bar__fill progress-bar__fill--income" style="width: 75%;"></div>
                        </div>
                    </div>

                    <div class="budget-card__row">
                        <div class="budget-card__row-header">
                            <span class="budget-card__row-label">Expenses</span>
                            <span class="budget-card__row-amount">GH₵ 1,050</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-bar__fill progress-bar__fill--expense" style="width: 33.33%;"></div>
                        </div>
                    </div>

                    <div class="budget-card__categories">
                        <div class="budget-category">
                            <div class="budget-category__label">Food</div>
                            <div class="budget-category__amount">₵450</div>
                        </div>
                        <div class="budget-category">
                            <div class="budget-category__label">Transport</div>
                            <div class="budget-category__amount">₵300</div>
                        </div>
                        <div class="budget-category">
                            <div class="budget-category__label">Other</div>
                            <div class="budget-category__amount">₵300</div>
                        </div>
                    </div>
                </div>
                <div class="hero-section__visual-blur hero-section__visual-blur--top"></div>
                <div class="hero-section__visual-blur hero-section__visual-blur--bottom"></div>
            </div>
        </div>
    </div>
</section>

<!-- Trust Strip Section -->
<section class="trust-strip">
    <div class="trust-strip__container container">
        <div class="trust-strip__flex">
            <div class="trust-feature">
                <div class="trust-feature__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                </div>
                <span class="trust-feature__text">Built for Ghanaians</span>
            </div>
            <div class="trust-feature">
                <div class="trust-feature__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"/></svg>
                </div>
                <span class="trust-feature__text">Simple, practical insights</span>
            </div>
            <div class="trust-feature">
                <div class="trust-feature__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                </div>
                <span class="trust-feature__text">No complicated finance jargon</span>
            </div>
        </div>
    </div>
</section>

<!-- Tools Section -->
<section id="tools" class="tools-section">
    <div class="tools-section__container container">
        <?php $tools_page_url = home_url( '/tools/' ); ?>
        <div class="section-header text-center">
            <h2 class="section-header__title">Start Here</h2>
            <p class="section-header__description">
                Simple tools to help you understand and manage your money better
            </p>
            <div class="tools-section__actions">
                <a class="btn btn--outline" href="<?php echo esc_url( $tools_page_url ); ?>">
                Explore all tools
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-arrow-right"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
                <!-- <a class="btn btn--ghost tools-section__secondary-action" href="<?php echo esc_url( $tools_page_url ); ?>">
                    Explore all tools
                </a> -->
            </div>
        </div>
        <?php v2theme_render_tools_grid(); ?>
    </div>
</section>

<!-- How It Works Section -->
<section class="how-it-works-section">
    <div class="how-it-works-section__container container">
        <div class="section-header text-center">
            <h2 class="section-header__title">How It Works</h2>
            <p class="section-header__description">
                Three simple steps to better financial decisions
            </p>
        </div>

        <div class="steps-grid">
            <div class="step-card">
                <div class="step-card__line"></div>
                <div class="step-card__inner">
                    <div class="step-card__number">01</div>
                    <div class="step-card__content">
                        <div class="step-card__icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.5 2A2.5 2.5 0 0 1 12 4.5v15a2.5 2.5 0 0 1-4.96.44 2.5 2.5 0 0 1-2.96-3.08 3 3 0 0 1-.34-5.58 2.5 2.5 0 0 1 1.32-4.24 2.5 2.5 0 0 1 1.98-3A2.5 2.5 0 0 1 9.5 2Z"/><path d="M14.5 2A2.5 2.5 0 0 0 12 4.5v15a2.5 2.5 0 0 0 4.96.44 2.5 2.5 0 0 0 2.96-3.08 3 3 0 0 0 .34-5.58 2.5 2.5 0 0 0-1.32-4.24 2.5 2.5 0 0 0-1.98-3A2.5 2.5 0 0 0 14.5 2Z"/></svg>
                        </div>
                        <h3 class="step-card__title">Understand your money</h3>
                        <p class="step-card__description">See where your money comes from and where it goes with simple breakdowns</p>
                    </div>
                </div>
            </div>

            <div class="step-card">
                <div class="step-card__line"></div>
                <div class="step-card__inner">
                    <div class="step-card__number">02</div>
                    <div class="step-card__content">
                        <div class="step-card__icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                        </div>
                        <h3 class="step-card__title">Use our tools</h3>
                        <p class="step-card__description">Budget calculators, savings planners, and investment guides built for you</p>
                    </div>
                </div>
            </div>

            <div class="step-card">
                <div class="step-card__inner">
                    <div class="step-card__number">03</div>
                    <div class="step-card__content">
                        <div class="step-card__icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                        </div>
                        <h3 class="step-card__title">Make better decisions</h3>
                        <p class="step-card__description">Take control of your finances and reach your goals faster</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Blog Section -->
<section id="learn" class="learn-section">
    <div class="learn-section__container container">
        <?php
        $learn_posts_url = get_post_type_archive_link( 'post' );
        if ( ! $learn_posts_url ) {
            $posts_page_id  = (int) get_option( 'page_for_posts' );
            $learn_posts_url = $posts_page_id ? get_permalink( $posts_page_id ) : home_url( '/' );
        }

        $learn_query = new WP_Query(
            array(
                'post_type'           => 'post',
                'posts_per_page'      => 3,
                'ignore_sticky_posts' => true,
                'no_found_rows'       => true,
            )
        );
        ?>
        <div class="learn-section__header">
            <div class="section-header">
                <h2 class="section-header__title">Blog</h2>
                <p class="section-header__description">
                    Financial knowledge made simple and practical
                </p>
            </div>
            <a class="btn btn--outline" href="<?php echo esc_url( $learn_posts_url ); ?>">
                Go to Blog
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-arrow-right"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </a>
        </div>

        <div class="articles-grid">
            <?php if ( $learn_query->have_posts() ) : ?>
                <?php while ( $learn_query->have_posts() ) : $learn_query->the_post(); ?>
                    <?php
                    $raw_content  = (string) get_post_field( 'post_content', get_the_ID() );
                    $excerpt      = has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( $raw_content ), 22 );
                    $word_count   = str_word_count( wp_strip_all_tags( $raw_content ) );
                    $read_minutes = max( 1, (int) ceil( $word_count / 200 ) );
                    $terms         = get_the_category();
                    $primary_term  = null;
                    $term_name     = __( 'Article', 'v2theme' );
                    $badge_class   = 'article-card__badge--article';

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
                                <div class="article-card__badge <?php echo esc_attr( $badge_class ); ?>"><?php echo esc_html( $term_name ); ?></div>
                            </a>
                        </div>
                        <div class="article-card__content">
                            <h3 class="article-card__title">
                                <a href="<?php the_permalink(); ?>"><?php echo esc_html( get_the_title() ?: __( 'Untitled article', 'v2theme' ) ); ?></a>
                            </h3>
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
                    </article>
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <p><?php esc_html_e( 'No articles found yet.', 'v2theme' ); ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Final CTA Section -->
<section class="final-cta">
    <div class="final-cta__bg"></div>
    <div class="final-cta__blur final-cta__blur--top"></div>
    <div class="final-cta__blur final-cta__blur--bottom"></div>

    <div class="final-cta__container container">
        <h2 class="final-cta__title">
            Take control of your money today
        </h2>
        <p class="final-cta__description">
            Join thousands of Ghanaians making smarter financial decisions with CediSense
        </p>
        <a class="btn btn--white btn--lg group final-cta__button" href="#" data-open-cedisense-lead>
            Join the Newsletter Waitlist
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-arrow-right"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </a>
    </div>
</section>

<?php get_footer(); ?>
