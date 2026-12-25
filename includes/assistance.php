<?php
/** Read-only assistance and local diagnostics; no form contents are exposed. */
defined( 'ABSPATH' ) || exit;

/** Host-owned, site-scoped permission boundary for one diagnostic ability. */
final class DDW_PWFL_Assistance {
    /** @return array Bounded status values, without users, paths, forms or settings. */
    public static function status(): array {
        return array(
            'plugin_version' => '1.2.0',
            'wpforms_version' => defined( 'WPFORMS_VERSION' ) ? (string) WPFORMS_VERSION : '',
            'cleanup_active' => DDW_PWFL_Cleanup::supported(),
            'duplicate_sources' => (int) ( $GLOBALS['ddw_pwfl_source_count'] ?? 0 ) > 1,
            'abilities_available' => ! empty( $GLOBALS['ddw_pwfl_abilities_registered'] ) && function_exists( 'deckerweb_abilities_runtime_v1' ) && null !== deckerweb_abilities_runtime_v1(),
        );
    }

    /** @return bool Current authenticated site administrator has access. */
    public static function allowed(): bool {
        /**
         * Select the capability required for reading local cleanup status.
         * @since 1.2.0
         * @param string $capability Capability to check and return.
         */
        $capability = apply_filters( 'ddw_pwfl_status_capability', 'manage_options' );
        return get_current_user_id() > 0 && is_string( $capability ) && current_user_can( $capability );
    }

    /** @return string Exact per-site user-meta key; no cross-site fallback. */
    private static function grant_key(): string {
        global $wpdb;
        return $wpdb->get_blog_prefix( get_current_blog_id() ) . 'ddw_pwfl_status_read';
    }

    /** @return bool Explicit grant for the current identity on the current site. */
    public static function granted(): bool {
        return self::allowed() && '1' === get_user_meta( get_current_user_id(), self::grant_key(), true );
    }

    /**
     * Register the unchanged embedded runtime only on compatible platforms.
     * @param string $file Absolute plugin entry point.
     * @return void Registers one default-off, read-only host contract.
     */
    public static function register( string $file ): void {
        add_filter( 'debug_information', array( __CLASS__, 'diagnostics' ) );
        add_action( 'show_user_profile', array( __CLASS__, 'profile' ) );
        add_action( 'personal_options_update', array( __CLASS__, 'save_profile' ) );
        if ( version_compare( PHP_VERSION, '8.2', '<' ) || version_compare( $GLOBALS['wp_version'], '6.9', '<' ) || ! function_exists( 'wp_register_ability' ) ) { return; }
        require_once __DIR__ . '/deckerweb-abilities/bootstrap.php';
        $translate = require __DIR__ . '/abilities-translations.php';
        $GLOBALS['ddw_pwfl_abilities_registered'] = deckerweb_abilities_register_v1( $file, array(
            'id' => 'purify-wpforms-lite', 'contract' => 1, 'requires' => array( 'read' ), 'translate' => $translate,
            /** @param string $name Ability. @param string $phase Phase. @param array $ctx Context. @return bool Explicit opt-in. */
            'enabled' => static fn( string $name, string $phase, array $ctx ): bool => 'purify-wpforms-lite/read-status' === $name && 'read' === $phase && self::granted(),
            /** @param string $name Ability. @param string $phase Phase. @param array $ctx Context. @return bool Coarse identity gate. */
            'authorize' => static fn( string $name, string $phase, array $ctx ): bool => self::allowed(),
            /** @param string $name Ability. @param string $phase Phase. @param string $target Target. @param array $ctx Context. @return bool Exact site boundary. */
            'authorize_target' => static fn( string $name, string $phase, string $target, array $ctx ): bool => self::target_allowed( $target, $ctx ),
            /** @param array $ctx Context. @return bool Local diagnostics authorization. */
            'diagnostics' => static fn( array $ctx ): bool => self::allowed(),
            /** @return array Lazy definition, translated after init. */
            'definitions' => static fn(): array => array( 'purify-wpforms-lite/read-status' => array(
                'mode' => 'read', 'label' => __( 'Cleanup status', 'purify-wpforms-lite' ),
                'description' => __( 'Read plugin versions and cleanup availability. No form contents, entries or credentials are returned.', 'purify-wpforms-lite' ),
                'rest' => true, 'mcp' => true,
                'input_schema' => array( 'type' => 'object', 'additionalProperties' => false ),
                'output_schema' => array( 'type' => 'object', 'additionalProperties' => false, 'required' => array( 'plugin_version', 'wpforms_version', 'cleanup_active', 'duplicate_sources', 'abilities_available' ), 'properties' => array(
                    'plugin_version' => array( 'type' => 'string' ), 'wpforms_version' => array( 'type' => 'string' ),
                    'cleanup_active' => array( 'type' => 'boolean' ), 'duplicate_sources' => array( 'type' => 'boolean' ), 'abilities_available' => array( 'type' => 'boolean' ),
                ) ),
                /** @param array $input Empty input. @param array $ctx Context. @return string Fixed site target. */
                'resolve' => static fn( array $input, array $ctx ): string => 'site:' . $ctx['site'] . ':cleanup-status',
                /** @param array $input Empty input. @param string $target Target. @param array $ctx Context. @return array|WP_Error Authorized status. */
                'execute' => static function( array $input, string $target, array $ctx ) {
                    if ( ! self::target_allowed( $target, $ctx ) || ! self::granted() ) { return new WP_Error( 'rest_forbidden', __( 'Access denied.', 'purify-wpforms-lite' ), array( 'status' => 403 ) ); }
                    return self::status();
                },
            ) ),
        ), __DIR__ . '/deckerweb-abilities' );
    }

