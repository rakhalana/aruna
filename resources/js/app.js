import './bootstrap';
import { createIcons, icons } from 'lucide';

function refreshLucideIcons() {
    createIcons({ icons });
}

document.addEventListener('DOMContentLoaded', function () {
    // Initialize Lucide Icons
    refreshLucideIcons();
    window.lucide = {
        createIcons: (opts = {}) => createIcons({ icons, ...opts }),
        icons,
    };

    // Desktop Sidebar Toggle (>= 992px only)
    const sidebarToggle = document.getElementById('sidebarToggle');
    const syncDesktopToggleState = () => {
        if (!sidebarToggle) return;
        const isMinimized = document.documentElement.classList.contains('sidebar-minimized');
        sidebarToggle.setAttribute('aria-expanded', String(!isMinimized));
        sidebarToggle.setAttribute(
            'aria-label',
            isMinimized ? 'Perluas menu navigasi' : 'Kecilkan menu navigasi'
        );

        const icon = document.getElementById('toggleIcon');
        if (icon) {
            icon.setAttribute('data-lucide', isMinimized ? 'panel-left-open' : 'panel-left-close');
        }

        const label = sidebarToggle.querySelector('.toggle-label');
        if (label) {
            label.textContent = isMinimized ? 'Perluas' : 'Kecilkan Menu';
        }

        refreshLucideIcons();
    };

    if (sidebarToggle) {
        if (window.innerWidth >= 992) {
            syncDesktopToggleState();
        }

        sidebarToggle.addEventListener('click', function () {
            if (window.innerWidth < 992) return;

            const isMinimized = document.documentElement.classList.toggle('sidebar-minimized');
            localStorage.setItem('sidebar-minimized', String(isMinimized));
            syncDesktopToggleState();
        });
    }

    // Mobile & Tablet Drawer Sidebar (< 992px)
    const sidebarMenu = document.getElementById('sidebarMenu');
    const sidebarClose = document.getElementById('sidebarClose');
    const sidebarBackdrop = document.getElementById('sidebarBackdrop');
    const navbarToggler = document.querySelector('[data-sidebar-open]');

    function openDrawerSidebar() {
        if (!sidebarMenu) return;
        sidebarMenu.classList.add('sidebar-open');
        document.body.style.overflow = 'hidden';

        if (navbarToggler) {
            navbarToggler.setAttribute('aria-expanded', 'true');
        }

        if (sidebarBackdrop) {
            sidebarBackdrop.style.display = 'block';
            requestAnimationFrame(() => sidebarBackdrop.classList.add('backdrop-visible'));
        }
    }

    function closeDrawerSidebar() {
        if (!sidebarMenu || !sidebarMenu.classList.contains('sidebar-open')) return;
        sidebarMenu.classList.remove('sidebar-open');
        document.body.style.overflow = '';

        if (navbarToggler) {
            navbarToggler.setAttribute('aria-expanded', 'false');
        }

        if (sidebarBackdrop) {
            sidebarBackdrop.classList.remove('backdrop-visible');
            sidebarBackdrop.addEventListener(
                'transitionend',
                () => {
                    if (!sidebarBackdrop.classList.contains('backdrop-visible')) {
                        sidebarBackdrop.style.display = 'none';
                    }
                },
                { once: true }
            );
        }
    }

    if (navbarToggler) {
        navbarToggler.addEventListener('click', openDrawerSidebar);
    }

    if (sidebarClose) {
        sidebarClose.addEventListener('click', closeDrawerSidebar);
    }

    if (sidebarBackdrop) {
        sidebarBackdrop.addEventListener('click', closeDrawerSidebar);
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeDrawerSidebar();
        }
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 992) {
            closeDrawerSidebar();
            syncDesktopToggleState();
        }
    });

    // jQuery Plugins (Select2, DataTables, Mask)
    if (window.jQuery) {
        $('.select2').each(function () {
            $(this).select2({
                theme: 'bootstrap4',
                width: '100%',
            });
        });

        $('.datatable').each(function () {
            $(this).DataTable();
        });

        $('.mask-date').each(function () {
            $(this).mask('00/00/0000');
        });
    }

    // Accessible Password Visibility Toggle
    document.addEventListener('click', function (e) {
        const button = e.target.closest('.btn-toggle-password');
        if (!button) return;

        const inputGroup = button.closest('.input-group');
        const input = inputGroup ? inputGroup.querySelector('input') : null;
        if (!input) return;

        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(isHidden));
        button.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');

        const iconEl = button.querySelector('i, svg');
        if (iconEl) {
            const replacement = document.createElement('i');
            replacement.setAttribute('data-lucide', isHidden ? 'eye-off' : 'eye');
            replacement.setAttribute('aria-hidden', 'true');
            iconEl.replaceWith(replacement);
            refreshLucideIcons();
        }
    });

    // Prevent Double-Submit on Forms with [data-submit-loading]
    document.addEventListener('submit', function (e) {
        const form = e.target.closest('form[data-submit-loading]');
        if (!form) return;

        const submitBtn = form.querySelector('button[type="submit"]');
        if (!submitBtn || submitBtn.disabled) return;

        const loadingText = submitBtn.getAttribute('data-loading-text') || 'Memproses...';
        submitBtn.disabled = true;
        submitBtn.setAttribute('aria-busy', 'true');
        submitBtn.innerHTML =
            '<span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>' +
            '<span>' +
            loadingText +
            '</span>';
    });
});
