<?php
/**
 * Shop Options
 */

// Create Panel and Sections
Kirki::add_panel('shop_options', array(
	'title'       => esc_attr__('Shop', 'ozark-plugin'),
	'priority'    => 6
));
Kirki::add_section('shop_functionality_section', array(
	'title'          => esc_attr__('Functionality', 'ozark-plugin'),
	'priority'       => 1,
	'panel'			=> 'shop_options'
));
Kirki::add_section('shop_style_section', array(
	'title'          => esc_attr__('Style', 'ozark-plugin'),
	'priority'       => 2,
	'panel'			=> 'shop_options'
));
Kirki::add_section('shop_thumbnail_section', array(
	'title'          => esc_attr__('Thumbnail', 'ozark-plugin'),
	'priority'       => 3,
	'panel'			=> 'shop_options'
));
Kirki::add_section('shop_product_section', array(
	'title'          => esc_attr__('Product', 'ozark-plugin'),
	'priority'       => 4,
	'panel'			=> 'shop_options'
));

/**
 * Functionality
 */
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'shop_type',
	'label'       => esc_html__('Type', 'ozark-plugin'),
	'description' => __('Select the type of shop.', 'ozark-plugin'),
	'section'     => 'shop_functionality_section',
	'default'     => 'classic-grid',
	'choices'     => array(
		'left-image' => esc_html__('Featured Image left', 'ozark-plugin'),
		'classic-grid' => esc_html__('Grid Classic', 'ozark-plugin'),
		'meta-overlay' => esc_html__('Meta Overlay', 'ozark-plugin'),
	)
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'shop_sidebar',
	'label'       => esc_html__('Sidebar', 'ozark-plugin'),
	'description' => __('Select the placement of sidebar or hide it, default is right.', 'ozark-plugin'),
	'section'     => 'shop_functionality_section',
	'default'     => '2',
	'choices'     => array(
		'1' => esc_attr__('Left', 'ozark-plugin'),
		'2' => esc_attr__('Right', 'ozark-plugin'),
		'3' => esc_attr__('Hide', 'ozark-plugin')
	),
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'shop_result_count',
	'label'       => esc_html__('Result Count', 'ozark-plugin'),
	'description' => __('Show or hide the result count.', 'ozark-plugin'),
	'section'     => 'shop_functionality_section',
	'default'     => 'show',
	'choices'     => array(
		'show' => esc_attr__('Show', 'ozark-plugin'),
		'hide' => esc_attr__('Hide', 'ozark-plugin')
	),
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'shop_catalog_ordering',
	'label'       => esc_html__('Catalog Ordering', 'ozark-plugin'),
	'description' => __('Show or hide the catalog ordering.', 'ozark-plugin'),
	'section'     => 'shop_functionality_section',
	'default'     => 'show',
	'choices'     => array(
		'show' => esc_attr__('Show', 'ozark-plugin'),
		'hide' => esc_attr__('Hide', 'ozark-plugin')
	),
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'shop_catalog_ordering_default',
	'label'       => esc_html__('Default Order', 'ozark-plugin'),
	'description' => __('Select which order you want to set default.', 'ozark-plugin'),
	'section'     => 'shop_functionality_section',
	'default'     => 'menu_order',
	'choices'     => array(
		'menu_order' => esc_attr__('Default sorting', 'ozark-plugin'),
		'popularity' => esc_attr__('Sort by popularity', 'ozark-plugin'),
		'rating' => esc_attr__('Sort by average rating', 'ozark-plugin'),
		'date' => esc_attr__('Sort by newness', 'ozark-plugin'),
		'price' => esc_attr__('Sort by price: low to high', 'ozark-plugin'),
		'price-desc' => esc_attr__('Sort by price: high to low', 'ozark-plugin')
	),
	'active_callback' => array(
		array(
			'setting'  => 'shop_catalog_ordering',
			'operator' => '==',
			'value'    => 'show'
		),
	)
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'text',
	'settings'    => 'shop_ppp',
	'label'       => esc_attr__('Posts Per Page', 'ozark-plugin'),
	'description' => __('Enter the number of products you want to display on the first page, a pagination will be created if there are more products than this number.', 'ozark-plugin'),
	'section'     => 'shop_functionality_section'
));

