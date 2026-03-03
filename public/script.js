// Мобильное меню
const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
const categoriesMenu = document.querySelector('.categories-menu');
if (mobileMenuBtn && categoriesMenu) {
    mobileMenuBtn.addEventListener('click', () => {
        categoriesMenu.style.display = categoriesMenu.style.display === 'none' ? 'block' : 'none';
    });
    if (window.innerWidth <= 768) {
        categoriesMenu.style.display = 'none';
    }
    window.addEventListener('resize', () => {
        if (window.innerWidth > 768) {
            categoriesMenu.style.display = 'block';
        } else {
            categoriesMenu.style.display = 'none';
        }
    });
}

// Слайдер — переменные в глобальной области для initTouchEvents
let slideInterval = null;
let currentSlide = 0;
let slideCount = 0;
let sliderEl = null;
let slidesEl = [];
let dotsEl = [];

function goToSlide(slideIndex) {
    if (!sliderEl) return;
    sliderEl.style.transform = `translateX(-${slideIndex * 100}%)`;
    currentSlide = slideIndex;
    dotsEl.forEach(dot => dot.classList.remove('active'));
    if (dotsEl[currentSlide]) dotsEl[currentSlide].classList.add('active');
}

function nextSlide() {
    if (slideCount === 0) return;
    currentSlide = (currentSlide + 1) % slideCount;
    goToSlide(currentSlide);
}

function prevSlide() {
    if (slideCount === 0) return;
    currentSlide = (currentSlide - 1 + slideCount) % slideCount;
    goToSlide(currentSlide);
}

function initSlider() {
    if (window.mainSliderInitialized) return;
    const container = document.querySelector('.slider-container');
    if (!container) return;
    sliderEl = container.querySelector('.slider');
    const prevBtn = container.querySelector('.prev-btn');
    const nextBtn = container.querySelector('.next-btn');
    slidesEl = Array.from(container.querySelectorAll('.slide'));
    dotsEl = Array.from(container.querySelectorAll('.slider-dots .dot'));

    if (!sliderEl || slidesEl.length === 0 || !prevBtn || !nextBtn) return;

    currentSlide = 0;
    slideCount = slidesEl.length;
    slideInterval = setInterval(nextSlide, 5000);

    nextBtn.addEventListener('click', () => {
        clearInterval(slideInterval);
        nextSlide();
        slideInterval = setInterval(nextSlide, 5000);
    });

    prevBtn.addEventListener('click', () => {
        clearInterval(slideInterval);
        prevSlide();
        slideInterval = setInterval(nextSlide, 5000);
    });

    dotsEl.forEach(dot => {
        dot.addEventListener('click', function() {
            clearInterval(slideInterval);
            const slideIndex = parseInt(this.getAttribute('data-slide'), 10);
            goToSlide(slideIndex);
            slideInterval = setInterval(nextSlide, 5000);
        });
    });

    sliderEl.addEventListener('mouseenter', () => clearInterval(slideInterval));
    sliderEl.addEventListener('mouseleave', () => slideInterval = setInterval(nextSlide, 5000));
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initSlider);
} else {
    initSlider();
}

// Прокрутка при клике на логотип (только на главной странице)
const logo = document.querySelector('.logo');
if (logo) {
    const logoLink = logo.querySelector('a');
    if (logoLink) {
        logoLink.addEventListener('click', (e) => {
            // Проверяем, находимся ли мы на главной странице
            const currentPath = window.location.pathname;
            const isIndexPage = currentPath.endsWith('index.php') || currentPath.endsWith('/') || currentPath === '';
            
            if (isIndexPage) {
                // На главной странице - прокручиваем вверх
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }
            // На других страницах - позволяем переход по ссылке (href работает)
        });
    }
}

// Обработчик для кнопки карты
const mapButton = document.querySelector('.map-button');
if (mapButton) {
    mapButton.addEventListener('click', (e) => {
        e.preventDefault();
        window.open('https://maps.app.goo.gl/exv3nHpZcYWPLr3D6', '_blank');
    });
}

// Показать/скрыть кнопку "Наверх"
const scrollToTopBtn = document.createElement('button');
scrollToTopBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
scrollToTopBtn.className = 'scroll-to-top';
scrollToTopBtn.setAttribute('aria-label', 'Наверх');
document.body.appendChild(scrollToTopBtn);

window.addEventListener('scroll', () => {
    if (window.pageYOffset > 300) {
        scrollToTopBtn.style.display = 'block';
    } else {
        scrollToTopBtn.style.display = 'none';
    }
});

scrollToTopBtn.addEventListener('click', () => {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});

