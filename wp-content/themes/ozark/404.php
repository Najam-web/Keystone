<?php
/**
 * 404
 */
get_header();

/**
 * Hero
 */
$ozark_404_hero_style = $ozark_404_overlay_style = [];

/**
 * Image
 */
if (get_theme_mod('404_hero_image')) {
	$ozark_404_hero_style[] = 'background-image: url('. esc_url(wp_get_attachment_url(get_theme_mod('404_hero_image'))) .')';
}

/**
 * Overlay
 */
if (get_theme_mod('404_hero_overlay', '2') == '1') {
	if (get_theme_mod('404_hero_overlay_opacity')) {
		$ozark_404_overlay_style[] = 'opacity: '. get_theme_mod('404_hero_overlay_opacity') .'';
	}

	if (get_theme_mod('404_hero_overlay_color')) {
		$ozark_404_overlay_style[] = 'background-color: '. get_theme_mod('404_hero_overlay_color') .'';
	}
}

echo sprintf(
	'<div class="gs-page-404">
        <div class="gs-page-heading-outer d-flex">
            <div class="gs-page-heading-bg">
                <div class="gs-page-heading-bg-img" %s></div>
                %s
            </div>
            <div class="gs-page-heading-inner align-self-center">
                <div class="container">
                    <div class="row">
                    	<div class="col-lg-5 page-404-content">
                    		<span class="gs-page-not-found">%s</span>
	                        <div class="gs-page-heading-title gsFadeIn wow"><h2>%s</h2></div>
		                    <div class="gs-page-heading-description gsFadeIn wow"><p>%s</p></div>
		                    <a href="%s" class="gs-btn gs-btn-regular gs-btn-accent gsFadeIn wow">%s</a>
						</div>
					</div>
                </div>
            </div>
        </div>
        <span class="gs-error-code">404</span>
    </div>',
	$ozark_404_hero_style ? 'style="'. implode(';', $ozark_404_hero_style) .'"' : '',
	get_theme_mod('404_hero_overlay', '2') == '1' ? '<div class="gs-page-heading-bg-overlay" style="'. implode(';', $ozark_404_overlay_style) .'"></div>' : '',
	esc_html__( 'Page Not Found', 'ozark' ),
	get_theme_mod('404_title') ? get_theme_mod('404_title') : esc_html__('We’re sorry, the page you have looked for does not exist in our database.', 'ozark'),
	get_theme_mod('404_description') ? get_theme_mod('404_description') : esc_html__('Perhaps you would like to go to our home page?', 'ozark'),
	get_theme_mod('404_button_url') ? get_theme_mod('404_button_url') : esc_url(home_url('/')),
	get_theme_mod('404_button_text') ? get_theme_mod('404_button_text') : esc_attr__('Go to Home', 'ozark')
);

get_footer();