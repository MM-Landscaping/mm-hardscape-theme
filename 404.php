<?php
defined('ABSPATH') || exit;
get_header(); ?>
<section class="mm-hero mm-hero--short">
  <div class="mm-hero__media" aria-hidden="true"><img src="<?php echo esc_url(mm_plate_for('page')); ?>" alt="" width="2400" height="1350"></div>
  <div class="mm-wrap mm-hero__wrap"><div class="mm-hero__card">
    <h1 class="mm-hero__title">We couldn't find that page</h1>
    <p>The link may be from our old website. Here's where most people are headed:</p>
    <p class="mm-ctas"><a class="mm-btn mm-btn--primary" href="<?php echo esc_url(home_url('/free-estimate/')); ?>">Get My Free Estimate</a> <a class="mm-btn mm-btn--ghost" href="<?php echo esc_url(home_url('/services/')); ?>">See our services</a></p>
  </div></div>
</section>
<div class="mm-sections"><section class="mm-sec"><h2>Popular pages</h2><ul>
  <li><a href="<?php echo esc_url(home_url('/hardscaping/paver-patios-walkways/')); ?>">Paver patios and walkways</a></li>
  <li><a href="<?php echo esc_url(home_url('/hardscaping/retaining-walls/')); ?>">Retaining walls</a></li>
  <li><a href="<?php echo esc_url(home_url('/service-areas/')); ?>">Towns we serve</a></li>
  <li><a href="<?php echo esc_url(home_url('/guides/paver-patio-cost-south-jersey/')); ?>">What a paver patio costs</a></li>
</ul></section></div>
<?php get_footer();
