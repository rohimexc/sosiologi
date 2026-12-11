<?php
/**
 * Engine Terpadu Template, Export, dan Import Excel (.xlsx)
 * untuk seluruh modul data Portal Sosiologi.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Mengonversi nilai tanggal Excel (serial number maupun string) ke format Y-m-d.
 *
 * @param mixed $value
 * @return string
 */
function sosiologi_parse_excel_date( $value ) {
	$raw = trim( (string) $value );
	if ( '' === $raw ) {
		return '';
	}

	// Angka serial tanggal Excel (mis. 45369)
	if ( is_numeric( $raw ) ) {
		$num = (float) $raw;
		if ( $num >= 25569 && $num <= 73050 ) {
			$unix = (int) round( ( $num - 25569 ) * 86400 );
			return gmdate( 'Y-m-d', $unix );
		}
	}

	if ( preg_match( '/^(\d{4})(\d{2})(\d{2})$/', $raw, $m ) ) {
		return $m[1] . '-' . $m[2] . '-' . $m[3];
	}

	if ( function_exists( 'sosiologi_parse_date_to_ymd' ) ) {
		$parsed = sosiologi_parse_date_to_ymd( $raw );
		if ( '' !== $parsed ) {
			if ( preg_match( '/^(\d{4})(\d{2})(\d{2})$/', $parsed, $m ) ) {
				return $m[1] . '-' . $m[2] . '-' . $m[3];
			}
			return $parsed;
		}
	}

	$ts = strtotime( str_replace( '/', '-', $raw ) );
	return $ts ? gmdate( 'Y-m-d', $ts ) : '';
}

/**
 * Konfigurasi kolom, sheet, contoh baris, dan pemetaan ekspor/impor untuk 10 modul Excel.
 *
 * @return array
 */
