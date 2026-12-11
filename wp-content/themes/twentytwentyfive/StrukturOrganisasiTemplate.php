<?php

/**
 * Template Name: StrukturOrganisasiTemplate
 */

get_header(); ?>

  
  <style>
        body {
            box-sizing: border-box;
        }
        
        :root {
            --bg-primary: #F5F5F5;
            --color-primary: #8B1D2C;
            --color-accent: #F2B705;
            --text-dark: #1a1a1a;
            --text-muted: #6b7280;
            --surface-white: #ffffff;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html {
            scroll-behavior: smooth;
        }
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-dark);
            line-height: 1.7;
            overflow-x: hidden;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Libre Baskerville', serif;
            color: var(--color-primary);
            font-weight: 700;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: var(--bg-primary);
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--color-primary);
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #6d161f;
        }
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--color-primary) 0%, #5a1219 100%);
            position: relative;
            overflow: hidden;
            padding: 6rem 0 4rem;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 70%;
            height: 200%;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.02'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
            animation: float 40s ease-in-out infinite;
            opacity: 0.5;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-30px) rotate(3deg); }
        }
        
        /* Breadcrumb */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.875rem;
            color: rgba(255,255,255,0.7);
            margin-bottom: 2rem;
        }
        
        .breadcrumb a {
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .breadcrumb a:hover {
            color: var(--color-accent);
            transform: translateX(-2px);
        }
        
        .breadcrumb-separator {
            color: rgba(255,255,255,0.4);
        }
        
        /* Organization Chart Section */
        .org-chart-container {
            background: var(--surface-white);
            border-radius: 16px;
            padding: 3rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(139, 29, 44, 0.08);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .org-chart-container:hover {
            box-shadow: 0 8px 30px rgba(139, 29, 44, 0.12);
            transform: translateY(-4px);
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .section-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--color-primary);
            margin-bottom: 0.75rem;
            font-family: 'Libre Baskerville', serif;
        }
        
        .section-description {
            font-size: 1rem;
            color: var(--text-muted);
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.7;
        }
        
        /* Image Container */
        .image-wrapper {
            position: relative;
            width: 100%;
            max-width: 1000px;
            margin: 0 auto;
            border-radius: 12px;
            overflow: hidden;
            cursor: zoom-in;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .image-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(139, 29, 44, 0.05) 0%, rgba(242, 183, 5, 0.05) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 1;
            pointer-events: none;
        }
        
        .image-wrapper:hover::before {
            opacity: 1;
        }
        
        .image-wrapper:hover {
            box-shadow: 0 8px 25px rgba(139, 29, 44, 0.15);
        }
        
        .org-chart-image {
            width: 100%;
            height: auto;
            display: block;
            transition: transform 0.3s ease;
        }
        
        .image-wrapper:hover .org-chart-image {
            transform: scale(1.02);
        }
        
        /* Click Indicator */
        .click-indicator {
            position: absolute;
            bottom: 1.5rem;
            right: 1.5rem;
            background: var(--color-accent);
            color: var(--text-dark);
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            font-size: 0.875rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            z-index: 2;
            box-shadow: 0 4px 15px rgba(242, 183, 5, 0.4);
            animation: pulse-indicator 2s ease-in-out infinite;
        }
        
        @keyframes pulse-indicator {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        /* Lightbox Modal */
        .lightbox-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.95);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            animation: fadeIn 0.3s ease;
        }
        
        .lightbox-modal.active {
            display: flex;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .lightbox-content {
            position: relative;
            max-width: 95%;
            max-height: 95%;
            animation: zoomIn 0.3s ease;
        }
        
        @keyframes zoomIn {
            from { 
                opacity: 0;
                transform: scale(0.8);
            }
            to { 
                opacity: 1;
                transform: scale(1);
            }
        }
        
        .lightbox-image {
            max-width: 100%;
            max-height: 90vh;
            width: auto;
            height: auto;
            display: block;
            border-radius: 8px;
            box-shadow: 0 10px 50px rgba(0, 0, 0, 0.5);
        }
        
        .lightbox-close {
            position: absolute;
            top: -3rem;
            right: 0;
            background: var(--color-accent);
            color: var(--text-dark);
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            font-size: 1.5rem;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(242, 183, 5, 0.4);
        }
        
        .lightbox-close:hover {
            transform: rotate(90deg) scale(1.1);
            background: #d9a504;
        }
        
        .lightbox-caption {
            position: absolute;
            bottom: -3rem;
            left: 0;
            right: 0;
            color: white;
            text-align: center;
            font-size: 0.95rem;
            padding: 0.5rem;
        }
        
        /* Info Cards */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }
        
        .info-card {
            background: var(--surface-white);
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-left: 4px solid var(--color-primary);
            transition: all 0.3s ease;
        }
        
        .info-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 20px rgba(139, 29, 44, 0.12);
            border-left-color: var(--color-accent);
        }
        
        .info-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--color-primary), #6d161f);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.25rem;
            color: white;
        }
        
        .info-title {
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--color-primary);
            margin-bottom: 0.75rem;
        }
        
        .info-text {
            font-size: 0.95rem;
            color: var(--text-muted);
            line-height: 1.7;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-section {
                padding: 4rem 0 3rem;
            }
            
            .org-chart-container {
                padding: 2rem 1.5rem;
            }
            
            .section-title {
                font-size: 1.5rem;
            }
            
            .click-indicator {
                bottom: 1rem;
                right: 1rem;
                padding: 0.5rem 1rem;
                font-size: 0.75rem;
            }
            
            .lightbox-close {
                top: -2.5rem;
                width: 40px;
                height: 40px;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
        }
        
        /* Accessibility */
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border-width: 0;
        }
        
        a:focus-visible,
        button:focus-visible {
            outline: 3px solid var(--color-accent);
            outline-offset: 3px;
            border-radius: 4px;
        }
    </style>


  <?php
  $org     = function_exists('sosiologi_get_page_content') ? sosiologi_get_page_content('struktur_organisasi') : array();
  $org_tit = ! empty($org['title']) ? $org['title'] : 'Struktur Organisasi Program Studi';
  $org_dsc = ! empty($org['description']) ? $org['description'] : 'Klik pada gambar di bawah untuk melihat detail struktur organisasi dalam tampilan penuh';
  $org_img = function_exists('sosiologi_resolve_image_url')
      ? sosiologi_resolve_image_url($org['image_id'] ?? 0, $org['image_url'] ?? 'https://picsum.photos/1200/800?random=1')
      : 'https://picsum.photos/1200/800?random=1';
  $org_cap = ! empty($org['caption']) ? $org['caption'] : 'Diagram Struktur Organisasi Program Studi Sosiologi';
  $org_cards = ! empty($org['info_cards']) && is_array($org['info_cards']) ? $org['info_cards'] : array();
  $org_icons = array(
      '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />',
      '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />',
      '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />',
  );
  ?>
  <div class="w-full h-full"><!-- Hero Section -->
  
   <main class="py-12 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"><!-- Main Chart Container -->
     <article class="org-chart-container" data-aos="fade-up" data-aos-duration="700">
      <div class="section-header">
       <h2 id="sectionTitle" class="section-title"><?php echo esc_html($org_tit); ?></h2>
       <p id="sectionDescription" class="section-description"><?php echo esc_html($org_dsc); ?></p>
      </div>
      <div class="image-wrapper" id="orgChartImage" role="button" tabindex="0" aria-label="Klik untuk memperbesar diagram struktur organisasi"><img src="<?php echo esc_url($org_img); ?>" alt="<?php echo esc_attr($org_cap); ?>" class="org-chart-image" loading="lazy" referrerpolicy="no-referrer" onerror="console.error('Image failed to load:', this.src); this.style.background='linear-gradient(135deg, #8B1D2C 0%, #F2B705 100%)'; this.alt='Gambar tidak tersedia - Struktur Organisasi';">
       <div class="click-indicator">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
        </svg> Klik untuk zoom
       </div>
      </div>
     </article><!-- Info Cards -->
     <div class="info-grid" data-aos-group="fade-up" data-aos-cols="3">
      <?php foreach ($org_cards as $c_idx => $c_item) : ?>
       <div class="info-card">
        <div class="info-icon">
         <svg width="24" height="24" fill="none" stroke="currentColor" viewbox="0 0 24 24"><?php echo $org_icons[$c_idx % count($org_icons)]; ?></svg>
        </div>
        <h3 class="info-title"><?php echo esc_html($c_item['title'] ?? ''); ?></h3>
        <p class="info-text"><?php echo esc_html($c_item['desc'] ?? ''); ?></p>
       </div>
      <?php endforeach; ?>
     </div>
    </div>
   </main>
  </div><!-- Lightbox Modal -->
  <div class="lightbox-modal" id="lightboxModal" role="dialog" aria-modal="true" aria-label="Tampilan penuh diagram struktur organisasi">
   <div class="lightbox-content"><button class="lightbox-close" id="closeLightbox" aria-label="Tutup tampilan penuh">×</button> <img id="lightboxImage" src="<?php echo esc_url($org_img); ?>" alt="<?php echo esc_attr($org_cap); ?>" class="lightbox-image" loading="lazy" onerror="console.error('Image failed to load:', this.src); this.style.background='linear-gradient(135deg, #8B1D2C 0%, #F2B705 100%)'; this.alt='Gambar tidak tersedia';">
    <p class="lightbox-caption"><?php echo esc_html($org_cap); ?></p>
   </div>
  </div>
  <script>
        // Lightbox functionality
        const orgChartImage = document.getElementById('orgChartImage');
        const lightboxModal = document.getElementById('lightboxModal');
        const closeLightbox = document.getElementById('closeLightbox');
        
        function openLightbox() {
            lightboxModal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        
        function closeLightboxModal() {
            lightboxModal.classList.remove('active');
            document.body.style.overflow = '';
        }
        
        // Click event
        orgChartImage.addEventListener('click', openLightbox);
        
        // Keyboard support for accessibility
        orgChartImage.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                openLightbox();
            }
        });
        
        // Close lightbox
        closeLightbox.addEventListener('click', closeLightboxModal);
        
        // Close on background click
        lightboxModal.addEventListener('click', (e) => {
            if (e.target === lightboxModal) {
                closeLightboxModal();
            }
        });
        
        // Close on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && lightboxModal.classList.contains('active')) {
                closeLightboxModal();
            }
        });

    </script>

 <?php get_footer(); ?>