<?php
/**
 * Add The Win Care LLC (thewincare.com, Nov 2026) to Selected work, second after
 * Seppeltsfield. Safe to run again: it updates the same project.
 *
 *   wp eval-file docs/redesign/tools/add-wincare.php
 *
 * @package elisa-dela-cruz
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit( "Run with: wp eval-file docs/redesign/tools/add-wincare.php\n" );
}
if ( ! function_exists( 'update_field' ) ) {
	WP_CLI::error( 'ACF must be active.' );
}
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$slug    = 'the-win-care';
$project = get_page_by_path( $slug, OBJECT, 'project' );
if ( $project ) {
	$id = (int) $project->ID;
	WP_CLI::log( "Updating project #{$id}" );
} else {
	$id = wp_insert_post( array(
		'post_type'   => 'project',
		'post_status' => 'publish',
		'post_title'  => 'The Win Care LLC',
		'post_name'   => $slug,
	), true );
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $id->get_error_message() );
	}
	WP_CLI::log( "Created project #{$id}" );
}
// Second in Selected work, after Seppeltsfield (1); the rest start at 9.
wp_update_post( array( 'ID' => $id, 'menu_order' => 2 ) );

$term_ids = function ( $taxonomy, $slugs ) {
	$ids = array();
	foreach ( $slugs as $s ) {
		$t = get_term_by( 'slug', $s, $taxonomy );
		if ( $t ) {
			$ids[] = (int) $t->term_id;
		} else {
			WP_CLI::warning( "No {$taxonomy} term {$s}" );
		}
	}
	return $ids;
};
$kinds     = $term_ids( 'project_type', array( 'built' ) );
$platforms = $term_ids( 'project_platform', array( 'wordpress' ) );
wp_set_object_terms( $id, $kinds, 'project_type' );
wp_set_object_terms( $id, $platforms, 'project_platform' );

/* Screenshot of the live homepage, imported once. */
$file  = 'wincare-live.jpg';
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
update_post_meta( $image, '_wp_attachment_image_alt', 'The Win Care LLC homepage, a custom WordPress build' );

$keys = array();
foreach ( (array) acf_get_fields( 'group_edc_project_fields' ) as $field ) {
	$keys[ $field['name'] ] = $field['key'];
}
$values = array(
	'project_kind'        => $kinds,
	'project_platforms'   => $platforms,
	'tier'                => 'selected',
	'client_display_name' => 'The Win Care LLC',
	'industry_badge'      => 'Home care',
	'region'              => 'Florida, US',
	'role'                => 'Full development',
	'summary'             => 'Full development for a licensed in-home care agency serving Sarasota and Manatee Counties, Florida: a custom WordPress theme, pages for five kinds of care, a free-consultation request form and click-to-call throughout.',
	'chips'               => array( array( 'label' => 'Live' ), array( 'label' => 'Custom theme' ) ),
	'card_span'           => 'auto',
	'visual_mode'         => 'screenshot',
	'screenshot'          => $image,
	'browser_label'       => 'thewincare.com',
	'live_url'            => 'https://thewincare.com/',
);
foreach ( $values as $name => $value ) {
	if ( ! isset( $keys[ $name ] ) ) {
		WP_CLI::warning( "No field {$name}" );
		continue;
	}
	update_field( $keys[ $name ], $value, $id );
	WP_CLI::log( "Updated {$name}" );
}

if ( function_exists( 'edc_page_cache_purge' ) ) {
	edc_page_cache_purge();
}
WP_CLI::success( "The Win Care LLC (#{$id}) is in Selected work." );