function sosiologi_get_excel_modules_config() {
	return array(
		'dosen' => array(
			'label'       => 'Tenaga Pendidik (Dosen)',
			'sheet_title' => 'Tenaga Pendidik',
			'filename'    => 'Tenaga_Pendidik',
			'headers'     => array( 'Nama Lengkap & Gelar', 'Bidang Ilmu', 'Jabatan Akademik', 'Email', 'NIDN', 'NIP', 'Pangkat/Golongan', 'No. HP', 'URL Foto (Opsional)', 'Urutan', 'Status Kepegawaian (PNS/PPPK/Non ASN)' ),
			'sample'      => array( 'Dr. Contoh Sosiolog, M.Si', 'Sosiologi Pembangunan & Desa', 'Lektor Kepala', 'contoh.dosen@untad.ac.id', '0011223344', '198001012005011001', 'Pembina (IV/a)', '081234567890', '', '0', 'PNS' ),
		),
		'tendik' => array(
			'label'       => 'Tenaga Kependidikan',
			'sheet_title' => 'Tenaga Kependidikan',
			'filename'    => 'Tenaga_Kependidikan',
			'headers'     => array( 'Nama Lengkap & Gelar', 'Jabatan / Posisi', 'Kategori Unit', 'Email', 'NIP', 'No. HP', 'URL Foto (Opsional)', 'Urutan', 'Status Kepegawaian (PNS/PPPK/Non ASN)', 'Pangkat/Golongan' ),
			'sample'      => array( 'Andi Rahmat, S.Sos', 'Staf Administrasi Akademik', 'Administrasi', 'andi.rahmat@untad.ac.id', '199001012015011001', '081344556677', '', '0', 'PNS', 'Penata Muda (III/a)' ),
		),
		'penelitian' => array(
			'label'       => 'Penelitian',
			'sheet_title' => 'Data Penelitian',
			'filename'    => 'Data_Penelitian',
			'headers'     => array( 'Nama Tim / Peneliti', 'Tahun', 'Judul Penelitian', 'Link Dokumen' ),
			'sample'      => array( 'Dr. Ahmad Fauzi, M.Si & Tim', '2025', 'Transformasi Sosial Masyarakat Pesisir Sulawesi Tengah', 'https://example.com/dokumen-penelitian.pdf' ),
		),
		'pengabdian' => array(
			'label'       => 'Pengabdian Masyarakat',
			'sheet_title' => 'Data Pengabdian',
			'filename'    => 'Data_Pengabdian',
			'headers'     => array( 'Judul Pengabdian', 'Nama Pelaksana', 'Jenis Pengabdian', 'Tanggal Pelaksanaan (YYYY-MM-DD)', 'Tahun', 'Lokasi', 'Link Dokumen' ),
			'sample'      => array( 'Pelatihan Literasi Digital Masyarakat Desa', 'Tim Pengabdian Prodi Sosiologi', 'Pendampingan', '2025-05-12', '2025', 'Kabupaten Sigi, Sulawesi Tengah', 'https://example.com/laporan-pengabdian.pdf' ),
		),
		'publikasi' => array(
			'label'       => 'Publikasi Ilmiah',
			'sheet_title' => 'Data Publikasi',
			'filename'    => 'Data_Publikasi',
			'headers'     => array( 'Nama Dosen', 'Judul Publikasi', 'Jenis (Jurnal/Prosiding/dll)', 'Media / Nama Jurnal', 'Status Penulis', 'Tahun Terbit', 'Link Artikel/DOI', 'Link Dokumen/Sertifikat' ),
			'sample'      => array( 'Dr. Budi Santoso, M.Sos', 'Dinamika Perubahan Sosial Pasca Bencana', 'Jurnal Nasional Terakreditasi', 'Jurnal Sosiologi Nusantara', 'Penulis Utama', '2025', 'https://example.com/artikel', 'https://example.com/dokumen.pdf' ),
		),
		'buku' => array(
			'label'       => 'Karya Buku',
			'sheet_title' => 'Data Buku',
			'filename'    => 'Data_Buku',
			'headers'     => array( 'Judul Buku', 'Nama Penulis', 'Penerbit', 'Tahun Terbit', 'ISBN', 'Link Buku', 'Sinopsis / Deskripsi', 'URL Cover (Opsional)' ),
			'sample'      => array( 'Pengantar Sosiologi Kontemporer', 'Dr. Ahmad Fauzi, M.Si', 'Untad Press', '2025', '978-602-1234-56-7', 'https://example.com/buku', 'Buku ajar pengantar sosiologi untuk mahasiswa tingkat sarjana.', '' ),
		),
		'media' => array(
			'label'       => 'Sosiologi in Media',
			'sheet_title' => 'Sosiologi in Media',
			'filename'    => 'Sosiologi_In_Media',
			'headers'     => array( 'Judul Liputan / Artikel', 'Sumber Media', 'Link Berita/Media', 'Deskripsi Singkat', 'URL Thumbnail (Opsional)' ),
			'sample'      => array( 'Kajian Ketahanan Sosial Komunitas Lokal oleh Prodi Sosiologi Untad', 'Kompas.com', 'https://kompas.com/contoh', 'Liputan kegiatan riset lapangan mahasiswa dan dosen Sosiologi Untad.', '' ),
		),
		'panduan_ta' => array(
			'label'       => 'Panduan Tugas Akhir',
			'sheet_title' => 'Panduan Tugas Akhir',
			'filename'    => 'Panduan_Tugas_Akhir',
			'headers'     => array( 'Judul Panduan', 'Kategori', 'Tanggal (YYYY-MM-DD)', 'Jumlah Halaman', 'Ukuran File', 'Deskripsi', 'Google Drive ID', 'URL PDF Alternatif' ),
			'sample'      => array( 'Panduan Penulisan Proposal Skripsi 2025', 'Proposal', '2025-02-01', '45', '2.5 MB', 'Pedoman penyusunan proposal skripsi terbaru Prodi Sosiologi.', '1f6n_Kj4o1q7XWgZDl8waYhqVmlUwQ6CR', '' ),
		),
		'kurikulum' => array(
			'label'       => 'Dokumen Kurikulum',
			'sheet_title' => 'Kurikulum',
			'filename'    => 'Kurikulum_Sosiologi',
			'headers'     => array( 'Judul Kurikulum', 'Status (Berlaku/Arsip)', 'Tahun Berlaku', 'Urutan', 'Tanggal (YYYY-MM-DD)', 'Jumlah Halaman', 'Ukuran File', 'Deskripsi', 'Google Drive ID', 'URL PDF Alternatif' ),
			'sample'      => array( 'Kurikulum Prodi Sosiologi 2024 (OBE-MBKM)', 'Berlaku', '2024', '1', '2024-08-01', '64', '3.1 MB', 'Kurikulum terbaru yang sedang berlaku pada Program Studi Sosiologi FISIP UNTAD.', '', '' ),
		),
		'cpl' => array(
			'label'       => 'Capaian Pembelajaran Lulusan (CPL)',
			'sheet_title' => 'Data CPL',
			'filename'    => 'Data_CPL_Sosiologi',
			'headers'     => array( 'Kode CPL', 'Rumusan Capaian Pembelajaran', 'Urutan' ),
			'sample'      => array( 'CPL-01', 'Bertakwa kepada Tuhan Yang Maha Esa dan mampu menunjukkan sikap religius serta menjunjung tinggi nilai kemanusiaan.', '1' ),
		),
		'kalender' => array(
			'label'       => 'Kalender Akademik',
			'sheet_title' => 'Kalender Akademik',
			'filename'    => 'Kalender_Akademik',
			'headers'     => array( 'Judul Kalender', 'Tahun Ajaran', 'Semester', 'Rentang Bulan', 'Tanggal Posting (YYYY-MM-DD)', 'Deskripsi', 'URL File PDF' ),
			'sample'      => array( 'Kalender Akademik Semester Gasal 2025/2026', '2025/2026', 'Semester Gasal', 'Agustus - Desember 2025', '2025-07-15', 'Jadwal lengkap perkuliahan, UTS, UAS, dan pengisian KRS.', 'https://www.africau.edu/images/default/sample.pdf' ),
		),
	);
}

/**
 * Mengambil seluruh baris data modul dalam bentuk matrix string untuk Export Excel.
 *
 * @param string $module
 * @return array<int, array<int, string>>
 */
