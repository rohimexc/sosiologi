<!-- Footer -->
    <?php
    $sp_site    = function_exists('sosiologi_get_site_settings') ? sosiologi_get_site_settings() : array();
    $sp_footer  = function_exists('sosiologi_get_footer_settings') ? sosiologi_get_footer_settings() : array();
    $sp_contact = function_exists('sosiologi_get_contact_settings') ? sosiologi_get_contact_settings() : array();

    $f_logo_url    = ! empty($sp_site['logo_url']) ? $sp_site['logo_url'] : (get_template_directory_uri() . '/assets/images/logo.jpeg');
    $f_untad_url   = ! empty($sp_site['untad_logo_url']) ? $sp_site['untad_logo_url'] : (get_template_directory_uri() . '/assets/images/untad.png');
    $f_partner_url = ! empty($sp_site['partner_logo_url']) ? $sp_site['partner_logo_url'] : (get_template_directory_uri() . '/assets/images/kampusberdampak.png');
    $f_tagline     = ! empty($sp_footer['tagline']) ? $sp_footer['tagline'] : 'Membentuk sosiolog profesional yang kritis, inovatif, dan berwawasan global untuk menjawab tantangan sosial masa kini.';
    $f_quick_title = ! empty($sp_footer['quick_links_title']) ? $sp_footer['quick_links_title'] : 'Tautan Cepat';
    $f_quick_links = ! empty($sp_footer['quick_links']) && is_array($sp_footer['quick_links']) ? $sp_footer['quick_links'] : array();
    $f_address     = ! empty($sp_contact['address']) ? $sp_contact['address'] : 'Jl. Soekarno Hatta Km. 9, Palu, Sulawesi Tengah';
    $f_email       = ! empty($sp_contact['email']) ? $sp_contact['email'] : 'ppici.id@gmail.com';
    $f_wa_label    = ! empty($sp_contact['whatsapp_label']) ? $sp_contact['whatsapp_label'] : '+62 895-3294-10477';
    $f_wa_num      = ! empty($sp_contact['whatsapp_number']) ? $sp_contact['whatsapp_number'] : '62895329410477';
    $f_ig          = isset($sp_contact['instagram_url']) ? $sp_contact['instagram_url'] : '';
    $f_fb          = isset($sp_contact['facebook_url']) ? $sp_contact['facebook_url'] : '';
    $f_yt          = isset($sp_contact['youtube_url']) ? $sp_contact['youtube_url'] : '';
    $f_map_embed   = ! empty($sp_contact['map_embed_url']) ? $sp_contact['map_embed_url'] : '';
    $f_map_link    = ! empty($sp_contact['map_link_url']) ? $sp_contact['map_link_url'] : 'https://maps.google.com/?q=FISIP+UNTAD+Palu';
    ?>
    <footer class="site-footer pt-14 pb-8 mt-auto">
        <!-- Dekorasi Background -->
        <div class="absolute inset-0 overflow-hidden z-0 pointer-events-none opacity-20">
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-[#8B1D2C] rounded-full blur-3xl"></div>
            <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-blue-950 rounded-full blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-10 mb-10" data-aos-group="fade-up" data-aos-cols="3">
                <!-- Column 1: Logo, Description & Extra Logos -->
                <div class="lg:col-span-4 flex flex-col">
                    <div class="flex items-center gap-4 mb-4">
                        <img src="<?php echo esc_url($f_logo_url); ?>" alt="Logo Prodi Sosiologi" class="h-14 w-auto object-contain rounded-lg shadow-md" loading="lazy" referrerpolicy="no-referrer">
                    </div>
                    <p class="text-gray-300 text-sm leading-relaxed mb-6">
                        <?php echo esc_html($f_tagline); ?>
                    </p>

                    <?php if (! isset($sp_footer['show_partner_box']) || $sp_footer['show_partner_box']) : ?>
                        <!-- Logo Untad & Kampus Berdampak -->
                        <div class="flex items-center gap-5 bg-white/5 p-3.5 rounded-xl border border-white/10 w-fit transition-colors hover:bg-white/10">
                            <img src="<?php echo esc_url($f_untad_url); ?>" alt="Logo Universitas Tadulako" class="h-16 w-auto object-contain drop-shadow-md hover:scale-105 transition-transform duration-300" loading="lazy" referrerpolicy="no-referrer">
                            <div class="w-px h-8 bg-gray-600"></div>
                            <img src="<?php echo esc_url($f_partner_url); ?>" alt="Logo Kampus Berdampak" class="h-16 w-auto object-contain drop-shadow-md hover:scale-105 transition-transform duration-300" loading="lazy" referrerpolicy="no-referrer">
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Column 2: Tautan Cepat & Sosial Media -->
                <div class="lg:col-span-4 flex flex-col">
                    <h4 class="font-bold mb-5 text-base tracking-wide border-b border-[#F2B705]/40 pb-2 inline-block w-fit"><?php echo esc_html($f_quick_title); ?></h4>
                    <div class="grid grid-cols-2 gap-x-4 gap-y-2.5 text-sm text-gray-300 mb-6">
                        <?php foreach ($f_quick_links as $ql) :
                            $ql_url = function_exists('sosiologi_resolve_nav_url') ? sosiologi_resolve_nav_url($ql['url'] ?? '#') : home_url('/');
                        ?>
                            <a href="<?php echo esc_url($ql_url); ?>" class="inline-flex items-center gap-2 hover:text-[#F2B705] transition-colors group">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#F2B705]/70 group-hover:bg-[#F2B705] transition-colors"></span>
                                <span><?php echo esc_html($ql['label'] ?? ''); ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>

                    <h4 class="font-bold mb-3 text-xs uppercase tracking-wider text-gray-400">Ikuti Kami</h4>
                    <div class="flex items-center gap-3">
                        <?php if ($f_ig) : ?>
                            <a href="<?php echo esc_url($f_ig); ?>" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-gradient-to-br hover:from-purple-600 hover:to-pink-500 hover:text-white transition-all shadow-lg hover:-translate-y-1" aria-label="Instagram">
                                <i class="fab fa-instagram text-lg"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($f_fb) : ?>
                            <a href="<?php echo esc_url($f_fb); ?>" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-blue-600 hover:text-white transition-all shadow-lg hover:-translate-y-1" aria-label="Facebook">
                                <i class="fab fa-facebook-f text-lg"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($f_yt) : ?>
                            <a href="<?php echo esc_url($f_yt); ?>" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-red-600 hover:text-white transition-all shadow-lg hover:-translate-y-1" aria-label="YouTube">
                                <i class="fab fa-youtube text-lg"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Column 3: Kontak & Lokasi -->
                <div class="lg:col-span-4 flex flex-col">
                    <h4 class="font-bold mb-5 text-base tracking-wide border-b border-[#F2B705]/40 pb-2 inline-block w-fit">Kontak &amp; Lokasi</h4>
                    <ul class="space-y-3 text-sm text-gray-300 mb-5">
                        <li class="flex items-start gap-3 group">
                            <div class="mt-0.5 w-7 h-7 rounded-full bg-white/10 flex items-center justify-center group-hover:bg-[#8B1D2C] transition-colors shrink-0">
                                <i class="fas fa-map-marker-alt text-xs text-[#F2B705] group-hover:text-white transition-colors"></i>
                            </div>
                            <span class="leading-relaxed"><?php echo esc_html($f_address); ?></span>
                        </li>
                        <li class="flex items-center gap-3 group">
                            <div class="w-7 h-7 rounded-full bg-white/10 flex items-center justify-center group-hover:bg-green-600 transition-colors shrink-0">
                                <i class="fab fa-whatsapp text-xs text-green-400 group-hover:text-white transition-colors"></i>
                            </div>
                            <a href="<?php echo esc_url('https://wa.me/' . $f_wa_num); ?>" target="_blank" rel="noopener noreferrer" class="hover:text-white transition"><?php echo esc_html($f_wa_label); ?></a>
                        </li>
                        <li class="flex items-center gap-3 group">
                            <div class="w-7 h-7 rounded-full bg-white/10 flex items-center justify-center group-hover:bg-blue-600 transition-colors shrink-0">
                                <i class="fas fa-envelope text-xs text-blue-400 group-hover:text-white transition-colors"></i>
                            </div>
                            <a href="<?php echo esc_url('mailto:' . $f_email); ?>" class="hover:text-white transition"><?php echo esc_html($f_email); ?></a>
                        </li>
                    </ul>

                    <?php if ((! isset($sp_footer['show_map']) || $sp_footer['show_map']) && $f_map_embed) : ?>
                        <!-- Google Maps Asli -->
                        <div class="footer-map-card h-40 sm:h-44 relative group">
                            <iframe
                                src="<?php echo esc_url($f_map_embed); ?>"
                                allowfullscreen
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                class="footer-map-iframe"
                                title="Peta Lokasi FISIP UNTAD"
                            ></iframe>
                            <button type="button" id="openMapModalBtn" class="absolute bottom-2.5 right-2.5 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-gray-900/85 hover:bg-[#8B1D2C] text-white text-[11px] font-semibold backdrop-blur-sm border border-white/15 shadow-lg transition-colors cursor-pointer" aria-label="Perbesar peta lokasi FISIP UNTAD">
                                <i class="fas fa-expand-alt text-[#F2B705]"></i>
                                <span>Perbesar Peta</span>
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (! isset($sp_footer['show_stats']) || $sp_footer['show_stats']) : ?>
                <!-- Horizontal Visitor Stats Bar -->
                <?php $sosiologi_stats = sosiologi_get_visitor_stats(); ?>
                <div class="border-t border-white/10 pt-8 mb-8">
                    <div class="flex items-center justify-between gap-4 mb-4">
                        <h4 class="font-bold text-xs uppercase tracking-wider text-gray-400 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#F2B705]"></span>
                            Statistik Pengunjung
                        </h4>
                    </div>
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4" data-aos-group="fade-up" data-aos-cols="4">
                        <div class="bg-white/5 border border-white/10 rounded-xl px-4 py-3.5 flex items-center gap-3.5 hover:bg-white/[0.08] transition-colors">
                            <div class="w-10 h-10 rounded-lg bg-[#8B1D2C]/25 border border-[#8B1D2C]/40 text-[#F2B705] flex items-center justify-center shrink-0">
                                <i class="fas fa-user text-sm"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[11px] uppercase tracking-wider text-gray-400 mb-0.5">Hari Ini</p>
                                <p class="text-lg sm:text-xl font-bold text-white leading-tight" id="statTodayVisitors"><?php echo esc_html(number_format_i18n($sosiologi_stats['today_visitors'])); ?></p>
                            </div>
                        </div>
                        <div class="bg-white/5 border border-white/10 rounded-xl px-4 py-3.5 flex items-center gap-3.5 hover:bg-white/[0.08] transition-colors">
                            <div class="w-10 h-10 rounded-lg bg-amber-500/15 border border-amber-400/30 text-[#F2B705] flex items-center justify-center shrink-0">
                                <i class="fas fa-eye text-sm"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[11px] uppercase tracking-wider text-gray-400 mb-0.5 truncate">Halaman (Hari Ini)</p>
                                <p class="text-lg sm:text-xl font-bold text-white leading-tight" id="statTodayPageviews"><?php echo esc_html(number_format_i18n($sosiologi_stats['today_pageviews'])); ?></p>
                            </div>
                        </div>
                        <div class="bg-white/5 border border-white/10 rounded-xl px-4 py-3.5 flex items-center gap-3.5 hover:bg-white/[0.08] transition-colors">
                            <div class="w-10 h-10 rounded-lg bg-emerald-500/15 border border-emerald-400/30 text-emerald-400 flex items-center justify-center shrink-0">
                                <i class="fas fa-users text-sm"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[11px] uppercase tracking-wider text-gray-400 mb-0.5 truncate">Total Pengunjung</p>
                                <p class="text-lg sm:text-xl font-bold text-white leading-tight" id="statTotalVisitors"><?php echo esc_html(number_format_i18n($sosiologi_stats['total_visitors'])); ?></p>
                            </div>
                        </div>
                        <div class="bg-white/5 border border-white/10 rounded-xl px-4 py-3.5 flex items-center gap-3.5 hover:bg-white/[0.08] transition-colors">
                            <div class="w-10 h-10 rounded-lg bg-sky-500/15 border border-sky-400/30 text-sky-400 flex items-center justify-center shrink-0">
                                <i class="fas fa-chart-line text-sm"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[11px] uppercase tracking-wider text-gray-400 mb-0.5 truncate">Total Halaman</p>
                                <p class="text-lg sm:text-xl font-bold text-white leading-tight" id="statTotalPageviews"><?php echo esc_html(number_format_i18n($sosiologi_stats['total_pageviews'])); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Copyright -->
            <div class="border-t border-white/10 pt-6 flex flex-col md:flex-row items-center justify-between gap-3 text-sm text-gray-400">
                <p>&copy; <?php echo esc_html(date('Y')); ?> <span class="text-white font-medium"><?php echo esc_html(! empty($sp_footer['copyright_text']) ? $sp_footer['copyright_text'] : 'Program Studi Sosiologi Universitas Tadulako'); ?></span>. All rights reserved.</p>
                <p class="text-xs text-gray-500"><?php echo esc_html(! empty($sp_footer['right_note']) ? $sp_footer['right_note'] : 'Fakultas Ilmu Sosial dan Ilmu Politik • Palu, Sulawesi Tengah'); ?></p>
            </div>
        </div>
    </footer>

    <!-- Map Modal -->
    <div id="mapModal" class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm z-[9999] flex items-center justify-center p-4 opacity-0 transition-opacity duration-300">
        <div class="bg-white rounded-2xl w-full max-w-4xl max-h-[90vh] overflow-hidden shadow-2xl transform scale-95 transition-transform duration-300" id="mapModalContent">
            <div class="bg-gradient-to-r from-[#8B1D2C] to-[#6D161F] px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/15 rounded-lg flex items-center justify-center">
                        <i class="fas fa-map-marker-alt text-[#F2B705]"></i>
                    </div>
                    <div>
                        <h3 class="text-white font-bold text-lg font-body"><?php echo esc_html(! empty($sp_footer['map_modal_title']) ? $sp_footer['map_modal_title'] : 'Lokasi Prodi Sosiologi'); ?></h3>
                        <p class="text-white/80 text-sm"><?php echo esc_html(! empty($sp_footer['map_modal_subtitle']) ? $sp_footer['map_modal_subtitle'] : 'Universitas Tadulako, Palu'); ?></p>
                    </div>
                </div>
                <button type="button" id="closeMapModal" class="w-10 h-10 bg-white/10 hover:bg-white/20 rounded-lg flex items-center justify-center transition-colors group" aria-label="Tutup modal">
                    <i class="fas fa-times text-white text-xl group-hover:rotate-90 transition-transform"></i>
                </button>
            </div>
            <div class="p-6">
                <div class="aspect-video w-full rounded-xl overflow-hidden shadow-lg mb-6 border border-slate-200">
                    <?php if ($f_map_embed) : ?>
                        <iframe src="<?php echo esc_url($f_map_embed); ?>" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="footer-map-iframe" title="Peta Lokasi FISIP UNTAD"></iframe>
                    <?php endif; ?>
                </div>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="<?php echo esc_url($f_map_link); ?>" target="_blank" rel="noopener noreferrer" class="ui-btn ui-btn-primary flex-1">
                        <i class="fas fa-directions"></i> <span>Buka di Google Maps</span>
                    </a>
                    <button type="button" id="closeMapModalBtn" class="ui-btn ui-btn-outline flex-1">Tutup Jendela</button>
                </div>
            </div>
        </div>
    </div>

    <?php if (! isset($sp_footer['show_whatsapp_btn']) || $sp_footer['show_whatsapp_btn']) : ?>
        <!-- Floating Buttons -->
        <a href="<?php echo esc_url('https://wa.me/' . $f_wa_num); ?>" target="_blank" rel="noopener noreferrer" class="floating-whatsapp-btn" aria-label="Chat WhatsApp">
            <i class="fab fa-whatsapp text-3xl"></i>
        </a>
    <?php endif; ?>

    <button type="button" id="scrollTopBtn" aria-label="Kembali ke atas" class="floating-scroll-top-btn opacity-0 pointer-events-none translate-y-4 group">
        <svg class="absolute inset-0 w-full h-full transform -rotate-90" viewBox="0 0 56 56">
            <defs>
                <linearGradient id="scrollTopGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#8B1D2C"></stop>
                    <stop offset="100%" stop-color="#F2B705"></stop>
                </linearGradient>
            </defs>
            <circle cx="28" cy="28" r="24" fill="none" stroke="rgba(255,255,255,0.12)" stroke-width="2.5"></circle>
            <circle id="scrollTopProgress" cx="28" cy="28" r="24" fill="none" stroke="url(#scrollTopGradient)" stroke-width="2.5" stroke-linecap="round" class="transition-all duration-200 ease-out"></circle>
        </svg>
        <span class="relative z-10 text-lg group-hover:-translate-y-1 transition-transform duration-300">
            <i class="fas fa-arrow-up"></i>
        </span>
    </button>
</div><!-- Penutup .main-wrapper dari header.php -->

<?php wp_footer(); ?>
<script>
// Modal Logic
const mapModal = document.getElementById('mapModal');
const mapModalContent = document.getElementById('mapModalContent');
const openMapModalBtn = document.getElementById('openMapModalBtn');
const closeMapModal = document.getElementById('closeMapModal');
const closeMapModalBtn = document.getElementById('closeMapModalBtn');

function openMapModal() {
    if (!mapModal) return;
    mapModal.classList.remove('hidden');
    setTimeout(() => {
        mapModal.classList.remove('opacity-0');
        mapModalContent.classList.remove('scale-95');
    }, 10);
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    if (!mapModal) return;
    mapModal.classList.add('opacity-0');
    mapModalContent.classList.add('scale-95');
    setTimeout(() => {
        mapModal.classList.add('hidden');
        document.body.style.overflow = '';
    }, 300);
}

if (openMapModalBtn) {
    openMapModalBtn.addEventListener('click', openMapModal);
}
if (closeMapModal) closeMapModal.addEventListener('click', closeModal);
if (closeMapModalBtn) closeMapModalBtn.addEventListener('click', closeModal);
if (mapModal) {
    mapModal.addEventListener('click', (e) => {
        if (e.target === mapModal) closeModal();
    });
}
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && mapModal && !mapModal.classList.contains('hidden')) {
        closeModal();
    }
});

