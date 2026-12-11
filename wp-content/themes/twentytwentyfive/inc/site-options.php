<?php
/**
 * Sosiologi Site Options, Defaults, and Dynamic Getters
 * Mengelola seluruh data dinamis: Pengaturan Situs, Header, Menu, Footer, Kontak, dan Konten Laman.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'SOSIOLOGI_SITE_SETTINGS_OPTION', 'sosiologi_site_settings' );
define( 'SOSIOLOGI_HEADER_SETTINGS_OPTION', 'sosiologi_header_settings' );
define( 'SOSIOLOGI_MENU_ITEMS_OPTION', 'sosiologi_menu_items' );
define( 'SOSIOLOGI_FOOTER_SETTINGS_OPTION', 'sosiologi_footer_settings' );
define( 'SOSIOLOGI_CONTACT_SETTINGS_OPTION', 'sosiologi_contact_settings' );
define( 'SOSIOLOGI_PAGES_CONTENT_OPTION', 'sosiologi_pages_content' );

/**
 * Mengekstrak ID file Google Drive dari berbagai format URL gambar atau ID langsung.
 * Menolak URL folder Google Drive (/folders/) agar tidak menghasilkan gambar rusak.
 *
 * Format yang didukung:
 * - https://drive.google.com/file/d/{ID}/view?usp=sharing (termasuk /u/0/, /preview, /edit)
 * - https://drive.google.com/open?id={ID}
 * - https://drive.google.com/uc?id={ID}&export=view
 * - https://drive.google.com/thumbnail?id={ID}&sz=w1000
 * - https://lh3.googleusercontent.com/d/{ID}
 * - ID file langsung (20-60 karakter alfanumerik, strip, underscore)
 *
 * @param string $input URL atau ID file Google Drive.
 * @return string ID file atau string kosong jika bukan tautan file Google Drive.
 */
function sosiologi_extract_drive_image_id( $input ) {
    $raw = trim( (string) $input );
    if ( '' === $raw ) {
        return '';
    }

    // Tolak tautan folder Google Drive
    if ( preg_match( '#/drive/(?:u/\d+/)?folders/#i', $raw ) ) {
        return '';
    }

    // Sudah dalam format https://lh3.googleusercontent.com/d/{ID}
    if ( preg_match( '#^https?://lh\d*\.googleusercontent\.com/d/([A-Za-z0-9_-]{10,80})#i', $raw, $m ) ) {
        return $m[1];
    }

    // Format drive.google.com/file/d/{ID}/... atau docs.google.com/.../d/{ID}/...
    if ( preg_match( '#^https?://(?:drive|docs)\.google\.com/(?:u/\d+/)?(?:file|document|spreadsheets|presentation)/d/([A-Za-z0-9_-]{10,80})#i', $raw, $m ) ) {
        return $m[1];
    }

    // Format drive.google.com/open?id={ID}, /uc?id={ID}, /thumbnail?id={ID}
    if ( preg_match( '#^https?://drive\.google\.com/(?:u/\d+/)?(?:open|uc|thumbnail)\b#i', $raw ) ) {
        $query_str = (string) wp_parse_url( $raw, PHP_URL_QUERY );
        if ( '' !== $query_str ) {
            parse_str( $query_str, $q );
            if ( ! empty( $q['id'] ) && preg_match( '/^[A-Za-z0-9_-]{10,80}$/', (string) $q['id'] ) ) {
                return (string) $q['id'];
            }
        }
    }

    // ID file mentah yang ditempel langsung (tanpa spasi, titik, atau garis miring)
    if ( preg_match( '/^[A-Za-z0-9_-]{20,60}$/', $raw ) ) {
        return $raw;
    }

    return '';
}

/**
 * Menormalkan URL gambar: jika tautan/ID Google Drive, otomatis dikonversi ke
 * https://lh3.googleusercontent.com/d/{ID}. URL gambar biasa dibiarkan utuh.
 *
 * @param string $url URL mentah atau ID Drive.
 * @return string URL gambar siap tampil.
 */
function sosiologi_normalize_image_url( $url ) {
    $raw = trim( (string) $url );
    if ( '' === $raw ) {
        return '';
    }

    // Tautan folder Google Drive tidak valid sebagai file gambar
    if ( preg_match( '#/drive/(?:u/\d+/)?folders/#i', $raw ) ) {
        return '';
    }

    $drive_id = sosiologi_extract_drive_image_id( $raw );
    if ( '' !== $drive_id ) {
        return 'https://lh3.googleusercontent.com/d/' . $drive_id;
    }

    return esc_url_raw( $raw );
}

/**
 * Helper terpadu menyimpan sumber gambar post/CPT (Upload Media Library ATAU URL / Google Drive).
 *
 * @param int    $post_id       ID post.
 * @param int    $attachment_id ID attachment Media Library (0 jika pakai URL eksternal/Drive).
 * @param string $raw_url       URL gambar atau link Google Drive.
 * @param string $meta_url_key  Meta key tambahan modul (mis. foto_url, cover_url, thumb_url).
 */
