<?php // phpcs:ignore
/**
 * Initialization Action.
 *
 * @package PRAD
 * @since 1.0.0
 */
namespace PRAD;

defined( 'ABSPATH' ) || exit;

/**
 * Initialization class.
 */
class PRAD_Analytics {

	/**
	 * Setup class.
	 *
	 * @since v.1.0.0
	 */
	public function __construct() {
		register_activation_hook( PRAD_PATH . 'product-addons.php', array( $this, 'plugin_activation_hook' ) );
		add_action( 'prad_update_stats_table_data', array( $this, 'update_stats_table' ), 10, 3 );
	}

	/**
	 * Redirect After Active Plugin
	 *
	 * @since v.1.0.0
	 *
	 * @param string $plugin Plugin name.
	 *
	 * @return NULL
	 */
	public function plugin_activation_hook( $plugin ) {
		global $wpdb;
		$wpdb->hide_errors();
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$this->create_stats_table();
		$this->create_stats_graph_table();
		$this->handle_default_option_creations();
	}

	public function handle_default_option_creations() {
		$exists = get_option( 'prad_addons_default_option_createds', false );
		if ( $exists ) {
			return;
		}
		$dummy_content = array(
			array(
				'title'   => 'Delicious HandMade Pizza',
				'content' => array(
					array(
						'type'          => 'checkbox',
						'blockid'       => 'm0tx-pwu08v',
						'label'         => 'Toppings',
						'desc'          => '',
						'columns'       => '2',
						'enableCount'   => false,
						'hide'          => false,
						'required'      => false,
						'min'           => 1,
						'max'           => 100,
						'minSelect'     => '',
						'maxSelect'     => '',
						'pricePosition' => 'with_option',
						'_options'      => array(
							array(
								'value'   => 'Olives',
								'type'    => 'fixed',
								'regular' => '2',
								'sale'    => '',
							),
							array(
								'value'   => 'Mushrooms',
								'type'    => 'fixed',
								'regular' => '2',
								'sale'    => '',
							),
							array(
								'value'   => 'Pepperoni',
								'type'    => 'fixed',
								'regular' => '2',
								'sale'    => '',
							),
							array(
								'value'   => 'Chicken',
								'type'    => 'fixed',
								'regular' => '3',
								'sale'    => '10',
							),
						),
						'class'         => '',
						'id'            => '',
						'_styles'       => array(
							'height' => array( 'val' => 32 ),
							'width'  => array( 'val' => 32 ),
							'radius' => array( 'val' => 4 ),
							'mrR'    => array( 'val' => 8 ),
						),
						'defval'        => array( 3, 2 ),
					),
					array(
						'type'          => 'checkbox',
						'blockid'       => 'mbt7-iizxj3',
						'label'         => 'Dipping Sauce Add-ons',
						'desc'          => '',
						'columns'       => '1',
						'enableCount'   => true,
						'hide'          => false,
						'required'      => false,
						'min'           => 1,
						'max'           => 100,
						'minSelect'     => '',
						'maxSelect'     => '',
						'pricePosition' => 'with_option',
						'_options'      => array(
							array(
								'value'   => 'Tomato Sauce',
								'type'    => 'no_cost',
								'regular' => '',
								'sale'    => '',
							),
							array(
								'value'   => 'Spicy Marinara',
								'type'    => 'per_unit',
								'regular' => '1',
								'sale'    => '',
							),
							array(
								'value'   => 'Ranch',
								'type'    => 'per_unit',
								'regular' => '2',
								'sale'    => '',
							),
						),
						'class'         => '',
						'id'            => '',
						'_styles'       => array(
							'height' => array( 'val' => 32 ),
							'width'  => array( 'val' => 32 ),
							'radius' => array( 'val' => 4 ),
							'mrR'    => array( 'val' => 8 ),
						),
						'defval'        => array( 1, 2 ),
					),
					array(
						'type'     => 'button',
						'blockid'  => 'mcw4-d1i4ws',
						'label'    => 'Spice Level',
						'desc'     => '',
						'multiple' => false,
						'hide'     => false,
						'required' => false,
						'vertical' => false,
						'_options' => array(
							array(
								'value'   => 'Regular',
								'type'    => 'no_cost',
								'regular' => '8',
								'sale'    => '',
							),
							array(
								'value'   => 'Medium',
								'type'    => 'no_cost',
								'regular' => '6',
								'sale'    => '',
							),
							array(
								'value'   => 'Extreme',
								'type'    => 'no_cost',
								'regular' => '3',
								'sale'    => '',
							),
						),
						'class'    => '',
						'id'       => '',
						'defval'   => array( 0 ),
					),
					array(
						'type'     => 'range',
						'blockid'  => 'm9uz-kt4i55',
						'label'    => 'Crust Thickness',
						'_options' => array(
							array(
								'type'    => 'no_cost',
								'regular' => '2',
								'sale'    => '',
							),
						),
						'min'      => 1,
						'max'      => '20',
						'value'    => '3',
						'step'     => 1,
						'class'    => '',
						'id'       => '',
						'hide'     => false,
						'required' => false,
					),
				),

			),
			array(
				'title'   => 'Buttercream Bluff Cake',
				'content' => array(
					array(
						'type'     => 'button',
						'blockid'  => 'mj3f-z9ggz4',
						'label'    => 'Cake Size',
						'desc'     => '',
						'multiple' => false,
						'hide'     => false,
						'required' => false,
						'vertical' => false,
						'_options' => array(
							array(
								'value'   => '1 pound',
								'type'    => 'fixed',
								'regular' => '26',
								'sale'    => '',
							),
							array(
								'value'   => '3 pound',
								'type'    => 'fixed',
								'regular' => '78',
								'sale'    => '70',
							),
							array(
								'value'   => '5 pound',
								'type'    => 'fixed',
								'regular' => '130',
								'sale'    => '',
							),
						),
						'class'    => '',
						'id'       => '',
						'defval'   => array( 0 ),
					),
					array(
						'type'            => 'radio',
						'blockid'         => 'mc2a-nctpsf',
						'label'           => 'Choose Flavor',
						'desc'            => '',
						'columns'         => '1',
						'enableCount'     => false,
						'hide'            => false,
						'required'        => false,
						'min'             => 1,
						'max'             => 100,
						'pricePosition'   => 'with_option',
						'_options'        => array(
							array(
								'value'   => 'Strawberry',
								'type'    => 'no_cost',
								'regular' => '',
								'sale'    => '',
								'def'     => false,
							),
							array(
								'value'   => 'Avocado',
								'type'    => 'no_cost',
								'regular' => '6',
								'sale'    => '',
								'def'     => false,
							),
							array(
								'value'   => 'Blueberry',
								'type'    => 'fixed',
								'regular' => '12',
								'sale'    => '',
							),
							array(
								'value'   => 'Chocolate',
								'type'    => 'fixed',
								'regular' => '10',
								'sale'    => '8',
								'def'     => false,
							),
						),
						'en_logic'        => false,
						'fieldConditions' => array(),
						'_styles'         => array(
							'height' => array( 'val' => 32 ),
							'width'  => array( 'val' => 32 ),
							'radius' => array( 'val' => 4 ),
							'mrR'    => array( 'val' => 8 ),
						),
					),
					array(
						'type'     => 'button',
						'blockid'  => 'm60j-i43lv3',
						'label'    => 'Cake Tiers',
						'desc'     => '',
						'multiple' => false,
						'hide'     => false,
						'required' => false,
						'vertical' => false,
						'_options' => array(
							array(
								'value'   => 'Single',
								'type'    => 'no_cost',
								'regular' => '8',
								'sale'    => '',
							),
							array(
								'value'   => 'Two - Tier',
								'type'    => 'fixed',
								'regular' => '6',
								'sale'    => '',
							),
							array(
								'value'   => 'Three - Tier',
								'type'    => 'fixed',
								'regular' => '8',
								'sale'    => '',
							),
						),
						'class'    => '',
						'id'       => '',
						'defval'   => array( 0 ),
					),
					array(
						'type'          => 'textfield',
						'blockid'       => 'mbg8-joml77',
						'label'         => 'Message on Cake',
						'placeholder'   => 'Happy Birthday',
						'pricePosition' => 'with_title',
						'_options'      => array(
							array(
								'type'    => 'no_cost',
								'regular' => '2',
								'sale'    => '',
							),
						),
						'class'         => '',
						'id'            => '',
						'hide'          => false,
						'required'      => false,
					),
				),
			),
		);

		foreach ( $dummy_content as $addon ) {
			$attr = array(
				'post_title'   => $addon['title'],
				'post_status'  => 'draft',
				'post_content' => $addon['title'],
				'post_type'    => 'prad_option',
			);
			$id   = wp_insert_post( $attr );
			if ( $id ) {
				update_post_meta( $id, 'prad_addons_blocks', $addon['content'] );
			}
		}

		update_option( 'prad_addons_default_option_created', true );
	}



