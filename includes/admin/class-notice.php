<?php
namespace PRAD;

defined( 'ABSPATH' ) || exit;

/**
 * Plugin Notice
 */
class Notice {

	/**
	 * Notice Constructor
	 */
	public function __construct() {
		include_once ABSPATH . 'wp-admin/includes/plugin.php';

		add_action( 'admin_notices', array( $this, 'install_notice_callback' ) );
		add_action( 'wp_ajax_prad_install', array( $this, 'install_activate_plugin' ) );
		add_action( 'wp_ajax_prad_dismiss_notice', array( $this, 'dismiss_notice_callback' ) );
	}

	/**
	 * Dismiss Notice Callback
	 *
	 * @since v.1.0.0
	 * @return NULL
	 */
	public function dismiss_notice_callback() {
		if ( ! ( isset( $_REQUEST['wpnonce'] ) && wp_verify_nonce( sanitize_key( wp_unslash( $_REQUEST['wpnonce'] ) ), 'prad-nonce' ) ) ) {
			return;
		}
		update_option( 'prad_dismiss_notice', 'yes' );
	}

	/**
	 * Installation Notice HTML
	 *
	 * @since v.1.0.0
	 * @return STRING | HTML
	 */
	public function install_notice_callback() {
		if ( function_exists( 'get_woocommerce_currency_symbol' ) ) {
			return;
		}
		$this->notice_css();
		$this->notice_js();
		?>
			<div class="prad-pro-notice prad-wc-install wc-install">
				<img width="100" src="<?php echo esc_url( PRAD_URL . 'assets/img/woocommerce.png' ); ?>" alt="logo" />
				<div class="prad-install-body">
					<h3><?php esc_html_e( 'Welcome to WowAddons.', 'product-blocks' ); ?></h3>
					<p><?php esc_html_e( 'WowAddons is a WooCommerce-based plugin. So you need to installed & activate WooCommerce to start using WowAddons.', 'product-blocks' ); ?></p>
					<a class="wc-install-btn button button-primary" href="<?php echo esc_url( add_query_arg( array( 'action' => 'prad_install' ), admin_url() ) ); ?>"><span class="dashicons dashicons-image-rotate"></span><?php esc_html_e( 'Install & Activate WooCommerce', 'product-blocks' ); ?></a>
					<div id="installation-msg"></div>
				</div>
			</div>
			<?php
	}

	/**
	 * Plugin Install and Active Action
	 *
	 * @since v.1.6.8
	 * @return STRING | Redirect URL
	 */
	public function install_activate_plugin() {
		$plugin = 'woocommerce';
		if ( ! file_exists( WP_PLUGIN_DIR . '/' . $plugin . '/' . $plugin . '.php' ) ) {
			include ABSPATH . 'wp-admin/includes/plugin-install.php';
			include ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';

			if ( ! class_exists( 'Plugin_Upgrader' ) ) {
				include ABSPATH . 'wp-admin/includes/class-plugin-upgrader.php';
			}
			if ( ! class_exists( 'WP_Ajax_Upgrader_Skin' ) ) {
				include ABSPATH . 'wp-admin/includes/class-wp-ajax-upgrader-skin.php';
			}

			$api = plugins_api(
				'plugin_information',
				array(
					'slug'   => $plugin,
					'fields' => array(
						'sections' => false,
					),
				)
			);

			if ( is_wp_error( $api ) ) {
                wp_die( $api ); //phpcs:ignore
			}

			$upgrader       = new \Plugin_Upgrader( new \WP_Ajax_Upgrader_Skin( compact( 'title', 'url', 'nonce', 'plugin', 'api' ) ) );
			$install_result = $upgrader->install( $api->download_link );

			$skin           = new \WP_Ajax_Upgrader_Skin();
			$upgrader       = new \Plugin_Upgrader( $skin );
			$install_result = $upgrader->install( $api->download_link );

			if ( ! is_wp_error( $install_result ) ) {
				activate_plugin( $plugin . '/' . $plugin . '.php' );
			}
		} else {
			activate_plugin( $plugin . '/' . $plugin . '.php' );
		}

		if ( wp_doing_ajax() || is_network_admin() || isset( $_GET['activate-multi'] ) || isset( $_POST['action'] ) && 'activate-selected' == sanitize_text_field( $_POST['action'] ) ) {
			return;
		}

		return wp_send_json_success( admin_url( 'admin.php?page=prad-dashboard#dashboard' ) );
	}

