<?php
/**
 * Customizer: swap the stand-in material plates and the comparison slider for real photos.
 * Appearance > Customize > MM photos.
 */
defined('ABSPATH') || exit;

add_action('customize_register', function (WP_Customize_Manager $wp) {
    $wp->add_section('mm_photos', ['title' => 'MM photos', 'priority' => 30, 'description' => 'Swap the built-in project photos for others from your media library. Use landscape photos at least 2400px wide.']);
    $slots = [
        'mm_plate_home' => 'Home page hero photo',
        'mm_plate_basketweave' => 'Default hero photo (patios, most pages)',
        'mm_plate_wall' => 'Retaining wall pages hero',
        'mm_plate_travertine' => 'Pool deck pages hero',
        'mm_plate_ashlar' => 'Driveway and guide pages hero',
        'mm_compare_before' => 'Comparison slider: 3D design render',
        'mm_compare_after' => 'Comparison slider: finished photo (same angle)',
    ];
    foreach ($slots as $key => $label) {
        $wp->add_setting($key, ['sanitize_callback' => 'absint']);
        $wp->add_control(new WP_Customize_Media_Control($wp, $key, ['label' => $label, 'section' => 'mm_photos', 'mime_type' => 'image']));
    }
});
