document.addEventListener('DOMContentLoaded', () => {
    if (window.AOS) {
        AOS.init({ once: true, offset: 50 });
    }

    const navbar = document.getElementById('navbar');
    const scrollTopBtn = document.getElementById('scrollTop');
    window.addEventListener('scroll', () => {
        if (navbar) {
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        }
        if (scrollTopBtn) {
            scrollTopBtn.classList.toggle('active', window.scrollY > 300);
        }
    });

    if (scrollTopBtn) {
        scrollTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    document.querySelectorAll('.faq-item').forEach((item) => {
        const question = item.querySelector('.faq-question');
        if (!question) return;
        question.addEventListener('click', () => {
            document.querySelectorAll('.faq-item').forEach((other) => {
                if (other !== item) {
                    other.classList.remove('active');
                    const ans = other.querySelector('.faq-answer');
                    if (ans) ans.style.maxHeight = null;
                }
            });
            item.classList.toggle('active');
            const answer = item.querySelector('.faq-answer');
            if (answer) {
                answer.style.maxHeight = item.classList.contains('active') ? answer.scrollHeight + 'px' : null;
            }
        });
    });

    const mobileToggle = document.getElementById('mobileToggle');
    const navLinks = document.querySelector('.nav-links');
    if (mobileToggle && navLinks) {
        mobileToggle.addEventListener('click', () => {
            navLinks.classList.toggle('open');
        });
    }

    const sideToggle = document.getElementById('sideToggle');
    const sidebar = document.getElementById('appSidebar');
    if (sideToggle && sidebar) {
        sideToggle.addEventListener('click', () => sidebar.classList.toggle('open'));
    }

    const typeRadios = document.querySelectorAll('input[name="account_type"]');
    const assocFields = document.getElementById('assocFields');
    if (typeRadios.length && assocFields) {
        const toggleAssoc = () => {
            const selected = document.querySelector('input[name="account_type"]:checked');
            assocFields.style.display = selected && selected.value === 'association' ? 'grid' : 'none';
        };
        typeRadios.forEach((radio) => radio.addEventListener('change', toggleAssoc));
        toggleAssoc();
    }

    initThemeToggle();
    initOpportunityFilters();
    initFavorites();
    initShareActions();
    initAccessibility();
    initNotifications();
    initAiAssistant();
});

function bodyData(key, fallback = '') {
    return document.body?.dataset?.[key] || fallback;
}

function showToast(message) {
    if (!message) return;
    let stack = document.querySelector('.toast-stack');
    if (!stack) {
        stack = document.createElement('div');
        stack.className = 'toast-stack';
        document.body.appendChild(stack);
    }
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.textContent = message;
    stack.appendChild(toast);
    requestAnimationFrame(() => toast.classList.add('show'));
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 220);
    }, 2200);
}

function initThemeToggle() {
    const buttons = document.querySelectorAll('#themeToggle, .theme-toggle');
    if (!buttons.length) return;

    const apply = (theme) => {
        if (theme === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
        } else {
            document.documentElement.removeAttribute('data-theme');
        }
        try {
            localStorage.setItem('ataa-theme', theme);
        } catch (e) {}
    };

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            apply(next);
        });
    });
}

function initOpportunityFilters() {
    const form = document.getElementById('oppsFilters');
    if (!form) return;

    form.querySelectorAll('select[data-auto-submit], input[type="checkbox"][data-auto-submit]').forEach((el) => {
        el.addEventListener('change', () => form.submit());
    });

    const searchInput = form.querySelector('input[name="q"]');
    if (searchInput) {
        let timer = null;
        searchInput.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(() => form.submit(), 450);
        });
    }
}

function initFavorites() {
    document.querySelectorAll('.fav-btn').forEach((btn) => {
        btn.addEventListener('click', async (event) => {
            event.preventDefault();
            event.stopPropagation();

            const loginUrl = bodyData('loginUrl');
            const favUrl = bodyData('favUrl');
            const csrf = bodyData('csrf');
            const loggedIn = btn.dataset.loggedIn === '1';

            if (!loggedIn) {
                showToast(bodyData('i18nLoginFav'));
                if (loginUrl) {
                    setTimeout(() => { window.location.href = loginUrl; }, 700);
                }
                return;
            }

            const id = btn.dataset.id;
            if (!id || !favUrl || !csrf) return;

            btn.disabled = true;
            try {
                const res = await fetch(favUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: new URLSearchParams({
                        csrf,
                        opportunity_id: id,
                    }),
                });
                const data = await res.json();
                if (!res.ok || !data.ok) {
                    throw new Error(data.message || 'error');
                }
                btn.classList.toggle('active', !!data.favorited);
                btn.setAttribute('aria-pressed', data.favorited ? 'true' : 'false');
                const icon = btn.querySelector('i');
                if (icon) {
                    icon.classList.toggle('fas', !!data.favorited);
                    icon.classList.toggle('far', !data.favorited);
                }
                showToast(data.favorited ? bodyData('i18nFavAdd') : bodyData('i18nFavRemove'));
                if (btn.dataset.removeRow === '1' && !data.favorited) {
                    const row = btn.closest('tr, .opp-card');
                    if (row) row.remove();
                }
            } catch (err) {
                showToast(err.message || 'Error');
            } finally {
                btn.disabled = false;
            }
        });
    });
}

