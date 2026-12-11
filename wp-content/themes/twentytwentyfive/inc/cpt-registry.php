<?php
/**
 * Registrasi Custom Post Types (CPT), Skema Data, Getter, Metabox, dan Seeding Awal
 * untuk seluruh data dinamis Program Studi Sosiologi.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SOSIOLOGI_SEEDED_DEFAULTS_OPTION', 'sosiologi_seeded_defaults_v1' );

/**
 * Skema metadata terpusat untuk CPT yang dikelola Portal Sosiologi.
 *
 * @return array
 */
function sosiologi_get_cpt_definitions() {
	return array(
		'tenaga_pendidik' => array(
			'singular'  => 'Tenaga Pendidik (Dosen)',
			'plural'    => 'Tenaga Pendidik',
			'supports'  => array( 'title', 'thumbnail' ),
			'fields'    => array(
				'bidang_ilmu'        => array( 'label' => 'Bidang Ilmu', 'type' => 'text' ),
				'status_dosen'       => array( 'label' => 'Jabatan Akademik', 'type' => 'text', 'default' => '' ),
				'status_kepegawaian' => array( 'label' => 'Status Kepegawaian (PNS/PPPK/Non ASN)', 'type' => 'text', 'default' => 'PNS' ),
				'email'              => array( 'label' => 'Email', 'type' => 'email' ),
				'nidn'               => array( 'label' => 'NIDN', 'type' => 'text' ),
				'nip'                => array( 'label' => 'NIP', 'type' => 'text' ),
				'pangkat_gol'        => array( 'label' => 'Pangkat / Golongan', 'type' => 'text' ),
				'no_hp'              => array( 'label' => 'No. HP / WhatsApp', 'type' => 'text' ),
				'foto_url'           => array( 'label' => 'URL Foto Alternatif', 'type' => 'url' ),
				'urutan'             => array( 'label' => 'Urutan Tampil', 'type' => 'number', 'default' => 0 ),
			),
		),
		'tenaga_kependidikan' => array(
			'singular'  => 'Tenaga Kependidikan',
			'plural'    => 'Tenaga Kependidikan',
			'supports'  => array( 'title', 'thumbnail' ),
			'fields'    => array(
				'posisi'             => array( 'label' => 'Jabatan / Posisi', 'type' => 'text' ),
				'kategori'           => array( 'label' => 'Kategori Unit', 'type' => 'text', 'default' => 'Administrasi' ),
				'status_kepegawaian' => array( 'label' => 'Status Kepegawaian (PNS/PPPK/Non ASN)', 'type' => 'text', 'default' => 'PNS' ),
				'pangkat_gol'        => array( 'label' => 'Pangkat / Golongan', 'type' => 'text' ),
				'email'              => array( 'label' => 'Email', 'type' => 'email' ),
				'nip'                => array( 'label' => 'NIP', 'type' => 'text' ),
				'no_hp'              => array( 'label' => 'No. HP', 'type' => 'text' ),
				'foto_url'           => array( 'label' => 'URL Foto Alternatif', 'type' => 'url' ),
				'urutan'             => array( 'label' => 'Urutan Tampil', 'type' => 'number', 'default' => 0 ),
			),
		),
		'penelitian' => array(
			'singular'  => 'Penelitian',
			'plural'    => 'Penelitian',
			'supports'  => array( 'title' ),
			'fields'    => array(
				'nama_tim'     => array( 'label' => 'Nama Tim / Peneliti', 'type' => 'text' ),
				'tahun'        => array( 'label' => 'Tahun', 'type' => 'text' ),
				'link_dokumen' => array( 'label' => 'Link Dokumen', 'type' => 'url' ),
			),
		),
		'panduan_ta' => array(
			'singular'  => 'Panduan Tugas Akhir',
			'plural'    => 'Panduan Tugas Akhir',
			'supports'  => array( 'title' ),
			'fields'    => array(
				'deskripsi'  => array( 'label' => 'Deskripsi', 'type' => 'textarea' ),
				'kategori'   => array( 'label' => 'Kategori', 'type' => 'text', 'default' => 'Proposal' ),
				'tanggal'    => array( 'label' => 'Tanggal Terbit (YYYY-MM-DD)', 'type' => 'date' ),
				'halaman'    => array( 'label' => 'Jumlah Halaman', 'type' => 'number', 'default' => 0 ),
				'ukuran'     => array( 'label' => 'Ukuran File', 'type' => 'text' ),
				'file_id'    => array( 'label' => 'ID File PDF Lokal (Media)', 'type' => 'number', 'default' => 0 ),
				'drive_id'   => array( 'label' => 'Google Drive File ID', 'type' => 'text' ),
				'pdf_url'    => array( 'label' => 'URL PDF Eksternal / Alternatif', 'type' => 'url' ),
			),
		),
		'kurikulum' => array(
			'singular'  => 'Kurikulum',
			'plural'    => 'Kurikulum',
			'supports'  => array( 'title' ),
			'fields'    => array(
				'status_berlaku' => array( 'label' => 'Status Kurikulum (Berlaku / Arsip)', 'type' => 'text', 'default' => 'Berlaku' ),
				'tahun_berlaku'  => array( 'label' => 'Tahun Berlaku (mis. 2024)', 'type' => 'text' ),
				'urutan'         => array( 'label' => 'Urutan Prioritas (0 = otomatis)', 'type' => 'number', 'default' => 0 ),
				'deskripsi'      => array( 'label' => 'Deskripsi', 'type' => 'textarea' ),
				'tanggal'        => array( 'label' => 'Tanggal Penetapan (YYYY-MM-DD)', 'type' => 'date' ),
				'halaman'        => array( 'label' => 'Jumlah Halaman', 'type' => 'number', 'default' => 0 ),
				'ukuran'         => array( 'label' => 'Ukuran File', 'type' => 'text' ),
				'file_id'        => array( 'label' => 'ID File PDF Lokal (Media)', 'type' => 'number', 'default' => 0 ),
				'drive_id'       => array( 'label' => 'Google Drive File ID', 'type' => 'text' ),
				'pdf_url'        => array( 'label' => 'URL PDF Eksternal / Alternatif', 'type' => 'url' ),
			),
		),
		'cpl' => array(
			'singular'  => 'CPL',
			'plural'    => 'Capaian Pembelajaran Lulusan (CPL)',
			'supports'  => array( 'title' ),
			'fields'    => array(
				'rumusan' => array( 'label' => 'Rumusan Capaian Pembelajaran', 'type' => 'textarea' ),
				'urutan'  => array( 'label' => 'Urutan Tampil (0 = otomatis sesuai Kode CPL)', 'type' => 'number', 'default' => 0 ),
			),
		),
		'jadwal_ujian' => array(
			'singular'  => 'Jadwal Ujian TA',
			'plural'    => 'Jadwal Ujian TA',
			'supports'  => array( 'title' ),
			'fields'    => array(
				'tanggal_ujian' => array( 'label' => 'Tanggal Ujian (YYYY-MM-DD)', 'type' => 'date' ),
				'hari_tanggal'  => array( 'label' => 'Label Hari & Tanggal', 'type' => 'text' ),
				'jenis_ujian'   => array( 'label' => 'Jenis Ujian', 'type' => 'text', 'default' => 'Ujian Proposal' ),
				'nama'          => array( 'label' => 'Nama Mahasiswa', 'type' => 'text' ),
				'stambuk'       => array( 'label' => 'Stambuk / NIM', 'type' => 'text' ),
				'ipk'           => array( 'label' => 'IPK', 'type' => 'text' ),
				'angkatan'      => array( 'label' => 'Angkatan', 'type' => 'text' ),
				'konsentrasi'   => array( 'label' => 'Konsentrasi', 'type' => 'text' ),
				'dosen_wali'    => array( 'label' => 'Dosen Wali', 'type' => 'text' ),
				'ketua'         => array( 'label' => 'Ketua Penguji', 'type' => 'text' ),
				'sekretaris'    => array( 'label' => 'Sekretaris', 'type' => 'text' ),
				'penguji_utama' => array( 'label' => 'Penguji Utama', 'type' => 'text' ),
				'pembimbing_1'  => array( 'label' => 'Pembimbing 1', 'type' => 'text' ),
				'pembimbing_2'  => array( 'label' => 'Pembimbing 2', 'type' => 'text' ),
				'tahun_ajaran'  => array( 'label' => 'Tahun Ajaran', 'type' => 'text' ),
			),
		),
		'kalender_akademik' => array(
			'singular'  => 'Kalender Akademik',
			'plural'    => 'Kalender Akademik',
			'supports'  => array( 'title' ),
			'fields'    => array(
				'tahun_ajaran' => array( 'label' => 'Tahun Ajaran', 'type' => 'text' ),
				'semester'     => array( 'label' => 'Semester', 'type' => 'text' ),
				'bulan_rentang' => array( 'label' => 'Rentang Bulan', 'type' => 'text' ),
				'tanggal_post' => array( 'label' => 'Tanggal Posting (YYYY-MM-DD)', 'type' => 'date' ),
				'deskripsi'    => array( 'label' => 'Deskripsi', 'type' => 'textarea' ),
				'file_id'      => array( 'label' => 'ID File PDF Lokal (Media)', 'type' => 'number', 'default' => 0 ),
				'pdf_url'      => array( 'label' => 'URL File PDF', 'type' => 'url' ),
			),
		),
		'pesan_kontak' => array(
			'singular'  => 'Pesan Kontak',
			'plural'    => 'Kotak Masuk Kontak',
			'supports'  => array( 'title', 'editor' ),
			'fields'    => array(
				'pengirim'    => array( 'label' => 'Nama Pengirim', 'type' => 'text' ),
				'email'       => array( 'label' => 'Email Pengirim', 'type' => 'email' ),
				'subjek'      => array( 'label' => 'Subjek', 'type' => 'text' ),
				'status_baca' => array( 'label' => 'Status Baca', 'type' => 'text', 'default' => 'baru' ),
				'mail_sent'   => array( 'label' => 'Status Email', 'type' => 'text', 'default' => 'saved' ),
				'ip_address'  => array( 'label' => 'IP Address', 'type' => 'text' ),
			),
		),
	);
}

