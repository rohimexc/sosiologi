<?php
/**
 * Role dan Hak Akses Portal Sosiologi.
 *
 * Mengelola capability granular per modul dan role khusus Program Studi Sosiologi
 * serta memastikannya tetap sinkron untuk Administrator dan role custom.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SOSIOLOGI_ROLES_VERSION_OPTION', 'sosiologi_roles_version' );
define( 'SOSIOLOGI_ROLES_VERSION', '1.0.0' );

/**
 * Daftar seluruh capability Portal Sosiologi beserta label dan deskripsinya.
 *
 * @return array<string, array{label:string, description:string, group:string}>
 */
function sosiologi_get_capabilities_catalog() {
	return array(
		'sosiologi_access_portal'  => array(
			'label'       => 'Akses Dashboard Portal Sosiologi',
			'description' => 'Mengizinkan pengguna masuk ke menu Portal Sosiologi dan melihat ringkasan data.',
			'group'       => 'Umum',
		),
		'sosiologi_manage_sdm'     => array(
			'label'       => 'Kelola SDM (Dosen & Tendik)',
			'description' => 'Tambah, ubah, dan hapus data Tenaga Pendidik (Dosen) dan Tenaga Kependidikan.',
			'group'       => 'Data Akademik & SDM',
		),
		'sosiologi_manage_riset'   => array(
			'label'       => 'Kelola Riset, Pengabdian & Publikasi',
			'description' => 'Kelola Penelitian, Pengabdian Masyarakat, Publikasi, Buku, Policy Brief, dan Sosiologi in Media.',
			'group'       => 'Data Akademik & SDM',
		),
		'sosiologi_manage_akademik' => array(
			'label'       => 'Kelola Dokumen & Jadwal Akademik',
			'description' => 'Kelola Panduan TA, Jadwal Pendaftaran/Ujian TA, Kalender Akademik, Kurikulum PDF, dan CPL PDF.',
			'group'       => 'Data Akademik & SDM',
		),
		'sosiologi_manage_media_post' => array(
			'label'       => 'Kelola Berita & Hero Slider',
			'description' => 'Kelola Foto Hero Slider, Berita/Post, dan media publikasi.',
			'group'       => 'Konten & Publikasi',
		),
		'sosiologi_manage_pages'   => array(
			'label'       => 'Kelola Konten Laman Statis',
			'description' => 'Kelola Visi Misi, Sejarah, Struktur Organisasi, Fasilitas, Lab, dan Sinkronisasi Laman WordPress.',
			'group'       => 'Konten & Tampilan',
		),
		'sosiologi_manage_layout'  => array(
			'label'       => 'Kelola Header, Menu & Footer',
			'description' => 'Kelola navigasi menu, logo header, CTA, link cepat footer, dan peta lokasi.',
			'group'       => 'Konten & Tampilan',
		),
		'sosiologi_manage_settings' => array(
			'label'       => 'Kelola Pengaturan Situs & Hero',
			'description' => 'Kelola identitas prodi, video & slider hero, statistik home, WhatsApp, dan media sosial.',
			'group'       => 'Sistem & Pengaturan',
		),
		'sosiologi_manage_kontak'  => array(
			'label'       => 'Kelola Info Kontak & Kotak Masuk',
			'description' => 'Lihat, tandai dibaca, ekspor, atau hapus pesan dari form Kontak Website.',
			'group'       => 'Komunikasi',
		),
		'sosiologi_import_export'  => array(
			'label'       => 'Import & Export Excel (.xlsx)',
			'description' => 'Unduh template Excel, ekspor seluruh data ke .xlsx, dan import massal data.',
			'group'       => 'Sistem & Pengaturan',
		),
		'sosiologi_manage_roles'   => array(
			'label'       => 'Kelola Role & Hak Akses',
			'description' => 'Mengatur matriks capability per role dan menetapkan role Portal Sosiologi ke pengguna.',
			'group'       => 'Sistem & Pengaturan',
		),
	);
}

/**
 * Definisi role default Portal Sosiologi beserta capability bawaan.
 *
 * @return array<string, array{name:string, base_wp_caps:array, caps:array}>
 */
