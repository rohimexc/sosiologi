<?php
/**
 * Portal Sosiologi - Admin Dashboard, CRUD DataTable, Menu Builder,
 * Manajemen Situs/Laman/Header/Footer/Kontak, dan Manajemen Role.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Daftar seluruh modul laman tema beserta slug dan file template-nya.
 *
 * @return array<string, array{title:string, slug:string, template:string, desc:string}>
 */
function sosiologi_get_registered_theme_pages() {
	return array(
		'home'                   => array( 'title' => 'Beranda', 'slug' => 'home', 'template' => 'HomeTemplate.php', 'desc' => 'Halaman utama website prodi' ),
		'sejarah'                => array( 'title' => 'Sejarah', 'slug' => 'sejarah', 'template' => 'SejarahTemplate.php', 'desc' => 'Profil sejarah pendirian prodi' ),
		'visi-dan-misi'          => array( 'title' => 'Visi dan Misi', 'slug' => 'visi-dan-misi', 'template' => 'VisidanMisiTemplate.php', 'desc' => 'Visi, misi, dan tujuan prodi' ),
		'struktur-organisasi'    => array( 'title' => 'Struktur Organisasi', 'slug' => 'struktur-organisasi', 'template' => 'StrukturOrganisasiTemplate.php', 'desc' => 'Diagram & info struktur organisasi' ),
		'akreditasi'             => array( 'title' => 'Akreditasi', 'slug' => 'akreditasi', 'template' => 'AkreditasiTemplate.php', 'desc' => 'Sertifikat, No. SK, peringkat, lembaga, & masa berlaku akreditasi' ),
		'tenaga-pendidik'        => array( 'title' => 'Tenaga Pendidik', 'slug' => 'tenaga-pendidik', 'template' => 'TenagaPendidikTemplate.php', 'desc' => 'Daftar dosen & bidang keahlian' ),
		'tenaga-kependidikan'    => array( 'title' => 'Tenaga Kependidikan', 'slug' => 'tenaga-kependidikan', 'template' => 'TenagaKependidikanTemplate.php', 'desc' => 'Daftar staf administrasi & teknisi' ),
		'penelitian'             => array( 'title' => 'Penelitian', 'slug' => 'penelitian', 'template' => 'PenelitianTemplate.php', 'desc' => 'Tabel riset dosen & mahasiswa' ),
		'pengabdian'             => array( 'title' => 'Pengabdian', 'slug' => 'pengabdian', 'template' => 'PengabdianTemplate.php', 'desc' => 'Tabel pengabdian kepada masyarakat' ),
		'publikasi'              => array( 'title' => 'Publikasi', 'slug' => 'publikasi', 'template' => 'PublikasiTemplate.php', 'desc' => 'Tabel publikasi jurnal & prosiding' ),
		'berita'                 => array( 'title' => 'Berita', 'slug' => 'berita', 'template' => 'BeritaTemplate.php', 'desc' => 'Indeks berita & kegiatan prodi' ),
		'buku'                   => array( 'title' => 'Buku', 'slug' => 'buku', 'template' => 'BukuTemplate.php', 'desc' => 'Katalog karya buku dosen' ),
		'policy-brief'           => array( 'title' => 'Policy Brief', 'slug' => 'policy-brief', 'template' => 'PolicyBriefTemplate.php', 'desc' => 'Katalog ringkasan kebijakan' ),
		'sosiologi-in-media'     => array( 'title' => 'Sosiologi in Media', 'slug' => 'sosiologi-in-media', 'template' => 'SosiologiInMediaTemplate.php', 'desc' => 'Liputan media massa' ),
		'cpl'                    => array( 'title' => 'CPL', 'slug' => 'cpl', 'template' => 'CPLTemplate.php', 'desc' => 'DataTable Capaian Pembelajaran Lulusan (Kode CPL & Rumusan)' ),
		'kurikulum'              => array( 'title' => 'Kurikulum', 'slug' => 'kurikulum', 'template' => 'KurikulumTemplate.php', 'desc' => 'Daftar Dokumen Kurikulum Prodi (PDF)' ),
		'panduan-tugas-akhir'    => array( 'title' => 'Panduan Tugas Akhir', 'slug' => 'panduan-tugas-akhir', 'template' => 'PanduanTugasAkhirTemplate.php', 'desc' => 'Panduan penyusunan skripsi & proposal' ),
		'kalender-akademik'      => array( 'title' => 'Kalender Akademik', 'slug' => 'kalender-akademik', 'template' => 'KalenderAkademikTemplate.php', 'desc' => 'Dokumen kalender akademik per semester' ),
		'fasilitas'              => array( 'title' => 'Fasilitas', 'slug' => 'fasilitas', 'template' => 'FasilitasTemplate.php', 'desc' => 'Ringkasan fasilitas prodi' ),
		'lab-sumber-belajar'     => array( 'title' => 'Lab Sumber Belajar', 'slug' => 'lab-sumber-belajar', 'template' => 'LabSumberBelajarTemplate.php', 'desc' => 'Profil Lab Sumber Belajar Sosiologi' ),
		'lab-media-pembelajaran' => array( 'title' => 'Lab Media Pembelajaran', 'slug' => 'lab-media-pembelajaran', 'template' => 'LabMediaPembelajaranTemplate.php', 'desc' => 'Profil Lab Media Pembelajaran' ),
		'kontak'                 => array( 'title' => 'Kontak', 'slug' => 'kontak', 'template' => 'KontakTemplate.php', 'desc' => 'Halaman kontak, peta, & formulir pesan' ),
	);
}

/**
 * Menyinkronkan / membuat seluruh laman WordPress agar slug dan template selalu konsisten.
 *
 * @return array{created:int, updated:int}
 */
function sosiologi_sync_all_pages() {
	$created = 0;
	$updated = 0;

	foreach ( sosiologi_get_registered_theme_pages() as $info ) {
		$existing = get_page_by_path( $info['slug'] );
		if ( ! $existing ) {
			$pid = wp_insert_post(
				array(
					'post_title'   => $info['title'],
					'post_name'    => $info['slug'],
					'post_content' => '',
					'post_status'  => 'publish',
					'post_type'    => 'page',
				)
			);
			if ( $pid && ! is_wp_error( $pid ) ) {
				update_post_meta( $pid, '_wp_page_template', $info['template'] );
				++$created;
			}
		} else {
			$curr_tpl = get_post_meta( $existing->ID, '_wp_page_template', true );
			if ( $curr_tpl !== $info['template'] ) {
				update_post_meta( $existing->ID, '_wp_page_template', $info['template'] );
				++$updated;
			}
			if ( 'publish' !== $existing->post_status ) {
				wp_update_post( array( 'ID' => $existing->ID, 'post_status' => 'publish' ) );
				++$updated;
			}
		}
	}

	flush_rewrite_rules();
	return array( 'created' => $created, 'updated' => $updated );
}

/**
 * Skema kolom & form CRUD untuk 14 modul data pada Portal DataTable Manager.
 *
 * @return array
 */
