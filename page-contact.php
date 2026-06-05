<?php
/**
 * Template Name: Contact Page
 */
get_header();
?>

<main class="site-main">
  <!-- Hero Section -->
  <section class="contact-hero">
    <div class="contact-hero__bg"></div>
    <div class="contact-hero__blur contact-hero__blur--top"></div>
    <div class="contact-hero__blur contact-hero__blur--bottom"></div>

    <div class="contact-hero__container">
      <div class="contact-hero__badge">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="contact-hero__badge-icon"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
        <span class="contact-hero__badge-text">Get In Touch</span>
      </div>

      <h1 class="contact-hero__title">
        We'd love to <span class="contact-hero__title-highlight">hear</span> from you
      </h1>

      <p class="contact-hero__description">
        Have a question, feedback, or just want to say hello? Drop us a message and we'll get back to you as soon as possible.
      </p>
    </div>
  </section>

  <!-- Info Cards Section -->
  <!-- <section class="contact-info">
    <div class="contact-info__container px-4">
      <div class="contact-info__grid"> -->
        <!-- Email Us -->
        <!-- <div class="info-card">
          <div class="info-card__icon info-card__icon--email">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
          </div>
          <h3 class="info-card__title">Email Us</h3>
          <p class="info-card__detail"><a href="mailto:info@cedisensegh.com">info@cedisensegh.com</a></p>
        </div>
     -->
        <!-- <div class="info-card">
          <div class="info-card__icon info-card__icon--phone">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          </div>
          <h3 class="info-card__title">Call Us</h3>
          <p class="info-card__detail">+233 24 123 4567</p>
        </div>
      
        <div class="info-card">
          <div class="info-card__icon info-card__icon--location">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
          </div>
          <h3 class="info-card__title">Visit Us</h3>
          <p class="info-card__detail">Accra, Ghana</p>
        </div> -->
      <!-- </div>
    </div>
  </section> -->

  <!-- Form Section -->
  <section class="contact-form-section">
    <div class="contact-form-section__container px-4">
      <div class="contact-form-card">
        <div class="contact-form-card__header">
          <div class="contact-form-card__intro"> 
            <p class="contact-form-card__eyebrow"><?php esc_html_e( 'Contact form', 'v2theme' ); ?></p>
            <h2 class="contact-form-card__title"><?php esc_html_e( 'Send us a message', 'v2theme' ); ?></h2>
            <p class="contact-form-card__lead"><?php esc_html_e( 'Fill out the form below and we\'ll get back to you as soon as possible.', 'v2theme' ); ?></p>
          </div>
          <a class="contact-form-card__email" href="mailto:info@cedisensegh.com">
            <span class="contact-form-card__email-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
            </span>
            <span class="contact-form-card__email-body">
              <span class="contact-form-card__email-label"><?php esc_html_e( 'Prefer email?', 'v2theme' ); ?></span>
              <span class="contact-form-card__email-value">info@cedisensegh.com</span>
            </span>
          </a>
        </div>
        
        <div class="contact-form-card__form">
          <?php
          if ( have_posts() ) {
            while ( have_posts() ) {
              the_post();
              the_content();
            }
          }
          ?>
        </div>
      </div>
    </div>
  </section>

  <?php if ( v2theme_has_social_links() ) : ?>
  <section class="contact-socials">
    <div class="contact-socials__container px-4">
      <h3 class="contact-socials__title"><?php esc_html_e( 'Follow us on social media', 'v2theme' ); ?></h3>
      <?php
      v2theme_render_social_links(
          array(
              'wrapper_class' => 'contact-socials__list',
              'link_class'    => 'social-btn',
          )
      );
      ?>
    </div>
  </section>
  <?php endif; ?>

</main>

<?php get_footer(); ?>
