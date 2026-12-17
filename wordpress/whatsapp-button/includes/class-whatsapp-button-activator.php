<?php
/**
 * Plugin activation and option upgrade routines.
 *
 * @package Whatsapp_Button
 * @license GPL-3.0-or-later
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Seeds and upgrades plugin options.
 */
final class Whatsapp_Button_Activator
{
	/**
	 * Default option values.
	 *
	 * Position defaults place the button in the true bottom-right corner
	 * (Grav used bottom:150px, which collided with theme scroll-to-top).
	 *
	 * @return array<string, mixed>
	 */
	public static function get_default_options(): array
	{
		return array(
			'enabled'                 => true,
			'phone_number'            => '',
			'default_message'         => '',
			'button_size'             => 60,
			'button_color'            => '#25d366',
			'icon_color'              => '#ffffff',
			'position_bottom'         => 24,
			'position_right'          => 20,
			'position_bottom_mobile'  => 20,
			'position_right_mobile'   => 16,
			'button_size_mobile'      => 56,
			'z_index'                 => 99999,
			'exclude_pages'           => '',
		);
	}

	/**
	 * Creates the options row if it does not exist yet.
	 *
	 * @return void
	 */
	public static function activate(): void
	{
		self::maybe_upgrade_options();
	}

	/**
	 * Merges missing keys into stored options after version bumps.
	 *
	 * @return void
	 */
	public static function maybe_upgrade_options(): void
	{
		$defaults = self::get_default_options();
		$stored   = get_option(WHATSAPP_BUTTON_OPTION_KEY, false);

		if (false === $stored || !is_array($stored)) {
			add_option(WHATSAPP_BUTTON_OPTION_KEY, $defaults);
			update_option('whatsapp_button_version', WHATSAPP_BUTTON_VERSION);
			return;
		}

		$merged = array_merge($defaults, $stored);
		if ($merged !== $stored) {
			update_option(WHATSAPP_BUTTON_OPTION_KEY, $merged);
		}

		update_option('whatsapp_button_version', WHATSAPP_BUTTON_VERSION);
	}
}
