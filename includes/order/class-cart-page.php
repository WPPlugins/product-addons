<?php	// phpcs:ignore
/**
 * Cart_Page.
 *
 * @package PRAD
 * @since v.1.0.0
 */
namespace PRAD;

defined( 'ABSPATH' ) || exit;

/**
 * Render_Blocks class.
 */
class Cart_Page {
	/**
	 * Constructor
	 */
	public function __construct() {
		add_filter( 'woocommerce_add_cart_item_data', array( $this, 'save_custom_meta_to_cart' ), 10, 2 );
		add_filter( 'woocommerce_get_item_data', array( $this, 'display_custom_meta_in_cart' ), 10, 2 );
		// add_action( 'woocommerce_add_order_item_meta', array( $this, 'save_custom_meta_to_order' ), 10, 2 );
		add_action( 'woocommerce_before_calculate_totals', array( $this, 'woocommerce_before_calculate_totals' ), 999, 1 );
		add_action( 'woocommerce_add_to_cart', array( $this, 'prad_add_option_product_to_cart' ), 10, 6 );
	}

	/**
	 * Handles additional logic when a product is added to the WooCommerce cart.
	 *
	 * This function is triggered after a product is successfully added to the cart. It can be used to
	 * perform follow-up actions such as logging, adding related products, modifying session data,
	 * or handling custom cart behavior based on metadata passed during the add-to-cart process.
	 *
	 * @param string $cart_item_key   Unique key for the added cart item.
	 * @param int    $product_id      ID of the product being added to the cart.
	 * @param int    $quantity        Quantity of the product being added.
	 * @param int    $variation_id    ID of the variation (if applicable).
	 * @param array  $variation       Array of variation attributes for the product.
	 * @param array  $cart_item_data  Additional data passed during the add-to-cart process.
	 */
	public function prad_add_option_product_to_cart( $cart_item_key, $product_id, $quantity, $variation_id, $variation, $cart_item_data ) {
		$prad_products_selection = isset( $cart_item_data['prad_products_selection'] ) ? $cart_item_data['prad_products_selection'] : array();
		if ( is_array( $prad_products_selection ) ) {
			foreach ( $prad_products_selection as $item ) {
				$_id    = isset( $item['id'] ) ? (int) $item['id'] : '';
				$_count = isset( $item['count'] ) ? (int) $item['count'] : 1;
				if ( $_id ) {
					WC()->cart->add_to_cart( $_id, $_count );
				}
			}
		}
	}

	/**
	 * Update Cart Item Price
	 *
	 *  @param object $cart cart Object.
	 * @return void
	 */
	public function woocommerce_before_calculate_totals( $cart ) {

		if ( is_admin() ) {
			return;
		}

		foreach ( $cart->get_cart() as $cart_item ) {
			if ( ! empty( $cart_item['prad_selection']['price'] ) ) {
				$product       = $cart_item['data'];
				$option_price  = floatval( $cart_item['prad_selection']['price'] );
				$raw_product   = wc_get_product( $cart_item['product_id'] );
				$product_price = floatval( floatval( $raw_product->get_price( 'edit' ) ) );
				$option_price  = $option_price + $product_price;

				$product->set_price( $option_price );
			}
		}
	}

	/**
	 * Update Cart Item Price
	 *
	 *  @param object $cart_contents cart Object.
	 *
	 * @return object
	 */
	public function get_cart_contents( $cart_contents ) {
		foreach ( $cart_contents as $cart_item ) {
			if ( ! empty( $cart_item['prad_selection']['price'] ) && isset( $cart_item['data'] ) ) {
				$price = $cart_item['prad_selection']['price'];
				$res   = $cart_item['data']->get_price();
				$cart_item['data']->set_price( $price );
			}
		}
		return $cart_contents;
	}

