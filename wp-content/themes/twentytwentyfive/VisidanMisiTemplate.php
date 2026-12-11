<?php

/**
 * Template Name: VisidanMisiTemplate
 */

get_header();

$sosiologi_vm = function_exists( 'sosiologi_get_visi_misi' ) ? sosiologi_get_visi_misi() : sosiologi_get_default_visi_misi();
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
        }
        
        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-dark);
            line-height: 1.7;
            overflow-x: hidden;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Crimson Pro', serif;
            color: var(--color-primary);
            font-weight: 700;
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
        
        /* Navigation */
        .nav-container {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.03);
            position: sticky;
            top: 0;
            z-index: 100;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .nav-scrolled {
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.08);
        }
        
        .nav-link {
            position: relative;
            color: var(--text-dark);
            font-weight: 500;
            padding: 0.5rem 0;
            transition: color 0.3s ease;
            cursor: pointer;
            font-size: 0.95rem;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--color-accent);
            transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .nav-link:hover {
            color: var(--color-primary);
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        
        .nav-link.active {
            color: var(--color-primary);
            font-weight: 600;
        }
        
        .nav-link.active::after {
            width: 100%;
            background: var(--color-primary);
        }
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--color-primary) 0%, #5a1219 100%);
            position: relative;
            overflow: hidden;
            padding: 6rem 0 4rem;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 70%;
            height: 200%;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.02'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
            animation: float 40s ease-in-out infinite;
            opacity: 0.5;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-30px) rotate(3deg); }
        }
        
        .hero-badge {
            background: var(--color-accent);
            color: var(--text-dark);
            font-size: 0.75rem;
            font-weight: 700;
            padding: 0.5rem 1.25rem;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            animation: pulse-badge 3s ease-in-out infinite;
            box-shadow: 0 4px 20px rgba(242, 183, 5, 0.4);
        }
        
        @keyframes pulse-badge {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.03); }
        }
        
        /* Breadcrumb */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.875rem;
            color: rgba(255,255,255,0.7);
            margin-bottom: 2rem;
        }
        
        .breadcrumb a {
            color: rgba(255,255,255,0.85);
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
        
        .breadcrumb-separator {
            color: rgba(255,255,255,0.4);
        }
        
        /* Vision Mission Cards */
        .vm-card {
            background: var(--surface-white);
            border-radius: 12px;
            padding: 2.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border: 1px solid rgba(139, 29, 44, 0.12);
            border-top: 4px solid var(--color-primary);
        }
        
        .vm-card:hover {
            box-shadow: 0 4px 12px rgba(139, 29, 44, 0.12);
        }
        
        .vm-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--color-primary);
            margin-bottom: 1.25rem;
            font-family: 'Crimson Pro', serif;
            letter-spacing: -0.02em;
        }
        
        .vm-content {
            font-size: 1rem;
            line-height: 1.8;
            color: var(--text-muted);
            text-align: justify;
            text-justify: inter-word;
        }
        
        /* Mission Items */
        .mission-list {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            margin-top: 1.5rem;
        }
        
        .mission-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            padding: 1rem 1.25rem;
            background: transparent;
            border-radius: 8px;
            transition: all 0.3s ease;
            border-left: 3px solid rgba(139, 29, 44, 0.15);
        }
        
        .mission-item:hover {
            background: rgba(139, 29, 44, 0.02);
            border-left-color: var(--color-primary);
        }
        
        .mission-number {
            width: 36px;
            height: 36px;
            background: var(--color-primary);
            color: white;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1rem;
            flex-shrink: 0;
            transition: all 0.3s ease;
        }
        
        .mission-item:hover .mission-number {
            background: var(--color-accent);
            color: var(--text-dark);
        }
        
        .mission-text {
            font-size: 0.95rem;
            line-height: 1.7;
            color: var(--text-muted);
            flex: 1;
            text-align: justify;
        }
        
        /* Intro Text */
        .intro-text {
            font-size: 0.95rem;
            line-height: 1.7;
            color: var(--text-muted);
            margin-bottom: 1.5rem;
            padding: 1rem 1.25rem;
            background: rgba(139, 29, 44, 0.03);
            border-radius: 6px;
            border-left: 3px solid var(--color-primary);
        }
        
        /* Stats Section */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-top: 4rem;
            padding: 3rem 0;
        }
        
        .stat-item {
            text-align: center;
            padding: 2rem;
            background: var(--surface-white);
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
            transition: all 0.4s ease;
        }
        
        .stat-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(139, 29, 44, 0.12);
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            color: var(--color-primary);
            line-height: 1;
            font-family: 'Crimson Pro', serif;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: var(--text-muted);
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, var(--color-primary), #5a1219);
            padding: 5rem 0;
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
            background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23ffffff' fill-opacity='0.02' fill-rule='evenodd'/%3E%3C/svg%3E");
            opacity: 0.3;
        }
        
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            background: var(--color-accent);
            color: var(--text-dark);
            font-weight: 700;
            padding: 1.125rem 2.5rem;
            border-radius: 14px;
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 6px 25px rgba(242, 183, 5, 0.35);
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }
        
        .btn-primary:hover {
            background: #d9a504;
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(242, 183, 5, 0.5);
        }
        
        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            background: transparent;
            color: white;
            font-weight: 700;
            padding: 1.125rem 2.5rem;
            border-radius: 14px;
            border: 2px solid rgba(255,255,255,0.4);
            text-decoration: none;
            transition: all 0.4s ease;
        }
        
        .btn-outline:hover {
            background: white;
            color: var(--color-primary);
            border-color: white;
            transform: translateY(-4px);
        }
        
        /* Footer */
        .footer {
            background: #1a1a1a;
            color: rgba(255,255,255,0.7);
            padding: 4rem 0 2rem;
        }
        
        .footer a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .footer a:hover {
            color: var(--color-accent);
            transform: translateX(4px);
        }
        
        .footer-heading {
            color: white;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 1.125rem;
            margin-bottom: 1.5rem;
            letter-spacing: 0.5px;
        }
        
        .social-link {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: rgba(255,255,255,0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        
        .social-link:hover {
            background: var(--color-accent);
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(242, 183, 5, 0.3);
        }
        
        .social-link:hover svg {
            color: var(--text-dark);
        }
        
        /* Mobile Menu */
        .mobile-menu-btn {
            display: none;
            flex-direction: column;
            gap: 6px;
            padding: 8px;
            cursor: pointer;
            background: none;
            border: none;
            transition: all 0.3s ease;
        }
        
        .mobile-menu-btn span {
            display: block;
            width: 26px;
            height: 3px;
            background: var(--color-primary);
            transition: all 0.3s ease;
            border-radius: 2px;
        }
        
        .mobile-menu-btn:hover span {
            background: var(--color-accent);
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
                padding: 1.5rem;
                box-shadow: 0 15px 40px rgba(0,0,0,0.15);
                gap: 1rem;
            }
            
            .nav-links.active {
                display: flex;
            }
            
            .hero-section {
                padding: 4rem 0 3rem;
            }
            
            .vm-card {
                padding: 2rem;
            }
            
            .vm-icon-wrapper {
                width: 64px;
                height: 64px;
            }
            
            .vm-icon {
                width: 32px;
                height: 32px;
            }
            
            .vm-title {
                font-size: 1.5rem;
            }
            
            .mission-item {
                padding: 1.25rem;
            }
            
            .mission-number {
                width: 40px;
                height: 40px;
                font-size: 1rem;
            }
        }
        
        /* Responsive Typography */
        @media (max-width: 640px) {
            .stat-number {
                font-size: 2.25rem;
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
        
        /* Focus States */
        a:focus-visible,
        button:focus-visible {
            outline: 3px solid var(--color-accent);
            outline-offset: 3px;
            border-radius: 4px;
        }
    </style>


  <div class="w-full h-full"><!-- Hero Section -->
   
   <main class="py-12 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
     <div class="flex flex-col gap-6"><!-- Vision Card -->
      <article class="vm-card" data-aos="fade-up" data-aos-duration="650">
       <h2 id="visiTitle" class="vm-title">Visi Kami</h2>
       <p id="visiContent" class="vm-content"><?php echo nl2br( esc_html( $sosiologi_vm['visi'] ) ); ?></p>
      </article><!-- Mission Card -->
      <article class="vm-card" data-aos="fade-up" data-aos-duration="650" data-aos-delay="100">
       <h2 id="misiTitle" class="vm-title">Misi Kami</h2>
       <div class="intro-text">
        <?php echo esc_html( $sosiologi_vm['misi_intro'] ); ?>
       </div>
       <div class="mission-list" data-aos-group="fade-up">
        <?php foreach ( $sosiologi_vm['misi'] as $sosiologi_misi_index => $sosiologi_misi_item ) : ?>
        <div class="mission-item">
         <div class="mission-number">
          <?php echo (int) ( $sosiologi_misi_index + 1 ); ?>
         </div>
         <div class="mission-text">
          <?php echo esc_html( $sosiologi_misi_item ); ?>
         </div>
        </div>
        <?php endforeach; ?>
       </div>
      </article>
     </div>
    </div>
   </main>
  </div>
  <script>
        
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const navLinks = document.querySelector('.nav-links');
        
        if (mobileMenuBtn && navLinks) {
            mobileMenuBtn.addEventListener('click', () => {
                const isActive = navLinks.classList.toggle('active');
                mobileMenuBtn.setAttribute('aria-expanded', isActive);
            });
        }
        
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href !== '#') {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }
            });
        });
        
        // Navbar scroll effect
        let lastScroll = 0;
        const navbar = document.querySelector('.nav-container');
        
        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;
            
            if (currentScroll > 50) {
                navbar.classList.add('nav-scrolled');
            } else {
                navbar.classList.remove('nav-scrolled');
            }
            
            lastScroll = currentScroll;
        });
        
        
    </script>

 <?php get_footer(); ?>