<?php
/**
 * Sosiologi FISIP UNTAD Functions
 */

// Muat modul inti Portal Sosiologi (Role, Site Options, CPT, Excel, Admin Portal, Login UI, WP-Admin Theme)
foreach ( array(
    '/inc/roles-capabilities.php',
    '/inc/site-options.php',
    '/inc/cpt-registry.php',
    '/inc/excel-manager.php',
    '/inc/admin-portal.php',
    '/inc/login-customizer.php',
    '/inc/admin-theme.php',
    '/inc/security-hardening.php',
    '/inc/security-monitor.php',
) as $sosiologi_inc_file ) {
    $sosiologi_inc_path = get_template_directory() . $sosiologi_inc_file;
    if ( file_exists( $sosiologi_inc_path ) ) {
        require_once $sosiologi_inc_path;
    }
}

// ============================================================
// SECURITY HARDENING
// ============================================================

// 0a. Sembunyikan versi WordPress dari kode HTML (meta generator) dan feed.
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

// 0b. Hapus nomor versi dari query string file CSS/JS bawaan WP (?ver=x.x)
// agar tidak memudahkan scanner otomatis menebak versi WordPress yang dipakai.
// File tema sendiri tetap memakai ?ver=filemtime agar browser tidak nyangkut di cache CSS/JS lama.
function sosiologi_remove_asset_version( $src ) {
    if ( is_admin() || empty( $src ) ) {
        return $src;
    }
    if ( false !== strpos( $src, get_template_directory_uri() ) ) {
        return $src;
    }
    return remove_query_arg( 'ver', $src );
}
add_filter( 'script_loader_src', 'sosiologi_remove_asset_version' );
add_filter( 'style_loader_src', 'sosiologi_remove_asset_version' );

// 0c. Nonaktifkan XML-RPC. Tidak dipakai (tidak ada app mobile/Jetpack),
// dan merupakan vektor umum untuk brute force serta pingback DDoS.
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'wp_headers', function ( $headers ) {
    unset( $headers['X-Pingback'] );
    return $headers;
} );
remove_action( 'wp_head', 'rsd_link' );          // Really Simple Discovery link (dipakai XML-RPC discovery)
remove_action( 'wp_head', 'wlwmanifest_link' );  // Windows Live Writer manifest

// 0d. Cegah enumerasi username lewat REST API (/wp-json/wp/v2/users) dan ?author=N
// untuk pengunjung yang belum login. Mencegah pengumpulan username untuk credential stuffing.
add_filter( 'rest_endpoints', function ( $endpoints ) {
    if ( ! is_user_logged_in() ) {
        unset( $endpoints['/wp/v2/users'] );
        unset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
    }
    return $endpoints;
} );

add_action( 'template_redirect', function () {
    if ( is_user_logged_in() ) {
        return;
    }
    // Blokir akses ?author=N di URL (metode lama untuk menebak username via redirect slug).
    if ( isset( $_GET['author'] ) && is_numeric( $_GET['author'] ) ) {
        wp_safe_redirect( home_url( '/' ), 301 );
        exit;
    }
} );

// 0e. Brute-force lockout progresif, 2FA (TOTP), Anti-JUDOL Shield,
//     notifikasi akun admin baru, dan monitoring integritas dikelola secara modular
//     di inc/security-hardening.php dan inc/security-monitor.php.

// ============================================================
// END SECURITY HARDENING
// ============================================================

// ============================================================
// STATISTIK PENGUNJUNG (untuk widget di footer)
// ============================================================
//
// Disimpan di wp_options (tanpa tabel/plugin tambahan):
// - sosiologi_stats_total_visitors  : total pengunjung unik sepanjang waktu
// - sosiologi_stats_total_pageviews : total halaman dilihat sepanjang waktu
// - sosiologi_stats_daily           : { date, visitors, pageviews } untuk hari ini
//
// "Pengunjung unik" dideteksi lewat cookie (bukan tracking super presisi,
// cukup akurat untuk widget statistik publik seperti ini).

function sosiologi_track_visitor_stats() {
    // Hanya hitung permintaan halaman front-end biasa.
    if ( is_admin() || wp_doing_ajax() || wp_doing_cron() || headers_sent() ) {
        return;
    }
    if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
        return;
    }
    // Jangan hitung request untuk file feed/XML-RPC dsb.
    if ( is_feed() ) {
        return;
    }

    $today = current_time( 'Y-m-d' );

    $daily = get_option( 'sosiologi_stats_daily' );
    if ( ! is_array( $daily ) || ! isset( $daily['date'] ) || $daily['date'] !== $today ) {
        $daily = array( 'date' => $today, 'visitors' => 0, 'pageviews' => 0 );
    }

    // Setiap request halaman dihitung sebagai 1 page view.
    $daily['pageviews']++;
    $total_pageviews = (int) get_option( 'sosiologi_stats_total_pageviews', 0 );
    update_option( 'sosiologi_stats_total_pageviews', $total_pageviews + 1, false );

    $is_new_today = ! isset( $_COOKIE['sosiologi_last_visit_day'] ) || $_COOKIE['sosiologi_last_visit_day'] !== $today;
    $is_new_ever  = ! isset( $_COOKIE['sosiologi_ever_visited'] );

    if ( $is_new_today ) {
        $daily['visitors']++;
        setcookie( 'sosiologi_last_visit_day', $today, time() + DAY_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );
    }

    if ( $is_new_ever ) {
        $total_visitors = (int) get_option( 'sosiologi_stats_total_visitors', 0 );
        update_option( 'sosiologi_stats_total_visitors', $total_visitors + 1, false );
        setcookie( 'sosiologi_ever_visited', '1', time() + YEAR_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );
    }

    update_option( 'sosiologi_stats_daily', $daily, false );
}
add_action( 'template_redirect', 'sosiologi_track_visitor_stats' );

/**
 * Ambil data statistik pengunjung untuk ditampilkan (misalnya di footer).
 *
 * @return array{today_visitors:int,today_pageviews:int,total_visitors:int,total_pageviews:int}
 */
function sosiologi_get_visitor_stats() {
    $today = current_time( 'Y-m-d' );
    $daily = get_option( 'sosiologi_stats_daily' );

    if ( ! is_array( $daily ) || ! isset( $daily['date'] ) || $daily['date'] !== $today ) {
        $daily = array( 'date' => $today, 'visitors' => 0, 'pageviews' => 0 );
    }

    return array(
        'today_visitors'  => (int) $daily['visitors'],
        'today_pageviews' => (int) $daily['pageviews'],
        'total_visitors'  => (int) get_option( 'sosiologi_stats_total_visitors', 0 ),
        'total_pageviews' => (int) get_option( 'sosiologi_stats_total_pageviews', 0 ),
    );
}
// ============================================================
// END STATISTIK PENGUNJUNG
// ============================================================

// ============================================================
// VISI & MISI (dinamis, bisa diedit admin)
// ============================================================
//
// Disimpan sebagai satu option di wp_options:
// - sosiologi_visi_misi => array( 'visi' => string, 'misi_intro' => string, 'misi' => array<string> )
//
// Admin mengelola isinya lewat menu "Visi & Misi" di dashboard.
// Template VisidanMisiTemplate.php memanggil sosiologi_get_visi_misi()
// untuk menampilkan isi terbaru.

define( 'SOSIOLOGI_VISI_MISI_OPTION', 'sosiologi_visi_misi' );

/**
 * Isi bawaan (dipakai kalau option belum pernah diisi admin).
 */
function sosiologi_get_default_visi_misi() {
    return array(
        'visi'       => 'Unggul dalam Riset dan Desain Sosial menuju Masyarakat Transformatif yang Berwawasan Lingkungan Hidup.',
        'misi_intro' => 'Untuk mewujudkan visi tersebut, Program Studi Sosiologi menetapkan langkah-langkah strategis sebagai berikut:',
        'misi'       => array(
            'Mengembangkan kurikulum yang relevan dengan perkembangan ilmu sosial dan memiliki sensitifitas lokal serta berwawasan lingkungan.',
            'Mengembangkan pendidikan keilmuan sosiologi yang kritis, kreatif, adaptif, inovatif dan berdaya saing dalam skala regional dan nasional.',
            'Mensinergikan pengajaran, penelitian, pengabdian masyarakat, serta publikasi ilmiah yang berkonstribusi untuk pengembangan keilmuan sosiologi yang bermanfaat bagi masyarakat serta berwawasan lingkungan.',
            'Perluasan dan pengembangan jaringan kerjasama lintas institusi berbasis Merdeka Belajar Kampus Merdeka.',
        ),
    );
}

/**
 * Ambil data Visi & Misi terbaru (hasil isian admin, atau default kalau belum pernah disimpan).
 *
 * @return array{visi:string,misi_intro:string,misi:array<string>}
 */
function sosiologi_get_visi_misi() {
    $default = sosiologi_get_default_visi_misi();
    $data    = get_option( SOSIOLOGI_VISI_MISI_OPTION );

    if ( ! is_array( $data ) ) {
        return $default;
    }

    $data = wp_parse_args( $data, $default );

    if ( empty( $data['misi'] ) || ! is_array( $data['misi'] ) ) {
        $data['misi'] = $default['misi'];
    }

    return $data;
}

// --- Menu admin ---
add_action( 'admin_menu', function () {
    add_menu_page(
        'Visi & Misi',
        'Visi & Misi',
        'manage_options',
        'sosiologi-visi-misi',
        'sosiologi_render_visi_misi_page',
        'dashicons-flag',
        58
    );
} );

function sosiologi_render_visi_misi_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'Anda tidak memiliki izin untuk mengakses halaman ini.', 'sosiologi' ) );
    }

    $data = sosiologi_get_visi_misi();
    ?>
    <div class="wrap">
        <h1>Visi &amp; Misi</h1>
        <p>Isi di bawah ini akan tampil otomatis di halaman <strong>Visi dan Misi</strong> pada website.</p>

        <?php if ( isset( $_GET['tersimpan'] ) && '1' === $_GET['tersimpan'] ) : ?>
            <div class="notice notice-success is-dismissible"><p>Visi &amp; Misi berhasil disimpan.</p></div>
        <?php endif; ?>

        <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
            <input type="hidden" name="action" value="sosiologi_save_visi_misi">
            <?php wp_nonce_field( 'sosiologi_visi_misi_nonce', 'sosiologi_visi_misi_nonce_field' ); ?>

            <h2>Visi</h2>
            <p>
                <textarea name="visi" rows="4" class="large-text" style="max-width:700px;"><?php echo esc_textarea( $data['visi'] ); ?></textarea>
            </p>

            <h2>Misi</h2>
            <p>
                <label for="sosiologi-misi-intro"><strong>Kalimat pengantar Misi</strong></label><br>
                <input type="text" id="sosiologi-misi-intro" name="misi_intro" class="large-text" style="max-width:700px;" value="<?php echo esc_attr( $data['misi_intro'] ); ?>">
            </p>

            <table class="widefat striped" id="sosiologi-misi-table" style="max-width:800px;">
                <thead>
                    <tr>
                        <th style="width:50px;">No</th>
                        <th>Isi Poin Misi</th>
                        <th style="width:70px;"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $data['misi'] as $i => $item ) : ?>
                    <tr>
                        <td class="sosiologi-misi-number"><?php echo (int) ( $i + 1 ); ?></td>
                        <td><textarea name="misi[]" rows="2" class="large-text"><?php echo esc_textarea( $item ); ?></textarea></td>
                        <td><button type="button" class="button sosiologi-misi-remove">Hapus</button></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p>
                <button type="button" class="button" id="sosiologi-misi-add">+ Tambah Poin Misi</button>
            </p>

            <?php submit_button( 'Simpan Visi & Misi' ); ?>
        </form>
    </div>

    <template id="sosiologi-misi-row-template">
        <tr>
            <td class="sosiologi-misi-number"></td>
            <td><textarea name="misi[]" rows="2" class="large-text"></textarea></td>
            <td><button type="button" class="button sosiologi-misi-remove">Hapus</button></td>
        </tr>
    </template>

    <script>
    (function () {
        var wrapper = document.getElementById( 'sosiologi-misi-table' );
        if ( ! wrapper ) {
            return;
        }
        var tbody  = wrapper.querySelector( 'tbody' );
        var addBtn = document.getElementById( 'sosiologi-misi-add' );
        var tmpl   = document.getElementById( 'sosiologi-misi-row-template' );

        function renumber() {
            tbody.querySelectorAll( 'tr' ).forEach( function ( row, idx ) {
                row.querySelector( '.sosiologi-misi-number' ).textContent = idx + 1;
            } );
        }

        addBtn.addEventListener( 'click', function () {
            tbody.appendChild( tmpl.content.cloneNode( true ) );
            renumber();
        } );

        tbody.addEventListener( 'click', function ( e ) {
            if ( e.target.classList.contains( 'sosiologi-misi-remove' ) ) {
                if ( tbody.querySelectorAll( 'tr' ).length > 1 ) {
                    e.target.closest( 'tr' ).remove();
                    renumber();
                }
            }
        } );
    })();
    </script>
    <?php
}

// --- Handler simpan (admin-post.php) ---
add_action( 'admin_post_sosiologi_save_visi_misi', function () {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'Anda tidak memiliki izin untuk melakukan ini.', 'sosiologi' ) );
    }
    check_admin_referer( 'sosiologi_visi_misi_nonce', 'sosiologi_visi_misi_nonce_field' );

    $visi       = isset( $_POST['visi'] ) ? sanitize_textarea_field( wp_unslash( $_POST['visi'] ) ) : '';
    $misi_intro = isset( $_POST['misi_intro'] ) ? sanitize_text_field( wp_unslash( $_POST['misi_intro'] ) ) : '';

    $misi_raw = ( isset( $_POST['misi'] ) && is_array( $_POST['misi'] ) ) ? wp_unslash( $_POST['misi'] ) : array();
    $misi     = array();
    foreach ( $misi_raw as $item ) {
        $item = sanitize_textarea_field( $item );
        if ( '' !== trim( $item ) ) {
            $misi[] = $item;
        }
    }

    update_option( SOSIOLOGI_VISI_MISI_OPTION, array(
        'visi'       => $visi,
        'misi_intro' => $misi_intro,
        'misi'       => $misi,
    ) );

    wp_safe_redirect( add_query_arg( 'tersimpan', '1', admin_url( 'admin.php?page=sosiologi-visi-misi' ) ) );
    exit;
} );
// ============================================================
// END VISI & MISI
// ============================================================

// ============================================================
// DOKUMEN PDF DINAMIS (KURIKULUM & CPL)
// ============================================================
//
// Disimpan sebagai option di wp_options (judul, deskripsi, attachment_id).
// File PDF diunggah lewat form admin dan disimpan sebagai attachment
// di Media Library WordPress supaya bisa langsung ditampilkan (preview)
// maupun diunduh di halaman publik.

define( 'SOSIOLOGI_KURIKULUM_OPTION', 'sosiologi_kurikulum' );
define( 'SOSIOLOGI_CPL_OPTION', 'sosiologi_cpl' );
define( 'SOSIOLOGI_AKREDITASI_OPTION', 'sosiologi_akreditasi' );

/**
 * Ambil data dokumen PDF terbaru (judul, deskripsi, dan info file PDF dari Media Library).
 *
 * @return array{judul:string,deskripsi:string,attachment_id:int,url:string,filename:string,filesize:string,updated_at:string}
 */
function sosiologi_get_pdf_document_option( $option_name, $default_judul, $default_deskripsi ) {
    $default = array(
        'judul'         => $default_judul,
        'deskripsi'     => $default_deskripsi,
        'attachment_id' => 0,
    );

    $data = get_option( $option_name );
    $data = is_array( $data ) ? wp_parse_args( $data, $default ) : $default;

    $data['url']        = '';
    $data['filename']   = '';
    $data['filesize']   = '';
    $data['updated_at'] = '';

    $attachment_id = (int) $data['attachment_id'];
    if ( $attachment_id && get_post( $attachment_id ) ) {
        $file_path = get_attached_file( $attachment_id );

        $data['url']      = wp_get_attachment_url( $attachment_id );
        $data['filename'] = $file_path ? basename( $file_path ) : '';

        if ( $file_path && file_exists( $file_path ) ) {
            $data['filesize'] = size_format( filesize( $file_path ), 2 );
        }

        $data['updated_at'] = get_the_modified_date( 'd F Y', $attachment_id );
    }

    return $data;
}

/**
 * Ambil data Kurikulum terbaru (judul, deskripsi, dan info file PDF yang sudah diunggah admin).
 *
 * @return array{judul:string,deskripsi:string,attachment_id:int,url:string,filename:string,filesize:string,updated_at:string}
 */
function sosiologi_get_kurikulum() {
    return sosiologi_get_pdf_document_option(
        SOSIOLOGI_KURIKULUM_OPTION,
        'Kurikulum Program Studi Sosiologi',
        'Kurikulum berbasis KKNI yang mencakup struktur mata kuliah, CPL, RPS, dan panduan akademik lengkap untuk mahasiswa Program Studi Sosiologi.'
    );
}

/**
 * Ambil data CPL terbaru (judul, deskripsi, dan info file PDF yang sudah diunggah admin).
 *
 * @return array{judul:string,deskripsi:string,attachment_id:int,url:string,filename:string,filesize:string,updated_at:string}
 */
function sosiologi_get_cpl() {
    return sosiologi_get_pdf_document_option(
        SOSIOLOGI_CPL_OPTION,
        'Capaian Pembelajaran Lulusan (CPL)',
        'Capaian Pembelajaran Lulusan Program Studi Sosiologi yang mengacu pada Kerangka Kualifikasi Nasional Indonesia (KKNI) level 6 (Sarjana) dan Standar Nasional Pendidikan Tinggi (SN-Dikti).'
    );
}

/**
 * Format tanggal YYYY-MM-DD menjadi format Indonesia (mis. 25 Agustus 2029); biarkan teks bebas tetap tampil utuh.
 *
 * @param string $value Nilai tanggal/teks.
 * @return string
 */
function sosiologi_format_tanggal_id( $value ) {
    $value = trim( (string) $value );
    if ( '' === $value ) {
        return '';
    }
    if ( preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', $value, $m ) ) {
        $bulan = array(
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
        );
        $b = isset( $bulan[ $m[2] ] ) ? $bulan[ $m[2] ] : $m[2];
        return (int) $m[3] . ' ' . $b . ' ' . $m[1];
    }
    return $value;
}

/**
 * Ambil data Akreditasi Program Studi (No. SK, Peringkat, Lembaga, Masa Berlaku, dan file sertifikat PDF/Gambar).
 *
 * @return array
 */
