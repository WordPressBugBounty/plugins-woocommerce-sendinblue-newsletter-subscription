<?php
/**
 * Runs when the plugin is deleted from the Plugins screen.
 *
 * WordPress prefers this file to register_uninstall_hook(). The hook's callback
 * is stored in the per-site 'uninstall_plugins' option, which is written only
 * when the plugin loads on that site. On multisite the delete runs from Network
 * Admin in the main site's context, so a plugin that was active only on
 * subsites had no callback there and nothing ran at all. This file is always
 * found (BEX-755).
 *
 * @package SendinblueWoocommerce
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

require_once __DIR__ . '/woocommerce-sendinblue.php';

sendinblue_woocommerce_uninstall_all_sites();