function sosiologi_get_default_roles_definition() {
	$all_portal_caps = array_keys( sosiologi_get_capabilities_catalog() );

	return array(
		'sosiologi_admin' => array(
			'name'         => 'Admin Portal Sosiologi',
			'description'  => 'Pengelola penuh seluruh data, laman, menu, header, footer, kontak, dan Excel (tanpa akses instal plugin/tema inti).',
			'base_wp_caps' => array(
				'read'                   => true,
				'upload_files'           => true,
				'edit_posts'             => true,
				'edit_others_posts'      => true,
				'publish_posts'          => true,
				'read_private_posts'     => true,
				'delete_posts'           => true,
				'delete_others_posts'    => true,
				'edit_published_posts'   => true,
				'delete_published_posts' => true,
				'edit_pages'             => true,
				'edit_others_pages'      => true,
				'publish_pages'          => true,
				'edit_published_pages'   => true,
				'delete_pages'           => true,
				'manage_categories'      => true,
			),
			'caps'         => array_diff( $all_portal_caps, array( 'sosiologi_manage_roles' ) ),
		),
		'sosiologi_editor_akademik' => array(
			'name'         => 'Operator Akademik & SDM',
			'description'  => 'Mengelola Dosen, Tendik, Panduan TA, Jadwal Ujian TA, Kalender Akademik, Kurikulum, CPL, serta Import/Export Excel.',
			'base_wp_caps' => array(
				'read'         => true,
				'upload_files' => true,
				'edit_posts'   => true,
			),
			'caps'         => array(
				'sosiologi_access_portal',
				'sosiologi_manage_sdm',
				'sosiologi_manage_akademik',
				'sosiologi_import_export',
			),
		),
		'sosiologi_editor_riset' => array(
			'name'         => 'Operator Riset & Publikasi',
			'description'  => 'Mengelola Penelitian, Pengabdian Masyarakat, Publikasi, Buku, Policy Brief, Sosiologi in Media, Berita, dan Excel.',
			'base_wp_caps' => array(
				'read'                   => true,
				'upload_files'           => true,
				'edit_posts'             => true,
				'publish_posts'          => true,
				'edit_published_posts'   => true,
				'delete_posts'           => true,
				'delete_published_posts' => true,
			),
			'caps'         => array(
				'sosiologi_access_portal',
				'sosiologi_manage_riset',
				'sosiologi_manage_media_post',
				'sosiologi_import_export',
			),
		),
		'sosiologi_staff_kontak' => array(
			'name'         => 'Staf Layanan & Kontak',
			'description'  => 'Memantau kotak masuk pesan kontak, informasi layanan kampus, dan ringkasan portal.',
			'base_wp_caps' => array(
				'read' => true,
			),
			'caps'         => array(
				'sosiologi_access_portal',
				'sosiologi_manage_kontak',
			),
		),
	);
}

/**
 * Menambahkan dan menyinkronkan capability ke Administrator serta mendaftarkan role Portal Sosiologi.
 */
function sosiologi_register_roles_and_capabilities() {
	$catalog       = sosiologi_get_capabilities_catalog();
	$all_caps      = array_keys( $catalog );
	$admin_role    = get_role( 'administrator' );
	$roles_version = get_option( SOSIOLOGI_ROLES_VERSION_OPTION, '' );

	if ( $admin_role ) {
		foreach ( $all_caps as $cap ) {
			if ( ! $admin_role->has_cap( $cap ) ) {
				$admin_role->add_cap( $cap );
			}
		}
	}

	if ( $roles_version !== SOSIOLOGI_ROLES_VERSION || ! get_role( 'sosiologi_admin' ) ) {
		$definitions = sosiologi_get_default_roles_definition();

		foreach ( $definitions as $role_slug => $def ) {
			$caps_map = $def['base_wp_caps'];
			foreach ( $def['caps'] as $cap ) {
				$caps_map[ $cap ] = true;
			}

			$existing = get_role( $role_slug );
			if ( ! $existing ) {
				add_role( $role_slug, $def['name'], $caps_map );
			} else {
				foreach ( $caps_map as $cap => $grant ) {
					if ( $grant && ! $existing->has_cap( $cap ) ) {
						$existing->add_cap( $cap );
					}
				}
			}
		}

		// Beri akses dasar editor WordPress jika ada agar tetap kompatibel.
		$editor_role = get_role( 'editor' );
		if ( $editor_role ) {
			foreach ( array( 'sosiologi_access_portal', 'sosiologi_manage_media_post', 'sosiologi_manage_riset' ) as $cap ) {
				if ( ! $editor_role->has_cap( $cap ) ) {
					$editor_role->add_cap( $cap );
				}
			}
		}

		update_option( SOSIOLOGI_ROLES_VERSION_OPTION, SOSIOLOGI_ROLES_VERSION );
	}
}
add_action( 'init', 'sosiologi_register_roles_and_capabilities', 5 );

