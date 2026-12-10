<?php
/**
 * MM Hardscape theme setup.
 * Design system: photographs lead (SVG material plates stand in until owner photos arrive),
 * frosted glass only where it sits over imagery (header on scroll, hero card, mobile bar, closing form),
 * one brand gradient, self-hosted variable fonts, Emil Kowalski motion rules.
 */
defined('ABSPATH') || exit;

define('MM_THEME_VERSION', '1.0.1');

require_once get_template_directory() . '/inc/nav.php';
require_once get_template_directory() . '/inc/shortcodes.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/updates.php';

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', ['height' => 64, 'width' => 240, 'flex-width' => true, 'flex-height' => true]);
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets']);
    register_nav_menus(['primary' => 'Primary', 'footer' => 'Footer']);
    add_image_size('mm-hero', 2400, 1350, true);
    add_image_size('mm-card', 900, 675, true);
});

add_action('wp_enqueue_scripts', function () {
    $uri = get_template_directory_uri();
    wp_enqueue_style('mm-main', "$uri/assets/css/main.css", [], MM_THEME_VERSION);
    wp_enqueue_script('mm-main', "$uri/assets/js/main.js", [], MM_THEME_VERSION, ['in_footer' => true, 'strategy' => 'defer']);
    // Content is plain HTML, not blocks: skip block library and global styles.
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');
    wp_dequeue_style('global-styles');
    wp_dequeue_style('classic-theme-styles');
}, 20);

add_action('wp_head', function () {
    $f = get_template_directory_uri() . '/assets/fonts/';
    printf('<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url($f . 'playfair-display-latin-wght-normal.woff2'));
    printf('<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url($f . 'instrument-sans-latin-wght-normal.woff2'));
    echo '<meta name="theme-color" content="#0b130e">' . "\n";
    if (!has_site_icon()) {
        $i = get_template_directory_uri() . '/assets/img/';
        printf('<link rel="icon" href="%s" sizes="32x32">' . "\n" . '<link rel="icon" href="%s" sizes="192x192">' . "\n" . '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url($i . 'icon-32.png'), esc_url($i . 'icon-192.png'), esc_url($i . 'icon-180.png'));
    }
}, 1);

/** Logo for schema and social when no custom logo is set. */
add_filter('mm_logo_url', fn($url) => $url ?: get_template_directory_uri() . '/assets/img/logo-full.png');
add_filter('mm_default_share_image', fn($url) => $url ?: get_template_directory_uri() . '/assets/img/logo-full.png');

/** Page context used by templates and body classes. */
function mm_tpl(): string {
    return is_singular('page') && function_exists('mm_page_meta') ? mm_page_meta(get_queried_object_id(), '_mm_template', 'page') : 'page';
}

add_filter('body_class', function ($c) {
    $c[] = 'mm-t-' . sanitize_html_class(mm_tpl());
    return $c;
});

/** The hero plate (material image) per page type. Owner photos replace these via featured image. */
function mm_plate_for(string $tpl, string $title = ''): string {
    $t = strtolower($title);
    $plate = match (true) {
        str_contains($t, 'pool') => 'travertine',
        str_contains($t, 'wall') => 'wall',
        str_contains($t, 'driveway') || $tpl === 'guide' => 'ashlar',
        default => 'basketweave',
    };
    $custom = get_theme_mod("mm_plate_$plate");
    if ($custom) return wp_get_attachment_image_url((int) $custom, 'mm-hero') ?: '';
    return get_template_directory_uri() . "/assets/img/plate-$plate.svg";
}

/** Hero specs card: location + materials (+ a proof line), honest and non-fabricated. */
function mm_hero_specs(string $tpl, string $title = ''): array {
    $biz = function_exists('mm_business') ? mm_business() : [];
    $id = get_queried_object_id();
    $area = function_exists('mm_page_meta') ? mm_page_meta($id, '_mm_area', '') : '';
    $location = $area ? $area . ', NJ' : 'Gloucester & Camden County, NJ';
    $t = strtolower($title);
    $home = in_array($tpl, ['home', 'guides-hub'], true);
    $materials = match (true) {
        $home => 'Pavers & natural stone',
        str_contains($t, 'pool') => 'Travertine & paver',
        str_contains($t, 'wall') => 'Segmental block & stone',
        str_contains($t, 'driveway') => 'Interlocking pavers',
        str_contains($t, 'custom deck') || ($tpl === 'page' && str_contains($t, 'deck') && !str_contains($t, 'pool')) => 'Composite & pressure-treated',
        default => 'Pavers & natural stone',
    };
    $specs = [
        ['Service area', $location],
        ['Materials', $materials],
    ];
    $rating = $biz['google']['rating'] ?? '';
    $count = $biz['google']['reviewCount'] ?? '';
    if ($rating && $count) $specs[] = ['Reviews', $rating . ' stars from ' . $count . ' on Google'];
    return $specs;
}

/** Render the floating glass specs card. */
function mm_hero_specs_html(string $tpl, string $title = ''): string {
    $specs = mm_hero_specs($tpl, $title);
    if (!$specs) return '';
    $rows = '';
    foreach ($specs as [$label, $value]) {
        $rows .= sprintf('<div class="mm-hero__spec"><dt>%s</dt><dd>%s</dd></div>', esc_html($label), esc_html($value));
    }
    return '<dl class="mm-hero__specs" aria-label="Project details">' . $rows . '</dl>';
}

/** Split imported content into hero body and sections (see mm-core build). */
function mm_split_content(string $content): array {
    if (!str_contains($content, '<!-- /mm:hero -->')) return ['', $content];
    [$hero, $rest] = explode('<!-- /mm:hero -->', $content, 2);
    return [trim(str_replace('<!-- mm:hero -->', '', $hero)), trim($rest)];
}

/** Content is reviewed HTML from the build: render shortcodes without wpautop rewriting it. */
function mm_render(string $html): string {
    return do_shortcode(shortcode_unautop($html));
}

/** Clean up the front end. */
add_filter('show_admin_bar', fn($show) => $show && !isset($_GET['mm_preview']));
remove_action('wp_head', 'wp_oembed_add_discovery_links');
remove_action('wp_head', 'rest_output_link_wp_head');