function sosiologi_get_excel_export_rows( $module ) {
	$configs = sosiologi_get_excel_modules_config();
	if ( empty( $configs[ $module ] ) ) {
		return array();
	}

	$rows   = array( $configs[ $module ]['headers'] );
	switch ( $module ) {
		case 'dosen':
			foreach ( sosiologi_get_dosen_items( 'any' ) as $item ) {
				$rows[] = array(
					$item['nama'],
					$item['bidang_ilmu'],
					$item['status_dosen'],
					$item['email'],
					$item['nidn'],
					$item['nip'],
					$item['pangkat_gol'],
					$item['no_hp'],
					$item['foto_url'],
					(string) $item['urutan'],
					$item['status_kepegawaian'] ?? 'PNS',
				);
			}
			break;

		case 'tendik':
			foreach ( sosiologi_get_tendik_items( 'any' ) as $item ) {
				$rows[] = array(
					$item['nama'],
					$item['posisi'],
					$item['kategori'],
					$item['email'],
					$item['nip'],
					$item['no_hp'],
					$item['foto_url'],
					(string) $item['urutan'],
					$item['status_kepegawaian'] ?? 'PNS',
					$item['pangkat_gol'] ?? '',
				);
			}
			break;

		case 'penelitian':
			foreach ( sosiologi_get_penelitian_items( 'any' ) as $item ) {
				$rows[] = array(
					$item['team'],
					(string) $item['year'],
					$item['title'],
					$item['link'],
				);
			}
			break;

		case 'pengabdian':
			foreach ( sosiologi_get_pengabdian_items( 'any' ) as $item ) {
				$rows[] = array(
					$item['judul'] ?? '',
					$item['nama'] ?? '',
					$item['jenis'] ?? '',
					$item['tanggal'] ?? '',
					(string) ( $item['tahun'] ?? '' ),
					$item['lokasi'] ?? '',
					$item['link'] ?? '',
				);
			}
			break;

		case 'publikasi':
			foreach ( sosiologi_get_publikasi_items( 'any' ) as $item ) {
				$rows[] = array(
					$item['dosen'] ?? '',
					$item['judul'] ?? '',
					$item['jenis'] ?? '',
					$item['media'] ?? '',
					$item['status'] ?? '',
					(string) ( $item['tahun'] ?? '' ),
					$item['link_media'] ?? '',
					$item['dokumen'] ?? '',
				);
			}
			break;

		case 'buku':
			foreach ( sosiologi_get_buku_items( 'any' ) as $item ) {
				$rows[] = array(
					$item['judul'],
					$item['nama_penulis'],
					$item['penerbit'],
					$item['tahun_terbit'],
					$item['isbn'],
					$item['link_buku'],
					$item['sinopsis'],
					$item['cover_url'],
				);
			}
			break;

		case 'media':
			$posts = get_posts(
				array(
					'post_type'      => 'media',
					'post_status'    => 'any',
					'posts_per_page' => -1,
					'orderby'        => 'date',
					'order'          => 'DESC',
				)
			);
			foreach ( $posts as $p ) {
				$thumb_url = get_the_post_thumbnail_url( $p->ID, 'medium_large' );
				$rows[]    = array(
					$p->post_title,
					sosiologi_get_meta_with_fallback( $p->ID, 'sumber_media' ),
					sosiologi_get_meta_with_fallback( $p->ID, 'link_media' ),
					sosiologi_get_meta_with_fallback( $p->ID, 'deskripsi', $p->post_excerpt ),
					$thumb_url ? $thumb_url : '',
				);
			}
			break;

		case 'panduan_ta':
			foreach ( sosiologi_get_panduan_ta_items( 'any' ) as $item ) {
				$rows[] = array(
					$item['title'],
					$item['category'],
					$item['date'],
					(string) $item['pages'],
					$item['size'],
					$item['description'],
					$item['driveId'],
					$item['pdf_url'],
				);
			}
			break;

		case 'kurikulum':
			foreach ( sosiologi_get_kurikulum_items( 'any' ) as $item ) {
				$rows[] = array(
					$item['title'],
					$item['status_berlaku'],
					$item['tahun_berlaku'],
					(string) $item['urutan'],
					$item['date'],
					(string) $item['pages'],
					$item['size'],
					$item['description'],
					$item['driveId'],
					$item['pdf_url'],
				);
			}
			break;

		case 'cpl':
			foreach ( sosiologi_get_cpl_items( 'any' ) as $item ) {
				$rows[] = array(
					$item['kode_cpl'],
					$item['rumusan'],
					(string) $item['urutan'],
				);
			}
			break;

		case 'kalender':
			foreach ( sosiologi_get_kalender_items( 'any' ) as $item ) {
				$rows[] = array(
					$item['title'],
					$item['year'],
					$item['semester'],
					$item['month'],
					$item['posted_date'],
					$item['description'],
					$item['pdf_url'],
				);
			}
			break;
	}

	return $rows;
}

/**
 * Mencari ID post berdasarkan post_type dan post_title persis.
 *
 * @param string $post_type
 * @param string $title
 * @return int
 */
function sosiologi_find_post_id_by_title( $post_type, $title ) {
	global $wpdb;
	$title = trim( (string) $title );
	if ( '' === $title ) {
		return 0;
	}
	$id = $wpdb->get_var(
		$wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts} WHERE post_type = %s AND post_title = %s AND post_status != 'trash' LIMIT 1",
			$post_type,
			$title
		)
	);
	return $id ? (int) $id : 0;
}

/**
 * Menempelkan gambar dari URL ke post saat import Excel.
 *
 * @param string $url
 * @param int    $post_id
 * @param string $desc
 * @return string URL gambar ter-sideload atau URL asli yang sudah dinormalisasi.
 */
