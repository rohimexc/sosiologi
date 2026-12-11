<?php
/**
 * Template Name: FasilitasTemplate
 */
get_header();

$fas = function_exists('sosiologi_get_page_content') ? sosiologi_get_page_content('fasilitas') : array();
$slides = ! empty($fas['slides']) && is_array($fas['slides']) ? $fas['slides'] : array();
$fas_badge = ! empty($fas['badge']) ? $fas['badge'] : 'Tentang Fasilitas';
$fas_title = ! empty($fas['title']) ? $fas['title'] : 'Lab Sumber Belajar Sosiologi';
$fas_sub   = ! empty($fas['subtitle']) ? $fas['subtitle'] : 'Pusat Pembelajaran dan Riset Sosiologi Modern';
$fas_paras = ! empty($fas['paragraphs']) && is_array($fas['paragraphs']) ? $fas['paragraphs'] : array();
?>

<main class="ui-container">
    <article class="bg-white rounded-3xl overflow-hidden shadow-lg border border-slate-200" data-aos="fade-up" data-aos-duration="650">
        <!-- Gallery Carousel -->
        <div id="hs-carousel" class="relative" data-hs-carousel='{"loadingClasses": "opacity-0", "isAutoPlay": true, "speed": 4000, "isInfiniteLoop": true}'>
            <div class="hs-carousel relative w-full h-[300px] sm:h-[420px] lg:h-[520px] overflow-hidden bg-slate-900">
                <div class="hs-carousel-body flex flex-nowrap absolute inset-0 transition-transform duration-700 opacity-0">
                    <?php foreach ($slides as $i => $slide) : ?>
                        <div class="hs-carousel-slide">
                            <img src="<?php echo esc_url($slide['src']); ?>" alt="<?php echo esc_attr($slide['alt']); ?>" class="w-full h-full object-cover" loading="<?php echo $i === 0 ? 'eager' : 'lazy'; ?>" referrerpolicy="no-referrer">
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Thumbnails -->
                <div class="absolute bottom-3 inset-x-0 px-3 overflow-x-auto">
                    <div class="flex items-center justify-start sm:justify-center gap-2">
                        <?php foreach ($slides as $i => $slide) : ?>
                            <button type="button" data-slide-index="<?php echo $i; ?>" class="thumbnail-btn shrink-0 border-2 <?php echo $i === 0 ? 'border-[#F2B705]' : 'border-white/80'; ?> rounded-lg overflow-hidden w-20 h-14 sm:w-28 sm:h-20 shadow-md transition-transform hover:scale-105">
                                <img src="<?php echo esc_url($slide['thumb']); ?>" alt="Thumbnail <?php echo $i + 1; ?>" class="w-full h-full object-cover pointer-events-none" loading="lazy" referrerpolicy="no-referrer">
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <button type="button" aria-label="Slide sebelumnya" class="hs-carousel-prev absolute top-1/2 start-3 sm:start-5 -translate-y-1/2 size-10 sm:size-12 rounded-full bg-white/90 text-slate-800 shadow-lg hover:bg-white flex items-center justify-center transition">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button type="button" aria-label="Slide berikutnya" class="hs-carousel-next absolute top-1/2 end-3 sm:end-5 -translate-y-1/2 size-10 sm:size-12 rounded-full bg-white/90 text-slate-800 shadow-lg hover:bg-white flex items-center justify-center transition">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>

        <!-- Content Section -->
        <section class="p-6 sm:p-10 lg:p-12">
            <div class="pb-6 mb-6 border-b border-slate-200" data-aos="fade-up" data-aos-delay="100">
                <span class="ui-badge bg-[#8B1D2C]/10 text-[#8B1D2C] border border-[#F2B705] mb-4">
                    <i class="fas fa-book-reader"></i> <?php echo esc_html($fas_badge); ?>
                </span>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl mb-2"><?php echo esc_html($fas_title); ?></h2>
                <p class="text-base sm:text-lg text-slate-500 font-medium"><?php echo esc_html($fas_sub); ?></p>
            </div>

            <div class="space-y-4 text-slate-700 leading-relaxed max-w-4xl" data-aos="fade-up" data-aos-delay="150">
                <?php foreach ($fas_paras as $fp) : ?>
                    <p><?php echo esc_html($fp); ?></p>
                <?php endforeach; ?>
            </div>
        </section>
    </article>
</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const carousel = document.getElementById('hs-carousel');
    const thumbs = document.querySelectorAll('.thumbnail-btn');

    function setActiveThumb(idx) {
        thumbs.forEach((btn, i) => {
            btn.classList.toggle('border-[#F2B705]', i === idx);
            btn.classList.toggle('border-white/80', i !== idx);
        });
    }

    thumbs.forEach(btn => {
        btn.addEventListener('click', () => {
            const idx = Number(btn.dataset.slideIndex);
            const instance = window.HSCarousel && window.HSCarousel.getInstance(carousel);
            if (instance) instance.goTo(idx);
            setActiveThumb(idx);
        });
    });

    if (carousel) {
        carousel.addEventListener('slide.hs.carousel', (e) => setActiveThumb(e.detail.currentIndex));
    }
});
</script>

<?php get_footer(); ?>