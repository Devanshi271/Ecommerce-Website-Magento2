document.addEventListener('DOMContentLoaded', () => {
    const setupMobileNav = () => {
        const navToggle = document.getElementById('nav-toggle');
        const navClose = document.getElementById('nav-close');
        const navLinks = document.getElementById('nav-links');
        const navOverlay = document.getElementById('nav-overlay');

        if (!navToggle || !navLinks || !navOverlay) {
            console.warn('Mobile nav elements not found:', { navToggle, navLinks, navOverlay });
            return;
        }

        const openMenu = () => {
            navLinks.classList.add('active');
            navOverlay.classList.add('active');
            document.body.style.overflow = 'hidden'; // Prevent scrolling when menu is open
        };

        const closeMenu = () => {
            navLinks.classList.remove('active');
            navOverlay.classList.remove('active');
            document.body.style.overflow = '';
        };

        navToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            openMenu();
        });

        if (navClose) {
            navClose.addEventListener('click', (e) => {
                e.stopPropagation();
                closeMenu();
            });
        }

        navOverlay.addEventListener('click', closeMenu);

        // Escape key to close
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeMenu();
        });
    };

    setupMobileNav();
    try {
        const slideData = [
            {
                title: "TIMELESS ELEGANCE",
                subtitle: "LUXURY WATCH COLLECTION",
                caption: "Discover our precision-crafted watches that blend classic style with modern technology."
            },
            {
                title: "SHADED STYLE",
                subtitle: "DESIGNER EYEWEAR",
                caption: "Protect your eyes with our curated range of polarized sunglasses from top brands."
            },
            {
                title: "SILK PERFECTION",
                subtitle: "PREMIUM SCARVES",
                caption: "Add a touch of sophistication to any outfit with our 100% pure silk floral scarves."
            }
        ];

        let currentSlide = 0;
        const h1 = document.getElementById('slide-title');
        const h2 = document.getElementById('slide-subtitle');
        const p = document.getElementById('slide-caption-text');
        const dots = document.querySelectorAll('.dot');
        const contentArea = document.getElementById('slider-content-area');
        let autoSlideInterval;

        if (h1 && h2 && p && contentArea) {
            function updateSlide(index) {
                if (!slideData[index]) return;
                contentArea.style.opacity = '0';
                contentArea.style.transform = 'translateX(20px)';

                setTimeout(() => {
                    h1.textContent = slideData[index].title;
                    h2.textContent = slideData[index].subtitle;
                    p.textContent = slideData[index].caption;

                    dots.forEach(dot => dot.classList.remove('active'));
                    if (dots[index]) dots[index].classList.add('active');

                    contentArea.style.transform = 'translateX(0)';
                    contentArea.style.opacity = '1';
                }, 150);

                currentSlide = index;
            }

            function startAutoSlide() {
                autoSlideInterval = setInterval(() => {
                    let nextIndex = (currentSlide + 1) % slideData.length;
                    updateSlide(nextIndex);
                }, 2000);
            }

            function resetAutoSlide() {
                clearInterval(autoSlideInterval);
                startAutoSlide();
            }

            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    updateSlide(index);
                    resetAutoSlide();
                });
            });

            const slider = document.querySelector('.slider');
            if (slider) {
                slider.addEventListener('mouseenter', () => clearInterval(autoSlideInterval));
                slider.addEventListener('mouseleave', startAutoSlide);
            }

            updateSlide(currentSlide);
            startAutoSlide();
        }
    } catch (e) {
        console.warn("Slider initialization skipped:", e.message);
    }

    try {
        const productTrack = document.getElementById('product-track');
        const prevBtn = document.getElementById('prev-product');
        const nextBtn = document.getElementById('next-product');
        const slides = document.querySelectorAll('.member.slide');

        if (productTrack && prevBtn && nextBtn && slides.length > 0) {
            let currentIndex = 0;
            let itemsPerView = 4;
            const totalSlides = slides.length;

            function updateItemsPerView() {
                if (window.innerWidth <= 600) {
                    itemsPerView = 1;
                } else if (window.innerWidth <= 980) {
                    itemsPerView = 2;
                } else {
                    itemsPerView = 4;
                }
            }

            function updateSliderPosition() {
                const percentage = -(currentIndex * (100 / itemsPerView));
                productTrack.style.transform = `translateX(${percentage}%)`;
            }

            function moveSlide(direction) {
                updateItemsPerView();
                const maxIndex = totalSlides - itemsPerView;

                if (direction === 'next') {
                    if (currentIndex < maxIndex) {
                        currentIndex++;
                    } else {
                        currentIndex = 0;
                    }
                } else {
                    if (currentIndex > 0) {
                        currentIndex--;
                    } else {
                        currentIndex = maxIndex;
                    }
                }
                updateSliderPosition();
            }

            updateItemsPerView();

            nextBtn.addEventListener('click', () => moveSlide('next'));
            prevBtn.addEventListener('click', () => moveSlide('prev'));

            window.addEventListener('resize', () => {
                updateItemsPerView();
                const maxIndex = totalSlides - itemsPerView;
                if (currentIndex > maxIndex) currentIndex = maxIndex;
                if (currentIndex < 0) currentIndex = 0;
                updateSliderPosition();
            });

            let productAutoSlide = setInterval(() => moveSlide('next'), 3000);

            const productContainer = document.querySelector('.product-slider-wrapper');
            if (productContainer) {
                productContainer.addEventListener('mouseenter', () => clearInterval(productAutoSlide));
                productContainer.addEventListener('mouseleave', () => productAutoSlide = setInterval(() => moveSlide('next'), 3000));
            }
        }
    } catch (e) {
        console.warn("Product slider initialization skipped:", e.message);
    }
});
