<?php
/** Integrate shared deckerweb services without a new branding settings page. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Register the shared catalog, updater and plugin-row history. */
final class DDW_PWFL_Integration {
    /** @var string Absolute plugin entry point. */
    private static $main_file;

    /**
     * Register services before shared runtime election.
     * @param string $main_file Absolute host plugin entry point.
     * @return void Registers shared services and admin-only history output.
     */
    public static function register( $main_file ) {
        self::$main_file = $main_file;
        require_once __DIR__ . '/deckerweb-plugin-library/bootstrap.php';
        deckerweb_library_register_v2( $main_file, array(), __DIR__ . '/deckerweb-plugin-library' );
        add_action( 'init', array( __CLASS__, 'updater' ), 5 );
        add_filter( 'plugins_api', array( __CLASS__, 'information_fallback' ), 30, 3 );
        add_action( 'activate_plugin', array( __CLASS__, 'allow_paused_activation' ), -50, 2 );
        add_action( 'admin_footer', array( __CLASS__, 'history' ) );
        add_action( 'admin_enqueue_scripts', array( __CLASS__, 'history_assets' ) );
    }

    /**
     * Keep this data-free cleanup host activatable when its optional target is absent.
     * @param string $plugin Plugin basename being activated.
     * @param bool $network Whether activation is network-wide.
     * @return void Bypasses the elected Library guard for this host only.
     */
    public static function allow_paused_activation( $plugin, $network ) {
        if ( $plugin !== plugin_basename( self::$main_file ) ) { return; }
        $runtime = $GLOBALS['deckerweb_library_runtime_v1'] ?? null;
        if ( ! is_object( $runtime ) || ! is_callable( array( $runtime, 'activation_guard' ) ) ) { return; }
        $callback = array( $runtime, 'activation_guard' );
        $priority = has_action( 'activate_plugin', $callback );
        if ( false === $priority ) { return; }
        remove_action( 'activate_plugin', $callback, $priority );
        $host = plugin_basename( self::$main_file );
        /**
         * Retain dependency checks for every other Library-managed host.
         * @param string $target Plugin basename being activated.
         * @param bool $network_wide Whether activation is network-wide.
         * @return void Delegates foreign activation to the unchanged Library guard.
         */
        $guard = static function( $target, $network_wide ) use ( $runtime, $host ) {
            if ( $target !== $host ) { $runtime->activation_guard( $target, $network_wide ); }
        };
        add_action( 'activate_plugin', $guard, $priority, 2 );
    }

    /**
     * Bind the pinned updater to this host after its translations initialize.
     * @return void Registers update hooks; configuration failures remain local.
     */
    public static function updater() {
        if ( ! is_admin() && ! wp_doing_cron() && ! ( defined( 'WP_CLI' ) && WP_CLI ) ) { return; }
        $updater_class = require __DIR__ . '/deckerweb-github-release-updater-v2.php';
        if ( ! is_string( $updater_class ) || ! class_exists( $updater_class, false )
            || ! defined( $updater_class . '::SUPPORTS_HOST_TRANSLATIONS' )
            || ! constant( $updater_class . '::SUPPORTS_HOST_TRANSLATIONS' ) ) {
            add_action( 'admin_notices', array( __CLASS__, 'updater_notice' ) );
            return;
        }
        $language = 0 === strpos( determine_locale(), 'de' ) ? 'de' : 'en';
        try {
            $updater = new $updater_class(
                self::$main_file, 'https://github.com/deckerweb/purify-wpforms-lite',
                __( 'Purify WPForms Lite', 'purify-wpforms-lite' ),
                __( 'Remove promotional elements from WPForms Lite while preserving useful free features.', 'purify-wpforms-lite' ),
                array(
                    'icons' => array( 'svg' => plugins_url( '../assets/icon.svg', __FILE__ ), '1x' => plugins_url( '../assets/icon-128x128.png', __FILE__ ), '2x' => plugins_url( '../assets/icon-256x256.png', __FILE__ ) ),
                    'banners' => array( 'low' => plugins_url( '../assets/banner-772x250-' . $language . '.png', __FILE__ ), 'high' => plugins_url( '../assets/banner-1544x500-' . $language . '.png', __FILE__ ) ),
                ),
                array_merge( deckerweb_library_updater_options_v1( self::$main_file, 'https://github.com/deckerweb/purify-wpforms-lite' ), array( 'translate' => require __DIR__ . '/updater-translations.php' ) )
            );
            $updater->register();
            add_filter( 'upgrader_source_selection', array( __CLASS__, 'validate_package' ), 30, 4 );
        } catch ( \Throwable $error ) {
            add_action( 'admin_notices', array( __CLASS__, 'updater_notice' ) );
        }
    }

