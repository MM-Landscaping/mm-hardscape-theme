<?php
/**
 * One-click and automatic theme updates from GitHub. WordPress shows "Update now" under Appearance > Themes
 * (and installs it on its own when auto-updates are enabled) whenever the Version line in style.css on the
 * main branch is higher than the installed one.
 */
defined('ABSPATH') || exit;

require_once get_template_directory() . '/lib/plugin-update-checker/plugin-update-checker.php';

use YahnisElsts\PluginUpdateChecker\v6\PucFactory;

add_action('after_setup_theme', function () {
    $checker = PucFactory::buildUpdateChecker('https://github.com/MM-Landscaping/mm-hardscape-theme/', get_template_directory() . '/style.css', 'mm-hardscape');
    $checker->setBranch('main');
});
