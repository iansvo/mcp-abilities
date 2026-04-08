<?php
/**
 * Plugin Name: MCP Abilities
 * Plugin URI:  https://github.com/iansvo/mcp-abilities
 * Description: Registers content management abilities for MCP clients via the WordPress Abilities API.
 * Version:     1.0.0
 * Author:      Ian Svoboda
 * Author URI:  https://learnwptheme.dev
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires at least: 6.9
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// =============================================================================
// Category registration
// =============================================================================

add_action( 'wp_abilities_api_categories_init', 'mcp_abilities_register_category' );

/**
 * Register the ability category.
 */
function mcp_abilities_register_category() {
	wp_register_ability_category(
		'mcp-abilities',
		array(
			'label'       => 'Content Management',
			'description' => 'Abilities for managing site content via MCP.',
		)
	);
}

// =============================================================================
// Ability registration
// =============================================================================

add_action( 'wp_abilities_api_init', 'mcp_abilities_register_abilities' );

/**
 * Register all content management abilities.
 */
function mcp_abilities_register_abilities() {

	// --- Site Info ---

	wp_register_ability(
		'mcp-abilities/site-info',
		array(
			'category'    => 'mcp-abilities',
			'label'       => 'Site Info',
			'description' => 'Get basic site information: name, URL, WP version, active theme, timezone.',
			'output_schema' => array(
				'type'       => 'object',
				'properties' => array(
					'name'         => array( 'type' => 'string' ),
					'description'  => array( 'type' => 'string' ),
					'url'          => array( 'type' => 'string' ),
					'admin_url'    => array( 'type' => 'string' ),
					'wp_version'   => array( 'type' => 'string' ),
					'php_version'  => array( 'type' => 'string' ),
					'theme'        => array( 'type' => 'string' ),
					'timezone'     => array( 'type' => 'string' ),
					'locale'       => array( 'type' => 'string' ),
					'is_multisite' => array( 'type' => 'boolean' ),
				),
			),
			'permission_callback' => function () {
				return current_user_can( 'read' );
			},
			'execute_callback'    => 'mcp_abilities_site_info',
			'meta' => array(
				'show_in_rest' => true,
				'mcp'          => array( 'public' => true ),
			),
		)
	);

	// --- Posts ---

	wp_register_ability(
		'mcp-abilities/list-posts',
		array(
			'category'    => 'mcp-abilities',
			'label'       => 'List Posts',
			'description' => 'List posts with optional filtering by status, type, and search term.',
			'input_schema' => array(
				'type'       => 'object',
				'properties' => array(
					'post_type'   => array(
						'type'        => 'string',
						'default'     => 'post',
						'description' => 'Post type slug.',
					),
					'post_status' => array(
						'type'        => 'string',
						'default'     => 'publish',
						'description' => 'Post status.',
					),
					'search'      => array(
						'type'        => 'string',
						'default'     => '',
						'description' => 'Search term.',
					),
					'per_page'    => array(
						'type'        => 'integer',
						'default'     => 20,
						'description' => 'Number of results.',
					),
					'page'        => array(
						'type'        => 'integer',
						'default'     => 1,
						'description' => 'Page number.',
					),
					'orderby'     => array(
						'type'        => 'string',
						'default'     => 'date',
						'description' => 'Sort field (date, title, modified, ID, author, rand).',
					),
					'order'       => array(
						'type'        => 'string',
						'default'     => 'DESC',
						'description' => 'Sort direction (ASC or DESC).',
					),
					'author'      => array(
						'type'        => 'integer',
						'description' => 'Filter by author user ID.',
					),
				),
			),
			'output_schema' => array(
				'type'       => 'object',
				'properties' => array(
					'posts'       => array( 'type' => 'array' ),
					'total'       => array( 'type' => 'integer' ),
					'total_pages' => array( 'type' => 'integer' ),
				),
			),
			'permission_callback' => function () {
				return current_user_can( 'read' );
			},
			'execute_callback'    => 'mcp_abilities_list_posts',
			'meta' => array(
				'show_in_rest' => true,
				'mcp'          => array( 'public' => true ),
			),
		)
	);

	wp_register_ability(
		'mcp-abilities/get-post',
		array(
			'category'    => 'mcp-abilities',
			'label'       => 'Get Post',
			'description' => 'Get a single post by ID, including its content and meta.',
			'input_schema' => array(
				'type'       => 'object',
				'properties' => array(
					'id' => array(
						'type'        => 'integer',
						'description' => 'Post ID.',
					),
				),
				'required' => array( 'id' ),
			),
			'output_schema' => array(
				'type'       => 'object',
				'properties' => array(
					'id'        => array( 'type' => 'integer' ),
					'title'     => array( 'type' => 'string' ),
					'content'   => array( 'type' => 'string' ),
					'excerpt'   => array( 'type' => 'string' ),
					'status'    => array( 'type' => 'string' ),
					'type'      => array( 'type' => 'string' ),
					'date'      => array( 'type' => 'string' ),
					'modified'  => array( 'type' => 'string' ),
					'slug'      => array( 'type' => 'string' ),
					'author'    => array( 'type' => 'string' ),
					'permalink' => array( 'type' => 'string' ),
					'meta'      => array( 'type' => 'object' ),
				),
			),
			'permission_callback' => function () {
				return current_user_can( 'read' );
			},
			'execute_callback'    => 'mcp_abilities_get_post',
			'meta' => array(
				'show_in_rest' => true,
				'mcp'          => array( 'public' => true ),
			),
		)
	);

	wp_register_ability(
		'mcp-abilities/create-post',
		array(
			'category'    => 'mcp-abilities',
			'label'       => 'Create Post',
			'description' => 'Create a new post or page.',
			'input_schema' => array(
				'type'       => 'object',
				'properties' => array(
					'title'       => array(
						'type'        => 'string',
						'description' => 'Post title.',
					),
					'content'     => array(
						'type'        => 'string',
						'default'     => '',
						'description' => 'Post content (HTML or block markup).',
					),
					'post_type'   => array(
						'type'        => 'string',
						'default'     => 'post',
						'description' => 'Post type slug.',
					),
					'post_status' => array(
						'type'        => 'string',
						'default'     => 'draft',
						'description' => 'Post status.',
					),
					'excerpt'     => array(
						'type'        => 'string',
						'default'     => '',
						'description' => 'Post excerpt.',
					),
					'slug'        => array(
						'type'        => 'string',
						'description' => 'Post slug.',
					),
					'author'      => array(
						'type'        => 'integer',
						'description' => 'User ID to assign as post author. Defaults to the authenticated user.',
					),
					'date'        => array(
						'type'        => 'string',
						'description' => 'Post date (Y-m-d H:i:s).',
					),
				),
				'required' => array( 'title' ),
			),
			'output_schema' => array(
				'type'       => 'object',
				'properties' => array(
					'id'        => array( 'type' => 'integer' ),
					'permalink' => array( 'type' => 'string' ),
					'edit_link' => array( 'type' => 'string' ),
				),
			),
			'permission_callback' => function () {
				return current_user_can( 'edit_posts' );
			},
			'execute_callback'    => 'mcp_abilities_create_post',
			'meta' => array(
				'show_in_rest' => true,
				'mcp'          => array( 'public' => true ),
			),
		)
	);

	wp_register_ability(
		'mcp-abilities/update-post',
		array(
			'category'    => 'mcp-abilities',
			'label'       => 'Update Post',
			'description' => 'Update an existing post by ID.',
			'input_schema' => array(
				'type'       => 'object',
				'properties' => array(
					'id'          => array(
						'type'        => 'integer',
						'description' => 'Post ID.',
					),
					'title'       => array(
						'type'        => 'string',
						'description' => 'Post title.',
					),
					'content'     => array(
						'type'        => 'string',
						'description' => 'Post content (HTML or block markup).',
					),
					'excerpt'     => array(
						'type'        => 'string',
						'description' => 'Post excerpt.',
					),
					'post_status' => array(
						'type'        => 'string',
						'description' => 'Post status.',
					),
					'post_type'   => array(
						'type'        => 'string',
						'description' => 'Post type slug.',
					),
					'slug'        => array(
						'type'        => 'string',
						'description' => 'Post slug.',
					),
					'author'      => array(
						'type'        => 'integer',
						'description' => 'User ID to assign as post author.',
					),
					'date'        => array(
						'type'        => 'string',
						'description' => 'Post date (Y-m-d H:i:s).',
					),
				),
				'required' => array( 'id' ),
			),
			'output_schema' => array(
				'type'       => 'object',
				'properties' => array(
					'id'        => array( 'type' => 'integer' ),
					'permalink' => array( 'type' => 'string' ),
				),
			),
			'permission_callback' => function () {
				return current_user_can( 'edit_posts' );
			},
			'execute_callback'    => 'mcp_abilities_update_post',
			'meta' => array(
				'show_in_rest' => true,
				'mcp'          => array( 'public' => true ),
			),
		)
	);

	wp_register_ability(
		'mcp-abilities/delete-post',
		array(
			'category'    => 'mcp-abilities',
			'label'       => 'Delete Post',
			'description' => 'Trash or permanently delete a post by ID.',
			'input_schema' => array(
				'type'       => 'object',
				'properties' => array(
					'id'    => array(
						'type'        => 'integer',
						'description' => 'Post ID.',
					),
					'force' => array(
						'type'        => 'boolean',
						'default'     => false,
						'description' => 'Bypass trash and permanently delete.',
					),
				),
				'required' => array( 'id' ),
			),
			'output_schema' => array(
				'type'       => 'object',
				'properties' => array(
					'id'      => array( 'type' => 'integer' ),
					'deleted' => array( 'type' => 'boolean' ),
					'trashed' => array( 'type' => 'boolean' ),
				),
			),
			'permission_callback' => function () {
				return current_user_can( 'delete_posts' );
			},
			'execute_callback'    => 'mcp_abilities_delete_post',
			'meta' => array(
				'show_in_rest' => true,
				'mcp'          => array( 'public' => true ),
			),
		)
	);
}