/**
 * Memastikan administrator selalu memiliki semua capability Portal Sosiologi.
 */
function sosiologi_filter_admin_caps( $allcaps, $caps, $args, $user ) {
	if ( empty( $allcaps['administrator'] ) && empty( $allcaps['manage_options'] ) ) {
		return $allcaps;
	}
	foreach ( array_keys( sosiologi_get_capabilities_catalog() ) as $cap ) {
		$allcaps[ $cap ] = true;
	}
	return $allcaps;
}
add_filter( 'user_has_cap', 'sosiologi_filter_admin_caps', 10, 4 );

/**
 * Memeriksa apakah pengguna saat ini berhak mengelola suatu modul.
 *
 * @param string $module Slug modul atau capability langsung.
 * @return bool
 */
function sosiologi_user_can_module( $module ) {
	if ( current_user_can( 'manage_options' ) ) {
		return true;
	}

	$module_cap_map = array(
		'portal'          => 'sosiologi_access_portal',
		'dosen'           => 'sosiologi_manage_sdm',
		'tendik'          => 'sosiologi_manage_sdm',
		'penelitian'      => 'sosiologi_manage_riset',
		'pengabdian'      => 'sosiologi_manage_riset',
		'publikasi'       => 'sosiologi_manage_riset',
		'buku'            => 'sosiologi_manage_riset',
		'policy_brief'    => 'sosiologi_manage_riset',
		'media'           => 'sosiologi_manage_riset',
		'berita'          => 'sosiologi_manage_media_post',
		'hero_slider'     => 'sosiologi_manage_media_post',
		'panduan_ta'      => 'sosiologi_manage_akademik',
		'jadwal_ujian'    => 'sosiologi_manage_akademik',
		'kalender'        => 'sosiologi_manage_akademik',
		'kurikulum'       => 'sosiologi_manage_akademik',
		'cpl'             => 'sosiologi_manage_akademik',
		'pages'           => 'sosiologi_manage_pages',
		'visi_misi'       => 'sosiologi_manage_pages',
		'layout'          => 'sosiologi_manage_layout',
		'header'          => 'sosiologi_manage_layout',
		'menu'            => 'sosiologi_manage_layout',
		'footer'          => 'sosiologi_manage_layout',
		'settings'        => 'sosiologi_manage_settings',
		'kontak'          => 'sosiologi_manage_kontak',
		'pesan_kontak'    => 'sosiologi_manage_kontak',
		'excel'           => 'sosiologi_import_export',
		'roles'           => 'sosiologi_manage_roles',
	);

	$cap = isset( $module_cap_map[ $module ] ) ? $module_cap_map[ $module ] : $module;
	return current_user_can( $cap );
}

/**
 * Mengambil matriks seluruh role WordPress + role Portal Sosiologi beserta capability-nya.
 *
 * @return array
 */
function sosiologi_get_roles_matrix() {
	global $wp_roles;
	if ( ! isset( $wp_roles ) ) {
		$wp_roles = wp_roles();
	}

	$definitions = sosiologi_get_default_roles_definition();
	$catalog     = sosiologi_get_capabilities_catalog();
	$user_counts = count_users();
	$avail_roles = isset( $user_counts['avail_roles'] ) ? $user_counts['avail_roles'] : array();
	$matrix      = array();

	foreach ( $wp_roles->roles as $role_slug => $role_info ) {
		$caps = array();
		foreach ( array_keys( $catalog ) as $cap_key ) {
			$caps[ $cap_key ] = ! empty( $role_info['capabilities'][ $cap_key ] ) || ( 'administrator' === $role_slug );
		}

		$matrix[ $role_slug ] = array(
			'slug'        => $role_slug,
			'name'        => translate_user_role( $role_info['name'] ),
			'description' => isset( $definitions[ $role_slug ]['description'] ) ? $definitions[ $role_slug ]['description'] : 'Role bawaan WordPress.',
			'is_custom'   => isset( $definitions[ $role_slug ] ),
			'is_locked'   => ( 'administrator' === $role_slug ),
			'user_count'  => isset( $avail_roles[ $role_slug ] ) ? (int) $avail_roles[ $role_slug ] : 0,
			'caps'        => $caps,
		);
	}

	return $matrix;
}
