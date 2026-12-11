<?php
/**
 * Retrieval-Augmented Generation (RAG) Index & Hybrid Search Engine.
 *
 * - Membuat & memelihara tabel indeks wp_waa_knowledge_index (dengan FULLTEXT + kolom embedding siap vector search)
 * - Sinkronisasi otomatis saat artikel/laman/CPT diterbitkan, diubah, atau dihapus
 * - Hanya mengindeks dan mengembalikan konten publik (publish & tanpa kata sandi)
 * - Semua URL berasal dari get_permalink() / home_url() asli WordPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WAA_RAG_Index {

	const VERSION_OPT = 'waa_rag_index_version';

	/**
	 * Mapping CPT katalog publik Portal Sosiologi ke slug laman induk dan label ramah pengguna.
	 *
	 * @var array<string, array{page_slug:string, label:string, fields:string[]}>
	 */
	private $catalog_cpts = array(
		'tenaga_pendidik'     => array(
			'page_slug' => 'tenaga-pendidik',
			'label'     => 'Tenaga Pendidik (Dosen)',
			'fields'    => array( 'status_dosen', 'bidang_singkat', 'bidang_ilmu', 'pangkat_gol', 'nidn', 'email' ),
		),
		'tenaga_kependidikan' => array(
			'page_slug' => 'tenaga-kependidikan',
			'label'     => 'Tenaga Kependidikan',
			'fields'    => array( 'posisi', 'kategori', 'email' ),
		),
		'penelitian'          => array(
			'page_slug' => 'penelitian',
			'label'     => 'Penelitian',
			'fields'    => array( 'nama_tim', 'tahun' ),
		),
		'panduan_ta'          => array(
			'page_slug' => 'panduan-tugas-akhir',
			'label'     => 'Panduan Tugas Akhir',
			'fields'    => array( 'kategori', 'deskripsi', 'tanggal', 'halaman' ),
		),
		'kurikulum'           => array(
			'page_slug' => 'kurikulum',
			'label'     => 'Kurikulum',
			'fields'    => array( 'status_berlaku', 'tahun_berlaku', 'deskripsi', 'tanggal' ),
		),
		'cpl'                 => array(
			'page_slug' => 'cpl',
			'label'     => 'Capaian Pembelajaran Lulusan (CPL)',
			'fields'    => array( 'rumusan' ),
		),
		'kalender_akademik'   => array(
			'page_slug' => 'kalender-akademik',
			'label'     => 'Kalender Akademik',
			'fields'    => array( 'tahun_ajaran', 'semester', 'bulan_rentang', 'deskripsi' ),
		),
	);

	/**
	 * Post types yang dilarang keras masuk indeks (privat / internal / non-konten).
	 *
	 * @var string[]
	 */
	private $excluded_post_types = array(
		'pesan_kontak',
		'attachment',
		'revision',
		'nav_menu_item',
		'custom_css',
		'customize_changeset',
		'oembed_cache',
		'user_request',
		'wp_block',
		'wp_template',
		'wp_template_part',
		'wp_global_styles',
		'wp_navigation',
		'wp_font_family',
		'wp_font_face',
		'acf-field',
		'acf-field-group',
		'acf-post-type',
		'acf-taxonomy',
		'foto_hero_slider',
	);

	/**
	 * Mendaftarkan hook sinkronisasi indeks otomatis.
	 */
	public function init() {
		add_action( 'save_post', array( $this, 'on_save_post' ), 25, 3 );
		add_action( 'before_delete_post', array( $this, 'on_delete_post' ), 10, 1 );
		add_action( 'trashed_post', array( $this, 'on_delete_post' ), 10, 1 );
		add_action( 'untrashed_post', array( $this, 'on_untrash_post' ), 10, 1 );

		foreach ( array( 'sosiologi_site_settings', 'sosiologi_contact_settings', 'sosiologi_pages_content', 'sosiologi_visi_misi', 'sosiologi_akreditasi' ) as $opt ) {
			add_action( 'update_option_' . $opt, array( $this, 'on_site_option_updated' ), 20 );
		}
	}

	/**
	 * Nama tabel indeks pengetahuan.
	 *
	 * @return string
	 */
	public function get_table_name() {
		global $wpdb;
		return $wpdb->prefix . 'waa_knowledge_index';
	}

	/**
	 * Membuat tabel indeks RAG dengan FULLTEXT index dan kolom embedding (siap vector search).
	 */
	public function create_table() {
		global $wpdb;
		$table   = $this->get_table_name();
		$charset = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE {$table} (
			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
			source_key VARCHAR(120) NOT NULL,
			object_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
			post_type VARCHAR(64) NOT NULL DEFAULT '',
			type_label VARCHAR(80) NOT NULL DEFAULT '',
			title VARCHAR(255) NOT NULL DEFAULT '',
			excerpt TEXT NOT NULL,
			content LONGTEXT NOT NULL,
			terms_text TEXT NOT NULL,
			url VARCHAR(500) NOT NULL DEFAULT '',
			post_date DATETIME NULL,
			embedding LONGTEXT NULL,
			updated_at DATETIME NOT NULL,
			PRIMARY KEY (id),
			UNIQUE KEY source_key (source_key),
			KEY idx_post_type (post_type),
			KEY idx_object_id (object_id),
			KEY idx_post_date (post_date),
			FULLTEXT KEY waa_ft_search (title, content, terms_text)
		) {$charset};";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );
		update_option( 'waa_db_version', WAA_DB_VERSION, false );
	}

	/**
	 * Memastikan tabel tersedia sebelum query.
	 */
	public function ensure_table() {
		global $wpdb;
		$table = $this->get_table_name();
		$found = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) );
		if ( $found !== $table ) {
			$this->create_table();
		}
	}

	/**
	 * Mengambil daftar post type yang boleh diindeks (publik + katalog publik Portal Sosiologi).
	 *
	 * @return string[]
	 */
	public function get_indexable_post_types() {
		$public_types = get_post_types( array( 'public' => true ), 'names' );
		$allowed      = array_merge( array_values( $public_types ), array_keys( $this->catalog_cpts ) );
		$allowed      = array_unique( array_diff( $allowed, $this->excluded_post_types ) );

		/**
		 * Filter post types yang diindeks oleh Website AI Assistant.
		 *
		 * @param string[] $allowed Daftar slug post type.
		 */
		return apply_filters( 'waa_indexable_post_types', array_values( $allowed ) );
	}

	/**
	 * Mengecek apakah sebuah WP_Post aman dan sah untuk diindeks (publik, publish, tanpa password).
	 *
	 * @param WP_Post|null $post Objek post.
	 * @return bool
	 */
	public function is_post_indexable( $post ) {
		if ( ! ( $post instanceof WP_Post ) ) {
			return false;
		}
		if ( 'publish' !== $post->post_status ) {
			return false;
		}
		if ( ! empty( $post->post_password ) ) {
			return false;
		}
		if ( in_array( $post->post_type, $this->excluded_post_types, true ) ) {
			return false;
		}
		if ( ! in_array( $post->post_type, $this->get_indexable_post_types(), true ) ) {
			return false;
		}
		return true;
	}

	/**
	 * Membangun ulang seluruh indeks pengetahuan dari database WordPress.
	 *
	 * @return array{indexed:int, by_type:array}
	 */
	public function rebuild_index() {
		global $wpdb;
		$this->ensure_table();
		$table = $this->get_table_name();

		$wpdb->query( "TRUNCATE TABLE {$table}" );

		$types = $this->get_indexable_post_types();
		$count = 0;

		if ( ! empty( $types ) ) {
			$posts = get_posts(
				array(
					'post_type'              => $types,
					'post_status'            => 'publish',
					'posts_per_page'         => -1,
					'orderby'                => 'date',
					'order'                  => 'DESC',
					'has_password'           => false,
					'no_found_rows'          => true,
					'update_post_meta_cache' => true,
					'update_post_term_cache' => true,
				)
			);

			foreach ( $posts as $post ) {
				if ( $this->index_post( $post ) ) {
					++$count;
				}
			}
		}

		$count += $this->index_site_options_documents();
		$this->bump_cache_version();

		return array(
			'indexed' => $count,
			'by_type' => $this->get_index_summary()['by_type'],
		);
	}

	/**
	 * Mengindeks satu WP_Post ke tabel wp_waa_knowledge_index.
	 *
	 * @param int|WP_Post $post Objek post atau ID.
	 * @return bool
	 */
	public function index_post( $post ) {
		$post = get_post( $post );
		if ( ! $post ) {
			return false;
		}

		$source_key = 'post:' . $post->ID;

		if ( ! $this->is_post_indexable( $post ) ) {
			$this->delete_by_source_key( $source_key );
			return false;
		}

		$url        = $this->resolve_post_url( $post );
		$type_label = $this->resolve_type_label( $post );
		$terms_text = $this->extract_terms_text( $post );
		$body_parts = array();

		$clean_content = $this->clean_text( $post->post_content );
		if ( '' !== $clean_content ) {
			$body_parts[] = $clean_content;
		}

		$meta_text = $this->extract_public_meta_text( $post );
		if ( '' !== $meta_text ) {
			$body_parts[] = $meta_text;
		}

		// Perkaya laman statis tema yang menyimpan kontennya pada opsi sosiologi_pages_content / visi misi
		if ( 'page' === $post->post_type ) {
			$page_extra = $this->extract_dynamic_page_content( $post->post_name );
			if ( '' !== $page_extra ) {
				$body_parts[] = $page_extra;
			}
		}

		$full_content = trim( implode( "\n", array_filter( $body_parts ) ) );
		if ( '' === $full_content ) {
			$full_content = $post->post_title . ' (' . $type_label . ')';
		}

		$excerpt = $this->clean_text( $post->post_excerpt );
		if ( '' === $excerpt ) {
			$excerpt = wp_trim_words( $full_content, 28, '…' );
		}

		return $this->upsert_record(
			array(
				'source_key' => $source_key,
				'object_id'  => (int) $post->ID,
				'post_type'  => $post->post_type,
				'type_label' => $type_label,
				'title'      => $this->clean_text( $post->post_title ),
				'excerpt'    => $excerpt,
				'content'    => substr( $full_content, 0, 12000 ),
				'terms_text' => $terms_text,
				'url'        => $url,
				'post_date'  => $post->post_date,
			)
		);
	}

	/**
	 * Mengindeks informasi umum situs, layanan, dan kontak resmi dari opsi WordPress publik.
	 *
	 * @return int Jumlah dokumen opsi yang diindeks.
	 */
	public function index_site_options_documents() {
		$added = 0;

		// 1. Informasi Kontak & Lokasi Resmi
		$contact_page = get_page_by_path( 'kontak' );
		$contact_url  = $contact_page ? get_permalink( $contact_page->ID ) : home_url( '/' );
		$contact_parts = array();

		if ( function_exists( 'sosiologi_get_contact_settings' ) ) {
			$c = sosiologi_get_contact_settings();
			if ( ! empty( $c['address'] ) ) {
				$contact_parts[] = 'Alamat: ' . $c['address'];
			}
			if ( ! empty( $c['email'] ) ) {
				$contact_parts[] = 'Email resmi: ' . $c['email'];
			}
			if ( ! empty( $c['whatsapp_label'] ) ) {
				$contact_parts[] = 'WhatsApp / Telepon: ' . $c['whatsapp_label'];
			}
			if ( ! empty( $c['service_hours'] ) ) {
				$contact_parts[] = 'Jam layanan: ' . $c['service_hours'];
			}
			if ( ! empty( $c['instagram_url'] ) ) {
				$contact_parts[] = 'Instagram: ' . $c['instagram_url'];
			}
			if ( ! empty( $c['facebook_url'] ) ) {
				$contact_parts[] = 'Facebook: ' . $c['facebook_url'];
			}
		} else {
			$contact_parts[] = 'Hubungi administrator melalui halaman Kontak website ' . get_bloginfo( 'name' ) . '.';
		}

		$contact_body = implode( "\n", $contact_parts );
		if ( '' !== trim( $contact_body ) ) {
			$this->upsert_record(
				array(
					'source_key' => 'opt:contact',
					'object_id'  => $contact_page ? (int) $contact_page->ID : 0,
					'post_type'  => 'site_info',
					'type_label' => 'Kontak & Layanan',
					'title'      => 'Informasi Kontak, Alamat, & Jam Layanan',
					'excerpt'    => wp_trim_words( $contact_body, 28, '…' ),
					'content'    => $contact_body . "\nPengunjung juga dapat mengirim pesan langsung melalui formulir pada halaman Kontak.",
					'terms_text' => 'kontak hubungi alamat lokasi email telepon whatsapp jam layanan kantor',
					'url'        => $contact_url,
					'post_date'  => current_time( 'mysql' ),
				)
			);
			++$added;
		}

		// 2. Profil Umum & Layanan Website (termasuk statistik dan daftar menu/layanan)
		$site_parts = array(
			'Nama Situs: ' . get_bloginfo( 'name' ),
			'Deskripsi: ' . get_bloginfo( 'description' ),
		);
		if ( function_exists( 'sosiologi_get_site_settings' ) ) {
			$s = sosiologi_get_site_settings();
			if ( ! empty( $s['meta_description'] ) ) {
				$site_parts[] = $s['meta_description'];
			}
			if ( ! empty( $s['hero_lead'] ) ) {
				$site_parts[] = $s['hero_lead'];
			}
			if ( ! empty( $s['home_stats'] ) && is_array( $s['home_stats'] ) ) {
				$stat_lines = array();
				foreach ( $s['home_stats'] as $st ) {
					if ( ! empty( $st['label'] ) && ! empty( $st['value'] ) ) {
						$stat_lines[] = $st['label'] . ': ' . $st['value'];
					}
				}
				if ( ! empty( $stat_lines ) ) {
					$site_parts[] = 'Ringkasan Data Prodi: ' . implode( '; ', $stat_lines );
				}
			}
		}

		$site_parts[] = 'Layanan dan informasi utama yang tersedia di website meliputi: Profil & Sejarah, Visi dan Misi, Struktur Organisasi, Akreditasi, Daftar Tenaga Pendidik (Dosen) & Tenaga Kependidikan, Data Penelitian, Pengabdian kepada Masyarakat, Publikasi Ilmiah, Berita & Policy Brief, Katalog Buku, Kurikulum, CPL, Panduan Tugas Akhir, Pendaftaran Tugas Akhir (melalui portal resmi https://klik.fisipuntad.id/), Kalender Akademik, Fasilitas Laboratorium (Lab Sumber Belajar & Lab Media Pembelajaran), serta Layanan Kontak.';

		$site_body = implode( "\n", array_filter( $site_parts ) );
		$this->upsert_record(
			array(
				'source_key' => 'opt:site_profile',
				'object_id'  => (int) get_option( 'page_on_front', 0 ),
				'post_type'  => 'site_info',
				'type_label' => 'Profil & Layanan',
				'title'      => 'Profil & Layanan ' . ( get_bloginfo( 'name' ) ?: 'Website' ),
				'excerpt'    => wp_trim_words( $site_body, 28, '…' ),
				'content'    => $site_body,
				'terms_text' => 'profil layanan informasi akademik tentang kami fasilitas program studi',
				'url'        => home_url( '/' ),
				'post_date'  => current_time( 'mysql' ),
			)
		);
		++$added;

		return $added;
	}

	/**
	 * Menyimpan atau memperbarui satu baris pada tabel indeks pengetahuan.
	 *
	 * @param array $record Data dokumen.
	 * @return bool
	 */
	private function upsert_record( $record ) {
		global $wpdb;
		$this->ensure_table();
		$table = $this->get_table_name();

		/**
		 * Hook opsional untuk menghitung vector embedding bila pengembang mengaktifkan vector search.
		 *
		 * @param string|null $embedding JSON array float atau null.
		 * @param array       $record    Dokumen yang sedang diindeks.
		 */
		$embedding = apply_filters( 'waa_compute_embedding', null, $record );

		$sql = "INSERT INTO {$table}
			(source_key, object_id, post_type, type_label, title, excerpt, content, terms_text, url, post_date, embedding, updated_at)
			VALUES (%s, %d, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)
			ON DUPLICATE KEY UPDATE
				object_id = VALUES(object_id),
				post_type = VALUES(post_type),
				type_label = VALUES(type_label),
				title = VALUES(title),
				excerpt = VALUES(excerpt),
				content = VALUES(content),
				terms_text = VALUES(terms_text),
				url = VALUES(url),
				post_date = VALUES(post_date),
				embedding = VALUES(embedding),
				updated_at = VALUES(updated_at)";

		$res = $wpdb->query(
			$wpdb->prepare(
				$sql,
				$record['source_key'],
				(int) $record['object_id'],
				$record['post_type'],
				$record['type_label'],
				$record['title'],
				$record['excerpt'],
				$record['content'],
				$record['terms_text'],
				esc_url_raw( $record['url'] ),
				$record['post_date'],
				$embedding,
				current_time( 'mysql' )
			)
		);

		return false !== $res;
	}

	/**
	 * Menghapus satu entri indeks berdasarkan source_key.
	 *
	 * @param string $source_key Kunci unik dokumen.
	 */
	public function delete_by_source_key( $source_key ) {
		global $wpdb;
		$this->ensure_table();
		$wpdb->delete( $this->get_table_name(), array( 'source_key' => $source_key ), array( '%s' ) );
	}

	/**
	 * Hook save_post: sinkronisasi otomatis indeks saat post/laman/CPT disimpan.
	 *
	 * @param int     $post_id ID post.
	 * @param WP_Post $post    Objek post.
	 * @param bool    $update  Status update.
	 */
	public function on_save_post( $post_id, $post, $update ) {
		if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
			return;
		}
		if ( ! ( $post instanceof WP_Post ) ) {
			return;
		}
		if ( in_array( $post->post_type, $this->excluded_post_types, true ) ) {
			return;
		}

		if ( $this->is_post_indexable( $post ) ) {
			$this->index_post( $post );
		} else {
			// Jika berubah ke draft/private/password-protected, segera hapus dari indeks publik
			$this->delete_by_source_key( 'post:' . $post_id );
		}
		$this->bump_cache_version();
	}

	/**
	 * Hook delete/trash post.
	 *
	 * @param int $post_id ID post.
	 */
	public function on_delete_post( $post_id ) {
		$this->delete_by_source_key( 'post:' . (int) $post_id );
		$this->bump_cache_version();
	}

	/**
	 * Hook untrash post.
	 *
	 * @param int $post_id ID post.
	 */
	public function on_untrash_post( $post_id ) {
		$this->index_post( (int) $post_id );
		$this->bump_cache_version();
	}

	/**
	 * Hook saat opsi konten publik situs diperbarui.
	 */
	public function on_site_option_updated() {
		$this->index_site_options_documents();
		foreach ( array( 'sejarah', 'visi-dan-misi', 'struktur-organisasi', 'akreditasi', 'fasilitas', 'lab-sumber-belajar', 'lab-media-pembelajaran', 'pendaftaran-tugas-akhir', 'kontak' ) as $slug ) {
			$p = get_page_by_path( $slug );
			if ( $p ) {
				$this->index_post( $p );
			}
		}
		$this->bump_cache_version();
	}

	/**
	 * Menaikkan versi cache pencarian agar hasil pencarian selalu segar.
	 */
	private function bump_cache_version() {
		update_option( self::VERSION_OPT, (int) get_option( self::VERSION_OPT, 1 ) + 1, false );
	}

	// =========================================================================
	// MESIN PENCARIAN HYBRID (FULLTEXT + TOKEN RANKING + KONTEKS LANJUTAN)
	// =========================================================================

	/**
	 * Mengambil dokumen paling relevan dari database WordPress berdasarkan pertanyaan pengunjung.
	 *
	 * @param string   $query            Pertanyaan pengguna.
	 * @param int      $limit            Jumlah maksimum hasil.
	 * @param string[] $previous_urls    Daftar URL yang direkomendasikan pada giliran sebelumnya.
	 * @return array<int, array{id:int, object_id:int, post_type:string, type_label:string, title:string, excerpt:string, content:string, url:string, post_date:string, score:float}>
	 */
	public function retrieve( $query, $limit = 4, $previous_urls = array() ) {
		global $wpdb;
		$this->ensure_table();

		$limit     = max( 1, min( 8, (int) $limit ) );
		$query     = trim( wp_strip_all_tags( (string) $query ) );
		$table     = $this->get_table_name();
		$cache_ver = (int) get_option( self::VERSION_OPT, 1 );

		// 1. Resolusi pertanyaan lanjutan (mis. "jelaskan yang pertama", "nomor 2", "yang tadi")
		$followup = $this->resolve_followup_reference( $query, $previous_urls );
		if ( ! empty( $followup ) ) {
			return $this->verify_live_public_rows( array_slice( $followup, 0, $limit ) );
		}

		// Cek cache transient (5 menit)
		$cache_key = 'waa_rag_' . $cache_ver . '_' . md5( strtolower( $query ) . '|' . $limit );
		$cached    = get_transient( $cache_key );
		if ( is_array( $cached ) ) {
			return $this->verify_live_public_rows( $cached );
		}

		$q_lower        = mb_strtolower( $query, 'UTF-8' );
		$is_latest_ask  = (bool) preg_match( '/\b(terbaru|terkini|latest|berita\s+terbaru|artikel\s+terbaru|informasi\s+terbaru)\b/iu', $q_lower );
		$is_contact_ask = (bool) preg_match( '/\b(kontak|(?:meng)?hubungi|alamat|lokasi|telepon|whatsapp|wa|email|jam\s+layanan|kantor)\b/iu', $q_lower );
		$is_service_ask = (bool) preg_match( '/\b(layanan|fasilitas|apa\s+saja\s+yang\s+tersedia)\b/iu', $q_lower );

		$tokens = $this->tokenize_query( $q_lower );
		$scored = array();

		// 2. Pencarian FULLTEXT MySQL/MariaDB (jika ada kata kunci bermakna)
		if ( ! empty( $tokens ) ) {
			$ft_query = implode( ' ', $tokens );
			$ft_rows  = $wpdb->get_results(
				$wpdb->prepare(
					"SELECT id, source_key, object_id, post_type, type_label, title, excerpt, content, terms_text, url, post_date,
					        MATCH(title, content, terms_text) AGAINST (%s IN NATURAL LANGUAGE MODE) AS ft_score
					 FROM {$table}
					 WHERE MATCH(title, content, terms_text) AGAINST (%s IN NATURAL LANGUAGE MODE) > 0
					 ORDER BY ft_score DESC
					 LIMIT 24",
					$ft_query,
					$ft_query
				),
				ARRAY_A
			);

			if ( is_array( $ft_rows ) ) {
				foreach ( $ft_rows as $row ) {
					$row['score']         = (float) $row['ft_score'] * 3.0;
					$scored[ $row['id'] ] = $row;
				}
			}

			// 3. Pencarian token berbobot (menangkap kata pendek < 4 huruf seperti "CPL", "TA", "Lab", "S1", "WA")
			$like_clauses = array();
			$like_params  = array();
			foreach ( array_slice( $tokens, 0, 6 ) as $tok ) {
				$like           = '%' . $wpdb->esc_like( $tok ) . '%';
				$like_clauses[] = '(title LIKE %s OR terms_text LIKE %s OR type_label LIKE %s OR content LIKE %s)';
				$like_params[]  = $like;
				$like_params[]  = $like;
				$like_params[]  = $like;
				$like_params[]  = $like;
			}

			if ( ! empty( $like_clauses ) ) {
				$sql_like  = "SELECT id, source_key, object_id, post_type, type_label, title, excerpt, content, terms_text, url, post_date
					FROM {$table}
					WHERE " . implode( ' OR ', $like_clauses ) . ' LIMIT 50';
				$like_rows = $wpdb->get_results( $wpdb->prepare( $sql_like, $like_params ), ARRAY_A );

				if ( is_array( $like_rows ) ) {
					foreach ( $like_rows as $row ) {
						$bonus      = 0.0;
						$title_hits = 0;
						$t_low      = mb_strtolower( $row['title'], 'UTF-8' );
						$c_low      = mb_strtolower( $row['content'], 'UTF-8' );
						$m_low      = mb_strtolower( $row['terms_text'] . ' ' . $row['type_label'], 'UTF-8' );

						foreach ( $tokens as $tok ) {
							if ( false !== mb_strpos( $t_low, $tok, 0, 'UTF-8' ) ) {
								$bonus += 9.0;
								++$title_hits;
							}
							if ( false !== mb_strpos( $m_low, $tok, 0, 'UTF-8' ) ) {
								$bonus += 5.0;
							}
							if ( false !== mb_strpos( $c_low, $tok, 0, 'UTF-8' ) ) {
								$bonus += 1.5;
							}
						}

						// Bonus ekstra bila >= 2 kata kunci cocok di judul dokumen
						if ( $title_hits >= 2 ) {
							$bonus += 12.0;
						}

						if ( isset( $scored[ $row['id'] ] ) ) {
							$scored[ $row['id'] ]['score'] += $bonus;
						} else {
							$row['score']         = $bonus;
							$scored[ $row['id'] ] = $row;
						}
					}
				}
			}
		}

		// Redam skor dokumen profil umum (opt:site_profile) bila bukan pertanyaan umum layanan/profil,
		// agar laman spesifik (Visi & Misi, Lab, Dosen, Kurikulum) selalu menempati peringkat teratas.
		if ( ! $is_service_ask ) {
			foreach ( $scored as $sid => $srow ) {
				if ( isset( $srow['source_key'] ) && 'opt:site_profile' === $srow['source_key'] ) {
					$scored[ $sid ]['score'] = (float) $srow['score'] * 0.35;
				}
			}
		}

		// 4. Boost khusus intent: Berita/Artikel/Informasi Terbaru
		if ( $is_latest_ask ) {
			$recent_rows = $wpdb->get_results(
				"SELECT id, source_key, object_id, post_type, type_label, title, excerpt, content, terms_text, url, post_date
				 FROM {$table}
				 WHERE post_type IN ('post', 'buku', 'penelitian', 'kalender_akademik')
				 ORDER BY CASE WHEN post_type = 'post' THEN 0 ELSE 1 END, post_date DESC
				 LIMIT 8",
				ARRAY_A
			);
			if ( is_array( $recent_rows ) ) {
				$rank = 35.0;
				foreach ( $recent_rows as $row ) {
					$boost = ( 'post' === $row['post_type'] ) ? $rank + 15.0 : $rank;
					if ( isset( $scored[ $row['id'] ] ) ) {
						$scored[ $row['id'] ]['score'] += $boost;
					} else {
						$row['score']         = $boost;
						$scored[ $row['id'] ] = $row;
					}
					$rank = max( 8.0, $rank - 3.0 );
				}
			}
		}

		// 5. Boost khusus intent: Kontak / Hubungi Kami
		if ( $is_contact_ask ) {
			$contact_rows = $wpdb->get_results(
				"SELECT id, source_key, object_id, post_type, type_label, title, excerpt, content, terms_text, url, post_date
				 FROM {$table}
				 WHERE source_key = 'opt:contact' OR url LIKE '%/kontak%'
				 LIMIT 3",
				ARRAY_A
			);
			if ( is_array( $contact_rows ) ) {
				foreach ( $contact_rows as $row ) {
					$boost = ( isset( $row['source_key'] ) && 'opt:contact' === $row['source_key'] ) ? 45.0 : 30.0;
					if ( isset( $scored[ $row['id'] ] ) ) {
						$scored[ $row['id'] ]['score'] += $boost;
					} else {
						$row['score']         = $boost;
						$scored[ $row['id'] ] = $row;
					}
				}
			}
		}

		// 6. Boost khusus intent: Layanan & Fasilitas
		if ( $is_service_ask ) {
			$srv_rows = $wpdb->get_results(
				"SELECT id, source_key, object_id, post_type, type_label, title, excerpt, content, terms_text, url, post_date
				 FROM {$table}
				 WHERE source_key IN ('opt:site_profile', 'opt:contact')
				    OR url LIKE '%/fasilitas%'
				    OR url LIKE '%/pendaftaran-tugas-akhir%'
				    OR url LIKE '%/panduan-tugas-akhir%'
				 LIMIT 6",
				ARRAY_A
			);
			if ( is_array( $srv_rows ) ) {
				foreach ( $srv_rows as $row ) {
					if ( isset( $scored[ $row['id'] ] ) ) {
						$scored[ $row['id'] ]['score'] += 18.0;
					} else {
						$row['score']         = 18.0;
						$scored[ $row['id'] ] = $row;
					}
				}
			}
		}

		// 7. Hook opsional vector reranking jika embedding aktif
		$results = array_values( $scored );
		$results = apply_filters( 'waa_vector_rerank', $results, $query );

		// Urutkan berdasarkan skor relevansi tertinggi lalu tanggal terbaru
		usort(
			$results,
			function ( $a, $b ) {
				if ( (float) $a['score'] === (float) $b['score'] ) {
					return strcmp( (string) $b['post_date'], (string) $a['post_date'] );
				}
				return ( (float) $b['score'] <=> (float) $a['score'] );
			}
		);

		// Deduplikasi URL agar kartu rekomendasi selalu bervariasi & tidak ganda
		$deduped   = array();
		$seen_urls = array();
		foreach ( $results as $item ) {
			if ( (float) $item['score'] < 1.5 ) {
				continue;
			}
			$u_key = untrailingslashit( strtolower( (string) $item['url'] ) );
			if ( '' !== $u_key && isset( $seen_urls[ $u_key ] ) && 'site_info' !== $item['post_type'] ) {
				// Izinkan maks 1 entri per URL jika bukan pertanyaan katalog spesifik
				continue;
			}
			$seen_urls[ $u_key ] = true;
			$deduped[]           = $item;
			if ( count( $deduped ) >= $limit ) {
				break;
			}
		}

		set_transient( $cache_key, $deduped, 5 * MINUTE_IN_SECONDS );
		return $this->verify_live_public_rows( $deduped );
	}

	/**
	 * Menyelesaikan pertanyaan lanjutan yang merujuk ke hasil rekomendasi sebelumnya
	 * (mis. "jelaskan yang pertama", "nomor 2", "yang terakhir", "detailnya").
	 *
	 * @param string   $query         Pertanyaan pengguna.
	 * @param string[] $previous_urls URL rekomendasi dari giliran sebelumnya.
	 * @return array
	 */
	private function resolve_followup_reference( $query, $previous_urls ) {
		global $wpdb;
		if ( empty( $previous_urls ) || ! is_array( $previous_urls ) ) {
			return array();
		}

		$q = mb_strtolower( $query, 'UTF-8' );
		$target_index = null;

		if ( preg_match( '/\b(pertama|ke[\s-]?1|nomor\s*1|no\.?\s*1|#1)\b/iu', $q ) ) {
			$target_index = 0;
		} elseif ( preg_match( '/\b(kedua|ke[\s-]?2|nomor\s*2|no\.?\s*2|#2)\b/iu', $q ) ) {
			$target_index = 1;
		} elseif ( preg_match( '/\b(ketiga|ke[\s-]?3|nomor\s*3|no\.?\s*3|#3)\b/iu', $q ) ) {
			$target_index = 2;
		} elseif ( preg_match( '/\b(keempat|ke[\s-]?4|nomor\s*4|no\.?\s*4|#4)\b/iu', $q ) ) {
			$target_index = 3;
		} elseif ( preg_match( '/\b(terakhir)\b/iu', $q ) ) {
			$target_index = count( $previous_urls ) - 1;
		}

		$table = $this->get_table_name();

		if ( null !== $target_index && isset( $previous_urls[ $target_index ] ) ) {
			$url = esc_url_raw( (string) $previous_urls[ $target_index ] );
			$row = $wpdb->get_row(
				$wpdb->prepare(
					"SELECT id, object_id, post_type, type_label, title, excerpt, content, terms_text, url, post_date, 50.0 AS score
					 FROM {$table}
					 WHERE url = %s
					 LIMIT 1",
					$url
				),
				ARRAY_A
			);
			return $row ? array( $row ) : array();
		}

		// Jika pertanyaan singkat bersifat lanjutan ("jelaskan lebih lanjut", "detailnya", "maksudnya")
		if ( mb_strlen( $q, 'UTF-8' ) <= 55 && preg_match( '/\b(jelaskan|detail|lanjut|maksudnya|ringkas|tadi|tersebut|itu)\b/iu', $q ) ) {
			$clean_urls = array();
			foreach ( array_slice( $previous_urls, 0, 3 ) as $pu ) {
				$clean_urls[] = esc_url_raw( (string) $pu );
			}
			if ( ! empty( $clean_urls ) ) {
				$placeholders = implode( ',', array_fill( 0, count( $clean_urls ), '%s' ) );
				$rows         = $wpdb->get_results(
					$wpdb->prepare(
						"SELECT id, object_id, post_type, type_label, title, excerpt, content, terms_text, url, post_date, 40.0 AS score
						 FROM {$table}
						 WHERE url IN ({$placeholders})
						 LIMIT 3",
						$clean_urls
					),
					ARRAY_A
				);
				return is_array( $rows ) ? $rows : array();
			}
		}

		return array();
	}

	/**
	 * Verifikasi real-time sebelum data dikirim ke AI/pengunjung:
	 * Memastikan setiap item masih berstatus publish, tanpa sandi, dan URL asli get_permalink().
	 *
	 * @param array $rows Baris hasil pencarian.
	 * @return array
	 */
	private function verify_live_public_rows( $rows ) {
		$verified = array();
		foreach ( $rows as $row ) {
			$obj_id = isset( $row['object_id'] ) ? (int) $row['object_id'] : 0;
			if ( $obj_id > 0 && 'site_info' !== $row['post_type'] ) {
				$live_post = get_post( $obj_id );
				if ( ! $this->is_post_indexable( $live_post ) ) {
					$this->delete_by_source_key( 'post:' . $obj_id );
					continue;
				}
				// Pastikan URL selalu permalink asli WordPress terbaru
				$row['url'] = $this->resolve_post_url( $live_post );
			}
			if ( empty( $row['url'] ) ) {
				$row['url'] = home_url( '/' );
			}
			$verified[] = $row;
		}
		return $verified;
	}

	/**
	 * Ringkasan jumlah dokumen yang terindeks per tipe.
	 *
	 * @return array{total:int, by_type:array}
	 */
	public function get_index_summary() {
		global $wpdb;
		$this->ensure_table();
		$table   = $this->get_table_name();
		$total   = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" );
		$by_type = $wpdb->get_results( "SELECT type_label, COUNT(*) AS cnt FROM {$table} GROUP BY type_label ORDER BY cnt DESC", ARRAY_A );
		return array(
			'total'   => $total,
			'by_type' => is_array( $by_type ) ? $by_type : array(),
		);
	}

	// =========================================================================
	// HELPER EKSTRAKSI KONTEN & TOKENISASI
	// =========================================================================

	/**
	 * Menentukan URL permalink asli WordPress untuk post/CPT.
	 *
	 * @param WP_Post $post Objek post.
	 * @return string
	 */
	private function resolve_post_url( $post ) {
		if ( isset( $this->catalog_cpts[ $post->post_type ] ) ) {
			$slug   = $this->catalog_cpts[ $post->post_type ]['page_slug'];
			$parent = get_page_by_path( $slug );
			if ( $parent && 'publish' === $parent->post_status ) {
				return (string) get_permalink( $parent->ID );
			}
			return home_url( '/' . trim( $slug, '/' ) . '/' );
		}

		$permalink = get_permalink( $post->ID );
		return $permalink ? (string) $permalink : home_url( '/' );
	}

	/**
	 * Label tipe konten yang mudah dipahami pengunjung.
	 *
	 * @param WP_Post $post Objek post.
	 * @return string
	 */
	private function resolve_type_label( $post ) {
		if ( 'post' === $post->post_type ) {
			$cats = get_the_category( $post->ID );
			if ( ! empty( $cats ) && ! is_wp_error( $cats ) ) {
				return $cats[0]->name;
			}
			return 'Artikel & Berita';
		}
		if ( 'page' === $post->post_type ) {
			return 'Laman Informasi';
		}
		if ( isset( $this->catalog_cpts[ $post->post_type ] ) ) {
			return $this->catalog_cpts[ $post->post_type ]['label'];
		}
		$obj = get_post_type_object( $post->post_type );
		return ( $obj && ! empty( $obj->labels->singular_name ) ) ? $obj->labels->singular_name : ucfirst( $post->post_type );
	}

	/**
	 * Mengekstrak kategori, tag, dan taksonomi publik.
	 *
	 * @param WP_Post $post Objek post.
	 * @return string
	 */
	private function extract_terms_text( $post ) {
		$taxonomies = get_object_taxonomies( $post->post_type, 'objects' );
		$names      = array();
		foreach ( $taxonomies as $tax ) {
			if ( empty( $tax->public ) ) {
				continue;
			}
			$terms = get_the_terms( $post->ID, $tax->name );
			if ( is_array( $terms ) ) {
				foreach ( $terms as $t ) {
					$names[] = $t->name;
				}
			}
		}
		return implode( ', ', array_unique( $names ) );
	}

	/**
	 * Mengekstrak metadata publik yang aman (tidak pernah mengambil meta privat berawalan "_" atau nomor HP pribadi).
	 *
	 * @param WP_Post $post Objek post.
	 * @return string
	 */
	private function extract_public_meta_text( $post ) {
		$lines = array();

		if ( isset( $this->catalog_cpts[ $post->post_type ] ) ) {
			foreach ( $this->catalog_cpts[ $post->post_type ]['fields'] as $key ) {
				$val = get_post_meta( $post->ID, $key, true );
				if ( is_scalar( $val ) && '' !== trim( (string) $val ) ) {
					$label   = ucwords( str_replace( '_', ' ', $key ) );
					$lines[] = $label . ': ' . $this->clean_text( (string) $val );
				}
			}
			return implode( '; ', $lines );
		}

		// Untuk CPT publik lain (buku, pengabdian, publikasi, media), ambil hanya meta publik non-sensitif
		$all_meta = get_post_meta( $post->ID );
		if ( ! is_array( $all_meta ) ) {
			return '';
		}
		$blocked_meta = array( 'ip_address', 'no_hp', 'password', 'secret', 'token', 'api_key', 'mail_sent' );

		foreach ( $all_meta as $mkey => $mvals ) {
			if ( 0 === strpos( $mkey, '_' ) ) {
				continue;
			}
			$mkey_low = strtolower( $mkey );
			$skip     = false;
			foreach ( $blocked_meta as $bm ) {
				if ( false !== strpos( $mkey_low, $bm ) ) {
					$skip = true;
					break;
				}
			}
			if ( $skip ) {
				continue;
			}
			$val = isset( $mvals[0] ) ? maybe_unserialize( $mvals[0] ) : '';
			if ( is_scalar( $val ) && '' !== trim( (string) $val ) && ! is_numeric( $val ) ) {
				$clean = $this->clean_text( (string) $val );
				if ( '' !== $clean && 0 !== strpos( $clean, 'http' ) ) {
					$label   = ucwords( str_replace( '_', ' ', $mkey ) );
					$lines[] = $label . ': ' . substr( $clean, 0, 500 );
				}
			}
		}

		return implode( '; ', $lines );
	}

	/**
	 * Mengekstrak konten dinamis halaman tema Sosiologi (bila helper tema tersedia).
	 *
	 * @param string $slug Slug halaman.
	 * @return string
	 */
	private function extract_dynamic_page_content( $slug ) {
		$parts = array();

		if ( 'akreditasi' === $slug && function_exists( 'sosiologi_get_akreditasi' ) ) {
			$akr = sosiologi_get_akreditasi();
			if ( is_array( $akr ) ) {
				if ( ! empty( $akr['judul'] ) ) {
					$parts[] = $this->clean_text( (string) $akr['judul'] );
				}
				if ( ! empty( $akr['deskripsi'] ) ) {
					$parts[] = $this->clean_text( (string) $akr['deskripsi'] );
				}
				if ( ! empty( $akr['no_sk'] ) ) {
					$parts[] = 'No. SK Akreditasi: ' . $this->clean_text( (string) $akr['no_sk'] );
				}
				if ( ! empty( $akr['peringkat'] ) ) {
					$parts[] = 'Peringkat Akreditasi: ' . $this->clean_text( (string) $akr['peringkat'] );
				}
				if ( ! empty( $akr['lembaga'] ) ) {
					$parts[] = 'Lembaga Akreditasi: ' . $this->clean_text( (string) $akr['lembaga'] );
				}
				if ( ! empty( $akr['berlaku_hingga_text'] ) ) {
					$parts[] = 'Berlaku Hingga: ' . $this->clean_text( (string) $akr['berlaku_hingga_text'] );
				}
			}
		}

		if ( 'visi-dan-misi' === $slug && function_exists( 'sosiologi_get_visi_misi' ) ) {
			$vm = sosiologi_get_visi_misi();
			if ( is_array( $vm ) ) {
				if ( ! empty( $vm['visi'] ) ) {
					$parts[] = 'Visi: ' . $this->clean_text( (string) $vm['visi'] );
				}
				if ( ! empty( $vm['misi'] ) && is_array( $vm['misi'] ) ) {
					$parts[] = 'Misi: ' . implode( '; ', array_map( array( $this, 'clean_text' ), $vm['misi'] ) );
				}
				if ( ! empty( $vm['tujuan'] ) && is_array( $vm['tujuan'] ) ) {
					$parts[] = 'Tujuan: ' . implode( '; ', array_map( array( $this, 'clean_text' ), $vm['tujuan'] ) );
				}
			}
		}

		if ( function_exists( 'sosiologi_get_pages_content' ) ) {
			$pc  = sosiologi_get_pages_content();
			$map = array(
				'sejarah'                 => 'sejarah',
				'struktur-organisasi'     => 'struktur_organisasi',
				'fasilitas'               => 'fasilitas',
				'lab-sumber-belajar'      => 'lab_sumber_belajar',
				'lab-media-pembelajaran'  => 'lab_media_pembelajaran',
				'pendaftaran-tugas-akhir' => 'pendaftaran_ta',
			);
			if ( isset( $map[ $slug ] ) && ! empty( $pc[ $map[ $slug ] ] ) && is_array( $pc[ $map[ $slug ] ] ) ) {
				$sec = $pc[ $map[ $slug ] ];
				foreach ( array( 'title', 'subtitle', 'description', 'timeline_title', 'timeline_subtitle', 'cta_description' ) as $k ) {
					if ( ! empty( $sec[ $k ] ) ) {
						$parts[] = $this->clean_text( (string) $sec[ $k ] );
					}
				}
				if ( ! empty( $sec['paragraphs'] ) && is_array( $sec['paragraphs'] ) ) {
					foreach ( $sec['paragraphs'] as $p ) {
						$parts[] = $this->clean_text( (string) $p );
					}
				}
				if ( ! empty( $sec['features'] ) && is_array( $sec['features'] ) ) {
					foreach ( $sec['features'] as $f ) {
						if ( ! empty( $f['title'] ) ) {
							$parts[] = $this->clean_text( $f['title'] . ': ' . ( $f['desc'] ?? '' ) );
						}
					}
				}
				if ( ! empty( $sec['info_cards'] ) && is_array( $sec['info_cards'] ) ) {
					foreach ( $sec['info_cards'] as $ic ) {
						if ( ! empty( $ic['title'] ) ) {
							$parts[] = $this->clean_text( $ic['title'] . ': ' . ( $ic['desc'] ?? '' ) );
						}
					}
				}
			}
		}

		return implode( "\n", array_filter( $parts ) );
	}

	/**
	 * Membersihkan shortcode, HTML, dan spasi berlebih menjadi teks polos aman.
	 *
	 * @param string $text Teks mentah.
	 * @return string
	 */
	private function clean_text( $text ) {
		$text = strip_shortcodes( (string) $text );
		$text = wp_strip_all_tags( $text );
		$text = html_entity_decode( $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		$text = preg_replace( '/\s+/u', ' ', $text );
		return trim( (string) $text );
	}

	/**
	 * Memecah pertanyaan pengguna menjadi token pencarian bermakna (menghapus stopword Bahasa Indonesia).
	 *
	 * @param string $query Pertanyaan huruf kecil.
	 * @return string[]
	 */
	private function tokenize_query( $query ) {
		$clean = preg_replace( '/[^\p{L}\p{N}\s]/u', ' ', $query );
		$raw   = preg_split( '/\s+/u', trim( (string) $clean ) );
		if ( ! is_array( $raw ) ) {
			return array();
		}

		$stopwords = array(
			'apa', 'saja', 'yang', 'dan', 'atau', 'di', 'ke', 'dari', 'untuk', 'pada', 'ini', 'itu',
			'saya', 'aku', 'kami', 'kita', 'anda', 'kamu', 'ingin', 'mau', 'bisa', 'dapat', 'ada',
			'bagaimana', 'cara', 'dimana', 'kapan', 'siapa', 'mengapa', 'kenapa', 'tentang', 'mengenai',
			'tampilkan', 'cari', 'carikan', 'berikan', 'tolong', 'mohon', 'halo', 'hai', 'selamat',
			'website', 'situs', 'web', 'halaman', 'informasi', 'info', 'tertentu', 'tersedia', 'dengan', 'adalah',
		);

		$tokens = array();
		foreach ( $raw as $word ) {
			if ( mb_strlen( $word, 'UTF-8' ) < 2 ) {
				continue;
			}
			if ( in_array( $word, $stopwords, true ) ) {
				continue;
			}
			$tokens[] = $word;
		}
		return array_values( array_unique( $tokens ) );
	}
}
