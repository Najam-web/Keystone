<?php 
/**
 * Blog Options
 */

// Create Panel and Sections
Kirki::add_panel('blog_options', array(
    'title'       => esc_attr__('Blog', 'ozark-plugin'),
    'priority'    => 5
));
Kirki::add_section('blog_functionality_options', array(
    'title'          => esc_attr__('Functionality', 'ozark-plugin'),
	'priority'       => 1,
	'panel'			=> 'blog_options'
));
Kirki::add_section('blog_style_options', array(
    'title'          => esc_attr__('Style', 'ozark-plugin'),
	'priority'       => 2,
	'panel'			=> 'blog_options'
));
Kirki::add_section('blog_thumbnail_options', array(
    'title'       => esc_attr__('Thumbnail', 'ozark-plugin'),
    'panel'		  => 'blog_options',
    'priority'    => 3
));
Kirki::add_section('blog_post_options', array(
    'title'          => esc_attr__('Post', 'ozark-plugin'),
	'priority'       => 4,
	'panel'			=> 'blog_options'
));
Kirki::add_section('blog_static_options', array(
    'title'          => esc_attr__('Static', 'ozark-plugin'),
    'description'    => esc_attr__('The options in this section will be displayed only in the blog static page.', 'ozark-plugin'),
	'priority'       => 5,
	'panel'			=> 'blog_options'
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_type',
    'label'       => esc_html__('Type', 'ozark-plugin'),
    'description' => __('Select the type of Blog.', 'ozark-plugin'),
	'section'     => 'blog_functionality_options',
	'default'     => '2',
    'choices'     => array(
	    'left-image' => esc_html__('Featured Image left', 'ozark-plugin'),
	    'classic-grid' => esc_html__('Grid Classic', 'ozark-plugin')
    )
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_sidebar',
    'label'       => esc_html__('Sidebar', 'ozark-plugin'),
    'description' => __('Select the placement of sidebar or hide it, default is right.', 'ozark-plugin'),
	'section'     => 'blog_functionality_options',
	'default'     => '2',
    'choices'     => array(
        '1' => esc_attr__('Left', 'ozark-plugin'),
        '2' => esc_attr__('Right', 'ozark-plugin'),
        '3' => esc_attr__('Hide', 'ozark-plugin')
    )
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_pagination_visibility',
    'label'       => esc_html__('Pagination Visibility', 'ozark-plugin'),
    'description' => __('Select the pagination visibility. <br /><small>The pagination will not be displayed if there are less posts than posts per page number, even if the option is show.</small>', 'ozark-plugin'),
	'section'     => 'blog_functionality_options',
	'default'     => '1',
    'choices'     => array(
        '1' => esc_attr__('Show', 'ozark-plugin'),
        '2' => esc_attr__('Hide', 'ozark-plugin')
    ),
));
/**
 * Blog Style
 */
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_columns',
    'label'       => esc_html__('Columns', 'ozark-plugin'),
    'description' => __('Select the columns of Blog, default is two columns.', 'ozark-plugin'),
	'section'     => 'blog_style_options',
	'default'     => '2',
    'choices'     => array(
        '1' => esc_attr__('1 Column', 'ozark-plugin'),
        '2' => esc_attr__('2 Columns', 'ozark-plugin'),
        '3' => esc_attr__('3 Columns', 'ozark-plugin'),
        '4' => esc_attr__('4 Columns', 'ozark-plugin')
    )
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_animation',
    'label'       => esc_html__('Animation', 'ozark-plugin'),
    'description' => __('Select initial loading animation for posts.', 'ozark-plugin'),
	'section'     => 'blog_style_options',
	'default'     => '2',
    'choices'     => array(
        '1' => esc_attr__('None', 'ozark-plugin'),
        '2' => esc_attr__('Fade In', 'ozark-plugin'),
        '3' => esc_attr__('Fade In Up', 'ozark-plugin'),
        '4' => esc_attr__('Fade In (with delay)', 'ozark-plugin'),
        '5' => esc_attr__('Fade In Up (with delay)', 'ozark-plugin'),
    )
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_spacing',
    'label'       => esc_html__('Spacing', 'ozark-plugin'),
    'description' => __('Add custom spacing between posts.', 'ozark-plugin'),
	'section'     => 'blog_style_options',
	'default'     => '2',
    'choices'     => array(
        '1' => esc_attr__('On', 'ozark-plugin'),
        '2' => esc_attr__('Off', 'ozark-plugin')
    )
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'slider',
	'settings'    => 'blog_spacing_value',
	'label'       => __('Spacing Value', 'ozark-plugin'),
	'description' => __('Move the slider to set the value of spacing. <br /> <small>Note: The value is represented in pixels.</small>', 'ozark-plugin'),
    'section'     => 'blog_style_options',
    'default'     => 30,
	'choices'     => array(
		'min'  => '0',
		'max'  => '100',
		'step' => '1',
    ),
    'active_callback' => array(
        array(
            'setting'  => 'blog_spacing',
            'operator' => '==',
            'value'    => '1'
        ),
    )
));

