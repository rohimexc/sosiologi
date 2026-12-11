<?php
/**
 * Template Name: KurikulumTemplate
 */

get_header();
?>

<style>
    .kurikulum-main {
        max-width: 1280px;
        margin: 0 auto;
        padding: 4rem 1.25rem;
    }

    .kurikulum-controls {
        max-width: 760px;
        margin: 0 auto 3rem;
        display: flex;
        flex-direction: column;
        gap: 1rem;
        align-items: center;
    }

    .kurikulum-search-wrapper {
        position: relative;
        width: 100%;
    }

    .kurikulum-search-icon {
        position: absolute;
        left: 1.25rem;
        top: 50%;
        transform: translateY(-50%);
        width: 22px;
        height: 22px;
        color: #6b7280;
        pointer-events: none;
        transition: color 0.3s ease;
    }

    .kurikulum-search-input {
        width: 100%;
        padding: 1.125rem 1.25rem 1.125rem 3.5rem;
        font-size: 1rem;
        font-family: 'Plus Jakarta Sans', sans-serif;
        border: 2px solid rgba(139, 29, 44, 0.15);
        border-radius: 16px;
        background: #ffffff;
        color: #1f2937;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .kurikulum-search-input:focus {
        outline: none;
        border-color: #8B1D2C;
        box-shadow: 0 8px 24px rgba(139, 29, 44, 0.15);
        transform: translateY(-2px);
    }

    .kurikulum-filter-pills {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .kurikulum-filter-pill {
        padding: 0.45rem 1rem;
        border-radius: 999px;
        border: 1.5px solid rgba(139, 29, 44, 0.18);
        background: #ffffff;
        color: #4b5563;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .kurikulum-filter-pill:hover {
        border-color: #8B1D2C;
        color: #8B1D2C;
    }

    .kurikulum-filter-pill.is-active {
        background: #8B1D2C;
        border-color: #8B1D2C;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(139, 29, 44, 0.22);
    }

    /* Grid Kartu Kurikulum (selaras Panduan Tugas Akhir) */
    .kurikulum-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }

    .kurikulum-card {
        background: #ffffff;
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

    .kurikulum-card.is-berlaku {
        border-color: rgba(242, 183, 5, 0.65);
        box-shadow: 0 10px 30px rgba(139, 29, 44, 0.13);
    }

    .kurikulum-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #8B1D2C 0%, #F2B705 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .kurikulum-card.is-berlaku::before,
    .kurikulum-card:hover::before {
        opacity: 1;
    }

    .kurikulum-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 14px 34px rgba(139, 29, 44, 0.16);
        border-color: #F2B705;
    }

    .kurikulum-card-header {
        padding: 1.75rem;
        background: linear-gradient(135deg, rgba(139, 29, 44, 0.03) 0%, rgba(242, 183, 5, 0.04) 100%);
        border-bottom: 1px solid rgba(139, 29, 44, 0.08);
        flex-shrink: 0;
    }

    .kurikulum-card.is-berlaku .kurikulum-card-header {
        background: linear-gradient(135deg, rgba(139, 29, 44, 0.06) 0%, rgba(242, 183, 5, 0.11) 100%);
    }

    .kurikulum-badge-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        flex-wrap: wrap;
        margin-bottom: 1rem;
    }

    .kurikulum-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.38rem 0.875rem;
        font-size: 0.75rem;
        font-weight: 700;
        border-radius: 20px;
        text-transform: uppercase;
        letter-spacing: 0.45px;
    }

    .kurikulum-badge.is-berlaku {
        background: #F2B705;
        color: #6D161F;
    }

    .kurikulum-badge.is-arsip {
        background: #F1F5F9;
        color: #475569;
        border: 1px solid #CBD5E1;
    }

    .kurikulum-badge svg {
        width: 14px;
        height: 14px;
    }

    .kurikulum-year-pill {
        font-size: 0.78rem;
        font-weight: 700;
        color: #8B1D2C;
        background: rgba(139, 29, 44, 0.08);
        padding: 0.3rem 0.7rem;
        border-radius: 999px;
    }

    .kurikulum-title {
        font-family: 'Libre Baskerville', Georgia, serif;
        font-size: 1.2rem;
        color: #8B1D2C;
        margin: 0 0 0.625rem 0;
        font-weight: 700;
        line-height: 1.45;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .kurikulum-description {
        color: #6b7280;
        font-size: 0.9375rem;
        line-height: 1.6;
        margin: 0;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .kurikulum-card-body {
        padding: 1.5rem 1.75rem 1.75rem;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .kurikulum-meta {
        display: flex;
        align-items: center;
        gap: 1.15rem;
        flex-wrap: wrap;
        flex: 1;
    }

    .kurikulum-meta-item {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        color: #6b7280;
        font-size: 0.85rem;
    }

    .kurikulum-meta-item svg {
        width: 16px;
        height: 16px;
        color: #8B1D2C;
        flex-shrink: 0;
    }

    .kurikulum-action {
        margin-top: 1.35rem;
        padding-top: 1.35rem;
        border-top: 1px solid rgba(139, 29, 44, 0.08);
        display: flex;
        gap: 0.75rem;
        flex-shrink: 0;
    }

    .kurikulum-btn-view {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.625rem;
        padding: 0.75rem 1.5rem;
        background: linear-gradient(135deg, #8B1D2C 0%, #6d161f 100%);
        color: #ffffff;
        font-size: 0.9375rem;
        font-weight: 700;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        flex: 1;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 12px rgba(139, 29, 44, 0.2);
    }

    .kurikulum-btn-view:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(139, 29, 44, 0.3);
    }

    .kurikulum-btn-view:disabled,
    .kurikulum-btn-download:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }

    .kurikulum-btn-view svg,
    .kurikulum-btn-download svg {
        width: 18px;
        height: 18px;
    }

    .kurikulum-btn-download {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.75rem 0.9rem;
        background: #F2B705;
        color: #6d161f;
        font-size: 0.9375rem;
        font-weight: 700;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 12px rgba(242, 183, 5, 0.22);
    }

    .kurikulum-btn-download:hover:not(:disabled) {
        background: #ffd24d;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(242, 183, 5, 0.32);
    }

    .kurikulum-empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
    }

    .kurikulum-empty-icon {
        width: 72px;
        height: 72px;
        color: #9ca3af;
        margin: 0 auto 1.25rem;
    }

    /* PDF Preview Modal (identik dengan Panduan Tugas Akhir) */
    .kurikulum-modal {
        display: none;
        position: fixed;
        inset: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.88);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        backdrop-filter: blur(8px);
        opacity: 0;
        transition: opacity 0.25s ease;
    }

    .kurikulum-modal.active {
        display: flex;
        opacity: 1;
    }

    .kurikulum-modal-content {
        background: #ffffff;
        border-radius: 20px;
        width: 100%;
        max-width: 1200px;
        height: 90%;
        display: flex;
        flex-direction: column;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.4);
        transform: scale(0.95);
        transition: transform 0.25s ease;
        overflow: hidden;
    }

    .kurikulum-modal.active .kurikulum-modal-content {
        transform: scale(1);
    }

    .kurikulum-modal-header {
        padding: 1.25rem 1.75rem;
        border-bottom: 2px solid rgba(139, 29, 44, 0.1);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        background: linear-gradient(135deg, rgba(139, 29, 44, 0.05) 0%, rgba(242, 183, 5, 0.06) 100%);
        flex-shrink: 0;
    }

    .kurikulum-modal-title {
        font-family: 'Libre Baskerville', Georgia, serif;
        font-size: 1.25rem;
        color: #8B1D2C;
        font-weight: 700;
        margin: 0;
    }

    .kurikulum-modal-actions {
        display: flex;
        align-items: center;
        gap: 0.65rem;
    }

    .kurikulum-modal-dl {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.5rem 0.95rem;
        border-radius: 10px;
        background: #F2B705;
        color: #6d161f;
        font-size: 0.85rem;
        font-weight: 700;
        text-decoration: none;
    }

    .kurikulum-modal-dl:hover {
        background: #ffd24d;
    }

    .kurikulum-modal-close {
        background: none;
        border: none;
        color: #6b7280;
        cursor: pointer;
        padding: 0.45rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: all 0.2s ease;
    }

    .kurikulum-modal-close:hover {
        background: rgba(139, 29, 44, 0.1);
        color: #8B1D2C;
        transform: rotate(90deg);
    }

    .kurikulum-modal-close svg {
        width: 24px;
        height: 24px;
    }

    .kurikulum-modal-body {
        flex: 1;
        overflow: hidden;
        background: #f5f5f5;
    }

    .kurikulum-pdf-iframe {
        width: 100%;
        height: 100%;
        border: none;
    }

    @media (max-width: 768px) {
        .kurikulum-main {
            padding: 3rem 1rem;
        }
        .kurikulum-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        .kurikulum-modal-header {
            padding: 1rem 1.25rem;
        }
    }