    /** @param string $target Site identity. @param array $ctx Server context. @return bool Exact current site and user. */
    public static function target_allowed( string $target, array $ctx ): bool {
        return self::allowed() && ( $ctx['site'] ?? null ) === get_current_blog_id() && 'site:' . get_current_blog_id() . ':cleanup-status' === $target;
    }

    /** @param array $info Native Site Health sections. @return array Status without persistent logging or external requests. */
    public static function diagnostics( array $info ): array {
        if ( ! current_user_can( 'manage_options' ) ) { return $info; }
        $fields = array();
        $labels = array( 'plugin_version' => __( 'Plugin version', 'purify-wpforms-lite' ), 'wpforms_version' => __( 'WPForms version', 'purify-wpforms-lite' ), 'cleanup_active' => __( 'Cleanup active', 'purify-wpforms-lite' ), 'duplicate_sources' => __( 'Multiple cleanup editions detected', 'purify-wpforms-lite' ), 'abilities_available' => __( 'Abilities available', 'purify-wpforms-lite' ) );
        foreach ( self::status() as $key => $value ) { $fields[ $key ] = array( 'label' => $labels[ $key ], 'value' => is_bool( $value ) ? ( $value ? __( 'Yes', 'purify-wpforms-lite' ) : __( 'No', 'purify-wpforms-lite' ) ) : ( $value ?: '—' ) ); }
        $fields['read_access'] = array( 'label' => __( 'Assistant read access for this user', 'purify-wpforms-lite' ), 'value' => self::granted() ? __( 'Enabled', 'purify-wpforms-lite' ) : __( 'Disabled', 'purify-wpforms-lite' ) );
        $info['purify-wpforms-lite'] = array( 'label' => 'Purify WPForms Lite', 'description' => __( 'Local status only. Cleanup recognizes known elements without a version whitelist; availability does not guarantee every promotion was removed.', 'purify-wpforms-lite' ), 'fields' => $fields );
        return $info;
    }

    /** @param WP_User $user Current profile owner. @return void Native profile extension, no additional settings page. */
    public static function profile( $user ): void {
        if ( ! self::allowed() || get_current_user_id() !== (int) $user->ID ) { return; }
        echo '<h2>Purify WPForms Lite</h2><table class="form-table" role="presentation"><tr><th>' . esc_html__( 'Assistant access', 'purify-wpforms-lite' ) . '</th><td><label><input type="checkbox" name="ddw_pwfl_status_read" value="1" ' . checked( self::granted(), true, false ) . '> ' . esc_html__( 'Allow reading cleanup status for my user on this site', 'purify-wpforms-lite' ) . '</label><p class="description">' . esc_html__( 'Off by default. Requires WordPress 6.9 and PHP 8.2. Provides versions and status only; no forms, entries or settings can be read or changed. External clients still need authenticated access. Existing grants are retained when Abilities is unavailable.', 'purify-wpforms-lite' ) . '</p></td></tr></table>';
    }

    /** @param int $user_id Profile being saved. @return void Saves only the authenticated user's site-local explicit grant. */
    public static function save_profile( $user_id ): void {
        if ( ! self::allowed() || get_current_user_id() !== (int) $user_id ) { return; }
        check_admin_referer( 'update-user_' . $user_id );
        $on = isset( $_POST['ddw_pwfl_status_read'] ) && is_string( $_POST['ddw_pwfl_status_read'] ) && '1' === sanitize_key( wp_unslash( $_POST['ddw_pwfl_status_read'] ) );
        update_user_meta( $user_id, self::grant_key(), $on ? '1' : '0' );
    }
}
