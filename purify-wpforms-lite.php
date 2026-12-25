<?php
/**
 * Plugin Name: Purify WPForms Lite
 * Plugin URI: https://deckerwebplugins.com/en/plugins/purify-wpforms-lite/
 * Description: Remove promotional elements from WPForms Lite while preserving useful free features.
 * Version: 1.2.0
 * Requires at least: 6.7
 * Requires PHP: 8.1
 * Author: David Decker – DECKERWEB
 * Author URI: https://deckerwebplugins.com/
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: purify-wpforms-lite
 * Domain Path: /languages/
 * Update URI: https://github.com/deckerweb/purify-wpforms-lite
 * GitHub Plugin URI: https://github.com/deckerweb/purify-wpforms-lite
 *
 * Copyright © 2022–2026 David Decker – DECKERWEB.
 * SPDX-License-Identifier: GPL-2.0-or-later
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

require_once __DIR__ . '/includes/class-cleanup.php';
ddw_pwfl_register_cleanup( array( 'kind' => 'plugin', 'file' => __FILE__ ) );
require_once __DIR__ . '/includes/integration.php';
DDW_PWFL_Integration::register( __FILE__ );
require_once __DIR__ . '/includes/assistance.php';
DDW_PWFL_Assistance::register( __FILE__ );
add_filter( 'plugin_row_meta', 'ddw_pwfl_pluginrow_meta', 10, 2 );

/**
 * Add local history, status and optional project links on this plugin's row.
 * @param array $meta Existing escaped plugin links.
 * @param string $file Plugin basename being rendered.
 * @return array Escaped metadata links; other plugin rows remain unchanged.
 */
function ddw_pwfl_pluginrow_meta( $meta, $file ) {
    if ( $file !== plugin_basename( __FILE__ ) || ! current_user_can( 'activate_plugins' ) ) { return $meta; }
    $language = 0 === strpos( determine_locale(), 'de' ) ? 'de' : 'en';
    $history_url = 'https://github.com/deckerweb/purify-wpforms-lite/blob/main/docs/CHANGELOG.' . $language . '.md';
    $meta[] = '<a href="' . esc_url( $history_url ) . '" data-pwfl-history>' . esc_html__( 'Changelog', 'purify-wpforms-lite' ) . '</a>';
    $status = DDW_PWFL_Integration::status_label();
    if ( $status ) { $meta[] = $status; }
    $meta[] = '<a href="https://ko-fi.com/deckerweb" target="_blank" rel="nofollow noopener noreferrer">' . esc_html__( 'Donate', 'purify-wpforms-lite' ) . '</a>';
    $newsletter = add_query_arg( array( 'source' => 'purify-wpforms-lite', 'platform' => 'website', 'lang' => $language ), 'https://deckerwebplugins.com/' . $language . '/newsletter/' );
    $meta[] = '<a href="' . esc_url( $newsletter ) . '">' . esc_html__( 'Join the newsletter', 'purify-wpforms-lite' ) . '</a>';
    if ( current_user_can( 'install_plugins' ) ) {
        add_thickbox();
        $details = add_query_arg( array( 'tab' => 'plugin-information', 'plugin' => 'purify-wpforms-lite', 'TB_iframe' => 'true', 'width' => 600, 'height' => 550 ), network_admin_url( 'plugin-install.php' ) );
        $meta[] = '<a class="thickbox open-plugin-details-modal" data-title="Purify WPForms Lite" href="' . esc_url( $details ) . '">' . esc_html__( 'View details', 'purify-wpforms-lite' ) . '</a>';
    }
    if ( current_user_can( 'manage_options' ) && ! is_network_admin() ) {
        $meta[] = '<a href="' . esc_url( admin_url( 'site-health.php?tab=debug' ) ) . '">' . esc_html__( 'Diagnostics', 'purify-wpforms-lite' ) . '</a>';
    }
    /**
     * Filter escaped metadata links for deckerweb admin integrations.
     * @since 1.0.0
     * @param array $meta Escaped metadata links to modify and return.
     */
    return apply_filters( 'ddw/admin_extras/pluginrow_meta', $meta );
}