// =============================================================================
// Execute callbacks
// =============================================================================

/**
 * Get site info.
 */
function mcp_abilities_site_info() {
	return array(
		'name'         => get_bloginfo( 'name' ),
		'description'  => get_bloginfo( 'description' ),
		'url'          => home_url(),
		'admin_url'    => admin_url(),
		'wp_version'   => get_bloginfo( 'version' ),
		'php_version'  => PHP_VERSION,
		'theme'        => wp_get_theme()->get( 'Name' ),
		'timezone'     => wp_timezone_string(),
		'locale'       => get_locale(),
		'is_multisite' => is_multisite(),
	);
}

/**
 * List posts.
 */
function mcp_abilities_list_posts( $input ) {
	$query_args = array(
		'post_type'      => sanitize_text_field( $input['post_type'] ?? 'post' ),
		'post_status'    => sanitize_text_field( $input['post_status'] ?? 'publish' ),
		's'              => sanitize_text_field( $input['search'] ?? '' ),
		'posts_per_page' => absint( $input['per_page'] ?? 20 ),
		'paged'          => absint( $input['page'] ?? 1 ),
		'orderby'        => sanitize_text_field( $input['orderby'] ?? 'date' ),
		'order'          => sanitize_text_field( $input['order'] ?? 'DESC' ),
	);

	if ( ! empty( $input['author'] ) ) {
		$query_args['author'] = absint( $input['author'] );
	}

	$query = new WP_Query( $query_args );

	$posts = array_map(
		function ( $post ) {
			return array(
				'id'        => $post->ID,
				'title'     => get_the_title( $post ),
				'status'    => $post->post_status,
				'type'      => $post->post_type,
				'date'      => $post->post_date,
				'modified'  => $post->post_modified,
				'slug'      => $post->post_name,
				'author'    => get_the_author_meta( 'display_name', $post->post_author ),
				'permalink' => get_permalink( $post ),
			);
		},
		$query->posts
	);

	return array(
		'posts'       => $posts,
		'total'       => $query->found_posts,
		'total_pages' => $query->max_num_pages,
	);
}