	/**
	 * Save Option Meta to cart Data
	 *
	 *  @param object $cart_item_data cart Object.
	 *  @param string $product_id ID of product.
	 *
	 * @return object
	 */
	public function save_custom_meta_to_cart( $cart_item_data, $product_id ) {
		$prad_selection = isset( $_POST['prad_selection'] ) ? product_addons()->sanitize_rest_params( $_POST['prad_selection'] ) : ''; //phpcs:ignore
		$option_ids     = isset( $_POST['prad_option_published_ids'] ) ? product_addons()->sanitize_rest_params( json_decode( wp_unslash( $_POST['prad_option_published_ids'] ), true ) ) : array();//phpcs:ignore
		$prad_products_selection = isset( $_POST['prad_products_selection'] ) ? product_addons()->sanitize_rest_params( $_POST['prad_products_selection'] ) : ''; // phpcs:ignore
		$prad_products_selection = json_decode( stripslashes( $prad_products_selection ), true );

		$_POST['prad_selection']            = '';
		$_POST['prad_option_published_ids'] = '';
		$_POST['prad_products_selection']   = '';

		if ( ! empty( $option_ids ) ) {
			foreach ( $option_ids as $id ) {
				do_action( 'prad_update_stats_table_data', $id, 'add_to_cart_count', '' );
			}
		}
		if ( ! empty( $prad_selection ) ) {
			$data = $this->calculate_option_price( $prad_selection, $product_id, $option_ids );

			$cart_item_data['prad_selection']            = $data;
			$cart_item_data['prad_products_selection']   = $prad_products_selection;
			$cart_item_data['prad_selection_base_price'] = wc_get_product( $product_id )->get_price();
			$cart_item_data['prad_selection_raw']        = $prad_selection;
			$cart_item_data['prad_option_published_ids'] = $option_ids;
		}
		return $cart_item_data;
	}

	/**
	 * Display Option Meta in cart Data
	 *
	 *  @param object $item_data Item Object.
	 *  @param object $cart_item Cart Object .
	 *
	 * @return object
	 */
	public function display_custom_meta_in_cart( $item_data, $cart_item ) {
		// approach 1
		if ( isset( $cart_item['prad_selection_raw'] ) ) {
			$data = $this->calculate_option_price( $cart_item['prad_selection_raw'], $cart_item['product_id'], $cart_item['prad_option_published_ids'] );
			if ( isset( $data['extra_data'] ) ) {
				wp_enqueue_style( 'prad-cart-style', PRAD_URL . 'assets/css/wowcart.css', array(), PRAD_VER );
				wp_enqueue_script( 'prad-cart-script', PRAD_URL . 'assets/js/wowcart.js', array( 'jquery' ), PRAD_VER, true );
				$item_data = array_merge( $item_data, $data['extra_data'] );
			}
		}

		// $prad_products_selection = $cart_item['prad_products_selection'];
		// if ( is_array( $prad_products_selection ) ) {
		// foreach ( $prad_products_selection as $item ) {
		// $_id    = isset( $item['id'] ) ? (int) $item['id'] : '';
		// $_count = isset( $item['count'] ) ? (int) $item['count'] : 1;
		// if ( $_id ) {
		// WC()->cart->add_to_cart( $_id, $_count );
		// }
		// }
		// }

		// if ( isset( $cart_item['prad_selection']['extra_data'] ) ) {
		// wp_enqueue_style( 'prad-cart-style', PRAD_URL . 'assets/css/wowcart.css', array(), PRAD_VER );
		// wp_enqueue_script( 'prad-cart-script', PRAD_URL . 'assets/js/wowcart.js', array( 'jquery' ), PRAD_VER, true );
		// $item_data = array_merge( $item_data, $cart_item['prad_selection']['extra_data'] );
		// }
		return $item_data;
	}

