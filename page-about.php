<?php
/**
 * Template Name: About Page
 */

get_header(); ?>

<!-- Hero / Mission Section -->
<section class="about-hero">
    <div class="about-hero__bg"></div>
    <div class="about-hero__blur about-hero__blur--top"></div>
    <div class="about-hero__blur about-hero__blur--bottom"></div>

    <div class="about-hero__container container">
        <div class="about-hero__badge">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="about-hero__badge-icon"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
            <span class="about-hero__badge-text">Our Mission</span>
        </div>

        <h1 class="about-hero__title">
            Making money <span class="text-gradient">simple</span> for every Ghanaian
        </h1>

        <p class="about-hero__description">
            We believe financial knowledge shouldn't be complicated or exclusive. Everyone deserves the tools and insights to make better money decisions.
        </p>
    </div>
</section>

<!-- Our Story Section -->
<section class="about-story">
    <div class="about-story__container container">
        <div class="about-story__grid">
            <div class="about-story__content">
                <h2 class="about-story__title">Our Story</h2>
                <div class="about-story__text prose">
                    <p>
                         At CediSense we noticed a pattern: young Ghanaians were earning good money but struggling to manage it effectively.
                    </p>
                    <p>
                        The problem wasn't a lack of resources. There were plenty of finance apps and websites. But they were either too complex, filled with jargon, or built for Western markets that didn't understand Ghana's unique financial landscape.
                    </p>
                    <p>
                        So we built something different. CediSense is designed specifically for Ghanaians, with tools that understand local banks, T-Bills, susu systems, and the real challenges young professionals face every day.
                    </p>
                    <p class="about-story__highlight">
                        Our goal is to help young Ghanaians take control of their money and build better financial futures.
                    </p>
                </div>
            </div>

            <div class="about-story__visual">
                <div class="about-story__image-wrapper">
                    <img src="https://images.unsplash.com/photo-1653565685001-92267a18233a?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHw0fHxhZnJpY2FuJTIweW91bmclMjBwcm9mZXNzaW9uYWxzJTIwdGVhbSUyMG9mZmljZXxlbnwxfHx8fDE3NzczODY4Mjl8MA&ixlib=rb-4.1.0&q=80&w=1080" alt="CediSense team" class="about-story__image">
                </div>
                <div class="about-story__blur about-story__blur--primary"></div>
                <div class="about-story__blur about-story__blur--secondary"></div>
            </div>
        </div>
    </div>
</section>

<!-- Our Values Section -->
<section class="about-values">
    <div class="about-values__container container">
        <div class="section-header text-center">
            <h2 class="section-header__title">Our Values</h2>
            <p class="section-header__description">
                The principles that guide everything we do
            </p>
        </div>

        <div class="about-values__grid">
            <!-- Value 1 -->
            <div class="value-card">
                <div class="value-card__icon value-card__icon--heart">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                </div>
                <h3 class="value-card__title">Made for Ghanaians</h3>
                <p class="value-card__description">We understand the unique financial challenges facing young Ghanaians. Our tools and content are built specifically for you.</p>
            </div>

            <!-- Value 2 -->
            <div class="value-card">
                <div class="value-card__icon value-card__icon--lightbulb">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1.3.5 2.6 1.5 3.5.8.8 1.3 1.5 1.5 2.5"/><path d="M9 18h6"/><path d="M10 22h4"/></svg>
                </div>
                <h3 class="value-card__title">Simple &amp; Clear</h3>
                <p class="value-card__description">No jargon, no confusion. We break down complex financial concepts into plain language anyone can understand.</p>
            </div>

            <!-- Value 3 -->
            <div class="value-card">
                <div class="value-card__icon value-card__icon--shield">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <h3 class="value-card__title">Trust &amp; Transparency</h3>
                <p class="value-card__description">Your trust matters. We're transparent about how our tools work and never hide information behind paywalls.</p>
            </div>
        </div>
    </div>
