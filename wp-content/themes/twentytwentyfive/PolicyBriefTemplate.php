<?php

/**
 * Template Name: PolicyBriefTemplate
 */

get_header();

// PERBAIKAN UTAMA: sebelumnya halaman ini menampilkan data contoh (dummy) yang
// di-hardcode langsung di JavaScript, sama sekali tidak terhubung ke database.
// Sekarang datanya diambil dari post (kategori "Policy Brief") yang dikelola admin
// lewat wp-admin > Posts, lengkap dengan file PDF-nya
// (lihat fungsi sosiologi_get_policy_brief_items() di functions.php).
$pb_items = function_exists( 'sosiologi_get_policy_brief_items' ) ? sosiologi_get_policy_brief_items() : array();

?>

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
            line-height: 1.7;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Libre Baskerville', Georgia, serif;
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
            padding: 5rem 0 4rem;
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
            width: 350px;
            height: 350px;
            border-radius: 50%;
            filter: blur(70px);
            opacity: 0.18;
        }
        
        .hero-ornament-1 {
            top: -80px;
            right: -80px;
            background: radial-gradient(circle, var(--color-accent) 0%, transparent 70%);
            animation: float-ornament 14s ease-in-out infinite;
        }
        
        .hero-ornament-2 {
            bottom: -120px;
            left: -120px;
            background: radial-gradient(circle, rgba(255,255,255,0.25) 0%, transparent 70%);
            animation: float-ornament 16s ease-in-out infinite reverse;
        }
        
        @keyframes float-ornament {
            0%, 100% { 
                transform: translate(0, 0) scale(1);
            }
            50% { 
                transform: translate(25px, -25px) scale(1.08);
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
            margin-bottom: 2rem;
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
        
        /* Main Container */
        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 3.5rem 1.25rem;
        }
        
        /* Search & Filter Section */
        .search-filter-section {
            background: var(--surface-white);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: var(--shadow-md);
            margin-bottom: 3rem;
            border: 1px solid rgba(139, 29, 44, 0.08);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .search-filter-section:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-2px);
        }
        
        .search-filter-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
            align-items: end;
        }
        
        @media (min-width: 768px) {
            .search-filter-grid {
                grid-template-columns: 2fr 1fr;
            }
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
        }
        
        .form-label {
            font-size: 0.875rem;
            font-weight: 700;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            letter-spacing: 0.02em;
        }
        
        .label-icon {
            width: 18px;
            height: 18px;
            color: var(--color-primary);
        }
        
        /* Search Input */
        .search-wrapper {
            position: relative;
        }
        
        .search-input {
            width: 100%;
            padding: 1rem 1.25rem 1rem 3.25rem;
            border: 2px solid #e2e8f0;
            border-radius: 14px;
            font-size: 0.9375rem;
            font-family: 'Outfit', sans-serif;
            background: var(--surface-white);
            color: var(--text-dark);
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 500;
        }
        
        .search-input:hover {
            border-color: #cbd5e1;
            box-shadow: 0 0 0 3px rgba(139, 29, 44, 0.04);
        }
        
        .search-input:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 4px rgba(139, 29, 44, 0.1);
            transform: translateY(-1px);
        }
        
        .search-input::placeholder {
            color: var(--text-muted);
            font-weight: 400;
        }
        
        .search-icon {
            position: absolute;
            left: 1.1rem;
            top: 50%;
            transform: translateY(-50%);
            width: 20px;
            height: 20px;
            color: var(--text-muted);
            pointer-events: none;
            transition: color 0.3s ease;
        }
        
        .search-input:focus + .search-icon {
            color: var(--color-primary);
        }
        
        /* Select Input */
        .select-field {
            width: 100%;
            padding: 1rem 2.5rem 1rem 1.25rem;
            border: 2px solid #e2e8f0;
            border-radius: 14px;
            font-size: 0.9375rem;
            font-family: 'Outfit', sans-serif;
            background: var(--surface-white);
            color: var(--text-dark);
            cursor: pointer;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 500;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.9rem center;
            background-size: 20px;
        }
        
        .select-field:hover {
            border-color: var(--color-primary);
        }
        
        .select-field:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 4px rgba(139, 29, 44, 0.1);
        }
        
        /* Policy Brief Grid */
        .news-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        @media (min-width: 640px) {
            .news-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (min-width: 1024px) {
            .news-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        
        /* Policy Brief Card */
        .news-card {
            background: var(--surface-white);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(139, 29, 44, 0.06);
            display: flex;
            flex-direction: column;
            cursor: pointer;
        }
        
        .news-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-xl);
            border-color: var(--color-accent);
        }
        
        .news-card:hover .news-image img {
            transform: scale(1.08);
        }
        
        .news-card:hover .read-more-btn {
            background: var(--color-accent);
            color: var(--text-dark);
            transform: translateX(4px);
        }
        
        /* Policy Brief Cover */
        .news-image {
            position: relative;
            width: 100%;
            padding-top: 100%;
            overflow: hidden;
            background: linear-gradient(135deg, rgba(139, 29, 44, 0.08), rgba(242, 183, 5, 0.08));
        }
        
        .news-image img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .news-category-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
            padding: 0.45rem 1rem;
            background: rgba(139, 29, 44, 0.95);
            color: white;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            backdrop-filter: blur(8px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        
        .news-date-badge {
            position: absolute;
            bottom: 1rem;
            right: 1rem;
            padding: 0.5rem 0.9rem;
            background: rgba(255, 255, 255, 0.95);
            color: var(--color-primary);
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            backdrop-filter: blur(8px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        }
        
        .date-icon {
            width: 14px;
            height: 14px;
        }
        
        /* Policy Brief Content */
        .news-content {
            padding: 1.75rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            flex: 1;
        }
        
        .news-meta {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            font-size: 0.8125rem;
            color: var(--text-muted);
            font-weight: 600;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }
        
        .meta-icon {
            width: 15px;
            height: 15px;
            color: var(--color-primary);
        }
        
        .news-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--color-primary);
            line-height: 1.4;
            margin-bottom: 0.75rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            transition: color 0.3s ease;
        }
        
        .news-card:hover .news-title {
            color: var(--color-accent);
        }
        
        .news-excerpt {
            font-size: 0.9375rem;
            color: var(--text-muted);
            line-height: 1.7;
            margin-bottom: 1.25rem;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            flex: 1;
        }
        
        /* Read More Button */
        .read-more-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.75rem 1.5rem;
            background: var(--color-primary);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 700;
            font-family: 'Outfit', sans-serif;
            cursor: pointer;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            align-self: flex-start;
            letter-spacing: 0.02em;
        }
        
        .read-more-icon {
            width: 16px;
            height: 16px;
            transition: transform 0.3s ease;
        }
        
        .news-card:hover .read-more-icon {
            transform: translateX(3px);
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 5rem 2rem;
            background: var(--surface-white);
            border-radius: 20px;
            box-shadow: var(--shadow-md);
        }
        
        .empty-icon {
            width: 100px;
            height: 100px;
            margin: 0 auto 2rem;
            color: var(--color-primary);
            opacity: 0.15;
        }
        
        .empty-state h3 {
            font-size: 1.75rem;
            color: var(--text-dark);
            margin-bottom: 0.75rem;
            font-family: 'Libre Baskerville', serif;
        }
        
        .empty-state p {
            font-size: 1rem;
            color: var(--text-muted);
            max-width: 400px;
            margin: 0 auto;
            font-weight: 500;
        }
        
        /* Pagination */
        .pagination-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.75rem;
            margin-top: 3rem;
            flex-wrap: wrap;
        }
        
        .page-button {
            padding: 0.75rem 1.25rem;
            border: 2px solid #e2e8f0;
            background: var(--surface-white);
            color: var(--text-dark);
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: 'Outfit', sans-serif;
        }
        
        .page-button:hover:not(:disabled) {
            border-color: var(--color-primary);
            background: var(--color-primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 14px rgba(139, 29, 44, 0.28);
        }
        
        .page-button:disabled {
            opacity: 0.3;
            cursor: not-allowed;
        }
        
        .page-button.active {
            background: var(--color-primary);
            color: white;
            border-color: var(--color-primary);
            box-shadow: 0 4px 14px rgba(139, 29, 44, 0.28);
        }
        
        /* Responsive Design */
        @media (max-width: 1024px) {
            .hero-section {
                padding: 4.5rem 0 3.5rem;
            }
            
            .main-container {
                padding: 3rem 1rem;
            }
        }
        
        @media (max-width: 768px) {
            .hero-section {
                padding: 4rem 0 3rem;
            }
            
            .search-filter-section {
                padding: 1.75rem;
            }
            
            .news-content {
                padding: 1.5rem;
            }
            
            .news-title {
                font-size: 1.125rem;
            }
        }
        
        @media (max-width: 640px) {
            .search-filter-section {
                padding: 1.5rem;
            }
            
            .pagination-container {
                gap: 0.5rem;
            }
            
            .page-button {
                padding: 0.65rem 1rem;
                font-size: 0.8125rem;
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
        button:focus-visible,
        input:focus-visible,
        select:focus-visible {
            outline: 3px solid var(--color-accent);
            outline-offset: 3px;
        }
        
        /* Print Styles */
        @media print {
            .hero-section,
            .search-filter-section,
            .pagination-container,
            .breadcrumb {
                display: none;
            }
            
            .news-card {
                break-inside: avoid;
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }
    </style>

  <div class="w-full h-full"><!-- Hero Section -->
   
   <main class="main-container"><!-- Search & Filter Section -->
    <div class="search-filter-section" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100">
     <div class="search-filter-grid"><!-- Search -->
      <div class="form-group"><label for="searchInput" class="form-label">
        <svg class="label-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg><span>Cari Policy Brief</span> </label>
       <div class="search-wrapper"><input type="text" id="searchInput" class="search-input" placeholder="Cari policy brief berdasarkan judul atau isu..." aria-label="Cari policy brief">
        <svg class="search-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
       </div>
      </div><!-- Year Filter -->
      <div class="form-group"><label for="yearFilter" class="form-label">
        <svg class="label-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg><span>Tahun</span> </label> <select id="yearFilter" class="select-field" aria-label="Filter berdasarkan tahun"> <option value="all">Semua Tahun</option> </select>
      </div>
     </div>
    </div><!-- Policy Brief Grid -->
    <div id="newsGrid" class="news-grid"><!-- Policy brief cards will be inserted here -->
    </div><!-- Pagination -->
    <div id="paginationContainer" class="pagination-container"><!-- Pagination buttons will be inserted here -->
    </div>
   </main>
  </div>
  <script>
        // PERBAIKAN: data di bawah ini sekarang diambil langsung dari database
        // (post berkategori "Policy Brief", dikelola admin lewat wp-admin > Posts),
        // bukan lagi contoh/dummy yang ditulis manual seperti sebelumnya.
        const newsData = <?php echo wp_json_encode( array_values( $pb_items ) ); ?>;
        
        // Global State
        let currentPage = 1;
        const itemsPerPage = 9;
        let filteredNews = [...newsData];
        
        // Populate Year Filter
        function populateYearFilter() {
            const yearFilter = document.getElementById('yearFilter');
            const years = [...new Set(newsData.map(item => item.year))].sort((a, b) => b - a);
            
            years.forEach(year => {
                const option = document.createElement('option');
                option.value = year;
                option.textContent = year;
                yearFilter.appendChild(option);
            });
        }
        
        // Render Policy Brief Grid
        function renderNewsGrid() {
            const newsGrid = document.getElementById('newsGrid');
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const paginatedNews = filteredNews.slice(startIndex, endIndex);
            
            if (paginatedNews.length === 0) {
                newsGrid.innerHTML = `
                    <div class="empty-state" style="grid-column: 1 / -1;" data-aos="fade-in">
                        <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <h3>Tidak Ada Policy Brief</h3>
                        <p>Tidak ada policy brief yang ditemukan sesuai pencarian atau filter Anda</p>
                    </div>
                `;
                document.getElementById('paginationContainer').innerHTML = '';
                if (window.SosiologiUI) window.SosiologiUI.refreshAOS();
                return;
            }
            
            newsGrid.innerHTML = paginatedNews.map((brief, index) => `
                <article class="news-card" role="article" data-aos="fade-up" data-aos-duration="600" data-aos-delay="${(index % 3) * 100}">
                    <div class="news-image">
                        <img src="${brief.image}" alt="${brief.title}" loading="lazy" referrerpolicy="no-referrer" onerror="this.style.background='linear-gradient(135deg, rgba(139, 29, 44, 0.08), rgba(242, 183, 5, 0.08))'; this.alt='Gambar tidak tersedia';">
                        <span class="news-category-badge">${brief.category}</span>
                        <span class="news-date-badge">
                            <svg class="date-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            ${brief.year}
                        </span>
                    </div>
                    <div class="news-content">
                        <h3 class="news-title">${brief.title}</h3>
                        <p class="news-excerpt">${brief.excerpt}</p>
                        <button class="read-more-btn" onclick="navigateToBrief('${brief.link}')" aria-label="Unduh PDF ${brief.title}">
                            <span>Unduh PDF</span>
                            <svg class="read-more-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </button>
                    </div>
                </article>
            `).join('');
            
            renderPagination();
            if (window.SosiologiUI) window.SosiologiUI.refreshAOS();
        }
        
        // Navigate to Policy Brief PDF
        function navigateToBrief(link) {
            window.open(link, '_blank', 'noopener,noreferrer');
        }
        
        // Render Pagination
        function renderPagination() {
            const paginationContainer = document.getElementById('paginationContainer');
            const totalPages = Math.ceil(filteredNews.length / itemsPerPage);
            
            if (totalPages <= 1) {
                paginationContainer.innerHTML = '';
                return;
            }
            
            let paginationHTML = '';
            
            paginationHTML += `
                <button class="page-button" ${currentPage === 1 ? 'disabled' : ''} onclick="changePage(${currentPage - 1})" aria-label="Halaman sebelumnya">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: inline; vertical-align: middle; margin-right: 4px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Prev
                </button>
            `;
            
            const maxVisiblePages = 5;
            let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
            let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);
            
            if (endPage - startPage < maxVisiblePages - 1) {
                startPage = Math.max(1, endPage - maxVisiblePages + 1);
            }
            
            for (let i = startPage; i <= endPage; i++) {
                paginationHTML += `
                    <button class="page-button ${i === currentPage ? 'active' : ''}" onclick="changePage(${i})" aria-label="Halaman ${i}" aria-current="${i === currentPage ? 'page' : 'false'}">
                        ${i}
                    </button>
                `;
            }
            
            paginationHTML += `
                <button class="page-button" ${currentPage === totalPages ? 'disabled' : ''} onclick="changePage(${currentPage + 1})" aria-label="Halaman berikutnya">
                    Next
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: inline; vertical-align: middle; margin-left: 4px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            `;
            
            paginationContainer.innerHTML = paginationHTML;
        }
        
        // Change Page
        function changePage(page) {
            currentPage = page;
            renderNewsGrid();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
        
        // Apply Filters
        function applyFilters() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase().trim();
            const selectedYear = document.getElementById('yearFilter').value;
            
            filteredNews = newsData.filter(brief => {
                const matchesSearch = searchTerm === '' || 
                    brief.title.toLowerCase().includes(searchTerm) ||
                    brief.excerpt.toLowerCase().includes(searchTerm);
                
                const matchesYear = selectedYear === 'all' || brief.year.toString() === selectedYear;
                
                return matchesSearch && matchesYear;
            });
            
            currentPage = 1;
            renderNewsGrid();
        }
        
        // Event Listeners
        document.getElementById('searchInput').addEventListener('input', applyFilters);
        document.getElementById('yearFilter').addEventListener('change', applyFilters);
        
        // Initialize
        populateYearFilter();
        renderNewsGrid();

    </script>
 
<?php get_footer(); ?>