	/**
	 * Display Option Meta in cart Data
	 *
	 *  @param string $prad_selection selection Object.
	 *  @param string $product_id ID of product.
	 *  @param array  $option_ids ID of product.
	 *
	 * @return array
	 */
	public function calculate_option_price( $prad_selection, $product_id, $option_ids ) {
		$pro_active = product_addons()->handle_all_pro_block();
		$extra_data = array();
		$price      = 0;
		$price_data = array();

		try {
			/* Fallback for option_ids if it is not set from cart  object   */
			if ( ! ( is_array( $option_ids ) && ! empty( $option_ids ) ) ) {
				$option_all = json_decode( stripslashes( get_option( 'prad_option_assign_all', '[]' ) ), true );        // do for all cat , product.
				$option_all = is_array( $option_all ) ? $option_all : array();

				$option_product = json_decode( stripslashes( get_post_meta( $product_id, 'prad_product_assigned_meta_inc', true ) ), true );
				$option_product = is_array( $option_product ) ? $option_product : array();

				$option_exclude = json_decode( stripslashes( get_post_meta( $product_id, 'prad_product_assigned_meta_exc', true ) ), true );
				$option_exclude = is_array( $option_exclude ) ? $option_exclude : array();

				$option_term = array();
				$terms       = get_the_terms( $product_id, 'product_cat' );
				if ( $terms && ! is_wp_error( $terms ) ) {
					foreach ( $terms as $term ) {
						$meta_inc = json_decode( stripslashes( get_term_meta( $term->term_id, 'prad_term_assigned_meta_inc', true ) ), true );
						if ( is_array( $meta_inc ) ) {
							$option_term = array_unique( array_merge( $option_term, $meta_inc ) );
						}
					}
				}

				$merged     = array_unique( array_merge( $option_all, $option_term, $option_product ) );
				$option_ids = array_diff( $merged, $option_exclude );
			}

			$merged_content = array();
			if ( is_array( $option_ids ) && ! empty( $option_ids ) ) {
				foreach ( $option_ids as $k => $opt_id ) {
					if ( 'publish' === get_post_status( $opt_id ) ) {
						$content = get_post_meta( $opt_id, 'prad_addons_blocks', true );
						$content = wp_json_encode( $content );
						$content = json_decode( $content );
						if ( ! empty( $content ) ) {
							$merged_content = array_merge( $merged_content, $content );
						}
					}
				}
			}

			$prad_cart_item_selection = json_decode( stripslashes( $prad_selection ), true );
			if ( is_array( $prad_cart_item_selection ) && ! empty( $prad_cart_item_selection ) ) {
				$prad_allowed_html_tags = apply_filters( 'get_prad_allowed_html_tags', array() );
				foreach ( $prad_cart_item_selection as $key => $field ) {
					$option_data = $this->get_options_by_blockid( $merged_content, $key );
					if ( $option_data ) {
						if ( isset( $field['type'] ) && 'products' === $field['type'] ) {
							continue;
						}
						if ( isset( $field['type'] ) && 'upload' === $field['type'] ) {
							if ( isset( $field['value'] ) && ! empty( $field['value'] ) ) {
								$res = '<span>';
								foreach ( $field['value'] as $item ) {
									if ( $this->is_image_url( $item['path'] ) ) {
										$res .= wp_kses( '<a href="' . esc_url( $item['path'] ) . '"><img style="height: 86px; width: 86px;" src="' . esc_url( $item['path'] ) . '" alt="' . esc_attr( $item['name'] ) . '" /></a>', $prad_allowed_html_tags );
									} else {
										// $res .= wp_kses( '<span><strong>' . __( 'Name', 'product-addons' ) . ': </strong>' . wp_kses_post( $item['name'] ) . '</span><span> <strong>' . __( 'Path', 'product-addons' ) . ':</strong> ' . wp_kses_post( $item['path'] ) . '</span>', $prad_allowed_html_tags );
										$res .= wp_kses( '<span>' . wp_kses_post( $item['name'] ) . '</span>', $prad_allowed_html_tags );
									}
								}
								$res .= '</span>';
							}
						} elseif ( is_array( $field['value'] ) ) {
							if ( isset( $field['value']['path'] ) ) {
								if ( $this->is_image_url( $field['value']['path'] ) ) {
									$res = wp_kses( '<a href="' . esc_url( $field['value']['path'] ) . '"><img src="' . esc_url( $field['value']['path'] ) . '" alt="' . esc_attr( $field['value']['name'] ) . '" /></a>', $prad_allowed_html_tags );
								} else {
									$res = wp_kses( '<span><strong>' . __( 'Name', 'product-addons' ) . ': </strong>' . wp_kses_post( $field['value']['name'] ) . '</span><span> <strong>' . __( 'Path', 'product-addons' ) . ':</strong> ' . wp_kses_post( $field['value']['path'] ) . '</span>', $prad_allowed_html_tags );
								}
							} elseif ( isset( $field['value'][0]['label'] ) ) {
								$labels = '';
								foreach ( $field['value'] as $item ) {
									$count_val = isset( $item['count'] ) && '' !== $item['count'] ? $item['count'] : 1;
									if ( isset( $item['label'] ) ) {
										$label  = wp_kses( '<span>' . $item['label'] . '</span>', $prad_allowed_html_tags );
										$count  = wp_kses( '<span> <strong>' . __( 'Count', 'product-addons' ) . ':</strong> ' . $count_val . '</span>', $prad_allowed_html_tags );
										$labels = $labels . $label . $count . ', ';
									} else {
										$labels = $labels . $item . ', ';
									}
								}
								$res = $labels;
							} else {
								$res = implode( ' | ', $field['value'] );
							}
						} else {
							$res = $field['value'];
						}

						$opt_price = 0;
						if ( isset( $field['_vDatas'] ) ) {
							foreach ( $field['_vDatas'] as $i => $index ) {
								if ( isset( $option_data[ $index ] ) ) {
									$cost   = ( isset( $option_data[ $index ]->sale ) && $option_data[ $index ]->sale && $pro_active ) ? $option_data[ $index ]->sale : $option_data[ $index ]->regular;
									$p_type = $option_data[ $index ]->type;
									$value  = $res ? $res : '';
									if (
										! $pro_active &&
										( 'per_unit' === $p_type || 'per_word' === $p_type || 'per_char_no_space' === $p_type )
									) {
										$opt_price = $opt_price + floatval( $cost );
									} elseif ( 'per_unit' === $p_type ) {
										if ( isset( $field['type'] ) && in_array( $field['type'], array( 'radio', 'checkbox', 'switch', 'img_switch', 'color_switch' ), true ) ) {
											$value = 1;
											if ( isset( $field['value'] ) && isset( $field['value'][ $i ] ) ) {
												if ( isset( $field['value'][ $i ]['count'] ) ) {
													$value = $field['value'][ $i ]['count'];
												}
											}
											$opt_price = $opt_price + floatval( $value ) * floatval( $cost );
										} else {
											$opt_price = $opt_price + floatval( $value ) * floatval( $cost );
										}
									} elseif ( 'per_char' === $p_type ) {
										$char_count = mb_strlen( $value ); // Get the number of characters in the string.
										$opt_price  = $opt_price + ( $char_count * floatval( $cost ) );
									} elseif ( 'per_char_no_space' === $p_type ) {
										$char_count = mb_strlen( str_replace( ' ', '', $value ) ); // Get the number of characters in the string except space.
										$opt_price  = $opt_price + ( $char_count * floatval( $cost ) );
									} elseif ( 'per_word' === $p_type ) {
										$word_count = str_word_count( $value ); // Get the number of words in the string.
										$opt_price  = $opt_price + ( $word_count * floatval( $cost ) );
									} elseif ( 'percentage' === $p_type ) {
										$product       = wc_get_product( $product_id );
										$price_product = $product->get_price( 'edit' );
										$opt_price     = $opt_price + ( ( floatval( $price_product ) * floatval( $cost ) ) / 100 );
									} elseif ( 'no_cost' === $p_type ) {
										$opt_price = $opt_price + 0;
									} else {
										$opt_price = $opt_price + floatval( $cost );
									}
								}
							}
						} else {
							$cost   = ( isset( $option_data[0]->sale ) && $option_data[0]->sale && $pro_active ) ? $option_data[0]->sale : $option_data[0]->regular;
							$p_type = $option_data[0]->type;
							$value  = $res;
							if (
								! $pro_active &&
								( 'per_unit' === $p_type || 'per_word' === $p_type || 'per_char_no_space' === $p_type )
							) {
								$opt_price = floatval( $cost );
							} elseif ( 'per_unit' === $p_type ) {
									$opt_price = floatval( $value ) * floatval( $cost );
							} elseif ( 'per_char' === $p_type ) {
								$char_count = mb_strlen( $value ); // Get the number of characters in the string.
								$opt_price  = $char_count * floatval( $cost );
							} elseif ( 'per_char_no_space' === $p_type ) {
								$char_count = mb_strlen( mb_strlen( str_replace( ' ', '', $value ) ) ); // Get the number of characters in the string.
								$opt_price  = ( $char_count * floatval( $cost ) );
							} elseif ( 'per_word' === $p_type ) {
								$word_count = str_word_count( $value ); // Get the number of words in the string.
								$opt_price  = ( $word_count * floatval( $cost ) );
							} elseif ( 'percentage' === $p_type ) {
								$product       = wc_get_product( $product_id );
								$price_product = $product->get_price( 'edit' );
								$opt_price     = ( $price_product * floatval( $cost ) ) / 100;
							} elseif ( 'no_cost' === $p_type ) {
								$opt_price = 0;
							} else {
								$opt_price = floatval( $cost );
							}
						}

						if ( isset( $field['optionid'] ) ) {
							if ( ! isset( $price_data[ $field['optionid'] ] ) ) {
								$price_data[ $field['optionid'] ] = 0;
							}
							$price_data[ $field['optionid'] ] += $opt_price;
						}
						$extra_data[] = array(
							'name'  => $field['label'],
							'value' => $opt_price ? $res . '<strong>  +<span class="prad-price">' . wc_price(
								apply_filters(
									'prad_raw_tax_currency_compitable_price',
									array(
										'product_id' => $product_id,
										'price'      => $opt_price,
									)
								)
							) . '</span></strong>' : $res,
						);

						$price = $price + $opt_price;
					}
				}
			}
		} catch ( \Exception $e ) {
			return null;
		}
		return array(
			'price'      => $price,
			'price_data' => $price_data,
			'extra_data' => $extra_data,
			'option_ids' => $option_ids,
		);
	}

