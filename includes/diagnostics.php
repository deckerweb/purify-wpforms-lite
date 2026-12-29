<?php
/** Local Site Health diagnostics without form contents or persistent logging. */
defined( 'ABSPATH' ) || exit;

/** Expose a bounded technical status through native administrator diagnostics. */
final class DDW_PWFL_Diagnostics {
    /** @return array Fixed status values without users, paths, forms or settings. */
    public static function status(): array {
        return array(
            'plugin_version' => '1.2.0',
            'wpforms_version' => defined( 'WPFORMS_VERSION' ) ? (string) WPFORMS_VERSION : '',
            'cleanup_active' => DDW_PWFL_Cleanup::supported(),
            'duplicate_sources' => (int) ( $GLOBALS['ddw_pwfl_source_count'] ?? 0 ) > 1,
        );
    }

    /** @return void Register the native, read-only Site Health information section. */
    public static function register(): void {
        add_filter( 'debug_information', array( __CLASS__, 'diagnostics' ) );
    }

    /**
     * Add technical information for the current website administrator.
     * @param array $info Native Site Health sections.
     * @return array Sections with escaped output handled by WordPress; no storage or external requests.
     */
    public static function diagnostics( array $info ): array {
        if ( ! current_user_can( 'manage_options' ) ) { return $info; }
        $fields = array();
        $labels = array(
            'plugin_version' => __( 'Plugin version', 'purify-wpforms-lite' ),
            'wpforms_version' => __( 'WPForms version', 'purify-wpforms-lite' ),
            'cleanup_active' => __( 'Cleanup active', 'purify-wpforms-lite' ),
            'duplicate_sources' => __( 'Multiple cleanup editions detected', 'purify-wpforms-lite' ),
        );
        foreach ( self::status() as $key => $value ) {
            $fields[ $key ] = array(
                'label' => $labels[ $key ],
                'value' => is_bool( $value ) ? ( $value ? __( 'Yes', 'purify-wpforms-lite' ) : __( 'No', 'purify-wpforms-lite' ) ) : ( $value ?: '—' ),
            );
        }
        $info['purify-wpforms-lite'] = array(
            'label' => 'Purify WPForms Lite',
            'description' => __( 'Local status only. Cleanup recognizes known elements without a version whitelist; availability does not guarantee every promotion was removed.', 'purify-wpforms-lite' ),
            'fields' => $fields,
        );
        return $info;
    }
}
