<?php
/**
 * WBSociety theme functions.
 */

if (!defined('ABSPATH')) {
  exit;
}

add_action('after_setup_theme', function () {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('editor-styles');
});

add_action('wp_enqueue_scripts', function () {
  // Keep empty for now. Add front end CSS here later if needed.
});
