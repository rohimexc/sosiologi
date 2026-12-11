<?php
/**
 * Kustomisasi Halaman Login, Lupa Kata Sandi, dan Reset Kata Sandi WordPress
 * agar selaras dengan desain sistem Program Studi Sosiologi FISIP UNTAD.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Mengambil konteks aksi aktif pada wp-login.php.
 *
 * @return string
 */
function sosiologi_get_login_action() {
	return isset( $_REQUEST['action'] ) ? sanitize_key( wp_unslash( $_REQUEST['action'] ) ) : 'login';
}

/**
 * Mendeteksi apakah tampilan login sedang memakai bahasa Inggris.
 *
 * @return bool
 */
function sosiologi_login_is_english() {
	if ( isset( $_GET['wp_lang'] ) ) {
		$lang = sanitize_text_field( wp_unslash( $_GET['wp_lang'] ) );
		return ( 0 === strpos( $lang, 'en' ) );
	}
	$locale = function_exists( 'determine_locale' ) ? determine_locale() : get_locale();
	return ( 0 === strpos( (string) $locale, 'en' ) );
}

/**
 * Membuat URL pindah bahasa langsung (ID / EN) dengan mempertahankan parameter login aktif.
 *
 * @param string $wp_lang Kode locale WordPress ('id_ID' atau 'en_US').
 * @return string
 */
function sosiologi_get_login_lang_url( $wp_lang ) {
	$params = array( 'wp_lang' => $wp_lang );
	foreach ( array( 'action', 'redirect_to', 'reauth', 'interim-login', 'key', 'login', 'checkemail', 'sosiologi_2fa_token' ) as $arg ) {
		if ( isset( $_GET[ $arg ] ) && '' !== $_GET[ $arg ] ) {
			$params[ $arg ] = sanitize_text_field( wp_unslash( $_GET[ $arg ] ) );
		}
	}
	return add_query_arg( $params, wp_login_url() );
}

/**
 * Mengubah URL logo pada halaman login menuju beranda situs.
 *
 * @return string
 */
function sosiologi_login_logo_url() {
	return home_url( '/' );
}
add_filter( 'login_headerurl', 'sosiologi_login_logo_url' );

/**
 * Mengubah teks atribut/title logo pada halaman login secara dinamis.
 *
 * @return string
 */
function sosiologi_login_logo_text() {
	$site = function_exists( 'sosiologi_get_site_settings' ) ? sosiologi_get_site_settings() : array();
	return ! empty( $site['site_name'] ) ? $site['site_name'] : 'Program Studi Sosiologi Universitas Tadulako';
}
add_filter( 'login_headertext', 'sosiologi_login_logo_text' );

/**
 * Menyesuaikan judul tab browser pada halaman login & lupa sandi.
 *
 * @param string $title
 * @return string
 */
function sosiologi_login_page_title( $title ) {
	$action   = sosiologi_get_login_action();
	$is_en    = sosiologi_login_is_english();
	$site     = function_exists( 'sosiologi_get_site_settings' ) ? sosiologi_get_site_settings() : array();
	$sitename = ! empty( $site['site_name'] ) ? $site['site_name'] : get_bloginfo( 'name' );

	switch ( $action ) {
		case 'lostpassword':
		case 'retrievepassword':
			return ( $is_en ? 'Forgot Password — ' : 'Lupa Kata Sandi — ' ) . $sitename;
		case 'rp':
		case 'resetpass':
			return ( $is_en ? 'Reset Password — ' : 'Atur Ulang Kata Sandi — ' ) . $sitename;
		case 'sosiologi_2fa':
			return ( $is_en ? 'Two-Factor Verification — ' : 'Verifikasi Dua Faktor — ' ) . $sitename;
		case 'register':
			return ( $is_en ? 'Register — ' : 'Pendaftaran Akun — ' ) . $sitename;
		default:
			return ( $is_en ? 'Portal Login — ' : 'Masuk Portal — ' ) . $sitename;
	}
}
add_filter( 'login_title', 'sosiologi_login_page_title' );

/**
 * Menambahkan class identifikasi tema, bahasa, dan aksi pada body wp-login.php.
 *
 * @param array $classes
 * @return array
 */
function sosiologi_login_body_classes( $classes ) {
	$classes[] = 'sosiologi-login-page';
	$classes[] = 'sosiologi-login-action-' . sosiologi_get_login_action();
	$classes[] = sosiologi_login_is_english() ? 'sosiologi-lang-en' : 'sosiologi-lang-id';
	return $classes;
}
add_filter( 'login_body_class', 'sosiologi_login_body_classes' );

/**
 * Memuat Google Fonts, FontAwesome, CSS, dan JS kustom untuk halaman login.
 */