function sosiologi_save_post_image_source( $post_id, $attachment_id, $raw_url = '', $meta_url_key = 'foto_url' ) {
    $post_id       = absint( $post_id );
    $attachment_id = absint( $attachment_id );
    $norm_url      = sosiologi_normalize_image_url( $raw_url );

    if ( ! $post_id ) {
        return;
    }

    if ( $attachment_id > 0 && get_post( $attachment_id ) ) {
        set_post_thumbnail( $post_id, $attachment_id );
        delete_post_meta( $post_id, '_sosiologi_external_image_url' );
        $local_url = (string) wp_get_attachment_image_url( $attachment_id, 'full' );
        if ( $meta_url_key ) {
            update_post_meta( $post_id, $meta_url_key, $local_url );
        }
    } elseif ( '' !== $norm_url ) {
        delete_post_thumbnail( $post_id );
        update_post_meta( $post_id, '_sosiologi_external_image_url', $norm_url );
        if ( $meta_url_key ) {
            update_post_meta( $post_id, $meta_url_key, $norm_url );
        }
    } else {
        delete_post_thumbnail( $post_id );
        delete_post_meta( $post_id, '_sosiologi_external_image_url' );
        if ( $meta_url_key ) {
            delete_post_meta( $post_id, $meta_url_key );
        }
    }
}

/**
 * Mengambil URL gambar eksternal (Google Drive / URL langsung) milik sebuah post jika tidak memakai featured image lokal.
 *
 * @param int $post_id ID post.
 * @return string
 */
function sosiologi_get_post_external_image_url( $post_id ) {
    $post_id = absint( $post_id );
    if ( ! $post_id ) {
        return '';
    }
    foreach ( array( '_sosiologi_external_image_url', 'foto_url', 'cover_url', 'thumb_url', 'thumbnail_url' ) as $mk ) {
        $val = get_post_meta( $post_id, $mk, true );
        if ( is_string( $val ) && '' !== trim( $val ) ) {
            $norm = sosiologi_normalize_image_url( $val );
            if ( '' !== $norm ) {
                return $norm;
            }
        }
    }
    return '';
}

/**
 * Integrasi global thumbnail WordPress agar gambar Google Drive (lh3.googleusercontent.com)
 * otomatis tampil di seluruh template (Berita, Policy Brief, Buku, Media, Home, Single, dsb.),
 * termasuk ketika template memanggil has_post_thumbnail(), get_the_post_thumbnail_url(),
 * maupun get_the_post_thumbnail() / the_post_thumbnail().
 */
add_filter(
    'post_thumbnail_id',
    function ( $thumbnail_id, $post ) {
        if ( $thumbnail_id || is_admin() ) {
            return $thumbnail_id;
        }
        $p = get_post( $post );
        if ( ! $p ) {
            return $thumbnail_id;
        }
        if ( '' !== sosiologi_get_post_external_image_url( $p->ID ) ) {
            return -1 * (int) $p->ID;
        }
        return $thumbnail_id;
    },
    10,
    2
);

add_filter(
    'wp_get_attachment_image_src',
    function ( $image, $attachment_id ) {
        if ( $image || (int) $attachment_id >= 0 ) {
            return $image;
        }
        $ext = sosiologi_get_post_external_image_url( abs( (int) $attachment_id ) );
        if ( '' !== $ext ) {
            return array( $ext, 1200, 800, false );
        }
        return $image;
    },
    10,
    2
);

add_filter(
    'has_post_thumbnail',
    function ( $has_thumbnail, $post ) {
        if ( $has_thumbnail ) {
            return true;
        }
        $p = get_post( $post );
        if ( ! $p ) {
            return false;
        }
        return '' !== sosiologi_get_post_external_image_url( $p->ID );
    },
    10,
    2
);

add_filter(
    'post_thumbnail_url',
    function ( $thumbnail_url, $post ) {
        if ( ! empty( $thumbnail_url ) ) {
            return $thumbnail_url;
        }
        $p = get_post( $post );
        if ( ! $p ) {
            return $thumbnail_url;
        }
        $ext = sosiologi_get_post_external_image_url( $p->ID );
        return '' !== $ext ? $ext : $thumbnail_url;
    },
    10,
    2
);

add_filter(
    'post_thumbnail_html',
    function ( $html, $post_id, $post_thumbnail_id, $size, $attr ) {
        if ( '' !== trim( (string) $html ) ) {
            if ( ( (int) $post_thumbnail_id < 0 || false !== strpos( $html, 'lh3.googleusercontent.com' ) ) && false === stripos( $html, 'referrerpolicy=' ) ) {
                $html = preg_replace( '/<img\b/i', '<img referrerpolicy="no-referrer"', $html, 1 );
            }
            return $html;
        }
        if ( (int) $post_thumbnail_id > 0 ) {
            return $html;
        }
        $ext = sosiologi_get_post_external_image_url( $post_id );
        if ( '' === $ext ) {
            return $html;
        }
        $attrs = is_array( $attr ) ? $attr : array();
        $class = isset( $attrs['class'] ) ? (string) $attrs['class'] : 'wp-post-image';
        $alt   = isset( $attrs['alt'] ) ? (string) $attrs['alt'] : get_the_title( $post_id );
        return sprintf(
            '<img src="%s" class="%s" alt="%s" loading="lazy" referrerpolicy="no-referrer" />',
            esc_url( $ext ),
            esc_attr( $class ),
            esc_attr( $alt )
        );
    },
    10,
    5
);

/**
 * Helper URL gambar dengan prioritas: Attachment Lokal -> URL Kustom / Google Drive -> Fallback Default.
 */
