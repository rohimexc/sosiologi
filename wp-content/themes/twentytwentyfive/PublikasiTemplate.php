<?php

/**
 * Template Name: PublikasiTemplate
 */

get_header();

$sosiologi_publikasi_items = function_exists( 'sosiologi_get_publikasi_items' ) ? sosiologi_get_publikasi_items( 'publish' ) : array();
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
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 11px;
            height: 11px;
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
            padding: 5.5rem 0 4.5rem;
            overflow: hidden;
        }
        
        .hero-pattern {
            position: absolute;
            inset: 0;
            opacity: 0.07;
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(255,255,255,0.05) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(242,183,5,0.08) 0%, transparent 50%);
        }
        
        .hero-ornament {
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.15;
        }
        
        .hero-ornament-1 {
            top: -100px;
            right: -100px;
            background: radial-gradient(circle, var(--color-accent) 0%, transparent 70%);
            animation: float-ornament 15s ease-in-out infinite;
        }
        
        .hero-ornament-2 {
            bottom: -150px;
            left: -150px;
            background: radial-gradient(circle, rgba(255,255,255,0.3) 0%, transparent 70%);
            animation: float-ornament 18s ease-in-out infinite reverse;
        }
        
        @keyframes float-ornament {
            0%, 100% { 
                transform: translate(0, 0) scale(1);
            }
            50% { 
                transform: translate(30px, -30px) scale(1.1);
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
            gap: 0.7rem;
            font-size: 0.875rem;
            color: rgba(255,255,255,0.85);
            margin-bottom: 2.25rem;
            flex-wrap: wrap;
        }
        
        .breadcrumb a {
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
        }
        
        .breadcrumb a:hover {
            color: var(--color-accent);
            transform: translateX(-2px);
        }
        
        .breadcrumb-separator {
            color: rgba(255,255,255,0.45);
        }
        
        /* Main Container */
        .main-container {
            max-width: 1480px;
            margin: 0 auto;
            padding: 3.5rem 1.5rem;
        }
        
        /* Control Panel */
        .control-panel {
            background: var(--surface-white);
            border-radius: 22px;
            padding: 2.25rem;
            box-shadow: var(--shadow-md);
            margin-bottom: 2.5rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(139, 29, 44, 0.08);
        }
        
        .control-panel:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-2px);
        }
        
        .control-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
            align-items: end;
        }
        
        @media (min-width: 768px) {
            .control-grid {
                grid-template-columns: 2fr 1fr 1fr 1fr;
            }
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
        }
        
        .form-label {
            font-size: 0.875rem;
            font-weight: 700;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            letter-spacing: 0.015em;
        }
        
        .label-icon {
            width: 17px;
            height: 17px;
            color: var(--color-primary);
        }
        
        /* Input Styles */
        .search-wrapper {
            position: relative;
        }
        
        .input-field {
            width: 100%;
            padding: 0.9rem 1.15rem 0.9rem 3rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.9375rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--surface-white);
            color: var(--text-dark);
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 500;
        }
        
        .input-field:hover {
            border-color: #cbd5e1;
            box-shadow: 0 0 0 3px rgba(139, 29, 44, 0.04);
        }
        
        .input-field:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 4px rgba(139, 29, 44, 0.1);
            transform: translateY(-1px);
        }
        
        .input-field::placeholder {
            color: var(--text-muted);
            font-weight: 400;
        }
        
        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            width: 19px;
            height: 19px;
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
            padding: 0.9rem 2.75rem 0.9rem 1.15rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.9375rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--surface-white);
            color: var(--text-dark);
            cursor: pointer;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            appearance: none;
            font-weight: 500;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2.5' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.85rem center;
            background-size: 20px;
        }
        
        .select-field:hover {
            border-color: #cbd5e1;
            box-shadow: 0 0 0 3px rgba(139, 29, 44, 0.04);
        }
        
        .select-field:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 4px rgba(139, 29, 44, 0.1);
        }
        
        /* Stats Bar */
        .stats-bar {
            background: linear-gradient(135deg, rgba(139, 29, 44, 0.05), rgba(242, 183, 5, 0.05));
            border-radius: 16px;
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
            border-left: 5px solid var(--color-primary);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1.5rem;
        }
        
        .stat-item {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .stat-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--color-primary), #6d161f);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            box-shadow: 0 4px 12px rgba(139, 29, 44, 0.25);
        }
        
        .stat-icon svg {
            width: 24px;
            height: 24px;
        }
        
        .stat-content h3 {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--color-primary);
            margin-bottom: 0.15rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        
        .stat-content p {
            font-size: 0.875rem;
            color: var(--text-muted);
            font-weight: 600;
            letter-spacing: 0.02em;
        }
        
        /* Table Container */
        .table-container {
            background: var(--surface-white);
            border-radius: 22px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(139, 29, 44, 0.08);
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
            font-size: 0.9375rem;
        }
        
        .data-table thead {
            background: linear-gradient(135deg, var(--color-primary) 0%, #6d161f 100%);
            position: sticky;
            top: 0;
            z-index: 20;
        }
        
        .data-table thead th {
            padding: 1.35rem 1.65rem;
            text-align: left;
            font-weight: 800;
            color: white;
            font-size: 0.8125rem;
            letter-spacing: 0.08em;
            white-space: nowrap;
            border-bottom: 3px solid var(--color-accent);
            font-family: 'Plus Jakarta Sans', sans-serif;
            text-transform: uppercase;
        }
        
        .data-table tbody tr {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-bottom: 1px solid #f1f5f9;
        }
        
        .data-table tbody tr:hover {
            background: linear-gradient(to right, rgba(139, 29, 44, 0.03), rgba(242, 183, 5, 0.03));
            transform: scale(1.0015);
            box-shadow: 0 3px 14px rgba(139, 29, 44, 0.08);
        }
        
        .data-table tbody td {
            padding: 1.35rem 1.65rem;
            color: var(--text-dark);
            vertical-align: middle;
        }
        
        .col-number {
            font-weight: 800;
            color: var(--color-primary);
            font-size: 0.9375rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        
        .col-team {
            font-weight: 600;
            color: var(--text-dark);
            max-width: 260px;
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
            padding: 0.5rem 0.95rem;
            background: linear-gradient(135deg, var(--color-accent), #d9a504);
            color: var(--text-dark);
            border-radius: 10px;
            font-weight: 800;
            font-size: 0.8125rem;
            box-shadow: 0 3px 10px rgba(242, 183, 5, 0.3);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        
        .year-icon {
            width: 15px;
            height: 15px;
        }
        
        .col-title {
            max-width: 420px;
            line-height: 1.65;
            color: #334155;
            font-weight: 500;
        }
        
        .col-type {
            white-space: nowrap;
        }
        
        .type-badge {
            display: inline-block;
            padding: 0.45rem 0.9rem;
            border-radius: 8px;
            font-size: 0.8125rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        
        .type-jurnal {
            background: linear-gradient(135deg, #3B82F6, #2563EB);
            color: white;
            box-shadow: 0 3px 10px rgba(59, 130, 246, 0.3);
        }
        
        .type-buku {
            background: linear-gradient(135deg, #8B5CF6, #7C3AED);
            color: white;
            box-shadow: 0 3px 10px rgba(139, 92, 246, 0.3);
        }
        
        .type-prosiding {
            background: linear-gradient(135deg, #10B981, #059669);
            color: white;
            box-shadow: 0 3px 10px rgba(16, 185, 129, 0.3);
        }
        
        .type-chapter {
            background: linear-gradient(135deg, #F59E0B, #D97706);
            color: white;
            box-shadow: 0 3px 10px rgba(245, 158, 11, 0.3);
        }
        
        .col-publisher {
            max-width: 220px;
            font-weight: 500;
            color: #475569;
            line-height: 1.5;
        }
        
        .col-status {
            white-space: nowrap;
        }
        
        .status-badge {
            display: inline-block;
            padding: 0.45rem 0.9rem;
            border-radius: 8px;
            font-size: 0.8125rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #64748b, #475569);
            color: white;
            box-shadow: 0 3px 10px rgba(100, 116, 139, 0.3);
        }
        
        .col-action {
            white-space: nowrap;
        }
        
        .col-action .doc-link + .doc-link {
            margin-top: 0.5rem;
        }
        
        /* Document Link */
        .doc-link {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.7rem 1.35rem;
            background: linear-gradient(135deg, var(--color-primary), #6d161f);
            color: white;
            text-decoration: none;
            border-radius: 11px;
            font-size: 0.875rem;
            font-weight: 700;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 3px 12px rgba(139, 29, 44, 0.28);
            letter-spacing: 0.02em;
        }
        
        .doc-link:hover {
            background: linear-gradient(135deg, #6d161f, var(--color-primary));
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 8px 20px rgba(139, 29, 44, 0.4);
        }
        
        .doc-link:active {
            transform: translateY(-1px) scale(1.01);
        }
        
        .doc-icon {
            width: 17px;
            height: 17px;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 5rem 2rem;
        }
        
        .empty-icon {
            width: 110px;
            height: 110px;
            margin: 0 auto 2.25rem;
            color: var(--color-primary);
            opacity: 0.14;
        }
        
        .empty-state h3 {
            font-size: 1.875rem;
            color: var(--text-dark);
            margin-bottom: 0.9rem;
            font-family: 'Crimson Pro', serif;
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
            justify-content: space-between;
            align-items: center;
            padding: 2rem 2.25rem;
            background: linear-gradient(to right, #fafafa, #f5f5f5);
            flex-wrap: wrap;
            gap: 1.25rem;
        }
        
        .pagination-info {
            font-size: 0.875rem;
            color: var(--text-muted);
            font-weight: 600;
            letter-spacing: 0.015em;
        }
        
        .pagination-controls {
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }
        
        .page-button {
            padding: 0.6rem 1.05rem;
            border: 2px solid #e2e8f0;
            background: var(--surface-white);
            color: var(--text-dark);
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        
        .page-button:hover:not(:disabled) {
            border-color: var(--color-primary);
            background: var(--color-primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 14px rgba(139, 29, 44, 0.28);
        }
        
        .page-button:disabled {
            opacity: 0.32;
            cursor: not-allowed;
        }
        
        .page-button.active {
            background: var(--color-primary);
            color: white;
            border-color: var(--color-primary);
            box-shadow: 0 4px 14px rgba(139, 29, 44, 0.28);
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .hero-section {
                padding: 4.5rem 0 3.75rem;
            }
            
            .main-container {
                padding: 3rem 1.25rem;
            }
            
            .stats-bar {
                justify-content: center;
            }
        }
        
        @media (max-width: 768px) {
            .hero-section {
                padding: 4rem 0 3.25rem;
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
            
            .col-team,
            .col-publisher {
                max-width: 180px;
            }
            
            .col-title {
                max-width: 260px;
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
            
            .stats-bar {
                flex-direction: column;
                text-align: center;
            }
            
            .stat-item {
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
            .breadcrumb,
            .stats-bar {
                display: none;
            }
            
            .table-container {
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }
    </style>
  
  <div class="w-full h-full "><!-- Hero Section -->

   <main class="main-container"><!-- Control Panel -->
    <div class="control-panel" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100">
     <div class="control-grid"><!-- Search -->
      <div class="form-group"><label for="searchInput" class="form-label">
        <svg class="label-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg><span>Pencarian</span> </label>
       <div class="search-wrapper"><input type="text" id="searchInput" class="input-field" placeholder="Cari berdasarkan nama dosen atau judul tulisan..." aria-label="Cari publikasi">
        <svg class="search-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
       </div>
      </div><!-- Year Filter -->
      <div class="form-group"><label for="yearFilter" class="form-label">
        <svg class="label-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg><span id="filterYearLabel">Tahun</span> </label> <select id="yearFilter" class="select-field" aria-label="Filter berdasarkan tahun"> <option value="all">Semua Tahun</option> </select>
      </div><!-- Type Filter -->
      <div class="form-group"><label for="typeFilter" class="form-label">
        <svg class="label-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
        </svg><span id="filterTypeLabel">Jenis Penelitian</span> </label> <select id="typeFilter" class="select-field" aria-label="Filter berdasarkan jenis penelitian"> <option value="all">Semua Jenis</option> </select>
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
         <th scope="col">Nama Dosen</th>
         <th scope="col">Jenis Penelitian</th>
         <th scope="col">Media Publikasi</th>
         <th scope="col">Judul Tulisan</th>
         <th scope="col">Status Penulis</th>
         <th scope="col">Tahun Terbit</th>
         <th scope="col">Link &amp; Dokumen</th>
        </tr>
       </thead>
       <tbody id="tableBody"><!-- Data will be inserted here -->
       </tbody>
      </table>
     </div><!-- Pagination -->
     <div class="pagination-container" id="paginationContainer" style="display: none;">
      <div class="pagination-info" id="paginationInfo"></div>
      <div class="pagination-controls" id="paginationControls"><button class="page-button" id="prevButton" aria-label="Halaman sebelumnya">
        <svg width="15" height="15" fill="none" stroke="currentColor" viewbox="0 0 24 24" style="display: inline; vertical-align: middle; margin-right: 4px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg> Prev </button>
       <div id="pageNumbers" style="display: flex; gap: 0.6rem;"></div><button class="page-button" id="nextButton" aria-label="Halaman berikutnya"> Next 
        <svg width="15" height="15" fill="none" stroke="currentColor" viewbox="0 0 24 24" style="display: inline; vertical-align: middle; margin-left: 4px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg></button>
      </div>
     </div>
    </div>
   </main>
  </div>
  <script>
        // Data Publikasi — diisi dinamis dari CPT "publikasi" lewat admin dashboard.
        // Field: dosen (Nama Dosen), jenisPenelitian (Jenis Penelitian), mediaPublikasi (Media Publikasi),
        // judul (Judul Tulisan), statusPenulis (Status Penulis), tahunTerbit (Tahun Terbit),
        // linkMedia (Link Media Publikasi), dokumen (link file Dokumen)
        const publikasiRaw = <?php echo wp_json_encode( $sosiologi_publikasi_items ); ?>;
        const publikasiData = publikasiRaw.map(function (item, index) {
            return {
                id: item.id || (index + 1),
                dosen: item.dosen || '-',
                jenisPenelitian: item.jenis || '-',
                mediaPublikasi: item.media || '-',
                judul: item.judul || '-',
                statusPenulis: item.status || '-',
                tahunTerbit: item.tahun || '-',
                linkMedia: item.link_media || '',
                dokumen: item.dokumen || ''
            };
        });
        

        
        // Global State
        let currentPage = 1;
        let itemsPerPage = 10;
        let filteredData = [...publikasiData];
        
        // Populate Year Filter
        function populateYearFilter() {
            const yearFilter = document.getElementById('yearFilter');
            const years = [...new Set(publikasiData.map(item => item.tahunTerbit))].sort((a, b) => b - a);
            
            years.forEach(year => {
                const option = document.createElement('option');
                option.value = year;
                option.textContent = year;
                yearFilter.appendChild(option);
            });
        }
        
        // Populate Type Filter (Jenis Penelitian) - dinamis mengikuti data
        function populateTypeFilter() {
            const typeFilter = document.getElementById('typeFilter');
            const types = [...new Set(publikasiData.map(item => item.jenisPenelitian))].sort();
            
            types.forEach(type => {
                const option = document.createElement('option');
                option.value = type;
                option.textContent = type;
                typeFilter.appendChild(option);
            });
        }
        
        // Get Type Badge Class - warna konsisten per nilai jenis penelitian (dinamis)
        const typeBadgeClasses = ['type-jurnal', 'type-buku', 'type-prosiding', 'type-chapter'];
        function getTypeBadgeClass(type) {
            let hash = 0;
            for (let i = 0; i < type.length; i++) {
                hash = type.charCodeAt(i) + ((hash << 5) - hash);
            }
            const index = Math.abs(hash) % typeBadgeClasses.length;
            return typeBadgeClasses[index];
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
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                                <h3>Tidak Ada Data</h3>
                                <p>Tidak ada publikasi yang ditemukan sesuai filter pencarian Anda</p>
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
                    <td class="col-team">${item.dosen}</td>
                    <td class="col-type">
                        <span class="type-badge ${getTypeBadgeClass(item.jenisPenelitian)}">${item.jenisPenelitian}</span>
                    </td>
                    <td class="col-publisher">${item.mediaPublikasi}</td>
                    <td class="col-title">${item.judul}</td>
                    <td class="col-status">
                        <span class="status-badge">${item.statusPenulis}</span>
                    </td>
                    <td class="col-year">
                        <span class="year-badge">
                            <svg class="year-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            ${item.tahunTerbit}
                        </span>
                    </td>
                    <td class="col-action">
                        ${item.linkMedia ? `
                        <a href="${item.linkMedia}" class="doc-link" target="_blank" rel="noopener noreferrer" aria-label="Lihat media publikasi ${item.judul}">
                            <svg class="doc-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                            Media
                        </a>` : ''}
                        ${item.dokumen ? `
                        <a href="${item.dokumen}" class="doc-link" target="_blank" rel="noopener noreferrer" aria-label="Lihat dokumen ${item.judul}">
                            <svg class="doc-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Dokumen
                        </a>` : ''}
                        ${( ! item.linkMedia && ! item.dokumen ) ? '<span style="color:#94a3b8;">-</span>' : ''}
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
            const selectedType = document.getElementById('typeFilter').value;
            
            filteredData = publikasiData.filter(item => {
                const matchesSearch = searchTerm === '' || 
                    item.dosen.toLowerCase().includes(searchTerm) ||
                    item.judul.toLowerCase().includes(searchTerm) ||
                    item.mediaPublikasi.toLowerCase().includes(searchTerm);
                
                const matchesYear = selectedYear === 'all' || item.tahunTerbit.toString() === selectedYear;
                const matchesType = selectedType === 'all' || item.jenisPenelitian === selectedType;
                
                return matchesSearch && matchesYear && matchesType;
            });
            
            currentPage = 1;
            renderTable();
        }
        
        // Event Listeners
        document.getElementById('searchInput').addEventListener('input', applyFilters);
        document.getElementById('yearFilter').addEventListener('change', applyFilters);
        document.getElementById('typeFilter').addEventListener('change', applyFilters);
        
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
        populateTypeFilter();
        renderTable();

    </script>

 <?php get_footer(); ?>