/**
 * PROJECT: five-march-six (Инновации на пальцах)
 * ROLE: AI-Assistant Web Design
 * TECH: Native JS + Anime.js + AOS.js
 */

document.addEventListener('DOMContentLoaded', () => {
    
    // ==========================================
    // 1. ИНИЦИАЛИЗАЦИЯ БИБЛИОТЕК
    // ==========================================
    
    // AOS: Анимация появления при скролле
    AOS.init({
        duration: 1000,
        once: true,
        offset: 100,
        easing: 'ease-out-quart'
    });

    // ==========================================
    // 2. НАВИГАЦИЯ И ХЕДЕР
    // ==========================================
    
    const header = document.querySelector('#header');
    const burger = document.querySelector('.burger');
    const mobileMenu = document.querySelector('.mobile-menu');
    const mobileLinks = document.querySelectorAll('.mobile-menu__list a');

    // Эффект "стеклянного" хедера при скролле
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.classList.add('header--scrolled');
        } else {
            header.classList.remove('header--scrolled');
        }
    });

    // Логика мобильного меню
    const toggleMenu = () => {
        burger.classList.toggle('active');
        mobileMenu.classList.toggle('mobile-menu--active');
        // Блокируем скролл при открытом меню
        document.body.style.overflow = mobileMenu.classList.contains('mobile-menu--active') ? 'hidden' : 'auto';
    };

    burger.addEventListener('click', toggleMenu);

    mobileLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (mobileMenu.classList.contains('mobile-menu--active')) toggleMenu();
        });
    });

    // ==========================================
    // 3. HERO-СЕКЦИЯ (SVG + Anime.js)
    // ==========================================
    
    // Анимация "живых" путей в SVG
    anime({
        targets: '.hero__path',
        strokeDashoffset: [anime.setDashoffset, 0],
        easing: 'easeInOutSine',
        duration: 3000,
        delay: (el, i) => i * 500,
        direction: 'alternate',
        loop: true
    });

    // Пульсация центрального круга
    anime({
        targets: '.hero__circle',
        scale: [0.95, 1.05],
        opacity: [0.4, 0.8],
        easing: 'easeInOutQuad',
        duration: 4000,
        direction: 'alternate',
        loop: true
    });

    // Входная анимация заголовка
    anime({
        targets: '.hero__title',
        translateY: [30, 0],
        opacity: [0, 1],
        duration: 1500,
        easing: 'easeOutExpo',
        delay: 500
    });

    // ==========================================
    // 4. ИНТЕРАКТИВ В СЕКЦИЯХ
    // ==========================================
    
    // About: Вращение иконок при наведении
    const aboutCards = document.querySelectorAll('.about__card');
    aboutCards.forEach(card => {
        card.addEventListener('mouseenter', () => {
            anime({
                targets: card.querySelector('.card__icon-wrap'),
                rotateY: '360deg',
                duration: 800,
                easing: 'easeOutSine'
            });
        });
    });

    // Technologies: Динамическая линия таймлайна при скролле
    const techLine = document.querySelector('.tech__line');
    if (techLine) {
        window.addEventListener('scroll', () => {
            const section = document.querySelector('.tech');
            const rect = section.getBoundingClientRect();
            const windowHeight = window.innerHeight;
            
            // Расчет прогресса скролла внутри секции
            if (rect.top < windowHeight && rect.bottom > 0) {
                const progress = (windowHeight - rect.top) / (rect.height + windowHeight);
                const draw = Math.max(0, Math.min(1, progress * 1.5)); // Ускоряем заполнение
                techLine.style.height = (draw * 100) + '%';
            }
        });
    }

    // Benefits: Пульсация иконок (постоянная)
    anime({
        targets: '.benefit-card__icon i',
        scale: [1, 1.15],
        opacity: [0.8, 1],
        duration: 2000,
        direction: 'alternate',
        loop: true,
        easing: 'easeInOutSine'
    });

    // ==========================================
    // 5. ФОРМА КОНТАКТОВ (#contact)
    // ==========================================
    
    const contactForm = document.getElementById('ajax-form');
    const phoneInput = document.getElementById('phone');
    const captchaInput = document.getElementById('captcha-input');
    const captchaLabel = document.getElementById('captcha-label');
    const formMessage = document.getElementById('form-message');

    // Только цифры в поле телефона
    phoneInput.addEventListener('input', (e) => {
        e.target.value = e.target.value.replace(/[^0-9]/g, '');
    });

    // Генерация капчи
    const n1 = Math.floor(Math.random() * 9) + 1;
    const n2 = Math.floor(Math.random() * 9) + 1;
    const correctSum = n1 + n2;
    if (captchaLabel) captchaLabel.innerText = `Сколько будет ${n1} + ${n2}?`;

    // Обработка отправки
    contactForm.addEventListener('submit', (e) => {
        e.preventDefault();

        // 1. Валидация капчи
        if (parseInt(captchaInput.value) !== correctSum) {
            showMessage("Ошибка капчи! Попробуйте еще раз.", "error");
            return;
        }

        // 2. Имитация AJAX
        const submitBtn = contactForm.querySelector('button');
        const originalText = submitBtn.innerText;
        
        submitBtn.innerText = "Отправка...";
        submitBtn.disabled = true;

        setTimeout(() => {
            submitBtn.innerText = "Готово!";
            showMessage("Ваш запрос успешно отправлен! Платформа свяжется с вами.", "success");
            contactForm.reset();
            
            // Возвращаем кнопку в исходное состояние через 3 сек
            setTimeout(() => {
                submitBtn.innerText = originalText;
                submitBtn.disabled = false;
            }, 3000);
        }, 1500);
    });

    function showMessage(text, type) {
        formMessage.innerText = text;
        formMessage.className = `form__message ${type}`;
        
        anime({
            targets: formMessage,
            translateY: [-20, 0],
            opacity: [0, 1],
            duration: 600,
            easing: 'easeOutBack'
        });
    }

    // ==========================================
    // 6. COOKIE POPUP (Local Storage)
    // ==========================================
    
    const cookiePopup = document.getElementById('cookie-popup');
    const cookieAccept = document.getElementById('cookie-accept');

    if (!localStorage.getItem('five-march-six-cookies')) {
        // Показываем через 2.5 секунды после входа
        setTimeout(() => {
            anime({
                targets: cookiePopup,
                bottom: ['-120px', '25px'],
                duration: 1000,
                easing: 'easeOutElastic(1, .8)'
            });
        }, 2500);
    }

    cookieAccept.addEventListener('click', () => {
        localStorage.setItem('five-march-six-cookies', 'true');
        anime({
            targets: cookiePopup,
            bottom: '-120px',
            opacity: 0,
            duration: 500,
            easing: 'easeInSine'
        });
    });

});