function sosiologi_get_akreditasi() {
    $default = array(
        'judul'          => 'Sertifikat Akreditasi Program Studi Sosiologi',
        'deskripsi'      => 'Informasi resmi peringkat akreditasi, nomor SK, lembaga akreditasi, masa berlaku, serta pratinjau dan unduhan dokumen sertifikat akreditasi Program Studi Sosiologi FISIP Universitas Tadulako.',
        'no_sk'          => '',
        'peringkat'      => 'B',
        'lembaga'        => 'BAN-PT',
        'berlaku_hingga' => '',
        'attachment_id'  => 0,
        'file_url'       => '',
    );

    $saved = get_option( SOSIOLOGI_AKREDITASI_OPTION );
    $data  = is_array( $saved ) ? wp_parse_args( $saved, $default ) : $default;

    $data['url']                 = '';
    $data['download_url']        = '';
    $data['filename']            = '';
    $data['filesize']            = '';
    $data['updated_at']          = '';
    $data['mime_type']           = '';
    $data['is_image']            = false;
    $data['berlaku_hingga_text'] = sosiologi_format_tanggal_id( $data['berlaku_hingga'] );

    $attachment_id = (int) $data['attachment_id'];
    if ( $attachment_id && get_post( $attachment_id ) ) {
        $file_path = get_attached_file( $attachment_id );
        $mime      = (string) get_post_mime_type( $attachment_id );

        $data['url']          = (string) wp_get_attachment_url( $attachment_id );
        $data['download_url'] = $data['url'];
        $data['filename']     = $file_path ? basename( $file_path ) : '';
        $data['mime_type']    = $mime;
        $data['is_image']     = ( 0 === strpos( $mime, 'image/' ) );
        $data['updated_at']   = get_the_modified_date( 'd F Y', $attachment_id );

        if ( $file_path && file_exists( $file_path ) ) {
            $data['filesize'] = size_format( filesize( $file_path ), 2 );
        }
    } elseif ( ! empty( $data['file_url'] ) ) {
        $raw_url   = trim( (string) $data['file_url'] );
        $drive_id  = function_exists( 'sosiologi_extract_drive_image_id' ) ? sosiologi_extract_drive_image_id( $raw_url ) : '';
        $norm_url  = function_exists( 'sosiologi_normalize_image_url' ) ? sosiologi_normalize_image_url( $raw_url ) : esc_url_raw( $raw_url );
        if ( '' !== $norm_url ) {
            $data['url']          = $norm_url;
            $data['download_url'] = '' !== $drive_id ? ( 'https://drive.google.com/uc?export=download&id=' . $drive_id ) : $norm_url;
            $data['filename']     = '' !== $drive_id ? 'Sertifikat Akreditasi (Google Drive)' : basename( (string) wp_parse_url( $norm_url, PHP_URL_PATH ) );
            $is_pdf_ext           = (bool) preg_match( '/\.pdf(\?|$)/i', $norm_url );
            $data['is_image']     = ( '' !== $drive_id ) || ( ! $is_pdf_ext && (bool) preg_match( '/\.(jpe?g|png|webp|gif|svg)(\?|$)/i', $norm_url ) );
            $data['mime_type']    = $data['is_image'] ? 'image/jpeg' : 'application/pdf';
        }
    }

    return $data;
}

/**
 * Render halaman admin upload PDF bersama untuk Kurikulum dan CPL.
 */
function sosiologi_render_pdf_document_admin_page( array $args ) {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'Anda tidak memiliki izin untuk mengakses halaman ini.', 'sosiologi' ) );
    }

    $data = call_user_func( $args['getter'] );
    $slug = $args['slug'];
    ?>
    <div class="wrap">
        <h1><?php echo esc_html( $args['title'] ); ?></h1>
        <p>Judul, deskripsi, dan file PDF di bawah ini akan tampil otomatis di halaman <strong><?php echo esc_html( $args['title'] ); ?></strong> pada website.</p>

        <?php if ( isset( $_GET['tersimpan'] ) && '1' === $_GET['tersimpan'] ) : ?>
            <div class="notice notice-success is-dismissible"><p><?php echo esc_html( $args['title'] ); ?> berhasil disimpan.</p></div>
        <?php elseif ( isset( $_GET['tersimpan'] ) && 'gagal' === $_GET['tersimpan'] ) : ?>
            <div class="notice notice-error is-dismissible"><p>Gagal menyimpan. Pastikan file yang diunggah berformat PDF.</p></div>
        <?php endif; ?>

        <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?php echo esc_attr( $args['action'] ); ?>">
            <?php wp_nonce_field( $args['nonce_action'], $args['nonce_field'] ); ?>

            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="<?php echo esc_attr( $slug ); ?>-judul">Judul</label></th>
                    <td><input type="text" id="<?php echo esc_attr( $slug ); ?>-judul" name="judul" class="large-text" style="max-width:600px;" value="<?php echo esc_attr( $data['judul'] ); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="<?php echo esc_attr( $slug ); ?>-deskripsi">Deskripsi</label></th>
                    <td><textarea id="<?php echo esc_attr( $slug ); ?>-deskripsi" name="deskripsi" rows="4" class="large-text" style="max-width:600px;"><?php echo esc_textarea( $data['deskripsi'] ); ?></textarea></td>
                </tr>
                <tr>
                    <th scope="row">File PDF Saat Ini</th>
                    <td>
                        <?php if ( $data['url'] ) : ?>
                            <p>
                                <strong><?php echo esc_html( $data['filename'] ); ?></strong>
                                (<?php echo esc_html( $data['filesize'] ); ?>, diperbarui <?php echo esc_html( $data['updated_at'] ); ?>)
                                &mdash; <a href="<?php echo esc_url( $data['url'] ); ?>" target="_blank" rel="noopener noreferrer">Lihat file</a>
                            </p>
                        <?php else : ?>
                            <p style="color:#b32d2e;">Belum ada file PDF yang diunggah.</p>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="<?php echo esc_attr( $slug ); ?>-file">Upload File PDF Baru</label></th>
                    <td>
                        <input type="file" id="<?php echo esc_attr( $slug ); ?>-file" name="<?php echo esc_attr( $args['file_field'] ); ?>" accept="application/pdf,.pdf">
                        <p class="description">Kosongkan kalau tidak ingin mengganti file yang sudah ada. Upload file baru akan menggantikan file lama.</p>
                    </td>
                </tr>
            </table>

            <?php submit_button( 'Simpan ' . $args['title'] ); ?>
        </form>
    </div>
    <?php
}

/**
 * Handler simpan dokumen PDF admin bersama untuk Kurikulum dan CPL.
 */
function sosiologi_handle_pdf_document_save( array $args ) {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'Anda tidak memiliki izin untuk melakukan ini.', 'sosiologi' ) );
    }
    check_admin_referer( $args['nonce_action'], $args['nonce_field'] );

    $redirect_base = admin_url( 'admin.php?page=' . $args['slug'] );
    $existing      = get_option( $args['option'] );
    $existing      = is_array( $existing ) ? $existing : array();

    $judul     = isset( $_POST['judul'] ) ? sanitize_text_field( wp_unslash( $_POST['judul'] ) ) : '';
    $deskripsi = isset( $_POST['deskripsi'] ) ? sanitize_textarea_field( wp_unslash( $_POST['deskripsi'] ) ) : '';

    $attachment_id = isset( $existing['attachment_id'] ) ? (int) $existing['attachment_id'] : 0;
    $file_field    = $args['file_field'];

    // Kalau admin mengunggah file baru, proses jadi attachment Media Library.
    if ( ! empty( $_FILES[ $file_field ]['tmp_name'] ) && is_uploaded_file( $_FILES[ $file_field ]['tmp_name'] ) ) {
        $file_type = wp_check_filetype( $_FILES[ $file_field ]['name'] );
        if ( 'application/pdf' !== $_FILES[ $file_field ]['type'] && 'pdf' !== $file_type['ext'] ) {
            wp_safe_redirect( add_query_arg( 'tersimpan', 'gagal', $redirect_base ) );
            exit;
        }

        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';

        $uploaded = wp_handle_upload( $_FILES[ $file_field ], array( 'test_form' => false ) );

        if ( isset( $uploaded['error'] ) ) {
            wp_safe_redirect( add_query_arg( 'tersimpan', 'gagal', $redirect_base ) );
            exit;
        }

        $new_attachment_id = wp_insert_attachment( array(
            'post_mime_type' => $uploaded['type'],
            'post_title'     => ( '' !== $judul ? $judul : sanitize_file_name( basename( $uploaded['file'] ) ) ),
            'post_status'    => 'inherit',
        ), $uploaded['file'] );

        if ( $new_attachment_id && ! is_wp_error( $new_attachment_id ) ) {
            $attachment_data = wp_generate_attachment_metadata( $new_attachment_id, $uploaded['file'] );
            wp_update_attachment_metadata( $new_attachment_id, $attachment_data );

            // Hapus file PDF lama (kalau ada) supaya tidak menumpuk di Media Library.
            if ( $attachment_id && $attachment_id !== $new_attachment_id ) {
                wp_delete_attachment( $attachment_id, true );
            }

            $attachment_id = $new_attachment_id;
        }
    }

    update_option( $args['option'], array(
        'judul'         => $judul,
        'deskripsi'     => $deskripsi,
        'attachment_id' => $attachment_id,
    ) );

    wp_safe_redirect( add_query_arg( 'tersimpan', '1', $redirect_base ) );
    exit;
}

/**
 * Render card preview PDF + tombol download untuk halaman publik (Kurikulum & CPL).
 */
function sosiologi_render_pdf_preview_card( array $doc, $label = 'Dokumen' ) {
    ?>
    <main class="ui-pdf-main">
        <article class="pdf-preview-card" data-aos="fade-up" data-aos-duration="650">
            <header class="pdf-preview-toolbar">
                <div class="pdf-toolbar-info">
                    <div class="pdf-file-badge" aria-hidden="true">
                        <svg width="26" height="26" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h2 id="pdfTitle" class="pdf-toolbar-title"><?php echo esc_html( $doc['judul'] ); ?></h2>
                        <?php if ( ! empty( $doc['deskripsi'] ) ) : ?>
                            <p id="pdfDescription" class="pdf-toolbar-desc"><?php echo esc_html( $doc['deskripsi'] ); ?></p>
                        <?php endif; ?>

                        <?php if ( ! empty( $doc['url'] ) ) : ?>
                            <div class="pdf-meta-list">
                                <span class="pdf-meta-chip">
                                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                    Format: PDF
                                </span>
                                <?php if ( ! empty( $doc['filesize'] ) ) : ?>
                                    <span class="pdf-meta-chip">
                                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4" /></svg>
                                        Ukuran: <?php echo esc_html( $doc['filesize'] ); ?>
                                    </span>
                                <?php endif; ?>
                                <?php if ( ! empty( $doc['updated_at'] ) ) : ?>
                                    <span class="pdf-meta-chip">
                                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                        Update: <?php echo esc_html( $doc['updated_at'] ); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ( ! empty( $doc['url'] ) ) : ?>
                    <div class="pdf-toolbar-actions">
                        <a id="btnOpenNewTab" class="ui-btn ui-btn-outline" href="<?php echo esc_url( $doc['url'] ); ?>" target="_blank" rel="noopener noreferrer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                            <span>Buka Penuh</span>
                        </a>
                        <a id="btnDownload" class="ui-btn ui-btn-accent" href="<?php echo esc_url( $doc['url'] ); ?>" download="<?php echo esc_attr( $doc['filename'] ); ?>">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                            <span id="btnDownloadText">Download PDF</span>
                        </a>
                    </div>
                <?php endif; ?>
            </header>

            <?php if ( ! empty( $doc['url'] ) ) : ?>
                <div class="pdf-preview-body" data-aos="fade-up" data-aos-delay="100">
                    <div class="pdf-frame-wrapper">
                        <iframe
                            class="pdf-frame"
                            src="<?php echo esc_url( $doc['url'] . '#view=FitH' ); ?>"
                            title="<?php echo esc_attr( 'Preview ' . $doc['judul'] ); ?>"
                            loading="lazy"
                        ></iframe>
                    </div>
                    <div class="pdf-preview-note">
                        <span>
                            <i class="fas fa-file-pdf text-[#8B1D2C] mr-1"></i>
                            <?php echo esc_html( ! empty( $doc['filename'] ) ? $doc['filename'] : 'Dokumen ' . $label . ' (PDF)' ); ?>
                        </span>
                        <span>Jika pratinjau tidak tampil di perangkat Anda, gunakan tombol <strong>Download PDF</strong> atau <strong>Buka Penuh</strong> di atas.</span>
                    </div>
                </div>
            <?php else : ?>
                <div class="pdf-empty-state">
                    <div class="pdf-empty-icon">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800 mb-1">Dokumen <?php echo esc_html( $label ); ?> Belum Tersedia</h3>
                    <p class="max-w-md mx-auto text-sm">Dokumen <?php echo esc_html( $label ); ?> belum diunggah. Silakan hubungi admin untuk mengunggahnya lewat menu <strong><?php echo esc_html( $label ); ?></strong> di dashboard.</p>
                </div>
            <?php endif; ?>
        </article>
    </main>
    <?php
}

// --- Menu admin & Handler simpan (Kurikulum + CPL) ---
add_action( 'admin_menu', function () {
    add_menu_page(
        'Kurikulum',
        'Kurikulum',
        'manage_options',
        'sosiologi-kurikulum',
        'sosiologi_render_kurikulum_page',
        'dashicons-media-document',
        59
    );
    add_menu_page(
        'CPL',
        'CPL',
        'manage_options',
        'sosiologi-cpl',
        'sosiologi_render_cpl_page',
        'dashicons-awards',
        61
    );
    add_menu_page(
        'Akreditasi',
        'Akreditasi',
        'manage_options',
        'sosiologi-akreditasi',
        'sosiologi_render_akreditasi_page',
        'dashicons-yes-alt',
        62
    );
} );

function sosiologi_render_kurikulum_page() {
    if ( ! current_user_can( 'manage_options' ) && ! current_user_can( 'sosiologi_manage_akademik' ) ) {
        wp_die( esc_html__( 'Anda tidak memiliki izin untuk mengakses halaman ini.', 'sosiologi' ) );
    }
    $target_url = admin_url( 'admin.php?page=portal-sosiologi-data&module=kurikulum' );
    ?>
    <div class="wrap">
        <h1>Manajemen Kurikulum Program Studi</h1>
        <div class="notice notice-info" style="padding:14px 18px;border-left-color:#8B1D2C;">
            <p style="margin:0 0 10px 0;"><strong>Manajemen Kurikulum kini terpusat di Portal Sosiologi (Multi-Dokumen).</strong> Anda dapat menambah banyak kurikulum, mengatur status <strong>Berlaku</strong> (otomatis tampil di urutan pertama) atau <strong>Arsip</strong>, mengunggah file PDF, serta Import/Export Excel.</p>
            <p style="margin:0;">
                <a class="button button-primary" href="<?php echo esc_url( $target_url ); ?>">Buka Manajemen Kurikulum &rarr;</a>
                <a class="button" href="<?php echo esc_url( home_url( '/kurikulum/' ) ); ?>" target="_blank" rel="noopener noreferrer" style="margin-left:6px;">Lihat Laman Kurikulum Publik &nearr;</a>
            </p>
        </div>
    </div>
    <script>window.location.replace(<?php echo wp_json_encode( $target_url ); ?>);</script>
    <?php
}

function sosiologi_render_cpl_page() {
    if ( ! current_user_can( 'manage_options' ) && ! current_user_can( 'sosiologi_manage_akademik' ) ) {
        wp_die( esc_html__( 'Anda tidak memiliki izin untuk mengakses halaman ini.', 'sosiologi' ) );
    }
    $target_url = admin_url( 'admin.php?page=portal-sosiologi-data&module=cpl' );
    ?>
    <div class="wrap">
        <h1>Manajemen Capaian Pembelajaran Lulusan (CPL)</h1>
        <div class="notice notice-info" style="padding:14px 18px;border-left-color:#8B1D2C;">
            <p style="margin:0 0 10px 0;"><strong>Manajemen CPL kini menggunakan DataTable &amp; Import/Export Excel di Portal Sosiologi.</strong> Kelola Kode CPL dan Rumusan Capaian Pembelajaran langsung dari sana.</p>
            <p style="margin:0;">
                <a class="button button-primary" href="<?php echo esc_url( $target_url ); ?>">Buka Manajemen CPL &rarr;</a>
                <a class="button" href="<?php echo esc_url( home_url( '/cpl/' ) ); ?>" target="_blank" rel="noopener noreferrer" style="margin-left:6px;">Lihat Laman CPL Publik &nearr;</a>
            </p>
        </div>
    </div>
    <script>window.location.replace(<?php echo wp_json_encode( $target_url ); ?>);</script>
    <?php
}

add_action( 'admin_post_sosiologi_save_kurikulum', function () {
    sosiologi_handle_pdf_document_save( array(
        'slug'         => 'sosiologi-kurikulum',
        'option'       => SOSIOLOGI_KURIKULUM_OPTION,
        'nonce_action' => 'sosiologi_kurikulum_nonce',
        'nonce_field'  => 'sosiologi_kurikulum_nonce_field',
        'file_field'   => 'kurikulum_pdf',
    ) );
} );

add_action( 'admin_post_sosiologi_save_cpl', function () {
    sosiologi_handle_pdf_document_save( array(
        'slug'         => 'sosiologi-cpl',
        'option'       => SOSIOLOGI_CPL_OPTION,
        'nonce_action' => 'sosiologi_cpl_nonce',
        'nonce_field'  => 'sosiologi_cpl_nonce_field',
        'file_field'   => 'cpl_pdf',
    ) );
} );

/**
 * Render halaman admin khusus Akreditasi (No. SK, Peringkat, Lembaga, Masa Berlaku, & File Sertifikat).
 */
function sosiologi_render_akreditasi_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'Anda tidak memiliki izin untuk mengakses halaman ini.', 'sosiologi' ) );
    }

    $data = sosiologi_get_akreditasi();
    ?>
    <div class="wrap">
        <h1>Manajemen Akreditasi Program Studi</h1>
        <p>Seluruh informasi dan dokumen sertifikat di bawah ini akan tampil otomatis pada halaman publik <strong>Tentang Kami &rarr; Akreditasi</strong> (<a href="<?php echo esc_url( home_url( '/akreditasi/' ) ); ?>" target="_blank" rel="noopener noreferrer">Lihat Laman Akreditasi &nearr;</a>).</p>

        <?php if ( isset( $_GET['tersimpan'] ) && '1' === $_GET['tersimpan'] ) : ?>
            <div class="notice notice-success is-dismissible"><p>Data Akreditasi berhasil disimpan.</p></div>
        <?php elseif ( isset( $_GET['tersimpan'] ) && 'gagal' === $_GET['tersimpan'] ) : ?>
            <div class="notice notice-error is-dismissible"><p>Gagal menyimpan. Pastikan file yang diunggah berformat PDF atau Gambar (JPG/PNG/WebP).</p></div>
        <?php endif; ?>

        <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data">
            <input type="hidden" name="action" value="sosiologi_save_akreditasi">
            <?php wp_nonce_field( 'sosiologi_akreditasi_nonce', 'sosiologi_akreditasi_nonce_field' ); ?>

            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="akr-judul">Judul Dokumen</label></th>
                    <td><input type="text" id="akr-judul" name="judul" class="large-text" style="max-width:620px;" value="<?php echo esc_attr( $data['judul'] ); ?>"></td>
                </tr>
                <tr>
                    <th scope="row"><label for="akr-deskripsi">Deskripsi Singkat</label></th>
                    <td><textarea id="akr-deskripsi" name="deskripsi" rows="3" class="large-text" style="max-width:620px;"><?php echo esc_textarea( $data['deskripsi'] ); ?></textarea></td>
                </tr>
                <tr>
                    <th scope="row"><label for="akr-no-sk">No. SK Akreditasi</label></th>
                    <td>
                        <input type="text" id="akr-no-sk" name="no_sk" class="regular-text" style="max-width:420px;width:100%;" placeholder="Contoh: 1234/SK/BAN-PT/Ak/S/VIII/2024" value="<?php echo esc_attr( $data['no_sk'] ); ?>">
                        <p class="description">Pengunjung dapat menyalin nomor SK ini dengan satu klik tombol <strong>Salin</strong> di halaman publik.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="akr-peringkat">Akreditasi (Peringkat)</label></th>
                    <td>
                        <input type="text" id="akr-peringkat" name="peringkat" class="regular-text" list="akr-peringkat-list" placeholder="Contoh: Unggul / Baik Sekali / Baik / A / B" value="<?php echo esc_attr( $data['peringkat'] ); ?>">
                        <datalist id="akr-peringkat-list">
                            <option value="Unggul">
                            <option value="Baik Sekali">
                            <option value="Baik">
                            <option value="A">
                            <option value="B">
                        </datalist>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="akr-lembaga">Lembaga Akreditasi</label></th>
                    <td>
                        <input type="text" id="akr-lembaga" name="lembaga" class="regular-text" list="akr-lembaga-list" placeholder="Contoh: BAN-PT" value="<?php echo esc_attr( $data['lembaga'] ); ?>">
                        <datalist id="akr-lembaga-list">
                            <option value="BAN-PT">
                            <option value="LAMSP">
                            <option value="LAMSAMA">
                            <option value="ASIIN">
                        </datalist>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="akr-berlaku">Berlaku Hingga</label></th>
                    <td>
                        <input type="text" id="akr-berlaku" name="berlaku_hingga" class="regular-text" placeholder="Contoh: 25 Agustus 2029 atau 2029-08-25" value="<?php echo esc_attr( $data['berlaku_hingga'] ); ?>">
                        <p class="description">Format <code>YYYY-MM-DD</code> otomatis ditampilkan menjadi tanggal Indonesia (mis. <em>25 Agustus 2029</em>).</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row">File Sertifikat Saat Ini</th>
                    <td>
                        <?php if ( $data['url'] ) : ?>
                            <p>
                                <strong><?php echo esc_html( $data['filename'] ); ?></strong>
                                (<?php echo esc_html( $data['filesize'] ); ?>, diperbarui <?php echo esc_html( $data['updated_at'] ); ?>)
                                &mdash; <a href="<?php echo esc_url( $data['url'] ); ?>" target="_blank" rel="noopener noreferrer">Lihat file</a>
                            </p>
                            <label style="color:#b32d2e;">
                                <input type="checkbox" name="hapus_file" value="1"> Hapus file sertifikat saat ini
                            </label>
                        <?php else : ?>
                            <p style="color:#b32d2e;">Belum ada file sertifikat yang diunggah.</p>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="akr-file">Upload File Sertifikat Baru (PDF / Gambar)</label></th>
                    <td>
                        <input type="file" id="akr-file" name="akreditasi_file" accept="application/pdf,.pdf,image/jpeg,image/png,image/webp">
                        <p class="description">Kosongkan jika tidak ingin mengganti file saat ini. Mendukung PDF maupun sertifikat berformat gambar (JPG, PNG, WebP).</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="akr-file-url">Atau URL Gambar / Link Google Drive</label></th>
                    <td>
                        <input type="text" id="akr-file-url" name="file_url" class="large-text" style="max-width:620px;" placeholder="https://drive.google.com/file/d/.../view?usp=sharing" value="<?php echo esc_attr( isset( $data['file_url'] ) ? $data['file_url'] : '' ); ?>">
                        <p class="description">Mendukung link file gambar Google Drive (otomatis dikonversi ke <code>https://lh3.googleusercontent.com/d/{ID}</code>). <strong>Catatan penting:</strong> Link gambar Google Drive <strong>wajib diberi akses View</strong> (<em>Siapa saja yang memiliki link &rarr; Pengakses lihat / Viewer</em>) agar gambar tampil di website.</p>
                    </td>
                </tr>
            </table>

            <?php submit_button( 'Simpan Akreditasi' ); ?>
        </form>
    </div>
    <?php
}