function sosiologi_attach_imported_image( $url, $post_id, $desc = '', $meta_url_key = 'foto_url' ) {
	$raw_url = trim( (string) $url );
	if ( '' === $raw_url ) {
		return '';
	}
	$norm_url = function_exists( 'sosiologi_normalize_image_url' )
		? sosiologi_normalize_image_url( $raw_url )
		: ( function_exists( 'sosiologi_normalize_drive_image_url' ) ? sosiologi_normalize_drive_image_url( $raw_url ) : esc_url_raw( $raw_url ) );
	if ( '' === $norm_url ) {
		return '';
	}

	// Jika URL berasal dari Google Drive, langsung tampilkan melalui https://lh3.googleusercontent.com/d/{ID}
	$is_drive = function_exists( 'sosiologi_extract_drive_image_id' ) && '' !== sosiologi_extract_drive_image_id( $raw_url );
	if ( $is_drive ) {
		if ( function_exists( 'sosiologi_save_post_image_source' ) ) {
			sosiologi_save_post_image_source( $post_id, 0, $norm_url, $meta_url_key );
		}
		return $norm_url;
	}

	if ( function_exists( 'sosiologi_sideload_image_from_url' ) ) {
		if ( ! function_exists( 'media_handle_sideload' ) ) {
			require_once ABSPATH . 'wp-admin/includes/media.php';
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/image.php';
		}
		$att = sosiologi_sideload_image_from_url( $norm_url, $post_id, $desc );
		if ( ! is_wp_error( $att ) && $att ) {
			set_post_thumbnail( $post_id, (int) $att );
			delete_post_meta( $post_id, '_sosiologi_external_image_url' );
			$att_url = wp_get_attachment_image_url( (int) $att, 'medium_large' );
			if ( $att_url ) {
				return $att_url;
			}
		}
	}

	// Fallback jika sideload gagal: tetap simpan sebagai gambar eksternal agar muncul di website
	if ( function_exists( 'sosiologi_save_post_image_source' ) ) {
		sosiologi_save_post_image_source( $post_id, 0, $norm_url, $meta_url_key );
	}
	return $norm_url;
}

/**
 * Memproses satu baris import Excel ke database.
 *
 * @param string $module
 * @param array  $cols
 * @param bool   $upsert
 * @return string 'inserted'|'updated'|'skipped'
 */