function initShareActions() {
    document.querySelectorAll('[data-share="copy"]').forEach((btn) => {
        btn.addEventListener('click', async (event) => {
            event.preventDefault();
            const url = btn.dataset.url || window.location.href;
            try {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    await navigator.clipboard.writeText(url);
                } else {
                    const input = document.createElement('input');
                    input.value = url;
                    document.body.appendChild(input);
                    input.select();
                    document.execCommand('copy');
                    input.remove();
                }
                showToast(bodyData('i18nCopied'));
            } catch (e) {
                showToast(bodyData('i18nCopied'));
            }
        });
    });
}

function initAccessibility() {
    const root = document.documentElement;
    const getFont = () => parseInt(localStorage.getItem('ataa-font') || '100', 10);
    const setFont = (value) => {
        const next = Math.min(140, Math.max(90, value));
        root.style.fontSize = next + '%';
        localStorage.setItem('ataa-font', String(next));
    };
    document.querySelectorAll('[data-a11y]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const action = btn.dataset.a11y;
            if (action === 'font-up') setFont(getFont() + 10);
            if (action === 'font-down') setFont(getFont() - 10);
            if (action === 'contrast') {
                const on = root.classList.toggle('high-contrast');
                localStorage.setItem('ataa-contrast', on ? '1' : '0');
            }
            if (action === 'reset') {
                root.style.fontSize = '100%';
                root.classList.remove('high-contrast');
                localStorage.setItem('ataa-font', '100');
                localStorage.setItem('ataa-contrast', '0');
            }
        });
    });
}

function initNotifications() {
    const toggle = document.getElementById('notifToggle');
    const panel = document.getElementById('notifPanel');
    const list = document.getElementById('notifList');
    const readAll = document.getElementById('notifReadAll');
    const url = bodyData('notifUrl');
    if (!toggle || !panel || !list || !url) return;

    const render = (items) => {
        if (!items.length) {
            list.innerHTML = '<div class="table-empty"><i class="fas fa-bell"></i></div>';
            return;
        }
        list.innerHTML = items.map((n) => `
            <a class="notif-item${n.is_read ? '' : ' unread'}" href="${n.link || '#'}" data-id="${n.id}">
                <strong>${n.title}</strong>
                <div>${n.body || ''}</div>
                <small>${n.created_at || ''}</small>
            </a>
        `).join('');
    };

    const load = async () => {
        const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        const data = await res.json();
        if (!data.ok) return;
        render(data.items || []);
        const badge = document.getElementById('notifBadge');
        if (badge) {
            if (data.unread > 0) badge.textContent = data.unread;
            else badge.remove();
        }
    };

    toggle.addEventListener('click', async (e) => {
        e.stopPropagation();
        const open = panel.hasAttribute('hidden');
        panel.toggleAttribute('hidden');
        if (open) await load();
    });

    document.addEventListener('click', (e) => {
        if (!panel.hasAttribute('hidden') && !panel.contains(e.target) && e.target !== toggle) {
            panel.setAttribute('hidden', '');
        }
    });

    readAll?.addEventListener('click', async () => {
        await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({ csrf: bodyData('csrf'), action: 'read_all' }),
        });
        await load();
    });
}

function initAiAssistant() {
    const fab = document.getElementById('aiFab');
    const panel = document.getElementById('aiPanel');
    const closeBtn = document.getElementById('aiClose');
    const form = document.getElementById('aiForm');
    const input = document.getElementById('aiInput');
    const messages = document.getElementById('aiMessages');
    const url = bodyData('aiUrl');
    if (!fab || !panel || !form || !messages || !url) return;

    const addMsg = (text, type, links = []) => {
        const div = document.createElement('div');
        div.className = 'ai-msg ' + type;
        div.textContent = text;
        (links || []).forEach((l) => {
            const a = document.createElement('a');
            a.href = l.url;
            a.textContent = l.label;
            div.appendChild(document.createElement('br'));
            div.appendChild(a);
        });
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
    };

    const openAi = () => panel.removeAttribute('hidden');
    const closeAi = () => panel.setAttribute('hidden', 'hidden');

    fab.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        if (panel.hasAttribute('hidden')) openAi();
        else closeAi();
    });
    closeBtn?.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        closeAi();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !panel.hasAttribute('hidden')) closeAi();
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const message = (input.value || '').trim();
        if (!message) return;
        addMsg(message, 'user');
        input.value = '';
        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ message }),
            });
            const data = await res.json();
            addMsg(data.reply || '...', 'bot', data.links || []);
        } catch (err) {
            addMsg('Error', 'bot');
        }
    });
}
