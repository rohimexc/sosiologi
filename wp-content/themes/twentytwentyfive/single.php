<?php
/**
 * Single Template untuk post standar WordPress (termasuk Berita)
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

        /* Breadcrumb (dirender oleh header.php) */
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

        .breadcrumb span:not([style]) {
            color: rgba(255,255,255,0.6);
        }

        .breadcrumb svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        .hero-section .text-4xl,
        .hero-section .text-5xl,
        .hero-section .text-6xl {
            color: #ffffff;
        }

        /* Main Container */
        .main-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 3rem 1.25rem;
        }

        /* Back Button */
        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.75rem 1.5rem;
            background: var(--surface-white);
            color: var(--color-primary);
            border: 2px solid rgba(139, 29, 44, 0.15);
            border-radius: 12px;
            font-size: 0.875rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            font-family: 'Outfit', sans-serif;
            margin-bottom: 2rem;
        }

        .back-button:hover {
            background: var(--color-primary);
            color: white;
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

        .article-body img {
            max-width: 100%;
            height: auto;
            border-radius: 12px;
            box-shadow: var(--shadow-md);
            margin: 1.5rem 0;
        }

        .article-body strong {
            font-weight: 700;
            color: var(--color-primary);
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

        a:focus-visible,
        button:focus-visible {
            outline: 3px solid var(--color-accent);
            outline-offset: 3px;
        }

        @media print {
            .hero-section,
            .share-section,
            .related-section,
            .back-button {
                display: none;
            }

            .article-container {
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }
    </style>

  <div class="w-full h-full">
   <main class="main-container">
    <a href="<?php echo esc_url(home_url('/berita/')); ?>" class="back-button" data-aos="fade-up" data-aos-duration="500">
        <svg class="back-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali ke Berita
    </a>

    <?php while (have_posts()) : the_post(); ?>
        <?php
            $categories   = get_the_category();
            $category_name = !empty($categories) ? $categories[0]->name : 'Berita';
            $read_time     = max(1, (int) ceil(str_word_count(wp_strip_all_tags(get_the_content())) / 200));
        ?>
        <article class="article-container" data-aos="fade-up" data-aos-duration="700">
            <div class="featured-image">
                <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('large', ['alt' => get_the_title()]); ?>
                <?php else : ?>
                    <img src="https://placehold.co/1200x675/8B1D2C/ffffff?text=<?php echo esc_attr(urlencode(get_the_title())); ?>" alt="<?php the_title(); ?>" loading="lazy">
                <?php endif; ?>
                <span class="category-badge"><?php echo esc_html($category_name); ?></span>
            </div>
            <div class="article-content">
                <header class="article-header">
                    <h1 class="article-title"><?php the_title(); ?></h1>
                    <div class="article-meta">
                        <div class="meta-item">
                            <svg class="meta-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            <span><?php the_author(); ?></span>
                        </div>
                        <div class="meta-item">
                            <svg class="meta-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            <span><?php echo get_the_date('j F Y'); ?></span>
                        </div>
                        <div class="meta-item">
                            <svg class="meta-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <span><?php echo esc_html($read_time); ?> menit baca</span>
                        </div>
                    </div>
                </header>
                <div class="article-body">
                    <?php the_content(); ?>
                </div>
                <div class="share-section" data-aos="fade-up">
                    <h2 class="share-title">Bagikan Artikel</h2>
                    <div class="share-buttons">
                        <button class="share-button" onclick="shareToFacebook()" aria-label="Bagikan ke Facebook">
                            <svg class="share-icon" fill="currentColor" viewbox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" /></svg>
                            Facebook
                        </button>
                        <button class="share-button" onclick="shareToTwitter()" aria-label="Bagikan ke Twitter">
                            <svg class="share-icon" fill="currentColor" viewbox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" /></svg>
                            Twitter
                        </button>
                        <button class="share-button" onclick="shareToWhatsApp()" aria-label="Bagikan ke WhatsApp">
                            <svg class="share-icon" fill="currentColor" viewbox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" /></svg>
                            WhatsApp
                        </button>
                        <button class="share-button" onclick="copyLink()" aria-label="Salin tautan">
                            <svg class="share-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" /></svg>
                            Salin Link
                        </button>
                    </div>
                </div>
            </div>
        </article>

        <?php
            $related_args = [
                'post_type'      => 'post',
                'posts_per_page' => 2,
                'post__not_in'   => [get_the_ID()],
                'orderby'        => 'date',
                'order'          => 'DESC',
            ];
            if (!empty($categories)) {
                $related_args['category__in'] = wp_list_pluck($categories, 'term_id');
            }
            $related_query = new WP_Query($related_args);
        ?>
        <?php if ($related_query->have_posts()) : ?>
        <section class="related-section" data-aos="fade-up" data-aos-duration="650">
            <h2 class="section-title">Berita Terkait</h2>
            <div class="related-grid" data-aos-group="fade-up" data-aos-cols="2">
                <?php while ($related_query->have_posts()) : $related_query->the_post(); ?>
                    <?php $rel_cats = get_the_category(); $rel_cat_name = !empty($rel_cats) ? $rel_cats[0]->name : 'Berita'; ?>
                    <a href="<?php the_permalink(); ?>" class="related-card">
                        <div class="related-image">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('medium_large', ['alt' => get_the_title()]); ?>
                            <?php else : ?>
                                <img src="https://placehold.co/600x360/8B1D2C/ffffff?text=<?php echo esc_attr(urlencode(get_the_title())); ?>" alt="<?php the_title(); ?>" loading="lazy">
                            <?php endif; ?>
                        </div>
                        <div class="related-content">
                            <span class="related-category"><?php echo esc_html($rel_cat_name); ?></span>
                            <h3 class="related-title"><?php the_title(); ?></h3>
                            <div class="related-date">
                                <svg class="meta-icon" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                <?php echo get_the_date('j F Y'); ?>
                            </div>
                        </div>
                    </a>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
        </section>
        <?php endif; ?>

    <?php endwhile; ?>
   </main>
  </div>
  <script>
        function shareToFacebook() {
            const url = encodeURIComponent(window.location.href);
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank', 'noopener,noreferrer');
        }

        function shareToTwitter() {
            const url = encodeURIComponent(window.location.href);
            const text = encodeURIComponent(document.querySelector('.article-title').textContent);
            window.open(`https://twitter.com/intent/tweet?url=${url}&text=${text}`, '_blank', 'noopener,noreferrer');
        }

        function shareToWhatsApp() {
            const url = encodeURIComponent(window.location.href);
            const text = encodeURIComponent(document.querySelector('.article-title').textContent);
            window.open(`https://wa.me/?text=${text}%20${url}`, '_blank', 'noopener,noreferrer');
        }

        function copyLink() {
            const url = window.location.href;

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url).then(showCopyNotification).catch(() => fallbackCopyLink(url));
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
                background: #8B1D2C;
                color: white;
                padding: 1rem 1.5rem;
                border-radius: 12px;
                font-weight: 700;
                font-size: 0.875rem;
                box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
                z-index: 1000;
            `;

            document.body.appendChild(notification);

            setTimeout(() => {
                document.body.removeChild(notification);
            }, 2500);
        }
  </script>

<?php get_footer(); ?>
