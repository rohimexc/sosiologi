<?php
/**
 * Sosiologi FISIP UNTAD — Defense-in-Depth Security Hardening
 *
 * Mencakup:
 * 1. Security Event Audit Logger & Email Alerting (dengan rate throttling)
 * 2. Hardened Client IP Detection & Progressive Brute-Force Lockout
 * 3. Native RFC 6238 Two-Factor Authentication (2FA TOTP + Recovery Codes)
 * 4. Anti-JUDOL, Anti-Defacement & Malicious Payload Shield (Post, Comment, Option, Upload)
 * 5. Administrator Creation / Role Escalation & Homepage Tamper Alerts
 * 6. Runtime Security Headers & Endpoint Protection
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// =========================================================================
// 1. SECURITY EVENT AUDIT LOGGER & ALERTING
// =========================================================================

/**
 * Mengambil alamat IP klien secara aman.
 * Default menggunakan REMOTE_ADDR agar tidak bisa dipalsukan lewat header X-Forwarded-For.
 * Jika situs berada di belakang Cloudflare di server produksi, definisikan:
 *   define( 'SOSIOLOGI_TRUST_CLOUDFLARE', true );
 * di wp-config.php.
 *
 * @return string
 */
function sosiologi_get_client_ip() {
	if ( defined( 'SOSIOLOGI_TRUST_CLOUDFLARE' ) && SOSIOLOGI_TRUST_CLOUDFLARE && ! empty( $_SERVER['HTTP_CF_CONNECTING_IP'] ) ) {
		$cf_ip = trim( (string) wp_unslash( $_SERVER['HTTP_CF_CONNECTING_IP'] ) );
		if ( filter_var( $cf_ip, FILTER_VALIDATE_IP ) ) {
			return $cf_ip;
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
 * Mencatat kejadian keamanan ke wp_options (rolling max 250 entri, autoload=false)
 * dan mengirim notifikasi email ke admin untuk kejadian berisiko Critical/High.
 *
 * @param string $type     Kode kejadian (mis. login_failed, judol_blocked, admin_created).
 * @param string $severity Tingkat risiko: critical, high, medium, info.
 * @param string $message  Ringkasan kejadian yang mudah dibaca.
 * @param array  $context  Data tambahan (opsional).
 * @param bool   $notify   Kirim email notifikasi untuk severity critical/high.
 */
function sosiologi_security_log( $type, $severity, $message, $context = array(), $notify = false ) {
	$logs = get_option( 'sosiologi_security_logs', array() );
	if ( ! is_array( $logs ) ) {
		$logs = array();
	}

	$current_user = function_exists( 'wp_get_current_user' ) ? wp_get_current_user() : null;
	$actor        = ( $current_user && $current_user->ID > 0 ) ? $current_user->user_login . ' (#' . $current_user->ID . ')' : 'guest';

	$entry = array(
		'time'     => current_time( 'Y-m-d H:i:s' ),
		'type'     => sanitize_key( $type ),
		'severity' => in_array( $severity, array( 'critical', 'high', 'medium', 'info' ), true ) ? $severity : 'info',
		'message'  => wp_strip_all_tags( (string) $message ),
		'ip'       => sosiologi_get_client_ip(),
		'actor'    => $actor,
		'uri'      => isset( $_SERVER['REQUEST_URI'] ) ? substr( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), 0, 180 ) : 'cli',
		'context'  => is_array( $context ) ? $context : array(),
	);

	array_unshift( $logs, $entry );
	if ( count( $logs ) > 250 ) {
		$logs = array_slice( $logs, 0, 250 );
	}

	update_option( 'sosiologi_security_logs', $logs, false );

	if ( $notify && in_array( $entry['severity'], array( 'critical', 'high' ), true ) ) {
		$throttle_key = 'sosiologi_sec_mail_' . md5( $entry['type'] );
		if ( ! get_transient( $throttle_key ) ) {
			set_transient( $throttle_key, 1, 15 * MINUTE_IN_SECONDS );
			$admin_email = get_option( 'admin_email' );
			if ( is_email( $admin_email ) ) {
				$site_name = get_bloginfo( 'name' );
				$subject   = sprintf( '[%s][KEAMANAN %s] %s', $site_name, strtoupper( $entry['severity'] ), $entry['type'] );
				$body      = "Peringatan Keamanan Otomatis — {$site_name}\n\n"
					. "Waktu     : {$entry['time']}\n"
					. "Tingkat   : " . strtoupper( $entry['severity'] ) . "\n"
					. "Kejadian  : {$entry['type']}\n"
					. "Pesan     : {$entry['message']}\n"
					. "Alamat IP : {$entry['ip']}\n"
					. "Aktor     : {$entry['actor']}\n"
					. "Endpoint  : {$entry['uri']}\n\n"
					. "Silakan tinjau dasbor Portal Sosiologi > Keamanan & Audit segera.\n";
				@wp_mail( $admin_email, $subject, $body );
			}
		}
	}
}

/**
 * Mengambil log kejadian keamanan terbaru.
 *
 * @param int $limit Jumlah maksimum entri.
 * @return array
 */
function sosiologi_get_security_logs( $limit = 100 ) {
	$logs = get_option( 'sosiologi_security_logs', array() );
	if ( ! is_array( $logs ) ) {
		return array();
	}
	return array_slice( $logs, 0, max( 1, (int) $limit ) );
}

// =========================================================================
// 2. PROGRESSIVE BRUTE-FORCE & LOGIN PROTECTION
// =========================================================================

/**
 * Mengambil status lockout IP saat ini.
 *
 * @param string $ip Alamat IP klien.
 * @return array{attempts:int, locked_until:int, remaining:int}
 */
function sosiologi_get_lockout_state( $ip ) {
	$key   = 'sosiologi_login_state_' . md5( $ip );
	$state = get_transient( $key );
	if ( ! is_array( $state ) ) {
		return array( 'attempts' => 0, 'locked_until' => 0, 'remaining' => 0 );
	}
	$locked_until = isset( $state['locked_until'] ) ? (int) $state['locked_until'] : 0;
	$remaining    = max( 0, $locked_until - time() );
	return array(
		'attempts'     => isset( $state['attempts'] ) ? (int) $state['attempts'] : 0,
		'locked_until' => $locked_until,
		'remaining'    => $remaining,
	);
}

/**
 * Memblokir permintaan login bila IP sedang dalam masa lockout progresif.
 */
function sosiologi_login_lockout_check() {
	if ( defined( 'WP_CLI' ) && WP_CLI ) {
		return;
	}
	$ip    = sosiologi_get_client_ip();
	$state = sosiologi_get_lockout_state( $ip );

	if ( $state['remaining'] > 0 ) {
		$minutes = max( 1, (int) ceil( $state['remaining'] / 60 ) );
		wp_die(
			sprintf(
				/* translators: %d: jumlah menit tunggu */
				esc_html__( 'Terlalu banyak percobaan login yang gagal dari alamat IP Anda. Demi keamanan, akses login dibatasi sementara selama %d menit lagi.', 'sosiologi' ),
				$minutes
			),
			esc_html__( 'Akses Login Dibatasi', 'sosiologi' ),
			array( 'response' => 429 )
		);
	}
}
add_action( 'login_init', 'sosiologi_login_lockout_check', 1 );
add_filter(
	'authenticate',
	function ( $user ) {
		sosiologi_login_lockout_check();
		return $user;
	},
	1
);

/**
 * Mencatat kegagalan login dan menerapkan lockout progresif (5x -> 15m, 10x -> 60m, 15x -> 6 jam).
 */
add_action(
	'wp_login_failed',
	function ( $username ) {
		$ip       = sosiologi_get_client_ip();
		$key      = 'sosiologi_login_state_' . md5( $ip );
		$state    = sosiologi_get_lockout_state( $ip );
		$attempts = $state['attempts'] + 1;

		$lock_duration = 0;
		if ( $attempts >= 15 ) {
			$lock_duration = 6 * HOUR_IN_SECONDS;
		} elseif ( $attempts >= 10 ) {
			$lock_duration = 60 * MINUTE_IN_SECONDS;
		} elseif ( $attempts >= 5 ) {
			$lock_duration = 15 * MINUTE_IN_SECONDS;
		}

		$new_state = array(
			'attempts'     => $attempts,
			'locked_until' => $lock_duration > 0 ? ( time() + $lock_duration ) : 0,
		);
		$ttl = max( 6 * HOUR_IN_SECONDS, $lock_duration );
		set_transient( $key, $new_state, $ttl );

		$clean_user = sanitize_user( (string) $username );
		if ( $lock_duration > 0 ) {
			sosiologi_security_log(
				'login_lockout',
				'high',
				sprintf( 'IP %s dikunci selama %d menit setelah %d kegagalan login (target: %s).', $ip, (int) ( $lock_duration / 60 ), $attempts, $clean_user ?: '-' ),
				array( 'username' => $clean_user, 'attempts' => $attempts ),
				true
			);
		} else {
			sosiologi_security_log(
				'login_failed',
				'medium',
				sprintf( 'Percobaan login gagal ke-%d untuk akun "%s".', $attempts, $clean_user ?: '-' ),
				array( 'username' => $clean_user, 'attempts' => $attempts ),
				false
			);
		}
	}
);

/**
 * Reset counter lockout saat login berhasil dan catat login Administrator.
 */
add_action(
	'wp_login',
	function ( $user_login, $user ) {
		$ip = sosiologi_get_client_ip();
		delete_transient( 'sosiologi_login_state_' . md5( $ip ) );

		if ( $user instanceof WP_User && user_can( $user, 'manage_options' ) ) {
			sosiologi_security_log(
				'admin_login_success',
				'info',
				sprintf( 'Login Administrator berhasil: %s.', $user_login ),
				array( 'user_id' => $user->ID ),
				false
			);
		}
	},
	10,
	2
);

/**
 * Cegah enumerasi username melalui pesan galat login (kecuali pesan 2FA / lockout).
 */
add_filter(
	'login_errors',
	function ( $error ) {
		if ( ! is_string( $error ) ) {
			return $error;
		}
		// Pertahankan pesan spesifik 2FA agar admin tahu kode 2FA yang perlu dicek.
		if ( false !== stripos( $error, '2FA' ) || false !== stripos( $error, 'autentikator' ) ) {
			return $error;
		}
		return __( '<strong>Galat:</strong> Nama pengguna, alamat email, atau kata sandi tidak valid.', 'sosiologi' );
	}
);

// =========================================================================
// 3. NATIVE TWO-FACTOR AUTHENTICATION (RFC 6238 TOTP + BACKUP CODES)
// =========================================================================

/**
 * Encode biner ke Base32 (RFC 4648) untuk secret TOTP.
 *
 * @param string $data Raw bytes.
 * @return string
 */
function sosiologi_totp_base32_encode( $data ) {
	$alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
	$binary   = '';
	$len      = strlen( $data );
	for ( $i = 0; $i < $len; $i++ ) {
		$binary .= str_pad( decbin( ord( $data[ $i ] ) ), 8, '0', STR_PAD_LEFT );
	}
	$encoded = '';
	foreach ( str_split( $binary, 5 ) as $chunk ) {
		if ( strlen( $chunk ) < 5 ) {
			$chunk = str_pad( $chunk, 5, '0', STR_PAD_RIGHT );
		}
		$encoded .= $alphabet[ bindec( $chunk ) ];
	}
	return $encoded;
}

/**
 * Decode Base32 (RFC 4648) menjadi biner.
 *
 * @param string $secret Base32 string.
 * @return string
 */
function sosiologi_totp_base32_decode( $secret ) {
	$alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
	$secret   = strtoupper( preg_replace( '/[^A-Z2-7]/', '', (string) $secret ) );
	if ( '' === $secret ) {
		return '';
	}
	$binary = '';
	$len    = strlen( $secret );
	for ( $i = 0; $i < $len; $i++ ) {
		$pos = strpos( $alphabet, $secret[ $i ] );
		if ( false === $pos ) {
			continue;
		}
		$binary .= str_pad( decbin( $pos ), 5, '0', STR_PAD_LEFT );
	}
	$decoded = '';
	foreach ( str_split( $binary, 8 ) as $byte ) {
		if ( 8 === strlen( $byte ) ) {
			$decoded .= chr( bindec( $byte ) );
		}
	}
	return $decoded;
}

/**
 * Membuat secret TOTP baru (160-bit / 32 karakter Base32).
 *
 * @return string
 */
function sosiologi_totp_generate_secret() {
	try {
		$bytes = random_bytes( 20 );
	} catch ( Exception $e ) {
		$bytes = wp_generate_password( 20, true, true );
	}
	return sosiologi_totp_base32_encode( $bytes );
}

/**
 * Menghitung kode TOTP 6 digit pada time-slice tertentu (RFC 6238 SHA-1).
 *
 * @param string   $secret     Base32 secret.
 * @param int|null $time_slice Unix timestamp / 30.
 * @return string
 */
function sosiologi_totp_at( $secret, $time_slice = null ) {
	if ( null === $time_slice ) {
		$time_slice = (int) floor( time() / 30 );
	}
	$key = sosiologi_totp_base32_decode( $secret );
	if ( '' === $key ) {
		return '';
	}
	$time_bin = pack( 'N*', 0 ) . pack( 'N*', $time_slice );
	$hash     = hash_hmac( 'sha1', $time_bin, $key, true );
	$offset   = ord( substr( $hash, -1 ) ) & 0x0F;
	$part     = substr( $hash, $offset, 4 );
	$value    = unpack( 'N', $part )[1] & 0x7FFFFFFF;
	return str_pad( (string) ( $value % 1000000 ), 6, '0', STR_PAD_LEFT );
}

/**
 * Memverifikasi kode TOTP 6 digit dengan toleransi drift +/- 30 detik & proteksi replay.
 *
 * @param int         $user_id         ID pengguna.
 * @param string      $code            Kode 6 digit dari autentikator.
 * @param string|null $secret_override Secret uji (saat aktivasi 2FA).
 * @return bool
 */
function sosiologi_totp_verify( $user_id, $code, $secret_override = null ) {
	$clean_code = preg_replace( '/\s+|-/', '', (string) $code );
	if ( ! preg_match( '/^\d{6}$/', $clean_code ) ) {
		return false;
	}

	$secret = null !== $secret_override ? $secret_override : (string) get_user_meta( $user_id, '_sosiologi_2fa_secret', true );
	if ( '' === $secret ) {
		return false;
	}

	$current_slice = (int) floor( time() / 30 );
	$last_used     = (int) get_user_meta( $user_id, '_sosiologi_2fa_last_step', true );

	for ( $delta = -1; $delta <= 1; $delta++ ) {
		$slice = $current_slice + $delta;
		// Cegah replay kode yang sama saat login normal (diabaikan saat secret_override/setup).
		if ( null === $secret_override && $slice <= $last_used ) {
			continue;
		}
		$expected = sosiologi_totp_at( $secret, $slice );
		if ( '' !== $expected && hash_equals( $expected, $clean_code ) ) {
			if ( null === $secret_override ) {
				update_user_meta( $user_id, '_sosiologi_2fa_last_step', $slice );
			}
			return true;
		}
	}

	return false;
}

/**
 * Menghasilkan 8 kode pemulihan 2FA sekali pakai (disimpan dalam bentuk hash bcrypt/wp_hash_password).
 *
 * @param int $user_id ID pengguna.
 * @return string[] Daftar kode pemulihan plaintext untuk dicatat sekali oleh pengguna.
 */
function sosiologi_totp_generate_backup_codes( $user_id ) {
	$plain  = array();
	$hashes = array();
	$chars  = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
	$max    = strlen( $chars ) - 1;

	for ( $i = 0; $i < 8; $i++ ) {
		$seg1 = '';
		$seg2 = '';
		for ( $j = 0; $j < 4; $j++ ) {
			$seg1 .= $chars[ random_int( 0, $max ) ];
			$seg2 .= $chars[ random_int( 0, $max ) ];
		}
		$code     = $seg1 . '-' . $seg2;
		$plain[]  = $code;
		$hashes[] = wp_hash_password( str_replace( '-', '', $code ) );
	}

	update_user_meta( $user_id, '_sosiologi_2fa_backup_codes', $hashes );
	return $plain;
}

/**
 * Memverifikasi dan mengonsumsi satu kode pemulihan 2FA sekali pakai.
 *
 * @param int    $user_id ID pengguna.
 * @param string $code    Kode pemulihan (mis. ABCD-EFGH).
 * @return bool
 */
function sosiologi_totp_consume_backup_code( $user_id, $code ) {
	$clean = strtoupper( preg_replace( '/[^A-Z0-9]/', '', (string) $code ) );
	if ( 8 !== strlen( $clean ) ) {
		return false;
	}

	$hashes = get_user_meta( $user_id, '_sosiologi_2fa_backup_codes', true );
	if ( ! is_array( $hashes ) || empty( $hashes ) ) {
		return false;
	}

	foreach ( $hashes as $idx => $hash ) {
		if ( wp_check_password( $clean, $hash ) ) {
			unset( $hashes[ $idx ] );
			update_user_meta( $user_id, '_sosiologi_2fa_backup_codes', array_values( $hashes ) );
			return true;
		}
	}
	return false;
}

/**
 * Mengecek apakah user telah mengaktifkan 2FA.
 *
 * @param int $user_id ID pengguna.
 * @return bool
 */
function sosiologi_user_has_2fa( $user_id ) {
	return '1' === (string) get_user_meta( $user_id, '_sosiologi_2fa_enabled', true )
		&& '' !== (string) get_user_meta( $user_id, '_sosiologi_2fa_secret', true );
}

/**
 * Menghasilkan otpauth:// URI standar RFC 6238 untuk Google Authenticator / Authy / Microsoft Authenticator.
 *
 * @param WP_User $user   Objek user.
 * @param string  $secret Base32 secret.
 * @return string
 */
function sosiologi_totp_get_uri( $user, $secret ) {
	$issuer = 'Sosiologi UNTAD';
	$label  = rawurlencode( $issuer . ':' . $user->user_login );
	return sprintf(
		'otpauth://totp/%s?secret=%s&issuer=%s&algorithm=SHA1&digits=6&period=30',
		$label,
		rawurlencode( $secret ),
		rawurlencode( $issuer )
	);
}

/**
 * Membuat token tantangan (challenge) 2FA sekali pakai yang berlaku 5 menit di server.
 *
 * @param int    $user_id     ID pengguna yang sudah lolos verifikasi username & sandi.
 * @param bool   $remember    Status checkbox Ingat Saya.
 * @param string $redirect_to Tujuan redirect setelah login.
 * @return string Token hex 64 karakter.
 */
function sosiologi_2fa_create_challenge( $user_id, $remember = false, $redirect_to = '' ) {
	$token = function_exists( 'random_bytes' )
		? bin2hex( random_bytes( 32 ) )
		: hash( 'sha256', wp_generate_password( 64, true, true ) . microtime( true ) );

	$key = 'sosiologi_2fa_ch_' . hash( 'sha256', $token );
	set_transient(
		$key,
		array(
			'user_id'     => absint( $user_id ),
			'remember'    => (bool) $remember,
			'redirect_to' => (string) $redirect_to,
			'ip'          => sosiologi_get_client_ip(),
			'attempts'    => 0,
			'created_at'  => time(),
		),
		5 * MINUTE_IN_SECONDS
	);

	return $token;
}

/**
 * Mengambil data challenge 2FA aktif berdasarkan token.
 *
 * @param string $token Token hex 64 karakter.
 * @return array|false
 */
function sosiologi_2fa_get_challenge( $token ) {
	$token = trim( (string) $token );
	if ( ! preg_match( '/^[a-f0-9]{64}$/', $token ) ) {
		return false;
	}
	$data = get_transient( 'sosiologi_2fa_ch_' . hash( 'sha256', $token ) );
	return is_array( $data ) ? $data : false;
}

/**
 * Menghapus challenge 2FA (sekali pakai / kedaluwarsa / terlalu banyak percobaan salah).
 *
 * @param string $token Token hex 64 karakter.
 */
function sosiologi_2fa_delete_challenge( $token ) {
	$token = trim( (string) $token );
	if ( preg_match( '/^[a-f0-9]{64}$/', $token ) ) {
		delete_transient( 'sosiologi_2fa_ch_' . hash( 'sha256', $token ) );
	}
}

/**
 * Alur Login 2 Langkah (2-Step 2FA):
 * - Layar login awal hanya menampilkan Username/Email + Sandi (tanpa kolom Kode 2FA).
 * - Jika akun TIDAK mengaktifkan 2FA -> langsung masuk ke Dashboard Portal Sosiologi.
 * - Jika akun MENGAKTIFKAN 2FA -> setelah username & sandi valid, sesi sementara dicabut
 *   lalu pengguna diarahkan ke layar verifikasi khusus (wp-login.php?action=sosiologi_2fa).
 */
add_action(
	'wp_login',
	function ( $user_login, $user ) {
		if ( ! ( $user instanceof WP_User ) ) {
			return;
		}
		if ( ! sosiologi_user_has_2fa( $user->ID ) ) {
			return;
		}
		// Lolos jika baru saja menyelesaikan langkah 2 verifikasi 2FA pada request ini.
		if ( ! empty( $GLOBALS['sosiologi_2fa_verified_uid'] ) && (int) $GLOBALS['sosiologi_2fa_verified_uid'] === (int) $user->ID ) {
			return;
		}
		// Hanya intersep login interaktif lewat wp-login.php (bukan WP-CLI / REST / XML-RPC).
		$script_name = isset( $_SERVER['SCRIPT_NAME'] ) ? (string) $_SERVER['SCRIPT_NAME'] : '';
		if ( false === strpos( $script_name, 'wp-login.php' ) ) {
			return;
		}

		$remember    = ! empty( $_POST['rememberme'] );
		$redirect_to = isset( $_REQUEST['redirect_to'] ) ? wp_unslash( $_REQUEST['redirect_to'] ) : '';

		// Cabut sesi dan cookie auth yang baru saja dibuat wp_signon() sebelum 2FA terverifikasi.
		if ( function_exists( 'wp_destroy_current_session' ) ) {
			wp_destroy_current_session();
		}
		wp_clear_auth_cookie();
		wp_set_current_user( 0 );

		$token = sosiologi_2fa_create_challenge( $user->ID, $remember, $redirect_to );
		$args  = array(
			'action'              => 'sosiologi_2fa',
			'sosiologi_2fa_token' => $token,
		);
		if ( isset( $_REQUEST['wp_lang'] ) && '' !== $_REQUEST['wp_lang'] ) {
			$args['wp_lang'] = sanitize_text_field( wp_unslash( $_REQUEST['wp_lang'] ) );
		}

		wp_safe_redirect( add_query_arg( $args, wp_login_url() ) );
		exit;
	},
	1,
	2
);

/**
 * Menampilkan pesan status bila sesi verifikasi 2FA kedaluwarsa atau terkunci.
 */
add_filter(
	'wp_login_errors',
	function ( $errors ) {
		if ( ! ( $errors instanceof WP_Error ) || empty( $_GET['sosiologi_2fa_notice'] ) ) {
			return $errors;
		}
		$notice = sanitize_key( wp_unslash( $_GET['sosiologi_2fa_notice'] ) );
		$is_en  = function_exists( 'sosiologi_login_is_english' ) && sosiologi_login_is_english();
		if ( 'expired' === $notice ) {
			$errors->add(
				'sosiologi_2fa_expired',
				$is_en
					? 'Your 2FA verification session has expired. Please sign in again.'
					: 'Sesi verifikasi 2FA telah berakhir. Silakan masuk kembali.'
			);
		} elseif ( 'locked' === $notice ) {
			$errors->add(
				'sosiologi_2fa_locked',
				$is_en
					? 'Too many invalid 2FA attempts. Please sign in again from the beginning.'
					: 'Terlalu banyak percobaan kode 2FA yang salah. Silakan ulangi proses masuk dari awal.'
			);
		}
		return $errors;
	}
);

/**
 * Halaman Langkah 2 Verifikasi 2FA (wp-login.php?action=sosiologi_2fa).
 */
add_action(
	'login_form_sosiologi_2fa',
	function () {
		$token     = isset( $_REQUEST['sosiologi_2fa_token'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['sosiologi_2fa_token'] ) ) : '';
		$challenge = sosiologi_2fa_get_challenge( $token );
		$is_en     = function_exists( 'sosiologi_login_is_english' ) && sosiologi_login_is_english();

		$redirect_login_with = function ( $notice_code ) {
			$args = array( 'sosiologi_2fa_notice' => $notice_code );
			if ( isset( $_REQUEST['wp_lang'] ) && '' !== $_REQUEST['wp_lang'] ) {
				$args['wp_lang'] = sanitize_text_field( wp_unslash( $_REQUEST['wp_lang'] ) );
			}
			wp_safe_redirect( add_query_arg( $args, wp_login_url() ) );
			exit;
		};

		if ( ! $challenge || empty( $challenge['user_id'] ) ) {
			$redirect_login_with( 'expired' );
		}
		if ( ! empty( $challenge['ip'] ) && $challenge['ip'] !== sosiologi_get_client_ip() ) {
			sosiologi_2fa_delete_challenge( $token );
			$redirect_login_with( 'expired' );
		}

		$user = get_userdata( (int) $challenge['user_id'] );
		if ( ! $user || ! sosiologi_user_has_2fa( $user->ID ) ) {
			sosiologi_2fa_delete_challenge( $token );
			$redirect_login_with( 'expired' );
		}

		$errors = new WP_Error();

		if ( 'POST' === strtoupper( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) && isset( $_POST['sosiologi_2fa_submit'] ) ) {
			$nonce_ok = isset( $_POST['_sosiologi_2fa_nonce'] )
				&& wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_sosiologi_2fa_nonce'] ) ), 'sosiologi_2fa_verify_' . $token );

			if ( ! $nonce_ok ) {
				$errors->add(
					'sosiologi_2fa_nonce',
					$is_en
						? '<strong>Security Check Failed:</strong> Please refresh and try again.'
						: '<strong>Validasi Keamanan Gagal:</strong> Silakan muat ulang halaman dan coba lagi.'
				);
			} else {
				$submitted = isset( $_POST['sosiologi_2fa_code'] ) ? sanitize_text_field( wp_unslash( $_POST['sosiologi_2fa_code'] ) ) : '';
				$verified  = false;

				if ( '' === trim( $submitted ) ) {
					$errors->add(
						'sosiologi_2fa_required',
						$is_en
							? '<strong>Code Required:</strong> Please enter your 6-digit authenticator code or recovery code.'
							: '<strong>Kode Wajib Diisi:</strong> Masukkan 6 digit kode autentikator atau kode pemulihan Anda.'
					);
				} elseif ( sosiologi_totp_verify( $user->ID, $submitted ) ) {
					$verified = true;
				} elseif ( sosiologi_totp_consume_backup_code( $user->ID, $submitted ) ) {
					$verified = true;
					sosiologi_security_log(
						'2fa_backup_used',
						'high',
						sprintf( 'Akun %s masuk menggunakan kode pemulihan 2FA sekali pakai.', $user->user_login ),
						array( 'user_id' => $user->ID ),
						true
					);
				} else {
					$challenge['attempts'] = (int) ( $challenge['attempts'] ?? 0 ) + 1;
					sosiologi_security_log(
						'2fa_failed',
						'high',
						sprintf( 'Kode 2FA tidak valid saat percobaan login akun %s (percobaan ke-%d).', $user->user_login, $challenge['attempts'] ),
						array( 'user_id' => $user->ID ),
						true
					);

					if ( $challenge['attempts'] >= 5 ) {
						sosiologi_2fa_delete_challenge( $token );
						$redirect_login_with( 'locked' );
					}

					set_transient( 'sosiologi_2fa_ch_' . hash( 'sha256', $token ), $challenge, 5 * MINUTE_IN_SECONDS );
					$remaining = max( 1, 5 - $challenge['attempts'] );
					$errors->add(
						'sosiologi_2fa_invalid',
						$is_en
							? sprintf( '<strong>Invalid 2FA Code:</strong> Check your authenticator time or use a recovery code (%d attempts left).', $remaining )
							: sprintf( '<strong>Kode 2FA Tidak Valid:</strong> Pastikan waktu perangkat sinkron atau gunakan kode pemulihan (sisa %d percobaan).', $remaining )
					);
				}

				if ( $verified ) {
					sosiologi_2fa_delete_challenge( $token );
					$GLOBALS['sosiologi_2fa_verified_uid'] = (int) $user->ID;

					wp_set_auth_cookie( $user->ID, ! empty( $challenge['remember'] ) );
					wp_set_current_user( $user->ID );
					do_action( 'wp_login', $user->user_login, $user );

					$requested = isset( $challenge['redirect_to'] ) ? (string) $challenge['redirect_to'] : '';
					$default   = admin_url( 'admin.php?page=portal-sosiologi' );
					$dest      = apply_filters( 'login_redirect', ( '' !== $requested ? $requested : $default ), $requested, $user );
					if ( empty( $dest ) ) {
						$dest = $default;
					}

					wp_safe_redirect( $dest );
					exit;
				}
			}
		}

		// Render halaman Langkah 2 memakai kerangka login_header / login_footer resmi WordPress
		// agar otomatis mewarisi desain kartu Prodi Sosiologi, switch ID/EN, dan footer.
		$form_action_args = array(
			'action'              => 'sosiologi_2fa',
			'sosiologi_2fa_token' => $token,
		);
		if ( isset( $_REQUEST['wp_lang'] ) && '' !== $_REQUEST['wp_lang'] ) {
			$form_action_args['wp_lang'] = sanitize_text_field( wp_unslash( $_REQUEST['wp_lang'] ) );
		}
		$form_action = add_query_arg( $form_action_args, wp_login_url() );
		$back_url    = isset( $_REQUEST['wp_lang'] ) && '' !== $_REQUEST['wp_lang']
			? add_query_arg( 'wp_lang', sanitize_text_field( wp_unslash( $_REQUEST['wp_lang'] ) ), wp_login_url() )
			: wp_login_url();

		login_header(
			$is_en ? 'Two-Factor Verification' : 'Verifikasi Dua Faktor',
			'',
			$errors
		);
		?>
		<form name="sosiologi_2fa_form" id="sosiologi2faForm" class="sl-2fa-form" action="<?php echo esc_url( $form_action ); ?>" method="post" autocomplete="off">
			<div class="sl-2fa-account-box">
				<span class="sl-2fa-account-dot" aria-hidden="true"></span>
				<span>
					<?php
					echo esc_html( $is_en ? 'Signing in as ' : 'Masuk sebagai ' );
					echo '<strong>' . esc_html( $user->user_login ) . '</strong>';
					?>
				</span>
			</div>

			<p class="sl-2fa-input-wrap">
				<label for="sosiologi_2fa_code">
					<?php echo esc_html( $is_en ? 'Authenticator Code / Recovery Code' : 'Kode Autentikator / Kode Pemulihan' ); ?>
				</label>
				<input
					type="text"
					name="sosiologi_2fa_code"
					id="sosiologi_2fa_code"
					class="input sl-2fa-code-input"
					value=""
					size="20"
					inputmode="text"
					autocomplete="one-time-code"
					autofocus="autofocus"
					required="required"
					placeholder="<?php echo esc_attr( $is_en ? '000000 or XXXX-XXXX' : '000000 atau XXXX-XXXX' ); ?>"
				/>
			</p>

			<input type="hidden" name="sosiologi_2fa_token" value="<?php echo esc_attr( $token ); ?>" />
			<?php wp_nonce_field( 'sosiologi_2fa_verify_' . $token, '_sosiologi_2fa_nonce' ); ?>

			<p class="submit">
				<input
					type="submit"
					name="sosiologi_2fa_submit"
					id="wp-submit"
					class="button button-primary button-large"
					value="<?php echo esc_attr( $is_en ? 'Verify & Sign In' : 'Verifikasi & Masuk' ); ?>"
				/>
			</p>
		</form>

		<p id="nav" class="sl-2fa-back-nav">
			<a href="<?php echo esc_url( $back_url ); ?>">
				&larr; <?php echo esc_html( $is_en ? 'Back to Sign In' : 'Kembali ke halaman masuk' ); ?>
			</a>
		</p>
		<?php
		login_footer( 'sosiologi_2fa_code' );
		exit;
	}
);

// =========================================================================
// 4. ANTI-JUDOL, ANTI-DEFACEMENT & MALICIOUS PAYLOAD SHIELD
// =========================================================================

/**
 * Mendeteksi pola judi online (JUDOL), cloaking SEO spam, redirect berbahaya, dan injeksi kode/webshell.
 *
 * @param string $content Teks/HTML yang diperiksa.
 * @return array{matched:bool, category:string, detail:string}
 */
function sosiologi_detect_malicious_payload( $content ) {
	if ( ! is_string( $content ) || '' === trim( $content ) ) {
		return array( 'matched' => false, 'category' => '', 'detail' => '' );
	}

	$judol_pattern = '/\b(?:'
		. 'slot[\s._-]*gacor|judi[\s._-]*online|bandar[\s._-]*togel|togel[\s._-]*online|'
		. 'situs[\s._-]*judi|agen[\s._-]*slot|daftar[\s._-]*slot|link[\s._-]*alternatif[\s._-]*slot|'
		. 'rtp[\s._-]*live[\s._-]*slot|deposit[\s._-]*pulsa[\s._-]*tanpa[\s._-]*potongan|'
		. 'scatter[\s._-]*hitam|mahjong[\s._-]*ways|zeus[\s._-]*slot|pragmatic[\s._-]*play|'
		. 'maxwin|sbobet|bola88|poker[\s._-]*online|casino[\s._-]*online|situs[\s._-]*gacor'
		. ')\b/iu';

	if ( preg_match( $judol_pattern, $content, $m ) ) {
		return array(
			'matched'  => true,
			'category' => 'judol_spam',
			'detail'   => $m[0],
		);
	}

	$injection_patterns = array(
		'obfuscated_js'   => '/<script\b[^>]*>.*?(?:eval\s*\(|String\.fromCharCode|document\.write\s*\(\s*unescape|atob\s*\().*?<\/script>/is',
		'js_redirect'     => '/<script\b[^>]*>.*?(?:window\.location(?:\.href)?|top\.location)\s*=\s*[\'"]https?:\/\/(?!localhost)/is',
		'hidden_seo_spam' => '/<(?:div|span|p|a)\b[^>]*style\s*=\s*[\'"][^\'"]*(?:display\s*:\s*none|left\s*:\s*-\d{3,5}px)[^\'"]*[\'"][^>]*>.*?(?:<a\s+href=[\'"]https?:\/\/)/is',
		'php_code_inject' => '/<\?(?:php|=)\s.*?(?:eval|base64_decode|shell_exec|system|passthru|gzinflate)\s*\(/is',
	);

	foreach ( $injection_patterns as $cat => $regex ) {
		if ( preg_match( $regex, $content ) ) {
			return array(
				'matched'  => true,
				'category' => $cat,
				'detail'   => $cat,
			);
		}
	}

	return array( 'matched' => false, 'category' => '', 'detail' => '' );
}

/**
 * Blokir penyimpanan post/laman yang mengandung konten JUDOL atau injeksi skrip berbahaya.
 */
add_filter(
	'wp_insert_post_empty_content',
	function ( $maybe_empty, $postarr ) {
		if ( ! is_array( $postarr ) ) {
			return $maybe_empty;
		}
		$post_type = isset( $postarr['post_type'] ) ? (string) $postarr['post_type'] : 'post';
		if ( 'revision' === $post_type ) {
			return $maybe_empty;
		}

		$blob = ( isset( $postarr['post_title'] ) ? $postarr['post_title'] : '' ) . "\n"
			. ( isset( $postarr['post_content'] ) ? $postarr['post_content'] : '' ) . "\n"
			. ( isset( $postarr['post_excerpt'] ) ? $postarr['post_excerpt'] : '' );

		$check = sosiologi_detect_malicious_payload( $blob );
		if ( $check['matched'] ) {
			sosiologi_security_log(
				'judol_blocked',
				'critical',
				sprintf( 'Upaya injeksi konten berbahaya (%s: %s) pada tipe "%s" diblokir.', $check['category'], $check['detail'], $post_type ),
				array( 'post_type' => $post_type, 'category' => $check['category'] ),
				true
			);
			return true;
		}

		return $maybe_empty;
	},
	10,
	2
);

/**
 * Blokir komentar spam JUDOL / injeksi skrip sebelum tersimpan ke database.
 */
add_filter(
	'preprocess_comment',
	function ( $commentdata ) {
		$blob  = ( isset( $commentdata['comment_content'] ) ? $commentdata['comment_content'] : '' ) . ' '
			. ( isset( $commentdata['comment_author'] ) ? $commentdata['comment_author'] : '' ) . ' '
			. ( isset( $commentdata['comment_author_url'] ) ? $commentdata['comment_author_url'] : '' );
		$check = sosiologi_detect_malicious_payload( $blob );
		if ( $check['matched'] ) {
			sosiologi_security_log(
				'judol_comment_blocked',
				'high',
				sprintf( 'Komentar berisi pola berbahaya (%s) diblokir.', $check['category'] ),
				array( 'category' => $check['category'] ),
				false
			);
			wp_die(
				esc_html__( 'Komentar ditolak oleh sistem keamanan karena mengandung pola terlarang.', 'sosiologi' ),
				esc_html__( 'Komentar Diblokir', 'sosiologi' ),
				array( 'response' => 403 )
			);
		}
		return $commentdata;
	}
);

/**
 * Lindungi opsi kritis (judul situs, deskripsi, URL, pengaturan portal) dari injeksi JUDOL/skrip.
 */
add_filter(
	'pre_update_option',
	function ( $value, $option, $old_value ) {
		$protected = array( 'blogname', 'blogdescription', 'siteurl', 'home', 'sosiologi_site_settings' );
		if ( ! in_array( $option, $protected, true ) ) {
			return $value;
		}
		$serialized = is_scalar( $value ) ? (string) $value : wp_json_encode( $value );
		$check      = sosiologi_detect_malicious_payload( (string) $serialized );
		if ( $check['matched'] ) {
			sosiologi_security_log(
				'option_injection_blocked',
				'critical',
				sprintf( 'Upaya injeksi berbahaya (%s) pada opsi "%s" diblokir otomatis.', $check['category'], $option ),
				array( 'option' => $option, 'category' => $check['category'] ),
				true
			);
			return $old_value;
		}
		return $value;
	},
	10,
	3
);

/**
 * Blokir unggahan file skrip/PHP/ekstensi ganda dan file polyglot yang menyembunyikan tag <?php.
 */
add_filter(
	'wp_handle_upload_prefilter',
	function ( $file ) {
		if ( empty( $file['name'] ) ) {
			return $file;
		}

		$name = strtolower( (string) $file['name'] );

		// Blokir ekstensi berbahaya atau ekstensi ganda seperti shell.php.jpg
		if ( preg_match( '/\.(?:php|phtml|phar|php[3-8]|phps|shtml|cgi|pl|py|jsp|asp|aspx|exe|sh|bat|cmd|ps1|htaccess)(?:\.|$)/i', $name ) ) {
			sosiologi_security_log(
				'upload_blocked',
				'critical',
				sprintf( 'Unggahan file dengan ekstensi terlarang ditolak: %s.', $file['name'] ),
				array( 'filename' => $file['name'] ),
				true
			);
			$file['error'] = __( 'Keamanan: Jenis file ini tidak diizinkan untuk diunggah.', 'sosiologi' );
			return $file;
		}

		// Periksa 4 KB awal file dari kemungkinan tag PHP terselubung (polyglot webshell)
		if ( ! empty( $file['tmp_name'] ) && is_readable( $file['tmp_name'] ) ) {
			$head = file_get_contents( $file['tmp_name'], false, null, 0, 4096 );
			if ( is_string( $head ) && preg_match( '/<\?(?:php|=)/i', $head ) ) {
				sosiologi_security_log(
					'upload_polyglot_blocked',
					'critical',
					sprintf( 'Unggahan file mengandung kode PHP tersembunyi ditolak: %s.', $file['name'] ),
					array( 'filename' => $file['name'] ),
					true
				);
				$file['error'] = __( 'Keamanan: File ditolak karena mengandung potongan kode skrip berbahaya.', 'sosiologi' );
			}
		}

		return $file;
	}
);

// =========================================================================
// 5. ADMIN CREATION, ROLE ESCALATION & HOMEPAGE TAMPER ALERTS
// =========================================================================

add_action(
	'user_register',
	function ( $user_id ) {
		$user = get_userdata( $user_id );
		if ( $user && in_array( 'administrator', (array) $user->roles, true ) ) {
			sosiologi_security_log(
				'admin_created',
				'critical',
				sprintf( 'Akun Administrator baru dibuat: %s (%s).', $user->user_login, $user->user_email ),
				array( 'user_id' => $user_id, 'email' => $user->user_email ),
				true
			);
		}
	},
	20
);

add_action(
	'set_user_role',
	function ( $user_id, $role, $old_roles ) {
		if ( 'administrator' === $role && ! in_array( 'administrator', (array) $old_roles, true ) ) {
			$user = get_userdata( $user_id );
			sosiologi_security_log(
				'role_escalated',
				'critical',
				sprintf( 'Hak akses akun %s ditingkatkan menjadi Administrator.', $user ? $user->user_login : '#' . $user_id ),
				array( 'user_id' => $user_id, 'old_roles' => (array) $old_roles ),
				true
			);
		}
	},
	20,
	3
);

add_action(
	'add_user_role',
	function ( $user_id, $role ) {
		if ( 'administrator' === $role ) {
			$user = get_userdata( $user_id );
			sosiologi_security_log(
				'role_escalated',
				'critical',
				sprintf( 'Role Administrator ditambahkan pada akun %s.', $user ? $user->user_login : '#' . $user_id ),
				array( 'user_id' => $user_id ),
				true
			);
		}
	},
	20,
	2
);

foreach ( array( 'page_on_front', 'show_on_front', 'siteurl', 'home' ) as $sosiologi_watched_opt ) {
	add_action(
		'update_option_' . $sosiologi_watched_opt,
		function ( $old_val, $new_val ) use ( $sosiologi_watched_opt ) {
			if ( (string) $old_val === (string) $new_val ) {
				return;
			}
			sosiologi_security_log(
				'homepage_changed',
				'high',
				sprintf( 'Pengaturan kritis "%s" berubah dari "%s" menjadi "%s".', $sosiologi_watched_opt, (string) $old_val, (string) $new_val ),
				array( 'option' => $sosiologi_watched_opt, 'old' => $old_val, 'new' => $new_val ),
				true
			);
		},
		10,
		2
	);
}

// =========================================================================
// 6. RUNTIME SECURITY HEADERS (LAPIS PHP SEBAGAI CADANGAN APACHE)
// =========================================================================

function sosiologi_send_security_headers() {
	if ( headers_sent() ) {
		return;
	}
	if ( function_exists( 'header_remove' ) ) {
		@header_remove( 'X-Powered-By' );
	}
	// Jika Apache mod_headers aktif, header utama sudah diatur melalui .htaccess agar tidak duplikat.
	if ( function_exists( 'apache_get_modules' ) && in_array( 'mod_headers', (array) apache_get_modules(), true ) ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: geolocation=(), microphone=(), camera=(), payment=(), usb=()' );
	if ( is_ssl() ) {
		header( 'Strict-Transport-Security: max-age=31536000; includeSubDomains' );
	}
}
add_action( 'send_headers', 'sosiologi_send_security_headers', 1 );
add_action( 'admin_init', 'sosiologi_send_security_headers', 1 );
