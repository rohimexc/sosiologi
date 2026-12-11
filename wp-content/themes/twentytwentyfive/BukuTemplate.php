<?php
/**
 * Template Name: BukuTemplate
 */
get_header();

$buku_query = new WP_Query(array(
    'post_type'      => 'buku',
    'posts_per_page' => -1,
    'orderby'        => 'title',
    'order'          => 'ASC',
));

$books_data = array();
if ($buku_query->have_posts()) {
    while ($buku_query->have_posts()) {
        $buku_query->the_post();
        $cover = get_the_post_thumbnail_url(get_the_ID(), 'large')
            ?: sosiologi_placeholder_image_data_uri('Sampul Buku');

        $books_data[] = array(
            'title'     => get_the_title(),
            'author'    => get_post_meta(get_the_ID(), 'nama_penulis', true),
            'publisher' => get_post_meta(get_the_ID(), 'penerbit', true),
            'year'      => get_post_meta(get_the_ID(), 'tahun_terbit', true),
            'isbn'      => get_post_meta(get_the_ID(), 'isbn', true),
            'image'     => $cover,
            'link'      => get_permalink(),
        );
    }
    wp_reset_postdata();
}
?>

<main class="ui-container">
    <div class="ui-filter-bar" data-aos="fade-up">
        <div class="ui-filter-grid ui-filter-grid--2col">
            <div>
                <label for="searchInput" class="ui-label">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span>Cari Buku</span>
                </label>
                <div class="ui-input-group">
                    <input type="search" id="searchInput" class="ui-input ui-input--with-icon" placeholder="Cari judul, penulis, penerbit, atau ISBN...">
                    <svg class="ui-input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </div>
            <div>
                <label for="yearFilter" class="ui-label">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Tahun Terbit</span>
                </label>
                <select id="yearFilter" class="ui-select">
                    <option value="all">Semua Tahun</option>
                </select>
            </div>
        </div>
    </div>

    <div id="booksGrid" class="ui-card-grid"></div>
    <div id="paginationContainer" class="ui-pagination"></div>
</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const booksData = <?php echo wp_json_encode($books_data); ?>;
    const esc = SosiologiUI.escapeHtml;

    const yearFilter = document.getElementById('yearFilter');
    [...new Set(booksData.map(b => b.year).filter(Boolean))]
        .sort((a, b) => b - a)
        .forEach(year => {
            const opt = document.createElement('option');
            opt.value = year;
            opt.textContent = year;
            yearFilter.appendChild(opt);
        });

    const grid = SosiologiUI.createPaginatedGrid({
        data: booksData,
        gridId: 'booksGrid',
        paginationId: 'paginationContainer',
        emptyTitle: 'Tidak Ada Buku',
        emptyMessage: 'Tidak ada buku yang ditemukan sesuai pencarian atau filter tahun Anda.',
        renderCard: (book) => `
            <article class="ui-card">
                <a href="${encodeURI(book.link)}" class="ui-card-media ui-card-media--portrait block">
                    <img src="${esc(book.image)}" alt="${esc(book.title)}" loading="lazy" referrerpolicy="no-referrer">
                    ${book.publisher ? `<span class="ui-badge ui-badge-primary absolute top-4 left-4 max-w-[calc(100%-2rem)] truncate">${esc(book.publisher)}</span>` : ''}
                    ${book.year ? `<span class="ui-badge ui-badge-light absolute bottom-4 right-4">${esc(book.year)}</span>` : ''}
                </a>
                <div class="ui-card-body">
                    ${book.author ? `<div class="text-xs font-semibold text-slate-500 flex items-center gap-1.5"><i class="fas fa-user text-[#8B1D2C]"></i> ${esc(book.author)}</div>` : ''}
                    <h3 class="ui-card-title">
                        <a href="${encodeURI(book.link)}" class="hover:underline">${esc(book.title)}</a>
                    </h3>
                    ${book.isbn ? `<p class="text-xs text-slate-500 pt-2 border-t border-dashed border-slate-200"><strong class="text-slate-800">ISBN:</strong> ${esc(book.isbn)}</p>` : ''}
                    <div class="pt-2 mt-auto">
                        <a href="${encodeURI(book.link)}" class="ui-btn ui-btn-primary text-sm py-2.5 px-4">
                            Lihat Detail <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>
            </article>
        `
    });

    grid.render();

    function applyFilter() {
        const term = document.getElementById('searchInput').value.toLowerCase().trim();
        const year = yearFilter.value;
        grid.filter(b => {
            const matchText = !term ||
                (b.title && b.title.toLowerCase().includes(term)) ||
                (b.author && b.author.toLowerCase().includes(term)) ||
                (b.publisher && b.publisher.toLowerCase().includes(term)) ||
                (b.isbn && b.isbn.toLowerCase().includes(term));
            const matchYear = year === 'all' || String(b.year) === year;
            return matchText && matchYear;
        });
    }

    document.getElementById('searchInput').addEventListener('input', applyFilter);
    yearFilter.addEventListener('change', applyFilter);
});
</script>

<?php get_footer(); ?>