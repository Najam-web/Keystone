<?php
/**
 * Archive Page
 */
get_header();

get_template_part('tps/hero/taxonomy');

/**
 * Breadcrumb
 */
$ozark_page_breadcrumb = ozark_inherit_option('general_archive_breadcrumb', 'breadcrumbs_archives_visibility', '2');
ozark_breadcrumbs($ozark_page_breadcrumb, get_theme_mod('breadcrumbs_separator'));

get_template_part('tpls/blog/loop');

get_footer();