//
import Cropper from 'cropperjs';
import 'cropperjs/dist/cropper.css';

const themeToggle = document.querySelector('[data-theme-toggle]');

if (themeToggle) {
    const updateThemeToggle = (theme) => {
        const isDark = theme === 'dark';
        themeToggle.setAttribute('aria-label', `Switch to ${isDark ? 'light' : 'dark'} mode`);
        themeToggle.querySelector('.theme-toggle-icon').textContent = isDark ? '☀' : '☾';
        themeToggle.querySelector('.theme-toggle-label').textContent = isDark ? 'Light mode' : 'Dark mode';
    };

    updateThemeToggle(document.documentElement.dataset.theme || 'dark');

    themeToggle.addEventListener('click', () => {
        const theme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
        document.documentElement.dataset.theme = theme;
        document.documentElement.style.colorScheme = theme;
        localStorage.setItem('cinefy-theme', theme);
        updateThemeToggle(theme);
    });
}

const fileInput = document.querySelector('#profile-image-input');
const form = document.querySelector('#profile-form');
const cropperWrap = document.querySelector('#cropper-wrap');
const image = document.querySelector('#cropper-image');

if (fileInput && form && cropperWrap && image) {
    let cropper = null;
    let imageUrl = null;
    let cropCompleted = false;

    fileInput.addEventListener('change', () => {
        const file = fileInput.files?.[0];

        if (!file) return;

        if (cropper) cropper.destroy();
        if (imageUrl) URL.revokeObjectURL(imageUrl);

        imageUrl = URL.createObjectURL(file);
        cropperWrap.hidden = false;

        image.onload = () => {
            cropper = new Cropper(image, {
                aspectRatio: 1,
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 0.8,
                background: false,
            });
        };

        image.src = imageUrl;
    });

    form.addEventListener('submit', (event) => {
        if (!cropper || cropCompleted) return;

        event.preventDefault();

        cropper.getCroppedCanvas({
            width: 512,
            height: 512,
            imageSmoothingQuality: 'high',
        }).toBlob((blob) => {
            if (!blob) {
                alert('Could not crop the image. Please try again.');
                return;
            }

            const croppedFile = new File([blob], 'profile-image.jpg', {
                type: 'image/jpeg',
            });

            const transfer = new DataTransfer();
            transfer.items.add(croppedFile);
            fileInput.files = transfer.files;

            cropCompleted = true;
            form.requestSubmit();
        }, 'image/jpeg', 0.9);
    });
}

const navToggle = document.querySelector('.nav-toggle');
const siteNav = document.querySelector('#site-nav');

if (navToggle && siteNav) {
    const closeMenu = () => {
        navToggle.setAttribute('aria-expanded', 'false');
        navToggle.setAttribute('aria-label', 'Open navigation menu');
        siteNav.classList.remove('is-open');
    };

    navToggle.addEventListener('click', () => {
        const isOpen = navToggle.getAttribute('aria-expanded') === 'true';
        navToggle.setAttribute('aria-expanded', String(!isOpen));
        navToggle.setAttribute('aria-label', isOpen ? 'Open navigation menu' : 'Close navigation menu');
        siteNav.classList.toggle('is-open', !isOpen);
    });

    siteNav.addEventListener('click', (event) => {
        if (event.target.closest('a')) closeMenu();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeMenu();
    });

    document.addEventListener('click', (event) => {
        if (!siteNav.contains(event.target) && !navToggle.contains(event.target)) closeMenu();
    });
}

const revealItems = document.querySelectorAll('[data-reveal]');
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if ('IntersectionObserver' in window && !prefersReducedMotion) {
    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -35px 0px' });

    revealItems.forEach((item, index) => {
        item.classList.add('reveal-ready');
        item.style.setProperty('--reveal-delay', `${(index % 5) * 65}ms`);
        revealObserver.observe(item);
    });
}
