<?php
/**
 * Plugin Name:       WhatsApp Button
 * Plugin URI:        https://pbmediaonline.pl
 * Description:       Displays a floating WhatsApp button in the bottom-right corner. WordPress port of the Grav WhatsApp Button plugin.
 * Version:           1.1.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            PB MEDIA Studio
 * Author URI:        https://pbmediaonline.pl
 * License:           GPL-3.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:       whatsapp-button
 * Domain Path:       /languages
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

define('WHATSAPP_BUTTON_VERSION', '1.1.0');
define('WHATSAPP_BUTTON_FILE', __FILE__);
define('WHATSAPP_BUTTON_PATH', plugin_dir_path(__FILE__));
define('WHATSAPP_BUTTON_URL', plugin_dir_url(__FILE__));
define('WHATSAPP_BUTTON_OPTION_KEY', 'whatsapp_button_options');

require_once WHATSAPP_BUTTON_PATH . 'includes/class-whatsapp-button-activator.php';
require_once WHATSAPP_BUTTON_PATH . 'includes/class-whatsapp-button.php';
require_once WHATSAPP_BUTTON_PATH . 'includes/class-whatsapp-button-admin.php';
require_once WHATSAPP_BUTTON_PATH . 'includes/class-whatsapp-button-public.php';

/**
 * Runs on plugin activation and seeds default options.
 *
 * @return void
 */
function whatsapp_button_activate(): void
{
	Whatsapp_Button_Activator::activate();
}
register_activation_hook(__FILE__, 'whatsapp_button_activate');

/**
 * Boots the plugin.
 *
 * @return void
 */
function whatsapp_button_run(): void
{
	$plugin = new Whatsapp_Button();
	$plugin->run();
}
whatsapp_button_run();