/**
 * Get a single post.
 */
function mcp_abilities_get_post( $input ) {
	$post = get_post( absint( $input['id'] ) );

	if ( ! $post ) {
		return array( 'error' => 'Post not found.' );
	}

	return array(
		'id'        => $post->ID,
		'title'     => get_the_title( $post ),
		'content'   => $post->post_content,
		'excerpt'   => $post->post_excerpt,
		'status'    => $post->post_status,
		'type'      => $post->post_type,
		'date'      => $post->post_date,
		'modified'  => $post->post_modified,
		'slug'      => $post->post_name,
		'author'    => get_the_author_meta( 'display_name', $post->post_author ),
		'permalink' => get_permalink( $post ),
		'meta'      => get_post_meta( $post->ID ),
	);
}

/**
 * Create a post.
 *
 * Content is not sanitized here — wp_insert_post handles sanitization
 * internally and respects the unfiltered_html capability. Applying
 * wp_kses_post in the callback would strip valid HTML even for users
 * who have permission to save it.
 */
function mcp_abilities_create_post( $input ) {
	$post_args = array(
		'post_title'  => sanitize_text_field( $input['title'] ),
		'post_type'   => sanitize_text_field( $input['post_type'] ?? 'post' ),
		'post_status' => sanitize_text_field( $input['post_status'] ?? 'draft' ),
	);

	if ( isset( $input['content'] ) ) {
		$post_args['post_content'] = $input['content'];
	}

	if ( isset( $input['excerpt'] ) ) {
		$post_args['post_excerpt'] = $input['excerpt'];
	}

	if ( isset( $input['slug'] ) ) {
		$post_args['post_name'] = sanitize_title( $input['slug'] );
	}

	if ( isset( $input['author'] ) ) {
		$post_args['post_author'] = absint( $input['author'] );
	}

	if ( isset( $input['date'] ) ) {
		$post_args['post_date'] = sanitize_text_field( $input['date'] );
	}

	$post_id = wp_insert_post( $post_args, true );

	if ( is_wp_error( $post_id ) ) {
		return array( 'error' => $post_id->get_error_message() );
	}

	return array(
		'id'        => $post_id,
		'permalink' => get_permalink( $post_id ),
		'edit_link' => get_edit_post_link( $post_id, 'raw' ) ?? '',
	);
}

