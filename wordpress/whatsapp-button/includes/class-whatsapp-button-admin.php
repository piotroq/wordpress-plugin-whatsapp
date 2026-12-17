<?php
/**
 * WordPress admin settings (Kokpit).
 *
 * @package Whatsapp_Button
 * @license GPL-3.0-or-later
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Registers the settings page and Settings API fields.
 */
final class Whatsapp_Button_Admin
{
	private const PAGE_SLUG = 'whatsapp-button';
	private const SETTINGS_GROUP = 'whatsapp_button_settings_group';

	/**
	 * Hooks admin actions.
	 *
	 * @return void
	 */
	public function register_hooks(): void
	{
		add_action('admin_menu', array($this, 'add_settings_page'));
		add_action('admin_init', array($this, 'register_settings'));
		add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
		add_filter(
			'plugin_action_links_' . plugin_basename(WHATSAPP_BUTTON_FILE),
			array($this, 'add_settings_link')
		);
	}

	/**
	 * Adds a Settings submenu page.
	 *
	 * @return void
	 */
	public function add_settings_page(): void
	{
		add_options_page(
			__('WhatsApp Button', 'whatsapp-button'),
			__('WhatsApp Button', 'whatsapp-button'),
			'manage_options',
			self::PAGE_SLUG,
			array($this, 'render_settings_page')
		);
	}

	/**
	 * Enqueues admin CSS/JS on the plugin settings screen only.
	 *
	 * @param string $hook_suffix Current admin page hook.
	 * @return void
	 */
	public function enqueue_admin_assets(string $hook_suffix): void
	{
		if ('settings_page_' . self::PAGE_SLUG !== $hook_suffix) {
			return;
		}

		wp_enqueue_style(
			'whatsapp-button-admin',
			WHATSAPP_BUTTON_URL . 'assets/css/admin.css',
			array(),
			WHATSAPP_BUTTON_VERSION
		);

		wp_enqueue_script(
			'whatsapp-button-admin',
			WHATSAPP_BUTTON_URL . 'assets/js/admin.js',
			array(),
			WHATSAPP_BUTTON_VERSION,
			true
		);
	}

	/**
	 * Registers option, sections, and fields.
	 *
	 * @return void
	 */
	public function register_settings(): void
	{
		register_setting(
			self::SETTINGS_GROUP,
			WHATSAPP_BUTTON_OPTION_KEY,
			array(
				'type'              => 'array',
				'sanitize_callback' => array($this, 'sanitize_options'),
				'default'           => Whatsapp_Button_Activator::get_default_options(),
			)
		);

		add_settings_section(
			'whatsapp_button_main',
			__('Button configuration', 'whatsapp-button'),
			array($this, 'render_section_intro'),
			self::PAGE_SLUG
		);

		add_settings_section(
			'whatsapp_button_appearance',
			__('Appearance & position', 'whatsapp-button'),
			array($this, 'render_appearance_intro'),
			self::PAGE_SLUG
		);

		add_settings_section(
			'whatsapp_button_visibility',
			__('Visibility', 'whatsapp-button'),
			array($this, 'render_visibility_intro'),
			self::PAGE_SLUG
		);

		$this->add_field('enabled', __('Plugin status', 'whatsapp-button'), 'render_enabled_field', 'whatsapp_button_main');
		$this->add_field('phone_number', __('Phone number', 'whatsapp-button'), 'render_phone_number_field', 'whatsapp_button_main');
		$this->add_field('default_message', __('Default message', 'whatsapp-button'), 'render_default_message_field', 'whatsapp_button_main');

		$this->add_field('button_size', __('Button size (px)', 'whatsapp-button'), 'render_button_size_field', 'whatsapp_button_appearance');
		$this->add_field('button_color', __('Button color', 'whatsapp-button'), 'render_button_color_field', 'whatsapp_button_appearance');
		$this->add_field('icon_color', __('Icon color', 'whatsapp-button'), 'render_icon_color_field', 'whatsapp_button_appearance');
		$this->add_field('position_bottom', __('Bottom offset (px)', 'whatsapp-button'), 'render_position_bottom_field', 'whatsapp_button_appearance');
		$this->add_field('position_right', __('Right offset (px)', 'whatsapp-button'), 'render_position_right_field', 'whatsapp_button_appearance');
		$this->add_field('position_bottom_mobile', __('Bottom offset mobile (px)', 'whatsapp-button'), 'render_position_bottom_mobile_field', 'whatsapp_button_appearance');
		$this->add_field('position_right_mobile', __('Right offset mobile (px)', 'whatsapp-button'), 'render_position_right_mobile_field', 'whatsapp_button_appearance');
		$this->add_field('button_size_mobile', __('Button size mobile (px)', 'whatsapp-button'), 'render_button_size_mobile_field', 'whatsapp_button_appearance');
		$this->add_field('z_index', __('Z-index', 'whatsapp-button'), 'render_z_index_field', 'whatsapp_button_appearance');

		$this->add_field('exclude_pages', __('Exclude page IDs', 'whatsapp-button'), 'render_exclude_pages_field', 'whatsapp_button_visibility');
	}