    /**
     * Report an incompatible updater on the host's plugin management screen.
     * @return void Outputs an escaped notice only to plugin administrators.
     */
    public static function updater_notice() {
        $screen = get_current_screen();
        if ( ! current_user_can( 'update_plugins' ) || ! $screen || 'plugins' !== $screen->base ) { return; }
        echo '<div class="notice notice-warning"><p>' . esc_html__( 'Purify WPForms Lite could not initialize its updater. Check the installed deckerweb Updater copies.', 'purify-wpforms-lite' ) . '</p></div>';
    }

    /**
     * Validate host identity and requirements after upstream archive normalization.
     * @param string|WP_Error $source Extracted candidate directory or previous error.
     * @param string $remote_source Original extracted path, unused.
     * @param object $upgrader Native plugin upgrader instance.
     * @param array $context Update operation metadata.
     * @return string|WP_Error Validated directory or localized rejection.
     */
    public static function validate_package( $source, $remote_source, $upgrader, $context ) {
        $basename = plugin_basename( self::$main_file );
        if ( is_wp_error( $source ) || ! is_array( $context ) || ( $context['plugin'] ?? '' ) !== $basename
            || ( isset( $context['type'] ) && 'plugin' !== $context['type'] )
            || ( isset( $context['action'] ) && 'update' !== $context['action'] ) ) { return $source; }
        if ( ! isset( $context['type'], $context['action'] ) && ! ( $upgrader instanceof \Plugin_Upgrader && true === $upgrader->bulk ) ) { return $source; }
        global $wp_filesystem, $wp_version;
        $file = trailingslashit( $source ) . 'purify-wpforms-lite.php';
        $valid = is_object( $wp_filesystem ) && $wp_filesystem->is_file( $file );
        $size = $valid ? $wp_filesystem->size( $file ) : false;
        $text = $valid && is_int( $size ) && $size > 0 && $size <= 262144 ? $wp_filesystem->get_contents( $file ) : false;
        $headers = array();
        if ( is_string( $text ) ) {
            foreach ( array( 'Plugin Name', 'Version', 'Requires at least', 'Requires PHP', 'Text Domain', 'Update URI' ) as $header ) {
                preg_match( '/^[ \t\/*#@]*' . preg_quote( $header, '/' ) . ':\s*([^\r\n]*)/mi', substr( $text, 0, 8192 ), $match );
                $headers[ $header ] = isset( $match[1] ) ? trim( $match[1] ) : '';
            }
        }
        $offers = get_site_transient( 'update_plugins' );
        $offer = is_object( $offers ) && isset( $offers->response[ $basename ] ) ? $offers->response[ $basename ] : null;
        $version = is_object( $offer ) && isset( $offer->new_version ) ? $offer->new_version : '';
        $installed = get_file_data( self::$main_file, array( 'Version' => 'Version' ) );
        $valid = $headers && ( $headers['Plugin Name'] ?? '' ) === 'Purify WPForms Lite'
            && ( $headers['Text Domain'] ?? '' ) === 'purify-wpforms-lite'
            && ( $headers['Update URI'] ?? '' ) === 'https://github.com/deckerweb/purify-wpforms-lite'
            && preg_match( '/^\d+\.\d+\.\d+$/D', $version ) && $headers['Version'] === $version
            && version_compare( $version, $installed['Version'], '>' )
            && preg_match( '/^\d+\.\d+(?:\.\d+)?$/D', $headers['Requires PHP'] )
            && preg_match( '/^\d+\.\d+(?:\.\d+)?$/D', $headers['Requires at least'] )
            && version_compare( PHP_VERSION, $headers['Requires PHP'], '>=' )
            && version_compare( $wp_version, $headers['Requires at least'], '>=' );
        return $valid ? $source : new \WP_Error( 'pwfl_invalid_update', __( 'The update package does not match Purify WPForms Lite or its supported requirements.', 'purify-wpforms-lite' ) );
    }

