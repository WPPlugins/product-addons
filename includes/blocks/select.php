<?php
namespace PRAD;

/**
 *
 *
 * This template is used to render the checkbox container
 */

defined( 'ABSPATH' ) || exit;
?>
<div 
	class="prad-parent prad-block-select"
	data-bid="<?php echo esc_attr( $blockid ); ?>"
	data-sectionid="<?php echo esc_attr( $sectionid ); ?>"
	data-label="<?php echo esc_attr( $label ); ?>"
	data-enlogic="<?php echo esc_attr( $en_logic ? 'yes' : 'no' ); ?>"
	data-required="<?php echo esc_attr( $required ? 'yes' : 'no' ); ?>"
	data-fieldconditions="<?php echo esc_attr( wp_json_encode( $fieldConditions ) ); ?>"
	data-btype="<?php echo esc_attr( $btype ); ?>"
	data-defval="<?php echo esc_attr( isset( $defval ) ? $defval : '' ); ?>"
>
	<?php if ( ! $hide ) : ?>
		<div class="prad-relative prad-w-fit">
			<div class="prad-mb-12 prad-block-title"><?php echo wp_kses( $label, $prad_allowed_html_tags ); ?></div>
			<?php if ( $required ) : ?>
				<div class="prad-block-required prad-absolute">
					*
				</div>
			<?php endif; ?> 
		</div>
	<?php endif; ?>
	<div class="prad-custom-select prad-w-full">
		<div class="prad-select-box prad-block-input prad-block-content" readonly="readonly">Select an option</div>
		<div class="prad-select-options prad-block-input">
			<?php
			foreach ( $_options as $i => $val ) :
				$price_obj = apply_filters( 'prad_blocks_price_both_show', $val->type, $val->regular, $val->sale, $productid );
				?>
				<div
					class="prad-select-option"
					data-value="<?php echo esc_attr( $price_obj['price'] ); ?>" 
					data-label="<?php echo esc_attr( $val->value ); ?>"
					data-index="<?php echo esc_attr( $i ); ?>"
					data-ptype="<?php echo esc_attr( $val->type ); ?>"
				>
					
					<div class="prad-w-full prad-d-flex prad-justify-between prad-item-center prad-gap-8">
						<div class="prad-block-content">
							<?php echo wp_kses( $val->value, $prad_allowed_html_tags ); ?>
						</div>
						<div class="prad-block-price prad-text-upper">
							<?php echo wp_kses( $price_obj['html'], $prad_allowed_html_tags ); ?>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>
