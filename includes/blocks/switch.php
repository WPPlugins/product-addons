<?php

namespace PRAD;

/**
 *
 *
 * This template is used to render the checkbox container
 */

defined('ABSPATH') || exit;

$item      = $_options[0];
$price_obj = apply_filters('prad_blocks_price_both_show', $item->type, $item->regular, $item->sale, $productid);
?>

<div
	class="prad-parent prad-block-switch _switchCount"
	data-bid="<?php echo esc_attr($blockid); ?>"
	data-sectionid="<?php echo esc_attr($sectionid); ?>"
	data-label="<?php echo esc_attr($label); ?>"
	data-enlogic="<?php echo esc_attr($en_logic ? 'yes' : 'no'); ?>"
	data-required="<?php echo esc_attr($required ? 'yes' : 'no'); ?>"
	data-fieldconditions="<?php echo esc_attr(wp_json_encode($fieldConditions)); ?>"
	data-btype="<?php echo esc_attr($btype); ?>"
	data-defval="<?php echo esc_attr(isset($defval) ? $defval : ''); ?>">
	<div class="prad-d-flex prad-item-center prad-gap-12 prad-mb-12">
		<?php if (! $hide) : ?>
			<div class="prad-relative prad-w-fit">
				<div class="prad-block-title"><?php echo wp_kses($label, $prad_allowed_html_tags); ?></div>
				<?php if ($required) : ?>
					<div class="prad-block-required prad-absolute">
						*
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<?php if ($pricePosition === 'with_title') : ?>
			<div class="prad-block-price prad-text-upper">
				<?php echo wp_kses($price_obj['html'], $prad_allowed_html_tags); ?>
			</div>
		<?php endif; ?>
	</div>
	<div class="prad-d-flex prad-item-center prad-justify-<?php echo esc_attr($pricePosition === 'with_option' ? 'left' : 'between') ?>  prad-gap-12 prad-w-full">
		<div class="prad-switch-item prad-d-flex prad-item-center prad-gap-10">
			<input
				class='prad-input'
				type="checkbox"
				id="<?php echo esc_attr($blockid); ?>"
				name="prad-checkbox-<?php echo esc_attr($blockid); ?>"
				value="<?php echo esc_attr($price_obj['price']); ?>"
				data-ptype="<?php echo esc_attr($item->type); ?>"
				data-index="0"
				data-label="<?php echo esc_attr($item->value); ?>"
				data-count="<?php echo esc_attr($enableCount ? 'yes' : 'no'); ?>"
				data-counter="<?php echo esc_attr($blockid) . '-switcher-count'; ?>" />
			<label for="<?php echo esc_attr($blockid); ?>" class="prad-d-flex prad-item-center prad-gap-10">
				<div class="prad-switch-body prad-selection-none">
					<div class="prad-switch-thumb"></div>
				</div>
				<div class="prad-block-content">
					<?php echo wp_kses($item->value, $prad_allowed_html_tags); ?>
				</div>
			</label>
		</div>
		<div class="prad-d-flex prad-item-center prad-gap-12">
			<?php if ($pricePosition !== 'with_title') : ?>
				<div class="prad-block-price prad-text-upper">
					<?php echo wp_kses($price_obj['html'], $prad_allowed_html_tags); ?>
				</div>
			<?php endif; ?>
			<?php if ($enableCount) : ?>
				<input
					id="prad_quantity_<?php echo esc_attr($blockid); ?>"
					name="prad_quantity_<?php echo esc_attr($blockid); ?>"
					type="number"
					placeholder="1"
					min="<?php echo esc_attr($min ? $min : 0); ?>"
					max="<?php echo esc_attr($max ? $max : 0); ?>"
					class="prad-block-input prad-quantity-input switcher-count"
					data-counter="<?php echo esc_attr($blockid); ?>-switcher-count" />
			<?php endif ?>
		</div>
	</div>
</div>