	/**
	 * Helper to register a settings field.
	 *
	 * @param string $id Field id.
	 * @param string $title Field title.
	 * @param string $callback Method name.
	 * @param string $section Section id.
	 * @return void
	 */
	private function add_field(string $id, string $title, string $callback, string $section): void
	{
		add_settings_field(
			$id,
			$title,
			array($this, $callback),
			self::PAGE_SLUG,
			$section
		);
	}

	/**
	 * Sanitizes submitted options and adds admin notices on validation issues.
	 *
	 * @param mixed $input Raw form input.
	 * @return array<string, mixed>
	 */
	public function sanitize_options($input): array
	{
		$defaults = Whatsapp_Button_Activator::get_default_options();

		if (!is_array($input)) {
			return $defaults;
		}

		$phone = isset($input['phone_number'])
			? preg_replace('/\D+/', '', (string) $input['phone_number'])
			: '';
		$phone = is_string($phone) ? $phone : '';

		$enabled = !empty($input['enabled']);

		if ($enabled && '' === $phone) {
			add_settings_error(
				WHATSAPP_BUTTON_OPTION_KEY,
				'whatsapp_button_phone_required',
				__('Phone number is required when the button is enabled. The button will stay hidden until a number is saved.', 'whatsapp-button'),
				'warning'
			);
		}

		if ('' !== $phone && strlen($phone) < 8) {
			add_settings_error(
				WHATSAPP_BUTTON_OPTION_KEY,
				'whatsapp_button_phone_short',
				__('The phone number looks too short. Use the full international number without “+”.', 'whatsapp-button'),
				'warning'
			);
		}

		$button_color = isset($input['button_color'])
			? sanitize_hex_color((string) $input['button_color'])
			: null;
		$icon_color = isset($input['icon_color'])
			? sanitize_hex_color((string) $input['icon_color'])
			: null;

		$exclude = isset($input['exclude_pages'])
			? sanitize_text_field((string) $input['exclude_pages'])
			: '';
		$exclude = preg_replace('/[^0-9,\s]/', '', $exclude);
		$exclude = is_string($exclude) ? trim($exclude) : '';

		return array(
			'enabled'                => $enabled,
			'phone_number'           => $phone,
			'default_message'        => isset($input['default_message'])
				? sanitize_text_field((string) $input['default_message'])
				: '',
			'button_size'            => $this->sanitize_int_range($input['button_size'] ?? $defaults['button_size'], 40, 96, (int) $defaults['button_size']),
			'button_color'           => null !== $button_color ? $button_color : (string) $defaults['button_color'],
			'icon_color'             => null !== $icon_color ? $icon_color : (string) $defaults['icon_color'],
			'position_bottom'        => $this->sanitize_int_range($input['position_bottom'] ?? $defaults['position_bottom'], 0, 400, (int) $defaults['position_bottom']),
			'position_right'         => $this->sanitize_int_range($input['position_right'] ?? $defaults['position_right'], 0, 400, (int) $defaults['position_right']),
			'position_bottom_mobile' => $this->sanitize_int_range($input['position_bottom_mobile'] ?? $defaults['position_bottom_mobile'], 0, 400, (int) $defaults['position_bottom_mobile']),
			'position_right_mobile'  => $this->sanitize_int_range($input['position_right_mobile'] ?? $defaults['position_right_mobile'], 0, 400, (int) $defaults['position_right_mobile']),
			'button_size_mobile'     => $this->sanitize_int_range($input['button_size_mobile'] ?? $defaults['button_size_mobile'], 40, 96, (int) $defaults['button_size_mobile']),
			'z_index'                => $this->sanitize_int_range($input['z_index'] ?? $defaults['z_index'], 1, 2147483647, (int) $defaults['z_index']),
			'exclude_pages'          => $exclude,
		);
	}

