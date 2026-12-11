/**
 * Portal Sosiologi - Admin Interactive Controller
 * Mengelola DataTable CRUD, Modal Dinamis, Media Library Picker,
 * Menu Builder, Repeater JSON, Role Matrix, dan Sync Laman.
 */
(function () {
    'use strict';

    const cfg = window.SosiologiPortalConfig || {};

    function escHtml(str) {
        return String(str === undefined || str === null ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    /**
     * Helper Google Drive Image URL -> https://lh3.googleusercontent.com/d/{ID}
     */
    function isDriveFolderUrl(raw) {
        return /\/drive\/(?:u\/\d+\/)?folders\//i.test(String(raw || '').trim());
    }

    function extractDriveImageId(raw) {
        const val = String(raw || '').trim();
        if (!val || isDriveFolderUrl(val)) return '';
        let m = val.match(/^https?:\/\/lh\d*\.googleusercontent\.com\/d\/([A-Za-z0-9_-]{10,80})/i);
        if (m) return m[1];
        m = val.match(/^https?:\/\/(?:drive|docs)\.google\.com\/(?:u\/\d+\/)?(?:file|document|spreadsheets|presentation)\/d\/([A-Za-z0-9_-]{10,80})/i);
        if (m) return m[1];
        if (/^https?:\/\/drive\.google\.com\/(?:u\/\d+\/)?(?:open|uc|thumbnail)\b/i.test(val)) {
            try {
                const u = new URL(val);
                const id = u.searchParams.get('id') || '';
                if (/^[A-Za-z0-9_-]{10,80}$/.test(id)) return id;
            } catch (e) { /* ignore */ }
        }
        if (/^[A-Za-z0-9_-]{20,60}$/.test(val)) return val;
        return '';
    }

    function normalizeDriveImageUrl(raw) {
        const val = String(raw || '').trim();
        if (!val || isDriveFolderUrl(val)) return '';
        const id = extractDriveImageId(val);
        if (id) return 'https://lh3.googleusercontent.com/d/' + id;
        return val;
    }

    function setDriveWarning(warnEl, msg) {
        if (!warnEl) return;
        if (msg) {
            warnEl.textContent = msg;
            warnEl.style.display = 'block';
        } else {
            warnEl.textContent = '';
            warnEl.style.display = 'none';
        }
    }

    function renderImagePreview(prevEl, warnEl, rawUrl, isPdf) {
        setDriveWarning(warnEl, '');
        if (!prevEl) return;
        const val = String(rawUrl || '').trim();
        if (!val) {
            prevEl.innerHTML = '<span>Kosong</span>';
            return;
        }
        if (isDriveFolderUrl(val)) {
            prevEl.innerHTML = '<span style="color:#B91C1C;font-weight:600;">Bukan File</span>';
            setDriveWarning(warnEl, 'Tautan yang dimasukkan adalah folder Google Drive, bukan file gambar. Salin tautan file gambar langsung.');
            return;
        }
        const norm = normalizeDriveImageUrl(val);
        if (isPdf || /\.pdf(\?|$)/i.test(norm)) {
            prevEl.innerHTML = '<span>PDF Tersedia</span>';
            return;
        }
        prevEl.innerHTML = '';
        const img = document.createElement('img');
        img.alt = 'Preview';
        img.referrerPolicy = 'no-referrer';
        img.onload = function () {
            setDriveWarning(warnEl, '');
        };
        img.onerror = function () {
            prevEl.innerHTML = '<span style="color:#B91C1C;font-weight:600;">Gagal Muat</span>';
            if (norm.indexOf('lh3.googleusercontent.com/d/') !== -1) {
                setDriveWarning(warnEl, 'Gambar Google Drive gagal dimuat. Pastikan akses berbagi file sudah diatur ke: Siapa saja yang memiliki link (Pengakses lihat / Viewer).');
            } else {
                setDriveWarning(warnEl, 'Pratinjau gambar gagal dimuat. Periksa kembali URL gambar atau izin aksesnya.');
            }
        };
        img.src = norm;
        prevEl.appendChild(img);
    }

    function showToast(message, type) {
        const isError = type === 'error';
        const duration = isError ? 5200 : 3200;
        let wrap = document.getElementById('spToastWrap');
        if (!wrap) {
            wrap = document.createElement('div');
            wrap.id = 'spToastWrap';
            wrap.className = 'sp-toast-wrap';
            wrap.setAttribute('role', 'status');
            wrap.setAttribute('aria-live', 'polite');
            wrap.addEventListener('click', function (e) {
                if (e.target === wrap) {
                    wrap.querySelectorAll('.sp-toast').forEach((t) => {
                        if (typeof t._dismiss === 'function') t._dismiss();
                    });
                }
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && wrap.classList.contains('is-visible')) {
                    wrap.querySelectorAll('.sp-toast').forEach((t) => {
                        if (typeof t._dismiss === 'function') t._dismiss();
                    });
                }
            });
            document.body.appendChild(wrap);
        }

        const iconSvg = isError
            ? '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>'
            : '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>';

        const toast = document.createElement('div');
        toast.className = 'sp-toast ' + (isError ? 'is-error' : 'is-success');
        toast.innerHTML =
            '<div class="sp-toast-icon" aria-hidden="true">' + iconSvg + '</div>' +
            '<div class="sp-toast-body">' +
                '<div class="sp-toast-title">' + (isError ? 'Terjadi Kesalahan' : 'Berhasil') + '</div>' +
                '<p class="sp-toast-msg">' + escHtml(message) + '</p>' +
            '</div>' +
            '<button type="button" class="sp-toast-close" aria-label="Tutup notifikasi">' +
                '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>' +
            '</button>' +
            '<div class="sp-toast-progress" style="animation-duration:' + duration + 'ms;"></div>';

        let timer = null;
        let dismissed = false;
        const dismiss = function () {
            if (dismissed) return;
            dismissed = true;
            clearTimeout(timer);
            toast.classList.add('is-leaving');
            setTimeout(() => {
                toast.remove();
                if (!wrap.querySelector('.sp-toast')) {
                    wrap.classList.remove('is-visible');
                }
            }, 190);
        };
        toast._dismiss = dismiss;

        const closeBtn = toast.querySelector('.sp-toast-close');
        if (closeBtn) closeBtn.addEventListener('click', dismiss);

        const progEl = toast.querySelector('.sp-toast-progress');
        toast.addEventListener('mouseenter', function () {
            clearTimeout(timer);
            if (progEl) progEl.style.animationPlayState = 'paused';
        });
        toast.addEventListener('mouseleave', function () {
            if (progEl) progEl.style.animationPlayState = 'running';
            timer = setTimeout(dismiss, 1600);
        });

        wrap.appendChild(toast);
        requestAnimationFrame(() => {
            wrap.classList.add('is-visible');
        });
        timer = setTimeout(dismiss, duration);
    }

    function initAutoCenterNotices() {
        const alerts = document.querySelectorAll('.sp-alert[data-sp-toast-auto]');
        if (!alerts.length) return;
        alerts.forEach((el) => {
            const msg = (el.textContent || '').trim();
            const type = el.classList.contains('sp-alert-error') ? 'error' : 'success';
            if (msg) {
                showToast(msg, type);
            }
            el.style.display = 'none';
        });
        try {
            const url = new URL(window.location.href);
            ['sp_saved', 'excel_status', 'excel_msg'].forEach((k) => url.searchParams.delete(k));
            window.history.replaceState({}, document.title, url.toString());
        } catch (e) { /* ignore */ }
    }

    async function ajaxPost(action, payload) {
        const fd = new FormData();
        fd.append('action', action);
        fd.append('_ajax_nonce', cfg.nonce || '');
        Object.keys(payload || {}).forEach((k) => {
            const val = payload[k];
            if (typeof val === 'object' && val !== null) {
                fd.append(k, JSON.stringify(val));
            } else {
                fd.append(k, val === undefined || val === null ? '' : val);
            }
        });

        const res = await fetch(cfg.ajaxUrl || window.ajaxurl, {
            method: 'POST',
            credentials: 'same-origin',
            body: fd,
        });
        const json = await res.json();
        if (!json || !json.success) {
            throw new Error((json && json.data && json.data.message) || 'Terjadi kesalahan pada server.');
        }
        return json.data;
    }

    /**
     * Global WordPress Media Picker untuk input statis maupun modal dinamis.
     */
    function openWpMedia(options, onSelect) {
        if (!window.wp || !window.wp.media) {
            showToast('WordPress Media Library belum termuat.', 'error');
            return;
        }
        const frame = window.wp.media({
            title: options.title || 'Pilih File Media',
            library: options.libraryType ? { type: options.libraryType } : {},
            button: { text: options.buttonText || 'Gunakan File Ini' },
            multiple: false,
        });
        frame.on('select', function () {
            const att = frame.state().get('selection').first().toJSON();
            if (typeof onSelect === 'function') {
                onSelect(att);
            }
        });
        frame.open();
    }

    /**
     * Pembatasan input hanya angka (0-9) untuk NIDN, NIP, No. HP / WhatsApp.
     * Mendukung blokir tombol huruf/simbol sekaligus pembersihan otomatis saat paste.
     */
    function bindNumericOnlyInputs(root) {
        const container = root || document;
        container.querySelectorAll('[data-sp-numeric-only="1"]').forEach((inp) => {
            if (inp.dataset.spNumBound === '1') return;
            inp.dataset.spNumBound = '1';

            const sanitizeDigits = function () {
                const raw = String(inp.value || '');
                const cleaned = raw.replace(/\D+/g, '');
                if (raw !== cleaned) {
                    const pos = inp.selectionStart;
                    const diff = raw.length - cleaned.length;
                    inp.value = cleaned;
                    if (typeof pos === 'number' && typeof inp.setSelectionRange === 'function') {
                        const nextPos = Math.max(0, pos - diff);
                        inp.setSelectionRange(nextPos, nextPos);
                    }
                }
            };

            inp.addEventListener('keydown', function (e) {
                if (e.ctrlKey || e.metaKey || e.altKey) return;
                const allowedKeys = [
                    'Backspace', 'Delete', 'Tab', 'Escape', 'Enter',
                    'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown',
                    'Home', 'End',
                ];
                if (allowedKeys.includes(e.key)) return;
                if (!/^[0-9]$/.test(e.key)) {
                    e.preventDefault();
                }
            });

            inp.addEventListener('input', sanitizeDigits);
            inp.addEventListener('paste', function () {
                setTimeout(sanitizeDigits, 0);
            });
            inp.addEventListener('blur', sanitizeDigits);
        });
    }

    function bindStaticMediaPickers(root) {
        const container = root || document;
        container.querySelectorAll('[data-sp-media-picker]').forEach((btn) => {
            if (btn.dataset.spBound === '1') return;
            btn.dataset.spBound = '1';
            btn.addEventListener('click', function () {
                const targetId = btn.getAttribute('data-target-id');
                const targetUrl = btn.getAttribute('data-target-url');
                const previewId = btn.getAttribute('data-preview-id');
                const warnId = btn.getAttribute('data-warn-id');
                const mediaType = btn.getAttribute('data-media-type') || 'image';

                openWpMedia(
                    {
                        title: mediaType === 'application/pdf' ? 'Pilih File PDF' : 'Pilih Gambar',
                        libraryType: mediaType === 'all' ? '' : mediaType,
                    },
                    function (att) {
                        if (targetId) {
                            const idEl = document.getElementById(targetId);
                            if (idEl) idEl.value = att.id || 0;
                        }
                        if (targetUrl) {
                            const urlEl = document.getElementById(targetUrl);
                            if (urlEl) urlEl.value = att.url || '';
                        }
                        const warnEl = warnId ? document.getElementById(warnId) : null;
                        setDriveWarning(warnEl, '');
                        if (previewId) {
                            const prevEl = document.getElementById(previewId);
                            if (prevEl) {
                                if ((att.type === 'image' || (!mediaType.includes('pdf') && !(att.url || '').match(/\.pdf(\?|$)/i))) && att.url) {
                                    prevEl.innerHTML = '<img src="' + escHtml(att.url) + '" alt="Preview" referrerpolicy="no-referrer">';
                                } else {
                                    prevEl.innerHTML = '<span>' + escHtml(att.filename || 'File dipilih') + '</span>';
                                }
                            }
                        }
                    }
                );
            });
        });

        container.querySelectorAll('[data-sp-media-clear]').forEach((btn) => {
            if (btn.dataset.spBound === '1') return;
            btn.dataset.spBound = '1';
            btn.addEventListener('click', function () {
                const targetId = btn.getAttribute('data-target-id');
                const targetUrl = btn.getAttribute('data-target-url');
                const previewId = btn.getAttribute('data-preview-id');
                const warnId = btn.getAttribute('data-warn-id');
                if (targetId && document.getElementById(targetId)) document.getElementById(targetId).value = '0';
                if (targetUrl && document.getElementById(targetUrl)) document.getElementById(targetUrl).value = '';
                if (previewId && document.getElementById(previewId)) document.getElementById(previewId).innerHTML = '<span>Kosong</span>';
                if (warnId && document.getElementById(warnId)) setDriveWarning(document.getElementById(warnId), '');
            });
        });

        container.querySelectorAll('[data-sp-image-url]').forEach((inp) => {
            if (inp.dataset.spDriveBound === '1') return;
            inp.dataset.spDriveBound = '1';

            const handleUrlChange = function (shouldRewrite) {
                const targetId = inp.getAttribute('data-target-id');
                const previewId = inp.getAttribute('data-preview-id');
                const warnId = inp.getAttribute('data-warn-id');
                const raw = String(inp.value || '').trim();
                const prevEl = previewId ? document.getElementById(previewId) : null;
                const warnEl = warnId ? document.getElementById(warnId) : null;

                // Reset attachment_id agar URL / link Google Drive yang baru ditempel menjadi prioritas saat disimpan
                if (targetId && document.getElementById(targetId)) {
                    document.getElementById(targetId).value = '0';
                }

                if (shouldRewrite && raw && !isDriveFolderUrl(raw)) {
                    const driveId = extractDriveImageId(raw);
                    if (driveId) {
                        inp.value = 'https://lh3.googleusercontent.com/d/' + driveId;
                    }
                }
                renderImagePreview(prevEl, warnEl, inp.value, false);
            };

            let debounceTimer = null;
            inp.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function () {
                    handleUrlChange(false);
                }, 260);
            });
            inp.addEventListener('change', function () {
                clearTimeout(debounceTimer);
                handleUrlChange(true);
            });
            inp.addEventListener('blur', function () {
                clearTimeout(debounceTimer);
                handleUrlChange(true);
            });
            inp.addEventListener('paste', function () {
                setTimeout(function () {
                    handleUrlChange(true);
                }, 20);
            });
        });
    }

    /**
     * Controller DataTable & Modal CRUD untuk halaman Manajemen Data & Kotak Masuk.
     */
    function initDataManager() {
        const mount = document.getElementById('spDataManagerApp');
        if (!mount || !window.SosiologiPortalData) return;

        const isSortableModule = Boolean(window.SosiologiPortalData.schema && window.SosiologiPortalData.schema.sortable_rows);
        const state = {
            module: window.SosiologiPortalData.module,
            schema: window.SosiologiPortalData.schema,
            rows: Array.isArray(window.SosiologiPortalData.rows) ? window.SosiologiPortalData.rows : [],
            filtered: [],
            search: '',
            filterVal: '',
            sortKey: isSortableModule ? null : 'id',
            sortDir: isSortableModule ? 'asc' : 'desc',
            page: 1,
            perPage: isSortableModule ? 25 : 10,
            selectedIds: new Set(),
        };

        const searchEl = document.getElementById('spDtSearch');
        const filterEl = document.getElementById('spDtFilter');
        const perPageEl = document.getElementById('spDtPerPage');
        if (perPageEl && isSortableModule) {
            perPageEl.value = '25';
        }
        const tbodyEl = document.getElementById('spDtBody');
        const theadEl = document.getElementById('spDtHead');
        const infoEl = document.getElementById('spDtInfo');
        const pagWrapEl = document.getElementById('spDtFooter');
        const pagEl = document.getElementById('spDtPagination');
        const selectAllEl = document.getElementById('spDtSelectAll');
        const bulkDeleteBtn = document.getElementById('spBulkDeleteBtn');
        const addBtn = document.getElementById('spAddNewBtn');
        const resetOrderBtn = document.getElementById('spResetOrderBtn');
        const totalCountEl = document.getElementById('spTotalCountLabel');

        function canDragNow() {
            return isSortableModule && !state.search.trim() && !state.filterVal && !state.sortKey;
        }

        // Modal Elements
        const modalBackdrop = document.getElementById('spCrudModalBackdrop');
        const modalTitleEl = document.getElementById('spModalTitle');
        const modalBodyEl = document.getElementById('spModalBody');
        const modalFormEl = document.getElementById('spCrudForm');
        const modalSaveBtn = document.getElementById('spModalSaveBtn');

        function populateFilterDropdown() {
            if (!filterEl || !state.schema.filterField) return;
            const fKey = state.schema.filterField;
            const values = Array.from(
                new Set(
                    state.rows
                        .map((r) => String(r[fKey] || '').trim())
                        .filter((v) => v !== '')
                )
            ).sort((a, b) => b.localeCompare(a, 'id'));

            filterEl.innerHTML = '<option value="">Semua ' + escHtml(state.schema.filterLabel || 'Filter') + '</option>';
            values.forEach((v) => {
                const opt = document.createElement('option');
                opt.value = v;
                opt.textContent = v;
                filterEl.appendChild(opt);
            });
        }

        function applyFiltersAndSort() {
            const q = state.search.toLowerCase().trim();
            const fKey = state.schema.filterField;

            state.filtered = state.rows.filter((row) => {
                if (fKey && state.filterVal && String(row[fKey] || '') !== state.filterVal) {
                    return false;
                }
                if (!q) return true;
                return Object.values(row).some((val) => String(val || '').toLowerCase().includes(q));
            });

            if (state.sortKey) {
                state.filtered.sort((a, b) => {
                    const av = a[state.sortKey] ?? '';
                    const bv = b[state.sortKey] ?? '';
                    const an = Number(av);
                    const bn = Number(bv);
                    let cmp = 0;
                    if (!Number.isNaN(an) && !Number.isNaN(bn) && String(av) !== '' && String(bv) !== '') {
                        cmp = an - bn;
                    } else {
                        cmp = String(av).localeCompare(String(bv), 'id');
                    }
                    return state.sortDir === 'asc' ? cmp : -cmp;
                });
            }
        }

        function renderHeader() {
            const cols = state.schema.columns || [];
            let html = '<tr>';
            if (isSortableModule) {
                html += '<th style="width:36px;" title="Seret baris untuk mengatur urutan"></th>';
            }
            html += '<th style="width:38px;"><input type="checkbox" id="spDtSelectAllInner" aria-label="Pilih semua"></th>';
            html += '<th style="width:46px;">No</th>';
            cols.forEach((col) => {
                const arrow = state.sortKey === col.key ? (state.sortDir === 'asc' ? ' ▲' : ' ▼') : '';
                html += '<th class="is-sortable" data-sort-key="' + escHtml(col.key) + '">' + escHtml(col.label) + arrow + '</th>';
            });
            html += '<th style="width:160px; text-align:right;">Aksi</th></tr>';
            theadEl.innerHTML = html;

            const innerSelectAll = document.getElementById('spDtSelectAllInner');
            if (innerSelectAll) {
                innerSelectAll.checked = state.filtered.length > 0 && state.filtered.every((r) => state.selectedIds.has(Number(r.id)));
                innerSelectAll.addEventListener('change', function () {
                    state.filtered.forEach((r) => {
                        if (innerSelectAll.checked) {
                            state.selectedIds.add(Number(r.id));
                        } else {
                            state.selectedIds.delete(Number(r.id));
                        }
                    });
                    renderBody();
                    updateBulkBtn();
                });
            }

            theadEl.querySelectorAll('th[data-sort-key]').forEach((th) => {
                th.addEventListener('click', function () {
                    const k = th.getAttribute('data-sort-key');
                    if (state.sortKey === k) {
                        if (state.sortDir === 'asc') {
                            state.sortDir = 'desc';
                        } else if (isSortableModule) {
                            // Klik ketiga pada modul sortable mengembalikan ke urutan asli (drag & drop / pangkat)
                            state.sortKey = null;
                            state.sortDir = 'asc';
                        } else {
                            state.sortDir = 'asc';
                        }
                    } else {
                        state.sortKey = k;
                        state.sortDir = 'asc';
                    }
                    render();
                });
            });
        }

        function renderCell(row, col) {
            const val = row[col.key] ?? '';
            if (col.type === 'image') {
                return val
                    ? '<img class="sp-thumb" src="' + escHtml(val) + '" alt="Foto" referrerpolicy="no-referrer">'
                    : '<div class="sp-thumb" style="display:flex;align-items:center;justify-content:center;font-weight:700;color:#8B1D2C;">' + escHtml((row.initials || 'SO')) + '</div>';
            }
            if (col.type === 'link') {
                return val
                    ? '<a class="sp-btn sp-btn-outline sp-btn-sm" href="' + escHtml(val) + '" target="_blank" rel="noopener">Buka</a>'
                    : '<span style="color:#9CA3AF;">-</span>';
            }
            if (col.type === 'badge') {
                const cls = String(val).toLowerCase() === 'baru' ? 'sp-badge-warning' : 'sp-badge-maroon';
                return '<span class="sp-badge ' + cls + '">' + escHtml(val || '-') + '</span>';
            }
            const text = String(val);
            return escHtml(text.length > 90 ? text.slice(0, 90) + '…' : (text || '-'));
        }

        function renderBody() {
            const total = state.filtered.length;
            const totalPages = Math.max(1, Math.ceil(total / state.perPage));
            if (state.page > totalPages) state.page = totalPages;

            if (totalCountEl) {
                totalCountEl.textContent = String(state.rows.length);
            }

            if (total === 0) {
                const colSpan = (state.schema.columns || []).length + (isSortableModule ? 4 : 3);
                tbodyEl.innerHTML = '<tr><td colspan="' + colSpan + '"><div class="sp-empty"><h3>Belum Ada Data</h3><p>Silakan tambah data baru atau lakukan Import Excel (.xlsx).</p></div></td></tr>';
                if (pagWrapEl) pagWrapEl.style.display = 'none';
                return;
            }

            if (pagWrapEl) pagWrapEl.style.display = 'flex';
            const start = (state.page - 1) * state.perPage;
            const slice = state.filtered.slice(start, start + state.perPage);
            const cols = state.schema.columns || [];
            const dragAllowed = canDragNow();

            tbodyEl.innerHTML = slice
                .map((row, idx) => {
                    const id = Number(row.id);
                    const checked = state.selectedIds.has(id) ? 'checked' : '';
                    let tds = '';
                    if (isSortableModule) {
                        const dragCls = dragAllowed ? 'sp-drag-handle' : 'sp-drag-handle is-disabled';
                        const dragTip = dragAllowed ? 'Seret untuk ubah urutan tampil' : 'Kosongkan pencarian/filter/sortir kolom untuk drag & drop';
                        tds += '<td class="sp-drag-cell"><span class="' + dragCls + '" title="' + escHtml(dragTip) + '" aria-label="Seret baris"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="9" cy="6" r="1.7"/><circle cx="15" cy="6" r="1.7"/><circle cx="9" cy="12" r="1.7"/><circle cx="15" cy="12" r="1.7"/><circle cx="9" cy="18" r="1.7"/><circle cx="15" cy="18" r="1.7"/></svg></span></td>';
                    }
                    tds += '<td><input type="checkbox" class="sp-row-cb" data-id="' + id + '" ' + checked + '></td>';
                    tds += '<td><strong>' + (start + idx + 1) + '</strong></td>';
                    cols.forEach((col) => {
                        tds += '<td>' + renderCell(row, col) + '</td>';
                    });

                    const isInbox = state.module === 'pesan_kontak';
                    const editLabel = isInbox ? 'Detail' : 'Edit';
                    tds += '<td style="text-align:right;white-space:nowrap;">';
                    tds += '<button type="button" class="sp-btn sp-btn-outline sp-btn-sm sp-edit-row" data-id="' + id + '">' + editLabel + '</button> ';
                    if (row.permalink) {
                        tds += '<a class="sp-btn sp-btn-outline sp-btn-sm" href="' + escHtml(row.permalink) + '" target="_blank">Lihat</a> ';
                    }
                    tds += '<button type="button" class="sp-btn sp-btn-danger sp-btn-sm sp-del-row" data-id="' + id + '">Hapus</button>';
                    tds += '</td>';
                    return '<tr data-row-id="' + id + '"' + (dragAllowed ? ' draggable="true" class="sp-draggable-row"' : '') + '>' + tds + '</tr>';
                })
                .join('');

            const showingStart = start + 1;
            const showingEnd = Math.min(start + state.perPage, total);
            infoEl.textContent = 'Menampilkan ' + showingStart + '–' + showingEnd + ' dari ' + total + ' data';

            renderPagination(totalPages);

            if (dragAllowed) {
                bindRowDragAndDrop();
            }

            tbodyEl.querySelectorAll('.sp-row-cb').forEach((cb) => {
                cb.addEventListener('change', function () {
                    const id = Number(cb.getAttribute('data-id'));
                    if (cb.checked) state.selectedIds.add(id);
                    else state.selectedIds.delete(id);
                    updateBulkBtn();
                });
            });

            tbodyEl.querySelectorAll('.sp-edit-row').forEach((btn) => {
                btn.addEventListener('click', function () {
                    const id = Number(btn.getAttribute('data-id'));
                    const item = state.rows.find((r) => Number(r.id) === id);
                    if (item) openCrudModal(item);
                });
            });

            tbodyEl.querySelectorAll('.sp-del-row').forEach((btn) => {
                btn.addEventListener('click', function () {
                    const id = Number(btn.getAttribute('data-id'));
                    deleteIds([id]);
                });
            });
        }

        function bindRowDragAndDrop() {
            let draggedId = null;
            let dropPosition = 'after';

            const clearIndicators = () => {
                tbodyEl.querySelectorAll('tr.is-drag-over-top, tr.is-drag-over-bottom').forEach((r) => {
                    r.classList.remove('is-drag-over-top', 'is-drag-over-bottom');
                });
            };

            tbodyEl.querySelectorAll('tr.sp-draggable-row').forEach((tr) => {
                tr.addEventListener('dragstart', function (e) {
                    draggedId = Number(tr.getAttribute('data-row-id'));
                    tr.classList.add('is-dragging');
                    if (e.dataTransfer) {
                        e.dataTransfer.effectAllowed = 'move';
                        try { e.dataTransfer.setData('text/plain', String(draggedId)); } catch (err) { /* ignore */ }
                    }
                });

                tr.addEventListener('dragend', function () {
                    draggedId = null;
                    tr.classList.remove('is-dragging');
                    clearIndicators();
                });

                tr.addEventListener('dragover', function (e) {
                    const targetId = Number(tr.getAttribute('data-row-id'));
                    if (!draggedId || draggedId === targetId) return;
                    e.preventDefault();
                    if (e.dataTransfer) e.dataTransfer.dropEffect = 'move';
                    const rect = tr.getBoundingClientRect();
                    const isTopHalf = (e.clientY - rect.top) < (rect.height / 2);
                    dropPosition = isTopHalf ? 'before' : 'after';
                    clearIndicators();
                    tr.classList.add(isTopHalf ? 'is-drag-over-top' : 'is-drag-over-bottom');
                });

                tr.addEventListener('dragleave', function () {
                    tr.classList.remove('is-drag-over-top', 'is-drag-over-bottom');
                });

                tr.addEventListener('drop', async function (e) {
                    e.preventDefault();
                    const targetId = Number(tr.getAttribute('data-row-id'));
                    clearIndicators();
                    if (!draggedId || !targetId || draggedId === targetId) return;

                    const fromIdx = state.rows.findIndex((r) => Number(r.id) === draggedId);
                    const toIdxOrig = state.rows.findIndex((r) => Number(r.id) === targetId);
                    if (fromIdx === -1 || toIdxOrig === -1) return;

                    const prevSnapshot = state.rows.slice();
                    const moved = state.rows.splice(fromIdx, 1)[0];
                    let targetIdx = state.rows.findIndex((r) => Number(r.id) === targetId);
                    if (dropPosition === 'after') {
                        targetIdx += 1;
                    }
                    state.rows.splice(targetIdx, 0, moved);
                    render();

                    const orderedIds = state.rows.map((r) => Number(r.id));
                    try {
                        const res = await ajaxPost('sosiologi_portal_reorder', {
                            module: state.module,
                            ids: orderedIds,
                        });
                        if (Array.isArray(res.rows)) {
                            state.rows = res.rows;
                            render();
                        }
                        showToast(res.message || 'Urutan tampil berhasil diperbarui.');
                    } catch (err) {
                        state.rows = prevSnapshot;
                        render();
                        showToast(err.message || 'Gagal menyimpan urutan.', 'error');
                    }
                });
            });
        }

        function renderPagination(totalPages) {
            if (!pagEl) return;
            if (totalPages <= 1) {
                pagEl.innerHTML = '';
                return;
            }
            let html = '<button type="button" class="sp-page-btn" data-go="' + (state.page - 1) + '" ' + (state.page <= 1 ? 'disabled' : '') + '>‹ Prev</button>';
            for (let p = 1; p <= totalPages; p++) {
                if (p === 1 || p === totalPages || Math.abs(p - state.page) <= 1) {
                    html += '<button type="button" class="sp-page-btn ' + (p === state.page ? 'is-active' : '') + '" data-go="' + p + '">' + p + '</button>';
                } else if (Math.abs(p - state.page) === 2) {
                    html += '<span style="padding:0 4px;color:#9CA3AF;">…</span>';
                }
            }
            html += '<button type="button" class="sp-page-btn" data-go="' + (state.page + 1) + '" ' + (state.page >= totalPages ? 'disabled' : '') + '>Next ›</button>';
            pagEl.innerHTML = html;

            pagEl.querySelectorAll('button[data-go]').forEach((b) => {
                b.addEventListener('click', function () {
                    const nextPage = Number(b.getAttribute('data-go'));
                    if (nextPage >= 1 && nextPage <= totalPages) {
                        state.page = nextPage;
                        renderBody();
                    }
                });
            });
        }

        function updateBulkBtn() {
            if (!bulkDeleteBtn) return;
            const count = state.selectedIds.size;
            bulkDeleteBtn.style.display = count > 0 ? 'inline-flex' : 'none';
            bulkDeleteBtn.textContent = 'Hapus Terpilih (' + count + ')';
        }

        function render() {
            applyFiltersAndSort();
            renderHeader();
            renderBody();
            updateBulkBtn();
        }

        function openCrudModal(item) {
            const isEdit = Boolean(item && item.id);
            const isInbox = state.module === 'pesan_kontak';
            modalTitleEl.textContent = isInbox
                ? 'Detail Pesan Kontak #' + (item ? item.id : '')
                : (isEdit ? 'Edit ' : 'Tambah ') + state.schema.label;

            modalSaveBtn.style.display = 'inline-flex';
            modalSaveBtn.textContent = isInbox ? 'Simpan Status Baca' : 'Simpan Data';

            let html = '<input type="hidden" name="id" value="' + escHtml(isEdit ? item.id : 0) + '">';
            html += '<div class="sp-form-grid">';

            (state.schema.fields || []).forEach((f) => {
                const val = isEdit ? (item[f.key] ?? '') : (f.default ?? '');
                const fullCls = f.full ? ' is-full' : '';
                const reqAttr = f.required ? ' required' : '';
                const readonlyAttr = f.readonly ? ' readonly' : '';

                html += '<div class="sp-field' + fullCls + '" data-sp-field-wrap="' + escHtml(f.key) + '">';
                html += '<label for="sp_f_' + escHtml(f.key) + '">' + escHtml(f.label) + (f.required ? ' <span style="color:#B91C1C;">*</span>' : '') + '</label>';

                if (f.type === 'textarea') {
                    html += '<textarea class="sp-textarea" rows="4" id="sp_f_' + escHtml(f.key) + '" name="' + escHtml(f.key) + '"' + reqAttr + readonlyAttr + '>' + escHtml(val) + '</textarea>';
                } else if (f.type === 'select') {
                    html += '<select class="sp-select" id="sp_f_' + escHtml(f.key) + '" name="' + escHtml(f.key) + '"' + reqAttr + '>';
                    let matchedOpt = false;
                    (f.options || []).forEach((opt) => {
                        const isSel = String(val) === String(opt.value);
                        if (isSel) matchedOpt = true;
                        html += '<option value="' + escHtml(opt.value) + '"' + (isSel ? ' selected' : '') + '>' + escHtml(opt.label) + '</option>';
                    });
                    if (String(val) !== '' && !matchedOpt) {
                        html += '<option value="' + escHtml(val) + '" selected>' + escHtml(val) + ' (Data tersimpan)</option>';
                    }
                    html += '</select>';
                } else if (f.type === 'dependent_select') {
                    html += '<select class="sp-select" id="sp_f_' + escHtml(f.key) + '" name="' + escHtml(f.key) + '" data-initial-val="' + escHtml(val) + '"' + reqAttr + '></select>';
                } else if (f.type === 'media_image' || f.type === 'media_pdf') {
                    const idKey = f.idKey || '';
                    const idVal = isEdit ? (item[idKey] ?? 0) : 0;
                    const inputId = 'sp_f_' + f.key;
                    const hiddenId = idKey ? 'sp_f_' + idKey : '';
                    const prevId = 'sp_prev_' + f.key;
                    const warnId = 'sp_warn_' + f.key;
                    const isPdf = f.type === 'media_pdf';

                    html += '<div class="sp-media-box">';
                    html += '<div class="sp-media-preview" id="' + escHtml(prevId) + '">' + (val && !isPdf ? '<img src="' + escHtml(val) + '" alt="Preview" referrerpolicy="no-referrer">' : (val ? '<span>PDF Tersedia</span>' : '<span>Kosong</span>')) + '</div>';
                    html += '<div class="sp-media-controls">';
                    if (idKey) {
                        html += '<input type="hidden" id="' + escHtml(hiddenId) + '" name="' + escHtml(idKey) + '" value="' + escHtml(idVal) + '">';
                    }
                    if (isPdf) {
                        html += '<input type="url" class="sp-input" id="' + escHtml(inputId) + '" name="' + escHtml(f.key) + '" value="' + escHtml(val) + '" placeholder="https://...">';
                    } else {
                        html += '<input type="text" class="sp-input sp-drive-url-input" id="' + escHtml(inputId) + '" name="' + escHtml(f.key) + '" value="' + escHtml(val) + '" placeholder="Tempel URL gambar atau link Google Drive (https://drive.google.com/file/d/...)" data-sp-image-url data-target-id="' + escHtml(hiddenId) + '" data-preview-id="' + escHtml(prevId) + '" data-warn-id="' + escHtml(warnId) + '">';
                    }
                    html += '<div style="display:flex;gap:6px;flex-wrap:wrap;">';
                    html += '<button type="button" class="sp-btn sp-btn-outline sp-btn-sm" data-sp-media-picker data-target-id="' + escHtml(hiddenId) + '" data-target-url="' + escHtml(inputId) + '" data-preview-id="' + escHtml(prevId) + '" data-warn-id="' + escHtml(warnId) + '" data-media-type="' + (isPdf ? 'application/pdf' : 'image') + '">Pilih dari Media Library</button>';
                    html += '<button type="button" class="sp-btn sp-btn-outline sp-btn-sm" data-sp-media-clear data-target-id="' + escHtml(hiddenId) + '" data-target-url="' + escHtml(inputId) + '" data-preview-id="' + escHtml(prevId) + '" data-warn-id="' + escHtml(warnId) + '">Hapus</button>';
                    html += '</div>';
                    if (!isPdf) {
                        html += '<div class="sp-drive-warn" id="' + escHtml(warnId) + '" style="display:none;"></div>';
                        html += '<div class="sp-drive-note"><strong>Tips Google Drive:</strong> Selain upload Media Library, Anda dapat menempelkan link gambar Google Drive (otomatis dikonversi ke <code>https://lh3.googleusercontent.com/d/{ID}</code>). <strong>Wajib:</strong> Atur akses file di Google Drive ke <em>Siapa saja yang memiliki link &rarr; Pengakses lihat (Viewer)</em> agar gambar tampil di website.</div>';
                    }
                    html += '</div></div>';
                } else {
                    const inputType = f.type || 'text';
                    const numAttrs = f.numericOnly ? ' inputmode="numeric" pattern="[0-9]*" data-sp-numeric-only="1"' : '';
                    const phAttr = f.placeholder ? ' placeholder="' + escHtml(f.placeholder) + '"' : '';
                    const cleanVal = f.numericOnly ? String(val).replace(/\D+/g, '') : val;
                    html += '<input class="sp-input" type="' + escHtml(inputType) + '" id="sp_f_' + escHtml(f.key) + '" name="' + escHtml(f.key) + '" value="' + escHtml(cleanVal) + '"' + numAttrs + phAttr + reqAttr + readonlyAttr + '>';
                }
                if (f.help) {
                    html += '<span class="sp-help">' + escHtml(f.help) + '</span>';
                }
                html += '</div>';
            });

            html += '</div>';
            modalBodyEl.innerHTML = html;
            bindStaticMediaPickers(modalBodyEl);
            bindNumericOnlyInputs(modalBodyEl);

            // Bind dependent select (mis. Pangkat/Golongan bergantung Status Kepegawaian: PNS / PPPK / Non ASN)
            (state.schema.fields || []).forEach((f) => {
                if (f.type !== 'dependent_select' || !f.dependsOn) return;
                const parentEl = modalBodyEl.querySelector('#sp_f_' + f.dependsOn);
                const selectEl = modalBodyEl.querySelector('#sp_f_' + f.key);
                const wrapEl = modalBodyEl.querySelector('[data-sp-field-wrap="' + f.key + '"]');
                if (!parentEl || !selectEl || !wrapEl) return;

                const hideList = Array.isArray(f.hideWhen) ? f.hideWhen.map((x) => String(x)) : [];
                const optionsMap = f.optionsMap || {};
                const placeholderMap = f.placeholderMap || {};
                let savedVal = selectEl.getAttribute('data-initial-val') || '';

                const syncDependent = function (isUserChange) {
                    const parentVal = String(parentEl.value || '');
                    const shouldHide = hideList.includes(parentVal);
                    if (shouldHide) {
                        wrapEl.style.display = 'none';
                        selectEl.innerHTML = '<option value=""></option>';
                        selectEl.value = '';
                        return;
                    }

                    wrapEl.style.display = '';
                    const list = Array.isArray(optionsMap[parentVal]) ? optionsMap[parentVal] : [];
                    const currentVal = isUserChange ? '' : savedVal;
                    const placeholder = placeholderMap[parentVal] || '-- Pilih --';

                    let optHtml = '<option value="">' + escHtml(placeholder) + '</option>';
                    let matched = false;
                    list.forEach((optText) => {
                        const isSel = currentVal !== '' && currentVal === String(optText);
                        if (isSel) matched = true;
                        optHtml += '<option value="' + escHtml(optText) + '"' + (isSel ? ' selected' : '') + '>' + escHtml(optText) + '</option>';
                    });

                    // Pertahankan nilai lama jika data eksisting memakai format lama agar tidak hilang sebelum diganti
                    if (currentVal !== '' && !matched) {
                        optHtml += '<option value="' + escHtml(currentVal) + '" selected>' + escHtml(currentVal) + ' (Data tersimpan)</option>';
                    }

                    selectEl.innerHTML = optHtml;
                };

                syncDependent(false);
                parentEl.addEventListener('change', function () {
                    savedVal = '';
                    syncDependent(true);
                });
            });

            modalBackdrop.classList.add('is-open');
        }

        function closeCrudModal() {
            modalBackdrop.classList.remove('is-open');
        }

        async function deleteIds(ids) {
            if (!ids || ids.length === 0) return;
            if (!window.confirm('Yakin ingin menghapus ' + ids.length + ' data terpilih?')) {
                return;
            }
            try {
                const res = await ajaxPost('sosiologi_portal_delete', {
                    module: state.module,
                    ids: ids,
                });
                state.rows = res.rows || [];
                state.selectedIds.clear();
                populateFilterDropdown();
                render();
                showToast(res.message || 'Data berhasil dihapus.');
            } catch (err) {
                showToast(err.message, 'error');
            }
        }

        if (modalFormEl) {
            modalFormEl.addEventListener('submit', async function (e) {
                e.preventDefault();
                modalSaveBtn.disabled = true;
                const origText = modalSaveBtn.textContent;
                modalSaveBtn.textContent = 'Menyimpan...';

                try {
                    const fd = new FormData(modalFormEl);
                    const dataObj = {};
                    fd.forEach((v, k) => {
                        dataObj[k] = v;
                    });
                    const res = await ajaxPost('sosiologi_portal_save', {
                        module: state.module,
                        item: dataObj,
                    });
                    state.rows = res.rows || [];
                    populateFilterDropdown();
                    render();
                    closeCrudModal();
                    showToast(res.message || 'Data berhasil disimpan.');
                } catch (err) {
                    showToast(err.message, 'error');
                } finally {
                    modalSaveBtn.disabled = false;
                    modalSaveBtn.textContent = origText;
                }
            });
        }

        document.querySelectorAll('[data-sp-modal-close]').forEach((el) => {
            el.addEventListener('click', closeCrudModal);
        });
        if (modalBackdrop) {
            modalBackdrop.addEventListener('click', function (e) {
                if (e.target === modalBackdrop) closeCrudModal();
            });
        }
        if (addBtn) {
            addBtn.addEventListener('click', () => openCrudModal(null));
        }
        if (resetOrderBtn) {
            resetOrderBtn.addEventListener('click', async function () {
                const confirmText = state.schema.reset_order_confirm || 'Kembalikan urutan tampil ke default berdasarkan Pangkat/Golongan tertinggi (PNS → PPPK → Non ASN)?';
                if (!window.confirm(confirmText)) {
                    return;
                }
                resetOrderBtn.disabled = true;
                const oldLabel = resetOrderBtn.textContent;
                resetOrderBtn.textContent = 'Mengatur ulang...';
                try {
                    const res = await ajaxPost('sosiologi_portal_reset_order', { module: state.module });
                    state.rows = Array.isArray(res.rows) ? res.rows : [];
                    state.search = '';
                    state.filterVal = '';
                    state.sortKey = null;
                    state.page = 1;
                    if (searchEl) searchEl.value = '';
                    if (filterEl) filterEl.value = '';
                    populateFilterDropdown();
                    render();
                    showToast(res.message || 'Urutan dikembalikan ke default Pangkat/Golongan.');
                } catch (err) {
                    showToast(err.message || 'Gagal mereset urutan.', 'error');
                } finally {
                    resetOrderBtn.disabled = false;
                    resetOrderBtn.textContent = oldLabel;
                }
            });
        }
        if (bulkDeleteBtn) {
            bulkDeleteBtn.addEventListener('click', () => deleteIds(Array.from(state.selectedIds)));
        }
        if (searchEl) {
            searchEl.addEventListener('input', function () {
                state.search = searchEl.value;
                state.page = 1;
                renderBody();
            });
        }
        if (filterEl) {
            filterEl.addEventListener('change', function () {
                state.filterVal = filterEl.value;
                state.page = 1;
                render();
            });
        }
        if (perPageEl) {
            perPageEl.addEventListener('change', function () {
                state.perPage = Number(perPageEl.value) || 10;
                state.page = 1;
                renderBody();
            });
        }
        if (selectAllEl) {
            selectAllEl.style.display = 'none';
        }

        populateFilterDropdown();
        render();
    }

    /**
     * Visual Menu Builder untuk Header & Pengaturan Menu Navigasi.
     */
    function initMenuBuilder() {
        const root = document.getElementById('spMenuEditorContainer');
        const jsonInput = document.getElementById('spMenuJsonInput');
        const addTopBtn = document.getElementById('spAddMenuTopBtn');
        if (!root || !jsonInput) return;

        let items = [];
        try {
            items = JSON.parse(jsonInput.value || '[]');
        } catch (e) {
            items = [];
        }

        function sync() {
            jsonInput.value = JSON.stringify(items);
        }

        function renderMenu() {
            sync();
            if (!items.length) {
                root.innerHTML = '<div class="sp-empty"><h3>Belum ada item menu</h3><p>Klik "Tambah Menu Utama" untuk mulai menyusun navigasi.</p></div>';
                return;
            }

            root.innerHTML = items
                .map((item, i) => {
                    const children = Array.isArray(item.children) ? item.children : [];
                    const showChildren = item.type !== 'link';
                    return `
                        <div class="sp-repeater-item" data-top-idx="${i}">
                            <div class="sp-repeater-head">
                                <div style="display:flex;align-items:center;gap:8px;">
                                    <span class="sp-badge sp-badge-maroon">#${i + 1}</span>
                                    <strong>${escHtml(item.label || '(Tanpa Label)')}</strong>
                                    <span class="sp-badge sp-badge-gold">${escHtml(item.type || 'link')}</span>
                                </div>
                                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                    <button type="button" class="sp-btn sp-btn-outline sp-btn-sm sp-menu-up" data-idx="${i}" ${i === 0 ? 'disabled' : ''}>↑</button>
                                    <button type="button" class="sp-btn sp-btn-outline sp-btn-sm sp-menu-down" data-idx="${i}" ${i === items.length - 1 ? 'disabled' : ''}>↓</button>
                                    <button type="button" class="sp-btn sp-btn-danger sp-btn-sm sp-menu-del" data-idx="${i}">Hapus</button>
                                </div>
                            </div>
                            <div class="sp-form-grid">
                                <div class="sp-field">
                                    <label>Label Menu</label>
                                    <input class="sp-input sp-top-input" data-idx="${i}" data-prop="label" value="${escHtml(item.label || '')}">
                                </div>
                                <div class="sp-field">
                                    <label>Tipe Menu</label>
                                    <select class="sp-select sp-top-input" data-idx="${i}" data-prop="type">
                                        <option value="link" ${item.type === 'link' ? 'selected' : ''}>Tautan Langsung</option>
                                        <option value="dropdown" ${item.type === 'dropdown' ? 'selected' : ''}>Dropdown Standar</option>
                                        <option value="grouped" ${item.type === 'grouped' ? 'selected' : ''}>Dropdown Berkelompok (Section)</option>
                                    </select>
                                </div>
                                <div class="sp-field">
                                    <label>URL Tujuan (mis. /kontak/ atau https://...)</label>
                                    <input class="sp-input sp-top-input" data-idx="${i}" data-prop="url" value="${escHtml(item.url || '#')}">
                                </div>
                                <div class="sp-field" style="flex-direction:row;align-items:center;gap:14px;padding-top:22px;">
                                    <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
                                        <input type="checkbox" class="sp-top-cb" data-idx="${i}" data-prop="visible" ${Number(item.visible ?? 1) ? 'checked' : ''}> Tampilkan
                                    </label>
                                    <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
                                        <input type="checkbox" class="sp-top-cb" data-idx="${i}" data-prop="new_tab" ${Number(item.new_tab ?? 0) ? 'checked' : ''}> Tab Baru
                                    </label>
                                </div>
                            </div>
                            ${
                                showChildren
                                    ? `<div class="sp-menu-children">
                                        <div style="display:flex;justify-content:space-between;align-items:center;">
                                            <strong style="font-size:12px;color:#6D161F;">Sub-Menu (${children.length})</strong>
                                            <button type="button" class="sp-btn sp-btn-outline sp-btn-sm sp-add-child" data-idx="${i}">+ Tambah Sub-Menu</button>
                                        </div>
                                        ${children
                                            .map(
                                                (c, ci) => `
                                            <div class="sp-menu-child-row">
                                                <input class="sp-input sp-child-input" data-top="${i}" data-child="${ci}" data-prop="label" placeholder="Label Sub-Menu" value="${escHtml(c.label || '')}">
                                                <input class="sp-input sp-child-input" data-top="${i}" data-child="${ci}" data-prop="url" placeholder="/halaman/ atau https://..." value="${escHtml(c.url || '')}">
                                                <input class="sp-input sp-child-input" data-top="${i}" data-child="${ci}" data-prop="group" placeholder="Nama Grup (opsional)" value="${escHtml(c.group || '')}">
                                                <label style="font-size:12px;display:flex;align-items:center;gap:4px;white-space:nowrap;">
                                                    <input type="checkbox" class="sp-child-cb" data-top="${i}" data-child="${ci}" data-prop="new_tab" ${Number(c.new_tab ?? 0) ? 'checked' : ''}> Tab Baru
                                                </label>
                                                <button type="button" class="sp-btn sp-btn-danger sp-btn-sm sp-del-child" data-top="${i}" data-child="${ci}" aria-label="Hapus sub-menu"><i class="fas fa-xmark" aria-hidden="true"></i></button>
                                            </div>
                                        `
                                            )
                                            .join('')}
                                    </div>`
                                    : ''
                            }
                        </div>
                    `;
                })
                .join('');

            root.querySelectorAll('.sp-top-input').forEach((el) => {
                el.addEventListener('change', function () {
                    const idx = Number(el.dataset.idx);
                    items[idx][el.dataset.prop] = el.value;
                    if (el.dataset.prop === 'type') renderMenu();
                    else sync();
                });
            });
            root.querySelectorAll('.sp-top-cb').forEach((el) => {
                el.addEventListener('change', function () {
                    items[Number(el.dataset.idx)][el.dataset.prop] = el.checked ? 1 : 0;
                    sync();
                });
            });
            root.querySelectorAll('.sp-menu-up').forEach((el) => {
                el.addEventListener('click', function () {
                    const i = Number(el.dataset.idx);
                    if (i > 0) {
                        [items[i - 1], items[i]] = [items[i], items[i - 1]];
                        renderMenu();
                    }
                });
            });
            root.querySelectorAll('.sp-menu-down').forEach((el) => {
                el.addEventListener('click', function () {
                    const i = Number(el.dataset.idx);
                    if (i < items.length - 1) {
                        [items[i + 1], items[i]] = [items[i], items[i + 1]];
                        renderMenu();
                    }
                });
            });
            root.querySelectorAll('.sp-menu-del').forEach((el) => {
                el.addEventListener('click', function () {
                    items.splice(Number(el.dataset.idx), 1);
                    renderMenu();
                });
            });
            root.querySelectorAll('.sp-add-child').forEach((el) => {
                el.addEventListener('click', function () {
                    const i = Number(el.dataset.idx);
                    if (!Array.isArray(items[i].children)) items[i].children = [];
                    items[i].children.push({ label: 'Sub Menu Baru', url: '/', new_tab: 0, group: '' });
                    renderMenu();
                });
            });
            root.querySelectorAll('.sp-child-input').forEach((el) => {
                el.addEventListener('input', function () {
                    items[Number(el.dataset.top)].children[Number(el.dataset.child)][el.dataset.prop] = el.value;
                    sync();
                });
            });
            root.querySelectorAll('.sp-child-cb').forEach((el) => {
                el.addEventListener('change', function () {
                    items[Number(el.dataset.top)].children[Number(el.dataset.child)][el.dataset.prop] = el.checked ? 1 : 0;
                    sync();
                });
            });
            root.querySelectorAll('.sp-del-child').forEach((el) => {
                el.addEventListener('click', function () {
                    items[Number(el.dataset.top)].children.splice(Number(el.dataset.child), 1);
                    renderMenu();
                });
            });
        }

        if (addTopBtn) {
            addTopBtn.addEventListener('click', function () {
                items.push({
                    id: 'menu-' + Date.now(),
                    label: 'Menu Baru',
                    type: 'dropdown',
                    url: '#',
                    new_tab: 0,
                    visible: 1,
                    children: [],
                });
                renderMenu();
            });
        }

        renderMenu();
    }

    /**
     * Repeater JSON Generik (untuk Quick Links, Stats Hero, Paragraphs, Slides, Features).
     */
    function initJsonRepeaters() {
        document.querySelectorAll('[data-sp-repeater]').forEach((box) => {
            const targetId = box.getAttribute('data-target-json');
            const schemaAttr = box.getAttribute('data-fields');
            const listEl = box.querySelector('[data-sp-repeater-list]');
            const addBtn = box.querySelector('[data-sp-repeater-add]');
            const inputEl = document.getElementById(targetId);
            if (!listEl || !inputEl) return;

            let fields = [];
            let data = [];
            try { fields = JSON.parse(schemaAttr || '[]'); } catch (e) { fields = []; }
            try { data = JSON.parse(inputEl.value || '[]'); } catch (e) { data = []; }
            if (!Array.isArray(data)) data = [];

            function sync() {
                inputEl.value = JSON.stringify(data);
            }

            function render() {
                sync();
                listEl.innerHTML = data
                    .map((row, i) => {
                        const isString = fields.length === 1 && fields[0].key === '_value';
                        let inputsHtml = '';
                        fields.forEach((f) => {
                            const val = isString ? row : (row && row[f.key] !== undefined ? row[f.key] : '');
                            const isImgField = (f.key === 'src' || f.key === 'thumb');
                            inputsHtml += '<div class="sp-field' + (f.type === 'textarea' ? ' is-full' : '') + '"><label>' + escHtml(f.label) + '</label>';
                            if (f.type === 'textarea') {
                                inputsHtml += '<textarea class="sp-textarea sp-rep-val" rows="2" data-idx="' + i + '" data-key="' + escHtml(f.key) + '">' + escHtml(val) + '</textarea>';
                            } else if (isImgField) {
                                const rPrevId = targetId + '_prev_' + i + '_' + f.key;
                                const rInpId = targetId + '_inp_' + i + '_' + f.key;
                                const rWarnId = targetId + '_warn_' + i + '_' + f.key;
                                const normVal = normalizeDriveImageUrl(val);
                                inputsHtml += '<div class="sp-media-box sp-media-box--compact">';
                                inputsHtml += '<div class="sp-media-preview sp-media-preview--sm" id="' + escHtml(rPrevId) + '">' + (normVal ? '<img src="' + escHtml(normVal) + '" alt="Preview" referrerpolicy="no-referrer">' : '<span>Kosong</span>') + '</div>';
                                inputsHtml += '<div class="sp-media-controls">';
                                inputsHtml += '<input class="sp-input sp-rep-val sp-rep-img-val" id="' + escHtml(rInpId) + '" type="text" data-idx="' + i + '" data-key="' + escHtml(f.key) + '" data-preview-id="' + escHtml(rPrevId) + '" data-warn-id="' + escHtml(rWarnId) + '" value="' + escHtml(val) + '" placeholder="URL gambar atau link Google Drive">';
                                inputsHtml += '<div style="display:flex;gap:6px;flex-wrap:wrap;"><button type="button" class="sp-btn sp-btn-outline sp-btn-sm sp-rep-pick" data-idx="' + i + '" data-key="' + escHtml(f.key) + '" data-input-id="' + escHtml(rInpId) + '" data-preview-id="' + escHtml(rPrevId) + '" data-warn-id="' + escHtml(rWarnId) + '">Pilih Media</button></div>';
                                inputsHtml += '<div class="sp-drive-warn" id="' + escHtml(rWarnId) + '" style="display:none;"></div>';
                                inputsHtml += '</div></div>';
                            } else {
                                inputsHtml += '<input class="sp-input sp-rep-val" type="text" data-idx="' + i + '" data-key="' + escHtml(f.key) + '" value="' + escHtml(val) + '">';
                            }
                            inputsHtml += '</div>';
                        });
                        return `
                            <div class="sp-repeater-item">
                                <div class="sp-repeater-head">
                                    <span class="sp-badge sp-badge-maroon">Item #${i + 1}</span>
                                    <div style="display:flex;gap:6px;">
                                        <button type="button" class="sp-btn sp-btn-outline sp-btn-sm sp-rep-up" data-idx="${i}" ${i === 0 ? 'disabled' : ''}>↑</button>
                                        <button type="button" class="sp-btn sp-btn-outline sp-btn-sm sp-rep-down" data-idx="${i}" ${i === data.length - 1 ? 'disabled' : ''}>↓</button>
                                        <button type="button" class="sp-btn sp-btn-danger sp-btn-sm sp-rep-del" data-idx="${i}">Hapus</button>
                                    </div>
                                </div>
                                <div class="sp-form-grid">${inputsHtml}</div>
                            </div>
                        `;
                    })
                    .join('');

                listEl.querySelectorAll('.sp-rep-val').forEach((el) => {
                    el.addEventListener('input', function () {
                        const i = Number(el.dataset.idx);
                        const k = el.dataset.key;
                        if (k === '_value') {
                            data[i] = el.value;
                        } else {
                            if (typeof data[i] !== 'object' || data[i] === null) data[i] = {};
                            data[i][k] = el.value;
                        }
                        sync();
                    });
                });
                listEl.querySelectorAll('.sp-rep-img-val').forEach((el) => {
                    const syncImg = function (rewrite) {
                        const i = Number(el.dataset.idx);
                        const k = el.dataset.key;
                        const raw = String(el.value || '').trim();
                        const prevEl = el.dataset.previewId ? document.getElementById(el.dataset.previewId) : null;
                        const warnEl = el.dataset.warnId ? document.getElementById(el.dataset.warnId) : null;
                        if (rewrite && raw && !isDriveFolderUrl(raw)) {
                            const driveId = extractDriveImageId(raw);
                            if (driveId) {
                                el.value = 'https://lh3.googleusercontent.com/d/' + driveId;
                            }
                        }
                        if (typeof data[i] !== 'object' || data[i] === null) data[i] = {};
                        data[i][k] = el.value;
                        sync();
                        renderImagePreview(prevEl, warnEl, el.value, false);
                    };
                    el.addEventListener('blur', function () { syncImg(true); });
                    el.addEventListener('change', function () { syncImg(true); });
                    el.addEventListener('paste', function () { setTimeout(function () { syncImg(true); }, 20); });
                });
                listEl.querySelectorAll('.sp-rep-pick').forEach((btn) => {
                    btn.addEventListener('click', function () {
                        const i = Number(btn.dataset.idx);
                        const k = btn.dataset.key;
                        const inpEl = btn.dataset.inputId ? document.getElementById(btn.dataset.inputId) : null;
                        const prevEl = btn.dataset.previewId ? document.getElementById(btn.dataset.previewId) : null;
                        const warnEl = btn.dataset.warnId ? document.getElementById(btn.dataset.warnId) : null;
                        openWpMedia({ title: 'Pilih Gambar Slide', libraryType: 'image' }, function (att) {
                            if (!att || !att.url) return;
                            if (inpEl) inpEl.value = att.url;
                            if (typeof data[i] !== 'object' || data[i] === null) data[i] = {};
                            data[i][k] = att.url;
                            sync();
                            renderImagePreview(prevEl, warnEl, att.url, false);
                        });
                    });
                });
                listEl.querySelectorAll('.sp-rep-up').forEach((el) => {
                    el.addEventListener('click', function () {
                        const i = Number(el.dataset.idx);
                        if (i > 0) {
                            [data[i - 1], data[i]] = [data[i], data[i - 1]];
                            render();
                        }
                    });
                });
                listEl.querySelectorAll('.sp-rep-down').forEach((el) => {
                    el.addEventListener('click', function () {
                        const i = Number(el.dataset.idx);
                        if (i < data.length - 1) {
                            [data[i + 1], data[i]] = [data[i], data[i + 1]];
                            render();
                        }
                    });
                });
                listEl.querySelectorAll('.sp-rep-del').forEach((el) => {
                    el.addEventListener('click', function () {
                        data.splice(Number(el.dataset.idx), 1);
                        render();
                    });
                });
            }

            if (addBtn) {
                addBtn.addEventListener('click', function () {
                    const isString = fields.length === 1 && fields[0].key === '_value';
                    if (isString) {
                        data.push('');
                    } else {
                        const obj = {};
                        fields.forEach((f) => {
                            obj[f.key] = '';
                        });
                        data.push(obj);
                    }
                    render();
                });
            }

            render();
        });
    }

    /**
     * Role Matrix & Assign User Role + Page Sync Buttons.
     */
    function initSystemTools() {
        const syncPagesBtn = document.getElementById('spSyncPagesBtn');
        if (syncPagesBtn) {
            syncPagesBtn.addEventListener('click', async function () {
                syncPagesBtn.disabled = true;
                const oldText = syncPagesBtn.textContent;
                syncPagesBtn.textContent = 'Menyinkronkan...';
                try {
                    const res = await ajaxPost('sosiologi_portal_sync_pages', {});
                    showToast(res.message || 'Laman WordPress berhasil disinkronkan.');
                    setTimeout(() => window.location.reload(), 900);
                } catch (err) {
                    showToast(err.message, 'error');
                    syncPagesBtn.disabled = false;
                    syncPagesBtn.textContent = oldText;
                }
            });
        }

        const saveRolesBtn = document.getElementById('spSaveRolesBtn');
        if (saveRolesBtn) {
            saveRolesBtn.addEventListener('click', async function () {
                saveRolesBtn.disabled = true;
                const oldText = saveRolesBtn.textContent;
                saveRolesBtn.textContent = 'Menyimpan...';
                const matrix = {};
                document.querySelectorAll('.sp-role-cap-cb').forEach((cb) => {
                    const role = cb.getAttribute('data-role');
                    const cap = cb.getAttribute('data-cap');
                    if (!matrix[role]) matrix[role] = {};
                    matrix[role][cap] = cb.checked ? 1 : 0;
                });
                try {
                    const res = await ajaxPost('sosiologi_portal_save_roles', { matrix: matrix });
                    showToast(res.message || 'Matriks hak akses role berhasil disimpan.');
                } catch (err) {
                    showToast(err.message, 'error');
                } finally {
                    saveRolesBtn.disabled = false;
                    saveRolesBtn.textContent = oldText;
                }
            });
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        bindStaticMediaPickers(document);
        bindNumericOnlyInputs(document);
        initDataManager();
        initMenuBuilder();
        initJsonRepeaters();
        initSystemTools();
        initAutoCenterNotices();
    });
})();