function sosiologi_resolve_image_url( $attachment_id, $fallback_url = '', $custom_url = '' ) {
    $attachment_id = absint( $attachment_id );
    if ( $attachment_id ) {
        $url = wp_get_attachment_image_url( $attachment_id, 'full' );
        if ( $url ) {
            return $url;
        }
    }
    if ( '' !== trim( (string) $custom_url ) ) {
        $norm = sosiologi_normalize_image_url( $custom_url );
        if ( '' !== $norm ) {
            return $norm;
        }
    }
    return sosiologi_normalize_image_url( $fallback_url );
}

/**
 * Default pengaturan situs & Hero Beranda.
 */
function sosiologi_get_default_site_settings() {
    return array(
        'site_name'         => get_bloginfo( 'name' ) ?: 'Program Studi Sosiologi Universitas Tadulako',
        'meta_description'  => 'Website Resmi Program Studi Sosiologi Universitas Tadulako - Informasi akademik, riset, dan berita terkini',
        'meta_keywords'     => 'Sosiologi, Universitas Tadulako, Untad, Palu, Program Studi',
        'theme_color'       => '#8B1D2C',
        'logo_id'                 => 0,
        'logo_url_custom'         => '',
        'logo_fallback_url'       => get_template_directory_uri() . '/assets/images/logo.jpeg',
        'untad_logo_id'           => 0,
        'untad_logo_url_custom'   => '',
        'partner_logo_id'         => 0,
        'partner_logo_url_custom' => '',
        'favicon_id'              => 0,
        'favicon_url_custom'      => '',
        'hero_eyebrow'      => 'Program Studi Sosiologi',
        'hero_headline_1'   => 'Memahami Masyarakat,',
        'hero_headline_2'   => 'Membangun Perubahan',
        'hero_lead'         => 'Mencetak sosiolog profesional yang kritis, inovatif, dan berwawasan global untuk menjawab tantangan sosial masa kini.',
        'hero_cta1_label'   => 'Jelajahi Riset Kami',
        'hero_cta1_url'     => '/penelitian/',
        'hero_cta2_label'   => 'Hubungi Kami',
        'hero_cta2_url'     => '/kontak/',
        'home_stats'        => array(
            array( 'value' => '2004', 'label' => 'Tahun Berdiri', 'icon' => 'graduation' ),
            array( 'value' => 'B',    'label' => 'Akreditasi', 'icon' => 'users' ),
            array( 'value' => '20+',  'label' => 'Dosen & Ahli', 'icon' => 'book' ),
            array( 'value' => '100+', 'label' => 'Riset & Publikasi', 'icon' => 'check' ),
        ),
    );
}

function sosiologi_get_site_settings() {
    $defaults = sosiologi_get_default_site_settings();
    $saved    = get_option( SOSIOLOGI_SITE_SETTINGS_OPTION );
    $data     = is_array( $saved ) ? wp_parse_args( $saved, $defaults ) : $defaults;

    if ( empty( $data['home_stats'] ) || ! is_array( $data['home_stats'] ) ) {
        $data['home_stats'] = $defaults['home_stats'];
    }

    $data['logo_url']         = sosiologi_resolve_image_url( $data['logo_id'], $defaults['logo_fallback_url'], $data['logo_url_custom'] );
    $data['untad_logo_url']   = sosiologi_resolve_image_url( $data['untad_logo_id'], get_template_directory_uri() . '/assets/images/untad.png', $data['untad_logo_url_custom'] );
    $data['partner_logo_url'] = sosiologi_resolve_image_url( $data['partner_logo_id'], get_template_directory_uri() . '/assets/images/kampusberdampak.png', $data['partner_logo_url_custom'] );

    $resolved_fav_id     = ! empty( $data['favicon_id'] ) ? absint( $data['favicon_id'] ) : ( '' === trim( (string) $data['favicon_url_custom'] ) ? absint( get_option( 'site_icon', 0 ) ) : 0 );
    $data['favicon_id']  = $resolved_fav_id;
    $data['favicon_url'] = sosiologi_resolve_image_url( $resolved_fav_id, get_template_directory_uri() . '/assets/images/untad.png', $data['favicon_url_custom'] );

    return $data;
}

/**
 * Menampilkan tag Favicon secara otomatis di Frontend, WP-Admin, dan Halaman Login
 * jika WordPress native site_icon belum aktif (bila sudah dipilih di Portal Sosiologi,
 * option site_icon otomatis tersinkron sehingga WordPress merender ukuran 32/192/apple-touch-icon).
 */
function sosiologi_output_fallback_favicon() {
    if ( function_exists( 'has_site_icon' ) && has_site_icon() ) {
        return;
    }
    $site = sosiologi_get_site_settings();
    if ( empty( $site['favicon_url'] ) ) {
        return;
    }
    $fav_url = esc_url( $site['favicon_url'] );
    echo '<link rel="icon" href="' . $fav_url . '" sizes="32x32" />' . "\n";
    echo '<link rel="apple-touch-icon" href="' . $fav_url . '" />' . "\n";
}
add_action( 'wp_head', 'sosiologi_output_fallback_favicon', 5 );
add_action( 'admin_head', 'sosiologi_output_fallback_favicon', 5 );
add_action( 'login_head', 'sosiologi_output_fallback_favicon', 5 );

