<?php
/**
 * Template Name: HomeTemplate
 */
get_header(); ?>

<style>
        /* === BASE & UTILITIES === */
        .carousel-container {
            cursor: grab;
            user-select: none;
        }
        .carousel-container:active {
            cursor: grabbing;
        }
        .carousel-track {
            display: flex;
            gap: 1.5rem;
            transition: transform 0.5s cubic-bezier(0.25, 1, 0.5, 1);
            align-items: stretch; /* Memastikan semua card di dalam track tingginya sama */
        }
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .text-gradient {
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-image: linear-gradient(to right, var(--primary), #e63946);
        }

        /* === CARDS (NEWS & POLICY) === */
        .news-card {
            flex: 0 0 calc(33.333% - 1rem);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            border: 1px solid rgba(0,0,0,0.05);
            /* Konfigurasi Flexbox untuk mengunci ukuran dan menyamaratakan tinggi */
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        
        /* Area padding di bawah gambar */
        .news-card .p-6 {
            display: flex;
            flex-direction: column;
            flex-grow: 1; /* Mendorong konten agar memenuhi ruang kosong */
        }

        /* Mengunci Judul Berita/Policy */
        .news-card h3 {
            display: -webkit-box;
            -webkit-line-clamp: 2; /* Maksimal 2 baris */
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 3.5rem; /* Tinggi minimal terkunci meskipun hanya 1 baris */
        }

        /* Mengunci Deskripsi */
        .news-card p.line-clamp-3 {
            flex-grow: 1; /* Memastikan deskripsi menempati ruang secara merata */
            margin-bottom: 0;
        }

        @media (max-width: 1023px) {
            .news-card { flex: 0 0 calc(50% - 0.75rem); }
        }
        @media (max-width: 639px) {
            .news-card { flex: 0 0 100%; } /* Lebar penuh di mobile */
            .carousel-track { gap: 1rem; }
        }
        .news-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        }
        .card-image-wrapper {
            position: relative;
            padding-bottom: 70%;
            overflow: hidden;
        }
        .card-image {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            object-fit: cover;
            transition: transform 0.7s ease;
        }
        .news-card:hover .card-image {
            transform: scale(1.08);
        }
        .overlay {
            position: absolute;
            inset: 0;
            background: rgba(139, 29, 44, 0.75);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: all 0.4s ease;
            pointer-events: none; /* Supaya tidak menghalangi tap saat tak terlihat */
        }
        /* Overlay hover HANYA untuk perangkat dengan mouse asli (desktop).
           Di HP/tablet (layar sentuh) tidak ada hover sungguhan, sehingga
           kalau tidak dibatasi begini overlay bisa "nyangkut" tampil terus
           dan menimpa judul setelah disentuh sekali. */
        @media (hover: hover) and (pointer: fine) {
            .news-card:hover .overlay,
            .publication-card:hover .overlay {
                opacity: 1;
                pointer-events: auto;
            }
        }
        /* Di layar sentuh, sembunyikan overlay sepenuhnya - link "Baca Selengkapnya"
           tetap bisa diakses lewat judul (news-card) atau tombol permanen di bawah
           (publication-card, lihat .card-cta-link). */
        @media (hover: none) {
            .overlay {
                display: none;
            }
        }
        
        /* === BUTTONS === */
        .nav-button {
            width: 44px; height: 44px;
            border-radius: 50%;
            background: var(--primary);
            color: var(--white);
            border: none;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }
        .nav-button:hover {
            background: var(--dark);
            transform: scale(1.05) translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.2);
        }
        .nav-button:disabled {
            opacity: 0.3; cursor: not-allowed; transform: none; box-shadow: none;
        }
        .view-all-button {
            background: linear-gradient(135deg, var(--accent) 0%, #ffc107 100%);
            color: var(--text-dark);
            padding: 0.85rem 2.5rem;
            border-radius: 50px;
            font-weight: 700;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 10px 20px rgba(242, 183, 5, 0.3);
        }
        .view-all-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(242, 183, 5, 0.4);
            color: var(--text-dark);
        }

        /* === PUBLICATION CARDS === */
        .publication-card {
            background: #ffffff;
            border: 1px solid rgba(139, 29, 44, 0.12);
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
            transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.35s cubic-bezier(0.4, 0, 0.2, 1), border-color 0.35s ease;
        }
        .publication-card:hover {
            transform: translateY(-4px);
            border-color: var(--accent);
            box-shadow: 0 14px 32px rgba(139, 29, 44, 0.12);
        }
        .publication-thumb {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            background: rgba(139, 29, 44, 0.06);
            border: 1px solid rgba(139, 29, 44, 0.1);
            flex-shrink: 0;
        }
        .publication-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .publication-card:hover .publication-thumb img {
            transform: scale(1.06);
        }
        .publication-empty-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border: 1.5px dashed rgba(139, 29, 44, 0.22);
            border-radius: 16px;
            padding: 2.5rem 1.75rem;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 240px;
        }

        /* Link "Baca Buku/Selengkapnya" yang selalu tampil */
        .card-cta-link {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            margin-top: 0.75rem;
            font-size: 0.8125rem;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
            transition: gap 0.25s ease, color 0.25s ease;
        }
        .card-cta-link:hover {
            gap: 0.6rem;
            color: var(--dark);
        }

        /* === HERO SECTION === */
        .hero-eyebrow {
            display: inline-block;
            padding: 0.5rem 1.25rem;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50px;
            color: var(--accent);
            font-size: 0.8125rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            margin-bottom: 1.5rem;
        }
        .hero-headline {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 2.25rem; /* Ukuran mobile */
            font-weight: 800;
            color: #ffffff;
            line-height: 1.2;
            margin-bottom: 1.25rem;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        @media (min-width: 768px) {
            .hero-headline { font-size: 3.75rem; line-height: 1.1; }
        }
        .hero-lead {
            font-size: 1.0625rem;
            color: rgba(255, 255, 255, 0.95);
            line-height: 1.7;
            margin-bottom: 2rem;
            max-width: 38rem;
            text-shadow: 0 1px 5px rgba(0,0,0,0.3);
        }
        
        .hero-cta-group {
            display: flex;
            flex-wrap: wrap; /* Mencegah tombol bertumpuk ke samping di layar kecil */
            gap: 1rem;
        }
        
        .hero-btn-primary, .hero-btn-secondary {
            display: inline-flex; align-items: center; justify-content: center;
            gap: 0.6rem;
            padding: 0.85rem 2rem;
            border-radius: 50px;
            font-weight: 700; font-size: 0.9375rem;
            text-decoration: none;
            transition: all 0.3s ease;
            width: 100%; /* Penuh di mobile */
        }
        @media (min-width: 640px) {
            .hero-btn-primary, .hero-btn-secondary { width: auto; } /* Normal di layar besar */
        }
        
        .hero-btn-primary {
            background: var(--accent);
            color: var(--text-dark);
            box-shadow: 0 8px 20px rgba(242, 183, 5, 0.3);
        }
        .hero-btn-primary:hover {
            background: #ffd24d;
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(242, 183, 5, 0.4);
        }
        
        .hero-btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(8px);
            border: 2px solid rgba(255, 255, 255, 0.6);
            color: #ffffff;
        }
        .hero-btn-secondary:hover {
            background: rgba(255, 255, 255, 1);
            color: var(--primary);
            border-color: #ffffff;
            transform: translateY(-3px);
        }

        /* === STATS STRIP (OVERLAPPING LAYOUT) === */
        .stats-wrapper {
            position: relative;
            z-index: 30;
            margin-top: -3rem; /* Overlap dengan hero untuk mobile */
        }
        .stats-strip {
            background: linear-gradient(135deg, var(--primary) 0%, var(--dark) 100%);
            border-radius: 20px;
            padding: 2rem 1.5rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.25);
            border: 1px solid rgba(255,255,255,0.1);
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr); /* 2 Kolom di mobile */
            gap: 2rem 1rem;
        }
        @media (min-width: 768px) {
            .stats-wrapper { margin-top: -5rem; }
            .stats-strip { padding: 2.5rem; }
            .stats-grid { grid-template-columns: repeat(4, 1fr); gap: 1.5rem; }
        }
        .stat-item {
            display: flex; flex-direction: column; align-items: center; text-align: center; gap: 0.5rem;
        }
        .stat-icon {
            width: 48px; height: 48px; /* Sedikit lebih kecil di mobile */
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.1);
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 0.25rem;
            transition: transform 0.3s ease;
        }
        @media (min-width: 768px) {
            .stat-icon { width: 56px; height: 56px; border-radius: 16px; margin-bottom: 0.5rem; }
        }
        .stat-item:hover .stat-icon { transform: rotate(5deg) scale(1.1); }
        .stat-icon svg { width: 24px; height: 24px; color: var(--accent); }
        @media (min-width: 768px) { .stat-icon svg { width: 28px; height: 28px; } }
        
        .stat-value {
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 1.75rem; font-weight: 800; color: #ffffff;
            line-height: 1;
        }
        @media (min-width: 768px) { .stat-value { font-size: 2.25rem; } }
        
        .stat-label {
            font-size: 0.75rem; color: rgba(255, 255, 255, 0.8); font-weight: 500;
            letter-spacing: 0.05em; text-transform: uppercase;
        }
        @media (min-width: 768px) { .stat-label { font-size: 0.875rem; } }

        /* === HERO CAROUSEL (vanilla JS, tanpa dependensi library luar) === */
        .hero-carousel-viewport {
            position: relative;
            width: 100%;
            overflow: hidden;
        }
        .hero-carousel-track {
            display: flex;
            width: 100%;
            height: 100%;
            min-height: inherit;
            transition: transform 0.7s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .hero-carousel-slide {
            flex: 0 0 100%;
            width: 100%;
            min-height: inherit;
        }
        .hero-carousel-slide img,
        .hero-carousel-slide .hero-video-wrap {
            width: 100%;
            height: 100%;
            min-height: inherit;
            object-fit: cover;
        }
        .hero-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.6);
            cursor: pointer;
            padding: 0;
            transition: all 0.3s ease;
        }
        .hero-dot:hover {
            border-color: #ffffff;
        }
        .hero-dot.active {
            width: 28px;
            border-radius: 6px;
            background: var(--accent);
            border-color: var(--accent);
        }

        /* === HERO VIDEO SLIDE === */
        .hero-video-wrap {
            position: relative;
            width: 100%; height: 100%;
        }
        .hero-video-wrap video {
            width: 100%; height: 100%;
            object-fit: cover;
        }
        .hero-mute-btn {
            position: absolute;
            bottom: 1.5rem; right: 1.5rem;
            z-index: 25;
            width: 44px; height: 44px;
            border-radius: 50%;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.4);
            color: #fff;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .hero-mute-btn:hover { background: rgba(255,255,255,0.3); }
        .hero-video-badge {
            position: absolute;
            top: 1.5rem; right: 1.5rem;
            z-index: 25;
            padding: 0.4rem 1rem;
            border-radius: 50px;
            background: rgba(0,0,0,0.4);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.3);
            color: #fff;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            display: flex; align-items: center; gap: 0.4rem;
        }
        .hero-video-badge .dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: #ff4d4d;
            animation: pulse-dot 1.5s ease-in-out infinite;
        }
        @keyframes pulse-dot {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }
