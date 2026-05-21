<?php
/**
 * Plugin Name: AI SEO Content Generator
 * Description: Generate SEO-friendly title, description, excerpt and other metadata using AI for posts and custom post types.
 * Version: 1.0.0
 * Author: AI Plugin Generator
 * Text Domain: ai-seo-content-generator
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'AI_SEO_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'AI_SEO_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once AI_SEO_PLUGIN_PATH . 'includes/class-settings.php';
require_once AI_SEO_PLUGIN_PATH . 'includes/class-ai-api.php';
require_once AI_SEO_PLUGIN_PATH . 'includes/class-post-handler.php';
require_once AI_SEO_PLUGIN_PATH . 'admin/class-admin.php';

function ai_seo_content_generator_init() {
    AI_SEO_Settings::get_instance();
    AI_SEO_AI_API::get_instance();
    AI_SEO_Post_Handler::get_instance();
    AI_SEO_Admin::get_instance();
}
add_action( 'plugins_loaded', 'ai_seo_content_generator_init' );
// close plugin
