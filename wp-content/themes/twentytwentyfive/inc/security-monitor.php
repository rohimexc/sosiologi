<?php
/**
 * Sosiologi FISIP UNTAD — Automated Integrity Monitoring & Security Center UI
 *
 * Mencakup:
 * 1. SHA-256 File Integrity Baseline (Core Root, Config, .htaccess, robots.txt, Theme PHP)
 * 2. Automated Anti-JUDOL, Uploads Webshell, Admin & Homepage Tamper Scanner (WP-Cron + On-Demand)
 * 3. Dasbor Portal Sosiologi > Keamanan & Audit (2FA Setup, Live Scan, Admin Audit, Event Logs)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// =========================================================================
// 1. FILE INTEGRITY BASELINE & AUTOMATED SCANNER
// =========================================================================

/**
 * Daftar file PHP standar WordPress di direktori root (untuk deteksi file PHP asing).
 *
 * @return string[]
 */
function sosiologi_get_allowed_root_php_files() {
	return array(
		'index.php',
		'wp-activate.php',
		'wp-blog-header.php',
		'wp-comments-post.php',
		'wp-config-sample.php',
		'wp-config.php',
		'wp-cron.php',
		'wp-links-opml.php',
		'wp-load.php',
		'wp-login.php',
		'wp-mail.php',
		'wp-settings.php',
		'wp-signup.php',
		'wp-trackback.php',
		'xmlrpc.php',
	);
}

/**
 * Mengumpulkan peta hash SHA-256 untuk file konfigurasi, core root, dan seluruh file PHP tema aktif.
 *
 * @return array<string, string>
 */
function sosiologi_collect_integrity_hashes() {
	$hashes = array();
	$root   = untrailingslashit( ABSPATH );

	$watched_root_files = array(
		'index.php',
		'wp-config.php',
		'.htaccess',
		'robots.txt',
		'wp-blog-header.php',
		'wp-load.php',
		'wp-login.php',
		'wp-settings.php',
		'wp-content/uploads/.htaccess',
	);

	foreach ( $watched_root_files as $rel ) {
		$full = $root . '/' . $rel;
		if ( is_file( $full ) && is_readable( $full ) ) {
			$hashes[ $rel ] = hash_file( 'sha256', $full );
		}
	}

	$theme_dir = untrailingslashit( get_template_directory() );
	if ( is_dir( $theme_dir ) ) {
		$iter = new RecursiveIteratorIterator(
			new RecursiveDirectoryIterator( $theme_dir, FilesystemIterator::SKIP_DOTS )
		);
		foreach ( $iter as $fileinfo ) {
			if ( ! $fileinfo->isFile() ) {
				continue;
			}
			$ext = strtolower( $fileinfo->getExtension() );
			if ( 'php' !== $ext ) {
				continue;
			}
			$abs = str_replace( '\\', '/', $fileinfo->getPathname() );
			$rel = ltrim( str_replace( str_replace( '\\', '/', $root ), '', $abs ), '/' );
			$hashes[ $rel ] = hash_file( 'sha256', $fileinfo->getPathname() );
		}
	}

	ksort( $hashes );
	return $hashes;
}

/**
 * Mengambil daftar ID akun Administrator saat ini (terurut).
 *
 * @return int[]
 */
function sosiologi_get_current_admin_ids() {
	$admins = get_users(
		array(
			'role'   => 'administrator',
			'fields' => 'ID',
		)
	);
	$ids = array_map( 'intval', (array) $admins );
	sort( $ids );
	return $ids;
}

/**
 * Membuat atau memperbarui baseline integritas (SHA-256 file, daftar admin, konfigurasi homepage).
 *
 * @return array
 */
function sosiologi_build_integrity_baseline() {
	$baseline = array(
		'created_at' => current_time( 'Y-m-d H:i:s' ),
		'files'      => sosiologi_collect_integrity_hashes(),
		'admin_ids'  => sosiologi_get_current_admin_ids(),
		'homepage'   => array(
			'show_on_front' => (string) get_option( 'show_on_front', '' ),
			'page_on_front' => (string) get_option( 'page_on_front', '' ),
			'siteurl'       => (string) get_option( 'siteurl', '' ),
			'home'          => (string) get_option( 'home', '' ),
		),
	);

	update_option( 'sosiologi_security_baseline', $baseline, false );
	return $baseline;
}

/**
 * Menjalankan pemindaian keamanan menyeluruh:
 * - Integritas file terhadap baseline SHA-256
 * - Deteksi file PHP asing di root & file eksekusi di wp-content/uploads
 * - Pemindaian database dari pola JUDOL, redirect, dan injeksi skrip
 * - Audit perubahan akun Administrator & homepage
 * - Audit robots.txt dan plugin berisiko tinggi
 *
 * @param bool $is_cron Apakah dipanggil dari WP-Cron.
 * @return array Hasil laporan pemindaian lengkap.
 */
