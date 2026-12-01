<?php
// Exit if accessed directly.
defined('ABSPATH') || exit;

require_once CB_THEME_DIR . '/inc/cb-utility.php';
require_once CB_THEME_DIR . '/inc/cb-blocks.php';
require_once CB_THEME_DIR . '/inc/cb-events.php';
require_once CB_THEME_DIR . '/inc/cb-webinars.php';

// Remove unwanted SVG filter injection WP
remove_action('wp_enqueue_scripts', 'wp_enqueue_global_styles');
remove_action('wp_body_open', 'wp_global_styles_render_svg_filters');


// Remove comment-reply.min.js from footer
function remove_comment_reply_header_hook()
{
    wp_deregister_script('comment-reply');
}
add_action('init', 'remove_comment_reply_header_hook');

add_action('admin_menu', 'remove_comments_menu');
function remove_comments_menu()
{
    remove_menu_page('edit-comments.php');
}

add_filter('theme_page_templates', 'child_theme_remove_page_template');
function child_theme_remove_page_template($page_templates)
{
    // unset($page_templates['page-templates/blank.php'],$page_templates['page-templates/empty.php'], $page_templates['page-templates/fullwidthpage.php'], $page_templates['page-templates/left-sidebarpage.php'], $page_templates['page-templates/right-sidebarpage.php'], $page_templates['page-templates/both-sidebarspage.php']);
    unset($page_templates['page-templates/blank.php'], $page_templates['page-templates/empty.php'], $page_templates['page-templates/left-sidebarpage.php'], $page_templates['page-templates/right-sidebarpage.php'], $page_templates['page-templates/both-sidebarspage.php']);
    return $page_templates;
}
add_action('after_setup_theme', 'remove_understrap_post_formats', 11);
function remove_understrap_post_formats()
{
    remove_theme_support('post-formats', array('aside', 'image', 'video', 'quote', 'link'));
}

if (function_exists('acf_add_options_page')) {
    acf_add_options_page(
        array(
            'page_title'     => 'Site-Wide Settings',
            'menu_title'    => 'Site-Wide Settings',
            'menu_slug'     => 'theme-general-settings',
            'capability'    => 'edit_posts',
        )
    );
}

function widgets_init()
{

    register_nav_menus(array(
        'footer_solutions' => __('Footer Solutions', 'cb-okalone2025'),
        'footer_partners' => __('Footer Partners', 'cb-okalone2025'),
        'footer_about' => __('Footer About', 'cb-okalone2025'),
        'footer_resources' => __('Footer Resources', 'cb-okalone2025'),
    ));

    unregister_sidebar('hero');
    unregister_sidebar('herocanvas');
    unregister_sidebar('statichero');
    unregister_sidebar('left-sidebar');
    unregister_sidebar('right-sidebar');
    unregister_sidebar('footerfull');
    unregister_nav_menu('primary');

    add_theme_support('disable-custom-colors');
    add_theme_support(
        'editor-color-palette',
        array(
            array(
                'name'  => 'Dark',
                'slug'  => 'dark',
                'color' => '#333333',
            ),
            array(
                'name'  => 'Light',
                'slug'  => 'light',
                'color' => '#f9f9f9',
            ),
            array(
                'name'  => 'White',
                'slug'  => 'white',
                'color' => '#ffffff',
            ),
            array(
                'name'  => 'Blue 100',
                'slug'  => 'blue-100',
                'color' => '#d0f1fb',
            ),
            array(
                'name'  => 'Blue 400',
                'slug'  => 'blue-400',
                'color' => '#48c8f0',
            ),
        )
    );
}
add_action('widgets_init', 'widgets_init', 11);


remove_action('wp_enqueue_scripts', 'wp_enqueue_global_styles');
remove_action('wp_body_open', 'wp_global_styles_render_svg_filters');

//Custom Dashboard Widget
add_action('wp_dashboard_setup', 'register_cb_dashboard_widget');
function register_cb_dashboard_widget()
{
    wp_add_dashboard_widget(
        'cb_dashboard_widget',
        'Chillibyte',
        'cb_dashboard_widget_display'
    );
}

