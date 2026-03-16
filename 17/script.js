// Мобильное меню
const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
const categoriesMenu = document.querySelector('.categories-menu');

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

// Слайдер
const slider = document.querySelector('.slider');
const slides = document.querySelectorAll('.slide');
const prevBtn = document.querySelector('.prev-btn');
const nextBtn = document.querySelector('.next-btn');
const dots = document.querySelectorAll('.dot');

let currentSlide = 0;
const slideCount = slides.length;

function goToSlide(slideIndex) {
    slider.style.transform = `translateX(-${slideIndex * 100}%)`;
    currentSlide = slideIndex;
    
    // Обновляем активную точку
    dots.forEach(dot => dot.classList.remove('active'));
    dots[currentSlide].classList.add('active');
}

function nextSlide() {
    currentSlide = (currentSlide + 1) % slideCount;
    goToSlide(currentSlide);
}

function prevSlide() {
    currentSlide = (currentSlide - 1 + slideCount) % slideCount;
    goToSlide(currentSlide);
}

// Автопереключение слайдов
let slideInterval = setInterval(nextSlide, 5000);

// Обработчики событий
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

dots.forEach(dot => {
    dot.addEventListener('click', function() {
        clearInterval(slideInterval);
        const slideIndex = parseInt(this.getAttribute('data-slide'));
        goToSlide(slideIndex);
        slideInterval = setInterval(nextSlide, 5000);
    });
});

// Пауза при наведении
slider.addEventListener('mouseenter', () => {
    clearInterval(slideInterval);
});

slider.addEventListener('mouseleave', () => {
    slideInterval = setInterval(nextSlide, 5000);
});

