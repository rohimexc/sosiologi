<?php

/**
 * Template Name: LabMediaPembelajaranTemplate
 */

get_header(); ?>

<style>
        :root {
            --bg-primary: #F5F5F5;
            --color-primary: #8B1D2C;
            --color-accent: #F2B705;
            --text-dark: #1f2937;
            --text-muted: #6b7280;
            --surface-white: #ffffff;
        }

        .lab-main-wrapper {
            width: 100%;
            max-width: 1280px;
            margin: 0 auto;
            padding: 3rem 1.25rem 4rem;
        }
        
        .lab-main-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(139, 29, 44, 0.15);
            margin-bottom: 4rem;
            border: 2px solid rgba(139, 29, 44, 0.08);
        }
        
        .gallery-section {
            position: relative;
        }
        
        .content-section {
            padding: 3rem 2.5rem;
        }
        
        .content-header {
            margin-bottom: 2.5rem;
            padding-bottom: 2rem;
            border-bottom: 2px solid rgba(139, 29, 44, 0.1);
        }
        
        .content-label {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: linear-gradient(135deg, rgba(139, 29, 44, 0.08) 0%, rgba(242, 183, 5, 0.08) 100%);
            border: 1px solid var(--color-accent);
            border-radius: 50px;
            font-size: 0.8125rem;
            font-weight: 700;
            color: var(--color-primary);
            margin-bottom: 1.25rem;
        }
        
        .content-label svg {
            width: 16px;
            height: 16px;
        }
        
        .content-title {
            font-size: 2.25rem;
            color: var(--color-primary);
            margin-bottom: 0.75rem;
            line-height: 1.2;
        }
        
        .content-subtitle {
            font-size: 1.125rem;
            color: var(--text-muted);
            font-weight: 500;
            font-family: 'Inter', sans-serif;
        }
        
        .content-body {
            font-size: 1.0625rem;
            color: var(--text-dark);
            line-height: 1.9;
            margin-bottom: 2.5rem;
            text-align: justify;
        }
        
        .content-body p {
            margin-bottom: 1.25rem;
        }
        
        .content-body p:last-child {
            margin-bottom: 0;
        }
        
        .features-section {
            margin-top: 3rem;
        }
        
        .features-title {
            font-size: 1.875rem;
            color: var(--color-primary);
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .features-title svg {
            width: 28px;
            height: 28px;
            color: var(--color-accent);
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
        }
        
        .feature-card {
            background: var(--bg-primary);
            padding: 1.75rem;
            border-radius: 16px;
            border: 2px solid transparent;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--color-primary) 0%, var(--color-accent) 100%);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s ease;
        }
        
        .feature-card:hover {
            background: white;
            border-color: var(--color-accent);
            transform: translateY(-6px);
        }
        
        .feature-card:hover::before {
            transform: scaleX(1);
        }
        
        .feature-icon {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, var(--color-primary) 0%, #6d161f 100%);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.25rem;
            transition: all 0.4s ease;
        }
        
        .feature-card:hover .feature-icon {
            background: linear-gradient(135deg, var(--color-accent) 0%, #ffd24d 100%);
            transform: scale(1.1) rotate(5deg);
        }
        
        .feature-icon svg {
            width: 28px;
            height: 28px;
            color: white;
        }
        
        .feature-title {
            font-size: 1.125rem;
            color: var(--color-primary);
            margin-bottom: 0.625rem;
            font-weight: 700;
        }
        
        .feature-description {
            font-size: 0.9375rem;
            color: var(--text-muted);
            line-height: 1.7;
        }
        
        .cta-section {
            background: linear-gradient(135deg, var(--color-primary) 0%, #6d161f 100%);
            border-radius: 24px;
            padding: 3rem 2.5rem;
            margin-top: 4rem;
            position: relative;
            overflow: hidden;
        }
        
        .cta-pattern {
            position: absolute;
            inset: 0;
            opacity: 0.08;
            background-image: 
                radial-gradient(circle at 30% 50%, rgba(242, 183, 5, 0.6) 0%, transparent 50%),
                radial-gradient(circle at 70% 50%, rgba(242, 183, 5, 0.6) 0%, transparent 50%);
        }
        
        .cta-content {
            position: relative;
            z-index: 10;
            text-align: center;
        }
        
        .cta-title {
            font-size: 2rem;
            color: white;
            margin-bottom: 1rem;
        }
        
        .cta-description {
            font-size: 1.0625rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 2rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .cta-button {
            display: inline-flex;
            align-items: center;
            gap: 0.625rem;
            padding: 1rem 2rem;
            font-size: 1rem;
            font-weight: 700;
            border-radius: 14px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .cta-button-primary {
            background: var(--color-accent);
            color: var(--color-primary);
        }
        
        .cta-button-primary:hover {
            background: #ffd24d;
            transform: translateY(-3px);
        }
        
        .cta-button-secondary {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }
        
        .cta-button-secondary:hover {
            background: rgba(255, 255, 255, 0.25);
            border-color: white;
        }
        
        .cta-button svg {
            width: 20px;
            height: 20px;
        }
        
        @media (max-width: 768px) {
            .lab-main-wrapper {
                padding: 2rem 1rem 3rem;
            }
            
            .content-section {
                padding: 2rem 1.5rem;
            }
        }
    </style>

   <?php
   $lab       = function_exists('sosiologi_get_page_content') ? sosiologi_get_page_content('lab_media_pembelajaran') : array();
   $l_badge   = ! empty($lab['badge']) ? $lab['badge'] : 'Tentang Fasilitas';
   $l_title   = ! empty($lab['title']) ? $lab['title'] : 'Lab Media Pembelajaran Sosiologi';
   $l_sub     = ! empty($lab['subtitle']) ? $lab['subtitle'] : 'Pusat Produksi dan Inovasi Media Pembelajaran Digital';
   $l_paras   = ! empty($lab['paragraphs']) && is_array($lab['paragraphs']) ? $lab['paragraphs'] : array();
   $l_slides  = ! empty($lab['slides']) && is_array($lab['slides']) ? $lab['slides'] : array();
   $l_feats   = ! empty($lab['features']) && is_array($lab['features']) ? $lab['features'] : array();
   $l_cta_t   = ! empty($lab['cta_title']) ? $lab['cta_title'] : 'Ingin Menggunakan Fasilitas Ini?';
   $l_cta_d   = ! empty($lab['cta_description']) ? $lab['cta_description'] : '';
   $lab_icons = array(
       '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />',
       '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4M5 11a7 7 0 1114 0v0" />',
       '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />',
       '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />',
       '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />',
       '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />',
   );
   ?>
   <main class="lab-main-wrapper">
    <article class="lab-main-card" data-aos="fade-up" data-aos-duration="650">
     <section class="gallery-section"><!-- Carousel -->
      <div id="hs-carousel" class="relative" data-hs-carousel="{&quot;loadingClasses&quot;: &quot;opacity-0&quot;, &quot;isAutoPlay&quot;: true, &quot;speed&quot;: 4000, &quot;isInfiniteLoop&quot;: true}">
       <div class="hs-carousel relative w-full min-h-[500px] overflow-hidden"><!-- Carousel Body -->
        <div class="hs-carousel-body flex flex-nowrap absolute top-0 bottom-0 start-0 transition-transform duration-700 opacity-0">
         <?php foreach ($l_slides as $s_i => $s_item) : ?>
          <div class="hs-carousel-slide">
           <div class="flex justify-center h-full"><img src="<?php echo esc_url($s_item['src'] ?? ''); ?>" alt="<?php echo esc_attr($s_item['alt'] ?? $l_title); ?>" class="w-full h-full object-cover" loading="<?php echo $s_i === 0 ? 'eager' : 'lazy'; ?>" referrerpolicy="no-referrer" onerror="this.style.background='linear-gradient(135deg, #8B1D2C 0%, #6d161f 100%)'; this.alt='Gambar tidak tersedia';"></div>
          </div>
         <?php endforeach; ?>
        </div><!-- End Carousel Body --> <!-- Thumbnails -->
        <div class="absolute bottom-3 start-0 w-full overflow-x-auto [&amp;::-webkit-scrollbar]:h-2 [&amp;::-webkit-scrollbar-thumb]:rounded-lg [&amp;::-webkit-scrollbar-track]:bg-gray-200 [&amp;::-webkit-scrollbar-thumb]:bg-gray-400">
         <div class="flex flex-row items-center gap-x-2 px-2">
          <?php foreach ($l_slides as $s_i => $s_item) : ?>
           <button type="button" onclick="goToSlide(<?php echo (int) $s_i; ?>)" class="thumbnail-btn shrink-0 border-2 border-white rounded-lg overflow-hidden cursor-pointer w-28 h-20 shadow-lg transition-all duration-300 hover:scale-105 hover:border-[var(--color-accent)]"> <img src="<?php echo esc_url($s_item['thumb'] ?? ($s_item['src'] ?? '')); ?>" alt="Thumbnail <?php echo (int) ($s_i + 1); ?>" class="w-full h-full object-cover pointer-events-none" loading="lazy" referrerpolicy="no-referrer"> </button>
          <?php endforeach; ?>
         </div>
        </div><!-- End Thumbnails -->
       </div><!-- Arrows --> <button type="button" class="hs-carousel-prev hs-carousel-disabled:opacity-50 hs-carousel-disabled:cursor-default absolute top-1/2 start-4 inline-flex justify-center items-center size-12 bg-white/90 text-gray-800 rounded-full shadow-lg hover:bg-white -translate-y-1/2 focus:outline-none transition-all duration-300"> <span class="sr-only">Previous</span>
        <svg class="shrink-0 size-6" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
         <path d="m15 18-6-6 6-6" />
        </svg></button> <button type="button" class="hs-carousel-next hs-carousel-disabled:opacity-50 hs-carousel-disabled:cursor-default absolute top-1/2 end-4 inline-flex justify-center items-center size-12 bg-white/90 text-gray-800 rounded-full shadow-lg hover:bg-white -translate-y-1/2 focus:outline-none transition-all duration-300"> <span class="sr-only">Next</span>
        <svg class="shrink-0 size-6" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
         <path d="m9 18 6-6-6-6" />
        </svg></button> <!-- End Arrows -->
      </div><!-- End Carousel -->
     </section>
     <section class="content-section">
      <div class="content-header" data-aos="fade-up" data-aos-delay="100"><span class="content-label">
        <svg fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
        </svg> <?php echo esc_html($l_badge); ?> </span>
       <h2 id="labTitle" class="content-title"><?php echo esc_html($l_title); ?></h2>
       <p id="labSubtitle" class="content-subtitle"><?php echo esc_html($l_sub); ?></p>
      </div>
      <div class="content-body" data-aos="fade-up" data-aos-delay="150">
       <?php foreach ($l_paras as $lp_idx => $lp_text) : ?>
        <p<?php echo 0 === $lp_idx ? ' id="labDescription"' : ''; ?>><?php echo esc_html($lp_text); ?></p>
       <?php endforeach; ?>
      </div>
      <div class="features-section">
       <h3 class="features-title" data-aos="fade-up">
        <svg fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" /></svg>
        Fasilitas Unggulan
       </h3>
       <div class="features-grid" data-aos-group="fade-up" data-aos-cols="3">
        <?php foreach ($l_feats as $f_idx => $f_item) : ?>
         <div class="feature-card">
          <div class="feature-icon">
           <svg fill="none" stroke="currentColor" viewbox="0 0 24 24"><?php echo $lab_icons[$f_idx % count($lab_icons)]; ?></svg>
          </div>
          <h4 class="feature-title"><?php echo esc_html($f_item['title'] ?? ''); ?></h4>
          <p class="feature-description"><?php echo esc_html($f_item['desc'] ?? ''); ?></p>
         </div>
        <?php endforeach; ?>
       </div>
      </div>
      <div class="cta-section" data-aos="fade-up">
       <div class="cta-pattern"></div>
       <div class="cta-content">
        <h3 class="cta-title"><?php echo esc_html($l_cta_t); ?></h3>
        <p class="cta-description"><?php echo esc_html($l_cta_d); ?></p>
        <div class="cta-buttons">
         <a href="<?php echo esc_url(home_url('/kontak/')); ?>" class="cta-button cta-button-primary">
          <svg fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
          <span>Hubungi Kami</span>
         </a>
         <a href="<?php echo esc_url(home_url('/fasilitas/')); ?>" class="cta-button cta-button-secondary">
          <svg fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
          <span>Lihat Fasilitas Lain</span>
         </a>
        </div>
       </div>
      </div>
     </section>
    </article>
   </main>
  <script>
        // Function to navigate to specific slide when thumbnail is clicked
        let carouselInstance = null;
        
        function goToSlide(index) {
            const carousel = document.getElementById('hs-carousel');
            if (carousel && window.HSCarousel) {
                const carouselEl = window.HSCarousel.getInstance(carousel);
                if (carouselEl) {
                    carouselEl.goTo(index);
                    updateThumbnailActive(index);
                }
            }
        }
        
        function updateThumbnailActive(activeIndex) {
            const thumbnails = document.querySelectorAll('.thumbnail-btn');
            thumbnails.forEach((thumb, index) => {
                if (index === activeIndex) {
                    thumb.style.borderColor = 'var(--color-accent)';
                } else {
                    thumb.style.borderColor = 'white';
                }
            });
        }
        
        // Listen for carousel changes to update thumbnail borders
        document.addEventListener('DOMContentLoaded', () => {
            const carousel = document.getElementById('hs-carousel');
            if (carousel) {
                carousel.addEventListener('slide.hs.carousel', (e) => {
                    updateThumbnailActive(e.detail.currentIndex);
                });
            }
        });
        


    </script>

<?php get_footer(); ?>