// Обработчик для кнопки адреса магазина
document.addEventListener('DOMContentLoaded', function() {
    const addressBtn = document.querySelector('.address-btn');
    if (addressBtn) {
        addressBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const shopInfoSection = document.getElementById('shop-info-section') || document.querySelector('.shop-info-section');
            if (shopInfoSection) {
                const offset = 100;
                const targetPosition = shopInfoSection.getBoundingClientRect().top + window.pageYOffset - offset;
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    }
    
    // Обработчик для ссылки адреса в секции магазина
    const addressLink = document.querySelector('.shop-address-link');
    if (addressLink) {
        addressLink.addEventListener('click', function(e) {
            e.preventDefault();
            const shopInfoSection = document.getElementById('shop-info-section');
            if (shopInfoSection) {
                const offset = 100;
                const targetPosition = shopInfoSection.getBoundingClientRect().top + window.pageYOffset - offset;
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    }
});

// Обратная связь — HTML и обработчики в footer.php

const footerLogo = document.querySelector('.nav_logo');
if (footerLogo) {
    footerLogo.style.cursor = 'pointer';
    footerLogo.addEventListener('click', (e) => {
        e.preventDefault();
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

// Корзина - адаптивная версия
const cartModal = document.createElement('div');
cartModal.className = 'cart-modal';
cartModal.innerHTML = `
    <div class="cart-content">
        <span class="close-cart">&times;</span>
        <div class="cart-header">
            <h3>Корзина</h3>
        </div>
        <div class="cart-items">
            <p class="empty-cart-message">Ваша корзина пуста</p>
        </div>
        <div class="cart-modal-total" style="display:none; padding:10px 0; font-weight:bold; border-top:1px solid #eee;">Итого: <span class="cart-modal-total-sum">0</span> BYN</div>
        <div class="cart-actions">
            <button class="continue-shopping">ПРОДОЛЖИТЬ ПОКУПКИ</button>
            <a href="cart.php" class="go-to-cart-btn" style="display:none; margin-top:10px; padding:15px; background:#333152; color:white; text-align:center; text-decoration:none; border-radius:8px; font-weight:600;">ПЕРЕЙТИ В КОРЗИНУ</a>
        </div>
    </div>
`;
document.body.appendChild(cartModal);

const cartItemsContainer = cartModal.querySelector('.cart-items');
const emptyCartMsg = cartModal.querySelector('.empty-cart-message');
const cartTotalBlock = cartModal.querySelector('.cart-modal-total');
const cartTotalSum = cartModal.querySelector('.cart-modal-total-sum');
const goToCartBtn = cartModal.querySelector('.go-to-cart-btn');

async function loadCartModalItems() {
    emptyCartMsg.style.display = 'block';
    cartTotalBlock.style.display = 'none';
    goToCartBtn.style.display = 'none';
    cartItemsContainer.querySelectorAll('.cart-modal-item').forEach(el => el.remove());

    try {
        const apiUrl = (window.MEDFORMA_API_BASE || '') + '/api/cart-items.php';
        const res = await fetch(apiUrl, { credentials: 'same-origin' });
        if (!res.ok) throw new Error('API error: ' + res.status);
        const data = await res.json();
        if (!data.items || data.items.length === 0) {
            emptyCartMsg.style.display = 'block';
            return;
        }
        emptyCartMsg.style.display = 'none';
        cartTotalBlock.style.display = 'block';
        cartTotalSum.textContent = data.total;
        goToCartBtn.style.display = 'block';

        data.items.forEach(item => {
            const div = document.createElement('div');
            div.className = 'cart-modal-item';
            const sizeHtml = item.size ? `<span class="cart-modal-item-size">Размер: <strong>${escapeHtml(item.size)}</strong></span>` : '';
            const productUrl = item.size ? `product.php?id=${item.product_id}&size=${encodeURIComponent(item.size)}` : `product.php?id=${item.product_id}`;
            div.innerHTML = `
                <div class="cart-modal-item-img">
                    <a href="${productUrl}">
                        <img src="${escapeHtml(item.image_path)}" alt="">
                    </a>
                </div>
                <div class="cart-modal-item-info">
                    <a href="${productUrl}" class="cart-modal-item-name">${escapeHtml(item.product_name)}</a>
                    ${sizeHtml}
                    <span class="cart-modal-item-price">${Math.round(item.price)} BYN × ${item.quantity}</span>
                </div>
                <div class="cart-modal-item-subtotal">${Math.round(item.subtotal)} BYN</div>
            `;
            cartItemsContainer.appendChild(div);
        });
    } catch (err) {
        emptyCartMsg.textContent = 'Ошибка загрузки корзины';
        emptyCartMsg.style.display = 'block';
    }
}

function escapeHtml(s) {
    const div = document.createElement('div');
    div.textContent = s;
    return div.innerHTML;
}

// Корзина в главном меню — переход на страницу корзины (без боковой панели)
// Ссылка <a href="cart.php"> в header уже ведёт на корзину — не перехватываем клик

// Поиск - модальное окно
const searchModal = document.createElement('div');
searchModal.className = 'search-modal';
searchModal.innerHTML = `
    <div class="search-modal-content">
        <span class="close-search">&times;</span>
        <h2 style="margin-bottom: 20px;">Поиск товаров</h2>
        <form class="search-modal-form" action="search.php" method="GET">
            <input 
                type="text" 
                name="q" 
                class="search-modal-input" 
                placeholder="Введите название товара..." 
                autofocus
            >
            <button type="submit" class="search-modal-submit">
                <i class="fas fa-search"></i> Найти
            </button>
        </form>
    </div>
`;
document.body.appendChild(searchModal);

function openSearch() {
    document.body.style.overflow = 'hidden';
    searchModal.classList.add('active');
    const input = searchModal.querySelector('.search-modal-input');
    if (input) {
        setTimeout(() => input.focus(), 100);
    }
}

function closeSearch() {
    document.body.style.overflow = '';
    searchModal.classList.remove('active');
}

// Обработчик поиска
document.addEventListener('DOMContentLoaded', () => {
    // Фокус на поле поиска в header при Ctrl+F
    const headerSearchInput = document.querySelector('.header-search-input');
    
    // Обработчик Ctrl+F / Cmd+F - фокус на поиск в header
    document.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
            e.preventDefault();
            if (headerSearchInput) {
                headerSearchInput.focus();
                headerSearchInput.select();
            }
        }
    });
    
    // Закрытие модального окна поиска
    const closeBtn = searchModal.querySelector('.close-search');
    if (closeBtn) {
        closeBtn.addEventListener('click', closeSearch);
    }
    
    // Закрытие при клике вне модального окна
    searchModal.addEventListener('click', (e) => {
        if (e.target === searchModal) {
            closeSearch();
        }
    });
    
    // Закрытие по Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && searchModal.classList.contains('active')) {
            closeSearch();
        }
    });
    
    // Enter в поле поиска - отправка формы
    if (headerSearchInput) {
        headerSearchInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                const form = headerSearchInput.closest('form');
                if (form) {
                    const query = headerSearchInput.value.trim();
                    if (query) {
                        form.submit();
                    } else {
                        // Если поле пустое, просто фокус остается
                        headerSearchInput.blur();
                    }
                }
            }
        });
        
        // Также обрабатываем отправку формы через submit
        const headerSearchForm = headerSearchInput.closest('.header-search-form');
        if (headerSearchForm) {
            headerSearchForm.addEventListener('submit', (e) => {
                const query = headerSearchInput.value.trim();
                if (!query) {
                    e.preventDefault();
                    return false;
                }
            });
        }
    }
    
});

