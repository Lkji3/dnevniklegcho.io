// animations.js - Супер идеальные анимации для приложения

class SuperAnimations {
    constructor() {
        this.observer = null;
        this.init();
    }

    init() {
        // Инициализация всех анимаций
        this.initScrollAnimations();
        this.initHoverEffects();
        this.initButtonAnimations();
        this.initFormAnimations();
        this.initPageTransitions();
        this.initFloatingElements();
        this.initTextAnimations();
        this.initParallaxEffects();
        this.initLoadingAnimations();
    }

    // 1. Анимации при скролле
    initScrollAnimations() {
        this.observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    this.animateOnScroll(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        // Находим все элементы для анимации
        document.addEventListener('DOMContentLoaded', () => {
            const animatableElements = document.querySelectorAll(
                '.feature-card, .stat-card, .section, .thought-item, .achievement-item, .goal-item'
            );
            
            animatableElements.forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(30px)';
                el.style.transition = 'all 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
                this.observer.observe(el);
            });
        });
    }

    animateOnScroll(element) {
        element.style.opacity = '1';
        element.style.transform = 'translateY(0)';
        
        // Добавляем дополнительную анимацию для определенных элементов
        if (element.classList.contains('feature-card')) {
            this.animateFeatureCard(element);
        } else if (element.classList.contains('stat-card')) {
            this.animateStatCard(element);
        }
    }

    // 2. Специальные анимации для карточек фич
    animateFeatureCard(card) {
        const delay = Array.from(card.parentNode.children).indexOf(card) * 100;
        
        setTimeout(() => {
            card.style.transform = 'perspective(1000px) rotateX(0)';
            card.style.opacity = '1';
            
            // Анимация иконки если есть
            const icon = card.querySelector('i, .icon');
            if (icon) {
                icon.style.transform = 'scale(1) rotate(0deg)';
                icon.style.opacity = '1';
            }
        }, delay);
    }

    // 3. Анимации для статистических карточек
    animateStatCard(statCard) {
        const numberElement = statCard.querySelector('p');
        if (!numberElement) return;

        const finalNumber = parseInt(numberElement.textContent);
        let currentNumber = 0;
        const duration = 2000;
        const steps = 60;
        const stepValue = finalNumber / steps;
        const stepTime = duration / steps;

        numberElement.textContent = '0';

        const counter = setInterval(() => {
            currentNumber += stepValue;
            if (currentNumber >= finalNumber) {
                numberElement.textContent = this.formatNumber(finalNumber);
                clearInterval(counter);
            } else {
                numberElement.textContent = this.formatNumber(Math.floor(currentNumber));
            }
        }, stepTime);
    }

    formatNumber(num) {
        if (num >= 1000) {
            return (num / 1000).toFixed(1) + 'k';
        }
        return num.toString();
    }

    // 4. Эффекты при наведении
    initHoverEffects() {
        document.addEventListener('mouseover', (e) => {
            const target = e.target;
            
            if (target.classList.contains('nav-link')) {
                this.animateNavLink(target);
            } else if (target.classList.contains('feature-card')) {
                this.enhanceCardHover(target);
            } else if (target.classList.contains('btn-primary') || 
                       target.classList.contains('btn-secondary')) {
                this.animateButtonHover(target);
            }
        });

        document.addEventListener('mouseout', (e) => {
            const target = e.target;
            
            if (target.classList.contains('nav-link')) {
                this.resetNavLink(target);
            }
        });
    }

    animateNavLink(navLink) {
        navLink.style.transform = 'translateY(-2px) scale(1.05)';
        navLink.style.background = 'linear-gradient(135deg, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0.1) 100%)';
    }

    resetNavLink(navLink) {
        navLink.style.transform = 'translateY(0) scale(1)';
        if (!navLink.classList.contains('active')) {
            navLink.style.background = 'transparent';
        }
    }

    enhanceCardHover(card) {
        const rect = card.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        
        card.style.setProperty('--mouse-x', `${x}px`);
        card.style.setProperty('--mouse-y', `${y}px`);
        
        card.style.transform = 'perspective(1000px) rotateX(5deg) rotateY(5deg) scale(1.02)';
    }

    animateButtonHover(button) {
        button.style.transform = 'translateY(-3px) scale(1.05)';
        
        // Создаем эффект частиц
        this.createParticleEffect(button);
    }

    // 5. Эффекты частиц для кнопок
    createParticleEffect(element) {
        const rect = element.getBoundingClientRect();
        const particles = 8;
        
        for (let i = 0; i < particles; i++) {
            const particle = document.createElement('div');
            particle.style.cssText = `
                position: fixed;
                width: 4px;
                height: 4px;
                background: rgba(255,255,255,0.8);
                border-radius: 50%;
                pointer-events: none;
                z-index: 1000;
                left: ${rect.left + rect.width/2}px;
                top: ${rect.top + rect.height/2}px;
            `;
            
            document.body.appendChild(particle);
            
            const angle = (i / particles) * Math.PI * 2;
            const distance = 20 + Math.random() * 30;
            
            anime({
                targets: particle,
                translateX: Math.cos(angle) * distance,
                translateY: Math.sin(angle) * distance,
                opacity: [1, 0],
                scale: [1, 0.5],
                duration: 600,
                easing: 'easeOutCubic',
                complete: () => particle.remove()
            });
        }
    }

    // 6. Анимации форм
    initFormAnimations() {
        const formInputs = document.querySelectorAll('input, textarea, select');
        
        formInputs.forEach(input => {
            input.addEventListener('focus', (e) => {
                this.animateInputFocus(e.target);
            });
            
            input.addEventListener('blur', (e) => {
                this.animateInputBlur(e.target);
            });
            
            input.addEventListener('input', (e) => {
                this.animateInputChange(e.target);
            });
        });
    }

    animateInputFocus(input) {
        input.parentElement.style.transform = 'translateY(-2px)';
        
        // Создаем волновой эффект
        const wave = document.createElement('div');
        wave.style.cssText = `
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(76,175,80,0.1) 0%, transparent 70%);
            border-radius: inherit;
            pointer-events: none;
            z-index: 1;
        `;
        
        input.parentElement.style.position = 'relative';
        input.parentElement.appendChild(wave);
        
        anime({
            targets: wave,
            opacity: [0.5, 0],
            scale: [1, 2],
            duration: 600,
            easing: 'easeOutCubic',
            complete: () => wave.remove()
        });
    }

    animateInputBlur(input) {
        input.parentElement.style.transform = 'translateY(0)';
    }

    animateInputChange(input) {
        if (input.value.length > 0) {
            input.style.background = 'rgba(76,175,80,0.02)';
        } else {
            input.style.background = 'white';
        }
    }

    // 7. Плавные переходы между страницами
    initPageTransitions() {
        document.addEventListener('click', (e) => {
            const link = e.target.closest('a');
            if (link && link.href && !link.href.includes('#')) {
                e.preventDefault();
                this.pageTransitionOut(link.href);
            }
        });
    }

    pageTransitionOut(url) {
        const mainContent = document.querySelector('.main-content') || document.body;
        
        anime({
            targets: mainContent,
            opacity: [1, 0],
            translateY: [0, 50],
            duration: 400,
            easing: 'easeInOutCubic',
            complete: () => {
                window.location.href = url;
            }
        });
    }

    pageTransitionIn() {
        const mainContent = document.querySelector('.main-content') || document.body;
        mainContent.style.opacity = '0';
        mainContent.style.transform = 'translateY(50px)';
        
        anime({
            targets: mainContent,
            opacity: [0, 1],
            translateY: [50, 0],
            duration: 600,
            easing: 'easeOutCubic'
        });
    }

    // 8. Плавающие элементы
    initFloatingElements() {
        this.createFloatingShapes();
        
        // Анимация для карточек
        const cards = document.querySelectorAll('.feature-card, .stat-card');
        cards.forEach((card, index) => {
            this.applyFloatingAnimation(card, index);
        });
    }

    createFloatingShapes() {
        const shapes = ['circle', 'square', 'triangle'];
        const container = document.querySelector('.main-content') || document.body;
        
        shapes.forEach((shape, index) => {
            const element = document.createElement('div');
            element.className = `floating-shape floating-shape-${shape}`;
            element.style.cssText = `
                position: fixed;
                width: ${20 + Math.random() * 30}px;
                height: ${20 + Math.random() * 30}px;
                background: ${shape === 'circle' ? 'rgba(76,175,80,0.1)' : 
                           shape === 'square' ? 'rgba(139,195,74,0.1)' : 'rgba(67,160,71,0.1)'};
                border-radius: ${shape === 'circle' ? '50%' : shape === 'triangle' ? '0' : '4px'};
                pointer-events: none;
                z-index: -1;
                left: ${10 + Math.random() * 80}vw;
                top: ${10 + Math.random() * 80}vh;
            `;
            
            container.appendChild(element);
            this.animateFloatingShape(element, index);
        });
    }

    animateFloatingShape(element, delay) {
        anime({
            targets: element,
            translateY: [0, -30],
            translateX: [0, 15],
            rotate: [0, 5],
            duration: 3000 + Math.random() * 2000,
            direction: 'alternate',
            loop: true,
            easing: 'easeInOutSine',
            delay: delay * 1000
        });
    }

    applyFloatingAnimation(element, index) {
        anime({
            targets: element,
            translateY: [0, -10],
            duration: 2000,
            direction: 'alternate',
            loop: true,
            easing: 'easeInOutSine',
            delay: index * 200
        });
    }

    // 9. Анимации текста
    initTextAnimations() {
        const headings = document.querySelectorAll('h1, h2, h3');
        
        headings.forEach(heading => {
            if (heading.textContent.length > 5) {
                this.animateTextReveal(heading);
            }
        });
    }

    animateTextReveal(element) {
        const text = element.textContent;
        element.textContent = '';
        
        for (let i = 0; i < text.length; i++) {
            const span = document.createElement('span');
            span.textContent = text[i];
            span.style.opacity = '0';
            span.style.display = 'inline-block';
            element.appendChild(span);
            
            anime({
                targets: span,
                opacity: [0, 1],
                translateY: [20, 0],
                duration: 400,
                delay: i * 50,
                easing: 'easeOutCubic'
            });
        }
    }

    // 10. Параллакс эффекты
    initParallaxEffects() {
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const parallaxElements = document.querySelectorAll('.parallax');
            
            parallaxElements.forEach(element => {
                const speed = element.dataset.speed || 0.5;
                element.style.transform = `translateY(${scrolled * speed}px)`;
            });
            
            // Эффект для header
            const header = document.querySelector('header');
            if (header) {
                header.style.transform = `translateY(${scrolled * 0.3}px)`;
            }
        });
    }

    // 11. Анимации загрузки
    initLoadingAnimations() {
        // Симуляция загрузки контента
        window.addEventListener('load', () => {
            this.hideLoadingScreen();
        });
    }

    hideLoadingScreen() {
        const loader = document.querySelector('.loading-screen');
        if (loader) {
            anime({
                targets: loader,
                opacity: [1, 0],
                duration: 600,
                easing: 'easeOutCubic',
                complete: () => loader.remove()
            });
        }
        
        // Запускаем анимацию появления контента
        this.pageTransitionIn();
    }

    // 12. Специальные эффекты для определенных действий
    celebrateSuccess(message = 'Успех!') {
        this.showConfetti();
        this.showNotification(message, 'success');
    }

    showConfetti() {
        const confettiCount = 100;
        const colors = ['#4CAF50', '#8BC34A', '#CDDC39', '#FFEB3B'];
        
        for (let i = 0; i < confettiCount; i++) {
            const confetti = document.createElement('div');
            confetti.style.cssText = `
                position: fixed;
                width: 10px;
                height: 10px;
                background: ${colors[Math.floor(Math.random() * colors.length)]};
                border-radius: 50%;
                pointer-events: none;
                z-index: 10000;
                top: -10px;
                left: ${Math.random() * 100}vw;
            `;
            
            document.body.appendChild(confetti);
            
            anime({
                targets: confetti,
                translateY: [0, window.innerHeight],
                translateX: [0, (Math.random() - 0.5) * 100],
                rotate: [0, Math.random() * 360],
                opacity: [1, 0],
                duration: 2000 + Math.random() * 1000,
                easing: 'easeInOutCubic',
                complete: () => confetti.remove()
            });
        }
    }

    showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <div class="notification-content">
                <span class="notification-message">${message}</span>
                <button class="notification-close">&times;</button>
            </div>
        `;
        
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: white;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-left: 4px solid ${type === 'success' ? '#4CAF50' : type === 'error' ? '#f44336' : '#2196F3'};
            z-index: 10000;
            transform: translateX(400px);
            opacity: 0;
            max-width: 300px;
        `;
        
        document.body.appendChild(notification);
        
        // Анимация появления
        anime({
            targets: notification,
            translateX: [400, 0],
            opacity: [0, 1],
            duration: 500,
            easing: 'easeOutCubic'
        });
        
        // Закрытие по клику
        notification.querySelector('.notification-close').addEventListener('click', () => {
            anime({
                targets: notification,
                translateX: [0, 400],
                opacity: [1, 0],
                duration: 300,
                easing: 'easeInCubic',
                complete: () => notification.remove()
            });
        });
        
        // Автоматическое закрытие
        setTimeout(() => {
            if (notification.parentNode) {
                anime({
                    targets: notification,
                    translateX: [0, 400],
                    opacity: [1, 0],
                    duration: 300,
                    easing: 'easeInCubic',
                    complete: () => notification.remove()
                });
            }
        }, 5000);
    }
}

// Инициализация анимаций при загрузке страницы
document.addEventListener('DOMContentLoaded', () => {
    window.superAnimations = new SuperAnimations();
});

// Добавляем CSS для дополнительных анимаций
const animationStyles = `
    .feature-card, .stat-card, .section {
        transition: all 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94) !important;
    }
    
    .nav-link {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    }
    
    .btn-primary, .btn-secondary {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
        position: relative;
        overflow: hidden;
    }
    
    .loading-screen {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: var(--background);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }
    
    .loading-spinner {
        width: 50px;
        height: 50px;
        border: 4px solid rgba(76, 175, 80, 0.2);
        border-left: 4px solid #4CAF50;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    .parallax {
        transition: transform 0.1s ease-out;
    }
    
    .notification-close {
        background: none;
        border: none;
        font-size: 1.2rem;
        cursor: pointer;
        margin-left: 1rem;
        color: #666;
    }
    
    .floating-shape {
        opacity: 0.6;
    }
`;

// Добавляем стили в документ
const styleSheet = document.createElement('style');
styleSheet.textContent = animationStyles;
document.head.appendChild(styleSheet);