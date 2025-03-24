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
