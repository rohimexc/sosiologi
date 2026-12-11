<?php
/**
 * Integrasi Frontend Lazy-Loaded Chatbot AI Assistant pada tombol WhatsApp eksisting.
 *
 * - Tidak mengedit theme induk secara langsung.
 * - Tidak pernah mengirim Gemini API Key ke HTML maupun JavaScript publik.
 * - Tidak melakukan request ke Gemini saat halaman dibuka (request hanya terjadi saat pengunjung mengirim pesan).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WAA_Frontend {

	/**
	 * @var WAA_Settings
	 */
	private $settings;

	/**
	 * Konstruktor.
	 *
	 * @param WAA_Settings $settings Instance pengaturan plugin.
	 */
	public function __construct( WAA_Settings $settings ) {
		$this->settings = $settings;
	}

	/**
	 * Mendaftarkan hook enqueue frontend.
	 */
	public function init() {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ), 30 );
	}

	/**
	 * Memuat CSS & JS ringan (deferred) pada halaman publik ketika chatbot aktif.
	 */
	public function enqueue_assets() {
		if ( is_admin() ) {
			return;
		}
		if ( ! (int) $this->settings->get( 'enabled', 1 ) ) {
			return;
		}

		$css_file = WAA_PLUGIN_DIR . 'assets/css/waa-chat.css';
		$js_file  = WAA_PLUGIN_DIR . 'assets/js/waa-chat.js';

		wp_enqueue_style(
			'waa-chat-css',
			WAA_PLUGIN_URL . 'assets/css/waa-chat.css',
			array(),
			file_exists( $css_file ) ? (string) filemtime( $css_file ) : WAA_VERSION
		);

		wp_enqueue_script(
			'waa-chat-js',
			WAA_PLUGIN_URL . 'assets/js/waa-chat.js',
			array(),
			file_exists( $js_file ) ? (string) filemtime( $js_file ) : WAA_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		// HANYA kirim konfigurasi UI publik (TIDAK PERNAH menyertakan API Key atau data sensitif!)
		wp_localize_script(
			'waa-chat-js',
			'WAAChatConfig',
			array(
				'endpoint'       => esc_url_raw( rest_url( 'waa/v1/chat' ) ),
				'nonce'          => is_user_logged_in() ? wp_create_nonce( 'wp_rest' ) : '',
				'botName'        => (string) $this->settings->get( 'bot_name', 'AI Assistant' ),
				'botSubtitle'    => (string) $this->settings->get( 'bot_subtitle', 'Online • Asisten Virtual Website' ),
				'welcomeMessage' => (string) $this->settings->get( 'welcome_message', '' ),
				'quickQuestions' => array_values( (array) $this->settings->get( 'quick_questions', array() ) ),
				'maxLength'      => (int) $this->settings->get( 'max_message_length', 600 ),
				'maxTurns'       => (int) $this->settings->get( 'max_conversation_turns', 20 ),
				'contextTurns'   => (int) $this->settings->get( 'context_turns', 6 ),
				'siteName'       => get_bloginfo( 'name' ) ?: 'Website',
			)
		);
	}
}