</style>

<!-- Carousel Hero -->
<?php
$hero_slides_list = function_exists( 'sosiologi_get_hero_slider_items' )
    ? array_values( array_filter( sosiologi_get_hero_slider_items( 'publish' ), function ( $sl ) {
        return ! empty( $sl['foto_id'] ) || ! empty( $sl['foto_url'] );
    } ) )
    : array();
$has_hero_slides = ! empty( $hero_slides_list );

// URL video diambil dari menu admin "Video Hero Beranda" (Dashboard > Video Hero Beranda).
// Kalau admin belum pernah upload video, slide video otomatis tidak ditampilkan
// dan carousel langsung berisi foto-foto dari menu "Foto Hero Slider".
$hero_video_url = function_exists( 'sosiologi_get_hero_video_url' ) ? sosiologi_get_hero_video_url() : '';
$has_hero_video = ! empty($hero_video_url);
?>
<section id="hero-carousel" class="relative w-full">
  <div class="hero-carousel-viewport relative w-full min-h-[550px] lg:min-h-[700px] overflow-hidden">
    <div class="hero-carousel-track flex" id="heroCarouselTrack">
        <?php if ($has_hero_video) : ?>
            <div class="hero-carousel-slide relative">
                <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/50 to-black/20 z-10"></div>
                <div class="hero-video-badge"><span class="dot"></span> Profil Prodi</div>
                <button type="button" class="hero-mute-btn" id="hero-video-mute-btn" aria-label="Aktifkan suara">
                    <svg id="hero-mute-icon-off" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zM23 9l-6 6M17 9l6 6"/></svg>
                    <svg id="hero-mute-icon-on" class="hidden" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zM15.54 8.46a5 5 0 010 7.07M19.07 4.93a10 10 0 010 14.14"/></svg>
                </button>
                <div class="hero-video-wrap">
                    <video id="hero-bg-video" autoplay muted loop playsinline preload="metadata">
                        <source src="<?php echo esc_url($hero_video_url); ?>" type="video/mp4">
                    </video>
                </div>
            </div>
        <?php endif; ?>
        <?php if ($has_hero_slides) : ?>
            <?php foreach ( $hero_slides_list as $h_slide ) :
                $img_id  = ! empty( $h_slide['foto_id'] ) ? (int) $h_slide['foto_id'] : 0;
                $ext_url = ! empty( $h_slide['foto_url'] ) ? (string) $h_slide['foto_url'] : '';
                if ( ! $img_id && '' === $ext_url ) {
                    continue;
                }
            ?>
                <div class="hero-carousel-slide relative">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/50 to-black/20 z-10"></div>
                    <?php if ( $img_id && wp_get_attachment_image_url( $img_id, 'full' ) ) : ?>
                        <?php echo wp_get_attachment_image( $img_id, 'full', false, array( 'class' => 'w-full h-full object-cover' ) ); ?>
                    <?php else : ?>
                        <img src="<?php echo esc_url( $ext_url ); ?>" alt="<?php echo esc_attr( $h_slide['title'] ?? '' ); ?>" class="w-full h-full object-cover" loading="eager" referrerpolicy="no-referrer">
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php elseif ( ! $has_hero_video ) : ?>
            <div class="hero-carousel-slide relative">
                <div class="absolute inset-0 z-10" style="background: linear-gradient(135deg, var(--primary) 0%, #6d161f 60%, #3d0c11 100%);"></div>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Hero Overlay Content -->
    <?php
    $home_site = function_exists('sosiologi_get_site_settings') ? sosiologi_get_site_settings() : array();
    $h_eyebrow = ! empty($home_site['hero_eyebrow']) ? $home_site['hero_eyebrow'] : 'Program Studi Sosiologi';
    $h_line1   = ! empty($home_site['hero_headline_1']) ? $home_site['hero_headline_1'] : 'Memahami Masyarakat,';
    $h_line2   = ! empty($home_site['hero_headline_2']) ? $home_site['hero_headline_2'] : 'Membangun Perubahan';
    $h_lead    = ! empty($home_site['hero_lead']) ? $home_site['hero_lead'] : 'Mencetak sosiolog profesional yang kritis, inovatif, dan berwawasan global untuk menjawab tantangan sosial masa kini.';
    $h_cta1_l  = ! empty($home_site['hero_cta1_label']) ? $home_site['hero_cta1_label'] : 'Jelajahi Riset Kami';
    $h_cta1_u  = function_exists('sosiologi_resolve_nav_url') ? sosiologi_resolve_nav_url($home_site['hero_cta1_url'] ?? '/penelitian/') : home_url('/penelitian/');
    $h_cta2_l  = ! empty($home_site['hero_cta2_label']) ? $home_site['hero_cta2_label'] : 'Hubungi Kami';
    $h_cta2_u  = function_exists('sosiologi_resolve_nav_url') ? sosiologi_resolve_nav_url($home_site['hero_cta2_url'] ?? '/kontak/') : home_url('/kontak/');
    $h_stats   = ! empty($home_site['home_stats']) && is_array($home_site['home_stats']) ? $home_site['home_stats'] : array();
    ?>
    <div class="hero-overlay-content absolute inset-0 z-20 flex items-center pb-16 lg:pb-24"> 
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="max-w-2xl" data-aos="fade-up" data-aos-duration="800">
                <span class="hero-eyebrow"><i class="fas fa-graduation-cap mr-2"></i><?php echo esc_html($h_eyebrow); ?></span>
                <h1 class="hero-headline"><?php echo esc_html($h_line1); ?> <br/><span class="text-transparent bg-clip-text bg-gradient-to-r from-white to-gray-400"><?php echo esc_html($h_line2); ?></span></h1>
                <p class="hero-lead"><?php echo esc_html($h_lead); ?></p>
                <div class="hero-cta-group">
                    <a href="<?php echo esc_url($h_cta1_u); ?>" class="hero-btn-primary">
                        <?php echo esc_html($h_cta1_l); ?>
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                    </a>
                    <a href="<?php echo esc_url($h_cta2_u); ?>" class="hero-btn-secondary">
                        <?php echo esc_html($h_cta2_l); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Nav Controls - Hidden on very small screens to save space -->
    <button type="button" class="hero-carousel-prev z-30 hidden sm:inline-flex absolute top-1/2 start-4 lg:start-8 justify-center items-center size-10 lg:size-12 bg-white/10 hover:bg-white/30 backdrop-blur-md border border-white/20 text-white rounded-full -translate-y-1/2 transition-all focus:outline-hidden" aria-label="Slide sebelumnya">
        <svg class="shrink-0 size-5 lg:size-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
    </button>
    <button type="button" class="hero-carousel-next z-30 hidden sm:inline-flex absolute top-1/2 end-4 lg:end-8 justify-center items-center size-10 lg:size-12 bg-white/10 hover:bg-white/30 backdrop-blur-md border border-white/20 text-white rounded-full -translate-y-1/2 transition-all focus:outline-hidden" aria-label="Slide berikutnya">
        <svg class="shrink-0 size-5 lg:size-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
    </button>
    
    <div class="hero-carousel-dots z-30 flex justify-center absolute bottom-24 lg:bottom-32 start-0 end-0 gap-x-3" id="heroCarouselDots">
    </div>
  </div>