function sosiologi_import_single_excel_row( $module, $cols, $upsert = true ) {
	$c = function ( $index ) use ( $cols ) {
		return isset( $cols[ $index ] ) ? trim( (string) $cols[ $index ] ) : '';
	};

	switch ( $module ) {
		case 'dosen':
			$nama = sanitize_text_field( $c( 0 ) );
			if ( '' === $nama ) {
				return 'skipped';
			}
			$existing = $upsert ? sosiologi_find_post_id_by_title( 'tenaga_pendidik', $nama ) : 0;
			$status   = $existing ? 'updated' : 'inserted';
			$pid      = $existing
				? wp_update_post( array( 'ID' => $existing, 'post_title' => $nama, 'post_status' => 'publish' ) )
				: wp_insert_post( array( 'post_type' => 'tenaga_pendidik', 'post_title' => $nama, 'post_status' => 'publish' ) );
			if ( ! $pid || is_wp_error( $pid ) ) {
				return 'skipped';
			}
			$bidang_in = sanitize_text_field( $c( 1 ) );
			update_post_meta( $pid, 'bidang_ilmu', $bidang_in );
			update_post_meta( $pid, 'bidang_singkat', $bidang_in );
			update_post_meta( $pid, 'status_dosen', sanitize_text_field( $c( 2 ) ) );
			update_post_meta( $pid, 'email', sanitize_email( $c( 3 ) ) );
			update_post_meta( $pid, 'nidn', preg_replace( '/[^0-9]/', '', $c( 4 ) ) );
			update_post_meta( $pid, 'nip', preg_replace( '/[^0-9]/', '', $c( 5 ) ) );
			$pangkat_in  = sanitize_text_field( $c( 6 ) );
			$status_peg  = function_exists( 'sosiologi_sanitize_status_kepegawaian' )
				? sosiologi_sanitize_status_kepegawaian( $c( 10 ), $pangkat_in )
				: 'PNS';
			update_post_meta( $pid, 'status_kepegawaian', $status_peg );
			update_post_meta( $pid, 'pangkat_gol', ( 'Non ASN' === $status_peg ) ? '' : $pangkat_in );
			update_post_meta( $pid, 'no_hp', preg_replace( '/[^0-9]/', '', $c( 7 ) ) );
			$foto = $c( 8 );
			if ( '' !== $foto ) {
				$saved_foto = sosiologi_attach_imported_image( $foto, $pid, $nama );
				update_post_meta( $pid, 'foto_url', esc_url_raw( $saved_foto ) );
			}
			update_post_meta( $pid, 'urutan', (int) $c( 9 ) );
			return $status;

		case 'tendik':
			$nama = sanitize_text_field( $c( 0 ) );
			if ( '' === $nama ) {
				return 'skipped';
			}
			$existing = $upsert ? sosiologi_find_post_id_by_title( 'tenaga_kependidikan', $nama ) : 0;
			$status   = $existing ? 'updated' : 'inserted';
			$pid      = $existing
				? wp_update_post( array( 'ID' => $existing, 'post_title' => $nama, 'post_status' => 'publish' ) )
				: wp_insert_post( array( 'post_type' => 'tenaga_kependidikan', 'post_title' => $nama, 'post_status' => 'publish' ) );
			if ( ! $pid || is_wp_error( $pid ) ) {
				return 'skipped';
			}
			update_post_meta( $pid, 'posisi', sanitize_text_field( $c( 1 ) ) );
			update_post_meta( $pid, 'kategori', sanitize_text_field( $c( 2 ) ? $c( 2 ) : 'Administrasi' ) );
			update_post_meta( $pid, 'email', sanitize_email( $c( 3 ) ) );
			update_post_meta( $pid, 'nip', preg_replace( '/[^0-9]/', '', $c( 4 ) ) );
			update_post_meta( $pid, 'no_hp', preg_replace( '/[^0-9]/', '', $c( 5 ) ) );
			$foto = $c( 6 );
			if ( '' !== $foto ) {
				$saved_foto = sosiologi_attach_imported_image( $foto, $pid, $nama );
				update_post_meta( $pid, 'foto_url', esc_url_raw( $saved_foto ) );
			}
			update_post_meta( $pid, 'urutan', (int) $c( 7 ) );
			$pangkat_in = sanitize_text_field( $c( 9 ) );
			$status_peg = function_exists( 'sosiologi_sanitize_status_kepegawaian' )
				? sosiologi_sanitize_status_kepegawaian( $c( 8 ), $pangkat_in )
				: 'PNS';
			update_post_meta( $pid, 'status_kepegawaian', $status_peg );
			update_post_meta( $pid, 'pangkat_gol', ( 'Non ASN' === $status_peg ) ? '' : $pangkat_in );
			return $status;

		case 'penelitian':
			$team  = sanitize_text_field( $c( 0 ) );
			$tahun = preg_replace( '/[^0-9]/', '', $c( 1 ) );
			$judul = sanitize_text_field( $c( 2 ) );
			$link  = esc_url_raw( $c( 3 ) );
			if ( '' === $judul ) {
				return 'skipped';
			}
			$existing = $upsert ? sosiologi_find_post_id_by_title( 'penelitian', $judul ) : 0;
			$status   = $existing ? 'updated' : 'inserted';
			$pid      = $existing
				? wp_update_post( array( 'ID' => $existing, 'post_title' => $judul, 'post_status' => 'publish' ) )
				: wp_insert_post( array( 'post_type' => 'penelitian', 'post_title' => $judul, 'post_status' => 'publish' ) );
			if ( ! $pid || is_wp_error( $pid ) ) {
				return 'skipped';
			}
			update_post_meta( $pid, 'nama_tim', $team );
			update_post_meta( $pid, 'tahun', $tahun ? $tahun : gmdate( 'Y' ) );
			update_post_meta( $pid, 'link_dokumen', $link );
			return $status;

		case 'pengabdian':
			$judul = sanitize_text_field( $c( 0 ) );
			if ( '' === $judul ) {
				return 'skipped';
			}
			$existing = $upsert ? sosiologi_find_post_id_by_title( 'pengabdian', $judul ) : 0;
			$status   = $existing ? 'updated' : 'inserted';
			$pid      = $existing
				? wp_update_post( array( 'ID' => $existing, 'post_title' => $judul, 'post_status' => 'publish' ) )
				: wp_insert_post( array( 'post_type' => 'pengabdian', 'post_title' => $judul, 'post_status' => 'publish' ) );
			if ( ! $pid || is_wp_error( $pid ) ) {
				return 'skipped';
			}
			$tgl_ymd = sosiologi_parse_excel_date( $c( 3 ) );
			$tahun   = preg_replace( '/[^0-9]/', '', $c( 4 ) );
			if ( '' === $tahun && $tgl_ymd ) {
				$tahun = substr( $tgl_ymd, 0, 4 );
			}
			update_post_meta( $pid, 'nama', sanitize_text_field( $c( 1 ) ) );
			update_post_meta( $pid, 'jenis_pengabdian', sanitize_text_field( $c( 2 ) ) );
			update_post_meta( $pid, 'tanggal_pelaksanaan', $tgl_ymd ? str_replace( '-', '', $tgl_ymd ) : '' );
			update_post_meta( $pid, 'tahun_pelaksanaan', $tahun );
			update_post_meta( $pid, 'lokasi_pelaksanaan', sanitize_text_field( $c( 5 ) ) );
			update_post_meta( $pid, 'link_dokumen', esc_url_raw( $c( 6 ) ) );
			return $status;

		case 'publikasi':
			$dosen = sanitize_text_field( $c( 0 ) );
			$judul = sanitize_text_field( $c( 1 ) );
			if ( '' === $judul ) {
				return 'skipped';
			}
			$existing = $upsert ? sosiologi_find_post_id_by_title( 'publikasi', $judul ) : 0;
			$status   = $existing ? 'updated' : 'inserted';
			$pid      = $existing
				? wp_update_post( array( 'ID' => $existing, 'post_title' => $judul, 'post_status' => 'publish' ) )
				: wp_insert_post( array( 'post_type' => 'publikasi', 'post_title' => $judul, 'post_status' => 'publish' ) );
			if ( ! $pid || is_wp_error( $pid ) ) {
				return 'skipped';
			}
			update_post_meta( $pid, 'dosen', $dosen );
			update_post_meta( $pid, 'jenis_penelitian', sanitize_text_field( $c( 2 ) ) );
			update_post_meta( $pid, 'media_publikasi', sanitize_text_field( $c( 3 ) ) );
			update_post_meta( $pid, 'status_penulis', sanitize_text_field( $c( 4 ) ) );
			update_post_meta( $pid, 'tahun_terbit', preg_replace( '/[^0-9]/', '', $c( 5 ) ) );
			update_post_meta( $pid, 'link_media', esc_url_raw( $c( 6 ) ) );
			update_post_meta( $pid, 'dokumen', esc_url_raw( $c( 7 ) ) );
			return $status;

		case 'buku':
			$judul = sanitize_text_field( $c( 0 ) );
			if ( '' === $judul ) {
				return 'skipped';
			}
			$sinopsis = sanitize_textarea_field( $c( 6 ) );
			$existing = $upsert ? sosiologi_find_post_id_by_title( 'buku', $judul ) : 0;
			$status   = $existing ? 'updated' : 'inserted';
			$post_arr = array(
				'post_type'    => 'buku',
				'post_title'   => $judul,
				'post_excerpt' => $sinopsis,
				'post_content' => $sinopsis,
				'post_status'  => 'publish',
			);
			if ( $existing ) {
				$post_arr['ID'] = $existing;
				$pid = wp_update_post( $post_arr );
			} else {
				$pid = wp_insert_post( $post_arr );
			}
			if ( ! $pid || is_wp_error( $pid ) ) {
				return 'skipped';
			}
			$penulis = sanitize_text_field( $c( 1 ) );
			update_post_meta( $pid, 'nama_penulis', $penulis );
			update_post_meta( $pid, 'penulis', $penulis );
			update_post_meta( $pid, 'penerbit', sanitize_text_field( $c( 2 ) ) );
			update_post_meta( $pid, 'tahun_terbit', sanitize_text_field( $c( 3 ) ) );
			update_post_meta( $pid, 'isbn', sanitize_text_field( $c( 4 ) ) );
			update_post_meta( $pid, 'link_buku', esc_url_raw( $c( 5 ) ) );
			if ( '' !== $c( 7 ) ) {
				sosiologi_attach_imported_image( $c( 7 ), $pid, $judul, 'cover_url' );
			}
			return $status;

		case 'media':
			$judul = sanitize_text_field( $c( 0 ) );
			if ( '' === $judul ) {
				return 'skipped';
			}
			$desk     = sanitize_textarea_field( $c( 3 ) );
			$existing = $upsert ? sosiologi_find_post_id_by_title( 'media', $judul ) : 0;
			$status   = $existing ? 'updated' : 'inserted';
			$post_arr = array(
				'post_type'    => 'media',
				'post_title'   => $judul,
				'post_excerpt' => $desk,
				'post_content' => $desk,
				'post_status'  => 'publish',
			);
			if ( $existing ) {
				$post_arr['ID'] = $existing;
				$pid = wp_update_post( $post_arr );
			} else {
				$pid = wp_insert_post( $post_arr );
			}
			if ( ! $pid || is_wp_error( $pid ) ) {
				return 'skipped';
			}
			update_post_meta( $pid, 'sumber_media', sanitize_text_field( $c( 1 ) ) );
			update_post_meta( $pid, 'link_media', esc_url_raw( $c( 2 ) ) );
			update_post_meta( $pid, 'deskripsi', $desk );
			if ( '' !== $c( 4 ) ) {
				sosiologi_attach_imported_image( $c( 4 ), $pid, $judul, 'thumbnail_url' );
			}
			return $status;

		case 'panduan_ta':
			$judul = sanitize_text_field( $c( 0 ) );
			if ( '' === $judul ) {
				return 'skipped';
			}
			$existing = $upsert ? sosiologi_find_post_id_by_title( 'panduan_ta', $judul ) : 0;
			$status   = $existing ? 'updated' : 'inserted';
			$pid      = $existing
				? wp_update_post( array( 'ID' => $existing, 'post_title' => $judul, 'post_status' => 'publish' ) )
				: wp_insert_post( array( 'post_type' => 'panduan_ta', 'post_title' => $judul, 'post_status' => 'publish' ) );
			if ( ! $pid || is_wp_error( $pid ) ) {
				return 'skipped';
			}
			update_post_meta( $pid, 'kategori', sanitize_text_field( $c( 1 ) ? $c( 1 ) : 'Panduan' ) );
			update_post_meta( $pid, 'tanggal', sosiologi_parse_excel_date( $c( 2 ) ) );
			update_post_meta( $pid, 'halaman', (int) $c( 3 ) );
			update_post_meta( $pid, 'ukuran', sanitize_text_field( $c( 4 ) ) );
			update_post_meta( $pid, 'deskripsi', sanitize_textarea_field( $c( 5 ) ) );
			update_post_meta( $pid, 'drive_id', sosiologi_extract_drive_id( $c( 6 ) ) );
			update_post_meta( $pid, 'pdf_url', esc_url_raw( $c( 7 ) ) );
			return $status;

		case 'kurikulum':
			$judul = sanitize_text_field( $c( 0 ) );
			if ( '' === $judul ) {
				return 'skipped';
			}
			$existing = $upsert ? sosiologi_find_post_id_by_title( 'kurikulum', $judul ) : 0;
			$status   = $existing ? 'updated' : 'inserted';
			$pid      = $existing
				? wp_update_post( array( 'ID' => $existing, 'post_title' => $judul, 'post_status' => 'publish' ) )
				: wp_insert_post( array( 'post_type' => 'kurikulum', 'post_title' => $judul, 'post_status' => 'publish' ) );
			if ( ! $pid || is_wp_error( $pid ) ) {
				return 'skipped';
			}
			$st_raw = sanitize_text_field( $c( 1 ) ? $c( 1 ) : 'Berlaku' );
			update_post_meta( $pid, 'status_berlaku', ( 0 === strcasecmp( $st_raw, 'Berlaku' ) ) ? 'Berlaku' : 'Arsip' );
			update_post_meta( $pid, 'tahun_berlaku', sanitize_text_field( $c( 2 ) ) );
			update_post_meta( $pid, 'urutan', (int) $c( 3 ) );
			update_post_meta( $pid, 'tanggal', sosiologi_parse_excel_date( $c( 4 ) ) );
			update_post_meta( $pid, 'halaman', (int) $c( 5 ) );
			update_post_meta( $pid, 'ukuran', sanitize_text_field( $c( 6 ) ) );
			update_post_meta( $pid, 'deskripsi', sanitize_textarea_field( $c( 7 ) ) );
			update_post_meta( $pid, 'drive_id', sosiologi_extract_drive_id( $c( 8 ) ) );
			update_post_meta( $pid, 'pdf_url', esc_url_raw( $c( 9 ) ) );
			return $status;

		case 'cpl':
			$kode    = sanitize_text_field( $c( 0 ) );
			$rumusan = sanitize_textarea_field( $c( 1 ) );
			if ( '' === $kode && '' === $rumusan ) {
				return 'skipped';
			}
			if ( '' === $kode ) {
				$kode = 'CPL';
			}
			$existing = $upsert ? sosiologi_find_post_id_by_title( 'cpl', $kode ) : 0;
			$status   = $existing ? 'updated' : 'inserted';
			$pid      = $existing
				? wp_update_post( array( 'ID' => $existing, 'post_title' => $kode, 'post_status' => 'publish' ) )
				: wp_insert_post( array( 'post_type' => 'cpl', 'post_title' => $kode, 'post_status' => 'publish' ) );
			if ( ! $pid || is_wp_error( $pid ) ) {
				return 'skipped';
			}
			update_post_meta( $pid, 'rumusan', $rumusan );
			update_post_meta( $pid, 'urutan', (int) $c( 2 ) );
			return $status;

		case 'kalender':
			$judul = sanitize_text_field( $c( 0 ) );
			if ( '' === $judul ) {
				return 'skipped';
			}
			$existing = $upsert ? sosiologi_find_post_id_by_title( 'kalender_akademik', $judul ) : 0;
			$status   = $existing ? 'updated' : 'inserted';
			$pid      = $existing
				? wp_update_post( array( 'ID' => $existing, 'post_title' => $judul, 'post_status' => 'publish' ) )
				: wp_insert_post( array( 'post_type' => 'kalender_akademik', 'post_title' => $judul, 'post_status' => 'publish' ) );
			if ( ! $pid || is_wp_error( $pid ) ) {
				return 'skipped';
			}
			update_post_meta( $pid, 'tahun_ajaran', sanitize_text_field( $c( 1 ) ) );
			update_post_meta( $pid, 'semester', sanitize_text_field( $c( 2 ) ) );
			update_post_meta( $pid, 'bulan_rentang', sanitize_text_field( $c( 3 ) ) );
			update_post_meta( $pid, 'tanggal_post', sosiologi_parse_excel_date( $c( 4 ) ) );
			update_post_meta( $pid, 'deskripsi', sanitize_textarea_field( $c( 5 ) ) );
			update_post_meta( $pid, 'pdf_url', esc_url_raw( $c( 6 ) ) );
			return $status;
	}

	return 'skipped';
}

