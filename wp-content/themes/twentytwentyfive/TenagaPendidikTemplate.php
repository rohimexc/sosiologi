<?php

/**
 * Template Name: TenagaPendidikTemplate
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
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.06);
            --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 8px 32px rgba(0, 0, 0, 0.12);
            --shadow-xl: 0 16px 48px rgba(0, 0, 0, 0.16);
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
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', system-ui, sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-dark);
            line-height: 1.7;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', Georgia, serif;
            color: var(--color-primary);
            font-weight: 700;
            line-height: 1.3;
            letter-spacing: -0.02em;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 12px;
            height: 12px;
        }
        
        ::-webkit-scrollbar-track {
            background: var(--bg-primary);
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--color-primary);
            border-radius: 6px;
            border: 3px solid var(--bg-primary);
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #6d161f;
        }
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--color-primary) 0%, #6d161f 50%, #4a0f15 100%);
            position: relative;
            overflow: hidden;
            padding: 8rem 0 5rem;
        }
        
        .hero-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.08;
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(242, 183, 5, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(242, 183, 5, 0.2) 0%, transparent 50%);
        }
        
        .hero-grid {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: grid-flow 20s linear infinite;
        }
        
        @keyframes grid-flow {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }
        
        /* Breadcrumb */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.875rem;
            color: rgba(255,255,255,0.7);
            margin-bottom: 2.5rem;
        }
        
        .breadcrumb a {
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 500;
        }
        
        .breadcrumb a:hover {
            color: var(--color-accent);
            transform: translateX(-2px);
        }
        
        .breadcrumb-separator {
            color: rgba(255,255,255,0.4);
            font-weight: 300;
        }
        
        /* Stats Section */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-top: 3rem;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            padding: 1.75rem;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .stat-card:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.2);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--color-accent);
            font-family: 'Inter', sans-serif;
            line-height: 1;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
        }
        
        /* Faculty Grid */
        .faculty-grid {
            animation: fadeIn 0.6s ease-out;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .faculty-card {
            background: var(--surface-white);
            border-radius: 20px;
            overflow: hidden;
            position: relative;
            box-shadow: var(--shadow-sm);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
        }
        
        .faculty-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-xl);
        }
        
        .faculty-image-wrapper {
            position: relative;
            width: 100%;
            padding-top: 100%;
            overflow: hidden;
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
        }
        
        .faculty-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            display: block;
        }
        
        .faculty-placeholder {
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
            font-weight: 700;
            font-family: 'Playfair Display', serif;
        }
        
        .faculty-card:hover .faculty-image {
            transform: scale(1.1);
            filter: brightness(0.7);
        }
        
        /* Overlay Info - Hidden by default */
        .faculty-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, rgba(139, 29, 44, 0.95) 0%, rgba(109, 22, 31, 0.98) 100%);
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: none;
            overflow-y: auto;
        }
        
        .faculty-card:hover .faculty-overlay {
            opacity: 1;
            pointer-events: auto;
        }
        
        .faculty-overlay-content {
            transform: translateY(20px);
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1) 0.1s;
        }
        
        .faculty-card:hover .faculty-overlay-content {
            transform: translateY(0);
        }
        
        .overlay-name {
            font-size: 1.25rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1rem;
            font-family: 'Playfair Display', serif;
            line-height: 1.3;
        }
        
        .overlay-info-item {
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
            margin-bottom: 0.75rem;
            font-size: 0.8125rem;
            color: rgba(255, 255, 255, 0.95);
            line-height: 1.4;
        }
        
        .overlay-icon {
            flex-shrink: 0;
            width: 16px;
            height: 16px;
            color: var(--color-accent);
            margin-top: 1px;
        }
        
        .overlay-label {
            font-weight: 600;
            color: var(--color-accent);
            min-width: 70px;
            font-size: 0.75rem;
        }
        
        .overlay-value {
            flex: 1;
            word-break: break-word;
        }
        
        /* Basic Info - Visible by default */
        .faculty-info {
            padding: 1.5rem;
            text-align: center;
        }
        
        .faculty-name {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--color-primary);
            margin-bottom: 0.5rem;
            font-family: 'Playfair Display', serif;
        }
        
        .faculty-field {
            font-size: 0.875rem;
            color: var(--text-muted);
            font-weight: 500;
        }
        
        .faculty-badge {
            display: inline-block;
            background: linear-gradient(135deg, var(--color-primary), #6d161f);
            color: white;
            padding: 0.375rem 0.875rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-top: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, var(--color-primary) 0%, #6d161f 100%);
            border-radius: 24px;
            padding: 4rem 3rem;
            margin-top: 5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }
        
        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: radial-gradient(circle, rgba(242, 183, 5, 0.1) 0%, transparent 70%);
            animation: pulse-glow 4s ease-in-out infinite;
        }
        
        @keyframes pulse-glow {
            0%, 100% { transform: scale(1) rotate(0deg); opacity: 0.3; }
            50% { transform: scale(1.2) rotate(180deg); opacity: 0.6; }
        }
        
        .cta-title {
            font-size: 2.25rem;
            font-weight: 800;
            color: white;
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
        }
        
        .cta-description {
            font-size: 1.125rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 2rem;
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
            padding: 1rem 2.5rem;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 8px 24px rgba(242, 183, 5, 0.3);
            position: relative;
            z-index: 1;
            border: none;
            cursor: pointer;
        }
        
        .cta-button:hover {
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 12px 32px rgba(242, 183, 5, 0.5);
            background: #d9a504;
        }
        
        .cta-button:active {
            transform: translateY(0) scale(1);
        }
        
        /* Loading Skeleton */
        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s ease-in-out infinite;
        }
        
        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .faculty-grid {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)) !important;
                gap: 1.5rem !important;
            }
        }
        
        @media (max-width: 768px) {
            .hero-section {
                padding: 6rem 0 4rem;
            }
            
            .faculty-grid {
                grid-template-columns: 1fr !important;
                gap: 1.5rem !important;
            }
            
            .stats-container {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }
            
            .stat-number {
                font-size: 2rem;
            }
            
            .cta-section {
                padding: 3rem 2rem;
                margin-top: 3rem;
            }
            
            .cta-title {
                font-size: 1.75rem;
            }
            
            .cta-description {
                font-size: 1rem;
            }
        }
        
        @media (max-width: 640px) {
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .faculty-overlay {
                padding: 1.25rem;
            }
            
            .overlay-name {
                font-size: 1rem;
                margin-bottom: 0.875rem;
            }
            
            .overlay-info-item {
                font-size: 0.75rem;
                gap: 0.375rem;
                margin-bottom: 0.625rem;
            }
            
            .overlay-icon {
                width: 14px;
                height: 14px;
            }
            
            .overlay-label {
                min-width: 60px;
                font-size: 0.6875rem;
            }
            
            .overlay-value {
                font-size: 0.75rem;
            }
            
            .carousel-wrapper {
                padding: 0 1.5rem;
            }
        }
        
        .faculty-badges {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.25rem;
        }
        .faculty-badge-pegawai {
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
            .breadcrumb {
                display: none;
            }
            
            .faculty-card {
                page-break-inside: avoid;
                box-shadow: none;
                border: 1px solid #ddd;
            }
            
            .faculty-overlay {
                position: static;
                opacity: 1;
                background: none;
                color: black;
            }
        }
    </style>


  <div class="w-full h-full "><!-- Hero Section -->
   
   <main class="py-12 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"><!-- Section Header -->
     <div class="text-center mb-12" data-aos="fade-up" data-aos-duration="600">
      <h2 id="sectionTitle" class="text-3xl sm:text-4xl font-bold text-primary mb-4"></h2>
      <p class="text-lg text-muted max-w-2xl mx-auto mb-8"></p><!-- Search Bar -->
      <div class="max-w-xl mx-auto" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100">
       <div style="position: relative;"><input type="text" id="searchInput" placeholder="Cari nama dosen, bidang ilmu, jabatan, pangkat, atau NIDN..." aria-label="Pencarian dosen" style="width: 100%; padding: 1rem 3rem 1rem 3.5rem; border: 2px solid #e5e7eb; border-radius: 50px; font-size: 1rem; transition: all 0.3s; background: white; box-shadow: 0 4px 12px rgba(0,0,0,0.08);" onfocus="this.style.borderColor='var(--color-primary)'; this.style.boxShadow='0 8px 24px rgba(139, 29, 44, 0.15)';" onblur="this.style.borderColor='#e5e7eb'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.08)';">
        <svg style="position: absolute; left: 1.25rem; top: 50%; transform: translateY(-50%); width: 20px; height: 20px; color: #9ca3af; pointer-events: none;" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg><button id="clearSearch" style="position: absolute; right: 1.25rem; top: 50%; transform: translateY(-50%); background: none; border: none; padding: 0.5rem; cursor: pointer; color: #9ca3af; display: none; transition: color 0.3s;" aria-label="Hapus pencarian" onmouseover="this.style.color='var(--color-primary)';" onmouseout="this.style.color='#9ca3af';">
         <svg width="20" height="20" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
         </svg></button>
       </div>
       <div id="searchResults" style="margin-top: 0.75rem; font-size: 0.875rem; color: var(--text-muted);"></div>
      </div>
     </div>
     <!-- Faculty Grid Dinamis -->
     <?php $dosen_items = function_exists('sosiologi_get_dosen_items') ? sosiologi_get_dosen_items() : array(); ?>
     <div id="facultyGridContainer">
      <div class="faculty-grid" id="facultyGrid" data-aos-group="fade-up" data-aos-cols="3" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 2rem; transition: none;">
       <?php if (empty($dosen_items)) : ?>
        <div style="grid-column: 1 / -1; text-align: center; padding: 3rem 1rem; color: var(--text-muted);">Belum ada data tenaga pendidik.</div>
       <?php else : ?>
        <?php foreach ($dosen_items as $dosen) :
            $bidang_ilmu = ! empty($dosen['bidang_ilmu']) ? $dosen['bidang_ilmu'] : ($dosen['bidang_singkat'] ?? '');
            $status_peg  = ! empty($dosen['status_kepegawaian']) ? $dosen['status_kepegawaian'] : '';
        ?>
        <article class="faculty-card">
         <div class="faculty-image-wrapper">
          <div class="faculty-placeholder"><?php echo esc_html($dosen['initials']); ?></div>
          <?php if (! empty($dosen['foto_url'])) : ?>
           <img src="<?php echo esc_url($dosen['foto_url']); ?>" alt="<?php echo esc_attr($dosen['nama']); ?>" class="faculty-image" loading="lazy" referrerpolicy="no-referrer" onerror="this.style.display='none';" onload="this.style.opacity='1';" style="opacity: 0; transition: opacity 0.3s ease;">
          <?php endif; ?>
          <div class="faculty-overlay">
           <div class="faculty-overlay-content">
            <h3 class="overlay-name"><?php echo esc_html($dosen['nama']); ?></h3>
            <?php if (! empty($dosen['email'])) : ?>
             <div class="overlay-info-item">
              <svg class="overlay-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
              <div>
               <div class="overlay-label">Email</div>
               <div class="overlay-value"><?php echo esc_html($dosen['email']); ?></div>
              </div>
             </div>
            <?php endif; ?>
            <?php if (! empty($bidang_ilmu)) : ?>
             <div class="overlay-info-item">
              <svg class="overlay-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
              <div>
               <div class="overlay-label">Bidang Ilmu</div>
               <div class="overlay-value"><?php echo esc_html($bidang_ilmu); ?></div>
              </div>
             </div>
            <?php endif; ?>
            <?php if (! empty($dosen['nidn']) || ! empty($dosen['pangkat_gol'])) : ?>
             <div style="display: flex; gap: 0.5rem; margin-bottom: 0.875rem;">
              <?php if (! empty($dosen['nidn'])) : ?>
               <div style="flex: 1; display: flex; align-items: flex-start; gap: 0.5rem; font-size: 0.8125rem; color: rgba(255, 255, 255, 0.95); line-height: 1.4;">
                <svg class="overlay-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24" style="width: 16px; height: 16px; flex-shrink: 0; margin-top: 1px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" /></svg>
                <div style="flex: 1; min-width: 0;">
                 <div class="overlay-label" style="font-size: 0.75rem;">NIDN</div>
                 <div class="overlay-value" style="word-break: break-all; font-size: 0.8125rem;"><?php echo esc_html($dosen['nidn']); ?></div>
                </div>
               </div>
              <?php endif; ?>
              <?php if (! empty($dosen['pangkat_gol'])) : ?>
               <div style="flex: 1; display: flex; align-items: flex-start; gap: 0.5rem; font-size: 0.8125rem; color: rgba(255, 255, 255, 0.95); line-height: 1.4;">
                <svg class="overlay-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24" style="width: 16px; height: 16px; flex-shrink: 0; margin-top: 1px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                <div style="flex: 1; min-width: 0;">
                 <div class="overlay-label" style="font-size: 0.75rem;">Pangkat/Gol</div>
                 <div class="overlay-value" style="word-break: break-word; font-size: 0.8125rem;"><?php echo esc_html($dosen['pangkat_gol']); ?></div>
                </div>
               </div>
              <?php endif; ?>
             </div>
            <?php endif; ?>
            <?php if (! empty($dosen['nip'])) : ?>
             <div class="overlay-info-item">
              <svg class="overlay-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
              <div>
               <div class="overlay-label">NIP</div>
               <div class="overlay-value"><?php echo esc_html($dosen['nip']); ?></div>
              </div>
             </div>
            <?php endif; ?>
            <?php if (! empty($dosen['no_hp'])) : ?>
             <div class="overlay-info-item">
              <svg class="overlay-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
              <div>
               <div class="overlay-label">No.HP</div>
               <div class="overlay-value"><?php echo esc_html($dosen['no_hp']); ?></div>
              </div>
             </div>
            <?php endif; ?>
           </div>
          </div>
         </div>
         <div class="faculty-info">
          <h3 class="faculty-name"><?php echo esc_html($dosen['nama']); ?></h3>
          <?php if (! empty($bidang_ilmu)) : ?>
           <p class="faculty-field"><?php echo esc_html($bidang_ilmu); ?></p>
          <?php endif; ?>
          <div class="faculty-badges">
           <?php if (! empty($dosen['status_dosen'])) : ?>
            <span class="faculty-badge"><?php echo esc_html($dosen['status_dosen']); ?></span>
           <?php endif; ?>
           <?php if (! empty($status_peg)) : ?>
            <span class="faculty-badge-pegawai"><?php echo esc_html($status_peg); ?></span>
           <?php endif; ?>
          </div>
         </div>
        </article>
        <?php endforeach; ?>
       <?php endif; ?>
      </div><!-- No Results Message -->
      <div id="noResults" style="display: none; text-align: center; padding: 4rem 2rem;">
       <svg style="width: 64px; height: 64px; color: #d1d5db; margin: 0 auto 1.5rem;" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
       </svg>
       <h3 style="font-size: 1.5rem; font-weight: 700; color: var(--text-muted); margin-bottom: 0.5rem;">Tidak Ditemukan</h3>
       <p style="color: var(--text-muted);">Maaf, tidak ada dosen yang sesuai dengan pencarian Anda.</p>
      </div>
     </div><!-- CTA Section -->
    </div>
   </main>
  </div>
  <script>
        // Faculty data dinamis dari database
        <?php
        $faculty_js = array_map(
            function ($d) {
                return array(
                    'name'      => (string) $d['nama'],
                    'field'     => (string) (! empty($d['bidang_ilmu']) ? $d['bidang_ilmu'] : ($d['bidang_singkat'] ?? '')),
                    'jabatan'   => (string) ($d['status_dosen'] ?? ''),
                    'statusPeg' => (string) ($d['status_kepegawaian'] ?? ''),
                    'nidn'      => (string) ($d['nidn'] ?? ''),
                    'nip'       => (string) ($d['nip'] ?? ''),
                    'pangkat'   => (string) ($d['pangkat_gol'] ?? ''),
                    'email'     => (string) ($d['email'] ?? ''),
                    'element'   => null,
                );
            },
            $dosen_items
        );
        ?>
        const facultyData = <?php echo wp_json_encode($faculty_js); ?>;
        
        // Initialize faculty elements
        document.addEventListener('DOMContentLoaded', () => {
            const facultyCards = document.querySelectorAll('.faculty-card');
            facultyCards.forEach((card, index) => {
                if (facultyData[index]) {
                    facultyData[index].element = card;
                }
            });
        });
        
        // Search functionality
        const searchInput = document.getElementById('searchInput');
        const clearSearch = document.getElementById('clearSearch');
        const searchResults = document.getElementById('searchResults');
        const noResults = document.getElementById('noResults');
        const facultyGrid = document.getElementById('facultyGrid');
        
        function performSearch() {
            const query = searchInput.value.toLowerCase().trim();
            
            // Show/hide clear button
            clearSearch.style.display = query ? 'block' : 'none';
            
            if (!query) {
                // Show all cards
                facultyData.forEach(faculty => {
                    if (faculty.element) {
                        faculty.element.style.display = '';
                    }
                });
                noResults.style.display = 'none';
                searchResults.textContent = '';
                if (window.SosiologiUI) window.SosiologiUI.refreshAOS();
                return;
            }
            
            // Filter faculty
            let visibleCount = 0;
            facultyData.forEach(faculty => {
                const haystack = [
                    faculty.name,
                    faculty.field,
                    faculty.jabatan,
                    faculty.statusPeg,
                    faculty.nidn,
                    faculty.nip,
                    faculty.pangkat,
                    faculty.email,
                ].join(' ').toLowerCase();
                const matches = haystack.includes(query);
                
                if (faculty.element) {
                    faculty.element.style.display = matches ? '' : 'none';
                    if (matches) visibleCount++;
                }
            });
            
            // Show/hide no results message
            if (visibleCount === 0) {
                noResults.style.display = 'block';
                searchResults.textContent = '';
            } else {
                noResults.style.display = 'none';
                searchResults.textContent = `Menampilkan ${visibleCount} dari ${facultyData.length} dosen`;
            }
            if (window.SosiologiUI) window.SosiologiUI.refreshAOS();
        }
        
        // Event listeners for search
        searchInput.addEventListener('input', performSearch);
        
        clearSearch.addEventListener('click', () => {
            searchInput.value = '';
            performSearch();
            searchInput.focus();
        });
        
        // Keyboard shortcut for search (Ctrl+K or Cmd+K)
        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                searchInput.focus();
            }
        });
        

    </script>

 <?php get_footer(); ?>