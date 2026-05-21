<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class AI_SEO_Post_Handler {
    private static $instance = null;

    public static function get_instance() {
        if ( self::$instance === null ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action( 'save_post', array( $this, 'save_generated_meta' ), 20, 2 );
    }

    public function save_generated_meta( $post_id, $post ) {
        if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
            return;
        }

        $settings = AI_SEO_Settings::get_instance()->get_settings();
        $enabled_post_types = $settings['enabled_post_types'] ?? array();

        if ( ! in_array( $post->post_type, $enabled_post_types, true ) ) {
            return;
        }

        if ( isset( $_POST['ai_seo_generated_title'] ) ) {
            update_post_meta( $post_id, '_ai_seo_generated_title', sanitize_text_field( wp_unslash( $_POST['ai_seo_generated_title'] ) ) );
        }

        if ( isset( $_POST['ai_seo_generated_description'] ) ) {
            update_post_meta( $post_id, '_ai_seo_generated_description', sanitize_textarea_field( wp_unslash( $_POST['ai_seo_generated_description'] ) ) );
        }
    }
}