/**
 * Mengembalikan konfigurasi Data Validation dropdown Excel untuk modul tertentu (Dosen & Tendik).
 *
 * @param string $module Nama modul.
 * @return array
 */
function sosiologi_get_excel_validations( $module ) {
	$pangkat_map = function_exists( 'sosiologi_get_pangkat_golongan_options' )
		? sosiologi_get_pangkat_golongan_options()
		: array( 'PNS' => array(), 'PPPK' => array() );
	$all_pangkat = array_merge( $pangkat_map['PNS'] ?? array(), $pangkat_map['PPPK'] ?? array() );
	$status_list = array( 'PNS', 'PPPK', 'Non ASN' );

	if ( 'dosen' === $module ) {
		return array(
			array(
				'col'          => 'C',
				'list_title'   => 'Jabatan Akademik',
				'list'         => array( 'Asisten Ahli', 'Lektor', 'Lektor Kepala', 'Profesor' ),
				'allow_blank'  => true,
				'prompt_title' => 'Jabatan Akademik',
				'prompt'       => 'Pilih salah satu: Asisten Ahli, Lektor, Lektor Kepala, atau Profesor (boleh dikosongkan).',
			),
			array(
				'col'          => 'G',
				'list_title'   => 'Pangkat/Golongan',
				'list'         => $all_pangkat,
				'allow_blank'  => true,
				'prompt_title' => 'Pangkat / Golongan',
				'prompt'       => 'PNS: Juru Muda (I/a) s.d. Pembina Utama (IV/e). PPPK: Golongan I s.d. XVII. Non ASN: kosongkan.',
			),
			array(
				'col'          => 'K',
				'list_title'   => 'Status Kepegawaian',
				'list'         => $status_list,
				'allow_blank'  => false,
				'prompt_title' => 'Status Kepegawaian',
				'prompt'       => 'Pilih status kepegawaian: PNS, PPPK, atau Non ASN.',
			),
		);
	}

	if ( 'tendik' === $module ) {
		return array(
			array(
				'col'          => 'I',
				'list_title'   => 'Status Kepegawaian',
				'list'         => $status_list,
				'allow_blank'  => false,
				'prompt_title' => 'Status Kepegawaian',
				'prompt'       => 'Pilih status kepegawaian: PNS, PPPK, atau Non ASN.',
			),
			array(
				'col'          => 'J',
				'list_title'   => 'Pangkat/Golongan',
				'list'         => $all_pangkat,
				'allow_blank'  => true,
				'prompt_title' => 'Pangkat / Golongan',
				'prompt'       => 'PNS: Juru Muda (I/a) s.d. Pembina Utama (IV/e). PPPK: Golongan I s.d. XVII. Non ASN: kosongkan.',
			),
		);
	}

	return array();
}