// Scroll to top button logic
const scrollTopBtn = document.getElementById('scrollTopBtn');
const scrollTopProgress = document.getElementById('scrollTopProgress');
const RING_CIRCUMFERENCE = 2 * Math.PI * 24;

if (scrollTopProgress) {
    scrollTopProgress.style.strokeDasharray = `${RING_CIRCUMFERENCE} ${RING_CIRCUMFERENCE}`;
    scrollTopProgress.style.strokeDashoffset = RING_CIRCUMFERENCE;
}

function updateScrollTopButton() {
    if (!scrollTopBtn) return;
    const scrollTop = window.scrollY || document.documentElement.scrollTop;
    const docHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
    const scrollPercent = docHeight > 0 ? Math.min(scrollTop / docHeight, 1) : 0;

    if (scrollTopProgress) {
        scrollTopProgress.style.strokeDashoffset = RING_CIRCUMFERENCE - (scrollPercent * RING_CIRCUMFERENCE);
    }

    if (scrollTop > 300) {
        scrollTopBtn.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-4');
        scrollTopBtn.classList.add('opacity-100', 'translate-y-0');
    } else {
        scrollTopBtn.classList.add('opacity-0', 'pointer-events-none', 'translate-y-4');
        scrollTopBtn.classList.remove('opacity-100', 'translate-y-0');
    }
}