function closeCart() {
    document.body.style.overflow = '';
    cartModal.classList.remove('active');
}

document.querySelector('.close-cart').addEventListener('click', closeCart);
document.querySelector('.continue-shopping').addEventListener('click', closeCart);
goToCartBtn.addEventListener('click', () => { closeCart(); });
// Закрытие корзины при нажатии Escape
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && cartModal.classList.contains('active')) {
        closeCart();
    }
});

// Функционал смены языка удален

// ========== ИНТЕРФЕЙСНЫЕ СОБЫТИЯ ==========

// 1. События мыши + 4. События указателя
document.addEventListener('DOMContentLoaded', function() {
    const productCards = document.querySelectorAll('.product-card, .catalog-card');
    
    productCards.forEach(card => {
        // События мыши
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.02)';
            this.style.boxShadow = '0 8px 25px rgba(0,0,0,0.15)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
            this.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
        });
        
        // События указателя (более современная альтернатива)
        card.addEventListener('pointerdown', function() {
            this.style.transform = 'translateY(-5px) scale(0.98)';
        });
        
        card.addEventListener('pointerup', function() {
            this.style.transform = 'translateY(-10px) scale(1.02)';
        });
        
        // Клик по карточке товара - только если нет ссылки внутри
        card.addEventListener('click', function(e) {
            // Если клик был по ссылке или форме, не перехватываем
            if (e.target.closest('a') || e.target.closest('form') || e.target.closest('button')) {
                return;
            }
            
            // Если есть ссылка внутри карточки, переходим по ней
            const link = this.querySelector('a.product-link');
            if (link) {
                link.click();
                return;
            }
            
            const productName = this.querySelector('.product-name, .catalog-item-name')?.textContent;
            const productPrice = this.querySelector('.product-price, .catalog-item-price')?.textContent || 'Цена не указана';
            
            if (productName) {
                showProductModal(productName, productPrice);
            }
        });
    });
});