add_action( 'admin_post_sosiologi_save_akreditasi', function () {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'Anda tidak memiliki izin untuk melakukan ini.', 'sosiologi' ) );
    }
    check_admin_referer( 'sosiologi_akreditasi_nonce', 'sosiologi_akreditasi_nonce_field' );

    $redirect_base  = admin_url( 'admin.php?page=sosiologi-akreditasi' );
    $existing       = get_option( SOSIOLOGI_AKREDITASI_OPTION );
    $existing       = is_array( $existing ) ? $existing : array();

    $judul          = isset( $_POST['judul'] ) ? sanitize_text_field( wp_unslash( $_POST['judul'] ) ) : '';
    $deskripsi      = isset( $_POST['deskripsi'] ) ? sanitize_textarea_field( wp_unslash( $_POST['deskripsi'] ) ) : '';
    $no_sk          = isset( $_POST['no_sk'] ) ? sanitize_text_field( wp_unslash( $_POST['no_sk'] ) ) : '';
    $peringkat      = isset( $_POST['peringkat'] ) ? sanitize_text_field( wp_unslash( $_POST['peringkat'] ) ) : '';
    $lembaga        = isset( $_POST['lembaga'] ) ? sanitize_text_field( wp_unslash( $_POST['lembaga'] ) ) : '';
    $berlaku_hingga = isset( $_POST['berlaku_hingga'] ) ? sanitize_text_field( wp_unslash( $_POST['berlaku_hingga'] ) ) : '';
    $attachment_id  = isset( $existing['attachment_id'] ) ? (int) $existing['attachment_id'] : 0;
    $raw_file_url   = isset( $_POST['file_url'] ) ? trim( (string) wp_unslash( $_POST['file_url'] ) ) : '';
    $file_url       = function_exists( 'sosiologi_normalize_image_url' ) ? sosiologi_normalize_image_url( $raw_file_url ) : esc_url_raw( $raw_file_url );

    if ( ! empty( $_POST['hapus_file'] ) ) {
        if ( $attachment_id ) {
            wp_delete_attachment( $attachment_id, true );
            $attachment_id = 0;
        }
        $file_url = '';
    }

    if ( ! empty( $_FILES['akreditasi_file']['tmp_name'] ) && is_uploaded_file( $_FILES['akreditasi_file']['tmp_name'] ) ) {
        $file_type   = wp_check_filetype( $_FILES['akreditasi_file']['name'] );
        $allowed_ext = array( 'pdf', 'jpg', 'jpeg', 'png', 'webp' );
        if ( empty( $file_type['ext'] ) || ! in_array( strtolower( $file_type['ext'] ), $allowed_ext, true ) ) {
            wp_safe_redirect( add_query_arg( 'tersimpan', 'gagal', $redirect_base ) );
            exit;
        }

        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';

        $uploaded = wp_handle_upload( $_FILES['akreditasi_file'], array( 'test_form' => false ) );
        if ( isset( $uploaded['error'] ) ) {
            wp_safe_redirect( add_query_arg( 'tersimpan', 'gagal', $redirect_base ) );
            exit;
        }

        $new_attachment_id = wp_insert_attachment( array(
            'post_mime_type' => $uploaded['type'],
            'post_title'     => ( '' !== $judul ? $judul : sanitize_file_name( basename( $uploaded['file'] ) ) ),
            'post_status'    => 'inherit',
        ), $uploaded['file'] );

        if ( $new_attachment_id && ! is_wp_error( $new_attachment_id ) ) {
            $attachment_data = wp_generate_attachment_metadata( $new_attachment_id, $uploaded['file'] );
            wp_update_attachment_metadata( $new_attachment_id, $attachment_data );

            if ( $attachment_id && $attachment_id !== $new_attachment_id ) {
                wp_delete_attachment( $attachment_id, true );
            }
            $attachment_id = $new_attachment_id;
            $file_url      = '';
        }
    } elseif ( '' !== $file_url ) {
        // Jika admin memasukkan URL / link Google Drive tanpa mengunggah file baru, prioritaskan URL tersebut.
        $attachment_id = 0;
    }

    update_option( SOSIOLOGI_AKREDITASI_OPTION, array(
        'judul'          => $judul,
        'deskripsi'      => $deskripsi,
        'no_sk'          => $no_sk,
        'peringkat'      => $peringkat,
        'lembaga'        => $lembaga,
        'berlaku_hingga' => $berlaku_hingga,
        'attachment_id'  => $attachment_id,
        'file_url'       => $file_url,
    ) );

    wp_safe_redirect( add_query_arg( 'tersimpan', '1', $redirect_base ) );
    exit;
} );
// ============================================================
// END DOKUMEN PDF DINAMIS (KURIKULUM & CPL)
// ============================================================

// ============================================================
// ACF FIELD GROUP UNTUK CPT "FOTO HERO SLIDER"
// ============================================================
//
// CPT ini sudah terdaftar (lihat register_my_custom_post_types), tapi field
// upload fotonya belum pernah didaftarkan lewat kode, jadi admin belum bisa
// benar-benar mengunggah foto lewat form Tambah/Edit. Field ini menambahkan:
// - Foto (meta key: foto, disimpan sebagai ID attachment) — dipakai template
//   lewat get_field('foto', $post_id) lalu wp_get_attachment_image().

add_action( 'acf/init', function () {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }

    acf_add_local_field_group( array(
        'key'      => 'group_foto_hero_slider_detail',
        'title'    => 'Foto Slider',
        'fields'   => array(
            array(
                'key'           => 'field_foto_hero_slider_foto',
                'label'         => 'Foto',
                'name'          => 'foto',
                'type'          => 'image',
                'required'      => 1,
                'return_format' => 'id',
                'preview_size'  => 'medium',
                'instructions'  => 'Foto akan tampil penuh di carousel/hero halaman Beranda. Gunakan foto landscape (lebar) beresolusi tinggi untuk hasil terbaik.',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'foto_hero_slider',
                ),
            ),
        ),
        'menu_order'            => 0,
        'position'              => 'normal',
        'style'                 => 'default',
        'label_placement'       => 'top',
        'instruction_placement' => 'label',
        'active'                => true,
    ) );
} );

// Tampilkan pemberitahuan di admin jika plugin ACF belum aktif untuk layar Foto Hero Slider.
add_action( 'admin_notices', function () {
    if ( function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }
    $screen = get_current_screen();
    if ( ! $screen || strpos( $screen->id, 'foto_hero_slider' ) === false ) {
        return;
    }
    echo '<div class="notice notice-warning"><p>';
    echo 'Plugin <strong>Advanced Custom Fields</strong> belum aktif. Install &amp; aktifkan plugin ACF (versi gratis sudah cukup) agar field <strong>Foto</strong> muncul di form Foto Hero Slider.';
    echo '</p></div>';
} );
// ============================================================
// END ACF FIELD GROUP FOTO HERO SLIDER
// ============================================================

// ============================================================
// VIDEO HERO BERANDA (dinamis, admin bisa upload file video)
// ============================================================
//
// Disimpan sebagai satu option di wp_options:
// - sosiologi_hero_video_id => int (ID attachment video di Media Library)
//
// Video diunggah lewat form admin dan disimpan sebagai attachment resmi
// di Media Library, menggantikan URL video yang sebelumnya harus diedit
// manual lewat kode di HomeTemplate.php.

define( 'SOSIOLOGI_HERO_VIDEO_OPTION', 'sosiologi_hero_video_id' );

/**
 * Ambil data lengkap video hero (URL, nama file, ukuran, tanggal update).
 *
 * @return array{attachment_id:int,url:string,filename:string,filesize:string,updated_at:string}
 */
function sosiologi_get_hero_video() {
    $attachment_id = (int) get_option( SOSIOLOGI_HERO_VIDEO_OPTION );

    $data = array(
        'attachment_id' => $attachment_id,
        'url'           => '',
        'filename'      => '',
        'filesize'      => '',
        'updated_at'    => '',
    );

    if ( $attachment_id && get_post( $attachment_id ) ) {
        $file_path = get_attached_file( $attachment_id );

        $data['url']      = wp_get_attachment_url( $attachment_id );
        $data['filename'] = $file_path ? basename( $file_path ) : '';

        if ( $file_path && file_exists( $file_path ) ) {
            $data['filesize'] = size_format( filesize( $file_path ), 2 );
        }

        $data['updated_at'] = get_the_modified_date( 'd F Y', $attachment_id );
    }

    return $data;
}

/**
 * Ambil URL video hero saja (dipakai langsung di HomeTemplate.php).
 * Mengembalikan string kosong kalau admin belum pernah upload video.
 *
 * @return string
 */
function sosiologi_get_hero_video_url() {
    $data = sosiologi_get_hero_video();
    return $data['url'];
}

// --- Menu admin ---
add_action( 'admin_menu', function () {
    add_menu_page(
        'Video Hero Beranda',
        'Video Hero Beranda',
        'manage_options',
        'sosiologi-hero-video',
        'sosiologi_render_hero_video_page',
        'dashicons-video-alt3',
        60
    );
} );

function sosiologi_render_hero_video_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'Anda tidak memiliki izin untuk mengakses halaman ini.', 'sosiologi' ) );
    }

    $data = sosiologi_get_hero_video();
    ?>
    <div class="wrap">
        <h1>Video Hero Beranda</h1>
        <p>Video ini tampil sebagai slide pertama di carousel hero halaman <strong>Beranda</strong>. Foto-foto slider lainnya dikelola lewat menu <strong>Foto Hero Slider</strong>.</p>

        <?php if ( isset( $_GET['tersimpan'] ) && '1' === $_GET['tersimpan'] ) : ?>
            <div class="notice notice-success is-dismissible"><p>Video hero berhasil disimpan.</p></div>
        <?php elseif ( isset( $_GET['tersimpan'] ) && 'gagal' === $_GET['tersimpan'] ) : ?>
            <div class="notice notice-error is-dismissible"><p>Gagal menyimpan. Pastikan file yang diunggah berformat MP4.</p></div>
        <?php endif; ?>

        <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data">
            <input type="hidden" name="action" value="sosiologi_save_hero_video">
            <?php wp_nonce_field( 'sosiologi_hero_video_nonce', 'sosiologi_hero_video_nonce_field' ); ?>

            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row">Video Saat Ini</th>
                    <td>
                        <?php if ( $data['url'] ) : ?>
                            <p>
                                <strong><?php echo esc_html( $data['filename'] ); ?></strong>
                                (<?php echo esc_html( $data['filesize'] ); ?>, diperbarui <?php echo esc_html( $data['updated_at'] ); ?>)
                                &mdash; <a href="<?php echo esc_url( $data['url'] ); ?>" target="_blank" rel="noopener noreferrer">Lihat file</a>
                            </p>
                            <video src="<?php echo esc_url( $data['url'] ); ?>" controls muted style="max-width:480px; border-radius:8px; margin-top:8px;"></video>
                        <?php else : ?>
                            <p style="color:#b32d2e;">Belum ada video yang diunggah. Kalau kosong, slide video tidak akan tampil di carousel hero (langsung ke foto-foto slider).</p>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="sosiologi-hero-video-file">Upload Video Baru</label></th>
                    <td>
                        <input type="file" id="sosiologi-hero-video-file" name="hero_video" accept="video/mp4,.mp4">
                        <p class="description">Format MP4. Kosongkan kalau tidak ingin mengganti video yang sudah ada. Upload video baru akan menggantikan video lama. Gunakan file berukuran wajar (disarankan di bawah 20&ndash;30 MB) supaya halaman tetap cepat dimuat.</p>
                    </td>
                </tr>
            </table>

            <?php submit_button( 'Simpan Video Hero' ); ?>
        </form>
    </div>
    <?php
}

// --- Handler simpan (admin-post.php) ---
add_action( 'admin_post_sosiologi_save_hero_video', function () {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'Anda tidak memiliki izin untuk melakukan ini.', 'sosiologi' ) );
    }
    check_admin_referer( 'sosiologi_hero_video_nonce', 'sosiologi_hero_video_nonce_field' );

    $redirect_base = admin_url( 'admin.php?page=sosiologi-hero-video' );
    $attachment_id = (int) get_option( SOSIOLOGI_HERO_VIDEO_OPTION );

    if ( ! empty( $_FILES['hero_video']['tmp_name'] ) && is_uploaded_file( $_FILES['hero_video']['tmp_name'] ) ) {
        $file_type = wp_check_filetype( $_FILES['hero_video']['name'] );
        if ( 'video/mp4' !== $_FILES['hero_video']['type'] && 'mp4' !== $file_type['ext'] ) {
            wp_safe_redirect( add_query_arg( 'tersimpan', 'gagal', $redirect_base ) );
            exit;
        }

        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';

        $uploaded = wp_handle_upload( $_FILES['hero_video'], array( 'test_form' => false ) );

        if ( isset( $uploaded['error'] ) ) {
            wp_safe_redirect( add_query_arg( 'tersimpan', 'gagal', $redirect_base ) );
            exit;
        }

        $new_attachment_id = wp_insert_attachment( array(
            'post_mime_type' => $uploaded['type'],
            'post_title'     => sanitize_file_name( basename( $uploaded['file'] ) ),
            'post_status'    => 'inherit',
        ), $uploaded['file'] );

        if ( $new_attachment_id && ! is_wp_error( $new_attachment_id ) ) {
            $attachment_data = wp_generate_attachment_metadata( $new_attachment_id, $uploaded['file'] );
            wp_update_attachment_metadata( $new_attachment_id, $attachment_data );

            // Hapus video lama (kalau ada) supaya tidak menumpuk di Media Library.
            if ( $attachment_id && $attachment_id !== $new_attachment_id ) {
                wp_delete_attachment( $attachment_id, true );
            }

            $attachment_id = $new_attachment_id;
        }
    }

    update_option( SOSIOLOGI_HERO_VIDEO_OPTION, $attachment_id );

    wp_safe_redirect( add_query_arg( 'tersimpan', '1', $redirect_base ) );
    exit;
} );
// ============================================================
// END VIDEO HERO BERANDA
// ============================================================

// 1. Setup Dasar Tema
if ( ! function_exists( 'sosiologi_setup' ) ) :
    function sosiologi_setup() {
        // Support title tag otomatis (tidak perlu tulis <title> manual di header)
        add_theme_support( 'title-tag' );
        // Support gambar unggulan (thumbnail)
        add_theme_support( 'post-thumbnails' );
        // Support HTML5
        add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
    }
endif;
add_action( 'after_setup_theme', 'sosiologi_setup' );

// 2. Panggil Font dan CSS Utama
function sosiologi_enqueue_resources() {
    // 1. Google Fonts Seragam (Libre Baskerville untuk Heading, Plus Jakarta Sans untuk Body)
    wp_enqueue_style(
        'sosiologi-google-fonts',
        'https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
        array(),
        null
    );

    // 1b. AOS CSS Terpusat (untuk semua halaman termasuk 404 & block templates)
    wp_enqueue_style(
        'aos-css',
        'https://unpkg.com/aos@2.3.4/dist/aos.css',
        array(),
        '2.3.4'
    );

    $ui_css_path     = get_template_directory() . '/assets/css/sosiologi-ui.css';
    $editor_css_path = get_template_directory() . '/assets/css/editor-style.css';
    $ui_js_path      = get_template_directory() . '/assets/js/sosiologi-ui.js';

    // 2. Unified Design System CSS
    wp_enqueue_style(
        'sosiologi-ui-css',
        get_template_directory_uri() . '/assets/css/sosiologi-ui.css',
        array( 'sosiologi-google-fonts', 'aos-css' ),
        file_exists( $ui_css_path ) ? (string) filemtime( $ui_css_path ) : '2.1.0'
    );

    // 3. Editor Style (Opsional)
    wp_enqueue_style(
        'sosiologi-main-style',
        get_template_directory_uri() . '/assets/css/editor-style.css',
        array( 'sosiologi-ui-css' ),
        file_exists( $editor_css_path ) ? (string) filemtime( $editor_css_path ) : '2.0.0'
    );

    // 4. AOS JS Terpusat, Unified UI Helper JS & Preline JS
    wp_enqueue_script(
        'aos-js',
        'https://unpkg.com/aos@2.3.4/dist/aos.js',
        array(),
        '2.3.4',
        true
    );

    wp_enqueue_script(
        'sosiologi-ui-js',
        get_template_directory_uri() . '/assets/js/sosiologi-ui.js',
        array( 'aos-js' ),
        file_exists( $ui_js_path ) ? (string) filemtime( $ui_js_path ) : '2.1.0',
        true
    );

    wp_enqueue_script(
        'preline-js',
        'https://cdn.jsdelivr.net/npm/preline@2.1.0/dist/preline.min.js',
        array(),
        '2.1.0',
        true
    );
}
add_action( 'wp_enqueue_scripts', 'sosiologi_enqueue_resources' );

// 2b. Resource hints (preconnect) untuk mempercepat load font & CDN eksternal.
// PERBAIKAN: sebelumnya tidak ada preconnect sama sekali, sehingga browser baru mulai
// DNS lookup + TLS handshake ke domain font/CDN setelah seluruh <head> selesai di-parse.
function sosiologi_resource_hints( $urls, $relation_type ) {
    if ( 'preconnect' === $relation_type ) {
        $urls[] = array( 'href' => 'https://fonts.googleapis.com' );
        $urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous' );
        $urls[] = array( 'href' => 'https://cdn.tailwindcss.com' );
        $urls[] = array( 'href' => 'https://cdnjs.cloudflare.com', 'crossorigin' => 'anonymous' );
        $urls[] = array( 'href' => 'https://unpkg.com' );
    }
    return $urls;
}
add_filter( 'wp_resource_hints', 'sosiologi_resource_hints', 10, 2 );