	/**
	 * Installation Notice CSS
	 *
	 * @since v.1.0.0
	 * @return STRING || CSS
	 */
	public function notice_css() {
		?>
		<style type="text/css">
			.prad-wc-install {
				display: flex;
				align-items: center;
				background: #fff;
				margin-top: 30px !important;
				/*width: calc(100% - 65px);*/
				border: 1px solid #ccd0d4;
				padding: 4px !important;
				border-radius: 4px;
				border-left: 3px solid #46b450;
				line-height: 0;
				gap: 15px;
				padding: 15px 10px !important;
			}
			.prad-wc-install img {
				width: 100px;
			}
			.prad-install-body {
				-ms-flex: 1;
				flex: 1;
			}
			.prad-install-body.prad-image-banner {
				padding: 0px !important;
			}
			.prad-install-body.prad-image-banner img {
				width: 100%;
			}
			.prad-install-body>div {
				max-width: 450px;
				margin-bottom: 20px !important;
			}
			.prad-install-body h3 {
				margin: 0 !important;
				font-size: 20px;
				margin-bottom: 10px !important;
				line-height: 1;
			}
			.prad-pro-notice .wc-install-btn,
			.wp-core-ui .prad-wc-active-btn {
				display: inline-flex;
				align-items: center;
				padding: 3px 20px !important;
			}
			.prad-pro-notice.loading .wc-install-btn {
				opacity: 0.7;
				pointer-events: none;
			}
			.prad-wc-install.wc-install .dashicons {
				display: none;
				animation: dashicons-spin 1s infinite;
				animation-timing-function: linear;
			}
			.prad-wc-install.wc-install.loading .dashicons {
				display: inline-block;
				margin-right: 5px !important;
			}
			@keyframes dashicons-spin {
				0% {
					transform: rotate(0deg);
				}
				100% {
					transform: rotate(360deg);
				}
			}
			.prad-wc-install .wc-dismiss-notice {
				position: relative;
				text-decoration: none;
				float: right;
				right: 5px;
				display: flex;
				align-items: center;
			}
			.prad-wc-install .wc-dismiss-notice .dashicons {
				display: flex;
				text-decoration: none;
				animation: none;
				align-items: center;
			}
			.prad-pro-notice {
				position: relative;
				border-left: 3px solid #FF176B;
			}
			.prad-pro-notice .prad-install-body h3 {
				font-size: 20px;
				margin-bottom: 5px !important;
			}
			.prad-pro-notice .prad-install-body>div {
				max-width: 800px;
				margin-bottom: 0 !important;
			}
			.prad-pro-notice .button-hero {
				padding: 8px 14px !important;
				min-height: inherit !important;
				line-height: 1 !important;
				box-shadow: none;
				border: none;
				transition: 400ms;
				background: #46b450;
			}
			.prad-pro-notice .button-hero:hover,
			.wp-core-ui .prad-pro-notice .button-hero:active {
				background: #389e41;
			}
			.prad-pro-notice .prad-btn-notice-pro {
				background: #e5561e;
				color: #fff;
			}
			.prad-pro-notice .prad-btn-notice-pro:hover,
			.prad-pro-notice .prad-btn-notice-pro:focus {
				background: #ce4b18;
			}
			.prad-pro-notice .button-hero:hover,
			.prad-pro-notice .button-hero:focus {
				border: none;
				box-shadow: none;
			}
			.prad-pro-notice .prad-promotional-dismiss-notice {
				background-color: #000000;
				padding-top: 0px !important;
				position: absolute;
				right: 0;
				top: 0px;
				padding: 10px 10px 14px !important;
				border-radius: 0 0 0 4px;
				border: 1px solid;
				display: inline-block;
				color: #fff;
			}
			.prad-eid-notice p {
				margin: 0 !important;
				color: #f7f7f7;
				font-size: 16px;
			}
			.prad-eid-notice p.prad-eid-offer {
				color: #fff;
				font-weight: 700;
				font-size: 18px;
			}
			.prad-eid-notice p.prad-eid-offer a {
				background-color: #ffc160;
				padding: 8px 12px !important;
				border-radius: 4px;
				color: #000;
				font-size: 14px;
				margin-left: 3px !important;
				text-decoration: none;
				font-weight: 500;
				position: relative;
				top: -4px;
			}
			.prad-eid-notice p.prad-eid-offer a:hover {
				background-color: #edaa42;
			}
			.prad-install-body .prad-promotional-dismiss-notice {
				right: 4px;
				top: 3px;
				border-radius: unset !important;
				padding: 10px 8px 12px !important;
				text-decoration: none;
			}
			.prad-notice {
				background: #fff;
				border: 1px solid #c3c4c7;
				border-left-color: #037FFF !important;
				border-left-width: 4px;
				border-radius: 4px 0px 0px 4px;
				box-shadow: 0 1px 1px rgba(0, 0, 0, .04);
				padding: 0px !important;
				margin: 40px 20px 0 2px !important;
				clear: both;
			}
			.prad-notice .prad-notice-container {
				display: flex;
				width: 100%;
			}
			.prad-notice .prad-notice-container a {
				text-decoration: none;
			}
			.prad-notice .prad-notice-container a:visited {
				color: white;
			}
			.prad-notice .prad-notice-container img {
				width: 100%;
				max-width: 30px !important;
				padding: 12px !important;
			}
			.prad-notice .prad-notice-image {
				display: flex;
				align-items: center;
				flex-direction: column;
				justify-content: center;
				background-color: #f4f4ff;
			}
			.prad-notice .prad-notice-image img {
				max-width: 100%;
			}
			.prad-notice .prad-notice-content {
				width: 100%;
				margin: 5px !important;
				padding: 8px !important;
				display: flex;
				flex-direction: column;
				gap: 0px;
			}
			.prad-notice .prad-notice-prad-button {
				max-width: fit-content;
				text-decoration: none;
				padding: 7px 12px !important;
				font-size: 12px;
				color: white;
				border: none;
				border-radius: 2px;
				cursor: pointer;
				margin-top: 6px !important;
				background-color: #e5561e;
			}
			.prad-notice-heading {
				font-size: 18px;
				font-weight: 500;
				color: #1b2023;
			}
			.prad-notice-content-header {
				display: flex;
				justify-content: space-between;
				align-items: center;
			}
			.prad-notice-close .dashicons-no-alt {
				font-size: 25px;
				height: 26px;
				width: 25px;
				cursor: pointer;
				color: #585858;
			}
			.prad-notice-close .dashicons-no-alt:hover {
				color: red;
			}
			.prad-notice-content-body {
				font-size: 12px;
				color: #343b40;
			}
			.prad-bold {
				font-weight: bold;
			}
			a.prad-pro-dismiss:focus {
				outline: none;
				box-shadow: unset;
			}
			.prad-free-notice .loading,
			.prad-notice .loading {
				width: 16px;
				height: 16px;
				border: 3px solid #FFF;
				border-bottom-color: transparent;
				border-radius: 50%;
				display: inline-block;
				box-sizing: border-box;
				animation: rotation 1s linear infinite;
				margin-left: 10px !important;
			}
			a.prad-notice-prad-button:hover {
				color: #fff !important;
			}
			.prad-notice .prad-link-wrap {
				margin-top: 10px !important;
			}
			.prad-notice .prad-link-wrap a {
				margin-right: 4px !important;
			}
			.prad-notice .prad-link-wrap a:hover {
				background-color: #ce4b18;
			}
			body .prad-notice .prad-link-wrap>a.prad-notice-skip {
				background: none !important;
				border: 1px solid #e5561e;
				color: #e5561e;
				padding: 6px 15px !important;
			}
			body .prad-notice .prad-link-wrap>a.prad-notice-skip:hover {
				background: #ce4b18 !important;
			}
			@keyframes rotation {
				0% {
					transform: rotate(0deg);
				}
				100% {
					transform: rotate(360deg);
				}
			}
		</style>
		<?php
	}