function sosiologi_run_security_scan( $is_cron = false ) {
	global $wpdb;

	$baseline = get_option( 'sosiologi_security_baseline' );
	if ( ! is_array( $baseline ) || empty( $baseline['files'] ) ) {
		$baseline = sosiologi_build_integrity_baseline();
	}

	$anomalies = array();

	// 1. Cek perubahan / kehilangan / penambahan file terhadap baseline
	$current_hashes = sosiologi_collect_integrity_hashes();
	$base_files     = (array) $baseline['files'];

	$modified_files = array();
	$missing_files  = array();
	$added_files    = array();

	foreach ( $base_files as $rel => $expected_hash ) {
		if ( ! isset( $current_hashes[ $rel ] ) ) {
			$missing_files[] = $rel;
			$anomalies[]     = array(
				'severity' => 'high',
				'category' => 'file_missing',
				'detail'   => 'File terpantau hilang: ' . $rel,
			);
		} elseif ( ! hash_equals( $expected_hash, $current_hashes[ $rel ] ) ) {
			$modified_files[] = $rel;
			$anomalies[]      = array(
				'severity' => 'high',
				'category' => 'file_modified',
				'detail'   => 'Hash SHA-256 berubah pada file: ' . $rel,
			);
		}
	}

	foreach ( $current_hashes as $rel => $hash ) {
		if ( ! isset( $base_files[ $rel ] ) ) {
			$added_files[] = $rel;
			$anomalies[]   = array(
				'severity' => 'high',
				'category' => 'file_added',
				'detail'   => 'File PHP/konfigurasi baru terdeteksi: ' . $rel,
			);
		}
	}

	// 2. Deteksi file PHP asing di direktori root WordPress
	$allowed_root = sosiologi_get_allowed_root_php_files();
	$root_entries = @scandir( untrailingslashit( ABSPATH ) );
	$foreign_root = array();
	if ( is_array( $root_entries ) ) {
		foreach ( $root_entries as $entry ) {
			if ( '.' === $entry || '..' === $entry ) {
				continue;
			}
			$full = untrailingslashit( ABSPATH ) . '/' . $entry;
			if ( is_file( $full ) && preg_match( '/\.(?:php|phtml|phar|php[3-8])$/i', $entry ) ) {
				if ( ! in_array( $entry, $allowed_root, true ) ) {
					$foreign_root[] = $entry;
					$anomalies[]    = array(
						'severity' => 'critical',
						'category' => 'foreign_root_php',
						'detail'   => 'File PHP asing di root WordPress: ' . $entry,
					);
				}
			}
		}
	}

	// 3. Deteksi file skrip berbahaya di wp-content/uploads (kecuali index.php silence guard)
	$uploads_dir       = WP_CONTENT_DIR . '/uploads';
	$uploads_suspicious = array();
	if ( is_dir( $uploads_dir ) ) {
		$u_iter = new RecursiveIteratorIterator(
			new RecursiveDirectoryIterator( $uploads_dir, FilesystemIterator::SKIP_DOTS )
		);
		foreach ( $u_iter as $fi ) {
			if ( ! $fi->isFile() ) {
				continue;
			}
			$name = $fi->getFilename();
			if ( preg_match( '/\.(?:php|phtml|phar|php[3-8]|shtml|cgi|pl)$/i', $name ) ) {
				$rel = str_replace( '\\', '/', substr( $fi->getPathname(), strlen( $uploads_dir ) + 1 ) );
				// Izinkan index.php kosong penjaga direktori tepat di root uploads/
				if ( 'index.php' === $rel && $fi->getSize() <= 80 ) {
					$body = @file_get_contents( $fi->getPathname() );
					if ( is_string( $body ) && false !== strpos( $body, 'Silence is golden' ) && ! preg_match( '/eval|base64|exec|system|curl|file_get/i', $body ) ) {
						continue;
					}
				}
				$uploads_suspicious[] = 'wp-content/uploads/' . $rel;
				$anomalies[]          = array(
					'severity' => 'critical',
					'category' => 'uploads_webshell',
					'detail'   => 'File skrip berbahaya di direktori uploads: wp-content/uploads/' . $rel,
				);
			}
		}
	}

	// 4. Pemindaian database (posts, options, comments) dari pola JUDOL & injeksi skrip
	$db_judol_hits = 0;
	$judol_regex   = '(slot[[:space:]_-]*gacor|judi[[:space:]_-]*online|bandar[[:space:]_-]*togel|togel[[:space:]_-]*online|maxwin|sbobet|scatter[[:space:]_-]*hitam|mahjong[[:space:]_-]*ways|situs[[:space:]_-]*judi|agen[[:space:]_-]*slot|casino[[:space:]_-]*online|<script[^>]*>.*eval[(]|fromCharCode)';

	$bad_posts = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT ID, post_type, post_title FROM {$wpdb->posts} WHERE post_type != 'revision' AND (post_title REGEXP %s OR post_content REGEXP %s OR post_excerpt REGEXP %s) LIMIT 20",
			$judol_regex,
			$judol_regex,
			$judol_regex
		),
		ARRAY_A
	);
	if ( ! empty( $bad_posts ) ) {
		foreach ( $bad_posts as $bp ) {
			++$db_judol_hits;
			$anomalies[] = array(
				'severity' => 'critical',
				'category' => 'db_judol_post',
				'detail'   => sprintf( 'Konten mencurigakan pada %s #%d (%s).', $bp['post_type'], (int) $bp['ID'], wp_trim_words( (string) $bp['post_title'], 8 ) ),
			);
		}
	}

	$bad_opts = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT option_name FROM {$wpdb->options} WHERE option_name NOT LIKE 'sosiologi_security_%' AND option_name NOT LIKE '_transient_%' AND option_value REGEXP %s LIMIT 20",
			$judol_regex
		),
		ARRAY_A
	);
	if ( ! empty( $bad_opts ) ) {
		foreach ( $bad_opts as $bo ) {
			++$db_judol_hits;
			$anomalies[] = array(
				'severity' => 'critical',
				'category' => 'db_judol_option',
				'detail'   => 'Pola mencurigakan terdeteksi pada opsi database: ' . $bo['option_name'],
			);
		}
	}

	$bad_comments = (int) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT COUNT(*) FROM {$wpdb->comments} WHERE comment_content REGEXP %s",
			$judol_regex
		)
	);
	if ( $bad_comments > 0 ) {
		$db_judol_hits += $bad_comments;
		$anomalies[]    = array(
			'severity' => 'high',
			'category' => 'db_judol_comment',
			'detail'   => sprintf( 'Terdeteksi %d komentar mengandung pola JUDOL/skrip mencurigakan.', $bad_comments ),
		);
	}

	// 5. Audit akun Administrator baru yang belum tercatat di baseline
	$current_admins = sosiologi_get_current_admin_ids();
	$base_admins    = isset( $baseline['admin_ids'] ) ? (array) $baseline['admin_ids'] : array();
	$new_admins     = array_diff( $current_admins, $base_admins );
	foreach ( $new_admins as $aid ) {
		$u           = get_userdata( $aid );
		$anomalies[] = array(
			'severity' => 'critical',
			'category' => 'new_admin_detected',
			'detail'   => sprintf( 'Akun Administrator di luar baseline terdeteksi: %s (#%d).', $u ? $u->user_login : 'unknown', (int) $aid ),
		);
	}

	// 6. Audit perubahan homepage & URL situs
	$base_home = isset( $baseline['homepage'] ) ? (array) $baseline['homepage'] : array();
	foreach ( array( 'show_on_front', 'page_on_front', 'siteurl', 'home' ) as $opt_key ) {
		$curr_val = (string) get_option( $opt_key, '' );
		$exp_val  = isset( $base_home[ $opt_key ] ) ? (string) $base_home[ $opt_key ] : '';
		if ( $curr_val !== $exp_val ) {
			$anomalies[] = array(
				'severity' => 'high',
				'category' => 'homepage_drift',
				'detail'   => sprintf( 'Opsi "%s" berubah dari "%s" menjadi "%s".', $opt_key, $exp_val, $curr_val ),
			);
		}
	}

	// 7. Audit robots.txt dari injeksi spam JUDOL
	$robots_path = untrailingslashit( ABSPATH ) . '/robots.txt';
	if ( is_file( $robots_path ) && is_readable( $robots_path ) ) {
		$robots_body = (string) file_get_contents( $robots_path );
		if ( function_exists( 'sosiologi_detect_malicious_payload' ) ) {
			$r_check = sosiologi_detect_malicious_payload( $robots_body );
			if ( $r_check['matched'] ) {
				$anomalies[] = array(
					'severity' => 'critical',
					'category' => 'robots_tampered',
					'detail'   => 'File robots.txt terindikasi disisipi konten berbahaya: ' . $r_check['detail'],
				);
			}
		}
	}

	// 8. Hitung skor kesiapan keamanan (posture checklist)
	$active_plugins = (array) get_option( 'active_plugins', array() );
	$fma_active     = in_array( 'file-manager-advanced/file_manager_advanced.php', $active_plugins, true );

	$checks = array(
		'file_editor_disabled' => array(
			'label' => 'Editor File Theme/Plugin Dinonaktifkan (DISALLOW_FILE_EDIT)',
			'ok'    => defined( 'DISALLOW_FILE_EDIT' ) && DISALLOW_FILE_EDIT,
			'pts'   => 15,
		),
		'debug_hidden'         => array(
			'label' => 'Tampilan Error PHP Disembunyikan (WP_DEBUG_DISPLAY = false)',
			'ok'    => ! defined( 'WP_DEBUG_DISPLAY' ) || ! WP_DEBUG_DISPLAY,
			'pts'   => 10,
		),
		'uploads_protected'    => array(
			'label' => 'Proteksi Eksekusi PHP di Direktori Uploads (.htaccess)',
			'ok'    => is_file( WP_CONTENT_DIR . '/uploads/.htaccess' ),
			'pts'   => 15,
		),
		'file_manager_off'     => array(
			'label' => 'Plugin File Manager Browser Dinonaktifkan',
			'ok'    => ! $fma_active,
			'pts'   => 15,
		),
		'robots_present'       => array(
			'label' => 'File robots.txt Terpasang & Bersih',
			'ok'    => is_file( $robots_path ),
			'pts'   => 10,
		),
		'xmlrpc_disabled'      => array(
			'label' => 'XML-RPC Dinonaktifkan',
			'ok'    => ! apply_filters( 'xmlrpc_enabled', true ),
			'pts'   => 10,
		),
		'no_anomalies'         => array(
			'label' => 'Integritas File, Database & Anti-JUDOL Bersih (0 Anomali)',
			'ok'    => empty( $anomalies ),
			'pts'   => 25,
		),
	);

	$score = 0;
	foreach ( $checks as $c ) {
		if ( $c['ok'] ) {
			$score += $c['pts'];
		}
	}

	$report = array(
		'scanned_at'         => current_time( 'Y-m-d H:i:s' ),
		'source'             => $is_cron ? 'cron' : 'manual',
		'score'              => $score,
		'watched_file_count' => count( $current_hashes ),
		'modified_count'     => count( $modified_files ),
		'missing_count'      => count( $missing_files ),
		'added_count'        => count( $added_files ),
		'foreign_root_count' => count( $foreign_root ),
		'uploads_bad_count'  => count( $uploads_suspicious ),
		'db_judol_hits'      => $db_judol_hits,
		'anomalies'          => $anomalies,
		'checks'             => $checks,
	);

	update_option( 'sosiologi_security_last_scan', $report, false );

	if ( ! empty( $anomalies ) && function_exists( 'sosiologi_security_log' ) ) {
		sosiologi_security_log(
			'integrity_alert',
			'critical',
			sprintf( 'Pemindaian otomatis menemukan %d anomali keamanan. Segera periksa Dasbor Keamanan & Audit.', count( $anomalies ) ),
			array( 'count' => count( $anomalies ), 'first' => $anomalies[0]['detail'] ),
			true
		);
	}

	return $report;
}

