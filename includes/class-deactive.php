<?php //phpcs:ignore
/**
 * Deactivation Action.
 *
 * @package PRAD\Deactive
 * @since v.1.0.4
 */
namespace PRAD;

defined( 'ABSPATH' ) || exit;

/**
 * Deactive class.
 */
class Deactive {

	private $PLUGIN_NAME    = 'WowAddons'; //phpcs:ignore
	private $PLUGIN_SLUG    = 'product-addons'; //phpcs:ignore
	private $PLUGIN_VERSION = PRAD_VER; //phpcs:ignore
	private $API_ENDPOINT   = 'https://inside.wpxpo.com'; //phpcs:ignore

	/**
	 * Setup class.s
	 *
	 * @since v.1.1.0
	 */
	public function __construct() {
		global $pagenow;
		if ( 'plugins.php' === $pagenow ) {
			add_action( 'admin_footer', array( $this, 'get_source_data_callback' ) );
		}
		add_action( 'wp_ajax_prad_deactive_plugin', array( $this, 'send_plugin_data' ) );
	}

	/**
	 * Get plugin data response based on the specified request type.
	 *
	 * @since 1.0.0
	 *
	 * @param string $type The type of data request (e.g., 'version', 'info').
	 *
	 * @return array Associative array of plugin product data.
	 */
	public function send_plugin_data( $type ) {

		if ( current_user_can( 'manage_options' ) ) {
			$data         = $this->get_required_data();
			$data['type'] = $type ? $type : 'deactive';
			$form_data = isset($_POST) ? product_addons()->sanitize_rest_params($_POST) : array(); //phpcs:Ignore

			if ( isset( $form_data['action'] ) ) {
				unset( $form_data['action'] );
			}
			$response = wp_remote_post(
				$this->API_ENDPOINT, //phpcs:ignore
				array(
					'method'      => 'POST',
					'timeout'     => 120,
					'redirection' => 5,
					'headers'     => array(
						'user-agent' => 'wpxpo/' . md5( esc_url( home_url() ) ) . ';',
						'Accept'     => 'application/json',
					),
					'blocking'    => true,
					'httpversion' => '1.0',
					'body'        => array_merge( $data, $form_data ),
				)
			);

			return $response;
		}
	}

	/**
	 * Get settings parameters related to plugin deactivation.
	 *
	 * @since 1.0.0
	 *
	 * @return array Associative array of deactivation form settings.
	 */
	public function get_deactive_settings() {
		$attr = array(
			array(
				'id'    => 'no-need',
				'input' => false,
				'text'  => __( 'I no longer need the plugin.', 'product-addons' ),
			),
			array(
				'id'          => 'better-plugin',
				'input'       => true,
				'text'        => __( 'I found a better plugin.', 'product-addons' ),
				'placeholder' => __( 'Please share which plugin.', 'product-addons' ),
			),
			array(
				'id'          => 'stop-working',
				'input'       => true,
				'text'        => __( 'The plugin suddenly stopped working.', 'product-addons' ),
				'placeholder' => __( 'Please share more details.', 'product-addons' ),
			),
			array(
				'id'    => 'not-working',
				'input' => false,
				'text'  => __( 'I could not get the plugin to work.', 'product-addons' ),
			),
			array(
				'id'    => 'temporary-deactivation',
				'input' => false,
				'text'  => __( "It's a temporary deactivation.", 'product-addons' ),
			),
			array(
				'id'          => 'other',
				'input'       => true,
				'text'        => __( 'Other.', 'product-addons' ),
				'placeholder' => __( 'Please share the reason.', 'product-addons' ),
			),
		);
		return $attr;
	}

	/**
	 * Output the HTML, CSS, and JS for the deactivation view.
	 *
	 * @since 1.0.0
	 */
	public function get_source_data_callback() {
		$this->deactive_html_container();
		$this->deactive_container_css();
		$this->deactive_container_js();
	}