/**
 * Default pengaturan Header.
 */
function sosiologi_get_default_header_settings() {
    return array(
        'logo_title'      => 'Program Studi Sosiologi',
        'logo_alt'        => 'Logo Program Studi Sosiologi Universitas Tadulako',
        'show_home_icon'  => 1,
        'show_breadcrumb' => 1,
        'sticky_navbar'   => 1,
    );
}

function sosiologi_get_header_settings() {
    $defaults = sosiologi_get_default_header_settings();
    $saved    = get_option( SOSIOLOGI_HEADER_SETTINGS_OPTION );
    return is_array( $saved ) ? wp_parse_args( $saved, $defaults ) : $defaults;
}

/**
 * Default struktur menu navigasi utama (Desktop & Mobile).
 * Tipe:
 * - link     : tautan langsung
 * - dropdown : daftar sub-menu datar
 * - grouped  : daftar sub-menu berkelompok (section -> items)
 */
function sosiologi_get_default_menu_items() {
    return array(
        array(
            'id'       => 'tentang-kami',
            'label'    => 'Tentang Kami',
            'type'     => 'dropdown',
            'url'      => '#',
            'new_tab'  => 0,
            'visible'  => 1,
            'children' => array(
                array( 'label' => 'Sejarah',             'url' => '/sejarah/',             'new_tab' => 0, 'group' => '' ),
                array( 'label' => 'Visi dan Misi',       'url' => '/visi-dan-misi/',       'new_tab' => 0, 'group' => '' ),
                array( 'label' => 'Struktur Organisasi', 'url' => '/struktur-organisasi/', 'new_tab' => 0, 'group' => '' ),
                array( 'label' => 'Akreditasi',          'url' => '/akreditasi/',          'new_tab' => 0, 'group' => '' ),
                array( 'label' => 'Tenaga Pendidik',     'url' => '/tenaga-pendidik/',     'new_tab' => 0, 'group' => '' ),
                array( 'label' => 'Tenaga Kependidikan', 'url' => '/tenaga-kependidikan/', 'new_tab' => 0, 'group' => '' ),
            ),
        ),
        array(
            'id'       => 'riset',
            'label'    => 'Riset',
            'type'     => 'dropdown',
            'url'      => '#',
            'new_tab'  => 0,
            'visible'  => 1,
            'children' => array(
                array( 'label' => 'Penelitian', 'url' => '/penelitian/', 'new_tab' => 0, 'group' => '' ),
                array( 'label' => 'Pengabdian', 'url' => '/pengabdian/', 'new_tab' => 0, 'group' => '' ),
                array( 'label' => 'Publikasi',  'url' => '/publikasi/',  'new_tab' => 0, 'group' => '' ),
            ),
        ),
        array(
            'id'       => 'media',
            'label'    => 'Media',
            'type'     => 'dropdown',
            'url'      => '#',
            'new_tab'  => 0,
            'visible'  => 1,
            'children' => array(
                array( 'label' => 'Berita',             'url' => '/berita/',             'new_tab' => 0, 'group' => '' ),
                array( 'label' => 'Buku',               'url' => '/buku/',               'new_tab' => 0, 'group' => '' ),
                array( 'label' => 'Policy Brief',       'url' => '/policy-brief/',       'new_tab' => 0, 'group' => '' ),
                array( 'label' => 'Sosiologi in Media', 'url' => '/sosiologi-in-media/', 'new_tab' => 0, 'group' => '' ),
            ),
        ),
        array(
            'id'       => 'akademik',
            'label'    => 'Akademik',
            'type'     => 'dropdown',
            'url'      => '#',
            'new_tab'  => 0,
            'visible'  => 1,
            'children' => array(
                array( 'label' => 'CPL',                     'url' => '/cpl/',                     'new_tab' => 0, 'group' => '' ),
                array( 'label' => 'Kurikulum',               'url' => '/kurikulum/',               'new_tab' => 0, 'group' => '' ),
                array( 'label' => 'Panduan Tugas Akhir',     'url' => '/panduan-tugas-akhir/',     'new_tab' => 0, 'group' => '' ),
                array( 'label' => 'Pendaftaran Tugas Akhir', 'url' => 'https://klik.fisipuntad.id/', 'new_tab' => 1, 'group' => '' ),
                array( 'label' => 'Kalender Akademik',       'url' => '/kalender-akademik/',       'new_tab' => 0, 'group' => '' ),
            ),
        ),
        array(
            'id'       => 'fasilitas',
            'label'    => 'Fasilitas',
            'type'     => 'grouped',
            'url'      => '#',
            'new_tab'  => 0,
            'visible'  => 1,
            'children' => array(
                array( 'label' => 'Lab Sumber Belajar',     'url' => '/lab-sumber-belajar/',                            'new_tab' => 0, 'group' => 'Laboratorium' ),
                array( 'label' => 'Lab Media Pembelajaran', 'url' => '/lab-media-pembelajaran/',                        'new_tab' => 0, 'group' => 'Laboratorium' ),
                array( 'label' => 'Jurnal TSJ',             'url' => 'https://jurnal.fisip.untad.ac.id/index.php/tsj',  'new_tab' => 1, 'group' => 'Jurnal' ),
                array( 'label' => 'Jurnal TDR',             'url' => 'https://jurnal.fisip.untad.ac.id/index.php/tdr',  'new_tab' => 1, 'group' => 'Jurnal' ),
            ),
        ),
        array(
            'id'       => 'kontak',
            'label'    => 'Kontak',
            'type'     => 'link',
            'url'      => '/kontak/',
            'new_tab'  => 0,
            'visible'  => 1,
            'children' => array(),
        ),
    );
}

