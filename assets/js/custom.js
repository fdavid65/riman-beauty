// --- INICIALIZÁLÁS ---
document.addEventListener('DOMContentLoaded', function () {
    // Feather ikonok
    if (typeof feather !== 'undefined') {
        feather.replace();
    }

    // --- DINAMIKUS FEJLÉC ---
    const nav = document.getElementById('main-nav');
    if (nav) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });
    }

    // =========================================================================
    // === MODÁLIS ABLAKOK, KATEGÓRIA SZŰRÉS ÉS TIMELINE KEZELÉS ===
    // =========================================================================

    const productModal = document.getElementById('productModal');
    const packageModal = document.getElementById('packageModal');
    const filterButtonGroup = document.querySelector('.filter-btn-group');
    const productItems = document.querySelectorAll('.product-item');
    let originalUrlBeforeModal = null;

    // --- TERMÉK GALÉRIA SZŰRŐ (TIMELINE LOGIKÁVAL BŐVÍTVE) ---
    if (filterButtonGroup && productItems.length > 0) {
        const filterButtons = filterButtonGroup.querySelectorAll('.btn');
        const productArchiveBaseUrl = filterButtonGroup.dataset.baseUrl;
        const timelines = document.querySelectorAll('.product-timeline-container');

        function updateCategoryView(filterSlug) {
            // 1. Gombok aktív állapotának kezelése
            filterButtons.forEach(btn => {
                const buttonFilter = btn.dataset.filter.replace('.', '');
                btn.classList.toggle('active', buttonFilter === filterSlug);
            });

            // 2. Termékek szűrése
            productItems.forEach(item => {
                const itemCategories = item.dataset.category || '';
                const shouldShow = (filterSlug === '*' || itemCategories.split(' ').includes(filterSlug));
                item.classList.toggle('show', shouldShow);
            });
            
            // 3. Timeline-ok kezelése
            timelines.forEach(timeline => {
                if (timeline.dataset.timelineFor === filterSlug) {
                    timeline.style.display = 'block';
                } else {
                    timeline.style.display = 'none';
                }
            });
        }

        filterButtons.forEach(button => {
            button.addEventListener('click', function (e) {
                e.preventDefault();
                const filterSlug = this.dataset.filter.replace('.', '');
                let newUrl;
                if (filterSlug === '*') {
                    newUrl = productArchiveBaseUrl;
                } else {
                    newUrl = `${productArchiveBaseUrl.replace(/\/$/, '')}/${filterSlug}`;
                }
                window.history.pushState({ path: newUrl, filter: filterSlug }, '', newUrl);
                updateCategoryView(filterSlug);
            });
        });
    }
    
    // --- TERMÉK MODÁL ---
    if (productModal) {
        productModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            if (!button) return;
            if (originalUrlBeforeModal === null) originalUrlBeforeModal = window.location.href;
            const slug = button.dataset.slug;
            if (slug) {
                const productArchiveBaseUrl = filterButtonGroup.dataset.baseUrl;
                const newUrl = `${productArchiveBaseUrl.replace(/\/$/, '')}/${slug}`;
                window.history.pushState({ path: newUrl }, '', newUrl);
            }
            
            const title = button.dataset.title;
            const size = button.dataset.size;
            const img = button.dataset.img;
            const description = button.dataset.description;
            const benefitsString = button.dataset.benefits;
            const ingredients = button.dataset.ingredients;
            const origin = button.dataset.origin;
            const backButton = productModal.querySelector('#modal-back-button');

            productModal.querySelector('.modal-title').textContent = title;
            productModal.querySelector('#modal-size').textContent = size;
            productModal.querySelector('#modal-img').src = img;
            productModal.querySelector('#modal-img').alt = title;
            productModal.querySelector('#modal-ingredients').innerHTML = ingredients || '';
            productModal.querySelector('#modal-description-wrapper').style.display = (description && description.trim() !== '') ? 'block' : 'none';
            productModal.querySelector('#modal-description').innerHTML = description || '';
            const benefitsList = productModal.querySelector('#modal-benefits');
            const benefitsWrapper = productModal.querySelector('#modal-benefits-wrapper');
            benefitsWrapper.style.display = 'none';
            benefitsList.innerHTML = '';
            if (benefitsString && benefitsString.trim() !== '') {
                benefitsWrapper.style.display = 'block';
                benefitsList.innerHTML = benefitsString;
            }
            backButton.style.display = (origin === 'packageModal') ? 'inline-block' : 'none';
            if (typeof feather !== 'undefined') { feather.replace(); }
        });
        
        productModal.addEventListener('hidden.bs.modal', function () {
            if (originalUrlBeforeModal) {
                window.history.replaceState({ path: originalUrlBeforeModal }, '', originalUrlBeforeModal);
                originalUrlBeforeModal = null;
            }
        });

        const backButton = productModal.querySelector('#modal-back-button');
        if (backButton) backButton.addEventListener('click', () => window.history.back());
    }
    
    // --- CSOMAG MODÁL ---
    if (packageModal) {
        packageModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            if (!button) return;
            if (originalUrlBeforeModal === null) originalUrlBeforeModal = window.location.href;
            
            const slug = button.dataset.slug;
            if (slug) {
                const langPath = window.location.pathname;
                const baseSlug = langPath.includes('/hu/') ? 'csomagok' : 'packages';
                const cleanBasePath = langPath.replace(/\/$/, '');
                const newUrl = `${window.location.origin}${cleanBasePath}/${baseSlug}/${slug}`;
                window.history.pushState({ path: newUrl }, '', newUrl);
            }

            const title = button.dataset.title || 'Package Details';
            const price = button.dataset.price || '';
            const points = button.dataset.points || '';
            const gift = button.dataset.gift || '';
            const productsDataString = button.dataset.products || '[]';
            packageModal.querySelector('.modal-title').textContent = title;
            packageModal.querySelector('#package-modal-price').textContent = price;
            packageModal.querySelector('#package-modal-points').textContent = points;
            const giftWrapper = packageModal.querySelector('#package-modal-gift-wrapper');
            const giftText = packageModal.querySelector('#package-modal-gift');
            giftWrapper.style.display = gift ? 'block' : 'none';
            if(gift) giftText.textContent = gift;
            const contentDiv = packageModal.querySelector('#package-modal-content');
            contentDiv.innerHTML = ''; 
            try {
                const products = JSON.parse(productsDataString); 
                if (products.length > 0) {
                    products.forEach(product => {
                        const productLink = document.createElement('a');
                        productLink.href = '#';
                        productLink.className = 'list-group-item list-group-item-action d-flex justify-content-between align-items-center';
                        productLink.innerHTML = `${product.title} <i data-feather="arrow-right-circle" class="text-muted"></i>`;
                        Object.keys(product).forEach(key => { productLink.dataset[key] = product[key] || ''; });
                        productLink.dataset.bsToggle = 'modal';
                        productLink.dataset.bsTarget = '#productModal';
                        productLink.dataset.origin = 'packageModal';
                        if (product.slug) { productLink.dataset.slug = product.slug; }
                        productLink.addEventListener('click', (e) => {
                            e.preventDefault();
                            bootstrap.Modal.getInstance(packageModal).hide();
                            setTimeout(() => new bootstrap.Modal(productModal).show(productLink), 200);
                        });
                        contentDiv.appendChild(productLink);
                    });
                } else {
                     contentDiv.innerHTML = '<p class="list-group-item text-muted">A csomag tartalma nem elérhető.</p>';
                }
            } catch (e) {
                console.error("Hiba a termék adatok feldolgozása közben:", e);
                contentDiv.innerHTML = '<p class="list-group-item text-danger">Hiba történt a termékek betöltésekor.</p>';
            }
            if (typeof feather !== 'undefined') { feather.replace(); }
        });
        packageModal.addEventListener('hidden.bs.modal', function() {
            if (originalUrlBeforeModal) {
                window.history.replaceState({ path: originalUrlBeforeModal }, '', originalUrlBeforeModal);
                originalUrlBeforeModal = null;
            }
        });
    }

    // --- BÖNGÉSZŐ NAVIGÁCIÓ ÉS OLDALBETÖLTÉS KEZELÉSE ---
    function handleUrlState() {
        const path = window.location.pathname;
        const pathSegments = path.replace(/\/$/, '').split('/'); 
        const lastSegment = pathSegments[pathSegments.length - 1];

        const packageRegex = /\/(csomagok|packages)\/([^\/]+)/;
        let match = path.match(packageRegex);
        if (match && match[2]) {
             const packageSlug = match[2];
            const triggerElement = document.querySelector(`[data-bs-target="#packageModal"][data-slug="${packageSlug}"]`);
            if (triggerElement && packageModal) {
                setTimeout(() => {
                    const instance = bootstrap.Modal.getInstance(packageModal);
                    if (!instance || !instance._isShown) new bootstrap.Modal(packageModal).show(triggerElement);
                }, 300);
            }
            return;
        }

        if (filterButtonGroup) {
            const categoryTrigger = filterButtonGroup.querySelector(`[data-filter=".${lastSegment}"]`);
            if (categoryTrigger) {
                const activeModal = document.querySelector('.modal.show');
                if (activeModal) bootstrap.Modal.getInstance(activeModal).hide();
                // JAVÍTÁS ITT:
                updateCategoryView(lastSegment);
                return;
            }
            
            const productTrigger = document.querySelector(`[data-bs-target="#productModal"][data-slug="${lastSegment}"]`);
            if (productTrigger) {
                 setTimeout(() => {
                    const instance = bootstrap.Modal.getInstance(productModal);
                    if (!instance || !instance._isShown) new bootstrap.Modal(productModal).show(productTrigger);
                }, 300);
                return;
            }
            
            if(path.includes('/products') || path.includes('/termekek')) {
                const activeModal = document.querySelector('.modal.show');
                if (activeModal) bootstrap.Modal.getInstance(activeModal).hide();
                // JAVÍTÁS ITT:
                updateCategoryView('*');
            }
        }
    }

    window.addEventListener('popstate', handleUrlState);
    handleUrlState();
});

// --- OLDAL BETÖLTÉS ANIMÁCIÓ (VÁLTOZATLAN) ---
window.addEventListener('load', () => document.body.classList.add('loaded'));