	/**
	 * Output the HTML.
	 *
	 * @since 1.0.0
	 */
	public function deactive_html_container() {
		?>
		<div class="prad-modal" id="prad-deactive-modal">
			<div class="prad-modal-wrap">
			
				<div class="prad-modal-header">
					<h2><?php esc_html_e( 'Quick Feedback', 'product-addons' ); ?></h2>
					<button class="prad-modal-cancel"><span class="dashicons dashicons-no-alt"></span></button>
				</div>

				<div class="prad-modal-body">
					<h3><?php esc_html_e( 'If you have a moment, please let us know why you are deactivating WowAddons:', 'product-addons' ); ?></h3>
					<ul class="prad-modal-input">
						<?php foreach ( $this->get_deactive_settings() as $key => $setting ) { ?>
							<li>
								<label>
									<input type="radio" <?php echo 0 == $key ? 'checked="checked"' : ''; ?> id="<?php echo esc_attr( $setting['id'] ); ?>" name="<?php echo esc_attr( $this->PLUGIN_SLUG ); ?>" value="<?php echo esc_attr( $setting['text'] ); ?>">
									<div class="prad-reason-text"><?php echo esc_html( $setting['text'] ); ?></div>
									<?php if ( isset( $setting['input'] ) && $setting['input'] ) { ?>
										<textarea placeholder="<?php echo esc_attr( $setting['placeholder'] ); ?>" class="prad-reason-input <?php echo $key == 0 ? 'prad-active' : ''; ?> <?php echo esc_html( $setting['id'] ); ?>"></textarea>
									<?php } ?>
								</label>
							</li>
						<?php } ?>
					</ul>
				</div>

				<div class="prad-modal-footer">
					<a class="prad-modal-submit prad-btn prad-btn-primary" href="#"><?php esc_html_e( 'Submit & Deactivate', 'product-addons' ); ?><span class="dashicons dashicons-update rotate"></span></a>
					<a class="prad-modal-deactive" href="#"><?php esc_html_e( 'Skip & Deactivate', 'product-addons' ); ?></a>
				</div>
				
			</div>
		</div>
		<?php
	}