// Модальное окно товара
function showProductModal(name, price) {
    const modal = document.createElement('div');
    modal.className = 'product-modal';
    modal.innerHTML = `
        <div class="product-modal-content">
            <span class="close-product-modal">&times;</span>
            <h3>${name}</h3>
            <p class="modal-price">${price}</p>
            <div class="modal-actions">
                <button class="add-to-cart-btn">Добавить в корзину</button>
                <button class="quick-buy-btn">Быстрый заказ</button>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    modal.style.display = 'block';
    
    // Закрытие модального окна
    modal.querySelector('.close-product-modal').addEventListener('click', () => {
        modal.remove();
    });
    
    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.remove();
        }
    });
    
    // Добавление в корзину
    modal.querySelector('.add-to-cart-btn').addEventListener('click', () => {
        addToCart(name, price);
        // Товар добавлен в корзину (без уведомления)
        modal.remove();
    });
    
    // Быстрый заказ
    modal.querySelector('.quick-buy-btn').addEventListener('click', () => {
        showQuickOrderForm(name, price);
        modal.remove();
    });
}

// 2. События клавиатуры
// Обработчик Ctrl+F перенесён в DOMContentLoaded для работы с новыми полями поиска
document.addEventListener('keydown', function(e) {
    // Esc - закрытие всех модальных окон
    if (e.key === 'Escape') {
        closeAllModals();
    }
    
    // Стрелки влево/вправо - навигация по слайдеру
    if (e.key === 'ArrowLeft') {
        prevSlide();
    }
    if (e.key === 'ArrowRight') {
        nextSlide();
    }
    
    // Клавиши 1-8 - быстрый переход к категориям
    if (e.key >= '1' && e.key <= '8') {
        const categoryIndex = parseInt(e.key) - 1;
        const categories = document.querySelectorAll('.categories-list a');
        if (categories[categoryIndex]) {
            // Переход к категории без уведомления
            categories[categoryIndex].click();
        }
    }
});

// Управление с клавиатуры для форм
function initKeyboardFormNavigation() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('keydown', function(e) {
            // Enter в текстовом поле - отправка формы
            if (e.key === 'Enter' && e.target.tagName === 'INPUT' && e.target.type !== 'textarea') {
                e.preventDefault();
                this.dispatchEvent(new Event('submit'));
            }
            
            // Tab - навигация по полям формы
            if (e.key === 'Tab') {
                const focusableElements = this.querySelectorAll('input, textarea, button, select');
                const firstElement = focusableElements[0];
                const lastElement = focusableElements[focusableElements.length - 1];
                
                if (e.shiftKey && document.activeElement === firstElement) {
                    e.preventDefault();
                    lastElement.focus();
                } else if (!e.shiftKey && document.activeElement === lastElement) {
                    e.preventDefault();
                    firstElement.focus();
                }
            }
        });
    });
}

// 3. Drag&DROP события
function initDragAndDrop() {
    const productCards = document.querySelectorAll('.product-card, .catalog-card');
    const cartBtn = document.querySelector('.icon-btn[aria-label="Корзина"]');
    
    productCards.forEach(card => {
        card.setAttribute('draggable', 'true');
        
        card.addEventListener('dragstart', function(e) {
            e.dataTransfer.setData('text/plain', JSON.stringify({
                name: this.querySelector('.product-name, .catalog-item-name').textContent,
                price: this.querySelector('.product-price, .catalog-item-price')?.textContent || '0 BYN',
                image: this.querySelector('img').src
            }));
            this.style.opacity = '0.4';
        });
        
        card.addEventListener('dragend', function() {
            this.style.opacity = '1';
        });
    });
    
    if (cartBtn) {
        cartBtn.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.style.transform = 'scale(1.2)';
            this.style.color = '#fa2a05';
        });
        
        cartBtn.addEventListener('dragleave', function() {
            this.style.transform = 'scale(1)';
            this.style.color = 'white';
        });
        
        cartBtn.addEventListener('drop', function(e) {
            e.preventDefault();
            this.style.transform = 'scale(1)';
            this.style.color = 'white';
            
            try {
                const productData = JSON.parse(e.dataTransfer.getData('text/plain'));
                addToCart(productData.name, productData.price);
                // Товар добавлен в корзину перетаскиванием (без уведомления)
            } catch (error) {
                console.error('Ошибка при обработке перетаскивания:', error);
            }
        });
    }
}

// 5. События полосы прокрутки
function initScrollEvents() {
    let lastScrollTop = 0;
    const header = document.querySelector('.header-wrapper');
    const scrollElements = document.querySelectorAll('.product-card, .catalog-card, .top-sales-title, .section-title');
    
    window.addEventListener('scroll', function() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        // Шапка всегда видна (убрана логика скрытия при скролле)
        if (header) {
            header.style.transform = 'translateY(0)';
        }
        lastScrollTop = scrollTop;
        
        // Анимация появления элементов при скролле
        scrollElements.forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            const elementVisible = 150;
            
            if (elementTop < window.innerHeight - elementVisible) {
                element.style.opacity = '1';
                element.style.transform = 'translateY(0)';
            }
        });
        
        // Параллакс для слайдера
        const slider = document.querySelector('.slider-container');
        if (slider) {
            const scrolled = window.pageYOffset;
            const parallaxSpeed = 0.5;
            slider.style.transform = `translateY(${scrolled * parallaxSpeed}px)`;
        }
        
        // Прогресс-бар скролла
        updateScrollProgress();
    });
    
    // Изначально скрываем элементы для анимации
    scrollElements.forEach(element => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(30px)';
        element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    });
}

// Прогресс-бар скролла
function updateScrollProgress() {
    let progressBar = document.querySelector('.scroll-progress');
    
    if (!progressBar) {
        progressBar = document.createElement('div');
        progressBar.className = 'scroll-progress';
        document.body.appendChild(progressBar);
    }
    
    const windowHeight = document.documentElement.scrollHeight - window.innerHeight;
    const scrolled = (window.pageYOffset / windowHeight) * 100;
    progressBar.style.width = scrolled + '%';
}

// 6. События сенсорных экранов
function initTouchEvents() {
    let startX = 0;
    let currentX = 0;
    let isSwiping = false;
    
    if (sliderEl) {
        sliderEl.addEventListener('touchstart', function(e) {
            startX = e.touches[0].clientX;
            isSwiping = true;
            clearInterval(slideInterval); // Останавливаем авто-переключение
        });
        
        sliderEl.addEventListener('touchmove', function(e) {
            if (!isSwiping) return;
            currentX = e.touches[0].clientX;
            const diff = startX - currentX;
            
            // Временное смещение слайдера при свайпе
            if (Math.abs(diff) > 10) {
                this.style.transition = 'none';
                this.style.transform = `translateX(calc(-${currentSlide * 100}% - ${diff}px))`;
            }
        });
        
        sliderEl.addEventListener('touchend', function() {
            if (!isSwiping) return;
            isSwiping = false;
            this.style.transition = 'transform 0.5s ease';
            
            const diff = startX - currentX;
            const swipeThreshold = 50;
            
            if (diff > swipeThreshold) {
                nextSlide();
            } else if (diff < -swipeThreshold) {
                prevSlide();
            } else {
                goToSlide(currentSlide);
            }
            
            // Возобновляем авто-переключение
            slideInterval = setInterval(nextSlide, 5000);
        });
    }
    
    // Долгое нажатие для быстрого просмотра
    let pressTimer;
    const productCards = document.querySelectorAll('.product-card, .catalog-card');
    
    productCards.forEach(card => {
        card.addEventListener('touchstart', function() {
            pressTimer = setTimeout(() => {
                showQuickPreview(this);
            }, 500);
        });
        
        card.addEventListener('touchend', function() {
            clearTimeout(pressTimer);
        });
        
        card.addEventListener('touchmove', function() {
            clearTimeout(pressTimer);
        });
    });
}

// Быстрый просмотр при долгом нажатии
function showQuickPreview(card) {
    const productName = card.querySelector('.product-name, .catalog-item-name').textContent;
    const productImage = card.querySelector('img').src;
    
    const preview = document.createElement('div');
    preview.className = 'quick-preview';
    preview.innerHTML = `
        <div class="preview-content">
            <img src="${productImage}" alt="${productName}">
            <h4>${productName}</h4>
            <button class="close-preview">✕</button>
        </div>
    `;
    
    document.body.appendChild(preview);
    
    preview.querySelector('.close-preview').addEventListener('click', () => {
        preview.remove();
    });
    
    preview.addEventListener('click', (e) => {
        if (e.target === preview) {
            preview.remove();
        }
    });
}

// 7. События, связанные с таймером
function initTimers() {
    // Таймер для акционных товаров
    createSaleCountdown();
    
    // Таймер для автоматического обновления данных
    setInterval(updateProductPrices, 300000); // Каждые 5 минут
    
    // Таймер для показа временных уведомлений
    // Отключено: автоматические промо-уведомления
    // setInterval(showRandomPromotion, 120000); // Каждые 2 минуты
}

// Создание таймера обратного отсчета (использует серверное время из window.MEDFORMA_PROMO)
function createSaleCountdown() {
    // Проверяем настройки из сервера
    var promo = window.MEDFORMA_PROMO;
    if (!promo || !promo.enabled || !promo.endTime) return;

    var saleSection = document.querySelector('.top-sales');
    if (!saleSection) return;

    var endDate = new Date(promo.endTime);
    if (isNaN(endDate.getTime())) return;

    // Если акция уже закончилась — не показываем таймер
    if (endDate <= new Date()) return;

    var promoText = promo.text || 'Акция заканчивается через:';

    var countdownTimer = document.createElement('div');
    countdownTimer.className = 'sale-countdown';
    countdownTimer.innerHTML =
        '<h3>\uD83D\uDD25 ' + promoText + '</h3>' +
        '<div class="countdown-timer">' +
            '<span class="hours">--</span>:<span class="minutes">--</span>:<span class="seconds">--</span>' +
        '</div>';

    saleSection.insertBefore(countdownTimer, saleSection.firstChild);

    function updateCountdown() {
        var now = new Date();
        var diff = Math.max(0, Math.floor((endDate - now) / 1000));

        if (diff <= 0) {
            clearInterval(timerInterval);
            countdownTimer.style.display = 'none';
            return;
        }

        var hh = Math.floor(diff / 3600);
        var mm = Math.floor((diff % 3600) / 60);
        var ss = diff % 60;

        countdownTimer.querySelector('.hours').textContent = String(hh).padStart(2, '0');
        countdownTimer.querySelector('.minutes').textContent = String(mm).padStart(2, '0');
        countdownTimer.querySelector('.seconds').textContent = String(ss).padStart(2, '0');
    }

    updateCountdown();
    var timerInterval = setInterval(updateCountdown, 1000);
}

// Показать случайную акцию
function showRandomPromotion() {
    const promotions = [
        "🎁 Скидка 15% на все костюмы!",
        "🚚 Бесплатная доставка при заказе от 50 BYN!",
        "⭐ Новые поступления уже в магазине!",
        "👥 Приведи друга и получи скидку 10%!"
    ];
    
    const randomPromotion = promotions[Math.floor(Math.random() * promotions.length)];
    showTemporaryNotification(randomPromotion, 5000);
}

// Временное уведомление
function showTemporaryNotification(message, duration) {
    const notification = document.createElement('div');
    notification.className = 'temporary-notification';
    notification.textContent = message;
    
    // Стили для уведомления
    notification.style.cssText = `
        position: fixed;
        top: 100px;
        right: 20px;
        background: #333152;
        color: white;
        padding: 15px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        z-index: 10000;
        transform: translateX(400px);
        transition: transform 0.3s ease;
        max-width: 300px;
    `;
    
    document.body.appendChild(notification);
    
    // Анимация появления
    setTimeout(() => {
        notification.style.transform = 'translateX(0)';
    }, 100);
    
    // Автоматическое скрытие
    setTimeout(() => {
        notification.style.transform = 'translateX(400px)';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, duration);
}

// ========== ВСПОМОГАТЕЛЬНЫЕ ФУНКЦИИ ==========

// Универсальная функция показа уведомлений
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.textContent = message;
    
    // Стили для уведомления
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'error' ? '#ff4757' : type === 'success' ? '#2ed573' : '#333152'};
        color: white;
        padding: 15px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        z-index: 10000;
        transform: translateX(400px);
        transition: transform 0.3s ease;
    `;
    
    document.body.appendChild(notification);
    
    // Анимация появления
    setTimeout(() => {
        notification.style.transform = 'translateX(0)';
    }, 100);
    
    // Автоматическое скрытие
    setTimeout(() => {
        notification.style.transform = 'translateX(400px)';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, 3000);
}

// Добавление товара в корзину
function addToCart(name, price) {
    // Здесь будет логика добавления в корзину
    console.log(`Добавлен товар: ${name}, Цена: ${price}`);
    // В реальном проекте здесь была бы логика добавления в корзину
}

// Форма быстрого заказа
function showQuickOrderForm(name, price) {
    const form = document.createElement('div');
    form.className = 'quick-order-modal';
    form.innerHTML = `
        <div class="quick-order-content">
            <span class="close-quick-order">&times;</span>
            <h3>Быстрый заказ: ${name}</h3>
            <p>Цена: ${price}</p>
            <form class="quick-order-form">
                <input type="text" placeholder="Ваше имя" required>
                <input type="tel" class="phone-input" placeholder="+375(XX)-XXX-XX-XX" required>
                <button type="submit">Заказать</button>
            </form>
        </div>
    `;
    
    document.body.appendChild(form);
    form.style.display = 'block';
    
    // Применяем маску к полю телефона в быстром заказе
    const quickOrderPhone = form.querySelector('.phone-input');
    if (quickOrderPhone) {
        applyPhoneMask(quickOrderPhone);
    }
    
    form.querySelector('.close-quick-order').addEventListener('click', () => {
        form.remove();
    });
    
    form.addEventListener('click', (e) => {
        if (e.target === form) {
            form.remove();
        }
    });
    
    form.querySelector('.quick-order-form').addEventListener('submit', (e) => {
        e.preventDefault();
        // Заказ успешно оформлен (без уведомления)
        form.remove();
    });
}

// Обновление цен товаров (заглушка)
function updateProductPrices() {
    console.log('Обновление цен товаров...');
    // В реальном проекте здесь был бы запрос к API
}

// Закрытие всех модальных окон
function closeAllModals() {
    document.querySelectorAll('.modal, .cart-modal, .product-modal, .quick-order-modal, .search-modal').forEach(modal => {
        modal.style.display = 'none';
        modal.classList.remove('active');
    });
    document.querySelectorAll('.quick-preview').forEach(preview => {
        preview.remove();
    });
}

// Инициализация всех событий при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    initDragAndDrop();
    initScrollEvents();
    initTouchEvents();
    initKeyboardFormNavigation();
    initTimers();
    
    // Добавляем CSS для новых элементов
    addDynamicStyles();
});

