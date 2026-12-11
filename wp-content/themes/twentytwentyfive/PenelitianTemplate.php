<?php

/**
 * Template Name: PenelitianTemplate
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
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-dark);
            line-height: 1.7;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Crimson Pro', Georgia, serif;
            color: var(--color-primary);
            font-weight: 700;
            line-height: 1.3;
        }
        
        /* Scrollbar */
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
            padding: 5rem 0 4rem;
        }
        
        .hero-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.08;
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(255,255,255,0.1) 1px, transparent 1px),
                radial-gradient(circle at 80% 80%, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 50px 50px;
        }
        
        .hero-glow {
            position: absolute;
            top: -30%;
            right: -15%;
            width: 60%;
            height: 160%;
            background: radial-gradient(circle, rgba(242, 183, 5, 0.2) 0%, transparent 70%);
            animation: pulse-glow 10s ease-in-out infinite;
        }
        
        @keyframes pulse-glow {
            0%, 100% { opacity: 0.4; transform: scale(1) rotate(0deg); }
            50% { opacity: 0.7; transform: scale(1.15) rotate(5deg); }
        }
        
        /* Breadcrumb */
        .breadcrumb-wrapper {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            font-size: 0.875rem;
            color: rgba(255,255,255,0.8);
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }
        
        .breadcrumb-wrapper a {
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .breadcrumb-wrapper a:hover {
            color: var(--color-accent);
            transform: translateX(-2px);
        }
        
        /* Control Panel */
        .control-panel {
            background: var(--surface-white);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            margin-bottom: 2.5rem;
        }
        
        .control-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.25rem;
        }
        
        @media (min-width: 768px) {
            .control-grid {
                grid-template-columns: 2fr 1fr 1fr 1fr;
            }
        }
        
        .control-item {
            display: flex;
            flex-direction: column;
            gap: 0.625rem;
        }
        
        .control-label {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .control-label-icon {
            width: 18px;
            height: 18px;
            color: var(--color-primary);
        }
        
        /* Search Input */
        .search-container {
            position: relative;
        }
        
        .search-input {
            width: 100%;
            padding: 0.875rem 1rem 0.875rem 3rem;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 0.9375rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: var(--surface-white);
            color: var(--text-dark);
        }
        
        .search-input:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 4px rgba(139, 29, 44, 0.1);
            transform: translateY(-1px);
        }
        
        .search-input::placeholder {
            color: var(--text-muted);
        }
        
        .search-icon {
            position: absolute;
            left: 1rem;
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
        .custom-select {
            width: 100%;
            padding: 0.875rem 2.5rem 0.875rem 1rem;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 0.9375rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--surface-white);
            color: var(--text-dark);
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 20px;
        }
        
        .custom-select:hover {
            border-color: var(--color-primary);
        }
        
        .custom-select:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 4px rgba(139, 29, 44, 0.1);
        }
        
        /* Table Container */
        .table-wrapper {
            background: var(--surface-white);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        }
        
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            overflow-y: hidden;
        }
        
        /* Table Styles */
        .research-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 0.9375rem;
        }
        
        .research-table thead {
            background: linear-gradient(135deg, var(--color-primary) 0%, #6d161f 100%);
            position: sticky;
            top: 0;
            z-index: 10;
        }
        
        .research-table thead th {
            padding: 1.25rem 1.5rem;
            text-align: left;
            font-weight: 700;
            color: white;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            white-space: nowrap;
            border-bottom: 3px solid var(--color-accent);
        }
        
        .research-table thead th:first-child {
            border-top-left-radius: 0;
        }
        
        .research-table thead th:last-child {
            border-top-right-radius: 0;
        }
        
        .research-table tbody tr {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-bottom: 1px solid #f3f4f6;
        }
        
        .research-table tbody tr:hover {
            background: linear-gradient(to right, rgba(139, 29, 44, 0.03), rgba(242, 183, 5, 0.03));
            transform: scale(1.005);
            box-shadow: 0 2px 8px rgba(139, 29, 44, 0.08);
        }
        
        .research-table tbody td {
            padding: 1.25rem 1.5rem;
            color: var(--text-dark);
            vertical-align: middle;
        }
        
        .team-cell {
            font-weight: 600;
            color: var(--color-primary);
            max-width: 250px;
        }
        
        .year-cell {
            font-weight: 700;
            color: var(--color-accent);
            white-space: nowrap;
        }
        
        .title-cell {
            line-height: 1.6;
            max-width: 400px;
        }
        
        .action-cell {
            white-space: nowrap;
        }
        
        /* Document Link Button */
        .doc-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.625rem 1.25rem;
            background: linear-gradient(135deg, var(--color-primary), #6d161f);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 8px rgba(139, 29, 44, 0.2);
        }
        
        .doc-link:hover {
            background: linear-gradient(135deg, #6d161f, var(--color-primary));
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 6px 16px rgba(139, 29, 44, 0.3);
        }
        
        .doc-link:active {
            transform: translateY(0) scale(1);
        }
        
        .doc-link-icon {
            width: 16px;
            height: 16px;
        }
        
        /* Year Badge */
        .year-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.375rem 0.875rem;
            background: linear-gradient(135deg, var(--color-accent), #d9a504);
            color: var(--text-dark);
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.8125rem;
        }
        
        .year-badge-icon {
            width: 14px;
            height: 14px;
        }
        
        /* Pagination */
        .pagination-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 2rem;
            background: #fafafa;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .pagination-info {
            font-size: 0.875rem;
            color: var(--text-muted);
            font-weight: 500;
        }
        
        .pagination-controls {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .page-btn {
            padding: 0.5rem 1rem;
            border: 2px solid #e5e7eb;
            background: var(--surface-white);
            color: var(--text-dark);
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        
        .page-btn:hover:not(:disabled) {
            border-color: var(--color-primary);
            background: var(--color-primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(139, 29, 44, 0.2);
        }
        
        .page-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }
        
        .page-btn.active {
            background: var(--color-primary);
            color: white;
            border-color: var(--color-primary);
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 5rem 2rem;
        }
        
        .empty-state-icon {
            width: 100px;
            height: 100px;
            margin: 0 auto 2rem;
            color: var(--color-primary);
            opacity: 0.2;
        }
        
        .empty-state h3 {
            font-size: 1.75rem;
            color: var(--text-dark);
            margin-bottom: 0.75rem;
        }
        
        .empty-state p {
            font-size: 1rem;
            color: var(--text-muted);
            max-width: 400px;
            margin: 0 auto;
        }
        
        /* Export Button */
        .export-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.625rem;
            padding: 0.875rem 1.75rem;
            background: linear-gradient(135deg, #10B981, #059669);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 0.9375rem;
            font-weight: 600;
            font-family: 'Plus Jakarta Sans', sans-serif;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
        }
        
        .export-btn:hover {
            background: linear-gradient(135deg, #059669, #047857);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.35);
        }
        
        .export-btn:active {
            transform: translateY(0);
        }
        
        .export-icon {
            width: 20px;
            height: 20px;
        }
        
        /* Loading State */
        .loading-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.95);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 100;
            border-radius: 20px;
        }
        
        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 4px solid #f3f4f6;
            border-top-color: var(--color-primary);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .hero-section {
                padding: 4rem 0 3rem;
            }
            
            .research-table {
                font-size: 0.875rem;
            }
            
            .research-table thead th,
            .research-table tbody td {
                padding: 1rem 1.25rem;
            }
        }
        
        @media (max-width: 768px) {
            .hero-section {
                padding: 3rem 0 2.5rem;
            }
            
            .control-panel {
                padding: 1.5rem;
            }
            
            .research-table thead th,
            .research-table tbody td {
                padding: 0.875rem 1rem;
            }
            
            .research-table {
                font-size: 0.8125rem;
            }
            
            .team-cell {
                max-width: 180px;
            }
            
            .title-cell {
                max-width: 250px;
            }
            
            .pagination-wrapper {
                padding: 1.25rem 1.5rem;
                flex-direction: column;
                text-align: center;
            }
            

        }
        
        @media (max-width: 640px) {
            .doc-link {
                padding: 0.5rem 1rem;
                font-size: 0.8125rem;
            }
            
            .year-badge {
                padding: 0.25rem 0.625rem;
                font-size: 0.75rem;
            }
            
            .page-btn {
                padding: 0.375rem 0.75rem;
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
            .control-panel,
            .pagination-wrapper,
            .breadcrumb-wrapper {
                display: none;
            }
            
            .table-wrapper {
                box-shadow: none;
                border: 1px solid #ddd;
            }
            
            .research-table tbody tr:hover {
                background: none;
                transform: none;
            }
        }
    </style>
  
  <div class="w-full h-full"><!-- Hero Section -->
   <main class="py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"><!-- Control Panel -->
     <div class="control-panel" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100">
      <div class="control-grid"><!-- Search -->
       <div class="control-item"><label for="searchInput" class="control-label">
         <svg class="control-label-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
         </svg><span>Pencarian</span> </label>
        <div class="search-container"><input type="text" id="searchInput" class="search-input" placeholder="Cari penelitian berdasarkan nama tim, judul..." aria-label="Cari penelitian">
         <svg class="search-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
         </svg>
        </div>
       </div><!-- Year Filter -->
       <div class="control-item"><label for="yearFilter" class="control-label">
         <svg class="control-label-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
         </svg><span id="filterLabel">Filter Tahun</span> </label> <select id="yearFilter" class="custom-select" aria-label="Filter berdasarkan tahun"> <option value="all">Semua Tahun</option> </select>
       </div><!-- Show Entries -->
       <div class="control-item"><label for="showEntries" class="control-label">
         <svg class="control-label-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
         </svg><span id="showLabel">Tampilkan</span> </label> <select id="showEntries" class="custom-select" aria-label="Jumlah data per halaman"> <option value="10">10 data</option> <option value="25">25 data</option> <option value="50">50 data</option> <option value="100">100 data</option> </select>
       </div><!-- Export Button -->
       <div class="control-item"><label class="control-label" style="opacity: 0; pointer-events: none;"> <span>Aksi</span> </label> <button id="exportExcelBtn" class="export-btn" style="width: 100%;" aria-label="Ekspor data ke Excel">
         <svg class="export-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
         </svg><span>Ekspor Excel</span> </button>
       </div>
      </div>
     </div><!-- Table -->
     <div class="table-wrapper" data-aos="fade-up" data-aos-duration="650" data-aos-delay="150">
      <div class="table-responsive" id="tableContainer" style="position: relative;">
       <table class="research-table" role="table">
        <thead>
         <tr>
          <th scope="col">No</th>
          <th scope="col">Nama Tim</th>
          <th scope="col">Tahun</th>
          <th scope="col">Judul Penelitian</th>
          <th scope="col">Dokumen</th>
         </tr>
        </thead>
        <tbody id="tableBody"><!-- Data will be inserted here by JavaScript -->
        </tbody>
       </table>
      </div><!-- Pagination -->
      <div class="pagination-wrapper" id="paginationWrapper" style="display: none;">
       <div class="pagination-info" id="paginationInfo"></div>
       <div class="pagination-controls" id="paginationControls"><button class="page-btn" id="prevBtn" aria-label="Halaman sebelumnya">
         <svg width="16" height="16" fill="none" stroke="currentColor" viewbox="0 0 24 24" style="display: inline; vertical-align: middle; margin-right: 4px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
         </svg> Prev </button>
        <div id="pageNumbers" style="display: flex; gap: 0.5rem;"></div><button class="page-btn" id="nextBtn" aria-label="Halaman berikutnya"> Next 
         <svg width="16" height="16" fill="none" stroke="currentColor" viewbox="0 0 24 24" style="display: inline; vertical-align: middle; margin-left: 4px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
         </svg></button>
       </div>
      </div>
     </div>
    </div>
   </main>
  </div><!-- SheetJS Library for Excel Export -->
  <script src="https://cdn.sheetjs.com/xlsx-0.20.1/package/dist/xlsx.full.min.js"></script>
  <script>
        // Research Data Dinamis dari Database
        const researchData = <?php echo wp_json_encode(function_exists('sosiologi_get_penelitian_items') ? sosiologi_get_penelitian_items() : array()); ?>;
        

        // Global state
        let currentPage = 1;
        let itemsPerPage = 10;
        let filteredData = [...researchData];
        
        // Populate year filter
        function populateYearFilter() {
            const yearFilter = document.getElementById('yearFilter');
            const years = [...new Set(researchData.map(item => item.year))].sort((a, b) => b - a);
            
            years.forEach(year => {
                const option = document.createElement('option');
                option.value = year;
                option.textContent = year;
                yearFilter.appendChild(option);
            });
        }
        
        // Export to Excel function
        function exportToExcel() {
            // Prepare data for export
            const dataToExport = filteredData.map((item, index) => ({
                'No': index + 1,
                'Nama Tim': item.team,
                'Tahun': item.year,
                'Judul Penelitian': item.title,
                'Link Dokumen': item.link
            }));
            
            // Create workbook and worksheet
            const wb = XLSX.utils.book_new();
            const ws = XLSX.utils.json_to_sheet(dataToExport);
            
            // Set column widths
            ws['!cols'] = [
                { wch: 5 },   // No
                { wch: 35 },  // Nama Tim
                { wch: 10 },  // Tahun
                { wch: 60 },  // Judul Penelitian
                { wch: 50 }   // Link Dokumen
            ];
            
            // Add worksheet to workbook
            XLSX.utils.book_append_sheet(wb, ws, 'Penelitian');
            
            // Generate filename with current date
            const today = new Date();
            const dateStr = today.toISOString().split('T')[0];
            const filename = `Data_Penelitian_${dateStr}.xlsx`;
            
            // Save file
            XLSX.writeFile(wb, filename);
        }
        
        // Render table
        function renderTable() {
            const tableBody = document.getElementById('tableBody');
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const paginatedData = filteredData.slice(startIndex, endIndex);
            
            if (paginatedData.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <svg class="empty-state-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <h3 id="noDataTitle">Tidak Ada Data</h3>
                                <p id="noDataMessage">Tidak ada penelitian yang ditemukan sesuai filter pencarian Anda</p>
                            </div>
                        </td>
                    </tr>
                `;
                updatePagination();
                return;
            }
            
            tableBody.innerHTML = paginatedData.map((item, index) => `
                <tr>
                    <td style="font-weight: 600;">${startIndex + index + 1}</td>
                    <td class="team-cell">${item.team}</td>
                    <td class="year-cell">
                        <span class="year-badge">
                            <svg class="year-badge-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            ${item.year}
                        </span>
                    </td>
                    <td class="title-cell">${item.title}</td>
                    <td class="action-cell">
                        <a href="${item.link}" class="doc-link" target="_blank" rel="noopener noreferrer" aria-label="Lihat dokumen ${item.title}">
                            <svg class="doc-link-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Lihat
                        </a>
                    </td>
                </tr>
            `).join('');
            
            updatePagination();
        }
        
        // Update pagination
        function updatePagination() {
            const totalPages = Math.ceil(filteredData.length / itemsPerPage);
            const paginationWrapper = document.getElementById('paginationWrapper');
            const paginationControls = document.getElementById('paginationControls');
            const paginationInfo = document.getElementById('paginationInfo');
            const pageNumbers = document.getElementById('pageNumbers');
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');

            if (filteredData.length === 0) {
                if (paginationWrapper) paginationWrapper.style.display = 'none';
                if (paginationInfo) paginationInfo.textContent = '';
                if (pageNumbers) pageNumbers.innerHTML = '';
                if (prevBtn) prevBtn.disabled = true;
                if (nextBtn) nextBtn.disabled = true;
                return;
            }

            if (paginationWrapper) paginationWrapper.style.display = '';
            if (paginationControls) paginationControls.style.display = totalPages > 1 ? '' : 'none';

            const startIndex = (currentPage - 1) * itemsPerPage + 1;
            const endIndex = Math.min(currentPage * itemsPerPage, filteredData.length);
            
            if (paginationInfo) {
                paginationInfo.textContent = `Menampilkan ${startIndex}-${endIndex} dari ${filteredData.length} data`;
            }
            
            // Update page numbers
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
                    pageBtn.className = `page-btn ${i === currentPage ? 'active' : ''}`;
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
            
            // Update prev/next buttons
            if (prevBtn) {
                prevBtn.disabled = currentPage === 1;
            }
            if (nextBtn) {
                nextBtn.disabled = currentPage === totalPages || totalPages === 0;
            }
        }
        
        // Scroll to top of table
        function scrollToTop() {
            const tableWrapper = document.querySelector('.table-wrapper');
            if (tableWrapper) {
                tableWrapper.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }
        
        // Filter and search
        function applyFilters() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase().trim();
            const selectedYear = document.getElementById('yearFilter').value;
            
            filteredData = researchData.filter(item => {
                const matchesSearch = searchTerm === '' || 
                    item.team.toLowerCase().includes(searchTerm) ||
                    item.title.toLowerCase().includes(searchTerm);
                
                const matchesYear = selectedYear === 'all' || item.year.toString() === selectedYear;
                
                return matchesSearch && matchesYear;
            });
            
            currentPage = 1;
            renderTable();
        }
        
        // Event listeners
        document.getElementById('searchInput').addEventListener('input', applyFilters);
        document.getElementById('yearFilter').addEventListener('change', applyFilters);
        
        document.getElementById('exportExcelBtn').addEventListener('click', exportToExcel);
        
        document.getElementById('showEntries').addEventListener('change', (e) => {
            itemsPerPage = parseInt(e.target.value);
            currentPage = 1;
            renderTable();
        });
        
        document.getElementById('prevBtn').addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                renderTable();
                scrollToTop();
            }
        });
        
        document.getElementById('nextBtn').addEventListener('click', () => {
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