<?php
global $wp_query;

/**
 * Portfolio Category
 */
get_header();

get_template_part('tpls/hero/taxonomy');

/**
 * Meta
 */
set_query_var('grada_portfolio_meta_thumbnail', 'yes');
set_query_var('grada_portfolio_meta_title', 'yes');
set_query_var('grada_portfolio_meta_categories', 'yes');
set_query_var('grada_portfolio_meta_icon', false);
set_query_var('grada_portfolio_thumbnail_resizer', false);
set_query_var('grada_portfolio_carousel_height', 'auto');

/**
 * Hover Visibility and Hover Animation
 */
set_query_var('grada_portfolio_hover_visibility', 'show');

/**
 * Hover
 */
set_query_var('grada_portfolio_style_hover_active', 'no');
set_query_var('grada_portfolio_style_hover_meta_vertical_alignment', 'center');
set_query_var( 'grada_portfolio_style_hover_button', false );

$grada_portfolio_category_id = uniqid();

/**
 * Animation & WOW Delay
 */
$grada_data_wow_delay = false;
$grada_data_wow_seconds = 0;
$grada_portfolio_item_class = ' wow gsSkewIn';

/**
 * Breadcrumb
 */
$ozark_page_breadcrumb = ozark_inherit_option('general_archive_breadcrumb', 'breadcrumbs_archives_visibility', '2');
ozark_breadcrumbs($ozark_page_breadcrumb, get_theme_mod('breadcrumbs_separator'));

do_action('ozark_open_container');
?>
<div class="gs-portfolio-wrapper large-pt large-pb">
    <div class="gs-portfolio-list gs-portfolio-list--classic-grid">
        <div class="row isotope-container" data-entries-id="<?php echo esc_attr( $grada_portfolio_category_id ); ?>">
            <?php while (have_posts()) : the_post(); ?>
                <?php
	            /**
	             * WOW Animation
	             */
	            $grada_data_wow_seconds == 12 ? $grada_data_wow_seconds = 0 : '';
	            $grada_wow_holder = "data-wow-delay=". $grada_data_wow_seconds/10 ."s";
	            ?>
                <article class="iso-item col-sm-6 col-md-4 <?php echo esc_attr($grada_portfolio_item_class); ?>" id="id-<?php the_ID() ?>" data-entry-id="<?php the_ID() ?>">
                    <div class="entry-holder <?php echo esc_attr($grada_portfolio_item_class) ?>" <?php echo esc_attr($grada_data_wow_delay === true && $grada_data_wow_seconds ? $grada_wow_holder : '') ?>>
	                    <?php get_template_part('tpls/portfolio/style/classic-grid')  ?>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
        <?php grada_paging_navigation($wp_query); ?>
    </div>
</div>
<?php
do_action('ozark_close_container');

get_footer();