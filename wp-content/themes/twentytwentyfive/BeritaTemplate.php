<?php
/**
 * Template Name: BeritaTemplate
 */
get_header();

$berita_query = new WP_Query(array(
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => 'date',
    'order'          => 'DESC',
    // Kecualikan kategori policy-brief jika dipisah halamannya
    'category__not_in' => array( get_cat_ID('Policy Brief') ),
));

$berita_items = array();
if ($berita_query->have_posts()) {
    while ($berita_query->have_posts()) {
        $berita_query->the_post();
        $categories    = get_the_category();
        $category_name = !empty($categories) ? $categories[0]->name : 'Berita';
        $image_url     = has_post_thumbnail()
            ? get_the_post_thumbnail_url(get_the_ID(), 'large')
            : sosiologi_placeholder_image_data_uri('Berita Sosiologi');

        $berita_items[] = array(
            'title'    => get_the_title(),
            'excerpt'  => wp_trim_words(wp_strip_all_tags(get_the_excerpt()), 22, '...'),
            'category' => $category_name,
            'date'     => get_the_date('Y-m-d'),
            'author'   => get_the_author(),
            'image'    => $image_url,
            'link'     => get_permalink(),
        );
    }
    wp_reset_postdata();
}
?>

<main class="ui-container">
    <div class="ui-filter-bar" data-aos="fade-up">
        <div class="ui-filter-grid">
            <div>
                <label for="searchInput" class="ui-label">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span>Cari Berita</span>
                </label>
                <div class="ui-input-group">
                    <input type="search" id="searchInput" class="ui-input ui-input--with-icon" placeholder="Cari berita berdasarkan judul atau ringkasan...">
                    <svg class="ui-input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </div>
        </div>
    </div>

    <div id="newsGrid" class="ui-card-grid"></div>
    <div id="paginationContainer" class="ui-pagination"></div>
</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const newsData = <?php echo wp_json_encode($berita_items); ?>;
    const esc = SosiologiUI.escapeHtml;

    const grid = SosiologiUI.createPaginatedGrid({
        data: newsData,
        gridId: 'newsGrid',
        paginationId: 'paginationContainer',
        emptyTitle: 'Tidak Ada Berita',
        emptyMessage: 'Tidak ada berita yang ditemukan sesuai kata kunci pencarian Anda.',
        renderCard: (news) => `
            <article class="ui-card">
                <a href="${encodeURI(news.link)}" class="ui-card-media block">
                    <img src="${esc(news.image)}" alt="${esc(news.title)}" loading="lazy" referrerpolicy="no-referrer">
                    <span class="ui-badge ui-badge-primary absolute top-4 left-4">${esc(news.category)}</span>
                    <span class="ui-badge ui-badge-light absolute bottom-4 right-4">${esc(SosiologiUI.formatDate(news.date))}</span>
                </a>
                <div class="ui-card-body">
                    <div class="text-xs font-semibold text-slate-500 flex items-center gap-1.5">
                        <i class="fas fa-user text-[#8B1D2C]"></i> ${esc(news.author)}
                    </div>
                    <h3 class="ui-card-title">
                        <a href="${encodeURI(news.link)}" class="hover:underline">${esc(news.title)}</a>
                    </h3>
                    <p class="ui-card-text">${esc(news.excerpt)}</p>
                    <div class="pt-2 mt-auto">
                        <a href="${encodeURI(news.link)}" class="ui-btn ui-btn-primary text-sm py-2.5 px-4">
                            Baca Selengkapnya <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>
            </article>
        `
    });

    grid.render();

    document.getElementById('searchInput').addEventListener('input', (e) => {
        const term = e.target.value.toLowerCase().trim();
        grid.filter(item => !term || item.title.toLowerCase().includes(term) || item.excerpt.toLowerCase().includes(term));
    });
});
</script>

<?php get_footer(); ?>