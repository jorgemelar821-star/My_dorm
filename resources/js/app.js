import './bootstrap';
import Swiper from 'swiper';

// -------------------------------------------------------
// app.js – Global UI Utilities
// Note: Header dropdown / theme / mobile-menu logic lives
// in partials/header.blade.php inline <script> to ensure
// it runs before any Vite-bundled code and doesn't depend
// on element IDs that may not exist on every page.
// -------------------------------------------------------

document.addEventListener('DOMContentLoaded', () => {

    // --------------------------------------------------
    // 1. Flash message auto-dismiss (success/error alerts)
    // --------------------------------------------------
    const flashMessages = document.querySelectorAll('[data-flash-dismiss]');
    flashMessages.forEach((el) => {
        setTimeout(() => {
            el.style.transition = 'opacity 0.5s ease';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        }, 4000);
    });

    // --------------------------------------------------
    // 2. Image preview for file inputs
    // --------------------------------------------------
    const fileInputs = document.querySelectorAll('input[type="file"][data-preview]');
    fileInputs.forEach((input) => {
        const previewContainer = document.getElementById(input.dataset.preview);
        if (!previewContainer) return;

        input.addEventListener('change', () => {
            previewContainer.innerHTML = '';
            Array.from(input.files).forEach((file) => {
                const reader = new FileReader();
                reader.onload = (e) => {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'w-24 h-24 object-cover rounded-lg border border-gray-200';
                    previewContainer.appendChild(img);
                };
                reader.readAsDataURL(file);
            });
        });
    });

    // --------------------------------------------------
    // 3. Confirm-delete buttons
    // --------------------------------------------------
    document.querySelectorAll('[data-confirm]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            if (!confirm(btn.dataset.confirm)) {
                e.preventDefault();
            }
        });
    });

    // --------------------------------------------------
    // 4. Swiper carousels (property detail page)
    // --------------------------------------------------
    if (typeof Swiper !== 'undefined') {
        document.querySelectorAll('.swiper').forEach((el) => {
            new Swiper(el, {
                loop: true,
                pagination: { el: '.swiper-pagination', clickable: true },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
            });
        });
    }

    // --------------------------------------------------
    // 5. Active nav highlighting (pill nav fallback)
    //    The Blade template handles this server-side;
    //    this JS version handles any client-side SPA-style
    //    navigation if needed in the future.
    // --------------------------------------------------
    const currentPath = window.location.pathname;
    document.querySelectorAll('[data-nav-link]').forEach((link) => {
        if (link.getAttribute('href') === currentPath) {
            link.classList.add('bg-white', 'dark:bg-gray-700', 'text-booking-light-blue', 'shadow-sm');
        }
    });

});