if (scrollTopBtn) {
    window.addEventListener('scroll', updateScrollTopButton, { passive: true });
    window.addEventListener('resize', updateScrollTopButton, { passive: true });
    window.addEventListener('load', updateScrollTopButton);
    scrollTopBtn.addEventListener('click', (e) => {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

// Menu Dropdown & Navbar Logic
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenuContent = document.getElementById('mobileMenuContent');
    const mainNavbar = document.getElementById('mainNavbar');

    if (mobileMenuBtn && mobileMenuContent) {
        mobileMenuBtn.addEventListener('click', function() {
            this.classList.toggle('active');
            mobileMenuContent.classList.toggle('active');
            this.setAttribute('aria-expanded', this.classList.contains('active'));
        });
    }

    if (mainNavbar) {
        const updateNavbarGlass = () => {
            mainNavbar.classList.toggle('scroll-shadow', window.scrollY > 50);
        };
        updateNavbarGlass();
        window.addEventListener('scroll', updateNavbarGlass, { passive: true });
    }

    const accordionBtns = document.querySelectorAll('.mobile-accordion-btn');
    accordionBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const targetContent = document.getElementById('accordion-' + this.getAttribute('data-accordion'));
            const isActive = this.classList.contains('active');

            accordionBtns.forEach(otherBtn => otherBtn.classList.remove('active'));
            document.querySelectorAll('.accordion-content').forEach(otherContent => otherContent.classList.remove('active'));

            if (!isActive && targetContent) {
                this.classList.add('active');
                targetContent.classList.add('active');
            }
        });
    });

    const dropdownContainers = document.querySelectorAll('.nav-dropdown-container');
    dropdownContainers.forEach(container => {
        const trigger = container.querySelector('.nav-item');
        if (!trigger) return;

        trigger.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const isOpen = container.classList.contains('dropdown-open');
            dropdownContainers.forEach(other => {
                if (other !== container) other.classList.remove('dropdown-open');
            });
            container.classList.toggle('dropdown-open', !isOpen);
        });
    });

    document.addEventListener('click', function(e) {
        if (!e.target.closest('.nav-dropdown-container')) {
            dropdownContainers.forEach(container => container.classList.remove('dropdown-open'));
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            dropdownContainers.forEach(container => container.classList.remove('dropdown-open'));
        }
    });

    if (window.HSStaticMethods) {
        window.HSStaticMethods.autoInit();
    }
});
</script>
</body>
</html>