/**
 * Mendaftarkan seluruh CPT baru milik Portal Sosiologi.
 */
function sosiologi_register_portal_cpts() {
	$defs = sosiologi_get_cpt_definitions();

	foreach ( $defs as $post_type => $def ) {
		if ( post_type_exists( $post_type ) ) {
			continue;
		}
		register_post_type(
			$post_type,
			array(
				'labels'              => array(
					'name'          => $def['plural'],
					'singular_name' => $def['singular'],
					'add_new_item'  => 'Tambah ' . $def['singular'],
					'edit_item'     => 'Edit ' . $def['singular'],
				),
				'public'              => false,
				'publicly_queryable'  => false,
				'exclude_from_search' => true,
				'show_ui'             => true,
				'show_in_menu'        => false,
				'show_in_rest'        => false,
				'supports'            => $def['supports'],
				'capability_type'     => 'post',
				'map_meta_cap'        => true,
			)
		);
	}
}
add_action( 'init', 'sosiologi_register_portal_cpts', 6 );

/**
 * Menambahkan metabox fallback di editor post klasik untuk CPT baru.
 */
function sosiologi_register_cpt_metaboxes() {
	foreach ( sosiologi_get_cpt_definitions() as $post_type => $def ) {
		add_meta_box(
			'sosiologi_meta_' . $post_type,
			'Detail ' . $def['singular'],
			'sosiologi_render_generic_metabox',
			$post_type,
			'normal',
			'high'
		);
	}
}
add_action( 'add_meta_boxes', 'sosiologi_register_cpt_metaboxes' );

/**
 * Render form metabox generik.
 *
 * @param WP_Post $post
 */
