/**
 * Sosiologi UI Helper - Reusable Grid, Filter, Pagination & Auto-AOS Engine
 */
window.SosiologiUI = {
  escapeHtml(value) {
    const div = document.createElement('div');
    div.textContent = String(value == null ? '' : value);
    return div.innerHTML;
  },

  formatDate(dateString) {
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    const date = new Date(dateString);
    if (isNaN(date.getTime())) return dateString;
    return `${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;
  },

  _aosInitialized: false,
  _hoverListenerAdded: false,

  _canAssignAOS(el) {
    return el && !el.hasAttribute('data-aos') && !el.hasAttribute('data-aos-done');
  },

  _setupHoverPreservation() {
    if (this._hoverListenerAdded) return;
    this._hoverListenerAdded = true;

    document.addEventListener('aos:in', (event) => {
      const el = event && event.detail;
      if (!el || !el.hasAttribute || !el.hasAttribute('data-aos')) return;
      if (el.getAttribute('data-aos-once') === 'false') return;

      const duration = parseInt(el.getAttribute('data-aos-duration') || '650', 10) || 650;
      const delay = parseInt(el.getAttribute('data-aos-delay') || '0', 10) || 0;

      window.setTimeout(() => {
        if (!el.isConnected) return;
        el.setAttribute('data-aos-done', '1');
        el.removeAttribute('data-aos');
        el.removeAttribute('data-aos-duration');
        el.removeAttribute('data-aos-delay');
        el.removeAttribute('data-aos-easing');
        el.classList.remove('aos-init', 'aos-animate');
      }, duration + delay + 80);
    });
  },

  initAOS() {
    if (!window.AOS) return;
    if (this._aosInitialized) {
      window.AOS.refreshHard();
      return;
    }

    this._setupHoverPreservation();
    this._aosInitialized = true;

    window.AOS.init({
      duration: 650,
      easing: 'ease-out-cubic',
      once: true,
      offset: 40,
      anchorPlacement: 'top-bottom',
      disable: () => window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches
    });
  },

  refreshAOS() {
    if (!window.AOS) return;
    if (!this._aosInitialized) {
      this.applyGlobalAOS();
      this.initAOS();
      return;
    }
    window.AOS.refreshHard();
  },

  /**
   * Menerapkan atribut data-aos secara otomatis dan konsisten ke seluruh elemen halaman
   */
  applyGlobalAOS(root = document) {
    // 1. Filter bar, permukaan kartu utama, & blok konten WP standar
    root.querySelectorAll('.ui-filter-bar, .ui-surface-card, .wp-block-query-title, .wp-block-post-featured-image').forEach((el) => {
      if (this._canAssignAOS(el)) {
        el.setAttribute('data-aos', 'fade-up');
        el.setAttribute('data-aos-duration', '650');
      }
    });

    // 2. Kartu dalam grid (stagger berurutan per kolom: 0ms, 100ms, 200ms)
    root.querySelectorAll('.ui-card-grid .ui-card').forEach((card, index) => {
      if (this._canAssignAOS(card)) {
        card.setAttribute('data-aos', 'fade-up');
        card.setAttribute('data-aos-duration', '600');
        card.setAttribute('data-aos-delay', String((index % 3) * 100));
      }
    });

    // 3. Kartu fitur / CPL / dosen / tendik / grid konten lainnya dengan [data-aos-group]
    root.querySelectorAll('[data-aos-group]').forEach((group) => {
      const animation = group.getAttribute('data-aos-group') || 'fade-up';
      const stagger = parseInt(group.getAttribute('data-aos-stagger') || '100', 10) || 100;
      const duration = group.getAttribute('data-aos-group-duration') || '600';
      const cols = parseInt(group.getAttribute('data-aos-cols') || '4', 10) || 4;

      Array.from(group.children).forEach((child, index) => {
        if (this._canAssignAOS(child)) {
          child.setAttribute('data-aos', animation);
          child.setAttribute('data-aos-duration', duration);
          child.setAttribute('data-aos-delay', String((index % cols) * stagger));
        }
      });
    });

    // 4. Loop posting blok WordPress bawaan (archive/search/index)
    root.querySelectorAll('.wp-block-post-template > li').forEach((item, index) => {
      if (this._canAssignAOS(item)) {
        item.setAttribute('data-aos', 'fade-up');
        item.setAttribute('data-aos-duration', '600');
        item.setAttribute('data-aos-delay', String((index % 3) * 100));
      }
    });

    // 5. Refresh atau inisialisasi AOS agar elemen baru langsung teranimasi
    if (this._aosInitialized) {
      window.AOS.refreshHard();
    } else if (root !== document) {
      this.applyGlobalAOS(document);
      this.initAOS();
    }
  },

  createPaginatedGrid(config) {
    const {
      data = [],
      gridId = 'contentGrid',
      paginationId = 'paginationContainer',
      itemsPerPage = 9,
      renderCard,
      emptyTitle = 'Data Tidak Ditemukan',
      emptyMessage = 'Tidak ada item yang sesuai dengan pencarian Anda.'
    } = config;

    let currentPage = 1;
    let filteredData = [...data];

    const gridEl = document.getElementById(gridId);
    const paginationEl = document.getElementById(paginationId);

    function render() {
      if (!gridEl) return;
      const start = (currentPage - 1) * itemsPerPage;
      const pageItems = filteredData.slice(start, start + itemsPerPage);

      if (pageItems.length === 0) {
        gridEl.innerHTML = `
          <div class="ui-empty-state" data-aos="fade-in">
            <h3 class="text-xl mb-2 text-gray-800">${SosiologiUI.escapeHtml(emptyTitle)}</h3>
            <p class="text-slate-500 max-w-md mx-auto">${SosiologiUI.escapeHtml(emptyMessage)}</p>
          </div>
        `;
        if (paginationEl) paginationEl.innerHTML = '';
        SosiologiUI.applyGlobalAOS(gridEl);
        return;
      }

      gridEl.innerHTML = pageItems.map(renderCard).join('');
      renderPagination();
      // Terapkan animasi stagger otomatis ke kartu yang baru di-render
      SosiologiUI.applyGlobalAOS(gridEl);
    }

    function renderPagination() {
      if (!paginationEl) return;
      const totalPages = Math.ceil(filteredData.length / itemsPerPage);
      if (totalPages <= 1) {
        paginationEl.innerHTML = '';
        return;
      }

      let html = `<button type="button" class="ui-page-btn" data-page="${currentPage - 1}" ${currentPage === 1 ? 'disabled' : ''}>&laquo; Prev</button>`;

      const maxVisible = 5;
      let startPage = Math.max(1, currentPage - Math.floor(maxVisible / 2));
      let endPage = Math.min(totalPages, startPage + maxVisible - 1);
      if (endPage - startPage < maxVisible - 1) {
        startPage = Math.max(1, endPage - maxVisible + 1);
      }

      for (let i = startPage; i <= endPage; i++) {
        html += `<button type="button" class="ui-page-btn ${i === currentPage ? 'active' : ''}" data-page="${i}">${i}</button>`;
      }

      html += `<button type="button" class="ui-page-btn" data-page="${currentPage + 1}" ${currentPage === totalPages ? 'disabled' : ''}>Next &raquo;</button>`;
      paginationEl.innerHTML = html;

      paginationEl.querySelectorAll('.ui-page-btn:not(:disabled)').forEach(btn => {
        btn.addEventListener('click', () => {
          currentPage = Number(btn.dataset.page);
          render();
          gridEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
      });
    }

    return {
      filter(predicateFn) {
        filteredData = data.filter(predicateFn);
        currentPage = 1;
        render();
      },
      render
    };
  }
};

// Jalankan otomatis saat DOM siap di semua halaman
document.addEventListener('DOMContentLoaded', () => {
  SosiologiUI.applyGlobalAOS();
  SosiologiUI.initAOS();
});