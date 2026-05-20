<?php
/**
 * Mini Cart
 */
if (!class_exists('WooCommerce') || ozark_inherit_option('shopping_cart_visibility', 'shopping_cart_visibility', '1') == '2') {
	return;
}
global $woocommerce;

/**
 * Mobile
 */
$ozark_shopping_cart_class = 'header-shopping-cart';
if (get_theme_mod('shopping_cart_mobile', '2') == '1') {
	$ozark_shopping_cart_class = 'header-shopping-cart d-flex';
} else {
	$ozark_shopping_cart_class = 'header-shopping-cart d-none d-lg-flex';
}
?>
<div class="<?php echo esc_attr($ozark_shopping_cart_class) ?>">
	<a class="header-shopping-cart-icon" href="<?php echo esc_url(wc_get_cart_url()) ?>">
        <svg width="26" height="26" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M8 2.66669L4 8.00002V26.6667C4 27.3739 4.28095 28.0522 4.78105 28.5523C5.28115 29.0524 5.95942 29.3334 6.66667 29.3334H25.3333C26.0406 29.3334 26.7189 29.0524 27.219 28.5523C27.719 28.0522 28 27.3739 28 26.6667V8.00002L24 2.66669H8Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M4 8H28" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M21.3334 13.3334C21.3334 14.7479 20.7715 16.1044 19.7713 17.1046C18.7711 18.1048 17.4145 18.6667 16 18.6667C14.5855 18.6667 13.229 18.1048 12.2288 17.1046C11.2286 16.1044 10.6667 14.7479 10.6667 13.3334" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <span class="cart-number"><?php echo sprintf('%d', WC()->cart->cart_contents_count); ?></span>
	</a>
	<div class="dropdown-cart">
		<div class="dropdown-shopping-cart widget_shopping_cart_content"></div>
	</div>
</div>