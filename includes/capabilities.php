<?php
/**
 * Custom capabilities for institution records.
 *
 * The post type uses its own capability names (edit_kaae_institutions, ...)
 * instead of the normal post ones, so only roles that are given these
 * capabilities can manage institutions. Administrators and Editors get them;
 * Authors, Contributors and Subscribers do not.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function kaae_id_capabilities() {
	return array(
		'edit_kaae_institutions',
		'edit_others_kaae_institutions',
		'edit_published_kaae_institutions',
		'edit_private_kaae_institutions',
		'publish_kaae_institutions',
		'read_private_kaae_institutions',
		'delete_kaae_institutions',
		'delete_others_kaae_institutions',
		'delete_published_kaae_institutions',
		'delete_private_kaae_institutions',
	);
}

function kaae_id_managing_roles() {
	return apply_filters( 'kaae_id_managing_roles', array( 'administrator', 'editor' ) );
}

function kaae_id_add_capabilities() {
	foreach ( kaae_id_managing_roles() as $role_name ) {
		$role = get_role( $role_name );
		if ( ! $role ) {
			continue;
		}
		foreach ( kaae_id_capabilities() as $cap ) {
			$role->add_cap( $cap );
		}
	}
}

function kaae_id_remove_capabilities() {
	foreach ( wp_roles()->role_objects as $role ) {
		foreach ( kaae_id_capabilities() as $cap ) {
			$role->remove_cap( $cap );
		}
	}
}
