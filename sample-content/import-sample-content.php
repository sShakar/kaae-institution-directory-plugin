<?php
/**
 * Creates the sample institutions (AUK and CUE) and an "Institution Directory" page.
 *
 * This is NOT part of the plugin: it is a command-line tool for setting up a
 * local test site, and it is left out of the plugin ZIP.
 *
 * Usage (from the WordPress root folder):
 *   php wp-content/plugins/kaae-institution-directory/sample-content/import-sample-content.php
 *   php .../import-sample-content.php rtl-test.json      (adds the RTL test record)
 *   php .../import-sample-content.php --remove rtl-test.json
 *
 * Running it again updates the same records instead of creating duplicates.
 */

if ( 'cli' !== PHP_SAPI ) {
	exit( 'Run this script from the command line.' );
}

$_SERVER['HTTP_HOST']   = $_SERVER['HTTP_HOST'] ?? 'localhost';
$_SERVER['REQUEST_URI'] = $_SERVER['REQUEST_URI'] ?? '/';

require dirname( __DIR__, 4 ) . '/wp-load.php';

$args   = array_slice( $argv, 1 );
$remove = in_array( '--remove', $args, true );
$files  = array_values( array_diff( $args, array( '--remove' ) ) );
$files  = $files ? $files : array( 'institutions.json' );

$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID' ) );
wp_set_current_user( $admins ? (int) $admins[0] : 0 );

foreach ( $files as $file ) {
	$records = json_decode( (string) file_get_contents( __DIR__ . '/' . basename( $file ) ), true );
	if ( ! is_array( $records ) ) {
		fwrite( STDERR, "Could not read $file\n" );
		exit( 1 );
	}

	foreach ( $records as $record ) {
		$existing = get_page_by_path( $record['slug'], OBJECT, 'kaae_institution' );

		if ( $remove ) {
			if ( $existing ) {
				wp_delete_post( $existing->ID, true );
				echo "Removed: {$record['title']}\n";
			}
			continue;
		}

		$post_id = wp_insert_post(
			array(
				'ID'           => $existing ? $existing->ID : 0,
				'post_type'    => 'kaae_institution',
				'post_name'    => $record['slug'],
				'post_title'   => $record['title'],
				'post_content' => $record['content'],
				'post_status'  => $record['status'],
			),
			true
		);

		if ( is_wp_error( $post_id ) ) {
			fwrite( STDERR, $post_id->get_error_message() . "\n" );
			exit( 1 );
		}

		if ( ! empty( $record['type'] ) ) {
			wp_set_object_terms( $post_id, $record['type'], 'kaae_institution_type' );
		}

		foreach ( $record['fields'] as $name => $value ) {
			if ( function_exists( 'update_field' ) ) {
				update_field( 'field_kaae_' . $name, $value, $post_id );
			} elseif ( is_array( $value ) ) {
				// Repeater without SCF: row count + one meta entry per sub field.
				update_post_meta( $post_id, $name, count( $value ) );
				update_post_meta( $post_id, '_' . $name, 'field_kaae_' . $name );
				$sub_keys = array(
					'action_date'        => 'field_kaae_history_date',
					'action_title'       => 'field_kaae_history_title',
					'action_description' => 'field_kaae_history_description',
				);
				foreach ( array_values( $value ) as $i => $row ) {
					foreach ( $row as $sub_name => $sub_value ) {
						update_post_meta( $post_id, "{$name}_{$i}_{$sub_name}", $sub_value );
						update_post_meta( $post_id, "_{$name}_{$i}_{$sub_name}", $sub_keys[ $sub_name ] );
					}
				}
			} else {
				update_post_meta( $post_id, $name, $value );
				update_post_meta( $post_id, '_' . $name, 'field_kaae_' . $name );
			}
		}

		echo ( $existing ? 'Updated: ' : 'Created: ' ) . $record['title'] . ' (ID ' . $post_id . ")\n";
	}
}

if ( ! $remove && ! get_page_by_path( 'institutions' ) ) {
	$page_id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_name'    => 'institutions',
			'post_title'   => 'Institution Directory',
			'post_content' => "<!-- wp:shortcode -->\n[kaae_institution_directory]\n<!-- /wp:shortcode -->",
			'post_status'  => 'publish',
		)
	);
	echo 'Created page: Institution Directory (ID ' . $page_id . ")\n";
}
