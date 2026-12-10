<?php
/**
 * Every imported page uses this template. The hero (glass card over a project photo)
 * and the sections come from the imported content; the page type sets the hero's scale.
 */
defined('ABSPATH') || exit;
get_header();
while (have_posts()): the_post();
    $tpl = mm_tpl();
    [$hero, $sections] = mm_split_content(get_post_field('post_content', get_the_ID()));
    $img = has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'mm-hero') : mm_plate_for($tpl, get_the_title());
    $is_home = is_front_page();
    $hero_class = $is_home ? 'mm-hero mm-hero--home' : ($tpl === 'guide' || in_array($tpl, ['faq', 'thank-you', 'contact'], true) ? 'mm-hero mm-hero--short' : 'mm-hero');
?>
<section class="<?php echo esc_attr($hero_class); ?>" data-enter>
  <div class="mm-hero__media" aria-hidden="true"><img src="<?php echo esc_url($img); ?>" alt="" width="2400" height="1350" fetchpriority="high" decoding="async"></div>
  <div class="mm-wrap mm-hero__wrap">
    <?php echo function_exists('mm_breadcrumbs_html') ? mm_breadcrumbs_html() : ''; ?>
    <div class="mm-hero__card">
      <h1 class="mm-hero__title"><?php the_title(); ?></h1>
      <?php echo mm_render($hero); ?>
    </div>
    <?php if ($tpl !== 'thank-you' && $tpl !== 'faq' && $tpl !== 'contact') echo mm_hero_specs_html($tpl, get_the_title()); ?>
  </div>
</section>
<?php if ($is_home) echo mmt_work_band_html(); ?>
<div class="mm-sections">
  <?php echo mm_render($sections); ?>
</div>
<?php endwhile;
get_footer();