// 3. Agar tampilan di Editor WordPress sama dengan di Website
function sosiologi_editor_styles() {
    add_editor_style( 'assets/css/editor-style.css' );
}
add_action( 'after_setup_theme', 'sosiologi_editor_styles' );

function register_my_custom_post_types() {
    // Registrasi Hero Slider
    register_post_type('foto_hero_slider', [
        'labels' => [
            'name'          => 'Foto Hero Slider',
            'singular_name' => 'Foto Hero Slider',
            'add_new'       => 'Tambah Foto Hero Slider Baru',
            'edit_item'     => 'Edit Foto Hero Slider',
        ],
        'public'      => true,
        'has_archive' => false,
        'menu_icon'   => 'dashicons-images-alt2',
        'supports'    => ['title'], // Kita hanya butuh judul untuk penamaan di admin
    ]);

     // Registrasi Buku
    register_post_type('buku', [
        'labels' => [
            'name'          => 'Buku',
            'singular_name' => 'Buku',
            'add_new'       => 'Tambah Buku Baru',
            'edit_item'     => 'Edit Buku',
        ],
        'public'      => true,
        'has_archive' => false,
        'menu_icon'   => 'dashicons-book',
        'supports'    => ['title', 'thumbnail'], // Judul + sampul buku (featured image)
        'rewrite'     => ['slug' => 'buku-detail'],
    ]);

    // Registrasi Pengabdian (Kegiatan Pengabdian kepada Masyarakat)
    register_post_type('pengabdian', [
        'labels' => [
            'name'          => 'Pengabdian',
            'singular_name' => 'Pengabdian',
            'add_new'       => 'Tambah Pengabdian Baru',
            'edit_item'     => 'Edit Pengabdian',
        ],
        'public'      => true,
        'has_archive' => false,
        'menu_icon'   => 'dashicons-groups',
        'supports'    => ['title'], // Judul post = Judul Pengabdian
        'rewrite'     => ['slug' => 'pengabdian-detail'],
    ]);

    // Registrasi Publikasi (Publikasi Ilmiah Dosen)
    register_post_type('publikasi', [
        'labels' => [
            'name'          => 'Publikasi',
            'singular_name' => 'Publikasi',
            'add_new'       => 'Tambah Publikasi Baru',
            'edit_item'     => 'Edit Publikasi',
        ],
        'public'      => true,
        'has_archive' => false,
        'menu_icon'   => 'dashicons-book-alt',
        'supports'    => ['title'], // Judul post = Judul Tulisan
        'rewrite'     => ['slug' => 'publikasi-detail'],
    ]);

    // Registrasi Sosiologi in Media
    register_post_type('media', [
        'labels' => [
            'name'          => 'Sosiologi in Media',
            'singular_name' => 'Sosiologi in Media',
            'add_new'       => 'Tambah Post Media Baru',
            'edit_item'     => 'Edit Post Media',
        ],
        'public'      => true,
        'has_archive' => false,
        'menu_icon'   => 'dashicons-format-video',
        'supports'    => ['title', 'thumbnail'],
        'rewrite'     => ['slug' => 'media-detail'],
    ]);

}
add_action('init', 'register_my_custom_post_types');

function fetch_dynamic_posts($post_type, $limit, $callback) {
    $args = [
        'post_type'      => $post_type,
        'posts_per_page' => $limit,
        'order'          => 'ASC'
    ];
    $query = new WP_Query($args);

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            // Panggil fungsi tampilan yang kita kirim dari template
            $callback(get_the_ID()); 
        }
        wp_reset_postdata();
    }
}

// 5. Auto-create Pages dengan Template yang sesuai
function sosiologi_create_pages() {
    $pages = array(
        array('title' => 'Beranda',                  'slug' => 'beranda',                  'template' => 'HomeTemplate.php'),
        array('title' => 'Sejarah',                  'slug' => 'sejarah',                  'template' => 'SejarahTemplate.php'),
        array('title' => 'Visi dan Misi',            'slug' => 'visi-dan-misi',            'template' => 'VisidanMisiTemplate.php'),
        array('title' => 'Struktur Organisasi',      'slug' => 'struktur-organisasi',      'template' => 'StrukturOrganisasiTemplate.php'),
        array('title' => 'Akreditasi',               'slug' => 'akreditasi',               'template' => 'AkreditasiTemplate.php'),
        array('title' => 'Tenaga Pendidik',          'slug' => 'tenaga-pendidik',          'template' => 'TenagaPendidikTemplate.php'),
        array('title' => 'Tenaga Kependidikan',      'slug' => 'tenaga-kependidikan',      'template' => 'TenagaKependidikanTemplate.php'),
        array('title' => 'Penelitian',               'slug' => 'penelitian',               'template' => 'PenelitianTemplate.php'),
        array('title' => 'Pengabdian',               'slug' => 'pengabdian',               'template' => 'PengabdianTemplate.php'),
        array('title' => 'Publikasi',                'slug' => 'publikasi',                'template' => 'PublikasiTemplate.php'),
        array('title' => 'Berita',                   'slug' => 'berita',                   'template' => 'BeritaTemplate.php'),
        array('title' => 'Buku',                     'slug' => 'buku',                     'template' => 'BukuTemplate.php'),
        array('title' => 'Policy Brief',              'slug' => 'policy-brief',             'template' => 'PolicyBriefTemplate.php'),
        array('title' => 'Sosiologi in Media',        'slug' => 'sosiologi-in-media',       'template' => 'SosiologiInMediaTemplate.php'),
        array('title' => 'CPL',                      'slug' => 'cpl',                      'template' => 'CPLTemplate.php'),
        array('title' => 'Kurikulum',                'slug' => 'kurikulum',                'template' => 'KurikulumTemplate.php'),
        array('title' => 'Panduan Tugas Akhir',      'slug' => 'panduan-tugas-akhir',      'template' => 'PanduanTugasAkhirTemplate.php'),
        array('title' => 'Kalender Akademik',        'slug' => 'kalender-akademik',        'template' => 'KalenderAkademikTemplate.php'),
        array('title' => 'Fasilitas',                'slug' => 'fasilitas',                'template' => 'FasilitasTemplate.php'),
        array('title' => 'Lab Sumber Belajar',        'slug' => 'lab-sumber-belajar',        'template' => 'LabSumberBelajarTemplate.php'),
        array('title' => 'Lab Media Pembelajaran',    'slug' => 'lab-media-pembelajaran',    'template' => 'LabMediaPembelajaranTemplate.php'),
    );

    foreach ($pages as $page) {
        // Cek apakah halaman dengan slug ini sudah ada
        $existing = get_page_by_path($page['slug']);
        
        if (!$existing) {
            $page_id = wp_insert_post(array(
                'post_title'   => $page['title'],
                'post_name'    => $page['slug'],
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => '',
            ));

            // Assign template ke halaman
            if ($page_id && !is_wp_error($page_id)) {
                update_post_meta($page_id, '_wp_page_template', $page['template']);
            }
        }
    }
}
add_action('after_switch_theme', 'sosiologi_create_pages');

// Juga jalankan sekali saat init jika halaman belum ada (untuk tema yang sudah aktif)
function sosiologi_maybe_create_pages() {
    // Gunakan option flag agar hanya jalan sekali
    if (get_option('sosiologi_pages_created')) {
        return;
    }
    sosiologi_create_pages();
    update_option('sosiologi_pages_created', true);
}
add_action('init', 'sosiologi_maybe_create_pages');

// Pastikan halaman Buku, Policy Brief, dan Sosiologi in Media tersedia
// (dibuat setelah flag sosiologi_pages_created sudah pernah di-set sebelumnya)
function sosiologi_ensure_media_pages() {
    $pages = array(
        array('title' => 'Buku',              'slug' => 'buku',               'template' => 'BukuTemplate.php'),
        array('title' => 'Policy Brief',       'slug' => 'policy-brief',       'template' => 'PolicyBriefTemplate.php'),
        array('title' => 'Sosiologi in Media', 'slug' => 'sosiologi-in-media', 'template' => 'SosiologiInMediaTemplate.php'),
        array('title' => 'CPL',                'slug' => 'cpl',                'template' => 'CPLTemplate.php'),
    );

    foreach ($pages as $page) {
        $existing = get_page_by_path($page['slug']);

        if (!$existing) {
            $page_id = wp_insert_post(array(
                'post_title'   => $page['title'],
                'post_name'    => $page['slug'],
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => '',
            ));

            if ($page_id && !is_wp_error($page_id)) {
                update_post_meta($page_id, '_wp_page_template', $page['template']);
            }
        }
    }
}
add_action('init', 'sosiologi_ensure_media_pages');

// PERBAIKAN: memastikan halaman "Lab Sumber Belajar" & "Lab Media Pembelajaran" tersedia.
// Navbar (header.php) sudah lama mengarah ke /lab-sumber-belajar/ dan
// /lab-media-pembelajaran/, tapi kedua slug ini belum pernah didaftarkan di
// sosiologi_create_pages() sebelumnya — jadi kalau halamannya belum pernah dibuat manual
// di wp-admin, link navbar tersebut akan 404. Sama seperti sosiologi_ensure_media_pages()
// di atas, fungsi ini jalan tiap 'init' tapi aman diulang (cek dulu apakah halaman sudah ada).
function sosiologi_ensure_lab_pages() {
    $pages = array(
        array('title' => 'Lab Sumber Belajar',     'slug' => 'lab-sumber-belajar',     'template' => 'LabSumberBelajarTemplate.php'),
        array('title' => 'Lab Media Pembelajaran', 'slug' => 'lab-media-pembelajaran', 'template' => 'LabMediaPembelajaranTemplate.php'),
    );

    foreach ($pages as $page) {
        $existing = get_page_by_path($page['slug']);

        if (!$existing) {
            $page_id = wp_insert_post(array(
                'post_title'   => $page['title'],
                'post_name'    => $page['slug'],
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => '',
            ));

            if ($page_id && !is_wp_error($page_id)) {
                update_post_meta($page_id, '_wp_page_template', $page['template']);
            }
        } else {
            // Kalau halaman sudah ada tapi template-nya belum di-set (mis. dibuat manual
            // tanpa memilih template), pastikan tetap terpasang ke template yang benar.
            $current_template = get_post_meta($existing->ID, '_wp_page_template', true);
            if (empty($current_template) || 'default' === $current_template) {
                update_post_meta($existing->ID, '_wp_page_template', $page['template']);
            }
        }
    }
}
add_action('init', 'sosiologi_ensure_lab_pages');

// Flush rewrite rules sekali setelah menambahkan slug baru untuk CPT 'buku'
function sosiologi_flush_rewrite_once() {
    if (get_option('sosiologi_rewrite_flushed_v2')) {
        return;
    }
    flush_rewrite_rules();
    update_option('sosiologi_rewrite_flushed_v2', true);
}
add_action('init', 'sosiologi_flush_rewrite_once', 20);

// Pastikan halaman Kontak tersedia
function sosiologi_ensure_kontak_page() {
    $slug = 'kontak';
    $existing = get_page_by_path($slug);

    if (!$existing) {
        $page_id = wp_insert_post(array(
            'post_title'   => 'Kontak',
            'post_name'    => $slug,
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_content' => '',
        ));

        if ($page_id && !is_wp_error($page_id)) {
            update_post_meta($page_id, '_wp_page_template', 'KontakTemplate.php');
        }
    }
}
add_action('init', 'sosiologi_ensure_kontak_page');

// Handler untuk form kontak (dikirim via admin-post.php)
function sosiologi_handle_contact_form() {
    $redirect_url = wp_get_referer() ? wp_get_referer() : home_url('/kontak/');
    $redirect_url = remove_query_arg('kontak', $redirect_url);

    // Verifikasi nonce untuk mencegah CSRF
    if ( ! isset($_POST['sosiologi_contact_nonce']) || ! wp_verify_nonce($_POST['sosiologi_contact_nonce'], 'sosiologi_contact_form') ) {
        wp_safe_redirect(add_query_arg('kontak', 'error', $redirect_url));
        exit;
    }

    // Honeypot sederhana untuk menyaring bot
    if ( ! empty($_POST['contact_website']) ) {
        wp_safe_redirect(add_query_arg('kontak', 'success', $redirect_url));
        exit;
    }

    $name    = isset($_POST['contact_name']) ? sanitize_text_field(wp_unslash($_POST['contact_name'])) : '';
    $email   = isset($_POST['contact_email']) ? sanitize_email(wp_unslash($_POST['contact_email'])) : '';
    $subject = isset($_POST['contact_subject']) ? sanitize_text_field(wp_unslash($_POST['contact_subject'])) : '';
    $message = isset($_POST['contact_message']) ? sanitize_textarea_field(wp_unslash($_POST['contact_message'])) : '';

    if ( empty($name) || empty($email) || ! is_email($email) || empty($message) ) {
        wp_safe_redirect(add_query_arg('kontak', 'error', $redirect_url));
        exit;
    }

    $contact_cfg  = function_exists('sosiologi_get_contact_settings') ? sosiologi_get_contact_settings() : array();
    $to           = ! empty($contact_cfg['recipient_email']) && is_email($contact_cfg['recipient_email']) ? $contact_cfg['recipient_email'] : get_option('admin_email');
    $site_name    = get_bloginfo('name');
    $mail_subject = sprintf('[%s] Pesan Kontak: %s', $site_name, $subject ? $subject : $name);
    $mail_body    = "Ada pesan baru melalui formulir kontak website:\n\n"
                   . "Nama    : {$name}\n"
                   . "Email   : {$email}\n"
                   . "Subjek  : {$subject}\n\n"
                   . "Pesan:\n{$message}\n";
    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        sprintf('Reply-To: %s <%s>', $name, $email),
    );

    $sent = @wp_mail($to, $mail_subject, $mail_body, $headers);

    // Selalu simpan pesan ke Kotak Masuk Kontak (CPT pesan_kontak)
    $inbox_id = wp_insert_post(array(
        'post_type'    => 'pesan_kontak',
        'post_title'   => $subject ? $subject : ('Pesan dari ' . $name),
        'post_content' => $message,
        'post_status'  => 'publish',
    ));
    if ( $inbox_id && ! is_wp_error($inbox_id) ) {
        update_post_meta($inbox_id, 'pengirim', $name);
        update_post_meta($inbox_id, 'email', $email);
        update_post_meta($inbox_id, 'subjek', $subject ? $subject : 'Pesan Umum');
        update_post_meta($inbox_id, 'status_baca', 'baru');
        update_post_meta($inbox_id, 'mail_sent', $sent ? 'sent' : 'saved_only');
        update_post_meta($inbox_id, 'ip_address', isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : '');
    }

    $ok = ($sent || ($inbox_id && ! is_wp_error($inbox_id)));
    wp_safe_redirect(add_query_arg('kontak', $ok ? 'success' : 'error', $redirect_url));
    exit;
}
add_action('admin_post_sosiologi_contact_form', 'sosiologi_handle_contact_form');
add_action('admin_post_nopriv_sosiologi_contact_form', 'sosiologi_handle_contact_form');

// ============================================================
// ACF FIELD GROUP UNTUK CPT "BUKU"
// ============================================================
//
// Didaftarkan lewat kode (bukan lewat UI ACF) supaya field selalu ada
// begitu plugin Advanced Custom Fields (versi gratis pun cukup) aktif,
// tanpa perlu import/export field group secara manual.
//
// Field yang tersedia di form Tambah/Edit Buku:
// - Nama Penulis  (meta key: nama_penulis)
// - Penerbit      (meta key: penerbit)
// - Tahun Terbit  (meta key: tahun_terbit)
// - ISBN          (meta key: isbn)
// Foto Sampul memakai Featured Image bawaan WordPress (sudah didukung CPT buku).

add_action( 'acf/init', function () {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }

    acf_add_local_field_group( array(
        'key'      => 'group_buku_detail',
        'title'    => 'Detail Buku',
        'fields'   => array(
            array(
                'key'           => 'field_buku_nama_penulis',
                'label'         => 'Nama Penulis',
                'name'          => 'nama_penulis',
                'type'          => 'text',
                'required'      => 1,
                'instructions'  => 'Nama lengkap penulis buku.',
            ),
            array(
                'key'           => 'field_buku_penerbit',
                'label'         => 'Penerbit',
                'name'          => 'penerbit',
                'type'          => 'text',
                'required'      => 0,
                'instructions'  => 'Nama penerbit buku.',
            ),
            array(
                'key'           => 'field_buku_tahun_terbit',
                'label'         => 'Tahun Terbit',
                'name'          => 'tahun_terbit',
                'type'          => 'number',
                'required'      => 0,
                'min'           => 1900,
                'max'           => (int) date( 'Y' ) + 1,
                'instructions'  => 'Contoh: 2024',
            ),
            array(
                'key'           => 'field_buku_isbn',
                'label'         => 'ISBN',
                'name'          => 'isbn',
                'type'          => 'text',
                'required'      => 0,
                'instructions'  => 'Nomor ISBN buku (opsional, tapi disarankan diisi karena dipakai sebagai kunci saat import CSV).',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'buku',
                ),
            ),
        ),
        'menu_order'            => 0,
        'position'              => 'normal',
        'style'                 => 'default',
        'label_placement'       => 'top',
        'instruction_placement' => 'label',
        'active'                => true,
    ) );
} );

// Tampilkan pemberitahuan di admin jika plugin ACF belum aktif,
// supaya jelas kenapa field detail buku belum muncul.
add_action( 'admin_notices', function () {
    if ( function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }
    $screen = get_current_screen();
    if ( ! $screen || strpos( $screen->id, 'buku' ) === false ) {
        return;
    }
    echo '<div class="notice notice-warning"><p>';
    echo 'Plugin <strong>Advanced Custom Fields</strong> belum aktif. Install &amp; aktifkan plugin ACF (versi gratis sudah cukup) agar field Nama Penulis, Penerbit, Tahun Terbit, dan ISBN muncul di form Buku.';
    echo '</p></div>';
} );

// ============================================================
// ACF FIELD GROUP UNTUK CPT "PENGABDIAN"
// ============================================================
//
// Judul Pengabdian memakai judul post bawaan (post_title), sama seperti CPT Buku.
// Field detail lain didaftarkan lewat kode supaya selalu ada begitu plugin ACF aktif:
// - Nama                (meta key: nama)
// - Jenis Pengabdian     (meta key: jenis_pengabdian)
// - Tanggal Pelaksanaan  (meta key: tanggal_pelaksanaan, disimpan format Ymd oleh ACF)
// - Tahun Pelaksanaan    (meta key: tahun_pelaksanaan)
// - Lokasi Pelaksanaan   (meta key: lokasi_pelaksanaan)
// - Link Dokumen (Sertifikat/Surat Tugas/Dokumen Pendukung) (meta key: link_dokumen)

add_action( 'acf/init', function () {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }

    acf_add_local_field_group( array(
        'key'      => 'group_pengabdian_detail',
        'title'    => 'Detail Pengabdian',
        'fields'   => array(
            array(
                'key'          => 'field_pengabdian_nama',
                'label'        => 'Nama',
                'name'         => 'nama',
                'type'         => 'text',
                'required'     => 1,
                'instructions' => 'Nama dosen/tim pelaksana kegiatan pengabdian.',
            ),
            array(
                'key'          => 'field_pengabdian_jenis',
                'label'        => 'Jenis Pengabdian',
                'name'         => 'jenis_pengabdian',
                'type'         => 'text',
                'required'     => 0,
                'instructions' => 'Contoh: Pengabdian Mandiri, Pengabdian Kelompok, Hibah Internal, Hibah Eksternal, dsb.',
            ),
            array(
                'key'           => 'field_pengabdian_tanggal',
                'label'         => 'Tanggal Pelaksanaan',
                'name'          => 'tanggal_pelaksanaan',
                'type'          => 'date_picker',
                'required'      => 0,
                'display_format' => 'd/m/Y',
                'return_format'  => 'd/m/Y',
                'first_day'      => 1,
            ),
            array(
                'key'          => 'field_pengabdian_tahun',
                'label'        => 'Tahun Pelaksanaan',
                'name'         => 'tahun_pelaksanaan',
                'type'         => 'number',
                'required'     => 0,
                'min'          => 1990,
                'max'          => (int) date( 'Y' ) + 1,
                'instructions' => 'Contoh: 2024',
            ),
            array(
                'key'          => 'field_pengabdian_lokasi',
                'label'        => 'Lokasi Pelaksanaan',
                'name'         => 'lokasi_pelaksanaan',
                'type'         => 'text',
                'required'     => 0,
                'instructions' => 'Contoh: Kelurahan Talise, Kota Palu.',
            ),
            array(
                'key'          => 'field_pengabdian_link',
                'label'        => 'Upload File Sertifikat Pengabdian/Surat Tugas/Dokumen Pendukung (Link)',
                'name'         => 'link_dokumen',
                'type'         => 'url',
                'required'     => 0,
                'instructions' => 'Tempel link dokumen (misalnya link share Google Drive), bukan upload file langsung.',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'pengabdian',
                ),
            ),
        ),
        'menu_order'            => 0,
        'position'              => 'normal',
        'style'                 => 'default',
        'label_placement'       => 'top',
        'instruction_placement' => 'label',
        'active'                => true,
    ) );
} );