</style>

<main class="kurikulum-main">
    <div class="kurikulum-controls" data-aos="fade-up" data-aos-duration="600">
        <div class="kurikulum-search-wrapper">
            <svg class="kurikulum-search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input type="search" id="kurikulumSearchInput" class="kurikulum-search-input" placeholder="Cari kurikulum berdasarkan judul, tahun, atau status..." aria-label="Cari dokumen kurikulum">
        </div>
        <div id="kurikulumFilterPills" class="kurikulum-filter-pills" style="display:none;" role="tablist" aria-label="Filter status kurikulum">
            <button type="button" class="kurikulum-filter-pill is-active" data-filter="all">Semua</button>
            <button type="button" class="kurikulum-filter-pill" data-filter="Berlaku">Berlaku Saat Ini</button>
            <button type="button" class="kurikulum-filter-pill" data-filter="Arsip">Arsip Terdahulu</button>
        </div>
    </div>

    <div id="kurikulumGrid" class="kurikulum-grid"></div>

    <div id="kurikulumEmptyState" class="kurikulum-empty-state" style="display:none;" data-aos="fade-in">
        <svg class="kurikulum-empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
        <h3 style="font-family:'Libre Baskerville',Georgia,serif;font-size:1.4rem;color:#8B1D2C;margin:0 0 0.5rem;">Tidak ada dokumen kurikulum yang ditemukan</h3>
        <p style="color:#6b7280;margin:0;">Coba gunakan kata kunci lain atau periksa kembali filter status.</p>
    </div>
