<?php
/**
 * Penyeragaman Tampilan Global Dashboard & Layar wp-admin WordPress
 * agar konsisten dengan desain sistem Program Studi Sosiologi FISIP UNTAD.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Memuat Google Fonts, stylesheet tema wp-admin global, dan helper JS ringan.
 */
function sosiologi_enqueue_global_wp_admin_theme() {
	$theme_dir = get_template_directory();
	$theme_uri = get_template_directory_uri();
	$css_path  = $theme_dir . '/assets/css/sosiologi-wp-admin.css';
	$js_path   = $theme_dir . '/assets/js/sosiologi-wp-admin.js';
	$site      = function_exists( 'sosiologi_get_site_settings' ) ? sosiologi_get_site_settings() : array();
	$logo_url  = ! empty( $site['logo_url'] ) ? $site['logo_url'] : ( $theme_uri . '/assets/images/logo.jpeg' );

	wp_enqueue_style(
		'sosiologi-wp-admin-fonts',
		'https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'sosiologi-wp-admin-css',
		$theme_uri . '/assets/css/sosiologi-wp-admin.css',
		array( 'sosiologi-wp-admin-fonts', 'admin-bar' ),
		file_exists( $css_path ) ? (string) filemtime( $css_path ) : '1.0.0'
	);

	$inline_vars = sprintf(
		':root { --swp-logo-url: url("%s"); }',
		esc_url( $logo_url )
	);
	wp_add_inline_style( 'sosiologi-wp-admin-css', $inline_vars );

	wp_enqueue_script(
		'sosiologi-wp-admin-js',
		$theme_uri . '/assets/js/sosiologi-wp-admin.js',
		array(),
		file_exists( $js_path ) ? (string) filemtime( $js_path ) : '1.0.0',
		true
	);
}
add_action( 'admin_enqueue_scripts', 'sosiologi_enqueue_global_wp_admin_theme', 99 );

/**
 * Memuat styling Admin Bar jika admin bar tampil di sisi frontend.
 */
function sosiologi_enqueue_frontend_adminbar_accent() {
	if ( ! is_admin_bar_showing() ) {
		return;
	}
	$css = '
		#wpadminbar {
			background: linear-gradient(90deg, #6D161F 0%, #8B1D2C 100%) !important;
			border-bottom: 2px solid #F2B705 !important;
		}
		#wpadminbar .ab-item,
		#wpadminbar a.ab-item,
		#wpadminbar > #wp-toolbar span.ab-label,
		#wpadminbar .ab-icon::before {
			color: #FFFFFF !important;
		}
		#wpadminbar li:hover > .ab-item,
		#wpadminbar .ab-top-menu > li.hover > .ab-item {
			background: rgba(255, 255, 255, 0.16) !important;
			color: #F2B705 !important;
			border-radius: 0 !important;
		}
		#wpadminbar .menupop .ab-sub-wrapper {
			background: #FFFFFF !important;
			border: 1px solid #E5E7EB !important;
			border-top: 3px solid #F2B705 !important;
			border-radius: 0 0 12px 12px !important;
			box-shadow: 0 16px 40px rgba(15, 23, 42, 0.18) !important;
			padding: 8px !important;
			min-width: 220px !important;
		}
		#wpadminbar .quicklinks .menupop ul li .ab-item,
		#wpadminbar .quicklinks .menupop ul li a.ab-item {
			color: #374151 !important;
			font-weight: 600 !important;
			padding: 8px 12px !important;
			height: auto !important;
			line-height: 1.4 !important;
			border-radius: 8px !important;
		}
		#wpadminbar .quicklinks .menupop ul li a.ab-item:hover {
			background: rgba(139, 29, 44, 0.08) !important;
			color: #8B1D2C !important;
		}
		#wpadminbar #wp-admin-bar-my-account.with-avatar #wp-admin-bar-user-actions > li {
			margin-left: 0 !important;
			width: 100% !important;
		}
		#wpadminbar #wp-admin-bar-user-info {
			background: #F9FAFB !important;
			border: 1px solid #EEF2F6 !important;
			border-radius: 10px !important;
			margin: 0 0 8px 0 !important;
		}
		#wpadminbar #wp-admin-bar-user-info > a.ab-item {
			display: flex !important;
			align-items: center !important;
			gap: 12px !important;
			padding: 10px 12px !important;
		}
		#wpadminbar #wp-admin-bar-user-info .avatar {
			position: static !important;
			width: 40px !important;
			height: 40px !important;
			border-radius: 50% !important;
			margin: 0 !important;
		}
		#wpadminbar #wp-admin-bar-user-info .display-name {
			color: #111827 !important;
			font-weight: 700 !important;
		}
		#wpadminbar #wp-admin-bar-logout {
			margin-top: 6px !important;
			padding-top: 6px !important;
			border-top: 1px solid #EEF2F6 !important;
		}
		#wpadminbar #wp-admin-bar-logout > a.ab-item {
			color: #B91C1C !important;
		}
		#wpadminbar #wp-admin-bar-logout > a.ab-item:hover {
			background: #FEF2F2 !important;
			color: #991B1B !important;
		}
	';
	wp_add_inline_style( 'admin-bar', $css );
}
add_action( 'wp_enqueue_scripts', 'sosiologi_enqueue_frontend_adminbar_accent', 30 );

/**
 * Menambahkan class identitas tema pada body wp-admin (aman untuk Gutenberg).
 *
 * @param string $classes
 * @return string
 */
function sosiologi_wp_admin_body_class( $classes ) {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && method_exists( $screen, 'is_block_editor' ) && $screen->is_block_editor() ) {
		return $classes . ' sosiologi-wp-block-editor';
	}
	return $classes . ' sosiologi-wp-admin';
}
add_filter( 'admin_body_class', 'sosiologi_wp_admin_body_class' );