// Tampilkan pemberitahuan di admin jika plugin ACF belum aktif untuk layar Pengabdian.
add_action( 'admin_notices', function () {
    if ( function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }
    $screen = get_current_screen();
    if ( ! $screen || strpos( $screen->id, 'pengabdian' ) === false ) {
        return;
    }
    echo '<div class="notice notice-warning"><p>';
    echo 'Plugin <strong>Advanced Custom Fields</strong> belum aktif. Install &amp; aktifkan plugin ACF (versi gratis sudah cukup) agar field Nama, Jenis Pengabdian, Tanggal Pelaksanaan, Tahun Pelaksanaan, Lokasi Pelaksanaan, dan Link Dokumen muncul di form Pengabdian.';
    echo '</p></div>';
} );

/**
 * Ubah string tanggal (berbagai format umum) menjadi format Ymd,
 * format yang dipakai ACF date_picker untuk menyimpan meta 'tanggal_pelaksanaan'.
 * Dengan begini, tanggal yang diimpor lewat Excel tetap terbaca benar
 * saat postingan dibuka lagi di form edit admin.
 *
 * @param string $value Nilai tanggal mentah dari sel Excel.
 * @return string Format Ymd (contoh: 20240115), atau string kosong kalau tidak dikenali.
 */
function sosiologi_parse_date_to_ymd( $value ) {
    $value = trim( (string) $value );
    if ( '' === $value ) {
        return '';
    }

    // Sudah dalam format Ymd (8 digit angka), misalnya hasil ekspor sebelumnya.
    if ( preg_match( '/^\d{8}$/', $value ) ) {
        return $value;
    }

    foreach ( array( 'd-m-Y', 'd/m/Y', 'Y-m-d', 'Y/m/d' ) as $format ) {
        $date = DateTime::createFromFormat( $format, $value );
        if ( $date instanceof DateTime ) {
            return $date->format( 'Ymd' );
        }
    }

    // Upaya terakhir: coba parser tanggal umum PHP.
    $timestamp = strtotime( $value );
    if ( false !== $timestamp ) {
        return gmdate( 'Ymd', $timestamp );
    }

    return '';
}

/**
 * Ubah meta tanggal berformat Ymd (format simpan ACF) menjadi format
 * yang enak dibaca (d-m-Y) untuk ditampilkan di tabel/Excel.
 *
 * @param string $ymd Nilai meta 'tanggal_pelaksanaan'.
 * @return string Format d-m-Y, atau nilai asli kalau formatnya tidak dikenali.
 */
function sosiologi_format_ymd_display( $ymd ) {
    $ymd = trim( (string) $ymd );
    if ( '' === $ymd || ! preg_match( '/^\d{8}$/', $ymd ) ) {
        return $ymd;
    }
    $date = DateTime::createFromFormat( 'Ymd', $ymd );
    return $date ? $date->format( 'd-m-Y' ) : $ymd;
}

/**
 * Ambil daftar kegiatan Pengabdian sebagai array asosiatif sederhana,
 * dipakai bersama oleh template tampilan publik dan fitur export Excel.
 *
 * @param string $post_status Status post yang diambil ('publish' untuk tampilan publik, 'any' untuk export admin).
 * @return array<int, array{id:int,judul:string,nama:string,jenis:string,tanggal:string,tahun:string,lokasi:string,link:string}>
 */
function sosiologi_get_pengabdian_items( $post_status = 'publish' ) {
    $posts = get_posts( array(
        'post_type'      => 'pengabdian',
        'posts_per_page' => -1,
        'post_status'    => $post_status,
    ) );

    $items = array();
    foreach ( $posts as $post ) {
        $items[] = array(
            'id'      => $post->ID,
            'judul'   => $post->post_title,
            'nama'    => get_post_meta( $post->ID, 'nama', true ),
            'jenis'   => get_post_meta( $post->ID, 'jenis_pengabdian', true ),
            'tanggal' => sosiologi_format_ymd_display( get_post_meta( $post->ID, 'tanggal_pelaksanaan', true ) ),
            'tahun'   => get_post_meta( $post->ID, 'tahun_pelaksanaan', true ),
            'lokasi'  => get_post_meta( $post->ID, 'lokasi_pelaksanaan', true ),
            'link'    => get_post_meta( $post->ID, 'link_dokumen', true ),
        );
    }

    // Urutkan: tahun terbaru dulu, lalu judul A-Z untuk tahun yang sama.
    usort( $items, function ( $a, $b ) {
        $tahun_a = (int) $a['tahun'];
        $tahun_b = (int) $b['tahun'];
        if ( $tahun_a !== $tahun_b ) {
            return $tahun_b <=> $tahun_a;
        }
        return strcasecmp( $a['judul'], $b['judul'] );
    } );

    return $items;
}

// ============================================================
// IMPORT / EXPORT DATA PENGABDIAN (XLSX)
// ============================================================
//
// Menambahkan submenu "Import/Export" di bawah menu Pengabdian pada admin.
// - Export: unduh semua data pengabdian sebagai file Excel (.xlsx).
// - Import: upload file Excel dengan format kolom yang sama untuk membuat
//   atau memperbarui data pengabdian secara massal. Baris dicocokkan lewat
//   kombinasi Judul Pengabdian + Tahun Pelaksanaan; kalau tidak ditemukan,
//   akan dibuat sebagai pengabdian baru.

add_action( 'admin_menu', function () {
    add_submenu_page(
        'edit.php?post_type=pengabdian',
        'Import/Export Pengabdian',
        'Import/Export',
        'manage_options',
        'pengabdian-import-export',
        'sosiologi_render_pengabdian_import_export_page'
    );
} );

function sosiologi_render_pengabdian_import_export_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'Anda tidak memiliki izin untuk mengakses halaman ini.', 'sosiologi' ) );
    }
    ?>
    <div class="wrap">
        <h1>Import / Export Data Pengabdian</h1>

        <?php if ( isset( $_GET['impor'] ) && 'sukses' === $_GET['impor'] ) : ?>
            <div class="notice notice-success is-dismissible">
                <p>
                    Import selesai.
                    <?php
                    printf(
                        'Ditambahkan: %d pengabdian baru. Diperbarui: %d pengabdian.',
                        isset( $_GET['ditambah'] ) ? absint( $_GET['ditambah'] ) : 0,
                        isset( $_GET['diperbarui'] ) ? absint( $_GET['diperbarui'] ) : 0
                    );
                    ?>
                </p>
            </div>
        <?php elseif ( isset( $_GET['impor'] ) && 'gagal' === $_GET['impor'] ) : ?>
            <div class="notice notice-error is-dismissible">
                <p>Import gagal. Pastikan file Excel (.xlsx) valid dan formatnya sesuai template di bawah.</p>
            </div>
        <?php endif; ?>

        <div class="card" style="max-width:700px; padding:20px; margin-top:20px;">
            <h2>1. Download Template</h2>
            <p>Unduh template Excel kosong (sudah ada judul kolom dan satu baris contoh) untuk diisi admin, lalu upload lagi lewat form Import di bawah.</p>
            <form method="get" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <input type="hidden" name="action" value="sosiologi_download_pengabdian_template">
                <?php wp_nonce_field( 'sosiologi_template_pengabdian_nonce', 'sosiologi_template_pengabdian_nonce_field' ); ?>
                <button type="submit" class="button">Download Template Excel</button>
            </form>
        </div>

        <div class="card" style="max-width:700px; padding:20px; margin-top:20px;">
            <h2>2. Export Data Pengabdian</h2>
            <p>Unduh seluruh data pengabdian yang sudah tersimpan dalam format Excel (.xlsx).</p>
            <form method="get" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <input type="hidden" name="action" value="sosiologi_export_pengabdian_xlsx">
                <?php wp_nonce_field( 'sosiologi_export_pengabdian_nonce', 'sosiologi_export_pengabdian_nonce_field' ); ?>
                <button type="submit" class="button button-primary">Export ke Excel (.xlsx)</button>
            </form>
        </div>

        <div class="card" style="max-width:700px; padding:20px; margin-top:20px;">
            <h2>3. Import Data Pengabdian</h2>
            <p>Upload file Excel (.xlsx) dengan urutan kolom berikut (baris pertama adalah judul kolom, akan dilewati otomatis):</p>
            <ol>
                <li>Judul Pengabdian</li>
                <li>Nama</li>
                <li>Jenis Pengabdian</li>
                <li>Tanggal Pelaksanaan (format: 15-01-2024 atau 2024-01-15)</li>
                <li>Tahun Pelaksanaan</li>
                <li>Lokasi Pelaksanaan</li>
                <li>Link Dokumen Sertifikat/Surat Tugas/Dokumen Pendukung</li>
            </ol>
            <p>Baris dicocokkan lewat kombinasi <strong>Judul Pengabdian</strong> dan <strong>Tahun Pelaksanaan</strong> yang sama persis dengan data yang sudah ada &mdash; kalau cocok, datanya akan <strong>diperbarui</strong>. Kalau tidak ditemukan, akan dibuat sebagai <strong>pengabdian baru</strong>. Cara termudah: pakai template di langkah 1, jangan ubah urutan kolomnya.</p>
            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data">
                <input type="hidden" name="action" value="sosiologi_import_pengabdian_xlsx">
                <?php wp_nonce_field( 'sosiologi_import_pengabdian_nonce', 'sosiologi_import_pengabdian_nonce_field' ); ?>
                <p>
                    <input type="file" name="pengabdian_xlsx_file" accept=".xlsx" required>
                </p>
                <button type="submit" class="button button-primary">Import dari Excel</button>
            </form>
        </div>
    </div>
    <?php
}

// --- Handler Download Template ---
add_action( 'admin_post_sosiologi_download_pengabdian_template', 'sosiologi_download_pengabdian_template' );
function sosiologi_download_pengabdian_template() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'Anda tidak memiliki izin untuk melakukan ini.', 'sosiologi' ) );
    }
    check_admin_referer( 'sosiologi_template_pengabdian_nonce', 'sosiologi_template_pengabdian_nonce_field' );

    $rows = array(
        array( 'Judul Pengabdian', 'Nama', 'Jenis Pengabdian', 'Tanggal Pelaksanaan', 'Tahun Pelaksanaan', 'Lokasi Pelaksanaan', 'Link Dokumen Sertifikat/Surat Tugas/Dokumen Pendukung' ),
        array(
            'Contoh: Pemberdayaan Masyarakat Pesisir melalui Ekonomi Kreatif',
            'Dr. Siti Aminah, M.Si',
            'Pengabdian Kelompok',
            '15-01-2024',
            '2024',
            'Kelurahan Talise, Kota Palu',
            'https://drive.google.com/file/d/FILE_ID/view',
        ),
    );

    $tmp_path = sosiologi_write_xlsx( $rows, 'Template Pengabdian' );
    if ( ! $tmp_path || ! file_exists( $tmp_path ) ) {
        wp_die( 'Gagal membuat file template. Coba lagi, atau hubungi hosting jika masalah berlanjut.' );
    }

    nocache_headers();
    header( 'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' );
    header( 'Content-Disposition: attachment; filename=template-import-pengabdian.xlsx' );
    header( 'Content-Length: ' . filesize( $tmp_path ) );
    readfile( $tmp_path );
    unlink( $tmp_path );
    exit;
}

// --- Handler Export ---
add_action( 'admin_post_sosiologi_export_pengabdian_xlsx', 'sosiologi_export_pengabdian_xlsx' );
function sosiologi_export_pengabdian_xlsx() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'Anda tidak memiliki izin untuk melakukan ini.', 'sosiologi' ) );
    }
    check_admin_referer( 'sosiologi_export_pengabdian_nonce', 'sosiologi_export_pengabdian_nonce_field' );

    $items = sosiologi_get_pengabdian_items( 'any' );

    $rows   = array();
    $rows[] = array( 'Judul Pengabdian', 'Nama', 'Jenis Pengabdian', 'Tanggal Pelaksanaan', 'Tahun Pelaksanaan', 'Lokasi Pelaksanaan', 'Link Dokumen Sertifikat/Surat Tugas/Dokumen Pendukung' );

    foreach ( $items as $item ) {
        $rows[] = array(
            $item['judul'],
            $item['nama'],
            $item['jenis'],
            $item['tanggal'],
            $item['tahun'],
            $item['lokasi'],
            $item['link'],
        );
    }

    $tmp_path = sosiologi_write_xlsx( $rows, 'Data Pengabdian' );
    if ( ! $tmp_path || ! file_exists( $tmp_path ) ) {
        wp_die( 'Gagal membuat file Excel. Coba lagi, atau hubungi hosting jika masalah berlanjut.' );
    }

    nocache_headers();
    header( 'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' );
    header( 'Content-Disposition: attachment; filename=data-pengabdian-' . gmdate( 'Y-m-d' ) . '.xlsx' );
    header( 'Content-Length: ' . filesize( $tmp_path ) );
    readfile( $tmp_path );
    unlink( $tmp_path );
    exit;
}

// --- Handler Import ---
add_action( 'admin_post_sosiologi_import_pengabdian_xlsx', 'sosiologi_import_pengabdian_xlsx' );
function sosiologi_import_pengabdian_xlsx() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'Anda tidak memiliki izin untuk melakukan ini.', 'sosiologi' ) );
    }
    check_admin_referer( 'sosiologi_import_pengabdian_nonce', 'sosiologi_import_pengabdian_nonce_field' );

    $redirect_base = admin_url( 'edit.php?post_type=pengabdian&page=pengabdian-import-export' );

    if ( empty( $_FILES['pengabdian_xlsx_file']['tmp_name'] ) || ! is_uploaded_file( $_FILES['pengabdian_xlsx_file']['tmp_name'] ) ) {
        wp_safe_redirect( add_query_arg( 'impor', 'gagal', $redirect_base ) );
        exit;
    }

    $all_rows = sosiologi_read_xlsx_rows( $_FILES['pengabdian_xlsx_file']['tmp_name'] );
    if ( empty( $all_rows ) ) {
        wp_safe_redirect( add_query_arg( 'impor', 'gagal', $redirect_base ) );
        exit;
    }

    array_shift( $all_rows ); // baris pertama = judul kolom, dilewati.

    $added   = 0;
    $updated = 0;

    foreach ( $all_rows as $row ) {
        $judul = isset( $row[0] ) ? sanitize_text_field( trim( $row[0] ) ) : '';
        if ( '' === $judul ) {
            continue; // Judul wajib diisi, lewati baris kosong/rusak.
        }

        $nama    = isset( $row[1] ) ? sanitize_text_field( trim( $row[1] ) ) : '';
        $jenis   = isset( $row[2] ) ? sanitize_text_field( trim( $row[2] ) ) : '';
        $tanggal = isset( $row[3] ) ? sosiologi_parse_date_to_ymd( $row[3] ) : '';
        $tahun   = isset( $row[4] ) ? sanitize_text_field( trim( $row[4] ) ) : '';
        $lokasi  = isset( $row[5] ) ? sanitize_text_field( trim( $row[5] ) ) : '';
        $link    = isset( $row[6] ) ? esc_url_raw( trim( $row[6] ) ) : '';

        // Cari pengabdian yang sudah ada berdasarkan Judul + Tahun Pelaksanaan.
        $existing_id = 0;
        $existing    = get_posts( array(
            'post_type'      => 'pengabdian',
            'posts_per_page' => 1,
            'post_status'    => 'any',
            'title'          => $judul,
            'meta_key'       => 'tahun_pelaksanaan',
            'meta_value'     => $tahun,
            'fields'         => 'ids',
        ) );
        if ( ! empty( $existing ) ) {
            $existing_id = $existing[0];
        }

        $post_data = array(
            'post_title'  => $judul,
            'post_type'   => 'pengabdian',
            'post_status' => 'publish',
        );

        if ( $existing_id ) {
            $post_data['ID'] = $existing_id;
            $post_id = wp_update_post( $post_data, true );
            if ( ! is_wp_error( $post_id ) ) {
                $updated++;
            }
        } else {
            $post_id = wp_insert_post( $post_data, true );
            if ( ! is_wp_error( $post_id ) ) {
                $added++;
            }
        }

        if ( $post_id && ! is_wp_error( $post_id ) ) {
            update_post_meta( $post_id, 'nama', $nama );
            update_post_meta( $post_id, 'jenis_pengabdian', $jenis );
            update_post_meta( $post_id, 'tanggal_pelaksanaan', $tanggal );
            update_post_meta( $post_id, 'tahun_pelaksanaan', $tahun );
            update_post_meta( $post_id, 'lokasi_pelaksanaan', $lokasi );
            update_post_meta( $post_id, 'link_dokumen', $link );
        }
    }

    wp_safe_redirect( add_query_arg( array(
        'impor'      => 'sukses',
        'ditambah'   => $added,
        'diperbarui' => $updated,
    ), $redirect_base ) );
    exit;
}
// ============================================================
// END IMPORT / EXPORT DATA PENGABDIAN
// ============================================================

// ============================================================
// ACF FIELD GROUP UNTUK CPT "PUBLIKASI"
// ============================================================
//
// Judul Tulisan memakai judul post bawaan (post_title), sama seperti CPT Pengabdian.
// Field detail lain didaftarkan lewat kode supaya selalu ada begitu plugin ACF aktif:
// - Nama Dosen         (meta key: dosen)
// - Jenis Penelitian    (meta key: jenis_penelitian)
// - Media Publikasi     (meta key: media_publikasi)
// - Status Penulis      (meta key: status_penulis)
// - Tahun Terbit        (meta key: tahun_terbit)
// - Link Media Publikasi (meta key: link_media)
// - Link Dokumen         (meta key: dokumen)

add_action( 'acf/init', function () {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }

    acf_add_local_field_group( array(
        'key'      => 'group_publikasi_detail',
        'title'    => 'Detail Publikasi',
        'fields'   => array(
            array(
                'key'          => 'field_publikasi_dosen',
                'label'        => 'Nama Dosen',
                'name'         => 'dosen',
                'type'         => 'text',
                'required'     => 1,
                'instructions' => 'Nama dosen penulis, contoh: Dr. Ahmad Yani, M.A.',
            ),
            array(
                'key'          => 'field_publikasi_jenis',
                'label'        => 'Jenis Penelitian',
                'name'         => 'jenis_penelitian',
                'type'         => 'text',
                'required'     => 0,
                'instructions' => 'Contoh: Penelitian Dasar, Penelitian Terapan, Penelitian Pengembangan, Pengabdian Masyarakat.',
            ),
            array(
                'key'          => 'field_publikasi_media',
                'label'        => 'Media Publikasi',
                'name'         => 'media_publikasi',
                'type'         => 'text',
                'required'     => 0,
                'instructions' => 'Contoh: nama jurnal/penerbit beserta volume, misalnya "Journal of Asian Social Studies, Vol. 45(2)".',
            ),
            array(
                'key'          => 'field_publikasi_status',
                'label'        => 'Status Penulis',
                'name'         => 'status_penulis',
                'type'         => 'text',
                'required'     => 0,
                'instructions' => 'Contoh: Penulis Pertama, Penulis Kedua, Penulis Tunggal, Corresponding Author.',
            ),
            array(
                'key'          => 'field_publikasi_tahun',
                'label'        => 'Tahun Terbit',
                'name'         => 'tahun_terbit',
                'type'         => 'number',
                'required'     => 0,
                'min'          => 1990,
                'max'          => (int) date( 'Y' ) + 1,
                'instructions' => 'Contoh: 2024',
            ),
            array(
                'key'          => 'field_publikasi_link_media',
                'label'        => 'Link Media Publikasi',
                'name'         => 'link_media',
                'type'         => 'url',
                'required'     => 0,
                'instructions' => 'Link menuju media publikasi (jurnal/penerbit) tempat tulisan diterbitkan.',
            ),
            array(
                'key'          => 'field_publikasi_dokumen',
                'label'        => 'Link Dokumen',
                'name'         => 'dokumen',
                'type'         => 'url',
                'required'     => 0,
                'instructions' => 'Link dokumen lengkap (PDF/Google Drive) dari tulisan.',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'publikasi',
                ),
            ),
        ),
        'menu_order'            => 0,
        'position'              => 'normal',
        'style'                 => 'default',
        'label_placement'       => 'top',
        'instruction_placement' => 'label',
        'active'                => true,
    ) );
} );

