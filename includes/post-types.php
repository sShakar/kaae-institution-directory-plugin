<?php
/**
 * Registers the kaae_institution post type and the Institution Type taxonomy.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function kaae_id_register_post_type() {
	$labels = array(
		'name'               => __( 'Institutions', 'kaae-institution-directory' ),
		'singular_name'      => __( 'Institution', 'kaae-institution-directory' ),
		'menu_name'          => __( 'Institutions', 'kaae-institution-directory' ),
		'add_new'            => __( 'Add Institution', 'kaae-institution-directory' ),
		'add_new_item'       => __( 'Add New Institution', 'kaae-institution-directory' ),
		'edit_item'          => __( 'Edit Institution', 'kaae-institution-directory' ),
		'new_item'           => __( 'New Institution', 'kaae-institution-directory' ),
		'view_item'          => __( 'View Institution', 'kaae-institution-directory' ),
		'view_items'         => __( 'View Institutions', 'kaae-institution-directory' ),
		'search_items'       => __( 'Search Institutions', 'kaae-institution-directory' ),
		'not_found'          => __( 'No institutions found.', 'kaae-institution-directory' ),
		'not_found_in_trash' => __( 'No institutions found in Trash.', 'kaae-institution-directory' ),
		'all_items'          => __( 'All Institutions', 'kaae-institution-directory' ),
		'item_published'     => __( 'Institution published.', 'kaae-institution-directory' ),
		'item_updated'       => __( 'Institution updated.', 'kaae-institution-directory' ),
	);

	register_post_type(
		'kaae_institution',
		array(
			'labels'          => $labels,
			'description'     => __( 'Institutions listed in the KAAE directory.', 'kaae-institution-directory' ),
			'public'          => true,
			'show_in_rest'    => true,
			'menu_icon'       => 'dashicons-building',
			'menu_position'   => 20,
			'supports'        => array( 'title', 'editor', 'revisions' ),
			'has_archive'     => false,
			'rewrite'         => array( 'slug' => 'institution', 'with_front' => false ),
			'capability_type' => array( 'kaae_institution', 'kaae_institutions' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'kaae_id_register_post_type' );

function kaae_id_register_taxonomy() {
	$labels = array(
		'name'          => __( 'Institution Types', 'kaae-institution-directory' ),
		'singular_name' => __( 'Institution Type', 'kaae-institution-directory' ),
		'menu_name'     => __( 'Institution Types', 'kaae-institution-directory' ),
		'all_items'     => __( 'All Institution Types', 'kaae-institution-directory' ),
		'edit_item'     => __( 'Edit Institution Type', 'kaae-institution-directory' ),
		'add_new_item'  => __( 'Add New Institution Type', 'kaae-institution-directory' ),
		'new_item_name' => __( 'New Institution Type Name', 'kaae-institution-directory' ),
		'search_items'  => __( 'Search Institution Types', 'kaae-institution-directory' ),
		'not_found'     => __( 'No institution types found.', 'kaae-institution-directory' ),
	);

	register_taxonomy(
		'kaae_institution_type',
		'kaae_institution',
		array(
			'labels'            => $labels,
			'hierarchical'      => true,
			'public'            => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'institution-type', 'with_front' => false ),
			'capabilities'      => array(
				'manage_terms' => 'manage_categories',
				'edit_terms'   => 'manage_categories',
				'delete_terms' => 'manage_categories',
				'assign_terms' => 'edit_kaae_institutions',
			),
		)
	);
}
add_action( 'init', 'kaae_id_register_taxonomy' );