// Добавление динамических стилей
function addDynamicStyles() {
    const style = document.createElement('style');
    style.textContent = `
        .quick-preview {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
        }
        
        .preview-content {
            background: white;
            padding: 20px;
            border-radius: 10px;
            position: relative;
            max-width: 300px;
            text-align: center;
        }
        
        .close-preview {
            position: absolute;
            top: 10px;
            right: 10px;
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
        }
        
        .sale-countdown {
            background: linear-gradient(45deg, #fa2a05, #ff6b6b);
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .countdown-timer {
            font-size: 24px;
            font-weight: bold;
            font-family: monospace;
        }
        
        .product-modal {
            display: none;
            position: fixed;
            z-index: 1001;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
        }
        
        .product-modal-content {
            background: white;
            margin: 15% auto;
            padding: 30px;
            border-radius: 8px;
            width: 90%;
            max-width: 400px;
            position: relative;
        }
        
        .close-product-modal {
            position: absolute;
            right: 15px;
            top: 10px;
            font-size: 24px;
            cursor: pointer;
        }
        
        .modal-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        .modal-actions button {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        
        .add-to-cart-btn {
            background: #333152;
            color: white;
        }
        
        .quick-buy-btn {
            background: #fa2a05;
            color: white;
        }
        
        .scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 3px;
            background: linear-gradient(90deg, #fa2a05, #333152);
            z-index: 10000;
            transition: width 0.1s ease;
        }
        
        .quick-order-modal {
            display: none;
            position: fixed;
            z-index: 1001;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
        }
        
        .quick-order-content {
            background: white;
            margin: 15% auto;
            padding: 30px;
            border-radius: 8px;
            width: 90%;
            max-width: 400px;
            position: relative;
        }
        
        .close-quick-order {
            position: absolute;
            right: 15px;
            top: 10px;
            font-size: 24px;
            cursor: pointer;
        }
        
        .quick-order-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 20px;
        }
        
        .quick-order-form input {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        .quick-order-form button {
            background: #fa2a05;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 4px;
            cursor: pointer;
        }
    `;
    document.head.appendChild(style);
}

