<?php
/**
 * Template Name: T-Bill Calculator
 * Treasury bill calculator page template.
 */

get_header();

$rates  = function_exists( 'cs_get_tbill_rates' ) ? cs_get_tbill_rates() : array();
$latest_rate = ! empty( $rates ) ? (float) $rates[0]['rate'] : 0;

$tbill_tenor_map   = array( '91' => '91 DAY BILL', '182' => '182 DAY BILL', '364' => '364 DAY BILL' );
$auctions_by_tenor = array();
if ( function_exists( 'cs_get_tbill_auctions' ) ) {
	foreach ( $tbill_tenor_map as $days => $sec_type ) {
		$auctions_by_tenor[ $days ] = cs_get_tbill_auctions( array( 'security_type' => $sec_type, 'limit' => 50 ) );
	}
}
?>

<main class="site-main">
  <!-- Hero Section -->
  <section class="tbill-hero">
    <div class="tbill-hero__bg"></div>
    <div class="tbill-hero__blur tbill-hero__blur--top"></div>
    <div class="tbill-hero__blur tbill-hero__blur--bottom"></div>

    <div class="tbill-hero__container container">
      <!-- <div class="tbill-hero__badge">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="tbill-hero__badge-icon"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
        <span class="tbill-hero__badge-text"><?php esc_html_e( 'Investment Tool', 'v2theme' ); ?></span>
      </div> -->

      <h1 class="tbill-hero__title">
        Treasury Bill <span class="tbill-hero__title-highlight">Calculator</span>
      </h1>

      <p class="tbill-hero__description">
        <?php esc_html_e( 'Estimate maturity value and maintain a weekly record of treasury bill rates.', 'v2theme' ); ?>
      </p>

      <?php if ( current_user_can( 'manage_options' ) ) : ?>
        <p class="mt-4"><a href="<?php echo esc_url( admin_url( 'admin.php?page=cs-tbill-rates' ) ); ?>" class="btn btn--outline btn--sm"><?php esc_html_e( 'Manage weekly rates in Admin', 'v2theme' ); ?></a></p>
      <?php endif; ?>
    </div>
  </section>

  <!-- Calculator Section -->
  <section class="tbill-calculator">
    <div class="container tbill-calculator__container">
      <div class="tbill-calculator__grid">
        
        <!-- Form Column -->
        <div class="tbill-card">
          <div class="tbill-card__header">
            <h2 class="tbill-card__title"><?php esc_html_e( 'Calculate Return', 'v2theme' ); ?></h2>
            <p class="tbill-card__subtitle"><?php esc_html_e( 'Enter your investment details below.', 'v2theme' ); ?></p>
          </div>
          
          <form class="tbill-form" data-cs-tbill-form>
            <div class="tbill-form__group">
              <label class="tbill-form__label"><?php esc_html_e( 'Investment Amount (GHS)', 'v2theme' ); ?></label>
              <input class="tbill-form__input" type="number" name="principal" min="1" step="0.01" value="1000" required />
            </div>

            <div class="tbill-form__group">
              <label class="tbill-form__label"><?php esc_html_e( 'Tenor (Days)', 'v2theme' ); ?></label>
              <select class="tbill-form__select" name="tenor_days">
                <option value="91">91 Days</option>
                <option value="182">182 Days</option>
                <option value="364">364 Days</option>
              </select>
            </div>

            <div class="tbill-form__group">
              <label class="tbill-form__label"><?php esc_html_e( 'Annual Rate (%)', 'v2theme' ); ?></label>
              <input class="tbill-form__input" type="number" name="annual_rate" min="0.01" max="100" step="0.01" value="<?php echo esc_attr( $latest_rate ? $latest_rate : 0 ); ?>" required />
            </div>

            <button type="submit" class="btn btn--primary btn--full tbill-form__submit">
              <?php esc_html_e( 'Calculate', 'v2theme' ); ?>
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-2"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
            </button>
          </form>

          <div class="tbill-results" data-cs-tbill-results>
            <div class="tbill-results__item">
              <span class="tbill-results__label"><?php esc_html_e( 'Estimated Interest', 'v2theme' ); ?></span>
              <span class="tbill-results__value tbill-results__value--highlight" data-cs-interest>GHS 0.00</span>
            </div>
            <div class="tbill-results__item">
              <span class="tbill-results__label"><?php esc_html_e( 'Estimated Maturity Value', 'v2theme' ); ?></span>
              <span class="tbill-results__value" data-cs-maturity>GHS 0.00</span>
            </div>
            <div class="tbill-results__item">
              <span class="tbill-results__label"><?php esc_html_e( 'Yield (Tenor Period)', 'v2theme' ); ?></span>
              <span class="tbill-results__value" data-cs-yield>0.00%</span>
            </div>
          </div>
        </div>

        <!-- Rates Table Column -->
        <div class="tbill-card">
          <div class="tbill-card__header">
            <h2 class="tbill-card__title"><?php esc_html_e( 'Historical Auction Rates', 'v2theme' ); ?></h2>
            <p class="tbill-card__subtitle"><?php esc_html_e( 'Click a row to use that rate in the calculator.', 'v2theme' ); ?></p>
          </div>

          <div class="tbill-table-wrap">
            <table class="tbill-table">
              <thead>
                <tr>
                  <th><?php esc_html_e( 'Issue Date', 'v2theme' ); ?></th>
                  <th><?php esc_html_e( 'Security Type', 'v2theme' ); ?></th>
                  <th class="text-right"><?php esc_html_e( 'Interest Rate (%)', 'v2theme' ); ?></th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ( $auctions_by_tenor as $tenor_days => $tenor_rows ) : ?>
                  <?php foreach ( $tenor_rows as $auction ) : ?>
                    <tr data-cs-rate="<?php echo esc_attr( $auction['interest_rate'] ); ?>"
                        data-tenor="<?php echo esc_attr( $tenor_days ); ?>">
                      <td><?php echo esc_html( wp_date( 'M j, Y', strtotime( $auction['issue_date'] ) ) ); ?></td>
                      <td><?php echo esc_html( $auction['security_type'] ); ?></td>
                      <td class="text-right font-medium"><?php echo esc_html( number_format_i18n( (float) $auction['interest_rate'], 4 ) ); ?>%</td>
                    </tr>
                  <?php endforeach; ?>
                <?php endforeach; ?>
                <tr data-tenor-empty style="display:none">
                  <td colspan="3" class="text-center text-muted"><?php esc_html_e( 'No rates available for this tenor.', 'v2theme' ); ?></td>
                </tr>
              </tbody>
            </table>
            <nav class="tbill-pagination" data-cs-tbill-pagination aria-label="<?php esc_attr_e( 'Rates pagination', 'v2theme' ); ?>"></nav>
          </div>
        </div>

      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>
