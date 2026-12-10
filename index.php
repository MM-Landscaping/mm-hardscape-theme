<?php
defined('ABSPATH') || exit;
get_header(); ?>
<section class="mm-hero mm-hero--short">
  <div class="mm-hero__media" aria-hidden="true"><img src="<?php echo esc_url(mm_plate_for('page')); ?>" alt="" width="2400" height="1350"></div>
  <div class="mm-wrap mm-hero__wrap"><div class="mm-hero__card"><h1 class="mm-hero__title"><?php echo esc_html(is_search() ? 'Search results' : get_the_archive_title()); ?></h1></div></div>
</section>
<div class="mm-sections"><section class="mm-sec">
<?php if (have_posts()): echo '<ul>'; while (have_posts()): the_post(); ?>
  <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
<?php endwhile; echo '</ul>'; else: ?><p>Nothing here yet.</p><?php endif; ?>
</section></div>
<?php get_footer();