	/**
	 * Display Option Meta in cart Data
	 *
	 *  @param string $url file url.
	 *
	 * @return bool
	 */
	public function is_image_url( $url ) {
		$file_path = wp_parse_url( $url, PHP_URL_PATH );
		$file_name = basename( $file_path );
		$file_type = wp_check_filetype( $file_name );
		return isset( $file_type['type'] ) && strpos( $file_type['type'], 'image/' ) === 0;
	}

	/**
	 * Display Option Meta in cart Data
	 *
	 *  @param string $item_id ID of item.
	 *  @param array  $values selected.
	 *
	 * @return void
	 */
	public function save_custom_meta_to_order( $item_id, $values ) {

		if ( isset( $values['prad_selection']['extra_data'] ) ) {
			foreach ( $values['prad_selection']['extra_data'] as $val ) {
				wc_add_order_item_meta( $item_id, $val['name'], $val['value'] );
			}
		}
	}

	/**
	 * Display Option Meta in cart Data
	 *
	 *  @param array  $blocksarray blocks array.
	 *  @param string $blockid blockid .
	 *
	 * @return array
	 */
	public function get_options_by_blockid( $blocksarray, $blockid ) {
		try {
			foreach ( $blocksarray as $field ) {
				if (
					isset( $field->blockid ) &&
					$field->blockid === $blockid
				) {
					return $field->_options ?? null;
				}
				if ( isset( $field->innerBlocks ) ) {	//phpcs:ignore
					$result = $this->get_options_by_blockid( $field->innerBlocks, $blockid );	//phpcs:ignore
					if ( null !== $result ) {
						return $result;
					}
				}
			}
		} catch ( \Exception $e ) {
			return null;
		}
		return null;
	}
}