	/**
	 * Deactivation Forms CSS File
	 *
	 * @since v.1.0.0
	 */
	public function deactive_container_css() {
		?>
		<style type="text/css">
			.prad-modal {
				position: fixed;
				z-index: 99999;
				top: 0;
				right: 0;
				bottom: 0;
				left: 0;
				background: rgba(0,0,0,0.5);
				display: none;
				box-sizing: border-box;
				overflow: scroll;
			}
			.prad-modal * {
				box-sizing: border-box;
			}
			.prad-modal.modal-active {
				display: block;
			}
			.prad-modal-wrap {
				max-width: 870px;
				width: 100%;
				position: relative;
				margin: 10% auto;
				background: #fff;
			}
			.prad-reason-input{
				display: none;
			}
			.prad-reason-input.prad-active{
				display: block;
			}
			.rotate{
				animation: rotate 1.5s linear infinite; 
			}
			@keyframes rotate{
				to{ transform: rotate(360deg); }
			}
			.prad-popup-rotate{
				animation: popupRotate 1s linear infinite; 
			}
			@keyframes popupRotate{
				to{ transform: rotate(360deg); }
			}
			#prad-deactive-modal {
				background: rgb(0 0 0 / 85%);
				overflow: hidden;
			}
			#prad-deactive-modal .prad-modal-wrap {
				max-width: 570px;
				border-radius: 5px;
				margin: 5% auto;
				overflow: hidden
			}
			#prad-deactive-modal .prad-modal-header {
				padding: 17px 30px;
				border-bottom: 1px solid #ececec;
				display: flex;
				align-items: center;
				background: #f5f5f5;
			}
			#prad-deactive-modal .prad-modal-header .prad-modal-cancel {
				padding: 0;
				border-radius: 100px;
				border: 1px solid #b9b9b9;
				background: none;
				color: #b9b9b9;
				cursor: pointer;
				transition: 400ms;
			}
			#prad-deactive-modal .prad-modal-header .prad-modal-cancel:focus {
				color: red;
				border: 1px solid red;
				outline: 0;
			}
			#prad-deactive-modal .prad-modal-header .prad-modal-cancel:hover {
				color: red;
				border: 1px solid red;
			}
			#prad-deactive-modal .prad-modal-header h2 {
				margin: 0;
				padding: 0;
				flex: 1;
				line-height: 1;
				font-size: 20px;
				text-transform: uppercase;
				color: #8e8d8d;
			}
			#prad-deactive-modal .prad-modal-body {
				padding: 25px 30px;
			}
			#prad-deactive-modal .prad-modal-body h3{
				padding: 0;
				margin: 0;
				line-height: 1.4;
				font-size: 15px;
			}
			#prad-deactive-modal .prad-modal-body ul {
				margin: 25px 0 10px;
			}
			#prad-deactive-modal .prad-modal-body ul li {
				display: flex;
				margin-bottom: 10px;
				color: #807d7d;
			}
			#prad-deactive-modal .prad-modal-body ul li:last-child {
				margin-bottom: 0;
			}
			#prad-deactive-modal .prad-modal-body ul li label {
				align-items: center;
				width: 100%;
			}
			#prad-deactive-modal .prad-modal-body ul li label input {
				padding: 0 !important;
				margin: 0;
				display: inline-block;
			}
			#prad-deactive-modal .prad-modal-body ul li label textarea {
				margin-top: 8px;
				width: 350px;
			}
			#prad-deactive-modal .prad-modal-body ul li label .prad-reason-text {
				margin-left: 8px;
				display: inline-block;
			}
			#prad-deactive-modal .prad-modal-footer {
				padding: 0 30px 30px 30px;
				display: flex;
				align-items: center;
				/* border-top: 1px solid #e5e5e5;
				box-shadow: 0 0px 8px 0px rgb(0 0 0 / 12%); */
			}
			#prad-deactive-modal .prad-modal-footer .prad-modal-submit {
				display: flex;
				align-items: center;
				padding: 12px 22px;
				border-radius: 3px;
				background: #86a62c;
				color: #fff;
				font-size: 16px;
				font-weight: 600;
				text-decoration: none;
			}
			#prad-deactive-modal .prad-modal-footer .prad-modal-submit span {
				margin-left: 4px;
				display: none;
			}
			#prad-deactive-modal .prad-modal-footer .prad-modal-submit.loading span {
				display: block;
			}
			#prad-deactive-modal .prad-modal-footer .prad-modal-deactive {
				margin-left: auto;
				color: #c5c5c5;
				text-decoration: none;
			}
			.wpxpo-btn-tracking-notice {
				display: flex;
				align-items: center;
				flex-wrap: wrap;
				padding: 5px 0;
			}
			.wpxpo-btn-tracking-notice .wpxpo-btn-tracking {
				margin: 0 5px;
				text-decoration: none;
			}
		</style>
		<?php
	}


	/**
	 * Deactivation Forms JS File
	 *
	 * @since v.1.0.0
	 */
	public function deactive_container_js() {
		?>
		<script type="text/javascript">
			jQuery( document ).ready( function( $ ) {
				'use strict';

				// Modal Radio Input Click Action
				$('.prad-modal-input input[type=radio]').on( 'change', function(e) {
					$('.prad-reason-input').removeClass('prad-active');
					$('.prad-modal-input').find( '.'+$(this).attr('id') ).addClass('prad-active');
				});

				// Modal Cancel Click Action
				$( document ).on( 'click', '.prad-modal-cancel', function(e) {
					$( '#prad-deactive-modal' ).removeClass( 'modal-active' );
				});

				// Deactivate Button Click Action
				$( document ).on( 'click', '#deactivate-product-addons', function(e) {
					e.preventDefault();
					$( '#prad-deactive-modal' ).addClass( 'modal-active' );
					$( '.prad-modal-deactive' ).attr( 'href', $(this).attr('href') );
					$( '.prad-modal-submit' ).attr( 'href', $(this).attr('href') );
				});

				// Submit to Remote Server
				$( document ).on( 'click', '.prad-modal-submit', function(e) {
					e.preventDefault();
					
					$(this).addClass('loading');
					const url = $(this).attr('href')

					$.ajax({
						url: '<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>',
						type: 'POST',
						data: { 
							action: 'prad_deactive_plugin',
							cause_id: $('input[type=radio]:checked').attr('id'),
							cause_title: $('.prad-modal-input input[type=radio]:checked').val(),
							cause_details: $('.prad-reason-input.prad-active').val()
						},
						success: function (data) {
							$( '#prad-deactive-modal' ).removeClass( 'modal-active' );
							window.location.href = url;
						},
						error: function(xhr) {
							console.log( 'Error occured. Please try again' + xhr.statusText + xhr.responseText );
						},
					});

				});

			});
		</script>
		<?php
	}


	/**
	 * Retrieve data for all installed plugins, grouped by activation status.
	 *
	 * @since 1.0.0
	 *
	 * @return array {
	 *     Associative array of plugin data grouped by status.
	 *
	 *     @type array $active   List of active plugins with details.
	 *     @type array $inactive List of inactive plugins with details.
	 * }
	 */
	public function get_installed_plugins() {
		if ( ! function_exists( 'get_plugins' ) ) {
			include ABSPATH . '/wp-admin/includes/plugin.php';
		}

		$active         = array();
		$inactive       = array();
		$all_plugins    = get_plugins();
		$active_plugins = get_option( 'active_plugins', array() );
		if ( is_multisite() ) {
			$active_plugins = array_merge( $active_plugins, array_keys( get_site_option( 'active_sitewide_plugins', array() ) ) );
		}

		foreach ( $all_plugins as $key => $plugin ) {
			$arr = array();

			$arr['name']    = isset( $plugin['Name'] ) ? $plugin['Name'] : '';
			$arr['url']     = isset( $plugin['PluginURI'] ) ? $plugin['PluginURI'] : '';
			$arr['author']  = isset( $plugin['Author'] ) ? $plugin['Author'] : '';
			$arr['version'] = isset( $plugin['Version'] ) ? $plugin['Version'] : '';

			if ( in_array( $key, $active_plugins ) ) {
				$active[ $key ] = $arr;
			} else {
				$inactive[ $key ] = $arr;
			}
		}

		return array(
			'active'   => $active,
			'inactive' => $inactive,
		);
	}


	/**
	 * Retrieve data for all installed WordPress themes.
	 *
	 * @since 1.0.0
	 *
	 * @return array {
	 *     Associative array of installed themes.
	 *
	 *     @type array $theme_slug {
	 *         @type string $name    Theme name.
	 *         @type string $url     Theme URI.
	 *         @type string $author  Theme author.
	 *         @type string $version Theme version.
	 *     }
	 * }
	 */
	public function get_installed_themes() {
		$theme_data = array();
		$all_themes = wp_get_themes();

		if ( is_array( $all_themes ) ) {
			foreach ( $all_themes as $key => $theme ) {
				$attr               = array();
				$attr['name']       = $theme->Name;
				$attr['url']        = $theme->ThemeURI;
				$attr['author']     = $theme->Author;
				$attr['version']    = $theme->Version;
				$theme_data[ $key ] = $attr;
			}
		}
		return $theme_data;
	}

	/**
	 * Retrieve the current user's public IP address.
	 *
	 * @since 1.0.0
	 *
	 * @return string The validated IP address, or an empty string on failure.
	 */
	public function get_user_ip() {
		$response = wp_remote_get( 'https://icanhazip.com/' );
		if ( is_wp_error( $response ) ) {
			return '';
		} else {
			$user_ip = trim( wp_remote_retrieve_body( $response ) );
			return filter_var( $user_ip, FILTER_VALIDATE_IP ) ? $user_ip : '';
		}
	}

	/**
	 * Get All the Data Collected
	 *
	 * @since v.1.0.0
	 * @return ARRAY | All Send Data
	 */
	public function get_required_data() {
		global $wpdb;
		$user         = wp_get_current_user();
		$user_count   = count_users();
		$plugins_data = $this->get_installed_plugins();

		$data = array(
			'name'             => get_bloginfo( 'name' ),
			'home'             => esc_url( home_url() ),
			'admin_email'      => $user->user_email,
			'first_name'       => isset( $user->user_firstname ) ? $user->user_firstname : '',
			'last_name'        => isset( $user->user_lastname ) ? $user->user_lastname : '',
			'display_name'     => $user->display_name,
			'wordpress'        => get_bloginfo( 'version' ),
			'memory_limit'     => WP_MEMORY_LIMIT,
			'debug_mode'       => ( defined( 'WP_DEBUG' ) && WP_DEBUG ) ? 'Yes' : 'No',
			'locale'           => get_locale(),
			'multisite'        => is_multisite() ? 'Yes' : 'No',

			'themes'           => $this->get_installed_themes(),
			'active_theme'     => get_stylesheet(),
			'users'            => isset( $user_count['total_users'] ) ? $user_count['total_users'] : 0,
			'active_plugins'   => $plugins_data['active'],
			'inactive_plugins' => $plugins_data['inactive'],
			'server'           => isset( $_SERVER['SERVER_SOFTWARE'] ) ? sanitize_key( $_SERVER['SERVER_SOFTWARE'] ) : '',

			'timezone'         => date_default_timezone_get(),
			'php_curl'         => function_exists( 'curl_init' ) ? 'Yes' : 'No',
			'php_version'      => function_exists( 'phpversion' ) ? phpversion() : '',
			'upload_size'      => size_format( wp_max_upload_size() ),
			'mysql_version'    => $wpdb->db_version(),
			'php_fsockopen'    => function_exists( 'fsockopen' ) ? 'Yes' : 'No',

			'ip'               => $this->get_user_ip(),
			'plugin_name'      => $this->PLUGIN_NAME, //phpcs:ignore
			'plugin_version'   => $this->PLUGIN_VERSION, //phpcs:ignore
			'plugin_slug'      => $this->PLUGIN_SLUG, //phpcs:ignore
		);

		return $data;
	}
}
