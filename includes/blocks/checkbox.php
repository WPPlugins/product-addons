<?php

namespace PRAD;

/**
 *
 *
 * This template is used to render the checkbox container
 */

defined('ABSPATH') || exit;

$inline = false;
$inline = 'between';
if ($inline) {
	$inline = 'left';
}
$column_class = 'full';
if (2 == $columns) {
	$column_class = '34';
} elseif (3 == $columns) {
	$column_class = '24';
}

?>
<div
	class="prad-parent prad-block-checkbox prad-switcher-count"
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
	<div class="prad-input-container">
		<?php
		foreach ($_options as $index => $item) :
			$price_obj = apply_filters('prad_blocks_price_both_show', $item->type, $item->regular, $item->sale, $productid);
		?>
			<div class="prad-d-flex prad-item-center prad-justify-<?php echo esc_attr($pricePosition === 'with_option' ? 'left' : 'between'); ?> prad-gap-12 prad-w-<?php echo esc_attr($column_class); ?>">
				<div class="prad-checkbox-item prad-d-flex prad-item-center prad-gap-10">
					<input
						class='prad-input'
						type="checkbox"
						id="<?php echo esc_attr($blockid . $index); ?>"
						name="prad-checkbox-<?php echo esc_attr($blockid); ?>"
						value="<?php echo esc_attr($price_obj['price']); ?>"
						data-ptype="<?php echo esc_attr($item->type); ?>"
						data-index="<?php echo esc_attr($index); ?>"
						data-label="<?php echo esc_attr($item->value); ?>"
						data-count="<?php echo esc_attr($enableCount ? 'yes' : 'no'); ?>"
						data-counter="<?php echo esc_attr($blockid . $index); ?>-switcher-count" />
					<label for="<?php echo esc_attr($blockid . $index); ?>" class="prad-d-flex prad-item-center prad-gap-10">
						<div class="prad-checkbox-mark prad-selection-none">
							<svg
								width="16"
								height="16"
								viewBox="0 0 16 16"
								fill="none"
								xmlns="http://www.w3.org/2000/svg">
								<path
									d="M13.333 4 6 11.333 2.667 8"
									stroke="currentColor"
									stroke-width="1.2"
									stroke-linecap="round"
									stroke-linejoin="round" />
							</svg>
						</div>
						<div class="prad-block-content">
							<?php echo esc_html($item->value); ?>
						</div>
					</label>
				</div>
				<div class="prad-d-flex prad-item-center prad-gap-12">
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
							class="prad-block-input prad-quantity-input switcher-count"
							data-counter="<?php echo esc_attr($blockid . $index); ?>-switcher-count" />
					<?php endif ?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</div>