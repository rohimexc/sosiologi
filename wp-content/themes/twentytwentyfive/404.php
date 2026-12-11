<?php
/**
 * 404 Template - Halaman Tidak Ditemukan
 */
?>
<?php
$sp_footer = function_exists('sosiologi_get_footer_settings') ? sosiologi_get_footer_settings() : array();
$sp_site   = function_exists('sosiologi_get_site_settings') ? sosiologi_get_site_settings() : array();
$site_lbl  = ! empty($sp_site['site_name']) ? $sp_site['site_name'] : 'Sosiologi FISIP UNTAD';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Tidak Ditemukan - <?php echo esc_html($site_lbl); ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<a href="<?php echo esc_url(home_url('/')); ?>" class="fixed top-4 left-4 sm:top-6 sm:left-6 z-30 inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white border border-white/30 text-sm font-bold backdrop-blur-md transition">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    <span><?php echo esc_html($site_lbl); ?></span>
</a>

<section class="ui-hero ui-hero--overlap text-center">
    <div class="ui-hero-pattern"></div>
    <div class="ui-hero-ornament" style="top: -70px; right: -70px;"></div>
    <div class="relative z-10 max-w-2xl mx-auto px-5 pt-8" data-aos="fade-down" data-aos-duration="600">
        <p class="font-heading font-bold text-white leading-none mb-2" style="font-size: clamp(4.5rem, 13vw, 7.5rem); text-shadow: 0 8px 30px rgba(0,0,0,0.25);">
            4<span style="color: var(--color-accent);">0</span>4
        </p>
        <h1 class="text-white text-2xl sm:text-3xl mb-3">Halaman Tidak Ditemukan</h1>
        <p class="text-white/85 text-base max-w-lg mx-auto">Maaf, halaman yang Anda cari tidak tersedia, telah dipindahkan, atau tautannya sudah tidak berlaku.</p>
    </div>
</section>

<main class="max-w-2xl mx-auto px-4 sm:px-6 pb-16 -mt-20 relative z-20">
    <div class="ui-surface-card">
        <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="flex flex-col sm:flex-row gap-3 mb-6">
            <input type="search" name="s" class="ui-input flex-1" placeholder="Cari informasi, berita, atau halaman..." aria-label="Cari" value="<?php echo esc_attr(get_search_query()); ?>">
            <button type="submit" class="ui-btn ui-btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <span>Cari</span>
            </button>
        </form>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-8">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="ui-btn ui-btn-primary">Kembali ke Beranda</a>
            <a href="<?php echo esc_url(home_url('/berita/')); ?>" class="ui-btn ui-btn-outline">Lihat Berita</a>
        </div>

        <p class="text-xs font-bold uppercase tracking-wider text-slate-400 text-center mb-4">Mungkin Anda Mencari</p>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5" data-aos-group="fade-up" data-aos-cols="3">
            <?php
            $quick_links = array(
                'Sejarah' => '/sejarah/',
                'Kurikulum' => '/kurikulum/',
                'Penelitian' => '/penelitian/',
                'Publikasi' => '/publikasi/',
                'Kalender Akademik' => '/kalender-akademik/',
                'Kontak' => '/kontak/',
            );
            foreach ($quick_links as $label => $path) : ?>
                <a href="<?php echo esc_url(home_url($path)); ?>" class="flex items-center justify-center text-center px-3 py-2.5 rounded-xl bg-[#8B1D2C]/5 hover:bg-[#8B1D2C]/10 text-slate-800 hover:text-[#8B1D2C] text-sm font-semibold transition">
                    <?php echo esc_html($label); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<?php wp_footer(); ?>
</body>
</html>