function sosiologi_get_nav_menu_items() {
    $saved = get_option( SOSIOLOGI_MENU_ITEMS_OPTION );
    if ( is_array( $saved ) && ! empty( $saved ) ) {
        return $saved;
    }
    return sosiologi_get_default_menu_items();
}

/**
 * Ubah path relatif seperti '/sejarah/' menjadi home_url('/sejarah/'),
 * atau biarkan URL eksternal/anchor apa adanya.
 */
function sosiologi_resolve_nav_url( $url ) {
    $url = trim( (string) $url );
    if ( '' === $url || '#' === $url ) {
        return '#';
    }
    if ( preg_match( '#^https?://#i', $url ) || 0 === strpos( $url, 'mailto:' ) || 0 === strpos( $url, 'tel:' ) ) {
        return $url;
    }
    return home_url( '/' . ltrim( $url, '/' ) );
}

/**
 * Default pengaturan Kontak & Lokasi.
 */
function sosiologi_get_default_contact_settings() {
    return array(
        'address'        => 'Jl. Soekarno Hatta Km. 9, Palu, Sulawesi Tengah',
        'email'          => 'ppici.id@gmail.com',
        'recipient_email'=> get_option( 'admin_email' ) ?: 'ppici.id@gmail.com',
        'whatsapp_label' => '+62 895-3294-10477',
        'whatsapp_number'=> '62895329410477',
        'service_hours'  => 'Senin - Jumat, 08.00 - 16.00 WITA',
        'instagram_url'  => 'https://instagram.com/sosiologiuntad',
        'facebook_url'   => 'https://facebook.com/sosiologiuntad',
        'youtube_url'    => '',
        'map_embed_url'  => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.394870201384!2d119.8939145!3d-0.8407421!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d8be942a0c8a6ef%3A0x286a869cd95766db!2sFakultas%20Ilmu%20Sosial%20dan%20Ilmu%20Politik%20(FISIP)%20-%20UNTAD!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid',
        'map_link_url'   => 'https://maps.google.com/?q=Fakultas+Ilmu+Sosial+dan+Ilmu+Politik+UNTAD+Palu',
        'form_title'     => 'Kirim Pesan',
        'form_intro'     => 'Isi formulir di bawah ini dan tim kami akan segera merespons pesan Anda.',
    );
}

function sosiologi_get_contact_settings() {
    $defaults = sosiologi_get_default_contact_settings();
    $saved    = get_option( SOSIOLOGI_CONTACT_SETTINGS_OPTION );
    return is_array( $saved ) ? wp_parse_args( $saved, $defaults ) : $defaults;
}

/**
 * Default pengaturan Footer.
 */
function sosiologi_get_default_footer_settings() {
    return array(
        'tagline'          => 'Membentuk sosiolog profesional yang kritis, inovatif, dan berwawasan global untuk menjawab tantangan sosial masa kini.',
        'show_partner_box' => 1,
        'show_stats'       => 1,
        'show_map'         => 1,
        'show_whatsapp_btn'=> 1,
        'quick_links_title'=> 'Tautan Cepat',
        'quick_links'      => array(
            array( 'label' => 'Visi & Misi',     'url' => '/visi-dan-misi/' ),
            array( 'label' => 'Tenaga Pendidik', 'url' => '/tenaga-pendidik/' ),
            array( 'label' => 'Kurikulum',       'url' => '/kurikulum/' ),
            array( 'label' => 'CPL',             'url' => '/cpl/' ),
            array( 'label' => 'Penelitian',      'url' => '/penelitian/' ),
            array( 'label' => 'Publikasi',       'url' => '/publikasi/' ),
            array( 'label' => 'Berita',          'url' => '/berita/' ),
            array( 'label' => 'Kontak',          'url' => '/kontak/' ),
        ),
        'map_modal_title'    => 'Lokasi Prodi Sosiologi',
        'map_modal_subtitle' => 'Universitas Tadulako, Palu',
        'copyright_text'     => 'Program Studi Sosiologi Universitas Tadulako',
        'right_note'         => 'Fakultas Ilmu Sosial dan Ilmu Politik • Palu, Sulawesi Tengah',
    );
}

function sosiologi_get_footer_settings() {
    $defaults = sosiologi_get_default_footer_settings();
    $saved    = get_option( SOSIOLOGI_FOOTER_SETTINGS_OPTION );
    $data     = is_array( $saved ) ? wp_parse_args( $saved, $defaults ) : $defaults;

    if ( ! isset( $data['quick_links'] ) || ! is_array( $data['quick_links'] ) ) {
        $data['quick_links'] = $defaults['quick_links'];
    }

    return $data;
}

/**
 * Default konten dinamis untuk semua laman statis (Sejarah, Struktur, Fasilitas, Lab, Pendaftaran TA, 404).
 */