function sosiologi_login_enqueue_assets() {
	$theme_dir = get_template_directory();
	$theme_uri = get_template_directory_uri();
	$css_path  = $theme_dir . '/assets/css/sosiologi-login.css';
	$js_path   = $theme_dir . '/assets/js/sosiologi-login.js';
	$site      = function_exists( 'sosiologi_get_site_settings' ) ? sosiologi_get_site_settings() : array();
	$logo_url  = ! empty( $site['logo_url'] ) ? $site['logo_url'] : ( $theme_uri . '/assets/images/logo.jpeg' );

	wp_enqueue_style(
		'sosiologi-login-fonts',
		'https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'sosiologi-login-fa',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
		array(),
		'6.4.0'
	);

	wp_enqueue_style(
		'sosiologi-login-css',
		$theme_uri . '/assets/css/sosiologi-login.css',
		array( 'login', 'sosiologi-login-fonts', 'sosiologi-login-fa' ),
		file_exists( $css_path ) ? (string) filemtime( $css_path ) : '1.0.0'
	);

	$inline_css = sprintf(
		':root { --sl-logo-url: url("%s"); }',
		esc_url( $logo_url )
	);
	wp_add_inline_style( 'sosiologi-login-css', $inline_css );

	wp_enqueue_script(
		'sosiologi-login-js',
		$theme_uri . '/assets/js/sosiologi-login.js',
		array(),
		file_exists( $js_path ) ? (string) filemtime( $js_path ) : '1.0.0',
		true
	);
	wp_localize_script(
		'sosiologi-login-js',
		'SosiologiLoginCfg',
		array(
			'isEn'            => sosiologi_login_is_english(),
			'userPlaceholder' => sosiologi_login_is_english() ? 'Enter username or email...' : 'Masukkan username atau email...',
			'passPlaceholder' => sosiologi_login_is_english() ? 'Enter password...' : 'Masukkan kata sandi...',
			'loadingText'     => sosiologi_login_is_english() ? 'Processing...' : 'Memproses...',
		)
	);
}
add_action( 'login_enqueue_scripts', 'sosiologi_login_enqueue_assets' );

/**
 * Menampilkan switch bahasa ID/EN di pojok kanan atas card serta header identitas prodi.
 *
 * @param string $message
 * @return string
 */
function sosiologi_login_custom_message( $message ) {
	$action    = sosiologi_get_login_action();
	$is_en     = sosiologi_login_is_english();
	$site      = function_exists( 'sosiologi_get_site_settings' ) ? sosiologi_get_site_settings() : array();
	$site_name = ! empty( $site['site_name'] ) ? $site['site_name'] : 'Program Studi Sosiologi FISIP UNTAD';
	$logo_url  = ! empty( $site['logo_url'] ) ? $site['logo_url'] : ( get_template_directory_uri() . '/assets/images/logo.jpeg' );

	$heading = $is_en ? 'Portal Sign In' : 'Masuk Portal';
	$desc    = $is_en ? 'Sign in to manage website content and academic data.' : 'Masuk untuk mengelola konten dan data program studi.';

	if ( in_array( $action, array( 'lostpassword', 'retrievepassword' ), true ) ) {
		$heading = $is_en ? 'Forgot Password?' : 'Lupa Kata Sandi?';
		$desc    = $is_en ? 'A reset link will be sent to your registered email.' : 'Tautan pemulihan akan dikirim ke email terdaftar Anda.';
	} elseif ( in_array( $action, array( 'rp', 'resetpass' ), true ) ) {
		$heading = $is_en ? 'Create New Password' : 'Buat Sandi Baru';
		$desc    = $is_en ? 'Use a strong, memorable password combination.' : 'Gunakan kombinasi kata sandi yang kuat dan mudah diingat.';
	} elseif ( 'sosiologi_2fa' === $action ) {
		$heading = $is_en ? 'Two-Factor Verification' : 'Verifikasi Dua Faktor';
		$desc    = $is_en ? 'Enter the 6-digit code from your authenticator app or a recovery code.' : 'Masukkan 6 digit kode dari aplikasi autentikator atau kode pemulihan Anda.';
	} elseif ( 'register' === $action ) {
		$heading = $is_en ? 'Create Account' : 'Daftar Akun';
		$desc    = ( $is_en ? 'Complete the details below to register on ' : 'Lengkapi data untuk membuat akun pada ' ) . $site_name . '.';
	}

	$url_id = sosiologi_get_login_lang_url( 'id_ID' );
	$url_en = sosiologi_get_login_lang_url( 'en_US' );

	ob_start();
	?>
	<div class="sl-lang-toggle" role="group" aria-label="<?php echo esc_attr( $is_en ? 'Switch Language' : 'Pilih Bahasa' ); ?>">
		<a href="<?php echo esc_url( $url_id ); ?>" class="sl-lang-btn<?php echo ! $is_en ? ' is-active' : ''; ?>" title="Bahasa Indonesia">ID</a>
		<a href="<?php echo esc_url( $url_en ); ?>" class="sl-lang-btn<?php echo $is_en ? ' is-active' : ''; ?>" title="English (United States)">EN</a>
	</div>

	<div class="sl-brand-header">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="sl-logo-badge" title="<?php echo esc_attr( $site_name ); ?>">
			<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $site_name ); ?>">
		</a>
		<h2 class="sl-title"><?php echo esc_html( $heading ); ?></h2>
		<p class="sl-subtitle"><?php echo esc_html( $desc ); ?></p>
	</div>
	<?php
	$brand_html = ob_get_clean();

	return $brand_html . $message;
}
add_filter( 'login_message', 'sosiologi_login_custom_message' );

/**
 * Menambahkan footer hak cipta di bawah box login.
 */
function sosiologi_login_custom_footer() {
	$footer    = function_exists( 'sosiologi_get_footer_settings' ) ? sosiologi_get_footer_settings() : array();
	$copy_name = ! empty( $footer['copyright_text'] ) ? $footer['copyright_text'] : 'Program Studi Sosiologi Universitas Tadulako';
	?>
	<div class="sl-footer-meta">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( $copy_name ); ?></p>
	</div>
	<?php
}
add_action( 'login_footer', 'sosiologi_login_custom_footer' );
