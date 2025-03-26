<?php

namespace PRAD;

/**
 *
 *
 * This template is used to render the checkbox container
 */

defined('ABSPATH') || exit;

$input_type = $multiple ? 'checkbox' : 'radio';

?>


<div
	class="prad-parent prad-block-img-swatches prad-switcher-count"
	data-bid="<?php echo esc_attr($blockid); ?>"
	data-sectionid="<?php echo esc_attr($sectionid); ?>"
	data-label="<?php echo esc_attr($label); ?>"
	data-enlogic="<?php echo esc_attr($en_logic ? 'yes' : 'no'); ?>"
	data-required="<?php echo esc_attr($required ? 'yes' : 'no'); ?>"
	data-fieldconditions="<?php echo esc_attr(wp_json_encode($fieldConditions)); ?>"
	data-btype="<?php echo esc_attr($btype); ?>"
	data-defval="<?php echo esc_attr(isset($defval) ? $defval : ''); ?>">
	<?php if (! $hide) : ?>
		<div class="prad-relative prad-w-fit">
			<div class="prad-mb-12 prad-block-title"><?php echo wp_kses($label, $prad_allowed_html_tags); ?></div>
			<?php if ($required) : ?>
				<div class="prad-block-required prad-absolute">
					*
				</div>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<div class="prad-d-flex prad-flex-wrap prad-gap-10">
		<?php
		foreach ($_options as $index => $item) :
			$img_url   = isset($item->img) ? $item->img : '';
			$price_obj = apply_filters('prad_blocks_price_both_show', $item->type, $item->regular, $item->sale, $productid);
		?>
			<div class="prad-swatch-item-wrapper prad-relative">
				<div class="prad-swatch-container prad-p-2 prad-mb-4 prad-w-fit prad-relative">
					<input
						class="prad-input-hidden"
						type=<?php echo esc_attr($input_type); ?>
						data-index="<?php echo esc_attr($index); ?>"
						id="<?php echo esc_attr($blockid . $index); ?>"
						name="<?php echo esc_attr($blockid); ?>"
						value="<?php echo esc_attr($price_obj['price']); ?>"
						data-ptype="<?php echo esc_attr($item->type); ?>"
						data-label="<?php echo esc_attr($item->value); ?>"
						data-count="<?php echo esc_attr($enableCount ? 'yes' : 'no'); ?>"
						data-counter="<?php echo esc_attr($blockid . $index); ?>-switcher-count" />
					<label class="prad-lh-0 prad-mb-0" for="<?php echo esc_attr($blockid . $index); ?>">
						<img class="prad-swatch-item" title="<?php echo esc_attr($price_obj['price']); ?>" src="<?php echo esc_url(! empty($img_url) ? $img_url : plugin_dir_url(dirname(__DIR__, 1)) . 'assets/img/default-product.png'); ?>" alt="swatch item" />
					</label>
					<div class="prad-swatch-mark-image">
						<svg
							xmlns="http://www.w3.org/2000/svg"
							fill="none"
							width="16"
							height="16"
							viewBox="0 0 16 16">
							<rect width="16" height="16" fill="currentColor" rx="2" />
							<path
								stroke="#fff"
								stroke-linecap="round"
								stroke-linejoin="round"
								stroke-width="1.5"
								d="m12.125 5.375-5.25 5.25L4.25 8" />
						</svg>
					</div>
				</div>
				<div class="prad-d-flex prad-flex-column prad-gap-2 prad-p-2">
					<div class="prad-block-content">
						<?php echo wp_kses($item->value, $prad_allowed_html_tags); ?>
					</div>
					<div class="prad-block-price prad-text-upper">
						<?php echo wp_kses($price_obj['html'], $prad_allowed_html_tags); ?>
					</div>
					<?php if ($enableCount) : ?>
						<input
							id="prad_quantity_<?php echo esc_attr($blockid . $index); ?>"
							name="prad_quantity_<?php echo esc_attr($blockid . $index); ?>"
							type="number"
							placeholder="1"
							min="<?php echo esc_attr($min ? $min : 0); ?>"
							max="<?php echo esc_attr($max ? $max : 0); ?>"
							value="<?php echo esc_attr($item->quantity); ?>"
							class="prad-block-input prad-quantity-input switcher-count"
							data-counter="<?php echo esc_attr($blockid . $index); ?>-switcher-count" />
					<?php endif ?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</div>