<?php
/**
 * Portfolio Item Gallery
 */

/**
 * Columns
 *
 * Change gallery items columns
 * via customizer or individually.
 */
switch (ozark_inherit_option('portfolio_item_gallery_columns', 'portfolio_item_gallery_columns', '1')) {
	default:
		$ozark_gallery_item_column = 'col-12';
		break;
	case '2':
		$ozark_gallery_item_column = 'col-sm-6';
		break;
	case '3':
		$ozark_gallery_item_column = 'col-sm-6 col-md-4';
		break;
	case '4':
		$ozark_gallery_item_column = 'col-sm-6 col-md-3';
		break;
}

/**
 * Animation & WOW Delay
 */
$ozark_portfolio_item_gallery_animation = ozark_inherit_option('portfolio_item_gallery_animation', 'portfolio_item_gallery_animation', '2');
$ozark_portfolio_item_holder_class = 'gs-portfolo-media-item';

if ($ozark_portfolio_item_gallery_animation == '2' || $ozark_portfolio_item_gallery_animation == '4') {
	$ozark_portfolio_item_holder_class .= ' gsFadeIn wow';
} elseif ($ozark_portfolio_item_gallery_animation == '3' || $ozark_portfolio_item_gallery_animation == '5') {
	$ozark_portfolio_item_holder_class .= ' gsFadeInUp wow';
}

$ozark_data_wow_delay = false;
$ozark_data_wow_seconds = 0;

if ($ozark_portfolio_item_gallery_animation == '4' || $ozark_portfolio_item_gallery_animation == '5') {
	$ozark_data_wow_delay = true;
}

if (have_rows('portfolio_item_gallery')) :
	?>
	<div class="gs-portfolio-media">
		<div class="row isotope-container">
			<?php while (have_rows('portfolio_item_gallery')) : the_row(); ?>
				<?php
				/**
				 * WOW Animation
				 */
				$ozark_data_wow_seconds == 12 ? $ozark_data_wow_seconds = 0 : '';
				$ozark_wow_holder = "data-wow-delay=". $ozark_data_wow_seconds/10 ."s";
				?>
				<div class="iso-item <?php echo esc_attr($ozark_gallery_item_column) ?>">
					<div class="gs-popup <?php echo esc_attr($ozark_portfolio_item_holder_class) ?>" <?php echo esc_attr($ozark_data_wow_delay === true && $ozark_data_wow_seconds ? $ozark_wow_holder : '') ?>>
						<?php if (get_row_layout() == 'portfolio_item_gallery_image') : ?>
							<a class="entry-image-ratio gs-popup-link" title="<?php echo esc_attr(get_sub_field('portfolio_item_gallery_image_obj')['title']) ?>" data-mfp-src="<?php echo esc_url(get_sub_field('portfolio_item_gallery_image_obj')['url']) ?>" style="<?php echo esc_attr(ozark_image_calculation(get_sub_field('portfolio_item_gallery_image_obj')['id'])) ?>">
								<img src="<?php echo esc_url(get_sub_field('portfolio_item_gallery_image_obj')['url']) ?>" alt="<?php echo esc_attr(get_sub_field('portfolio_item_gallery_image_obj')['alt']) ?>">
							</a>
						<?php endif; ?>
					</div>
				</div>
				<?php $ozark_data_wow_seconds = $ozark_data_wow_seconds + 2; endwhile; ?>
		</div>
	</div>
<?php
endif;