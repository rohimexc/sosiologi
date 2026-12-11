<?php

/**
 * Template Name: SejarahTemplate
 */

get_header(); ?>

  <title>Sejarah - Program Studi Sosiologi</title>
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
            font-family: 'Playfair Display', serif;
            color: var(--color-primary);
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: var(--bg-primary);
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--color-primary);
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #6d161f;
        }
        
        /* Navigation */
        .nav-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
            transition: all 0.3s ease;
        }
        
        .nav-link {
            position: relative;
            color: var(--text-dark);
            font-weight: 500;
            padding: 0.5rem 0;
            transition: color 0.3s ease;
            cursor: pointer;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--color-accent);
            transition: width 0.3s ease;
        }
        
        .nav-link:hover {
            color: var(--color-primary);
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        
        .nav-link.active {
            color: var(--color-primary);
        }
        
        .nav-link.active::after {
            width: 100%;
            background: var(--color-primary);
        }
        
        /* Dropdown Menu */
        .nav-dropdown {
            position: relative;
        }
        
        .nav-dropdown-btn {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            background: none;
            border: none;
            cursor: pointer;
        }
        
        .dropdown-icon {
            transition: transform 0.3s ease;
        }
        
        .nav-dropdown:hover .dropdown-icon {
            transform: rotate(180deg);
        }
        
        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.12);
            padding: 0.5rem 0;
            min-width: 220px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.3s ease;
            border: 1px solid rgba(139, 29, 44, 0.08);
            z-index: 1000;
        }
        
        .nav-dropdown:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.25rem;
            color: var(--text-dark);
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .dropdown-item:hover {
            background: rgba(139, 29, 44, 0.05);
            color: var(--color-primary);
            padding-left: 1.5rem;
        }
        
        .dropdown-item.active {
            background: rgba(139, 29, 44, 0.08);
            color: var(--color-primary);
        }
        
        .dropdown-item svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            opacity: 0.7;
        }
        
        .dropdown-item:hover svg {
            opacity: 1;
        }
        
        /* Dropdown Submenu */
        .dropdown-menu-wide {
            min-width: 280px;
        }
        
        .dropdown-submenu-wrapper {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            padding: 0.5rem 0;
        }
        
        .dropdown-submenu-item {
            border-bottom: 1px solid rgba(139, 29, 44, 0.08);
            padding-bottom: 0.75rem;
        }
        
        .dropdown-submenu-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }
        
        .dropdown-submenu-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1.25rem;
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--color-primary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .dropdown-submenu-label svg {
            width: 16px;
            height: 16px;
        }
        
        .dropdown-submenu-items {
            display: flex;
            flex-direction: column;
            margin-top: 0.25rem;
        }
        
        .dropdown-sub-item {
            padding-left: 2.5rem !important;
            font-size: 0.875rem;
        }
        
        .dropdown-sub-item:hover {
            padding-left: 2.75rem !important;
        }
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--color-primary) 0%, #5a1219 100%);
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 60%;
            height: 200%;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
            animation: float 30s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }
        
        .hero-badge {
            background: var(--color-accent);
            color: var(--text-dark);
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.35rem 1rem;
            border-radius: 50px;
            display: inline-block;
            text-transform: uppercase;
            letter-spacing: 1px;
            animation: pulse 2s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }
        
        /* Breadcrumb */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            color: rgba(255,255,255,0.7);
        }
        
        .breadcrumb a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .breadcrumb a:hover {
            color: var(--color-accent);
        }
        
        /* Timeline */
        .timeline {
            position: relative;
            padding: 2rem 0;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 3px;
            height: 100%;
            background: linear-gradient(to bottom, var(--color-primary), var(--color-accent));
            border-radius: 3px;
        }
        
        @media (max-width: 768px) {
            .timeline::before {
                left: 20px;
            }
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 3rem;
            width: 50%;
            padding-right: 3rem;
        }
        
        .timeline-item:nth-child(even) {
            margin-left: 50%;
            padding-right: 0;
            padding-left: 3rem;
        }
        
        @media (max-width: 768px) {
            .timeline-item,
            .timeline-item:nth-child(even) {
                width: 100%;
                margin-left: 0;
                padding-left: 3.5rem;
                padding-right: 0;
            }
        }
        
        .timeline-dot {
            position: absolute;
            right: -11px;
            top: 0;
            width: 22px;
            height: 22px;
            background: var(--color-primary);
            border: 4px solid var(--bg-primary);
            border-radius: 50%;
            box-shadow: 0 0 0 4px var(--color-primary);
            transition: all 0.3s ease;
        }
        
        .timeline-item:nth-child(even) .timeline-dot {
            right: auto;
            left: -11px;
        }
        
        @media (max-width: 768px) {
            .timeline-dot,
            .timeline-item:nth-child(even) .timeline-dot {
                left: 9px;
                right: auto;
            }
        }
        
        .timeline-item:hover .timeline-dot {
            background: var(--color-accent);
            box-shadow: 0 0 0 4px var(--color-accent);
            transform: scale(1.2);
        }
        
        .timeline-card {
            background: white;
            border-radius: 16px;
            padding: 1.75rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(139, 29, 44, 0.08);
        }
        
        .timeline-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(139, 29, 44, 0.12);
        }
        
        .timeline-year {
            display: inline-block;
            background: linear-gradient(135deg, var(--color-primary), #5a1219);
            color: white;
            font-weight: 700;
            padding: 0.35rem 1rem;
            border-radius: 8px;
            font-size: 0.875rem;
            margin-bottom: 1rem;
        }
        
        /* Content Cards */
        .content-card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 4px 25px rgba(0,0,0,0.05);
            transition: all 0.4s ease;
            border: 1px solid rgba(139, 29, 44, 0.05);
        }
        
        .content-card:hover {
            box-shadow: 0 15px 50px rgba(139, 29, 44, 0.1);
        }
        
        /* Stats */
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            transition: all 0.4s ease;
            border-bottom: 4px solid transparent;
        }
        
        .stat-card:hover {
            transform: translateY(-8px);
            border-bottom-color: var(--color-accent);
            box-shadow: 0 15px 40px rgba(139, 29, 44, 0.1);
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            color: var(--color-primary);
            line-height: 1;
            font-family: 'Playfair Display', serif;
        }
        
        .stat-label {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-top: 0.5rem;
            font-weight: 500;
        }
        
        /* Vision Mission */
        .vision-card {
            background: linear-gradient(135deg, var(--color-primary), #5a1219);
            color: white;
            border-radius: 20px;
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
        }
        
        .vision-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -30%;
            width: 100%;
            height: 200%;
            background: url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M20 20.5V18H0v-2h20v-2H0v-2h20v-2H0V8h20V6H0V4h20V2H0V0h22v20.5z' fill='%23ffffff' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
        }
        
        .mission-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            padding: 1.25rem;
            background: white;
            border-radius: 12px;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        
        .mission-item:hover {
            border-left-color: var(--color-accent);
            transform: translateX(5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }
        
        .mission-number {
            width: 32px;
            height: 32px;
            background: var(--color-primary);
            color: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.875rem;
            flex-shrink: 0;
        }
        
        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, var(--color-primary), #5a1219);
            position: relative;
            overflow: hidden;
        }
        
        .cta-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23ffffff' fill-opacity='0.03' fill-rule='evenodd'/%3E%3C/svg%3E");
        }
        
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--color-accent);
            color: var(--text-dark);
            font-weight: 600;
            padding: 1rem 2rem;
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(242, 183, 5, 0.3);
        }
        
        .btn-primary:hover {
            background: #d9a504;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(242, 183, 5, 0.4);
        }
        
        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: transparent;
            color: white;
            font-weight: 600;
            padding: 1rem 2rem;
            border-radius: 12px;
            border: 2px solid rgba(255,255,255,0.3);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .btn-outline:hover {
            background: white;
            color: var(--color-primary);
            border-color: white;
        }
        
        /* Footer */
        .footer {
            background: #1a1a1a;
            color: rgba(255,255,255,0.7);
        }
        
        .footer a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer a:hover {
            color: var(--color-accent);
        }
        
        .footer-heading {
            color: white;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 1.25rem;
        }
        
        /* Icon styles */
        .icon-circle {
            width: 48px;
            height: 48px;
            background: rgba(139, 29, 44, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all 0.3s ease;
        }
        
        .icon-circle svg {
            width: 24px;
            height: 24px;
            color: var(--color-primary);
        }
        
        /* Quote */
        .quote-block {
            position: relative;
            padding: 2rem;
            background: linear-gradient(135deg, rgba(139, 29, 44, 0.05), rgba(242, 183, 5, 0.05));
            border-radius: 16px;
            border-left: 4px solid var(--color-primary);
        }
        
        .quote-icon {
            position: absolute;
            top: -10px;
            left: 20px;
            font-size: 4rem;
            color: var(--color-accent);
            opacity: 0.3;
            font-family: Georgia, serif;
            line-height: 1;
        }
        
        /* Mobile Menu */
        .mobile-menu-btn {
            display: none;
            flex-direction: column;
            gap: 5px;
            padding: 8px;
            cursor: pointer;
            background: none;
            border: none;
        }
        
        .mobile-menu-btn span {
            display: block;
            width: 24px;
            height: 2px;
            background: var(--color-primary);
            transition: all 0.3s ease;
        }
        
        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: flex;
            }
            
            .nav-links {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: white;
                flex-direction: column;
                padding: 1rem;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            }
            
            .nav-links.active {
                display: flex;
            }
        }
        
        /* Animations */
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease;
        }
        
        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Decorative Elements */
        .decoration-dots {
            position: absolute;
            width: 100px;
            height: 100px;
            background-image: radial-gradient(var(--color-accent) 2px, transparent 2px);
            background-size: 15px 15px;
            opacity: 0.5;
        }
        
        /* Lecturer Card */
        .lecturer-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            cursor: pointer;
        }
        
        .lecturer-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(139, 29, 44, 0.15);
        }
        
        .lecturer-image {
            width: 100%;
            aspect-ratio: 1;
            overflow: hidden;
            position: relative;
        }
        
        .lecturer-info {
            padding: 1.5rem;
            text-align: center;
        }
        
        .lecturer-name {
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--color-primary);
            font-family: 'Playfair Display', serif;
            margin: 0;
        }
        
        .lecturer-details {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(139, 29, 44, 0.98);
            padding: 2rem 1.5rem;
            opacity: 0;
            visibility: hidden;
            transition: all 0.4s ease;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 0.75rem;
            overflow-y: auto;
        }
        
        .lecturer-card:hover .lecturer-details {
            opacity: 1;
            visibility: visible;
        }
        
        .detail-item {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .detail-item:last-child {
            border-bottom: none;
        }
        
        .detail-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--color-accent);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .detail-value {
            font-size: 0.9rem;
            color: white;
            line-height: 1.4;
        }
    </style>

  <div class="w-full h-full"><!-- Navigation -->
   
   <!-- Hero Section -->
   
   <!-- History Description Section -->
   <?php
   $sejarah = function_exists('sosiologi_get_page_content') ? sosiologi_get_page_content('sejarah') : array();
   $s_badge = ! empty($sejarah['badge']) ? $sejarah['badge'] : 'Sejarah Program Studi';
   $s_title = ! empty($sejarah['title']) ? $sejarah['title'] : 'Perjalanan Program Studi Sosiologi';
   $s_paras = ! empty($sejarah['paragraphs']) && is_array($sejarah['paragraphs']) ? $sejarah['paragraphs'] : array();
   ?>
   <section class="py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
     <div class="content-card" data-aos="fade-up" data-aos-duration="700"><span class="inline-block px-4 py-2 rounded-full text-sm font-semibold mb-6" style="background: rgba(139, 29, 44, 0.1); color: #8B1D2C;"><?php echo esc_html($s_badge); ?></span>
      <h2 class="text-3xl lg:text-4xl font-bold mb-8" style="color: #8B1D2C;"><?php echo esc_html($s_title); ?></h2>
      <div class="space-y-6 leading-relaxed text-base lg:text-lg" style="text-align: justify; text-justify: inter-word; color: #4b5563;" data-aos="fade-up" data-aos-delay="100">
       <?php foreach ($s_paras as $para) : ?>
        <p style="text-indent: 2em;"><?php echo esc_html($para); ?></p>
       <?php endforeach; ?>
      </div>
     </div>
    </div>
   </section>
   
 <?php get_footer(); ?>