/**
 * Style
 */
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'shop_columns',
	'label'       => esc_html__('Columns', 'ozark-plugin'),
	'description' => __('Select the columns of Shop, default is two columns.', 'ozark-plugin'),
	'section'     => 'shop_style_section',
	'default'     => '2-columns',
	'choices'     => array(
		'1-column' => esc_attr__('1 Column', 'ozark-plugin'),
		'2-columns' => esc_attr__('2 Columns', 'ozark-plugin'),
		'3-columns' => esc_attr__('3 Columns', 'ozark-plugin'),
		'4-columns' => esc_attr__('4 Columns', 'ozark-plugin')
	),
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'shop_animation',
	'label'       => esc_html__('Animation', 'ozark-plugin'),
	'description' => __('Select initial loading animation for products.', 'ozark-plugin'),
	'section'     => 'shop_style_section',
	'default'     => 'fade-in',
	'choices'     => array(
		'none' => esc_attr__('None', 'ozark-plugin'),
		'fade-in' => esc_attr__('Fade In', 'ozark-plugin'),
		'fade-in-up' => esc_attr__('Fade In Up', 'ozark-plugin'),
		'fade-in-delay' => esc_attr__('Fade In (with delay)', 'ozark-plugin'),
		'fade-in-up-delay' => esc_attr__('Fade In Up (with delay)', 'ozark-plugin'),
	)
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'shop_spacing',
	'label'       => esc_html__('Spacing', 'ozark-plugin'),
	'description' => __('Add custom spacing between products.', 'ozark-plugin'),
	'section'     => 'shop_style_section',
	'default'     => 'no',
	'choices'     => array(
		'yes' => esc_attr__('On', 'ozark-plugin'),
		'no' => esc_attr__('Off', 'ozark-plugin')
	)
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'slider',
	'settings'    => 'shop_spacing_value',
	'label'       => __('Spacing Value', 'ozark-plugin'),
	'description' => __('Move the slider to set the value of spacing. <br /> <small>Note: The value is represented in pixels.</small>', 'ozark-plugin'),
	'section'     => 'shop_style_section',
	'default'     => 30,
	'choices'     => array(
		'min'  => '0',
		'max'  => '100',
		'step' => '1',
	),
	'active_callback' => array(
		array(
			'setting'  => 'shop_spacing',
			'operator' => '==',
			'value'    => 'yes'
		),
	)
));

/**
 * Thumbnail Resizer
 */
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'shop_thumbnail_resizer',
	'label'       => esc_html__('Thumbnail', 'ozark-plugin'),
	'description' => __('Activate a thumbnail resizer, it will crop all the images to a given width & height. <br /><small>Note: Do not forget to regenerate thumbnails.</small>', 'ozark-plugin'),
	'section'     => 'shop_thumbnail_section',
	'default'     => 'no',
	'choices'     => array(
		'yes' => esc_attr__('On', 'ozark-plugin'),
		'no' => esc_attr__('Off', 'ozark-plugin')
	),
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'shop_thumbnail_sizes',
	'label'       => esc_html__('Thumbnail Size', 'ozark-plugin'),
	'description' => __('Select the image size, you can add new thumbnail sizes in the general options.', 'ozark-plugin'),
	'section'     => 'shop_thumbnail_section',
	'default'     => 'full',
	'choices'     => grada_thumbnail_sizes(),
	'active_callback' => array(
		array(
			'setting'  => 'shop_thumbnail_resizer',
			'operator' => '==',
			'value'    => 'yes'
		),
	)
));

/**
 * Product Settings
 */
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'product_sidebar',
	'label'       => esc_html__('Sidebar', 'ozark-plugin'),
	'description' => __('Select the placement of sidebar or hide it, default is hidden.', 'ozark-plugin'),
	'section'     => 'shop_product_section',
	'default'     => '3',
	'choices'     => array(
		'1' => esc_attr__('Left', 'ozark-plugin'),
		'2' => esc_attr__('Right', 'ozark-plugin'),
		'3' => esc_attr__('Hide', 'ozark-plugin')
	)
));
// Navigation
Kirki::add_field('grada_kirki', array(
	'type'        => 'custom',
	'settings'    => 'product_navigation_message',
	'section'     => 'shop_product_section',
	'default'     => '<h1>' . esc_html__('Navigation', 'ozark-plugin') . '</h1><hr>'
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'product_navigation',
	'label'       => esc_html__('Navigation', 'ozark-plugin'),
	'description' => __('Select the visibility of the navigation.', 'ozark-plugin'),
	'section'     => 'shop_product_section',
	'default'     => '1',
	'choices'     => array(
		'1' => esc_attr__('Show', 'ozark-plugin'),
		'2' => esc_attr__('Hide', 'ozark-plugin')
	)
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'product_navigation_back_url',
	'label'       => esc_html__('Back URL', 'ozark-plugin'),
	'description' => __('Add an url which will be displayed on the center and will send you to shop.', 'ozark-plugin'),
	'section'     => 'product_options',
	'default'     => '1',
	'choices'     => array(
		'1' => esc_attr__('Show', 'ozark-plugin'),
		'2' => esc_attr__('Hide', 'ozark-plugin')
	),
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'text',
	'settings'    => 'product_navigation_back_url_link',
	'label'       => esc_html__('Link', 'ozark-plugin'),
	'description' => __('Change the link of the text, by default it will send you to the shop page.', 'ozark-plugin'),
	'section'     => 'product_options',
	'active_callback' => array(
		array(
			'setting'  => 'product_navigation_back_url',
			'operator' => '==',
			'value'    => '1'
		),
	)
));

