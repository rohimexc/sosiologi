<?php
/**
 * Template Name: CPLTemplate
 */

get_header();
?>

<style>
    .cpl-control-panel {
        background: #ffffff;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        margin-bottom: 2.5rem;
    }

    .cpl-control-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.25rem;
    }

    @media (min-width: 768px) {
        .cpl-control-grid {
            grid-template-columns: 2.2fr 1fr 1fr;
        }
    }

    .cpl-control-item {
        display: flex;
        flex-direction: column;
        gap: 0.625rem;
    }

    .cpl-control-label {
        font-size: 0.875rem;
        font-weight: 600;
        color: #1a1a1a;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .cpl-control-label-icon {
        width: 18px;
        height: 18px;
        color: #8B1D2C;
    }

    .cpl-search-container {
        position: relative;
    }

    .cpl-search-input {
        width: 100%;
        padding: 0.875rem 1rem 0.875rem 3rem;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 0.9375rem;
        font-family: 'Plus Jakarta Sans', sans-serif;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: #ffffff;
        color: #1a1a1a;
    }

    .cpl-search-input:focus {
        outline: none;
        border-color: #8B1D2C;
        box-shadow: 0 0 0 4px rgba(139, 29, 44, 0.1);
        transform: translateY(-1px);
    }

    .cpl-search-input::placeholder {
        color: #6b7280;
    }

    .cpl-search-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        width: 20px;
        height: 20px;
        color: #6b7280;
        pointer-events: none;
        transition: color 0.3s ease;
    }

    .cpl-search-input:focus + .cpl-search-icon {
        color: #8B1D2C;
    }

    .cpl-custom-select {
        width: 100%;
        padding: 0.875rem 2.5rem 0.875rem 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 0.9375rem;
        font-family: 'Plus Jakarta Sans', sans-serif;
        background: #ffffff;
        color: #1a1a1a;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 20px;
    }

    .cpl-custom-select:hover,
    .cpl-custom-select:focus {
        outline: none;
        border-color: #8B1D2C;
        box-shadow: 0 0 0 4px rgba(139, 29, 44, 0.1);
    }

    .cpl-export-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.625rem;
        width: 100%;
        padding: 0.875rem 1.75rem;
        background: linear-gradient(135deg, #10B981, #059669);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-size: 0.9375rem;
        font-weight: 600;
        font-family: 'Plus Jakarta Sans', sans-serif;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
    }

    .cpl-export-btn:hover:not(:disabled) {
        background: linear-gradient(135deg, #059669, #047857);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.35);
    }

    .cpl-export-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .cpl-export-icon {
        width: 20px;
        height: 20px;
    }

    /* Card Bawah: Tabel CPL */
    .cpl-table-wrapper {
        background: #ffffff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
    }

    .cpl-table-responsive {
        width: 100%;
        overflow-x: auto;
        overflow-y: hidden;
    }

    .cpl-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 0.9375rem;
    }

    .cpl-table thead {
        background: linear-gradient(135deg, #8B1D2C 0%, #6d161f 100%);
    }

    .cpl-table thead th {
        padding: 1.25rem 1.5rem;
        text-align: left;
        font-weight: 700;
        color: #ffffff;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        white-space: nowrap;
        border-bottom: 3px solid #F2B705;
    }

    .cpl-table tbody tr {
        transition: all 0.25s ease;
        border-bottom: 1px solid #f3f4f6;
    }

    .cpl-table tbody tr:hover {
        background: linear-gradient(to right, rgba(139, 29, 44, 0.03), rgba(242, 183, 5, 0.03));
    }

    .cpl-table tbody td {
        padding: 1.25rem 1.5rem;
        color: #1a1a1a;
        vertical-align: top;
        border-bottom: 1px solid #f3f4f6;
    }

    .cpl-no-cell {
        font-weight: 600;
        color: #4b5563;
        width: 72px;
        white-space: nowrap;
    }

    .cpl-kode-cell {
        width: 170px;
        white-space: nowrap;
    }

    .cpl-kode-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.375rem 0.9rem;
        background: linear-gradient(135deg, #F2B705, #d9a504);
        color: #1a1a1a;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.8125rem;
        letter-spacing: 0.02em;
    }

    .cpl-rumusan-cell {
        line-height: 1.75;
        color: #1f2937;
        min-width: 320px;
    }

    .cpl-pagination-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem 2rem;
        background: #fafafa;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .cpl-pagination-info {
        font-size: 0.875rem;
        color: #6b7280;
        font-weight: 500;
    }

    .cpl-pagination-controls {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .cpl-page-btn {
        padding: 0.5rem 1rem;
        border: 2px solid #e5e7eb;
        background: #ffffff;
        color: #1a1a1a;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.25s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .cpl-page-btn:hover:not(:disabled) {
        border-color: #8B1D2C;
        background: #8B1D2C;
        color: #ffffff;
    }

    .cpl-page-btn:disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }

    .cpl-page-btn.active {
        background: #8B1D2C;
        color: #ffffff;
        border-color: #8B1D2C;
    }

    .cpl-empty-state {
        text-align: center;
        padding: 5rem 2rem;
    }

    .cpl-empty-state-icon {
        width: 88px;
        height: 88px;
        margin: 0 auto 1.5rem;
        color: #8B1D2C;
        opacity: 0.22;
    }

    .cpl-empty-state h3 {
        font-family: 'Libre Baskerville', Georgia, serif;
        font-size: 1.5rem;
        color: #1a1a1a;
        margin: 0 0 0.6rem;
    }

    .cpl-empty-state p {
        font-size: 0.95rem;
        color: #6b7280;
        max-width: 420px;
        margin: 0 auto;
    }

    @media (max-width: 768px) {
        .cpl-control-panel {
            padding: 1.5rem;
        }
        .cpl-table thead th,
        .cpl-table tbody td {
            padding: 0.9rem 1rem;
        }
        .cpl-table {
            font-size: 0.85rem;
        }
        .cpl-pagination-wrapper {
            padding: 1.25rem 1.5rem;
            flex-direction: column;
            text-align: center;
        }
    }