/**
 * Menyesuaikan teks footer kiri di seluruh wp-admin.
 *
 * @return string
 */
function sosiologi_custom_admin_footer_text() {
	$site = function_exists( 'sosiologi_get_site_settings' ) ? sosiologi_get_site_settings() : array();
	$name = ! empty( $site['site_name'] ) ? $site['site_name'] : 'Program Studi Sosiologi Universitas Tadulako';
	return '<span class="swp-footer-brand"><span class="swp-dot"></span> Portal Administrasi <strong>' . esc_html( $name ) . '</strong></span>';
}
add_filter( 'admin_footer_text', 'sosiologi_custom_admin_footer_text' );

/**
 * Menambahkan widget ringkasan Portal Sosiologi di Dashboard utama wp-admin.
 */
function sosiologi_register_dashboard_overview_widget() {
	if ( ! function_exists( 'sosiologi_user_can_module' ) || ! sosiologi_user_can_module( 'portal' ) ) {
		return;
	}

	wp_add_dashboard_widget(
		'sosiologi_dashboard_portal_widget',
		'Portal Terpadu Program Studi Sosiologi',
		'sosiologi_render_dashboard_portal_widget',
		null,
		null,
		'normal',
		'high'
	);
}
add_action( 'wp_dashboard_setup', 'sosiologi_register_dashboard_overview_widget' );

/**
 * Render isi widget ringkasan Portal Sosiologi di halaman Dashboard WordPress.
 */
function sosiologi_render_dashboard_portal_widget() {
	$site      = function_exists( 'sosiologi_get_site_settings' ) ? sosiologi_get_site_settings() : array();
	$logo_url  = ! empty( $site['logo_url'] ) ? $site['logo_url'] : ( get_template_directory_uri() . '/assets/images/logo.jpeg' );
	$dosen     = function_exists( 'sosiologi_get_dosen_items' ) ? count( sosiologi_get_dosen_items() ) : 0;
	$tendik    = function_exists( 'sosiologi_get_tendik_items' ) ? count( sosiologi_get_tendik_items() ) : 0;
	$riset     = function_exists( 'sosiologi_get_penelitian_items' ) ? count( sosiologi_get_penelitian_items() ) : 0;
	$pengabd   = function_exists( 'sosiologi_get_pengabdian_items' ) ? count( sosiologi_get_pengabdian_items() ) : 0;
	$inbox     = function_exists( 'sosiologi_get_pesan_kontak_items' ) ? sosiologi_get_pesan_kontak_items( 'any' ) : array();
	$unread    = count( array_filter( $inbox, function ( $m ) { return isset( $m['status_baca'] ) && 'baru' === $m['status_baca']; } ) );
	?>
	<div class="swp-dash-card">
		<div class="swp-dash-hero">
			<div class="swp-dash-hero-left">
				<img src="<?php echo esc_url( $logo_url ); ?>" alt="Logo Prodi Sosiologi" class="swp-dash-logo">
				<div>
					<h3>Selamat Datang di Dashboard Admin</h3>
					<p>Kelola seluruh data dosen, penelitian, pengabdian, dokumen akademik, menu navigasi, header, footer, dan laman publik dari Portal Sosiologi.</p>
				</div>
			</div>
			<div class="swp-dash-hero-actions">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=portal-sosiologi' ) ); ?>" class="swp-dash-btn swp-dash-btn-gold">Buka Portal Sosiologi →</a>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener" class="swp-dash-btn swp-dash-btn-ghost">Lihat Website ↗</a>
			</div>
		</div>

		<div class="swp-dash-metrics">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=portal-sosiologi-data&module=dosen' ) ); ?>" class="swp-dash-stat">
				<strong><?php echo esc_html( $dosen ); ?></strong>
				<span>Dosen</span>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=portal-sosiologi-data&module=tendik' ) ); ?>" class="swp-dash-stat">
				<strong><?php echo esc_html( $tendik ); ?></strong>
				<span>Tendik</span>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=portal-sosiologi-data&module=penelitian' ) ); ?>" class="swp-dash-stat">
				<strong><?php echo esc_html( $riset ); ?></strong>
				<span>Penelitian</span>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=portal-sosiologi-data&module=pengabdian' ) ); ?>" class="swp-dash-stat">
				<strong><?php echo esc_html( $pengabd ); ?></strong>
				<span>Pengabdian</span>
			</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=portal-sosiologi-data&module=pesan_kontak' ) ); ?>" class="swp-dash-stat is-highlight">
				<strong><?php echo esc_html( $unread ); ?></strong>
				<span>Pesan Baru</span>
			</a>
		</div>

		<div class="swp-dash-shortcuts">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=portal-sosiologi-data' ) ); ?>">DataTable &amp; Excel (.xlsx)</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=portal-sosiologi-settings' ) ); ?>">Pengaturan Situs &amp; Hero</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=portal-sosiologi-header-menu' ) ); ?>">Header &amp; Menu Navigasi</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=portal-sosiologi-footer-contact' ) ); ?>">Footer &amp; Peta Kontak</a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=portal-sosiologi-pages' ) ); ?>">Manajemen Laman</a>
			<?php if ( sosiologi_user_can_module( 'roles' ) ) : ?>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=portal-sosiologi-roles' ) ); ?>">Role &amp; Hak Akses</a>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

/**
 * Mengubah panel sambutan bawaan WordPress di Dashboard menjadi banner Sosiologi yang ringkas & konsisten.
 */
function sosiologi_custom_welcome_panel() {
	remove_action( 'welcome_panel', 'wp_welcome_panel' );
}
add_action( 'admin_init', 'sosiologi_custom_welcome_panel' );
