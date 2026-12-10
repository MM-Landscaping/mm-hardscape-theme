<?php
/**
 * MM Hardscape theme setup.
 * Design system v4 "estate green": logo greens own the brand surfaces, ivory stone carries the reading;
 * real project photographs; frosted glass on the header, hero card and phone bar; glass headline lettering;
 * liquid-morph main buttons; scroll reveals. Self-hosted fonts (Marcellus, Hanken Grotesk). Emil Kowalski motion rules.
 */
defined('ABSPATH') || exit;

define( 'MM_THEME_VERSION', '1.2.1' );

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
    printf('<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url($f . 'marcellus-latin-400-normal.woff2'));
    printf('<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url($f . 'hanken-grotesk-latin-wght-normal.woff2'));
    echo '<meta name="theme-color" content="#f5f3ec">' . "\n";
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

/** The hero photo per page type: real MM jobs. The Customizer (MM photos) or a featured image overrides them. */
function mm_plate_for(string $tpl, string $title = ''): string {
    $t = strtolower($title);
    $plate = match (true) {
        $tpl === 'home' || is_front_page() => 'home',
        str_contains($t, 'pool') => 'travertine',
        str_contains($t, 'wall') => 'wall',
        str_contains($t, 'driveway') || $tpl === 'guide' => 'ashlar',
        default => 'basketweave',
    };
    $custom = get_theme_mod("mm_plate_$plate");
    if ($custom && ($url = wp_get_attachment_image_url((int) $custom, 'mm-hero'))) return $url;
    $file = ['home' => 'hero-home', 'travertine' => 'hero-pool', 'wall' => 'hero-wall', 'ashlar' => 'hero-terrace', 'basketweave' => 'hero-patio'][$plate];
    return get_template_directory_uri() . "/assets/img/photos/$file.webp";
}

/** Recent-work band under the home hero: four real jobs, no captions. */
function mmt_work_band_html(): string {
    $u = get_template_directory_uri() . '/assets/img/photos/';
    $items = [
        ['card-patio', 'Raised paver patio with a stone sitting-wall edge'],
        ['card-walkway', 'Curved paver walkway with a soldier-course border'],
        ['card-steps', 'Stone steps and large-format paver landing'],
        ['card-terrace', 'Large-format paver terrace with channel drain'],
    ];
    $li = '';
    foreach ($items as [$f, $alt]) {
        $li .= sprintf('<li><img src="%s" alt="%s" width="720" height="960" loading="lazy" decoding="async"></li>', esc_url($u . $f . '.webp'), esc_attr($alt));
    }
    return '<section class="mm-work" aria-label="Recent projects"><div class="mm-wrap"><ul class="mm-work__grid">' . $li . '</ul></div></section>';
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

/**
 * Render imported content. Pages edited in the WordPress editor lose their <p> tags, which leaves
 * bare text and links as separate grid rows. wpautop puts the paragraphs back; forms, scripts and
 * other structured blocks are set aside first so their markup is never rewrapped.
 */
function mm_render(string $html): string {
    $keep = [];
    $html = preg_replace_callback('#<(form|script|style|svg|template|dl)\b.*?</\1>#is', function ($m) use (&$keep) {
        $keep[] = $m[0];
        return "\n<div data-mm-keep=\"" . (count($keep) - 1) . "\"></div>\n";
    }, $html);
    $html = wpautop($html, false);
    $html = preg_replace_callback('#<div data-mm-keep="(\d+)"></div>#', fn($m) => $keep[(int) $m[1]], $html);
    $html = mmt_fix_proof_lines($html);
    // Markdown links pasted into the editor ("[Read all reviews](/reviews/)") become real links.
    $html = preg_replace('#\[([^\]\n<]{1,80})\]\(((?:/|https?://)[^)\s"<]*)\)#', '<a href="$2">$1</a>', $html);
    // Even spacing around bullet separators ("warranty •Financing").
    $html = preg_replace('/[ \t]*•[ \t]*/u', ' • ', $html);
    return do_shortcode(shortcode_unautop($html));
}

/**
 * The editor merged the proof items into one run of text ("Google reviews5-year workmanship warrantyFinancing").
 * Split them back into separate items wherever one ends and the next begins without a space.
 */
function mmt_fix_proof_lines(string $html): string {
    return preg_replace_callback('#<p class="mm-proof">([^<]+)</p>#', function ($m) {
        $parts = preg_split('/(?<=[a-z\)])(?=[0-9A-Z])|(?<=HFS)(?=NJ )|\s*[•·]\s*/u', trim($m[1]), -1, PREG_SPLIT_NO_EMPTY);
        if (count($parts) < 2) return $m[0];
        return '<p class="mm-proof">' . implode('', array_map(fn($t) => '<span>' . trim($t) . '</span>', $parts)) . '</p>';
    }, $html);
}

/** Clean up the front end. */
add_filter('show_admin_bar', fn($show) => $show && !isset($_GET['mm_preview']));
remove_action('wp_head', 'wp_oembed_add_discovery_links');
remove_action('wp_head', 'rest_output_link_wp_head');

/**
 * Business contact facts the theme controls. The old mm-core plugin and older page content still carry
 * the previous number and owner name; mmt_contact_fixes() rewrites them in every front-end page.
 */
function mmt_contact(): array {
    return [
        'phone' => '(856) 896-4191', 'phone_tel' => '+18568964191',
        'office' => '(856) 378-6759', 'office_tel' => '+18563786759',
        'owner' => 'Melicas',
    ];
}

/** Phone link with an optional label and class; replaces mm-core's mm_phone_link() in theme templates. */
function mmt_phone_html(string $label = '', string $class = '', string $which = 'phone'): string {
    $c = mmt_contact();
    $text = $label !== '' ? $label : $c[$which];
    return sprintf('<a%s href="tel:%s" data-mm-cta="call">%s</a>', $class ? ' class="' . esc_attr($class) . '"' : '', esc_attr($c[$which . '_tel']), esc_html($text));
}

function mmt_contact_fixes(string $html): string {
    $c = mmt_contact();
    $html = preg_replace('#(?:https?://)?tel[:;]\s*\+?1?[\s.\-]*\(?856\)?[\s.\-]*(?:417[\s.\-]*5339|896[\s.\-]*4191)#i', 'tel:' . $c['phone_tel'], $html);
    $html = str_replace(['+18564175339', '+1-856-417-5339', '18564175339'], [$c['phone_tel'], $c['phone_tel'], substr($c['phone_tel'], 1)], $html);
    $html = preg_replace('#(?<![\d+])\(?856\)?[\s.\-–]*417[\s.\-–]*5339#u', $c['phone'], $html);
    $html = preg_replace('#(?<![\d+])\(?856\)?[\s.\-–]*896[\s.\-–]*4191#u', $c['phone'], $html);
    return str_replace('Elimided', $c['owner'], $html);
}

add_action('template_redirect', function () {
    if (is_admin() || is_feed() || wp_doing_ajax() || (defined('REST_REQUEST') && REST_REQUEST)) return;
    ob_start('mmt_contact_fixes');
}, 0);