/**
 * Mengirimkan unduhan file XLSX dari path sementara ke browser lalu menghapus file sementara.
 *
 * @param string $file_path Path file .xlsx hasil sosiologi_write_xlsx().
 * @param string $filename  Nama file unduhan untuk browser.
 */
function sosiologi_stream_xlsx_download( $file_path, $filename ) {
	if ( ! is_string( $file_path ) || ! file_exists( $file_path ) ) {
		wp_die( esc_html__( 'Gagal membuat file Excel sementara.', 'twentytwentyfive' ), 500 );
	}
	$binary = file_get_contents( $file_path );
	@unlink( $file_path );
	if ( false === $binary ) {
		wp_die( esc_html__( 'Gagal membaca file Excel sementara.', 'twentytwentyfive' ), 500 );
	}
	if ( ob_get_length() ) {
		@ob_end_clean();
	}
	header( 'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' );
	header( 'Content-Disposition: attachment; filename="' . sanitize_file_name( $filename ) . '"' );
	header( 'Content-Length: ' . strlen( $binary ) );
	header( 'Cache-Control: max-age=0' );
	echo $binary;
	exit;
}

/**
 * Handler admin_post terpusat untuk Download Template, Export Data, dan Import Excel.
 */
function sosiologi_handle_excel_action() {
	if ( ! isset( $_REQUEST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_REQUEST['_wpnonce'] ) ), 'sosiologi_excel_action' ) ) {
		wp_die( esc_html__( 'Sesi atau nonce tidak valid.', 'twentytwentyfive' ), 403 );
	}

	$module      = isset( $_REQUEST['module'] ) ? sanitize_key( wp_unslash( $_REQUEST['module'] ) ) : '';
	$action_type = isset( $_REQUEST['action_type'] ) ? sanitize_key( wp_unslash( $_REQUEST['action_type'] ) ) : '';
	$configs     = sosiologi_get_excel_modules_config();

	if ( empty( $configs[ $module ] ) ) {
		wp_die( esc_html__( 'Modul Excel tidak dikenali.', 'twentytwentyfive' ), 400 );
	}

	if ( ! sosiologi_user_can_module( $module ) && ! sosiologi_user_can_module( 'excel' ) ) {
		wp_die( esc_html__( 'Anda tidak memiliki hak akses untuk modul ini.', 'twentytwentyfive' ), 403 );
	}

	$cfg = $configs[ $module ];

	$xlsx_opts = array( 'validations' => sosiologi_get_excel_validations( $module ) );

	if ( 'template' === $action_type ) {
		$rows = array( $cfg['headers'], $cfg['sample'] );
		$xlsx = sosiologi_write_xlsx( $rows, $cfg['sheet_title'], $xlsx_opts );
		sosiologi_stream_xlsx_download( $xlsx, 'Template_' . $cfg['filename'] . '.xlsx' );
	}

	if ( 'export' === $action_type ) {
		$rows = sosiologi_get_excel_export_rows( $module );
		$xlsx = sosiologi_write_xlsx( $rows, $cfg['sheet_title'], $xlsx_opts );
		sosiologi_stream_xlsx_download( $xlsx, 'Export_' . $cfg['filename'] . '_' . gmdate( 'Ymd_His' ) . '.xlsx' );
	}

	if ( 'import' === $action_type ) {
		if ( ! sosiologi_user_can_module( 'excel' ) ) {
			wp_die( esc_html__( 'Anda tidak memiliki izin Import Excel.', 'twentytwentyfive' ), 403 );
		}

		$redirect_url = admin_url( 'admin.php?page=portal-sosiologi-data&module=' . $module );
		if ( empty( $_FILES['excel_file']['tmp_name'] ) || ! empty( $_FILES['excel_file']['error'] ) ) {
			wp_safe_redirect( add_query_arg( array( 'excel_status' => 'error', 'excel_msg' => rawurlencode( 'File Excel gagal diunggah atau tidak dipilih.' ) ), $redirect_url ) );
			exit;
		}

		$filename = isset( $_FILES['excel_file']['name'] ) ? (string) $_FILES['excel_file']['name'] : '';
		$ext      = strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) );
		if ( 'xlsx' !== $ext ) {
			wp_safe_redirect( add_query_arg( array( 'excel_status' => 'error', 'excel_msg' => rawurlencode( 'Format file harus .xlsx (Excel Modern).' ) ), $redirect_url ) );
			exit;
		}

		$rows = sosiologi_read_xlsx_rows( $_FILES['excel_file']['tmp_name'] );
		if ( is_wp_error( $rows ) || ! is_array( $rows ) || count( $rows ) < 2 ) {
			$msg = is_wp_error( $rows ) ? $rows->get_error_message() : 'File Excel kosong atau hanya berisi header.';
			wp_safe_redirect( add_query_arg( array( 'excel_status' => 'error', 'excel_msg' => rawurlencode( $msg ) ), $redirect_url ) );
			exit;
		}

		$upsert   = ! empty( $_POST['upsert_mode'] );
		$inserted = 0;
		$updated  = 0;
		$skipped  = 0;

		foreach ( $rows as $idx => $row ) {
			if ( 0 === $idx ) {
				continue;
			}
			// Lewati baris yang seluruh selnya kosong.
			$non_empty = array_filter(
				array_map(
					function ( $v ) {
						return trim( (string) $v );
					},
					$row
				),
				function ( $v ) {
					return '' !== $v;
				}
			);
			if ( empty( $non_empty ) ) {
				continue;
			}

			$res = sosiologi_import_single_excel_row( $module, $row, $upsert );
			if ( 'inserted' === $res ) {
				++$inserted;
			} elseif ( 'updated' === $res ) {
				++$updated;
			} else {
				++$skipped;
			}
		}

		$summary = sprintf(
			'Import %s selesai: %d ditambah, %d diperbarui, %d dilewati.',
			$cfg['label'],
			$inserted,
			$updated,
			$skipped
		);
		wp_safe_redirect(
			add_query_arg(
				array(
					'excel_status' => 'success',
					'excel_msg'    => rawurlencode( $summary ),
				),
				$redirect_url
			)
		);
		exit;
	}

	wp_die( esc_html__( 'Aksi Excel tidak valid.', 'twentytwentyfive' ), 400 );
}
add_action( 'admin_post_sosiologi_excel_action', 'sosiologi_handle_excel_action' );