function sosiologi_render_generic_metabox( $post ) {
	$defs = sosiologi_get_cpt_definitions();
	if ( empty( $defs[ $post->post_type ] ) ) {
		return;
	}
	wp_nonce_field( 'sosiologi_generic_meta_' . $post->post_type, 'sosiologi_generic_meta_nonce' );
	echo '<table class="form-table"><tbody>';
	foreach ( $defs[ $post->post_type ]['fields'] as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		if ( '' === $value && isset( $field['default'] ) ) {
			$value = $field['default'];
		}
		$input_name = 'sosiologi_meta[' . $key . ']';
		echo '<tr><th><label for="meta_' . esc_attr( $key ) . '">' . esc_html( $field['label'] ) . '</label></th><td>';
		if ( 'textarea' === $field['type'] ) {
			echo '<textarea class="large-text" rows="3" id="meta_' . esc_attr( $key ) . '" name="' . esc_attr( $input_name ) . '">' . esc_textarea( (string) $value ) . '</textarea>';
		} else {
			$type = in_array( $field['type'], array( 'email', 'url', 'date', 'number' ), true ) ? $field['type'] : 'text';
			echo '<input class="regular-text" type="' . esc_attr( $type ) . '" id="meta_' . esc_attr( $key ) . '" name="' . esc_attr( $input_name ) . '" value="' . esc_attr( (string) $value ) . '">';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

/**
 * Simpan metabox generik saat save_post.
 *
 * @param int $post_id
 */
function sosiologi_save_generic_metabox( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	$post_type = get_post_type( $post_id );
	$defs      = sosiologi_get_cpt_definitions();
	if ( ! $post_type || empty( $defs[ $post_type ] ) ) {
		return;
	}
	if ( ! isset( $_POST['sosiologi_generic_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sosiologi_generic_meta_nonce'] ) ), 'sosiologi_generic_meta_' . $post_type ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$raw_meta = isset( $_POST['sosiologi_meta'] ) && is_array( $_POST['sosiologi_meta'] ) ? wp_unslash( $_POST['sosiologi_meta'] ) : array();
	foreach ( $defs[ $post_type ]['fields'] as $key => $field ) {
		$val   = isset( $raw_meta[ $key ] ) ? $raw_meta[ $key ] : '';
		$clean = sosiologi_sanitize_meta_value( $val, $field['type'] );
		if ( in_array( $key, array( 'foto_url', 'cover_url', 'thumb_url', 'thumbnail_url' ), true ) && function_exists( 'sosiologi_normalize_image_url' ) ) {
			$clean = sosiologi_normalize_image_url( $val );
			if ( '' !== $clean && ! get_post_thumbnail_id( $post_id ) ) {
				update_post_meta( $post_id, '_sosiologi_external_image_url', $clean );
			}
		}
		update_post_meta( $post_id, $key, $clean );
	}
}
add_action( 'save_post', 'sosiologi_save_generic_metabox' );

/**
 * Helper sanitasi field metadata berdasarkan tipe.
 *
 * @param mixed  $value
 * @param string $type
 * @return mixed
 */
function sosiologi_sanitize_meta_value( $value, $type ) {
	switch ( $type ) {
		case 'textarea':
			return sanitize_textarea_field( (string) $value );
		case 'email':
			return sanitize_email( (string) $value );
		case 'url':
			return esc_url_raw( trim( (string) $value ) );
		case 'number':
			return (int) $value;
		case 'date':
			return function_exists( 'sosiologi_parse_excel_date' )
				? sosiologi_parse_excel_date( $value )
				: ( function_exists( 'sosiologi_parse_date_to_ymd' ) ? sosiologi_parse_date_to_ymd( $value ) : sanitize_text_field( (string) $value ) );
		default:
			return sanitize_text_field( (string) $value );
	}
}

/**
 * Mengambil meta dengan fallback ke ACF jika ada.
 *
 * @param int    $post_id
 * @param string $key
 * @param string $default
 * @return string
 */
function sosiologi_get_meta_with_fallback( $post_id, $key, $default = '' ) {
	$val = get_post_meta( $post_id, $key, true );
	if ( ( '' === $val || null === $val ) && function_exists( 'get_field' ) ) {
		$acf = get_field( $key, $post_id );
		if ( is_string( $acf ) || is_numeric( $acf ) ) {
			$val = (string) $acf;
		}
	}
	if ( '' === $val || null === $val ) {
		return (string) $default;
	}
	return (string) $val;
}

/**
 * Membuat inisial nama 2 huruf (mis. "Dr. Ahmad Fauzi, M.Si" -> "AF").
 *
 * @param string $name
 * @return string
 */
function sosiologi_build_initials( $name ) {
	$clean = preg_replace( '/\b(Prof|Dr|Ir|H|Hj|S\.Sos|S\.Si|S\.E|S\.Kom|S\.T|A\.Md|M\.Si|M\.A|M\.Sos|M\.Soc|Ph\.D)\b\.?/i', ' ', (string) $name );
	$parts = preg_split( '/[\s,]+/', trim( (string) $clean ), -1, PREG_SPLIT_NO_EMPTY );
	if ( empty( $parts ) ) {
		return 'SO';
	}
	if ( count( $parts ) === 1 ) {
		return strtoupper( substr( $parts[0], 0, 2 ) );
	}
	return strtoupper( substr( $parts[0], 0, 1 ) . substr( $parts[1], 0, 1 ) );
}

/**
 * Daftar resmi pilihan Pangkat / Golongan berdasarkan Status Kepegawaian (PNS & PPPK).
 * Untuk Non ASN tidak memiliki Pangkat / Golongan (tersembunyi di form).
 *
 * @return array<string, array<int, string>>
 */
function sosiologi_get_pangkat_golongan_options() {
	return array(
		'PNS'  => array(
			'Juru Muda (I/a)',
			'Juru Muda Tingkat I (I/b)',
			'Juru (I/c)',
			'Juru Tingkat I (I/d)',
			'Pengatur Muda (II/a)',
			'Pengatur Muda Tingkat I (II/b)',
			'Pengatur (II/c)',
			'Pengatur Tingkat I (II/d)',
			'Penata Muda (III/a)',
			'Penata Muda Tingkat I (III/b)',
			'Penata (III/c)',
			'Penata Tingkat I (III/d)',
			'Pembina (IV/a)',
			'Pembina Tingkat I (IV/b)',
			'Pembina Utama Muda (IV/c)',
			'Pembina Utama Madya (IV/d)',
			'Pembina Utama (IV/e)',
		),
		'PPPK' => array(
			'Golongan I',
			'Golongan II',
			'Golongan III',
			'Golongan IV',
			'Golongan V',
			'Golongan VI',
			'Golongan VII',
			'Golongan VIII',
			'Golongan IX',
			'Golongan X',
			'Golongan XI',
			'Golongan XII',
			'Golongan XIII',
			'Golongan XIV',
			'Golongan XV',
			'Golongan XVI',
			'Golongan XVII',
		),
	);
}

/**
 * Menormalkan status kepegawaian menjadi salah satu dari: PNS, PPPK, atau Non ASN.
 *
 * @param string $raw         Nilai mentah.
 * @param string $pangkat_gol Nilai pangkat/golongan (untuk deteksi data lama bila status kosong).
 * @return string
 */
function sosiologi_sanitize_status_kepegawaian( $raw, $pangkat_gol = '' ) {
	$val = strtolower( trim( (string) $raw ) );
	if ( 'pns' === $val ) {
		return 'PNS';
	}
	if ( 'pppk' === $val || 'p3k' === $val ) {
		return 'PPPK';
	}
	if ( 'non asn' === $val || 'non-asn' === $val || 'non_asn' === $val || 'honorer' === $val || 'kontrak' === $val ) {
		return 'Non ASN';
	}
	$pg = trim( (string) $pangkat_gol );
	if ( '' !== $pg && 0 === stripos( $pg, 'Golongan ' ) ) {
		return 'PPPK';
	}
	return 'PNS';
}

/**
 * Menghitung peringkat sortir berdasarkan Status Kepegawaian dan Pangkat/Golongan.
 * Prioritas default:
 * 1. PNS (tier 1) -> Pembina Utama (IV/e) [17] turun sampai Juru Muda (I/a) [1]
 * 2. PPPK (tier 2) -> Golongan XVII [17] turun sampai Golongan I [1]
 * 3. Non ASN (tier 3) -> rank 0
 *
 * @param string $status_peg  PNS|PPPK|Non ASN.
 * @param string $pangkat_gol Nilai pangkat/golongan.
 * @return array{0:int,1:int} [tier ASC, rank DESC]
 */
function sosiologi_get_kepegawaian_sort_rank( $status_peg, $pangkat_gol ) {
	$status = sosiologi_sanitize_status_kepegawaian( $status_peg, $pangkat_gol );
	$pg     = trim( (string) $pangkat_gol );
	$opts   = sosiologi_get_pangkat_golongan_options();

	if ( 'Non ASN' === $status ) {
		return array( 3, 0 );
	}

	if ( 'PPPK' === $status ) {
		$rank = 0;
		if ( '' !== $pg && isset( $opts['PPPK'] ) ) {
			$idx = array_search( $pg, $opts['PPPK'], true );
			if ( false !== $idx ) {
				$rank = (int) $idx + 1;
			} elseif ( preg_match( '/\bgolongan\s+(XVII|XVI|XV|XIV|XIII|XII|XI|X|IX|VIII|VII|VI|V|IV|III|II|I)\b/i', $pg, $m ) ) {
				$romans = array( 'I' => 1, 'II' => 2, 'III' => 3, 'IV' => 4, 'V' => 5, 'VI' => 6, 'VII' => 7, 'VIII' => 8, 'IX' => 9, 'X' => 10, 'XI' => 11, 'XII' => 12, 'XIII' => 13, 'XIV' => 14, 'XV' => 15, 'XVI' => 16, 'XVII' => 17 );
				$key    = strtoupper( $m[1] );
				$rank   = isset( $romans[ $key ] ) ? $romans[ $key ] : 0;
			}
		}
		return array( 2, $rank );
	}

	// Default PNS (tier 1)
	$rank = 0;
	if ( '' !== $pg && isset( $opts['PNS'] ) ) {
		$idx = array_search( $pg, $opts['PNS'], true );
		if ( false !== $idx ) {
			$rank = (int) $idx + 1;
		} elseif ( preg_match( '/\b(IV|III|II|I)\s*[\/\-]\s*([a-e])\b/i', $pg, $m ) ) {
			$grp_base = array( 'I' => 0, 'II' => 4, 'III' => 8, 'IV' => 12 );
			$ltr_ord  = array( 'a' => 1, 'b' => 2, 'c' => 3, 'd' => 4, 'e' => 5 );
			$g        = strtoupper( $m[1] );
			$l        = strtolower( $m[2] );
			if ( isset( $grp_base[ $g ], $ltr_ord[ $l ] ) ) {
				$rank = $grp_base[ $g ] + $ltr_ord[ $l ];
			}
		}
	}
	return array( 1, $rank );
}

/**
 * Comparator urutan tampil Dosen & Tendik:
 * - Jika urutan kustom (> 0) diatur (via Drag & Drop atau manual), ikuti urutan ASC (1, 2, 3, ...).
 * - Jika urutan = 0 (default), urut otomatis: PNS tertinggi -> PPPK tertinggi -> Non ASN -> Nama A-Z.
 *
 * @param array $a
 * @param array $b
 * @return int
 */
function sosiologi_compare_pegawai_items( $a, $b ) {
	$ua = isset( $a['urutan'] ) ? (int) $a['urutan'] : 0;
	$ub = isset( $b['urutan'] ) ? (int) $b['urutan'] : 0;

	$has_a = $ua > 0;
	$has_b = $ub > 0;

	if ( $has_a && $has_b && $ua !== $ub ) {
		return $ua <=> $ub;
	}
	if ( $has_a !== $has_b ) {
		return $has_a ? -1 : 1;
	}

	list( $tier_a, $rank_a ) = sosiologi_get_kepegawaian_sort_rank( $a['status_kepegawaian'] ?? 'PNS', $a['pangkat_gol'] ?? '' );
	list( $tier_b, $rank_b ) = sosiologi_get_kepegawaian_sort_rank( $b['status_kepegawaian'] ?? 'PNS', $b['pangkat_gol'] ?? '' );

	if ( $tier_a !== $tier_b ) {
		return $tier_a <=> $tier_b;
	}
	if ( $rank_a !== $rank_b ) {
		return $rank_b <=> $rank_a;
	}

	$name_cmp = strcasecmp( (string) ( $a['nama'] ?? '' ), (string) ( $b['nama'] ?? '' ) );
	if ( 0 !== $name_cmp ) {
		return $name_cmp;
	}
	return (int) ( $a['id'] ?? 0 ) <=> (int) ( $b['id'] ?? 0 );
}

/**
 * Mengambil daftar Tenaga Pendidik (Dosen).
 *
 * @param string $post_status
 * @return array
 */
function sosiologi_get_dosen_items( $post_status = 'publish' ) {
	$posts = get_posts(
		array(
			'post_type'      => 'tenaga_pendidik',
			'post_status'    => $post_status,
			'posts_per_page' => -1,
			'orderby'        => 'date',
			'order'          => 'ASC',
		)
	);

	$items = array();
	foreach ( $posts as $post ) {
		$thumb_id  = (int) get_post_meta( $post->ID, '_thumbnail_id', true );
		$thumb_url = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'medium_large' ) : '';
		$foto_url  = sosiologi_get_meta_with_fallback( $post->ID, 'foto_url' );
		if ( '' === $foto_url && function_exists( 'sosiologi_get_post_external_image_url' ) ) {
			$foto_url = sosiologi_get_post_external_image_url( $post->ID );
		}
		if ( '' !== $foto_url && function_exists( 'sosiologi_normalize_image_url' ) ) {
			$foto_url = sosiologi_normalize_image_url( $foto_url );
		}
		$final_img    = $thumb_url ? $thumb_url : $foto_url;
		$raw_pangkat  = sosiologi_get_meta_with_fallback( $post->ID, 'pangkat_gol' );
		$status_peg   = sosiologi_sanitize_status_kepegawaian(
			sosiologi_get_meta_with_fallback( $post->ID, 'status_kepegawaian' ),
			$raw_pangkat
		);
		$pangkat_gol  = ( 'Non ASN' === $status_peg ) ? '' : $raw_pangkat;

		$bidang_ilmu = sosiologi_get_meta_with_fallback( $post->ID, 'bidang_ilmu' );
		if ( '' === $bidang_ilmu ) {
			$bidang_ilmu = sosiologi_get_meta_with_fallback( $post->ID, 'bidang_singkat' );
		}

		$items[] = array(
			'id'                 => $post->ID,
			'nama'               => $post->post_title,
			'initials'           => sosiologi_build_initials( $post->post_title ),
			'bidang_singkat'     => $bidang_ilmu,
			'bidang_ilmu'        => $bidang_ilmu,
			'status_dosen'       => sosiologi_get_meta_with_fallback( $post->ID, 'status_dosen' ),
			'status_kepegawaian' => $status_peg,
			'email'              => sosiologi_get_meta_with_fallback( $post->ID, 'email' ),
			'nidn'               => sosiologi_get_meta_with_fallback( $post->ID, 'nidn' ),
			'nip'                => sosiologi_get_meta_with_fallback( $post->ID, 'nip' ),
			'pangkat_gol'        => $pangkat_gol,
			'no_hp'              => sosiologi_get_meta_with_fallback( $post->ID, 'no_hp' ),
			'foto_id'            => $thumb_id,
			'foto_url'           => $final_img,
			'urutan'             => (int) get_post_meta( $post->ID, 'urutan', true ),
			'status'             => $post->post_status,
		);
	}

	usort( $items, 'sosiologi_compare_pegawai_items' );

	return $items;
}

/**
 * Mengambil daftar Tenaga Kependidikan.
 *
 * @param string $post_status
 * @return array
 */
function sosiologi_get_tendik_items( $post_status = 'publish' ) {
	$posts = get_posts(
		array(
			'post_type'      => 'tenaga_kependidikan',
			'post_status'    => $post_status,
			'posts_per_page' => -1,
			'orderby'        => 'date',
			'order'          => 'ASC',
		)
	);

	$items = array();
	foreach ( $posts as $post ) {
		$thumb_id  = (int) get_post_meta( $post->ID, '_thumbnail_id', true );
		$thumb_url = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'medium_large' ) : '';
		$foto_url  = sosiologi_get_meta_with_fallback( $post->ID, 'foto_url' );
		if ( '' === $foto_url && function_exists( 'sosiologi_get_post_external_image_url' ) ) {
			$foto_url = sosiologi_get_post_external_image_url( $post->ID );
		}
		if ( '' !== $foto_url && function_exists( 'sosiologi_normalize_image_url' ) ) {
			$foto_url = sosiologi_normalize_image_url( $foto_url );
		}
		$final_img    = $thumb_url ? $thumb_url : $foto_url;
		$raw_pangkat  = sosiologi_get_meta_with_fallback( $post->ID, 'pangkat_gol' );
		$status_peg   = sosiologi_sanitize_status_kepegawaian(
			sosiologi_get_meta_with_fallback( $post->ID, 'status_kepegawaian' ),
			$raw_pangkat
		);
		$pangkat_gol  = ( 'Non ASN' === $status_peg ) ? '' : $raw_pangkat;

		$items[] = array(
			'id'                 => $post->ID,
			'nama'               => $post->post_title,
			'initials'           => sosiologi_build_initials( $post->post_title ),
			'posisi'             => sosiologi_get_meta_with_fallback( $post->ID, 'posisi' ),
			'kategori'           => sosiologi_get_meta_with_fallback( $post->ID, 'kategori', 'Administrasi' ),
			'status_kepegawaian' => $status_peg,
			'pangkat_gol'        => $pangkat_gol,
			'email'              => sosiologi_get_meta_with_fallback( $post->ID, 'email' ),
			'nip'                => sosiologi_get_meta_with_fallback( $post->ID, 'nip' ),
			'no_hp'              => sosiologi_get_meta_with_fallback( $post->ID, 'no_hp' ),
			'foto_id'            => $thumb_id,
			'foto_url'           => $final_img,
			'urutan'             => (int) get_post_meta( $post->ID, 'urutan', true ),
			'status'             => $post->post_status,
		);
	}

	usort( $items, 'sosiologi_compare_pegawai_items' );

	return $items;
}

/**
 * Mengambil daftar Penelitian.
 *
 * @param string $post_status
 * @return array
 */
function sosiologi_get_penelitian_items( $post_status = 'publish' ) {
	$posts = get_posts(
		array(
			'post_type'      => 'penelitian',
			'post_status'    => $post_status,
			'posts_per_page' => -1,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);

	$items = array();
	foreach ( $posts as $post ) {
		$items[] = array(
			'id'           => $post->ID,
			'title'        => $post->post_title,
			'team'         => sosiologi_get_meta_with_fallback( $post->ID, 'nama_tim' ),
			'year'         => (int) sosiologi_get_meta_with_fallback( $post->ID, 'tahun', gmdate( 'Y' ) ),
			'link'         => sosiologi_get_meta_with_fallback( $post->ID, 'link_dokumen' ),
			'status'       => $post->post_status,
		);
	}

	usort(
		$items,
		function ( $a, $b ) {
			if ( $a['year'] !== $b['year'] ) {
				return $b['year'] <=> $a['year'];
			}
			return $b['id'] <=> $a['id'];
		}
	);

	return $items;
}

/**
 * Ekstrak Google Drive File ID dari ID mentah atau URL Google Drive.
 *
 * @param string $value
 * @return string
 */
function sosiologi_extract_drive_id( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}
	if ( preg_match( '#/file/d/([a-zA-Z0-9_-]+)#', $value, $m ) ) {
		return $m[1];
	}
	if ( preg_match( '#[?&]id=([a-zA-Z0-9_-]+)#', $value, $m ) ) {
		return $m[1];
	}
	if ( preg_match( '/^[a-zA-Z0-9_-]{15,}$/', $value ) ) {
		return $value;
	}
	return '';
}

/**
 * Mengambil daftar Panduan Tugas Akhir.
 *
 * @param string $post_status
 * @return array
 */
function sosiologi_get_panduan_ta_items( $post_status = 'publish' ) {
	$posts = get_posts(
		array(
			'post_type'      => 'panduan_ta',
			'post_status'    => $post_status,
			'posts_per_page' => -1,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);

	$items = array();
	foreach ( $posts as $post ) {
		$file_id  = (int) get_post_meta( $post->ID, 'file_id', true );
		$file_url = $file_id ? wp_get_attachment_url( $file_id ) : '';
		$drive_id = sosiologi_extract_drive_id( sosiologi_get_meta_with_fallback( $post->ID, 'drive_id' ) );
		$pdf_url  = sosiologi_get_meta_with_fallback( $post->ID, 'pdf_url' );

		if ( '' === $drive_id && $pdf_url ) {
			$drive_id = sosiologi_extract_drive_id( $pdf_url );
		}

		$resolved_pdf = $file_url ? $file_url : $pdf_url;
		$preview_url  = '';
		$download_url = '';
		if ( $file_url ) {
			$preview_url  = $file_url;
			$download_url = $file_url;
		} elseif ( $drive_id ) {
			$preview_url  = 'https://drive.google.com/file/d/' . $drive_id . '/preview';
			$download_url = 'https://drive.google.com/uc?export=download&id=' . $drive_id;
		} elseif ( $resolved_pdf ) {
			$preview_url  = $resolved_pdf;
			$download_url = $resolved_pdf;
		}

		$items[] = array(
			'id'           => $post->ID,
			'title'        => $post->post_title,
			'description'  => sosiologi_get_meta_with_fallback( $post->ID, 'deskripsi' ),
			'category'     => sosiologi_get_meta_with_fallback( $post->ID, 'kategori', 'Panduan' ),
			'date'         => sosiologi_get_meta_with_fallback( $post->ID, 'tanggal', get_the_date( 'Y-m-d', $post->ID ) ),
			'pages'        => (int) get_post_meta( $post->ID, 'halaman', true ),
			'size'         => sosiologi_get_meta_with_fallback( $post->ID, 'ukuran', 'PDF' ),
			'file_id'      => $file_id,
			'driveId'      => $drive_id,
			'pdf_url'      => $resolved_pdf,
			'preview_url'  => $preview_url,
			'download_url' => $download_url,
			'status'       => $post->post_status,
		);
	}

	usort(
		$items,
		function ( $a, $b ) {
			return strcmp( (string) $b['date'], (string) $a['date'] );
		}
	);

	return $items;
}

/**
 * Mengambil seluruh daftar Kurikulum terurut otomatis:
 * 1. Status "Berlaku" selalu di urutan paling atas
 * 2. Urutan prioritas manual (> 0, kecil ke besar)
 * 3. Tahun berlaku terbaru (DESC)
 * 4. Tanggal penetapan terbaru (DESC)
 *
 * @param string $post_status
 * @return array
 */
function sosiologi_get_kurikulum_items( $post_status = 'publish' ) {
	$posts = get_posts(
		array(
			'post_type'      => 'kurikulum',
			'post_status'    => $post_status,
			'posts_per_page' => -1,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);

	$items = array();
	foreach ( $posts as $post ) {
		$file_id  = (int) get_post_meta( $post->ID, 'file_id', true );
		$file_url = $file_id ? wp_get_attachment_url( $file_id ) : '';
		$drive_id = sosiologi_extract_drive_id( sosiologi_get_meta_with_fallback( $post->ID, 'drive_id' ) );
		$pdf_url  = sosiologi_get_meta_with_fallback( $post->ID, 'pdf_url' );

		if ( '' === $drive_id && $pdf_url ) {
			$drive_id = sosiologi_extract_drive_id( $pdf_url );
		}

		$resolved_pdf = $file_url ? $file_url : $pdf_url;
		$preview_url  = '';
		$download_url = '';
		$filename     = '';
		$auto_size    = '';

		if ( $file_id && $file_url ) {
			$fpath        = get_attached_file( $file_id );
			$filename     = $fpath ? basename( $fpath ) : '';
			$auto_size    = ( $fpath && file_exists( $fpath ) ) ? size_format( filesize( $fpath ), 2 ) : '';
			$preview_url  = $file_url;
			$download_url = $file_url;
		} elseif ( $drive_id ) {
			$preview_url  = 'https://drive.google.com/file/d/' . $drive_id . '/preview';
			$download_url = 'https://drive.google.com/uc?export=download&id=' . $drive_id;
		} elseif ( $resolved_pdf ) {
			$preview_url  = $resolved_pdf;
			$download_url = $resolved_pdf;
		}

		$raw_status     = sosiologi_get_meta_with_fallback( $post->ID, 'status_berlaku', 'Berlaku' );
		$status_berlaku = ( 0 === strcasecmp( trim( $raw_status ), 'Berlaku' ) ) ? 'Berlaku' : 'Arsip';
		$tahun          = trim( (string) sosiologi_get_meta_with_fallback( $post->ID, 'tahun_berlaku', '' ) );
		$date_val       = sosiologi_get_meta_with_fallback( $post->ID, 'tanggal', get_the_date( 'Y-m-d', $post->ID ) );
		if ( '' === $tahun && preg_match( '/^(\d{4})/', $date_val, $ym ) ) {
			$tahun = $ym[1];
		}

		$size_val = trim( (string) sosiologi_get_meta_with_fallback( $post->ID, 'ukuran', '' ) );
		if ( '' === $size_val ) {
			$size_val = $auto_size ? $auto_size : 'PDF';
		}

		$items[] = array(
			'id'             => $post->ID,
			'title'          => $post->post_title,
			'description'    => sosiologi_get_meta_with_fallback( $post->ID, 'deskripsi' ),
			'status_berlaku' => $status_berlaku,
			'is_berlaku'     => ( 'Berlaku' === $status_berlaku ),
			'tahun_berlaku'  => $tahun,
			'urutan'         => (int) get_post_meta( $post->ID, 'urutan', true ),
			'date'           => $date_val,
			'pages'          => (int) get_post_meta( $post->ID, 'halaman', true ),
			'size'           => $size_val,
			'filename'       => $filename,
			'file_id'        => $file_id,
			'driveId'        => $drive_id,
			'pdf_url'        => $resolved_pdf,
			'preview_url'    => $preview_url,
			'download_url'   => $download_url,
			'status'         => $post->post_status,
		);
	}

	usort(
		$items,
		function ( $a, $b ) {
			// 1. Kurikulum yang "Berlaku" selalu paling atas
			if ( $a['is_berlaku'] !== $b['is_berlaku'] ) {
				return $a['is_berlaku'] ? -1 : 1;
			}
			// 2. Urutan prioritas manual (> 0 tampil lebih awal)
			$ua = $a['urutan'] > 0 ? $a['urutan'] : 99999;
			$ub = $b['urutan'] > 0 ? $b['urutan'] : 99999;
			if ( $ua !== $ub ) {
				return $ua <=> $ub;
			}
			// 3. Tahun berlaku terbaru (ekstrak angka 4 digit pertama)
			$ya = preg_match( '/(\d{4})/', (string) $a['tahun_berlaku'], $ma ) ? (int) $ma[1] : 0;
			$yb = preg_match( '/(\d{4})/', (string) $b['tahun_berlaku'], $mb ) ? (int) $mb[1] : 0;
			if ( $ya !== $yb ) {
				return $yb <=> $ya;
			}
			// 4. Tanggal penetapan terbaru
			return strcmp( (string) $b['date'], (string) $a['date'] );
		}
	);

	return $items;
}

/**
 * Migrasi otomatis satu kali dari opsi tunggal sosiologi_kurikulum ke CPT kurikulum
 * agar file PDF yang sudah diunggah admin sebelumnya tidak hilang dan langsung berstatus "Berlaku".
 */
function sosiologi_maybe_migrate_legacy_kurikulum() {
	if ( get_option( 'sosiologi_kurikulum_migrated_v1' ) ) {
		return;
	}
	$existing = get_posts(
		array(
			'post_type'      => 'kurikulum',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	if ( ! empty( $existing ) ) {
		update_option( 'sosiologi_kurikulum_migrated_v1', 1, false );
		return;
	}

	$legacy = get_option( 'sosiologi_kurikulum' );
	if ( is_array( $legacy ) ) {
		$judul     = ! empty( $legacy['judul'] ) ? (string) $legacy['judul'] : ( ! empty( $legacy['title'] ) ? (string) $legacy['title'] : 'Kurikulum Program Studi Sosiologi' );
		$deskripsi = ! empty( $legacy['deskripsi'] ) ? (string) $legacy['deskripsi'] : 'Kurikulum aktif berbasis KKNI dan MBKM yang mencakup struktur mata kuliah, CPL, serta panduan akademik Program Studi Sosiologi FISIP Universitas Tadulako.';
		$file_id   = ! empty( $legacy['attachment_id'] ) ? (int) $legacy['attachment_id'] : ( ! empty( $legacy['file_id'] ) ? (int) $legacy['file_id'] : 0 );
		$date_str  = $file_id ? get_the_date( 'Y-m-d', $file_id ) : gmdate( 'Y-m-d' );
		$year_str  = substr( (string) $date_str, 0, 4 );
		$fpath     = $file_id ? get_attached_file( $file_id ) : '';
		$size_str  = ( $fpath && file_exists( $fpath ) ) ? size_format( filesize( $fpath ), 2 ) : '';

		$pid = wp_insert_post(
			array(
				'post_type'   => 'kurikulum',
				'post_title'  => sanitize_text_field( $judul ),
				'post_status' => 'publish',
			)
		);
		if ( $pid && ! is_wp_error( $pid ) ) {
			update_post_meta( $pid, 'status_berlaku', 'Berlaku' );
			update_post_meta( $pid, 'tahun_berlaku', $year_str );
			update_post_meta( $pid, 'urutan', 1 );
			update_post_meta( $pid, 'deskripsi', sanitize_textarea_field( $deskripsi ) );
			update_post_meta( $pid, 'tanggal', $date_str );
			update_post_meta( $pid, 'ukuran', $size_str );
			update_post_meta( $pid, 'file_id', $file_id );
		}
	}

	update_option( 'sosiologi_kurikulum_migrated_v1', 1, false );
}
add_action( 'init', 'sosiologi_maybe_migrate_legacy_kurikulum', 20 );

/**
 * Mengambil seluruh daftar CPL (Kode CPL & Rumusan Capaian Pembelajaran) terurut rapi.
 *
 * @param string $post_status
 * @return array
 */
function sosiologi_get_cpl_items( $post_status = 'publish' ) {
	$posts = get_posts(
		array(
			'post_type'      => 'cpl',
			'post_status'    => $post_status,
			'posts_per_page' => -1,
			'orderby'        => 'ID',
			'order'          => 'ASC',
		)
	);

	$items = array();
	foreach ( $posts as $post ) {
		$items[] = array(
			'id'       => $post->ID,
			'kode_cpl' => $post->post_title,
			'rumusan'  => sosiologi_get_meta_with_fallback( $post->ID, 'rumusan', $post->post_content ),
			'urutan'   => (int) get_post_meta( $post->ID, 'urutan', true ),
			'status'   => $post->post_status,
		);
	}

	usort(
		$items,
		function ( $a, $b ) {
			$ua = $a['urutan'] > 0 ? $a['urutan'] : 99999;
			$ub = $b['urutan'] > 0 ? $b['urutan'] : 99999;
			if ( $ua !== $ub ) {
				return $ua <=> $ub;
			}
			return strnatcasecmp( (string) $a['kode_cpl'], (string) $b['kode_cpl'] );
		}
	);

	return $items;
}

/**
 * Mengambil daftar Jadwal Pendaftaran / Ujian Tugas Akhir.
 *
 * @param string $post_status
 * @return array
 */
function sosiologi_get_jadwal_ujian_items( $post_status = 'publish' ) {
	$posts = get_posts(
		array(
			'post_type'      => 'jadwal_ujian',
			'post_status'    => $post_status,
			'posts_per_page' => -1,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);

	$items = array();
	foreach ( $posts as $post ) {
		$date_ymd     = sosiologi_get_meta_with_fallback( $post->ID, 'tanggal_ujian', get_the_date( 'Y-m-d', $post->ID ) );
		$hari_tanggal = sosiologi_get_meta_with_fallback( $post->ID, 'hari_tanggal' );
		if ( '' === $hari_tanggal && $date_ymd ) {
			$hari_tanggal = function_exists( 'sosiologi_format_ymd_display' ) ? sosiologi_format_ymd_display( $date_ymd ) : $date_ymd;
		}

		$items[] = array(
			'id'            => $post->ID,
			'judul'         => $post->post_title,
			'date'          => $date_ymd,
			'hari_tanggal'  => $hari_tanggal,
			'jenis_ujian'   => sosiologi_get_meta_with_fallback( $post->ID, 'jenis_ujian', 'Ujian Proposal' ),
			'nama'          => sosiologi_get_meta_with_fallback( $post->ID, 'nama' ),
			'stambuk'       => sosiologi_get_meta_with_fallback( $post->ID, 'stambuk' ),
			'ipk'           => sosiologi_get_meta_with_fallback( $post->ID, 'ipk' ),
			'angkatan'      => sosiologi_get_meta_with_fallback( $post->ID, 'angkatan' ),
			'konsentrasi'   => sosiologi_get_meta_with_fallback( $post->ID, 'konsentrasi' ),
			'dosen_wali'    => sosiologi_get_meta_with_fallback( $post->ID, 'dosen_wali' ),
			'ketua'         => sosiologi_get_meta_with_fallback( $post->ID, 'ketua' ),
			'sekretaris'    => sosiologi_get_meta_with_fallback( $post->ID, 'sekretaris' ),
			'penguji_utama' => sosiologi_get_meta_with_fallback( $post->ID, 'penguji_utama' ),
			'pembimbing_1'  => sosiologi_get_meta_with_fallback( $post->ID, 'pembimbing_1' ),
			'pembimbing_2'  => sosiologi_get_meta_with_fallback( $post->ID, 'pembimbing_2' ),
			'tahun_ajaran'  => sosiologi_get_meta_with_fallback( $post->ID, 'tahun_ajaran' ),
			'status'        => $post->post_status,
		);
	}

	usort(
		$items,
		function ( $a, $b ) {
			return strcmp( (string) $b['date'], (string) $a['date'] );
		}
	);

	return $items;
}

/**
 * Mengambil daftar Kalender Akademik.
 *
 * @param string $post_status
 * @return array
 */
function sosiologi_get_kalender_items( $post_status = 'publish' ) {
	$posts = get_posts(
		array(
			'post_type'      => 'kalender_akademik',
			'post_status'    => $post_status,
			'posts_per_page' => -1,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);

	$items = array();
	foreach ( $posts as $post ) {
		$file_id  = (int) get_post_meta( $post->ID, 'file_id', true );
		$file_url = $file_id ? wp_get_attachment_url( $file_id ) : '';
		$pdf_url  = $file_url ? $file_url : sosiologi_get_meta_with_fallback( $post->ID, 'pdf_url' );

		$items[] = array(
			'id'          => $post->ID,
			'title'       => $post->post_title,
			'year'        => sosiologi_get_meta_with_fallback( $post->ID, 'tahun_ajaran', gmdate( 'Y' ) . '/' . ( gmdate( 'Y' ) + 1 ) ),
			'semester'    => sosiologi_get_meta_with_fallback( $post->ID, 'semester', 'Semester Gasal' ),
			'month'       => sosiologi_get_meta_with_fallback( $post->ID, 'bulan_rentang' ),
			'posted_date' => sosiologi_get_meta_with_fallback( $post->ID, 'tanggal_post', get_the_date( 'Y-m-d', $post->ID ) ),
			'description' => sosiologi_get_meta_with_fallback( $post->ID, 'deskripsi' ),
			'file_id'     => $file_id,
			'pdf_url'     => $pdf_url,
			'status'      => $post->post_status,
		);
	}

	usort(
		$items,
		function ( $a, $b ) {
			return strcmp( (string) $b['posted_date'], (string) $a['posted_date'] );
		}
	);

	return $items;
}

/**
 * Mengambil daftar Buku dengan normalisasi field penulis/penerbit/cover.
 *
 * @param string $post_status
 * @return array
 */
function sosiologi_get_buku_items( $post_status = 'publish' ) {
	$posts = get_posts(
		array(
			'post_type'      => 'buku',
			'post_status'    => $post_status,
			'posts_per_page' => -1,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);

	$items = array();
	foreach ( $posts as $post ) {
		$penulis = sosiologi_get_meta_with_fallback( $post->ID, 'nama_penulis' );
		if ( '' === $penulis ) {
			$penulis = sosiologi_get_meta_with_fallback( $post->ID, 'penulis' );
		}
		$sinopsis = $post->post_excerpt ? $post->post_excerpt : wp_strip_all_tags( $post->post_content );
		$thumb_id = (int) get_post_meta( $post->ID, '_thumbnail_id', true );
		$cover    = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'medium_large' ) : '';
		if ( ! $cover && function_exists( 'sosiologi_get_post_external_image_url' ) ) {
			$cover = sosiologi_get_post_external_image_url( $post->ID );
		}

		$items[] = array(
			'id'           => $post->ID,
			'judul'        => $post->post_title,
			'nama_penulis' => $penulis,
			'penerbit'     => sosiologi_get_meta_with_fallback( $post->ID, 'penerbit' ),
			'tahun_terbit' => sosiologi_get_meta_with_fallback( $post->ID, 'tahun_terbit' ),
			'isbn'         => sosiologi_get_meta_with_fallback( $post->ID, 'isbn' ),
			'link_buku'    => sosiologi_get_meta_with_fallback( $post->ID, 'link_buku' ),
			'sinopsis'     => $sinopsis,
			'cover_id'     => $thumb_id,
			'cover_url'    => $cover,
			'permalink'    => get_permalink( $post->ID ),
			'status'       => $post->post_status,
		);
	}

	return $items;
}

/**
 * Mengambil daftar Foto Hero Slider.
 *
 * @param string $post_status
 * @return array
 */
function sosiologi_get_hero_slider_items( $post_status = 'publish' ) {
	$posts = get_posts(
		array(
			'post_type'      => 'foto_hero_slider',
			'post_status'    => $post_status,
			'posts_per_page' => -1,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);

	$items = array();
	foreach ( $posts as $post ) {
		$foto_id  = (int) get_post_meta( $post->ID, 'foto', true );
		$foto_url = $foto_id ? wp_get_attachment_image_url( $foto_id, 'large' ) : '';
		if ( ! $foto_url ) {
			$thumb_id = (int) get_post_meta( $post->ID, '_thumbnail_id', true );
			$foto_id  = $foto_id ? $foto_id : $thumb_id;
			$foto_url = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'large' ) : '';
		}
		if ( ! $foto_url && function_exists( 'get_field' ) ) {
			$acf_foto = get_field( 'foto', $post->ID );
			if ( is_array( $acf_foto ) && ! empty( $acf_foto['url'] ) ) {
				$foto_url = $acf_foto['url'];
				$foto_id  = ! empty( $acf_foto['ID'] ) ? (int) $acf_foto['ID'] : $foto_id;
			} elseif ( is_string( $acf_foto ) ) {
				$foto_url = $acf_foto;
			}
		}
		if ( ! $foto_url && function_exists( 'sosiologi_get_post_external_image_url' ) ) {
			$foto_url = sosiologi_get_post_external_image_url( $post->ID );
		}
		if ( $foto_url && function_exists( 'sosiologi_normalize_image_url' ) ) {
			$foto_url = sosiologi_normalize_image_url( $foto_url );
		}

		$items[] = array(
			'id'        => $post->ID,
			'title'     => $post->post_title,
			'foto_id'   => $foto_id,
			'foto_url'  => $foto_url,
			'urutan'    => (int) get_post_meta( $post->ID, 'urutan', true ),
			'date'      => get_the_date( 'Y-m-d', $post->ID ),
			'timestamp' => (int) get_post_time( 'U', true, $post->ID ),
			'status'    => $post->post_status,
		);
	}

	usort(
		$items,
		function ( $a, $b ) {
			$ua    = (int) ( $a['urutan'] ?? 0 );
			$ub    = (int) ( $b['urutan'] ?? 0 );
			$has_a = $ua > 0;
			$has_b = $ub > 0;
			if ( $has_a && $has_b && $ua !== $ub ) {
				return $ua <=> $ub;
			}
			if ( $has_a !== $has_b ) {
				return $has_a ? -1 : 1;
			}
			if ( $a['timestamp'] !== $b['timestamp'] ) {
				return $b['timestamp'] <=> $a['timestamp'];
			}
			return $b['id'] <=> $a['id'];
		}
	);

	return $items;
}

/**
 * Mengambil daftar Berita / Policy Brief berdasarkan kategori post standar.
 *
 * @param string $category_slug
 * @param string $post_status
 * @return array
 */
function sosiologi_get_standard_posts_items( $category_slug = '', $post_status = 'publish' ) {
	$args = array(
		'post_type'      => 'post',
		'post_status'    => $post_status,
		'posts_per_page' => -1,
		'orderby'        => 'date',
		'order'          => 'DESC',
	);
	if ( '' !== $category_slug ) {
		$args['category_name'] = $category_slug;
	}

	$posts = get_posts( $args );
	$items = array();
	foreach ( $posts as $post ) {
		$thumb_id  = (int) get_post_meta( $post->ID, '_thumbnail_id', true );
		$thumb_url = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'medium_large' ) : '';
		if ( ! $thumb_url && function_exists( 'sosiologi_get_post_external_image_url' ) ) {
			$thumb_url = sosiologi_get_post_external_image_url( $post->ID );
		}
		$cats      = wp_get_post_categories( $post->ID, array( 'fields' => 'names' ) );

		$pb_file_id  = (int) get_post_meta( $post->ID, 'file_policy_brief', true );
		$pb_file_url = $pb_file_id ? wp_get_attachment_url( $pb_file_id ) : '';
		if ( ! $pb_file_url && function_exists( 'get_field' ) ) {
			$acf_pb = get_field( 'file_policy_brief', $post->ID );
			if ( is_array( $acf_pb ) && ! empty( $acf_pb['url'] ) ) {
				$pb_file_url = $acf_pb['url'];
				$pb_file_id  = ! empty( $acf_pb['ID'] ) ? (int) $acf_pb['ID'] : $pb_file_id;
			} elseif ( is_string( $acf_pb ) ) {
				$pb_file_url = $acf_pb;
			}
		}

		$items[] = array(
			'id'             => $post->ID,
			'title'          => $post->post_title,
			'excerpt'        => $post->post_excerpt ? $post->post_excerpt : wp_trim_words( wp_strip_all_tags( $post->post_content ), 24 ),
			'content'        => $post->post_content,
			'date'           => get_the_date( 'Y-m-d', $post->ID ),
			'categories'     => implode( ', ', (array) $cats ),
			'thumb_id'       => $thumb_id,
			'thumb_url'      => $thumb_url,
			'pb_file_id'     => $pb_file_id,
			'pb_file_url'    => $pb_file_url,
			'permalink'      => get_permalink( $post->ID ),
			'status'         => $post->post_status,
		);
	}

	return $items;
}

/**
 * Mengambil daftar Kotak Masuk Pesan Kontak.
 *
 * @param string $post_status
 * @return array
 */
function sosiologi_get_pesan_kontak_items( $post_status = 'any' ) {
	$posts = get_posts(
		array(
			'post_type'      => 'pesan_kontak',
			'post_status'    => $post_status,
			'posts_per_page' => -1,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);

	$items = array();
	foreach ( $posts as $post ) {
		$items[] = array(
			'id'          => $post->ID,
			'pengirim'    => sosiologi_get_meta_with_fallback( $post->ID, 'pengirim' ),
			'email'       => sosiologi_get_meta_with_fallback( $post->ID, 'email' ),
			'subjek'      => sosiologi_get_meta_with_fallback( $post->ID, 'subjek', $post->post_title ),
			'pesan'       => $post->post_content,
			'status_baca' => sosiologi_get_meta_with_fallback( $post->ID, 'status_baca', 'baru' ),
			'mail_sent'   => sosiologi_get_meta_with_fallback( $post->ID, 'mail_sent', 'saved' ),
			'tanggal'     => get_the_date( 'Y-m-d H:i', $post->ID ),
		);
	}

	return $items;
}

/**
 * Mengisi data default awal satu kali saja agar laman yang semula hardcoded tidak kosong
 * saat sistem baru diaktifkan, dan tetap bebas diubah/dihapus via admin.
 */
function sosiologi_seed_default_records_once() {
	if ( get_option( SOSIOLOGI_SEEDED_DEFAULTS_OPTION ) ) {
		return;
	}

	$cpt_has_posts = function ( $post_type ) {
		$existing = get_posts(
			array(
				'post_type'      => $post_type,
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		return ! empty( $existing );
	};

	// 1. Seed Tenaga Pendidik (6 dosen awal)
	if ( ! $cpt_has_posts( 'tenaga_pendidik' ) ) {
		$dosen_seeds = array(
			array( 'Dr. Ahmad Fauzi, M.Si', 'Sosiologi Perkotaan', 'Sosiologi Perkotaan & Pembangunan', 'Dosen Tetap', 'ahmad.fauzi@university.ac.id', '0312087501', '197508122003121001', 'Lektor Kepala / IV-a', '0812-3456-7801', 'https://picsum.photos/seed/faculty1/400/400', 1 ),
			array( 'Prof. Dr. Siti Nurhaliza, M.A', 'Sosiologi Gender', 'Sosiologi Gender & Keluarga', 'Profesor', 'siti.nurhaliza@university.ac.id', '0315067202', '197206152000122002', 'Guru Besar / IV-d', '0813-2345-6702', 'https://picsum.photos/seed/faculty2/400/400', 2 ),
			array( 'Dr. Budi Santoso, M.Sos', 'Sosiologi Politik', 'Sosiologi Politik & Konflik Sosial', 'Dosen Tetap', 'budi.santoso@university.ac.id', '0320098003', '198009202005011003', 'Lektor / III-d', '0821-9876-5403', 'https://picsum.photos/seed/faculty3/400/400', 3 ),
			array( 'Dr. Ratna Dewi, M.A', 'Sosiologi Budaya', 'Sosiologi Budaya & Media', 'Dosen Tetap', 'ratna.dewi@university.ac.id', '0318088304', '198308182008122004', 'Lektor / III-c', '0857-1122-3304', 'https://picsum.photos/seed/faculty4/400/400', 4 ),
			array( 'Prof. Dr. Hendra Wijaya, M.Si', 'Sosiologi Ekonomi', 'Sosiologi Ekonomi & Industri', 'Profesor', 'hendra.wijaya@university.ac.id', '0310067005', '197006101998031005', 'Guru Besar / IV-c', '0811-4455-6605', 'https://picsum.photos/seed/faculty5/400/400', 5 ),
			array( 'Dr. Maya Sari, M.Sos', 'Sosiologi Pendidikan', 'Sosiologi Pendidikan & Pemuda', 'Profesor', 'maya.sari@university.ac.id', '0325099106', '199109252016092006', 'Lektor Kepala / IV-b', '0852-6677-8806', 'https://picsum.photos/seed/faculty6/400/400', 6 ),
		);
		foreach ( $dosen_seeds as $d ) {
			$pid = wp_insert_post( array( 'post_type' => 'tenaga_pendidik', 'post_title' => $d[0], 'post_status' => 'publish' ) );
			if ( $pid && ! is_wp_error( $pid ) ) {
				update_post_meta( $pid, 'bidang_singkat', $d[1] );
				update_post_meta( $pid, 'bidang_ilmu', $d[2] );
				update_post_meta( $pid, 'status_dosen', $d[3] );
				update_post_meta( $pid, 'email', $d[4] );
				update_post_meta( $pid, 'nidn', $d[5] );
				update_post_meta( $pid, 'nip', $d[6] );
				update_post_meta( $pid, 'pangkat_gol', $d[7] );
				update_post_meta( $pid, 'no_hp', $d[8] );
				update_post_meta( $pid, 'foto_url', $d[9] );
				update_post_meta( $pid, 'urutan', $d[10] );
			}
		}
	}

	// 2. Seed Tenaga Kependidikan (6 staf awal)
	if ( ! $cpt_has_posts( 'tenaga_kependidikan' ) ) {
		$tendik_seeds = array(
			array( 'Dewi Anggraini, S.Sos', 'Kepala Tata Usaha', 'Administrasi', 'dewi.anggraini@university.ac.id', '198506152009032003', 'https://picsum.photos/seed/staff1/400/400', 1 ),
			array( 'Andi Prasetyo, S.E', 'Staff Keuangan', 'Administrasi', 'andi.prasetyo@university.ac.id', '198803222011011004', 'https://picsum.photos/seed/staff2/400/400', 2 ),
			array( 'Siti Rahayu, S.Kom', 'Teknisi Laboratorium', 'Teknis', 'siti.rahayu@university.ac.id', '199007182014032005', 'https://picsum.photos/seed/staff3/400/400', 3 ),
			array( 'Budi Hartono, A.Md', 'Staff IT & Multimedia', 'Teknis', 'budi.hartono@university.ac.id', '198712102012011006', 'https://picsum.photos/seed/staff4/400/400', 4 ),
			array( 'Lina Marlina, S.Sos', 'Staff Kemahasiswaan', 'Administrasi', 'lina.marlina@university.ac.id', '199205282016092007', 'https://picsum.photos/seed/staff5/400/400', 5 ),
			array( 'Rudi Setiawan, S.T', 'Teknisi Jaringan', 'Teknis', 'rudi.setiawan@university.ac.id', '198909142015011008', 'https://picsum.photos/seed/staff6/400/400', 6 ),
		);
		foreach ( $tendik_seeds as $t ) {
			$pid = wp_insert_post( array( 'post_type' => 'tenaga_kependidikan', 'post_title' => $t[0], 'post_status' => 'publish' ) );
			if ( $pid && ! is_wp_error( $pid ) ) {
				update_post_meta( $pid, 'posisi', $t[1] );
				update_post_meta( $pid, 'kategori', $t[2] );
				update_post_meta( $pid, 'email', $t[3] );
				update_post_meta( $pid, 'nip', $t[4] );
				update_post_meta( $pid, 'foto_url', $t[5] );
				update_post_meta( $pid, 'urutan', $t[6] );
			}
		}
	}

	// 3. Seed Penelitian (15 data awal)
	if ( ! $cpt_has_posts( 'penelitian' ) ) {
		$penelitian_seeds = array(
			array( 'Dr. Ahmad Fauzi, M.Si & Tim', 2024, 'Dinamika Perubahan Sosial dalam Era Digital: Studi Kasus Masyarakat Urban di Indonesia', 'https://example.com/penelitian/2024/dinamika-perubahan-sosial.pdf' ),
			array( 'Prof. Dr. Siti Nurhaliza, M.A', 2024, 'Analisis Konflik Sosial dan Resolusi dalam Komunitas Multikultural', 'https://example.com/penelitian/2024/konflik-sosial.pdf' ),
			array( 'Dr. Budi Santoso & Dr. Dewi Lestari', 2023, 'Pola Migrasi dan Adaptasi Sosial di Wilayah Perbatasan', 'https://example.com/penelitian/2023/pola-migrasi.pdf' ),
			array( 'Dr. Rina Wijaya, M.Soc', 2023, 'Stratifikasi Sosial dan Mobilitas Vertikal dalam Masyarakat Modern', 'https://example.com/penelitian/2023/stratifikasi-sosial.pdf' ),
			array( 'Dr. Andi Pratama & Tim Riset', 2022, 'Peran Media Sosial dalam Pembentukan Opini Publik', 'https://example.com/penelitian/2022/media-sosial.pdf' ),
			array( 'Dr. Maria Ulfa & Kelompok Riset', 2022, 'Gender dan Kesetaraan dalam Ruang Publik Indonesia', 'https://example.com/penelitian/2022/gender-kesetaraan.pdf' ),
			array( 'Prof. Dr. Bambang Susilo', 2021, 'Transformasi Nilai Budaya di Era Globalisasi', 'https://example.com/penelitian/2021/transformasi-budaya.pdf' ),
			array( 'Dr. Fitri Handayani & Tim', 2021, 'Ketimpangan Ekonomi dan Dampak Sosialnya', 'https://example.com/penelitian/2021/ketimpangan-ekonomi.pdf' ),
			array( 'Dr. Hendra Wijaya, M.A', 2020, 'Gerakan Sosial Baru dalam Masyarakat Digital', 'https://example.com/penelitian/2020/gerakan-sosial.pdf' ),
			array( 'Dr. Yuni Astuti & Kolaborator', 2020, 'Resiliensi Komunitas Pasca Bencana Alam', 'https://example.com/penelitian/2020/resiliensi-komunitas.pdf' ),
			array( 'Prof. Dr. Agus Salim', 2019, 'Urbanisasi dan Perubahan Struktur Keluarga', 'https://example.com/penelitian/2019/urbanisasi.pdf' ),
			array( 'Dr. Linda Kurniawan & Tim', 2019, 'Partisipasi Politik Generasi Milenial', 'https://example.com/penelitian/2019/partisipasi-politik.pdf' ),
			array( 'Dr. Rudi Hartono, M.Si', 2018, 'Identitas Sosial dalam Masyarakat Plural', 'https://example.com/penelitian/2018/identitas-sosial.pdf' ),
			array( 'Dr. Sari Wulandari & Kelompok', 2018, 'Pemberdayaan Masyarakat Desa di Era Digital', 'https://example.com/penelitian/2018/pemberdayaan-desa.pdf' ),
			array( 'Prof. Dr. Joko Purnomo', 2017, 'Dinamika Perubahan Sosial Ekonomi Pedesaan', 'https://example.com/penelitian/2017/perubahan-ekonomi.pdf' ),
		);
		foreach ( $penelitian_seeds as $r ) {
			$pid = wp_insert_post( array( 'post_type' => 'penelitian', 'post_title' => $r[2], 'post_status' => 'publish' ) );
			if ( $pid && ! is_wp_error( $pid ) ) {
				update_post_meta( $pid, 'nama_tim', $r[0] );
				update_post_meta( $pid, 'tahun', (string) $r[1] );
				update_post_meta( $pid, 'link_dokumen', $r[3] );
			}
		}
	}

	// 4. Seed Panduan Tugas Akhir (8 panduan awal)
	if ( ! $cpt_has_posts( 'panduan_ta' ) ) {
		$panduan_seeds = array(
			array( 'Panduan Penulisan Proposal Skripsi', 'Pedoman lengkap untuk menyusun proposal penelitian skripsi dengan format dan struktur yang benar sesuai standar Program Studi Sosiologi', 'Proposal', '2024-03-15', 45, '2.8 MB', '1f6n_Kj4o1q7XWgZDl8waYhqVmlUwQ6CR' ),
			array( 'Template Format Penulisan Tugas Akhir', 'Template resmi untuk format penulisan tugas akhir mencakup cover, abstrak, daftar isi, hingga lampiran', 'Template', '2024-03-10', 12, '850 KB', '1f6n_Kj4o1q7XWgZDl8waYhqVmlUwQ6CR' ),
			array( 'Pedoman Metodologi Penelitian Sosial', 'Panduan komprehensif tentang berbagai metode penelitian sosial, teknik pengumpulan data, dan analisis data kualitatif maupun kuantitatif', 'Metodologi', '2024-03-05', 68, '3.2 MB', '1f6n_Kj4o1q7XWgZDl8waYhqVmlUwQ6CR' ),
			array( 'Panduan Sitasi dan Daftar Pustaka APA Style', 'Cara penulisan sitasi dan daftar pustaka menggunakan format APA Style edisi terbaru dengan contoh lengkap', 'Referensi', '2024-02-28', 32, '1.5 MB', '1f6n_Kj4o1q7XWgZDl8waYhqVmlUwQ6CR' ),
			array( 'Etika Penelitian dan Kode Etik Sosiologi', 'Panduan etika penelitian sosial, informed consent, dan kode etik yang harus dipatuhi dalam penelitian sosiologi', 'Etika', '2024-02-20', 28, '1.1 MB', '1f6n_Kj4o1q7XWgZDl8waYhqVmlUwQ6CR' ),
			array( 'Panduan Ujian Sidang Skripsi', 'Prosedur dan persiapan menghadapi ujian sidang skripsi, tips presentasi, dan tata cara ujian', 'Sidang', '2024-02-15', 22, '980 KB', '1f6n_Kj4o1q7XWgZDl8waYhqVmlUwQ6CR' ),
			array( 'Contoh Abstrak Skripsi yang Baik', 'Kumpulan contoh abstrak skripsi dari berbagai topik sosiologi dengan struktur penulisan yang benar', 'Contoh', '2024-02-10', 18, '750 KB', '1f6n_Kj4o1q7XWgZDl8waYhqVmlUwQ6CR' ),
			array( 'Panduan Analisis Data SPSS untuk Penelitian Sosial', 'Tutorial lengkap penggunaan SPSS untuk analisis data kuantitatif dalam penelitian sosiologi', 'Analisis', '2024-01-30', 52, '2.6 MB', '1f6n_Kj4o1q7XWgZDl8waYhqVmlUwQ6CR' ),
		);
		foreach ( $panduan_seeds as $g ) {
			$pid = wp_insert_post( array( 'post_type' => 'panduan_ta', 'post_title' => $g[0], 'post_status' => 'publish' ) );
			if ( $pid && ! is_wp_error( $pid ) ) {
				update_post_meta( $pid, 'deskripsi', $g[1] );
				update_post_meta( $pid, 'kategori', $g[2] );
				update_post_meta( $pid, 'tanggal', $g[3] );
				update_post_meta( $pid, 'halaman', $g[4] );
				update_post_meta( $pid, 'ukuran', $g[5] );
				update_post_meta( $pid, 'drive_id', $g[6] );
			}
		}
	}

	// 5. Seed Jadwal Ujian TA (6 jadwal awal)
	if ( ! $cpt_has_posts( 'jadwal_ujian' ) ) {
		$ujian_seeds = array(
			array( '2024-03-20', 'Andi Setiawan', 'F1B120001', '3.85', '2020', 'Sosiologi Perkotaan', 'Dr. Siti Nurhaliza, M.Si', 'Rabu, 20 Maret 2024', 'Ujian Proposal', 'Prof. Dr. Ahmad Dahlan, M.A', 'Dr. Rina Susanti, M.Si', 'Dr. Budi Santoso, M.Soc', 'Dr. Dewi Sartika, M.Si', 'Dr. Joko Widodo, M.A', '2023/2024', 'Transformasi Sosial Masyarakat Urban Pasca Pandemi: Studi Kasus di Jakarta Selatan' ),
			array( '2024-03-19', 'Siti Fatimah', 'F1B120002', '3.92', '2020', 'Sosiologi Industri', 'Dr. Budi Santoso, M.Soc', 'Selasa, 19 Maret 2024', 'Ujian Hasil', 'Dr. Ahmad Yani, M.Si', 'Dr. Maya Sari, M.A', 'Prof. Dr. Hasan Basri, M.Si', 'Dr. Linda Wahyuni, M.Soc', 'Dr. Yudi Pratama, M.A', '2023/2024', 'Dinamika Hubungan Industrial di Era Digitalisasi: Perspektif Pekerja Gig Economy' ),
			array( '2024-03-18', 'Muhammad Rizki', 'F1B120003', '3.78', '2020', 'Sosiologi Pedesaan', 'Dr. Dewi Sartika, M.Si', 'Senin, 18 Maret 2024', 'Ujian Skripsi', 'Dr. Bambang Sutopo, M.Si', 'Dr. Ani Wijayanti, M.A', 'Dr. Citra Dewi, M.Soc', 'Dr. Eko Prasetyo, M.Si', 'Dr. Fitri Handayani, M.A', '2023/2024', 'Perubahan Struktur Sosial Ekonomi Desa Wisata: Studi di Kabupaten Bantul' ),
			array( '2024-03-15', 'Nur Azizah', 'F1B120004', '3.88', '2020', 'Sosiologi Gender', 'Dr. Linda Wahyuni, M.Soc', 'Jumat, 15 Maret 2024', 'Ujian Proposal', 'Prof. Dr. Ratna Sari, M.Si', 'Dr. Hendra Wijaya, M.A', 'Dr. Intan Permata, M.Soc', 'Dr. Kartini Mulyadi, M.Si', 'Dr. Lukman Hakim, M.A', '2023/2024', 'Representasi Perempuan dalam Ruang Publik Digital: Analisis Media Sosial Instagram' ),
			array( '2024-03-14', 'Reza Pradipta', 'F1B120005', '3.75', '2020', 'Sosiologi Politik', 'Dr. Eko Prasetyo, M.Si', 'Kamis, 14 Maret 2024', 'Ujian Hasil', 'Dr. Surya Dharma, M.A', 'Dr. Novia Lestari, M.Si', 'Prof. Dr. Agus Salim, M.Soc', 'Dr. Putri Maharani, M.Si', 'Dr. Rudi Hartono, M.A', '2023/2024', 'Partisipasi Politik Pemuda dalam Pemilu 2024: Studi Komparatif Generasi Z dan Milenial' ),
			array( '2024-03-13', 'Dian Purnama', 'F1B120006', '3.90', '2020', 'Sosiologi Pendidikan', 'Dr. Kartini Mulyadi, M.Si', 'Rabu, 13 Maret 2024', 'Ujian Skripsi', 'Dr. Fajar Nugroho, M.Si', 'Dr. Sari Rahayu, M.A', 'Dr. Taufik Hidayat, M.Soc', 'Dr. Umi Kalsum, M.Si', 'Dr. Wawan Setiawan, M.A', '2023/2024', 'Kesenjangan Akses Pendidikan di Era Digital: Perspektif Sosiologi Pendidikan' ),
		);
		foreach ( $ujian_seeds as $u ) {
			$pid = wp_insert_post( array( 'post_type' => 'jadwal_ujian', 'post_title' => $u[15], 'post_status' => 'publish' ) );
			if ( $pid && ! is_wp_error( $pid ) ) {
				update_post_meta( $pid, 'tanggal_ujian', $u[0] );
				update_post_meta( $pid, 'nama', $u[1] );
				update_post_meta( $pid, 'stambuk', $u[2] );
				update_post_meta( $pid, 'ipk', $u[3] );
				update_post_meta( $pid, 'angkatan', $u[4] );
				update_post_meta( $pid, 'konsentrasi', $u[5] );
				update_post_meta( $pid, 'dosen_wali', $u[6] );
				update_post_meta( $pid, 'hari_tanggal', $u[7] );
				update_post_meta( $pid, 'jenis_ujian', $u[8] );
				update_post_meta( $pid, 'ketua', $u[9] );
				update_post_meta( $pid, 'sekretaris', $u[10] );
				update_post_meta( $pid, 'penguji_utama', $u[11] );
				update_post_meta( $pid, 'pembimbing_1', $u[12] );
				update_post_meta( $pid, 'pembimbing_2', $u[13] );
				update_post_meta( $pid, 'tahun_ajaran', $u[14] );
			}
		}
	}

	// 6. Seed Kalender Akademik (1 data awal)
	if ( ! $cpt_has_posts( 'kalender_akademik' ) ) {
		$pid = wp_insert_post(
			array(
				'post_type'   => 'kalender_akademik',
				'post_title'  => 'Kalender Akademik Semester Genap',
				'post_status' => 'publish',
			)
		);
		if ( $pid && ! is_wp_error( $pid ) ) {
			update_post_meta( $pid, 'tahun_ajaran', '2024/2025' );
			update_post_meta( $pid, 'semester', 'Semester Genap' );
			update_post_meta( $pid, 'bulan_rentang', 'Januari - Juni 2025' );
			update_post_meta( $pid, 'tanggal_post', '2024-12-15' );
			update_post_meta( $pid, 'deskripsi', 'Jadwal lengkap kegiatan akademik semester genap tahun ajaran 2024/2025 termasuk perkuliahan, UTS, UAS, dan wisuda' );
			update_post_meta( $pid, 'pdf_url', 'https://www.africau.edu/images/default/sample.pdf' );
		}
	}

	update_option( SOSIOLOGI_SEEDED_DEFAULTS_OPTION, gmdate( 'Y-m-d H:i:s' ) );
}
add_action( 'init', 'sosiologi_seed_default_records_once', 20 );
