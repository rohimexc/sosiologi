<?php

/**
 * Template Name: SinglePostTemplate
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
            --text-muted: #64748b;
            --surface-white: #ffffff;
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.04);
            --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 8px 32px rgba(0, 0, 0, 0.08);
            --shadow-xl: 0 12px 40px rgba(0, 0, 0, 0.12);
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
            font-family: 'Outfit', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-dark);
            line-height: 1.8;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Libre Baskerville', Georgia, serif;
            color: var(--color-primary);
            font-weight: 700;
            line-height: 1.4;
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
            background: linear-gradient(180deg, var(--color-primary), #6d161f);
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #6d161f, var(--color-primary));
        }
        
        /* Hero Section */
        .hero-section {
            position: relative;
            background: linear-gradient(135deg, var(--color-primary) 0%, #6d161f 50%, #4a0f15 100%);
            padding: 3.5rem 0 2.5rem;
            overflow: hidden;
        }
        
        .hero-pattern {
            position: absolute;
            inset: 0;
            opacity: 0.08;
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(255,255,255,0.06) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(242,183,5,0.1) 0%, transparent 50%);
        }
        
        .hero-ornament {
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.15;
        }
        
        .hero-ornament-1 {
            top: -60px;
            right: -60px;
            background: radial-gradient(circle, var(--color-accent) 0%, transparent 70%);
            animation: float-ornament 12s ease-in-out infinite;
        }
        
        .hero-ornament-2 {
            bottom: -80px;
            left: -80px;
            background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);
            animation: float-ornament 14s ease-in-out infinite reverse;
        }
        
        @keyframes float-ornament {
            0%, 100% { 
                transform: translate(0, 0) scale(1);
            }
            50% { 
                transform: translate(20px, -20px) scale(1.05);
            }
        }
        
        .hero-content {
            position: relative;
            z-index: 10;
        }
        
        /* Breadcrumb */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            font-size: 0.875rem;
            color: rgba(255,255,255,0.85);
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }
        
        .breadcrumb a {
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-weight: 500;
        }
        
        .breadcrumb a:hover {
            color: var(--color-accent);
            transform: translateX(-2px);
        }
        
        .breadcrumb-separator {
            color: rgba(255,255,255,0.4);
        }
        
        /* Back Button */
        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.75rem 1.5rem;
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.25);
            border-radius: 12px;
            font-size: 0.875rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            backdrop-filter: blur(8px);
            font-family: 'Outfit', sans-serif;
        }
        
        .back-button:hover {
            background: rgba(255, 255, 255, 0.25);
            border-color: rgba(255, 255, 255, 0.4);
            transform: translateX(-4px);
        }
        
        .back-icon {
            width: 16px;
            height: 16px;
            transition: transform 0.3s ease;
        }
        
        .back-button:hover .back-icon {
            transform: translateX(-3px);
        }
        
        /* Main Container */
        .main-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 3rem 1.25rem;
        }
        
        /* Article Container */
        .article-container {
            background: var(--surface-white);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            border: 1px solid rgba(139, 29, 44, 0.08);
        }
        
        /* Featured Image */
        .featured-image {
            position: relative;
            width: 100%;
            padding-top: 56.25%;
            overflow: hidden;
            background: linear-gradient(135deg, rgba(139, 29, 44, 0.08), rgba(242, 183, 5, 0.08));
        }
        
        .featured-image img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .category-badge {
            position: absolute;
            top: 1.5rem;
            left: 1.5rem;
            padding: 0.6rem 1.25rem;
            background: rgba(139, 29, 44, 0.95);
            color: white;
            border-radius: 10px;
            font-size: 0.8125rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            backdrop-filter: blur(8px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
        }
        
        /* Article Content */
        .article-content {
            padding: 2.5rem;
        }
        
        .article-header {
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 2px solid rgba(139, 29, 44, 0.1);
        }
        
        .article-title {
            font-size: 2.25rem;
            font-weight: 700;
            color: var(--color-primary);
            line-height: 1.3;
            margin-bottom: 1.5rem;
        }
        
        .article-meta {
            display: flex;
            align-items: center;
            gap: 1.75rem;
            flex-wrap: wrap;
            font-size: 0.9375rem;
            color: var(--text-muted);
            font-weight: 600;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .meta-icon {
            width: 18px;
            height: 18px;
            color: var(--color-primary);
        }
        
        /* Article Body */
        .article-body {
            font-size: 1.0625rem;
            line-height: 1.9;
            color: var(--text-dark);
        }
        
        .article-body p {
            margin-bottom: 1.5rem;
        }
        
        .article-body h2 {
            font-size: 1.75rem;
            margin-top: 2.5rem;
            margin-bottom: 1.25rem;
            color: var(--color-primary);
        }
        
        .article-body h3 {
            font-size: 1.375rem;
            margin-top: 2rem;
            margin-bottom: 1rem;
            color: var(--color-primary);
        }
        
        .article-body ul, .article-body ol {
            margin-bottom: 1.5rem;
            padding-left: 2rem;
        }
        
        .article-body li {
            margin-bottom: 0.75rem;
        }
        
        .article-body blockquote {
            margin: 2rem 0;
            padding: 1.5rem 1.75rem;
            background: rgba(139, 29, 44, 0.04);
            border-left: 4px solid var(--color-primary);
            border-radius: 8px;
            font-style: italic;
            color: var(--text-dark);
        }
        
        .article-body strong {
            font-weight: 700;
            color: var(--color-primary);
        }
        
        /* Article Gallery */
        .article-gallery {
            margin: 2.5rem 0;
        }
        
        .gallery-item {
            margin-bottom: 1.5rem;
        }
        
        .gallery-item img {
            width: 100%;
            height: auto;
            border-radius: 12px;
            box-shadow: var(--shadow-md);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }
        
        .gallery-item img:hover {
            transform: scale(1.02);
            box-shadow: var(--shadow-lg);
        }
        
        .gallery-caption {
            margin-top: 0.75rem;
            font-size: 0.875rem;
            color: var(--text-muted);
            text-align: center;
            font-style: italic;
            font-weight: 500;
        }
        
        .gallery-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .gallery-item-small img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            aspect-ratio: 3/2;
            border-radius: 12px;
            box-shadow: var(--shadow-md);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }
        
        .gallery-item-small img:hover {
            transform: scale(1.05);
            box-shadow: var(--shadow-lg);
        }
        
        @media (max-width: 640px) {
            .gallery-grid {
                grid-template-columns: 1fr;
            }
        }
        
        /* Share Section */
        .share-section {
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 2px solid rgba(139, 29, 44, 0.1);
        }
        
        .share-title {
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 1rem;
            font-family: 'Outfit', sans-serif;
        }
        
        .share-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .share-button {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.75rem 1.5rem;
            background: var(--surface-white);
            color: var(--text-dark);
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.875rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            font-family: 'Outfit', sans-serif;
        }
        
        .share-button:hover {
            border-color: var(--color-primary);
            background: var(--color-primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 14px rgba(139, 29, 44, 0.25);
        }
        
        .share-icon {
            width: 18px;
            height: 18px;
        }
        
        /* Related Articles */
        .related-section {
            margin-top: 4rem;
        }
        
        .section-title {
            font-size: 1.875rem;
            font-weight: 700;
            color: var(--color-primary);
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .related-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        
        @media (min-width: 768px) {
            .related-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        .related-card {
            background: var(--surface-white);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(139, 29, 44, 0.06);
            display: flex;
            flex-direction: column;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
        }
        
        .related-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-xl);
            border-color: var(--color-accent);
        }
        
        .related-image {
            position: relative;
            width: 100%;
            padding-top: 60%;
            overflow: hidden;
            background: linear-gradient(135deg, rgba(139, 29, 44, 0.08), rgba(242, 183, 5, 0.08));
        }
        
        .related-image img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .related-card:hover .related-image img {
            transform: scale(1.08);
        }
        
        .related-content {
            padding: 1.5rem;
        }
        
        .related-category {
            display: inline-block;
            padding: 0.35rem 0.85rem;
            background: rgba(139, 29, 44, 0.1);
            color: var(--color-primary);
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            margin-bottom: 0.75rem;
        }
        
        .related-title {
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--color-primary);
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            transition: color 0.3s ease;
        }
        
        .related-card:hover .related-title {
            color: var(--color-accent);
        }
        
        .related-date {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.8125rem;
            color: var(--text-muted);
            margin-top: 0.75rem;
            font-weight: 600;
        }
        
        /* Responsive Design */
        @media (max-width: 1024px) {
            .hero-section {
                padding: 3rem 0 2rem;
            }
            
            .main-container {
                padding: 2.5rem 1rem;
            }
        }
        
        @media (max-width: 768px) {
            .hero-section {
                padding: 2.5rem 0 1.75rem;
            }
            
            .article-content {
                padding: 2rem 1.5rem;
            }
            
            .article-title {
                font-size: 1.75rem;
            }
            
            .article-body {
                font-size: 1rem;
            }
            
            .article-body h2 {
                font-size: 1.5rem;
            }
            
            .article-body h3 {
                font-size: 1.25rem;
            }
            
            .article-meta {
                gap: 1rem;
            }
        }
        
        @media (max-width: 640px) {
            .article-content {
                padding: 1.75rem 1.25rem;
            }
            
            .article-title {
                font-size: 1.5rem;
            }
            
            .featured-image {
                padding-top: 66.67%;
            }
            
            .category-badge {
                top: 1rem;
                left: 1rem;
                padding: 0.5rem 1rem;
                font-size: 0.75rem;
            }
            
            .share-buttons {
                flex-direction: column;
            }
            
            .share-button {
                justify-content: center;
                width: 100%;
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
        }
        
        /* Print Styles */
        @media print {
            .hero-section,
            .share-section,
            .related-section {
                display: none;
            }
            
            .article-container {
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }
    </style>
  <style>@view-transition { navigation: auto; }</style>
  <script src="/_sdk/data_sdk.js" type="text/javascript"></script>

  <div class="w-full h-full"><!-- Hero Section -->
   
   <main class="main-container"><!-- Article Container -->
    <article class="article-container" data-aos="fade-up" data-aos-duration="700"><!-- Featured Image -->
     <div class="featured-image"><img src="https://picsum.photos/seed/article-main/1200/675" alt="Gambar artikel utama" loading="lazy" onerror="this.style.background='linear-gradient(135deg, rgba(139, 29, 44, 0.08), rgba(242, 183, 5, 0.08))'; this.alt='Gambar tidak tersedia';"> <span id="articleCategoryBadge" class="category-badge">Akademik</span>
     </div><!-- Article Content -->
     <div class="article-content"><!-- Article Header -->
      <header class="article-header">
       <h1 id="articleTitle" class="article-title">Kuliah Tamu: Dinamika Perubahan Sosial di Era Digital</h1>
       <div class="article-meta">
        <div class="meta-item">
         <svg class="meta-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
         </svg><span id="articleAuthor">Admin Sosiologi</span>
        </div>
        <div class="meta-item">
         <svg class="meta-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
         </svg><span id="articleDate">15 Januari 2024</span>
        </div>
        <div class="meta-item">
         <svg class="meta-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
         </svg><span>8 menit baca</span>
        </div>
       </div>
      </header><!-- Article Body -->
      <div class="article-body">
       <p id="articleExcerpt"><strong>Jakarta, 15 Januari 2024</strong> - Program Studi Sosiologi mengadakan kuliah tamu dengan menghadirkan Prof. Dr. Arief Budiman yang membahas tentang transformasi sosial masyarakat Indonesia di era digital dan dampaknya terhadap struktur sosial.</p>
       <p>Dalam kuliah tamu yang diselenggarakan di Auditorium Utama, Prof. Arief memaparkan bagaimana teknologi digital telah mengubah pola interaksi sosial, struktur keluarga, hingga dinamika ekonomi masyarakat Indonesia. Acara ini dihadiri oleh lebih dari 200 mahasiswa, dosen, dan praktisi sosial dari berbagai instansi.</p><!-- Image Gallery -->
       <div class="article-gallery">
        <div class="gallery-item"><img src="https://picsum.photos/seed/gallery1/800/500" alt="Suasana kuliah tamu" loading="lazy" onerror="this.style.background='linear-gradient(135deg, rgba(139, 29, 44, 0.08), rgba(242, 183, 5, 0.08))'; this.alt='Gambar tidak tersedia';">
         <p class="gallery-caption">Prof. Arief Budiman memberikan presentasi di hadapan mahasiswa dan dosen</p>
        </div>
        <div class="gallery-grid">
         <div class="gallery-item-small"><img src="https://picsum.photos/seed/gallery2/600/400" alt="Diskusi mahasiswa" loading="lazy" onerror="this.style.background='linear-gradient(135deg, rgba(139, 29, 44, 0.08), rgba(242, 183, 5, 0.08))'; this.alt='Gambar tidak tersedia';">
         </div>
         <div class="gallery-item-small"><img src="https://picsum.photos/seed/gallery3/600/400" alt="Sesi tanya jawab" loading="lazy" onerror="this.style.background='linear-gradient(135deg, rgba(139, 29, 44, 0.08), rgba(242, 183, 5, 0.08))'; this.alt='Gambar tidak tersedia';">
         </div>
        </div>
       </div>
       <h2>Era Digital dan Perubahan Paradigma Sosial</h2>
       <p>Menurut Prof. Arief, era digital telah membawa perubahan fundamental dalam cara masyarakat berinteraksi dan membangun relasi sosial. Media sosial, e-commerce, dan platform digital lainnya tidak hanya mengubah cara komunikasi, tetapi juga menciptakan ruang sosial baru yang mempengaruhi identitas dan perilaku individu.</p>
       <h2>Dampak Terhadap Struktur Sosial Masyarakat</h2>
       <p>Dalam paparannya, Prof. Arief mengidentifikasi beberapa dampak signifikan dari digitalisasi terhadap struktur sosial masyarakat Indonesia:</p>
       <ul>
        <li><strong>Mobilitas Sosial Digital:</strong> Kemudahan akses informasi dan peluang ekonomi digital menciptakan jalur baru mobilitas sosial, terutama bagi generasi muda.</li>
        <li><strong>Fragmentasi Komunitas:</strong> Media sosial menciptakan echo chamber yang dapat memperkuat polarisasi dan fragmentasi sosial dalam masyarakat.</li>
        <li><strong>Transformasi Relasi Keluarga:</strong> Pola komunikasi dalam keluarga berubah dengan hadirnya teknologi digital, menciptakan tantangan baru dalam kohesi keluarga.</li>
        <li><strong>Ekonomi Platform:</strong> Munculnya gig economy dan platform digital mengubah struktur kerja dan relasi ekonomi tradisional.</li>
       </ul>
       <h2>Tantangan dan Peluang untuk Sosiologi Kontemporer</h2>
       <p>Prof. Arief juga menekankan pentingnya pendekatan sosiologis dalam memahami fenomena digital. Menurutnya, sosiolog harus mampu mengembangkan metodologi penelitian yang relevan untuk mengkaji masyarakat digital, sekaligus mempertahankan prinsip-prinsip dasar sosiologi dalam menganalisis struktur dan dinamika sosial.</p>
       <h3>Metodologi Penelitian di Era Digital</h3>
       <p>Penelitian sosiologis di era digital memerlukan pendekatan mixed-method yang menggabungkan analisis big data dengan metode kualitatif tradisional seperti etnografi digital dan wawancara mendalam. Hal ini penting untuk mendapatkan pemahaman yang komprehensif tentang fenomena sosial kontemporer.</p>
       <p>Kuliah tamu ini ditutup dengan sesi tanya jawab yang interaktif, di mana mahasiswa dan peserta lain antusias mendiskusikan berbagai isu terkait perubahan sosial, dari isu ketimpangan digital hingga tantangan etis dalam penelitian media sosial.</p>
       <h2>Kesimpulan</h2>
       <p>Kegiatan kuliah tamu ini memberikan wawasan berharga bagi sivitas akademika Program Studi Sosiologi dalam memahami kompleksitas masyarakat digital. Prof. Arief menekankan bahwa sosiolog memiliki peran penting dalam menganalisis dan mengkritisi transformasi sosial di era digital, serta memberikan kontribusi terhadap pembangunan masyarakat yang lebih adil dan inklusif.</p>
       <p>Program Studi Sosiologi berkomitmen untuk terus menghadirkan kegiatan akademik berkualitas yang mendukung pengembangan kompetensi mahasiswa dalam menganalisis fenomena sosial kontemporer.</p>
      </div><!-- Share Section -->
      <div class="share-section" data-aos="fade-up">
       <h2 id="shareTitle" class="share-title">Bagikan Artikel</h2>
       <div class="share-buttons"><button class="share-button" onclick="shareToFacebook()" aria-label="Bagikan ke Facebook">
         <svg class="share-icon" fill="currentColor" viewbox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
         </svg> Facebook </button> <button class="share-button" onclick="shareToTwitter()" aria-label="Bagikan ke Twitter">
         <svg class="share-icon" fill="currentColor" viewbox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
         </svg> Twitter </button> <button class="share-button" onclick="shareToWhatsApp()" aria-label="Bagikan ke WhatsApp">
         <svg class="share-icon" fill="currentColor" viewbox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
         </svg> WhatsApp </button> <button class="share-button" onclick="shareToInstagram()" aria-label="Bagikan ke Instagram">
         <svg class="share-icon" fill="currentColor" viewbox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
         </svg> Instagram </button> <button class="share-button" onclick="copyLink()" aria-label="Salin tautan">
         <svg class="share-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
         </svg> Salin Link </button>
       </div>
      </div>
     </div>
    </article><!-- Related Articles -->
    <section class="related-section" data-aos="fade-up" data-aos-duration="650">
     <h2 class="section-title">Berita Terkait</h2>
     <div class="related-grid" data-aos-group="fade-up" data-aos-cols="2"><a href="#" class="related-card">
       <div class="related-image"><img src="https://picsum.photos/seed/related1/600/360" alt="Artikel terkait 1" loading="lazy" onerror="this.style.background='linear-gradient(135deg, rgba(139, 29, 44, 0.08), rgba(242, 183, 5, 0.08))'; this.alt='Gambar tidak tersedia';">
       </div>
       <div class="related-content"><span class="related-category">Penelitian</span>
        <h3 class="related-title">Seminar Nasional: Sosiologi Kesehatan dalam Perspektif Post-Pandemi</h3>
        <div class="related-date">
         <svg class="meta-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
         </svg> 10 Januari 2024
        </div>
       </div></a> <a href="#" class="related-card">
       <div class="related-image"><img src="https://picsum.photos/seed/related2/600/360" alt="Artikel terkait 2" loading="lazy" onerror="this.style.background='linear-gradient(135deg, rgba(139, 29, 44, 0.08), rgba(242, 183, 5, 0.08))'; this.alt='Gambar tidak tersedia';">
       </div>
       <div class="related-content"><span class="related-category">Akademik</span>
        <h3 class="related-title">Workshop Metodologi Penelitian Kualitatif untuk Mahasiswa</h3>
        <div class="related-date">
         <svg class="meta-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
         </svg> 3 Januari 2024
        </div>
       </div></a>
     </div>
    </section>
   </main>
  </div>
  <script>
        // Share Functions
        function shareToFacebook() {
            const url = encodeURIComponent(window.location.href);
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank', 'noopener,noreferrer');
        }
        
        function shareToTwitter() {
            const url = encodeURIComponent(window.location.href);
            const text = encodeURIComponent(document.getElementById('articleTitle').textContent);
            window.open(`https://twitter.com/intent/tweet?url=${url}&text=${text}`, '_blank', 'noopener,noreferrer');
        }
        
        function shareToWhatsApp() {
            const url = encodeURIComponent(window.location.href);
            const text = encodeURIComponent(document.getElementById('articleTitle').textContent);
            window.open(`https://wa.me/?text=${text}%20${url}`, '_blank', 'noopener,noreferrer');
        }
        
        function shareToInstagram() {
            // Instagram tidak mendukung sharing langsung via URL
            // Salin link dan tampilkan notifikasi
            const url = window.location.href;
            
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url).then(() => {
                    showInstagramNotification();
                }).catch(err => {
                    fallbackCopyForInstagram(url);
                });
            } else {
                fallbackCopyForInstagram(url);
            }
        }
        
        function fallbackCopyForInstagram(url) {
            const textarea = document.createElement('textarea');
            textarea.value = url;
            textarea.style.position = 'fixed';
            textarea.style.opacity = '0';
            document.body.appendChild(textarea);
            textarea.select();
            
            try {
                document.execCommand('copy');
                showInstagramNotification();
            } catch (err) {
                console.error('Failed to copy link for Instagram');
            }
            
            document.body.removeChild(textarea);
        }
        
        function showInstagramNotification() {
            const notification = document.createElement('div');
            notification.innerHTML = `
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <svg style="width: 20px; height: 20px; flex-shrink: 0;" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                    <div style="flex: 1;">
                        <div style="font-weight: 700; margin-bottom: 0.25rem;">✓ Link berhasil disalin!</div>
                        <div style="font-size: 0.8125rem; opacity: 0.9;">Buka Instagram dan paste link di bio atau story Anda</div>
                    </div>
                </div>
            `;
            notification.style.cssText = `
                position: fixed;
                bottom: 2rem;
                right: 2rem;
                left: 2rem;
                max-width: 400px;
                margin: 0 auto;
                background: linear-gradient(135deg, #E1306C, #C13584, #833AB4);
                color: white;
                padding: 1.25rem 1.5rem;
                border-radius: 12px;
                font-weight: 600;
                font-size: 0.875rem;
                box-shadow: 0 8px 24px rgba(193, 53, 132, 0.4);
                z-index: 1000;
                animation: slideInUp 0.3s ease-out;
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideOutDown 0.3s ease-out';
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 4000);
        }
        
        function copyLink() {
            const url = window.location.href;
            
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url).then(() => {
                    showCopyNotification();
                }).catch(err => {
                    fallbackCopyLink(url);
                });
            } else {
                fallbackCopyLink(url);
            }
        }
        
        function fallbackCopyLink(url) {
            const textarea = document.createElement('textarea');
            textarea.value = url;
            textarea.style.position = 'fixed';
            textarea.style.opacity = '0';
            document.body.appendChild(textarea);
            textarea.select();
            
            try {
                document.execCommand('copy');
                showCopyNotification();
            } catch (err) {
                console.error('Failed to copy link');
            }
            
            document.body.removeChild(textarea);
        }
        
        function showCopyNotification() {
            const notification = document.createElement('div');
            notification.textContent = '✓ Link berhasil disalin!';
            notification.style.cssText = `
                position: fixed;
                bottom: 2rem;
                right: 2rem;
                background: ${defaultConfig.primary_color};
                color: white;
                padding: 1rem 1.5rem;
                border-radius: 12px;
                font-weight: 700;
                font-size: 0.875rem;
                box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
                z-index: 1000;
                animation: slideInUp 0.3s ease-out;
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideOutDown 0.3s ease-out';
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 2500);
        }
        
        // Add animation keyframes
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideInUp {
                from {
                    transform: translateY(100%);
                    opacity: 0;
                }
                to {
                    transform: translateY(0);
                    opacity: 1;
                }
            }
            @keyframes slideOutDown {
                from {
                    transform: translateY(0);
                    opacity: 1;
                }
                to {
                    transform: translateY(100%);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);

    </script>

 <?php get_footer(); ?>