</section>
<!-- End Carousel -->

<!-- Stats Strip Dinamis -->
<div class="stats-wrapper w-full px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
    <section class="stats-strip">
        <div class="stats-grid">
            <?php
            $stat_icons = array(
                'graduation' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />',
                'users'      => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />',
                'book'       => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />',
                'check'      => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />',
            );
            foreach ($h_stats as $st_idx => $st_item) :
                $icon_svg = $stat_icons[$st_item['icon'] ?? 'check'] ?? $stat_icons['check'];
                $delay    = ($st_idx % 4) * 100;
            ?>
                <div class="stat-item" data-aos="fade-up" data-aos-duration="600"<?php echo $delay ? ' data-aos-delay="' . esc_attr($delay) . '"' : ''; ?>>
                    <div class="stat-icon">
                        <svg fill="none" stroke="currentColor" viewbox="0 0 24 24"><?php echo $icon_svg; ?></svg>
                    </div>
                    <div class="stat-value"><?php echo esc_html($st_item['value'] ?? ''); ?></div>
                    <div class="stat-label"><?php echo esc_html($st_item['label'] ?? ''); ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<!-- Section Berita -->
<section id="news-section" class="w-full bg-gray-50/50 py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8 lg:mb-10" data-aos="fade-up">
            <div class="hidden sm:flex justify-between items-end mb-6">
                <div>
                    <span class="text-sm font-bold tracking-wider uppercase text-gray-500 mb-1 block">Jendela Informasi</span>
                    <h2 id="news-section-title" class="text-3xl lg:text-4xl font-extrabold text-gradient">Berita Terkini</h2>
                </div>
                <div class="flex gap-3">
                    <button id="newsPrevBtn" class="nav-button" aria-label="Previous">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" /></svg>
                    </button> 
                    <button id="newsNextBtn" class="nav-button" aria-label="Next">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" /></svg>
                    </button>
                </div>
            </div>
            <div class="sm:hidden text-center mb-6">
                <span class="text-xs font-bold tracking-wider uppercase text-gray-500 mb-2 block">Jendela Informasi</span>
                <h2 id="news-section-title-mobile" class="text-2xl font-extrabold text-gradient mb-6">Berita Terkini</h2>
                <div class="flex justify-center gap-4">
                    <button id="newsPrevBtnMobile" class="nav-button" aria-label="Previous">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" /></svg>
                    </button> 
                    <button id="newsNextBtnMobile" class="nav-button" aria-label="Next">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" /></svg>
                    </button>
                </div>
            </div>
        </div>

        <div class="carousel-container overflow-hidden mb-10 pb-4" id="newsCarouselContainer" data-aos="fade-up" data-aos-delay="100">
            <div class="carousel-track" id="newsCarouselTrack">
                <?php
                $args = array(
                    'post_type'      => 'post',
                    'posts_per_page' => 10,
                    'orderby'        => 'date', 
                    'order'          => 'DESC',
                    'post_status'    => 'publish',
                    'category_name'  => 'berita',
                    'date_query'     => array(
                        array('before' => 'now'),
                    ),
                );

                $query_berita = new WP_Query($args);

                if ( $query_berita->have_posts() ) : 
                    while ( $query_berita->have_posts() ) : $query_berita->the_post(); 
                        
                        $title     = get_the_title();
                        $permalink = get_permalink();
                        $deskripsi = get_the_excerpt(); 
                        $image_url = has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'large') : 'https://placehold.jp/800x600.png?text=Berita';
                ?>

                        <div class="news-card bg-white rounded-2xl overflow-hidden group">
                            <div class="card-image-wrapper">
                                <img src="<?php echo esc_url($image_url); ?>" 
                                     alt="<?php echo esc_attr($title); ?>" 
                                     class="card-image" loading="lazy" referrerpolicy="no-referrer">
                                
                                <div class="absolute top-4 left-4 z-10 bg-white/90 backdrop-blur text-xs font-bold px-3 py-1 rounded-full text-[var(--primary)] shadow-sm">
                                    Berita
                                </div>
                                
                                <div class="overlay">
                                    <a href="<?php echo esc_url($permalink); ?>" 
                                       class="text-white font-bold text-sm tracking-wide px-6 lg:px-8 py-3 border-2 border-white/80 rounded-full hover:bg-white hover:text-[var(--primary)] transition-all"> 
                                       Baca Selengkapnya 
                                    </a>
                                </div>
                            </div>
                            
                            <div class="p-5 lg:p-6">
                                <div class="flex items-center text-xs font-medium text-gray-500 mb-3 gap-2">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    <?php echo get_the_date('d M Y'); ?>
                                </div>
                                <h3 class="font-extrabold text-lg lg:text-xl mb-3 text-gray-900 leading-snug group-hover:text-[var(--primary)] transition-colors">
                                    <a href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($title); ?></a>
                                </h3>
                                <p class="line-clamp-3 text-sm text-gray-600 leading-relaxed mb-0 lg:mb-4">
                                    <?php echo wp_trim_words($deskripsi, 15, '...'); ?>
                                </p>
                            </div>
                        </div>

                <?php 
                    endwhile;
                    wp_reset_postdata(); 
                else : 
                ?>
                    <div class="w-full text-center p-10 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                        <p class="text-gray-500">Belum ada berita terbaru.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="text-center" data-aos="fade-up" data-aos-delay="150">
            <a href="<?php echo home_url('/berita/'); ?>" class="view-all-button">
                Lihat Semua Berita
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
            </a>
        </div>
        
    </div>
