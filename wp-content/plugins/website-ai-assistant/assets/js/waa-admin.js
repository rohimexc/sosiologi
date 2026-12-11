(function () {
    'use strict';

    if (typeof WAAAdminConfig === 'undefined') {
        return;
    }

    function showBox(el, state, text) {
        if (!el) return;
        el.style.display = 'block';
        el.className = 'waa-ajax-box ' + (state === 'ok' ? 'is-ok' : state === 'err' ? 'is-err' : 'is-loading');
        el.textContent = text;
    }

    async function postAdmin(path, body) {
        const res = await fetch(WAAAdminConfig.restUrl + path, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-WP-Nonce': WAAAdminConfig.nonce
            },
            body: JSON.stringify(body || {})
        });
        const data = await res.json();
        return { status: res.status, data: data };
    }

    // 1. Test API Connection & sinkronisasi dropdown model aktif
    const testBtn = document.getElementById('waaTestApiBtn');
    const testBox = document.getElementById('waaTestApiResult');
    if (testBtn) {
        testBtn.addEventListener('click', async function () {
            const keyInput = document.getElementById('waa_api_key');
            const modelSel = document.getElementById('waa_model');
            const customModel = document.getElementById('waa_custom_model');

            testBtn.disabled = true;
            showBox(testBox, 'loading', 'Menghubungi Google Gemini API dari server...');

            try {
                const payload = {
                    api_key: keyInput ? keyInput.value.trim() : '',
                    model: (customModel && customModel.value.trim()) ? customModel.value.trim() : (modelSel ? modelSel.value : '')
                };
                const { data } = await postAdmin('/test-connection', payload);

                if (data.models && typeof data.models === 'object' && Object.keys(data.models).length > 0 && modelSel) {
                    const prev = modelSel.value;
                    modelSel.innerHTML = '';
                    Object.keys(data.models).forEach(function (id) {
                        const opt = document.createElement('option');
                        opt.value = id;
                        opt.textContent = data.models[id];
                        if (id === (data.tested_model || prev)) {
                            opt.selected = true;
                        }
                        modelSel.appendChild(opt);
                    });
                }

                showBox(testBox, data.ok ? 'ok' : 'err', data.message || 'Pengujian selesai.');
            } catch (e) {
                showBox(testBox, 'err', 'Terjadi kesalahan jaringan saat menguji koneksi API.');
            } finally {
                testBtn.disabled = false;
            }
        });
    }

    // 2. Re-index Database RAG
    const reindexBtn = document.getElementById('waaReindexBtn');
    const reindexBox = document.getElementById('waaReindexResult');
    if (reindexBtn) {
        reindexBtn.addEventListener('click', async function () {
            reindexBtn.disabled = true;
            showBox(reindexBox, 'loading', 'Menyinkronkan seluruh konten publik WordPress ke indeks RAG...');

            try {
                const { data } = await postAdmin('/reindex', {});
                if (data.ok) {
                    const statEl = document.getElementById('waaStatIndexed');
                    if (statEl) statEl.textContent = String(data.indexed || 0);

                    const listEl = document.getElementById('waaIndexBreakdown');
                    if (listEl && Array.isArray(data.by_type)) {
                        listEl.innerHTML = '';
                        data.by_type.forEach(function (row) {
                            const li = document.createElement('li');
                            const span = document.createElement('span');
                            span.textContent = row.type_label;
                            const strong = document.createElement('strong');
                            strong.textContent = String(row.cnt);
                            li.appendChild(span);
                            li.appendChild(strong);
                            listEl.appendChild(li);
                        });
                    }
                    showBox(reindexBox, 'ok', data.message);
                } else {
                    showBox(reindexBox, 'err', data.message || 'Gagal membangun ulang indeks.');
                }
            } catch (e) {
                showBox(reindexBox, 'err', 'Gagal menghubungi server saat re-index.');
            } finally {
                reindexBtn.disabled = false;
            }
        });
    }

    // 3. Clear Stats & Error Log
    const clearBtn = document.getElementById('waaClearStatsBtn');
    const clearBox = document.getElementById('waaClearStatsResult');
    if (clearBtn) {
        clearBtn.addEventListener('click', async function () {
            if (!window.confirm('Reset seluruh statistik penggunaan dan hapus log error AI Assistant?')) {
                return;
            }
            clearBtn.disabled = true;
            showBox(clearBox, 'loading', 'Membersihkan statistik...');
            try {
                const { data } = await postAdmin('/clear-stats', {});
                if (data.ok) {
                    ['waaStatTotal', 'waaStatBlocked', 'waaStatErrors'].forEach(function (id) {
                        const el = document.getElementById(id);
                        if (el) el.textContent = '0';
                    });
                    const errList = document.getElementById('waaErrorList');
                    if (errList) errList.remove();
                    showBox(clearBox, 'ok', data.message);
                } else {
                    showBox(clearBox, 'err', data.message || 'Gagal mereset statistik.');
                }
            } catch (e) {
                showBox(clearBox, 'err', 'Kesalahan jaringan saat mereset statistik.');
            } finally {
                clearBtn.disabled = false;
            }
        });
    }
})();
