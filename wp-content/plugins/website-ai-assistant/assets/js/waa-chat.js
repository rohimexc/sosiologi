(function () {
    'use strict';

    if (typeof WAAChatConfig === 'undefined') {
        return;
    }

    const STORAGE_KEY = 'waa_chat_session_v1';
    let chatEl = null;
    let bodyEl = null;
    let inputEl = null;
    let sendBtn = null;
    let charHintEl = null;
    let triggerBtn = null;
    let isOpen = false;
    let isMinimized = false;
    let isSending = false;

    let state = loadState();

    function createSessionId() {
        return 'waa_' + Date.now().toString(36) + '_' + Math.random().toString(36).slice(2, 9);
    }

    function nowTime() {
        const d = new Date();
        return String(d.getHours()).padStart(2, '0') + ':' + String(d.getMinutes()).padStart(2, '0');
    }

    function loadState() {
        try {
            const raw = sessionStorage.getItem(STORAGE_KEY);
            if (raw) {
                const parsed = JSON.parse(raw);
                if (parsed && Array.isArray(parsed.messages)) {
                    return parsed;
                }
            }
        } catch (e) {
            // Abaikan bila sessionStorage dibatasi
        }
        return {
            sessionId: createSessionId(),
            messages: [],
            previousSources: []
        };
    }

    function saveState() {
        try {
            const trimmed = {
                sessionId: state.sessionId,
                messages: state.messages.slice(-40),
                previousSources: state.previousSources.slice(0, 8)
            };
            sessionStorage.setItem(STORAGE_KEY, JSON.stringify(trimmed));
        } catch (e) {
            // Abaikan storage penuh
        }
    }

    // =========================================================================
    // RENDERER TEKS AMAN (ANTI-XSS + MARKDOWN RINGAN)
    // =========================================================================

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function formatInlineMarkdown(escapedText) {
        // Bold **teks**
        let out = escapedText.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
        // Markdown link [label](https://...)
        out = out.replace(/\[([^\]]+)\]\((https?:\/\/[^\s)]+)\)/g, function (_m, label, url) {
            return '<a href="' + url + '" target="_blank" rel="noopener noreferrer">' + label + '</a>';
        });
        // Auto-link URL polos http(s)://...
        out = out.replace(/(^|[\s(])(https?:\/\/[^\s<)]+)/g, function (_m, prefix, url) {
            return prefix + '<a href="' + url + '" target="_blank" rel="noopener noreferrer">' + url + '</a>';
        });
        return out;
    }

    function buildFormattedFragment(rawText) {
        const container = document.createElement('div');
        const lines = String(rawText || '').split(/\r?\n/);
        let listEl = null;

        lines.forEach(function (line) {
            const trimmed = line.trim();
            if (/^[-*•]\s+/.test(trimmed)) {
                if (!listEl) {
                    listEl = document.createElement('ul');
                    container.appendChild(listEl);
                }
                const li = document.createElement('li');
                li.innerHTML = formatInlineMarkdown(escapeHtml(trimmed.replace(/^[-*•]\s+/, '')));
                listEl.appendChild(li);
            } else {
                listEl = null;
                if (trimmed !== '') {
                    const p = document.createElement('p');
                    p.innerHTML = formatInlineMarkdown(escapeHtml(trimmed));
                    container.appendChild(p);
                }
            }
        });

        return container;
    }

    // =========================================================================
    // LAZY BUILD UI CHAT WINDOW (DIBANGUN SAAT PERTAMA KALI ICON WA DIKLIK)
    // =========================================================================

    function ensureChatWindow() {
        if (chatEl) {
            return;
        }

        const win = document.createElement('section');
        win.id = 'waa-chat-window';
        win.className = 'waa-chat-window';
        win.setAttribute('role', 'dialog');
        win.setAttribute('aria-label', WAAChatConfig.botName || 'AI Assistant');
        win.setAttribute('aria-hidden', 'true');

        // Header
        const header = document.createElement('header');
        header.className = 'waa-chat-header';
        header.innerHTML =
            '<div class="waa-header-profile" id="waaHeaderProfile">' +
                '<div class="waa-avatar" aria-hidden="true">' +
                    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' +
                        '<path d="M12 3l1.9 4.6L18.5 9.5l-4.6 1.9L12 16l-1.9-4.6L5.5 9.5l4.6-1.9L12 3z"></path>' +
                        '<path d="M19 15l.9 2.1L22 18l-2.1.9L19 21l-.9-2.1L16 18l2.1-.9L19 15z"></path>' +
                    '</svg>' +
                    '<span class="waa-avatar-online"></span>' +
                '</div>' +
                '<div class="waa-header-meta">' +
                    '<h3 class="waa-header-title"></h3>' +
                    '<div class="waa-header-status"><span class="waa-status-dot"></span><span class="waa-status-text"></span></div>' +
                '</div>' +
            '</div>' +
            '<div class="waa-header-actions">' +
                '<button type="button" class="waa-icon-btn" id="waaResetBtn" title="Mulai percakapan baru" aria-label="Mulai percakapan baru">' +
                    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"></polyline><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path></svg>' +
                '</button>' +
                '<button type="button" class="waa-icon-btn" id="waaMinBtn" title="Perkecil" aria-label="Perkecil jendela chat">' +
                    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"></line></svg>' +
                '</button>' +
                '<button type="button" class="waa-icon-btn" id="waaCloseBtn" title="Tutup" aria-label="Tutup jendela chat">' +
                    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>' +
                '</button>' +
            '</div>';

        header.querySelector('.waa-header-title').textContent = WAAChatConfig.botName || 'AI Assistant';
        header.querySelector('.waa-status-text').textContent = WAAChatConfig.botSubtitle || 'Online • Asisten Virtual Website';

        // Body
        const body = document.createElement('div');
        body.className = 'waa-chat-body';
        body.id = 'waaChatBody';
        body.setAttribute('aria-live', 'polite');

        // Footer
        const footer = document.createElement('div');
        footer.className = 'waa-chat-footer';
        footer.innerHTML =
            '<form class="waa-input-form" id="waaInputForm">' +
                '<textarea id="waaInputBox" class="waa-input-box" rows="1" placeholder="Ketik pertanyaan Anda di sini..." aria-label="Ketik pesan"></textarea>' +
                '<button type="submit" id="waaSendBtn" class="waa-send-btn" aria-label="Kirim pesan" title="Kirim">' +
                    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>' +
                '</button>' +
            '</form>' +
            '<div class="waa-footer-hint">' +
                '<span>Didukung Google Gemini AI</span>' +
                '<span id="waaCharHint"></span>' +
            '</div>';

        win.appendChild(header);
        win.appendChild(body);
        win.appendChild(footer);
        document.body.appendChild(win);

        chatEl = win;
        bodyEl = body;
        inputEl = footer.querySelector('#waaInputBox');
        sendBtn = footer.querySelector('#waaSendBtn');
        charHintEl = footer.querySelector('#waaCharHint');

        inputEl.setAttribute('maxlength', String(WAAChatConfig.maxLength || 600));

        // Event bindings
        header.querySelector('#waaCloseBtn').addEventListener('click', closeChat);
        header.querySelector('#waaMinBtn').addEventListener('click', toggleMinimize);
        header.querySelector('#waaHeaderProfile').addEventListener('click', function () {
            if (isMinimized) {
                toggleMinimize();
            }
        });
        header.querySelector('#waaResetBtn').addEventListener('click', resetConversation);

        footer.querySelector('#waaInputForm').addEventListener('submit', function (e) {
            e.preventDefault();
            sendCurrentInput();
        });

        inputEl.addEventListener('input', function () {
            autoResizeInput();
            updateCharHint();
        });

        inputEl.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendCurrentInput();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && isOpen) {
                closeChat();
            }
        });

        renderAllMessages();
    }

    function autoResizeInput() {
        if (!inputEl) return;
        inputEl.style.height = 'auto';
        inputEl.style.height = Math.min(inputEl.scrollHeight, 96) + 'px';
    }

    function updateCharHint() {
        if (!charHintEl || !inputEl) return;
        const max = WAAChatConfig.maxLength || 600;
        const len = inputEl.value.length;
        charHintEl.textContent = len > 0 ? len + '/' + max : '';
    }

    function scrollToBottom() {
        if (!bodyEl) return;
        bodyEl.scrollTop = bodyEl.scrollHeight;
    }

    function renderAllMessages() {
        if (!bodyEl) return;
        bodyEl.innerHTML = '';

        const datePill = document.createElement('div');
        datePill.className = 'waa-date-pill';
        datePill.textContent = 'Hari ini';
        bodyEl.appendChild(datePill);

        // Pesan pembuka resmi
        appendMessageElement({
            role: 'bot',
            text: WAAChatConfig.welcomeMessage || 'Halo! Selamat datang. Saya AI Assistant yang siap membantu Anda.',
            sources: [],
            time: nowTime()
        }, false);

        if (state.messages.length === 0) {
            renderQuickQuestions();
        } else {
            state.messages.forEach(function (m) {
                appendMessageElement(m, false);
            });
        }

        scrollToBottom();
    }

    function renderQuickQuestions() {
        if (!bodyEl || !Array.isArray(WAAChatConfig.quickQuestions) || WAAChatConfig.quickQuestions.length === 0) {
            return;
        }
        const wrap = document.createElement('div');
        wrap.className = 'waa-quick-wrap';
        wrap.id = 'waaQuickWrap';

        WAAChatConfig.quickQuestions.forEach(function (q) {
            const chip = document.createElement('button');
            chip.type = 'button';
            chip.className = 'waa-quick-chip';
            chip.textContent = q;
            chip.addEventListener('click', function () {
                sendMessage(q);
            });
            wrap.appendChild(chip);
        });

        bodyEl.appendChild(wrap);
    }

    function appendMessageElement(msg, shouldScroll) {
        if (!bodyEl) return;

        const row = document.createElement('div');
        row.className = 'waa-msg-row ' + (msg.role === 'user' ? 'is-user' : 'is-bot');

        const bubble = document.createElement('div');
        bubble.className = 'waa-bubble';
        bubble.appendChild(buildFormattedFragment(msg.text));

        const meta = document.createElement('div');
        meta.className = 'waa-msg-meta';
        meta.textContent = msg.time || nowTime();
        if (msg.role === 'user') {
            meta.innerHTML = escapeHtml(msg.time || nowTime()) +
                ' <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>';
        }
        bubble.appendChild(meta);
        row.appendChild(bubble);

        // Kartu rekomendasi sumber dari database WordPress
        if (msg.role !== 'user' && Array.isArray(msg.sources) && msg.sources.length > 0) {
            const sWrap = document.createElement('div');
            sWrap.className = 'waa-sources-wrap';

            const sLabel = document.createElement('div');
            sLabel.className = 'waa-sources-label';
            sLabel.textContent = 'Sumber & Rekomendasi Website:';
            sWrap.appendChild(sLabel);

            msg.sources.forEach(function (src) {
                if (!src || !src.url) return;
                const card = document.createElement('article');
                card.className = 'waa-source-card';

                if (src.type_label) {
                    const badge = document.createElement('span');
                    badge.className = 'waa-source-type';
                    badge.textContent = src.type_label;
                    card.appendChild(badge);
                }

                const title = document.createElement('h4');
                title.className = 'waa-source-title';
                title.textContent = src.title || 'Halaman Website';
                card.appendChild(title);

                if (src.excerpt) {
                    const ex = document.createElement('p');
                    ex.className = 'waa-source-excerpt';
                    ex.textContent = src.excerpt;
                    card.appendChild(ex);
                }

                const link = document.createElement('a');
                link.className = 'waa-source-link';
                link.href = src.url;
                link.target = '_blank';
                link.rel = 'noopener noreferrer';
                link.textContent = 'Baca Selengkapnya →';
                card.appendChild(link);

                sWrap.appendChild(card);
            });

            row.appendChild(sWrap);
        }

        bodyEl.appendChild(row);
        if (shouldScroll !== false) {
            scrollToBottom();
        }
    }

    function showTypingIndicator() {
        removeTypingIndicator();
        if (!bodyEl) return;
        const typing = document.createElement('div');
        typing.id = 'waaTypingRow';
        typing.className = 'waa-typing-row';
        typing.innerHTML =
            '<span class="waa-typing-dots" aria-hidden="true"><span></span><span></span><span></span></span>' +
            '<span class="waa-typing-label">Sedang mencari informasi &amp; mengetik...</span>';
        bodyEl.appendChild(typing);
        scrollToBottom();
    }

    function removeTypingIndicator() {
        const el = document.getElementById('waaTypingRow');
        if (el) el.remove();
    }

    function sendCurrentInput() {
        if (!inputEl || isSending) return;
        const text = inputEl.value.trim();
        if (!text) return;
        inputEl.value = '';
        autoResizeInput();
        updateCharHint();
        sendMessage(text);
    }

    async function sendMessage(text) {
        if (isSending) return;
        const clean = String(text || '').trim();
        if (!clean) return;

        // Hapus quick question chips setelah percakapan dimulai
        const quick = document.getElementById('waaQuickWrap');
        if (quick) quick.remove();

        const userMsg = { role: 'user', text: clean, time: nowTime() };
        appendMessageElement(userMsg, true);

        // Siapkan riwayat percakapan sebelum pesan terbaru
        const maxCtx = Math.max(2, parseInt(WAAChatConfig.contextTurns || 6, 10));
        const historyPayload = state.messages.slice(-maxCtx).map(function (m) {
            return { role: m.role === 'user' ? 'user' : 'model', text: m.text };
        });

        state.messages.push(userMsg);
        saveState();

        isSending = true;
        if (sendBtn) sendBtn.disabled = true;
        if (inputEl) inputEl.disabled = true;
        showTypingIndicator();

        try {
            const headers = { 'Content-Type': 'application/json' };
            if (WAAChatConfig.nonce) {
                headers['X-WP-Nonce'] = WAAChatConfig.nonce;
            }

            const res = await fetch(WAAChatConfig.endpoint, {
                method: 'POST',
                credentials: 'same-origin',
                headers: headers,
                body: JSON.stringify({
                    message: clean,
                    history: historyPayload,
                    previous_sources: state.previousSources,
                    session_id: state.sessionId
                })
            });

            const data = await res.json();
            removeTypingIndicator();

            if (!res.ok || !data || !data.ok) {
                const errText = (data && data.message) ? data.message : 'Maaf, permintaan tidak dapat diproses saat ini. Silakan coba kembali.';
                const errMsg = { role: 'bot', text: errText, sources: [], time: nowTime() };
                appendMessageElement(errMsg, true);
                state.messages.push(errMsg);
                saveState();
            } else {
                const sources = Array.isArray(data.sources) ? data.sources : [];
                const botMsg = {
                    role: 'bot',
                    text: data.reply || 'Maaf, saya belum menemukan informasi tersebut di website ini. Silakan hubungi administrator untuk mendapatkan informasi lebih lanjut.',
                    sources: sources,
                    time: nowTime()
                };
                appendMessageElement(botMsg, true);
                state.messages.push(botMsg);
                if (sources.length > 0) {
                    state.previousSources = sources.map(function (s) { return s.url; }).filter(Boolean);
                }
                saveState();
            }
        } catch (err) {
            removeTypingIndicator();
            const netMsg = {
                role: 'bot',
                text: 'Maaf, koneksi ke server mengalami gangguan. Periksa jaringan Anda lalu coba kirim pesan kembali.',
                sources: [],
                time: nowTime()
            };
            appendMessageElement(netMsg, true);
            state.messages.push(netMsg);
            saveState();
        } finally {
            isSending = false;
            if (sendBtn) sendBtn.disabled = false;
            if (inputEl) {
                inputEl.disabled = false;
                inputEl.focus();
            }
        }
    }

    function openChat() {
        ensureChatWindow();
        isOpen = true;
        isMinimized = false;
        chatEl.classList.add('is-open');
        chatEl.classList.remove('is-minimized');
        chatEl.setAttribute('aria-hidden', 'false');
        if (triggerBtn) {
            triggerBtn.setAttribute('aria-expanded', 'true');
        }
        setTimeout(function () {
            scrollToBottom();
            if (inputEl) inputEl.focus();
        }, 120);
    }

    function closeChat() {
        if (!chatEl) return;
        isOpen = false;
        isMinimized = false;
        chatEl.classList.remove('is-open', 'is-minimized');
        chatEl.setAttribute('aria-hidden', 'true');
        if (triggerBtn) {
            triggerBtn.setAttribute('aria-expanded', 'false');
        }
    }

    function toggleMinimize() {
        if (!chatEl) return;
        isMinimized = !isMinimized;
        chatEl.classList.toggle('is-minimized', isMinimized);
        if (!isMinimized && inputEl) {
            setTimeout(function () {
                scrollToBottom();
                inputEl.focus();
            }, 80);
        }
    }

    function resetConversation() {
        state = {
            sessionId: createSessionId(),
            messages: [],
            previousSources: []
        };
        saveState();
        renderAllMessages();
        if (inputEl) inputEl.focus();
    }

    // =========================================================================
    // INTEGRASI DENGAN ICON WHATSAPP EKSISTING (.floating-whatsapp-btn)
    // =========================================================================

    function bindExistingWhatsAppButton() {
        const btn = document.querySelector('.floating-whatsapp-btn');
        if (!btn) {
            return;
        }
        triggerBtn = btn;
        btn.classList.add('waa-trigger-ready');
        btn.setAttribute('role', 'button');
        btn.setAttribute('aria-haspopup', 'dialog');
        btn.setAttribute('aria-controls', 'waa-chat-window');
        btn.setAttribute('aria-expanded', 'false');
        btn.setAttribute('aria-label', 'Buka ' + (WAAChatConfig.botName || 'AI Assistant'));
        btn.setAttribute('title', 'Tanya ' + (WAAChatConfig.botName || 'AI Assistant'));
        // Cegah browser membuka tab WhatsApp eksternal
        btn.removeAttribute('target');
        btn.setAttribute('href', '#ai-assistant');

        btn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            if (isOpen && !isMinimized) {
                closeChat();
            } else {
                openChat();
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bindExistingWhatsAppButton);
    } else {
        bindExistingWhatsAppButton();
    }
})();