	/**
	 * Clamps an integer option into an allowed range.
	 *
	 * @param mixed $value Raw value.
	 * @param int   $min Minimum.
	 * @param int   $max Maximum.
	 * @param int   $fallback Fallback when invalid.
	 * @return int
	 */
	private function sanitize_int_range($value, int $min, int $max, int $fallback): int
	{
		if (!is_numeric($value)) {
			return $fallback;
		}

		$int = (int) $value;
		if ($int < $min) {
			return $min;
		}
		if ($int > $max) {
			return $max;
		}

		return $int;
	}

	/**
	 * Renders the settings page view.
	 *
	 * @return void
	 */
	public function render_settings_page(): void
	{
		if (!current_user_can('manage_options')) {
			return;
		}

		include WHATSAPP_BUTTON_PATH . 'admin/views/settings-page.php';
	}

	/**
	 * @return void
	 */
	public function render_section_intro(): void
	{
		echo '<p>' . esc_html__(
			'Configure the floating WhatsApp button shown on the front end.',
			'whatsapp-button'
		) . '</p>';
	}

	/**
	 * @return void
	 */
	public function render_appearance_intro(): void
	{
		echo '<p>' . esc_html__(
			'Tune size, colors, and distance from the bottom-right corner. If the button overlaps the theme “scroll to top” control, raise the bottom offset (for example 80–100).',
			'whatsapp-button'
		) . '</p>';
	}

	/**
	 * @return void
	 */
	public function render_visibility_intro(): void
	{
		echo '<p>' . esc_html__(
			'Optionally hide the button on selected pages.',
			'whatsapp-button'
		) . '</p>';
	}

	/**
	 * @return void
	 */
	public function render_enabled_field(): void
	{
		$options = Whatsapp_Button::get_options();
		?>
		<label for="whatsapp_button_enabled">
			<input
				type="checkbox"
				id="whatsapp_button_enabled"
				name="<?php echo esc_attr(WHATSAPP_BUTTON_OPTION_KEY); ?>[enabled]"
				value="1"
				<?php checked(!empty($options['enabled'])); ?>
			/>
			<?php esc_html_e('Enable the WhatsApp button on the front end', 'whatsapp-button'); ?>
		</label>
		<?php
	}

	/**
	 * @return void
	 */
	public function render_phone_number_field(): void
	{
		$options   = Whatsapp_Button::get_options();
		$value     = (string) $options['phone_number'];
		$preview   = Whatsapp_Button::format_phone_preview($value);
		$empty_lbl = __('Enter a number to see a preview', 'whatsapp-button');
		?>
		<input
			type="text"
			id="whatsapp_button_phone_number"
			class="regular-text"
			name="<?php echo esc_attr(WHATSAPP_BUTTON_OPTION_KEY); ?>[phone_number]"
			value="<?php echo esc_attr($value); ?>"
			inputmode="numeric"
			autocomplete="tel"
			placeholder="48123456789"
		/>
		<p class="description">
			<?php esc_html_e(
				'Digits only with country code, no plus sign (e.g. 48123456789).',
				'whatsapp-button'
			); ?>
		</p>
		<p
			id="whatsapp_button_phone_preview"
			class="whatsapp-button-preview<?php echo '' === $preview ? ' is-empty' : ''; ?>"
			data-empty-label="<?php echo esc_attr($empty_lbl); ?>"
		><?php echo '' === $preview ? esc_html($empty_lbl) : esc_html($preview); ?></p>
		<?php
	}

	/**
	 * @return void
	 */
	public function render_default_message_field(): void
	{
		$options = Whatsapp_Button::get_options();
		?>
		<input
			type="text"
			id="whatsapp_button_default_message"
			class="large-text"
			name="<?php echo esc_attr(WHATSAPP_BUTTON_OPTION_KEY); ?>[default_message]"
			value="<?php echo esc_attr((string) $options['default_message']); ?>"
		/>
		<p class="description">
			<?php esc_html_e(
				'Pre-filled message that appears in the WhatsApp app.',
				'whatsapp-button'
			); ?>
		</p>
		<?php
	}

