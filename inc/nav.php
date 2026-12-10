<?php
/**
 * Navigation. If the owner assigns a WordPress menu to "Primary", it is used as a simple list.
 * Otherwise the built-in structure below renders, with service and area mega-panels.
 */
defined('ABSPATH') || exit;

function mm_nav_structure(): array {
    $areas = function_exists('mm_service_areas') ? mm_service_areas() : [];
    $slug = ['Mullica Hill' => 'mullica-hill-nj', 'Harrison Township' => 'harrison-township-nj', 'Mantua' => 'mantua-township-nj', 'Woolwich' => 'woolwich-township-nj', 'Swedesboro' => 'swedesboro-nj', 'Washington Township' => 'washington-township-nj', 'Logan Township' => 'logan-township-nj', 'Franklinville' => 'franklinville-nj', 'Monroeville' => 'monroeville-nj', 'Cherry Hill' => 'cherry-hill-nj', 'Haddonfield' => 'haddonfield-nj', 'Haddon Heights' => 'haddon-heights-nj', 'Voorhees' => 'voorhees-nj'];
    $areaCols = [];
    foreach (['Gloucester', 'Camden'] as $c) {
        $links = [];
        foreach ($areas[$c] ?? [] as $t) if (!empty($t['page'])) $links[] = [$t['name'] === 'Mantua' ? 'Mantua Township' : ($t['name'] === 'Woolwich' ? 'Woolwich Township' : $t['name']), "/service-areas/{$slug[$t['name']]}/"];
        $areaCols[] = ['title' => "$c County", 'url' => '/service-areas/' . strtolower($c) . '-county-nj/', 'links' => $links];
    }
    $areaCols[] = ['title' => 'More counties', 'url' => '/service-areas/', 'links' => [['Salem County', '/service-areas/salem-county-nj/'], ['Burlington County', '/service-areas/burlington-county-nj/'], ['All service areas', '/service-areas/']]];
    return [
        ['label' => 'Services', 'url' => '/services/', 'panel' => [
            ['title' => 'Hardscaping', 'url' => '/hardscaping/', 'links' => [['Paver patios and walkways', '/hardscaping/paver-patios-walkways/'], ['Retaining and sitting walls', '/hardscaping/retaining-walls/'], ['Paver driveways', '/hardscaping/paver-driveways/'], ['Pool decks', '/pool-decks/']]],
            ['title' => 'Design and outdoor living', 'url' => '/outdoor-living/', 'links' => [['Landscape design', '/landscape-design/'], ['Outdoor kitchens', '/outdoor-living/outdoor-kitchens/'], ['Fire pits', '/outdoor-living/fire-pits/'], ['Water features', '/outdoor-living/water-features/'], ['Pergolas and pavilions', '/outdoor-living/pergolas-pavilions/'], ['Custom decks', '/custom-decks/']]],
            ['title' => 'Lawn and seasonal', 'url' => '/services/', 'links' => [['Sod installation', '/sod-installation/'], ['Aeration and overseeding', '/aeration-overseeding/'], ['Sprinkler installation', '/sprinkler-installation/'], ['Snow removal', '/snow-removal/'], ['Christmas lighting', '/christmas-lighting/']]],
        ]],
        ['label' => 'Service areas', 'url' => '/service-areas/', 'panel' => $areaCols],
        ['label' => 'Projects', 'url' => '/projects/'],
        ['label' => 'Reviews', 'url' => '/reviews/'],
        ['label' => 'About', 'url' => '/about/'],
    ];
}

function mm_nav_html(string $prefix = 'd'): string {
    if (has_nav_menu('primary')) {
        return wp_nav_menu(['theme_location' => 'primary', 'container' => false, 'menu_class' => 'mm-nav__list', 'echo' => false, 'depth' => 2]);
    }
    $here = trailingslashit(wp_parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
    $out = '<ul class="mm-nav__list">';
    foreach (mm_nav_structure() as $i => $item) {
        $active = str_starts_with($here, $item['url']) ? ' aria-current="page"' : '';
        if (empty($item['panel'])) {
            $out .= sprintf('<li class="mm-nav__item"><a class="mm-nav__link" href="%s"%s>%s</a></li>', esc_url(home_url($item['url'])), $active, esc_html($item['label']));
            continue;
        }
        $pid = "mm-panel-$prefix$i";
        $out .= '<li class="mm-nav__item mm-nav__item--panel">';
        $out .= sprintf('<a class="mm-nav__link" href="%s"%s>%s</a>', esc_url(home_url($item['url'])), $active, esc_html($item['label']));
        $out .= sprintf('<button class="mm-nav__toggle" type="button" aria-expanded="false" aria-controls="%s"><span class="mm-sr">Show %s menu</span><svg aria-hidden="true" width="12" height="12" viewBox="0 0 12 12"><path d="M2.5 4.5 6 8l3.5-3.5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></button>', $pid, esc_html(strtolower($item['label'])));
        $out .= sprintf('<div class="mm-panel" id="%s"><div class="mm-panel__inner">', $pid);
        foreach ($item['panel'] as $col) {
            $out .= sprintf('<div class="mm-panel__col"><a class="mm-panel__title" href="%s">%s</a><ul>', esc_url(home_url($col['url'])), esc_html($col['title']));
            foreach ($col['links'] as [$label, $url]) $out .= sprintf('<li><a href="%s">%s</a></li>', esc_url(home_url($url)), esc_html($label));
            $out .= '</ul></div>';
        }
        $out .= '</div></div></li>';
    }
    return $out . '</ul>';
}