function cb_dashboard_widget_display()
{
?>
    <div style="display: flex; align-items: center; justify-content: space-around;">
        <img style="width: 50%;"
            src="<?= get_stylesheet_directory_uri() . '/img/cb-full.jpg'; ?>">
        <a class="button button-primary" target="_blank" rel="noopener nofollow noreferrer"
            href="mailto:hello@www.chillibyte.co.uk/">Contact</a>
    </div>
    <div>
        <p><strong>Thanks for choosing Chillibyte!</strong></p>
        <hr>
        <p>Got a problem with your site, or want to make some changes & need us to take a look for you?</p>
        <p>Use the link above to get in touch and we'll get back to you ASAP.</p>
    </div>
<?php
}


// add_filter('wpseo_breadcrumb_links', function( $links ) {
//     global $post;
//     if ( is_singular( 'post' ) ) {
//         $t = get_the_category($post->ID);
//         $breadcrumb[] = array(
//             'url' => '/guides/',
//             'text' => 'Guides',
//         );

//         array_splice( $links, 1, -2, $breadcrumb );
//     }
//     return $links;
// }
// );

// remove discussion metabox
// function cc_gutenberg_register_files()
// {
//     // script file
//     wp_register_script(
//         'cc-block-script',
//         get_stylesheet_directory_uri() . '/js/block-script.js', // adjust the path to the JS file
//         array('wp-blocks', 'wp-edit-post')
//     );
//     // register block editor script
//     register_block_type('cc/ma-block-files', array(
//         'editor_script' => 'cc-block-script'
//     ));
// }
// add_action('init', 'cc_gutenberg_register_files');

function understrap_all_excerpts_get_more_link($post_excerpt)
{
    if (is_admin() || ! get_the_ID()) {
        return $post_excerpt;
    }
    return $post_excerpt;
}

//* Remove Yoast SEO breadcrumbs from Revelanssi's search results
add_filter('the_content', 'wpdocs_remove_shortcode_from_index');
function wpdocs_remove_shortcode_from_index($content)
{
    if (is_search()) {
        $content = strip_shortcodes($content);
    }
    return $content;
}

// GF really is pants.
/**
 * Change submit from input to button
 *
 * Do not use example provided by Gravity Forms as it strips out the button attributes including onClick
 */
function wd_gf_update_submit_button($button_input, $form)
{
    // Classes to apply so GF submit buttons match the site button style.
    $button_classes = 'button button-yellow mb-2';

    // Legacy: older Gravity Forms output an <input> submit. Convert it to a
    // <button>, preserving its attributes (id, onclick, etc.) but dropping the
    // value attribute since the label now lives inside the element.
    if (preg_match("/<input([^\/>]*)(\s\/)*>/", $button_input, $button_match)) {
        $button_atts  = str_replace("value='" . $form['button']['text'] . "' ", "", $button_match[1]);
        $button_input = '<button ' . $button_atts . '>' . esc_html($form['button']['text']) . '</button>';
    }

    // Force our class list onto the button (replace GF's default classes).
    if (preg_match('/<button[^>]*\sclass=([\'"]).*?\1/', $button_input)) {
        $button_input = preg_replace(
            '/(<button[^>]*\sclass=)([\'"]).*?\2/',
            '$1"' . $button_classes . '"',
            $button_input,
            1
        );
    } else {
        $button_input = preg_replace('/<button/', '<button class="' . $button_classes . '"', $button_input, 1);
    }

    // Wrap the label in a <span> (matching the site button markup) unless it
    // already contains one.
    $button_input = preg_replace_callback(
        '/(<button[^>]*>)(.*?)(<\/button>)/s',
        static function ($m) {
            $inner = trim($m[2]);
            if (stripos($inner, '<span') === false && '' !== $inner) {
                $inner = '<span>' . $inner . '</span>';
            }
            return $m[1] . $inner . $m[3];
        },
        $button_input,
        1
    );

    return $button_input;
}
add_filter('gform_submit_button', 'wd_gf_update_submit_button', 10, 2);