    /**
     * Keep native Details usable when online release metadata is unavailable.
     * @param mixed $response Existing native or updater response.
     * @param string $action Native API operation.
     * @param object $args Requested plugin identity.
     * @return mixed Existing information, or local installed-version details without a download offer.
     */
    public static function information_fallback( $response, $action, $args ) {
        if ( ( $response && ! is_wp_error( $response ) ) || 'plugin_information' !== $action || ! is_object( $args ) || 'purify-wpforms-lite' !== ( $args->slug ?? '' ) || ! current_user_can( 'install_plugins' ) ) { return $response; }
        $language = 0 === strpos( determine_locale(), 'de' ) ? 'de' : 'en';
        $data = get_file_data( self::$main_file, array( 'version' => 'Version', 'requires' => 'Requires at least', 'requires_php' => 'Requires PHP' ) );
        require_once __DIR__ . '/deckerweb-changelog-v1.php';
        $history = require __DIR__ . '/history.php';
        return (object) array_merge( $data, array(
            'name' => 'Purify WPForms Lite', 'slug' => 'purify-wpforms-lite', 'author' => 'David Decker – DECKERWEB',
            'homepage' => 'https://deckerwebplugins.com/' . $language . '/plugins/purify-wpforms-lite/',
            'sections' => array(
                'description' => '<p>' . esc_html__( 'Remove promotional elements from WPForms Lite while preserving useful free features.', 'purify-wpforms-lite' ) . '</p><p>' . esc_html__( 'Installed version information. Online release information is currently unavailable.', 'purify-wpforms-lite' ) . '</p>',
                'changelog' => Deckerweb_Changelog_Renderer_V1::render( $history ),
            ),
            'icons' => array( 'svg' => plugins_url( '../assets/icon.svg', __FILE__ ) ),
            'banners' => array( 'low' => plugins_url( '../assets/banner-772x250-' . $language . '.png', __FILE__ ), 'high' => plugins_url( '../assets/banner-1544x500-' . $language . '.png', __FILE__ ) ),
        ) );
    }

    /**
     * Describe a safely paused cleanup in the plugin's existing metadata row.
     * @return string Escaped status label, or empty string for an audited active host.
     */
    public static function status_label() {
        if ( class_exists( 'WPForms_Pro' ) ) {
            return '<span>' . esc_html__( 'Cleanup is inactive while WPForms Pro is active.', 'purify-wpforms-lite' ) . '</span>';
        }
        if ( ! class_exists( 'WPForms_Lite' ) ) {
            return '<span>' . esc_html__( 'Activate WPForms Lite to enable cleanup.', 'purify-wpforms-lite' ) . '</span>';
        }

        return '';
    }

    /**
     * Enqueue local dialog assets on the plugin list before footer output.
     * @return void Registers the accessible history controls and styles.
     */
    public static function history_assets() {
        $screen = get_current_screen();
        if ( ! current_user_can( 'activate_plugins' ) || ! $screen || 'plugins' !== $screen->base ) { return; }
        wp_enqueue_style( 'pwfl-history', plugins_url( '../assets/css/history.css', __FILE__ ), array(), '1.2.0' );
        wp_enqueue_script( 'pwfl-history', plugins_url( '../assets/js/history.js', __FILE__ ), array(), '1.2.0', true );
    }

    /**
     * Render a bounded, escaped history dialog on the existing plugin list only.
     * @return void Outputs localized accessible history; no branding page is created.
     */
    public static function history() {
        $screen = get_current_screen();
        if ( ! current_user_can( 'activate_plugins' ) || ! $screen || 'plugins' !== $screen->base ) { return; }
        require_once __DIR__ . '/deckerweb-changelog-v1.php';
        $text = require __DIR__ . '/history.php';
        echo '<dialog hidden id="pwfl-history" aria-labelledby="pwfl-history-title"><h2 id="pwfl-history-title">' . esc_html__( 'Purify WPForms Lite changelog', 'purify-wpforms-lite' ) . '</h2>';
        echo wp_kses_post( Deckerweb_Changelog_Renderer_V1::render( $text ) );
        echo '<form method="dialog"><button type="submit" data-pwfl-history-close>' . esc_html__( 'Close', 'purify-wpforms-lite' ) . '</button></form></dialog>';
    }
}