	public function create_stats_table() {
		global $wpdb;

		$sql = "CREATE TABLE IF NOT EXISTS `{$wpdb->prefix}prad_stats_table` (
            `id` INT unsigned NOT NULL AUTO_INCREMENT,
            `option_id` bigint(20) unsigned NOT NULL,
            `impression_count` INT unsigned NOT NULL default '0',
            `click_count` INT unsigned NOT NULL default '0',
            `add_to_cart_count` INT unsigned NOT NULL default '0',
            `order_count` INT unsigned NOT NULL default '0',
            `sales` FLOAT NOT NULL default '0',
            PRIMARY KEY (id),
            KEY option_id_index (option_id)
        ) {$wpdb->get_charset_collate()};";

		dbDelta( $sql );
	}

	public function create_stats_graph_table() {
		global $wpdb;

		$sql = "CREATE TABLE IF NOT EXISTS `{$wpdb->prefix}prad_stats_graph` (
            `id` INT unsigned NOT NULL AUTO_INCREMENT,
            `date` date NOT NULL,
            `impression_count` INT unsigned NOT NULL default '0',
            `click_count` INT unsigned NOT NULL default '0',
            `add_to_cart_count` INT unsigned NOT NULL default '0',
            `order_count` INT unsigned NOT NULL default '0',
            `sales` FLOAT NOT NULL default '0',
            PRIMARY KEY (id),
            KEY option_date (date)
        ) {$wpdb->get_charset_collate()};";

		dbDelta( $sql );
	}

	public function update_stats_table( $option_id, $stat_type, $count ) {
		global $wpdb;

		$allowed_columns = array(
			'impression_count',
			'click_count',
			'add_to_cart_count',
			'order_count',
			'sales',
		);

		$date = current_time( 'Y-m-d' );
		$this->update_stats_graph( $date, $stat_type, $count );

		if ( ! in_array( $stat_type, $allowed_columns, true ) ) {
			return;
		}
		$stat_type = esc_sql( $stat_type );

		$cache_key   = "prad_stat_table_{$option_id}";
		$cached_stat = wp_cache_get( $cache_key, 'prad_stat_table_analytics' );

		if ( ! $cached_stat ) {
			$existing_record = $wpdb->get_row( //phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
				$wpdb->prepare(
					"SELECT id, `$stat_type` FROM `{$wpdb->prefix}prad_stats_table` WHERE option_id = %d", //phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					$option_id
				),
				ARRAY_A
			);

			wp_cache_set( $cache_key, $existing_record, 'prad_stat_table_analytics' );
		} else {
			$existing_record = $cached_stat;
		}

		if ( $existing_record ) {
			if ( 'sales' === $stat_type ) {
				$new_count = isset( $existing_record[ $stat_type ] ) ? ( floatval( $existing_record[ $stat_type ] ) + floatval( $count ? $count : 0 ) ) : floatval( $count ? $count : 0 );
			} else {
				$new_count = isset( $existing_record[ $stat_type ] ) ? $existing_record[ $stat_type ] + 1 : 1;
			}

			$wpdb->update( //phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
				"{$wpdb->prefix}prad_stats_table",
				array( $stat_type => $new_count ),
				array( 'id' => $existing_record['id'] ),
				array( '%f' ),
				array( '%d' )
			);
		} else {
			$new_count = 'sales' === $stat_type ? 0 : 1;

			$wpdb->insert( //phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
				"{$wpdb->prefix}prad_stats_table",
				array(
					'option_id' => $option_id,
					$stat_type  => $new_count,
				),
				array( '%d', '%s' )
			);
		}

		wp_cache_delete( $cache_key, 'prad_stat_table_analytics' );
	}

	public function update_stats_graph( $datekey, $stat_type, $count ) {
		global $wpdb;

		$allowed_columns = array(
			'impression_count',
			'click_count',
			'add_to_cart_count',
			'order_count',
			'sales',
		);

		if ( ! in_array( $stat_type, $allowed_columns, true ) ) {
			return;
		}
		$stat_type = esc_sql( $stat_type );

		$cache_key   = "prad_stat_graph_{$datekey}";
		$cached_stat = wp_cache_get( $cache_key, 'prad_stat_graph_analytics' );

		if ( ! $cached_stat ) {
			$existing_record = $wpdb->get_row( //phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
				$wpdb->prepare(
					"SELECT id, `$stat_type` FROM `{$wpdb->prefix}prad_stats_graph` WHERE date = %s", //phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					$datekey
				),
				ARRAY_A
			);

			wp_cache_set( $cache_key, $existing_record, 'prad_stat_graph_analytics' );
		} else {
			$existing_record = $cached_stat;
		}

		if ( $existing_record ) {
			if ( 'sales' === $stat_type ) {
				$new_count = isset( $existing_record[ $stat_type ] ) ? ( floatval( $existing_record[ $stat_type ] ) + floatval( $count ? $count : 0 ) ) : floatval( $count ? $count : 0 );
			} else {
				$new_count = isset( $existing_record[ $stat_type ] ) ? $existing_record[ $stat_type ] + 1 : 1;
			}

			$wpdb->update( //phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
				"{$wpdb->prefix}prad_stats_graph",
				array( $stat_type => $new_count ),
				array( 'id' => $existing_record['id'] ),
				array( '%f' ),
				array( '%d' )
			);
		} else {
			$new_count = 'sales' === $stat_type ? 0 : 1;

			$wpdb->insert( //phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
				"{$wpdb->prefix}prad_stats_graph",
				array(
					'date'     => $datekey,
					$stat_type => $new_count,
				),
				array( '%s', '%s' )
			);
		}

		wp_cache_delete( $cache_key, 'prad_stat_graph_analytics' );
	}
}
