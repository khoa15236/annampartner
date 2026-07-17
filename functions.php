<?php
/**
 * Annam Partners functions and definitions
 *
 * @package Annam_Partners
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/* ==========================================================================
   1. THEME SUPPORT & SETUP
   ========================================================================== */
function annam_theme_setup() {
	// Enable support for Post Thumbnails on posts and pages.
	add_theme_support( 'post-thumbnails' );

	// Document Title tag support
	add_theme_support( 'title-tag' );

	// Support responsive embeds, selective refresh for widgets, and HTML5 markup.
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );

	// Custom Logo Support
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 280,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	// Register Navigation Menus
	register_nav_menus( array(
		'primary' => __( 'Primary Header Menu', 'annam' ),
		'footer'  => __( 'Footer Menu', 'annam' ),
	) );
}
add_action( 'after_setup_theme', 'annam_theme_setup' );

/* ==========================================================================
   1b. NAV WALKER — adds dropdown support (depth 2) to the primary menu
   ========================================================================== */
class Annam_Nav_Walker extends Walker_Nav_Menu {

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '<ul class="sub-menu">';
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</ul>';
	}

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$classes      = empty( $item->classes ) ? array() : (array) $item->classes;
		$has_children = ! empty( $args->has_children );
		$is_current   = in_array( 'current-menu-item', $classes, true ) || in_array( 'current_page_item', $classes, true ) || in_array( 'current-menu-parent', $classes, true );

		$li_classes = array();
		if ( $is_current ) {
			$li_classes[] = 'current-menu-item';
		}
		if ( $has_children ) {
			$li_classes[] = 'has-dropdown';
		}

		$output .= '<li class="' . esc_attr( trim( implode( ' ', $li_classes ) ) ) . '">';
		$output .= '<a href="' . esc_url( $item->url ) . '">' . esc_html( $item->title );
		if ( $has_children ) {
			$output .= '<svg class="dropdown-caret" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>';
		}
		$output .= '</a>';
	}

	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		$output .= '</li>';
	}
}

/* ==========================================================================
   1c. ONE-TIME MIGRATION — groups existing flat menu items into dropdowns
   (Ban lãnh đạo / Quy trình under Giới thiệu, Thành tựu / Thư viện under Dự án)
   so the header stays compact even on sites where the menu already exists.
   ========================================================================== */
function annam_group_primary_menu_items() {
	if ( get_option( 'annam_menu_grouped_v1' ) ) {
		return;
	}

	$locations = get_theme_mod( 'nav_menu_locations' );
	if ( empty( $locations['primary'] ) ) {
		return;
	}

	$menu_id = $locations['primary'];
	$items   = wp_get_nav_menu_items( $menu_id );
	if ( ! $items ) {
		return;
	}

	$by_slug = array();
	foreach ( $items as $item ) {
		if ( 'page' === $item->object && $item->object_id ) {
			$page = get_post( $item->object_id );
			if ( $page ) {
				$by_slug[ $page->post_name ] = $item;
			}
		}
	}

	$groups = array(
		'gioi-thieu' => array( 'lanh-dao', 'quy-trinh' ),
		'du-an'      => array( 'thanh-tuu', 'thu-vien' ),
	);

	foreach ( $groups as $parent_slug => $children ) {
		if ( ! isset( $by_slug[ $parent_slug ] ) ) {
			continue;
		}
		$parent_item = $by_slug[ $parent_slug ];

		foreach ( $children as $child_slug ) {
			if ( ! isset( $by_slug[ $child_slug ] ) ) {
				continue;
			}
			$child = $by_slug[ $child_slug ];

			wp_update_nav_menu_item( $menu_id, $child->ID, array(
				'menu-item-title'     => $child->title,
				'menu-item-object'    => $child->object,
				'menu-item-object-id' => $child->object_id,
				'menu-item-type'      => $child->type,
				'menu-item-status'    => $child->status,
				'menu-item-url'       => $child->url,
				'menu-item-parent-id' => $parent_item->ID,
			) );
		}
	}

	update_option( 'annam_menu_grouped_v1', 1 );
}
add_action( 'init', 'annam_group_primary_menu_items' );

/* ==========================================================================
   2. POLYLANG BILINGUAL STRING REGISTRATION & HELPERS
   ========================================================================== */
function annam_register_polylang_strings() {
	if ( function_exists( 'pll_register_string' ) ) {
		$group = 'Annam Partners';
		pll_register_string( 'From Vision to Value', 'From Vision to Value', $group );
		pll_register_string( 'Annam Partners Description', 'FROM VISION TO VALUE', $group );
		pll_register_string( 'Learn More', 'Learn More', $group );
		pll_register_string( 'Contact Us', 'Contact Us', $group );
		pll_register_string( 'Address', 'Address', $group );
		pll_register_string( 'Phone', 'Phone', $group );
		pll_register_string( 'Email', 'Email', $group );
		pll_register_string( 'Project Details', 'Project Details', $group );
		pll_register_string( 'Project Scale', 'Scale', $group );
		pll_register_string( 'Project Location', 'Location', $group );
		pll_register_string( 'Project Role', 'Role', $group );
		pll_register_string( 'Project Result', 'Result', $group );
		pll_register_string( 'Experience', 'Years of Experience', $group );
		pll_register_string( 'Achievements', 'Key Achievements', $group );
		pll_register_string( 'Board of Directors', 'Board of Directors', $group );
		pll_register_string( 'Our Capability', 'Corporate Capability', $group );
		pll_register_string( 'Our Services', 'Our Services', $group );
		pll_register_string( 'Our Projects', 'Featured Projects', $group );
		pll_register_string( 'Partners & Clients', 'Partners & Clients', $group );
		pll_register_string( 'Contact Info Title', 'Get in Touch', $group );
		pll_register_string( 'Send Message', 'Send Message', $group );
		pll_register_string( 'Overview', 'Overview', $group );
		pll_register_string( 'All Projects', 'All Projects', $group );
	}
}
add_action( 'init', 'annam_register_polylang_strings' );

// Translation helper wrappers
function annam_t( $string ) {
	if ( function_exists( 'pll__' ) ) {
		return pll__( $string );
	}
	return __( $string, 'annam' );
}

function annam_e( $string ) {
	if ( function_exists( 'pll_e' ) ) {
		pll_e( $string );
	} else {
		_e( $string, 'annam' );
	}
}

/* ==========================================================================
   3. ENQUEUE SCRIPTS AND STYLE SHEETS
   ========================================================================== */
function annam_theme_scripts() {
	// Google Fonts
	wp_enqueue_style( 'annam-google-fonts', 'https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700;800&family=Cormorant+Garamond:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap', array(), null );

	// Theme Stylesheet
	wp_enqueue_style( 'annam-theme-style', get_template_directory_uri() . '/css/theme.css', array(), '1.1.0' );

	// Core active scripts
	wp_enqueue_script( 'annam-theme-script', get_template_directory_uri() . '/js/script.js', array(), '1.1.0', true );

	// Check if this is the front page or contact page to load specific settings if any, but we bundle all in script.js
	// Localize script to pass the ajax url or translations if needed
	wp_localize_script( 'annam-theme-script', 'annamParams', array(
		'ajaxurl' => admin_url( 'admin-ajax.php' )
	) );
}
add_action( 'wp_enqueue_scripts', 'annam_theme_scripts' );

/* ==========================================================================
   4. REGISTER CUSTOM POST TYPES
   ========================================================================== */

/**
 * Register post type: du_an (Featured Projects)
 */
function annam_register_cpt_du_an() {
	$labels = array(
		'name'               => _x( 'Projects', 'post type general name', 'annam' ),
		'singular_name'      => _x( 'Project', 'post type singular name', 'annam' ),
		'menu_name'          => _x( 'Projects CPT', 'admin menu', 'annam' ),
		'name_admin_bar'     => _x( 'Project', 'add new on admin bar', 'annam' ),
		'add_new'            => _x( 'Add New', 'project', 'annam' ),
		'add_new_item'       => __( 'Add New Project', 'annam' ),
		'new_item'           => __( 'New Project', 'annam' ),
		'edit_item'          => __( 'Edit Project', 'annam' ),
		'view_item'          => __( 'View Project', 'annam' ),
		'all_items'          => __( 'All Projects', 'annam' ),
		'search_items'       => __( 'Search Projects', 'annam' ),
		'parent_item_colon'  => __( 'Parent Projects:', 'annam' ),
		'not_found'          => __( 'No projects found.', 'annam' ),
		'not_found_in_trash' => __( 'No projects found in Trash.', 'annam' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'du-an' ),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => 6,
		'menu_icon'          => 'dashicons-portfolio',
		'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
	);

	register_post_type( 'du_an', $args );
}
add_action( 'init', 'annam_register_cpt_du_an' );

/**
 * Register post type: lanh_dao (Board Members)
 */
function annam_register_cpt_lanh_dao() {
	$labels = array(
		'name'               => _x( 'Leadership', 'post type general name', 'annam' ),
		'singular_name'      => _x( 'Leader', 'post type singular name', 'annam' ),
		'menu_name'          => _x( 'Leadership CPT', 'admin menu', 'annam' ),
		'name_admin_bar'     => _x( 'Leader', 'add new on admin bar', 'annam' ),
		'add_new'            => _x( 'Add New Member', 'leader', 'annam' ),
		'add_new_item'       => __( 'Add New Member', 'annam' ),
		'new_item'           => __( 'New Member', 'annam' ),
		'edit_item'          => __( 'Edit Member', 'annam' ),
		'view_item'          => __( 'View Member', 'annam' ),
		'all_items'          => __( 'All Members', 'annam' ),
		'search_items'       => __( 'Search Members', 'annam' ),
		'not_found'          => __( 'No leaders found.', 'annam' ),
		'not_found_in_trash' => __( 'No leaders found in Trash.', 'annam' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'ban-lanh-dao' ),
		'capability_type'    => 'post',
		'has_archive'        => false,
		'hierarchical'       => false,
		'menu_position'      => 7,
		'menu_icon'          => 'dashicons-businessman',
		'supports'           => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
	);

	register_post_type( 'lanh_dao', $args );
}
add_action( 'init', 'annam_register_cpt_lanh_dao' );

/**
 * Register post type: doi_tac (Partners/Clients)
 */