/**
 * Daftarkan jadwal pemindaian otomatis WP-Cron (2x sehari).
 */
add_action(
	'init',
	function () {
		if ( ! wp_next_scheduled( 'sosiologi_security_monitor_cron' ) ) {
			wp_schedule_event( time() + 300, 'twicedaily', 'sosiologi_security_monitor_cron' );
		}
	}
);

add_action(
	'sosiologi_security_monitor_cron',
	function () {
		sosiologi_run_security_scan( true );
	}
);

// =========================================================================
// 2. ADMIN HANDLER & DASBOR KEAMANAN (PORTAL SOSIOLOGI > KEAMANAN & AUDIT)
// =========================================================================

/**
 * Memproses aksi POST pada halaman Keamanan & Audit.
 */
add_action(
	'admin_post_sosiologi_security_action',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Anda tidak memiliki izin untuk mengakses tindakan keamanan ini.', 'sosiologi' ), 403 );
		}
		check_admin_referer( 'sosiologi_security_nonce' );

		$act     = isset( $_POST['sec_action'] ) ? sanitize_key( wp_unslash( $_POST['sec_action'] ) ) : '';
		$user_id = get_current_user_id();
		$notice  = 'scan_ok';

		switch ( $act ) {
			case 'run_scan':
				sosiologi_run_security_scan( false );
				$notice = 'scan_ok';
				break;

			case 'reset_baseline':
				sosiologi_build_integrity_baseline();
				sosiologi_run_security_scan( false );
				if ( function_exists( 'sosiologi_security_log' ) ) {
					sosiologi_security_log( 'baseline_updated', 'info', 'Baseline integritas SHA-256 diperbarui oleh Administrator.' );
				}
				$notice = 'baseline_ok';
				break;

			case '2fa_init_setup':
				if ( function_exists( 'sosiologi_totp_generate_secret' ) ) {
					$secret = sosiologi_totp_generate_secret();
					update_user_meta( $user_id, '_sosiologi_2fa_pending_secret', $secret );
					$notice = '2fa_setup_ready';
				}
				break;

			case '2fa_enable':
				$pending = (string) get_user_meta( $user_id, '_sosiologi_2fa_pending_secret', true );
				$code    = isset( $_POST['totp_code'] ) ? sanitize_text_field( wp_unslash( $_POST['totp_code'] ) ) : '';
				if ( '' !== $pending && function_exists( 'sosiologi_totp_verify' ) && sosiologi_totp_verify( $user_id, $code, $pending ) ) {
					update_user_meta( $user_id, '_sosiologi_2fa_secret', $pending );
					update_user_meta( $user_id, '_sosiologi_2fa_enabled', '1' );
					delete_user_meta( $user_id, '_sosiologi_2fa_pending_secret' );
					$backup_codes = sosiologi_totp_generate_backup_codes( $user_id );
					set_transient( 'sosiologi_2fa_new_codes_' . $user_id, $backup_codes, 5 * MINUTE_IN_SECONDS );
					if ( function_exists( 'sosiologi_security_log' ) ) {
						sosiologi_security_log( '2fa_enabled', 'info', 'Autentikasi Dua Faktor (2FA TOTP) berhasil diaktifkan.' );
					}
					$notice = '2fa_enabled';
				} else {
					$notice = '2fa_invalid_code';
				}
				break;

			case '2fa_disable':
				delete_user_meta( $user_id, '_sosiologi_2fa_enabled' );
				delete_user_meta( $user_id, '_sosiologi_2fa_secret' );
				delete_user_meta( $user_id, '_sosiologi_2fa_pending_secret' );
				delete_user_meta( $user_id, '_sosiologi_2fa_backup_codes' );
				delete_user_meta( $user_id, '_sosiologi_2fa_last_step' );
				if ( function_exists( 'sosiologi_security_log' ) ) {
					sosiologi_security_log( '2fa_disabled', 'high', 'Autentikasi Dua Faktor (2FA) dinonaktifkan oleh pengguna.', array( 'user_id' => $user_id ), true );
				}
				$notice = '2fa_disabled';
				break;

			case 'clear_lockouts':
				global $wpdb;
				$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_sosiologi_login_state_%' OR option_name LIKE '_transient_timeout_sosiologi_login_state_%'" );
				if ( function_exists( 'sosiologi_security_log' ) ) {
					sosiologi_security_log( 'lockout_cleared', 'info', 'Seluruh lockout IP login berhasil direset oleh Administrator.' );
				}
				$notice = 'lockout_cleared';
				break;
		}

		wp_safe_redirect( add_query_arg( array( 'page' => 'portal-sosiologi-security', 'sec_msg' => $notice ), admin_url( 'admin.php' ) ) );
		exit;
	}
);