</section>

<!-- Section Policy Brief -->
<section id="policy-brief-section" class="w-full py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8 lg:mb-10" data-aos="fade-up">
            <div class="hidden sm:flex justify-between items-end mb-6">
                <div>
                    <span class="text-sm font-bold tracking-wider uppercase text-gray-500 mb-1 block">Analisis & Riset</span>
                    <h2 class="text-3xl lg:text-4xl font-extrabold text-gradient">Policy Brief Terkini</h2>
                </div>
                <div class="flex gap-3">
                    <button id="policyPrevBtn" class="nav-button" aria-label="Previous">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" /></svg>
                    </button> 
                    <button id="policyNextBtn" class="nav-button" aria-label="Next">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" /></svg>
                    </button>
                </div>
            </div>
            <div class="sm:hidden text-center mb-6">
                <span class="text-xs font-bold tracking-wider uppercase text-gray-500 mb-2 block">Analisis & Riset</span>
                <h2 class="text-2xl font-extrabold text-gradient mb-6">Policy Brief</h2>
                <div class="flex justify-center gap-4">
                    <button id="policyPrevBtnMobile" class="nav-button" aria-label="Previous">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" /></svg>
                    </button> 
                    <button id="policyNextBtnMobile" class="nav-button" aria-label="Next">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" /></svg>
                    </button>
                </div>
            </div>
        </div>

        <div class="carousel-container overflow-hidden mb-10 pb-4" id="policyCarouselContainer" data-aos="fade-up" data-aos-delay="100">
            <div class="carousel-track" id="policyCarouselTrack">
                <?php
                $args = array(
                    'post_type'      => 'post',
                    'posts_per_page' => 10,
                    'orderby'        => 'date', 
                    'order'          => 'DESC',
                    'post_status'    => 'publish',
                    'category_name'  => 'policy-brief', // PERBAIKAN: sebelumnya 'policy brief' (spasi) tidak pernah cocok dengan slug asli kategori ('policy-brief'), sehingga section ini selalu kosong.
                    'date_query'     => array( array('before' => 'now') ),
                );

                $query_policy = new WP_Query($args);

                if ( $query_policy->have_posts() ) : 
                    while ( $query_policy->have_posts() ) : $query_policy->the_post(); 
                        
                        $title     = get_the_title();
                        $permalink = get_permalink();
                        $deskripsi = get_the_excerpt(); 
                        $image_url = has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'large') : 'https://placehold.jp/800x600.png?text=Policy+Brief';
                ?>

                        <div class="news-card bg-white rounded-2xl overflow-hidden group">
                            <div class="card-image-wrapper">
                                <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title); ?>" class="card-image" loading="lazy" referrerpolicy="no-referrer">
                                <div class="absolute top-4 left-4 z-10 bg-gray-900/80 backdrop-blur text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm">
                                    Policy Brief
                                </div>
                                <div class="overlay">
                                    <a href="<?php echo esc_url($permalink); ?>" class="text-white font-bold text-sm tracking-wide px-6 lg:px-8 py-3 border-2 border-white/80 rounded-full hover:bg-white hover:text-[var(--primary)] transition-all"> 
                                       Baca Selengkapnya 
                                    </a>
                                </div>
                            </div>
                            
                            <div class="p-5 lg:p-6">
                                <div class="flex items-center text-xs font-medium text-gray-500 mb-3 gap-2">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    <?php echo get_the_date('d M Y'); ?>
                                </div>
                                <h3 class="font-extrabold text-lg lg:text-xl mb-3 text-gray-900 leading-snug group-hover:text-[var(--primary)] transition-colors">
                                    <a href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($title); ?></a>
                                </h3>
                                <p class="line-clamp-3 text-sm text-gray-600 leading-relaxed mb-0 lg:mb-4">
                                    <?php echo wp_trim_words($deskripsi, 15, '...'); ?>
                                </p>
                            </div>
                        </div>

                <?php 
                    endwhile;
                    wp_reset_postdata(); 
                else : 
                ?>
                    <div class="w-full text-center p-10 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                        <p class="text-gray-500">Belum ada policy brief terbaru.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="text-center" data-aos="fade-up" data-aos-delay="150">
            <a href="<?php echo home_url('/policy-brief/'); ?>" class="view-all-button">
                Lihat Semua Policy Brief
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
            </a>
        </div>
        
    </div>
