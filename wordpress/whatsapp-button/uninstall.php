<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @package Whatsapp_Button
 * @license GPL-3.0-or-later
 */

declare(strict_types=1);

if (!defined('WP_UNINSTALL_PLUGIN')) {
	exit;
}

delete_option('whatsapp_button_options');
delete_option('whatsapp_button_version');
