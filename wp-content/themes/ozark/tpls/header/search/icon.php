<?php
/**
 * Search Icon
 */

/**
 * Visibility
 */
if (ozark_inherit_option('header_search_visibility', 'header_search_visibility', '1') == '2') {
	return;
}

/**
 * Mobile
 */
$ozark_site_search_icon_class = '';

if (get_theme_mod('header_search_mobile', '2') == '1') {
	$ozark_site_search_icon_class = 'search-button-trigger d-flex';
} else {
	$ozark_site_search_icon_class = 'search-button-trigger d-none d-lg-flex';
}
?>
<a class="<?php echo esc_attr($ozark_site_search_icon_class) ?>" href="#">
    <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M11.9167 20.5833C16.7031 20.5833 20.5833 16.7031 20.5833 11.9167C20.5833 7.1302 16.7031 3.25 11.9167 3.25C7.1302 3.25 3.25 7.1302 3.25 11.9167C3.25 16.7031 7.1302 20.5833 11.9167 20.5833Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M22.75 22.75L18.0375 18.0375" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
</a>