function annam_register_cpt_doi_tac() {
	$labels = array(
		'name'               => _x( 'Partners', 'post type general name', 'annam' ),
		'singular_name'      => _x( 'Partner', 'post type singular name', 'annam' ),
		'menu_name'          => _x( 'Partners CPT', 'admin menu', 'annam' ),
		'name_admin_bar'     => _x( 'Partner', 'add new on admin bar', 'annam' ),
		'add_new'            => _x( 'Add New Partner', 'partner', 'annam' ),
		'add_new_item'       => __( 'Add New Partner Logo', 'annam' ),
		'new_item'           => __( 'New Partner', 'annam' ),
		'edit_item'          => __( 'Edit Partner', 'annam' ),
		'view_item'          => __( 'View Partner', 'annam' ),
		'all_items'          => __( 'All Partners', 'annam' ),
		'search_items'       => __( 'Search Partners', 'annam' ),
		'not_found'          => __( 'No partners found.', 'annam' ),
		'not_found_in_trash' => __( 'No partners found in Trash.', 'annam' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => false,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => false,
		'capability_type'    => 'post',
		'has_archive'        => false,
		'hierarchical'       => false,
		'menu_position'      => 8,
		'menu_icon'          => 'dashicons-networking',
		'supports'           => array( 'title', 'thumbnail', 'custom-fields' ),
	);

	register_post_type( 'doi_tac', $args );
}
add_action( 'init', 'annam_register_cpt_doi_tac' );

/* ==========================================================================
   5. NATIVE CUSTOM METABOXES (Pure PHP implementation for CPT metadata)
   ========================================================================== */

/**
 * Add metaboxes for Project CPT
 */
function annam_add_project_metaboxes() {
	add_meta_box(
		'annam_project_settings',
		__( 'Project Details (Detailed Specs)', 'annam' ),
		'annam_render_project_metabox',
		'du_an',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'annam_add_project_metaboxes' );

function annam_render_project_metabox( $post ) {
	wp_nonce_field( 'annam_project_meta_nonce', 'annam_project_meta_nonce_field' );

	$quy_mo = get_post_meta( $post->ID, 'quy_mo', true );
	$dia_diem = get_post_meta( $post->ID, 'dia_diem', true );
	$vai_tro = get_post_meta( $post->ID, 'vai_tro', true );
	$ket_qua = get_post_meta( $post->ID, 'ket_qua', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="quy_mo"><?php _e( 'Scale / Capital Size (Quy mô)', 'annam' ); ?></label></th>
			<td>
				<input type="text" id="quy_mo" name="quy_mo" value="<?php echo esc_attr( $quy_mo ); ?>" class="regular-text" placeholder="e.g. 500,000,000 USD / 2,000 m2" />
			</td>
		</tr>
		<tr>
			<th><label for="dia_diem"><?php _e( 'Location (Địa điểm)', 'annam' ); ?></label></th>
			<td>
				<input type="text" id="dia_diem" name="dia_diem" value="<?php echo esc_attr( $dia_diem ); ?>" class="regular-text" placeholder="e.g. TP. Hồ Chí Minh / Singapore" />
			</td>
		</tr>
		<tr>
			<th><label for="vai_tro"><?php _e( 'Corporate Role (Vai trò)', 'annam' ); ?></label></th>
			<td>
				<input type="text" id="vai_tro" name="vai_tro" value="<?php echo esc_attr( $vai_tro ); ?>" class="regular-text" placeholder="e.g. Lead Advisory / Joint Venture Creator" />
			</td>
		</tr>
		<tr>
			<th><label for="ket_qua"><?php _e( 'Final Result (Kết quả)', 'annam' ); ?></label></th>
			<td>
				<textarea id="ket_qua" name="ket_qua" rows="3" class="large-text" placeholder="e.g. Successfully structured USD 20M capital infusion."><?php echo esc_textarea( $ket_qua ); ?></textarea>
			</td>
		</tr>
	</table>
	<?php
}

function annam_save_project_metadata( $post_id ) {
	if ( ! isset( $_POST['annam_project_meta_nonce_field'] ) || ! wp_verify_nonce( $_POST['annam_project_meta_nonce_field'], 'annam_project_meta_nonce' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = array( 'quy_mo', 'dia_diem', 'vai_tro', 'ket_qua' );
	foreach ( $fields as $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			update_post_meta( $post_id, $field, sanitize_text_field( $_POST[ $field ] ) );
		}
	}
}
add_action( 'save_post_du_an', 'annam_save_project_metadata' );


/**
 * Add metaboxes for Leadership CPT
 */
function annam_add_leadership_metaboxes() {
	add_meta_box(
		'annam_leader_settings',
		__( 'Leadership Qualifications', 'annam' ),
		'annam_render_leader_metabox',
		'lanh_dao',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'annam_add_leadership_metaboxes' );

function annam_render_leader_metabox( $post ) {
	wp_nonce_field( 'annam_leader_meta_nonce', 'annam_leader_meta_nonce_field' );

	$chuc_vu = get_post_meta( $post->ID, 'chuc_vu', true );
	$kinh_nghiem = get_post_meta( $post->ID, 'kinh_nghiem', true );
	$thanh_tuu = get_post_meta( $post->ID, 'thanh_tuu', true );
	$thu_tu = get_post_meta( $post->ID, 'thu_tu', true );
	if ( empty( $thu_tu ) ) {
		$thu_tu = '10'; // Default order weight
	}
	?>
	<table class="form-table">
		<tr>
			<th><label for="chuc_vu"><?php _e( 'Title / Role (Chức vụ)', 'annam' ); ?></label></th>
			<td>
				<input type="text" id="chuc_vu" name="chuc_vu" value="<?php echo esc_attr( $chuc_vu ); ?>" class="regular-text" placeholder="e.g. Chủ tịch HĐQT / Sáng lập" />
			</td>
		</tr>
		<tr>
			<th><label for="kinh_nghiem"><?php _e( 'Experience (Kinh nghiệm)', 'annam' ); ?></label></th>
			<td>
				<textarea id="kinh_nghiem" name="kinh_nghiem" rows="3" class="large-text" placeholder="e.g. Hơn 15 năm kinh nghiệm quản lý đầu tư và tư vấn tài chính tại các quỹ lớn khu vực..."><?php echo esc_textarea( $kinh_nghiem ); ?></textarea>
			</td>
		</tr>
		<tr>
			<th><label for="thanh_tuu"><?php _e( 'Achievements (Thành tựu)', 'annam' ); ?></label></th>
			<td>
				<textarea id="thanh_tuu" name="thanh_tuu" rows="3" class="large-text" placeholder="e.g. Thành công thương thảo các thương vụ M&A quy mô trên 100 triệu USD."><?php echo esc_textarea( $thanh_tuu ); ?></textarea>
			</td>
		</tr>
		<tr>
			<th><label for="thu_tu"><?php _e( 'Hierarchy Order (Thành viên cấp mấy - Thấp là quan trọng)', 'annam' ); ?></label></th>
			<td>
				<input type="number" id="thu_tu" name="thu_tu" min="1" step="1" value="<?php echo esc_attr( $thu_tu ); ?>" class="small-text" />
				<p class="description"><?php _e( '1: Highest hierarchy (Chairman), 2: Directors, 3-10: Partners, managers.', 'annam' ); ?></p>
			</td>
		</tr>
	</table>
	<?php
}

function annam_save_leadership_metadata( $post_id ) {
	if ( ! isset( $_POST['annam_leader_meta_nonce_field'] ) || ! wp_verify_nonce( $_POST['annam_leader_meta_nonce_field'], 'annam_leader_meta_nonce' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['chuc_vu'] ) ) {
		update_post_meta( $post_id, 'chuc_vu', sanitize_text_field( $_POST['chuc_vu'] ) );
	}
	if ( isset( $_POST['kinh_nghiem'] ) ) {
		update_post_meta( $post_id, 'kinh_nghiem', sanitize_textarea_field( $_POST['kinh_nghiem'] ) );
	}
	if ( isset( $_POST['thanh_tuu'] ) ) {
		update_post_meta( $post_id, 'thanh_tuu', sanitize_textarea_field( $_POST['thanh_tuu'] ) );
	}
	if ( isset( $_POST['thu_tu'] ) ) {
		update_post_meta( $post_id, 'thu_tu', intval( $_POST['thu_tu'] ) );
	}
}
add_action( 'save_post_lanh_dao', 'annam_save_leadership_metadata' );


/**
 * Add metaboxes for Partner/Client CPT
 */
function annam_add_partner_metaboxes() {
	add_meta_box(
		'annam_partner_settings',
		__( 'Partner Association Link', 'annam' ),
		'annam_render_partner_metabox',
		'doi_tac',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'annam_add_partner_metaboxes' );

function annam_render_partner_metabox( $post ) {
	wp_nonce_field( 'annam_partner_meta_nonce', 'annam_partner_meta_nonce_field' );

	$link = get_post_meta( $post->ID, 'link', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="link"><?php _e( 'Partner URL Website (Link)', 'annam' ); ?></label></th>
			<td>
				<input type="url" id="link" name="link" value="<?php echo esc_url( $link ); ?>" class="regular-text" placeholder="https://example.com" />
				<p class="description"><?php _e( 'The partner logo redirect URL when clicked.', 'annam' ); ?></p>
			</td>
		</tr>
	</table>
	<?php
}

function annam_save_partner_metadata( $post_id ) {
	if ( ! isset( $_POST['annam_partner_meta_nonce_field'] ) || ! wp_verify_nonce( $_POST['annam_partner_meta_nonce_field'], 'annam_partner_meta_nonce' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['link'] ) ) {
		update_post_meta( $post_id, 'link', esc_url_raw( $_POST['link'] ) );
	}
}
add_action( 'save_post_doi_tac', 'annam_save_partner_metadata' );

/* ==========================================================================
   6. DARK MODE FLASHING PREVENTION COOKIE / PHP CHECK
   ========================================================================== */
/**
 * Detect theme cookie before header output to output matching HTML tag attribute
 */
function annam_get_saved_theme() {
	if ( isset( $_COOKIE['annam_theme_mode'] ) && in_array( $_COOKIE['annam_theme_mode'], array( 'light', 'dark' ), true ) ) {
		return $_COOKIE['annam_theme_mode'];
	}
	return 'dark'; // Default premium branding is Dark (Corporate Luxury Investment)
}

/* ==========================================================================
   7. AUTO ACTIVATION CONTENT GENERATION
   ========================================================================== */
function annam_theme_auto_setup_content() {
	// Prevent duplicate executions
	if ( get_option( 'annam_content_initialized_v2' ) ) {
		return;
	}

	// 1. Create Core Pages
	$pages_to_create = array(
		'trang-chu'   => array( 'title' => 'Trang chủ', 'template' => 'template-trangchu.php' ),
		'gioi-thieu'  => array( 'title' => 'Giới thiệu', 'template' => 'template-gioithieu.php' ),
		'dich-vu'     => array( 'title' => 'Dịch vụ', 'template' => 'template-dichvu.php' ),
		'nang-luc'    => array( 'title' => 'Năng lực', 'template' => 'template-nangluc.php' ),
		'du-an'       => array( 'title' => 'Dự án', 'template' => 'template-duan.php' ),
		'blog'        => array( 'title' => 'Blog', 'template' => 'template-blog.php' ),
		'lanh-dao'    => array( 'title' => 'Ban lãnh đạo', 'template' => 'template-lanhdao.php' ),
		'quy-trinh'   => array( 'title' => 'Quy trình', 'template' => 'template-quytrinh.php' ),
		'thanh-tuu'   => array( 'title' => 'Thành tựu', 'template' => 'template-thanhtuu.php' ),
		'thu-vien'    => array( 'title' => 'Thư viện', 'template' => 'template-thuvien.php' ),
		'lien-he'     => array( 'title' => 'Liên hệ', 'template' => 'template-lienhe.php' ),
	);

	$created_pages = array();

	foreach ( $pages_to_create as $slug => $data ) {
		$query = new WP_Query( array(
			'post_type'   => 'page',
			'name'        => $slug,
			'post_status' => 'any',
		) );

		if ( ! $query->have_posts() ) {
			// Page doesn't exist — create it
			$post_id = wp_insert_post( array(
				'post_title'   => $data['title'],
				'post_name'    => $slug,
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => '',
			) );

			if ( $post_id && ! is_wp_error( $post_id ) ) {
				update_post_meta( $post_id, '_wp_page_template', $data['template'] );
				$created_pages[ $slug ] = $post_id;
			}
		} else {
			$post_id = $query->posts[0]->ID;
			// Page already exists — always ensure the correct template is applied
			update_post_meta( $post_id, '_wp_page_template', $data['template'] );
			$created_pages[ $slug ] = $post_id;
		}
		wp_reset_postdata();
	}

	// Set Static Front Page to 'Trang chủ'
	// Also ensure 'Posts page' (page_for_posts) is NOT set — the Blog page
	// uses template-blog.php with its own WP_Query and does NOT need WP's
	// native page-for-posts mechanism (which would hijack the template).
	if ( isset( $created_pages['trang-chu'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $created_pages['trang-chu'] );
		update_option( 'page_for_posts', 0 ); // keep Posts page unset
	}

	// 2. Create CPT Mockup: du_an (Featured Projects)
	$cpt_projects = array(
		array(
			'title'   => 'Thỏa thuận sáp nhập Công ty Dược An Phong',
			'content' => 'Dự án sáp nhập tài sản và mua lại doanh nghiệp Dược hàng đầu nhằm phát huy thế mạnh chuỗi bán lẻ.',
			'meta'    => array(
				'quy_mo'   => '22,000,000 USD',
				'dia_diem' => 'Hà Nội',
				'vai_tro'  => 'Lead Advisory',
				'ket_qua'  => 'Hoàn tất sáp nhập phát hành nợ chuyển đổi.',
			),
		),
		array(
			'title'   => 'Thu hút nguồn lực đầu tư Tập đoàn Thủy sản Viễn Đông',
			'content' => 'Xúc tiến dòng tiền đầu tư dài hạn của các quỹ ngoại Bắc Âu thúc đẩy năng lực xuất khẩu thủy hải sản.',
			'meta'    => array(
				'quy_mo'   => '35,000,000 USD',
				'dia_diem' => 'Trà Vinh',
				'vai_tro'  => 'M&A Advisory',
				'ket_qua'  => 'Giải ngân giai đoạn 1 đạt tỷ suất tín nhiệm 100%.',
			),
		),
		array(
			'title'   => 'Cơ cấu lại đòn bẩy tài sản Cảng biển Vinalink',
			'content' => 'Hoạt động tư vấn lại cơ cấu nợ vay và phát hành cổ phần hạn chế giúp kiểm soát tốt chi phí vận tải biển.',
			'meta'    => array(
				'quy_mo'   => '50,000,000 USD',
				'dia_diem' => 'Hải Phòng',
				'vai_tro'  => 'Asset Structuring',
				'ket_qua'  => 'Bảo toàn tài sản ủy thác và cải thiện lợi nhuận.',
			),
		),
	);

	foreach ( $cpt_projects as $proj ) {
		$query = new WP_Query( array(
			'post_type'   => 'du_an',
			'title'       => $proj['title'],
			'post_status' => 'any',
		) );

		if ( ! $query->have_posts() ) {
			$post_id = wp_insert_post( array(
				'post_title'   => $proj['title'],
				'post_content' => $proj['content'],
				'post_type'    => 'du_an',
				'post_status'  => 'publish',
				'post_excerpt' => $proj['content'],
			) );

			if ( $post_id && ! is_wp_error( $post_id ) ) {
				foreach ( $proj['meta'] as $key => $val ) {
					update_post_meta( $post_id, $key, $val );
				}
			}
		}
	}

	// 3. Create CPT Mockup: lanh_dao (Board Leaders)
	$cpt_leaders = array(
		array(
			'name' => 'Lê Hoàng Hải',
			'meta' => array(
				'chuc_vu'     => 'Chủ tịch HĐQT & Sáng lập',
				'kinh_nghiem' => 'Hợp tác cấu trúc tài chính cấp quốc gia, kinh nghiệm 22 năm dẫn dắt M&A tại Châu Á.',
				'thanh_tuu'   => 'Được vinh danh chuyên gia xúc tiến tài chính xuất sắc.',
				'thu_tu'      => 1,
			),
		),
		array(
			'name' => 'Đặng Quốc Anh',
			'meta' => array(
				'chuc_vu'     => 'Giám đốc Điều hành vốn',
				'kinh_nghiem' => 'Nguyên giám đốc cấu trúc nợ vay quỹ tài chính HSBC Hong Kong, thạc sĩ tài chính quốc tế.',
				'thanh_tuu'   => 'Cấu trúc nợ vay dài hạn cho 30+ tập đoàn hạ tầng.',
				'thu_tu'      => 2,
			),
		),
		array(
			'name' => 'Nguyễn Hương Giang',
			'meta' => array(
				'chuc_vu'     => 'Giám đốc M&A & Pháp lý',
				'kinh_nghiem' => 'Tiến sĩ Luật kinh tế bản địa, thành viên Hội đồng thẩm định Due Diligence giao dịch FDI.',
				'thanh_tuu'   => 'Hài hoà đàm phán hoàn tất các thương vụ sáp nhập quy mô lớn.',
				'thu_tu'      => 3,
			),
		),
	);

	foreach ( $cpt_leaders as $l ) {
		$query = new WP_Query( array(
			'post_type'   => 'lanh_dao',
			'title'       => $l['name'],
			'post_status' => 'any',
		) );

		if ( ! $query->have_posts() ) {
			$post_id = wp_insert_post( array(
				'post_title'  => $l['name'],
				'post_type'   => 'lanh_dao',
				'post_status' => 'publish',
			) );

			if ( $post_id && ! is_wp_error( $post_id ) ) {
				foreach ( $l['meta'] as $key => $val ) {
					update_post_meta( $post_id, $key, $val );
				}
			}
		}
	}

	// 4. Create CPT Mockup: doi_tac (Partners Logos)
	$cpt_partners = array(
		array( 'title' => 'Tập đoàn An Cường', 'link' => 'https://annampartners.vn' ),
		array( 'title' => 'VinaCapital Group', 'link' => 'https://annampartners.vn' ),
		array( 'title' => 'KPMG Việt Nam', 'link' => 'https://annampartners.vn' ),
		array( 'title' => 'Quỹ Đầu tư Thụy Sĩ SF', 'link' => 'https://annampartners.vn' ),
		array( 'title' => 'Tín dụng Nam Á', 'link' => 'https://annampartners.vn' ),
	);

	foreach ( $cpt_partners as $part ) {
		$query = new WP_Query( array(
			'post_type'   => 'doi_tac',
			'title'       => $part['title'],
			'post_status' => 'any',
		) );

		if ( ! $query->have_posts() ) {
			$post_id = wp_insert_post( array(
				'post_title'  => $part['title'],
				'post_type'   => 'doi_tac',
				'post_status' => 'publish',
			) );

			if ( $post_id && ! is_wp_error( $post_id ) ) {
				update_post_meta( $post_id, 'link', $part['link'] );
			}
		}
	}

	// 5. Create Menu and assign Page template links
	$menu_name = 'Primary Navigation Menu';
	$menu_exists = wp_get_nav_menu_object( $menu_name );

	if ( ! $menu_exists ) {
		$menu_id = wp_create_nav_menu( $menu_name );

		if ( $menu_id && ! is_wp_error( $menu_id ) ) {
			// Order of pages in menu, with 'parent' grouping child pages into
			// dropdowns so the header stays compact (7 top-level items instead of 11)
			$menu_pages = array(
				array( 'slug' => 'trang-chu' ),
				array( 'slug' => 'gioi-thieu' ),
				array( 'slug' => 'lanh-dao', 'parent' => 'gioi-thieu' ),
				array( 'slug' => 'quy-trinh', 'parent' => 'gioi-thieu' ),
				array( 'slug' => 'dich-vu' ),
				array( 'slug' => 'nang-luc' ),
				array( 'slug' => 'du-an' ),
				array( 'slug' => 'thanh-tuu', 'parent' => 'du-an' ),
				array( 'slug' => 'thu-vien', 'parent' => 'du-an' ),
				array( 'slug' => 'blog' ),
				array( 'slug' => 'lien-he' ),
			);

			$item_ids_by_slug = array();
			$position = 1;

			foreach ( $menu_pages as $entry ) {
				$slug = $entry['slug'];
				if ( ! isset( $created_pages[ $slug ] ) ) {
					continue;
				}
				$item_id = wp_update_nav_menu_item( $menu_id, 0, array(
					'menu-item-title'     => $pages_to_create[ $slug ]['title'],
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $created_pages[ $slug ],
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
					'menu-item-position'  => $position++,
				) );
				if ( $item_id && ! is_wp_error( $item_id ) ) {
					$item_ids_by_slug[ $slug ] = $item_id;
				}
			}

			// Second pass: attach child items under their parent so they render as dropdowns
			foreach ( $menu_pages as $entry ) {
				if ( empty( $entry['parent'] ) ) {
					continue;
				}
				$slug = $entry['slug'];
				if ( ! isset( $item_ids_by_slug[ $slug ] ) || ! isset( $item_ids_by_slug[ $entry['parent'] ] ) ) {
					continue;
				}
				wp_update_nav_menu_item( $menu_id, $item_ids_by_slug[ $slug ], array(
					'menu-item-title'     => $pages_to_create[ $slug ]['title'],
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $created_pages[ $slug ],
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
					'menu-item-parent-id' => $item_ids_by_slug[ $entry['parent'] ],
				) );
			}

			// Bind to header primary location
			$locations = get_theme_mod( 'nav_menu_locations' );
			$locations['primary'] = $menu_id;
			set_theme_mod( 'nav_menu_locations', $locations );

			// Already grouped at creation time — skip the migration routine
			update_option( 'annam_menu_grouped_v1', 1 );
		}
	}

	update_option( 'annam_content_initialized_v2', 1 );

	// Flush rewrite rules so newly created pages get proper permalink routing
	flush_rewrite_rules( false );
}
add_action( 'after_switch_theme', 'annam_theme_auto_setup_content' );

// Allow admin to force-trigger theme setup via ?reinit_theme=1 in wp-admin URL
add_action( 'admin_init', function() {
	if ( isset( $_GET['reinit_theme'] ) && current_user_can( 'manage_options' ) ) {
		delete_option( 'annam_content_initialized_v2' );
		delete_option( 'annam_menu_grouped_v1' );
		annam_theme_auto_setup_content();
		flush_rewrite_rules( false );
		wp_safe_redirect( admin_url( '?annam_reinit=done' ) );
		exit;
	}
});

/* ==========================================================================
   8. EDITABLE CONTENT FIELDS (Cach 3 - Custom Meta Box, khong dung ACF)
   Cho phep chinh sua toan bo van ban dang hardcode trong cac file template
   ngay tu man hinh Pages > Edit, khong can sua code.
   ========================================================================== */

function annam_get_fields_registry() {
	return array(
		'blog' => array(
			'01' => array( 'label' => '1. TIN TỨC & SU KIỆN', 'type' => 'text', 'default' => 'TIN TỨC & SU KIỆN' ),
			'02' => array( 'label' => '2. Blog &amp; Phân tích', 'type' => 'text', 'default' => 'Blog &amp; Phân tích' ),
			'03' => array( 'label' => '3. Góc nhìn chuyên sâu từ đội ngũ chuyên gia ANN...', 'type' => 'textarea', 'default' => 'Góc nhìn chuyên sâu từ đội ngũ chuyên gia ANNAM PARTNERS về thị trường đầu tư và xu hướng tài chính' ),
			'04' => array( 'label' => '4. NỔI BẬT', 'type' => 'text', 'default' => 'NỔI BẬT' ),
			'05' => array( 'label' => '5. Đọc bài viết', 'type' => 'text', 'default' => 'Đọc bài viết' ),
			'06' => array( 'label' => '6. BÀI VIẾT MỚI NHẤT', 'type' => 'text', 'default' => 'BÀI VIẾT MỚI NHẤT' ),
			'07' => array( 'label' => '7. Tin tức &amp; Phân tích', 'type' => 'text', 'default' => 'Tin tức &amp; Phân tích' ),
			'08' => array( 'label' => '8. Tất cả', 'type' => 'text', 'default' => 'Tất cả' ),
			'09' => array( 'label' => '9. Đầu tư', 'type' => 'text', 'default' => 'Đầu tư' ),
			'10' => array( 'label' => '10. M&A', 'type' => 'text', 'default' => 'M&A' ),
			'11' => array( 'label' => '11. 5 min đọc', 'type' => 'text', 'default' => '5 min đọc' ),
			'12' => array( 'label' => '12. Đọc tiếp', 'type' => 'text', 'default' => 'Đọc tiếp' ),
			'13' => array( 'label' => '13. 5 min đọc', 'type' => 'text', 'default' => '5 min đọc' ),
			'14' => array( 'label' => '14. Xu hướng đầu tư năm 2026', 'type' => 'text', 'default' => 'Xu hướng đầu tư năm 2026' ),
			'15' => array( 'label' => '15. Phân tích các cơ hội đầu tư mới nổi và chiến...', 'type' => 'textarea', 'default' => 'Phân tích các cơ hội đầu tư mới nổi và chiến lược tối ưu hóa danh mục đầu tư trong bối cảnh kinh tế biến động.' ),
			'16' => array( 'label' => '16. Đọc tiếp', 'type' => 'text', 'default' => 'Đọc tiếp' ),
		),
		'dichvu' => array(
			'01' => array( 'label' => '1. GIẢI PHÁP ĐẦU TƯ', 'type' => 'text', 'default' => 'GIẢI PHÁP ĐẦU TƯ' ),
			'02' => array( 'label' => '2. Dịch vụ tư vấn đầu tư', 'type' => 'text', 'default' => 'Dịch vụ tư vấn đầu tư' ),
			'03' => array( 'label' => '3. Cấu trúc vốn & Tài chính doanh nghiệp', 'type' => 'text', 'default' => 'Cấu trúc vốn & Tài chính doanh nghiệp' ),
			'04' => array( 'label' => '4. Chúng tôi thực hiện đánh giá sức mạnh tài kho...', 'type' => 'textarea', 'default' => 'Chúng tôi thực hiện đánh giá sức mạnh tài khoản cân đối và thiết kế mô hình tái tạo dòng tiền lý tưởng. Việc hoạch định cấu trúc nợ vay và tỷ lệ phát hành cổ phần hợp lý giúp doanh nghiệp bảo vệ giá trị trước lạm phát và áp lực lãi suất.' ),
			'05' => array( 'label' => '5. Tái cơ cấu đòn bẩy tài chính và nợ vay.', 'type' => 'text', 'default' => 'Tái cơ cấu đòn bẩy tài chính và nợ vay.' ),
			'06' => array( 'label' => '6. Tối ưu hóa thuế quy mô tập đoàn.', 'type' => 'text', 'default' => 'Tối ưu hóa thuế quy mô tập đoàn.' ),
			'07' => array( 'label' => '7. Định giá và lập kế hoạch gọi vốn tối ưu.', 'type' => 'text', 'default' => 'Định giá và lập kế hoạch gọi vốn tối ưu.' ),
			'08' => array( 'label' => '8. Đăng ký tư vấn', 'type' => 'text', 'default' => 'Đăng ký tư vấn' ),
			'09' => array( 'label' => '9. CAPITAL STRUCTURE', 'type' => 'text', 'default' => 'CAPITAL STRUCTURE' ),
			'10' => array( 'label' => '10. MERGERS & ACQUISITIONS', 'type' => 'text', 'default' => 'MERGERS & ACQUISITIONS' ),
			'11' => array( 'label' => '11. Tư vấn sáp nhập & Mua bán doanh nghiệp', 'type' => 'text', 'default' => 'Tư vấn sáp nhập & Mua bán doanh nghiệp' ),
			'12' => array( 'label' => '12. Là bên tư vấn độc lập đại diện cho bên Bán ho...', 'type' => 'textarea', 'default' => 'Là bên tư vấn độc lập đại diện cho bên Bán hoặc bên Mua, ANNAM PARTNERS hoạch định quy trình tối mật để thực thi định giá tài sản thực tế, tổ chức chuẩn bị hồ sơ thẩm định pháp lý và đàm phán hợp đồng chuyển nhượng bảo đảm lợi ích tối cao.' ),
			'13' => array( 'label' => '13. Định giá doanh nghiệp và định vị chiến lược g...', 'type' => 'textarea', 'default' => 'Định giá doanh nghiệp và định vị chiến lược giao dịch.' ),
			'14' => array( 'label' => '14. Đại diện tìm kiếm đối tác và thương thảo kín.', 'type' => 'text', 'default' => 'Đại diện tìm kiếm đối tác và thương thảo kín.' ),
			'15' => array( 'label' => '15. Lập báo cáo thẩm định chuyên sâu (Due Diligen...', 'type' => 'text', 'default' => 'Lập báo cáo thẩm định chuyên sâu (Due Diligence).' ),
			'16' => array( 'label' => '16. Tìm hiểu thêm', 'type' => 'text', 'default' => 'Tìm hiểu thêm' ),
			'17' => array( 'label' => '17. Thu hút nguồn vốn ngoại quốc tế', 'type' => 'text', 'default' => 'Thu hút nguồn vốn ngoại quốc tế' ),
			'18' => array( 'label' => '18. Thông qua cổng nguồn vốn chuyên dụng của chún...', 'type' => 'textarea', 'default' => 'Thông qua cổng nguồn vốn chuyên dụng của chúng tôi, doanh nghiệp trong nước sẽ có đường dẫn trực tiếp đến các quỹ đầu tư tư nhân (Private Equity) khu vực Đông Bắc Á, GCC và các định chế quản lý tài sản chung của Châu Âu.' ),
			'19' => array( 'label' => '19. Tư vấn cấu trúc tiếp thị dự án tối mật.', 'type' => 'text', 'default' => 'Tư vấn cấu trúc tiếp thị dự án tối mật.' ),
			'20' => array( 'label' => '20. Quy trình thẩm định và bảo lãnh tín nhiệm dự...', 'type' => 'text', 'default' => 'Quy trình thẩm định và bảo lãnh tín nhiệm dự án.' ),
			'21' => array( 'label' => '21. Tối đa giải ngân tín dụng/đầu tư đúng thỏa th...', 'type' => 'text', 'default' => 'Tối đa giải ngân tín dụng/đầu tư đúng thỏa thuận.' ),
			'22' => array( 'label' => '22. Xúc tiến dòng vốn', 'type' => 'text', 'default' => 'Xúc tiến dòng vốn' ),
			'23' => array( 'label' => '23. GLOBAL CAPITAL INTAKE', 'type' => 'text', 'default' => 'GLOBAL CAPITAL INTAKE' ),
			'24' => array( 'label' => '24. JOINT VENTURE CREATION', 'type' => 'text', 'default' => 'JOINT VENTURE CREATION' ),
			'25' => array( 'label' => '25. Thành lập liên doanh quốc tế', 'type' => 'text', 'default' => 'Thành lập liên doanh quốc tế' ),
			'26' => array( 'label' => '26. Mạng lưới liên minh toàn diện giúp thiết kế c...', 'type' => 'textarea', 'default' => 'Mạng lưới liên minh toàn diện giúp thiết kế cấu trúc pháp lý cho các liên doanh phân hiệu đa dạng địa bàn. Chúng tôi bảo lãnh năng lực địa phương và kiểm soát tốt các điều khoản nhượng quyền thương mại, nhượng bản quyền.' ),
			'27' => array( 'label' => '27. Dựng mô hình pháp lý liên kết điều hành liên...', 'type' => 'text', 'default' => 'Dựng mô hình pháp lý liên kết điều hành liên bang.' ),
			'28' => array( 'label' => '28. Hợp tác chuyển giao quyền sở hữu trí tuệ bản...', 'type' => 'textarea', 'default' => 'Hợp tác chuyển giao quyền sở hữu trí tuệ bản quyền.' ),
			'29' => array( 'label' => '29. Hài hòa lợi ích cổ đông sáng lập các cấp.', 'type' => 'text', 'default' => 'Hài hòa lợi ích cổ đông sáng lập các cấp.' ),
			'30' => array( 'label' => '30. Hợp tác liên doanh', 'type' => 'text', 'default' => 'Hợp tác liên doanh' ),
		),
		'doitac' => array(
			'01' => array( 'label' => '1. ĐỒNG HÀNH HIỆU QUẢ', 'type' => 'text', 'default' => 'ĐỒNG HÀNH HIỆU QUẢ' ),
			'02' => array( 'label' => '2. Mạng lưới đối tác', 'type' => 'text', 'default' => 'Mạng lưới đối tác' ),
			'03' => array( 'label' => '3. LIÊN MINH KHÁCH HÀNG', 'type' => 'text', 'default' => 'LIÊN MINH KHÁCH HÀNG' ),
			'04' => array( 'label' => '4. Doanh nghiệp tiêu biểu', 'type' => 'text', 'default' => 'Doanh nghiệp tiêu biểu' ),
			'05' => array( 'label' => '5. Chúng tôi tự hào đồng hành cùng các tập đoàn...', 'type' => 'textarea', 'default' => 'Chúng tôi tự hào đồng hành cùng các tập đoàn kinh tế tư nhân, liên bang và các quỹ đầu tư tài chính mạo hiểm lớn vận hành dòng vốn.' ),
		),
		'duan' => array(
			'01' => array( 'label' => '1. HỒ SƠ THỰC THI', 'type' => 'text', 'default' => 'HỒ SƠ THỰC THI' ),
			'02' => array( 'label' => '2. Dự án thành công', 'type' => 'text', 'default' => 'Dự án thành công' ),
			'03' => array( 'label' => '3. THƯƠNG VỤ TIÊU BIỂU', 'type' => 'text', 'default' => 'THƯƠNG VỤ TIÊU BIỂU' ),
			'04' => array( 'label' => '4. Lịch sử tư vấn cấu trúc vốn', 'type' => 'text', 'default' => 'Lịch sử tư vấn cấu trúc vốn' ),
			'05' => array( 'label' => '5. Hội tụ các thương vụ thu hút nguồn lực ngoại,...', 'type' => 'textarea', 'default' => 'Hội tụ các thương vụ thu hút nguồn lực ngoại, tư vấn M&A và kết hợp liên doanh thành công tại Việt Nam.' ),
			'06' => array( 'label' => '6. Quy mô', 'type' => 'text', 'default' => 'Quy mô' ),
			'07' => array( 'label' => '7. Địa điểm', 'type' => 'text', 'default' => 'Địa điểm' ),
			'08' => array( 'label' => '8. Xem chi tiết', 'type' => 'text', 'default' => 'Xem chi tiết' ),
			'09' => array( 'label' => '9. Thỏa thuận sáp nhập Công ty Dược An Phong', 'type' => 'text', 'default' => 'Thỏa thuận sáp nhập Công ty Dược An Phong' ),
			'10' => array( 'label' => '10. Thu hút nguồn vốn ngoại Tập đoàn Thủy sản Viễ...', 'type' => 'textarea', 'default' => 'Thu hút nguồn vốn ngoại Tập đoàn Thủy sản Viễn Đông' ),
			'11' => array( 'label' => '11. Cơ cấu lại đòn bẩy tài sản Cảng biển Vinalink', 'type' => 'text', 'default' => 'Cơ cấu lại đòn bẩy tài sản Cảng biển Vinalink' ),
			'12' => array( 'label' => '12. Tái tổ chức nợ vay Tổng công ty Nhựa Sài Gòn', 'type' => 'text', 'default' => 'Tái tổ chức nợ vay Tổng công ty Nhựa Sài Gòn' ),
			'13' => array( 'label' => '13. Xúc tiến liên doanh sản xuất Năng lượng xanh...', 'type' => 'textarea', 'default' => 'Xúc tiến liên doanh sản xuất Năng lượng xanh Nam Bộ' ),
			'14' => array( 'label' => '14. Tập Hợp nguồn đầu tư chuỗi khách sạn Luxury H...', 'type' => 'textarea', 'default' => 'Tập Hợp nguồn đầu tư chuỗi khách sạn Luxury Heritage' ),
			'15' => array( 'label' => '15. Quy mô', 'type' => 'text', 'default' => 'Quy mô' ),
			'16' => array( 'label' => '16. Địa điểm', 'type' => 'text', 'default' => 'Địa điểm' ),
			'17' => array( 'label' => '17. Xem chi tiết', 'type' => 'text', 'default' => 'Xem chi tiết' ),
		),
		'gioithieu' => array(
			'01' => array( 'label' => '1. HÀNH TRÌNH KIẾN TẠO', 'type' => 'text', 'default' => 'HÀNH TRÌNH KIẾN TẠO' ),
			'02' => array( 'label' => '2. Về ANNAM PARTNERS', 'type' => 'text', 'default' => 'Về ANNAM PARTNERS' ),
			'03' => array( 'label' => '3. LỊCH SỬ PHÁT TRIỂN', 'type' => 'text', 'default' => 'LỊCH SỬ PHÁT TRIỂN' ),
			'04' => array( 'label' => '4. Giao thoa giữa kinh nghiệm bản địa và năng lự...', 'type' => 'textarea', 'default' => 'Giao thoa giữa kinh nghiệm bản địa và năng lực tài chính quốc tế' ),
			'05' => array( 'label' => '5. Được thành lập bởi nhóm các chuyên gia tài ch...', 'type' => 'textarea', 'default' => 'Được thành lập bởi nhóm các chuyên gia tài chính cấp cao từng nắm giữ vị trí cốt cán tại các quỹ quốc tế, ANNAM PARTNERS ra đời với khát vọng định hình lại chuẩn mực tư vấn đầu tư tại Việt Nam.' ),
			'06' => array( 'label' => '6. Chúng tôi đóng vai trò là cầu nối niềm tin ch...', 'type' => 'textarea', 'default' => 'Chúng tôi đóng vai trò là cầu nối niềm tin chiến lược, giúp doanh nghiệp nội địa tiếp cận dòng vốn ngoại danh giá và kết cấu lại năng lực quản trị theo mô hình hiện đại.' ),
			'07' => array( 'label' => '7. Đầu tư thông minh không chỉ dừng lại ở dòng v...', 'type' => 'textarea', 'default' => 'Đầu tư thông minh không chỉ dừng lại ở dòng vốn, đó là sự cộng hưởng tầm nhìn chiến lược.' ),
			'08' => array( 'label' => '8. TẦM NHÌN', 'type' => 'text', 'default' => 'TẦM NHÌN' ),
			'09' => array( 'label' => '9. Tổ chức tư vấn đầu tư chuẩn mực', 'type' => 'text', 'default' => 'Tổ chức tư vấn đầu tư chuẩn mực' ),
			'10' => array( 'label' => '10. Trở thành định chế tư vấn đầu tư tư nhân uy t...', 'type' => 'textarea', 'default' => 'Trở thành định chế tư vấn đầu tư tư nhân uy tín nhất Việt Nam, được công nhận bởi các định chế tài chính quốc tế như một thước đo cho sự bảo mật, minh bạch và hiệu quả thương thảo.' ),
			'11' => array( 'label' => '11. SỨ MỆNH', 'type' => 'text', 'default' => 'SỨ MỆNH' ),
			'12' => array( 'label' => '12. Kiến thiết giá trị doanh nghiệp', 'type' => 'text', 'default' => 'Kiến thiết giá trị doanh nghiệp' ),
			'13' => array( 'label' => '13. Khơi thông nguồn lực tài chính ngoài nước, tạ...', 'type' => 'textarea', 'default' => 'Khơi thông nguồn lực tài chính ngoài nước, tạo dựng cấu trúc nợ và vốn vững vàng giúp doanh nghiệp Việt gia tăng sức chống chịu và phát triển bứt phá tối ưu chuỗi giá trị toàn cầu.' ),
			'14' => array( 'label' => '14. GIÁ TRỊ CỐT LÕI', 'type' => 'text', 'default' => 'GIÁ TRỊ CỐT LÕI' ),
			'15' => array( 'label' => '15. Nền tảng hành động', 'type' => 'text', 'default' => 'Nền tảng hành động' ),
			'16' => array( 'label' => '16. Kim chỉ nam dẫn lối cho mọi hoạt động tư vấn...', 'type' => 'textarea', 'default' => 'Kim chỉ nam dẫn lối cho mọi hoạt động tư vấn xúc tiến đầu tư bảo mật tối cao của chúng tôi.' ),
			'17' => array( 'label' => '17. Chính trực', 'type' => 'text', 'default' => 'Chính trực' ),
			'18' => array( 'label' => '18. Minh bạch trong thông tin, cam kết bảo mật tu...', 'type' => 'textarea', 'default' => 'Minh bạch trong thông tin, cam kết bảo mật tuyệt đối các dữ liệu chiến lược của khách hàng.' ),
			'19' => array( 'label' => '19. Chuyên nghiệp', 'type' => 'text', 'default' => 'Chuyên nghiệp' ),
			'20' => array( 'label' => '20. Sử dụng phương pháp luận quốc tế và sự phân t...', 'type' => 'textarea', 'default' => 'Sử dụng phương pháp luận quốc tế và sự phân tích sắc bén từ tư duy chuyên gia thực chiến.' ),
			'21' => array( 'label' => '21. Đồng hành', 'type' => 'text', 'default' => 'Đồng hành' ),
			'22' => array( 'label' => '22. Không chỉ đứng ngoài tư vấn, chúng tôi trực t...', 'type' => 'textarea', 'default' => 'Không chỉ đứng ngoài tư vấn, chúng tôi trực tiếp thương thảo và cam kết chịu trách nhiệm đến cùng.' ),
			'23' => array( 'label' => '23. Hiệu quả', 'type' => 'text', 'default' => 'Hiệu quả' ),
			'24' => array( 'label' => '24. Mục tiêu tối thượng là tối ưu hóa giá trị thu...', 'type' => 'textarea', 'default' => 'Mục tiêu tối thượng là tối ưu hóa giá trị thu về trên từng thương vụ tài chính.' ),
		),
		'lanhdao' => array(
			'01' => array( 'label' => '1. ĐỘI NGŨ CHUYÊN GIA', 'type' => 'text', 'default' => 'ĐỘI NGŨ CHUYÊN GIA' ),
			'02' => array( 'label' => '2. Ban điều hành', 'type' => 'text', 'default' => 'Ban điều hành' ),
			'03' => array( 'label' => '3. BAN LÃNH ĐẠO', 'type' => 'text', 'default' => 'BAN LÃNH ĐẠO' ),
			'04' => array( 'label' => '4. Kiến tạo bởi tinh hoa điều hành', 'type' => 'text', 'default' => 'Kiến tạo bởi tinh hoa điều hành' ),
			'05' => array( 'label' => '5. Hội tụ các bộ óc tài chính và quản trị dày dặ...', 'type' => 'textarea', 'default' => 'Hội tụ các bộ óc tài chính và quản trị dày dặn kinh nghiệm thực tế xúc tiến liên kết đầu tư.' ),
			'06' => array( 'label' => '6. Lê Hoàng Hải', 'type' => 'text', 'default' => 'Lê Hoàng Hải' ),
			'07' => array( 'label' => '7. Kinh nghiệm', 'type' => 'text', 'default' => 'Kinh nghiệm' ),
			'08' => array( 'label' => '8. Hơn 22 năm hoạt động chuyên sâu trong lĩnh vự...', 'type' => 'textarea', 'default' => 'Hơn 22 năm hoạt động chuyên sâu trong lĩnh vực đầu tư tài chính mạo hiểm, sáp nhập tài sản quốc gia tại thị trường Châu Á Thái Bình Dương.' ),
			'09' => array( 'label' => '9. Thành tựu', 'type' => 'text', 'default' => 'Thành tựu' ),
			'10' => array( 'label' => '10. Xúc tiến thành công dòng tài sản quốc gia vượ...', 'type' => 'textarea', 'default' => 'Xúc tiến thành công dòng tài sản quốc gia vượt mốc 1.2 tỷ USD.' ),
			'11' => array( 'label' => '11. Lê Hoàng Hải', 'type' => 'text', 'default' => 'Lê Hoàng Hải' ),
			'12' => array( 'label' => '12. Chủ tịch HĐQT & Sáng lập', 'type' => 'text', 'default' => 'Chủ tịch HĐQT & Sáng lập' ),
			'13' => array( 'label' => '13. Đặng Quốc Anh', 'type' => 'text', 'default' => 'Đặng Quốc Anh' ),
			'14' => array( 'label' => '14. Kinh nghiệm', 'type' => 'text', 'default' => 'Kinh nghiệm' ),
			'15' => array( 'label' => '15. Nguyên Trưởng bộ phận cấu trúc vốn của quỹ HS...', 'type' => 'textarea', 'default' => 'Nguyên Trưởng bộ phận cấu trúc vốn của quỹ HSBC Đông Nam Á, 15 năm làm việc tại Singapore và Hong Kong.' ),
			'16' => array( 'label' => '16. Đặng Quốc Anh', 'type' => 'text', 'default' => 'Đặng Quốc Anh' ),
			'17' => array( 'label' => '17. Giám đốc Điều hành vốn', 'type' => 'text', 'default' => 'Giám đốc Điều hành vốn' ),
			'18' => array( 'label' => '18. Nguyễn Hương Giang', 'type' => 'text', 'default' => 'Nguyễn Hương Giang' ),
			'19' => array( 'label' => '19. Kinh nghiệm', 'type' => 'text', 'default' => 'Kinh nghiệm' ),
			'20' => array( 'label' => '20. Chuyên gia phân tích tài sản sáp nhập độc lập...', 'type' => 'textarea', 'default' => 'Chuyên gia phân tích tài sản sáp nhập độc lập, thẩm định giao dịch bất động sản thương mại cao cấp với tổng giá trị xúc tiến vượt 300 triệu USD.' ),
			'21' => array( 'label' => '21. Nguyễn Hương Giang', 'type' => 'text', 'default' => 'Nguyễn Hương Giang' ),
			'22' => array( 'label' => '22. Giám đốc M&A & Pháp lý', 'type' => 'text', 'default' => 'Giám đốc M&A & Pháp lý' ),
		),
		'lienhe' => array(
			'01' => array( 'label' => '1. KẾT NỐI TƯ VẤN', 'type' => 'text', 'default' => 'KẾT NỐI TƯ VẤN' ),
			'02' => array( 'label' => '2. Liên hệ hợp tác', 'type' => 'text', 'default' => 'Liên hệ hợp tác' ),
			'03' => array( 'label' => '3. THÔNG TIN VPĐD', 'type' => 'text', 'default' => 'THÔNG TIN VPĐD' ),
			'04' => array( 'label' => '4. Văn phòng giao dịch chính', 'type' => 'text', 'default' => 'Văn phòng giao dịch chính' ),
			'05' => array( 'label' => '5. Quý đối tác, chủ doanh nghiệp hoặc quỹ đầu tư...', 'type' => 'textarea', 'default' => 'Quý đối tác, chủ doanh nghiệp hoặc quỹ đầu tư có thể liên hệ trực tiếp hoặc gửi thư điện tử để đặt lịch thảo luận mật.' ),
			'06' => array( 'label' => '6. Địa chỉ làm việc', 'type' => 'text', 'default' => 'Địa chỉ làm việc' ),
			'07' => array( 'label' => '7. Tầng 18, Toà nhà Bitexco Office, Quận 1, TP....', 'type' => 'textarea', 'default' => 'Tầng 18, Toà nhà Bitexco Office, Quận 1, TP. Hồ Chí Minh, Việt Nam' ),
			'08' => array( 'label' => '8. Số điện thoại', 'type' => 'text', 'default' => 'Số điện thoại' ),
			'09' => array( 'label' => '9. Hộp thư hỗ trợ', 'type' => 'text', 'default' => 'Hộp thư hỗ trợ' ),
			'10' => array( 'label' => '10. THÔNG TIN BẤT ĐỘNG SẢN & VỐN', 'type' => 'text', 'default' => 'THÔNG TIN BẤT ĐỘNG SẢN & VỐN' ),
			'11' => array( 'label' => '11. Gửi thông điệp tư vấn', 'type' => 'text', 'default' => 'Gửi thông điệp tư vấn' ),
			'12' => array( 'label' => '12. Họ và tên của quý vị', 'type' => 'text', 'default' => 'Họ và tên của quý vị' ),
			'13' => array( 'label' => '13. Địa chỉ Email liên hệ', 'type' => 'text', 'default' => 'Địa chỉ Email liên hệ' ),
			'14' => array( 'label' => '14. Chủ đề giao dịch dự kiến', 'type' => 'text', 'default' => 'Chủ đề giao dịch dự kiến' ),
			'15' => array( 'label' => '15. Nội dung chi tiết hoặc đề xuất lịch hẹn thảo...', 'type' => 'textarea', 'default' => 'Nội dung chi tiết hoặc đề xuất lịch hẹn thảo luận...' ),
			'16' => array( 'label' => '16. Gửi thư điện tử', 'type' => 'text', 'default' => 'Gửi thư điện tử' ),
		),
		'nangluc' => array(
			'01' => array( 'label' => '1. NĂNG LỰC ĐIỀU HÀNH', 'type' => 'text', 'default' => 'NĂNG LỰC ĐIỀU HÀNH' ),
			'02' => array( 'label' => '2. Hồ sơ năng lực', 'type' => 'text', 'default' => 'Hồ sơ năng lực' ),
			'03' => array( 'label' => '3. ĐÁNH GIÁ CHỈ SỐ', 'type' => 'text', 'default' => 'ĐÁNH GIÁ CHỈ SỐ' ),
			'04' => array( 'label' => '4. Nền tảng bento chỉ số hiệu suất', 'type' => 'text', 'default' => 'Nền tảng bento chỉ số hiệu suất' ),
			'05' => array( 'label' => '5. Chúng tôi lượng hóa sự uy tín và năng lực hỗ...', 'type' => 'textarea', 'default' => 'Chúng tôi lượng hóa sự uy tín và năng lực hỗ trợ đầu tư bằng các mục tiêu chuyển dịch tăng trưởng thực tế.' ),
			'06' => array( 'label' => '6. ĐIỂM MẠNH PHÁT TRIỂN', 'type' => 'text', 'default' => 'ĐIỂM MẠNH PHÁT TRIỂN' ),
			'07' => array( 'label' => '7. Bảo chứng bằng mạng lưới giao dịch toàn cầu', 'type' => 'text', 'default' => 'Bảo chứng bằng mạng lưới giao dịch toàn cầu' ),
			'08' => array( 'label' => '8. Với dữ liệu kết nối tới hơn 120 quỹ đầu tư tư...', 'type' => 'textarea', 'default' => 'Với dữ liệu kết nối tới hơn 120 quỹ đầu tư tư nhân trên toàn cầu, cùng hệ sinh thái đối tác đa ngành tại Việt Nam, chúng tôi có khả năng cấu trúc vốn nhanh chóng và rút ngắn thời gian tiếp cận dòng tiền chỉ trong vòng 60-90 ngày làm việc.' ),
			'09' => array( 'label' => '9. Kết nối cùng chuyên gia', 'type' => 'text', 'default' => 'Kết nối cùng chuyên gia' ),
			'10' => array( 'label' => '10. Giao dịch thành công', 'type' => 'text', 'default' => 'Giao dịch thành công' ),
			'11' => array( 'label' => '11. Tỷ lệ chốt kèo giao dịch và thống nhất điều k...', 'type' => 'textarea', 'default' => 'Tỷ lệ chốt kèo giao dịch và thống nhất điều khoản pháp lý đại diện thành công.' ),
			'12' => array( 'label' => '12. Bảo toàn vốn nợ', 'type' => 'text', 'default' => 'Bảo toàn vốn nợ' ),
			'13' => array( 'label' => '13. Chỉ số bảo toàn nguồn vốn an toàn trước các t...', 'type' => 'textarea', 'default' => 'Chỉ số bảo toàn nguồn vốn an toàn trước các thay đổi vĩ mô lãi suất ngân hàng.' ),
			'14' => array( 'label' => '14. Tối ưu hóa chi phí', 'type' => 'text', 'default' => 'Tối ưu hóa chi phí' ),
			'15' => array( 'label' => '15. Mức độ sụt giảm chi phí giao dịch trung bình...', 'type' => 'textarea', 'default' => 'Mức độ sụt giảm chi phí giao dịch trung bình nhờ cấu trúc liên doanh chuẩn chỉ.' ),
			'16' => array( 'label' => '16. Tính khả thi kỹ thuật', 'type' => 'text', 'default' => 'Tính khả thi kỹ thuật' ),
			'17' => array( 'label' => '17. Thẩm định hồ sơ đạt tỷ lệ phát triển thực thi...', 'type' => 'textarea', 'default' => 'Thẩm định hồ sơ đạt tỷ lệ phát triển thực thi chính xác cao.' ),
			'18' => array( 'label' => '18. Tốc độ hoàn tất deal', 'type' => 'text', 'default' => 'Tốc độ hoàn tất deal' ),
			'19' => array( 'label' => '19. Tiết kiệm thời gian chuẩn bị và đàm phán dòng...', 'type' => 'textarea', 'default' => 'Tiết kiệm thời gian chuẩn bị và đàm phán dòng tiền tối ưu.' ),
			'20' => array( 'label' => '20. Mạng lưới liên minh ngoại', 'type' => 'text', 'default' => 'Mạng lưới liên minh ngoại' ),
			'21' => array( 'label' => '21. Mạng lưới phủ rộng các trung tâm vốn quy mô t...', 'type' => 'textarea', 'default' => 'Mạng lưới phủ rộng các trung tâm vốn quy mô toàn cầu.' ),
		),
		'quytrinh' => array(
			'01' => array( 'label' => '1. LỘ TRÌNH ĐỒNG HÀNH SHARP', 'type' => 'text', 'default' => 'LỘ TRÌNH ĐỒNG HÀNH SHARP' ),
			'02' => array( 'label' => '2. Quy trình tư vấn', 'type' => 'text', 'default' => 'Quy trình tư vấn' ),
			'03' => array( 'label' => '3. TIÊU CHUẨN TỐI MẬT', 'type' => 'text', 'default' => 'TIÊU CHUẨN TỐI MẬT' ),
			'04' => array( 'label' => '4. Phương pháp luận 5 giai đoạn', 'type' => 'text', 'default' => 'Phương pháp luận 5 giai đoạn' ),
			'05' => array( 'label' => '5. Chúng tôi thiết lập quy chuẩn tương tác khép...', 'type' => 'textarea', 'default' => 'Chúng tôi thiết lập quy chuẩn tương tác khép kín từ khâu tiếp nhận thông tin tới khi giải ngân và chuyển giao.' ),
			'06' => array( 'label' => '6. GIẢI ĐOẠN 01', 'type' => 'text', 'default' => 'GIẢI ĐOẠN 01' ),
			'07' => array( 'label' => '7. Khảo sát &amp; Đánh giá bối cảnh', 'type' => 'text', 'default' => 'Khảo sát &amp; Đánh giá bối cảnh' ),
			'08' => array( 'label' => '8. ANNAM PARTNERS ký cam kết bảo mật NDA trước k...', 'type' => 'textarea', 'default' => 'ANNAM PARTNERS ký cam kết bảo mật NDA trước khi tiếp cận các chỉ số dòng tiền cơ bản. Tiến hành phân tích hiện trạng sức mua và nợ vay ban đầu.' ),
			'09' => array( 'label' => '9. GIẢI ĐOẠN 02', 'type' => 'text', 'default' => 'GIẢI ĐOẠN 02' ),
			'10' => array( 'label' => '10. Thẩm định chuyên sâu (Due Diligence)', 'type' => 'text', 'default' => 'Thẩm định chuyên sâu (Due Diligence)' ),
			'11' => array( 'label' => '11. Đội ngũ chuyên gia pháp học và định giá lập b...', 'type' => 'textarea', 'default' => 'Đội ngũ chuyên gia pháp học và định giá lập báo cáo rà soát điểm yếu, rủi ro tiềm ẩn của doanh nghiệp để đưa ra mức định giá tiệm cận thực tế nhất.' ),
			'12' => array( 'label' => '12. GIẢI ĐOẠN 03', 'type' => 'text', 'default' => 'GIẢI ĐOẠN 03' ),
			'13' => array( 'label' => '13. Thiết kế cấu trúc dự kiến', 'type' => 'text', 'default' => 'Thiết kế cấu trúc dự kiến' ),
			'14' => array( 'label' => '14. Xây dựng phương án kết hợp tối ưu: Tỷ lệ phát...', 'type' => 'textarea', 'default' => 'Xây dựng phương án kết hợp tối ưu: Tỷ lệ phát hành nợ chuyển đổi, gọi vốn trực tiếp, hay phân cấp pháp lý cho liên doanh hỗn hợp đa vùng.' ),
			'15' => array( 'label' => '15. GIẢI ĐOẠN 04', 'type' => 'text', 'default' => 'GIẢI ĐOẠN 04' ),
			'16' => array( 'label' => '16. Thương thảo &amp; Kết nối dòng vốn', 'type' => 'text', 'default' => 'Thương thảo &amp; Kết nối dòng vốn' ),
			'17' => array( 'label' => '17. Đưa dự án tiếp cận các quỹ đầu tư tương hỗ. T...', 'type' => 'textarea', 'default' => 'Đưa dự án tiếp cận các quỹ đầu tư tương hỗ. Trực tiếp đại diện khách hàng đàm phán các điều khoản cam kết giải ngân dài hạn.' ),
			'18' => array( 'label' => '18. GIẢI ĐOẠN 05', 'type' => 'text', 'default' => 'GIẢI ĐOẠN 05' ),
			'19' => array( 'label' => '19. Giải ngân &amp; Đồng hành quản trị', 'type' => 'text', 'default' => 'Giải ngân &amp; Đồng hành quản trị' ),
			'20' => array( 'label' => '20. Hỗ trợ kiểm soát chuyển tiền thực tế và giám...', 'type' => 'textarea', 'default' => 'Hỗ trợ kiểm soát chuyển tiền thực tế và giám sát hậu kỳ để cam kết dòng tài chính được phân bổ chuẩn xác mục tiêu phát triển.' ),
		),
		'thanhtuu' => array(
			'01' => array( 'label' => '1. BẢO CHỨNG TÍN NHIỆM', 'type' => 'text', 'default' => 'BẢO CHỨNG TÍN NHIỆM' ),
			'02' => array( 'label' => '2. Thành tựu nổi bật', 'type' => 'text', 'default' => 'Thành tựu nổi bật' ),
			'03' => array( 'label' => '3. SỐ LIỆU BIẾT NÓI', 'type' => 'text', 'default' => 'SỐ LIỆU BIẾT NÓI' ),
			'04' => array( 'label' => '4. Cột mốc thực thi giao dịch', 'type' => 'text', 'default' => 'Cột mốc thực thi giao dịch' ),
			'05' => array( 'label' => '5. Hành trình nỗ lực nâng tầm tài chính doanh ng...', 'type' => 'textarea', 'default' => 'Hành trình nỗ lực nâng tầm tài chính doanh nghiệp được minh chứng rõ rệt bằng các chỉ số tăng trưởng.' ),
			'06' => array( 'label' => '6. Giá trị giao dịch', 'type' => 'text', 'default' => 'Giá trị giao dịch' ),
			'07' => array( 'label' => '7. Tổng giá trị nợ vay và vốn chủ sở hữu đã cấu...', 'type' => 'text', 'default' => 'Tổng giá trị nợ vay và vốn chủ sở hữu đã cấu trúc.' ),
			'08' => array( 'label' => '8. Thương vụ hoàn tất', 'type' => 'text', 'default' => 'Thương vụ hoàn tất' ),
			'09' => array( 'label' => '9. Các dự án thành công đưa vốn ngoại đổ vào sản...', 'type' => 'textarea', 'default' => 'Các dự án thành công đưa vốn ngoại đổ vào sản xuất nội địa.' ),
			'10' => array( 'label' => '10. Đoàn quỹ liên minh', 'type' => 'text', 'default' => 'Đoàn quỹ liên minh' ),
			'11' => array( 'label' => '11. Mạng lưới đối tác tài chính đa quốc gia uy tí...', 'type' => 'text', 'default' => 'Mạng lưới đối tác tài chính đa quốc gia uy tín.' ),
			'12' => array( 'label' => '12. Tỷ lệ tín nhiệm', 'type' => 'text', 'default' => 'Tỷ lệ tín nhiệm' ),
			'13' => array( 'label' => '13. Doanh nghiệp đánh giá quy trình bảo mật đáp ứ...', 'type' => 'textarea', 'default' => 'Doanh nghiệp đánh giá quy trình bảo mật đáp ứng tối ưu.' ),
			'14' => array( 'label' => '14. LỊCH SỬ PHÁT TRIỂN', 'type' => 'text', 'default' => 'LỊCH SỬ PHÁT TRIỂN' ),
			'15' => array( 'label' => '15. Cột mốc tiêu biểu', 'type' => 'text', 'default' => 'Cột mốc tiêu biểu' ),
			'16' => array( 'label' => '16. 2016 - 2018', 'type' => 'text', 'default' => '2016 - 2018' ),
			'17' => array( 'label' => '17. Đặt nền móng', 'type' => 'text', 'default' => 'Đặt nền móng' ),
			'18' => array( 'label' => '18. Thành lập văn phòng tại TP.HCM. Xây dựng khuô...', 'type' => 'textarea', 'default' => 'Thành lập văn phòng tại TP.HCM. Xây dựng khuôn khổ kết nối đầu tư cho các dự án bất động sản khu nghiệp tầm trung.' ),
			'19' => array( 'label' => '19. 2019 - 2022', 'type' => 'text', 'default' => '2019 - 2022' ),
			'20' => array( 'label' => '20. Bứt phá sáp nhập', 'type' => 'text', 'default' => 'Bứt phá sáp nhập' ),
			'21' => array( 'label' => '21. Mở rộng cổng liên kết vốn Bắc Á. Hoàn tất các...', 'type' => 'textarea', 'default' => 'Mở rộng cổng liên kết vốn Bắc Á. Hoàn tất các thương vụ M&A sản xuất tiêu dùng lớn vượt hạn ngạch 300M USD.' ),
			'22' => array( 'label' => '22. 2023 - Hnay', 'type' => 'text', 'default' => '2023 - Hnay' ),
			'23' => array( 'label' => '23. Đô thị &amp; Năng lượng', 'type' => 'text', 'default' => 'Đô thị &amp; Năng lượng' ),
			'24' => array( 'label' => '24. Tập trung xúc tiến cho chuỗi dự án năng lượng...', 'type' => 'textarea', 'default' => 'Tập trung xúc tiến cho chuỗi dự án năng lượng xanh sạch và cấu trúc tài sản hạ tầng quốc gia đón đầu xu hướng FDI.' ),
		),
		'thuvien' => array(
			'01' => array( 'label' => '1. TÀI LIỆU CHIẾN LƯỢC', 'type' => 'text', 'default' => 'TÀI LIỆU CHIẾN LƯỢC' ),
			'02' => array( 'label' => '2. Thư viện tài liệu', 'type' => 'text', 'default' => 'Thư viện tài liệu' ),
			'03' => array( 'label' => '3. TẢI TÀI LIỆU KHOA HỌC', 'type' => 'text', 'default' => 'TẢI TÀI LIỆU KHOA HỌC' ),
			'04' => array( 'label' => '4. Ấn phẩm &amp; Báo cáo phân tích', 'type' => 'text', 'default' => 'Ấn phẩm &amp; Báo cáo phân tích' ),
			'05' => array( 'label' => '5. Các tài liệu, cẩm nang và nghiên cứu vĩ mô đư...', 'type' => 'textarea', 'default' => 'Các tài liệu, cẩm nang và nghiên cứu vĩ mô được tổng hợp bởi bộ phận phân tích đầu tư của ANNAM PARTNERS.' ),
			'06' => array( 'label' => '6. Hồ sơ năng lực doanh nghiệp', 'type' => 'text', 'default' => 'Hồ sơ năng lực doanh nghiệp' ),
			'07' => array( 'label' => '7. Tổng hợp chi tiết đầy đủ hồ sơ năng lực điều...', 'type' => 'textarea', 'default' => 'Tổng hợp chi tiết đầy đủ hồ sơ năng lực điều hành tài chính, các giải pháp tư vấn tiêu chuẩn và tiểu sử ban lãnh đạo.' ),
			'08' => array( 'label' => '8. Tải xuống', 'type' => 'text', 'default' => 'Tải xuống' ),
			'09' => array( 'label' => '9. Báo cáo đầu tư bán niên', 'type' => 'text', 'default' => 'Báo cáo đầu tư bán niên' ),
			'10' => array( 'label' => '10. Phân tích các cơ hội sáp nhập tài sản công và...', 'type' => 'textarea', 'default' => 'Phân tích các cơ hội sáp nhập tài sản công và xu thế chuyển dịch dòng tiền FDI ngoài khâu bất động sản truyền thống.' ),
			'11' => array( 'label' => '11. Tải xuống', 'type' => 'text', 'default' => 'Tải xuống' ),
			'12' => array( 'label' => '12. Hướng dẫn đầu tư M&A', 'type' => 'text', 'default' => 'Hướng dẫn đầu tư M&A' ),
			'13' => array( 'label' => '13. Cẩm nang pháp lý căn bản bảo vệ đặc quyền cổ...', 'type' => 'textarea', 'default' => 'Cẩm nang pháp lý căn bản bảo vệ đặc quyền cổ đông thiểu số và lộ trình Due Diligence khi mua bán doanh nghiệp.' ),
			'14' => array( 'label' => '14. Tải xuống', 'type' => 'text', 'default' => 'Tải xuống' ),
		),
		'trangchu' => array(
			'01' => array( 'label' => '1. VỀ ANNAM PARTNERS', 'type' => 'text', 'default' => 'VỀ ANNAM PARTNERS' ),
			'02' => array( 'label' => '2. Định hình tầm nhìn chiến lược, gia tăng giá t...', 'type' => 'textarea', 'default' => 'Định hình tầm nhìn chiến lược, gia tăng giá trị đầu tư bền vững' ),
			'03' => array( 'label' => '3. ANNAM PARTNERS tự hào là một trong những tổ c...', 'type' => 'textarea', 'default' => 'ANNAM PARTNERS tự hào là một trong những tổ chức tư vấn đầu tư uy tín hàng đầu, sở hữu đội ngũ chuyên gia tài chính kinh nghiệm dày dặn, tập trung kiến thiết các cơ cấu tài chính tối ưu nhất cho quý doanh nghiệp.' ),
			'04' => array( 'label' => '4. Tìm hiểu thêm', 'type' => 'text', 'default' => 'Tìm hiểu thêm' ),
			'05' => array( 'label' => '5. Năm phát triển thị trường', 'type' => 'text', 'default' => 'Năm phát triển thị trường' ),
			'06' => array( 'label' => '6. Đồng hành cùng sự chuyển dịch kinh tế tư bản...', 'type' => 'textarea', 'default' => 'Đồng hành cùng sự chuyển dịch kinh tế tư bản tại Việt Nam và Đông Nam Á.' ),
			'07' => array( 'label' => '7. LĨNH VỰC HOẠT ĐỘNG', 'type' => 'text', 'default' => 'LĨNH VỰC HOẠT ĐỘNG' ),
			'08' => array( 'label' => '8. Dịch vụ tư vấn cao cấp', 'type' => 'text', 'default' => 'Dịch vụ tư vấn cao cấp' ),
			'09' => array( 'label' => '9. Chúng tôi cung cấp các gói tư vấn chuyên sâu...', 'type' => 'textarea', 'default' => 'Chúng tôi cung cấp các gói tư vấn chuyên sâu dành cho doanh nghiệp trong nước và các quỹ đầu tư đa quốc gia.' ),
			'10' => array( 'label' => '10. Cấu trúc tài chính', 'type' => 'text', 'default' => 'Cấu trúc tài chính' ),
			'11' => array( 'label' => '11. Thiết kế cấu trúc dòng tiền, nợ vay và vốn ch...', 'type' => 'textarea', 'default' => 'Thiết kế cấu trúc dòng tiền, nợ vay và vốn chủ sở hữu giúp doanh nghiệp tối ưu năng lực tài chính và thuế quan.' ),
			'12' => array( 'label' => '12. Tư vấn M&A', 'type' => 'text', 'default' => 'Tư vấn M&A' ),
			'13' => array( 'label' => '13. Đồng hành định giá, thương thảo, lập hồ sơ gi...', 'type' => 'textarea', 'default' => 'Đồng hành định giá, thương thảo, lập hồ sơ giao dịch sáp nhập hợp nhất bảo đảm bảo mật và tối đa hoá phần lợi ích.' ),
			'14' => array( 'label' => '14. Thu hút vốn ngoại', 'type' => 'text', 'default' => 'Thu hút vốn ngoại' ),
			'15' => array( 'label' => '15. Kết nối, thu thập chỉ số và bảo lãnh vốn đầu...', 'type' => 'textarea', 'default' => 'Kết nối, thu thập chỉ số và bảo lãnh vốn đầu tư mạo hiểm cũng như dài hạn từ quỹ quản lý châu Âu và Bắc Á.' ),
			'16' => array( 'label' => '16. Liên doanh quốc tế', 'type' => 'text', 'default' => 'Liên doanh quốc tế' ),
			'17' => array( 'label' => '17. Kiến thiết pháp nhân hỗn hợp và đàm phán hợp...', 'type' => 'textarea', 'default' => 'Kiến thiết pháp nhân hỗn hợp và đàm phán hợp tác chuyển giao công nghệ vững vàng nền móng pháp lý bản địa.' ),
			'18' => array( 'label' => '18. CHỈ SỐ PHÁT TRIỂN', 'type' => 'text', 'default' => 'CHỈ SỐ PHÁT TRIỂN' ),
			'19' => array( 'label' => '19. Năng lực cốt lõi', 'type' => 'text', 'default' => 'Năng lực cốt lõi' ),
			'20' => array( 'label' => '20. Bảo chứng bằng số liệu giao dịch và các dự án...', 'type' => 'textarea', 'default' => 'Bảo chứng bằng số liệu giao dịch và các dự án điều hành tái cấu trúc hiệu thành công.' ),
			'21' => array( 'label' => '21. ĐIỂM MẠNH NỔI BẬT', 'type' => 'text', 'default' => 'ĐIỂM MẠNH NỔI BẬT' ),
			'22' => array( 'label' => '22. Kiến tạo vị thế tài chính', 'type' => 'text', 'default' => 'Kiến tạo vị thế tài chính' ),
			'23' => array( 'label' => '23. toàn cầu', 'type' => 'text', 'default' => 'toàn cầu' ),
			'24' => array( 'label' => '24. Không chỉ tư vấn đầu tư thuần túy, ANNAM PART...', 'type' => 'textarea', 'default' => 'Không chỉ tư vấn đầu tư thuần túy, ANNAM PARTNERS cung cấp mạng lưới quan hệ sâu rộng giữa doanh nghiệp bản địa và dòng vốn đầu tư quốc tế. Chúng tôi định vị làm điểm tựa tài chính tin cậy đưa doanh nghiệp tự tin hội nhập.' ),
			'25' => array( 'label' => '25. Xem báo cáo năng lực', 'type' => 'text', 'default' => 'Xem báo cáo năng lực' ),
			'26' => array( 'label' => '26. Giao dịch thành công', 'type' => 'text', 'default' => 'Giao dịch thành công' ),
			'27' => array( 'label' => '27. Các dự án kêu gọi đầu tư, sáp nhập tài chính...', 'type' => 'textarea', 'default' => 'Các dự án kêu gọi đầu tư, sáp nhập tài chính hoàn tất bàn giao chuẩn chỉ.' ),
			'28' => array( 'label' => '28. Bảo toàn tài sản', 'type' => 'text', 'default' => 'Bảo toàn tài sản' ),
			'29' => array( 'label' => '29. Tỷ lệ kiểm soát phát triển tài sản ủy thác bì...', 'type' => 'textarea', 'default' => 'Tỷ lệ kiểm soát phát triển tài sản ủy thác bình ổn trước rủi ro tỷ giá.' ),
			'30' => array( 'label' => '30. Vòng xoay dòng tiền', 'type' => 'text', 'default' => 'Vòng xoay dòng tiền' ),
			'31' => array( 'label' => '31. Tỷ số tối ưu hóa chi phí sử dụng vốn lưu động...', 'type' => 'textarea', 'default' => 'Tỷ số tối ưu hóa chi phí sử dụng vốn lưu động thực tế thu về hàng năm.' ),
			'32' => array( 'label' => '32. HỒ SƠ KHÁCH HÀNG', 'type' => 'text', 'default' => 'HỒ SƠ KHÁCH HÀNG' ),
			'33' => array( 'label' => '33. Dự án tiêu biểu', 'type' => 'text', 'default' => 'Dự án tiêu biểu' ),
			'34' => array( 'label' => '34. Xem tất cả dự án', 'type' => 'text', 'default' => 'Xem tất cả dự án' ),
			'35' => array( 'label' => '35. Quy mô', 'type' => 'text', 'default' => 'Quy mô' ),
			'36' => array( 'label' => '36. Địa điểm', 'type' => 'text', 'default' => 'Địa điểm' ),
			'37' => array( 'label' => '37. Xem chi tiết', 'type' => 'text', 'default' => 'Xem chi tiết' ),
			'38' => array( 'label' => '38. Tập đoàn An Cường', 'type' => 'text', 'default' => 'Tập đoàn An Cường' ),
			'39' => array( 'label' => '39. Tài cấu trúc vốn', 'type' => 'text', 'default' => 'Tài cấu trúc vốn' ),
			'40' => array( 'label' => '40. Chuỗi bán lẻ Kim Long Retail', 'type' => 'text', 'default' => 'Chuỗi bán lẻ Kim Long Retail' ),
			'41' => array( 'label' => '41. Tư vấn M&A', 'type' => 'text', 'default' => 'Tư vấn M&A' ),
			'42' => array( 'label' => '42. Tổ hợp Logistics Miền Trung', 'type' => 'text', 'default' => 'Tổ hợp Logistics Miền Trung' ),
			'43' => array( 'label' => '43. Liên doanh chiến lược', 'type' => 'text', 'default' => 'Liên doanh chiến lược' ),
			'44' => array( 'label' => '44. Quy mô', 'type' => 'text', 'default' => 'Quy mô' ),
			'45' => array( 'label' => '45. Địa điểm', 'type' => 'text', 'default' => 'Địa điểm' ),
			'46' => array( 'label' => '46. Xem chi tiết', 'type' => 'text', 'default' => 'Xem chi tiết' ),
			'47' => array( 'label' => '47. DÙNG CHUNG PHÁT TRIỂN', 'type' => 'text', 'default' => 'DÙNG CHUNG PHÁT TRIỂN' ),
			'48' => array( 'label' => '48. Đối tác & Khách hàng', 'type' => 'text', 'default' => 'Đối tác & Khách hàng' ),
		),
		'cta' => array(
			'01' => array( 'label' => '1. HỢP TÁC ĐẦU TƯ BỀN VỮNG', 'type' => 'text', 'default' => 'HỢP TÁC ĐẦU TƯ BỀN VỮNG' ),
			'02' => array( 'label' => '2. Đồng hành cùng ANNAM PARTNERS trên hành trình...', 'type' => 'textarea', 'default' => 'Đồng hành cùng ANNAM PARTNERS trên hành trình kiến tạo giá trị' ),
			'03' => array( 'label' => '3. Chúng tôi cam kết đồng hành lâu dài cùng doan...', 'type' => 'textarea', 'default' => 'Chúng tôi cam kết đồng hành lâu dài cùng doanh nghiệp, tối ưu hoá cấu trúc vốn, kết nối các nguồn tài chính và mở rộng tiềm lực liên doanh toàn cầu.' ),
			'04' => array( 'label' => '4. Liên hệ tư vấn', 'type' => 'text', 'default' => 'Liên hệ tư vấn' ),
			'05' => array( 'label' => '5. Về chúng tôi', 'type' => 'text', 'default' => 'Về chúng tôi' ),
		),
		'hero' => array(
			'01' => array( 'label' => '1. ANNAM PARTNERS', 'type' => 'text', 'default' => 'ANNAM PARTNERS' ),
			'02' => array( 'label' => '2. FROM VISION TO VALUE', 'type' => 'text', 'default' => 'FROM VISION TO VALUE' ),
			'03' => array( 'label' => '3. Hợp tác ngay', 'type' => 'text', 'default' => 'Hợp tác ngay' ),
			'04' => array( 'label' => '4. Tìm hiểu dịch vụ', 'type' => 'text', 'default' => 'Tìm hiểu dịch vụ' ),
			'05' => array( 'label' => '5. Cuộn xuống', 'type' => 'text', 'default' => 'Cuộn xuống' ),
		),
		'leadercard' => array(
			'01' => array( 'label' => '1. Kinh nghiệm', 'type' => 'text', 'default' => 'Kinh nghiệm' ),
			'02' => array( 'label' => '2. Thành tựu', 'type' => 'text', 'default' => 'Thành tựu' ),
		),
	);
}

function annam_get_template_slug_map() {
	return array(
		'template-blog.php' => array( 'blog', 'cta' ),
		'template-dichvu.php' => array( 'dichvu', 'cta' ),
		'template-doitac.php' => array( 'doitac', 'cta' ),
		'template-duan.php' => array( 'duan', 'cta' ),
		'template-gioithieu.php' => array( 'gioithieu', 'cta' ),
		'template-lanhdao.php' => array( 'lanhdao', 'cta', 'leadercard' ),
		'template-lienhe.php' => array( 'lienhe' ),
		'template-nangluc.php' => array( 'nangluc', 'cta' ),
		'template-quytrinh.php' => array( 'quytrinh', 'cta' ),
		'template-thanhtuu.php' => array( 'thanhtuu', 'cta' ),
		'template-thuvien.php' => array( 'thuvien', 'cta' ),
		'template-trangchu.php' => array( 'trangchu', 'hero', 'cta' ),
	);
}

function annam_get_group_labels() {
	return array(
		'blog' => 'Trang Blog',
		'dichvu' => 'Trang Dịch vụ',
		'doitac' => 'Trang Đối tác',
		'duan' => 'Trang Dự án',
		'gioithieu' => 'Trang Giới thiệu',
		'lanhdao' => 'Trang Ban lãnh đạo',
		'lienhe' => 'Trang Liên hệ',
		'nangluc' => 'Trang Năng lực',
		'quytrinh' => 'Trang Quy trình',
		'thanhtuu' => 'Trang Thành tựu',
		'thuvien' => 'Trang Thư viện',
		'trangchu' => 'Trang chủ',
		'cta' => 'Khối kêu gọi hành động (cuối trang)',
		'hero' => 'Banner đầu trang chủ',
		'leadercard' => 'Nhãn thẻ lãnh đạo (dùng chung)',
	);
}

/**
 * Lay gia tri 1 field da luu (post meta) cho 1 trang cu the.
 * Neu chua co du lieu luu, tra ve gia tri mac dinh (dung nguyen ban thiet ke goc).
 */
function annam_field( $page_id, $field_key, $default = '' ) {
	$value = get_post_meta( $page_id, 'annam_' . $field_key, true );
	if ( $value === '' || $value === false ) {
		return $default;
	}
	return $value;
}

/**
 * Dang ky khung "Noi dung trang (ANNAM)" tren man hinh Edit Page.
 */
function annam_register_content_meta_box() {
	add_meta_box(
		'annam_page_content',
		'Nội dung trang (ANNAM) — chỉnh sửa văn bản hiển thị ngoài giao diện',
		'annam_render_content_meta_box',
		'page',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'annam_register_content_meta_box' );

function annam_render_content_meta_box( $post ) {
	$template = get_post_meta( $post->ID, '_wp_page_template', true );
	$map      = annam_get_template_slug_map();
	$registry = annam_get_fields_registry();
	$labels   = annam_get_group_labels();

	if ( empty( $template ) || ! isset( $map[ $template ] ) ) {
		echo '<p>Trang này chưa gán template hỗ trợ chỉnh sửa nội dung, hoặc chưa lưu Page Attributes. Hãy chọn đúng Template ở khung "Page Attributes" bên phải, sau đó bấm Update để khung này hiện các trường nội dung.</p>';
		return;
	}

	wp_nonce_field( 'annam_save_content_fields', 'annam_content_nonce' );

	$slugs = $map[ $template ];
	foreach ( $slugs as $slug ) {
		if ( empty( $registry[ $slug ] ) ) {
			continue;
		}
		echo '<h3 style="margin-top:18px;border-bottom:1px solid #ddd;padding-bottom:6px;">' . esc_html( isset( $labels[ $slug ] ) ? $labels[ $slug ] : $slug ) . '</h3>';
		echo '<div class="annam-fields-wrap">';
		foreach ( $registry[ $slug ] as $key => $field ) {
			$field_key = $slug . '_' . $key;
			$value     = annam_field( $post->ID, $field_key, $field['default'] );
			echo '<p><label style="font-weight:600;display:block;margin-bottom:4px;">' . esc_html( $field['label'] ) . '</label>';
			if ( 'textarea' === $field['type'] ) {
				echo '<textarea name="annam_field[' . esc_attr( $field_key ) . ']" rows="3" style="width:100%;">' . esc_textarea( $value ) . '</textarea>';
			} else {
				echo '<input type="text" name="annam_field[' . esc_attr( $field_key ) . ']" value="' . esc_attr( $value ) . '" style="width:100%;" />';
			}
			echo '</p>';
		}
		echo '</div>';
	}
}

function annam_save_content_meta_box( $post_id ) {
	if ( ! isset( $_POST['annam_content_nonce'] ) || ! wp_verify_nonce( $_POST['annam_content_nonce'], 'annam_save_content_fields' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['annam_field'] ) && is_array( $_POST['annam_field'] ) ) {
		foreach ( $_POST['annam_field'] as $key => $value ) {
			$key = sanitize_key( $key );
			update_post_meta( $post_id, 'annam_' . $key, wp_kses_post( wp_unslash( $value ) ) );
		}
	}

	annam_sync_post_content( $post_id );
}
add_action( 'save_post_page', 'annam_save_content_meta_box' );

/* ==========================================================================
   9. DONG BO NOI DUNG THAT VAO post_content (khong anh huong giao dien)
   Muc dich: de Pages list, SEO Score, Readability Score, REST API, export...
   deu doc duoc noi dung day du - trong khi frontend van 100% lay tu template
   PHP hardcode (khong goi the_content() nen thiet ke khong bao gio bi vo).
   ========================================================================== */

/**
 * Ghep toan bo cac field dang hien co cua 1 trang thanh 1 doan text/HTML
 * don gian de luu vao post_content.
 */
/**
 * Danh sach trang lien quan de tu dong chen internal link theo tung template.
 * Key = template file, value = danh sach slug trang (post_name) can lien ket toi.
 */
function annam_get_related_pages_map() {
	return array(
		'template-blog.php'       => array( 'gioi-thieu', 'dich-vu' ),
		'template-dichvu.php'     => array( 'gioi-thieu', 'du-an' ),
		'template-doitac.php'     => array( 'gioi-thieu', 'dich-vu' ),
		'template-duan.php'       => array( 'dich-vu', 'gioi-thieu' ),
		'template-gioithieu.php'  => array( 'dich-vu', 'lien-he' ),
		'template-lanhdao.php'    => array( 'gioi-thieu', 'lien-he' ),
		'template-lienhe.php'     => array( 'gioi-thieu', 'dich-vu' ),
		'template-nangluc.php'    => array( 'gioi-thieu', 'dich-vu' ),
		'template-quytrinh.php'   => array( 'dich-vu', 'lien-he' ),
		'template-thanhtuu.php'   => array( 'du-an', 'gioi-thieu' ),
		'template-thuvien.php'    => array( 'gioi-thieu', 'blog' ),
		'template-trangchu.php'   => array( 'gioi-thieu', 'dich-vu', 'lien-he' ),
	);
}

/**
 * Doan gia tri text co phai dang "tieu de phu / eyebrow" hay khong, de quyet
 * dinh xuat ra the <h2> (tot cho SEO - Yoast "keyphrase in subheading") thay vi <p>.
 * Heuristic: cau ngan (<= 8 tu) va khong ket thuc bang dau cham/hoi/than
 * thi coi la tieu de; con lai la doan van thuong.
 */
function annam_is_heading_like( $text ) {
	$text = trim( $text );
	if ( '' === $text ) {
		return false;
	}
	$word_count = str_word_count( $text, 0, 'áàảãạăắằẳẵặâấầẩẫậđéèẻẽẹêếềểễệíìỉĩịóòỏõọôốồổỗộơớờởỡợúùủũụưứừửữựýỳỷỹỵÁÀẢÃẠĂẮẰẲẴẶÂẤẦẨẪẬĐÉÈẺẼẸÊẾỀỂỄỆÍÌỈĨỊÓÒỎÕỌÔỐỒỔỖỘƠỚỜỞỠỢÚÙỦŨỤƯỨỪỬỮỰÝỲỶỸỴ' );
	$ends_with_punct = (bool) preg_match( '/[\.\?\!]$/u', $text );
	return ( $word_count <= 8 && ! $ends_with_punct );
}

function annam_build_post_content_from_fields( $post_id ) {
	$template = get_post_meta( $post_id, '_wp_page_template', true );
	$map      = annam_get_template_slug_map();
	$registry = annam_get_fields_registry();

	if ( empty( $template ) || ! isset( $map[ $template ] ) ) {
		return '';
	}

	$parts = array();

	// 1. Anh dai dien co alt text (Yoast: "Images" + "Keyphrase in image alt").
	$title    = get_the_title( $post_id );
	$img_url  = get_the_post_thumbnail_url( $post_id, 'large' );
	if ( ! $img_url ) {
		// Dung lai 1 anh minh hoa da co san trong theme (khong tang tai nguyen moi).
		$img_url = 'https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80';
	}
	$parts[] = '<img src="' . esc_url( $img_url ) . '" alt="' . esc_attr( $title ) . '" />';

	// 2. Cac field noi dung: tieu de ngan -> <h2>, doan van dai -> <p>.
	foreach ( $map[ $template ] as $slug ) {
		if ( empty( $registry[ $slug ] ) ) {
			continue;
		}
		foreach ( $registry[ $slug ] as $key => $field ) {
			$field_key = $slug . '_' . $key;
			$value     = annam_field( $post_id, $field_key, $field['default'] );
			$value     = trim( (string) $value );
			if ( '' === $value ) {
				continue;
			}
			if ( annam_is_heading_like( $value ) ) {
				$parts[] = '<h2>' . esc_html( $value ) . '</h2>';
			} else {
				$parts[] = '<p>' . esc_html( $value ) . '</p>';
			}
		}
	}

	// 3. Internal links toi cac trang lien quan (Yoast: "Internal links").
	$related_map = annam_get_related_pages_map();
	if ( ! empty( $related_map[ $template ] ) ) {
		$links = array();
		foreach ( $related_map[ $template ] as $rel_slug ) {
			$rel_page = get_page_by_path( $rel_slug );
			if ( $rel_page && (int) $rel_page->ID !== (int) $post_id ) {
				$links[] = '<a href="' . esc_url( get_permalink( $rel_page->ID ) ) . '">' . esc_html( get_the_title( $rel_page->ID ) ) . '</a>';
			}
		}
		if ( ! empty( $links ) ) {
			$parts[] = '<p>Xem thêm: ' . implode( ' | ', $links ) . '</p>';
		}
	}

	return implode( "\n", $parts );
}

/**
 * Tu dong dien Yoast Meta Description tu doan van dau tien, neu chua ai
 * tu tay nhap. Khong ghi de neu da co san (ton trong lua chon cua nguoi dung).
 */
function annam_maybe_set_yoast_meta_description( $post_id, $content ) {
	$existing = get_post_meta( $post_id, '_yoast_wpseo_metadesc', true );
	if ( ! empty( $existing ) ) {
		return;
	}
	$plain = wp_strip_all_tags( $content );
	$plain = trim( preg_replace( '/\s+/u', ' ', $plain ) );
	if ( '' === $plain ) {
		return;
	}
	$desc = mb_substr( $plain, 0, 155 );
	if ( mb_strlen( $plain ) > 155 ) {
		$desc = rtrim( $desc ) . '…';
	}
	update_post_meta( $post_id, '_yoast_wpseo_metadesc', $desc );
}

/**
 * Ghi de post_content bang ban tong hop noi dung that.
 * Dung remove_action/add_action de tranh vong lap vo han khi wp_update_post()
 * lai kich hoat chinh hook save_post_page nay.
 */
function annam_sync_post_content( $post_id ) {
	$content = annam_build_post_content_from_fields( $post_id );

	if ( '' === $content ) {
		return;
	}

	remove_action( 'save_post_page', 'annam_save_content_meta_box' );

	wp_update_post( array(
		'ID'           => $post_id,
		'post_content' => $content,
	) );

	add_action( 'save_post_page', 'annam_save_content_meta_box' );

	annam_maybe_set_yoast_meta_description( $post_id, $content );
}

/**
 * Chay 1 lan duy nhat: dien lai post_content that cho toan bo trang da ton tai
 * san (do ban theme cu chi tao dong placeholder). Khong can xoa/tao lai trang,
 * khong dung the_content() nen giao dien khong doi.
 */
function annam_backfill_post_content_once() {
	if ( get_option( 'annam_content_backfilled_v2' ) ) {
		return;
	}

	$map = annam_get_template_slug_map();

	$pages = get_posts( array(
		'post_type'      => 'page',
		'post_status'    => 'any',
		'posts_per_page' => -1,
		'meta_key'       => '_wp_page_template',
		'meta_value'     => array_keys( $map ),
		'meta_compare'   => 'IN',
	) );

	foreach ( $pages as $page ) {
		annam_sync_post_content( $page->ID );
	}

	update_option( 'annam_content_backfilled_v2', 1 );
}
add_action( 'admin_init', 'annam_backfill_post_content_once' );

