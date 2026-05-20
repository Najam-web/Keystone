<?php
/**
 * List - switch images
 */
$ozark_portfolio_list_class = ['gs-portfolio-item', 'gs-portfolio-item--list'];
$ozark_portfolio_content_holder_class = ['entry-details'];

?>
<div class="<?php echo esc_attr( implode( ' ', $ozark_portfolio_list_class ) ); ?>">
	<div class="<?php echo esc_attr( implode(' ', $ozark_portfolio_content_holder_class)); ?>">
		<div class="entry-details__inner">
			<div class="portfolio-info">
				<h3 class="entry-details-title">
					<a href="<?php the_permalink() ?>"><?php the_title() ?></a>
				</h3>
				<a href="<?php the_permalink(); ?>" class="gs-link-button"><?php esc_html_e( 'View project', 'ozark' ); ?></a>
			</div>
		</div>
	</div>
	<div class="entry-thumbnail">
		<div class="entry-thumbnail-inner">
			<a href="<?php the_permalink() ?>" class="entry-thumbnail__link">
				<?php if (has_post_thumbnail()) : ?>
					<div class="entry-image-ratio" style="<?php echo esc_attr(ozark_thumbnail_calculation($grada_portfolio_thumbnail_resizer)) ?>">
						<?php
						/**
						 * Thumbnail Sizes
						 *
						 * It inherits the option via set query var.
						 */
						if ($grada_portfolio_thumbnail_resizer) {
							the_post_thumbnail($grada_portfolio_thumbnail_resizer);
						} else {
							the_post_thumbnail();
						}
						?>
					</div>
				<?php else: ?>
					<div class="entry-image-ratio" style="padding-bottom: 100%;">
						<img src="<?php echo esc_url(OZARK_THEME_PLACEHOLDER) ?>" alt="<?php echo esc_attr__('Image Placeholder Image', 'ozark'); ?>">
					</div>
				<?php endif; ?>
			</a>
		</div>
	</div>
</div>