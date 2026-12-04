<?php
/**
 * Selected work card updates (Nov 2026): Seppeltsfield screenshot at the card ratio,
 * Stanno's live site and screenshot, and Maria Nicola's reworded role and summary.
 *
 *   wp eval-file docs/redesign/tools/update-cards.php
 *
 * @package elisa-dela-cruz
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit( "Run with: wp eval-file docs/redesign/tools/update-cards.php\n" );
}
if ( ! function_exists( 'update_field' ) ) {
	WP_CLI::error( 'ACF must be active.' );
}
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

/** Import a screenshot once (matched by file name), then reuse it. */
$img = function ( $file, $alt, $parent ) {
	$found = get_posts( array(
		'post_type'      => 'attachment',
		'post_status'    => 'inherit',
		'meta_key'       => '_edc_seed_source',
		'meta_value'     => $file,
		'posts_per_page' => 1,
		'fields'         => 'ids',
	) );
	if ( $found ) {
		$id = (int) $found[0];
	} else {
		$path = realpath( __DIR__ . '/../reference/prototype/assets/shots/' . $file );
		if ( ! $path ) {
			WP_CLI::error( "Screenshot not found: {$file}" );
		}
		$tmp = wp_tempnam( $file );
		copy( $path, $tmp );
		$id = media_handle_sideload( array( 'name' => $file, 'tmp_name' => $tmp ), $parent );
		if ( is_wp_error( $id ) ) {
			WP_CLI::error( $id->get_error_message() );
		}
		update_post_meta( $id, '_edc_seed_source', $file );
		WP_CLI::log( "Imported image #{$id}: {$file}" );
	}
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	return (int) $id;
};

$keys = array();
foreach ( (array) acf_get_fields( 'group_edc_project_fields' ) as $field ) {
	$keys[ $field['name'] ] = $field['key'];
}

$update = function ( $slug, $values ) use ( $keys ) {
	$project = get_page_by_path( $slug, OBJECT, 'project' );
	if ( ! $project ) {
		WP_CLI::warning( "No project {$slug}" );
		return;
	}
	foreach ( $values( (int) $project->ID ) as $name => $value ) {
		if ( ! isset( $keys[ $name ] ) ) {
			WP_CLI::warning( "No field {$name}" );
			continue;
		}
		update_field( $keys[ $name ], $value, (int) $project->ID );
		WP_CLI::log( "{$slug}: updated {$name}" );
	}
};

$update( 'seppeltsfield', function ( $id ) use ( $img ) {
	return array(
		'screenshot' => $img( 'seppeltsfield-live-2.jpg', 'Seppeltsfield homepage, designed and built on Shopify', $id ),
	);
} );

$update( 'stanno', function ( $id ) use ( $img ) {
	return array(
		'region'        => 'Australia',
		'visual_mode'   => 'screenshot',
		'screenshot'    => $img( 'stanno-live.jpg', 'Stanno Australia homepage', $id ),
		'browser_label' => 'stannoaustralia.com.au',
		'live_url'      => 'https://stannoaustralia.com.au/',
	);
} );

$update( 'maria-nicola', function () {
	return array(
		'role'    => 'Product management & website care',
		'summary' => "Product management and website care for an Australian jewellery brand's Shopify store: adding and updating products, editing product photos, ongoing maintenance and site optimisation.",
	);
} );

if ( function_exists( 'edc_page_cache_purge' ) ) {
	edc_page_cache_purge();
}
WP_CLI::success( 'Cards updated.' );
