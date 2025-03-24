<?php
/**
 * Options Action.
 *
 * @package PRAD\Options
 * @since v.1.0.0
 */

namespace PRAD;

defined( 'ABSPATH' ) || exit;

/**
 * Options class.
 */
class Options {

	/**
	 * Setup class.
	 *
	 * @since v.1.0.0
	 */
	public function __construct() {
		add_action( 'admin_init', array( $this, 'handle_external_redirects' ) );
		add_action( 'admin_menu', array( $this, 'menu_page_callback' ) );
		add_action( 'in_admin_header', array( $this, 'remove_all_notices' ) );
		add_filter( 'plugin_row_meta', array( $this, 'plugin_settings_meta' ), 10, 2 );
		// add_filter( 'plugin_action_links_' . PRAD_BASE, array( $this, 'plugin_action_links_callback' ) );
	}

	/**
	 * Plugin Page Menu Add
	 *
	 * @since v.1.0.0
	 *
	 * @param string $links New Option Links.
	 * @param string $file  Plugin file name.
	 *
	 * @return ARRAY
	 */
	public function plugin_settings_meta( $links, $file ) {
		if ( strpos( $file, 'product-addons.php' ) !== false ) {
			$new_links = array(
				'prad_docs'     => '<a href="#" target="_blank">' . esc_html__( 'Docs', 'product-addons' ) . '</a>',
				'prad_tutorial' => '<a href="https://www.youtube.com/@wpxpo" target="_blank">' . esc_html__( 'Tutorials', 'product-addons' ) . '</a>',
				'prad_support'  => '<a href="https://www.wpxpo.com/contact/" target="_blank">' . esc_html__( 'Support', 'product-addons' ) . '</a>',
			);
			$links     = array_merge( $links, $new_links );
		}
		return $links;
	}

	/**
	 * Settings Pro Update Link
	 *
	 * @since v.1.0.0
	 *
	 * @param string $links New Option Links.
	 * @return ARRAY
	 */
	public function plugin_action_links_callback( $links ) {
		$setting_link = array(
			'prad_pro' => '<a href="https://www.wpxpo.com/product-addons-for-woocommerce/" style="color:#eb0101;" target="_blank">' . esc_html__( 'Get Pro', 'product-addons' ) . '</a>',
		);
		return array_merge( $setting_link, $links );
	}

	/**
	 * Admin Menu Option Page
	 *
	 * @since v.1.0.0
	 * @return void
	 */
	public static function menu_page_callback() {
		add_menu_page(
			__( 'WowAddons', 'product-addons' ),
			__( 'WowAddons', 'product-addons' ),
			'manage_options',
			'prad-dashboard',
			array( self::class, 'tab_page_content' ),
			PRAD_URL . '/assets/img/logo-menu.svg',
			59.5
		);

		add_submenu_page(
			'prad-dashboard',
			__( 'WowAddons Dashboard', 'ultimate-post' ),
			__( 'Dashboard', 'ultimate-post' ),
			'manage_options',
			'prad-dashboard'
		);

		$menu_lists              = array();
		$menu_lists['lists']     = esc_html__( 'Option Lists', 'product-addons' );
		$menu_lists['analytics'] = esc_html__( 'Analytics', 'product-addons' );
		// $menu_lists['settings']  = esc_html__( 'Settings', 'product-addons' );

		// if ( is_plugin_active( 'product-addons-pro/product-addons-pro.php' ) ) {
		// 	$menu_lists['license'] = esc_html__( 'License', 'product-addons' );
		// }
		foreach ( $menu_lists as $key => $val ) {
			add_submenu_page(
				'prad-dashboard',
				$val,
				$val,
				'manage_options',
				'prad-dashboard#' . $key,
				array( __CLASS__, 'render_main' )
			);
		}
		/*
		if ( ! product_addons()->is_lc_active() ) {
			add_submenu_page(
				'prad-dashboard',
				'',
				esc_html__( 'Upgrade to Pro', 'product-addons' ),
				'manage_options',
				'go_prad_pro',
				array( self::class, 'handle_external_redirects' )
			);
		}
		*/
	}

	/**
	 * Go to Pro URL Redirect
	 *
	 * @since v.1.0.0
	 * @return NULL
	 */
	public function handle_external_redirects() {
        if ( empty( $_GET['page'] ) ) {     // @codingStandardsIgnoreLine
			return;
		}
        if ( 'go_prad_pro' === sanitize_text_field( $_GET['page'] ) ) {   // @codingStandardsIgnoreLine
			wp_safe_redirect( 'https://www.wpxpo.com/product-addons-for-woocommerce/' );
			die();
		}
	}

	/**
	 * Initial Plugin Setting
	 *
	 * @since v.1.0.0
	 * @return void
	 */
	public static function tab_page_content() {
		echo wp_kses( '<div id="prad-dashboard-wrap"></div>', apply_filters( 'get_prad_allowed_html_tags', array() ) );
	}

	/**
	 * Remove All Notification From Menu Page
	 *
	 * @since v.1.0.0
	 * @return void
	 */
	public static function remove_all_notices() {
		$page = isset( $_GET['page'] ) ? sanitize_text_field( wp_unslash($_GET['page']) ) : ''; // phpcs:ignore
		if ( 'prad-dashboard' === $page ) {
			remove_all_actions( 'admin_notices' );
			remove_all_actions( 'all_admin_notices' );
		}
	}
}
