/**
 * Projects Gallery JavaScript
 * Handles isotope-style tab filtering, load more, and lightbox
 */
(function () {
    'use strict';

    // Wait for DOM.
    document.addEventListener('DOMContentLoaded', function () {
        const gallery = document.querySelector('.ts-projects-gallery');
        if (!gallery) return;

        const grid = gallery.querySelector('.ts-gallery-grid');
        const tabs = gallery.querySelectorAll('.ts-tab');
        const loadMoreBtn = gallery.querySelector('.ts-load-more');
        const loadingEl = gallery.querySelector('.ts-loading');
        const perPage = parseInt(gallery.dataset.perPage) || 9;

        let currentPage = 1;
        let currentCategory = 'all';
        let isLoading = false;

        // ═══════════════════════════════════════════════════════════════════
        // LIGHTBOX
        // ═══════════════════════════════════════════════════════════════════

        let lightbox = null;
        let lightboxImages = [];
        let lightboxIndex = 0;

        /**
         * Create lightbox DOM.
         */
        function createLightbox() {
            if (lightbox) return;

            lightbox = document.createElement('div');
            lightbox.className = 'ts-lightbox';
            lightbox.innerHTML = `
				<button class="ts-lightbox-close" aria-label="Close">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
						<path d="M18 6L6 18"></path>
						<path d="M6 6l12 12"></path>
					</svg>
				</button>
				<button class="ts-lightbox-nav ts-lightbox-prev" aria-label="Previous">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
						<path d="M15 18l-6-6 6-6"></path>
					</svg>
				</button>
				<div class="ts-lightbox-content">
					<img class="ts-lightbox-image" src="" alt="Project image">
				</div>
				<button class="ts-lightbox-nav ts-lightbox-next" aria-label="Next">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
						<path d="M9 18l6-6-6-6"></path>
					</svg>
				</button>
				<div class="ts-lightbox-counter"></div>
			`;
            document.body.appendChild(lightbox);

            // Event listeners.
            lightbox.querySelector('.ts-lightbox-close').addEventListener('click', closeLightbox);
            lightbox.querySelector('.ts-lightbox-prev').addEventListener('click', prevImage);
            lightbox.querySelector('.ts-lightbox-next').addEventListener('click', nextImage);
            lightbox.addEventListener('click', function (e) {
                if (e.target === lightbox) closeLightbox();
            });
        }

        /**
         * Open lightbox with images.
         */
        function openLightbox(images) {
            if (!images || images.length === 0) return;

            createLightbox();
            lightboxImages = images;
            lightboxIndex = 0;

            // Single image mode.
            if (images.length === 1) {
                lightbox.classList.add('single-image');
            } else {
                lightbox.classList.remove('single-image');
            }

            showImage(0);
            lightbox.classList.add('active');
            document.body.classList.add('ts-lightbox-open');
        }

        /**
         * Close lightbox.
         */
        function closeLightbox() {
            if (!lightbox) return;
            lightbox.classList.remove('active');
            document.body.classList.remove('ts-lightbox-open');
        }

        /**
         * Show image at index.
         */
        function showImage(index) {
            if (index < 0 || index >= lightboxImages.length) return;

            lightboxIndex = index;
            const img = lightbox.querySelector('.ts-lightbox-image');
            const counter = lightbox.querySelector('.ts-lightbox-counter');

            img.classList.remove('loaded');
            img.src = lightboxImages[index];
            img.onload = function () {
                img.classList.add('loaded');
            };

            // Update counter.
            counter.textContent = (index + 1) + ' / ' + lightboxImages.length;

            // Update nav button states.
            updateNavButtons();
        }

        /**
         * Update navigation button states.
         */
        function updateNavButtons() {
            const prevBtn = lightbox.querySelector('.ts-lightbox-prev');
            const nextBtn = lightbox.querySelector('.ts-lightbox-next');

            prevBtn.classList.toggle('disabled', lightboxIndex === 0);
            nextBtn.classList.toggle('disabled', lightboxIndex === lightboxImages.length - 1);
        }

        /**
         * Go to previous image.
         */
        function prevImage() {
            if (lightboxIndex > 0) {
                showImage(lightboxIndex - 1);
            }
        }

        /**
         * Go to next image.
         */
        function nextImage() {
            if (lightboxIndex < lightboxImages.length - 1) {
                showImage(lightboxIndex + 1);
            }
        }

        /**
         * Keyboard navigation.
         */
        document.addEventListener('keydown', function (e) {
            if (!lightbox || !lightbox.classList.contains('active')) return;

            switch (e.key) {
                case 'Escape':
                    closeLightbox();
                    break;
                case 'ArrowLeft':
                    prevImage();
                    break;
                case 'ArrowRight':
                    nextImage();
                    break;
            }
        });

        /**
         * Event delegation for card image clicks.
         */
        document.addEventListener('click', function (e) {
            const imageWrap = e.target.closest('.ts-card-image-wrap');
            if (!imageWrap) return;

            const card = imageWrap.closest('.ts-project-card');
            if (!card) return;

            e.preventDefault();

            // Get images from data attribute.
            try {
                const imagesData = card.dataset.images;
                if (imagesData) {
                    const images = JSON.parse(imagesData);
                    if (images && images.length > 0) {
                        openLightbox(images);
                    }
                }
            } catch (err) {
                console.error('Error parsing images:', err);
            }
        });

        // ═══════════════════════════════════════════════════════════════════
        // AJAX LOADING
        // ═══════════════════════════════════════════════════════════════════

        /**
         * Fetch projects via AJAX.
         */
        async function fetchProjects(category, page, append = false) {
            if (isLoading) return;
            isLoading = true;

            // Show loading state.
            grid.classList.add('loading');
            loadMoreBtn.style.display = 'none';
            loadingEl.style.display = 'flex';

            const formData = new FormData();
            formData.append('action', 'travasoft_load_projects');
            formData.append('nonce', travasoftGallery.nonce);
            formData.append('category', category);
            formData.append('page', page);
            formData.append('per_page', perPage);

            try {
                const response = await fetch(travasoftGallery.ajaxUrl, {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin'
                });

                const data = await response.json();

                if (data.success) {
                    if (append) {
                        // Append new cards with animation.
                        const tempDiv = document.createElement('div');
                        tempDiv.innerHTML = data.data.html;
                        const newCards = tempDiv.querySelectorAll('.ts-project-card');

                        newCards.forEach((card, index) => {
                            card.style.opacity = '0';
                            card.style.transform = 'translateY(20px)';
                            grid.appendChild(card);

                            // Stagger animation.
                            setTimeout(() => {
                                card.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                                card.style.opacity = '1';
                                card.style.transform = 'translateY(0)';
                            }, index * 50);
                        });
                    } else {
                        // Fade out, replace, fade in.
                        grid.style.opacity = '0';

                        setTimeout(() => {
                            grid.innerHTML = data.data.html;
                            grid.style.opacity = '1';
                        }, 200);
                    }

                    // Update page state.
                    currentPage = data.data.page;
                    grid.dataset.page = currentPage;
                    grid.dataset.category = category;

                    // Show/hide load more.
                    if (data.data.has_more) {
                        loadMoreBtn.style.display = 'inline-block';
                    } else {
                        loadMoreBtn.style.display = 'none';
                    }
                }
            } catch (error) {
                console.error('Gallery fetch error:', error);
            } finally {
                isLoading = false;
                grid.classList.remove('loading');
                loadingEl.style.display = 'none';
            }
        }

        /**
         * Handle tab clicks.
         */
        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                if (isLoading) return;

                const category = this.dataset.category;
                if (category === currentCategory) return;

                // Update active tab.
                tabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');

                // Reset and fetch.
                currentCategory = category;
                currentPage = 1;
                fetchProjects(category, 1, false);
            });
        });

        /**
         * Handle load more.
         */
        if (loadMoreBtn) {
            loadMoreBtn.addEventListener('click', function () {
                if (isLoading) return;
                fetchProjects(currentCategory, currentPage + 1, true);
            });
        }
    });
})();