function cb_theme_enqueue()
{
    $the_theme = wp_get_theme();
    // wp_enqueue_style('lightbox-stylesheet', get_stylesheet_directory_uri() . '/css/lightbox.min.css', array(), $the_theme->get('Version'));
    // wp_enqueue_script('lightbox-scripts', get_stylesheet_directory_uri() . '/js/lightbox-plus-jquery.min.js', array(), $the_theme->get('Version'), true);
    // wp_enqueue_script('lightbox-scripts', get_stylesheet_directory_uri() . '/js/lightbox.min.js', array(), $the_theme->get('Version'), true);
    // Vendor libraries are self-hosted (not loaded from unpkg / code.jquery.com); see
    // cb_usercentrics_allow_theme_scripts() for why the Usercentrics autoblocker must skip them.
    $vendor_uri = get_stylesheet_directory_uri();
    wp_enqueue_style('aos-style', $vendor_uri . '/css/vendor/aos.min.css', array(), '2.3.1');
    wp_enqueue_script('aos', $vendor_uri . '/js/vendor/aos.min.js', array(), '2.3.1', true);
    wp_enqueue_style('swiper-style', $vendor_uri . '/css/vendor/swiper-bundle.min.css', array(), '14.2.0');
    wp_enqueue_script('swiper', $vendor_uri . '/js/vendor/swiper-bundle.min.js', array(), '14.2.0', true);
    wp_deregister_script('jquery');
    wp_enqueue_script('jquery', $vendor_uri . '/js/vendor/jquery-3.6.3.min.js', array(), '3.6.3', true);
    // wp_enqueue_script('parallax', get_stylesheet_directory_uri() . '/js/parallax.min.js', array('jquery'), null, true);

}
add_action('wp_enqueue_scripts', 'cb_theme_enqueue');

/**
 * Tell the Usercentrics autoblocker to leave the theme's own scripts alone.
 *
 * The autoblocker matches scripts by tag id / src / hash against its last site scan, and a scan
 * from when these loaded via unpkg still maps the "aos-js" / "swiper-js" ids to the "unpkg"
 * service, so they get blocked (type="text/plain") until consent and the page never animates.
 * data-uc-allowed="true" is Usercentrics' documented opt-out for a resource.
 */
function cb_usercentrics_allow_theme_scripts($tag, $handle)
{
    $first_party = array('aos', 'swiper', 'jquery', 'child-understrap-scripts', 'cb-embed-resize');
    if (in_array($handle, $first_party, true) && strpos($tag, 'data-uc-allowed') === false) {
        $tag = str_replace('<script ', '<script data-uc-allowed="true" ', $tag);
    }
    return $tag;
}
add_filter('script_loader_tag', 'cb_usercentrics_allow_theme_scripts', 10, 2);

/**
 * Switch off scroll animations on thank-you pages (any page with "thank" in its slug).
 *
 * NitroPack delays the theme's scripts until the visitor's first interaction, and the AOS stylesheet
 * keeps every [data-aos] element at opacity 0 until AOS.init() has run. A thank-you page is one short
 * block that is animated in full, so it stayed blank until the cursor moved. Removing the data-aos
 * attributes server-side makes the content plain markup that shows straight away.
 *
 * @param string $block_content Rendered block HTML.
 * @return string
 */
function cb_disable_aos_on_thank_you_pages($block_content)
{
    if (is_admin() || !is_page() || !is_string($block_content) || strpos($block_content, 'data-aos') === false) {
        return $block_content;
    }

    $slug = (string) get_post_field('post_name', get_queried_object_id());
    if (stripos($slug, 'thank') === false) {
        return $block_content;
    }

    $stripped = preg_replace('/\sdata-aos(?:-[a-z-]+)?=("[^"]*"|\'[^\']*\')/i', '', $block_content);

    return $stripped ?? $block_content;
}
add_filter('render_block', 'cb_disable_aos_on_thank_you_pages');