function sosiologi_get_default_pages_content() {
    return array(
        'sejarah' => array(
            'badge'      => 'Sejarah Program Studi',
            'title'      => 'Perjalanan Program Studi Sosiologi',
            'paragraphs' => array(
                'Program Studi Sosiologi di Fakultas Ilmu Sosial dan Ilmu Politik (FISIP) Universitas Tadulako memiliki akar sejarah yang kuat seiring dengan perkembangan kebutuhan akademik di Sulawesi Tengah. Program studi ini resmi berdiri pada tahun 2004 melalui Surat Keputusan Dirjen Dikti Depdiknas Nomor 1018/D/T/2004, sebagai respons atas dinamika sosial masyarakat yang kian kompleks pasca-reformasi dan konflik sosial di wilayah tersebut.',
                'Sejak awal pembentukannya, Sosiologi UNTAD berkomitmen untuk mencetak lulusan yang peka terhadap realitas sosial dan kearifan lokal, serta mampu memberikan solusi ilmiah terhadap fenomena kemasyarakatan. Perjalanan panjangnya telah membawa prodi ini bertransformasi dari sebuah unit baru menjadi salah satu pusat kajian sosiologis yang vital di Kawasan Timur Indonesia, dengan fokus pengembangan pada sosiologi pembangunan, lingkungan, dan resolusi konflik.',
            ),
        ),
        'struktur_organisasi' => array(
            'title'       => 'Struktur Organisasi Program Studi',
            'description' => 'Klik pada gambar di bawah untuk melihat detail struktur organisasi dalam tampilan penuh',
            'image_id'    => 0,
            'image_url'   => 'https://picsum.photos/1200/800?random=1',
            'caption'     => 'Diagram Struktur Organisasi Program Studi Sosiologi',
            'info_cards'  => array(
                array( 'title' => 'Tata Kelola Profesional', 'desc' => 'Struktur organisasi yang jelas dengan pembagian tugas dan tanggung jawab yang terkoordinasi dengan baik' ),
                array( 'title' => 'Sistem Akuntabel',       'desc' => 'Mekanisme pengambilan keputusan dan evaluasi kinerja yang transparan dan terukur' ),
                array( 'title' => 'Koordinasi Efektif',     'desc' => 'Sinergi antar unit untuk mencapai visi dan misi program studi secara optimal' ),
            ),
        ),
        'fasilitas' => array(
            'badge'      => 'Tentang Fasilitas',
            'title'      => 'Lab Sumber Belajar Sosiologi',
            'subtitle'   => 'Pusat Pembelajaran dan Riset Sosiologi Modern',
            'paragraphs' => array(
                'Lab Sumber Belajar Sosiologi merupakan fasilitas unggulan yang dirancang khusus untuk mendukung proses pembelajaran, penelitian, dan pengembangan keilmuan mahasiswa Program Studi Sosiologi dengan luas ruangan mencapai 120 m² dan kapasitas hingga 40 mahasiswa.',
                'Fasilitas ini menyediakan akses ke koleksi buku, jurnal, dan publikasi ilmiah terkini di bidang sosiologi, antropologi, dan ilmu sosial lainnya. Dilengkapi 25 unit komputer berkecepatan tinggi, proyektor interaktif, ruang diskusi kelompok, serta perangkat lunak analisis data seperti SPSS, NVivo, dan Atlas.ti.',
                'Didampingi tenaga pengelola profesional dengan jadwal operasional Senin hingga Sabtu (08.00 – 20.00 WIB), laboratorium ini menjadi pusat aktivitas akademik bagi mahasiswa dalam menyelesaikan tugas kuliah hingga riset kolaboratif.',
            ),
            'slides' => array(
                array( 'src' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=1200&h=600&fit=crop', 'thumb' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=300&h=200&fit=crop', 'alt' => 'Ruang Utama Lab Sumber Belajar' ),
                array( 'src' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=1200&h=600&fit=crop', 'thumb' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=300&h=200&fit=crop', 'alt' => 'Area Komputer dan Riset' ),
                array( 'src' => 'https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?w=1200&h=600&fit=crop', 'thumb' => 'https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?w=300&h=200&fit=crop', 'alt' => 'Koleksi Buku dan Jurnal' ),
                array( 'src' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=1200&h=600&fit=crop', 'thumb' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=300&h=200&fit=crop', 'alt' => 'Ruang Baca Individu' ),
                array( 'src' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=1200&h=600&fit=crop', 'thumb' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=300&h=200&fit=crop', 'alt' => 'Ruang Diskusi Kelompok' ),
            ),
        ),
        'lab_sumber_belajar' => array(
            'badge'      => 'Tentang Fasilitas',
            'title'      => 'Lab Sumber Belajar Sosiologi',
            'subtitle'   => 'Pusat Pembelajaran dan Riset Sosiologi Modern',
            'paragraphs' => array(
                'Lab Sumber Belajar Sosiologi merupakan fasilitas unggulan yang dirancang khusus untuk mendukung proses pembelajaran, penelitian, dan pengembangan keilmuan mahasiswa Program Studi Sosiologi. Dengan luas ruangan mencapai 120 m² dan kapasitas hingga 40 mahasiswa, lab ini dilengkapi dengan berbagai perangkat teknologi modern yang memfasilitasi kegiatan akademik secara optimal.',
                'Fasilitas ini menyediakan akses ke koleksi buku, jurnal, dan publikasi ilmiah terkini di bidang sosiologi, antropologi, dan ilmu sosial lainnya. Dilengkapi dengan 25 unit komputer dengan koneksi internet berkecepatan tinggi, proyektor interaktif, ruang diskusi kelompok, dan area kerja individual yang nyaman. Lab ini juga menyediakan software khusus untuk analisis data kualitatif dan kuantitatif seperti SPSS, NVivo, dan Atlas.ti.',
                'Dengan didampingi oleh tenaga pengelola profesional dan jadwal operasional yang fleksibel dari Senin hingga Sabtu (08.00 - 20.00 WIB), Lab Sumber Belajar menjadi pusat aktivitas akademik yang mendukung mahasiswa dalam menyelesaikan tugas kuliah, penelitian skripsi, hingga pengembangan proyek riset kolaboratif.',
            ),
            'slides' => array(
                array( 'src' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=1200&h=600&fit=crop', 'thumb' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=300&h=200&fit=crop', 'alt' => 'Ruang Utama Lab Sumber Belajar' ),
                array( 'src' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=1200&h=600&fit=crop', 'thumb' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=300&h=200&fit=crop', 'alt' => 'Area Komputer dan Riset' ),
                array( 'src' => 'https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?w=1200&h=600&fit=crop', 'thumb' => 'https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?w=300&h=200&fit=crop', 'alt' => 'Koleksi Buku dan Jurnal' ),
                array( 'src' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=1200&h=600&fit=crop', 'thumb' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=300&h=200&fit=crop', 'alt' => 'Ruang Baca Individu' ),
                array( 'src' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=1200&h=600&fit=crop', 'thumb' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?w=300&h=200&fit=crop', 'alt' => 'Ruang Diskusi Kelompok' ),
            ),
            'features' => array(
                array( 'title' => '25 Unit Komputer',        'desc' => 'Dilengkapi koneksi internet berkecepatan tinggi untuk mendukung riset dan pembelajaran daring.' ),
                array( 'title' => 'Koleksi Buku & Jurnal',   'desc' => 'Akses ke publikasi ilmiah terkini di bidang sosiologi, antropologi, dan ilmu sosial lainnya.' ),
                array( 'title' => 'Software Analisis Data',  'desc' => 'Tersedia SPSS, NVivo, dan Atlas.ti untuk mendukung analisis data kualitatif dan kuantitatif.' ),
                array( 'title' => 'Kapasitas 40 Mahasiswa',  'desc' => 'Luas ruangan 120 m² dengan ruang diskusi kelompok dan area kerja individual yang nyaman.' ),
                array( 'title' => 'Jadwal Fleksibel',        'desc' => 'Beroperasi Senin - Sabtu, 08.00 - 20.00 WIB, didampingi tenaga pengelola profesional.' ),
                array( 'title' => 'Proyektor Interaktif',    'desc' => 'Mendukung presentasi, diskusi kelompok, dan kegiatan akademik lain secara optimal.' ),
            ),
            'cta_title'       => 'Ingin Menggunakan Fasilitas Ini?',
            'cta_description' => 'Hubungi pengelola Lab Sumber Belajar untuk informasi jadwal penggunaan ruangan dan peminjaman fasilitas.',
        ),
        'lab_media_pembelajaran' => array(
            'badge'      => 'Tentang Fasilitas',
            'title'      => 'Lab Media Pembelajaran Sosiologi',
            'subtitle'   => 'Pusat Produksi dan Inovasi Media Pembelajaran Digital',
            'paragraphs' => array(
                'Lab Media Pembelajaran Sosiologi merupakan fasilitas yang dirancang khusus untuk mendukung dosen dan mahasiswa dalam memproduksi materi ajar berbasis multimedia — mulai dari video pembelajaran, podcast akademik, hingga konten interaktif untuk perkuliahan daring maupun luring. Lab ini dilengkapi dengan perangkat produksi konten yang mumpuni untuk menghasilkan media pembelajaran berkualitas.',
                'Fasilitas ini menyediakan mini studio dengan tata cahaya dan latar green screen, perangkat kamera serta perekam audio, dan unit komputer dengan software editing profesional seperti Adobe Premiere Pro, Canva Pro, dan CapCut untuk produksi video maupun desain grafis pembelajaran. Tersedia juga ruang produksi konten yang bisa dipakai untuk syuting, rekaman podcast, maupun sesi kolaborasi tim.',
                'Dengan didampingi oleh tenaga pengelola yang memahami alur produksi media, dan jadwal operasional fleksibel dari Senin hingga Sabtu (08.00 - 20.00 WIB), Lab Media Pembelajaran menjadi ruang kolaborasi bagi dosen dan mahasiswa untuk menghasilkan konten pembelajaran sosiologi yang lebih menarik dan mudah diakses.',
            ),
            'slides' => array(
                array( 'src' => 'https://images.unsplash.com/photo-1478737270239-2f02b77fc618?w=1200&h=600&fit=crop', 'thumb' => 'https://images.unsplash.com/photo-1478737270239-2f02b77fc618?w=300&h=200&fit=crop', 'alt' => 'Ruang Utama Lab Media Pembelajaran' ),
                array( 'src' => 'https://images.unsplash.com/photo-1598550476439-6847785fcea6?w=1200&h=600&fit=crop', 'thumb' => 'https://images.unsplash.com/photo-1598550476439-6847785fcea6?w=300&h=200&fit=crop', 'alt' => 'Studio Produksi Video Pembelajaran' ),
                array( 'src' => 'https://images.unsplash.com/photo-1478737270239-2f02b77fc618?w=1200&h=600&fit=crop', 'thumb' => 'https://images.unsplash.com/photo-1478737270239-2f02b77fc618?w=300&h=200&fit=crop', 'alt' => 'Area Editing Multimedia' ),
                array( 'src' => 'https://images.unsplash.com/photo-1478737270239-2f02b77fc618?w=1200&h=600&fit=crop', 'thumb' => 'https://images.unsplash.com/photo-1478737270239-2f02b77fc618?w=300&h=200&fit=crop', 'alt' => 'Perangkat Kamera dan Pencahayaan' ),
                array( 'src' => 'https://images.unsplash.com/photo-1598550476439-6847785fcea6?w=1200&h=600&fit=crop', 'thumb' => 'https://images.unsplash.com/photo-1598550476439-6847785fcea6?w=300&h=200&fit=crop', 'alt' => 'Ruang Diskusi Produksi Konten' ),
            ),
            'features' => array(
                array( 'title' => 'Mini Studio & Green Screen',   'desc' => 'Ruang produksi dengan tata cahaya dan latar green screen untuk syuting video pembelajaran.' ),
                array( 'title' => 'Perangkat Audio & Podcast',    'desc' => 'Mikrofon dan perekam audio untuk produksi podcast akademik dan narasi materi ajar.' ),
                array( 'title' => 'Software Editing Profesional', 'desc' => 'Tersedia Adobe Premiere Pro, Canva Pro, dan CapCut untuk editing video & desain grafis.' ),
                array( 'title' => 'Kamera & Pencahayaan',         'desc' => 'Kamera DSLR/mirrorless dan lighting kit untuk hasil visual video pembelajaran yang optimal.' ),
                array( 'title' => 'Jadwal Fleksibel',             'desc' => 'Beroperasi Senin - Sabtu, 08.00 - 20.00 WIB, didampingi tenaga pengelola yang paham alur produksi.' ),
                array( 'title' => 'Ruang Kolaborasi Tim',         'desc' => 'Area kerja bersama untuk dosen dan mahasiswa merencanakan dan memproduksi konten secara tim.' ),
            ),
            'cta_title'       => 'Ingin Menggunakan Fasilitas Ini?',
            'cta_description' => 'Hubungi pengelola Lab Media Pembelajaran untuk informasi jadwal penggunaan studio dan peminjaman peralatan produksi.',
        ),
        'pendaftaran_ta' => array(
            'timeline_title'    => 'Jadwal Ujian Terdekat',
            'timeline_subtitle' => 'Daftar mahasiswa yang telah mendaftar tugas akhir, diurutkan berdasarkan tanggal terbaru',
            'forms' => array(
                'proposal' => array(
                    'label' => 'Daftar Proposal',
                    'title' => 'Formulir Pendaftaran Proposal',
                    'url'   => '',
                    'mode'  => 'redirect',
                ),
                'hasil' => array(
                    'label' => 'Daftar Hasil',
                    'title' => 'Formulir Pendaftaran Hasil',
                    'url'   => '',
                    'mode'  => 'redirect',
                ),
                'skripsi' => array(
                    'label' => 'Daftar Skripsi',
                    'title' => 'Formulir Pendaftaran Skripsi',
                    'url'   => '',
                    'mode'  => 'redirect',
                ),
            ),
        ),
    );
}

