<?php
/**
 * Page
 */
get_header();

get_template_part('tpls/hero/standard');

/**
 * Breadcrumb
 */
$ozark_page_breadcrumb = ozark_inherit_option('general_breadcrumb', 'breadcrumbs_page_visibility', '1');
ozark_breadcrumbs($ozark_page_breadcrumb, get_theme_mod('breadcrumbs_separator'));

/**
 * Page Title
 */
$ozark_general_title = ozark_inherit_option('general_title', 'general_title_page', '2');
$ozark_main_wrapper_class = '';

if ($ozark_general_title != '1') {
	$ozark_main_wrapper_class = 'large-pt';
}

if ($ozark_general_title == '1') :
	?>
    <div class="large-pt">
        <div class="container">
			<?php the_title('<h2 class="gs-page-title">', '</h2>') ?>
        </div>
    </div>
<?php endif; ?>
    <div class="content-wrapper-holder gs-cl large-pb <?php echo esc_attr($ozark_main_wrapper_class) ?>">
        <div class="container content-wrapper-inner">
			<?php
			if (have_posts()) {
				while (have_posts()) {
					the_post();
					the_content();
					wp_link_pages(array('before' => '<div class="gs-pagination gs-pagination-pages"><span class="gs-pages-title">' . esc_attr__( 'Pages:', 'ozark' ) . '</span><div class="gs-pagination-pages__numbers">', 'after' => '</div></div>'));
					paginate_links();
				}
			}
			?>
        </div>
    </div>
<?php
comments_template();

get_footer();