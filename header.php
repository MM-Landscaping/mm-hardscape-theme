<?php defined('ABSPATH') || exit; ?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="mm-skip" href="#main">Skip to content</a>
<header class="mm-header" data-mm-header>
  <div class="mm-wrap mm-header__row">
    <a class="mm-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Home">
      <?php /* Always the full-colour MM tree: the uploaded site logo is the white version made for dark backgrounds. */ $img = get_template_directory_uri() . '/assets/img/'; ?>
        <picture><source srcset="<?php echo esc_url($img . 'logo-h112.webp'); ?>" type="image/webp"><img class="mm-brand__logo" src="<?php echo esc_url($img . 'logo-h112.png'); ?>" width="294" height="112" alt="MM Landscaping &amp; Hardscaping"></picture>
    </a>
    <nav class="mm-nav" aria-label="Main" data-mm-nav>
      <?php echo mm_nav_html(); ?>
      <div class="mm-nav__ctas">
        <?php echo function_exists('mm_phone_link') ? str_replace('<a ', '<a class="mm-btn mm-btn--ghost mm-btn--sm" ', mm_phone_link()) : ''; ?>
        <a class="mm-btn mm-btn--primary mm-btn--sm" href="<?php echo esc_url(home_url('/free-estimate/')); ?>">Free estimate</a>
      </div>
    </nav>
    <button class="mm-menubtn" type="button" aria-expanded="false" aria-controls="mm-mobile" data-mm-menubtn>
      <span class="mm-menubtn__bars" aria-hidden="true"></span><span class="mm-menubtn__label">Menu</span>
    </button>
  </div>
  <div class="mm-mobile" id="mm-mobile" hidden data-mm-mobile>
    <div class="mm-wrap"><?php echo mm_nav_html('m'); ?></div>
  </div>
</header>
<main id="main" class="mm-main">
