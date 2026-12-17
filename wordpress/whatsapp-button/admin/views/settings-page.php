<?php
/**
 * Admin settings page template.
 *
 * @package Whatsapp_Button
 * @license GPL-3.0-or-later
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}
?>
<div class="wrap whatsapp-button-admin">
	<h1><?php echo esc_html(get_admin_page_title()); ?></h1>

	<?php settings_errors(WHATSAPP_BUTTON_OPTION_KEY); ?>

	<form action="options.php" method="post">
		<?php
		settings_fields('whatsapp_button_settings_group');
		do_settings_sections('whatsapp-button');
		submit_button(__('Save settings', 'whatsapp-button'));
		?>
	</form>

	<div class="whatsapp-button-help">
		<strong><?php esc_html_e('Tip', 'whatsapp-button'); ?>:</strong>
		<?php esc_html_e(
			'The dark square with an up arrow next to the button usually comes from the theme “scroll to top” control — it is not part of this plugin. Lower the WhatsApp button (small Bottom offset) or raise Bottom offset so the two controls no longer overlap.',
			'whatsapp-button'
		); ?>
	</div>
</div>
