<?php
/*
Plugin Name: WhatsApp Popup Chat
Plugin URI: https://example.com/
Description: Adds a customizable WhatsApp chat button with a popup. Integrates with WPBakery Page Builder.
Version: 1.0
Author: Antigravity
Author URI: https://example.com/
License: GPLv2 or later
Text Domain: whatsapp-popup-chat
*/

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

class WhatsApp_Popup_Chat
{

	public function __construct()
	{
		add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
		add_shortcode('whatsapp_popup', array($this, 'render_shortcode'));
		add_action('vc_before_init', array($this, 'vc_integration'));
	}

	public function enqueue_assets()
	{
		wp_enqueue_style('whatsapp-popup-style', plugins_url('assets/style.css', __FILE__), array(), '1.1');
		wp_enqueue_script('whatsapp-popup-script', plugins_url('assets/script.js', __FILE__), array('jquery'), '1.1', true);
	}

	public function render_shortcode($atts)
	{
		$atts = shortcode_atts(array(
			'phone_number' => '',
			'button_text' => 'Chat with us',
			'popup_title' => 'Start a Conversation',
			'popup_message' => 'Hello! How can we help you?',
			'prefilled_message' => 'I would like more information.',
			'button_color' => '#25D366',
			'text_color' => '#FFFFFF',
		), $atts, 'whatsapp_popup');

		ob_start();
		$button_style = "background-color: " . esc_attr($atts['button_color']) . "; color: " . esc_attr($atts['text_color']) . ";";
		?>
		<div class="whatsapp-popup-wrapper">
			<button class="whatsapp-popup-btn whatsapp-popup-trigger" style="<?php echo $button_style; ?>">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg"
					style="margin-right:8px;">
					<path
						d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.008-.57-.008-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
				</svg>
				<?php echo esc_html($atts['button_text']); ?>
			</button>

			<div class="whatsapp-popup-window">
				<div class="whatsapp-popup-header">
					<h4><?php echo esc_html($atts['popup_title']); ?></h4>
					<span class="whatsapp-popup-close">&times;</span>
				</div>
				<div class="whatsapp-popup-body">
					<div class="whatsapp-message-bubble incoming">
						<?php echo esc_html($atts['popup_message']); ?>
					</div>
				</div>
				<div class="whatsapp-popup-footer">
					<a href="https://wa.me/<?php echo esc_attr($atts['phone_number']); ?>?text=<?php echo urlencode($atts['prefilled_message']); ?>"
						target="_blank" class="whatsapp-start-chat-btn">
						Start Chat <svg style="vertical-align: middle; margin-left: 5px;" width="16" height="16"
							fill="currentColor" viewBox="0 0 16 16">
							<path
								d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z" />
						</svg>
					</a>
				</div>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}

	public function vc_integration()
	{
		if (function_exists('vc_map')) {
			vc_map(array(
				'name' => __('WhatsApp Popup', 'whatsapp-popup-chat'),
				'base' => 'whatsapp_popup',
				'category' => __('Social', 'whatsapp-popup-chat'),
				'icon' => 'icon-wpb-whatsapp', // You might want to use a custom icon here
				'params' => array(
					array(
						'type' => 'textfield',
						'heading' => __('Phone Number', 'whatsapp-popup-chat'),
						'param_name' => 'phone_number',
						'description' => __('Enter phone number with country code (e.g., 391234567890).', 'whatsapp-popup-chat'),
						'admin_label' => true,
					),
					array(
						'type' => 'textfield',
						'heading' => __('Button Text', 'whatsapp-popup-chat'),
						'param_name' => 'button_text',
						'value' => __('Chat with us', 'whatsapp-popup-chat'),
						'description' => __('Text to display on the button.', 'whatsapp-popup-chat'),
					),
					array(
						'type' => 'colorpicker',
						'heading' => __('Button Color', 'whatsapp-popup-chat'),
						'param_name' => 'button_color',
						'value' => '#25D366',
						'description' => __('Background color of the button.', 'whatsapp-popup-chat'),
					),
					array(
						'type' => 'colorpicker',
						'heading' => __('Text Color', 'whatsapp-popup-chat'),
						'param_name' => 'text_color',
						'value' => '#FFFFFF',
						'description' => __('Text color of the button.', 'whatsapp-popup-chat'),
					),
					array(
						'type' => 'textfield',
						'heading' => __('Popup Title', 'whatsapp-popup-chat'),
						'param_name' => 'popup_title',
						'value' => __('Start a Conversation', 'whatsapp-popup-chat'),
					),
					array(
						'type' => 'textarea',
						'heading' => __('Popup Welcome Message', 'whatsapp-popup-chat'),
						'param_name' => 'popup_message',
						'value' => __('Hello! How can we help you?', 'whatsapp-popup-chat'),
					),
					array(
						'type' => 'textarea',
						'heading' => __('Prefilled User Message', 'whatsapp-popup-chat'),
						'param_name' => 'prefilled_message',
						'value' => __('I would like more information.', 'whatsapp-popup-chat'),
						'description' => __('Message that will be prefilled in the user\'s WhatsApp.', 'whatsapp-popup-chat'),
					),
				),
			));
		}
	}
}

new WhatsApp_Popup_Chat();
