<?php
/**
 * Plugin Name:       Website AI Assistant
 * Plugin URI:        https://untad.ac.id/
 * Description:       Asisten virtual AI interaktif bergaya WhatsApp Chat berbasis Google Gemini API dengan Retrieval-Augmented Generation (RAG) otomatis dari database WordPress.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Tim Pengembang Web Prodi Sosiologi FISIP UNTAD
 * License:           GPL-2.0-or-later
 * Text Domain:       website-ai-assistant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WAA_VERSION', '1.0.0' );
define( 'WAA_PLUGIN_FILE', __FILE__ );
define( 'WAA_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'WAA_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'WAA_DB_VERSION', '1.0.0' );

require_once WAA_PLUGIN_DIR . 'includes/class-waa-settings.php';
require_once WAA_PLUGIN_DIR . 'includes/class-waa-rag-index.php';
require_once WAA_PLUGIN_DIR . 'includes/class-waa-gemini-client.php';
require_once WAA_PLUGIN_DIR . 'includes/class-waa-rest-controller.php';
require_once WAA_PLUGIN_DIR . 'includes/class-waa-frontend.php';

/**
 * Inisialisasi seluruh modul plugin Website AI Assistant.
 */
final class WAA_Plugin {

	/**
	 * Instance tunggal plugin.
	 *
	 * @var WAA_Plugin|null
	 */
	private static $instance = null;

	/**
	 * @var WAA_Settings
	 */
	public $settings;

	/**
	 * @var WAA_RAG_Index
	 */
	public $rag;

	/**
	 * @var WAA_Gemini_Client
	 */
	public $gemini;

	/**
	 * @var WAA_REST_Controller
	 */
	public $rest;

	/**
	 * @var WAA_Frontend
	 */
	public $frontend;

	/**
	 * Mengambil instance singleton.
	 *
	 * @return WAA_Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Konstruktor.
	 */
	private function __construct() {
		$this->settings = new WAA_Settings();
		$this->rag      = new WAA_RAG_Index();
		$this->gemini   = new WAA_Gemini_Client( $this->settings );
		$this->rest     = new WAA_REST_Controller( $this->settings, $this->rag, $this->gemini );
		$this->frontend = new WAA_Frontend( $this->settings );

		$this->settings->init();
		$this->rag->init();
		$this->rest->init();
		$this->frontend->init();

		add_filter( 'plugin_action_links_' . plugin_basename( WAA_PLUGIN_FILE ), array( $this, 'add_action_links' ) );
	}

	/**
	 * Menambahkan tautan cepat ke halaman Settings -> AI Assistant di daftar plugin.
	 *
	 * @param array $links Daftar tautan aksi plugin.
	 * @return array
	 */
	public function add_action_links( $links ) {
		$settings_link = '<a href="' . esc_url( admin_url( 'options-general.php?page=waa-ai-assistant' ) ) . '">'
			. esc_html__( 'Pengaturan', 'website-ai-assistant' ) . '</a>';
		array_unshift( $links, $settings_link );
		return $links;
	}

	/**
	 * Callback aktivasi plugin: membuat tabel indeks RAG, opsi default, dan sinkronisasi awal.
	 */
	public static function activate() {
		$settings = new WAA_Settings();
		$settings->ensure_defaults();

		$rag = new WAA_RAG_Index();
		$rag->create_table();
		$rag->rebuild_index();
	}

	/**
	 * Callback deaktivasi plugin: membersihkan cache transient sementara.
	 */
	public static function deactivate() {
		global $wpdb;
		$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_waa_%' OR option_name LIKE '_transient_timeout_waa_%'" );
	}
}

register_activation_hook( WAA_PLUGIN_FILE, array( 'WAA_Plugin', 'activate' ) );
register_deactivation_hook( WAA_PLUGIN_FILE, array( 'WAA_Plugin', 'deactivate' ) );

add_action(
	'plugins_loaded',
	function () {
		WAA_Plugin::instance();
	}
);