// Маска для телефона +375(XX)-XXX-XX-XX
function applyPhoneMask(input) {
    if (!input) return;
    
    input.addEventListener('input', function(e) {
        let value = this.value.replace(/\D/g, ''); // Убираем все нецифровые символы
        
        // Ограничиваем длину до 12 цифр (375 + 9 цифр)
        if (value.length > 12) {
            value = value.substring(0, 12);
        }
        
        // Если начинается не с 375, добавляем +375
        if (value.length > 0 && !value.startsWith('375')) {
            if (value.startsWith('80')) {
                value = '375' + value.substring(2);
            } else if (!value.startsWith('375')) {
                value = '375' + value;
            }
        }
        
        // Форматируем: +375(XX)-XXX-XX-XX
        let formatted = '+375';
        if (value.length > 3) {
            formatted += '(' + value.substring(3, 5);
            if (value.length > 5) {
                formatted += ')-' + value.substring(5, 8);
                if (value.length > 8) {
                    formatted += '-' + value.substring(8, 10);
                    if (value.length > 10) {
                        formatted += '-' + value.substring(10, 12);
                    }
                }
            } else {
                formatted += ')';
            }
        }
        
        this.value = formatted;
    });
    
    input.addEventListener('keydown', function(e) {
        // Разрешаем: backspace, delete, tab, escape, enter
        if ([8, 9, 27, 13, 46].indexOf(e.keyCode) !== -1 ||
            // Разрешаем: Ctrl+A, Ctrl+C, Ctrl+V, Ctrl+X
            (e.keyCode === 65 && e.ctrlKey === true) ||
            (e.keyCode === 67 && e.ctrlKey === true) ||
            (e.keyCode === 86 && e.ctrlKey === true) ||
            (e.keyCode === 88 && e.ctrlKey === true) ||
            // Разрешаем: home, end, left, right
            (e.keyCode >= 35 && e.keyCode <= 39)) {
            return;
        }
        // Запрещаем все, кроме цифр
        if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
            e.preventDefault();
        }
    });
    
    input.addEventListener('paste', function(e) {
        e.preventDefault();
        const paste = (e.clipboardData || window.clipboardData).getData('text');
        const numbers = paste.replace(/\D/g, '');
        if (numbers.length > 0) {
            if (!numbers.startsWith('375')) {
                if (numbers.startsWith('80')) {
                    this.value = '+375(' + numbers.substring(2, 4) + ')-' + numbers.substring(4, 7) + '-' + numbers.substring(7, 9) + '-' + numbers.substring(9, 11);
                } else {
                    this.value = '+375(' + numbers.substring(0, 2) + ')-' + numbers.substring(2, 5) + '-' + numbers.substring(5, 7) + '-' + numbers.substring(7, 9);
                }
            } else {
                this.value = '+375(' + numbers.substring(3, 5) + ')-' + numbers.substring(5, 8) + '-' + numbers.substring(8, 10) + '-' + numbers.substring(10, 12);
            }
        }
    });
}

