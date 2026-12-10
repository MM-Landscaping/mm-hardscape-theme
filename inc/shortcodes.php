<?php
/**
 * [mm_compare]: the 3D design next to the finished job (the site's one authored interaction).
 * Uses Customizer images when set; until then, a linework drawing and a finished MM patio stand in.
 * Keyboard and screen-reader accessible: a real range input drives the clip-path.
 */
defined('ABSPATH') || exit;

add_shortcode('mm_compare', function () {
    $before = get_theme_mod('mm_compare_before') ? wp_get_attachment_image_url((int) get_theme_mod('mm_compare_before'), 'mm-hero') : get_template_directory_uri() . '/assets/img/plate-blueprint.svg';
    $after = get_theme_mod('mm_compare_after') ? wp_get_attachment_image_url((int) get_theme_mod('mm_compare_after'), 'mm-hero') : get_template_directory_uri() . '/assets/img/photos/hero-patio.webp';
    $id = wp_unique_id('mmc');
    return sprintf(
        '<div class="mm-compare" data-mm-compare style="--pos:50%%">
  <img class="mm-compare__img mm-compare__img--after" src="%2$s" alt="Finished paver patio" width="1600" height="1000" loading="lazy" decoding="async">
  <div class="mm-compare__before"><img class="mm-compare__img" src="%1$s" alt="3D design of the same patio" width="1600" height="1000" loading="lazy" decoding="async"></div>
  <span class="mm-compare__tag mm-compare__tag--before" aria-hidden="true">3D design</span>
  <span class="mm-compare__tag mm-compare__tag--after" aria-hidden="true">Finished</span>
  <span class="mm-compare__handle" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 20 20"><path d="M7 5 2 10l5 5M13 5l5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
  <label class="mm-sr" for="%3$s">Compare the 3D design with the finished patio</label>
  <input class="mm-compare__range" id="%3$s" type="range" min="0" max="100" value="50" step="1">
</div>',
        esc_url($before), esc_url($after), esc_attr($id)
    );
});