// Tampilkan pemberitahuan di admin jika plugin ACF belum aktif untuk layar Publikasi.
add_action( 'admin_notices', function () {
    if ( function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }
    $screen = get_current_screen();
    if ( ! $screen || strpos( $screen->id, 'publikasi' ) === false ) {
        return;
    }
    echo '<div class="notice notice-warning"><p>';
    echo 'Plugin <strong>Advanced Custom Fields</strong> belum aktif. Install &amp; aktifkan plugin ACF (versi gratis sudah cukup) agar field Nama Dosen, Jenis Penelitian, Media Publikasi, Status Penulis, Tahun Terbit, Link Media, dan Link Dokumen muncul di form Publikasi.';
    echo '</p></div>';
} );

/**
 * Ambil daftar Publikasi sebagai array asosiatif sederhana,
 * dipakai bersama oleh template tampilan publik dan fitur export Excel.
 *
 * @param string $post_status Status post yang diambil ('publish' untuk tampilan publik, 'any' untuk export admin).
 * @return array<int, array{id:int,judul:string,dosen:string,jenis:string,media:string,status:string,tahun:string,link_media:string,dokumen:string}>
 */
function sosiologi_get_publikasi_items( $post_status = 'publish' ) {
    $posts = get_posts( array(
        'post_type'      => 'publikasi',
        'posts_per_page' => -1,
        'post_status'    => $post_status,
    ) );

    $items = array();
    foreach ( $posts as $post ) {
        $items[] = array(
            'id'         => $post->ID,
            'judul'      => $post->post_title,
            'dosen'      => get_post_meta( $post->ID, 'dosen', true ),
            'jenis'      => get_post_meta( $post->ID, 'jenis_penelitian', true ),
            'media'      => get_post_meta( $post->ID, 'media_publikasi', true ),
            'status'     => get_post_meta( $post->ID, 'status_penulis', true ),
            'tahun'      => get_post_meta( $post->ID, 'tahun_terbit', true ),
            'link_media' => get_post_meta( $post->ID, 'link_media', true ),
            'dokumen'    => get_post_meta( $post->ID, 'dokumen', true ),
        );
    }

    // Urutkan: tahun terbaru dulu, lalu judul A-Z untuk tahun yang sama.
    usort( $items, function ( $a, $b ) {
        $tahun_a = (int) $a['tahun'];
        $tahun_b = (int) $b['tahun'];
        if ( $tahun_a !== $tahun_b ) {
            return $tahun_b <=> $tahun_a;
        }
        return strcasecmp( $a['judul'], $b['judul'] );
    } );

    return $items;
}

// ============================================================
// ACF FIELD GROUP: SOSIOLOGI IN MEDIA
// ============================================================
// PERBAIKAN: sebelumnya halaman "Sosiologi in Media" (SosiologiInMediaTemplate.php)
// sama sekali tidak terhubung ke database — kontennya hardcode langsung di JavaScript
// (const newsData = [...] berisi 6 contoh data dummy dengan link ke example.com).
// Akibatnya postingan yang dibuat admin lewat wp-admin tidak pernah muncul di halaman
// arsip, dan di Beranda malah tampil "Belum ada konten terbaru" karena query di sana
// membaca database asli yang memang masih kosong.
// Field di bawah ini melengkapi field "Deskripsi" yang sudah dipakai di HomeTemplate.php
// (get_field('deskripsi')), ditambah Sumber Media & Link Berita Asli.
add_action( 'acf/init', function () {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }

    acf_add_local_field_group( array(
        'key'      => 'group_media_detail',
        'title'    => 'Detail Sosiologi in Media',
        'fields'   => array(
            array(
                'key'          => 'field_media_deskripsi',
                'label'        => 'Deskripsi Singkat',
                'name'         => 'deskripsi',
                'type'         => 'textarea',
                'required'     => 0,
                'rows'         => 3,
                'instructions' => 'Ringkasan singkat liputan/kutipan media (ditampilkan di kartu). Kalau dikosongkan, akan otomatis memakai ringkasan dari isi postingan.',
            ),
            array(
                'key'          => 'field_media_sumber',
                'label'        => 'Sumber Media',
                'name'         => 'sumber_media',
                'type'         => 'text',
                'required'     => 0,
                'instructions' => 'Nama media yang meliput, contoh: Kompas.com, RRI Palu, Tempo.co.',
            ),
            array(
                'key'          => 'field_media_link',
                'label'        => 'Link Berita Asli',
                'name'         => 'link_media',
                'type'         => 'url',
                'required'     => 1,
                'instructions' => 'Link menuju artikel/berita asli di media tersebut. Ini yang dibuka saat pengunjung klik "Baca Artikel".',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'media',
                ),
            ),
        ),
        'menu_order'            => 0,
        'position'              => 'normal',
        'style'                 => 'default',
        'label_placement'       => 'top',
        'instruction_placement' => 'label',
        'active'                => true,
    ) );
} );

add_action( 'admin_notices', function () {
    if ( function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }
    $screen = get_current_screen();
    if ( ! $screen || strpos( $screen->id, '_media' ) === false ) {
        return;
    }
    echo '<div class="notice notice-warning"><p>';
    echo 'Plugin <strong>Advanced Custom Fields</strong> belum aktif. Install &amp; aktifkan plugin ACF (versi gratis sudah cukup) agar field Deskripsi, Sumber Media, dan Link Berita Asli muncul di form Sosiologi in Media.';
    echo '</p></div>';
} );

/**
 * Placeholder gambar ringan (inline SVG, tanpa request eksternal) untuk dipakai saat
 * sebuah post belum punya featured image. Dipakai supaya tidak ada <img src=""> kosong
 * (anti-pattern yang bisa memicu reload halaman di beberapa browser) dan tidak perlu
 * hotlink ke layanan pihak ketiga seperti placehold.jp/picsum.photos.
 *
 * @param string $label Teks singkat yang ditampilkan di tengah placeholder.
 * @return string Data URI siap pakai di atribut src.
 */
function sosiologi_placeholder_image_data_uri( $label = 'Sosiologi Untad' ) {
    $label = esc_html( $label );
    $svg   = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600">'
        . '<defs><linearGradient id="g" x1="0%" y1="0%" x2="100%" y2="100%">'
        . '<stop offset="0%" stop-color="#8B1D2C"/><stop offset="100%" stop-color="#3d0c11"/>'
        . '</linearGradient></defs>'
        . '<rect width="800" height="600" fill="url(#g)"/>'
        . '<text x="400" y="310" font-family="Arial, sans-serif" font-size="34" font-weight="700" fill="#F2B705" text-anchor="middle">' . $label . '</text>'
        . '</svg>';
    return 'data:image/svg+xml;base64,' . base64_encode( $svg );
}

/**
 * Ambil daftar "Sosiologi in Media" (post_type 'media') sebagai array asosiatif,
 * siap dipakai baik oleh SosiologiInMediaTemplate.php maupun HomeTemplate.php.
 *
 * @param int $limit -1 untuk semua data.
 * @return array<int, array{id:int,title:string,excerpt:string,category:string,year:int,link:string,image:string,permalink:string}>
 */
function sosiologi_get_media_items( $limit = -1 ) {
    $posts = get_posts( array(
        'post_type'      => 'media',
        'posts_per_page' => $limit,
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC',
    ) );

    $items = array();
    foreach ( $posts as $post ) {
        $deskripsi = get_post_meta( $post->ID, 'deskripsi', true );
        if ( '' === trim( (string) $deskripsi ) ) {
            $deskripsi = wp_trim_words( wp_strip_all_tags( $post->post_content ), 20, '...' );
        }

        $link_media = get_post_meta( $post->ID, 'link_media', true );

        $items[] = array(
            'id'        => $post->ID,
            'title'     => $post->post_title,
            'excerpt'   => $deskripsi,
            'category'  => get_post_meta( $post->ID, 'sumber_media', true ) ?: 'Media',
            'year'      => (int) get_the_date( 'Y', $post ),
            // Kalau admin belum isi link berita asli, sementara arahkan ke halaman
            // detail post ini sendiri (bukan link mati) supaya tombol tetap berfungsi.
            'link'      => $link_media ? esc_url_raw( $link_media ) : get_permalink( $post ),
            'image'     => get_the_post_thumbnail_url( $post, 'large' ) ?: sosiologi_placeholder_image_data_uri( 'Sosiologi in Media' ),
            'permalink' => get_permalink( $post ),
        );
    }

    return $items;
}

// ============================================================
// ACF FIELD GROUP: FILE POLICY BRIEF
// ============================================================
// PERBAIKAN: sebelumnya halaman Policy Brief (PolicyBriefTemplate.php) juga hardcode
// data JS seperti "Sosiologi in Media" di atas, dan belum ada tempat untuk melampirkan
// file PDF-nya. Policy Brief memakai post biasa (post_type 'post') dengan kategori
// "Policy Brief" (sama seperti Berita), jadi field file di bawah ini ditempelkan
// khusus untuk post-post berkategori "Policy Brief" saja, tidak untuk Berita biasa.
add_action( 'acf/init', function () {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }

    acf_add_local_field_group( array(
        'key'      => 'group_policy_brief_detail',
        'title'    => 'File Policy Brief',
        'fields'   => array(
            array(
                'key'           => 'field_policy_brief_file',
                'label'         => 'File Policy Brief (PDF)',
                'name'          => 'file_policy_brief',
                'type'          => 'file',
                'required'      => 0,
                'return_format' => 'url',
                'mime_types'    => 'pdf',
                'instructions'  => 'Upload file PDF policy brief. Ini yang akan diunduh/dibuka saat pengunjung klik tombol "Unduh/Lihat Policy Brief".',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'post_taxonomy',
                    'operator' => '==',
                    'value'    => 'category:policy-brief',
                ),
            ),
        ),
        'menu_order'            => 0,
        'position'              => 'normal',
        'style'                 => 'default',
        'label_placement'       => 'top',
        'instruction_placement' => 'label',
        'active'                => true,
    ) );
} );

/**
 * Ambil daftar Policy Brief (post biasa berkategori "Policy Brief") sebagai array
 * asosiatif, sudah termasuk link file PDF-nya.
 *
 * @param int $limit -1 untuk semua data.
 * @return array<int, array{id:int,title:string,excerpt:string,date:string,year:int,file:string,permalink:string,image:string}>
 */
function sosiologi_get_policy_brief_items( $limit = -1 ) {
    $posts = get_posts( array(
        'post_type'      => 'post',
        'posts_per_page' => $limit,
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC',
        // PERBAIKAN: sebelumnya di HomeTemplate.php filter kategori memakai
        // category_name => 'policy brief' (ada spasi). WordPress otomatis membuat
        // slug kategori dari nama dengan mengganti spasi jadi tanda hubung, jadi
        // slug aslinya adalah 'policy-brief' bukan 'policy brief' — sebelumnya ini
        // membuat query tidak pernah menemukan post apapun.
        'category_name'  => 'policy-brief',
    ) );

    $items = array();
    foreach ( $posts as $post ) {
        $file_url = get_post_meta( $post->ID, 'file_policy_brief', true );

        // Kalau post ditandai dengan kategori lain selain "Policy Brief" (mis. "Kebijakan
        // Sosial", "Tata Kelola"), pakai itu sebagai label topik di badge kartu.
        $cats  = get_the_category( $post->ID );
        $topic = 'Policy Brief';
        foreach ( $cats as $cat ) {
            if ( 'policy-brief' !== $cat->slug ) {
                $topic = $cat->name;
                break;
            }
        }

        $items[] = array(
            'id'        => $post->ID,
            'title'     => $post->post_title,
            'excerpt'   => wp_trim_words( wp_strip_all_tags( $post->post_excerpt ? $post->post_excerpt : $post->post_content ), 20, '...' ),
            'category'  => $topic,
            'date'      => get_the_date( 'd M Y', $post ),
            'year'      => (int) get_the_date( 'Y', $post ),
            'file'      => $file_url ?: '',
            // Kalau admin belum upload file PDF, tombol tetap berfungsi dengan
            // mengarahkan ke halaman detail post ini (bukan link mati/kosong).
            'link'      => $file_url ?: get_permalink( $post ),
            'permalink' => get_permalink( $post ),
            'image'     => get_the_post_thumbnail_url( $post, 'large' ) ?: sosiologi_placeholder_image_data_uri( 'Policy Brief' ),
        );
    }

    return $items;
}

// ============================================================
// IMPORT / EXPORT DATA PUBLIKASI (XLSX)
// ============================================================
//
// Menambahkan submenu "Import/Export" di bawah menu Publikasi pada admin.
// - Export: unduh semua data publikasi sebagai file Excel (.xlsx).
// - Import: upload file Excel dengan format kolom yang sama untuk membuat
//   atau memperbarui data publikasi secara massal. Baris dicocokkan lewat
//   kombinasi Judul Tulisan + Tahun Terbit; kalau tidak ditemukan, akan
//   dibuat sebagai publikasi baru.

add_action( 'admin_menu', function () {
    add_submenu_page(
        'edit.php?post_type=publikasi',
        'Import/Export Publikasi',
        'Import/Export',
        'manage_options',
        'publikasi-import-export',
        'sosiologi_render_publikasi_import_export_page'
    );
} );

function sosiologi_render_publikasi_import_export_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'Anda tidak memiliki izin untuk mengakses halaman ini.', 'sosiologi' ) );
    }
    ?>
    <div class="wrap">
        <h1>Import / Export Data Publikasi</h1>

        <?php if ( isset( $_GET['impor'] ) && 'sukses' === $_GET['impor'] ) : ?>
            <div class="notice notice-success is-dismissible">
                <p>
                    Import selesai.
                    <?php
                    printf(
                        'Ditambahkan: %d publikasi baru. Diperbarui: %d publikasi.',
                        isset( $_GET['ditambah'] ) ? absint( $_GET['ditambah'] ) : 0,
                        isset( $_GET['diperbarui'] ) ? absint( $_GET['diperbarui'] ) : 0
                    );
                    ?>
                </p>
            </div>
        <?php elseif ( isset( $_GET['impor'] ) && 'gagal' === $_GET['impor'] ) : ?>
            <div class="notice notice-error is-dismissible">
                <p>Import gagal. Pastikan file Excel (.xlsx) valid dan formatnya sesuai template di bawah.</p>
            </div>
        <?php endif; ?>

        <div class="card" style="max-width:700px; padding:20px; margin-top:20px;">
            <h2>1. Download Template</h2>
            <p>Unduh template Excel kosong (sudah ada judul kolom dan satu baris contoh) untuk diisi admin, lalu upload lagi lewat form Import di bawah.</p>
            <form method="get" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <input type="hidden" name="action" value="sosiologi_download_publikasi_template">
                <?php wp_nonce_field( 'sosiologi_template_publikasi_nonce', 'sosiologi_template_publikasi_nonce_field' ); ?>
                <button type="submit" class="button">Download Template Excel</button>
            </form>
        </div>

        <div class="card" style="max-width:700px; padding:20px; margin-top:20px;">
            <h2>2. Export Data Publikasi</h2>
            <p>Unduh seluruh data publikasi yang sudah tersimpan dalam format Excel (.xlsx).</p>
            <form method="get" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <input type="hidden" name="action" value="sosiologi_export_publikasi_xlsx">
                <?php wp_nonce_field( 'sosiologi_export_publikasi_nonce', 'sosiologi_export_publikasi_nonce_field' ); ?>
                <button type="submit" class="button button-primary">Export ke Excel (.xlsx)</button>
            </form>
        </div>

        <div class="card" style="max-width:700px; padding:20px; margin-top:20px;">
            <h2>3. Import Data Publikasi</h2>
            <p>Upload file Excel (.xlsx) dengan urutan kolom berikut (baris pertama adalah judul kolom, akan dilewati otomatis):</p>
            <ol>
                <li>Judul Tulisan</li>
                <li>Nama Dosen</li>
                <li>Jenis Penelitian</li>
                <li>Media Publikasi</li>
                <li>Status Penulis</li>
                <li>Tahun Terbit</li>
                <li>Link Media Publikasi</li>
                <li>Link Dokumen</li>
            </ol>
            <p>Baris dicocokkan lewat kombinasi <strong>Judul Tulisan</strong> dan <strong>Tahun Terbit</strong> yang sama persis dengan data yang sudah ada &mdash; kalau cocok, datanya akan <strong>diperbarui</strong>. Kalau tidak ditemukan, akan dibuat sebagai <strong>publikasi baru</strong>. Cara termudah: pakai template di langkah 1, jangan ubah urutan kolomnya.</p>
            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data">
                <input type="hidden" name="action" value="sosiologi_import_publikasi_xlsx">
                <?php wp_nonce_field( 'sosiologi_import_publikasi_nonce', 'sosiologi_import_publikasi_nonce_field' ); ?>
                <p>
                    <input type="file" name="publikasi_xlsx_file" accept=".xlsx" required>
                </p>
                <button type="submit" class="button button-primary">Import dari Excel</button>
            </form>
        </div>
    </div>
    <?php
}

// --- Handler Download Template ---
add_action( 'admin_post_sosiologi_download_publikasi_template', 'sosiologi_download_publikasi_template' );
function sosiologi_download_publikasi_template() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'Anda tidak memiliki izin untuk melakukan ini.', 'sosiologi' ) );
    }
    check_admin_referer( 'sosiologi_template_publikasi_nonce', 'sosiologi_template_publikasi_nonce_field' );

    $rows = array(
        array( 'Judul Tulisan', 'Nama Dosen', 'Jenis Penelitian', 'Media Publikasi', 'Status Penulis', 'Tahun Terbit', 'Link Media Publikasi', 'Link Dokumen' ),
        array(
            'Contoh: Social Inequality and Urban Poverty in Southeast Asian Metropolitan Cities',
            'Prof. Dr. Siti Aminah, M.Si',
            'Penelitian Dasar',
            'Journal of Asian Social Studies, Vol. 45(2)',
            'Penulis Pertama',
            '2024',
            'https://example.com/media/pub-2024-001',
            'https://example.com/docs/pub-2024-001.pdf',
        ),
    );

    $tmp_path = sosiologi_write_xlsx( $rows, 'Template Publikasi' );
    if ( ! $tmp_path || ! file_exists( $tmp_path ) ) {
        wp_die( 'Gagal membuat file template. Coba lagi, atau hubungi hosting jika masalah berlanjut.' );
    }

    nocache_headers();
    header( 'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' );
    header( 'Content-Disposition: attachment; filename=template-import-publikasi.xlsx' );
    header( 'Content-Length: ' . filesize( $tmp_path ) );
    readfile( $tmp_path );
    unlink( $tmp_path );
    exit;
}