</style>

<div class="w-full h-full">
    <main class="py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Card Atas: Pencarian, Tampilkan, Export Excel -->
            <div class="cpl-control-panel" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100">
                <div class="cpl-control-grid">
                    <!-- Pencarian -->
                    <div class="cpl-control-item">
                        <label for="cplSearchInput" class="cpl-control-label">
                            <svg class="cpl-control-label-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <span>Pencarian</span>
                        </label>
                        <div class="cpl-search-container">
                            <input type="text" id="cplSearchInput" class="cpl-search-input" placeholder="Cari berdasarkan Kode CPL atau rumusan capaian pembelajaran..." aria-label="Cari CPL">
                            <svg class="cpl-search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>

                    <!-- Tampilkan -->
                    <div class="cpl-control-item">
                        <label for="cplShowEntries" class="cpl-control-label">
                            <svg class="cpl-control-label-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                            </svg>
                            <span>Tampilkan</span>
                        </label>
                        <select id="cplShowEntries" class="cpl-custom-select" aria-label="Jumlah data per halaman">
                            <option value="10">10 data</option>
                            <option value="25">25 data</option>
                            <option value="50">50 data</option>
                            <option value="100">100 data</option>
                        </select>
                    </div>

                    <!-- Export Excel -->
                    <div class="cpl-control-item">
                        <label class="cpl-control-label" style="opacity:0;pointer-events:none;">
                            <span>Aksi</span>
                        </label>
                        <button type="button" id="cplExportExcelBtn" class="cpl-export-btn" aria-label="Export data CPL ke Excel">
                            <svg class="cpl-export-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>Export Excel</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Card Bawah: Tabel Data CPL -->
            <div class="cpl-table-wrapper" data-aos="fade-up" data-aos-duration="650" data-aos-delay="150">
                <div class="cpl-table-responsive">
                    <table class="cpl-table" role="table">
                        <thead>
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">Kode CPL</th>
                                <th scope="col">Rumusan Capaian Pembelajaran</th>
                            </tr>
                        </thead>
                        <tbody id="cplTableBody"></tbody>
                    </table>
                </div>

                <!-- Pagination (otomatis tersembunyi bila belum ada data) -->
                <div class="cpl-pagination-wrapper" id="cplPaginationWrapper" style="display:none;">
                    <div class="cpl-pagination-info" id="cplPaginationInfo"></div>
                    <div class="cpl-pagination-controls" id="cplPaginationControls">
                        <button type="button" class="cpl-page-btn" id="cplPrevBtn" aria-label="Halaman sebelumnya">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:inline;vertical-align:middle;margin-right:4px;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                            Prev
                        </button>
                        <div id="cplPageNumbers" style="display:flex;gap:0.5rem;"></div>
                        <button type="button" class="cpl-page-btn" id="cplNextBtn" aria-label="Halaman berikutnya">
                            Next
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:inline;vertical-align:middle;margin-left:4px;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.sheetjs.com/xlsx-0.20.1/package/dist/xlsx.full.min.js"></script>
<script>
(function () {
    const cplData = <?php echo wp_json_encode( function_exists( 'sosiologi_get_cpl_items' ) ? sosiologi_get_cpl_items() : array() ); ?>;

    let currentPage = 1;
    let itemsPerPage = 10;
    let filteredData = [...cplData];

    const searchInput       = document.getElementById('cplSearchInput');
    const showEntriesSelect = document.getElementById('cplShowEntries');
    const exportBtn         = document.getElementById('cplExportExcelBtn');
    const tableBody         = document.getElementById('cplTableBody');
    const paginationWrapper = document.getElementById('cplPaginationWrapper');
    const paginationInfo    = document.getElementById('cplPaginationInfo');
    const paginationCtrls   = document.getElementById('cplPaginationControls');
    const pageNumbers       = document.getElementById('cplPageNumbers');
    const prevBtn           = document.getElementById('cplPrevBtn');
    const nextBtn           = document.getElementById('cplNextBtn');

    function esc(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function exportToExcel() {
        if (filteredData.length === 0 || typeof XLSX === 'undefined') {
            return;
        }
        const rows = filteredData.map(function (item, index) {
            return {
                'No': index + 1,
                'Kode CPL': item.kode_cpl || '',
                'Rumusan Capaian Pembelajaran': item.rumusan || ''
            };
        });
        const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.json_to_sheet(rows);
        ws['!cols'] = [
            { wch: 6 },
            { wch: 16 },
            { wch: 90 }
        ];
        XLSX.utils.book_append_sheet(wb, ws, 'CPL');
        const dateStr = new Date().toISOString().split('T')[0];
        XLSX.writeFile(wb, 'Data_CPL_' + dateStr + '.xlsx');
    }

    function updatePagination() {
        const totalPages = Math.ceil(filteredData.length / itemsPerPage);

        if (filteredData.length === 0) {
            paginationWrapper.style.display = 'none';
            paginationInfo.textContent = '';
            pageNumbers.innerHTML = '';
            prevBtn.disabled = true;
            nextBtn.disabled = true;
            return;
        }

        paginationWrapper.style.display = '';
        paginationCtrls.style.display = totalPages > 1 ? '' : 'none';

        const start = (currentPage - 1) * itemsPerPage + 1;
        const end   = Math.min(currentPage * itemsPerPage, filteredData.length);
        paginationInfo.textContent = 'Menampilkan ' + start + '-' + end + ' dari ' + filteredData.length + ' data';

        pageNumbers.innerHTML = '';
        const maxVisible = 5;
        let startPage = Math.max(1, currentPage - Math.floor(maxVisible / 2));
        let endPage   = Math.min(totalPages, startPage + maxVisible - 1);
        if (endPage - startPage < maxVisible - 1) {
            startPage = Math.max(1, endPage - maxVisible + 1);
        }

        for (let i = startPage; i <= endPage; i++) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'cpl-page-btn' + (i === currentPage ? ' active' : '');
            btn.textContent = String(i);
            btn.setAttribute('aria-label', 'Halaman ' + i);
            btn.addEventListener('click', function () {
                currentPage = i;
                renderTable();
                scrollToTable();
            });
            pageNumbers.appendChild(btn);
        }

        prevBtn.disabled = currentPage === 1;
        nextBtn.disabled = currentPage === totalPages || totalPages === 0;
    }

    function renderTable() {
        const startIdx = (currentPage - 1) * itemsPerPage;
        const pageRows = filteredData.slice(startIdx, startIdx + itemsPerPage);

        if (exportBtn) {
            exportBtn.disabled = filteredData.length === 0;
        }

        if (pageRows.length === 0) {
            tableBody.innerHTML =
                '<tr>' +
                    '<td colspan="3">' +
                        '<div class="cpl-empty-state">' +
                            '<svg class="cpl-empty-state-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">' +
                                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />' +
                            '</svg>' +
                            '<h3>Tidak Ada Data</h3>' +
                            '<p>' + (cplData.length === 0 ? 'Data Capaian Pembelajaran Lulusan (CPL) belum ditambahkan.' : 'Tidak ada CPL yang ditemukan sesuai kata kunci pencarian Anda.') + '</p>' +
                        '</div>' +
                    '</td>' +
                '</tr>';
            updatePagination();
            return;
        }

        tableBody.innerHTML = pageRows.map(function (item, idx) {
            return (
                '<tr>' +
                    '<td class="cpl-no-cell">' + (startIdx + idx + 1) + '</td>' +
                    '<td class="cpl-kode-cell"><span class="cpl-kode-badge">' + esc(item.kode_cpl) + '</span></td>' +
                    '<td class="cpl-rumusan-cell">' + esc(item.rumusan).replace(/\r?\n/g, '<br>') + '</td>' +
                '</tr>'
            );
        }).join('');

        updatePagination();
    }

    function scrollToTable() {
        const wrap = document.querySelector('.cpl-table-wrapper');
        if (wrap) wrap.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function applyFilter() {
        const q = (searchInput ? searchInput.value : '').toLowerCase().trim();
        filteredData = cplData.filter(function (item) {
            if (!q) return true;
            return (
                String(item.kode_cpl || '').toLowerCase().includes(q) ||
                String(item.rumusan || '').toLowerCase().includes(q)
            );
        });
        currentPage = 1;
        renderTable();
    }

    if (searchInput) searchInput.addEventListener('input', applyFilter);
    if (exportBtn) exportBtn.addEventListener('click', exportToExcel);
    if (showEntriesSelect) {
        showEntriesSelect.addEventListener('change', function (e) {
            itemsPerPage = parseInt(e.target.value, 10) || 10;
            currentPage = 1;
            renderTable();
        });
    }
    if (prevBtn) {
        prevBtn.addEventListener('click', function () {
            if (currentPage > 1) {
                currentPage--;
                renderTable();
                scrollToTable();
            }
        });
    }
    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            const totalPages = Math.ceil(filteredData.length / itemsPerPage);
            if (currentPage < totalPages) {
                currentPage++;
                renderTable();
                scrollToTable();
            }
        });
    }

    renderTable();
})();
</script>

<?php
get_footer();