</section>

<!-- Publikasi & Media -->
<section id="publikasi-terbaru" class="w-full bg-gray-50/60 border-t border-gray-200/70 py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-10 lg:gap-14 items-start">
            
            <!-- Kolom Kiri: Buku Terbaru -->
            <div class="flex flex-col h-full">
                <div class="flex items-end justify-between gap-4 mb-6 lg:mb-8 pb-4 border-b border-slate-200" data-aos="fade-up">
                    <div>
                        <span class="text-xs font-bold tracking-widest uppercase text-slate-500 mb-1.5 block">Karya &amp; Literasi</span>
                        <h2 class="text-2xl lg:text-4xl font-extrabold text-gradient">Buku Terbaru</h2>
                    </div>
                    <a href="<?php echo esc_url( home_url('/buku/') ); ?>" class="hidden sm:inline-flex items-center gap-1.5 text-sm font-bold text-[var(--primary)] hover:text-[#6d161f] transition-colors shrink-0">
                        <span>Semua Buku</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                    </a>
                </div>
                
                <div class="space-y-4 flex-grow" data-aos-group="fade-up" data-aos-cols="3">
                    <?php
                    $has_buku = false;
                    fetch_dynamic_posts('buku', 3, function($post_id) use (&$has_buku) {
                        $has_buku     = true;
                        $title        = get_the_title($post_id);
                        $penulis      = get_post_meta($post_id, 'nama_penulis', true) ?: get_field('penulis', $post_id);
                        $penerbit     = get_post_meta($post_id, 'penerbit', true);
                        $tahun_terbit = get_post_meta($post_id, 'tahun_terbit', true);
                        $tanggal      = $tahun_terbit ?: get_the_date('d M Y', $post_id);
                        $excerpt      = wp_trim_words(wp_strip_all_tags(get_the_excerpt($post_id)), 16, '...');
                        $permalink    = get_permalink($post_id);
                        $cover_url    = get_the_post_thumbnail_url($post_id, 'medium')
                            ?: ( function_exists('sosiologi_placeholder_image_data_uri') ? sosiologi_placeholder_image_data_uri('Buku') : '' );
                        ?>
                        <article class="publication-card p-4 sm:p-5 group">
                            <div class="flex items-start gap-4 sm:gap-5">
                                <a href="<?php echo esc_url($permalink); ?>" class="publication-thumb w-20 sm:w-24 aspect-[3/4] block" aria-label="<?php echo esc_attr($title); ?>">
                                    <?php if ($cover_url) : ?>
                                        <img src="<?php echo esc_url($cover_url); ?>" alt="<?php echo esc_attr($title); ?>" loading="lazy">
                                    <?php endif; ?>
                                </a>

                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2 mb-2">
                                        <?php if (!empty($penerbit)) : ?>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#8B1D2C]/10 text-[#8B1D2C]">
                                                <?php echo esc_html($penerbit); ?>
                                            </span>
                                        <?php endif; ?>
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200/70">
                                            <svg class="w-3 h-3 text-[#d9a504] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                            <?php echo esc_html($tanggal); ?>
                                        </span>
                                    </div>

                                    <h3 class="font-extrabold text-base sm:text-lg mb-1.5 text-slate-900 group-hover:text-[var(--primary)] transition-colors leading-snug line-clamp-2">
                                        <a href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($title); ?></a>
                                    </h3>

                                    <?php if (!empty($penulis)) : ?>
                                        <p class="text-xs sm:text-sm font-semibold text-slate-600 flex items-center gap-1.5 mb-1.5">
                                            <svg class="w-3.5 h-3.5 text-[var(--primary)] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                            <span class="truncate"><?php echo esc_html($penulis); ?></span>
                                        </p>
                                    <?php endif; ?>

                                    <?php if (!empty($excerpt)) : ?>
                                        <p class="text-xs sm:text-sm text-slate-500 leading-relaxed line-clamp-2 hidden sm:block"><?php echo esc_html($excerpt); ?></p>
                                    <?php endif; ?>

                                    <a href="<?php echo esc_url($permalink); ?>" class="card-cta-link">
                                        <span>Baca Buku</span>
                                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    <?php }); ?>
                    <?php if ( ! $has_buku ) : ?>
                        <div class="publication-empty-card">
                            <div class="w-12 h-12 rounded-2xl bg-[#8B1D2C]/10 text-[#8B1D2C] flex items-center justify-center mb-3">
                                <i class="fas fa-book-open text-lg"></i>
                            </div>
                            <h3 class="text-base font-bold text-slate-800 mb-1">Belum Ada Buku Terbaru</h3>
                            <p class="text-sm text-slate-500 max-w-xs">Koleksi buku dan karya literasi dosen Program Studi Sosiologi akan tampil di sini.</p>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="mt-6 text-center sm:hidden" data-aos="fade-up" data-aos-delay="150">
                    <a href="<?php echo esc_url( home_url('/buku/') ); ?>" class="text-[var(--primary)] font-bold inline-flex items-center gap-2 hover:text-red-800 transition-colors text-sm">
                        Lihat Semua Buku
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                    </a>
                </div>
            </div>

            <!-- Kolom Kanan: Sosiologi in Media -->
            <div class="flex flex-col h-full">
                <div class="flex items-end justify-between gap-4 mb-6 lg:mb-8 pb-4 border-b border-slate-200" data-aos="fade-up">
                    <div>
                        <span class="text-xs font-bold tracking-widest uppercase text-slate-500 mb-1.5 block">Publikasi Publik</span>
                        <h2 class="text-2xl lg:text-4xl font-extrabold text-gradient">Sosiologi in Media</h2>
                    </div>
                    <a href="<?php echo esc_url( home_url('/sosiologi-in-media/') ); ?>" class="hidden sm:inline-flex items-center gap-1.5 text-sm font-bold text-[var(--primary)] hover:text-[#6d161f] transition-colors shrink-0">
                        <span>Semua Liputan</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                    </a>
                </div>

                <div class="space-y-4 flex-grow" data-aos-group="fade-up" data-aos-cols="3">
                    <?php
                    $media_items = function_exists('sosiologi_get_media_items') ? sosiologi_get_media_items(3) : array();
                    if ( ! empty( $media_items ) ) :
                        foreach ( $media_items as $media_item ) :
                            $is_external = ( strpos( $media_item['link'], home_url() ) !== 0 );
                            ?>
                            <article class="publication-card p-4 sm:p-5 group">
                                <div class="flex items-start gap-4 sm:gap-5">
                                    <a href="<?php echo esc_url($media_item['link']); ?>" <?php echo $is_external ? 'target="_blank" rel="noopener noreferrer"' : ''; ?> class="publication-thumb w-20 h-20 sm:w-24 sm:h-24 block" aria-label="<?php echo esc_attr($media_item['title']); ?>">
                                        <img src="<?php echo esc_url($media_item['image']); ?>" alt="<?php echo esc_attr($media_item['title']); ?>" loading="lazy">
                                    </a>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2 mb-2">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#8B1D2C]/10 text-[#8B1D2C]">
                                                <?php echo esc_html($media_item['category']); ?>
                                            </span>
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200/70">
                                                <svg class="w-3 h-3 text-[#d9a504] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                                <?php echo esc_html( get_the_date('d M Y', $media_item['id']) ); ?>
                                            </span>
                                        </div>

                                        <h3 class="font-extrabold text-base sm:text-lg mb-1.5 text-slate-900 group-hover:text-[var(--primary)] transition-colors leading-snug line-clamp-2">
                                            <a href="<?php echo esc_url($media_item['link']); ?>" <?php echo $is_external ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html($media_item['title']); ?></a>
                                        </h3>

                                        <?php if (!empty($media_item['excerpt'])) : ?>
                                            <p class="text-xs sm:text-sm text-slate-500 leading-relaxed line-clamp-2 hidden sm:block"><?php echo esc_html($media_item['excerpt']); ?></p>
                                        <?php endif; ?>

                                        <a href="<?php echo esc_url($media_item['link']); ?>" <?php echo $is_external ? 'target="_blank" rel="noopener noreferrer"' : ''; ?> class="card-cta-link">
                                            <span>Baca Liputan</span>
                                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <div class="publication-empty-card">
                            <div class="w-12 h-12 rounded-2xl bg-[#8B1D2C]/10 text-[#8B1D2C] flex items-center justify-center mb-3">
                                <i class="fas fa-newspaper text-lg"></i>
                            </div>
                            <h3 class="text-base font-bold text-slate-800 mb-1">Belum Ada Liputan Media</h3>
                            <p class="text-sm text-slate-500 max-w-xs mb-4">Liputan dan opini sivitas akademika Sosiologi di media massa akan tampil di sini.</p>
                            <a href="<?php echo esc_url( home_url('/sosiologi-in-media/') ); ?>" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#8B1D2C] bg-[#8B1D2C]/5 hover:bg-[#8B1D2C]/10 px-4 py-2 rounded-full transition-colors">
                                <span>Kunjungi Halaman Media</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="mt-6 text-center sm:hidden" data-aos="fade-up" data-aos-delay="150">
                    <a href="<?php echo esc_url( home_url('/sosiologi-in-media/') ); ?>" class="text-[var(--primary)] font-bold inline-flex items-center gap-2 hover:text-red-800 transition-colors text-sm">
                        Lihat Semua Post
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
                    </a>
                </div>
            </div>
            
        </div>
    </div>