</main>

<!-- PDF Preview Modal -->
<div id="kurikulumPdfModal" class="kurikulum-modal" role="dialog" aria-labelledby="kurikulumModalTitle" aria-modal="true">
    <div class="kurikulum-modal-content">
        <div class="kurikulum-modal-header">
            <h3 id="kurikulumModalTitle" class="kurikulum-modal-title">Preview Kurikulum</h3>
            <div class="kurikulum-modal-actions">
                <a id="kurikulumModalDownload" class="kurikulum-modal-dl" href="#" target="_blank" rel="noopener noreferrer" download>
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>Download PDF</span>
                </a>
                <button type="button" id="kurikulumModalClose" class="kurikulum-modal-close" aria-label="Tutup preview">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
        </div>
        <div class="kurikulum-modal-body">
            <iframe id="kurikulumPdfIframe" class="kurikulum-pdf-iframe" title="Pratinjau Dokumen Kurikulum"></iframe>
        </div>
    </div>
</div>

<script>
(function () {
    const kurikulumData = <?php echo wp_json_encode( function_exists( 'sosiologi_get_kurikulum_items' ) ? sosiologi_get_kurikulum_items() : array() ); ?>;
    const searchInput   = document.getElementById('kurikulumSearchInput');
    const filterWrap    = document.getElementById('kurikulumFilterPills');
    const gridEl        = document.getElementById('kurikulumGrid');
    const emptyEl       = document.getElementById('kurikulumEmptyState');
    const modal         = document.getElementById('kurikulumPdfModal');
    const modalClose    = document.getElementById('kurikulumModalClose');
    const modalTitle    = document.getElementById('kurikulumModalTitle');
    const modalDownload = document.getElementById('kurikulumModalDownload');
    const pdfIframe     = document.getElementById('kurikulumPdfIframe');

    let activeFilter = 'all';

    function esc(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function formatDateId(dateStr) {
        if (!dateStr) return '-';
        const d = new Date(dateStr);
        if (isNaN(d.getTime())) return esc(dateStr);
        return d.toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' });
    }

    // Tampilkan filter Berlaku/Arsip bila terdapat kedua kategori
    const hasBerlaku = kurikulumData.some(item => item.status_berlaku === 'Berlaku');
    const hasArsip   = kurikulumData.some(item => item.status_berlaku !== 'Berlaku');
    if (filterWrap && hasBerlaku && hasArsip) {
        filterWrap.style.display = 'flex';
    }

    function createKurikulumCard(item, index) {
        const isBerlaku   = item.status_berlaku === 'Berlaku';
        const badgeClass  = isBerlaku ? 'is-berlaku' : 'is-arsip';
        const badgeLabel  = isBerlaku ? 'Berlaku Saat Ini' : 'Arsip';
        const cardClass   = isBerlaku ? 'kurikulum-card is-berlaku' : 'kurikulum-card';
        const hasFile     = Boolean(item.preview_url || item.download_url || item.pdf_url || item.driveId);
        const badgeIcon   = isBerlaku
            ? '<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
            : '<svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>';

        const yearHtml = item.tahun_berlaku
            ? `<span class="kurikulum-year-pill">Tahun ${esc(item.tahun_berlaku)}</span>`
            : '';

        const sizeMeta = item.size
            ? `<div class="kurikulum-meta-item">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>${esc(item.size)}</span>
               </div>`
            : '';

        return `
            <article class="${cardClass}" data-aos="fade-up" data-aos-duration="600" data-aos-delay="${(index % 3) * 100}" onclick="openKurikulumModal(${Number(item.id)})">
                <div class="kurikulum-card-header">
                    <div class="kurikulum-badge-row">
                        <span class="kurikulum-badge ${badgeClass}">${badgeIcon}${badgeLabel}</span>
                        ${yearHtml}
                    </div>
                    <h3 class="kurikulum-title">${esc(item.title)}</h3>
                    <p class="kurikulum-description">${esc(item.description || 'Dokumen kurikulum resmi Program Studi Sosiologi FISIP Universitas Tadulako.')}</p>
                </div>
                <div class="kurikulum-card-body">
                    <div class="kurikulum-meta">
                        <div class="kurikulum-meta-item">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>${formatDateId(item.date)}</span>
                        </div>
                        ${sizeMeta}
                    </div>
                    <div class="kurikulum-action">
                        <button type="button" class="kurikulum-btn-view" ${hasFile ? '' : 'disabled'} onclick="event.stopPropagation(); openKurikulumModal(${Number(item.id)})">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <span>${hasFile ? 'Lihat' : 'Belum Ada File'}</span>
                        </button>
                        <button type="button" class="kurikulum-btn-download" ${hasFile ? '' : 'disabled'} onclick="event.stopPropagation(); downloadKurikulum(${Number(item.id)})" aria-label="Download kurikulum" title="Download PDF">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </article>
        `;
    }

    function applyFilterAndRender() {
        const q = (searchInput ? searchInput.value : '').toLowerCase().trim();
        const filtered = kurikulumData.filter(function (item) {
            if (activeFilter !== 'all' && item.status_berlaku !== activeFilter) {
                return false;
            }
            if (!q) return true;
            return (
                String(item.title || '').toLowerCase().includes(q) ||
                String(item.description || '').toLowerCase().includes(q) ||
                String(item.tahun_berlaku || '').toLowerCase().includes(q) ||
                String(item.status_berlaku || '').toLowerCase().includes(q)
            );
        });

        if (filtered.length === 0) {
            gridEl.style.display = 'none';
            emptyEl.style.display = 'block';
        } else {
            gridEl.style.display = 'grid';
            emptyEl.style.display = 'none';
            gridEl.innerHTML = filtered.map(createKurikulumCard).join('');
        }
        if (window.SosiologiUI && typeof window.SosiologiUI.refreshAOS === 'function') {
            window.SosiologiUI.refreshAOS();
        }
    }

    window.openKurikulumModal = function (id) {
        const item = kurikulumData.find(x => Number(x.id) === Number(id));
        if (!item) return;
        const embedUrl = item.preview_url || (item.driveId ? `https://drive.google.com/file/d/${item.driveId}/preview` : item.pdf_url);
        const dlUrl    = item.download_url || (item.driveId ? `https://drive.google.com/uc?export=download&id=${item.driveId}` : item.pdf_url);
        if (!embedUrl) return;

        pdfIframe.src = embedUrl + (embedUrl.includes('#') ? '' : '#view=FitH');
        modalTitle.textContent = item.title;
        if (modalDownload) {
            modalDownload.href = dlUrl || embedUrl;
            modalDownload.style.display = dlUrl ? 'inline-flex' : 'none';
        }
        modal.classList.add('active');
    };

    window.downloadKurikulum = function (id) {
        const item = kurikulumData.find(x => Number(x.id) === Number(id));
        if (!item) return;
        const dlUrl = item.download_url || (item.driveId ? `https://drive.google.com/uc?export=download&id=${item.driveId}` : item.pdf_url);
        if (!dlUrl) return;
        window.open(dlUrl, '_blank', 'noopener,noreferrer');
    };

    function closeModal() {
        modal.classList.remove('active');
        setTimeout(function () {
            pdfIframe.src = '';
        }, 250);
    }

    modalClose.addEventListener('click', closeModal);
    modal.addEventListener('click', function (e) {
        if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', function (e) {
        if (modal.classList.contains('active') && e.key === 'Escape') closeModal();
    });

    if (searchInput) {
        searchInput.addEventListener('input', applyFilterAndRender);
    }

    if (filterWrap) {
        filterWrap.querySelectorAll('.kurikulum-filter-pill').forEach(function (btn) {
            btn.addEventListener('click', function () {
                activeFilter = btn.getAttribute('data-filter') || 'all';
                filterWrap.querySelectorAll('.kurikulum-filter-pill').forEach(b => b.classList.remove('is-active'));
                btn.classList.add('is-active');
                applyFilterAndRender();
            });
        });
    }

    applyFilterAndRender();
})();
</script>

<?php
get_footer();
