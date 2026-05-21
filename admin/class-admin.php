<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class AI_SEO_Admin {
    private static $instance = null;

    public static function get_instance() {
        if ( self::$instance === null ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action( 'add_meta_boxes', array( $this, 'add_ai_seo_meta_box' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
    }

    public function add_ai_seo_meta_box() {
        $settings = AI_SEO_Settings::get_instance()->get_settings();
        $post_types = $settings['enabled_post_types'] ?? array();

        foreach ( $post_types as $post_type ) {
            add_meta_box(
                'ai_seo_content_generator',
                'AI SEO Content Generator',
                array( $this, 'render_meta_box' ),
                $post_type,
                'side',
                'default'
            );
        }
    }

    public function render_meta_box( $post ) {
        $generated_title = get_post_meta( $post->ID, '_ai_seo_generated_title', true );
        $generated_description = get_post_meta( $post->ID, '_ai_seo_generated_description', true );
        ?>
        <div id="ai-seo-content-generator-box">
            <p>
                <label for="ai_seo_generated_title"><strong>Generated Title</strong></label><br>
                <input type="text" name="ai_seo_generated_title" id="ai_seo_generated_title" class="widefat" value="<?php echo esc_attr( $generated_title ); ?>">
            </p>
            <p>
                <label for="ai_seo_generated_description"><strong>Generated Description</strong></label><br>
                <textarea name="ai_seo_generated_description" id="ai_seo_generated_description" class="widefat" rows="4"><?php echo esc_textarea( $generated_description ); ?></textarea>
            </p>
            <p>
                <button type="button" class="button button-primary" id="ai_seo_generate_button">Generate with AI</button>
            </p>
        </div>
        <?php
    }

    public function enqueue_admin_assets( $hook ) {
        if ( strpos( $hook, 'post.php' ) === false && strpos( $hook, 'post-new.php' ) === false ) {
            return;
        }

        wp_enqueue_script( 'ai-seo-admin-js', AI_SEO_PLUGIN_URL . 'assets/js/admin.js', array( 'jquery' ), '1.0.0', true );
        wp_enqueue_style( 'ai-seo-admin-css', AI_SEO_PLUGIN_URL . 'assets/css/admin-style.css', array(), '1.0.0' );
    }
}