// Gallery
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'product_share',
	'label'       => esc_html__('Share', 'ozark-plugin'),
	'description' => __('Select the visibility of share icons. <br /><small>Note: Make sure to install and activate the GradaStudio Share plugin.</small>', 'ozark-plugin'),
	'section'     => 'shop_product_section',
	'default'     => '2',
	'choices'     => array(
		'1' => esc_attr__('Show', 'ozark-plugin'),
		'2' => esc_attr__('Hide', 'ozark-plugin')
	),
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'custom',
	'settings'    => 'product_gallery_message',
	'section'     => 'shop_product_section',
	'default'     => '<h1>' . esc_html__('Gallery', 'ozark-plugin') . '</h1><hr>'
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'product_gallery_alignment',
	'label'       => esc_html__('Alignment', 'ozark-plugin'),
	'description' => __('Select the alignment of the gallery, if left is selected the content will move right and vice versa.', 'ozark-plugin'),
	'section'     => 'shop_product_section',
	'default'     => '1',
	'choices'     => array(
		'1' => esc_attr__('Left', 'ozark-plugin'),
		'2' => esc_attr__('Right', 'ozark-plugin')
	)
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'product_gallery_width',
	'label'       => esc_html__('Width', 'ozark-plugin'),
	'description' => __('Select the width of the gallery.', 'ozark-plugin'),
	'section'     => 'shop_product_section',
	'default'     => '1',
	'choices'     => array(
		'1' => esc_attr__('One Half (1/2)', 'ozark-plugin'),
		'2' => esc_attr__('Two Third Column (2/3)', 'ozark-plugin'),
		'3' => esc_attr__('Three Fourth Column (3/4)', 'ozark-plugin')
	)
));

// Related
Kirki::add_field('grada_kirki', array(
	'type'        => 'custom',
	'settings'    => 'product_gallery_related',
	'section'     => 'shop_product_section',
	'default'     => '<h1>' . esc_html__('Related', 'ozark-plugin') . '</h1><hr>'
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'product_related',
	'label'       => esc_html__('Visibility', 'ozark-plugin'),
	'description' => __('Select the visibility of the related products.', 'ozark-plugin'),
	'section'     => 'shop_product_section',
	'default'     => '1',
	'choices'     => array(
		'1' => esc_attr__('Show', 'ozark-plugin'),
		'2' => esc_attr__('Hide', 'ozark-plugin')
	)
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'product_related_count',
	'label'       => esc_html__('Number', 'ozark-plugin'),
	'description' => __('Select how many products you want to display in related section.', 'ozark-plugin'),
	'section'     => 'shop_product_section',
	'default'     => '4',
	'choices'     => array(
		'1' => esc_attr__('1 Product', 'ozark-plugin'),
		'2' => esc_attr__('2 Products', 'ozark-plugin'),
		'3' => esc_attr__('3 Products', 'ozark-plugin'),
		'4' => esc_attr__('4 Products', 'ozark-plugin')
	)
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'product_thumbnail_resizer',
	'label'       => esc_html__('Thumbnail', 'ozark-plugin'),
	'description' => __('Activate a thumbnail resizer, it will crop all the related products images to a given width & height. <br /><small>Note: Do not forget to regenerate thumbnails.</small>', 'ozark-plugin'),
	'section'     => 'shop_product_section',
	'default'     => 'no',
	'choices'     => array(
		'yes' => esc_attr__('On', 'ozark-plugin'),
		'no' => esc_attr__('Off', 'ozark-plugin')
	),
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'product_thumbnail_sizes',
	'label'       => esc_html__('Thumbnail Size', 'ozark-plugin'),
	'description' => __('Select the image size, you can add new thumbnail sizes in the general options.', 'ozark-plugin'),
	'section'     => 'shop_product_section',
	'default'     => 'full',
	'choices'     => grada_thumbnail_sizes(),
	'active_callback' => array(
		array(
			'setting'  => 'product_thumbnail_resizer',
			'operator' => '==',
			'value'    => 'yes'
		),
	)
));
