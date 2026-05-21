<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class AI_SEO_Settings {
    private static $instance = null;
    private $option_name = 'ai_seo_content_generator_settings';

    public static function get_instance() {
        if ( self::$instance === null ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action( 'admin_menu', array( $this, 'register_settings_page' ) );
        add_action( 'admin_init', array( $this, 'register_settings' ) );
    }

    public function register_settings_page() {
        add_options_page(
            'AI SEO Content Generator',
            'AI SEO Content Generator',
            'manage_options',
            'ai-seo-content-generator',
            array( $this, 'render_settings_page' )
        );
    }

    public function register_settings() {
        register_setting( 'ai_seo_settings_group', $this->option_name );

        add_settings_section(
            'ai_seo_main_section',
            'AI SEO Settings',
            null,
            'ai-seo-content-generator'
        );

        add_settings_field(
            'api_key',
            'AI API Key',
            array( $this, 'render_api_key_field' ),
            'ai-seo-content-generator',
            'ai_seo_main_section'
        );

        add_settings_field(
            'enabled_post_types',
            'Enabled Post Types',
            array( $this, 'render_enabled_post_types_field' ),
            'ai-seo-content-generator',
            'ai_seo_main_section'
        );
    }

    public function render_settings_page() {
        $options = $this->get_settings();
        ?>
        <div class="wrap">
            <h1>AI SEO Content Generator Settings</h1>
            <form method="post" action="options.php">
                <?php settings_fields( 'ai_seo_settings_group' ); ?>
                <?php do_settings_sections( 'ai-seo-content-generator' ); ?>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }

    public function render_api_key_field() {
        $options = $this->get_settings();
        printf(
            '<input type="text" name="%s[api_key]" value="%s" class="regular-text">',
            esc_attr( $this->option_name ),
            esc_attr( $options['api_key'] ?? '' )
        );
    }

    public function render_enabled_post_types_field() {
        $options = $this->get_settings();
        $post_types = get_post_types( array( 'public' => true ), 'objects' );
        foreach ( $post_types as $post_type ) {
            $checked = in_array( $post_type->name, $options['enabled_post_types'] ?? array(), true ) ? 'checked' : '';
            printf(
                '<label><input type="checkbox" name="%s[enabled_post_types][]" value="%s" %s> %s</label><br>',
                esc_attr( $this->option_name ),
                esc_attr( $post_type->name ),
                $checked,
                esc_html( $post_type->label )
            );
        }
    }

    public function get_settings() {
        return get_option( $this->option_name, array() );
    }
}