// Hover
Kirki::add_field('grada_kirki', array(
	'type'        => 'custom',
	'settings'    => 'blog_hover_title',
	'section'     => 'blog_style_options',
	'default'     => '<h1>' . esc_html__('Hover', 'ozark-plugin') . '</h1><hr>'
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_hover_visibility',
    'label'       => esc_html__('Visibility', 'ozark-plugin'),
    'description' => esc_html__('Select the visibility of the hover.', 'ozark-plugin'),
	'section'     => 'blog_style_options',
	'default'     => 'none',
    'choices'     => array(
	    'none' => esc_html__('None', 'ozark-plugin'),
	    'grayscale' => esc_html__('Grayscale', 'ozark-plugin'),
	    'image-clip' => esc_html__('Clip Effect', 'ozark-plugin'),
	    'scale' => esc_html__('Scale', 'ozark-plugin'),
    )
));

// Meta
Kirki::add_field('grada_kirki', array(
	'type'        => 'custom',
	'settings'    => 'blog_meta_title',
	'section'     => 'blog_style_options',
	'default'     => '<h1>' . esc_html__('Meta', 'ozark-plugin') . '</h1><hr>'
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_date_visibility',
    'label'       => esc_html__('Date', 'ozark-plugin'),
    'description' => __('Select the visibility of the date.', 'ozark-plugin'),
	'section'     => 'blog_style_options',
	'default'     => 'yes',
    'choices'     => array(
        'yes' => esc_attr__('Show', 'ozark-plugin'),
        'no' => esc_attr__('Hide', 'ozark-plugin')
    )
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_categories_visibility',
    'label'       => esc_html__('Categories', 'ozark-plugin'),
    'description' => __('Select the visibility of the categories.', 'ozark-plugin'),
	'section'     => 'blog_style_options',
	'default'     => 'yes',
    'choices'     => array(
        'yes' => esc_attr__('Show', 'ozark-plugin'),
        'no' => esc_attr__('Hide', 'ozark-plugin')
    )
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_tags_visibility',
    'label'       => esc_html__('Tags', 'ozark-plugin'),
    'description' => __('Select the visibility of the tags.', 'ozark-plugin'),
	'section'     => 'blog_style_options',
	'default'     => 'no',
    'choices'     => array(
        'yes' => esc_attr__('Show', 'ozark-plugin'),
        'no' => esc_attr__('Hide', 'ozark-plugin')
    )
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_excerpt_visibility',
    'label'       => esc_html__('Excerpt', 'ozark-plugin'),
    'description' => __('Select the visibility of the excerpt.', 'ozark-plugin'),
	'section'     => 'blog_style_options',
	'default'     => 'yes',
    'choices'     => array(
        'yes' => esc_attr__('Show', 'ozark-plugin'),
        'no' => esc_attr__('Hide', 'ozark-plugin')
    )
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_author_visibility',
    'label'       => esc_html__('Author', 'ozark-plugin'),
    'description' => __('Select the visibility of the author.', 'ozark-plugin'),
	'section'     => 'blog_style_options',
	'default'     => 'yes',
    'choices'     => array(
        'yes' => esc_attr__('Show', 'ozark-plugin'),
        'no' => esc_attr__('Hide', 'ozark-plugin')
    )
));

/**
 * Thumbnail Resizer
 */
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_thumbnail_visibility',
    'label'       => esc_html__('Visibility', 'ozark-plugin'),
    'description' => __('Select the visibility of the thumbnail on blog pages.', 'ozark-plugin'),
	'section'     => 'blog_thumbnail_options',
	'default'     => 'yes',
    'choices'     => array(
        'yes' => esc_attr__('Show', 'ozark-plugin'),
        'no' => esc_attr__('Hide', 'ozark-plugin')
    ),
));

Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_thumbnail_resizer',
    'label'       => esc_html__('Resizer', 'ozark-plugin'),
    'description' => __('Activate a thumbnail resizer, it will crop all the images to a given width & height. <br /><small>Note: Do not forget to regenerate thumbnails.</small>', 'ozark-plugin'),
	'section'     => 'blog_thumbnail_options',
	'default'     => 'no',
    'choices'     => array(
        'yes' => esc_attr__('On', 'ozark-plugin'),
        'no' => esc_attr__('Off', 'ozark-plugin')
    ),
));

Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_thumbnail_sizes',
    'label'       => esc_html__('Image Sizes', 'ozark-plugin'),
    'description' => __('Select the image size, you can add new thumbnail sizes in the general options.', 'ozark-plugin'),
	'section'     => 'blog_thumbnail_options',
	'default'     => 'full',
    'choices'     => grada_thumbnail_sizes(),
    'active_callback' => array(
        array(
            'setting'  => 'blog_thumbnail_resizer',
            'operator' => '==',
            'value'    => 'yes'
        ),
    )
));

