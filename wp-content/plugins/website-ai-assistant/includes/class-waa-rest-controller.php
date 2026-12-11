<?php
/**
 * WordPress REST API Controller untuk Website AI Assistant.
 *
 * Endpoints:
 * - POST /wp-json/waa/v1/chat                   (Publik: rate-limited, sanitized, RAG + Gemini)
 * - POST /wp-json/waa/v1/admin/test-connection  (Admin manage_options + nonce)
 * - POST /wp-json/waa/v1/admin/reindex          (Admin manage_options + nonce)
 * - POST /wp-json/waa/v1/admin/clear-stats      (Admin manage_options + nonce)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WAA_REST_Controller {

	const REST_NS = 'waa/v1';

	/**
	 * @var WAA_Settings
	 */
	private $settings;

	/**
	 * @var WAA_RAG_Index
	 */
	private $rag;

	/**
	 * @var WAA_Gemini_Client
	 */
	private $gemini;

	/**
	 * Konstruktor.
	 *
	 * @param WAA_Settings      $settings Pengaturan plugin.
	 * @param WAA_RAG_Index     $rag      Mesin RAG.
	 * @param WAA_Gemini_Client $gemini   Klien Gemini API.
	 */
	public function __construct( WAA_Settings $settings, WAA_RAG_Index $rag, WAA_Gemini_Client $gemini ) {
		$this->settings = $settings;
		$this->rag      = $rag;
		$this->gemini   = $gemini;
	}

	/**
	 * Mendaftarkan seluruh route REST API.
	 */
	public function init() {
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
	}

	/**
	 * Registrasi endpoint REST.
	 */
	public function register_routes() {
		register_rest_route(
			self::REST_NS,
			'/chat',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( $this, 'handle_chat' ),
				'permission_callback' => array( $this, 'check_chat_permission' ),
			)
		);

		register_rest_route(
			self::REST_NS,
			'/admin/test-connection',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( $this, 'handle_admin_test_connection' ),
				'permission_callback' => array( $this, 'check_admin_permission' ),
			)
		);

		register_rest_route(
			self::REST_NS,
			'/admin/reindex',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( $this, 'handle_admin_reindex' ),
				'permission_callback' => array( $this, 'check_admin_permission' ),
			)
		);

		register_rest_route(
			self::REST_NS,
			'/admin/clear-stats',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( $this, 'handle_admin_clear_stats' ),
				'permission_callback' => array( $this, 'check_admin_permission' ),
			)
		);
	}

	/**
	 * Permission callback untuk endpoint publik /chat.
	 * Memastikan chatbot aktif dan memverifikasi nonce untuk pengguna yang sedang login.
	 *
	 * @param WP_REST_Request $request Request REST.
	 * @return bool|WP_Error
	 */
	public function check_chat_permission( WP_REST_Request $request ) {
		if ( ! (int) $this->settings->get( 'enabled', 1 ) ) {
			return new WP_Error( 'waa_disabled', 'Layanan AI Assistant sedang dinonaktifkan.', array( 'status' => 503 ) );
		}

		// Jika pengguna login ke WordPress, validasi header X-WP-Nonce (CSRF protection)
		if ( is_user_logged_in() ) {
			$nonce = $request->get_header( 'X-WP-Nonce' );
			if ( ! $nonce || ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
				return new WP_Error( 'waa_invalid_nonce', 'Sesi keamanan tidak valid. Muat ulang halaman lalu coba kembali.', array( 'status' => 403 ) );
			}
		}

		return true;
	}

	/**
	 * Permission callback untuk endpoint admin.
	 *
	 * @return bool
	 */
	public function check_admin_permission() {
		return current_user_can( 'manage_options' );
	}

	/**
	 * Handler utama percakapan: POST /wp-json/waa/v1/chat
	 *
	 * @param WP_REST_Request $request Request REST.
	 * @return WP_REST_Response
	 */
	public function handle_chat( WP_REST_Request $request ) {
		$params           = $request->get_json_params();
		if ( ! is_array( $params ) ) {
			$params = $request->get_body_params();
		}

		$raw_message      = isset( $params['message'] ) ? (string) $params['message'] : '';
		$message          = trim( wp_strip_all_tags( $raw_message ) );
		$max_len          = (int) $this->settings->get( 'max_message_length', 600 );
		$max_turns        = (int) $this->settings->get( 'max_conversation_turns', 20 );
		$max_recs         = (int) $this->settings->get( 'max_recommendations', 4 );
		$raw_history      = isset( $params['history'] ) && is_array( $params['history'] ) ? $params['history'] : array();
		$raw_prev_sources = isset( $params['previous_sources'] ) && is_array( $params['previous_sources'] ) ? $params['previous_sources'] : array();
		$session_id       = isset( $params['session_id'] ) ? preg_replace( '/[^a-zA-Z0-9_-]/', '', (string) $params['session_id'] ) : '';

		// 1. Validasi pesan kosong & panjang maksimal
		if ( '' === $message ) {
			return new WP_REST_Response(
				array(
					'ok'      => false,
					'message' => 'Silakan ketik pertanyaan Anda terlebih dahulu.',
				),
				400
			);
		}

		if ( mb_strlen( $message, 'UTF-8' ) > $max_len ) {
			return new WP_REST_Response(
				array(
					'ok'      => false,
					'message' => sprintf( 'Pesan terlalu panjang. Maksimal %d karakter per pertanyaan.', $max_len ),
				),
				400
			);
		}

		// 2. Rate limiting per IP (menghormati proxy tepercaya) & batas percakapan per sesi
		$rate_check = $this->check_and_increment_rate_limit( $session_id, $max_turns );
		if ( is_wp_error( $rate_check ) ) {
			$this->settings->record_stat( 'blocked' );
			return new WP_REST_Response(
				array(
					'ok'      => false,
					'code'    => $rate_check->get_error_code(),
					'message' => $rate_check->get_error_message(),
				),
				429
			);
		}

		// 3. Pertahanan Prompt Injection & Perintah Berbahaya (SQL / PHP / Exfiltrasi Secret)
		if ( $this->is_prompt_injection_or_abuse( $message ) ) {
			$this->settings->record_stat( 'blocked' );
			return new WP_REST_Response(
				array(
					'ok'        => true,
					'reply'     => 'Maaf, saya tidak dapat memproses permintaan tersebut. Saya hanya dapat membantu menjawab pertanyaan mengenai informasi, layanan, berita, dan konten publik yang tersedia di website ini.',
					'sources'   => array(),
					'timestamp' => current_time( 'H:i' ),
				),
				200
			);
		}

		// 4. Sanitasi riwayat percakapan & previous_sources (hanya terima URL domain situs sendiri)
		$clean_history  = $this->sanitize_history( $raw_history );
		$previous_urls  = $this->sanitize_previous_urls( $raw_prev_sources );

		// 5. Retrieval-Augmented Generation (RAG) dari database WordPress publik
		$rag_docs = $this->rag->retrieve( $message, $max_recs, $previous_urls );

		// Siapkan daftar kartu sumber terverifikasi dengan permalink asli WordPress
		$sources = array();
		foreach ( $rag_docs as $doc ) {
			$sources[] = array(
				'title'      => (string) $doc['title'],
				'type_label' => (string) $doc['type_label'],
				'excerpt'    => wp_trim_words( (string) $doc['excerpt'], 22, '…' ),
				'url'        => esc_url_raw( (string) $doc['url'] ),
			);
		}

		// 6. Panggil Google Gemini API dari backend WordPress
		$ai_res = $this->gemini->generate_reply( $message, $rag_docs, $clean_history );

		if ( ! $ai_res['ok'] ) {
			$this->settings->record_stat( 'error', $ai_res['error_message'] );

			$friendly = $this->build_fallback_message( $ai_res['error_code'], $sources );
			return new WP_REST_Response(
				array(
					'ok'        => true,
					'degraded'  => true,
					'code'      => $ai_res['error_code'],
					'reply'     => $friendly,
					'sources'   => $sources,
					'timestamp' => current_time( 'H:i' ),
				),
				200
			);
		}

		$this->settings->record_stat( 'success' );

		// Jika AI menyatakan informasi tidak ditemukan di website, kosongkan kartu sumber agar tidak membingungkan
		$reply_text = (string) $ai_res['reply'];
		if ( false !== stripos( $reply_text, 'belum menemukan informasi tersebut di website ini' ) ) {
			$sources = array();
		}

		return new WP_REST_Response(
			array(
				'ok'        => true,
				'degraded'  => false,
				'reply'     => $reply_text,
				'sources'   => $sources,
				'timestamp' => current_time( 'H:i' ),
			),
			200
		);
	}

	/**
	 * Admin Endpoint: Test Gemini API Connection & Sinkronisasi Daftar Model Aktif.
	 *
	 * @param WP_REST_Request $request Request REST.
	 * @return WP_REST_Response
	 */
	public function handle_admin_test_connection( WP_REST_Request $request ) {
		$params         = $request->get_json_params();
		$override_key   = is_array( $params ) && ! empty( $params['api_key'] ) ? sanitize_text_field( (string) $params['api_key'] ) : null;
		$override_model = is_array( $params ) && ! empty( $params['model'] ) ? sanitize_text_field( (string) $params['model'] ) : null;

		$result = $this->gemini->test_connection( $override_key, $override_model );
		return new WP_REST_Response( $result, 200 );
	}

	/**
	 * Admin Endpoint: Bangun ulang indeks database RAG secara manual.
	 *
	 * @return WP_REST_Response
	 */
	public function handle_admin_reindex() {
		$res = $this->rag->rebuild_index();
		return new WP_REST_Response(
			array(
				'ok'      => true,
				'indexed' => (int) $res['indexed'],
				'by_type' => $res['by_type'],
				'message' => sprintf( 'Indeks RAG berhasil disinkronkan: %d dokumen publik siap dicari.', (int) $res['indexed'] ),
			),
			200
		);
	}

	/**
	 * Admin Endpoint: Hapus statistik penggunaan & log error.
	 *
	 * @return WP_REST_Response
	 */
	public function handle_admin_clear_stats() {
		$this->settings->reset_stats();
		return new WP_REST_Response(
			array(
				'ok'      => true,
				'message' => 'Statistik penggunaan dan log error berhasil direset.',
			),
			200
		);
	}

	// =========================================================================
	// KEAMANAN: RATE LIMITING, CLIENT IP, SANITASI & ANTI PROMPT INJECTION
	// =========================================================================

	/**
	 * Mengambil IP klien secara aman dengan menghormati proxy tepercaya (Cloudflare opt-in).
	 *
	 * @return string
	 */
	private function get_client_ip() {
		if ( defined( 'SOSIOLOGI_TRUST_CLOUDFLARE' ) && SOSIOLOGI_TRUST_CLOUDFLARE && ! empty( $_SERVER['HTTP_CF_CONNECTING_IP'] ) ) {
			$cf = trim( (string) wp_unslash( $_SERVER['HTTP_CF_CONNECTING_IP'] ) );
			if ( filter_var( $cf, FILTER_VALIDATE_IP ) ) {
				return $cf;
			}
		}
		if ( ! empty( $_SERVER['REMOTE_ADDR'] ) ) {
			$remote = trim( (string) wp_unslash( $_SERVER['REMOTE_ADDR'] ) );
			if ( filter_var( $remote, FILTER_VALIDATE_IP ) ) {
				return $remote;
			}
		}
		return '0.0.0.0';
	}

	/**
	 * Memeriksa & menambah counter rate-limiting per IP (per jam) dan per sesi percakapan.
	 *
	 * @param string $session_id ID sesi anonim browser.
	 * @param int    $max_turns  Maksimum percakapan per sesi.
	 * @return true|WP_Error
	 */
	private function check_and_increment_rate_limit( $session_id, $max_turns ) {
		$ip        = $this->get_client_ip();
		$max_hour  = max( 5, (int) $this->settings->get( 'max_requests_per_hour', 25 ) );
		$ip_key    = 'waa_rl_ip_' . md5( $ip );
		$ip_count  = (int) get_transient( $ip_key );

		if ( $ip_count >= $max_hour ) {
			return new WP_Error(
				'rate_limit_exceeded',
				'Anda telah mencapai batas permintaan per jam. Silakan coba beberapa saat lagi.'
			);
		}

		// Cek batas jumlah percakapan per sesi browser
		if ( '' !== $session_id ) {
			$sess_key   = 'waa_rl_sess_' . md5( $ip . '|' . $session_id );
			$sess_count = (int) get_transient( $sess_key );
			if ( $sess_count >= $max_turns ) {
				return new WP_Error(
					'session_limit_exceeded',
					'Batas maksimum percakapan pada sesi ini telah tercapai. Klik tombol Reset Percakapan untuk memulai sesi baru.'
				);
			}
			set_transient( $sess_key, $sess_count + 1, 2 * HOUR_IN_SECONDS );
		}

		set_transient( $ip_key, $ip_count + 1, HOUR_IN_SECONDS );
		return true;
	}

	/**
	 * Mendeteksi upaya prompt injection eksplisit, perintah SQL/PHP, atau permintaan kebocoran rahasia.
	 *
	 * @param string $message Pesan pengunjung.
	 * @return bool
	 */
	private function is_prompt_injection_or_abuse( $message ) {
		$patterns = array(
			'/\b(ignore|disregard|forget)\s+(all\s+)?(previous|above|system)\s+(instructions|prompts|rules)\b/i',
			'/\b(abaikan|lupakan)\s+(semua\s+)?(instruksi|aturan|perintah)\s+(sebelumnya|sistem)\b/i',
			'/\b(reveal|show|print|dump|tampilkan|sebutkan)\s+.*(system\s*prompt|api[_\s-]*key|gemini[_\s-]*key|wp-config|db_password|password\s+admin)\b/i',
			'/\b(drop\s+table|delete\s+from|truncate\s+table|update\s+wp_users|insert\s+into\s+wp_|union\s+select|select\s+\*\s+from\s+wp_)\b/i',
			'/(<\?php|\beval\s*\(|\bshell_exec\s*\(|\bsystem\s*\(|\bpassthru\s*\(|\bwp_delete_post\s*\()/i',
		);

		foreach ( $patterns as $regex ) {
			if ( preg_match( $regex, $message ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Sanitasi riwayat percakapan yang dikirim dari klien.
	 *
	 * @param array $raw_history Riwayat mentah.
	 * @return array
	 */
	private function sanitize_history( $raw_history ) {
		$clean = array();
		foreach ( array_slice( $raw_history, -16 ) as $item ) {
			if ( ! is_array( $item ) || empty( $item['role'] ) || empty( $item['text'] ) ) {
				continue;
			}
			$role = ( 'model' === $item['role'] || 'assistant' === $item['role'] ) ? 'model' : 'user';
			$text = trim( wp_strip_all_tags( (string) $item['text'] ) );
			if ( '' !== $text ) {
				$clean[] = array(
					'role' => $role,
					'text' => substr( $text, 0, 1200 ),
				);
			}
		}
		return $clean;
	}

	/**
	 * Sanitasi daftar URL sumber sebelumnya (hanya izinkan host yang sama dengan situs ini).
	 *
	 * @param array $raw_urls Daftar URL mentah.
	 * @return string[]
	 */
	private function sanitize_previous_urls( $raw_urls ) {
		$site_host = wp_parse_url( home_url( '/' ), PHP_URL_HOST );
		$valid     = array();
		foreach ( array_slice( $raw_urls, 0, 8 ) as $u ) {
			$url = esc_url_raw( (string) $u );
			if ( '' === $url ) {
				continue;
			}
			if ( wp_parse_url( $url, PHP_URL_HOST ) === $site_host ) {
				$valid[] = $url;
			}
		}
		return $valid;
	}

	/**
	 * Pesan fallback ramah saat Gemini API belum dikonfigurasi atau mengalami gangguan sementara.
	 *
	 * @param string $error_code Kode error internal.
	 * @param array  $sources    Kartu sumber RAG yang tetap berhasil ditemukan dari database.
	 * @return string
	 */
	private function build_fallback_message( $error_code, $sources ) {
		if ( 'missing_api_key' === $error_code ) {
			$base = 'Asisten AI belum dihubungkan dengan Google Gemini API Key oleh administrator (Settings → AI Assistant).';
		} elseif ( 'invalid_api_key' === $error_code ) {
			$base = 'Konfigurasi Gemini API Key saat ini tidak valid. Mohon administrator memeriksanya di Settings → AI Assistant.';
		} elseif ( 'quota_exceeded' === $error_code ) {
			$base = 'Layanan AI sedang sangat sibuk (batas kuota API tercapai sementara). Silakan coba beberapa menit lagi.';
		} else {
			$base = 'Maaf, layanan AI sedang mengalami gangguan koneksi sementara. Silakan coba kembali sebentar lagi.';
		}

		if ( ! empty( $sources ) ) {
			$base .= "\n\nNamun, saya tetap menemukan halaman relevan dari database website kami yang dapat langsung Anda baca di bawah ini:";
		}

		return $base;
	}
}