// --- Handler Export ---
add_action( 'admin_post_sosiologi_export_publikasi_xlsx', 'sosiologi_export_publikasi_xlsx' );
function sosiologi_export_publikasi_xlsx() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'Anda tidak memiliki izin untuk melakukan ini.', 'sosiologi' ) );
    }
    check_admin_referer( 'sosiologi_export_publikasi_nonce', 'sosiologi_export_publikasi_nonce_field' );

    $items = sosiologi_get_publikasi_items( 'any' );

    $rows   = array();
    $rows[] = array( 'Judul Tulisan', 'Nama Dosen', 'Jenis Penelitian', 'Media Publikasi', 'Status Penulis', 'Tahun Terbit', 'Link Media Publikasi', 'Link Dokumen' );

    foreach ( $items as $item ) {
        $rows[] = array(
            $item['judul'],
            $item['dosen'],
            $item['jenis'],
            $item['media'],
            $item['status'],
            $item['tahun'],
            $item['link_media'],
            $item['dokumen'],
        );
    }

    $tmp_path = sosiologi_write_xlsx( $rows, 'Data Publikasi' );
    if ( ! $tmp_path || ! file_exists( $tmp_path ) ) {
        wp_die( 'Gagal membuat file Excel. Coba lagi, atau hubungi hosting jika masalah berlanjut.' );
    }

    nocache_headers();
    header( 'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' );
    header( 'Content-Disposition: attachment; filename=data-publikasi-' . gmdate( 'Y-m-d' ) . '.xlsx' );
    header( 'Content-Length: ' . filesize( $tmp_path ) );
    readfile( $tmp_path );
    unlink( $tmp_path );
    exit;
}

// --- Handler Import ---
add_action( 'admin_post_sosiologi_import_publikasi_xlsx', 'sosiologi_import_publikasi_xlsx' );
function sosiologi_import_publikasi_xlsx() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'Anda tidak memiliki izin untuk melakukan ini.', 'sosiologi' ) );
    }
    check_admin_referer( 'sosiologi_import_publikasi_nonce', 'sosiologi_import_publikasi_nonce_field' );

    $redirect_base = admin_url( 'edit.php?post_type=publikasi&page=publikasi-import-export' );

    if ( empty( $_FILES['publikasi_xlsx_file']['tmp_name'] ) || ! is_uploaded_file( $_FILES['publikasi_xlsx_file']['tmp_name'] ) ) {
        wp_safe_redirect( add_query_arg( 'impor', 'gagal', $redirect_base ) );
        exit;
    }

    $all_rows = sosiologi_read_xlsx_rows( $_FILES['publikasi_xlsx_file']['tmp_name'] );
    if ( empty( $all_rows ) ) {
        wp_safe_redirect( add_query_arg( 'impor', 'gagal', $redirect_base ) );
        exit;
    }

    array_shift( $all_rows ); // baris pertama = judul kolom, dilewati.

    $added   = 0;
    $updated = 0;

    foreach ( $all_rows as $row ) {
        $judul = isset( $row[0] ) ? sanitize_text_field( trim( $row[0] ) ) : '';
        if ( '' === $judul ) {
            continue; // Judul wajib diisi, lewati baris kosong/rusak.
        }

        $dosen      = isset( $row[1] ) ? sanitize_text_field( trim( $row[1] ) ) : '';
        $jenis      = isset( $row[2] ) ? sanitize_text_field( trim( $row[2] ) ) : '';
        $media      = isset( $row[3] ) ? sanitize_text_field( trim( $row[3] ) ) : '';
        $status     = isset( $row[4] ) ? sanitize_text_field( trim( $row[4] ) ) : '';
        $tahun      = isset( $row[5] ) ? sanitize_text_field( trim( $row[5] ) ) : '';
        $link_media = isset( $row[6] ) ? esc_url_raw( trim( $row[6] ) ) : '';
        $dokumen    = isset( $row[7] ) ? esc_url_raw( trim( $row[7] ) ) : '';

        // Cari publikasi yang sudah ada berdasarkan Judul + Tahun Terbit.
        $existing_id = 0;
        $existing    = get_posts( array(
            'post_type'      => 'publikasi',
            'posts_per_page' => 1,
            'post_status'    => 'any',
            'title'          => $judul,
            'meta_key'       => 'tahun_terbit',
            'meta_value'     => $tahun,
            'fields'         => 'ids',
        ) );
        if ( ! empty( $existing ) ) {
            $existing_id = $existing[0];
        }

        $post_data = array(
            'post_title'  => $judul,
            'post_type'   => 'publikasi',
            'post_status' => 'publish',
        );

        if ( $existing_id ) {
            $post_data['ID'] = $existing_id;
            $post_id = wp_update_post( $post_data, true );
            if ( ! is_wp_error( $post_id ) ) {
                $updated++;
            }
        } else {
            $post_id = wp_insert_post( $post_data, true );
            if ( ! is_wp_error( $post_id ) ) {
                $added++;
            }
        }

        if ( $post_id && ! is_wp_error( $post_id ) ) {
            update_post_meta( $post_id, 'dosen', $dosen );
            update_post_meta( $post_id, 'jenis_penelitian', $jenis );
            update_post_meta( $post_id, 'media_publikasi', $media );
            update_post_meta( $post_id, 'status_penulis', $status );
            update_post_meta( $post_id, 'tahun_terbit', $tahun );
            update_post_meta( $post_id, 'link_media', $link_media );
            update_post_meta( $post_id, 'dokumen', $dokumen );
        }
    }

    wp_safe_redirect( add_query_arg( array(
        'impor'      => 'sukses',
        'ditambah'   => $added,
        'diperbarui' => $updated,
    ), $redirect_base ) );
    exit;
}
// ============================================================
// END IMPORT / EXPORT DATA PUBLIKASI
// ============================================================

// ============================================================
// IMPORT / EXPORT DATA BUKU (CSV)
// ============================================================
//
// Menambahkan submenu "Import/Export" di bawah menu Buku pada admin.
// - Export: unduh semua data buku (judul, penulis, penerbit, tahun, ISBN,
//   URL foto sampul) sebagai file CSV.
// - Import: upload file CSV dengan format kolom yang sama untuk membuat
//   atau memperbarui data buku secara massal. Baris dicocokkan lewat ISBN
//   bila diisi; kalau ISBN kosong/tidak ditemukan, buku baru akan dibuat.

add_action( 'admin_menu', function () {
    add_submenu_page(
        'edit.php?post_type=buku',
        'Import/Export Buku',
        'Import/Export',
        'manage_options',
        'buku-import-export',
        'sosiologi_render_buku_import_export_page'
    );
} );

function sosiologi_render_buku_import_export_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'Anda tidak memiliki izin untuk mengakses halaman ini.', 'sosiologi' ) );
    }
    ?>
    <div class="wrap">
        <h1>Import / Export Data Buku</h1>

        <?php if ( isset( $_GET['impor'] ) && 'sukses' === $_GET['impor'] ) : ?>
            <div class="notice notice-success is-dismissible">
                <p>
                    Import selesai.
                    <?php
                    printf(
                        'Ditambahkan: %d buku baru. Diperbarui: %d buku.',
                        isset( $_GET['ditambah'] ) ? absint( $_GET['ditambah'] ) : 0,
                        isset( $_GET['diperbarui'] ) ? absint( $_GET['diperbarui'] ) : 0
                    );
                    ?>
                </p>
            </div>
        <?php elseif ( isset( $_GET['impor'] ) && 'gagal' === $_GET['impor'] ) : ?>
            <div class="notice notice-error is-dismissible">
                <p>Import gagal. Pastikan file Excel (.xlsx) valid dan formatnya sesuai template di bawah.</p>
            </div>
        <?php endif; ?>

        <div class="card" style="max-width:700px; padding:20px; margin-top:20px;">
            <h2>1. Download Template</h2>
            <p>Unduh template Excel kosong (sudah ada judul kolom dan satu baris contoh) untuk diisi admin, lalu upload lagi lewat form Import di bawah.</p>
            <form method="get" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <input type="hidden" name="action" value="sosiologi_download_buku_template">
                <?php wp_nonce_field( 'sosiologi_template_buku_nonce', 'sosiologi_template_buku_nonce_field' ); ?>
                <button type="submit" class="button">Download Template Excel</button>
            </form>
        </div>

        <div class="card" style="max-width:700px; padding:20px; margin-top:20px;">
            <h2>2. Export Data Buku</h2>
            <p>Unduh seluruh data buku yang sudah tersimpan dalam format Excel (.xlsx).</p>
            <form method="get" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <input type="hidden" name="action" value="sosiologi_export_buku_xlsx">
                <?php wp_nonce_field( 'sosiologi_export_buku_nonce', 'sosiologi_export_buku_nonce_field' ); ?>
                <button type="submit" class="button button-primary">Export ke Excel (.xlsx)</button>
            </form>
        </div>

        <div class="card" style="max-width:700px; padding:20px; margin-top:20px;">
            <h2>3. Import Data Buku</h2>
            <p>Upload file Excel (.xlsx) dengan urutan kolom berikut (baris pertama adalah judul kolom, akan dilewati otomatis):</p>
            <ol>
                <li>Judul Buku</li>
                <li>Nama Penulis</li>
                <li>Penerbit</li>
                <li>Tahun Terbit</li>
                <li>ISBN</li>
                <li>URL Foto Sampul (opsional — link gambar langsung seperti https://.../sampul.jpg, <strong>atau</strong> link share Google Drive seperti https://drive.google.com/file/d/FILE_ID/view — akan dikonversi otomatis)</li>
            </ol>
            <p>Jika ISBN pada baris Excel cocok dengan buku yang sudah ada, datanya akan <strong>diperbarui</strong>. Jika tidak ditemukan/kosong, akan dibuat sebagai <strong>buku baru</strong>. Cara termudah: pakai template di langkah 1, jangan ubah urutan kolomnya.</p>
            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data">
                <input type="hidden" name="action" value="sosiologi_import_buku_xlsx">
                <?php wp_nonce_field( 'sosiologi_import_buku_nonce', 'sosiologi_import_buku_nonce_field' ); ?>
                <p>
                    <input type="file" name="buku_xlsx_file" accept=".xlsx" required>
                </p>
                <button type="submit" class="button button-primary">Import dari Excel</button>
            </form>
        </div>
    </div>
    <?php
}

/**
 * Ubah link share Google Drive menjadi format gambar langsung
 * (https://lh3.googleusercontent.com/d/FILE_ID) supaya bisa di-sideload
 * sebagai gambar oleh WordPress.
 *
 * Mendukung format link Drive yang umum, contoh:
 * - https://drive.google.com/open?id=FILE_ID
 * - https://drive.google.com/file/d/FILE_ID/view?usp=sharing
 * - https://drive.google.com/uc?id=FILE_ID
 *
 * URL yang bukan link Google Drive (atau sudah dalam format lh3) dikembalikan apa adanya.
 *
 * @param string $url URL asli dari kolom Excel.
 * @return string URL yang sudah dinormalisasi.
 */
function sosiologi_normalize_drive_image_url( $url ) {
    if ( function_exists( 'sosiologi_normalize_image_url' ) ) {
        return sosiologi_normalize_image_url( $url );
    }
    $url = trim( (string) $url );
    if ( '' === $url ) {
        return $url;
    }

    // Sudah dalam format gambar langsung, tidak perlu diubah.
    if ( false !== strpos( $url, 'lh3.googleusercontent.com' ) ) {
        return $url;
    }

    // Hanya proses kalau ini link Google Drive.
    if ( false === strpos( $url, 'drive.google.com' ) ) {
        return $url;
    }

    $file_id = '';

    // Format: .../file/d/FILE_ID/view  atau  .../d/FILE_ID
    if ( preg_match( '#/d/([a-zA-Z0-9_-]{15,})#', $url, $matches ) ) {
        $file_id = $matches[1];
    } elseif ( preg_match( '#[?&]id=([a-zA-Z0-9_-]{15,})#', $url, $matches ) ) {
        // Format: ...open?id=FILE_ID  atau  ...uc?id=FILE_ID
        $file_id = $matches[1];
    }

    if ( '' === $file_id ) {
        return $url; // ID tidak terdeteksi, kembalikan URL asli.
    }

    return 'https://lh3.googleusercontent.com/d/' . $file_id;
}

// ------------------------------------------------------------
// Helper ringan baca/tulis .xlsx TANPA dependensi/library luar
// (hanya memakai ekstensi PHP ZipArchive + SimpleXML bawaan).
// Cukup untuk kebutuhan 1 sheet tabel sederhana seperti ini.
// ------------------------------------------------------------

function sosiologi_xlsx_escape( $value ) {
    return htmlspecialchars( (string) $value, ENT_QUOTES | ENT_XML1, 'UTF-8' );
}

function sosiologi_xlsx_index_to_column( $index ) {
    $index++; // ke basis 1
    $letters = '';
    while ( $index > 0 ) {
        $mod     = ( $index - 1 ) % 26;
        $letters = chr( 65 + $mod ) . $letters;
        $index   = (int) ( ( $index - $mod ) / 26 );
    }
    return $letters;
}

function sosiologi_xlsx_column_to_index( $col ) {
    $col   = strtoupper( $col );
    $index = 0;
    $len   = strlen( $col );
    for ( $i = 0; $i < $len; $i++ ) {
        $index = $index * 26 + ( ord( $col[ $i ] ) - 64 );
    }
    return $index - 1; // ke basis 0
}

/**
 * Bangun isi file ZIP mentah (tanpa kompresi / "stored") dari kumpulan file.
 * Ditulis manual pakai pack() supaya TIDAK butuh ekstensi PHP ZipArchive
 * sama sekali — cukup PHP inti.
 *
 * @param array $files Asosiatif: 'nama/di/dalam/zip.xml' => 'isi file'.
 * @return string Isi biner file .zip (siap disimpan/dikirim langsung).
 */
function sosiologi_zip_create( array $files ) {
    $local   = '';
    $central = '';
    $offset  = 0;
    $count   = 0;

    foreach ( $files as $filename => $data ) {
        $crc      = crc32( $data );
        $len      = strlen( $data );
        $name_len = strlen( $filename );

        $local_header  = pack( 'V', 0x04034b50 ); // signature local file header
        $local_header .= pack( 'v', 20 );          // version needed to extract
        $local_header .= pack( 'v', 0 );           // flags
        $local_header .= pack( 'v', 0 );           // compression method: 0 = stored (tanpa kompresi)
        $local_header .= pack( 'v', 0 );           // mod time
        $local_header .= pack( 'v', 0 );           // mod date
        $local_header .= pack( 'V', $crc );
        $local_header .= pack( 'V', $len );        // compressed size
        $local_header .= pack( 'V', $len );        // uncompressed size
        $local_header .= pack( 'v', $name_len );
        $local_header .= pack( 'v', 0 );           // extra field length

        $entry  = $local_header . $filename . $data;
        $local .= $entry;

        $central_header  = pack( 'V', 0x02014b50 ); // signature central directory
        $central_header .= pack( 'v', 20 );          // version made by
        $central_header .= pack( 'v', 20 );          // version needed
        $central_header .= pack( 'v', 0 );           // flags
        $central_header .= pack( 'v', 0 );           // compression method
        $central_header .= pack( 'v', 0 );           // mod time
        $central_header .= pack( 'v', 0 );           // mod date
        $central_header .= pack( 'V', $crc );
        $central_header .= pack( 'V', $len );
        $central_header .= pack( 'V', $len );
        $central_header .= pack( 'v', $name_len );
        $central_header .= pack( 'v', 0 );           // extra field length
        $central_header .= pack( 'v', 0 );           // comment length
        $central_header .= pack( 'v', 0 );           // disk number start
        $central_header .= pack( 'v', 0 );           // internal attributes
        $central_header .= pack( 'V', 0 );           // external attributes
        $central_header .= pack( 'V', $offset );     // offset local header

        $central .= $central_header . $filename;

        $offset += strlen( $entry );
        $count++;
    }

    $eocd  = pack( 'V', 0x06054b50 ); // signature end of central directory
    $eocd .= pack( 'v', 0 );          // nomor disk ini
    $eocd .= pack( 'v', 0 );          // disk tempat central directory dimulai
    $eocd .= pack( 'v', $count );     // jumlah entri di disk ini
    $eocd .= pack( 'v', $count );     // total entri
    $eocd .= pack( 'V', strlen( $central ) ); // ukuran central directory
    $eocd .= pack( 'V', $offset );    // offset awal central directory
    $eocd .= pack( 'v', 0 );          // panjang komentar

    return $local . $central . $eocd;
}

/**
 * Baca entri tertentu dari file .zip tanpa memakai ekstensi ZipArchive.
 * Mendukung entri "stored" (tanpa kompresi) maupun "deflate" (dibaca lewat
 * gzinflate() dari ekstensi zlib, yang hampir selalu aktif di semua hosting —
 * berbeda dari ZipArchive yang kadang tidak diaktifkan).
 *
 * @param string $file_path    Path file .zip/.xlsx di server.
 * @param array  $wanted_names Daftar nama file di dalam zip yang ingin diambil.
 * @return array Asosiatif nama_file => isi (hanya yang ditemukan & berhasil dibaca).
 */
function sosiologi_zip_read_entries( $file_path, array $wanted_names ) {
    $result = array();

    $data = file_get_contents( $file_path );
    if ( false === $data || '' === $data ) {
        return $result;
    }

    $eocd_pos = strrpos( $data, "\x50\x4b\x05\x06" );
    if ( false === $eocd_pos ) {
        return $result;
    }

    $eocd = unpack(
        'vdisk/vcddisk/vcount/vtotal/Vcdsize/Vcdoffset/vcommentlen',
        substr( $data, $eocd_pos + 4, 18 )
    );

    $pos   = (int) $eocd['cdoffset'];
    $total = (int) $eocd['total'];

    for ( $i = 0; $i < $total; $i++ ) {
        if ( substr( $data, $pos, 4 ) !== "\x50\x4b\x01\x02" ) {
            break; // struktur central directory tidak sesuai, hentikan.
        }

        $f = unpack(
            'vvermade/vverneed/vflags/vmethod/vmodtime/vmoddate/Vcrc/Vcompsize/Vuncompsize/vnamelen/vextralen/vcommentlen/vdisknum/vintattrs/Vextattrs/Vlocaloffset',
            substr( $data, $pos + 4, 42 )
        );

        $name = substr( $data, $pos + 46, $f['namelen'] );

        if ( in_array( $name, $wanted_names, true ) ) {
            $local_pos = (int) $f['localoffset'];

            $lh = unpack(
                'vverneed/vflags/vmethod/vmodtime/vmoddate/Vcrc/Vcompsize/Vuncompsize/vnamelen/vextralen',
                substr( $data, $local_pos + 4, 26 )
            );

            $data_offset = $local_pos + 4 + 26 + $lh['namelen'] + $lh['extralen'];
            $compressed  = substr( $data, $data_offset, $lh['compsize'] );

            if ( 0 === $lh['method'] ) {
                $result[ $name ] = $compressed; // stored, tanpa kompresi.
            } elseif ( 8 === $lh['method'] && function_exists( 'gzinflate' ) ) {
                $inflated = gzinflate( $compressed );
                if ( false !== $inflated ) {
                    $result[ $name ] = $inflated;
                }
            }
        }

        $pos += 46 + $f['namelen'] + $f['extralen'] + $f['commentlen'];
    }

    return $result;
}

/**
 * Bangun file .xlsx (semua sel berupa inlineStr teks) dari array baris,
 * mendukung opsi Data Validation dropdown (melalui sheet kedua `Referensi`
 * agar tidak terkena batas 255 karakter formula Excel & kompatibel di Excel,
 * LibreOffice Calc, maupun Google Sheets).
 *
 * @param array  $rows        Array baris, tiap baris adalah array nilai kolom.
 * @param string $sheet_title Nama sheet utama di dalam file Excel.
 * @param array  $options     Opsional: ['validations' => [ ['col' => 'C', 'list' => [...], 'list_title' => '...', 'start_row' => 2, 'end_row' => 500, 'prompt_title' => '...', 'prompt' => '...'] ] ].
 * @return string Path file sementara berisi file .xlsx yang sudah jadi.
 */
