<?php
/**
 * Seppeltsfield is live (Nov 2026): update its Selected work card from "new design"
 * to the live site, with a fresh screenshot, and move it to the front of the list.
 *
 *   wp eval-file docs/redesign/tools/update-seppeltsfield.php
 *
 * @package elisa-dela-cruz
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit( "Run with: wp eval-file docs/redesign/tools/update-seppeltsfield.php\n" );
}
if ( ! function_exists( 'update_field' ) ) {
	WP_CLI::error( 'ACF must be active.' );
}
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$project = get_page_by_path( 'seppeltsfield', OBJECT, 'project' );
if ( ! $project ) {
	WP_CLI::error( 'No project with the slug seppeltsfield.' );
}
$id = (int) $project->ID;

/* Screenshot of the live homepage, imported once. */
$file  = 'seppeltsfield-live.jpg';
$alt   = 'Seppeltsfield homepage, designed and built on Shopify';
$found = get_posts( array(
	'post_type'      => 'attachment',
	'post_status'    => 'inherit',
	'meta_key'       => '_edc_seed_source',
	'meta_value'     => $file,
	'posts_per_page' => 1,
	'fields'         => 'ids',
) );
if ( $found ) {
	$image = (int) $found[0];
} else {
	$path = realpath( __DIR__ . '/../reference/prototype/assets/shots/' . $file );
	if ( ! $path ) {
		WP_CLI::error( "Screenshot not found: {$file}" );
	}
	$tmp = wp_tempnam( $file );
	copy( $path, $tmp );
	$image = media_handle_sideload( array( 'name' => $file, 'tmp_name' => $tmp ), $id );
	if ( is_wp_error( $image ) ) {
		WP_CLI::error( $image->get_error_message() );
	}
	update_post_meta( $image, '_edc_seed_source', $file );
	WP_CLI::log( "Imported image #{$image}: {$file}" );
}
update_post_meta( $image, '_wp_attachment_image_alt', $alt );

/* Field name → key, so values land on the right ACF fields. */
$keys = array();
foreach ( (array) acf_get_fields( 'group_edc_project_fields' ) as $field ) {
	$keys[ $field['name'] ] = $field['key'];
}

$values = array(
	'role'          => 'Shopify design & build',
	'summary'       => "Designed and coded from the ground up on Shopify for one of the Barossa's landmark wine estates, established 1851: a custom theme with six main collections and Centennial as a featured range, collection landing pages, gifting and voucher pages, and a new mega menu.",
	'chips'         => array( array( 'label' => 'Live' ), array( 'label' => 'Custom theme' ) ),
	'screenshot'    => $image,
	'browser_label' => 'seppeltsfield.com.au',
	'live_url'      => 'https://seppeltsfield.com.au/',
);
foreach ( $values as $name => $value ) {
	if ( ! isset( $keys[ $name ] ) ) {
		WP_CLI::warning( "No field {$name}" );
		continue;
	}
	update_field( $keys[ $name ], $value, $id );
	WP_CLI::log( "Updated {$name}" );
}

// First in Selected work (others start at 9).
wp_update_post( array( 'ID' => $id, 'menu_order' => 1 ) );

if ( function_exists( 'edc_page_cache_purge' ) ) {
	edc_page_cache_purge();
}
WP_CLI::success( "Seppeltsfield (#{$id}) now shows the live site." );
