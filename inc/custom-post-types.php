<?php
/**
 * Custom Post Types
 *
 * @package RawazPortfolio
 * @since 1.0.0
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Portfolio Custom Post Type
 */
function rawaz_register_portfolio_cpt() {
	$labels = array(
		'name'                  => _x( 'Portfolio Cases', 'Post Type General Name', 'rawaz-portfolio' ),
		'singular_name'         => _x( 'Portfolio Case', 'Post Type Singular Name', 'rawaz-portfolio' ),
		'menu_name'             => __( 'Portfolio', 'rawaz-portfolio' ),
		'name_admin_bar'        => __( 'Portfolio Case', 'rawaz-portfolio' ),
		'archives'              => __( 'Portfolio Archives', 'rawaz-portfolio' ),
		'attributes'            => __( 'Portfolio Attributes', 'rawaz-portfolio' ),
		'parent_item_colon'     => __( 'Parent Portfolio Case:', 'rawaz-portfolio' ),
		'all_items'             => __( 'All Portfolio Cases', 'rawaz-portfolio' ),
		'add_new_item'          => __( 'Add New Portfolio Case', 'rawaz-portfolio' ),
		'add_new'               => __( 'Add New', 'rawaz-portfolio' ),
		'new_item'              => __( 'New Portfolio Case', 'rawaz-portfolio' ),
		'edit_item'             => __( 'Edit Portfolio Case', 'rawaz-portfolio' ),
		'update_item'           => __( 'Update Portfolio Case', 'rawaz-portfolio' ),
		'view_item'             => __( 'View Portfolio Case', 'rawaz-portfolio' ),
		'view_items'            => __( 'View Portfolio Cases', 'rawaz-portfolio' ),
		'search_items'          => __( 'Search Portfolio Case', 'rawaz-portfolio' ),
		'not_found'             => __( 'Not found', 'rawaz-portfolio' ),
		'not_found_in_trash'    => __( 'Not found in Trash', 'rawaz-portfolio' ),
		'featured_image'        => __( 'Featured Image', 'rawaz-portfolio' ),
		'set_featured_image'    => __( 'Set featured image', 'rawaz-portfolio' ),
		'remove_featured_image' => __( 'Remove featured image', 'rawaz-portfolio' ),
		'use_featured_image'    => __( 'Use as featured image', 'rawaz-portfolio' ),
		'insert_into_item'      => __( 'Insert into portfolio case', 'rawaz-portfolio' ),
		'uploaded_to_this_item' => __( 'Uploaded to this portfolio case', 'rawaz-portfolio' ),
		'items_list'            => __( 'Portfolio cases list', 'rawaz-portfolio' ),
		'items_list_navigation' => __( 'Portfolio cases list navigation', 'rawaz-portfolio' ),
	);

	$args = array(
		'label'                 => __( 'Portfolio Case', 'rawaz-portfolio' ),
		'description'           => __( 'Portfolio cases to display in iframe/modal', 'rawaz-portfolio' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 20,
		'menu_icon'             => 'dashicons-portfolio',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'post',
		'show_in_rest'          => true,
		'rewrite'               => array( 'slug' => 'portfolio' ),
	);

	register_post_type( 'portfolio', $args );
}
add_action( 'init', 'rawaz_register_portfolio_cpt', 0 );

/**
 * Add Portfolio Meta Boxes
 */
function rawaz_add_portfolio_meta_boxes() {
	add_meta_box(
		'rawaz_portfolio_details',
		__( 'Portfolio Case Details', 'rawaz-portfolio' ),
		'rawaz_portfolio_meta_box_callback',
		'portfolio',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'rawaz_add_portfolio_meta_boxes' );

/**
 * Portfolio Meta Box Callback
 */
function rawaz_portfolio_meta_box_callback( $post ) {
	// Add nonce for security
	wp_nonce_field( 'rawaz_portfolio_meta_box', 'rawaz_portfolio_meta_box_nonce' );

	// Get existing values
	$case_url    = get_post_meta( $post->ID, '_rawaz_case_url', true );
	$client_name = get_post_meta( $post->ID, '_rawaz_client_name', true );
	$project_type = get_post_meta( $post->ID, '_rawaz_project_type', true );
	$tech_stack  = get_post_meta( $post->ID, '_rawaz_tech_stack', true );
	$project_year = get_post_meta( $post->ID, '_rawaz_project_year', true );

	?>
	<table class="form-table">
		<tr>
			<th><label for="rawaz_case_url"><?php _e( 'Case URL', 'rawaz-portfolio' ); ?></label></th>
			<td>
				<input type="url" id="rawaz_case_url" name="rawaz_case_url" value="<?php echo esc_attr( $case_url ); ?>" class="regular-text" />
				<p class="description"><?php _e( 'The live website URL to display in iframe/modal', 'rawaz-portfolio' ); ?></p>
			</td>
		</tr>
		<tr>
			<th><label for="rawaz_client_name"><?php _e( 'Client Name', 'rawaz-portfolio' ); ?></label></th>
			<td>
				<input type="text" id="rawaz_client_name" name="rawaz_client_name" value="<?php echo esc_attr( $client_name ); ?>" class="regular-text" />
			</td>
		</tr>
		<tr>
			<th><label for="rawaz_project_type"><?php _e( 'Project Type', 'rawaz-portfolio' ); ?></label></th>
			<td>
				<select id="rawaz_project_type" name="rawaz_project_type">
					<option value=""><?php _e( 'Select project type', 'rawaz-portfolio' ); ?></option>
					<option value="ny-webbplats" <?php selected( $project_type, 'ny-webbplats' ); ?>><?php _e( 'Ny webbplats', 'rawaz-portfolio' ); ?></option>
					<option value="ombyggnad" <?php selected( $project_type, 'ombyggnad' ); ?>><?php _e( 'Ombyggnad', 'rawaz-portfolio' ); ?></option>
					<option value="underhall" <?php selected( $project_type, 'underhall' ); ?>><?php _e( 'Underhåll', 'rawaz-portfolio' ); ?></option>
				</select>
			</td>
		</tr>
		<tr>
			<th><label for="rawaz_tech_stack"><?php _e( 'Tech Stack', 'rawaz-portfolio' ); ?></label></th>
			<td>
				<input type="text" id="rawaz_tech_stack" name="rawaz_tech_stack" value="<?php echo esc_attr( $tech_stack ); ?>" class="regular-text" />
				<p class="description"><?php _e( 'Technologies used (e.g., WordPress, React, PHP)', 'rawaz-portfolio' ); ?></p>
			</td>
		</tr>
		<tr>
			<th><label for="rawaz_project_year"><?php _e( 'Project Year', 'rawaz-portfolio' ); ?></label></th>
			<td>
				<input type="number" id="rawaz_project_year" name="rawaz_project_year" value="<?php echo esc_attr( $project_year ); ?>" min="2000" max="<?php echo date( 'Y' ); ?>" class="small-text" />
			</td>
		</tr>
	</table>
	<?php
}

/**
 * Save Portfolio Meta Box Data
 */
function rawaz_save_portfolio_meta_box( $post_id ) {
	// Check if nonce is set
	if ( ! isset( $_POST['rawaz_portfolio_meta_box_nonce'] ) ) {
		return;
	}

	// Verify nonce
	if ( ! wp_verify_nonce( $_POST['rawaz_portfolio_meta_box_nonce'], 'rawaz_portfolio_meta_box' ) ) {
		return;
	}

	// Check if autosave
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	// Check user permissions
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	// Save meta fields
	$fields = array(
		'rawaz_case_url'    => 'sanitize_url',
		'rawaz_client_name' => 'sanitize_text_field',
		'rawaz_project_type' => 'sanitize_text_field',
		'rawaz_tech_stack' => 'sanitize_text_field',
		'rawaz_project_year' => 'absint',
	);

	foreach ( $fields as $field => $sanitize_callback ) {
		if ( isset( $_POST[ $field ] ) ) {
			$value = call_user_func( $sanitize_callback, $_POST[ $field ] );
			update_post_meta( $post_id, '_' . $field, $value );
		} else {
			delete_post_meta( $post_id, '_' . $field );
		}
	}
}
add_action( 'save_post_portfolio', 'rawaz_save_portfolio_meta_box' );

