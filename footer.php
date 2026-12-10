<?php defined('ABSPATH') || exit;
$biz = function_exists('mm_business') ? mm_business() : [];
$areas = function_exists('mm_service_areas') ? mm_service_areas() : [];
?>
</main>
<footer class="mm-footer">
  <div class="mm-wrap mm-footer__grid">
    <div class="mm-footer__brand">
      <a class="mm-footer__logo" href="<?php echo esc_url(home_url('/')); ?>"><?php $img = get_template_directory_uri() . '/assets/img/'; ?><picture><source srcset="<?php echo esc_url($img . 'logo-h112.webp'); ?>" type="image/webp"><img src="<?php echo esc_url($img . 'logo-h112.png'); ?>" width="294" height="112" alt="MM Landscaping &amp; Hardscaping" loading="lazy"></picture></a>
      <p><?php echo esc_html($biz['publicLocation']['display'] ?? ''); ?><br>
        <?php echo function_exists('mm_phone_link') ? mm_phone_link() : ''; ?><br>
        <?php echo esc_html($biz['hicLabel'] ?? ''); ?></p>
      <p class="mm-footer__proof"><?php echo esc_html(($biz['google']['rating'] ?? '') . ' stars from ' . ($biz['google']['reviewCount'] ?? '') . ' Google reviews'); ?><br><?php echo esc_html($biz['warranty'] ?? ''); ?></p>
      <a class="mm-btn mm-btn--primary" href="<?php echo esc_url(home_url('/free-estimate/')); ?>">Get My Free Estimate</a>
    </div>
    <nav class="mm-footer__col" aria-label="Services">
      <p class="mm-footer__h">Services</p>
      <ul>
        <?php foreach ([['Paver patios', '/hardscaping/paver-patios-walkways/'], ['Retaining walls', '/hardscaping/retaining-walls/'], ['Paver driveways', '/hardscaping/paver-driveways/'], ['Pool decks', '/pool-decks/'], ['Landscape design', '/landscape-design/'], ['Outdoor living', '/outdoor-living/'], ['Custom decks', '/custom-decks/'], ['All services', '/services/']] as [$l, $u]): ?>
          <li><a href="<?php echo esc_url(home_url($u)); ?>"><?php echo esc_html($l); ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>
    <nav class="mm-footer__col" aria-label="Towns">
      <p class="mm-footer__h">Towns</p>
      <ul class="mm-footer__towns">
        <?php foreach (['Gloucester', 'Camden'] as $c) foreach ($areas[$c] ?? [] as $t) if (!empty($t['page'])):
          $slug = ['Mantua' => 'mantua-township-nj', 'Woolwich' => 'woolwich-township-nj'][$t['name']] ?? sanitize_title($t['name']) . '-nj'; ?>
          <li><a href="<?php echo esc_url(home_url("/service-areas/$slug/")); ?>"><?php echo esc_html($t['name']); ?></a></li>
        <?php endif; ?>
      </ul>
    </nav>
    <nav class="mm-footer__col" aria-label="Company">
      <p class="mm-footer__h">Company</p>
      <ul>
        <?php foreach ([['About', '/about/'], ['Projects', '/projects/'], ['Reviews', '/reviews/'], ['3D design and process', '/3d-design-process/'], ['Financing', '/financing/'], ['FAQ', '/faq/'], ['Guides', '/guides/paver-patio-cost-south-jersey/'], ['Service areas', '/service-areas/']] as [$l, $u]): ?>
          <li><a href="<?php echo esc_url(home_url($u)); ?>"><?php echo esc_html($l); ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>
  </div>
  <div class="mm-wrap mm-footer__base">
    <p>&copy; <?php echo esc_html(date('Y') . ' ' . ($biz['legalName'] ?? '')); ?></p>
    <?php if (get_privacy_policy_url()): ?><p><a href="<?php echo esc_url(get_privacy_policy_url()); ?>">Privacy policy</a></p><?php endif; ?>
  </div>
</footer>
<div class="mm-mobilebar" data-mm-mobilebar>
  <?php echo function_exists('mm_phone_link') ? str_replace('<a ', '<a class="mm-btn mm-btn--ghost" ', mm_phone_link('Call')) : ''; ?>
  <a class="mm-btn mm-btn--primary" href="<?php echo esc_url(home_url('/free-estimate/')); ?>">Free estimate</a>
</div>
<?php wp_footer(); ?>
</body>
</html>
