<?php

/**
 * Template Name: TenagaKependidikanTemplate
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
            font-size: 16px;
        }
        
        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-dark);
            line-height: 1.7;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Merriweather', Georgia, serif;
            color: var(--color-primary);
            font-weight: 700;
            line-height: 1.3;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
            height: 10px;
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
            background: linear-gradient(135deg, var(--color-primary) 0%, #6d161f 50%, #4a0f15 100%);
            position: relative;
            overflow: hidden;
            padding: 6rem 0 4rem;
        }
        
        .hero-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.1;
            background-image: 
                repeating-linear-gradient(45deg, transparent, transparent 35px, rgba(255,255,255,.03) 35px, rgba(255,255,255,.03) 70px);
        }
        
        .hero-glow {
            position: absolute;
            top: -50%;
            right: -20%;
            width: 80%;
            height: 200%;
            background: radial-gradient(circle, rgba(242, 183, 5, 0.15) 0%, transparent 70%);
            animation: pulse-glow 8s ease-in-out infinite;
        }
        
        @keyframes pulse-glow {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 0.6; transform: scale(1.1); }
        }
        
        /* Breadcrumb */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.875rem;
            color: rgba(255,255,255,0.8);
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }
        
        .breadcrumb a {
            color: rgba(255,255,255,0.9);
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
        
        .breadcrumb svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
        }
        
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1.25rem;
            margin-top: 2.5rem;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            padding: 1.75rem 1.5rem;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .stat-card:hover {
            background: rgba(255, 255, 255, 0.18);
            transform: translateY(-5px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.25);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--color-accent);
            font-family: 'Poppins', sans-serif;
            line-height: 1;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.95);
            font-weight: 500;
        }
        
        /* Staff Card */
        .staff-card {
            background: var(--surface-white);
            border-radius: 20px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            height: 100%;
            max-width: 100%;
            margin: 0 auto;
        }
        
        .staff-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 40px rgba(139, 29, 44, 0.2);
        }
        
        .staff-image-container {
            position: relative;
            width: 100%;
            padding-top: 100%;
            overflow: hidden;
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
        }
        
        /* Search Box */
        .search-wrapper {
            max-width: 600px;
            margin: 0 auto 3rem;
            position: relative;
        }
        
        .search-input {
            width: 100%;
            padding: 1rem 3.5rem 1rem 1.25rem;
            border: 2px solid #e5e7eb;
            border-radius: 50px;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
            background: var(--surface-white);
            color: var(--text-dark);
        }
        
        .search-input:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 4px rgba(139, 29, 44, 0.1);
        }
        
        .search-input::placeholder {
            color: var(--text-muted);
        }
        
        .search-icon {
            position: absolute;
            right: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            width: 22px;
            height: 22px;
            color: var(--text-muted);
            pointer-events: none;
        }
        
        /* Staff Grid */
        .staff-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .staff-card.hidden {
            display: none;
        }
        
        .staff-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .staff-placeholder {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--color-primary) 0%, #6d161f 100%);
            color: white;
            font-size: 3rem;
            font-weight: 800;
            font-family: 'Merriweather', serif;
        }
        
        .staff-card:hover .staff-image {
            transform: scale(1.15);
        }
        
        /* Staff Overlay */
        .staff-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, rgba(139, 29, 44, 0.97) 0%, rgba(74, 15, 21, 0.98) 100%);
            padding: 2rem 1.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            opacity: 0;
            transition: opacity 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: none;
        }
        
        .staff-card:hover .staff-overlay {
            opacity: 1;
            pointer-events: auto;
        }
        
        .overlay-content {
            transform: translateY(20px);
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1) 0.1s;
        }
        
        .staff-card:hover .overlay-content {
            transform: translateY(0);
        }
        
        .overlay-name {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1.5rem;
            font-family: 'Merriweather', serif;
            line-height: 1.3;
        }
        
        .overlay-info-item {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.95);
            padding: 0.75rem 1.25rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            backdrop-filter: blur(8px);
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .overlay-info-item:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateX(5px);
        }
        
        .overlay-icon {
            width: 20px;
            height: 20px;
            color: var(--color-accent);
            flex-shrink: 0;
        }
        
        .overlay-value {
            flex: 1;
            text-align: left;
            word-break: break-word;
            font-weight: 500;
        }
        
        /* Staff Info - Default View */
        .staff-info {
            padding: 1.75rem 1.5rem;
            text-align: center;
        }
        
        .staff-name {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--color-primary);
            margin-bottom: 0.5rem;
            font-family: 'Merriweather', serif;
            line-height: 1.4;
        }
        
        .staff-position {
            font-size: 0.9rem;
            color: var(--text-muted);
            font-weight: 500;
        }
        
        .staff-badge {
            display: inline-block;
            background: linear-gradient(135deg, var(--color-primary), #6d161f);
            color: white;
            padding: 0.375rem 1rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-top: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        /* No Results Message */
        .no-results {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-muted);
        }
        
        .no-results-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            color: var(--color-primary);
            opacity: 0.3;
        }
        
        .no-results h3 {
            font-size: 1.5rem;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }
        
        .no-results p {
            font-size: 1rem;
        }
        
        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, var(--color-primary) 0%, #6d161f 100%);
            border-radius: 28px;
            padding: 4rem 3rem;
            margin-top: 5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(139, 29, 44, 0.3);
        }
        
        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: radial-gradient(circle, rgba(242, 183, 5, 0.15) 0%, transparent 70%);
            animation: pulse-glow 6s ease-in-out infinite;
        }
        
        .cta-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: white;
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
        }
        
        .cta-description {
            font-size: 1.125rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 2.5rem;
            position: relative;
            z-index: 1;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .cta-button {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            background: var(--color-accent);
            color: var(--text-dark);
            padding: 1.125rem 2.75rem;
            border-radius: 50px;
            font-size: 1.0625rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 8px 24px rgba(242, 183, 5, 0.4);
            position: relative;
            z-index: 1;
            border: none;
            cursor: pointer;
        }
        
        .cta-button:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 16px 40px rgba(242, 183, 5, 0.6);
            background: #d9a504;
        }
        
        .cta-button:active {
            transform: translateY(-1px) scale(1.02);
        }
        
        /* Loading State */
        .loading-skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s ease-in-out infinite;
            border-radius: 20px;
            height: 400px;
        }
        
        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        
        /* Responsive Design */
        @media (max-width: 1024px) {
            .hero-section {
                padding: 5rem 0 3.5rem;
            }
            
            .cta-title {
                font-size: 2rem;
            }
        }
        
        @media (max-width: 768px) {
            .hero-section {
                padding: 4rem 0 3rem;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }
            
            .stat-number {
                font-size: 2rem;
            }
            
            .overlay-name {
                font-size: 1.25rem;
                margin-bottom: 1.25rem;
            }
            
            .overlay-info-item {
                font-size: 0.875rem;
                padding: 0.625rem 1rem;
            }
            
            .cta-section {
                padding: 3rem 2rem;
                margin-top: 3.5rem;
                border-radius: 20px;
            }
            
            .cta-title {
                font-size: 1.75rem;
            }
            
            .cta-description {
                font-size: 1rem;
            }
            
            .staff-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            
            .search-input {
                font-size: 0.9375rem;
                padding: 0.875rem 3rem 0.875rem 1rem;
            }
        }
        
        @media (max-width: 640px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .staff-overlay {
                padding: 1.5rem 1.25rem;
            }
            
            .overlay-name {
                font-size: 1.125rem;
            }
            
            .overlay-info-item {
                font-size: 0.8125rem;
                padding: 0.5rem 0.875rem;
                margin-bottom: 0.75rem;
            }
            
            .overlay-icon {
                width: 18px;
                height: 18px;
            }
            
            .cta-button {
                padding: 1rem 2rem;
                font-size: 0.9375rem;
            }
        }
        
        .staff-badges {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 0.25rem;
        }
        .staff-badge-pegawai {
            display: inline-flex;
            align-items: center;
            padding: 0.35rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            background: rgba(242, 183, 5, 0.16);
            color: #7A5600;
            border: 1px solid rgba(242, 183, 5, 0.45);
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
        
        /* Print Styles */
        @media print {
            .hero-section,
            .cta-section,
            .breadcrumb-nav,
            .search-wrapper {
                display: none;
            }
            
            .staff-card {
                page-break-inside: avoid;
                box-shadow: none;
                border: 1px solid #ddd;
            }
            
            .staff-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
  

  <div class="w-full h-full "><!-- Hero Section -->
   
   <main class="py-12 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"><!-- Search Box -->
     <div class="search-wrapper" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100"><label for="searchInput" class="sr-only">Cari tenaga kependidikan</label> <input type="text" id="searchInput" class="search-input" placeholder="Cari nama, posisi, pangkat, NIP, atau email..." aria-label="Cari tenaga kependidikan berdasarkan nama, posisi, pangkat, NIP, atau email">
      <svg class="search-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
      </svg>
     </div>      <!-- Staff Grid Dinamis -->
     <?php $tendik_items = function_exists('sosiologi_get_tendik_items') ? sosiologi_get_tendik_items() : array(); ?>
     <div class="staff-grid" id="staffGrid" data-aos-group="fade-up" data-aos-cols="3">
      <?php if (empty($tendik_items)) : ?>
       <div style="grid-column: 1 / -1; text-align: center; padding: 3rem 1rem; color: var(--text-muted);">Belum ada data tenaga kependidikan.</div>
      <?php else : ?>
       <?php foreach ($tendik_items as $staf) :
            $staf_search_blob = strtolower(trim(implode(' ', array(
                $staf['nama'] ?? '',
                $staf['posisi'] ?? '',
                $staf['kategori'] ?? '',
                $staf['status_kepegawaian'] ?? '',
                $staf['pangkat_gol'] ?? '',
                $staf['nip'] ?? '',
                $staf['email'] ?? '',
            ))));
       ?>
        <div class="staff-card-wrapper" data-search="<?php echo esc_attr($staf_search_blob); ?>">
         <article class="staff-card">
          <div class="staff-image-container">
           <div class="staff-placeholder"><?php echo esc_html($staf['initials']); ?></div>
           <?php if (! empty($staf['foto_url'])) : ?>
            <img src="<?php echo esc_url($staf['foto_url']); ?>" alt="<?php echo esc_attr($staf['nama']); ?>" class="staff-image" loading="lazy" referrerpolicy="no-referrer" onerror="this.style.display='none';" onload="this.style.opacity='1';" style="opacity: 0; transition: opacity 0.3s ease;">
           <?php endif; ?>
           <div class="staff-overlay">
            <div class="overlay-content">
             <h3 class="overlay-name"><?php echo esc_html($staf['nama']); ?></h3>
             <?php if (! empty($staf['email'])) : ?>
              <div class="overlay-info-item">
               <svg class="overlay-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
               <span class="overlay-value"><?php echo esc_html($staf['email']); ?></span>
              </div>
             <?php endif; ?>
             <?php if (! empty($staf['nip'])) : ?>
              <div class="overlay-info-item">
               <svg class="overlay-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
               <span class="overlay-value">NIP: <?php echo esc_html($staf['nip']); ?></span>
              </div>
             <?php endif; ?>
             <?php if (! empty($staf['pangkat_gol'])) : ?>
              <div class="overlay-info-item">
               <svg class="overlay-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
               <span class="overlay-value"><?php echo esc_html($staf['pangkat_gol']); ?></span>
              </div>
             <?php endif; ?>
             <?php if (! empty($staf['no_hp'])) : ?>
              <div class="overlay-info-item">
               <svg class="overlay-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
               <span class="overlay-value"><?php echo esc_html($staf['no_hp']); ?></span>
              </div>
             <?php endif; ?>
            </div>
           </div>
          </div>
          <div class="staff-info">
           <h3 class="staff-name"><?php echo esc_html($staf['nama']); ?></h3>
           <p class="staff-position"><?php echo esc_html($staf['posisi']); ?></p>
           <div class="staff-badges">
            <?php if (! empty($staf['kategori'])) : ?>
             <span class="staff-badge"><?php echo esc_html($staf['kategori']); ?></span>
            <?php endif; ?>
            <?php if (! empty($staf['status_kepegawaian'])) : ?>
             <span class="staff-badge-pegawai"><?php echo esc_html($staf['status_kepegawaian']); ?></span>
            <?php endif; ?>
           </div>
          </div>
         </article>
        </div>
       <?php endforeach; ?>
      <?php endif; ?>
     </div><!-- No Results Message -->
     <div id="noResults" class="no-results" style="display: none;">
      <svg class="no-results-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
      </svg>
      <h3>Tidak ada hasil</h3>
      <p>Coba gunakan kata kunci yang berbeda</p>
     </div><!-- CTA Section -->
     
    </div>
   </main>
  </div>
  <script>
        // Search functionality
        const searchInput = document.getElementById('searchInput');
        const staffCards = document.querySelectorAll('.staff-card-wrapper');
        const noResults = document.getElementById('noResults');
        
        if (searchInput) {
            searchInput.addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase().trim();
                let visibleCount = 0;
                
                staffCards.forEach(wrapper => {
                    const blob = wrapper.getAttribute('data-search') || wrapper.textContent.toLowerCase();
                    const matches = !searchTerm || blob.includes(searchTerm);
                    
                    if (matches) {
                        wrapper.classList.remove('hidden');
                        visibleCount++;
                    } else {
                        wrapper.classList.add('hidden');
                    }
                });
                
                // Show/hide no results message
                if (visibleCount === 0 && searchTerm !== '') {
                    noResults.style.display = 'block';
                } else {
                    noResults.style.display = 'none';
                }
                if (window.SosiologiUI) window.SosiologiUI.refreshAOS();
            });
        }
        
        
    </script>

 <?php get_footer(); ?>