</section>

<!-- Script Carousel -->
<script>
    function initAllCarousels() {
        const containers = document.querySelectorAll('.carousel-container');

        containers.forEach((container) => {
            const track = container.querySelector('.carousel-track');
            const section = container.closest('section');
            
            // Perbarui pencarian tombol dengan scope di dalam section
            const prevBtns = section.querySelectorAll('.nav-button[aria-label="Previous"]');
            const nextBtns = section.querySelectorAll('.nav-button[aria-label="Next"]');

            let currentIndex = 0;
            let autoPlayInterval;
            let isDragging = false;
            let startPos = 0;

            function getCardsPerView() {
                if (window.innerWidth >= 1024) return 3;
                if (window.innerWidth >= 640) return 2;
                return 1;
            }

            function updateCarousel() {
                if(!track.firstElementChild) return;
                
                const cardsPerView = getCardsPerView();
                const totalCards = track.children.length;
                const maxIndex = Math.max(0, totalCards - cardsPerView);
                
                currentIndex = Math.max(0, Math.min(currentIndex, maxIndex));
                
                const cardWidth = track.firstElementChild.offsetWidth || 0;
                // Gap harus sama dengan deklarasi CSS (1.5rem = 24px di desktop, 1rem = 16px di HP)
                const gap = window.innerWidth < 640 ? 16 : 24; 
                const translateX = -(currentIndex * (cardWidth + gap));
                
                track.style.transform = `translateX(${translateX}px)`;
                
                prevBtns.forEach(btn => btn.disabled = currentIndex === 0);
                nextBtns.forEach(btn => btn.disabled = currentIndex >= maxIndex);
            }

            function nextSlide() {
                const totalCards = track.children.length;
                const maxIndex = Math.max(0, totalCards - getCardsPerView());
                currentIndex = (currentIndex < maxIndex) ? currentIndex + 1 : 0;
                updateCarousel();
            }

            function prevSlide() {
                if (currentIndex > 0) {
                    currentIndex--;
                    updateCarousel();
                }
            }

            nextBtns.forEach(btn => btn.addEventListener('click', () => { nextSlide(); stopAutoPlay(); }));
            prevBtns.forEach(btn => btn.addEventListener('click', () => { prevSlide(); stopAutoPlay(); }));

            const startAutoPlay = () => { autoPlayInterval = setInterval(nextSlide, 7000); };
            const stopAutoPlay = () => clearInterval(autoPlayInterval);

            container.addEventListener('mouseenter', stopAutoPlay);
            container.addEventListener('mouseleave', startAutoPlay);

            container.addEventListener('mousedown', (e) => {
                isDragging = true;
                startPos = e.pageX;
                stopAutoPlay();
                container.style.cursor = 'grabbing';
            });

            window.addEventListener('mouseup', () => {
                isDragging = false;
                container.style.cursor = 'grab';
                startAutoPlay();
            });

            container.addEventListener('mousemove', (e) => {
                if (!isDragging) return;
                const diff = e.pageX - startPos;
                if (Math.abs(diff) > 50) {
                    diff > 0 ? prevSlide() : nextSlide();
                    isDragging = false;
                }
            });

            // PERBAIKAN: sebelumnya carousel berita & policy brief cuma bisa digeser
            // pakai mouse drag (mousedown/mousemove), sehingga di HP/tablet (tidak ada
            // mouse) pengunjung cuma bisa pindah slide lewat tombol panah, tidak bisa
            // swipe jari langsung di kartunya. Ditambahkan dukungan touch di bawah ini.
            let touchStartX = 0;
            container.addEventListener('touchstart', (e) => {
                touchStartX = e.touches[0].clientX;
                stopAutoPlay();
            }, { passive: true });

            container.addEventListener('touchend', (e) => {
                const diff = e.changedTouches[0].clientX - touchStartX;
                if (Math.abs(diff) > 40) {
                    diff > 0 ? prevSlide() : nextSlide();
                }
                startAutoPlay();
            });

            window.addEventListener('resize', updateCarousel);
            
            setTimeout(updateCarousel, 150);
            startAutoPlay();
        });
    }

    document.addEventListener('DOMContentLoaded', initAllCarousels);

    // Hero Carousel (video + foto-foto slider) - vanilla JS, tanpa dependensi library luar
    function initHeroCarousel() {
        const track = document.getElementById('heroCarouselTrack');
        const dotsContainer = document.getElementById('heroCarouselDots');
        if (!track) return;

        const slides = Array.from(track.children);
        const total = slides.length;
        const viewport = track.closest('.hero-carousel-viewport');
        const prevBtn = document.querySelector('.hero-carousel-prev');
        const nextBtn = document.querySelector('.hero-carousel-next');

        if (total === 0) return;

        // Kalau cuma ada 1 slide (misal cuma video, atau cuma 1 foto), sembunyikan
        // kontrol navigasi karena tidak ada slide lain untuk digeser.
        if (total <= 1) {
            if (prevBtn) prevBtn.style.display = 'none';
            if (nextBtn) nextBtn.style.display = 'none';
            return;
        }

        let currentIndex = 0;
        let autoPlayInterval;

        // Buat titik-titik pagination sesuai jumlah slide
        slides.forEach((_, i) => {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'hero-dot' + (i === 0 ? ' active' : '');
            dot.setAttribute('aria-label', `Ke slide ${i + 1}`);
            dot.addEventListener('click', () => goToSlide(i));
            dotsContainer.appendChild(dot);
        });
        const dots = Array.from(dotsContainer.children);

        function updateCarousel() {
            track.style.transform = `translateX(-${currentIndex * 100}%)`;
            dots.forEach((dot, i) => dot.classList.toggle('active', i === currentIndex));
        }

        function goToSlide(index) {
            currentIndex = (index + total) % total;
            updateCarousel();
        }

        function nextSlide() {
            goToSlide(currentIndex + 1);
        }

        function prevSlide() {
            goToSlide(currentIndex - 1);
        }

        if (nextBtn) nextBtn.addEventListener('click', () => { nextSlide(); restartAutoPlay(); });
        if (prevBtn) prevBtn.addEventListener('click', () => { prevSlide(); restartAutoPlay(); });

        function startAutoPlay() { autoPlayInterval = setInterval(nextSlide, 6000); }
        function stopAutoPlay() { clearInterval(autoPlayInterval); }
        function restartAutoPlay() { stopAutoPlay(); startAutoPlay(); }

        if (viewport) {
            viewport.addEventListener('mouseenter', stopAutoPlay);
            viewport.addEventListener('mouseleave', startAutoPlay);

            // Swipe untuk layar sentuh
            let touchStartX = 0;
            viewport.addEventListener('touchstart', (e) => {
                touchStartX = e.touches[0].clientX;
                stopAutoPlay();
            }, { passive: true });
            viewport.addEventListener('touchend', (e) => {
                const diff = e.changedTouches[0].clientX - touchStartX;
                if (Math.abs(diff) > 50) {
                    diff > 0 ? prevSlide() : nextSlide();
                }
                startAutoPlay();
            });
        }

        updateCarousel();
        startAutoPlay();
    }

    document.addEventListener('DOMContentLoaded', initHeroCarousel);

    // Toggle suara video hero
    document.addEventListener('DOMContentLoaded', function () {
        const video   = document.getElementById('hero-bg-video');
        const btn     = document.getElementById('hero-video-mute-btn');
        const iconOff = document.getElementById('hero-mute-icon-off');
        const iconOn  = document.getElementById('hero-mute-icon-on');
        if (!video || !btn) return;

        btn.addEventListener('click', function () {
            video.muted = !video.muted;
            iconOff.classList.toggle('hidden', !video.muted);
            iconOn.classList.toggle('hidden', video.muted);
            btn.setAttribute('aria-label', video.muted ? 'Aktifkan suara' : 'Matikan suara');
        });
    });
</script>

<?php get_footer(); ?>