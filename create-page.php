<?php
/**
 * Crée (ou met à jour) une page WP pilotée par Elementor à partir d'un export.
 *   wp eval-file create-page.php <json_path> <title> <slug>
 * Page pleine largeur (header/footer Theme Builder conservés).
 */
if ( ! isset( $args ) || count( $args ) < 3 ) { WP_CLI::error( 'Usage: <json_path> <title> <slug>' ); }
$file = $args[0]; $title = $args[1]; $slug = $args[2];
$exp = json_decode( file_get_contents( $file ), true );
if ( ! is_array( $exp ) || empty( $exp['content'] ) ) { WP_CLI::error( 'JSON invalide' ); }

$existing = get_page_by_path( $slug );
if ( $existing ) {
	$pid = $existing->ID;
} else {
	$pid = wp_insert_post( array(
		'post_type'   => 'page',
		'post_status' => 'publish',
		'post_title'  => $title,
		'post_name'   => $slug,
		'post_content'=> '',
	) );
	if ( is_wp_error( $pid ) || ! $pid ) { WP_CLI::error( 'wp_insert_post a échoué' ); }
}

$data = wp_json_encode( $exp['content'] );
update_post_meta( $pid, '_elementor_data', wp_slash( $data ) );
update_post_meta( $pid, '_elementor_edit_mode', 'builder' );
update_post_meta( $pid, '_elementor_version', '3.0.0' );
update_post_meta( $pid, '_wp_page_template', 'elementor_header_footer' );

WP_CLI::success( "Page $pid — " . get_permalink( $pid ) );