// Прокрутка при клике на логотип
const logo = document.querySelector('.logo');
if (logo) {
    logo.addEventListener('click', (e) => {
        e.preventDefault();
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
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
const addressBtn = document.querySelector('.address-btn');
if (addressBtn) {
    addressBtn.addEventListener('click', () => {
        const shopInfoSection = document.querySelector('.shop-info-section');
        if (shopInfoSection) {
            window.scrollTo({
                top: shopInfoSection.offsetTop - 100,
                behavior: 'smooth'
            });
        }
    });
}

// Модальное окно обратной связи
const feedbackModal = document.createElement('div');
feedbackModal.className = 'feedback-modal';
feedbackModal.innerHTML = `
    <div class="feedback-content">
        <span class="close-modal">&times;</span>
        <h3>Обратная связь</h3>
        <form id="feedback-form">
            <input type="text" placeholder="Ваше имя" required>
            <input type="email" placeholder="Ваш email" required>
            <textarea placeholder="Ваше сообщение" required></textarea>
            <button type="submit">Отправить</button>
        </form>
    </div>
`;
document.body.appendChild(feedbackModal);

// Создаем значок обратной связи
const feedbackIcon = document.createElement('div');
feedbackIcon.className = 'feedback-icon';
feedbackIcon.innerHTML = `
    <i class="fas fa-comment-alt"></i>
    <span class="feedback-tooltip">Обратная связь</span>
`;
document.body.appendChild(feedbackIcon);

// Добавляем иконку Font Awesome, если еще не подключена
if (!document.querySelector('link[href*="font-awesome"]')) {
    const faLink = document.createElement('link');
    faLink.rel = 'stylesheet';
    faLink.href = 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css';
    document.head.appendChild(faLink);
}

// Открытие/закрытие модального окна
feedbackIcon.addEventListener('click', () => {
    feedbackModal.style.display = 'block';
});

document.querySelector('.close-modal').addEventListener('click', () => {
    feedbackModal.style.display = 'none';
});

window.addEventListener('click', (e) => {
    if (e.target === feedbackModal) {
        feedbackModal.style.display = 'none';
    }
});

// Обработка формы
document.getElementById('feedback-form').addEventListener('submit', (e) => {
    e.preventDefault();
    alert('Спасибо за ваше сообщение! Мы свяжемся с вами в ближайшее время.');
    feedbackModal.style.display = 'none';
    e.target.reset();
});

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
        <div class="cart-actions">
            <button class="continue-shopping">ПРОДОЛЖИТЬ ПОКУПКИ</button>
        </div>
    </div>
`;
document.body.appendChild(cartModal);

// Обработчики событий для корзины
document.querySelectorAll('.icon-btn[aria-label="Корзина"]').forEach(btn => {
    btn.addEventListener('click', (e) => {
        e.preventDefault();
        // Блокируем скролл страницы при открытой корзине
        document.body.style.overflow = 'hidden';
        cartModal.classList.add('active');
    });
});

function closeCart() {
    document.body.style.overflow = '';
    cartModal.classList.remove('active');
}

document.querySelector('.close-cart').addEventListener('click', closeCart);
document.querySelector('.continue-shopping').addEventListener('click', closeCart);
// Закрытие корзины при нажатии Escape
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && cartModal.classList.contains('active')) {
        closeCart();
    }
});

// Выбор языка
document.addEventListener('DOMContentLoaded', function() {
    const languageSelector = document.querySelector('.language-selector');
    const currentLang = document.querySelector('.language-current');
    const langDropdown = document.querySelector('.language-dropdown');
    
    if (!languageSelector || !currentLang || !langDropdown) return;
  
    // Обработчик открытия/закрытия меню
    currentLang.addEventListener('click', function(e) {
      e.stopPropagation();
      languageSelector.classList.toggle('active');
    });
  
    // Обработчик выбора языка
    langDropdown.querySelectorAll('li').forEach(item => {
      item.addEventListener('click', function() {
        // Получаем данные выбранного языка
        const flag = this.querySelector('.language-flag').textContent;
        const code = this.getAttribute('data-lang').toUpperCase();
        const name = this.querySelector('.language-name').textContent;
        
        // Обновляем отображаемый язык
        currentLang.querySelector('.language-flag').textContent = flag;
        currentLang.querySelector('.language-code').textContent = code;
        
        // Закрываем меню
        languageSelector.classList.remove('active');
        
        // Можно добавить здесь уведомление (для демонстрации)
        console.log(`Выбран язык: ${name}`);
      });
    });
  
    // Закрытие при клике вне меню
    document.addEventListener('click', function() {
      languageSelector.classList.remove('active');
    });
});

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
        
        // Клик по карточке товара
        card.addEventListener('click', function() {
            const productName = this.querySelector('.product-name, .catalog-item-name').textContent;
            const productPrice = this.querySelector('.product-price, .catalog-item-price')?.textContent || 'Цена не указана';
            
            showProductModal(productName, productPrice);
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
        showNotification(`Товар "${name}" добавлен в корзину!`);
        modal.remove();
    });
    
    // Быстрый заказ
    modal.querySelector('.quick-buy-btn').addEventListener('click', () => {
        showQuickOrderForm(name, price);
        modal.remove();
    });
}

// 2. События клавиатуры
document.addEventListener('keydown', function(e) {
    // Ctrl+F / Cmd+F - поиск
    if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
        e.preventDefault();
        const searchBtn = document.querySelector('.icon-btn[aria-label="Поиск"]');
        if (searchBtn) searchBtn.click();
    }
    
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
            showNotification(`Переход к категории: ${categories[categoryIndex].textContent}`);
            // В реальном проекте здесь был бы переход к категории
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
                price: this.querySelector('.product-price, .catalog-item-price')?.textContent || '0 грн',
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
                showNotification(`Товар "${productData.name}" добавлен в корзину перетаскиванием!`);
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
        
        // Скрытие/показ хедера при скролле
        if (scrollTop > lastScrollTop && scrollTop > 100) {
            header.style.transform = 'translateY(-100%)';
        } else {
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
    const slider = document.querySelector('.slider');
    let startX = 0;
    let currentX = 0;
    let isSwiping = false;
    
    if (slider) {
        slider.addEventListener('touchstart', function(e) {
            startX = e.touches[0].clientX;
            isSwiping = true;
            clearInterval(slideInterval); // Останавливаем авто-переключение
        });
        
        slider.addEventListener('touchmove', function(e) {
            if (!isSwiping) return;
            currentX = e.touches[0].clientX;
            const diff = startX - currentX;
            
            // Временное смещение слайдера при свайпе
            if (Math.abs(diff) > 10) {
                this.style.transition = 'none';
                this.style.transform = `translateX(calc(-${currentSlide * 100}% - ${diff}px))`;
            }
        });
        
        slider.addEventListener('touchend', function() {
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
    setInterval(showRandomPromotion, 120000); // Каждые 2 минуты
}

// Создание таймера обратного отсчета
function createSaleCountdown() {
    const saleSection = document.querySelector('.top-sales');
    if (!saleSection) return;
    
    const countdownTimer = document.createElement('div');
    countdownTimer.className = 'sale-countdown';
    countdownTimer.innerHTML = `
        <h3>🔥 Акция заканчивается через:</h3>
        <div class="countdown-timer">
            <span class="hours">24</span>:<span class="minutes">00</span>:<span class="seconds">00</span>
        </div>
    `;
    
    saleSection.insertBefore(countdownTimer, saleSection.firstChild);
    
    // Запуск таймера
    let hours = 24;
    let minutes = 0;
    let seconds = 0;
    
    const timerInterval = setInterval(() => {
        seconds--;
        
        if (seconds < 0) {
            seconds = 59;
            minutes--;
            
            if (minutes < 0) {
                minutes = 59;
                hours--;
                
                if (hours < 0) {
                    clearInterval(timerInterval);
                    countdownTimer.innerHTML = '<h3>⏰ Акция завершена!</h3>';
                    return;
                }
            }
        }
        
        countdownTimer.querySelector('.hours').textContent = hours.toString().padStart(2, '0');
        countdownTimer.querySelector('.minutes').textContent = minutes.toString().padStart(2, '0');
        countdownTimer.querySelector('.seconds').textContent = seconds.toString().padStart(2, '0');
    }, 1000);
}

// Показать случайную акцию
function showRandomPromotion() {
    const promotions = [
        "🎁 Скидка 15% на все костюмы!",
        "🚚 Бесплатная доставка при заказе от 1500 грн!",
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
                <input type="tel" placeholder="Ваш телефон" required>
                <button type="submit">Заказать</button>
            </form>
        </div>
    `;
    
    document.body.appendChild(form);
    form.style.display = 'block';
    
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
        showNotification('Заказ успешно оформлен! Мы свяжемся с вами в ближайшее время.', 'success');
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
    document.querySelectorAll('.modal, .feedback-modal, .cart-modal, .product-modal, .quick-order-modal').forEach(modal => {
        modal.style.display = 'none';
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