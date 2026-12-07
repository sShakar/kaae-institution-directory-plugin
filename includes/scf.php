<?php
/**
 * Secure Custom Fields (SCF) integration.
 *
 * The "Institution Details" field group lives in acf-json/ as a JSON file.
 * SCF loads it from there automatically (Local JSON), so the fields exist on
 * any site where this plugin and SCF are active, without importing anything.
 * Edits made to the group in the dashboard are saved back to the same file.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const KAAE_ID_FIELD_GROUP = 'group_kaae_institution_details';

function kaae_id_scf_is_active() {
	return function_exists( 'acf_get_field_groups' ) && function_exists( 'get_field' );
}

function kaae_id_scf_json_path() {
	return KAAE_ID_PATH . 'acf-json';
}

function kaae_id_scf_load_json( $paths ) {
	$paths[] = kaae_id_scf_json_path();
	return $paths;
}
add_filter( 'acf/settings/load_json', 'kaae_id_scf_load_json' );

function kaae_id_scf_save_json( $paths, $post ) {
	if ( isset( $post['key'] ) && KAAE_ID_FIELD_GROUP === $post['key'] ) {
		return array( kaae_id_scf_json_path() );
	}
	return $paths;
}
add_filter( 'acf/json/save_paths', 'kaae_id_scf_save_json', 10, 2 );

function kaae_id_validate_acronym( $valid, $value ) {
	if ( true !== $valid || '' === $value ) {
		return $valid;
	}
	if ( ! preg_match( '/^[A-Za-z][A-Za-z0-9&\-]{1,14}$/', $value ) ) {
		return __( 'Use 2–15 characters: letters, numbers, "&" or "-", starting with a letter (for example AUK).', 'kaae-institution-directory' );
	}
	return $valid;
}
add_filter( 'acf/validate_value/name=institution_acronym', 'kaae_id_validate_acronym', 10, 2 );

function kaae_id_scf_missing_notice() {
	if ( kaae_id_scf_is_active() || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	printf(
		'<div class="notice notice-warning"><p>%s</p></div>',
		esc_html__( 'KAAE Institution Directory needs the Secure Custom Fields plugin to edit institution details. The directory still shows saved records, but the Institution Details fields will not appear until Secure Custom Fields is installed and active.', 'kaae-institution-directory' )
	);
}
add_action( 'admin_notices', 'kaae_id_scf_missing_notice' );