	/**
	 * @return void
	 */
	public function render_button_size_field(): void
	{
		$this->render_number_field('button_size', 40, 96);
	}

	/**
	 * @return void
	 */
	public function render_button_size_mobile_field(): void
	{
		$this->render_number_field('button_size_mobile', 40, 96);
	}

	/**
	 * @return void
	 */
	public function render_position_bottom_field(): void
	{
		$this->render_number_field('position_bottom', 0, 400);
		echo '<p class="description">' . esc_html__(
			'Default 24 places the button near the corner. Increase if it collides with another floating control.',
			'whatsapp-button'
		) . '</p>';
	}

	/**
	 * @return void
	 */
	public function render_position_right_field(): void
	{
		$this->render_number_field('position_right', 0, 400);
	}

	/**
	 * @return void
	 */
	public function render_position_bottom_mobile_field(): void
	{
		$this->render_number_field('position_bottom_mobile', 0, 400);
	}

	/**
	 * @return void
	 */
	public function render_position_right_mobile_field(): void
	{
		$this->render_number_field('position_right_mobile', 0, 400);
	}

	/**
	 * @return void
	 */
	public function render_z_index_field(): void
	{
		$this->render_number_field('z_index', 1, 2147483647);
	}

	/**
	 * @return void
	 */
	public function render_button_color_field(): void
	{
		$this->render_color_field('button_color');
	}

	/**
	 * @return void
	 */
	public function render_icon_color_field(): void
	{
		$this->render_color_field('icon_color');
	}

	/**
	 * @return void
	 */
	public function render_exclude_pages_field(): void
	{
		$options = Whatsapp_Button::get_options();
		?>
		<input
			type="text"
			class="regular-text"
			name="<?php echo esc_attr(WHATSAPP_BUTTON_OPTION_KEY); ?>[exclude_pages]"
			value="<?php echo esc_attr((string) $options['exclude_pages']); ?>"
			placeholder="12, 45, 78"
		/>
		<p class="description">
			<?php esc_html_e(
				'Comma-separated WordPress page/post IDs where the button should stay hidden.',
				'whatsapp-button'
			); ?>
		</p>
		<?php
	}

	/**
	 * Renders a numeric option input.
	 *
	 * @param string $key Option key.
	 * @param int    $min Minimum.
	 * @param int    $max Maximum.
	 * @return void
	 */
	private function render_number_field(string $key, int $min, int $max): void
	{
		$options = Whatsapp_Button::get_options();
		$value   = isset($options[$key]) ? (int) $options[$key] : 0;
		?>
		<input
			type="number"
			class="small-text"
			name="<?php echo esc_attr(WHATSAPP_BUTTON_OPTION_KEY . '[' . $key . ']'); ?>"
			value="<?php echo esc_attr((string) $value); ?>"
			min="<?php echo esc_attr((string) $min); ?>"
			max="<?php echo esc_attr((string) $max); ?>"
			step="1"
		/>
		<?php
	}

	/**
	 * Renders a color option input.
	 *
	 * @param string $key Option key.
	 * @return void
	 */
	private function render_color_field(string $key): void
	{
		$options = Whatsapp_Button::get_options();
		$value   = isset($options[$key]) ? (string) $options[$key] : '#25d366';
		?>
		<div class="whatsapp-button-color-row">
			<input
				type="color"
				name="<?php echo esc_attr(WHATSAPP_BUTTON_OPTION_KEY . '[' . $key . ']'); ?>"
				value="<?php echo esc_attr($value); ?>"
			/>
			<code><?php echo esc_html($value); ?></code>
		</div>
		<?php
	}

	/**
	 * Adds a Settings link on the Plugins list row.
	 *
	 * @param array<string, string> $links Existing action links.
	 * @return array<string, string>
	 */
	public function add_settings_link(array $links): array
	{
		$url = admin_url('options-general.php?page=' . self::PAGE_SLUG);
		$links['settings'] = sprintf(
			'<a href="%s">%s</a>',
			esc_url($url),
			esc_html__('Settings', 'whatsapp-button')
		);

		return $links;
	}
}