function sosiologi_get_portal_data_modules() {
	$pangkat_options = function_exists( 'sosiologi_get_pangkat_golongan_options' ) ? sosiologi_get_pangkat_golongan_options() : array();
	$status_peg_opts = array(
		array( 'value' => 'PNS', 'label' => 'PNS' ),
		array( 'value' => 'PPPK', 'label' => 'PPPK' ),
		array( 'value' => 'Non ASN', 'label' => 'Non ASN' ),
	);
	$pangkat_field = array(
		'key'            => 'pangkat_gol',
		'label'          => 'Pangkat / Golongan',
		'type'           => 'dependent_select',
		'dependsOn'      => 'status_kepegawaian',
		'hideWhen'       => array( 'Non ASN' ),
		'placeholderMap' => array(
			'PNS'  => '-- Pilih Pangkat / Golongan PNS --',
			'PPPK' => '-- Pilih Golongan PPPK --',
		),
		'optionsMap'     => $pangkat_options,
	);

	return array(
		'dosen' => array(
			'label'         => 'Tenaga Pendidik (Dosen)',
			'short'         => 'Dosen',
			'has_excel'     => true,
			'sortable_rows' => true,
			'filterField'   => 'status_kepegawaian',
			'filterLabel'   => 'Status Pegawai',
			'columns'     => array(
				array( 'key' => 'foto_url', 'label' => 'Foto', 'type' => 'image' ),
				array( 'key' => 'nama', 'label' => 'Nama Dosen' ),
				array( 'key' => 'bidang_ilmu', 'label' => 'Bidang Ilmu' ),
				array( 'key' => 'nidn', 'label' => 'NIDN' ),
				array( 'key' => 'status_kepegawaian', 'label' => 'Kepegawaian', 'type' => 'badge' ),
				array( 'key' => 'pangkat_gol', 'label' => 'Pangkat/Gol' ),
				array( 'key' => 'status_dosen', 'label' => 'Jabatan Akademik', 'type' => 'badge' ),
			),
			'fields'      => array(
				array( 'key' => 'nama', 'label' => 'Nama Lengkap & Gelar', 'type' => 'text', 'required' => true ),
				array(
					'key'     => 'status_dosen',
					'label'   => 'Jabatan Akademik',
					'type'    => 'select',
					'default' => '',
					'options' => array(
						array( 'value' => '', 'label' => '-- Pilih Jabatan Akademik --' ),
						array( 'value' => 'Asisten Ahli', 'label' => 'Asisten Ahli' ),
						array( 'value' => 'Lektor', 'label' => 'Lektor' ),
						array( 'value' => 'Lektor Kepala', 'label' => 'Lektor Kepala' ),
						array( 'value' => 'Profesor', 'label' => 'Profesor' ),
					),
				),
				array( 'key' => 'status_kepegawaian', 'label' => 'Status Kepegawaian', 'type' => 'select', 'default' => 'PNS', 'options' => $status_peg_opts ),
				$pangkat_field,
				array( 'key' => 'bidang_ilmu', 'label' => 'Bidang Ilmu', 'type' => 'text' ),
				array( 'key' => 'email', 'label' => 'Email', 'type' => 'email' ),
				array( 'key' => 'nidn', 'label' => 'NIDN', 'type' => 'text', 'numericOnly' => true, 'placeholder' => 'Hanya angka (contoh: 0011223344)' ),
				array( 'key' => 'nip', 'label' => 'NIP', 'type' => 'text', 'numericOnly' => true, 'placeholder' => 'Hanya angka (18 digit NIP)' ),
				array( 'key' => 'no_hp', 'label' => 'No. HP / WhatsApp', 'type' => 'text', 'numericOnly' => true, 'placeholder' => 'Hanya angka (contoh: 081234567890)' ),
				array( 'key' => 'urutan', 'label' => 'Urutan Tampil', 'type' => 'number', 'default' => 0, 'help' => 'Biarkan 0 agar otomatis urut berdasarkan Pangkat/Golongan tertinggi (PNS → PPPK → Non ASN), atau seret baris di tabel.' ),
				array( 'key' => 'foto_url', 'label' => 'Foto Dosen', 'type' => 'media_image', 'idKey' => 'foto_id', 'full' => true ),
			),
		),
		'tendik' => array(
			'label'         => 'Tenaga Kependidikan',
			'short'         => 'Tendik',
			'has_excel'     => true,
			'sortable_rows' => true,
			'filterField'   => 'status_kepegawaian',
			'filterLabel'   => 'Status Pegawai',
			'columns'     => array(
				array( 'key' => 'foto_url', 'label' => 'Foto', 'type' => 'image' ),
				array( 'key' => 'nama', 'label' => 'Nama Staf' ),
				array( 'key' => 'posisi', 'label' => 'Jabatan / Posisi' ),
				array( 'key' => 'status_kepegawaian', 'label' => 'Kepegawaian', 'type' => 'badge' ),
				array( 'key' => 'pangkat_gol', 'label' => 'Pangkat/Gol' ),
				array( 'key' => 'nip', 'label' => 'NIP' ),
				array( 'key' => 'kategori', 'label' => 'Kategori Unit', 'type' => 'badge' ),
			),
			'fields'      => array(
				array( 'key' => 'nama', 'label' => 'Nama Lengkap & Gelar', 'type' => 'text', 'required' => true ),
				array( 'key' => 'posisi', 'label' => 'Jabatan / Posisi', 'type' => 'text', 'required' => true ),
				array( 'key' => 'status_kepegawaian', 'label' => 'Status Kepegawaian', 'type' => 'select', 'default' => 'PNS', 'options' => $status_peg_opts ),
				$pangkat_field,
				array( 'key' => 'kategori', 'label' => 'Kategori Unit', 'type' => 'text', 'default' => 'Administrasi' ),
				array( 'key' => 'email', 'label' => 'Email', 'type' => 'email' ),
				array( 'key' => 'nip', 'label' => 'NIP', 'type' => 'text', 'numericOnly' => true, 'placeholder' => 'Hanya angka (18 digit NIP)' ),
				array( 'key' => 'no_hp', 'label' => 'No. HP / WhatsApp', 'type' => 'text', 'numericOnly' => true, 'placeholder' => 'Hanya angka (contoh: 081234567890)' ),
				array( 'key' => 'urutan', 'label' => 'Urutan Tampil', 'type' => 'number', 'default' => 0, 'help' => 'Biarkan 0 agar otomatis urut berdasarkan Pangkat/Golongan tertinggi (PNS → PPPK → Non ASN), atau seret baris di tabel.' ),
				array( 'key' => 'foto_url', 'label' => 'Foto Staf', 'type' => 'media_image', 'idKey' => 'foto_id', 'full' => true ),
			),
		),
		'penelitian' => array(
			'label'       => 'Penelitian',
			'short'       => 'Penelitian',
			'has_excel'   => true,
			'filterField' => 'year',
			'filterLabel' => 'Tahun',
			'columns'     => array(
				array( 'key' => 'team', 'label' => 'Nama Tim / Peneliti' ),
				array( 'key' => 'year', 'label' => 'Tahun', 'type' => 'badge' ),
				array( 'key' => 'title', 'label' => 'Judul Penelitian' ),
				array( 'key' => 'link', 'label' => 'Dokumen', 'type' => 'link' ),
			),
			'fields'      => array(
				array( 'key' => 'title', 'label' => 'Judul Penelitian', 'type' => 'text', 'required' => true, 'full' => true ),
				array( 'key' => 'team', 'label' => 'Nama Tim / Peneliti', 'type' => 'text', 'required' => true ),
				array( 'key' => 'year', 'label' => 'Tahun', 'type' => 'number', 'default' => (int) gmdate( 'Y' ) ),
				array( 'key' => 'link', 'label' => 'Link Dokumen / PDF', 'type' => 'url', 'full' => true ),
			),
		),
		'pengabdian' => array(
			'label'       => 'Pengabdian Masyarakat',
			'short'       => 'Pengabdian',
			'has_excel'   => true,
			'filterField' => 'tahun',
			'filterLabel' => 'Tahun',
			'columns'     => array(
				array( 'key' => 'judul', 'label' => 'Judul Pengabdian' ),
				array( 'key' => 'nama', 'label' => 'Pelaksana' ),
				array( 'key' => 'jenis', 'label' => 'Jenis' ),
				array( 'key' => 'tahun', 'label' => 'Tahun', 'type' => 'badge' ),
				array( 'key' => 'lokasi', 'label' => 'Lokasi' ),
				array( 'key' => 'link', 'label' => 'Dokumen', 'type' => 'link' ),
			),
			'fields'      => array(
				array( 'key' => 'judul', 'label' => 'Judul Pengabdian', 'type' => 'text', 'required' => true, 'full' => true ),
				array( 'key' => 'nama', 'label' => 'Nama Pelaksana / Tim', 'type' => 'text', 'required' => true ),
				array( 'key' => 'jenis', 'label' => 'Jenis Pengabdian', 'type' => 'text' ),
				array( 'key' => 'tanggal', 'label' => 'Tanggal Pelaksanaan', 'type' => 'date' ),
				array( 'key' => 'tahun', 'label' => 'Tahun', 'type' => 'number', 'default' => (int) gmdate( 'Y' ) ),
				array( 'key' => 'lokasi', 'label' => 'Lokasi Pelaksanaan', 'type' => 'text' ),
				array( 'key' => 'link', 'label' => 'Link Dokumen', 'type' => 'url', 'full' => true ),
			),
		),
		'publikasi' => array(
			'label'       => 'Publikasi Ilmiah',
			'short'       => 'Publikasi',
			'has_excel'   => true,
			'filterField' => 'jenis',
			'filterLabel' => 'Jenis',
			'columns'     => array(
				array( 'key' => 'dosen', 'label' => 'Nama Dosen' ),
				array( 'key' => 'judul', 'label' => 'Judul Publikasi' ),
				array( 'key' => 'jenis', 'label' => 'Jenis', 'type' => 'badge' ),
				array( 'key' => 'media', 'label' => 'Jurnal / Media' ),
				array( 'key' => 'tahun', 'label' => 'Tahun' ),
				array( 'key' => 'link_media', 'label' => 'Artikel', 'type' => 'link' ),
			),
			'fields'      => array(
				array( 'key' => 'judul', 'label' => 'Judul Publikasi', 'type' => 'text', 'required' => true, 'full' => true ),
				array( 'key' => 'dosen', 'label' => 'Nama Dosen', 'type' => 'text', 'required' => true ),
				array( 'key' => 'jenis', 'label' => 'Jenis Publikasi', 'type' => 'text' ),
				array( 'key' => 'media', 'label' => 'Media / Nama Jurnal', 'type' => 'text' ),
				array( 'key' => 'status', 'label' => 'Status Penulis', 'type' => 'text' ),
				array( 'key' => 'tahun', 'label' => 'Tahun Terbit', 'type' => 'number', 'default' => (int) gmdate( 'Y' ) ),
				array( 'key' => 'link_media', 'label' => 'Link Artikel / DOI', 'type' => 'url' ),
				array( 'key' => 'dokumen', 'label' => 'Link Dokumen / Sertifikat', 'type' => 'url' ),
			),
		),
		'buku' => array(
			'label'       => 'Karya Buku',
			'short'       => 'Buku',
			'has_excel'   => true,
			'filterField' => 'tahun_terbit',
			'filterLabel' => 'Tahun',
			'columns'     => array(
				array( 'key' => 'cover_url', 'label' => 'Cover', 'type' => 'image' ),
				array( 'key' => 'judul', 'label' => 'Judul Buku' ),
				array( 'key' => 'nama_penulis', 'label' => 'Penulis' ),
				array( 'key' => 'penerbit', 'label' => 'Penerbit' ),
				array( 'key' => 'tahun_terbit', 'label' => 'Tahun', 'type' => 'badge' ),
				array( 'key' => 'isbn', 'label' => 'ISBN' ),
			),
			'fields'      => array(
				array( 'key' => 'judul', 'label' => 'Judul Buku', 'type' => 'text', 'required' => true, 'full' => true ),
				array( 'key' => 'nama_penulis', 'label' => 'Nama Penulis', 'type' => 'text', 'required' => true ),
				array( 'key' => 'penerbit', 'label' => 'Penerbit', 'type' => 'text' ),
				array( 'key' => 'tahun_terbit', 'label' => 'Tahun Terbit', 'type' => 'text' ),
				array( 'key' => 'isbn', 'label' => 'ISBN', 'type' => 'text' ),
				array( 'key' => 'link_buku', 'label' => 'Link Buku / Penerbit', 'type' => 'url', 'full' => true ),
				array( 'key' => 'sinopsis', 'label' => 'Sinopsis / Deskripsi Buku', 'type' => 'textarea', 'full' => true ),
				array( 'key' => 'cover_url', 'label' => 'Cover Buku', 'type' => 'media_image', 'idKey' => 'cover_id', 'full' => true ),
			),
		),
		'media' => array(
			'label'       => 'Sosiologi in Media',
			'short'       => 'In Media',
			'has_excel'   => true,
			'filterField' => 'sumber_media',
			'filterLabel' => 'Media',
			'columns'     => array(
				array( 'key' => 'thumbnail', 'label' => 'Gambar', 'type' => 'image' ),
				array( 'key' => 'judul', 'label' => 'Judul Liputan' ),
				array( 'key' => 'sumber_media', 'label' => 'Sumber Media', 'type' => 'badge' ),
				array( 'key' => 'link_media', 'label' => 'Tautan', 'type' => 'link' ),
			),
			'fields'      => array(
				array( 'key' => 'judul', 'label' => 'Judul Liputan / Artikel', 'type' => 'text', 'required' => true, 'full' => true ),
				array( 'key' => 'sumber_media', 'label' => 'Sumber Media (mis. Kompas.com)', 'type' => 'text', 'required' => true ),
				array( 'key' => 'link_media', 'label' => 'Link Berita Asli', 'type' => 'url', 'required' => true ),
				array( 'key' => 'deskripsi', 'label' => 'Ringkasan', 'type' => 'textarea', 'full' => true ),
				array( 'key' => 'thumbnail', 'label' => 'Thumbnail Liputan', 'type' => 'media_image', 'idKey' => 'thumb_id', 'full' => true ),
			),
		),
		'panduan_ta' => array(
			'label'       => 'Panduan Tugas Akhir',
			'short'       => 'Panduan TA',
			'has_excel'   => true,
			'filterField' => 'category',
			'filterLabel' => 'Kategori',
			'columns'     => array(
				array( 'key' => 'title', 'label' => 'Judul Panduan' ),
				array( 'key' => 'category', 'label' => 'Kategori', 'type' => 'badge' ),
				array( 'key' => 'date', 'label' => 'Tanggal' ),
				array( 'key' => 'pages', 'label' => 'Hal.' ),
				array( 'key' => 'size', 'label' => 'Ukuran' ),
				array( 'key' => 'download_url', 'label' => 'File', 'type' => 'link' ),
			),
			'fields'      => array(
				array( 'key' => 'title', 'label' => 'Judul Panduan', 'type' => 'text', 'required' => true, 'full' => true ),
				array( 'key' => 'category', 'label' => 'Kategori', 'type' => 'text', 'default' => 'Proposal' ),
				array( 'key' => 'date', 'label' => 'Tanggal Terbit', 'type' => 'date', 'default' => gmdate( 'Y-m-d' ) ),
				array( 'key' => 'pages', 'label' => 'Jumlah Halaman', 'type' => 'number', 'default' => 0 ),
				array( 'key' => 'size', 'label' => 'Ukuran File (mis. 2.5 MB)', 'type' => 'text' ),
				array( 'key' => 'driveId', 'label' => 'Google Drive ID (opsional)', 'type' => 'text' ),
				array( 'key' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'full' => true ),
				array( 'key' => 'pdf_url', 'label' => 'Upload / URL File PDF Lokal', 'type' => 'media_pdf', 'idKey' => 'file_id', 'full' => true ),
			),
		),
		'kurikulum' => array(
			'label'       => 'Dokumen Kurikulum',
			'short'       => 'Kurikulum',
			'has_excel'   => true,
			'filterField' => 'status_berlaku',
			'filterLabel' => 'Status',
			'columns'     => array(
				array( 'key' => 'title', 'label' => 'Judul Kurikulum' ),
				array( 'key' => 'status_berlaku', 'label' => 'Status', 'type' => 'badge' ),
				array( 'key' => 'tahun_berlaku', 'label' => 'Tahun' ),
				array( 'key' => 'urutan', 'label' => 'Urutan' ),
				array( 'key' => 'date', 'label' => 'Tanggal' ),
				array( 'key' => 'size', 'label' => 'Ukuran' ),
				array( 'key' => 'download_url', 'label' => 'File', 'type' => 'link' ),
			),
			'fields'      => array(
				array( 'key' => 'title', 'label' => 'Judul Kurikulum (mis. Kurikulum Prodi Sosiologi 2024)', 'type' => 'text', 'required' => true, 'full' => true ),
				array(
					'key'     => 'status_berlaku',
					'label'   => 'Status Kurikulum',
					'type'    => 'select',
					'default' => 'Berlaku',
					'options' => array(
						array( 'value' => 'Berlaku', 'label' => 'Berlaku (Tampil Paling Atas)' ),
						array( 'value' => 'Arsip', 'label' => 'Arsip / Kurikulum Terdahulu' ),
					),
				),
				array( 'key' => 'tahun_berlaku', 'label' => 'Tahun Berlaku (mis. 2024 atau 2024/2025)', 'type' => 'text', 'default' => gmdate( 'Y' ) ),
				array( 'key' => 'date', 'label' => 'Tanggal Penetapan', 'type' => 'date', 'default' => gmdate( 'Y-m-d' ) ),
				array( 'key' => 'urutan', 'label' => 'Urutan Manual (0 = otomatis terbaru)', 'type' => 'number', 'default' => 0 ),
				array( 'key' => 'pages', 'label' => 'Jumlah Halaman (opsional)', 'type' => 'number', 'default' => 0 ),
				array( 'key' => 'size', 'label' => 'Ukuran File (kosongkan agar otomatis)', 'type' => 'text' ),
				array( 'key' => 'driveId', 'label' => 'Google Drive ID (opsional)', 'type' => 'text' ),
				array( 'key' => 'description', 'label' => 'Deskripsi Singkat Kurikulum', 'type' => 'textarea', 'full' => true ),
				array( 'key' => 'pdf_url', 'label' => 'Upload / Pilih File PDF Kurikulum', 'type' => 'media_pdf', 'idKey' => 'file_id', 'full' => true ),
			),
		),
		'cpl' => array(
			'label'       => 'Capaian Pembelajaran Lulusan (CPL)',
			'short'       => 'CPL',
			'has_excel'   => true,
			'filterField' => '',
			'filterLabel' => '',
			'columns'     => array(
				array( 'key' => 'kode_cpl', 'label' => 'Kode CPL', 'type' => 'badge' ),
				array( 'key' => 'rumusan', 'label' => 'Rumusan Capaian Pembelajaran' ),
				array( 'key' => 'urutan', 'label' => 'Urutan' ),
			),
			'fields'      => array(
				array( 'key' => 'kode_cpl', 'label' => 'Kode CPL (mis. CPL-01)', 'type' => 'text', 'required' => true ),
				array( 'key' => 'urutan', 'label' => 'Urutan Tampil (0 = otomatis sesuai Kode CPL)', 'type' => 'number', 'default' => 0 ),
				array( 'key' => 'rumusan', 'label' => 'Rumusan Capaian Pembelajaran', 'type' => 'textarea', 'required' => true, 'full' => true ),
			),
		),
		'kalender' => array(
			'label'       => 'Kalender Akademik',
			'short'       => 'Kalender',
			'has_excel'   => true,
			'filterField' => 'year',
			'filterLabel' => 'Tahun Ajaran',
			'columns'     => array(
				array( 'key' => 'title', 'label' => 'Judul Kalender' ),
				array( 'key' => 'year', 'label' => 'Tahun Ajaran', 'type' => 'badge' ),
				array( 'key' => 'semester', 'label' => 'Semester' ),
				array( 'key' => 'month', 'label' => 'Rentang Bulan' ),
				array( 'key' => 'pdf_url', 'label' => 'PDF', 'type' => 'link' ),
			),
			'fields'      => array(
				array( 'key' => 'title', 'label' => 'Judul Kalender Akademik', 'type' => 'text', 'required' => true, 'full' => true ),
				array( 'key' => 'year', 'label' => 'Tahun Ajaran (mis. 2025/2026)', 'type' => 'text', 'required' => true ),
				array( 'key' => 'semester', 'label' => 'Semester', 'type' => 'text', 'default' => 'Semester Gasal' ),
				array( 'key' => 'month', 'label' => 'Rentang Bulan', 'type' => 'text' ),
				array( 'key' => 'posted_date', 'label' => 'Tanggal Posting', 'type' => 'date', 'default' => gmdate( 'Y-m-d' ) ),
				array( 'key' => 'description', 'label' => 'Deskripsi Kegiatan', 'type' => 'textarea', 'full' => true ),
				array( 'key' => 'pdf_url', 'label' => 'File PDF Kalender', 'type' => 'media_pdf', 'idKey' => 'file_id', 'full' => true ),
			),
		),
		'berita' => array(
			'label'       => 'Berita & Artikel',
			'short'       => 'Berita',
			'has_excel'   => false,
			'filterField' => 'status',
			'filterLabel' => 'Status',
			'columns'     => array(
				array( 'key' => 'thumb_url', 'label' => 'Thumbnail', 'type' => 'image' ),
				array( 'key' => 'title', 'label' => 'Judul Berita' ),
				array( 'key' => 'categories', 'label' => 'Kategori' ),
				array( 'key' => 'date', 'label' => 'Tanggal' ),
				array( 'key' => 'status', 'label' => 'Status', 'type' => 'badge' ),
			),
			'fields'      => array(
				array( 'key' => 'title', 'label' => 'Judul Berita', 'type' => 'text', 'required' => true, 'full' => true ),
				array( 'key' => 'date', 'label' => 'Tanggal Publikasi', 'type' => 'date', 'default' => gmdate( 'Y-m-d' ) ),
				array( 'key' => 'status', 'label' => 'Status', 'type' => 'select', 'default' => 'publish', 'options' => array(
					array( 'value' => 'publish', 'label' => 'Terbit (Publish)' ),
					array( 'value' => 'draft', 'label' => 'Draft' ),
				) ),
				array( 'key' => 'excerpt', 'label' => 'Ringkasan Singkat', 'type' => 'textarea', 'full' => true ),
				array( 'key' => 'content', 'label' => 'Isi Berita (HTML / Teks)', 'type' => 'textarea', 'full' => true ),
				array( 'key' => 'thumb_url', 'label' => 'Gambar Utama', 'type' => 'media_image', 'idKey' => 'thumb_id', 'full' => true ),
			),
		),
		'policy_brief' => array(
			'label'       => 'Policy Brief',
			'short'       => 'Policy Brief',
			'has_excel'   => false,
			'filterField' => 'status',
			'filterLabel' => 'Status',
			'columns'     => array(
				array( 'key' => 'thumb_url', 'label' => 'Cover', 'type' => 'image' ),
				array( 'key' => 'title', 'label' => 'Judul Policy Brief' ),
				array( 'key' => 'date', 'label' => 'Tanggal' ),
				array( 'key' => 'pb_file_url', 'label' => 'Dokumen PDF', 'type' => 'link' ),
			),
			'fields'      => array(
				array( 'key' => 'title', 'label' => 'Judul Policy Brief', 'type' => 'text', 'required' => true, 'full' => true ),
				array( 'key' => 'date', 'label' => 'Tanggal Terbit', 'type' => 'date', 'default' => gmdate( 'Y-m-d' ) ),
				array( 'key' => 'excerpt', 'label' => 'Ringkasan Eksekutif', 'type' => 'textarea', 'full' => true ),
				array( 'key' => 'content', 'label' => 'Isi Lengkap', 'type' => 'textarea', 'full' => true ),
				array( 'key' => 'thumb_url', 'label' => 'Gambar Cover', 'type' => 'media_image', 'idKey' => 'thumb_id', 'full' => true ),
				array( 'key' => 'pb_file_url', 'label' => 'File PDF Policy Brief', 'type' => 'media_pdf', 'idKey' => 'pb_file_id', 'full' => true ),
			),
		),
		'hero_slider' => array(
			'label'             => 'Foto Hero Slider Beranda',
			'short'             => 'Hero Slider',
			'has_excel'         => false,
			'sortable_rows'     => true,
			'reset_order_label' => 'Reset Urutan Default',
			'reset_order_confirm' => 'Kembalikan urutan slide Hero Banner ke default (foto terbaru tampil pertama)?',
			'reorder_hint'      => 'Urutan default mengikuti <strong>foto terbaru</strong>. Seret ikon <strong>&#8942;&#8942;</strong> pada baris untuk mengatur urutan tampil slide Hero Banner di Beranda (drag &amp; drop).',
			'filterField'       => 'status',
			'filterLabel'       => 'Status',
			'columns'     => array(
				array( 'key' => 'foto_url', 'label' => 'Foto Slide', 'type' => 'image' ),
				array( 'key' => 'title', 'label' => 'Judul / Keterangan Slide' ),
				array( 'key' => 'date', 'label' => 'Tanggal' ),
				array( 'key' => 'status', 'label' => 'Status', 'type' => 'badge' ),
			),
			'fields'      => array(
				array( 'key' => 'title', 'label' => 'Judul / Alt Foto Slide', 'type' => 'text', 'required' => true, 'full' => true ),
				array( 'key' => 'status', 'label' => 'Status', 'type' => 'select', 'default' => 'publish', 'options' => array(
					array( 'value' => 'publish', 'label' => 'Aktif' ),
					array( 'value' => 'draft', 'label' => 'Nonaktif' ),
				) ),
				array( 'key' => 'urutan', 'label' => 'Urutan Tampil', 'type' => 'number', 'default' => 0, 'help' => 'Biarkan 0 untuk urutan default (terbaru), atau seret baris di tabel.' ),
				array( 'key' => 'foto_url', 'label' => 'Pilih Foto Slider', 'type' => 'media_image', 'idKey' => 'foto_id', 'full' => true ),
			),
		),
		'pesan_kontak' => array(
			'label'       => 'Kotak Masuk Pesan Kontak',
			'short'       => 'Pesan Kontak',
			'has_excel'   => false,
			'filterField' => 'status_baca',
			'filterLabel' => 'Status',
			'columns'     => array(
				array( 'key' => 'tanggal', 'label' => 'Waktu' ),
				array( 'key' => 'pengirim', 'label' => 'Pengirim' ),
				array( 'key' => 'email', 'label' => 'Email' ),
				array( 'key' => 'subjek', 'label' => 'Subjek' ),
				array( 'key' => 'status_baca', 'label' => 'Status', 'type' => 'badge' ),
			),
			'fields'      => array(
				array( 'key' => 'pengirim', 'label' => 'Nama Pengirim', 'type' => 'text', 'readonly' => true ),
				array( 'key' => 'email', 'label' => 'Email Pengirim', 'type' => 'email', 'readonly' => true ),
				array( 'key' => 'subjek', 'label' => 'Subjek', 'type' => 'text', 'readonly' => true, 'full' => true ),
				array( 'key' => 'pesan', 'label' => 'Isi Pesan', 'type' => 'textarea', 'readonly' => true, 'full' => true ),
				array( 'key' => 'status_baca', 'label' => 'Status Penanganan', 'type' => 'select', 'default' => 'baru', 'options' => array(
					array( 'value' => 'baru', 'label' => 'Baru (Belum Dibaca)' ),
					array( 'value' => 'dibaca', 'label' => 'Sudah Dibaca' ),
					array( 'value' => 'ditindaklanjuti', 'label' => 'Sudah Ditindaklanjuti' ),
				) ),
			),
		),
	);
}

/**
 * Mengambil seluruh baris data untuk satu modul CRUD DataTable.
 *
 * @param string $module
 * @return array
 */
function sosiologi_get_portal_module_rows( $module ) {
	switch ( $module ) {
		case 'dosen':
			return sosiologi_get_dosen_items( 'any' );
		case 'tendik':
			return sosiologi_get_tendik_items( 'any' );
		case 'penelitian':
			return sosiologi_get_penelitian_items( 'any' );
		case 'pengabdian':
			$rows = sosiologi_get_pengabdian_items( 'any' );
			foreach ( $rows as &$r ) {
				if ( ! empty( $r['tanggal'] ) ) {
					$ymd = sosiologi_parse_excel_date( $r['tanggal'] );
					if ( $ymd ) {
						$r['tanggal'] = $ymd;
					}
				}
			}
			unset( $r );
			return $rows;
		case 'publikasi':
			return sosiologi_get_publikasi_items( 'any' );
		case 'buku':
			return sosiologi_get_buku_items( 'any' );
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
			$out = array();
			foreach ( $posts as $p ) {
				$thumb_id  = (int) get_post_thumbnail_id( $p->ID );
				$thumb_url = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'medium' ) : '';
				if ( ! $thumb_url && function_exists( 'sosiologi_get_post_external_image_url' ) ) {
					$thumb_url = sosiologi_get_post_external_image_url( $p->ID );
				}
				$out[]    = array(
					'id'           => $p->ID,
					'judul'        => $p->post_title,
					'sumber_media' => sosiologi_get_meta_with_fallback( $p->ID, 'sumber_media' ),
					'link_media'   => sosiologi_get_meta_with_fallback( $p->ID, 'link_media' ),
					'deskripsi'    => sosiologi_get_meta_with_fallback( $p->ID, 'deskripsi', $p->post_excerpt ),
					'thumb_id'     => $thumb_id,
					'thumbnail'    => $thumb_url,
					'status'       => $p->post_status,
				);
			}
			return $out;
		case 'panduan_ta':
			return sosiologi_get_panduan_ta_items( 'any' );
		case 'kurikulum':
			return sosiologi_get_kurikulum_items( 'any' );
		case 'cpl':
			return sosiologi_get_cpl_items( 'any' );
		case 'kalender':
			return sosiologi_get_kalender_items( 'any' );
		case 'berita':
			return sosiologi_get_standard_posts_items( 'berita', 'any' );
		case 'policy_brief':
			return sosiologi_get_standard_posts_items( 'policy-brief', 'any' );
		case 'hero_slider':
			return sosiologi_get_hero_slider_items( 'any' );
		case 'pesan_kontak':
			return sosiologi_get_pesan_kontak_items( 'any' );
	}
	return array();
}

/**
 * Mendaftarkan menu admin Portal Sosiologi beserta submenus.
 */
function sosiologi_register_portal_admin_menu() {
	add_menu_page(
		'Portal Sosiologi',
		'Portal Sosiologi',
		'sosiologi_access_portal',
		'portal-sosiologi',
		'sosiologi_render_portal_dashboard_page',
		'dashicons-welcome-learn-more',
		2
	);

	add_submenu_page( 'portal-sosiologi', 'Dashboard Portal', 'Dashboard Portal', 'sosiologi_access_portal', 'portal-sosiologi', 'sosiologi_render_portal_dashboard_page' );
	add_submenu_page( 'portal-sosiologi', 'Manajemen Data & Excel', 'Manajemen Data & Excel', 'sosiologi_access_portal', 'portal-sosiologi-data', 'sosiologi_render_portal_data_page' );
	add_submenu_page( 'portal-sosiologi', 'Pengaturan Situs & Hero', 'Pengaturan Situs & Hero', 'sosiologi_manage_settings', 'portal-sosiologi-settings', 'sosiologi_render_portal_settings_page' );
	add_submenu_page( 'portal-sosiologi', 'Header & Menu', 'Header & Menu', 'sosiologi_manage_layout', 'portal-sosiologi-header-menu', 'sosiologi_render_portal_header_menu_page' );
	add_submenu_page( 'portal-sosiologi', 'Footer & Kontak', 'Footer & Kontak', 'sosiologi_manage_layout', 'portal-sosiologi-footer-contact', 'sosiologi_render_portal_footer_contact_page' );
	add_submenu_page( 'portal-sosiologi', 'Manajemen Laman', 'Manajemen Laman', 'sosiologi_manage_pages', 'portal-sosiologi-pages', 'sosiologi_render_portal_pages_page' );
	add_submenu_page( 'portal-sosiologi', 'Role & Hak Akses', 'Role & Hak Akses', 'sosiologi_manage_roles', 'portal-sosiologi-roles', 'sosiologi_render_portal_roles_page' );
	add_submenu_page( 'portal-sosiologi', 'Keamanan & Audit', 'Keamanan & Audit', 'manage_options', 'portal-sosiologi-security', 'sosiologi_render_portal_security_page' );
}
add_action( 'admin_menu', 'sosiologi_register_portal_admin_menu' );

