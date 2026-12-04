<?php
/**
 * Services page (theme 1.12.0): chip labels and general link labels for each
 * engagement, plus the new "connect" row (HubSpot and Klaviyo) after Custom builds.
 * Existing rows keep their wording. Safe to run again. Run acf-sync.php first.
 *
 *   wp eval-file docs/redesign/tools/update-services-rows.php
 *
 * @package elisa-dela-cruz
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit( "Run with: wp eval-file docs/redesign/tools/update-services-rows.php\n" );
}
if ( ! function_exists( 'update_field' ) ) {
	WP_CLI::error( 'ACF must be active.' );
}

$pages = get_posts( array(
	'post_type'      => 'page',
	'post_status'    => 'publish',
	'meta_key'       => '_wp_page_template',
	'meta_value'     => 'page-templates/services.php',
	'posts_per_page' => 1,
	'fields'         => 'ids',
) );
if ( ! $pages ) {
	WP_CLI::error( 'No published page uses the Services template.' );
}
$page = (int) $pages[0];

// Labels describe the work; they follow the order of each row's Related projects, by slug.
$extra = array(
	'move'   => array(
		'chip'   => 'Move to Shopify',
		'labels' => array(
			'boat-ocraigo'           => 'Winery with wine club',
			'enerco'                 => 'US manufacturer, 100+ SKUs',
			'grand-teton-collection' => 'WooCommerce to Shopify',
			'frankland-estate'       => 'VinCreative to Shopify',
		),
	),
	'build'  => array(
		'chip'   => 'Custom builds',
		'labels' => array(
			'winehub'         => 'Wine club platform site',
			'perkrunner'      => 'Loyalty app site',
			'flat-stacks'     => 'B2B ordering',
			'suubee-premium'  => 'Live market data API',
		),
	),
	'rescue' => array(
		'chip'   => 'Fix and speed up',
		'labels' => array( '66-site-performance' => 'Agency portfolio, 66 sites' ),
	),
	'care'   => array(
		'chip'   => 'Look after',
		'labels' => array(
			'maria-nicola'        => 'Jewellery store care',
			'capability-partners' => 'Consultancy, since 2020',
		),
	),
);

$connect = array(
	'key'            => 'connect',
	'title'          => 'Wired into your marketing tools',
	'chip'           => 'Marketing tools',
	'who'            => 'Teams whose marketing runs on HubSpot or Klaviyo, and who need the website to feed it instead of working around it.',
	'included'       => "Website forms that send leads straight into HubSpot\nKlaviyo signup forms and Shopify customer sync\nTracking set up so you can see which pages convert",
	'process'        => 'I build the site and connect it to the tools you already use, then test that every form, signup and order lands in the right place.',
	'related'        => array(),
	'related_labels' => '',
);

$rows = (array) get_field( 'services_engagements', $page, false );
// Unformatted rows are keyed by field key; map them to names.
$names = array();
foreach ( (array) acf_get_fields( 'group_edc_page_services' ) as $field ) {
	if ( 'services_engagements' === $field['name'] ) {
		foreach ( $field['sub_fields'] as $sub ) {
			$names[ $sub['key'] ] = $sub['name'];
		}
	}
}
if ( ! isset( $names['field_edc_s_eng_chip'], $names['field_edc_s_eng_rel_lbl'] ) ) {
	WP_CLI::error( 'New Services fields missing: run acf-sync.php first.' );
}

$out = array();
foreach ( $rows as $raw ) {
	$row = array();
	foreach ( (array) $raw as $k => $v ) {
		$row[ isset( $names[ $k ] ) ? $names[ $k ] : $k ] = $v;
	}
	$key = isset( $row['key'] ) ? $row['key'] : '';
	if ( 'connect' === $key ) {
		continue; // Re-added below with the current wording.
	}
	if ( isset( $extra[ $key ] ) ) {
		$row['chip'] = $extra[ $key ]['chip'];
		$labels      = array();
		foreach ( (array) ( isset( $row['related'] ) ? $row['related'] : array() ) as $rel ) {
			$slug     = get_post_field( 'post_name', (int) $rel );
			$labels[] = isset( $extra[ $key ]['labels'][ $slug ] ) ? $extra[ $key ]['labels'][ $slug ] : '';
			if ( ! isset( $extra[ $key ]['labels'][ $slug ] ) ) {
				WP_CLI::warning( "No label for {$slug} in {$key}; it shows the project name." );
			}
		}
		$row['related_labels'] = implode( "\n", $labels );
	}
	$out[] = $row;
	if ( 'build' === $key ) {
		$out[] = $connect;
	}
}
if ( ! in_array( 'connect', wp_list_pluck( $out, 'key' ), true ) ) {
	$out[] = $connect;
}

update_field( 'services_engagements', $out, $page );
foreach ( $out as $row ) {
	WP_CLI::log( sprintf( '%-8s %s', $row['key'], isset( $row['related_labels'] ) ? str_replace( "\n", ' | ', $row['related_labels'] ) : '' ) );
}

if ( function_exists( 'edc_page_cache_purge' ) ) {
	edc_page_cache_purge();
}
WP_CLI::success( "Services page #{$page} updated." );
