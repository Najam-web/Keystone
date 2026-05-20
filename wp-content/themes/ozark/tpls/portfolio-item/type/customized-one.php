<div class="row portfolio-single-customized">
	<div class="col-12 portfolio-title-customized">
		<?php the_title('<h2 class="portfolio-single-title">', '</h2>') ?>
		<?php if (get_field('portfolio_item_subtitle')) : ?>
			<h5 class="portfolio-single-subtitle"><?php echo wp_kses_post(get_field('portfolio_item_subtitle')) ?></h5>
		<?php endif; ?>
	</div>
	<div class="col-12">
		<?php get_template_part('tpls/portfolio-item/gallery') ?>
	</div>
	<div class="col-12">
		<div class="row">
			<div class="gs-portfolio-content-outer col-12">
				<div class="gs-portfolio-content-inner">
					<div class="gs-portfolio-content-body">
						<?php the_content() ?>
					</div>
					<?php
						if (get_theme_mod('portfolio_item_share', '2') == '1') {
							get_template_part('tpls/extra/share');
						}
					?>
				</div>
			</div>
			<div class="col-12">
				<?php get_template_part('tpls/portfolio-item/tabs') ?>
			</div>
		</div>
	</div>
</div>