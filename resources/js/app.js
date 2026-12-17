import { initLandingMotion } from './motion';

const bindToggle = (button, panel, { scrollArea = panel, onToggle } = {}) => {
    if (!button || !panel) return;
    const closeMenuButton = panel.querySelector('[data-close-menu]');
    const setOpen = open => {
        const previousScrollTop = onToggle && panel.classList.contains('is-open') ? scrollArea.scrollTop : null;
        panel.classList.toggle('is-open', open);
        button.setAttribute('aria-expanded', String(open));
        button.setAttribute('aria-label', open ? 'Tutup navigasi' : 'Buka navigasi');
        onToggle?.(open, previousScrollTop);
    };
    button.addEventListener('click', () => {
        const open = !panel.classList.contains('is-open');
        setOpen(open);
        if (open) closeMenuButton?.focus({ preventScroll: true });
    });
    closeMenuButton?.addEventListener('click', () => {
        setOpen(false);
        button.focus({ preventScroll: true });
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && panel.classList.contains('is-open')) {
            setOpen(false);
            if (closeMenuButton) button.focus({ preventScroll: true });
        }
    });
    document.addEventListener('click', (event) => {
        if (panel.classList.contains('is-open') && !panel.contains(event.target) && !button.contains(event.target)) {
            const restoreFocus = closeMenuButton && panel.contains(document.activeElement);
            setOpen(false);
            if (restoreFocus) button.focus({ preventScroll: true });
        }
    });
    return setOpen;
};
bindToggle(document.querySelector('.menu-toggle'), document.querySelector('#main-nav'));

const adminMenuToggle = document.querySelector('.admin-menu-toggle');
const adminSidebar = document.querySelector('#admin-sidebar');
const adminSidebarNav = adminSidebar?.querySelector('nav');
if (adminMenuToggle && adminSidebarNav) {
    let mobileScrollTop = 0;
    const setAdminMenuOpen = bindToggle(adminMenuToggle, adminSidebar, {
        scrollArea: adminSidebarNav,
        onToggle(open, previousScrollTop) {
            if (open) {
                adminSidebarNav.scrollTop = mobileScrollTop;
            } else if (previousScrollTop !== null) {
                mobileScrollTop = previousScrollTop;
            }
        },
    });
    const isMobileSidebar = () => adminMenuToggle.getClientRects().length > 0;
    const sidebarKey = () => isMobileSidebar()
        ? 'ubsi.admin.sidebar.mobile'
        : 'ubsi.admin.sidebar.desktop';
    const restoreSidebar = () => {
        let state;
        try {
            state = JSON.parse(sessionStorage.getItem(sidebarKey()));
        } catch {
            return;
        }
        if (!state) return;

        const mobile = isMobileSidebar();
        const open = mobile && state.open === true;
        const scrollTop = Number.isFinite(state.scrollTop) ? state.scrollTop : 0;
        setAdminMenuOpen(open);
        if (mobile) mobileScrollTop = scrollTop;
        if (!mobile || open) adminSidebarNav.scrollTop = scrollTop;
        if (open) adminSidebar.querySelector('nav [aria-current]')?.focus({ preventScroll: true });
    };

    restoreSidebar();
    window.addEventListener('pageshow', event => {
        if (event.persisted) restoreSidebar();
    });
    window.addEventListener('pagehide', () => {
        try {
            const mobile = isMobileSidebar();
            const open = mobile && adminSidebar.classList.contains('is-open');
            sessionStorage.setItem(sidebarKey(), JSON.stringify({
                open,
                scrollTop: mobile && !open ? mobileScrollTop : adminSidebarNav.scrollTop,
            }));
        } catch {
            // The sidebar still works when the browser disallows session storage.
        }
    });
}

const landingHeader = document.querySelector('.landing-page .site-header');
if (landingHeader) {
    let scrolled = window.scrollY > 48;
    let frame = 0;
    landingHeader.classList.toggle('is-scrolled', scrolled);
    const updateHeader = () => {
        frame = 0;
        // Separate thresholds prevent flicker around a single scroll boundary.
        const next = scrolled ? window.scrollY > 24 : window.scrollY > 64;
        if (next === scrolled) return;
        scrolled = next;
        landingHeader.classList.toggle('is-scrolled', scrolled);
    };
    window.addEventListener('scroll', () => {
        if (!frame) frame = requestAnimationFrame(updateHeader);
    }, {passive: true});
}

initLandingMotion();

document.querySelectorAll('[data-confirm]').forEach(form => {
    form.addEventListener('submit', event => {
        if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
});

document.querySelector('[data-password-toggle]')?.addEventListener('click', event => {
    const toggle = event.currentTarget;
    const input = document.getElementById(toggle.getAttribute('aria-controls'));
    const visible = input.type === 'password';
    input.type = visible ? 'text' : 'password';
    toggle.setAttribute('aria-label', visible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
});

const slugSource = document.querySelector('[data-slug-source]');
const slugTarget = document.querySelector('[data-slug-target]');
let slugEdited = Boolean(slugTarget?.value);
slugTarget?.addEventListener('input', () => { slugEdited = Boolean(slugTarget.value); });
slugSource?.addEventListener('input', () => {
    if (!slugEdited && !slugTarget.readOnly) slugTarget.value = slugSource.value.toLowerCase().normalize('NFKD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
});

document.querySelectorAll('[data-image-input]').forEach(input => {
    let previousUrl;
    input.addEventListener('change', () => {
        if (previousUrl) URL.revokeObjectURL(previousUrl);
        const preview = input.closest('section').querySelector('[data-upload-preview]');
        const file = input.files[0];
        if (file && /^image\/(jpeg|png|webp)$/.test(file.type)) {
            previousUrl = URL.createObjectURL(file);
            preview.src = previousUrl;
        }
    });
});

document.querySelector('[data-preview-button]')?.addEventListener('click', async event => {
    const button = event.currentTarget;
    const panel = document.querySelector('[data-preview-panel]');
    const output = document.querySelector('[data-preview-output]');
    const status = document.querySelector('[data-preview-status]');
    panel.hidden = false;
    status.textContent = 'Menyiapkan pratinjau…';
    button.disabled = true;
    try {
        const response = await fetch(button.dataset.previewUrl, {
            method: 'POST', headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content},
            body: JSON.stringify({body: document.querySelector('#body').value}),
        });
        if (!response.ok) throw new Error('preview');
        const data = await response.json();
        output.innerHTML = data.html;
        status.textContent = 'Pratinjau sesuai isi teks saat ini. Perubahan belum disimpan.';
    } catch {
        status.textContent = 'Pratinjau gagal dimuat. Periksa koneksi atau muat ulang halaman untuk memperbarui sesi.';
    } finally { button.disabled = false; }
});

document.querySelectorAll('[data-banner-index]').forEach(button => {
    button.addEventListener('click', () => {
        document.querySelectorAll('.hero-slide').forEach((slide, index) => {
            const active = index === Number(button.dataset.bannerIndex);
            slide.hidden = !active;
            slide.classList.toggle('is-active', active);
        });
        document.querySelectorAll('[data-banner-index]').forEach(control => control.setAttribute('aria-pressed', String(control === button)));
    });
});