	/**
	 * Installation Notice JS
	 *
	 * @since v.1.0.0
	 * @return STRING | JS
	 */
	public function notice_js() {
		?>
		<script type="text/javascript">
			jQuery(document).ready(function($) {
				'use strict';
				$(document).on('click', '.wc-install-btn', function(e) {
					e.preventDefault();
					const $that = $(this);
					$.ajax({
						type: 'POST',
						url: ajaxurl,
						data: {
							install_plugin: 'woocommerce',
							action: 'prad_install'
						},
						beforeSend: function() {
							$that.parents('.wc-install').addClass('loading');
						},
						success: function(response) {
							window.location.reload()
						},
						complete: function() {
							// $that.parents('.wc-install').removeClass('loading');
						}
					});
				});

				// Dismiss notice
				$(document).on('click', '.wc-dismiss-notice', function(e) {
					e.preventDefault();
					const that = $(this);

					$.ajax({
						url: that.data('ajax'),
						type: 'POST',
						data: {
							action: 'prad_dismiss_notice',
							wpnonce: that.data('security')
						},
						success: function(data) {
							that.parents('.wc-install').hide("slow", function() {
								that.parents('.wc-install').remove();
							});
						},
						error: function(xhr) {
							console.log('Error occured. Please try again' + xhr.statusText + xhr.responseText);
						},
					});
				});
			});
		</script>
		<?php
	}
}
