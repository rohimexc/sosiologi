<?php

/**
 * Template Name: KalenderAkademikTemplate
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
            --text-dark: #2c2c2c;
            --text-muted: #6b7280;
            --surface-white: #ffffff;
            --shadow-sm: 0 2px 8px rgba(139, 29, 44, 0.08);
            --shadow-md: 0 4px 16px rgba(139, 29, 44, 0.12);
            --shadow-lg: 0 8px 32px rgba(139, 29, 44, 0.16);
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
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-dark);
            line-height: 1.6;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Space Grotesk', 'Plus Jakarta Sans', sans-serif;
            color: var(--color-primary);
            font-weight: 700;
            line-height: 1.2;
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
            position: relative;
            background: linear-gradient(135deg, var(--color-primary) 0%, #6d161f 100%);
            padding: 4rem 0 3rem;
            overflow: hidden;
        }
        
        .hero-pattern {
            position: absolute;
            inset: 0;
            opacity: 0.08;
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(242, 183, 5, 0.4) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(242, 183, 5, 0.4) 0%, transparent 50%),
                repeating-linear-gradient(45deg, transparent, transparent 40px, rgba(255,255,255,.05) 40px, rgba(255,255,255,.05) 80px);
        }
        
        .hero-content {
            position: relative;
            z-index: 10;
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1.25rem;
            text-align: center;
        }
        
        .hero-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, var(--color-accent) 0%, #ffd24d 100%);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 32px rgba(242, 183, 5, 0.3);
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .hero-icon svg {
            width: 44px;
            height: 44px;
            color: var(--color-primary);
        }
        
        .hero-title {
            font-size: 3rem;
            font-weight: 800;
            color: white;
            margin-bottom: 0.75rem;
            letter-spacing: -0.02em;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }
        
        .hero-subtitle {
            font-size: 1.25rem;
            color: var(--color-accent);
            margin-bottom: 1rem;
            font-weight: 600;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        
        .hero-description {
            font-size: 1.0625rem;
            color: rgba(255, 255, 255, 0.9);
            max-width: 650px;
            margin: 0 auto;
            line-height: 1.7;
        }
        
        /* Breadcrumb */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
        }
        
        .breadcrumb a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            transition: all 0.3s ease;
        }
        
        .breadcrumb a:hover {
            color: var(--color-accent);
        }
        
        .breadcrumb svg {
            width: 14px;
            height: 14px;
            color: rgba(255, 255, 255, 0.5);
            flex-shrink: 0;
        }
        
        .breadcrumb-nav {
            margin-bottom: 1.5rem;
            text-align: left;
        }
        
        .breadcrumb-list {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            list-style: none;
            flex-wrap: wrap;
            padding: 0;
        }
        
        .breadcrumb-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .breadcrumb-link {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }
        
        .breadcrumb-link:hover {
            color: var(--color-accent);
        }
        
        .breadcrumb-current {
            color: white;
            font-size: 0.875rem;
            font-weight: 700;
        }
        
        .breadcrumb-separator {
            width: 14px;
            height: 14px;
            color: rgba(255, 255, 255, 0.5);
        }
        
        /* Main Container */
        .main-app-wrapper {
            max-width: 1280px;
            margin: 0 auto;
            padding: 3.5rem 1.25rem;
        }
        
        /* Filter Section */
        .filter-section {
            background: white;
            border-radius: 20px;
            padding: 1.75rem;
            margin-bottom: 3rem;
            box-shadow: var(--shadow-md);
            border: 2px solid rgba(139, 29, 44, 0.08);
        }
        
        .filter-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 1.25rem;
            align-items: end;
        }
        
        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 0.625rem;
        }
        
        .filter-label {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--color-primary);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .filter-label svg {
            width: 18px;
            height: 18px;
        }
        
        .filter-select {
            width: 100%;
            padding: 0.875rem 1rem;
            font-size: 0.9375rem;
            color: var(--text-dark);
            background: var(--bg-primary);
            border: 2px solid rgba(139, 29, 44, 0.15);
            border-radius: 12px;
            outline: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 500;
        }
        
        .filter-select:hover {
            border-color: var(--color-primary);
        }
        
        .filter-select:focus {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 4px rgba(139, 29, 44, 0.1);
        }
        
        /* Search Container */
        .search-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .search-icon {
            position: absolute;
            left: 1.25rem;
            width: 20px;
            height: 20px;
            color: var(--text-muted);
            pointer-events: none;
            z-index: 1;
        }
        
        .search-input {
            width: 100%;
            padding: 0.875rem 3.5rem 0.875rem 3.25rem;
            font-size: 0.9375rem;
            color: var(--text-dark);
            background: var(--bg-primary);
            border: 2px solid rgba(139, 29, 44, 0.15);
            border-radius: 12px;
            outline: none;
            transition: all 0.3s ease;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        
        .search-input:focus {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 4px rgba(139, 29, 44, 0.1);
        }
        
        .search-input::placeholder {
            color: var(--text-muted);
        }
        
        .clear-search {
            position: absolute;
            right: 1rem;
            width: 32px;
            height: 32px;
            display: none;
            align-items: center;
            justify-content: center;
            background: rgba(139, 29, 44, 0.1);
            border: none;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 1;
        }
        
        .clear-search.active {
            display: flex;
        }
        
        .clear-search svg {
            width: 16px;
            height: 16px;
            color: var(--color-primary);
        }
        
        .clear-search:hover {
            background: var(--color-primary);
            transform: rotate(90deg);
        }
        
        .clear-search:hover svg {
            color: white;
        }
        
        /* Results Info */
        .results-info {
            margin-top: 1rem;
            padding: 0.75rem 1rem;
            background: linear-gradient(135deg, rgba(139, 29, 44, 0.04) 0%, rgba(242, 183, 5, 0.04) 100%);
            border-radius: 10px;
            border: 1px solid rgba(139, 29, 44, 0.1);
        }
        
        .results-text {
            font-size: 0.875rem;
            color: var(--text-muted);
            font-weight: 500;
            text-align: center;
        }
        
        .results-text.active {
            color: var(--color-primary);
            font-weight: 600;
        }
        
        /* Calendar Grid */
        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 1.75rem;
            margin-bottom: 3rem;
        }
        
        /* Calendar Card */
        .calendar-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            border: 2px solid rgba(139, 29, 44, 0.08);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }
        
        .calendar-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, var(--color-primary) 0%, var(--color-accent) 100%);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s ease;
        }
        
        .calendar-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
            border-color: var(--color-accent);
        }
        
        .calendar-card:hover::before {
            transform: scaleX(1);
        }
        
        .calendar-header {
            background: linear-gradient(135deg, var(--color-primary) 0%, #6d161f 100%);
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
        }
        
        .calendar-header::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(242, 183, 5, 0.2) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .calendar-year-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.5rem 1rem;
            background: rgba(242, 183, 5, 0.2);
            border: 1px solid var(--color-accent);
            border-radius: 50px;
            font-size: 0.8125rem;
            font-weight: 700;
            color: var(--color-accent);
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
        }
        
        .calendar-year-badge svg {
            width: 14px;
            height: 14px;
        }
        
        .calendar-title {
            font-size: 1.375rem;
            font-weight: 700;
            color: white;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 1;
            line-height: 1.3;
        }
        
        .calendar-semester {
            font-size: 0.875rem;
            color: rgba(255, 255, 255, 0.85);
            font-weight: 500;
            position: relative;
            z-index: 1;
        }
        
        .calendar-body {
            padding: 1.75rem;
        }
        
        .calendar-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.875rem;
            margin-bottom: 1.5rem;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.625rem 1rem;
            background: var(--bg-primary);
            border-radius: 10px;
            font-size: 0.8125rem;
            color: var(--text-dark);
            font-weight: 500;
        }
        
        .meta-item svg {
            width: 16px;
            height: 16px;
            color: var(--color-primary);
            flex-shrink: 0;
        }
        
        .calendar-description {
            font-size: 0.9375rem;
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }
        
        .calendar-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding-top: 1.25rem;
            border-top: 2px solid rgba(139, 29, 44, 0.08);
            flex-wrap: wrap;
        }
        
        .view-pdf-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.625rem;
            padding: 0.75rem 1.5rem;
            background: var(--color-primary);
            color: white;
            font-size: 0.9375rem;
            font-weight: 600;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(139, 29, 44, 0.2);
        }
        
        .view-pdf-btn:hover {
            background: #6d161f;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(139, 29, 44, 0.3);
        }
        
        .view-pdf-btn svg {
            width: 18px;
            height: 18px;
        }
        
        .posted-date {
            font-size: 0.8125rem;
            color: var(--text-muted);
            font-weight: 500;
        }
        
        /* Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.85);
            z-index: 9999;
            backdrop-filter: blur(4px);
            animation: fadeIn 0.3s ease;
        }
        
        .modal-overlay.active {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .modal-content-wrapper {
            width: 100%;
            max-width: 1200px;
            height: 90%;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 24px 64px rgba(0, 0, 0, 0.4);
            display: flex;
            flex-direction: column;
            animation: slideUp 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(40px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.25rem 1.75rem;
            background: linear-gradient(135deg, var(--color-primary) 0%, #6d161f 100%);
            border-bottom: 2px solid rgba(242, 183, 5, 0.3);
        }
        
        .modal-title {
            font-size: 1.125rem;
            font-weight: 700;
            color: white;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .modal-title svg {
            width: 24px;
            height: 24px;
            color: var(--color-accent);
        }
        
        .modal-actions {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .modal-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.625rem 1.25rem;
            background: rgba(255, 255, 255, 0.15);
            color: white;
            font-size: 0.875rem;
            font-weight: 600;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .modal-btn:hover {
            background: var(--color-accent);
            color: var(--color-primary);
            border-color: var(--color-accent);
            transform: translateY(-2px);
        }
        
        .modal-btn svg {
            width: 16px;
            height: 16px;
        }
        
        .modal-close {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .modal-close:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: rotate(90deg);
        }
        
        .modal-close svg {
            width: 20px;
            height: 20px;
            color: white;
        }
        
        .modal-body {
            flex: 1;
            overflow: hidden;
            background: var(--bg-primary);
        }
        
        .pdf-viewer-wrapper {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .pdf-iframe {
            width: 100%;
            height: 100%;
            border: none;
            background: white;
        }
        
        .pdf-loading {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            padding: 3rem;
        }
        
        .loading-spinner {
            width: 48px;
            height: 48px;
            border: 4px solid rgba(139, 29, 44, 0.1);
            border-top-color: var(--color-primary);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .loading-text {
            font-size: 0.9375rem;
            color: var(--text-muted);
            font-weight: 500;
        }
        
        /* No Results */
        .no-results {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 20px;
            box-shadow: var(--shadow-sm);
            border: 2px solid rgba(139, 29, 44, 0.08);
        }
        
        .no-results-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, rgba(139, 29, 44, 0.1) 0%, rgba(242, 183, 5, 0.1) 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .no-results-icon svg {
            width: 40px;
            height: 40px;
            color: var(--color-primary);
            opacity: 0.5;
        }
        
        .no-results h3 {
            font-size: 1.375rem;
            color: var(--text-dark);
            margin-bottom: 0.75rem;
        }
        
        .no-results p {
            font-size: 0.9375rem;
            color: var(--text-muted);
            max-width: 400px;
            margin: 0 auto;
        }
        
        /* Responsive Design */
        @media (max-width: 1024px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .calendar-grid {
                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            }
        }
        
        @media (max-width: 768px) {
            .hero-section {
                padding: 3rem 0 2.5rem;
            }
            
            .hero-icon {
                width: 64px;
                height: 64px;
            }
            
            .hero-icon svg {
                width: 36px;
                height: 36px;
            }
            
            .hero-title {
                font-size: 2rem;
            }
            
            .hero-subtitle {
                font-size: 1.125rem;
            }
            
            .hero-description {
                font-size: 0.9375rem;
            }
            
            .main-app-wrapper {
                padding: 2.5rem 1rem;
            }
            
            .filter-section {
                padding: 1.5rem;
            }
            
            .filter-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .calendar-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            
            .modal-content-wrapper {
                height: 85%;
                border-radius: 16px;
            }
            
            .modal-header {
                padding: 1rem 1.25rem;
                flex-wrap: wrap;
                gap: 0.75rem;
            }
            
            .modal-title {
                font-size: 1rem;
            }
            
            .modal-actions {
                width: 100%;
                order: 3;
            }
            
            .modal-btn {
                flex: 1;
                justify-content: center;
            }
        }
        
        @media (max-width: 640px) {
            .hero-title {
                font-size: 1.75rem;
            }
            
            .calendar-card {
                border-radius: 16px;
            }
            
            .calendar-header {
                padding: 1.25rem;
            }
            
            .calendar-title {
                font-size: 1.125rem;
            }
            
            .calendar-body {
                padding: 1.5rem;
            }
            
            .modal-content-wrapper {
                height: 80%;
            }
        }
        
        /* Accessibility */
        a:focus-visible,
        button:focus-visible,
        select:focus-visible,
        input:focus-visible {
            outline: 3px solid var(--color-accent);
            outline-offset: 3px;
        }
        
        /* Print Styles */
        @media print {
            .hero-section,
            .filter-section,
            .breadcrumb-nav {
                display: none;
            }
            
            .calendar-card {
                page-break-inside: avoid;
            }
        }
    </style>

  <div class="w-full h-full"><!-- Hero Section -->

   <main class="main-app-wrapper"><!-- Filter Section -->
    <section class="filter-section" data-aos="fade-up" data-aos-duration="600">
     <div class="filter-grid">
      <div class="filter-group"><label for="yearFilter" class="filter-label">
        <svg fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
        </svg><span id="filterLabel">Filter Tahun Ajaran</span> </label> <select id="yearFilter" class="filter-select" aria-label="Filter berdasarkan tahun ajaran"> <option value="">Semua Tahun Ajaran</option> </select>
      </div>
      <div class="filter-group"><label for="searchInput" class="filter-label">
        <svg fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg> Pencarian </label>
       <div class="search-wrapper">
        <svg class="search-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg><input type="search" id="searchInput" class="search-input" placeholder="Cari kegiatan akademik, bulan, atau deskripsi..." aria-label="Cari kalender akademik"> <button id="clearSearch" class="clear-search" aria-label="Hapus pencarian">
         <svg fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
         </svg></button>
       </div>
      </div>
     </div>
     <div id="resultsInfo" class="results-info" style="display: none;">
      <p id="resultsText" class="results-text"></p>
     </div>
    </section><!-- Calendar Grid -->
    <section id="calendarGrid" class="calendar-grid"><!-- Calendar cards will be rendered here -->
    </section>
   </main><!-- PDF Modal -->
   <div id="pdfModal" class="modal-overlay" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal-content-wrapper">
     <div class="modal-header">
      <h2 id="modalTitle" class="modal-title">
       <svg fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
       </svg><span id="modalTitleText">Kalender Akademik</span></h2>
      <div class="modal-actions"><button id="downloadPdfBtn" class="modal-btn" aria-label="Download PDF">
        <svg fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
        </svg><span id="downloadButtonText">Download PDF</span> </button> <button id="closeModal" class="modal-close" aria-label="Tutup modal">
        <svg fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg></button>
      </div>
     </div>
     <div class="modal-body">
      <div id="pdfViewerWrapper" class="pdf-viewer-wrapper">
       <div class="pdf-loading">
        <div class="loading-spinner"></div>
        <p class="loading-text">Memuat dokumen PDF...</p>
       </div>
      </div>
     </div>
    </div>
   </div>
  </div>
  <script>
        
        // Data Kalender Akademik Dinamis dari Database
        const calendarData = <?php echo wp_json_encode(function_exists('sosiologi_get_kalender_items') ? sosiologi_get_kalender_items() : array()); ?>;
        
        let filteredData = [...calendarData];
        let currentPdfUrl = '';
        let currentPdfTitle = '';
        
        // Format date to Indonesian
        function formatDate(dateString) {
            const date = new Date(dateString);
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            return date.toLocaleDateString('id-ID', options);
        }
        
        // Populate year filter
        function populateYearFilter() {
            const yearFilter = document.getElementById('yearFilter');
            const uniqueYears = [...new Set(calendarData.map(item => item.year))];
            
            uniqueYears.forEach(year => {
                const option = document.createElement('option');
                option.value = year;
                option.textContent = `Tahun Ajaran ${year}`;
                yearFilter.appendChild(option);
            });
        }
        
        // Create calendar card HTML
        function createCalendarCard(data, index) {
            return `
                <article class="calendar-card" data-id="${data.id}" data-aos="fade-up" data-aos-duration="600" data-aos-delay="${(index % 3) * 100}">
                    <div class="calendar-header">
                        <div class="calendar-year-badge">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            ${data.year}
                        </div>
                        <h3 class="calendar-title">${data.title}</h3>
                        <p class="calendar-semester">${data.semester}</p>
                    </div>
                    <div class="calendar-body">
                        <div class="calendar-meta">
                            <div class="meta-item">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                ${data.month}
                            </div>
                        </div>
                        <p class="calendar-description">${data.description}</p>
                        <div class="calendar-footer">
                            <div style="display: flex; gap: 0.75rem; flex: 1;">
                                <button class="view-pdf-btn" onclick="event.stopPropagation(); openPdfModal('${data.pdf_url}', '${data.title}')" aria-label="Preview PDF ${data.title}">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    Preview
                                </button>
                                <button class="view-pdf-btn" onclick="event.stopPropagation(); downloadPdfDirect('${data.pdf_url}', '${data.title}')" aria-label="Download PDF ${data.title}">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                    Download
                                </button>
                            </div>
                            <span class="posted-date" style="white-space: nowrap;">Diposting: ${formatDate(data.posted_date)}</span>
                        </div>
                    </div>
                </article>
            `;
        }
        
        // Render calendar grid
        function renderCalendarGrid() {
            const calendarGrid = document.getElementById('calendarGrid');
            
            if (filteredData.length === 0) {
                calendarGrid.innerHTML = `
                    <div class="no-results" data-aos="fade-up">
                        <div class="no-results-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <h3>Tidak ada kalender ditemukan</h3>
                        <p>Coba ubah filter atau kata kunci pencarian Anda</p>
                    </div>
                `;
            } else {
                calendarGrid.innerHTML = filteredData.map((data, index) => createCalendarCard(data, index)).join('');
            }
            if (window.SosiologiUI) window.SosiologiUI.refreshAOS();
        }
        
        // Filter functionality
        function applyFilters() {
            const yearFilter = document.getElementById('yearFilter').value;
            const searchQuery = document.getElementById('searchInput').value.toLowerCase().trim();
            
            filteredData = calendarData.filter(item => {
                const matchesYear = !yearFilter || item.year === yearFilter;
                const matchesSearch = !searchQuery || 
                    item.title.toLowerCase().includes(searchQuery) ||
                    item.description.toLowerCase().includes(searchQuery) ||
                    item.month.toLowerCase().includes(searchQuery) ||
                    item.semester.toLowerCase().includes(searchQuery);
                
                return matchesYear && matchesSearch;
            });
            
            updateResultsInfo(searchQuery, yearFilter);
            renderCalendarGrid();
        }
        
        // Update results info
        function updateResultsInfo(searchQuery, yearFilter) {
            const resultsInfo = document.getElementById('resultsInfo');
            const resultsText = document.getElementById('resultsText');
            
            if (searchQuery || yearFilter) {
                resultsInfo.style.display = 'block';
                if (filteredData.length > 0) {
                    resultsText.textContent = `Menampilkan ${filteredData.length} dari ${calendarData.length} kalender akademik`;
                    resultsText.classList.add('active');
                } else {
                    resultsText.textContent = 'Tidak ada hasil yang ditemukan';
                    resultsText.classList.remove('active');
                }
            } else {
                resultsInfo.style.display = 'none';
            }
        }
        
        // Search functionality
        let searchTimeout;
        function handleSearch() {
            const searchInput = document.getElementById('searchInput');
            const clearButton = document.getElementById('clearSearch');
            
            searchInput.addEventListener('input', (e) => {
                clearTimeout(searchTimeout);
                const query = e.target.value.trim();
                
                // Show/hide clear button
                if (query) {
                    clearButton.classList.add('active');
                } else {
                    clearButton.classList.remove('active');
                }
                
                searchTimeout = setTimeout(() => {
                    applyFilters();
                }, 300);
            });
            
            // Clear search
            clearButton.addEventListener('click', () => {
                searchInput.value = '';
                clearButton.classList.remove('active');
                applyFilters();
                searchInput.focus();
            });
        }
        
        // Year filter change
        document.getElementById('yearFilter').addEventListener('change', applyFilters);
        
        // Modal functions
        function openPdfModal(pdfUrl, title) {
            currentPdfUrl = pdfUrl;
            currentPdfTitle = title;
            
            const modal = document.getElementById('pdfModal');
            const modalTitleText = document.getElementById('modalTitleText');
            const pdfViewerWrapper = document.getElementById('pdfViewerWrapper');
            
            modalTitleText.textContent = title;
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
            
            // Load PDF
            pdfViewerWrapper.innerHTML = `
                <iframe class="pdf-iframe" src="${pdfUrl}" title="${title}"></iframe>
            `;
        }
        
        function closePdfModal() {
            const modal = document.getElementById('pdfModal');
            const pdfViewerWrapper = document.getElementById('pdfViewerWrapper');
            
            modal.classList.remove('active');
            document.body.style.overflow = '';
            
            // Clear iframe
            setTimeout(() => {
                pdfViewerWrapper.innerHTML = `
                    <div class="pdf-loading">
                        <div class="loading-spinner"></div>
                        <p class="loading-text">Memuat dokumen PDF...</p>
                    </div>
                `;
            }, 300);
        }
        
        // Download PDF
        function downloadPdf() {
            if (currentPdfUrl) {
                const link = document.createElement('a');
                link.href = currentPdfUrl;
                link.download = `${currentPdfTitle}.pdf`;
                link.target = '_blank';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        }
        
        // Download PDF directly from card
        function downloadPdfDirect(pdfUrl, title) {
            const link = document.createElement('a');
            link.href = pdfUrl;
            link.download = `${title}.pdf`;
            link.target = '_blank';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
        
        // Modal event listeners
        document.getElementById('closeModal').addEventListener('click', closePdfModal);
        document.getElementById('downloadPdfBtn').addEventListener('click', downloadPdf);
        
        // Close modal on overlay click
        document.getElementById('pdfModal').addEventListener('click', (e) => {
            if (e.target.id === 'pdfModal') {
                closePdfModal();
            }
        });
        
        // Close modal on ESC key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const modal = document.getElementById('pdfModal');
                if (modal.classList.contains('active')) {
                    closePdfModal();
                }
            }
        });
        
        // Initialize
        populateYearFilter();
        renderCalendarGrid();
        handleSearch();
        

        

    </script>
    
 <?php get_footer(); ?>