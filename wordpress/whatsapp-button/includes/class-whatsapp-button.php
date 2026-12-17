<?php
/**
 * Core plugin orchestrator.
 *
 * @package Whatsapp_Button
 * @license GPL-3.0-or-later
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Loads translations, admin, and public hooks.
 */
final class Whatsapp_Button
{
	/**
	 * Registers WordPress hooks for admin and front-end.
	 *
	 * @return void
	 */
	public function run(): void
	{
		add_action('plugins_loaded', array($this, 'load_textdomain'));
		add_action('plugins_loaded', array('Whatsapp_Button_Activator', 'maybe_upgrade_options'));

		if (is_admin()) {
			$admin = new Whatsapp_Button_Admin();
			$admin->register_hooks();
			return;
		}

		$public = new Whatsapp_Button_Public();
		$public->register_hooks();
	}

	/**
	 * Loads the plugin text domain for translations.
	 *
	 * @return void
	 */
	public function load_textdomain(): void
	{
		load_plugin_textdomain(
			'whatsapp-button',
			false,
			dirname(plugin_basename(WHATSAPP_BUTTON_FILE)) . '/languages'
		);
	}

	/**
	 * Returns stored plugin options with defaults applied.
	 *
	 * @return array<string, mixed>
	 */
	public static function get_options(): array
	{
		$defaults = Whatsapp_Button_Activator::get_default_options();
		$stored   = get_option(WHATSAPP_BUTTON_OPTION_KEY, array());

		if (!is_array($stored)) {
			return $defaults;
		}

		return array_merge($defaults, $stored);
	}

	/**
	 * Formats a digits-only phone for human preview (e.g. +48 123 456 789).
	 *
	 * @param string $digits Digits-only phone number.
	 * @return string
	 */
	public static function format_phone_preview(string $digits): string
	{
		$digits = preg_replace('/\D+/', '', $digits);
		if (!is_string($digits) || '' === $digits) {
			return '';
		}

		if (0 === strpos($digits, '48') && 11 === strlen($digits)) {
			return sprintf(
				'+48 %s %s %s',
				substr($digits, 2, 3),
				substr($digits, 5, 3),
				substr($digits, 8, 3)
			);
		}

		if (0 === strpos($digits, '49') && 12 === strlen($digits)) {
			return sprintf(
				'+49 %s %s %s',
				substr($digits, 2, 3),
				substr($digits, 5, 3),
				substr($digits, 8, 4)
			);
		}

		return '+' . $digits;
	}
}