/**
 * Merender halaman Portal Sosiologi > Keamanan & Audit.
 */
function sosiologi_render_portal_security_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Akses ditolak.', 'sosiologi' ), 403 );
	}

	$report = get_option( 'sosiologi_security_last_scan' );
	if ( ! is_array( $report ) || empty( $report['scanned_at'] ) ) {
		$report = sosiologi_run_security_scan( false );
	}

	$baseline      = get_option( 'sosiologi_security_baseline', array() );
	$current_user  = wp_get_current_user();
	$user_id       = $current_user->ID;
	$has_2fa       = function_exists( 'sosiologi_user_has_2fa' ) && sosiologi_user_has_2fa( $user_id );
	$pending_sec   = (string) get_user_meta( $user_id, '_sosiologi_2fa_pending_secret', true );
	$new_codes     = get_transient( 'sosiologi_2fa_new_codes_' . $user_id );
	if ( is_array( $new_codes ) ) {
		delete_transient( 'sosiologi_2fa_new_codes_' . $user_id );
	}

	$admins        = get_users( array( 'role' => 'administrator' ) );
	$logs          = function_exists( 'sosiologi_get_security_logs' ) ? sosiologi_get_security_logs( 60 ) : array();
	$anomaly_count = isset( $report['anomalies'] ) ? count( $report['anomalies'] ) : 0;
	$score         = isset( $report['score'] ) ? (int) $report['score'] : 0;
	$sec_msg       = isset( $_GET['sec_msg'] ) ? sanitize_key( wp_unslash( $_GET['sec_msg'] ) ) : '';

	if ( function_exists( 'sosiologi_render_portal_header' ) ) {
		sosiologi_render_portal_header(
			'portal-sosiologi-security',
			'Keamanan & Audit Sistem',
			'Pemantauan integritas file, pencegahan JUDOL/defacement, autentikasi 2FA (TOTP), audit Administrator, dan log insiden.'
		);
	} else {
		echo '<div class="sp-wrap">';
	}

	$msg_map = array(
		'scan_ok'          => array( 'type' => 'success', 'text' => 'Pemindaian integritas file, database anti-JUDOL, dan audit konfigurasi selesai dijalankan.' ),
		'baseline_ok'      => array( 'type' => 'success', 'text' => 'Baseline SHA-256 baru berhasil disimpan dan terverifikasi.' ),
		'2fa_setup_ready'  => array( 'type' => 'info', 'text' => 'Kunci rahasia 2FA baru telah dibuat. Masukkan ke aplikasi autentikator lalu verifikasi kode 6 digit di bawah.' ),
		'2fa_enabled'      => array( 'type' => 'success', 'text' => 'Autentikasi Dua Faktor (2FA TOTP) berhasil diaktifkan! Simpan 8 kode pemulihan Anda sekarang.' ),
		'2fa_invalid_code' => array( 'type' => 'danger', 'text' => 'Kode 6 digit 2FA tidak cocok. Pastikan jam perangkat Anda sinkron lalu coba lagi.' ),
		'2fa_disabled'     => array( 'type' => 'warning', 'text' => 'Autentikasi Dua Faktor (2FA) telah dinonaktifkan untuk akun Anda.' ),
		'lockout_cleared'  => array( 'type' => 'success', 'text' => 'Seluruh pembatasan IP login sementara berhasil direset.' ),
	);

	if ( $sec_msg && isset( $msg_map[ $sec_msg ] ) ) {
		$m  = $msg_map[ $sec_msg ];
		$bg = 'success' === $m['type'] ? '#DCFCE7' : ( 'danger' === $m['type'] ? '#FEE2E2' : ( 'warning' === $m['type'] ? '#FEF3C7' : '#EFF6FF' ) );
		$fg = 'success' === $m['type'] ? '#166534' : ( 'danger' === $m['type'] ? '#991B1B' : ( 'warning' === $m['type'] ? '#92400E' : '#1E40AF' ) );
		echo '<div style="background:' . esc_attr( $bg ) . ';color:' . esc_attr( $fg ) . ';padding:14px 18px;border-radius:12px;margin-bottom:18px;font-weight:600;border:1px solid rgba(0,0,0,0.06);">' . esc_html( $m['text'] ) . '</div>';
	}
	?>

	<!-- KPI Ringkasan Keamanan -->
	<div class="sp-grid sp-grid-4" style="margin-bottom:22px;">
		<div class="sp-kpi">
			<div>
				<div class="sp-kpi-label">Skor Kesiapan Keamanan</div>
				<div class="sp-kpi-value" style="color:<?php echo $score >= 85 ? '#15803D' : ( $score >= 60 ? '#B45309' : '#B91C1C' ); ?>;">
					<?php echo esc_html( $score ); ?>/100
				</div>
			</div>
			<span class="dashicons dashicons-shield-alt" style="font-size:28px;width:28px;height:28px;color:#8B1D2C;"></span>
		</div>

		<div class="sp-kpi">
			<div>
				<div class="sp-kpi-label">Anomali Terdeteksi</div>
				<div class="sp-kpi-value" style="color:<?php echo 0 === $anomaly_count ? '#15803D' : '#B91C1C'; ?>;">
					<?php echo esc_html( $anomaly_count ); ?>
				</div>
			</div>
			<span class="dashicons dashicons-warning" style="font-size:28px;width:28px;height:28px;color:<?php echo 0 === $anomaly_count ? '#15803D' : '#B91C1C'; ?>;"></span>
		</div>

		<div class="sp-kpi">
			<div>
				<div class="sp-kpi-label">Status 2FA Akun Anda</div>
				<div class="sp-kpi-value" style="font-size:18px;color:<?php echo $has_2fa ? '#15803D' : '#B45309'; ?>;">
					<?php echo $has_2fa ? 'Aktif (TOTP)' : 'Belum Aktif'; ?>
				</div>
			</div>
			<span class="dashicons dashicons-lock" style="font-size:28px;width:28px;height:28px;color:#8B1D2C;"></span>
		</div>

		<div class="sp-kpi">
			<div>
				<div class="sp-kpi-label">File Terpantau (SHA-256)</div>
				<div class="sp-kpi-value"><?php echo esc_html( isset( $report['watched_file_count'] ) ? (int) $report['watched_file_count'] : 0 ); ?></div>
			</div>
			<span class="dashicons dashicons-media-code" style="font-size:28px;width:28px;height:28px;color:#8B1D2C;"></span>
		</div>
	</div>

	<div class="sp-grid sp-grid-2">
		<!-- Panel 1: Pemindaian Integritas & Anti-JUDOL -->
		<div class="sp-card">
			<div class="sp-card-header">
				<div>
					<h2 class="sp-card-title">Pemantauan Integritas &amp; Anti-JUDOL</h2>
					<p class="sp-card-subtitle">
						Pemindaian terakhir: <?php echo esc_html( $report['scanned_at'] ?? '-' ); ?>
						| Baseline: <?php echo esc_html( $baseline['created_at'] ?? '-' ); ?>
					</p>
				</div>
				<div style="display:flex;gap:8px;flex-wrap:wrap;">
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin:0;">
						<input type="hidden" name="action" value="sosiologi_security_action" />
						<input type="hidden" name="sec_action" value="run_scan" />
						<?php wp_nonce_field( 'sosiologi_security_nonce' ); ?>
						<button type="submit" class="button button-primary">Jalankan Pemindaian</button>
					</form>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin:0;" onsubmit="return confirm('Perbarui baseline SHA-256 dengan kondisi file saat ini? Lakukan hanya setelah perubahan resmi.');">
						<input type="hidden" name="action" value="sosiologi_security_action" />
						<input type="hidden" name="sec_action" value="reset_baseline" />
						<?php wp_nonce_field( 'sosiologi_security_nonce' ); ?>
						<button type="submit" class="button">Perbarui Baseline</button>
					</form>
				</div>
			</div>
			<div class="sp-card-body">
				<?php if ( ! empty( $report['anomalies'] ) ) : ?>
					<div style="background:#FEE2E2;border:1px solid #FCA5A5;border-radius:10px;padding:14px 16px;margin-bottom:16px;">
						<strong style="color:#991B1B;display:block;margin-bottom:8px;">Peringatan: Ditemukan <?php echo esc_html( $anomaly_count ); ?> Anomali</strong>
						<ul style="margin:0 0 0 18px;color:#7F1D1D;">
							<?php foreach ( $report['anomalies'] as $an ) : ?>
								<li style="margin-bottom:4px;">
									<strong>[<?php echo esc_html( strtoupper( $an['severity'] ) ); ?>]</strong>
									<?php echo esc_html( $an['detail'] ); ?>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php else : ?>
					<div style="background:#DCFCE7;border:1px solid #86EFAC;border-radius:10px;padding:12px 16px;margin-bottom:16px;color:#166534;font-weight:600;">
						Tidak ada anomali file, file PHP asing, webshell uploads, maupun konten JUDOL yang terdeteksi.
					</div>
				<?php endif; ?>

				<table class="widefat striped" style="border-radius:8px;overflow:hidden;">
					<thead>
						<tr>
							<th>Kontrol Keamanan</th>
							<th style="width:110px;">Status</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( (array) ( $report['checks'] ?? array() ) as $chk ) : ?>
							<tr>
								<td><?php echo esc_html( $chk['label'] ); ?></td>
								<td>
									<?php if ( ! empty( $chk['ok'] ) ) : ?>
										<span style="display:inline-block;padding:3px 10px;border-radius:999px;background:#DCFCE7;color:#15803D;font-weight:700;font-size:12px;">Aktif</span>
									<?php else : ?>
										<span style="display:inline-block;padding:3px 10px;border-radius:999px;background:#FEE2E2;color:#B91C1C;font-weight:700;font-size:12px;">Perlu Aksi</span>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>

		<!-- Panel 2: Autentikasi Dua Faktor (2FA TOTP) -->
		<div class="sp-card">
			<div class="sp-card-header">
				<div>
					<h2 class="sp-card-title">Autentikasi Dua Faktor (2FA TOTP)</h2>
					<p class="sp-card-subtitle">Kompatibel dengan Google Authenticator, Authy, dan Microsoft Authenticator (RFC 6238).</p>
				</div>
			</div>
			<div class="sp-card-body">
				<?php if ( is_array( $new_codes ) && ! empty( $new_codes ) ) : ?>
					<div style="background:#FEF3C7;border:1px solid #FCD34D;border-radius:10px;padding:14px 16px;margin-bottom:16px;">
						<strong style="color:#92400E;display:block;margin-bottom:6px;">Simpan 8 Kode Pemulihan Sekali Pakai Ini Sekarang (hanya ditampilkan sekali):</strong>
						<div style="display:grid;grid-template-columns:repeat(2,minmax(120px,1fr));gap:6px;font-family:monospace;font-size:13px;font-weight:700;color:#1A1D23;margin-top:8px;">
							<?php foreach ( $new_codes as $bc ) : ?>
								<div style="background:#FFFFFF;padding:6px 10px;border-radius:6px;border:1px solid #E5E7EB;"><?php echo esc_html( $bc ); ?></div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( $has_2fa ) : ?>
					<p style="margin-top:0;">
						Akun <strong><?php echo esc_html( $current_user->user_login ); ?></strong> sudah dilindungi oleh <strong>2FA TOTP</strong>.
						Saat masuk di <code>wp-login.php</code>, masukkan kode 6 digit dari aplikasi autentikator atau salah satu kode pemulihan Anda.
					</p>
					<?php
					$rem_codes = get_user_meta( $user_id, '_sosiologi_2fa_backup_codes', true );
					$rem_count = is_array( $rem_codes ) ? count( $rem_codes ) : 0;
					?>
					<p style="color:#5A6270;font-size:13px;">Sisa kode pemulihan aktif: <strong><?php echo esc_html( $rem_count ); ?> / 8</strong>.</p>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('Nonaktifkan 2FA untuk akun Anda?');">
						<input type="hidden" name="action" value="sosiologi_security_action" />
						<input type="hidden" name="sec_action" value="2fa_disable" />
						<?php wp_nonce_field( 'sosiologi_security_nonce' ); ?>
						<button type="submit" class="button">Nonaktifkan 2FA</button>
					</form>
				<?php elseif ( '' !== $pending_sec ) : ?>
					<?php
					$formatted_sec = trim( chunk_split( $pending_sec, 4, ' ' ) );
					$otpauth_uri   = function_exists( 'sosiologi_totp_get_uri' ) ? sosiologi_totp_get_uri( $current_user, $pending_sec ) : '';
					?>
					<p style="margin-top:0;"><strong>Langkah 1:</strong> Tambahkan akun secara manual di Google Authenticator / Authy / Microsoft Authenticator dengan <em>Setup Key</em> berikut (tidak dikirim ke server pihak ketiga):</p>
					<div style="background:#F8FAFC;border:1px solid #CBD5E1;border-radius:10px;padding:12px 14px;margin-bottom:12px;">
						<div style="font-size:12px;color:#5A6270;">Akun: <strong>Sosiologi UNTAD (<?php echo esc_html( $current_user->user_login ); ?>)</strong> | Tipe: Time-based (30 detik)</div>
						<div style="font-family:monospace;font-size:16px;font-weight:700;letter-spacing:0.06em;margin-top:6px;color:#8B1D2C;word-break:break-all;">
							<?php echo esc_html( $formatted_sec ); ?>
						</div>
						<?php if ( $otpauth_uri ) : ?>
							<div style="margin-top:8px;">
								<a href="<?php echo esc_url( $otpauth_uri ); ?>" style="font-size:12px;">Buka langsung di aplikasi autentikator (otpauth://)</a>
							</div>
						<?php endif; ?>
					</div>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="sosiologi_security_action" />
						<input type="hidden" name="sec_action" value="2fa_enable" />
						<?php wp_nonce_field( 'sosiologi_security_nonce' ); ?>
						<p>
							<label for="totp_code" style="display:block;font-weight:600;margin-bottom:6px;">Langkah 2: Masukkan Kode 6 Digit untuk Verifikasi &amp; Aktivasi</label>
							<input type="text" id="totp_code" name="totp_code" required pattern="[0-9]{6}" maxlength="6" placeholder="123456" style="width:180px;font-family:monospace;font-size:16px;letter-spacing:0.15em;" />
						</p>
						<button type="submit" class="button button-primary">Verifikasi &amp; Aktifkan 2FA</button>
					</form>
				<?php else : ?>
					<p style="margin-top:0;">
						Aktifkan 2FA untuk mencegah pengambilalihan akun Administrator meskipun kata sandi bocor.
						Aktivasi memerlukan verifikasi kode 6 digit terlebih dahulu sehingga Anda tidak akan terkunci dari dasbor.
					</p>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="sosiologi_security_action" />
						<input type="hidden" name="sec_action" value="2fa_init_setup" />
						<?php wp_nonce_field( 'sosiologi_security_nonce' ); ?>
						<button type="submit" class="button button-primary">Mulai Pengaturan 2FA</button>
					</form>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<!-- Panel 3: Audit Akun Administrator -->
	<div class="sp-card">
		<div class="sp-card-header">
			<div>
				<h2 class="sp-card-title">Audit Akun Administrator (<?php echo esc_html( count( $admins ) ); ?> Akun)</h2>
				<p class="sp-card-subtitle">Setiap penambahan akun Administrator atau eskalasi role otomatis dicatat dan dikirim notifikasi ke email admin.</p>
			</div>
		</div>
		<div class="sp-card-body">
			<table class="widefat striped">
				<thead>
					<tr>
						<th>ID</th>
						<th>Username</th>
						<th>Email</th>
						<th>Status 2FA</th>
						<th>Terdaftar</th>
						<th>Catatan Risiko</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $admins as $adm ) : ?>
						<?php
						$adm_2fa    = function_exists( 'sosiologi_user_has_2fa' ) && sosiologi_user_has_2fa( $adm->ID );
						$weak_login = in_array( strtolower( $adm->user_login ), array( 'admin', 'administrator', 'root', 'superuser' ), true );
						?>
						<tr>
							<td>#<?php echo esc_html( $adm->ID ); ?></td>
							<td><strong><?php echo esc_html( $adm->user_login ); ?></strong></td>
							<td><?php echo esc_html( $adm->user_email ); ?></td>
							<td>
								<?php if ( $adm_2fa ) : ?>
									<span style="padding:2px 9px;border-radius:999px;background:#DCFCE7;color:#15803D;font-weight:700;font-size:12px;">Aktif</span>
								<?php else : ?>
									<span style="padding:2px 9px;border-radius:999px;background:#FEF3C7;color:#B45309;font-weight:700;font-size:12px;">Belum Aktif</span>
								<?php endif; ?>
							</td>
							<td><?php echo esc_html( $adm->user_registered ); ?></td>
							<td>
								<?php if ( $weak_login ) : ?>
									<span style="color:#B91C1C;font-weight:600;">Username mudah ditebak (disarankan migrasi ke akun non-umum)</span>
								<?php else : ?>
									<span style="color:#15803D;">Username aman</span>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>

	<!-- Panel 4: Log Kejadian & Insiden Keamanan -->
	<div class="sp-card">
		<div class="sp-card-header">
			<div>
				<h2 class="sp-card-title">Log Aktivitas &amp; Insiden Keamanan</h2>
				<p class="sp-card-subtitle">Mencatat percobaan login gagal, lockout brute-force, blokir JUDOL/upload, serta perubahan konfigurasi kritis.</p>
			</div>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin:0;">
				<input type="hidden" name="action" value="sosiologi_security_action" />
				<input type="hidden" name="sec_action" value="clear_lockouts" />
				<?php wp_nonce_field( 'sosiologi_security_nonce' ); ?>
				<button type="submit" class="button">Reset Semua Lockout IP</button>
			</form>
		</div>
		<div class="sp-card-body">
			<?php if ( empty( $logs ) ) : ?>
				<p style="margin:0;color:#5A6270;">Belum ada insiden keamanan yang tercatat.</p>
			<?php else : ?>
				<table class="widefat striped">
					<thead>
						<tr>
							<th style="width:155px;">Waktu</th>
							<th style="width:90px;">Tingkat</th>
							<th style="width:155px;">Jenis</th>
							<th>Pesan</th>
							<th style="width:120px;">IP</th>
							<th style="width:125px;">Aktor</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $logs as $lg ) : ?>
							<?php
							$sev    = $lg['severity'] ?? 'info';
							$sev_bg = 'critical' === $sev ? '#FEE2E2' : ( 'high' === $sev ? '#FFEDD5' : ( 'medium' === $sev ? '#FEF3C7' : '#F1F5F9' ) );
							$sev_fg = 'critical' === $sev ? '#991B1B' : ( 'high' === $sev ? '#9A3412' : ( 'medium' === $sev ? '#92400E' : '#334155' ) );
							?>
							<tr>
								<td><?php echo esc_html( $lg['time'] ?? '-' ); ?></td>
								<td><span style="padding:2px 8px;border-radius:999px;background:<?php echo esc_attr( $sev_bg ); ?>;color:<?php echo esc_attr( $sev_fg ); ?>;font-weight:700;font-size:11px;text-transform:uppercase;"><?php echo esc_html( $sev ); ?></span></td>
								<td><code><?php echo esc_html( $lg['type'] ?? '-' ); ?></code></td>
								<td><?php echo esc_html( $lg['message'] ?? '-' ); ?></td>
								<td><code><?php echo esc_html( $lg['ip'] ?? '-' ); ?></code></td>
								<td><?php echo esc_html( $lg['actor'] ?? '-' ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		</div>
	</div>

	<!-- Panel 5: Backup & Prosedur Rollback -->
	<div class="sp-card">
		<div class="sp-card-header">
			<div>
				<h2 class="sp-card-title">Backup Terpisah (Off-Webroot) &amp; Rollback</h2>
				<p class="sp-card-subtitle">Backup disimpan di luar folder publik (<code>C:\xampp\sosiologi-backups</code>) dengan retensi 7 versi dan verifikasi SHA-256.</p>
			</div>
		</div>
		<div class="sp-card-body">
			<p style="margin-top:0;">Jalankan perintah PowerShell berikut untuk backup terjadwal atau pemulihan cepat:</p>
			<pre style="background:#111827;color:#F8FAFC;padding:14px 16px;border-radius:10px;overflow:auto;font-size:12.5px;"># Buat backup penuh (DB SQL + wp-config + .htaccess + Theme + Uploads + SHA256SUMS)
powershell -ExecutionPolicy Bypass -File C:\xampp\sosiologi-backups\backup-sosiologi.ps1

# Rollback cepat konfigurasi (.htaccess &amp; wp-config.php) dari backup terbaru
powershell -ExecutionPolicy Bypass -File C:\xampp\sosiologi-backups\rollback-config.ps1

# Rollback konfigurasi sekaligus restore database SQL
powershell -ExecutionPolicy Bypass -File C:\xampp\sosiologi-backups\rollback-config.ps1 -RestoreDatabase</pre>
		</div>
	</div>

	</div><!-- /.sp-wrap -->
	<?php
}