// Применяем маску ко всем полям телефона при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    // Поле телефона в форме оформления заказа
    const checkoutPhone = document.getElementById('customer_phone');
    if (checkoutPhone) {
        applyPhoneMask(checkoutPhone);
    }
    
    // Поле телефона в форме регистрации
    const registerPhone = document.getElementById('phone');
    if (registerPhone) {
        applyPhoneMask(registerPhone);
    }
    
    // Поле телефона в профиле
    const profilePhone = document.getElementById('profile_phone');
    if (profilePhone) {
        applyPhoneMask(profilePhone);
    }
    
    // Поле телефона в быстром заказе (применяется динамически)
    // Будет применено при создании формы быстрого заказа
    
    // Инициализация обработчиков добавления в корзину с анимацией
    // Вызываем сразу, так как используем делегирование событий
    initAddToCartAnimation();
    
    // Также добавляем обработчик на кнопки для надежности
    document.addEventListener('click', function(e) {
        const button = e.target.closest('.add-to-cart-btn, .add-to-cart-btn-large');
        if (button) {
            const form = button.closest('form');
            if (form && (form.classList.contains('add-to-cart-form') || form.classList.contains('add-to-cart-form-detail'))) {
                // Предотвращаем стандартную отправку формы
                e.preventDefault();
                e.stopPropagation();
                
                // Триггерим событие submit на форме
                form.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
            }
        }
    });
});

// Функция для создания анимированного элемента товара
function createFlyingProduct(productImage, startRect, endRect) {
    const flyingProduct = document.createElement('div');
    flyingProduct.className = 'flying-product';
    
    // Начальные стили
    flyingProduct.style.position = 'fixed';
    flyingProduct.style.width = startRect.width + 'px';
    flyingProduct.style.height = startRect.height + 'px';
    flyingProduct.style.left = startRect.left + 'px';
    flyingProduct.style.top = startRect.top + 'px';
    flyingProduct.style.zIndex = '10000';
    flyingProduct.style.pointerEvents = 'none';
    flyingProduct.style.transition = 'all 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
    flyingProduct.style.opacity = '1';
    flyingProduct.style.transform = 'scale(1)';
    
    const img = document.createElement('img');
    img.src = productImage;
    img.style.width = '100%';
    img.style.height = '100%';
    img.style.objectFit = 'cover';
    img.style.borderRadius = '8px';
    img.style.boxShadow = '0 4px 12px rgba(0,0,0,0.3)';
    flyingProduct.appendChild(img);
    
    document.body.appendChild(flyingProduct);
    
    // Запускаем анимацию после небольшой задержки для правильного рендеринга
    setTimeout(() => {
        flyingProduct.style.left = (endRect.left + endRect.width / 2 - 20) + 'px';
        flyingProduct.style.top = (endRect.top + endRect.height / 2 - 20) + 'px';
        flyingProduct.style.width = '40px';
        flyingProduct.style.height = '40px';
        flyingProduct.style.opacity = '0.8';
        flyingProduct.style.transform = 'scale(0.5)';
    }, 10);
    
    // Удаляем элемент после анимации
    setTimeout(() => {
        if (flyingProduct.parentNode) {
            flyingProduct.parentNode.removeChild(flyingProduct);
        }
    }, 650);
}

// Функция для обновления счетчика корзины
function updateCartCount(count) {
    let cartCountEl = document.querySelector('.cart-count');
    const cartLink = document.querySelector('.cart-link');
    
    if (!cartLink) return;
    
    if (cartCountEl) {
        if (count > 0) {
            cartCountEl.textContent = count;
        } else {
            cartCountEl.remove();
            cartCountEl = null;
        }
    } else if (count > 0) {
        // Если счетчика нет, но есть товары, добавляем его
        const countSpan = document.createElement('span');
        countSpan.className = 'cart-count';
        countSpan.textContent = count;
        cartLink.appendChild(countSpan);
        cartCountEl = countSpan;
    }
    
    // Анимация счетчика
    if (cartCountEl && count > 0) {
        cartCountEl.style.transition = 'transform 0.2s ease';
        cartCountEl.style.transform = 'scale(1.3)';
        setTimeout(() => {
            cartCountEl.style.transform = 'scale(1)';
        }, 200);
    }
}

