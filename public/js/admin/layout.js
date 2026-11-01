
'use strict';

document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const mobileMenuButton = document.getElementById('mobileMenuButton');

    if (!sidebar || !overlay || !mobileMenuButton) {
        return;
    }

    const mobileBreakpoint = 900;

    function isMobileView() {
        return window.innerWidth <= mobileBreakpoint;
    }

    function openSidebar() {
        if (!isMobileView()) {
            return;
        }

        sidebar.classList.add('open');
        overlay.classList.add('show');
        mobileMenuButton.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        sidebar.classList.remove('open');
        overlay.classList.remove('show');
        mobileMenuButton.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
    }

    mobileMenuButton.addEventListener('click', function () {
        if (sidebar.classList.contains('open')) {
            closeSidebar();
        } else {
            openSidebar();
        }
    });

    overlay.addEventListener('click', closeSidebar);

    document.querySelectorAll('.menu-item').forEach(function (item) {
        item.addEventListener('click', function () {
            if (isMobileView()) {
                closeSidebar();
            }
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && sidebar.classList.contains('open')) {
            closeSidebar();
            mobileMenuButton.focus();
        }
    });

    window.addEventListener('resize', function () {
        if (!isMobileView()) {
            closeSidebar();
        }
    });
});