function sosiologi_write_xlsx( array $rows, $sheet_title = 'Sheet1', array $options = array() ) {
    $validations = ! empty( $options['validations'] ) && is_array( $options['validations'] )
        ? array_values( array_filter( $options['validations'], function ( $v ) {
            return ! empty( $v['col'] ) && ! empty( $v['list'] ) && is_array( $v['list'] );
        } ) )
        : array();
    $has_ref_sheet = ! empty( $validations );

    $content_types = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
        . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
        . '<Default Extension="xml" ContentType="application/xml"/>'
        . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
        . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
        . ( $has_ref_sheet ? '<Override PartName="/xl/worksheets/sheet2.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>' : '' )
        . '</Types>';

    $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
        . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
        . '</Relationships>';

    $workbook = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
        . '<sheets>'
        . '<sheet name="' . sosiologi_xlsx_escape( $sheet_title ) . '" sheetId="1" r:id="rId1"/>'
        . ( $has_ref_sheet ? '<sheet name="Referensi" sheetId="2" r:id="rId2"/>' : '' )
        . '</sheets>'
        . '</workbook>';

    $workbook_rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
        . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
        . ( $has_ref_sheet ? '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet2.xml"/>' : '' )
        . '</Relationships>';

    $sheet_xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>';

    foreach ( $rows as $row_index => $row ) {
        $r = $row_index + 1;
        $sheet_xml .= '<row r="' . $r . '">';
        foreach ( array_values( $row ) as $col_index => $value ) {
            $cell_ref   = sosiologi_xlsx_index_to_column( $col_index ) . $r;
            $sheet_xml .= '<c r="' . $cell_ref . '" t="inlineStr"><is><t xml:space="preserve">' . sosiologi_xlsx_escape( $value ) . '</t></is></c>';
        }
        $sheet_xml .= '</row>';
    }

    $sheet_xml .= '</sheetData>';

    $ref_sheet_xml = '';
    if ( $has_ref_sheet ) {
        $dv_items = array();
        $ref_cols = array();
        $max_len  = 0;

        foreach ( $validations as $v_idx => $v ) {
            $ref_col_letter = sosiologi_xlsx_index_to_column( $v_idx );
            $list_items     = array_values( $v['list'] );
            $list_title     = ! empty( $v['list_title'] ) ? (string) $v['list_title'] : ( 'Pilihan ' . ( $v_idx + 1 ) );
            $ref_cols[]     = array(
                'col'   => $ref_col_letter,
                'title' => $list_title,
                'items' => $list_items,
            );
            if ( count( $list_items ) > $max_len ) {
                $max_len = count( $list_items );
            }

            $col_letter   = strtoupper( preg_replace( '/[^A-Z]/i', '', (string) $v['col'] ) );
            $start_row    = isset( $v['start_row'] ) ? max( 2, (int) $v['start_row'] ) : 2;
            $end_row      = isset( $v['end_row'] ) ? max( $start_row, (int) $v['end_row'] ) : 500;
            $allow_blank  = isset( $v['allow_blank'] ) ? ( $v['allow_blank'] ? '1' : '0' ) : '1';
            $error_style  = ! empty( $v['error_style'] ) ? (string) $v['error_style'] : 'warning';
            $prompt_title = ! empty( $v['prompt_title'] ) ? (string) $v['prompt_title'] : '';
            $prompt_text  = ! empty( $v['prompt'] ) ? (string) $v['prompt'] : '';
            $last_ref_row = 1 + count( $list_items );
            $formula      = 'Referensi!$' . $ref_col_letter . '$2:$' . $ref_col_letter . '$' . $last_ref_row;

            $attrs = 'type="list" allowBlank="' . $allow_blank . '" showErrorMessage="1" errorStyle="' . sosiologi_xlsx_escape( $error_style ) . '"';
            if ( '' !== $prompt_text ) {
                $attrs .= ' showInputMessage="1" promptTitle="' . sosiologi_xlsx_escape( $prompt_title ) . '" prompt="' . sosiologi_xlsx_escape( $prompt_text ) . '"';
            }
            $attrs .= ' sqref="' . $col_letter . $start_row . ':' . $col_letter . $end_row . '"';

            $dv_items[] = '<dataValidation ' . $attrs . '><formula1>' . sosiologi_xlsx_escape( $formula ) . '</formula1></dataValidation>';
        }

        $sheet_xml .= '<dataValidations count="' . count( $dv_items ) . '">' . implode( '', $dv_items ) . '</dataValidations>';

        // Bangun sheet2.xml (Referensi) berisi daftar pilihan validasi
        $ref_sheet_xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>';
        $ref_sheet_xml .= '<row r="1">';
        foreach ( $ref_cols as $rc ) {
            $ref_sheet_xml .= '<c r="' . $rc['col'] . '1" t="inlineStr"><is><t xml:space="preserve">' . sosiologi_xlsx_escape( $rc['title'] ) . '</t></is></c>';
        }
        $ref_sheet_xml .= '</row>';
        for ( $i = 0; $i < $max_len; $i++ ) {
            $row_num        = $i + 2;
            $ref_sheet_xml .= '<row r="' . $row_num . '">';
            foreach ( $ref_cols as $rc ) {
                if ( isset( $rc['items'][ $i ] ) ) {
                    $ref_sheet_xml .= '<c r="' . $rc['col'] . $row_num . '" t="inlineStr"><is><t xml:space="preserve">' . sosiologi_xlsx_escape( $rc['items'][ $i ] ) . '</t></is></c>';
                }
            }
            $ref_sheet_xml .= '</row>';
        }
        $ref_sheet_xml .= '</sheetData></worksheet>';
    }

    $sheet_xml .= '</worksheet>';

    $files = array(
        '[Content_Types].xml'        => $content_types,
        '_rels/.rels'                => $rels,
        'xl/workbook.xml'            => $workbook,
        'xl/_rels/workbook.xml.rels' => $workbook_rels,
        'xl/worksheets/sheet1.xml'   => $sheet_xml,
    );
    if ( $has_ref_sheet ) {
        $files['xl/worksheets/sheet2.xml'] = $ref_sheet_xml;
    }

    $zip_bytes = sosiologi_zip_create( $files );

    if ( ! function_exists( 'wp_tempnam' ) ) {
        require_once ABSPATH . 'wp-admin/includes/file.php';
    }
    $tmp_path = wp_tempnam( 'buku-xlsx' );
    file_put_contents( $tmp_path, $zip_bytes );

    return $tmp_path;
}

/**
 * Baca sheet pertama dari file .xlsx menjadi array baris (array nilai kolom).
 * Mendukung sel bertipe shared string (default saat file disimpan ulang oleh
 * Excel/Google Sheets) maupun inline string (dipakai oleh sosiologi_write_xlsx()).
 * Tidak memakai ekstensi ZipArchive — baca ZIP dilakukan manual.
 *
 * @param string $file_path Path file .xlsx di server.
 * @return array Array baris.
 */
function sosiologi_read_xlsx_rows( $file_path ) {
    $rows = array();

    // Ambil daftar nama sheet di dalam workbook (untuk menentukan file sheet pertama).
    $entries = sosiologi_zip_read_entries( $file_path, array( 'xl/sharedStrings.xml', 'xl/worksheets/sheet1.xml' ) );

    if ( ! isset( $entries['xl/worksheets/sheet1.xml'] ) ) {
        // Nama sheet tidak selalu sheet1.xml (misalnya file diedit ulang), coba tebak nama umum lain.
        foreach ( array( 'xl/worksheets/sheet2.xml', 'xl/worksheets/sheet3.xml' ) as $alt_name ) {
            $alt = sosiologi_zip_read_entries( $file_path, array( $alt_name ) );
            if ( isset( $alt[ $alt_name ] ) ) {
                $entries['xl/worksheets/sheet1.xml'] = $alt[ $alt_name ];
                break;
            }
        }
    }

    if ( ! isset( $entries['xl/worksheets/sheet1.xml'] ) ) {
        return $rows;
    }

    // Baca shared strings kalau ada (Excel/Google Sheets biasanya memakainya).
    $shared_strings = array();
    if ( isset( $entries['xl/sharedStrings.xml'] ) ) {
        $shared_dom = simplexml_load_string( $entries['xl/sharedStrings.xml'] );
        if ( $shared_dom ) {
            foreach ( $shared_dom->si as $si ) {
                if ( isset( $si->t ) ) {
                    // String sederhana: <si><t>teks</t></si>
                    $value = (string) $si->t;
                } elseif ( isset( $si->r ) ) {
                    // String dengan beberapa format berbeda (rich text):
                    // <si><r><t>bagian 1</t></r><r><t>bagian 2</t></r></si>
                    $value = '';
                    foreach ( $si->r as $run ) {
                        $value .= (string) $run->t;
                    }
                } else {
                    $value = '';
                }
                $shared_strings[] = $value;
            }
        }
    }

    $dom = simplexml_load_string( $entries['xl/worksheets/sheet1.xml'] );
    if ( ! $dom ) {
        return $rows;
    }
    $dom->registerXPathNamespace( 'a', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main' );

    foreach ( $dom->xpath( '//a:sheetData/a:row' ) as $xml_row ) {
        $row_values = array();

        foreach ( $xml_row->c as $cell ) {
            $ref = (string) $cell['r'];
            preg_match( '/^([A-Z]+)/', $ref, $m );
            $col_index = isset( $m[1] ) ? sosiologi_xlsx_column_to_index( $m[1] ) : count( $row_values );

            $type = (string) $cell['t'];
            if ( 's' === $type ) {
                $idx   = (int) $cell->v;
                $value = isset( $shared_strings[ $idx ] ) ? $shared_strings[ $idx ] : '';
            } elseif ( 'inlineStr' === $type ) {
                $value = isset( $cell->is->t ) ? (string) $cell->is->t : '';
            } else {
                $value = isset( $cell->v ) ? (string) $cell->v : '';
            }

            $row_values[ $col_index ] = $value;
        }

        if ( empty( $row_values ) ) {
            continue;
        }

        // Isi kolom kosong yang tidak ditulis di XML supaya index tetap berurutan.
        $max_index = max( array_keys( $row_values ) );
        $ordered   = array();
        for ( $i = 0; $i <= $max_index; $i++ ) {
            $ordered[] = isset( $row_values[ $i ] ) ? $row_values[ $i ] : '';
        }

        $rows[] = $ordered;
    }

    return $rows;
}

// --- Handler Download Template ---
add_action( 'admin_post_sosiologi_download_buku_template', 'sosiologi_download_buku_template' );
function sosiologi_download_buku_template() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'Anda tidak memiliki izin untuk melakukan ini.', 'sosiologi' ) );
    }
    check_admin_referer( 'sosiologi_template_buku_nonce', 'sosiologi_template_buku_nonce_field' );

    $rows = array(
        array( 'Judul Buku', 'Nama Penulis', 'Penerbit', 'Tahun Terbit', 'ISBN', 'URL Foto Sampul' ),
        array(
            'Contoh: Sosiologi Perubahan Sosial',
            'Dr. Ahmad Fauzi, M.Si',
            'UNTAD Press',
            '2024',
            '978-3-16-148410-0',
            'https://drive.google.com/file/d/FILE_ID/view',
        ),
    );

    $tmp_path = sosiologi_write_xlsx( $rows, 'Template Buku' );
    if ( ! $tmp_path || ! file_exists( $tmp_path ) ) {
        wp_die( 'Gagal membuat file template. Coba lagi, atau hubungi hosting jika masalah berlanjut.' );
    }

    nocache_headers();
    header( 'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' );
    header( 'Content-Disposition: attachment; filename=template-import-buku.xlsx' );
    header( 'Content-Length: ' . filesize( $tmp_path ) );
    readfile( $tmp_path );
    unlink( $tmp_path );
    exit;
}

// --- Handler Export ---
add_action( 'admin_post_sosiologi_export_buku_xlsx', 'sosiologi_export_buku_xlsx' );
function sosiologi_export_buku_xlsx() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'Anda tidak memiliki izin untuk melakukan ini.', 'sosiologi' ) );
    }
    check_admin_referer( 'sosiologi_export_buku_nonce', 'sosiologi_export_buku_nonce_field' );

    $posts = get_posts( array(
        'post_type'      => 'buku',
        'posts_per_page' => -1,
        'post_status'    => 'any',
        'orderby'        => 'title',
        'order'          => 'ASC',
    ) );

    $rows   = array();
    $rows[] = array( 'Judul Buku', 'Nama Penulis', 'Penerbit', 'Tahun Terbit', 'ISBN', 'URL Foto Sampul' );

    foreach ( $posts as $post ) {
        $cover_url = get_the_post_thumbnail_url( $post->ID, 'full' );
        $rows[]    = array(
            $post->post_title,
            get_post_meta( $post->ID, 'nama_penulis', true ),
            get_post_meta( $post->ID, 'penerbit', true ),
            get_post_meta( $post->ID, 'tahun_terbit', true ),
            get_post_meta( $post->ID, 'isbn', true ),
            $cover_url ? $cover_url : '',
        );
    }

    $tmp_path = sosiologi_write_xlsx( $rows, 'Data Buku' );
    if ( ! $tmp_path || ! file_exists( $tmp_path ) ) {
        wp_die( 'Gagal membuat file Excel. Coba lagi, atau hubungi hosting jika masalah berlanjut.' );
    }

    nocache_headers();
    header( 'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' );
    header( 'Content-Disposition: attachment; filename=data-buku-' . gmdate( 'Y-m-d' ) . '.xlsx' );
    header( 'Content-Length: ' . filesize( $tmp_path ) );
    readfile( $tmp_path );
    unlink( $tmp_path );
    exit;
}

/**
 * Unduh gambar dari URL lalu jadikan attachment media, TANPA bergantung pada
 * ekstensi file di URL (berbeda dari media_sideload_image() bawaan WordPress
 * yang menolak URL tanpa akhiran .jpg/.png/dll — masalah ini yang membuat
 * link gambar Google Drive/Google Photos, seperti
 * https://lh3.googleusercontent.com/d/FILE_ID, selalu gagal di-download).
 *
 * Tipe gambar dideteksi dari ISI file yang sudah terunduh (pakai getimagesize),
 * bukan dari nama/URL-nya, sehingga link tanpa ekstensi tetap berhasil.
 *
 * @param string $url     URL gambar yang mau diunduh.
 * @param int    $post_id ID post tempat gambar akan dilampirkan.
 * @param string $desc    Deskripsi/nama gambar (dipakai sebagai judul attachment).
 * @return int|WP_Error ID attachment kalau berhasil, WP_Error kalau gagal.
 */
function sosiologi_sideload_image_from_url( $url, $post_id, $desc = '' ) {
    if ( empty( $url ) ) {
        return new WP_Error( 'sosiologi_no_url', 'URL gambar kosong.' );
    }

    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';

    $tmp_file = download_url( $url );
    if ( is_wp_error( $tmp_file ) ) {
        return $tmp_file;
    }

    // Deteksi tipe gambar dari isi file yang sudah terunduh, bukan dari URL-nya.
    $image_info = @getimagesize( $tmp_file );
    $ext_map    = array(
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG  => 'png',
        IMAGETYPE_GIF  => 'gif',
    );
    if ( defined( 'IMAGETYPE_WEBP' ) ) {
        $ext_map[ IMAGETYPE_WEBP ] = 'webp';
    }

    if ( ! $image_info || ! isset( $ext_map[ $image_info[2] ] ) ) {
        @unlink( $tmp_file );
        return new WP_Error( 'sosiologi_not_an_image', 'File yang diunduh dari URL bukan gambar yang didukung (jpg/png/gif/webp), atau file tidak bisa diakses publik.' );
    }

    $ext      = $ext_map[ $image_info[2] ];
    $filename = sanitize_file_name( ( '' !== $desc ? $desc : 'sampul' ) . '-' . uniqid() . '.' . $ext );

    $file_array = array(
        'name'     => $filename,
        'tmp_name' => $tmp_file,
    );

    $attachment_id = media_handle_sideload( $file_array, $post_id, $desc );

    if ( is_wp_error( $attachment_id ) ) {
        @unlink( $tmp_file ); // wp_handle_sideload biasanya sudah menghapusnya, ini jaga-jaga saja.
        return $attachment_id;
    }

    return $attachment_id;
}

// --- Handler Import ---
add_action( 'admin_post_sosiologi_import_buku_xlsx', 'sosiologi_import_buku_xlsx' );
function sosiologi_import_buku_xlsx() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( esc_html__( 'Anda tidak memiliki izin untuk melakukan ini.', 'sosiologi' ) );
    }
    check_admin_referer( 'sosiologi_import_buku_nonce', 'sosiologi_import_buku_nonce_field' );

    $redirect_base = admin_url( 'edit.php?post_type=buku&page=buku-import-export' );

    if ( empty( $_FILES['buku_xlsx_file']['tmp_name'] ) || ! is_uploaded_file( $_FILES['buku_xlsx_file']['tmp_name'] ) ) {
        wp_safe_redirect( add_query_arg( 'impor', 'gagal', $redirect_base ) );
        exit;
    }

    $all_rows = sosiologi_read_xlsx_rows( $_FILES['buku_xlsx_file']['tmp_name'] );
    if ( empty( $all_rows ) ) {
        wp_safe_redirect( add_query_arg( 'impor', 'gagal', $redirect_base ) );
        exit;
    }

    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';

    array_shift( $all_rows ); // baris pertama = judul kolom, dilewati.

    $added   = 0;
    $updated = 0;

    foreach ( $all_rows as $row ) {
        $title = isset( $row[0] ) ? sanitize_text_field( trim( $row[0] ) ) : '';
        if ( '' === $title ) {
            continue; // Judul wajib diisi, lewati baris kosong/rusak.
        }

        $author    = isset( $row[1] ) ? sanitize_text_field( trim( $row[1] ) ) : '';
        $publisher = isset( $row[2] ) ? sanitize_text_field( trim( $row[2] ) ) : '';
        $year      = isset( $row[3] ) ? sanitize_text_field( trim( $row[3] ) ) : '';
        $isbn      = isset( $row[4] ) ? sanitize_text_field( trim( $row[4] ) ) : '';
        $image_url = isset( $row[5] ) ? trim( $row[5] ) : '';
        $image_url = sosiologi_normalize_drive_image_url( $image_url );
        $image_url = esc_url_raw( $image_url );

        // Cari buku yang sudah ada berdasarkan ISBN (kalau diisi).
        $existing_id = 0;
        if ( '' !== $isbn ) {
            $existing = get_posts( array(
                'post_type'      => 'buku',
                'posts_per_page' => 1,
                'post_status'    => 'any',
                'meta_key'       => 'isbn',
                'meta_value'     => $isbn,
                'fields'         => 'ids',
            ) );
            if ( ! empty( $existing ) ) {
                $existing_id = $existing[0];
            }
        }

        $post_data = array(
            'post_title'  => $title,
            'post_type'   => 'buku',
            'post_status' => 'publish',
        );

        if ( $existing_id ) {
            $post_data['ID'] = $existing_id;
            $post_id = wp_update_post( $post_data, true );
            if ( ! is_wp_error( $post_id ) ) {
                $updated++;
            }
        } else {
            $post_id = wp_insert_post( $post_data, true );
            if ( ! is_wp_error( $post_id ) ) {
                $added++;
            }
        }

        if ( $post_id && ! is_wp_error( $post_id ) ) {
            update_post_meta( $post_id, 'nama_penulis', $author );
            update_post_meta( $post_id, 'penerbit', $publisher );
            update_post_meta( $post_id, 'tahun_terbit', $year );
            update_post_meta( $post_id, 'isbn', $isbn );

            // Set foto sampul dari URL kalau diisi dan belum ada featured image.
            if ( '' !== $image_url && ! has_post_thumbnail( $post_id ) ) {
                $attachment_id = sosiologi_sideload_image_from_url( $image_url, $post_id, $title );
                if ( ! is_wp_error( $attachment_id ) ) {
                    set_post_thumbnail( $post_id, $attachment_id );
                }
            }
        }
    }

    wp_safe_redirect( add_query_arg( array(
        'impor'      => 'sukses',
        'ditambah'   => $added,
        'diperbarui' => $updated,
    ), $redirect_base ) );
    exit;
}