/**
 * Mode 1 Pintu (One-Door Portal Sosiologi):
 * - Menyembunyikan seluruh menu konten duplikat (Pos, Komentar, CPT lama, menu statis lama) dari sidebar
 *   tanpa menghapus data ataupun CPT di database.
 * - Menyembunyikan menu teknis WordPress bagi role Non-Administrator agar fokus di Portal Sosiologi.
 */
function sosiologi_cleanup_admin_sidebar_one_door() {
	if ( ! current_user_can( 'sosiologi_access_portal' ) && ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$duplicate_menus = array(
		'index.php',
		'edit.php',
		'edit-comments.php',
		'edit.php?post_type=foto_hero_slider',
		'edit.php?post_type=buku',
		'edit.php?post_type=pengabdian',
		'edit.php?post_type=publikasi',
		'edit.php?post_type=media',
		'sosiologi-visi-misi',
		'sosiologi-kurikulum',
		'sosiologi-hero-video',
		'sosiologi-cpl',
		'sosiologi-akreditasi',
	);

	foreach ( $duplicate_menus as $slug ) {
		remove_menu_page( $slug );
	}

	if ( ! current_user_can( 'manage_options' ) ) {
		$tech_menus = array(
			'upload.php',
			'edit.php?post_type=page',
			'themes.php',
			'plugins.php',
			'users.php',
			'tools.php',
			'options-general.php',
			'edit.php?post_type=acf-field-group',
		);
		foreach ( $tech_menus as $slug ) {
			remove_menu_page( $slug );
		}
	}
}
add_action( 'admin_menu', 'sosiologi_cleanup_admin_sidebar_one_door', 999 );

/**
 * Redirect otomatis setelah login langsung ke Dashboard Portal Sosiologi.
 */
function sosiologi_login_redirect_to_portal( $redirect_to, $requested_redirect_to, $user ) {
	if ( ! ( $user instanceof WP_User ) || is_wp_error( $user ) ) {
		return $redirect_to;
	}

	$req              = trim( (string) $requested_redirect_to );
	$is_default_admin = ( '' === $req || rtrim( $req, '/' ) === rtrim( admin_url(), '/' ) || false !== strpos( $req, 'wp-admin/index.php' ) );

	if ( $is_default_admin && ( user_can( $user, 'sosiologi_access_portal' ) || user_can( $user, 'manage_options' ) ) ) {
		return admin_url( 'admin.php?page=portal-sosiologi' );
	}

	return $redirect_to;
}
add_filter( 'login_redirect', 'sosiologi_login_redirect_to_portal', 20, 3 );

/**
 * Arahkan akses langsung ke /wp-admin/ (index.php) ke Dashboard Portal Sosiologi.
 * Administrator tetap dapat membuka Dasbor bawaan WP jika menambahkan ?wp_dash=1.
 */
function sosiologi_redirect_default_dashboard_to_portal() {
	if ( wp_doing_ajax() || defined( 'DOING_CRON' ) ) {
		return;
	}
	if ( isset( $_GET['wp_dash'] ) && '1' === $_GET['wp_dash'] && current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( current_user_can( 'sosiologi_access_portal' ) || current_user_can( 'manage_options' ) ) {
		wp_safe_redirect( admin_url( 'admin.php?page=portal-sosiologi' ) );
		exit;
	}
}
add_action( 'load-index.php', 'sosiologi_redirect_default_dashboard_to_portal' );

/**
 * Rapikan Admin Bar atas agar selaras dengan konsep 1 pintu Portal Sosiologi.
 */
function sosiologi_cleanup_admin_bar_one_door( $wp_admin_bar ) {
	if ( ! current_user_can( 'sosiologi_access_portal' ) && ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$wp_admin_bar->remove_node( 'comments' );

	// Arahkan tautan Dasbor di dropdown nama situs langsung ke Portal Sosiologi
	$dash_node = $wp_admin_bar->get_node( 'dashboard' );
	if ( $dash_node ) {
		$dash_node->title = 'Portal Sosiologi';
		$dash_node->href  = admin_url( 'admin.php?page=portal-sosiologi' );
		$wp_admin_bar->add_node( $dash_node );
	}

	// Bersihkan item "+ Baru" duplikat dari CPT & Pos lama
	foreach ( array( 'new-post', 'new-foto_hero_slider', 'new-buku', 'new-pengabdian', 'new-publikasi', 'new-media' ) as $node_id ) {
		$wp_admin_bar->remove_node( $node_id );
	}

	if ( ! current_user_can( 'manage_options' ) ) {
		$wp_admin_bar->remove_node( 'new-content' );
		$wp_admin_bar->remove_node( 'customize' );
		$wp_admin_bar->remove_node( 'updates' );
	} else {
		$wp_admin_bar->add_node(
			array(
				'id'     => 'sp-new-berita',
				'parent' => 'new-content',
				'title'  => 'Berita (Portal Sosiologi)',
				'href'   => admin_url( 'admin.php?page=portal-sosiologi-data&module=berita' ),
			)
		);
	}
}
add_action( 'admin_bar_menu', 'sosiologi_cleanup_admin_bar_one_door', 999 );

/**
 * Enqueue CSS, JS, dan Media Library khusus pada halaman Portal Sosiologi.
 *
 * @param string $hook
 */
function sosiologi_enqueue_portal_admin_assets( $hook ) {
	if ( false === strpos( (string) $hook, 'portal-sosiologi' ) ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_style(
		'sosiologi-admin-fonts',
		'https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);
	wp_enqueue_style(
		'sosiologi-admin-fontawesome',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
		array(),
		'6.4.0'
	);

	$css_path = get_template_directory() . '/assets/css/sosiologi-admin.css';
	$js_path  = get_template_directory() . '/assets/js/sosiologi-admin.js';
	wp_enqueue_style(
		'sosiologi-admin-css',
		get_template_directory_uri() . '/assets/css/sosiologi-admin.css',
		array(),
		file_exists( $css_path ) ? (string) filemtime( $css_path ) : '1.0.0'
	);
	wp_enqueue_script(
		'sosiologi-admin-js',
		get_template_directory_uri() . '/assets/js/sosiologi-admin.js',
		array( 'jquery' ),
		file_exists( $js_path ) ? (string) filemtime( $js_path ) : '1.0.0',
		true
	);
	wp_localize_script(
		'sosiologi-admin-js',
		'SosiologiPortalConfig',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'sosiologi_portal_ajax' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'sosiologi_enqueue_portal_admin_assets' );

/**
 * Render Hero Header & Sub-Navigasi terpadu pada seluruh halaman Portal Sosiologi.
 *
 * @param string $active_slug
 * @param string $title
 * @param string $subtitle
 */
function sosiologi_render_portal_header( $active_slug, $title, $subtitle ) {
	$tabs = array(
		'portal-sosiologi'                => array( 'label' => 'Dashboard', 'cap' => 'sosiologi_access_portal' ),
		'portal-sosiologi-data'           => array( 'label' => 'Data & Excel', 'cap' => 'sosiologi_access_portal' ),
		'portal-sosiologi-settings'       => array( 'label' => 'Situs & Hero', 'cap' => 'sosiologi_manage_settings' ),
		'portal-sosiologi-header-menu'    => array( 'label' => 'Header & Menu', 'cap' => 'sosiologi_manage_layout' ),
		'portal-sosiologi-footer-contact' => array( 'label' => 'Footer & Kontak', 'cap' => 'sosiologi_manage_layout' ),
		'portal-sosiologi-pages'          => array( 'label' => 'Manajemen Laman', 'cap' => 'sosiologi_manage_pages' ),
		'portal-sosiologi-roles'          => array( 'label' => 'Role & Akses', 'cap' => 'sosiologi_manage_roles' ),
		'portal-sosiologi-security'       => array( 'label' => 'Keamanan & Audit', 'cap' => 'manage_options' ),
	);
	?>
	<div class="sp-wrap">
		<div class="sp-hero">
			<div>
				<div class="sp-hero-eyebrow">Portal Manajemen Terpadu • Program Studi Sosiologi UNTAD</div>
				<h1><?php echo esc_html( $title ); ?></h1>
				<p><?php echo esc_html( $subtitle ); ?></p>
			</div>
			<div class="sp-hero-actions">
				<a class="sp-btn sp-btn-gold" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener">Lihat Website Publik ↗</a>
				<a class="sp-btn sp-btn-hero-ghost" href="<?php echo esc_url( admin_url( 'admin.php?page=portal-sosiologi-data&module=pesan_kontak' ) ); ?>">Kotak Masuk Kontak</a>
			</div>
		</div>

		<nav class="sp-nav-pills" aria-label="Navigasi Portal Sosiologi">
			<?php foreach ( $tabs as $slug => $tab ) : ?>
				<?php if ( ! sosiologi_user_can_module( $tab['cap'] ) ) continue; ?>
				<a class="sp-pill <?php echo ( $active_slug === $slug ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=' . $slug ) ); ?>">
					<?php echo esc_html( $tab['label'] ); ?>
				</a>
			<?php endforeach; ?>
		</nav>
	<?php
	sosiologi_render_portal_notices();
}

/**
 * Menutup wrapper halaman portal.
 */
function sosiologi_render_portal_footer() {
	echo '</div>';
}

/**
 * Menampilkan notifikasi sukses/error dari redirect query args.
 */
function sosiologi_render_portal_notices() {
	if ( isset( $_GET['sp_saved'] ) ) {
		echo '<div class="sp-alert sp-alert-success" data-sp-toast-auto="1"><span>Perubahan berhasil disimpan dan langsung aktif di website publik.</span></div>';
	}
	if ( isset( $_GET['excel_status'], $_GET['excel_msg'] ) ) {
		$cls = ( 'success' === sanitize_key( wp_unslash( $_GET['excel_status'] ) ) ) ? 'sp-alert-success' : 'sp-alert-error';
		echo '<div class="sp-alert ' . esc_attr( $cls ) . '" data-sp-toast-auto="1"><span>' . esc_html( rawurldecode( wp_unslash( $_GET['excel_msg'] ) ) ) . '</span></div>';
	}
}

/**
 * Halaman 1: Dashboard Portal Sosiologi.
 */
function sosiologi_render_portal_dashboard_page() {
	$modules = sosiologi_get_portal_data_modules();
	$stats   = function_exists( 'sosiologi_get_visitor_stats' ) ? sosiologi_get_visitor_stats() : array( 'today_visitors' => 0, 'today_pageviews' => 0, 'total_visitors' => 0, 'total_pageviews' => 0 );
	$inbox   = sosiologi_get_pesan_kontak_items( 'any' );
	$unread  = count( array_filter( $inbox, function ( $m ) { return 'baru' === $m['status_baca']; } ) );

	sosiologi_render_portal_header(
		'portal-sosiologi',
		'Dashboard Portal Sosiologi',
		'Pusat kendali seluruh data akademik, riset, SDM, media, pengaturan situs, navigasi menu, laman statis, dan hak akses pengguna.'
	);
	?>
	<div class="sp-grid sp-grid-4" style="margin-bottom:20px;">
		<div class="sp-kpi">
			<div><div class="sp-kpi-label">Pengunjung Hari Ini</div><div class="sp-kpi-value"><?php echo esc_html( number_format_i18n( $stats['today_visitors'] ) ); ?></div></div>
			<div class="sp-kpi-icon" aria-hidden="true"><i class="fas fa-users"></i></div>
		</div>
		<div class="sp-kpi">
			<div><div class="sp-kpi-label">Total Kunjungan</div><div class="sp-kpi-value"><?php echo esc_html( number_format_i18n( $stats['total_visitors'] ) ); ?></div></div>
			<div class="sp-kpi-icon is-gold" aria-hidden="true"><i class="fas fa-chart-line"></i></div>
		</div>
		<div class="sp-kpi">
			<div><div class="sp-kpi-label">Laman Terdaftar</div><div class="sp-kpi-value"><?php echo esc_html( count( sosiologi_get_registered_theme_pages() ) ); ?></div></div>
			<div class="sp-kpi-icon" aria-hidden="true"><i class="fas fa-file-lines"></i></div>
		</div>
		<a class="sp-kpi" href="<?php echo esc_url( admin_url( 'admin.php?page=portal-sosiologi-data&module=pesan_kontak' ) ); ?>">
			<div><div class="sp-kpi-label">Pesan Kontak Baru</div><div class="sp-kpi-value"><?php echo esc_html( $unread ); ?></div></div>
			<div class="sp-kpi-icon is-gold" aria-hidden="true"><i class="fas fa-envelope"></i></div>
		</a>
	</div>

	<div class="sp-card">
		<div class="sp-card-header">
			<div>
				<h2 class="sp-card-title">Ringkasan Modul Data &amp; Akses Cepat CRUD / Excel</h2>
				<p class="sp-card-subtitle">Klik modul mana saja untuk langsung membuka tabel interaktif, tambah/edit data, atau Import/Export Excel (.xlsx).</p>
			</div>
		</div>
		<div class="sp-card-body">
			<div class="sp-grid sp-grid-4">
				<?php foreach ( $modules as $mkey => $mcfg ) : ?>
					<?php if ( ! sosiologi_user_can_module( $mkey ) ) continue; ?>
					<?php $count = count( sosiologi_get_portal_module_rows( $mkey ) ); ?>
					<a class="sp-kpi" href="<?php echo esc_url( admin_url( 'admin.php?page=portal-sosiologi-data&module=' . $mkey ) ); ?>">
						<div>
							<div class="sp-kpi-label"><?php echo esc_html( $mcfg['label'] ); ?></div>
							<div class="sp-kpi-value"><?php echo esc_html( $count ); ?></div>
							<?php if ( ! empty( $mcfg['has_excel'] ) ) : ?>
								<span class="sp-badge sp-badge-gold" style="margin-top:6px;">Excel .xlsx</span>
							<?php else : ?>
								<span class="sp-badge sp-badge-maroon" style="margin-top:6px;">CRUD Laman</span>
							<?php endif; ?>
						</div>
						<div class="sp-kpi-icon" aria-hidden="true"><i class="fas fa-arrow-right"></i></div>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
	<?php
	sosiologi_render_portal_footer();
}

/**
 * Halaman 2: Manajemen Data, DataTable CRUD, & Excel Import/Export.
 */
function sosiologi_render_portal_data_page() {
	$modules = sosiologi_get_portal_data_modules();
	$allowed = array();
	foreach ( $modules as $k => $m ) {
		if ( sosiologi_user_can_module( $k ) ) {
			$allowed[ $k ] = $m;
		}
	}

	if ( empty( $allowed ) ) {
		wp_die( esc_html__( 'Anda tidak memiliki hak akses ke modul data mana pun.', 'twentytwentyfive' ), 403 );
	}

	$active_mod = isset( $_GET['module'] ) ? sanitize_key( wp_unslash( $_GET['module'] ) ) : '';
	if ( empty( $allowed[ $active_mod ] ) ) {
		$active_mod = key( $allowed );
	}

	$schema     = $allowed[ $active_mod ];
	$rows       = sosiologi_get_portal_module_rows( $active_mod );
	$excel_cfg  = sosiologi_get_excel_modules_config();
	$has_excel  = ! empty( $schema['has_excel'] ) && ! empty( $excel_cfg[ $active_mod ] ) && sosiologi_user_can_module( 'excel' );
	$excel_nonce = wp_create_nonce( 'sosiologi_excel_action' );

	sosiologi_render_portal_header(
		'portal-sosiologi-data',
		'Manajemen Data & Import Excel',
		'Kelola seluruh database Prodi Sosiologi dengan DataTable interaktif, Upload Media Library, dan Template/Export/Import Excel (.xlsx).'
	);
	?>
	<div class="sp-nav-pills" style="margin-bottom:18px;">
		<?php foreach ( $allowed as $mkey => $mcfg ) : ?>
			<a class="sp-pill <?php echo ( $active_mod === $mkey ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=portal-sosiologi-data&module=' . $mkey ) ); ?>">
				<?php echo esc_html( $mcfg['short'] ); ?>
				<span class="sp-pill-count"><?php echo esc_html( count( sosiologi_get_portal_module_rows( $mkey ) ) ); ?></span>
			</a>
		<?php endforeach; ?>
	</div>

	<div class="sp-card" id="spDataManagerApp">
		<div class="sp-card-header">
			<div>
				<h2 class="sp-card-title"><?php echo esc_html( $schema['label'] ); ?></h2>
				<p class="sp-card-subtitle">Total tersimpan: <strong id="spTotalCountLabel"><?php echo esc_html( count( $rows ) ); ?></strong> entri. Gunakan pencarian, sortir kolom, atau aksi massal.</p>
			</div>
			<div style="display:flex;gap:8px;flex-wrap:wrap;">
				<?php if ( ! empty( $schema['sortable_rows'] ) ) : ?>
					<?php $reset_btn_label = ! empty( $schema['reset_order_label'] ) ? $schema['reset_order_label'] : 'Reset Urutan Pangkat'; ?>
					<button type="button" class="sp-btn sp-btn-outline" id="spResetOrderBtn" title="Kembalikan urutan tampil ke pengaturan default"><?php echo esc_html( $reset_btn_label ); ?></button>
				<?php endif; ?>
				<?php if ( 'pesan_kontak' !== $active_mod ) : ?>
					<button type="button" class="sp-btn sp-btn-primary" id="spAddNewBtn">+ Tambah <?php echo esc_html( $schema['short'] ); ?></button>
				<?php endif; ?>
				<button type="button" class="sp-btn sp-btn-danger" id="spBulkDeleteBtn" style="display:none;">Hapus Terpilih</button>
			</div>
		</div>

		<?php if ( ! empty( $schema['sortable_rows'] ) ) : ?>
			<?php
			$reorder_hint_html = ! empty( $schema['reorder_hint'] )
				? $schema['reorder_hint']
				: 'Urutan default otomatis mengikuti <strong>Pangkat/Golongan tertinggi (PNS &rarr; PPPK &rarr; Non ASN)</strong>. Seret ikon <strong>&#8942;&#8942;</strong> pada baris untuk mengatur urutan tampil secara manual (drag &amp; drop).';
			?>
			<div class="sp-reorder-hint">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="6" r="1"></circle><circle cx="15" cy="6" r="1"></circle><circle cx="9" cy="12" r="1"></circle><circle cx="15" cy="12" r="1"></circle><circle cx="9" cy="18" r="1"></circle><circle cx="15" cy="18" r="1"></circle></svg>
				<span><?php echo wp_kses_post( $reorder_hint_html ); ?></span>
			</div>
		<?php endif; ?>

		<?php if ( $has_excel ) : ?>
			<div class="sp-excel-bar">
				<div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
					<strong style="font-size:13px;color:#6D161F;">Excel (.xlsx):</strong>
					<a class="sp-btn sp-btn-outline sp-btn-sm" href="<?php echo esc_url( admin_url( 'admin-post.php?action=sosiologi_excel_action&action_type=template&module=' . $active_mod . '&_wpnonce=' . $excel_nonce ) ); ?>">Unduh Template</a>
					<a class="sp-btn sp-btn-gold sp-btn-sm" href="<?php echo esc_url( admin_url( 'admin-post.php?action=sosiologi_excel_action&action_type=export&module=' . $active_mod . '&_wpnonce=' . $excel_nonce ) ); ?>">Export Data (.xlsx)</a>
				</div>
				<form class="sp-excel-upload-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data">
					<input type="hidden" name="action" value="sosiologi_excel_action">
					<input type="hidden" name="action_type" value="import">
					<input type="hidden" name="module" value="<?php echo esc_attr( $active_mod ); ?>">
					<input type="hidden" name="_wpnonce" value="<?php echo esc_attr( $excel_nonce ); ?>">
					<input type="file" name="excel_file" accept=".xlsx" required class="sp-file-input">
					<label class="sp-excel-upsert-label">
						<input type="checkbox" name="upsert_mode" value="1" checked> Update jika judul/nama sama
					</label>
					<button type="submit" class="sp-btn sp-btn-primary sp-btn-sm">Import Excel</button>
				</form>
			</div>
		<?php endif; ?>

		<div class="sp-dt-toolbar">
			<div class="sp-dt-filters">
				<div class="sp-dt-search">
					<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
					<input type="search" id="spDtSearch" placeholder="Cari data pada modul <?php echo esc_attr( $schema['short'] ); ?>...">
				</div>
				<?php if ( ! empty( $schema['filterField'] ) ) : ?>
					<select id="spDtFilter" class="sp-select sp-select-inline"></select>
				<?php endif; ?>
			</div>
			<div style="display:flex;align-items:center;gap:8px;">
				<label for="spDtPerPage" style="font-size:12.5px;font-weight:600;color:#5A6270;">Tampilkan</label>
				<select id="spDtPerPage" class="sp-select sp-select-inline" style="min-width:80px;">
					<option value="10">10</option>
					<option value="25">25</option>
					<option value="50">50</option>
					<option value="100">100</option>
				</select>
			</div>
		</div>

		<div class="sp-table-scroll">
			<table class="sp-table">
				<thead id="spDtHead"></thead>
				<tbody id="spDtBody"></tbody>
			</table>
		</div>

		<div class="sp-dt-footer" id="spDtFooter">
			<div id="spDtInfo" style="font-size:12.5px;color:#5A6270;font-weight:500;"></div>
			<div id="spDtPagination" class="sp-dt-pagination"></div>
		</div>
	</div>

	<div class="sp-modal-backdrop" id="spCrudModalBackdrop" role="dialog" aria-modal="true" aria-labelledby="spModalTitle">
		<div class="sp-modal">
			<div class="sp-modal-header">
				<h2 id="spModalTitle">Form Data</h2>
				<button type="button" class="sp-modal-close" data-sp-modal-close aria-label="Tutup">
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
				</button>
			</div>
			<form id="spCrudForm">
				<div class="sp-modal-body" id="spModalBody"></div>
				<div class="sp-modal-footer">
					<button type="button" class="sp-btn sp-btn-outline" data-sp-modal-close>Batal</button>
					<button type="submit" class="sp-btn sp-btn-primary" id="spModalSaveBtn">Simpan Data</button>
				</div>
			</form>
		</div>
	</div>

	<script>
		window.SosiologiPortalData = <?php echo wp_json_encode( array( 'module' => $active_mod, 'schema' => $schema, 'rows' => $rows ) ); ?>;
	</script>
	<?php
	sosiologi_render_portal_footer();
}

/**
 * Helper render field media picker di form halaman pengaturan.
 * Mendukung upload Media Library WordPress sekaligus URL gambar / tautan Google Drive
 * (otomatis dikonversi ke https://lh3.googleusercontent.com/d/{ID}).
 */
function sosiologi_render_media_picker_field( $label, $name_id, $id_val, $fallback_url = '', $media_type = 'image', $name_url = '', $url_val = '', $is_full = false ) {
	$custom_url  = '' !== trim( (string) $url_val ) ? sosiologi_normalize_image_url( $url_val ) : '';
	$prev_url    = sosiologi_resolve_image_url( $id_val, $fallback_url, $custom_url );
	$dom_id      = 'sp_' . preg_replace( '/[^a-z0-9_]/i', '_', $name_id );
	$url_dom_id  = '' !== $name_url ? ( $dom_id . '_url' ) : '';
	$warn_dom_id = $dom_id . '_warn';
	$is_pdf      = ( 'application/pdf' === $media_type );
	$prev_is_pdf = $is_pdf || ( '' === $media_type && $prev_url && preg_match( '/\.pdf(\?|$)/i', $prev_url ) );
	$field_cls   = 'sp-field' . ( $is_full ? ' is-full' : '' );
	?>
	<div class="<?php echo esc_attr( $field_cls ); ?>">
		<label><?php echo esc_html( $label ); ?></label>
		<div class="sp-media-box">
			<div class="sp-media-preview" id="<?php echo esc_attr( $dom_id . '_prev' ); ?>">
				<?php if ( $prev_url && ! $prev_is_pdf ) : ?>
					<img src="<?php echo esc_url( $prev_url ); ?>" alt="Preview" referrerpolicy="no-referrer">
				<?php elseif ( $id_val || $prev_url ) : ?>
					<span>PDF Dipilih</span>
				<?php else : ?>
					<span>Kosong</span>
				<?php endif; ?>
			</div>
			<div class="sp-media-controls">
				<input type="hidden" id="<?php echo esc_attr( $dom_id ); ?>" name="<?php echo esc_attr( $name_id ); ?>" value="<?php echo esc_attr( (int) $id_val ); ?>">
				<?php if ( '' !== $name_url ) : ?>
					<input
						type="text"
						class="sp-input sp-drive-url-input"
						id="<?php echo esc_attr( $url_dom_id ); ?>"
						name="<?php echo esc_attr( $name_url ); ?>"
						value="<?php echo esc_attr( $custom_url ); ?>"
						placeholder="Tempel URL gambar atau link Google Drive (https://drive.google.com/file/d/...)"
						data-sp-image-url
						data-target-id="<?php echo esc_attr( $dom_id ); ?>"
						data-preview-id="<?php echo esc_attr( $dom_id . '_prev' ); ?>"
						data-warn-id="<?php echo esc_attr( $warn_dom_id ); ?>"
					>
				<?php endif; ?>
				<div style="display:flex;gap:6px;flex-wrap:wrap;">
					<button
						type="button"
						class="sp-btn sp-btn-outline sp-btn-sm"
						data-sp-media-picker
						data-target-id="<?php echo esc_attr( $dom_id ); ?>"
						<?php if ( '' !== $url_dom_id ) : ?>data-target-url="<?php echo esc_attr( $url_dom_id ); ?>"<?php endif; ?>
						data-preview-id="<?php echo esc_attr( $dom_id . '_prev' ); ?>"
						data-warn-id="<?php echo esc_attr( $warn_dom_id ); ?>"
						data-media-type="<?php echo esc_attr( $media_type ); ?>"
					>Pilih Media</button>
					<button
						type="button"
						class="sp-btn sp-btn-outline sp-btn-sm"
						data-sp-media-clear
						data-target-id="<?php echo esc_attr( $dom_id ); ?>"
						<?php if ( '' !== $url_dom_id ) : ?>data-target-url="<?php echo esc_attr( $url_dom_id ); ?>"<?php endif; ?>
						data-preview-id="<?php echo esc_attr( $dom_id . '_prev' ); ?>"
						data-warn-id="<?php echo esc_attr( $warn_dom_id ); ?>"
					>Reset Default</button>
				</div>
				<?php if ( '' !== $name_url ) : ?>
					<div class="sp-drive-warn" id="<?php echo esc_attr( $warn_dom_id ); ?>" style="display:none;"></div>
					<div class="sp-drive-note">
						<strong>Tips Google Drive:</strong> Selain upload Media Library, Anda bisa menempelkan link file gambar Google Drive (otomatis dikonversi ke <code>https://lh3.googleusercontent.com/d/{ID}</code>). <strong>Wajib:</strong> Atur izin berbagi file di Google Drive ke <em>Siapa saja yang memiliki link &rarr; Pengakses lihat (Viewer)</em> agar gambar tampil di website.
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php
}

/**
 * Halaman 3: Pengaturan Situs, Logo, Hero Beranda, Video Hero & Statistik.
 */
function sosiologi_render_portal_settings_page() {
	$site       = sosiologi_get_site_settings();
	$hero_video = function_exists( 'sosiologi_get_hero_video' ) ? sosiologi_get_hero_video() : array();
	$nonce      = wp_create_nonce( 'sosiologi_save_site_settings' );

	sosiologi_render_portal_header(
		'portal-sosiologi-settings',
		'Pengaturan Situs, Hero & Statistik',
		'Atur identitas utama website, logo prodi/partner, teks Hero Beranda, 4 kartu statistik unggulan, dan video background hero.'
	);
	?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="sosiologi_save_site_settings">
		<input type="hidden" name="_wpnonce" value="<?php echo esc_attr( $nonce ); ?>">

		<div class="sp-card">
			<div class="sp-card-header"><h2 class="sp-card-title">Identitas Website &amp; Logo</h2></div>
			<div class="sp-card-body">
				<div class="sp-form-grid">
					<div class="sp-field"><label>Nama Situs / Program Studi</label><input class="sp-input" type="text" name="site[site_name]" value="<?php echo esc_attr( $site['site_name'] ); ?>"></div>
					<div class="sp-field"><label>Warna Tema Browser (Hex)</label><input class="sp-input" type="text" name="site[theme_color]" value="<?php echo esc_attr( $site['theme_color'] ); ?>"></div>
					<div class="sp-field is-full"><label>Meta Description SEO</label><textarea class="sp-textarea" rows="2" name="site[meta_description]"><?php echo esc_textarea( $site['meta_description'] ); ?></textarea></div>
					<div class="sp-field is-full"><label>Meta Keywords SEO</label><input class="sp-input" type="text" name="site[meta_keywords]" value="<?php echo esc_attr( $site['meta_keywords'] ); ?>"></div>
					<?php sosiologi_render_media_picker_field( 'Logo Prodi (Header & Footer)', 'site[logo_id]', $site['logo_id'], $site['logo_url'], 'image', 'site[logo_url_custom]', $site['logo_url_custom'] ?? '' ); ?>
					<?php sosiologi_render_media_picker_field( 'Logo Universitas (Footer Partner)', 'site[untad_logo_id]', $site['untad_logo_id'], $site['untad_logo_url'], 'image', 'site[untad_logo_url_custom]', $site['untad_logo_url_custom'] ?? '' ); ?>
					<?php sosiologi_render_media_picker_field( 'Logo Kampus Berdampak / Partner', 'site[partner_logo_id]', $site['partner_logo_id'], $site['partner_logo_url'], 'image', 'site[partner_logo_url_custom]', $site['partner_logo_url_custom'] ?? '' ); ?>
					<?php sosiologi_render_media_picker_field( 'Favicon (Ikon Tab Browser — 512×512 PNG/ICO)', 'site[favicon_id]', $site['favicon_id'], $site['favicon_url'], 'image', 'site[favicon_url_custom]', $site['favicon_url_custom'] ?? '' ); ?>
				</div>
			</div>
		</div>

		<div class="sp-card">
			<div class="sp-card-header"><h2 class="sp-card-title">Hero Beranda &amp; Tombol CTA</h2></div>
			<div class="sp-card-body">
				<div class="sp-form-grid">
					<div class="sp-field"><label>Eyebrow Hero</label><input class="sp-input" type="text" name="site[hero_eyebrow]" value="<?php echo esc_attr( $site['hero_eyebrow'] ); ?>"></div>
					<div class="sp-field"><label>Headline Baris 1</label><input class="sp-input" type="text" name="site[hero_headline_1]" value="<?php echo esc_attr( $site['hero_headline_1'] ); ?>"></div>
					<div class="sp-field"><label>Headline Baris 2 (Emas)</label><input class="sp-input" type="text" name="site[hero_headline_2]" value="<?php echo esc_attr( $site['hero_headline_2'] ); ?>"></div>
					<div class="sp-field is-full"><label>Paragraf Pengantar Hero</label><textarea class="sp-textarea" rows="2" name="site[hero_lead]"><?php echo esc_textarea( $site['hero_lead'] ); ?></textarea></div>
					<div class="sp-field"><label>Teks Tombol Utama</label><input class="sp-input" type="text" name="site[hero_cta1_label]" value="<?php echo esc_attr( $site['hero_cta1_label'] ); ?>"></div>
					<div class="sp-field"><label>URL Tombol Utama</label><input class="sp-input" type="text" name="site[hero_cta1_url]" value="<?php echo esc_attr( $site['hero_cta1_url'] ); ?>"></div>
					<div class="sp-field"><label>Teks Tombol Sekunder</label><input class="sp-input" type="text" name="site[hero_cta2_label]" value="<?php echo esc_attr( $site['hero_cta2_label'] ); ?>"></div>
					<div class="sp-field"><label>URL Tombol Sekunder</label><input class="sp-input" type="text" name="site[hero_cta2_url]" value="<?php echo esc_attr( $site['hero_cta2_url'] ); ?>"></div>
				</div>

				<hr style="margin:20px 0;border:none;border-top:1px solid #E5E7EB;">
				<h3 style="margin:0 0 12px 0;font-size:15px;">Video Background Hero Beranda</h3>
				<div class="sp-form-grid">
					<div class="sp-field">
						<label>Sumber Video Hero</label>
						<?php $vid_type = isset( $hero_video['source_type'] ) ? $hero_video['source_type'] : 'default'; ?>
						<select class="sp-select" name="hero_video[source_type]">
							<option value="default" <?php selected( $vid_type, 'default' ); ?>>Video Bawaan Tema</option>
							<option value="media" <?php selected( $vid_type, 'media' ); ?>>Upload Video Media Library</option>
							<option value="youtube" <?php selected( $vid_type, 'youtube' ); ?>>YouTube URL</option>
							<option value="external" <?php selected( $vid_type, 'external' ); ?>>Link MP4 / Google Drive</option>
						</select>
					</div>
					<div class="sp-field"><label>URL YouTube / Link Eksternal</label><input class="sp-input" type="url" name="hero_video[external_url]" value="<?php echo esc_attr( isset( $hero_video['external_url'] ) ? $hero_video['external_url'] : '' ); ?>"></div>
					<?php sosiologi_render_media_picker_field( 'File Video MP4 Lokal', 'hero_video[media_id]', isset( $hero_video['media_id'] ) ? $hero_video['media_id'] : 0, '', 'video' ); ?>
				</div>
			</div>
		</div>

		<div class="sp-card">
			<div class="sp-card-header"><h2 class="sp-card-title">4 Kartu Statistik Unggulan Beranda</h2></div>
			<div class="sp-card-body" data-sp-repeater data-target-json="spHomeStatsJson" data-fields='[{"key":"value","label":"Angka / Nilai"},{"key":"label","label":"Judul Statistik"},{"key":"icon","label":"Ikon (graduation/users/book/check)"}]'>
				<input type="hidden" id="spHomeStatsJson" name="site[home_stats_json]" value="<?php echo esc_attr( wp_json_encode( $site['home_stats'] ) ); ?>">
				<div class="sp-repeater-list" data-sp-repeater-list></div>
				<button type="button" class="sp-btn sp-btn-outline" style="margin-top:12px;" data-sp-repeater-add>+ Tambah Kartu Statistik</button>
			</div>
		</div>

		<button type="submit" class="sp-btn sp-btn-primary">Simpan Pengaturan Situs &amp; Hero</button>
	</form>
	<?php
	sosiologi_render_portal_footer();
}

/**
 * Halaman 4: Header & Menu Builder.
 */
function sosiologi_render_portal_header_menu_page() {
	$header = sosiologi_get_header_settings();
	$menu   = sosiologi_get_nav_menu_items();
	$nonce  = wp_create_nonce( 'sosiologi_save_header_menu' );

	sosiologi_render_portal_header(
		'portal-sosiologi-header-menu',
		'Pengaturan Header & Menu Navigasi',
		'Atur tampilan navbar glassmorphism, breadcrumb hero sub-halaman, dan susun menu utama + sub-menu dropdown secara visual.'
	);
	?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="sosiologi_save_header_menu">
		<input type="hidden" name="_wpnonce" value="<?php echo esc_attr( $nonce ); ?>">

		<div class="sp-card">
			<div class="sp-card-header"><h2 class="sp-card-title">Konfigurasi Header &amp; Navbar</h2></div>
			<div class="sp-card-body">
				<div class="sp-form-grid">
					<div class="sp-field"><label>Teks Title Logo Navbar</label><input class="sp-input" type="text" name="header[logo_title]" value="<?php echo esc_attr( $header['logo_title'] ); ?>"></div>
					<div class="sp-field"><label>Alt Text Gambar Logo</label><input class="sp-input" type="text" name="header[logo_alt]" value="<?php echo esc_attr( $header['logo_alt'] ); ?>"></div>
					<div class="sp-field" style="flex-direction:row;align-items:center;gap:16px;flex-wrap:wrap;grid-column:1 / -1;">
						<label><input type="checkbox" name="header[show_home_icon]" value="1" <?php checked( (int) $header['show_home_icon'], 1 ); ?>> Tampilkan Ikon Beranda di Navbar</label>
						<label><input type="checkbox" name="header[show_breadcrumb]" value="1" <?php checked( (int) $header['show_breadcrumb'], 1 ); ?>> Tampilkan Breadcrumb di Hero Sub-Halaman</label>
						<label><input type="checkbox" name="header[sticky_navbar]" value="1" <?php checked( (int) $header['sticky_navbar'], 1 ); ?>> Aktifkan Sticky Navbar Saat Scroll</label>
					</div>
				</div>
			</div>
		</div>

		<div class="sp-card">
			<div class="sp-card-header">
				<div>
					<h2 class="sp-card-title">Pengaturan Menu Navigasi (Desktop &amp; Mobile)</h2>
					<p class="sp-card-subtitle">Dukung tautan langsung, dropdown biasa, dan dropdown berkelompok seperti menu Fasilitas (Laboratorium / Jurnal).</p>
				</div>
				<button type="button" class="sp-btn sp-btn-gold" id="spAddMenuTopBtn">+ Tambah Menu Utama</button>
			</div>
			<div class="sp-card-body">
				<textarea id="spMenuJsonInput" name="menu_items_json" style="display:none;"><?php echo esc_textarea( wp_json_encode( $menu ) ); ?></textarea>
				<div class="sp-repeater-list" id="spMenuEditorContainer"></div>
			</div>
		</div>

		<button type="submit" class="sp-btn sp-btn-primary">Simpan Header &amp; Struktur Menu</button>
	</form>
	<?php
	sosiologi_render_portal_footer();
}

/**
 * Halaman 5: Footer & Pengaturan Kontak.
 */
function sosiologi_render_portal_footer_contact_page() {
	$contact = sosiologi_get_contact_settings();
	$footer  = sosiologi_get_footer_settings();
	$nonce   = wp_create_nonce( 'sosiologi_save_footer_contact' );

	sosiologi_render_portal_header(
		'portal-sosiologi-footer-contact',
		'Pengaturan Footer, Kontak & Lokasi Peta',
		'Kelola alamat resmi, WhatsApp, media sosial, Google Maps embed, tautan cepat footer, copyright, dan formulir halaman Kontak.'
	);
	?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="sosiologi_save_footer_contact">
		<input type="hidden" name="_wpnonce" value="<?php echo esc_attr( $nonce ); ?>">

		<div class="sp-card">
			<div class="sp-card-header"><h2 class="sp-card-title">Informasi Kontak &amp; Peta Lokasi</h2></div>
			<div class="sp-card-body">
				<div class="sp-form-grid">
					<div class="sp-field is-full"><label>Alamat Lengkap</label><input class="sp-input" type="text" name="contact[address]" value="<?php echo esc_attr( $contact['address'] ); ?>"></div>
					<div class="sp-field"><label>Email Publik</label><input class="sp-input" type="email" name="contact[email]" value="<?php echo esc_attr( $contact['email'] ); ?>"></div>
					<div class="sp-field"><label>Email Penerima Form Kontak</label><input class="sp-input" type="email" name="contact[recipient_email]" value="<?php echo esc_attr( $contact['recipient_email'] ); ?>"></div>
					<div class="sp-field"><label>Label WhatsApp (tampilan)</label><input class="sp-input" type="text" name="contact[whatsapp_label]" value="<?php echo esc_attr( $contact['whatsapp_label'] ); ?>"></div>
					<div class="sp-field"><label>Nomor WhatsApp (format 628...)</label><input class="sp-input" type="text" name="contact[whatsapp_number]" inputmode="numeric" pattern="[0-9]*" data-sp-numeric-only="1" placeholder="Hanya angka (contoh: 6281234567890)" value="<?php echo esc_attr( $contact['whatsapp_number'] ); ?>"></div>
					<div class="sp-field"><label>Jam Layanan</label><input class="sp-input" type="text" name="contact[service_hours]" value="<?php echo esc_attr( $contact['service_hours'] ); ?>"></div>
					<div class="sp-field"><label>URL Instagram</label><input class="sp-input" type="url" name="contact[instagram_url]" value="<?php echo esc_attr( $contact['instagram_url'] ); ?>"></div>
					<div class="sp-field"><label>URL Facebook</label><input class="sp-input" type="url" name="contact[facebook_url]" value="<?php echo esc_attr( $contact['facebook_url'] ); ?>"></div>
					<div class="sp-field"><label>URL YouTube (opsional)</label><input class="sp-input" type="url" name="contact[youtube_url]" value="<?php echo esc_attr( $contact['youtube_url'] ); ?>"></div>
					<div class="sp-field is-full"><label>URL Google Maps Embed (src iframe)</label><input class="sp-input" type="url" name="contact[map_embed_url]" value="<?php echo esc_attr( $contact['map_embed_url'] ); ?>"></div>
					<div class="sp-field is-full"><label>URL Google Maps Direct Link (Buka di Maps)</label><input class="sp-input" type="url" name="contact[map_link_url]" value="<?php echo esc_attr( $contact['map_link_url'] ); ?>"></div>
					<div class="sp-field"><label>Judul Form Kontak</label><input class="sp-input" type="text" name="contact[form_title]" value="<?php echo esc_attr( $contact['form_title'] ); ?>"></div>
					<div class="sp-field"><label>Keterangan Form Kontak</label><input class="sp-input" type="text" name="contact[form_intro]" value="<?php echo esc_attr( $contact['form_intro'] ); ?>"></div>
				</div>
			</div>
		</div>

		<div class="sp-card">
			<div class="sp-card-header"><h2 class="sp-card-title">Pengaturan Tampilan Footer</h2></div>
			<div class="sp-card-body">
				<div class="sp-form-grid">
					<div class="sp-field is-full"><label>Tagline Prodi di Footer</label><textarea class="sp-textarea" rows="2" name="footer[tagline]"><?php echo esc_textarea( $footer['tagline'] ); ?></textarea></div>
					<div class="sp-field"><label>Judul Modal Peta</label><input class="sp-input" type="text" name="footer[map_modal_title]" value="<?php echo esc_attr( $footer['map_modal_title'] ); ?>"></div>
					<div class="sp-field"><label>Subjudul Modal Peta</label><input class="sp-input" type="text" name="footer[map_modal_subtitle]" value="<?php echo esc_attr( $footer['map_modal_subtitle'] ); ?>"></div>
					<div class="sp-field"><label>Teks Copyright</label><input class="sp-input" type="text" name="footer[copyright_text]" value="<?php echo esc_attr( $footer['copyright_text'] ); ?>"></div>
					<div class="sp-field"><label>Catatan Kanan Copyright</label><input class="sp-input" type="text" name="footer[right_note]" value="<?php echo esc_attr( $footer['right_note'] ); ?>"></div>
					<div class="sp-field is-full" style="flex-direction:row;gap:18px;flex-wrap:wrap;">
						<label><input type="checkbox" name="footer[show_partner_box]" value="1" <?php checked( (int) $footer['show_partner_box'], 1 ); ?>> Tampilkan Box Logo Untad &amp; Partner</label>
						<label><input type="checkbox" name="footer[show_stats]" value="1" <?php checked( (int) $footer['show_stats'], 1 ); ?>> Tampilkan Bar Statistik Pengunjung</label>
						<label><input type="checkbox" name="footer[show_map]" value="1" <?php checked( (int) $footer['show_map'], 1 ); ?>> Tampilkan Peta Lokasi Footer</label>
						<label><input type="checkbox" name="footer[show_whatsapp_btn]" value="1" <?php checked( (int) $footer['show_whatsapp_btn'], 1 ); ?>> Tampilkan Tombol Floating WhatsApp</label>
					</div>
				</div>

				<hr style="margin:20px 0;border:none;border-top:1px solid #E5E7EB;">
				<div data-sp-repeater data-target-json="spQuickLinksJson" data-fields='[{"key":"label","label":"Label Tautan"},{"key":"url","label":"URL (/halaman/ atau https://)"}]'>
					<h3 style="margin:0 0 10px 0;font-size:15px;">Tautan Cepat Footer (opsional)</h3>
					<input type="hidden" id="spQuickLinksJson" name="footer[quick_links_json]" value="<?php echo esc_attr( wp_json_encode( $footer['quick_links'] ) ); ?>">
					<div class="sp-repeater-list" data-sp-repeater-list></div>
					<button type="button" class="sp-btn sp-btn-outline" style="margin-top:10px;" data-sp-repeater-add>+ Tambah Tautan Cepat</button>
				</div>
			</div>
		</div>

		<button type="submit" class="sp-btn sp-btn-primary">Simpan Footer &amp; Kontak</button>
	</form>
	<?php
	sosiologi_render_portal_footer();
}

/**
 * Halaman 6: Manajemen Laman (Sinkronisasi WP Pages + Konten Visi Misi, Kurikulum, CPL, Sejarah, Struktur, Fasilitas, Lab, Pendaftaran TA).
 */
function sosiologi_render_portal_pages_page() {
	$pages_cfg = sosiologi_get_registered_theme_pages();
	$content   = sosiologi_get_page_content();
	$visi_misi = function_exists( 'sosiologi_get_visi_misi' ) ? sosiologi_get_visi_misi() : array();
	$kurikulum  = function_exists( 'sosiologi_get_kurikulum' ) ? sosiologi_get_kurikulum() : array();
	$cpl        = function_exists( 'sosiologi_get_cpl' ) ? sosiologi_get_cpl() : array();
	$akreditasi = function_exists( 'sosiologi_get_akreditasi' ) ? sosiologi_get_akreditasi() : array();
	$nonce      = wp_create_nonce( 'sosiologi_save_pages_content' );

	sosiologi_render_portal_header(
		'portal-sosiologi-pages',
		'Manajemen Laman & Konten Statis',
		'Sinkronkan seluruh laman WordPress beserta template-nya, serta ubah isi Visi Misi, CPL PDF, Akreditasi, Sejarah, Struktur Organisasi, Fasilitas, dan Lab.'
	);
	?>
	<div class="sp-card">
		<div class="sp-card-header">
			<div>
				<h2 class="sp-card-title">Status &amp; Sinkronisasi Laman WordPress</h2>
				<p class="sp-card-subtitle">Memastikan seluruh <?php echo esc_html( count( $pages_cfg ) ); ?> slug laman tema sudah terpasang, terbit, dan terhubung dengan file PHP template yang benar.</p>
			</div>
			<button type="button" class="sp-btn sp-btn-gold" id="spSyncPagesBtn">Sinkronkan Semua Laman Sekarang</button>
		</div>
		<div class="sp-table-scroll">
			<table class="sp-table">
				<thead>
					<tr>
						<th>Nama Laman</th>
						<th>Slug URL</th>
						<th>Template PHP</th>
						<th>Status di WordPress</th>
						<th style="text-align:right;">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $pages_cfg as $info ) : ?>
						<?php $pg = get_page_by_path( $info['slug'] ); ?>
						<tr>
							<td><strong><?php echo esc_html( $info['title'] ); ?></strong><br><span style="font-size:11.5px;color:#5A6270;"><?php echo esc_html( $info['desc'] ); ?></span></td>
							<td><code>/<?php echo esc_html( $info['slug'] ); ?>/</code></td>
							<td><code><?php echo esc_html( $info['template'] ); ?></code></td>
							<td>
								<?php if ( $pg && 'publish' === $pg->post_status ) : ?>
									<span class="sp-badge sp-badge-success">Aktif (ID #<?php echo esc_html( $pg->ID ); ?>)</span>
								<?php else : ?>
									<span class="sp-badge sp-badge-warning">Belum Ada / Draft</span>
								<?php endif; ?>
							</td>
							<td style="text-align:right;">
								<?php if ( $pg ) : ?>
									<a class="sp-btn sp-btn-outline sp-btn-sm" href="<?php echo esc_url( get_permalink( $pg->ID ) ); ?>" target="_blank">Lihat</a>
									<a class="sp-btn sp-btn-outline sp-btn-sm" href="<?php echo esc_url( get_edit_post_link( $pg->ID ) ); ?>">Edit WP</a>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="sosiologi_save_pages_content">
		<input type="hidden" name="_wpnonce" value="<?php echo esc_attr( $nonce ); ?>">

		<!-- Visi Misi & PDF Dokumen Akademik -->
		<div class="sp-card">
			<div class="sp-card-header"><h2 class="sp-card-title">Visi &amp; Misi, Kurikulum PDF, dan CPL PDF</h2></div>
			<div class="sp-card-body">
				<div class="sp-form-grid">
					<div class="sp-field"><label>Judul Seksi Visi</label><input class="sp-input" type="text" name="visi_misi[visi_title]" value="<?php echo esc_attr( isset( $visi_misi['visi_title'] ) ? $visi_misi['visi_title'] : 'Visi' ); ?>"></div>
					<div class="sp-field"><label>Judul Seksi Misi</label><input class="sp-input" type="text" name="visi_misi[misi_title]" value="<?php echo esc_attr( isset( $visi_misi['misi_title'] ) ? $visi_misi['misi_title'] : 'Misi' ); ?>"></div>
					<div class="sp-field is-full"><label>Teks Visi</label><textarea class="sp-textarea" rows="3" name="visi_misi[visi_text]"><?php echo esc_textarea( isset( $visi_misi['visi_text'] ) ? $visi_misi['visi_text'] : '' ); ?></textarea></div>
				</div>
				<div style="margin-top:12px;" data-sp-repeater data-target-json="spMisiItemsJson" data-fields='[{"key":"_value","label":"Poin Misi"}]'>
					<input type="hidden" id="spMisiItemsJson" name="visi_misi[misi_items_json]" value="<?php echo esc_attr( wp_json_encode( isset( $visi_misi['misi_items'] ) ? $visi_misi['misi_items'] : array() ) ); ?>">
					<div class="sp-repeater-list" data-sp-repeater-list></div>
					<button type="button" class="sp-btn sp-btn-outline sp-btn-sm" style="margin-top:8px;" data-sp-repeater-add>+ Tambah Poin Misi</button>
				</div>

				<hr style="margin:20px 0;border:none;border-top:1px solid #E5E7EB;">
				<div class="sp-subpanel" style="margin-bottom:14px;display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;">
					<div>
						<strong style="color:#6D161F;font-size:14px;display:block;margin-bottom:2px;">Dokumen Kurikulum (Multi-Kurikulum Terurut)</strong>
						<span style="font-size:12.5px;color:#5A6270;">Laman Kurikulum kini mendukung banyak dokumen (Berlaku &amp; Arsip) terurut otomatis dengan kurikulum yang berlaku di urutan paling atas.</span>
					</div>
					<a class="sp-btn sp-btn-primary sp-btn-sm" href="<?php echo esc_url( admin_url( 'admin.php?page=portal-sosiologi-data&module=kurikulum' ) ); ?>">Kelola Daftar Kurikulum &rarr;</a>
				</div>
				<div class="sp-subpanel" style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;">
					<div>
						<strong style="color:#6D161F;font-size:14px;display:block;margin-bottom:2px;">Capaian Pembelajaran Lulusan (DataTable CPL)</strong>
						<span style="font-size:12.5px;color:#5A6270;">Kelola daftar Kode CPL dan Rumusan Capaian Pembelajaran (CRUD &amp; Import/Export Excel) yang tampil pada DataTable laman CPL.</span>
					</div>
					<a class="sp-btn sp-btn-primary sp-btn-sm" href="<?php echo esc_url( admin_url( 'admin.php?page=portal-sosiologi-data&module=cpl' ) ); ?>">Kelola Data CPL &rarr;</a>
				</div>
			</div>
		</div>

		<!-- Akreditasi Program Studi -->
		<div class="sp-card">
			<div class="sp-card-header">
				<div>
					<h2 class="sp-card-title">Akreditasi Program Studi</h2>
					<p class="sp-card-subtitle">Kelola No. SK Akreditasi (dapat disalin pengunjung), Peringkat, Lembaga Akreditasi, Masa Berlaku, dan File Sertifikat (PDF/Gambar).</p>
				</div>
				<a class="sp-btn sp-btn-outline sp-btn-sm" href="<?php echo esc_url( home_url( '/akreditasi/' ) ); ?>" target="_blank" rel="noopener">Lihat Laman Akreditasi &nearr;</a>
			</div>
			<div class="sp-card-body">
				<div class="sp-form-grid">
					<div class="sp-field"><label>Judul Dokumen Akreditasi</label><input class="sp-input" type="text" name="akreditasi[judul]" value="<?php echo esc_attr( isset( $akreditasi['judul'] ) ? $akreditasi['judul'] : '' ); ?>"></div>
					<div class="sp-field"><label>No. SK Akreditasi (Bisa Disalin)</label><input class="sp-input" type="text" name="akreditasi[no_sk]" placeholder="Contoh: 1234/SK/BAN-PT/Ak/S/VIII/2024" value="<?php echo esc_attr( isset( $akreditasi['no_sk'] ) ? $akreditasi['no_sk'] : '' ); ?>"></div>
					<div class="sp-field"><label>Akreditasi (Peringkat)</label><input class="sp-input" type="text" name="akreditasi[peringkat]" placeholder="Contoh: Unggul / Baik Sekali / B" value="<?php echo esc_attr( isset( $akreditasi['peringkat'] ) ? $akreditasi['peringkat'] : '' ); ?>"></div>
					<div class="sp-field"><label>Lembaga Akreditasi</label><input class="sp-input" type="text" name="akreditasi[lembaga]" placeholder="Contoh: BAN-PT" value="<?php echo esc_attr( isset( $akreditasi['lembaga'] ) ? $akreditasi['lembaga'] : '' ); ?>"></div>
					<div class="sp-field"><label>Berlaku Hingga</label><input class="sp-input" type="text" name="akreditasi[berlaku_hingga]" placeholder="Contoh: 25 Agustus 2029 atau 2029-08-25" value="<?php echo esc_attr( isset( $akreditasi['berlaku_hingga'] ) ? $akreditasi['berlaku_hingga'] : '' ); ?>"></div>
					<div class="sp-field is-full"><label>Deskripsi Singkat</label><textarea class="sp-textarea" rows="2" name="akreditasi[deskripsi]"><?php echo esc_textarea( isset( $akreditasi['deskripsi'] ) ? $akreditasi['deskripsi'] : '' ); ?></textarea></div>
					<?php sosiologi_render_media_picker_field( 'File Sertifikat Akreditasi (PDF / Gambar / Link Google Drive)', 'akreditasi[attachment_id]', isset( $akreditasi['attachment_id'] ) ? (int) $akreditasi['attachment_id'] : 0, isset( $akreditasi['url'] ) ? $akreditasi['url'] : '', '', 'akreditasi[file_url]', isset( $akreditasi['file_url'] ) ? $akreditasi['file_url'] : '', true ); ?>
				</div>
			</div>
		</div>

		<!-- Sejarah & Struktur Organisasi -->
		<div class="sp-card">
			<div class="sp-card-header"><h2 class="sp-card-title">Laman Sejarah &amp; Struktur Organisasi</h2></div>
			<div class="sp-card-body">
				<div class="sp-form-grid">
					<div class="sp-field"><label>Badge Sejarah</label><input class="sp-input" type="text" name="pages[sejarah][badge]" value="<?php echo esc_attr( $content['sejarah']['badge'] ); ?>"></div>
					<div class="sp-field"><label>Judul Sejarah</label><input class="sp-input" type="text" name="pages[sejarah][title]" value="<?php echo esc_attr( $content['sejarah']['title'] ); ?>"></div>
				</div>
				<div style="margin-top:12px;" data-sp-repeater data-target-json="spSejarahParaJson" data-fields='[{"key":"_value","label":"Paragraf Sejarah","type":"textarea"}]'>
					<input type="hidden" id="spSejarahParaJson" name="pages[sejarah][paragraphs_json]" value="<?php echo esc_attr( wp_json_encode( $content['sejarah']['paragraphs'] ) ); ?>">
					<div class="sp-repeater-list" data-sp-repeater-list></div>
					<button type="button" class="sp-btn sp-btn-outline sp-btn-sm" style="margin-top:8px;" data-sp-repeater-add>+ Tambah Paragraf Sejarah</button>
				</div>

				<hr style="margin:20px 0;border:none;border-top:1px solid #E5E7EB;">
				<div class="sp-form-grid">
					<div class="sp-field"><label>Judul Struktur Organisasi</label><input class="sp-input" type="text" name="pages[struktur_organisasi][title]" value="<?php echo esc_attr( $content['struktur_organisasi']['title'] ); ?>"></div>
					<div class="sp-field"><label>Caption Diagram</label><input class="sp-input" type="text" name="pages[struktur_organisasi][caption]" value="<?php echo esc_attr( $content['struktur_organisasi']['caption'] ); ?>"></div>
					<div class="sp-field is-full"><label>Deskripsi Singkat</label><input class="sp-input" type="text" name="pages[struktur_organisasi][description]" value="<?php echo esc_attr( $content['struktur_organisasi']['description'] ); ?>"></div>
					<?php sosiologi_render_media_picker_field( 'Gambar Diagram Struktur Organisasi (Upload atau Link Google Drive)', 'pages[struktur_organisasi][image_id]', $content['struktur_organisasi']['image_id'], $content['struktur_organisasi']['image_url'], 'image', 'pages[struktur_organisasi][image_url]', $content['struktur_organisasi']['image_url'], true ); ?>
				</div>
				<div style="margin-top:12px;" data-sp-repeater data-target-json="spOrgCardsJson" data-fields='[{"key":"title","label":"Judul Kartu Info"},{"key":"desc","label":"Deskripsi","type":"textarea"}]'>
					<input type="hidden" id="spOrgCardsJson" name="pages[struktur_organisasi][info_cards_json]" value="<?php echo esc_attr( wp_json_encode( $content['struktur_organisasi']['info_cards'] ) ); ?>">
					<div class="sp-repeater-list" data-sp-repeater-list></div>
					<button type="button" class="sp-btn sp-btn-outline sp-btn-sm" style="margin-top:8px;" data-sp-repeater-add>+ Tambah Kartu Info Struktur</button>
				</div>
			</div>
		</div>

		<!-- Fasilitas & Lab -->
		<?php
		$lab_sections = array(
			'fasilitas'              => 'Laman Ringkasan Fasilitas',
			'lab_sumber_belajar'     => 'Laman Lab Sumber Belajar',
			'lab_media_pembelajaran' => 'Laman Lab Media Pembelajaran',
		);
		foreach ( $lab_sections as $sec_key => $sec_label ) :
			$sec = $content[ $sec_key ];
		?>
		<div class="sp-card">
			<div class="sp-card-header"><h2 class="sp-card-title"><?php echo esc_html( $sec_label ); ?></h2></div>
			<div class="sp-card-body">
				<div class="sp-form-grid">
					<div class="sp-field"><label>Badge</label><input class="sp-input" type="text" name="pages[<?php echo esc_attr( $sec_key ); ?>][badge]" value="<?php echo esc_attr( $sec['badge'] ); ?>"></div>
					<div class="sp-field"><label>Judul Utama</label><input class="sp-input" type="text" name="pages[<?php echo esc_attr( $sec_key ); ?>][title]" value="<?php echo esc_attr( $sec['title'] ); ?>"></div>
					<div class="sp-field is-full"><label>Subjudul</label><input class="sp-input" type="text" name="pages[<?php echo esc_attr( $sec_key ); ?>][subtitle]" value="<?php echo esc_attr( $sec['subtitle'] ); ?>"></div>
					<?php if ( isset( $sec['cta_title'] ) ) : ?>
						<div class="sp-field"><label>Judul CTA</label><input class="sp-input" type="text" name="pages[<?php echo esc_attr( $sec_key ); ?>][cta_title]" value="<?php echo esc_attr( $sec['cta_title'] ); ?>"></div>
						<div class="sp-field"><label>Deskripsi CTA</label><input class="sp-input" type="text" name="pages[<?php echo esc_attr( $sec_key ); ?>][cta_description]" value="<?php echo esc_attr( $sec['cta_description'] ); ?>"></div>
					<?php endif; ?>
				</div>

				<div style="margin-top:12px;" data-sp-repeater data-target-json="sp_<?php echo esc_attr( $sec_key ); ?>_para" data-fields='[{"key":"_value","label":"Paragraf","type":"textarea"}]'>
					<input type="hidden" id="sp_<?php echo esc_attr( $sec_key ); ?>_para" name="pages[<?php echo esc_attr( $sec_key ); ?>][paragraphs_json]" value="<?php echo esc_attr( wp_json_encode( $sec['paragraphs'] ) ); ?>">
					<div class="sp-repeater-list" data-sp-repeater-list></div>
					<button type="button" class="sp-btn sp-btn-outline sp-btn-sm" style="margin-top:8px;" data-sp-repeater-add>+ Tambah Paragraf</button>
				</div>

				<div style="margin-top:16px;" data-sp-repeater data-target-json="sp_<?php echo esc_attr( $sec_key ); ?>_slides" data-fields='[{"key":"src","label":"URL Gambar Slide (atau Link Google Drive)"},{"key":"thumb","label":"URL Thumbnail (opsional / Link Drive)"},{"key":"alt","label":"Keterangan / Alt"}]'>
					<div class="sp-drive-note" style="margin-bottom:10px;">
						<strong>Galeri Foto &amp; Google Drive:</strong> Kolom <em>URL Gambar Slide</em> dan <em>URL Thumbnail</em> mendukung link gambar Google Drive (otomatis dikonversi ke <code>https://lh3.googleusercontent.com/d/{ID}</code> saat disimpan). <strong>Catatan:</strong> Pastikan file gambar di Google Drive sudah diberi akses <em>Siapa saja yang memiliki link (Pengakses lihat / Viewer)</em>.
					</div>
					<input type="hidden" id="sp_<?php echo esc_attr( $sec_key ); ?>_slides" name="pages[<?php echo esc_attr( $sec_key ); ?>][slides_json]" value="<?php echo esc_attr( wp_json_encode( $sec['slides'] ) ); ?>">
					<div class="sp-repeater-list" data-sp-repeater-list></div>
					<button type="button" class="sp-btn sp-btn-outline sp-btn-sm" style="margin-top:8px;" data-sp-repeater-add>+ Tambah Slide Foto</button>
				</div>

				<?php if ( isset( $sec['features'] ) ) : ?>
					<div style="margin-top:16px;" data-sp-repeater data-target-json="sp_<?php echo esc_attr( $sec_key ); ?>_features" data-fields='[{"key":"title","label":"Judul Fitur Lab"},{"key":"desc","label":"Deskripsi Fitur","type":"textarea"}]'>
						<input type="hidden" id="sp_<?php echo esc_attr( $sec_key ); ?>_features" name="pages[<?php echo esc_attr( $sec_key ); ?>][features_json]" value="<?php echo esc_attr( wp_json_encode( $sec['features'] ) ); ?>">
						<div class="sp-repeater-list" data-sp-repeater-list></div>
						<button type="button" class="sp-btn sp-btn-outline sp-btn-sm" style="margin-top:8px;" data-sp-repeater-add>+ Tambah Kartu Fitur</button>
					</div>
				<?php endif; ?>
			</div>
		</div>
		<?php endforeach; ?>

		<button type="submit" class="sp-btn sp-btn-primary">Simpan Seluruh Konten Laman</button>
	</form>
	<?php
	sosiologi_render_portal_footer();
}

/**
 * Halaman 7: Role & Hak Akses Portal Sosiologi.
 */
function sosiologi_render_portal_roles_page() {
	$catalog = sosiologi_get_capabilities_catalog();
	$matrix  = sosiologi_get_roles_matrix();
	$users   = get_users( array( 'orderby' => 'display_name', 'order' => 'ASC', 'number' => 100 ) );
	$nonce   = wp_create_nonce( 'sosiologi_assign_user_role' );

	sosiologi_render_portal_header(
		'portal-sosiologi-roles',
		'Manajemen Role & Hak Akses Granular',
		'Atur izin per modul untuk setiap role (Admin Portal, Operator Akademik & SDM, Operator Riset & Publikasi, Staf Kontak) dan tetapkan role ke pengguna.'
	);
	?>
	<div class="sp-card">
		<div class="sp-card-header">
			<div>
				<h2 class="sp-card-title">Matriks Capability per Role</h2>
				<p class="sp-card-subtitle">Administrator selalu memiliki seluruh hak akses penuh untuk mencegah terkunci dari sistem.</p>
			</div>
			<button type="button" class="sp-btn sp-btn-primary" id="spSaveRolesBtn">Simpan Matriks Role</button>
		</div>
		<div class="sp-table-scroll">
			<table class="sp-table">
				<thead>
					<tr>
						<th>Hak Akses / Capability</th>
						<?php foreach ( $matrix as $rslug => $rinfo ) : ?>
							<th style="text-align:center;">
								<?php echo esc_html( $rinfo['name'] ); ?>
								<div style="font-size:11px;font-weight:400;opacity:0.85;"><?php echo esc_html( $rinfo['user_count'] ); ?> user</div>
							</th>
						<?php endforeach; ?>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $catalog as $cap_key => $cap_info ) : ?>
						<tr>
							<td>
								<strong><?php echo esc_html( $cap_info['label'] ); ?></strong>
								<div style="font-size:11.5px;color:#5A6270;"><?php echo esc_html( $cap_info['description'] ); ?></div>
							</td>
							<?php foreach ( $matrix as $rslug => $rinfo ) : ?>
								<td style="text-align:center;">
									<label class="sp-switch">
										<input type="checkbox"
											class="sp-role-cap-cb"
											data-role="<?php echo esc_attr( $rslug ); ?>"
											data-cap="<?php echo esc_attr( $cap_key ); ?>"
											<?php checked( ! empty( $rinfo['caps'][ $cap_key ] ) ); ?>
											<?php disabled( ! empty( $rinfo['is_locked'] ) ); ?>>
										<span class="sp-slider"></span>
									</label>
								</td>
							<?php endforeach; ?>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>

	<div class="sp-card">
		<div class="sp-card-header"><h2 class="sp-card-title">Daftar Pengguna &amp; Penetapan Role</h2></div>
		<div class="sp-table-scroll">
			<table class="sp-table">
				<thead>
					<tr>
						<th>Pengguna</th>
						<th>Email</th>
						<th>Role Saat Ini</th>
						<th>Ubah Role</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $users as $u ) : ?>
						<?php $current_role = ! empty( $u->roles ) ? $u->roles[0] : ''; ?>
						<tr>
							<td><strong><?php echo esc_html( $u->display_name ); ?></strong><br><code>@<?php echo esc_html( $u->user_login ); ?></code></td>
							<td><?php echo esc_html( $u->user_email ); ?></td>
							<td><span class="sp-badge sp-badge-maroon"><?php echo esc_html( isset( $matrix[ $current_role ]['name'] ) ? $matrix[ $current_role ]['name'] : $current_role ); ?></span></td>
							<td>
								<?php if ( (int) $u->ID === get_current_user_id() ) : ?>
									<span style="font-size:12px;color:#5A6270;">Akun Anda (aktif)</span>
								<?php else : ?>
									<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:flex;gap:8px;align-items:center;">
										<input type="hidden" name="action" value="sosiologi_assign_user_role">
										<input type="hidden" name="_wpnonce" value="<?php echo esc_attr( $nonce ); ?>">
										<input type="hidden" name="user_id" value="<?php echo esc_attr( $u->ID ); ?>">
										<select name="role" class="sp-select sp-select-inline">
											<?php foreach ( $matrix as $rslug => $rinfo ) : ?>
												<option value="<?php echo esc_attr( $rslug ); ?>" <?php selected( $current_role, $rslug ); ?>><?php echo esc_html( $rinfo['name'] ); ?></option>
											<?php endforeach; ?>
										</select>
										<button type="submit" class="sp-btn sp-btn-outline sp-btn-sm">Terapkan</button>
									</form>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
	<?php
	sosiologi_render_portal_footer();
}

/* ==========================================================================
   AJAX & ADMIN-POST HANDLERS
   ========================================================================== */

/**
 * AJAX Simpan (Tambah / Edit) entri untuk salah satu modul CRUD.
 */
function sosiologi_ajax_portal_save() {
	check_ajax_referer( 'sosiologi_portal_ajax' );

	$module   = isset( $_POST['module'] ) ? sanitize_key( wp_unslash( $_POST['module'] ) ) : '';
	$raw_json = isset( $_POST['item'] ) ? wp_unslash( $_POST['item'] ) : '{}';
	$item     = json_decode( (string) $raw_json, true );
	$modules  = sosiologi_get_portal_data_modules();

	if ( empty( $modules[ $module ] ) || ! is_array( $item ) ) {
		wp_send_json_error( array( 'message' => 'Data atau modul tidak valid.' ), 400 );
	}
	if ( ! sosiologi_user_can_module( $module ) ) {
		wp_send_json_error( array( 'message' => 'Anda tidak memiliki izin mengubah modul ini.' ), 403 );
	}

	$id  = isset( $item['id'] ) ? absint( $item['id'] ) : 0;
	$str = function ( $k, $def = '' ) use ( $item ) {
		return isset( $item[ $k ] ) ? trim( (string) $item[ $k ] ) : $def;
	};

	$assert_valid_image_input = function ( $raw_url ) {
		$raw_url = trim( (string) $raw_url );
		if ( '' !== $raw_url && preg_match( '#/drive/(?:u/\d+/)?folders/#i', $raw_url ) ) {
			wp_send_json_error(
				array(
					'message' => 'Tautan yang dimasukkan adalah folder Google Drive, bukan file gambar. Silakan salin tautan file gambar langsung (akses: Siapa saja yang memiliki link - Pengakses lihat).',
				),
				400
			);
		}
	};

	switch ( $module ) {
		case 'dosen':
			$nama = sanitize_text_field( $str( 'nama' ) );
			if ( '' === $nama ) wp_send_json_error( array( 'message' => 'Nama dosen wajib diisi.' ), 400 );
			$assert_valid_image_input( $str( 'foto_url' ) );
			$pid = $id ? wp_update_post( array( 'ID' => $id, 'post_title' => $nama, 'post_status' => 'publish' ) )
				: wp_insert_post( array( 'post_type' => 'tenaga_pendidik', 'post_title' => $nama, 'post_status' => 'publish' ) );
			if ( is_wp_error( $pid ) ) wp_send_json_error( array( 'message' => $pid->get_error_message() ), 500 );
			$bidang_val = sanitize_text_field( $str( 'bidang_ilmu' ) );
			update_post_meta( $pid, 'bidang_ilmu', $bidang_val );
			update_post_meta( $pid, 'bidang_singkat', $bidang_val );
			update_post_meta( $pid, 'status_dosen', sanitize_text_field( $str( 'status_dosen' ) ) );
			foreach ( array( 'nidn', 'nip', 'no_hp' ) as $nk ) {
				update_post_meta( $pid, $nk, preg_replace( '/[^0-9]/', '', $str( $nk ) ) );
			}
			$status_peg  = sosiologi_sanitize_status_kepegawaian( $str( 'status_kepegawaian', 'PNS' ), $str( 'pangkat_gol' ) );
			$pangkat_val = ( 'Non ASN' === $status_peg ) ? '' : sanitize_text_field( $str( 'pangkat_gol' ) );
			update_post_meta( $pid, 'status_kepegawaian', $status_peg );
			update_post_meta( $pid, 'pangkat_gol', $pangkat_val );
			update_post_meta( $pid, 'email', sanitize_email( $str( 'email' ) ) );
			update_post_meta( $pid, 'urutan', (int) $str( 'urutan', '0' ) );
			$foto_id  = absint( $str( 'foto_id' ) );
			$foto_raw = $str( 'foto_url' );
			if ( '' !== sosiologi_extract_drive_image_id( $foto_raw ) ) {
				$foto_id = 0;
			}
			sosiologi_save_post_image_source( $pid, $foto_id, $foto_raw, 'foto_url' );
			break;

		case 'tendik':
			$nama = sanitize_text_field( $str( 'nama' ) );
			if ( '' === $nama ) wp_send_json_error( array( 'message' => 'Nama staf wajib diisi.' ), 400 );
			$assert_valid_image_input( $str( 'foto_url' ) );
			$pid = $id ? wp_update_post( array( 'ID' => $id, 'post_title' => $nama, 'post_status' => 'publish' ) )
				: wp_insert_post( array( 'post_type' => 'tenaga_kependidikan', 'post_title' => $nama, 'post_status' => 'publish' ) );
			if ( is_wp_error( $pid ) ) wp_send_json_error( array( 'message' => $pid->get_error_message() ), 500 );
			foreach ( array( 'posisi', 'kategori' ) as $mk ) {
				update_post_meta( $pid, $mk, sanitize_text_field( $str( $mk ) ) );
			}
			foreach ( array( 'nip', 'no_hp' ) as $nk ) {
				update_post_meta( $pid, $nk, preg_replace( '/[^0-9]/', '', $str( $nk ) ) );
			}
			$status_peg  = sosiologi_sanitize_status_kepegawaian( $str( 'status_kepegawaian', 'PNS' ), $str( 'pangkat_gol' ) );
			$pangkat_val = ( 'Non ASN' === $status_peg ) ? '' : sanitize_text_field( $str( 'pangkat_gol' ) );
			update_post_meta( $pid, 'status_kepegawaian', $status_peg );
			update_post_meta( $pid, 'pangkat_gol', $pangkat_val );
			update_post_meta( $pid, 'email', sanitize_email( $str( 'email' ) ) );
			update_post_meta( $pid, 'urutan', (int) $str( 'urutan', '0' ) );
			$foto_id  = absint( $str( 'foto_id' ) );
			$foto_raw = $str( 'foto_url' );
			if ( '' !== sosiologi_extract_drive_image_id( $foto_raw ) ) {
				$foto_id = 0;
			}
			sosiologi_save_post_image_source( $pid, $foto_id, $foto_raw, 'foto_url' );
			break;

		case 'penelitian':
			$judul = sanitize_text_field( $str( 'title' ) );
			if ( '' === $judul ) wp_send_json_error( array( 'message' => 'Judul penelitian wajib diisi.' ), 400 );
			$pid = $id ? wp_update_post( array( 'ID' => $id, 'post_title' => $judul, 'post_status' => 'publish' ) )
				: wp_insert_post( array( 'post_type' => 'penelitian', 'post_title' => $judul, 'post_status' => 'publish' ) );
			update_post_meta( $pid, 'nama_tim', sanitize_text_field( $str( 'team' ) ) );
			update_post_meta( $pid, 'tahun', sanitize_text_field( $str( 'year', gmdate( 'Y' ) ) ) );
			update_post_meta( $pid, 'link_dokumen', esc_url_raw( $str( 'link' ) ) );
			break;

		case 'pengabdian':
			$judul = sanitize_text_field( $str( 'judul' ) );
			if ( '' === $judul ) wp_send_json_error( array( 'message' => 'Judul pengabdian wajib diisi.' ), 400 );
			$pid = $id ? wp_update_post( array( 'ID' => $id, 'post_title' => $judul, 'post_status' => 'publish' ) )
				: wp_insert_post( array( 'post_type' => 'pengabdian', 'post_title' => $judul, 'post_status' => 'publish' ) );
			$tgl_ymd = sosiologi_parse_excel_date( $str( 'tanggal' ) );
			update_post_meta( $pid, 'nama', sanitize_text_field( $str( 'nama' ) ) );
			update_post_meta( $pid, 'jenis_pengabdian', sanitize_text_field( $str( 'jenis' ) ) );
			update_post_meta( $pid, 'tanggal_pelaksanaan', $tgl_ymd ? str_replace( '-', '', $tgl_ymd ) : '' );
			update_post_meta( $pid, 'tahun_pelaksanaan', sanitize_text_field( $str( 'tahun', gmdate( 'Y' ) ) ) );
			update_post_meta( $pid, 'lokasi_pelaksanaan', sanitize_text_field( $str( 'lokasi' ) ) );
			update_post_meta( $pid, 'link_dokumen', esc_url_raw( $str( 'link' ) ) );
			break;

		case 'publikasi':
			$judul = sanitize_text_field( $str( 'judul' ) );
			if ( '' === $judul ) wp_send_json_error( array( 'message' => 'Judul publikasi wajib diisi.' ), 400 );
			$pid = $id ? wp_update_post( array( 'ID' => $id, 'post_title' => $judul, 'post_status' => 'publish' ) )
				: wp_insert_post( array( 'post_type' => 'publikasi', 'post_title' => $judul, 'post_status' => 'publish' ) );
			update_post_meta( $pid, 'dosen', sanitize_text_field( $str( 'dosen' ) ) );
			update_post_meta( $pid, 'jenis_penelitian', sanitize_text_field( $str( 'jenis' ) ) );
			update_post_meta( $pid, 'media_publikasi', sanitize_text_field( $str( 'media' ) ) );
			update_post_meta( $pid, 'status_penulis', sanitize_text_field( $str( 'status' ) ) );
			update_post_meta( $pid, 'tahun_terbit', sanitize_text_field( $str( 'tahun', gmdate( 'Y' ) ) ) );
			update_post_meta( $pid, 'link_media', esc_url_raw( $str( 'link_media' ) ) );
			update_post_meta( $pid, 'dokumen', esc_url_raw( $str( 'dokumen' ) ) );
			break;

		case 'buku':
			$judul    = sanitize_text_field( $str( 'judul' ) );
			$sinopsis = sanitize_textarea_field( $str( 'sinopsis' ) );
			if ( '' === $judul ) wp_send_json_error( array( 'message' => 'Judul buku wajib diisi.' ), 400 );
			$assert_valid_image_input( $str( 'cover_url' ) );
			$args = array( 'post_type' => 'buku', 'post_title' => $judul, 'post_excerpt' => $sinopsis, 'post_content' => $sinopsis, 'post_status' => 'publish' );
			if ( $id ) $args['ID'] = $id;
			$pid = $id ? wp_update_post( $args ) : wp_insert_post( $args );
			$penulis = sanitize_text_field( $str( 'nama_penulis' ) );
			update_post_meta( $pid, 'nama_penulis', $penulis );
			update_post_meta( $pid, 'penulis', $penulis );
			update_post_meta( $pid, 'penerbit', sanitize_text_field( $str( 'penerbit' ) ) );
			update_post_meta( $pid, 'tahun_terbit', sanitize_text_field( $str( 'tahun_terbit' ) ) );
			update_post_meta( $pid, 'isbn', sanitize_text_field( $str( 'isbn' ) ) );
			update_post_meta( $pid, 'link_buku', esc_url_raw( $str( 'link_buku' ) ) );
			$cover_id  = absint( $str( 'cover_id' ) );
			$cover_raw = $str( 'cover_url' );
			if ( '' !== sosiologi_extract_drive_image_id( $cover_raw ) ) {
				$cover_id = 0;
			}
			sosiologi_save_post_image_source( $pid, $cover_id, $cover_raw, 'cover_url' );
			break;

		case 'media':
			$judul = sanitize_text_field( $str( 'judul' ) );
			$desk  = sanitize_textarea_field( $str( 'deskripsi' ) );
			if ( '' === $judul ) wp_send_json_error( array( 'message' => 'Judul media wajib diisi.' ), 400 );
			$assert_valid_image_input( $str( 'thumbnail' ) );
			$args = array( 'post_type' => 'media', 'post_title' => $judul, 'post_excerpt' => $desk, 'post_content' => $desk, 'post_status' => 'publish' );
			if ( $id ) $args['ID'] = $id;
			$pid = $id ? wp_update_post( $args ) : wp_insert_post( $args );
			update_post_meta( $pid, 'sumber_media', sanitize_text_field( $str( 'sumber_media' ) ) );
			update_post_meta( $pid, 'link_media', esc_url_raw( $str( 'link_media' ) ) );
			update_post_meta( $pid, 'deskripsi', $desk );
			$thumb_id  = absint( $str( 'thumb_id' ) );
			$thumb_raw = $str( 'thumbnail' );
			if ( '' !== sosiologi_extract_drive_image_id( $thumb_raw ) ) {
				$thumb_id = 0;
			}
			sosiologi_save_post_image_source( $pid, $thumb_id, $thumb_raw, 'thumbnail_url' );
			break;

		case 'panduan_ta':
			$judul = sanitize_text_field( $str( 'title' ) );
			if ( '' === $judul ) wp_send_json_error( array( 'message' => 'Judul panduan wajib diisi.' ), 400 );
			$pid = $id ? wp_update_post( array( 'ID' => $id, 'post_title' => $judul, 'post_status' => 'publish' ) )
				: wp_insert_post( array( 'post_type' => 'panduan_ta', 'post_title' => $judul, 'post_status' => 'publish' ) );
			update_post_meta( $pid, 'deskripsi', sanitize_textarea_field( $str( 'description' ) ) );
			update_post_meta( $pid, 'kategori', sanitize_text_field( $str( 'category', 'Proposal' ) ) );
			update_post_meta( $pid, 'tanggal', sosiologi_parse_excel_date( $str( 'date' ) ) );
			update_post_meta( $pid, 'halaman', (int) $str( 'pages', '0' ) );
			update_post_meta( $pid, 'ukuran', sanitize_text_field( $str( 'size' ) ) );
			update_post_meta( $pid, 'drive_id', sosiologi_extract_drive_id( $str( 'driveId' ) ) );
			update_post_meta( $pid, 'file_id', absint( $str( 'file_id' ) ) );
			update_post_meta( $pid, 'pdf_url', esc_url_raw( $str( 'pdf_url' ) ) );
			break;

		case 'kurikulum':
			$judul = sanitize_text_field( $str( 'title' ) );
			if ( '' === $judul ) wp_send_json_error( array( 'message' => 'Judul kurikulum wajib diisi.' ), 400 );
			$pid = $id ? wp_update_post( array( 'ID' => $id, 'post_title' => $judul, 'post_status' => 'publish' ) )
				: wp_insert_post( array( 'post_type' => 'kurikulum', 'post_title' => $judul, 'post_status' => 'publish' ) );
			$raw_st = sanitize_text_field( $str( 'status_berlaku', 'Berlaku' ) );
			$st_val = ( 0 === strcasecmp( $raw_st, 'Berlaku' ) ) ? 'Berlaku' : 'Arsip';
			update_post_meta( $pid, 'status_berlaku', $st_val );
			update_post_meta( $pid, 'tahun_berlaku', sanitize_text_field( $str( 'tahun_berlaku', gmdate( 'Y' ) ) ) );
			update_post_meta( $pid, 'urutan', (int) $str( 'urutan', '0' ) );
			update_post_meta( $pid, 'deskripsi', sanitize_textarea_field( $str( 'description' ) ) );
			update_post_meta( $pid, 'tanggal', sosiologi_parse_excel_date( $str( 'date' ) ) );
			update_post_meta( $pid, 'halaman', (int) $str( 'pages', '0' ) );
			update_post_meta( $pid, 'ukuran', sanitize_text_field( $str( 'size' ) ) );
			update_post_meta( $pid, 'drive_id', sosiologi_extract_drive_id( $str( 'driveId' ) ) );
			update_post_meta( $pid, 'file_id', absint( $str( 'file_id' ) ) );
			update_post_meta( $pid, 'pdf_url', esc_url_raw( $str( 'pdf_url' ) ) );
			break;

		case 'cpl':
			$kode    = sanitize_text_field( $str( 'kode_cpl' ) );
			$rumusan = sanitize_textarea_field( $str( 'rumusan' ) );
			if ( '' === $kode ) wp_send_json_error( array( 'message' => 'Kode CPL wajib diisi.' ), 400 );
			if ( '' === $rumusan ) wp_send_json_error( array( 'message' => 'Rumusan Capaian Pembelajaran wajib diisi.' ), 400 );
			$pid = $id ? wp_update_post( array( 'ID' => $id, 'post_title' => $kode, 'post_status' => 'publish' ) )
				: wp_insert_post( array( 'post_type' => 'cpl', 'post_title' => $kode, 'post_status' => 'publish' ) );
			update_post_meta( $pid, 'rumusan', $rumusan );
			update_post_meta( $pid, 'urutan', (int) $str( 'urutan', '0' ) );
			break;

		case 'kalender':
			$judul = sanitize_text_field( $str( 'title' ) );
			if ( '' === $judul ) wp_send_json_error( array( 'message' => 'Judul kalender wajib diisi.' ), 400 );
			$pid = $id ? wp_update_post( array( 'ID' => $id, 'post_title' => $judul, 'post_status' => 'publish' ) )
				: wp_insert_post( array( 'post_type' => 'kalender_akademik', 'post_title' => $judul, 'post_status' => 'publish' ) );
			update_post_meta( $pid, 'tahun_ajaran', sanitize_text_field( $str( 'year' ) ) );
			update_post_meta( $pid, 'semester', sanitize_text_field( $str( 'semester' ) ) );
			update_post_meta( $pid, 'bulan_rentang', sanitize_text_field( $str( 'month' ) ) );
			update_post_meta( $pid, 'tanggal_post', sosiologi_parse_excel_date( $str( 'posted_date' ) ) );
			update_post_meta( $pid, 'deskripsi', sanitize_textarea_field( $str( 'description' ) ) );
			update_post_meta( $pid, 'file_id', absint( $str( 'file_id' ) ) );
			update_post_meta( $pid, 'pdf_url', esc_url_raw( $str( 'pdf_url' ) ) );
			break;

		case 'berita':
		case 'policy_brief':
			$judul    = sanitize_text_field( $str( 'title' ) );
			$status   = in_array( $str( 'status', 'publish' ), array( 'publish', 'draft' ), true ) ? $str( 'status', 'publish' ) : 'publish';
			$cat_slug = ( 'policy_brief' === $module ) ? 'policy-brief' : 'berita';
			if ( '' === $judul ) wp_send_json_error( array( 'message' => 'Judul wajib diisi.' ), 400 );
			$assert_valid_image_input( $str( 'thumb_url' ) );
			$args = array(
				'post_type'    => 'post',
				'post_title'   => $judul,
				'post_excerpt' => sanitize_textarea_field( $str( 'excerpt' ) ),
				'post_content' => wp_kses_post( $str( 'content' ) ),
				'post_status'  => $status,
			);
			$d = sosiologi_parse_excel_date( $str( 'date' ) );
			if ( '' !== $d && preg_match( '/^\d{4}-\d{2}-\d{2}$/', $d ) ) {
				$post_date_local       = $d . ' 08:00:00';
				$args['post_date']     = $post_date_local;
				$args['post_date_gmt'] = get_gmt_from_date( $post_date_local );
				$args['edit_date']     = true;
			}
			if ( $id ) {
				$args['ID'] = $id;
			}
			$pid = $id ? wp_update_post( $args, true ) : wp_insert_post( $args, true );
			if ( is_wp_error( $pid ) || ! $pid ) {
				$err_msg = is_wp_error( $pid ) ? $pid->get_error_message() : 'Gagal menyimpan data ke database.';
				wp_send_json_error( array( 'message' => $err_msg ), 500 );
			}
			$term = get_category_by_slug( $cat_slug );
			if ( $term && ! is_wp_error( $term ) ) {
				wp_set_post_categories( $pid, array( (int) $term->term_id ), true );
			}
			$thumb_id  = absint( $str( 'thumb_id' ) );
			$thumb_raw = $str( 'thumb_url' );
			if ( '' !== sosiologi_extract_drive_image_id( $thumb_raw ) ) {
				$thumb_id = 0;
			}
			sosiologi_save_post_image_source( $pid, $thumb_id, $thumb_raw, 'thumb_url' );
			if ( 'policy_brief' === $module ) {
				update_post_meta( $pid, 'file_policy_brief', absint( $str( 'pb_file_id' ) ) );
			}
			break;

		case 'hero_slider':
			$judul  = sanitize_text_field( $str( 'title' ) );
			$status = in_array( $str( 'status', 'publish' ), array( 'publish', 'draft' ), true ) ? $str( 'status', 'publish' ) : 'publish';
			if ( '' === $judul ) wp_send_json_error( array( 'message' => 'Judul slide wajib diisi.' ), 400 );
			$assert_valid_image_input( $str( 'foto_url' ) );
			$pid = $id ? wp_update_post( array( 'ID' => $id, 'post_title' => $judul, 'post_status' => $status ) )
				: wp_insert_post( array( 'post_type' => 'foto_hero_slider', 'post_title' => $judul, 'post_status' => $status ) );
			update_post_meta( $pid, 'urutan', (int) $str( 'urutan', '0' ) );
			$fid      = absint( $str( 'foto_id' ) );
			$foto_raw = $str( 'foto_url' );
			if ( '' !== sosiologi_extract_drive_image_id( $foto_raw ) ) {
				$fid = 0;
			}
			if ( $fid ) {
				update_post_meta( $pid, 'foto', $fid );
			} else {
				delete_post_meta( $pid, 'foto' );
			}
			sosiologi_save_post_image_source( $pid, $fid, $foto_raw, 'foto_url' );
			break;

		case 'pesan_kontak':
			if ( $id ) {
				update_post_meta( $id, 'status_baca', sanitize_key( $str( 'status_baca', 'dibaca' ) ) );
			}
			break;
	}

	wp_send_json_success(
		array(
			'message' => 'Data ' . $modules[ $module ]['short'] . ' berhasil disimpan.',
			'rows'    => sosiologi_get_portal_module_rows( $module ),
		)
	);
}
add_action( 'wp_ajax_sosiologi_portal_save', 'sosiologi_ajax_portal_save' );

/**
 * AJAX Simpan urutan tampil hasil Drag & Drop untuk Dosen dan Tendik.
 */
function sosiologi_ajax_portal_reorder() {
	check_ajax_referer( 'sosiologi_portal_ajax' );

	$module  = isset( $_POST['module'] ) ? sanitize_key( wp_unslash( $_POST['module'] ) ) : '';
	$ids_raw = isset( $_POST['ids'] ) ? wp_unslash( $_POST['ids'] ) : '[]';
	$ids     = json_decode( (string) $ids_raw, true );

	$allowed_map = array(
		'dosen'       => 'tenaga_pendidik',
		'tendik'      => 'tenaga_kependidikan',
		'hero_slider' => 'foto_hero_slider',
	);
	if ( empty( $allowed_map[ $module ] ) || ! sosiologi_user_can_module( $module ) || ! is_array( $ids ) ) {
		wp_send_json_error( array( 'message' => 'Permintaan ubah urutan tidak valid atau akses ditolak.' ), 403 );
	}

	$target_type = $allowed_map[ $module ];
	$order_num   = 1;
	foreach ( $ids as $raw_id ) {
		$pid = absint( $raw_id );
		if ( ! $pid ) {
			continue;
		}
		if ( get_post_type( $pid ) !== $target_type ) {
			continue;
		}
		update_post_meta( $pid, 'urutan', $order_num );
		$order_num++;
	}

	wp_send_json_success(
		array(
			'message' => 'Urutan tampil berhasil diperbarui.',
			'rows'    => sosiologi_get_portal_module_rows( $module ),
		)
	);
}
add_action( 'wp_ajax_sosiologi_portal_reorder', 'sosiologi_ajax_portal_reorder' );

/**
 * AJAX Reset urutan tampil ke default (Dosen/Tendik: Pangkat tertinggi; Hero Slider: foto terbaru).
 */
function sosiologi_ajax_portal_reset_order() {
	check_ajax_referer( 'sosiologi_portal_ajax' );

	$module      = isset( $_POST['module'] ) ? sanitize_key( wp_unslash( $_POST['module'] ) ) : '';
	$allowed_map = array(
		'dosen'       => 'tenaga_pendidik',
		'tendik'      => 'tenaga_kependidikan',
		'hero_slider' => 'foto_hero_slider',
	);
	if ( empty( $allowed_map[ $module ] ) || ! sosiologi_user_can_module( $module ) ) {
		wp_send_json_error( array( 'message' => 'Permintaan reset urutan tidak valid atau akses ditolak.' ), 403 );
	}

	$posts = get_posts(
		array(
			'post_type'      => $allowed_map[ $module ],
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);
	foreach ( $posts as $pid ) {
		update_post_meta( (int) $pid, 'urutan', 0 );
	}

	$msg = ( 'hero_slider' === $module )
		? 'Urutan slide Hero Banner dikembalikan ke default (foto terbaru).'
		: 'Urutan dikembalikan ke default (Pangkat/Golongan tertinggi: PNS → PPPK → Non ASN).';

	wp_send_json_success(
		array(
			'message' => $msg,
			'rows'    => sosiologi_get_portal_module_rows( $module ),
		)
	);
}
add_action( 'wp_ajax_sosiologi_portal_reset_order', 'sosiologi_ajax_portal_reset_order' );

/**
 * AJAX Hapus satu atau banyak data sekaligus.
 */
function sosiologi_ajax_portal_delete() {
	check_ajax_referer( 'sosiologi_portal_ajax' );

	$module  = isset( $_POST['module'] ) ? sanitize_key( wp_unslash( $_POST['module'] ) ) : '';
	$ids_raw = isset( $_POST['ids'] ) ? wp_unslash( $_POST['ids'] ) : '[]';
	$ids     = json_decode( (string) $ids_raw, true );

	if ( ! sosiologi_user_can_module( $module ) || ! is_array( $ids ) ) {
		wp_send_json_error( array( 'message' => 'Permintaan hapus ditolak.' ), 403 );
	}

	$deleted = 0;
	foreach ( $ids as $post_id ) {
		$post_id = absint( $post_id );
		if ( $post_id && wp_trash_post( $post_id ) ) {
			++$deleted;
		}
	}

	wp_send_json_success(
		array(
			'message' => $deleted . ' data berhasil dipindahkan ke tempat sampah.',
			'rows'    => sosiologi_get_portal_module_rows( $module ),
		)
	);
}
add_action( 'wp_ajax_sosiologi_portal_delete', 'sosiologi_ajax_portal_delete' );

/**
 * AJAX Sinkronisasi seluruh laman WordPress.
 */
function sosiologi_ajax_portal_sync_pages() {
	check_ajax_referer( 'sosiologi_portal_ajax' );
	if ( ! sosiologi_user_can_module( 'pages' ) ) {
		wp_send_json_error( array( 'message' => 'Akses ditolak.' ), 403 );
	}
	$res = sosiologi_sync_all_pages();
	wp_send_json_success(
		array(
			'message' => sprintf( 'Sinkronisasi selesai: %d laman baru dibuat, %d laman diperbarui.', $res['created'], $res['updated'] ),
		)
	);
}
add_action( 'wp_ajax_sosiologi_portal_sync_pages', 'sosiologi_ajax_portal_sync_pages' );

/**
 * AJAX Simpan matriks capability seluruh role.
 */
function sosiologi_ajax_portal_save_roles() {
	check_ajax_referer( 'sosiologi_portal_ajax' );
	if ( ! sosiologi_user_can_module( 'roles' ) ) {
		wp_send_json_error( array( 'message' => 'Akses ditolak.' ), 403 );
	}
	$matrix_json = isset( $_POST['matrix'] ) ? wp_unslash( $_POST['matrix'] ) : '{}';
	$matrix      = json_decode( (string) $matrix_json, true );
	if ( ! is_array( $matrix ) ) {
		wp_send_json_error( array( 'message' => 'Format matriks role tidak valid.' ), 400 );
	}

	$catalog = array_keys( sosiologi_get_capabilities_catalog() );
	foreach ( $matrix as $role_slug => $caps ) {
		$role_slug = sanitize_key( $role_slug );
		if ( 'administrator' === $role_slug || ! is_array( $caps ) ) {
			continue;
		}
		$role_obj = get_role( $role_slug );
		if ( ! $role_obj ) {
			continue;
		}
		foreach ( $catalog as $cap ) {
			if ( ! empty( $caps[ $cap ] ) ) {
				$role_obj->add_cap( $cap );
			} else {
				$role_obj->remove_cap( $cap );
			}
		}
	}

	wp_send_json_success( array( 'message' => 'Matriks hak akses role berhasil disimpan.' ) );
}
add_action( 'wp_ajax_sosiologi_portal_save_roles', 'sosiologi_ajax_portal_save_roles' );

/**
 * Admin-Post Simpan Pengaturan Situs & Hero.
 */
function sosiologi_handle_save_site_settings() {
	check_admin_referer( 'sosiologi_save_site_settings' );
	if ( ! sosiologi_user_can_module( 'settings' ) ) {
		wp_die( esc_html__( 'Akses ditolak.', 'twentytwentyfive' ), 403 );
	}

	$raw = isset( $_POST['site'] ) && is_array( $_POST['site'] ) ? wp_unslash( $_POST['site'] ) : array();

	$resolve_site_media_pair = function ( $id_key, $url_key ) use ( $raw ) {
		$att_id  = absint( $raw[ $id_key ] ?? 0 );
		$raw_url = trim( (string) ( $raw[ $url_key ] ?? '' ) );
		$norm    = sosiologi_normalize_image_url( $raw_url );
		if ( '' !== $norm && '' !== sosiologi_extract_drive_image_id( $raw_url ) ) {
			$att_id = 0;
		}
		if ( $att_id > 0 && '' !== $norm ) {
			$att_url = (string) wp_get_attachment_url( $att_id );
			if ( $att_url === $norm ) {
				$norm = '';
			}
		}
		return array( $att_id, $norm );
	};

	list( $logo_id, $logo_custom )         = $resolve_site_media_pair( 'logo_id', 'logo_url_custom' );
	list( $untad_id, $untad_custom )       = $resolve_site_media_pair( 'untad_logo_id', 'untad_logo_url_custom' );
	list( $partner_id, $partner_custom )   = $resolve_site_media_pair( 'partner_logo_id', 'partner_logo_url_custom' );
	list( $favicon_id, $favicon_custom )   = $resolve_site_media_pair( 'favicon_id', 'favicon_url_custom' );

	$save = array(
		'site_name'               => sanitize_text_field( $raw['site_name'] ?? '' ),
		'theme_color'             => sanitize_hex_color( $raw['theme_color'] ?? '#8B1D2C' ) ?: '#8B1D2C',
		'meta_description'        => sanitize_textarea_field( $raw['meta_description'] ?? '' ),
		'meta_keywords'           => sanitize_text_field( $raw['meta_keywords'] ?? '' ),
		'logo_id'                 => $logo_id,
		'logo_url_custom'         => $logo_custom,
		'untad_logo_id'           => $untad_id,
		'untad_logo_url_custom'   => $untad_custom,
		'partner_logo_id'         => $partner_id,
		'partner_logo_url_custom' => $partner_custom,
		'favicon_id'              => $favicon_id,
		'favicon_url_custom'      => $favicon_custom,
		'hero_eyebrow'            => sanitize_text_field( $raw['hero_eyebrow'] ?? '' ),
		'hero_headline_1'         => sanitize_text_field( $raw['hero_headline_1'] ?? '' ),
		'hero_headline_2'         => sanitize_text_field( $raw['hero_headline_2'] ?? '' ),
		'hero_lead'               => sanitize_textarea_field( $raw['hero_lead'] ?? '' ),
		'hero_cta1_label'         => sanitize_text_field( $raw['hero_cta1_label'] ?? '' ),
		'hero_cta1_url'           => sanitize_text_field( $raw['hero_cta1_url'] ?? '' ),
		'hero_cta2_label'         => sanitize_text_field( $raw['hero_cta2_label'] ?? '' ),
		'hero_cta2_url'           => sanitize_text_field( $raw['hero_cta2_url'] ?? '' ),
		'home_stats'              => array(),
	);

	$stats = json_decode( (string) ( $raw['home_stats_json'] ?? '[]' ), true );
	if ( is_array( $stats ) ) {
		foreach ( $stats as $st ) {
			if ( empty( $st['value'] ) && empty( $st['label'] ) ) continue;
			$save['home_stats'][] = array(
				'value' => sanitize_text_field( $st['value'] ?? '' ),
				'label' => sanitize_text_field( $st['label'] ?? '' ),
				'icon'  => sanitize_key( $st['icon'] ?? 'check' ),
			);
		}
	}
	update_option( SOSIOLOGI_SITE_SETTINGS_OPTION, $save );
	// Sinkronkan juga ke WordPress native Site Icon; jika pakai URL Drive/eksternal (favicon_id = 0), reset site_icon agar fallback tag <link rel="icon"> aktif
	update_option( 'site_icon', (int) $save['favicon_id'] );

	if ( defined( 'SOSIOLOGI_HERO_VIDEO_OPTION' ) && isset( $_POST['hero_video'] ) && is_array( $_POST['hero_video'] ) ) {
		$hv = wp_unslash( $_POST['hero_video'] );
		update_option(
			SOSIOLOGI_HERO_VIDEO_OPTION,
			array(
				'source_type'  => sanitize_key( $hv['source_type'] ?? 'default' ),
				'media_id'     => absint( $hv['media_id'] ?? 0 ),
				'external_url' => esc_url_raw( $hv['external_url'] ?? '' ),
			)
		);
	}

	wp_safe_redirect( admin_url( 'admin.php?page=portal-sosiologi-settings&sp_saved=1' ) );
	exit;
}
add_action( 'admin_post_sosiologi_save_site_settings', 'sosiologi_handle_save_site_settings' );

/**
 * Admin-Post Simpan Header & Struktur Menu.
 */
function sosiologi_handle_save_header_menu() {
	check_admin_referer( 'sosiologi_save_header_menu' );
	if ( ! sosiologi_user_can_module( 'layout' ) ) {
		wp_die( esc_html__( 'Akses ditolak.', 'twentytwentyfive' ), 403 );
	}

	$raw_hdr = isset( $_POST['header'] ) && is_array( $_POST['header'] ) ? wp_unslash( $_POST['header'] ) : array();
	update_option(
		SOSIOLOGI_HEADER_SETTINGS_OPTION,
		array(
			'logo_title'      => sanitize_text_field( $raw_hdr['logo_title'] ?? '' ),
			'logo_alt'        => sanitize_text_field( $raw_hdr['logo_alt'] ?? '' ),
			'show_home_icon'  => ! empty( $raw_hdr['show_home_icon'] ) ? 1 : 0,
			'show_breadcrumb' => ! empty( $raw_hdr['show_breadcrumb'] ) ? 1 : 0,
			'sticky_navbar'   => ! empty( $raw_hdr['sticky_navbar'] ) ? 1 : 0,
		)
	);

	$raw_menu = json_decode( (string) wp_unslash( $_POST['menu_items_json'] ?? '[]' ), true );
	$clean    = array();
	if ( is_array( $raw_menu ) ) {
		foreach ( $raw_menu as $m ) {
			$label = sanitize_text_field( $m['label'] ?? '' );
			if ( '' === $label ) continue;
			$children = array();
			if ( ! empty( $m['children'] ) && is_array( $m['children'] ) ) {
				foreach ( $m['children'] as $c ) {
					$clabel = sanitize_text_field( $c['label'] ?? '' );
					if ( '' === $clabel ) continue;
					$children[] = array(
						'label'   => $clabel,
						'url'     => sanitize_text_field( $c['url'] ?? '#' ),
						'new_tab' => ! empty( $c['new_tab'] ) ? 1 : 0,
						'group'   => sanitize_text_field( $c['group'] ?? '' ),
					);
				}
			}
			$clean[] = array(
				'id'       => sanitize_title( $m['id'] ?? $label ),
				'label'    => $label,
				'type'     => in_array( $m['type'] ?? 'link', array( 'link', 'dropdown', 'grouped' ), true ) ? $m['type'] : 'link',
				'url'      => sanitize_text_field( $m['url'] ?? '#' ),
				'new_tab'  => ! empty( $m['new_tab'] ) ? 1 : 0,
				'visible'  => isset( $m['visible'] ) ? (int) (bool) $m['visible'] : 1,
				'children' => $children,
			);
		}
	}
	update_option( SOSIOLOGI_MENU_ITEMS_OPTION, $clean );

	wp_safe_redirect( admin_url( 'admin.php?page=portal-sosiologi-header-menu&sp_saved=1' ) );
	exit;
}
add_action( 'admin_post_sosiologi_save_header_menu', 'sosiologi_handle_save_header_menu' );

/**
 * Admin-Post Simpan Footer & Pengaturan Kontak.
 */
function sosiologi_handle_save_footer_contact() {
	check_admin_referer( 'sosiologi_save_footer_contact' );
	if ( ! sosiologi_user_can_module( 'layout' ) && ! sosiologi_user_can_module( 'kontak' ) ) {
		wp_die( esc_html__( 'Akses ditolak.', 'twentytwentyfive' ), 403 );
	}

	$c = isset( $_POST['contact'] ) && is_array( $_POST['contact'] ) ? wp_unslash( $_POST['contact'] ) : array();
	update_option(
		SOSIOLOGI_CONTACT_SETTINGS_OPTION,
		array(
			'address'         => sanitize_text_field( $c['address'] ?? '' ),
			'email'           => sanitize_email( $c['email'] ?? '' ),
			'recipient_email' => sanitize_email( $c['recipient_email'] ?? '' ),
			'whatsapp_label'  => sanitize_text_field( $c['whatsapp_label'] ?? '' ),
			'whatsapp_number' => preg_replace( '/[^0-9]/', '', (string) ( $c['whatsapp_number'] ?? '' ) ),
			'service_hours'   => sanitize_text_field( $c['service_hours'] ?? '' ),
			'instagram_url'   => esc_url_raw( $c['instagram_url'] ?? '' ),
			'facebook_url'    => esc_url_raw( $c['facebook_url'] ?? '' ),
			'youtube_url'     => esc_url_raw( $c['youtube_url'] ?? '' ),
			'map_embed_url'   => esc_url_raw( $c['map_embed_url'] ?? '' ),
			'map_link_url'    => esc_url_raw( $c['map_link_url'] ?? '' ),
			'form_title'      => sanitize_text_field( $c['form_title'] ?? '' ),
			'form_intro'      => sanitize_text_field( $c['form_intro'] ?? '' ),
		)
	);

	$f  = isset( $_POST['footer'] ) && is_array( $_POST['footer'] ) ? wp_unslash( $_POST['footer'] ) : array();
	$ql = array();
	$raw_ql = json_decode( (string) ( $f['quick_links_json'] ?? '[]' ), true );
	if ( is_array( $raw_ql ) ) {
		foreach ( $raw_ql as $row ) {
			if ( empty( $row['label'] ) ) continue;
			$ql[] = array(
				'label' => sanitize_text_field( $row['label'] ),
				'url'   => sanitize_text_field( $row['url'] ?? '#' ),
			);
		}
	}

	update_option(
		SOSIOLOGI_FOOTER_SETTINGS_OPTION,
		array(
			'tagline'           => sanitize_textarea_field( $f['tagline'] ?? '' ),
			'show_partner_box'  => ! empty( $f['show_partner_box'] ) ? 1 : 0,
			'show_stats'        => ! empty( $f['show_stats'] ) ? 1 : 0,
			'show_map'          => ! empty( $f['show_map'] ) ? 1 : 0,
			'show_whatsapp_btn' => ! empty( $f['show_whatsapp_btn'] ) ? 1 : 0,
			'quick_links_title' => 'Tautan Cepat',
			'quick_links'       => $ql,
			'map_modal_title'   => sanitize_text_field( $f['map_modal_title'] ?? '' ),
			'map_modal_subtitle'=> sanitize_text_field( $f['map_modal_subtitle'] ?? '' ),
			'copyright_text'    => sanitize_text_field( $f['copyright_text'] ?? '' ),
			'right_note'        => sanitize_text_field( $f['right_note'] ?? '' ),
		)
	);

	wp_safe_redirect( admin_url( 'admin.php?page=portal-sosiologi-footer-contact&sp_saved=1' ) );
	exit;
}
add_action( 'admin_post_sosiologi_save_footer_contact', 'sosiologi_handle_save_footer_contact' );

/**
 * Admin-Post Simpan seluruh Konten Laman Statis, Visi Misi, Kurikulum PDF, CPL PDF.
 */
function sosiologi_handle_save_pages_content() {
	check_admin_referer( 'sosiologi_save_pages_content' );
	if ( ! sosiologi_user_can_module( 'pages' ) ) {
		wp_die( esc_html__( 'Akses ditolak.', 'twentytwentyfive' ), 403 );
	}

	// 1. Visi & Misi
	if ( defined( 'SOSIOLOGI_VISI_MISI_OPTION' ) && isset( $_POST['visi_misi'] ) && is_array( $_POST['visi_misi'] ) ) {
		$vm   = wp_unslash( $_POST['visi_misi'] );
		$misi = json_decode( (string) ( $vm['misi_items_json'] ?? '[]' ), true );
		update_option(
			SOSIOLOGI_VISI_MISI_OPTION,
			array(
				'visi_title' => sanitize_text_field( $vm['visi_title'] ?? 'Visi' ),
				'visi_text'  => sanitize_textarea_field( $vm['visi_text'] ?? '' ),
				'misi_title' => sanitize_text_field( $vm['misi_title'] ?? 'Misi' ),
				'misi_items' => is_array( $misi ) ? array_values( array_filter( array_map( 'sanitize_textarea_field', $misi ) ) ) : array(),
			)
		);
	}

	// 2. Kurikulum & CPL PDF
	if ( defined( 'SOSIOLOGI_KURIKULUM_OPTION' ) && isset( $_POST['kurikulum'] ) && is_array( $_POST['kurikulum'] ) ) {
		$kur = wp_unslash( $_POST['kurikulum'] );
		update_option(
			SOSIOLOGI_KURIKULUM_OPTION,
			array(
				'title'    => sanitize_text_field( $kur['title'] ?? '' ),
				'subtitle' => sanitize_text_field( $kur['subtitle'] ?? '' ),
				'file_id'  => absint( $kur['file_id'] ?? 0 ),
			)
		);
	}
	if ( defined( 'SOSIOLOGI_CPL_OPTION' ) && isset( $_POST['cpl'] ) && is_array( $_POST['cpl'] ) ) {
		$cpl = wp_unslash( $_POST['cpl'] );
		update_option(
			SOSIOLOGI_CPL_OPTION,
			array(
				'title'    => sanitize_text_field( $cpl['title'] ?? '' ),
				'subtitle' => sanitize_text_field( $cpl['subtitle'] ?? '' ),
				'file_id'  => absint( $cpl['file_id'] ?? 0 ),
			)
		);
	}
	if ( defined( 'SOSIOLOGI_AKREDITASI_OPTION' ) && isset( $_POST['akreditasi'] ) && is_array( $_POST['akreditasi'] ) ) {
		$akr          = wp_unslash( $_POST['akreditasi'] );
		$akr_att_id   = absint( $akr['attachment_id'] ?? 0 );
		$akr_raw_url  = trim( (string) ( $akr['file_url'] ?? '' ) );
		$akr_norm_url = sosiologi_normalize_image_url( $akr_raw_url );
		if ( '' !== $akr_norm_url && '' !== sosiologi_extract_drive_image_id( $akr_raw_url ) ) {
			$akr_att_id = 0;
		}
		if ( $akr_att_id > 0 && '' !== $akr_norm_url && (string) wp_get_attachment_url( $akr_att_id ) === $akr_norm_url ) {
			$akr_norm_url = '';
		}
		update_option(
			SOSIOLOGI_AKREDITASI_OPTION,
			array(
				'judul'          => sanitize_text_field( $akr['judul'] ?? '' ),
				'deskripsi'      => sanitize_textarea_field( $akr['deskripsi'] ?? '' ),
				'no_sk'          => sanitize_text_field( $akr['no_sk'] ?? '' ),
				'peringkat'      => sanitize_text_field( $akr['peringkat'] ?? '' ),
				'lembaga'        => sanitize_text_field( $akr['lembaga'] ?? '' ),
				'berlaku_hingga' => sanitize_text_field( $akr['berlaku_hingga'] ?? '' ),
				'attachment_id'  => $akr_att_id,
				'file_url'       => $akr_norm_url,
			)
		);
	}

	// 3. Pages Content Option
	$raw_pages = isset( $_POST['pages'] ) && is_array( $_POST['pages'] ) ? wp_unslash( $_POST['pages'] ) : array();
	$saved     = sosiologi_get_page_content();

	$decode_list = function ( $json_str, $mapper ) {
		$arr = json_decode( (string) $json_str, true );
		$out = array();
		if ( is_array( $arr ) ) {
			foreach ( $arr as $item ) {
				$mapped = $mapper( $item );
				if ( null !== $mapped ) {
					$out[] = $mapped;
				}
			}
		}
		return $out;
	};

	if ( isset( $raw_pages['sejarah'] ) ) {
		$saved['sejarah'] = array(
			'badge'      => sanitize_text_field( $raw_pages['sejarah']['badge'] ?? '' ),
			'title'      => sanitize_text_field( $raw_pages['sejarah']['title'] ?? '' ),
			'paragraphs' => $decode_list( $raw_pages['sejarah']['paragraphs_json'] ?? '[]', function ( $v ) {
				$t = sanitize_textarea_field( (string) $v );
				return '' !== $t ? $t : null;
			} ),
		);
	}

	if ( isset( $raw_pages['struktur_organisasi'] ) ) {
		$so         = $raw_pages['struktur_organisasi'];
		$so_img_id  = absint( $so['image_id'] ?? 0 );
		$so_raw_url = trim( (string) ( $so['image_url'] ?? '' ) );
		$so_img_url = sosiologi_normalize_image_url( $so_raw_url );
		if ( '' !== $so_img_url && '' !== sosiologi_extract_drive_image_id( $so_raw_url ) ) {
			$so_img_id = 0;
		}
		$saved['struktur_organisasi'] = array(
			'title'       => sanitize_text_field( $so['title'] ?? '' ),
			'description' => sanitize_text_field( $so['description'] ?? '' ),
			'caption'     => sanitize_text_field( $so['caption'] ?? '' ),
			'image_id'    => $so_img_id,
			'image_url'   => $so_img_url,
			'info_cards'  => $decode_list( $so['info_cards_json'] ?? '[]', function ( $row ) {
				if ( empty( $row['title'] ) ) return null;
				return array( 'title' => sanitize_text_field( $row['title'] ), 'desc' => sanitize_textarea_field( $row['desc'] ?? '' ) );
			} ),
		);
	}

	foreach ( array( 'fasilitas', 'lab_sumber_belajar', 'lab_media_pembelajaran' ) as $lk ) {
		if ( ! isset( $raw_pages[ $lk ] ) ) continue;
		$src = $raw_pages[ $lk ];
		$saved[ $lk ]['badge']    = sanitize_text_field( $src['badge'] ?? '' );
		$saved[ $lk ]['title']    = sanitize_text_field( $src['title'] ?? '' );
		$saved[ $lk ]['subtitle'] = sanitize_text_field( $src['subtitle'] ?? '' );
		if ( isset( $src['cta_title'] ) ) $saved[ $lk ]['cta_title'] = sanitize_text_field( $src['cta_title'] );
		if ( isset( $src['cta_description'] ) ) $saved[ $lk ]['cta_description'] = sanitize_text_field( $src['cta_description'] );
		$saved[ $lk ]['paragraphs'] = $decode_list( $src['paragraphs_json'] ?? '[]', function ( $v ) {
			$t = sanitize_textarea_field( (string) $v );
			return '' !== $t ? $t : null;
		} );
		$saved[ $lk ]['slides'] = $decode_list( $src['slides_json'] ?? '[]', function ( $row ) {
			if ( empty( $row['src'] ) ) return null;
			$s = sosiologi_normalize_image_url( $row['src'] );
			if ( '' === $s ) return null;
			$t = ! empty( $row['thumb'] ) ? sosiologi_normalize_image_url( $row['thumb'] ) : $s;
			return array(
				'src'   => $s,
				'thumb' => '' !== $t ? $t : $s,
				'alt'   => sanitize_text_field( $row['alt'] ?? '' ),
			);
		} );
		if ( isset( $src['features_json'] ) ) {
			$saved[ $lk ]['features'] = $decode_list( $src['features_json'], function ( $row ) {
				if ( empty( $row['title'] ) ) return null;
				return array( 'title' => sanitize_text_field( $row['title'] ), 'desc' => sanitize_textarea_field( $row['desc'] ?? '' ) );
			} );
		}
	}

	update_option( SOSIOLOGI_PAGES_CONTENT_OPTION, $saved );

	wp_safe_redirect( admin_url( 'admin.php?page=portal-sosiologi-pages&sp_saved=1' ) );
	exit;
}
add_action( 'admin_post_sosiologi_save_pages_content', 'sosiologi_handle_save_pages_content' );

/**
 * Admin-Post Terapkan Role Baru ke Pengguna.
 */
function sosiologi_handle_assign_user_role() {
	check_admin_referer( 'sosiologi_assign_user_role' );
	if ( ! sosiologi_user_can_module( 'roles' ) ) {
		wp_die( esc_html__( 'Akses ditolak.', 'twentytwentyfive' ), 403 );
	}
	$user_id = absint( $_POST['user_id'] ?? 0 );
	$role    = sanitize_key( $_POST['role'] ?? '' );
	$user    = get_userdata( $user_id );
	if ( $user && $role && get_role( $role ) && $user_id !== get_current_user_id() ) {
		$user->set_role( $role );
	}
	wp_safe_redirect( admin_url( 'admin.php?page=portal-sosiologi-roles&sp_saved=1' ) );
	exit;
}
add_action( 'admin_post_sosiologi_assign_user_role', 'sosiologi_handle_assign_user_role' );
