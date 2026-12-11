<?php

/**
 * Template Name: PangabdianTemplate
 */

get_header();

$sosiologi_pengabdian_items = function_exists( 'sosiologi_get_pengabdian_items' ) ? sosiologi_get_pengabdian_items( 'publish' ) : array();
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
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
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
            line-height: 1.25;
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
            background: linear-gradient(180deg, var(--color-primary), #6d161f);
            border-radius: 6px;
            border: 2px solid var(--bg-primary);
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #6d161f, var(--color-primary));
        }
        
        /* Hero Section */
        .hero-section {
            position: relative;
            background: linear-gradient(135deg, var(--color-primary) 0%, #6d161f 50%, #4a0f15 100%);
            padding: 6rem 0 5rem;
            overflow: hidden;
        }
        
        .hero-pattern {
            position: absolute;
            inset: 0;
            opacity: 0.06;
            background-image: 
                repeating-linear-gradient(45deg, transparent, transparent 35px, rgba(255,255,255,.05) 35px, rgba(255,255,255,.05) 70px),
                repeating-linear-gradient(-45deg, transparent, transparent 35px, rgba(255,255,255,.05) 35px, rgba(255,255,255,.05) 70px);
        }
        
        .hero-glow {
            position: absolute;
            top: -40%;
            right: -20%;
            width: 70%;
            height: 180%;
            background: radial-gradient(ellipse, rgba(242, 183, 5, 0.25) 0%, transparent 60%);
            animation: float-glow 12s ease-in-out infinite;
        }
        
        @keyframes float-glow {
            0%, 100% { 
                transform: translate(0, 0) scale(1) rotate(0deg);
                opacity: 0.4;
            }
            50% { 
                transform: translate(-30px, 20px) scale(1.1) rotate(3deg);
                opacity: 0.6;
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
            gap: 0.75rem;
            font-size: 0.9rem;
            color: rgba(255,255,255,0.85);
            margin-bottom: 2.5rem;
            flex-wrap: wrap;
        }
        
        .breadcrumb a {
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .breadcrumb a:hover {
            color: var(--color-accent);
            transform: translateX(-3px);
        }
        
        .breadcrumb-separator {
            color: rgba(255,255,255,0.5);
        }
        
        /* Main Container */
        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 3.5rem 1.5rem;
        }
        
        /* Control Panel */
        .control-panel {
            background: var(--surface-white);
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow: var(--shadow-md);
            margin-bottom: 2.5rem;
            transition: all 0.3s ease;
        }
        
        .control-panel:hover {
            box-shadow: var(--shadow-lg);
        }
        
        .control-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        
        @media (min-width: 768px) {
            .control-grid {
                grid-template-columns: 2fr 1fr 1fr;
            }
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }
        
        .form-label {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            letter-spacing: 0.01em;
        }
        
        .label-icon {
            width: 18px;
            height: 18px;
            color: var(--color-primary);
        }
        
        /* Input Styles */
        .search-wrapper {
            position: relative;
        }
        
        .input-field {
            width: 100%;
            padding: 0.95rem 1.25rem 0.95rem 3.25rem;
            border: 2.5px solid #e2e8f0;
            border-radius: 14px;
            font-size: 0.95rem;
            font-family: 'Inter', sans-serif;
            background: var(--surface-white);
            color: var(--text-dark);
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .input-field:hover {
            border-color: #cbd5e1;
        }
        
        .input-field:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 4px rgba(139, 29, 44, 0.08);
            transform: translateY(-1px);
        }
        
        .input-field::placeholder {
            color: var(--text-muted);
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
        
        .input-field:focus + .search-icon {
            color: var(--color-primary);
        }
        
        /* Select Styles */
        .select-field {
            width: 100%;
            padding: 0.95rem 3rem 0.95rem 1.25rem;
            border: 2.5px solid #e2e8f0;
            border-radius: 14px;
            font-size: 0.95rem;
            font-family: 'Inter', sans-serif;
            background: var(--surface-white);
            color: var(--text-dark);
            cursor: pointer;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2.5' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.9rem center;
            background-size: 22px;
        }
        
        .select-field:hover {
            border-color: #cbd5e1;
        }
        
        .select-field:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 4px rgba(139, 29, 44, 0.08);
        }
        
        /* Table Container */
        .table-container {
            background: var(--surface-white);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: all 0.3s ease;
        }
        
        .table-container:hover {
            box-shadow: var(--shadow-lg);
        }
        
        .table-scroll {
            width: 100%;
            overflow-x: auto;
            overflow-y: hidden;
        }
        
        /* Table Styles */
        .data-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 0.95rem;
        }
        
        .data-table thead {
            background: linear-gradient(135deg, var(--color-primary) 0%, #6d161f 100%);
            position: sticky;
            top: 0;
            z-index: 20;
        }
        
        .data-table thead th {
            padding: 1.4rem 1.75rem;
            text-align: left;
            font-weight: 700;
            color: white;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            white-space: nowrap;
            border-bottom: 4px solid var(--color-accent);
            font-family: 'Inter', sans-serif;
        }
        
        .data-table tbody tr {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-bottom: 1px solid #f1f5f9;
        }
        
        .data-table tbody tr:hover {
            background: linear-gradient(to right, rgba(139, 29, 44, 0.025), rgba(242, 183, 5, 0.025));
            transform: scale(1.002);
            box-shadow: 0 2px 12px rgba(139, 29, 44, 0.06);
        }
        
        .data-table tbody td {
            padding: 1.4rem 1.75rem;
            color: var(--text-dark);
            vertical-align: middle;
        }
        
        .col-number {
            font-weight: 700;
            color: var(--color-primary);
            font-size: 0.9rem;
        }
        
        .col-team {
            font-weight: 600;
            color: var(--text-dark);
            max-width: 280px;
            line-height: 1.6;
        }
        
        .col-year {
            font-weight: 700;
            white-space: nowrap;
        }
        
        .year-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: linear-gradient(135deg, var(--color-accent), #d9a504);
            color: var(--text-dark);
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.85rem;
            box-shadow: 0 2px 8px rgba(242, 183, 5, 0.25);
        }
        
        .year-icon {
            width: 16px;
            height: 16px;
        }
        
        .col-title {
            max-width: 450px;
            line-height: 1.7;
            color: #334155;
        }

        .col-jenis {
            white-space: nowrap;
        }

        .jenis-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.4rem 0.9rem;
            background: rgba(139, 29, 44, 0.08);
            color: var(--color-primary);
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.8rem;
            white-space: nowrap;
        }

        .col-tanggal {
            white-space: nowrap;
            color: #334155;
        }

        .col-lokasi {
            max-width: 220px;
            line-height: 1.6;
            color: #334155;
        }
        
        .col-action {
            white-space: nowrap;
        }
        
        /* Document Link */
        .doc-link {
            display: inline-flex;
            align-items: center;
            gap: 0.625rem;
            padding: 0.7rem 1.4rem;
            background: linear-gradient(135deg, var(--color-primary), #6d161f);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-size: 0.875rem;
            font-weight: 600;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 3px 12px rgba(139, 29, 44, 0.25);
        }
        
        .doc-link:hover {
            background: linear-gradient(135deg, #6d161f, var(--color-primary));
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 8px 20px rgba(139, 29, 44, 0.35);
        }
        
        .doc-link:active {
            transform: translateY(-1px) scale(1.01);
        }
        
        .doc-icon {
            width: 18px;
            height: 18px;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 5.5rem 2rem;
        }
        
        .empty-icon {
            width: 120px;
            height: 120px;
            margin: 0 auto 2.5rem;
            color: var(--color-primary);
            opacity: 0.15;
        }
        
        .empty-state h3 {
            font-size: 2rem;
            color: var(--text-dark);
            margin-bottom: 1rem;
        }
        
        .empty-state p {
            font-size: 1.05rem;
            color: var(--text-muted);
            max-width: 420px;
            margin: 0 auto;
        }
        
        /* Pagination */
        .pagination-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 2rem 2.5rem;
            background: #fafafa;
            flex-wrap: wrap;
            gap: 1.25rem;
        }
        
        .pagination-info {
            font-size: 0.9rem;
            color: var(--text-muted);
            font-weight: 500;
        }
        
        .pagination-controls {
            display: flex;
            align-items: center;
            gap: 0.625rem;
        }
        
        .page-button {
            padding: 0.625rem 1.125rem;
            border: 2.5px solid #e2e8f0;
            background: var(--surface-white);
            color: var(--text-dark);
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: 'Inter', sans-serif;
        }
        
        .page-button:hover:not(:disabled) {
            border-color: var(--color-primary);
            background: var(--color-primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 14px rgba(139, 29, 44, 0.25);
        }
        
        .page-button:disabled {
            opacity: 0.35;
            cursor: not-allowed;
        }
        
        .page-button.active {
            background: var(--color-primary);
            color: white;
            border-color: var(--color-primary);
            box-shadow: 0 4px 14px rgba(139, 29, 44, 0.25);
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .hero-section {
                padding: 5rem 0 4rem;
            }
            
            .main-container {
                padding: 3rem 1.25rem;
            }
        }
        
        @media (max-width: 768px) {
            .hero-section {
                padding: 4rem 0 3.5rem;
            }
            
            .control-panel {
                padding: 2rem;
            }
            
            .data-table {
                font-size: 0.875rem;
            }
            
            .data-table thead th,
            .data-table tbody td {
                padding: 1.1rem 1.25rem;
            }
            
            .col-team {
                max-width: 200px;
            }
            
            .col-title {
                max-width: 280px;
            }

            .col-lokasi {
                max-width: 160px;
            }
        }
        
        @media (max-width: 640px) {
            .control-panel {
                padding: 1.5rem;
            }
            
            .pagination-container {
                padding: 1.5rem 1.75rem;
                flex-direction: column;
                text-align: center;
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
            .control-panel,
            .pagination-container,
            .breadcrumb {
                display: none;
            }
            
            .table-container {
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }
    </style>
 
  <div class="w-full h-full"><!-- Hero Section -->
   <main class="main-container"><!-- Control Panel -->
    <div class="control-panel" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100">
     <div class="control-grid"><!-- Search -->
      <div class="form-group"><label for="searchInput" class="form-label">
        <svg class="label-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg><span>Pencarian</span> </label>
       <div class="search-wrapper"><input type="text" id="searchInput" class="input-field" placeholder="Cari berdasarkan nama, judul, jenis, atau lokasi..." aria-label="Cari pengabdian">
        <svg class="search-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
       </div>
      </div><!-- Year Filter -->
      <div class="form-group"><label for="yearFilter" class="form-label">
        <svg class="label-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
        </svg><span id="filterLabel">Filter Tahun</span> </label> <select id="yearFilter" class="select-field" aria-label="Filter berdasarkan tahun"> <option value="all">Semua Tahun</option> </select>
      </div><!-- Show Entries -->
      <div class="form-group"><label for="showEntries" class="form-label">
        <svg class="label-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
        </svg><span id="showLabel">Tampilkan</span> </label> <select id="showEntries" class="select-field" aria-label="Jumlah data per halaman"> <option value="10">10 data</option> <option value="25">25 data</option> <option value="50">50 data</option> <option value="100">100 data</option> </select>
      </div>
     </div>
    </div><!-- Table -->
    <div class="table-container" data-aos="fade-up" data-aos-duration="650" data-aos-delay="150">
     <div class="table-scroll">
      <table class="data-table" role="table">
       <thead>
        <tr>
         <th scope="col">No</th>
         <th scope="col">Nama</th>
         <th scope="col">Jenis Pengabdian</th>
         <th scope="col">Judul Pengabdian</th>
         <th scope="col">Tanggal Pelaksanaan</th>
         <th scope="col">Tahun</th>
         <th scope="col">Lokasi Pelaksanaan</th>
         <th scope="col">Dokumen</th>
        </tr>
       </thead>
       <tbody id="tableBody"><!-- Data will be inserted here -->
       </tbody>
      </table>
     </div><!-- Pagination -->
     <div class="pagination-container" id="paginationContainer" style="display: none;">
      <div class="pagination-info" id="paginationInfo"></div>
      <div class="pagination-controls" id="paginationControls"><button class="page-button" id="prevButton" aria-label="Halaman sebelumnya">
        <svg width="16" height="16" fill="none" stroke="currentColor" viewbox="0 0 24 24" style="display: inline; vertical-align: middle; margin-right: 4px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg> Prev </button>
       <div id="pageNumbers" style="display: flex; gap: 0.625rem;"></div><button class="page-button" id="nextButton" aria-label="Halaman berikutnya"> Next 
        <svg width="16" height="16" fill="none" stroke="currentColor" viewbox="0 0 24 24" style="display: inline; vertical-align: middle; margin-left: 4px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg></button>
      </div>
     </div>
    </div>
   </main>
  </div>
  <script>
        // Data Pengabdian — diisi dinamis dari CPT "pengabdian" lewat admin dashboard.
        const pengabdianRaw = <?php echo wp_json_encode( $sosiologi_pengabdian_items ); ?>;
        const pengabdianData = pengabdianRaw.map(function (item, index) {
            return {
                id: item.id || (index + 1),
                team: item.nama || '-',
                jenis: item.jenis || '-',
                year: item.tahun || '-',
                title: item.judul || '-',
                tanggal: item.tanggal || '-',
                lokasi: item.lokasi || '-',
                link: item.link || ''
            };
        });

        
        // Global State
        let currentPage = 1;
        let itemsPerPage = 10;
        let filteredData = [...pengabdianData];
        
        // Populate Year Filter
        function populateYearFilter() {
            const yearFilter = document.getElementById('yearFilter');
            const years = [...new Set(pengabdianData.map(item => item.year))].sort((a, b) => b - a);
            
            years.forEach(year => {
                const option = document.createElement('option');
                option.value = year;
                option.textContent = year;
                yearFilter.appendChild(option);
            });
        }
        
        // Render Table
        function renderTable() {
            const tableBody = document.getElementById('tableBody');
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const paginatedData = filteredData.slice(startIndex, endIndex);
            
            if (paginatedData.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <h3>Tidak Ada Data</h3>
                                <p>Tidak ada data pengabdian yang ditemukan sesuai filter pencarian Anda</p>
                            </div>
                        </td>
                    </tr>
                `;
                updatePagination();
                return;
            }
            
            tableBody.innerHTML = paginatedData.map((item, index) => `
                <tr>
                    <td class="col-number">${startIndex + index + 1}</td>
                    <td class="col-team">${item.team}</td>
                    <td class="col-jenis"><span class="jenis-badge">${item.jenis}</span></td>
                    <td class="col-title">${item.title}</td>
                    <td class="col-tanggal">${item.tanggal}</td>
                    <td class="col-year">
                        <span class="year-badge">
                            <svg class="year-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            ${item.year}
                        </span>
                    </td>
                    <td class="col-lokasi">${item.lokasi}</td>
                    <td class="col-action">
                        ${item.link ? `
                        <a href="${item.link}" class="doc-link" target="_blank" rel="noopener noreferrer" aria-label="Lihat dokumen ${item.title}">
                            <svg class="doc-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Lihat
                        </a>` : '<span style="color:#94a3b8;">-</span>'}
                    </td>
                </tr>
            `).join('');
            
            updatePagination();
        }
        
        // Update Pagination
        function updatePagination() {
            const totalPages = Math.ceil(filteredData.length / itemsPerPage);
            const paginationContainer = document.getElementById('paginationContainer');
            const paginationControls = document.getElementById('paginationControls');
            const paginationInfo = document.getElementById('paginationInfo');
            const pageNumbers = document.getElementById('pageNumbers');
            const prevButton = document.getElementById('prevButton');
            const nextButton = document.getElementById('nextButton');

            if (filteredData.length === 0) {
                if (paginationContainer) paginationContainer.style.display = 'none';
                if (paginationInfo) paginationInfo.textContent = '';
                if (pageNumbers) pageNumbers.innerHTML = '';
                if (prevButton) prevButton.disabled = true;
                if (nextButton) nextButton.disabled = true;
                return;
            }

            if (paginationContainer) paginationContainer.style.display = '';
            if (paginationControls) paginationControls.style.display = totalPages > 1 ? '' : 'none';

            const startIndex = (currentPage - 1) * itemsPerPage + 1;
            const endIndex = Math.min(currentPage * itemsPerPage, filteredData.length);
            
            if (paginationInfo) {
                paginationInfo.textContent = `Menampilkan ${startIndex}-${endIndex} dari ${filteredData.length} data`;
            }
            
            if (pageNumbers) {
                pageNumbers.innerHTML = '';
                const maxVisiblePages = 5;
                let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
                let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);
                
                if (endPage - startPage < maxVisiblePages - 1) {
                    startPage = Math.max(1, endPage - maxVisiblePages + 1);
                }
                
                for (let i = startPage; i <= endPage; i++) {
                    const pageBtn = document.createElement('button');
                    pageBtn.className = `page-button ${i === currentPage ? 'active' : ''}`;
                    pageBtn.textContent = i;
                    pageBtn.setAttribute('aria-label', `Halaman ${i}`);
                    pageBtn.setAttribute('aria-current', i === currentPage ? 'page' : 'false');
                    pageBtn.addEventListener('click', () => {
                        currentPage = i;
                        renderTable();
                        scrollToTop();
                    });
                    pageNumbers.appendChild(pageBtn);
                }
            }
            
            if (prevButton) {
                prevButton.disabled = currentPage === 1;
            }
            if (nextButton) {
                nextButton.disabled = currentPage === totalPages || totalPages === 0;
            }
        }
        
        // Scroll to Top
        function scrollToTop() {
            const tableContainer = document.querySelector('.table-container');
            if (tableContainer) {
                tableContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }
        
        // Apply Filters
        function applyFilters() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase().trim();
            const selectedYear = document.getElementById('yearFilter').value;
            
            filteredData = pengabdianData.filter(item => {
                const matchesSearch = searchTerm === '' || 
                    item.team.toLowerCase().includes(searchTerm) ||
                    item.title.toLowerCase().includes(searchTerm) ||
                    item.jenis.toLowerCase().includes(searchTerm) ||
                    item.lokasi.toLowerCase().includes(searchTerm);
                
                const matchesYear = selectedYear === 'all' || item.year.toString() === selectedYear;
                
                return matchesSearch && matchesYear;
            });
            
            currentPage = 1;
            renderTable();
        }
        
        // Event Listeners
        document.getElementById('searchInput').addEventListener('input', applyFilters);
        document.getElementById('yearFilter').addEventListener('change', applyFilters);
        
        document.getElementById('showEntries').addEventListener('change', (e) => {
            itemsPerPage = parseInt(e.target.value);
            currentPage = 1;
            renderTable();
        });
        
        document.getElementById('prevButton').addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                renderTable();
                scrollToTop();
            }
        });
        
        document.getElementById('nextButton').addEventListener('click', () => {
            const totalPages = Math.ceil(filteredData.length / itemsPerPage);
            if (currentPage < totalPages) {
                currentPage++;
                renderTable();
                scrollToTop();
            }
        });
        
        // Initialize
        populateYearFilter();
        renderTable();

    </script>

 <?php get_footer(); ?>