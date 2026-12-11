<?php

/**
 * Template Name: PanduanTugasAkhirTemplate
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
            --text-dark: #1f2937;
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
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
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
            position: relative;
            background: linear-gradient(135deg, var(--color-primary) 0%, #6d161f 100%);
            padding: 5rem 0 4rem;
            overflow: hidden;
        }
        
        .hero-pattern {
            position: absolute;
            inset: 0;
            opacity: 0.07;
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(242, 183, 5, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(242, 183, 5, 0.3) 0%, transparent 50%),
                repeating-linear-gradient(45deg, transparent, transparent 35px, rgba(255,255,255,.05) 35px, rgba(255,255,255,.05) 70px);
        }
        
        .hero-content {
            position: relative;
            z-index: 10;
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1.25rem;
            text-align: center;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 900;
            color: white;
            margin-bottom: 1rem;
            letter-spacing: -0.02em;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }
        
        .hero-subtitle {
            font-size: 1.5rem;
            color: var(--color-accent);
            margin-bottom: 1.25rem;
            font-weight: 600;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        
        .hero-description {
            font-size: 1.125rem;
            color: rgba(255, 255, 255, 0.9);
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.8;
        }
        
        /* Breadcrumb */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-bottom: 2rem;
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
            margin-bottom: 2rem;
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
        .main-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 4rem 1.25rem;
        }
        
        /* Search Container */
        .search-container {
            max-width: 700px;
            margin: 0 auto 3rem;
        }
        
        .search-wrapper {
            position: relative;
            width: 100%;
        }
        
        .search-icon {
            position: absolute;
            left: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            width: 22px;
            height: 22px;
            color: var(--text-muted);
            pointer-events: none;
            transition: color 0.3s ease;
        }
        
        .search-input {
            width: 100%;
            padding: 1.125rem 1.25rem 1.125rem 3.5rem;
            font-size: 1rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            border: 2px solid rgba(139, 29, 44, 0.15);
            border-radius: 16px;
            background: white;
            color: var(--text-dark);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        .search-input:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 8px 24px rgba(139, 29, 44, 0.15);
            transform: translateY(-2px);
        }
        
        .search-input:focus + .search-icon {
            color: var(--color-primary);
        }
        
        .search-input::placeholder {
            color: var(--text-muted);
            opacity: 0.7;
        }
        
        /* Guides Grid */
        .guides-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .guide-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(139, 29, 44, 0.08);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid transparent;
            cursor: pointer;
            position: relative;
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        
        .guide-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 32px rgba(139, 29, 44, 0.15);
            border-color: var(--color-accent);
        }
        
        .guide-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--color-primary) 0%, var(--color-accent) 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .guide-card:hover::before {
            opacity: 1;
        }
        
        .guide-card-header {
            padding: 1.75rem;
            background: linear-gradient(135deg, rgba(139, 29, 44, 0.03) 0%, rgba(242, 183, 5, 0.03) 100%);
            border-bottom: 1px solid rgba(139, 29, 44, 0.08);
            flex-shrink: 0;
        }
        
        .guide-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.4rem 0.875rem;
            background: var(--color-accent);
            color: var(--color-primary);
            font-size: 0.75rem;
            font-weight: 700;
            border-radius: 20px;
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .guide-badge svg {
            width: 14px;
            height: 14px;
        }
        
        .guide-title {
            font-size: 1.25rem;
            color: var(--color-primary);
            margin-bottom: 0.625rem;
            font-weight: 700;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .guide-description {
            color: var(--text-muted);
            font-size: 0.9375rem;
            line-height: 1.6;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .guide-card-body {
            padding: 1.75rem;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        
        .guide-meta {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            flex-wrap: wrap;
            flex: 1;
        }
        
        .guide-meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text-muted);
            font-size: 0.875rem;
        }
        
        .guide-meta-item svg {
            width: 16px;
            height: 16px;
            color: var(--color-primary);
        }
        
        .guide-action {
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(139, 29, 44, 0.08);
            flex-shrink: 0;
        }
        
        .btn-view {
            display: inline-flex;
            align-items: center;
            gap: 0.625rem;
            padding: 0.75rem 1.5rem;
            background: linear-gradient(135deg, var(--color-primary) 0%, #6d161f 100%);
            color: white;
            font-size: 0.9375rem;
            font-weight: 700;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 12px rgba(139, 29, 44, 0.2);
            width: 100%;
            justify-content: center;
        }
        
        .btn-view:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(139, 29, 44, 0.3);
        }
        
        .btn-view svg {
            width: 18px;
            height: 18px;
            transition: transform 0.3s ease;
        }
        
        .btn-view:hover svg {
            transform: scale(1.1);
        }
        
        .btn-download {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.75rem;
            background: var(--color-accent);
            color: var(--color-primary);
            font-size: 0.9375rem;
            font-weight: 700;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 12px rgba(242, 183, 5, 0.2);
        }
        
        .btn-download:hover {
            background: #ffd24d;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(242, 183, 5, 0.3);
        }
        
        .btn-download svg {
            width: 18px;
            height: 18px;
            transition: transform 0.3s ease;
        }
        
        .btn-download:hover svg {
            transform: translateY(2px);
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
        }
        
        .empty-icon {
            width: 80px;
            height: 80px;
            color: var(--text-muted);
            opacity: 0.4;
            margin: 0 auto 1.5rem;
        }
        
        .empty-title {
            font-size: 1.5rem;
            color: var(--color-primary);
            margin-bottom: 0.75rem;
            font-weight: 700;
        }
        
        .empty-description {
            color: var(--text-muted);
            font-size: 1rem;
        }
        
        /* Section Header */
        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }
        
        .section-title {
            font-size: 2.5rem;
            color: var(--color-primary);
            margin-bottom: 1rem;
            font-weight: 900;
        }
        
        .section-description {
            font-size: 1.125rem;
            color: var(--text-muted);
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.8;
        }
        
        /* PDF Card */
        .pdf-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(139, 29, 44, 0.12);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid transparent;
        }
        
        .pdf-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 60px rgba(139, 29, 44, 0.2);
            border-color: var(--color-accent);
        }
        
        .pdf-header {
            padding: 2.5rem;
            background: linear-gradient(135deg, rgba(139, 29, 44, 0.05) 0%, rgba(242, 183, 5, 0.05) 100%);
            border-bottom: 2px solid rgba(139, 29, 44, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .pdf-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(242, 183, 5, 0.1) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .pdf-icon-container {
            position: relative;
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, var(--color-primary) 0%, #6d161f 100%);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 24px rgba(139, 29, 44, 0.3);
            transition: all 0.3s ease;
        }
        
        .pdf-card:hover .pdf-icon-container {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 12px 32px rgba(139, 29, 44, 0.4);
        }
        
        .pdf-icon-container svg {
            width: 40px;
            height: 40px;
            color: white;
        }
        
        .pdf-title {
            font-size: 1.75rem;
            color: var(--color-primary);
            margin-bottom: 0.75rem;
            font-weight: 800;
            text-align: center;
        }
        
        .pdf-description {
            color: var(--text-muted);
            text-align: center;
            line-height: 1.7;
            font-size: 1rem;
        }
        
        .pdf-meta {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 2rem;
            margin-top: 1.5rem;
            flex-wrap: wrap;
        }
        
        .pdf-meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text-muted);
            font-size: 0.875rem;
            font-weight: 500;
        }
        
        .pdf-meta-item svg {
            width: 18px;
            height: 18px;
            color: var(--color-primary);
        }
        
        .pdf-body {
            padding: 2.5rem;
        }
        
        .pdf-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem 2rem;
            font-size: 1rem;
            font-weight: 700;
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        
        .btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.5s, height 0.5s;
        }
        
        .btn:hover::before {
            width: 300px;
            height: 300px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--color-primary) 0%, #6d161f 100%);
            color: white;
            box-shadow: 0 8px 20px rgba(139, 29, 44, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(139, 29, 44, 0.4);
        }
        
        .btn-accent {
            background: var(--color-accent);
            color: var(--color-primary);
            box-shadow: 0 8px 20px rgba(242, 183, 5, 0.3);
        }
        
        .btn-accent:hover {
            background: #ffd24d;
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(242, 183, 5, 0.4);
        }
        
        .btn svg {
            width: 20px;
            height: 20px;
            position: relative;
            z-index: 1;
            transition: transform 0.3s ease;
        }
        
        .btn:hover svg {
            transform: translateX(4px);
        }
        
        .btn span {
            position: relative;
            z-index: 1;
        }
        
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            backdrop-filter: blur(8px);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .modal.active {
            display: flex;
            opacity: 1;
        }
        
        .modal-content {
            background: white;
            border-radius: 20px;
            width: 100%;
            max-width: 1200px;
            height: 90%;
            display: flex;
            flex-direction: column;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.4);
            transform: scale(0.9);
            transition: transform 0.3s ease;
        }
        
        .modal.active .modal-content {
            transform: scale(1);
        }
        
        .modal-header {
            padding: 1.5rem 2rem;
            border-bottom: 2px solid rgba(139, 29, 44, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: linear-gradient(135deg, rgba(139, 29, 44, 0.05) 0%, rgba(242, 183, 5, 0.05) 100%);
            border-radius: 20px 20px 0 0;
            flex-shrink: 0;
        }
        
        .modal-title {
            font-size: 1.5rem;
            color: var(--color-primary);
            font-weight: 800;
            margin: 0;
        }
        
        .modal-close {
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .modal-close:hover {
            background: rgba(139, 29, 44, 0.1);
            color: var(--color-primary);
            transform: rotate(90deg);
        }
        
        .modal-close svg {
            width: 24px;
            height: 24px;
        }
        
        .modal-body {
            flex: 1;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--bg-primary);
        }
        
        .pdf-iframe-container {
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
        }

        /* Info Cards */
        .info-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin-bottom: 4rem;
        }
        
        .info-card {
            background: white;
            padding: 2rem;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .info-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(139, 29, 44, 0.15);
            border-color: var(--color-accent);
        }
        
        .info-card-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, rgba(139, 29, 44, 0.1) 0%, rgba(242, 183, 5, 0.1) 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-primary);
        }
        
        .info-card-icon svg {
            width: 32px;
            height: 32px;
        }
        
        .info-card-title {
            font-size: 1.25rem;
            color: var(--color-primary);
            margin-bottom: 0.75rem;
            font-weight: 700;
        }
        
        .info-card-text {
            color: var(--text-muted);
            line-height: 1.6;
        }
        
        /* Responsive Design */
        @media (max-width: 1024px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .guides-grid {
                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
                gap: 1.5rem;
            }
        }
        
        @media (max-width: 768px) {
            .hero-section {
                padding: 3rem 0 2.5rem;
            }
            
            .hero-title {
                font-size: 2rem;
            }
            
            .hero-subtitle {
                font-size: 1.25rem;
            }
            
            .hero-description {
                font-size: 1rem;
            }
            
            .main-container {
                padding: 3rem 1rem;
            }
            
            .search-container {
                margin-bottom: 2rem;
            }
            
            .guides-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            
            .guide-card-header {
                padding: 1.5rem;
            }
            
            .guide-card-body {
                padding: 1.5rem;
            }
        }
        
        @media (max-width: 640px) {
            .hero-title {
                font-size: 1.75rem;
            }
            
            .search-input {
                padding: 1rem 1rem 1rem 3.25rem;
                font-size: 0.9375rem;
            }
            
            .guide-meta {
                gap: 1rem;
            }
        }
        
        /* Accessibility */
        a:focus-visible,
        button:focus-visible {
            outline: 3px solid var(--color-accent);
            outline-offset: 3px;
        }
    </style>

  <div class="w-full h-full"><!-- Hero Section -->
   
   <main class="main-container"><!-- Search Bar -->
    <div class="search-container" data-aos="fade-up" data-aos-duration="600">
     <div class="search-wrapper">
      <svg class="search-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
      </svg><input type="search" id="searchInput" class="search-input" placeholder="Cari panduan tugas akhir..." aria-label="Cari panduan tugas akhir">
     </div>
    </div><!-- Guides Grid -->
    <div id="guidesGrid" class="guides-grid"></div><!-- Empty State -->
    <div id="emptyState" class="empty-state" style="display: none;" data-aos="fade-in">
     <svg class="empty-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
     </svg>
     <h3 id="emptyStateText" class="empty-title">Tidak ada panduan yang ditemukan</h3>
     <p class="empty-description">Coba gunakan kata kunci yang berbeda</p>
    </div>
   </main><!-- PDF Preview Modal -->
   <div id="pdfModal" class="modal" role="dialog" aria-labelledby="modalTitle" aria-modal="true">
    <div class="modal-content">
     <div class="modal-header">
      <h3 id="modalTitle" class="modal-title">Preview Panduan</h3><button id="modalClose" class="modal-close" aria-label="Tutup preview">
       <svg fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
       </svg></button>
     </div>
     <div class="modal-body">
      <div class="pdf-iframe-container"><iframe id="pdfIframe" class="pdf-iframe" title="PDF Document Viewer"></iframe>
      </div>
     </div>
    </div>
   </div>
  </div>
  <script>
        
        // Data Panduan Tugas Akhir Dinamis dari Database
        const guidesData = <?php echo wp_json_encode(function_exists('sosiologi_get_panduan_ta_items') ? sosiologi_get_panduan_ta_items() : array()); ?>;
        
        // State Management
        let allGuides = [...guidesData];
        let filteredGuides = [...guidesData];
        
        // DOM Elements
        const searchInput = document.getElementById('searchInput');
        const guidesGrid = document.getElementById('guidesGrid');
        const emptyState = document.getElementById('emptyState');
        const modal = document.getElementById('pdfModal');
        const modalClose = document.getElementById('modalClose');
        const pdfIframe = document.getElementById('pdfIframe');
        const modalTitle = document.getElementById('modalTitle');
        
        // Format date to Indonesian
        function formatDate(dateString) {
            const date = new Date(dateString);
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            return date.toLocaleDateString('id-ID', options);
        }
        
        // Create guide card HTML
        function createGuideCard(guide, index) {
            return `
                <div class="guide-card" data-aos="fade-up" data-aos-duration="600" data-aos-delay="${(index % 3) * 100}">
                    <div class="guide-card-header">
                        <div class="guide-badge">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                            ${guide.category}
                        </div>
                        <h3 class="guide-title">${guide.title}</h3>
                        <p class="guide-description">${guide.description}</p>
                    </div>
                    <div class="guide-card-body">
                        <div class="guide-meta">
                            <div class="guide-meta-item">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>${formatDate(guide.date)}</span>
                            </div>
                        </div>
                        <div class="guide-action">
                            <div style="display: flex; gap: 0.75rem;">
                                <button class="btn-view" style="flex: 1;" onclick="event.stopPropagation(); openGuideModal(${guide.id})">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <span>Lihat</span>
                                </button>
                                <button class="btn-download" onclick="event.stopPropagation(); downloadGuide(${guide.id})" aria-label="Download panduan">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }
        
        // Render guides
        function renderGuides(guides) {
            if (guides.length === 0) {
                guidesGrid.style.display = 'none';
                emptyState.style.display = 'block';
            } else {
                guidesGrid.style.display = 'grid';
                emptyState.style.display = 'none';
                guidesGrid.innerHTML = guides.map((guide, index) => createGuideCard(guide, index)).join('');
            }
            if (window.SosiologiUI) window.SosiologiUI.refreshAOS();
        }
        
        // Search functionality
        function handleSearch(query) {
            const searchTerm = query.toLowerCase().trim();
            
            if (searchTerm === '') {
                filteredGuides = [...allGuides];
            } else {
                filteredGuides = allGuides.filter(guide => 
                    guide.title.toLowerCase().includes(searchTerm) ||
                    guide.description.toLowerCase().includes(searchTerm) ||
                    guide.category.toLowerCase().includes(searchTerm)
                );
            }
            
            renderGuides(filteredGuides);
        }
        
        // Open guide modal
        window.openGuideModal = function(guideId) {
            const guide = allGuides.find(g => Number(g.id) === Number(guideId));
            if (guide) {
                const embedUrl = guide.preview_url || (guide.driveId ? `https://drive.google.com/file/d/${guide.driveId}/preview` : guide.pdf_url);
                if (!embedUrl) return;
                pdfIframe.src = embedUrl;
                modalTitle.textContent = guide.title;
                modal.classList.add('active');
            }
        };
        
        // Download guide
        window.downloadGuide = function(guideId) {
            const guide = allGuides.find(g => Number(g.id) === Number(guideId));
            if (guide) {
                const downloadUrl = guide.download_url || (guide.driveId ? `https://drive.google.com/uc?export=download&id=${guide.driveId}` : guide.pdf_url);
                if (!downloadUrl) return;
                window.open(downloadUrl, '_blank', 'noopener,noreferrer');
            }
        };
        
        // Close modal
        function closeModal() {
            modal.classList.remove('active');
            setTimeout(() => {
                pdfIframe.src = '';
            }, 300);
        }
        
        modalClose.addEventListener('click', closeModal);
        
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeModal();
            }
        });
        
        document.addEventListener('keydown', function(e) {
            if (modal.classList.contains('active') && e.key === 'Escape') {
                closeModal();
            }
        });
        
        // Search event listener
        searchInput.addEventListener('input', function(e) {
            handleSearch(e.target.value);
        });
        
        // Initial render
        renderGuides(filteredGuides);        
        
    
    </script>
    
 <?php get_footer(); ?>