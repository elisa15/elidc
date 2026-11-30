<?php
/**
 * Add three client reviews (2012 and 2019 freelance work) to the homepage
 * testimonials, after Rachel S. and Christopher Sorini. Quotes are the clients'
 * exact words; … marks a cut. Safe to run again.
 *
 *   wp eval-file docs/redesign/tools/add-client-reviews.php
 *
 * @package elisa-dela-cruz
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit( "Run with: wp eval-file docs/redesign/tools/add-client-reviews.php\n" );
}
if ( ! function_exists( 'update_field' ) ) {
	WP_CLI::error( 'ACF must be active.' );
}

$reviews = array(
	'josh-p' => array(
		'title'  => 'Josh P. – WordPress menu fix (2019)',
		'fields' => array(
			'quote'        => 'Elisa works fast and did a great job fixing our site issues.',
			'person_name'  => 'Josh P.',
			'person_role'  => 'WordPress bug fix',
			'company'      => 'Gold Coast, Australia',
		),
	),
	'caringbah-client' => array(
		'title'  => 'Client in Caringbah – custom rating system (2012)',
		'fields' => array(
			'quote'        => 'Great to work with, Elisa is efficient and a good communicator, looking forward to our next job together.',
			'person_name'  => 'Website owner',
			'person_role'  => 'Custom WordPress plugin, PHP and WHMCS',
			'company'      => 'Caringbah, Australia',
		),
	),
	'mark-d' => array(
		'title'  => 'Mark D. – photo retouching (2012)',
		'fields' => array(
			// Cut after "high level"; the rest of the sentence is about turnaround.
			'quote'        => 'The work was done to a high level…',
			'person_name'  => 'Mark D.',
			'person_role'  => 'Photo retouching and colour correction',
			'company'      => 'Photography studio, Austin, US',
		),
	),
);

$keys = array();
foreach ( (array) acf_get_fields( 'group_edc_testimonial_fields' ) as $field ) {
	$keys[ $field['name'] ] = $field['key'];
}

$ids = array();
foreach ( $reviews as $slug => $review ) {
	$post = get_page_by_path( $slug, OBJECT, 'testimonial' );
	if ( $post ) {
		$id = (int) $post->ID;
		wp_update_post( array( 'ID' => $id, 'post_title' => $review['title'] ) );
	} else {
		$id = wp_insert_post( array(
			'post_type'   => 'testimonial',
			'post_status' => 'publish',
			'post_title'  => $review['title'],
			'post_name'   => $slug,
		), true );
		if ( is_wp_error( $id ) ) {
			WP_CLI::error( $id->get_error_message() );
		}
	}
	$fields = $review['fields'] + array(
		'quote_short'          => '',
		'relationship'         => 'client',
		'source_url'           => '',
		'permission_confirmed' => 1, // Elisa asked for these on the site, 1 Dec 2026.
	);
	foreach ( $fields as $name => $value ) {
		if ( isset( $keys[ $name ] ) ) {
			update_field( $keys[ $name ], $value, $id );
		} else {
			WP_CLI::warning( "No field {$name}" );
		}
	}
	$ids[] = $id;
	WP_CLI::log( "Testimonial #{$id}: {$review['title']}" );
}

/* Keep the existing ones first, then add the new ones once. */
$current = array_map( 'intval', (array) get_field( 'home_testimonials', 'option', false ) );
$list    = array_values( array_unique( array_merge( array_filter( $current ), $ids ) ) );
update_field( 'home_testimonials', array_slice( $list, 0, 5 ), 'option' );
WP_CLI::log( 'Homepage testimonials: ' . implode( ', ', array_slice( $list, 0, 5 ) ) );

if ( function_exists( 'edc_page_cache_purge' ) ) {
	edc_page_cache_purge();
}
WP_CLI::success( 'Client reviews added.' );
