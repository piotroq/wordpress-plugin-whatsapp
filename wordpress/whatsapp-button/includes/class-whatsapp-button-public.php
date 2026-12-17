<?php
/**
 * Front-end output — enqueue CSS and render button in wp_footer.
 *
 * @package Whatsapp_Button
 * @license GPL-3.0-or-later
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Enqueues CSS and renders the floating button.
 */
final class Whatsapp_Button_Public
{
	/**
	 * Hooks public actions.
	 *
	 * @return void
	 */
	public function register_hooks(): void
	{
		add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
		add_action('wp_footer', array($this, 'render_button'), 40);
	}

	/**
	 * Whether the button should appear on the current request.
	 *
	 * @return bool
	 */
	private function should_render(): bool
	{
		$options = Whatsapp_Button::get_options();

		if (empty($options['enabled'])) {
			return false;
		}

		$phone = isset($options['phone_number']) ? trim((string) $options['phone_number']) : '';
		if ('' === $phone) {
			return false;
		}

		return !$this->is_excluded_page($options);
	}

	/**
	 * Checks excluded page IDs from settings.
	 *
	 * @param array<string, mixed> $options Plugin options.
	 * @return bool
	 */
	private function is_excluded_page(array $options): bool
	{
		$raw = isset($options['exclude_pages']) ? (string) $options['exclude_pages'] : '';
		if ('' === trim($raw)) {
			return false;
		}

		$ids = preg_split('/[\s,]+/', $raw) ?: array();
		$ids = array_values(
			array_filter(
				array_map('absint', $ids),
				static function (int $id): bool {
					return $id > 0;
				}
			)
		);

		if (array() === $ids) {
			return false;
		}

		$current_id = (int) get_queried_object_id();
		if ($current_id <= 0) {
			return false;
		}

		return in_array($current_id, $ids, true);
	}

	/**
	 * Builds inline CSS custom properties from options.
	 *
	 * @param array<string, mixed> $options Plugin options.
	 * @return string
	 */
	private function build_inline_style(array $options): string
	{
		$bottom         = max(0, (int) $options['position_bottom']);
		$right          = max(0, (int) $options['position_right']);
		$size           = max(40, min(96, (int) $options['button_size']));
		$bottom_mobile  = max(0, (int) $options['position_bottom_mobile']);
		$right_mobile   = max(0, (int) $options['position_right_mobile']);
		$size_mobile    = max(40, min(96, (int) $options['button_size_mobile']));
		$z_index        = max(1, (int) $options['z_index']);
		$bg             = sanitize_hex_color((string) $options['button_color']);
		$icon           = sanitize_hex_color((string) $options['icon_color']);

		if (null === $bg) {
			$bg = '#25d366';
		}
		if (null === $icon) {
			$icon = '#ffffff';
		}

		return sprintf(
			'--wa-bottom:%1$dpx;--wa-right:%2$dpx;--wa-size:%3$dpx;--wa-bg:%4$s;--wa-color:%5$s;--wa-z:%6$d;--wa-bottom-mobile:%7$dpx;--wa-right-mobile:%8$dpx;--wa-size-mobile:%9$dpx;',
			$bottom,
			$right,
			$size,
			$bg,
			$icon,
			$z_index,
			$bottom_mobile,
			$right_mobile,
			$size_mobile
		);
	}

	/**
	 * Enqueues the button stylesheet.
	 *
	 * @return void
	 */
	public function enqueue_assets(): void
	{
		if (!$this->should_render()) {
			return;
		}

		wp_enqueue_style(
			'whatsapp-button',
			WHATSAPP_BUTTON_URL . 'assets/css/whatsapp-button.css',
			array(),
			WHATSAPP_BUTTON_VERSION
		);
	}

	/**
	 * Prints the button markup in the footer.
	 *
	 * @return void
	 */
	public function render_button(): void
	{
		if (!$this->should_render()) {
			return;
		}

		$options = Whatsapp_Button::get_options();
		$phone   = (string) $options['phone_number'];
		$message = isset($options['default_message'])
			? (string) $options['default_message']
			: '';

		$wa_phone        = $phone;
		$wa_message      = rawurlencode($message);
		$wa_inline_style = $this->build_inline_style($options);

		include WHATSAPP_BUTTON_PATH . 'public/views/button.php';
	}
}
