(() => {
    'use strict';

    // 1. Mobile Navigation Drawer
    const menuBtn = document.getElementById('mobileMenuToggle');
    const closeMenuBtn = document.getElementById('mobileMenuClose');
    const mobileDrawer = document.getElementById('mobileDrawer');

    if (menuBtn && mobileDrawer) {
        menuBtn.addEventListener('click', () => {
            mobileDrawer.classList.add('is-open');
            document.body.style.overflow = 'hidden';
        });
    }

    if (closeMenuBtn && mobileDrawer) {
        closeMenuBtn.addEventListener('click', () => {
            mobileDrawer.classList.remove('is-open');
            document.body.style.overflow = '';
        });
    }

    // 2. Hero Unfolding Paper Container ("seperti kertas yang sedang dibuka")
    const paperFolio = document.getElementById('heroPaperFolio');
    const foldToggleBtn = document.getElementById('paperFoldToggle');
    const foldToggleLabel = document.getElementById('paperFoldLabel');
    const prevSlideBtn = document.getElementById('paperPrevBtn');
    const nextSlideBtn = document.getElementById('paperNextBtn');
    const slideCounter = document.getElementById('paperSlideCounter');
    const sheetSlides = Array.from(document.querySelectorAll('[data-paper-slide]'));

    let currentSlideIndex = 0;

    function syncFoldLabel() {
        if (!paperFolio || !foldToggleLabel) return;
        const opened = paperFolio.classList.contains('is-open');
        foldToggleLabel.textContent = opened ? 'Fold Sheet' : 'Unfold Sheet';
    }

    function showSlide(targetIndex) {
        if (!sheetSlides.length || !paperFolio) return;
        const total = sheetSlides.length;
        const normalized = (targetIndex + total) % total;

        paperFolio.classList.add('is-turning');

        window.setTimeout(() => {
            sheetSlides.forEach((panelGroup) => {
                const idx = Number(panelGroup.getAttribute('data-paper-slide'));
                panelGroup.hidden = idx !== normalized;
            });
            currentSlideIndex = normalized;
            if (slideCounter) {
                slideCounter.textContent = `0${normalized + 1} / 0${total}`;
            }
            paperFolio.classList.remove('is-turning');
            paperFolio.classList.add('is-open');
            syncFoldLabel();
        }, 210);
    }

    if (paperFolio) {
        // Begin folded, then smoothly unfold open right after initial paint
        window.requestAnimationFrame(() => {
            window.setTimeout(() => {
                paperFolio.classList.add('is-open');
                syncFoldLabel();
            }, 220);
        });

        paperFolio.addEventListener('click', (event) => {
            if (event.target.closest('a, button')) return;
            paperFolio.classList.toggle('is-open');
            syncFoldLabel();
        });
    }

    if (foldToggleBtn && paperFolio) {
        foldToggleBtn.addEventListener('click', () => {
            paperFolio.classList.toggle('is-open');
            syncFoldLabel();
        });
    }

    if (prevSlideBtn) {
        prevSlideBtn.addEventListener('click', () => showSlide(currentSlideIndex - 1));
    }

    if (nextSlideBtn) {
        nextSlideBtn.addEventListener('click', () => showSlide(currentSlideIndex + 1));
    }

    // 3. Full-Screen #FFFFFF Editorial Lightbox on Project Detail Pages
    const lightbox = document.getElementById('editorialLightbox');
    const lightboxImg = document.getElementById('lightboxImage');
    const lightboxCaption = document.getElementById('lightboxCaption');
    const lightboxIndex = document.getElementById('lightboxIndex');
    const lightboxClose = document.getElementById('lightboxClose');
    const lightboxPrev = document.getElementById('lightboxPrev');
    const lightboxNext = document.getElementById('lightboxNext');
    const triggers = Array.from(document.querySelectorAll('[data-lightbox-index]'));

    let activeLightbox = 0;

    function renderLightbox(index) {
        if (!triggers.length || !lightbox || !lightboxImg) return;
        const total = triggers.length;
        activeLightbox = (index + total) % total;
        const trigger = triggers[activeLightbox];
        lightboxImg.src = trigger.getAttribute('data-lightbox-src') || '';
        lightboxImg.alt = trigger.getAttribute('data-lightbox-alt') || '';
        if (lightboxCaption) {
            lightboxCaption.textContent = trigger.getAttribute('data-lightbox-caption') || '';
        }
        if (lightboxIndex) {
            lightboxIndex.textContent = `0${activeLightbox + 1} / 0${total}`;
        }
    }

    function openLightbox(index) {
        if (!lightbox) return;
        renderLightbox(index);
        lightbox.classList.add('is-open');
        lightbox.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        if (!lightbox) return;
        lightbox.classList.remove('is-open');
        lightbox.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    triggers.forEach((btn) => {
        btn.addEventListener('click', () => {
            openLightbox(Number(btn.getAttribute('data-lightbox-index') || 0));
        });
    });

    if (lightboxClose) {
        lightboxClose.addEventListener('click', closeLightbox);
    }

    if (lightboxPrev) {
        lightboxPrev.addEventListener('click', () => renderLightbox(activeLightbox - 1));
    }

    if (lightboxNext) {
        lightboxNext.addEventListener('click', () => renderLightbox(activeLightbox + 1));
    }

    document.addEventListener('keydown', (event) => {
        if (!lightbox || !lightbox.classList.contains('is-open')) return;
        if (event.key === 'Escape') closeLightbox();
        if (event.key === 'ArrowLeft') renderLightbox(activeLightbox - 1);
        if (event.key === 'ArrowRight') renderLightbox(activeLightbox + 1);
    });
})();