/**
 * Post
 */
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_post_thumbnail',
    'label'       => esc_html__('Thumbnail', 'ozark-plugin'),
    'description' => __('Select the visibility of the thumbnail on post.', 'ozark-plugin'),
	'section'     => 'blog_post_options',
	'default'     => '1',
    'choices'     => array(
        '1' => esc_attr__('Show', 'ozark-plugin'),
        '2' => esc_attr__('Hide', 'ozark-plugin')
    ),
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_post_share',
    'label'       => esc_html__('Share', 'ozark-plugin'),
    'description' => __('Select the visibility of share icons. <br /><small>Note: Make sure to install and activate the GradaStudio Share plugin.</small>', 'ozark-plugin'),
	'section'     => 'blog_post_options',
	'default'     => '2',
    'choices'     => array(
        '1' => esc_attr__('Show', 'ozark-plugin'),
        '2' => esc_attr__('Hide', 'ozark-plugin')
    ),
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_post_sidebar',
    'label'       => esc_html__('Sidebar', 'ozark-plugin'),
    'description' => __('Select the placement of sidebar or hide it, default is right.', 'ozark-plugin'),
	'section'     => 'blog_post_options',
	'default'     => '2',
    'choices'     => array(
        '1' => esc_attr__('Left', 'ozark-plugin'),
        '2' => esc_attr__('Right', 'ozark-plugin'),
        '3' => esc_attr__('Hide', 'ozark-plugin')
    ),
));

// Navigation
Kirki::add_field('grada_kirki', array(
	'type'        => 'custom',
	'settings'    => 'blog_post_navigation_title',
	'section'     => 'blog_post_options',
	'default'     => '<h1>' . esc_html__('Navigation', 'ozark-plugin') . '</h1><hr>'
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_post_navigation_visibility',
    'label'       => esc_html__('Navigation Visibility', 'ozark-plugin'),
    'description' => __('Show or hide the navigation on blog post.', 'ozark-plugin'),
	'section'     => 'blog_post_options',
	'default'     => '1',
    'choices'     => array(
        '1' => esc_attr__('Show', 'ozark-plugin'),
        '2' => esc_attr__('Hide', 'ozark-plugin')
    ),
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_post_navigation_category',
    'label'       => esc_html__('Navigation Category', 'ozark-plugin'),
    'description' => __('Enable if you want the posts to be navigated only in the same category.', 'ozark-plugin'),
	'section'     => 'blog_post_options',
	'default'     => '2',
    'choices'     => array(
        '1' => esc_attr__('Enable', 'ozark-plugin'),
        '2' => esc_attr__('Disable', 'ozark-plugin')
    ),
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_post_navigation_category',
    'label'       => esc_html__('Category', 'ozark-plugin'),
    'description' => __('Enable if you want the posts to be navigated only in the same category.', 'ozark-plugin'),
	'section'     => 'blog_post_options',
	'default'     => '2',
    'choices'     => array(
        '1' => esc_attr__('Enable', 'ozark-plugin'),
        '2' => esc_attr__('Disable', 'ozark-plugin')
    ),
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_post_navigation_back_url',
    'label'       => esc_html__('Back URL', 'ozark-plugin'),
    'description' => __('Add an url which will be displayed on the center and will send you to blog.', 'ozark-plugin'),
	'section'     => 'blog_post_options',
	'default'     => '1',
    'choices'     => array(
        '1' => esc_attr__('Show', 'ozark-plugin'),
        '2' => esc_attr__('Hide', 'ozark-plugin')
    ),
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'text',
	'settings'    => 'blog_post_navigation_back_url_link',
    'label'       => esc_html__('Link', 'ozark-plugin'),
    'description' => __('Change the link of the text, by default it will send you to the blog page.', 'ozark-plugin'),
    'section'     => 'blog_post_options',
    'active_callback' => array(
        array(
            'setting'  => 'blog_post_navigation_back_url',
            'operator' => '==',
            'value'    => '1'
        ),
    )
));