</section>
<!-- 
Meet the Team Section   (Will add this back in later)
<section class="about-team">
    <div class="about-team__container container">
        <div class="section-header text-center">
            <h2 class="section-header__title">Meet the Team</h2>
            <p class="section-header__description">
                The people building tools for Ghana's financial future
            </p>
        </div>

        <div class="about-team__grid">
             Team Member 1  (Will add this back in later)
            <div class="team-card group">
                <div class="team-card__image-wrapper">
                    <img src="https://images.unsplash.com/photo-1641759191629-cc107016e78a?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwzfHxhZnJpY2FuJTIweW91bmclMjBwcm9mZXNzaW9uYWxzJTIwdGVhbSUyMG9mZmljZXxlbnwxfHx8fDE3NzczODY4Mjl8MA&ixlib=rb-4.1.0&q=80&w=1080" alt="Kwame Osei" class="team-card__image" loading="lazy">
                </div>
                <div class="team-card__content">
                    <h3 class="team-card__name">Kwame Osei</h3>
                    <p class="team-card__role">Founder &amp; CEO</p>
                    <p class="team-card__bio">Former banking analyst passionate about making finance accessible to all Ghanaians.</p>
                    <div class="team-card__socials">
                        <a href="#" class="team-card__social-link" aria-label="LinkedIn">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/></svg>
                        </a>
                        <a href="#" class="team-card__social-link" aria-label="Twitter">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"/></svg>
                        </a>
                    </div>
                </div>
            </div>

             Team Member 2  (Will add this back in later)
            <div class="team-card group">
                <div class="team-card__image-wrapper">
                    <img src="https://images.unsplash.com/photo-1632923943917-a1dd60878fa4?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwyfHxhZnJpY2FuJTIweW91bmclMjBwcm9mZXNzaW9uYWxzJTIwdGVhbSUyMG9mZmljZXxlbnwxfHx8fDE3NzczODY4Mjl8MA&ixlib=rb-4.1.0&q=80&w=1080" alt="Ama Mensah" class="team-card__image" loading="lazy">
                </div>
                <div class="team-card__content">
                    <h3 class="team-card__name">Ama Mensah</h3>
                    <p class="team-card__role">Head of Content</p>
                    <p class="team-card__bio">Financial educator with 8+ years helping Ghanaians build better money habits.</p>
                    <div class="team-card__socials">
                        <a href="#" class="team-card__social-link" aria-label="LinkedIn">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/></svg>
                        </a>
                        <a href="#" class="team-card__social-link" aria-label="Twitter">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"/></svg>
                        </a>
                    </div>
                </div>
            </div>

             Team Member 3  (Will add this back in later)
            <div class="team-card group">
                <div class="team-card__image-wrapper">
                    <img src="https://images.unsplash.com/photo-1653565685001-92267a18233a?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHw0fHxhZnJpY2FuJTIweW91bmclMjBwcm9mZXNzaW9uYWxzJTIwdGVhbSUyMG9mZmljZXxlbnwxfHx8fDE3NzczODY4Mjl8MA&ixlib=rb-4.1.0&q=80&w=1080" alt="Kofi Boateng" class="team-card__image" loading="lazy">
                </div>
                <div class="team-card__content">
                    <h3 class="team-card__name">Kofi Boateng</h3>
                    <p class="team-card__role">Lead Developer</p>
                    <p class="team-card__bio">Tech enthusiast building tools that make personal finance simple and accessible.</p>
                    <div class="team-card__socials">
                        <a href="#" class="team-card__social-link" aria-label="LinkedIn">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/></svg>
                        </a>
                        <a href="#" class="team-card__social-link" aria-label="Twitter">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"/></svg>
                        </a>
                    </div>
                </div>
            </div>

             Team Member 4  (Will add this back in later)
            <div class="team-card group">
                <div class="team-card__image-wrapper">
                    <img src="https://images.unsplash.com/photo-1739298061757-7a3339cee982?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxhZnJpY2FuJTIweW91bmclMjBwcm9mZXNzaW9uYWxzJTIwdGVhbSUyMG9mZmljZXxlbnwxfHx8fDE3NzczODY4Mjl8MA&ixlib=rb-4.1.0&q=80&w=1080" alt="Abena Asante" class="team-card__image" loading="lazy">
                </div>
                <div class="team-card__content">
                    <h3 class="team-card__name">Abena Asante</h3>
                    <p class="team-card__role">Product Designer</p>
                    <p class="team-card__bio">Creating intuitive experiences that make finance feel less intimidating.</p>
                    <div class="team-card__socials">
                        <a href="#" class="team-card__social-link" aria-label="LinkedIn">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/></svg>
                        </a>
                        <a href="#" class="team-card__social-link" aria-label="Twitter">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> -->

<!-- What We're Building Section -->
<section class="about-impact">
    <div class="about-impact__bg"></div>
    <div class="about-impact__blur about-impact__blur--primary"></div>

    <div class="about-impact__container container">
        <div class="about-impact__header text-center">
            <h2 class="about-impact__title">What We're Building</h2>
            <p class="about-impact__description">
                We're starting with practical tools and clear guidance for everyday money decisions.
            </p>
        </div>

        <div class="about-impact__grid">
            <div class="impact-stat">
                <div class="impact-stat__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <div class="impact-stat__eyebrow">Built for</div>
                <div class="impact-stat__label">Young Ghanaians</div>
            </div>
            <div class="impact-stat">
                <div class="impact-stat__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                </div>
                <div class="impact-stat__eyebrow">Focused on</div>
                <div class="impact-stat__label">Clear Money Decisions</div>
            </div>
            <div class="impact-stat">
                <div class="impact-stat__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                </div>
                <div class="impact-stat__eyebrow">Starting with</div>
                <div class="impact-stat__label">Tools &amp; Explainers</div>
            </div>
            <div class="impact-stat">
                <div class="impact-stat__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m7 14 4-4 4 4 5-5"/></svg>
                </div>
                <div class="impact-stat__eyebrow">Designed for</div>
                <div class="impact-stat__label">Better Financial Habits</div>
            </div>
        </div>
    </div>
</section>

<!-- Join CTA Section -->
<section class="about-cta">
    <div class="about-cta__container container text-center">
        <h2 class="about-cta__title">
            Join us on this journey
        </h2>
        <p class="about-cta__description">
            Together, we're building a financially empowered Ghana, one person at a time.
        </p>
        <a class="btn btn--primary btn--lg" href="#" data-open-cedisense-lead>
            Get Started for Free
        </a>
    </div>
</section>

<?php get_footer(); ?>
