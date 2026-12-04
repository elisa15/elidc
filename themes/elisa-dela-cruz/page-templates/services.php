<?php
/**
 * Template Name: Services
 *
 * Night hero with service chips, engagements as alternating rows with an
 * illustration each, process strip, agencies block, FAQ and a closing panel.
 * Every block hides while empty. See docs/redesign/04-build-spec.md §3.
 *
 * @package elisa-dela-cruz
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="main">
<?php
while ( have_posts() ) :
	the_post();

	$id          = get_the_ID();
	$h1          = trim( (string) edc_field( 'services_h1', '', $id ) );
	$lede        = trim( (string) edc_field( 'services_lede', '', $id ) );
	$engagements = edc_filled_rows( edc_repeater( 'services_engagements', array(), $id ), array( 'title' ) );
	$process     = edc_filled_rows( edc_repeater( 'services_process', array(), $id ), array( 'title' ) );
	$agency_h    = trim( (string) edc_field( 'services_agencies_heading', '', $id ) );
	$agency_text = edc_lines( edc_field( 'services_agencies_text', '', $id ) );
	$faq         = edc_filled_rows( edc_repeater( 'services_faq', array(), $id ), array( 'q', 'a' ) );
	$shop_open   = function_exists( 'edc_shop_is_open' ) && edc_shop_is_open();
	$fixes       = $shop_open ? array_map( 'edc_fix_product', edc_fix_products() ) : array();
	$packages    = $shop_open ? array() : edc_service_packages();
	$pkg_heading = trim( (string) edc_field( 'services_packages_heading', '', $id ) );
	$pkg_intro   = trim( (string) edc_field( 'services_packages_intro', '', $id ) );
	$terms       = (string) edc_field( 'services_terms_page', '', $id );
	$terms_id    = $terms ? url_to_postid( $terms ) : 0;
	$terms       = ( $terms_id && 'publish' === get_post_status( $terms_id ) ) ? $terms : '';
	$contact_url = edc_contact_url();
	$cta_heading = trim( (string) edc_field( 'services_cta_heading', '', $id ) );
	$cta_text    = trim( (string) edc_field( 'services_cta_text', '', $id ) );
	$work_url    = get_post_type_archive_link( 'project' );
	?>
<section class="page-hero">
  <div class="wrap">
    <?php get_template_part( 'template-parts/common/path-eyebrow', null, array( 'path' => 'services' ) ); ?>
    <h1><?php echo esc_html( '' !== $h1 ? $h1 : get_the_title() ); ?></h1>
    <?php if ( '' !== $lede ) : ?>
    <p class="lede"><?php echo edc_inline_html( $lede ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses. ?></p>
    <?php endif; ?>
    <?php
    $chips = array();
    foreach ( $engagements as $row ) {
      $chip_key = isset( $row['key'] ) ? sanitize_key( $row['key'] ) : '';
      if ( $chip_key ) {
        $chip_label         = isset( $row['chip'] ) ? trim( (string) $row['chip'] ) : '';
        $chips[ $chip_key ] = '' !== $chip_label ? $chip_label : trim( $row['title'] );
      }
    }
    ?>
    <?php if ( count( $chips ) > 1 ) : ?>
    <nav class="svc-chips" aria-label="Services on this page">
      <?php foreach ( $chips as $chip_key => $chip_label ) : ?>
      <a href="#<?php echo esc_attr( $chip_key ); ?>"><?php echo esc_html( $chip_label ); ?></a>
      <?php endforeach; ?>
    </nav>
    <?php endif; ?>
  </div>
</section>

	<?php if ( $fixes ) : ?>
<section class="sec page-sec packages-sec fixes-cta" id="packages">
  <div class="wrap">
    <h2 data-reveal>Need a quick fix?</h2>
    <p class="sub" data-reveal>Fixed-price jobs you can buy online, no call needed.</p>
    <ul class="fix-list" data-reveal>
		<?php foreach ( $fixes as $fix ) : ?>
      <li><a href="<?php echo esc_url( get_permalink( edc_fixes_page() ) . '#fix-' . $fix['slug'] ); ?>"><b><?php echo esc_html( $fix['name'] ); ?></b><span><?php echo wp_kses_post( $fix['price_html'] ); ?><?php echo $fix['unit'] ? ' ' . esc_html( $fix['unit'] ) : ''; ?></span></a></li>
		<?php endforeach; ?>
    </ul>
    <a class="btn btn-primary" href="<?php echo esc_url( get_permalink( edc_fixes_page() ) ); ?>" data-ga-event="fixes_open">See all fixes <span class="arr" aria-hidden="true">→</span></a>
  </div>
</section>
	<?php endif; ?>

	<?php if ( $packages ) : ?>
<section class="sec page-sec packages-sec" id="packages">
  <div class="wrap">
		<?php if ( '' !== $pkg_heading ) : ?>
    <h2 data-reveal><?php echo esc_html( $pkg_heading ); ?></h2>
		<?php endif; ?>
		<?php if ( '' !== $pkg_intro ) : ?>
    <p class="sub" data-reveal><?php echo esc_html( $pkg_intro ); ?></p>
		<?php endif; ?>
    <div class="packages">
		<?php
		foreach ( $packages as $pkg ) :
			$included = edc_lines( isset( $pkg['included'] ) ? $pkg['included'] : '' );
			$excluded = edc_lines( isset( $pkg['excluded'] ) ? $pkg['excluded'] : '' );
			$pay      = isset( $pkg['pay_url'] ) && edc_link_is_usable( $pkg['pay_url'] ) ? $pkg['pay_url'] : '';
			$href     = $pay ? $pay : ( $contact_url ? add_query_arg( 'package', $pkg['slug'], $contact_url ) : '' );
			$button   = ! empty( $pkg['button_label'] ) ? $pkg['button_label'] : 'Book now';
			?>
      <article class="package" id="package-<?php echo esc_attr( $pkg['slug'] ); ?>" data-reveal>
        <h3><?php echo esc_html( $pkg['name'] ); ?></h3>
        <p class="price"><b><?php echo esc_html( trim( $pkg['price'] ) ); ?></b><?php if ( ! empty( $pkg['unit'] ) ) : ?> <span><?php echo esc_html( trim( $pkg['unit'] ) ); ?></span><?php endif; ?></p>
			<?php if ( ! empty( $pkg['note'] ) ) : ?>
        <p class="note"><?php echo esc_html( trim( $pkg['note'] ) ); ?></p>
			<?php endif; ?>
			<?php if ( $included ) : ?>
        <ul class="inc"><?php foreach ( $included as $item ) : ?><li><?php echo esc_html( $item ); ?></li><?php endforeach; ?></ul>
			<?php endif; ?>
			<?php if ( $excluded ) : ?>
        <p class="exc"><b>Not included:</b> <?php echo esc_html( implode( ' · ', $excluded ) ); ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $pkg['turnaround'] ) ) : ?>
        <p class="turn"><?php echo esc_html( trim( $pkg['turnaround'] ) ); ?></p>
			<?php endif; ?>
			<?php if ( $href ) : ?>
        <a class="btn btn-primary" href="<?php echo esc_url( $href ); ?>"<?php echo $pay ? ' rel="noopener"' : ''; ?> data-ga-event="package_book" data-ga-label="<?php echo esc_attr( $pkg['name'] . ( $pay ? ' (checkout)' : ' (contact)' ) ); ?>"><?php echo esc_html( $button ); ?> <span class="arr" aria-hidden="true">→</span><span class="sr-only"> (<?php echo esc_html( $pkg['name'] ); ?>)</span></a>
			<?php endif; ?>
      </article>
		<?php endforeach; ?>
    </div>
		<?php if ( $terms ) : ?>
    <p class="pkg-terms">Fixed prices are for the scope listed. <a href="<?php echo esc_url( $terms ); ?>">Read the service terms</a>.</p>
		<?php endif; ?>
  </div>
</section>
	<?php endif; ?>

	<?php if ( $engagements ) : ?>
<section class="sec light page-sec svc-sec">
  <div class="wrap">
    <div class="svc-rows">
		<?php
		$row_index = 0;
		foreach ( $engagements as $row ) :
			$key      = isset( $row['key'] ) ? sanitize_key( $row['key'] ) : '';
			$who      = isset( $row['who'] ) ? trim( (string) $row['who'] ) : '';
			$included = edc_lines( isset( $row['included'] ) ? $row['included'] : '' );
			$runs     = isset( $row['process'] ) ? trim( (string) $row['process'] ) : '';
			// One label per line, matched to Related projects by position; a blank line keeps the project's name.
			$labels   = preg_split( '/\r\n|\r|\n/', isset( $row['related_labels'] ) ? (string) $row['related_labels'] : '' );
			$related  = array();
			foreach ( array_values( (array) ( isset( $row['related'] ) ? $row['related'] : array() ) ) as $n => $rel ) {
				$rel_id = (int) ( is_object( $rel ) ? $rel->ID : $rel );
				if ( $rel_id && 'publish' === get_post_status( $rel_id ) ) {
					$project = edc_project( $rel_id );
					if ( $project ) {
						$label           = isset( $labels[ $n ] ) ? trim( $labels[ $n ] ) : '';
						$project['link'] = '' !== $label ? $label : ( $project['client'] ? $project['client'] : $project['title'] );
						$related[]       = $project;
					}
				}
			}
			$flip = 1 === $row_index % 2;
			++$row_index;
			?>
      <article class="svc-row<?php echo $flip ? ' flip' : ''; ?>"<?php echo $key ? ' id="' . esc_attr( $key ) . '"' : ''; ?> data-reveal>
        <div class="svc-copy">
          <?php if ( $key ) : ?><span class="svc-tag"><?php echo esc_html( '$ ' . $key ); ?></span><?php endif; ?>
          <h2><?php echo esc_html( trim( $row['title'] ) ); ?></h2>
			<?php if ( '' !== $who ) : ?>
          <p class="svc-who"><?php echo esc_html( $who ); ?></p>
			<?php endif; ?>
			<?php if ( $included || '' !== $runs ) : ?>
          <details class="svc-more">
            <summary><?php echo esc_html( $included ? "What's included and how it runs" : 'How it runs' ); ?></summary>
				<?php if ( $included ) : ?>
            <ul><?php foreach ( $included as $item ) : ?><li><?php echo esc_html( $item ); ?></li><?php endforeach; ?></ul>
				<?php endif; ?>
				<?php if ( '' !== $runs ) : ?>
            <p><?php echo esc_html( $runs ); ?></p>
				<?php endif; ?>
          </details>
			<?php endif; ?>
			<?php if ( $related ) : ?>
          <p class="related">
				<?php foreach ( $related as $project ) : ?>
					<?php $target = $project['url'] ? $project['url'] : get_post_type_archive_link( 'project' ) . '#project-' . $project['slug']; ?>
            <a class="link-arrow" href="<?php echo esc_url( $target ); ?>"><?php echo esc_html( $project['link'] ); ?> <span class="arr" aria-hidden="true">→</span></a>
				<?php endforeach; ?>
          </p>
			<?php endif; ?>
        </div>
        <div class="svc-art"><?php get_template_part( 'template-parts/services/art', null, array( 'key' => $key ) ); ?></div>
      </article>
		<?php endforeach; ?>
    </div>
  </div>
</section>
	<?php endif; ?>

	<?php if ( $process ) : ?>
<section class="sec page-sec">
  <div class="wrap">
    <h2>Process</h2>
    <ol class="numbered" data-reveal>
		<?php foreach ( $process as $row ) : ?>
      <li><h3><?php echo esc_html( trim( $row['title'] ) ); ?></h3><?php if ( ! empty( $row['text'] ) ) : ?><p><?php echo esc_html( trim( $row['text'] ) ); ?></p><?php endif; ?></li>
		<?php endforeach; ?>
    </ol>
  </div>
</section>
	<?php endif; ?>

	<?php if ( $agency_text || $faq ) : ?>
<section class="sec light page-sec">
  <div class="wrap">
		<?php if ( $agency_text ) : ?>
			<?php if ( '' !== $agency_h ) : ?>
    <h2><?php echo esc_html( $agency_h ); ?></h2>
			<?php endif; ?>
    <div class="prose" data-reveal>
			<?php foreach ( $agency_text as $paragraph ) : ?>
      <p><?php echo esc_html( $paragraph ); ?></p>
			<?php endforeach; ?>
    </div>
		<?php endif; ?>

		<?php if ( $faq ) : ?>
    <h2<?php echo $agency_text ? ' class="gap-top"' : ''; ?>>FAQ</h2>
    <div class="faq">
			<?php foreach ( $faq as $row ) : ?>
      <details><summary><?php echo esc_html( trim( $row['q'] ) ); ?></summary><div class="a"><?php foreach ( edc_lines( $row['a'] ) as $paragraph ) : ?><p><?php echo esc_html( $paragraph ); ?></p><?php endforeach; ?></div></details>
			<?php endforeach; ?>
    </div>
		<?php endif; ?>
  </div>
</section>
	<?php endif; ?>

	<?php
	?>
<section class="sec cta-panel-sec">
  <div class="wrap">
    <div class="cta-panel" data-reveal>
      <span class="spark s1" aria-hidden="true">✦</span><span class="spark s2" aria-hidden="true">✦</span>
      <h2><?php echo esc_html( '' !== $cta_heading ? $cta_heading : 'Have a project in mind?' ); ?></h2>
      <p><?php echo esc_html( '' !== $cta_text ? $cta_text : "Tell me what you're working with and where it's stuck. I'll tell you how I'd approach it." ); ?></p>
      <div class="ctas">
		<?php
		$has_modal = edc_should_show_section( 'show_contact_modal' );
		$button    = edc_opt( 'nav_cta_label', 'Start a project' );
		if ( $contact_url || $has_modal ) :
			?>
        <a class="btn btn-primary<?php echo $has_modal ? ' js-open-contact' : ''; ?>" href="<?php echo esc_url( $contact_url ? $contact_url : home_url( '/' ) ); ?>" data-ga-event="cta_start_project" data-ga-label="<?php echo esc_attr( 'Services ' . $button ); ?>"><?php echo esc_html( $button ); ?> <span class="arr" aria-hidden="true">→</span></a>
		<?php endif; ?>
		<?php if ( $work_url ) : ?>
        <a class="btn btn-ghost" href="<?php echo esc_url( $work_url ); ?>">See my work</a>
		<?php endif; ?>
      </div>
    </div>
  </div>
</section>
	<?php
endwhile;
?>
</main>
<?php
get_footer();
