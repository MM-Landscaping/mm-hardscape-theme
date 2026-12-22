<?php
/**
 * A single blog post. Without this file WordPress falls back to index.php, which lists titles only,
 * so the article text never appears.
 */
defined('ABSPATH') || exit;
get_header();
while (have_posts()): the_post();
    $img = has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'mm-hero') : mm_plate_for('page', get_the_title());
?>
<section class="mm-hero mm-hero--short" data-enter>
  <div class="mm-hero__media" aria-hidden="true"><img src="<?php echo esc_url($img); ?>" alt="" width="2400" height="1350" fetchpriority="high" decoding="async"></div>
  <div class="mm-wrap mm-hero__wrap">
    <div class="mm-hero__card">
      <h1 class="mm-hero__title mm-hero__title--post"><?php the_title(); ?></h1>
      <p><time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time></p>
    </div>
  </div>
</section>
<div class="mm-sections">
  <article class="mm-article">
    <?php the_content(); ?>
    <?php wp_link_pages(); ?>
    <p class="mm-article__cta">
      <a class="mm-btn mm-btn--primary" href="<?php echo esc_url(home_url('/free-estimate/')); ?>">Get My Free Estimate</a>
      <span>or call <?php echo mmt_phone_html(); ?></span>
    </p>
    <p><a href="<?php echo esc_url(home_url('/blog/')); ?>">All articles</a></p>
  </article>
</div>
<?php endwhile;
get_footer();