/**
 * Whether the current page should show the logo-only header (no navigation).
 *
 * Set per page with the "Hide navigation" switch in the Page Options box (ACF field
 * hide_navigation, acf-json/group_cb_page_options.json). Used for ad landing pages, where the
 * client wants visitors kept on the page. header.php reads this to leave out the menu, the
 * dropdowns, Login / Get a quote and the mobile burger; the footer is not affected.
 *
 * @return bool
 */
function cb_hide_navigation()
{
    if (!is_page() || !function_exists('get_field')) {
        return false;
    }

    return (bool) get_field('hide_navigation', get_queried_object_id());
}

/**
 * Add a body class on pages with the navigation hidden, as a hook for any page-level styling.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function cb_hide_navigation_body_class($classes)
{
    if (cb_hide_navigation()) {
        $classes[] = 'nav-hidden';
    }

    return $classes;
}
add_filter('body_class', 'cb_hide_navigation_body_class');

// stupid blog layout
function modify_blog_posts_per_page($query) {
    if ($query->is_main_query() && $query->is_home() && !is_admin()) {
        if (!$query->is_paged()) {
            $query->set('posts_per_page', 10); // First page shows 10 posts
        } else {
            $query->set('posts_per_page', 9); // Other pages show 9 posts
        }
    }
}
add_action('pre_get_posts', 'modify_blog_posts_per_page');

function add_class_to_first_paragraph($content) {
    // Use regex to find the first <p> tag and add a class
    $content = preg_replace('/<p([^>]*)>/', '<p class="first-paragraph"$1>', $content, 1);
    return $content;
}

// function add_custom_menu_item($items, $args)
// {
//     if ($args->theme_location == 'primary_nav') {
//         $new_item = '<li class="menu-item menu-item-type-post_tyep menu-item-object-page nav-item"><a href="' . esc_url(home_url('/search/')) . '" class="nav-link" title="Search"><span class="icon-search"></span></a></li>';
//         $items .= $new_item;
//     }

//     return $items;
// }
// add_filter('wp_nav_menu_items', 'add_custom_menu_item', 10, 2);


// function add_article_type_filter_to_admin() {
//     global $typenow;

//     // Only add for the 'post' post type
//     if ($typenow !== 'post') {
//         return;
//     }

//     $taxonomy = 'article-type'; // Change to your actual taxonomy slug
//     $taxonomy_obj = get_taxonomy($taxonomy);
//     $taxonomy_label = $taxonomy_obj->label;

//     $selected = isset($_GET[$taxonomy]) ? $_GET[$taxonomy] : '';
//     $terms = get_terms(array('taxonomy' => $taxonomy, 'hide_empty' => false));

//     if (!empty($terms)) {
//         echo "<select name='$taxonomy' id='$taxonomy' class='postform'>";
//         echo "<option value=''>" . sprintf(__('Show All %s'), $taxonomy_label) . "</option>";

//         foreach ($terms as $term) {
//             printf(
//                 '<option value="%s" %s>%s</option>',
//                 esc_attr($term->slug),
//                 selected($selected, $term->slug, false),
//                 esc_html($term->name)
//             );
//         }

//         echo "</select>";
//     }
// }
// add_action('restrict_manage_posts', 'add_article_type_filter_to_admin');

// function filter_posts_by_article_type($query) {
//     global $pagenow;

//     if ($pagenow !== 'edit.php' || !isset($_GET['article-type']) || empty($_GET['article-type'])) {
//         return;
//     }

//     $query->set('tax_query', array(
//         array(
//             'taxonomy' => 'article-type',
//             'field'    => 'slug',
//             'terms'    => $_GET['article-type']
//         )
//     ));
// }
// add_action('pre_get_posts', 'filter_posts_by_article_type');

function hide_yoast_filters_css() {
    $screen = get_current_screen();
    if ($screen->id === 'edit-post') {
        echo '<style>
            select[name="seo_filter"], select[name="readability_filter"] {
                display: none !important;
            }
        </style>';
    }
}
add_action('admin_head', 'hide_yoast_filters_css');


add_action('pre_get_posts', function($query) {
	if (is_admin() && $query->is_main_query() && $query->get('post_type') === 'post') {
		$query->set('orderby', 'date');
		$query->set('order', 'DESC');
	}
});