/**
 * Update a post.
 *
 * See create_post for notes on content sanitization.
 */
function mcp_abilities_update_post( $input ) {
	$post_args = array( 'ID' => absint( $input['id'] ) );

	if ( isset( $input['title'] ) ) {
		$post_args['post_title'] = sanitize_text_field( $input['title'] );
	}

	if ( isset( $input['content'] ) ) {
		$post_args['post_content'] = $input['content'];
	}

	if ( isset( $input['excerpt'] ) ) {
		$post_args['post_excerpt'] = $input['excerpt'];
	}

	if ( isset( $input['post_status'] ) ) {
		$post_args['post_status'] = sanitize_text_field( $input['post_status'] );
	}

	if ( isset( $input['post_type'] ) ) {
		$post_args['post_type'] = sanitize_text_field( $input['post_type'] );
	}

	if ( isset( $input['slug'] ) ) {
		$post_args['post_name'] = sanitize_title( $input['slug'] );
	}

	if ( isset( $input['author'] ) ) {
		$post_args['post_author'] = absint( $input['author'] );
	}

	if ( isset( $input['date'] ) ) {
		$post_args['post_date'] = sanitize_text_field( $input['date'] );
	}

	$result = wp_update_post( $post_args, true );

	if ( is_wp_error( $result ) ) {
		return array( 'error' => $result->get_error_message() );
	}

	return array(
		'id'        => $result,
		'permalink' => get_permalink( $result ),
	);
}

/**
 * Delete a post.
 */
function mcp_abilities_delete_post( $input ) {
	$post_id = absint( $input['id'] );
	$force   = (bool) ( $input['force'] ?? false );

	$result = wp_delete_post( $post_id, $force );

	if ( ! $result ) {
		return array( 'error' => 'Failed to delete post.' );
	}

	return array(
		'id'      => $post_id,
		'deleted' => true,
		'trashed' => ! $force,
	);
}