// Инициализация обработчиков добавления в корзину
let cartHandlerInitialized = false;

function initAddToCartAnimation() {
    // Предотвращаем множественную инициализацию
    if (cartHandlerInitialized) {
        console.log('Обработчик уже инициализирован');
        return;
    }
    
    cartHandlerInitialized = true;
    
    // Используем делегирование событий на уровне document для надежности
    document.addEventListener('submit', async function(e) {
        const form = e.target;
        
        // Проверяем, является ли форма формой добавления в корзину
        if (!form || !form.classList) return;
        
        if (!form.classList.contains('add-to-cart-form') && 
            !form.classList.contains('add-to-cart-form-detail')) {
            return; // Не наша форма, пропускаем
        }
        
        // Пропускаем формы "Купить сейчас"
        if (form.classList.contains('buy-now-form') || 
            form.classList.contains('buy-now-form-detail')) {
            return; // Это форма "Купить сейчас", пропускаем
        }
        
        // Проверяем наличие размера для товаров с размерной сеткой
        const sizeSelect = document.getElementById('product-size');
        if (sizeSelect) {
            const selectedSize = sizeSelect.value;
            if (!selectedSize || selectedSize === '') {
                e.preventDefault();
                e.stopPropagation();
                
                // Показываем сообщение об ошибке
                const sizeErrorMsg = document.querySelector('.size-error-message');
                if (sizeErrorMsg) {
                    sizeErrorMsg.style.display = 'block';
                }
                
                // Добавляем класс ошибки
                sizeSelect.classList.add('error');
                sizeSelect.focus();
                
                // Прокручиваем к полю выбора размера
                sizeSelect.scrollIntoView({ behavior: 'smooth', block: 'center' });
                
                return false;
            }
        }
        
        e.preventDefault();
        e.stopPropagation();
        
        console.log('Форма добавления в корзину отправлена через AJAX');
            
        const formData = new FormData(form);
        const productId = formData.get('product_id');
        const quantity = formData.get('quantity') || 1;
        
        // Получаем размер из select или из скрытого поля формы
        let size = formData.get('size') || '';
        if (!size && sizeSelect) {
            size = sizeSelect.value || '';
        }
        
        // Всегда добавляем размер в FormData (даже если пустой, сервер установит по умолчанию)
        // Это важно для товаров с карточек, где размер не указан явно
        formData.set('size', size || '');
        
        // Находим изображение товара
        let productImage = 'images/logo.png';
        const productCard = form.closest('.product-card, .catalog-card');
        if (productCard) {
            const img = productCard.querySelector('.product-image, .catalog-image');
            if (img) {
                productImage = img.src;
            }
        } else {
            // Для страницы товара ищем главное изображение
            const mainImage = document.querySelector('.product-main-image img');
            if (mainImage) {
                productImage = mainImage.src;
            }
        }
        
        // Получаем координаты кнопки и иконки корзины
        const button = form.querySelector('button');
        const cartLink = document.querySelector('.cart-link');
        
        if (!button) {
            console.error('Кнопка не найдена');
            return;
        }
        
        if (!cartLink) {
            console.error('Иконка корзины не найдена');
            return;
        }
        
        const buttonRect = button.getBoundingClientRect();
        const cartRect = cartLink.getBoundingClientRect();
        
        // Создаем анимацию
        createFlyingProduct(productImage, buttonRect, cartRect);
        
        // Отправляем AJAX запрос
        try {
            // Используем относительный путь к API (относительно текущей страницы)
            const apiPath = 'api/add-to-cart.php';
            
            console.log('Отправка AJAX запроса на:', apiPath);
            
            const response = await fetch(apiPath, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            });
            
            if (!response.ok) {
                const errorText = await response.text();
                console.error('Ошибка HTTP:', response.status, errorText);
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const result = await response.json();
            console.log('Ответ от сервера:', result);
            
            // Если требуется размер, перенаправляем на страницу товара
            if (!result.success && result.requires_size && result.redirect) {
                showCartNotification(result.message || 'Пожалуйста, выберите размер', 'error');
                setTimeout(() => {
                    window.location.href = result.redirect;
                }, 1500);
                return;
            }
            
            if (result.success) {
                // Обновляем счетчик корзины
                updateCartCount(result.cart_count);
                
                // Показываем уведомление
                showCartNotification('Товар добавлен в корзину');
            } else {
                showCartNotification(result.message || 'Ошибка добавления', 'error');
            }
        } catch (error) {
            console.error('Ошибка добавления в корзину:', error);
            showCartNotification('Ошибка добавления товара', 'error');
        }
    }, true); // Используем capture phase для раннего перехвата
    
    console.log('Обработчик добавления в корзину инициализирован');
}

// Функция для показа уведомления
function showCartNotification(message, type = 'success') {
    // Удаляем существующее уведомление, если есть
    const existing = document.querySelector('.cart-notification');
    if (existing) {
        existing.remove();
    }
    
    const notification = document.createElement('div');
    notification.className = `cart-notification cart-notification-${type}`;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    // Показываем уведомление
    setTimeout(() => {
        notification.classList.add('show');
    }, 10);
    
    // Скрываем и удаляем через 3 секунды
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, 3000);
}