<?php
/**
 * Single Template untuk Custom Post Type: Buku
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

        /* Main Container */
        .main-container {
            max-width: 1100px;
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
        }

        /* Book Detail Card */
        .book-detail-card {
            background: var(--surface-white);
            border-radius: 24px;
            box-shadow: var(--shadow-lg);
            border: 1px solid rgba(139, 29, 44, 0.08);
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr;
        }

        @media (min-width: 768px) {
            .book-detail-card {
                grid-template-columns: 340px 1fr;
            }
        }

        .book-cover {
            position: relative;
            width: 100%;
            padding-top: 130%;
            overflow: hidden;
            background: linear-gradient(135deg, rgba(139, 29, 44, 0.08), rgba(242, 183, 5, 0.08));
        }

        @media (min-width: 768px) {
            .book-cover {
                padding-top: 0;
                height: 100%;
            }
        }

        .book-cover img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .book-info {
            padding: 2.5rem;
        }

        .book-category-badge {
            display: inline-block;
            padding: 0.45rem 1rem;
            background: rgba(139, 29, 44, 0.1);
            color: var(--color-primary);
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            margin-bottom: 1.25rem;
        }

        .book-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--color-primary);
            line-height: 1.3;
            margin-bottom: 1.5rem;
        }

        .book-meta-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1rem;
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 2px solid rgba(139, 29, 44, 0.1);
        }

        @media (min-width: 480px) {
            .book-meta-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        .book-meta-item {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
        }

        .book-meta-icon {
            width: 20px;
            height: 20px;
            color: var(--color-primary);
            flex-shrink: 0;
            margin-top: 0.15rem;
        }

        .book-meta-label {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.2rem;
        }

        .book-meta-value {
            font-size: 0.9375rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        .book-abstract-title {
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--color-primary);
            margin-bottom: 1rem;
        }

        .book-abstract {
            font-size: 1rem;
            line-height: 1.9;
            color: var(--text-dark);
        }

        /* Related Books */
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

        @media (min-width: 640px) {
            .related-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 1024px) {
            .related-grid {
                grid-template-columns: repeat(3, 1fr);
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
            padding-top: 130%;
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
            padding: 1.25rem;
        }

        .related-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--color-primary);
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 0.5rem;
        }

        .related-author {
            font-size: 0.8125rem;
            color: var(--text-muted);
            font-weight: 600;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .book-info {
                padding: 2rem 1.5rem;
            }

            .book-title {
                font-size: 1.5rem;
            }
        }

        a:focus-visible,
        button:focus-visible {
            outline: 3px solid var(--color-accent);
            outline-offset: 3px;
        }
    </style>

  <div class="w-full h-full">
   <main class="main-container">
    <a href="<?php echo esc_url(home_url('/buku/')); ?>" class="back-button" data-aos="fade-up" data-aos-duration="500">
        <svg class="back-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali ke Daftar Buku
    </a>

    <?php while (have_posts()) : the_post(); ?>
        <?php
            $penulis      = get_post_meta(get_the_ID(), 'nama_penulis', true) ?: ( function_exists('get_field') ? (get_field('nama_penulis') ?: get_field('penulis')) : '' );
            $penerbit     = get_post_meta(get_the_ID(), 'penerbit', true) ?: ( function_exists('get_field') ? get_field('penerbit') : '' );
            $tahun_terbit = get_post_meta(get_the_ID(), 'tahun_terbit', true) ?: ( function_exists('get_field') ? get_field('tahun_terbit') : '' );
            $isbn         = get_post_meta(get_the_ID(), 'isbn', true) ?: ( function_exists('get_field') ? get_field('isbn') : '' );
            $abstrak      = ( function_exists('get_field') ? get_field('abstrak') : '' ) ?: ( has_excerpt() ? get_the_excerpt() : wp_strip_all_tags(get_the_content()) );
        ?>
        <article class="book-detail-card" data-aos="fade-up" data-aos-duration="700">
            <div class="book-cover">
                <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('large', ['alt' => get_the_title()]); ?>
                <?php else : ?>
                    <img src="https://placehold.co/500x650/8B1D2C/ffffff?text=<?php echo esc_attr(urlencode(get_the_title())); ?>" alt="<?php the_title(); ?>" loading="lazy">
                <?php endif; ?>
            </div>
            <div class="book-info">
                <span class="book-category-badge">Buku</span>
                <h1 class="book-title"><?php the_title(); ?></h1>

                <div class="book-meta-grid" data-aos-group="fade-up" data-aos-cols="2">
                    <?php if ($penulis) : ?>
                    <div class="book-meta-item">
                        <svg class="book-meta-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <div>
                            <div class="book-meta-label">Penulis</div>
                            <div class="book-meta-value"><?php echo esc_html($penulis); ?></div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if ($penerbit) : ?>
                    <div class="book-meta-item">
                        <svg class="book-meta-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14-4H5m14 8H5m14 4H5"/>
                        </svg>
                        <div>
                            <div class="book-meta-label">Penerbit</div>
                            <div class="book-meta-value"><?php echo esc_html($penerbit); ?></div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if ($tahun_terbit) : ?>
                    <div class="book-meta-item">
                        <svg class="book-meta-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <div>
                            <div class="book-meta-label">Tahun Terbit</div>
                            <div class="book-meta-value"><?php echo esc_html($tahun_terbit); ?></div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if ($isbn) : ?>
                    <div class="book-meta-item">
                        <svg class="book-meta-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <div>
                            <div class="book-meta-label">ISBN</div>
                            <div class="book-meta-value"><?php echo esc_html($isbn); ?></div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <?php if ($abstrak) : ?>
                <h2 class="book-abstract-title">Sinopsis</h2>
                <p class="book-abstract"><?php echo esc_html($abstrak); ?></p>
                <?php endif; ?>
            </div>
        </article>

        <?php
            // Buku Lainnya (related)
            $related_query = new WP_Query([
                'post_type'      => 'buku',
                'posts_per_page' => 3,
                'post__not_in'   => [get_the_ID()],
                'orderby'        => 'rand',
            ]);
        ?>
        <?php if ($related_query->have_posts()) : ?>
        <section class="related-section" data-aos="fade-up" data-aos-duration="650">
            <h2 class="section-title">Buku Lainnya</h2>
            <div class="related-grid" data-aos-group="fade-up" data-aos-cols="3">
                <?php while ($related_query->have_posts()) : $related_query->the_post(); ?>
                    <a href="<?php the_permalink(); ?>" class="related-card">
                        <div class="related-image">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('medium', ['alt' => get_the_title()]); ?>
                            <?php else : ?>
                                <img src="https://placehold.co/400x520/8B1D2C/ffffff?text=<?php echo esc_attr(urlencode(get_the_title())); ?>" alt="<?php the_title(); ?>" loading="lazy">
                            <?php endif; ?>
                        </div>
                        <div class="related-content">
                            <h3 class="related-title"><?php the_title(); ?></h3>
                            <?php $rel_penulis = get_post_meta(get_the_ID(), 'nama_penulis', true) ?: ( function_exists('get_field') ? (get_field('nama_penulis') ?: get_field('penulis')) : '' ); ?>
                            <?php if ($rel_penulis) : ?>
                                <div class="related-author"><?php echo esc_html($rel_penulis); ?></div>
                            <?php endif; ?>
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
  </script>

<?php get_footer(); ?>