// Author
Kirki::add_field('grada_kirki', array(
	'type'        => 'custom',
	'settings'    => 'blog_post_author_title',
	'section'     => 'blog_post_options',
	'default'     => '<h1>' . esc_html__('Author', 'ozark-plugin') . '</h1><hr>'
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_post_author',
    'label'       => esc_html__('Visibility', 'ozark-plugin'),
    'description' => __('Show or hide the author in post single.', 'ozark-plugin'),
	'section'     => 'blog_post_options',
	'default'     => '2',
    'choices'     => array(
        '1' => esc_attr__('Show', 'ozark-plugin'),
        '2' => esc_attr__('Hide', 'ozark-plugin')
    ),
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_post_author_avatar',
    'label'       => esc_html__('Avatar', 'ozark-plugin'),
    'description' => __('Show or hide the author avatar.', 'ozark-plugin'),
	'section'     => 'blog_post_options',
	'default'     => '1',
    'choices'     => array(
        '1' => esc_attr__('Show', 'ozark-plugin'),
        '2' => esc_attr__('Hide', 'ozark-plugin')
    ),
    'active_callback' => array(
        array(
            'setting'  => 'blog_post_author',
            'operator' => '==',
            'value'    => '1'
        ),
    )
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_post_author_name',
    'label'       => esc_html__('Name', 'ozark-plugin'),
    'description' => __('Show or hide the author name.', 'ozark-plugin'),
	'section'     => 'blog_post_options',
	'default'     => '1',
    'choices'     => array(
        '1' => esc_attr__('Show', 'ozark-plugin'),
        '2' => esc_attr__('Hide', 'ozark-plugin')
    ),
    'active_callback' => array(
        array(
            'setting'  => 'blog_post_author',
            'operator' => '==',
            'value'    => '1'
        ),
    )
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_post_author_description',
    'label'       => esc_html__('Description', 'ozark-plugin'),
    'description' => __('Show or hide the author description.', 'ozark-plugin'),
	'section'     => 'blog_post_options',
	'default'     => '1',
    'choices'     => array(
        '1' => esc_attr__('Show', 'ozark-plugin'),
        '2' => esc_attr__('Hide', 'ozark-plugin')
    ),
    'active_callback' => array(
        array(
            'setting'  => 'blog_post_author',
            'operator' => '==',
            'value'    => '1'
        ),
    )
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_post_author_archive_button',
    'label'       => esc_html__('Archive Button', 'ozark-plugin'),
    'description' => __('Show or hide the author archive button.', 'ozark-plugin'),
	'section'     => 'blog_post_options',
	'default'     => '1',
    'choices'     => array(
        '1' => esc_attr__('Show', 'ozark-plugin'),
        '2' => esc_attr__('Hide', 'ozark-plugin')
    ),
    'active_callback' => array(
        array(
            'setting'  => 'blog_post_author',
            'operator' => '==',
            'value'    => '1'
        ),
    )
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'text',
	'settings'    => 'blog_post_author_archive_text',
    'label'       => esc_html__('Archive Text', 'ozark-plugin'),
    'description' => __('Show or hide the author archive button.', 'ozark-plugin'),
    'default'     => __('All Author Posts', 'ozark-plugin'),
	'section'     => 'blog_post_options',
    'active_callback' => array(
        array(
            'setting'  => 'blog_post_author',
            'operator' => '==',
            'value'    => '1'
        ),
        array(
            'setting'  => 'blog_post_author_archive_button',
            'operator' => '==',
            'value'    => '1'
        ),
    )
));

// Related
Kirki::add_field('grada_kirki', array(
	'type'        => 'custom',
	'settings'    => 'blog_post_related_title',
	'section'     => 'blog_post_options',
	'default'     => '<h1>' . esc_html__('Related', 'ozark-plugin') . '</h1><hr>'
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_post_related',
    'label'       => esc_html__('Related', 'ozark-plugin'),
    'description' => __('Show or hide related posts in single. <br /> <small>Note: Do not forget to select the template below.</small>', 'ozark-plugin'),
	'section'     => 'blog_post_options',
	'default'     => '2',
    'choices'     => array(
        '1' => esc_attr__('Show', 'ozark-plugin'),
        '2' => esc_attr__('Hide', 'ozark-plugin')
    ),
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'select',
	'settings'    => 'blog_post_related_template',
    'label'       => esc_html__('Template', 'ozark-plugin'),
    'description' => __('Make sure to create the template with posts element onto it.', 'ozark-plugin'),
	'section'     => 'blog_post_options',
	'default'     => '1',
    'choices'     => grada_get_elementor_template('section'),
    'active_callback' => array(
        array(
            'setting'  => 'blog_post_related',
            'operator' => '==',
            'value'    => '1'
        ),
    )
));

/**
 * Static Blog Page
 */
Kirki::add_field('grada_kirki', array(
	'type'        => 'text',
	'settings'    => 'blog_title',
    'label'       => esc_html__('Title', 'ozark-plugin'),
    'description' => __('Enter the text that will appear as blog title.', 'ozark-plugin'),
    'section'     => 'blog_static_options'
));
Kirki::add_field('grada_kirki', array(
	'type'        => 'textarea',
	'settings'    => 'blog_content',
    'label'       => esc_html__('Content', 'ozark-plugin'),
    'description' => __('Enter the text that will appear as blog content.', 'ozark-plugin'),
    'section'     => 'blog_static_options'
));