function sosiologi_get_page_content( $page_key = null ) {
    $defaults = sosiologi_get_default_pages_content();
    $saved    = get_option( SOSIOLOGI_PAGES_CONTENT_OPTION );
    $merged   = array();

    foreach ( $defaults as $key => $default_section ) {
        if ( is_array( $saved ) && isset( $saved[ $key ] ) && is_array( $saved[ $key ] ) ) {
            $merged[ $key ] = wp_parse_args( $saved[ $key ], $default_section );
        } else {
            $merged[ $key ] = $default_section;
        }
    }

    if ( ! empty( $merged['struktur_organisasi']['image_url'] ) ) {
        $merged['struktur_organisasi']['image_url'] = sosiologi_normalize_image_url( $merged['struktur_organisasi']['image_url'] );
    }
    foreach ( array( 'fasilitas', 'lab_sumber_belajar', 'lab_media_pembelajaran' ) as $lab_key ) {
        if ( ! empty( $merged[ $lab_key ]['slides'] ) && is_array( $merged[ $lab_key ]['slides'] ) ) {
            foreach ( $merged[ $lab_key ]['slides'] as &$sl ) {
                if ( ! empty( $sl['src'] ) ) {
                    $sl['src'] = sosiologi_normalize_image_url( $sl['src'] );
                }
                if ( ! empty( $sl['thumb'] ) ) {
                    $sl['thumb'] = sosiologi_normalize_image_url( $sl['thumb'] );
                } elseif ( ! empty( $sl['src'] ) ) {
                    $sl['thumb'] = $sl['src'];
                }
            }
            unset( $sl );
        }
    }

    if ( null !== $page_key ) {
        return isset( $merged[ $page_key ] ) ? $merged[ $page_key ] : array();
    }

    return $merged;
}
