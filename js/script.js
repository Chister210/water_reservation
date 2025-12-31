// ===================================
// Modern Water Reservation System - JavaScript
// ===================================

// Global API Path Helper - Works on localhost AND other devices via IP
function getApiPath(phpFile) {
    const basePath = window.location.pathname.includes('/water_reservation/') ? '/water_reservation' : '';
    return `${basePath}/php/${phpFile}`;
}

document.addEventListener('DOMContentLoaded', () => {
    initSmoothScroll();
    initScrollAnimations();
    initParallaxEffect();
    initFormValidation();
    initCounterAnimation();
    initNavbarEffect();
    initTypingEffect();
    initCardHoverEffects();
    initLoadingAnimation();
    initFormCalculator();
    initUserMenu();
    initNotifications();
    checkLoginStatus();
});

// ===================================
// Smooth Scroll Navigation
// ===================================
function initSmoothScroll() {
    const navLinks = document.querySelectorAll('.main-nav a[href^="#"]');
    
    navLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const targetId = link.getAttribute('href');
            const targetSection = document.querySelector(targetId);
            
            if (targetSection) {
                const headerOffset = 80;
                const elementPosition = targetSection.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - headerOffset;
                
                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
                
                // Add active state
                navLinks.forEach(l => l.classList.remove('active'));
                link.classList.add('active');
            }
        });
    });
}

// ===================================
// Scroll Reveal Animations
// ===================================
function initScrollAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
                
                // Stagger animation for grid items
                if (entry.target.classList.contains('service-card') || 
                    entry.target.classList.contains('stat-card') ||
                    entry.target.classList.contains('contact-item')) {
                    const index = Array.from(entry.target.parentElement.children).indexOf(entry.target);
                    entry.target.style.animationDelay = `${index * 0.1}s`;
                }
            }
        });
    }, observerOptions);
    
    // Observe all sections and cards
    const elementsToAnimate = document.querySelectorAll('section, .service-card, .stat-card, .contact-item, .about-text, .about-stats');
    elementsToAnimate.forEach(el => observer.observe(el));
}

// ===================================
// Parallax Scroll Effect
// ===================================
function initParallaxEffect() {
    const hero = document.querySelector('.hero');
    
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const parallaxSpeed = 0.5;
        
        if (hero && scrolled <= hero.offsetHeight) {
            hero.style.transform = `translateY(${scrolled * parallaxSpeed}px)`;
            hero.style.opacity = 1 - (scrolled / hero.offsetHeight) * 0.5;
        }
    });
}

// ===================================
// Advanced Form Validation
// ===================================
function initFormValidation() {
    const form = document.querySelector('.reservation-form');
    const inputs = form.querySelectorAll('input, select, textarea');
    
    // Real-time validation
    inputs.forEach(input => {
        input.addEventListener('blur', () => validateField(input));
        input.addEventListener('input', () => {
            if (input.classList.contains('error')) {
                validateField(input);
            }
        });
    });
    
    // Form submission
    form.addEventListener('submit', (e) => {
        e.preventDefault();
        
        let isValid = true;
        inputs.forEach(input => {
            if (!validateField(input)) {
                isValid = false;
            }
        });
        
        if (isValid) {
            showSuccessMessage();
            setTimeout(() => {
                form.reset();
            }, 2000);
        } else {
            showErrorMessage();
        }
    });
}

function validateField(field) {
    const value = field.value.trim();
    let isValid = true;
    let errorMessage = '';
    
    // Remove previous error
    removeError(field);
    
    // Required field check
    if (field.hasAttribute('required') && !value) {
        isValid = false;
        errorMessage = 'This field is required';
    }
    
    // Email validation
    if (field.type === 'email' && value) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) {
            isValid = false;
            errorMessage = 'Please enter a valid email address';
        }
    }
    
    // Phone validation
    if (field.type === 'tel' && value) {
        const phoneRegex = /^09\d{9}$/;
        if (!phoneRegex.test(value.replace(/\s/g, ''))) {
            isValid = false;
            errorMessage = 'Please enter a valid phone number (09XXXXXXXXX)';
        }
    }
    
    // Date validation
    if (field.type === 'date' && value) {
        const selectedDate = new Date(value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        if (selectedDate < today) {
            isValid = false;
            errorMessage = 'Please select a future date';
        }
    }
    
    if (!isValid) {
        showError(field, errorMessage);
    } else {
        showSuccess(field);
    }
    
    return isValid;
}

function showError(field, message) {
    field.classList.add('error');
    field.classList.remove('success');
    
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.textContent = message;
    field.parentElement.appendChild(errorDiv);
    
    // Shake animation
    field.style.animation = 'shake 0.3s';
    setTimeout(() => field.style.animation = '', 300);
}

function showSuccess(field) {
    field.classList.remove('error');
    field.classList.add('success');
}

function removeError(field) {
    field.classList.remove('error');
    const errorMessage = field.parentElement.querySelector('.error-message');
    if (errorMessage) {
        errorMessage.remove();
    }
}

function showSuccessMessage() {
    const message = createNotification('✓ Reservation submitted successfully!', 'success');
    document.body.appendChild(message);
    setTimeout(() => message.remove(), 3000);
}

function showErrorMessage() {
    const message = createNotification('⚠ Please fix the errors in the form', 'error');
    document.body.appendChild(message);
    setTimeout(() => message.remove(), 3000);
}

function createNotification(text, type) {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.textContent = text;
    notification.style.cssText = `
        position: fixed;
        top: 100px;
        right: 20px;
        padding: 1rem 2rem;
        background: ${type === 'success' ? 'linear-gradient(135deg, #10B981, #059669)' : 'linear-gradient(135deg, #EF4444, #DC2626)'};
        color: white;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        z-index: 10000;
        animation: slideInRight 0.5s ease-out;
        font-weight: 600;
    `;
    return notification;
}

// ===================================
// Animated Counter for Stats
// ===================================
function initCounterAnimation() {
    const statCards = document.querySelectorAll('.stat-card h4');
    let hasAnimated = false;
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && !hasAnimated) {
                hasAnimated = true;
                statCards.forEach(stat => animateCounter(stat));
            }
        });
    }, { threshold: 0.5 });
    
    const statsSection = document.querySelector('.about-stats');
    if (statsSection) {
        observer.observe(statsSection);
    }
}

function animateCounter(element) {
    const text = element.textContent;
    const hasPlus = text.includes('+');
    const hasPercent = text.includes('%');
    const hasK = text.includes('K');
    
    let number = parseInt(text.replace(/[^\d]/g, ''));
    
    if (hasK) {
        number = number * 1000;
    }
    
    const duration = 2000;
    const increment = number / (duration / 16);
    let current = 0;
    
    const timer = setInterval(() => {
        current += increment;
        if (current >= number) {
            current = number;
            clearInterval(timer);
        }
        
        let displayValue = Math.floor(current);
        if (hasK && displayValue >= 1000) {
            displayValue = (displayValue / 1000).toFixed(0) + 'K';
        }
        if (hasPercent) {
            displayValue = displayValue + '%';
        }
        if (hasPlus) {
            displayValue = displayValue + '+';
        }
        
        element.textContent = displayValue;
    }, 16);
}

// ===================================
// Navbar Scroll Effect
// ===================================
function initNavbarEffect() {
    const header = document.querySelector('.main-header');
    let lastScroll = 0;
    
    window.addEventListener('scroll', () => {
        const currentScroll = window.pageYOffset;
        
        if (currentScroll > 100) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
        
        // Hide on scroll down, show on scroll up
        if (currentScroll > lastScroll && currentScroll > 500) {
            header.style.transform = 'translateY(-100%)';
        } else {
            header.style.transform = 'translateY(0)';
        }
        
        lastScroll = currentScroll;
    });
}

// ===================================
// Typing Effect for Hero Text
// ===================================
function initTypingEffect() {
    const heroTitle = document.querySelector('.hero h2');
    if (!heroTitle) return;
    
    const text = heroTitle.textContent;
    heroTitle.textContent = '';
    heroTitle.style.opacity = '1';
    
    let index = 0;
    const typingSpeed = 100;
    
    function type() {
        if (index < text.length) {
            heroTitle.textContent += text.charAt(index);
            index++;
            setTimeout(type, typingSpeed);
        }
    }
    
    setTimeout(type, 500);
}

// ===================================
// Card 3D Tilt Effect
// ===================================
function initCardHoverEffects() {
    const cards = document.querySelectorAll('.service-card, .stat-card');
    
    cards.forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const rotateX = (y - centerY) / 10;
            const rotateY = (centerX - x) / 10;
            
            card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.05)`;
        });
        
        card.addEventListener('mouseleave', () => {
            card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) scale(1)';
        });
    });
}

// ===================================
// Page Loading Animation
// ===================================
function initLoadingAnimation() {
    window.addEventListener('load', () => {
        document.body.classList.add('loaded');
    });
}

// ===================================
// Dynamic Price Calculator
// ===================================
function initFormCalculator() {
    const serviceSelect = document.getElementById('service');
    const quantityInput = document.getElementById('quantity');
    const totalPriceElement = document.getElementById('totalPrice');
    const priceBreakdownElement = document.getElementById('priceBreakdown');
    
    function calculatePrice() {
        const service = serviceSelect.value;
        const quantity = parseInt(quantityInput.value) || 0;
        
        let basePrice = 0;
        let deliveryFee = 0;
        let breakdown = '';
        
        switch(service) {
            case 'refill':
                basePrice = quantity * 20;
                breakdown = `${quantity} gallons × ₱20 = ₱${basePrice}`;
                break;
            case 'delivery':
                basePrice = quantity * 20;
                deliveryFee = 50;
                breakdown = `${quantity} gallons × ₱20 = ₱${basePrice} + ₱${deliveryFee} delivery fee`;
                break;
            case 'express':
                basePrice = quantity * 20;
                deliveryFee = 100;
                breakdown = `${quantity} gallons × ₱20 = ₱${basePrice} + ₱${deliveryFee} express fee`;
                break;
            case 'subscription':
                basePrice = 400;
                breakdown = `Monthly subscription plan`;
                break;
            default:
                breakdown = 'Select a service to see price';
        }
        
        const total = basePrice + deliveryFee;
        
        if (totalPriceElement && priceBreakdownElement) {
            totalPriceElement.textContent = total > 0 ? total : '0';
            priceBreakdownElement.textContent = breakdown;
        }
    }
    
    if (serviceSelect && quantityInput) {
        serviceSelect.addEventListener('change', calculatePrice);
        quantityInput.addEventListener('input', calculatePrice);
        calculatePrice(); // Initial calculation
    }
}

// ===================================
// Add CSS Animations
// ===================================
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-10px); }
        75% { transform: translateX(10px); }
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    section, .service-card, .stat-card, .contact-item {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.6s ease-out;
    }
    
    section.animate-in, .service-card.animate-in, .stat-card.animate-in, .contact-item.animate-in {
        opacity: 1;
        transform: translateY(0);
    }
    
    .form-group input.error,
    .form-group select.error,
    .form-group textarea.error {
        border-color: #EF4444 !important;
        background: #FEE2E2 !important;
    }
    
    .form-group input.success,
    .form-group select.success,
    .form-group textarea.success {
        border-color: #10B981 !important;
        background: #D1FAE5 !important;
    }
    
    .error-message {
        color: #EF4444;
        font-size: 0.875rem;
        margin-top: 0.25rem;
        animation: fadeInUp 0.3s;
    }
    
    .main-header {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .main-header.scrolled {
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    }
    
    .main-nav a.active {
        background: rgba(255, 255, 255, 0.2);
    }
    
    body.loaded {
        animation: fadeIn 0.5s ease-in;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    .service-card, .stat-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
`;
document.head.appendChild(style);

// ===================================
// User Menu Toggle
// ===================================
function initUserMenu() {
    const userMenuBtn = document.getElementById('userMenuBtn');
    const userDropdown = document.getElementById('userDropdown');
    
    if (!userMenuBtn || !userDropdown) return;
    
    userMenuBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        userDropdown.classList.toggle('show');
    });
    
    // Close dropdown when clicking outside
    document.addEventListener('click', () => {
        userDropdown.classList.remove('show');
    });
    
    // Prevent dropdown from closing when clicking inside
    userDropdown.addEventListener('click', (e) => {
        e.stopPropagation();
    });
}

// ===================================
// Notification System
// ===================================
function initNotifications() {
    const notificationBtn = document.getElementById('notificationBtn');
    
    if (!notificationBtn) return;
    
    notificationBtn.addEventListener('click', () => {
        showNotificationPanel();
    });
}

function showNotificationPanel() {
    const panel = document.createElement('div');
    panel.className = 'notification-panel';
    panel.innerHTML = `
        <div class="notification-header">
            <h3>Notifications</h3>
            <button class="close-btn" onclick="this.closest('.notification-panel').remove()">×</button>
        </div>
        <div class="notification-list">
            <div class="notification-item unread">
                <div class="notification-icon">📦</div>
                <div class="notification-content">
                    <h4>Order Confirmed</h4>
                    <p>Your reservation #RES-001234 has been confirmed</p>
                    <span class="notification-time">2 hours ago</span>
                </div>
            </div>
            <div class="notification-item unread">
                <div class="notification-icon">🚚</div>
                <div class="notification-content">
                    <h4>Delivery Update</h4>
                    <p>Your order is out for delivery</p>
                    <span class="notification-time">5 hours ago</span>
                </div>
            </div>
            <div class="notification-item">
                <div class="notification-icon">✅</div>
                <div class="notification-content">
                    <h4>Delivery Complete</h4>
                    <p>Order #RES-001232 delivered successfully</p>
                    <span class="notification-time">1 day ago</span>
                </div>
            </div>
        </div>
        <div class="notification-footer">
            <a href="pages/dashboard.html">View All Notifications</a>
        </div>
    `;
    
    panel.style.cssText = `
        position: fixed;
        top: 80px;
        right: 20px;
        width: 400px;
        max-width: calc(100vw - 40px);
        background: white;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        z-index: 10000;
        animation: slideInRight 0.3s ease-out;
        max-height: 600px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    `;
    
    document.body.appendChild(panel);
    
    // Add styles
    if (!document.getElementById('notification-styles')) {
        const notifStyle = document.createElement('style');
        notifStyle.id = 'notification-styles';
        notifStyle.textContent = `
            .notification-header {
                padding: 1.5rem;
                border-bottom: 1px solid #E2E8F0;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            
            .notification-header h3 {
                margin: 0;
                font-size: 1.25rem;
                color: var(--text-dark);
            }
            
            .close-btn {
                background: none;
                border: none;
                font-size: 2rem;
                cursor: pointer;
                color: var(--text-light);
                line-height: 1;
                padding: 0;
                width: 30px;
                height: 30px;
            }
            
            .close-btn:hover {
                color: var(--text-dark);
            }
            
            .notification-list {
                overflow-y: auto;
                max-height: 450px;
            }
            
            .notification-item {
                padding: 1rem 1.5rem;
                border-bottom: 1px solid #E2E8F0;
                display: flex;
                gap: 1rem;
                transition: background 0.2s ease;
                cursor: pointer;
            }
            
            .notification-item:hover {
                background: #F8FAFC;
            }
            
            .notification-item.unread {
                background: #EFF6FF;
            }
            
            .notification-icon {
                font-size: 2rem;
                flex-shrink: 0;
            }
            
            .notification-content {
                flex: 1;
            }
            
            .notification-content h4 {
                margin: 0 0 0.25rem 0;
                font-size: 1rem;
                color: var(--text-dark);
            }
            
            .notification-content p {
                margin: 0 0 0.5rem 0;
                font-size: 0.9rem;
                color: var(--text-light);
            }
            
            .notification-time {
                font-size: 0.8rem;
                color: var(--text-light);
            }
            
            .notification-footer {
                padding: 1rem 1.5rem;
                border-top: 1px solid #E2E8F0;
                text-align: center;
            }
            
            .notification-footer a {
                color: var(--primary-color);
                text-decoration: none;
                font-weight: 600;
            }
            
            .notification-footer a:hover {
                text-decoration: underline;
            }
        `;
        document.head.appendChild(notifStyle);
    }
}

// ===================================
// Check Login Status & Update UI
// ===================================
function checkLoginStatus() {
    // Check if user is logged in from localStorage or sessionStorage
    let isLoggedIn = localStorage.getItem('isLoggedIn') === 'true';
    let userName = localStorage.getItem('userName');
    
    // Fallback to sessionStorage if localStorage is empty
    if (!isLoggedIn) {
        isLoggedIn = sessionStorage.getItem('isLoggedIn') === 'true';
        userName = sessionStorage.getItem('userName');
        
        // If found in sessionStorage, restore to localStorage
        if (isLoggedIn) {
            localStorage.setItem('isLoggedIn', 'true');
            localStorage.setItem('userId', sessionStorage.getItem('userId'));
            localStorage.setItem('userName', sessionStorage.getItem('userName'));
            localStorage.setItem('userEmail', sessionStorage.getItem('userEmail'));
        }
    }
    
    userName = userName || 'User';
    
    console.log('Checking login status:', { isLoggedIn, userName });
    
    const authButtons = document.getElementById('authButtons');
    const userProfile = document.getElementById('userProfile');
    const userNameDisplay = document.getElementById('userName');
    
    if (!authButtons || !userProfile) {
        console.log('Auth elements not found');
        return;
    }
    
    // Update Home link behavior for logged-in users
    const homeLink = document.querySelector('.nav-home-link');
    if (homeLink) {
        if (isLoggedIn) {
            homeLink.href = 'user/dashboard.html';
            homeLink.textContent = 'My Dashboard';
        } else {
            homeLink.href = '#home';
            homeLink.textContent = 'Home';
        }
    }
    
    if (isLoggedIn) {
        console.log('User is logged in, showing profile');
        authButtons.style.display = 'none';
        userProfile.style.display = 'flex';
        if (userNameDisplay) {
            userNameDisplay.textContent = `Welcome, ${userName}`;
        }
    } else {
        console.log('User is not logged in, showing auth buttons');
        authButtons.style.display = 'flex';
        userProfile.style.display = 'none';
    }
    
    // Logout functionality
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn && !logoutBtn.hasAttribute('data-listener')) {
        logoutBtn.setAttribute('data-listener', 'true');
        logoutBtn.addEventListener('click', (e) => {
            e.preventDefault();
            console.log('Logout clicked');
            if (confirm('Are you sure you want to logout?')) {
                // Clear both localStorage and sessionStorage
                ['isLoggedIn', 'userId', 'userName', 'userEmail'].forEach(key => {
                    localStorage.removeItem(key);
                    sessionStorage.removeItem(key);
                });
                console.log('Logged out, redirecting to home');
                window.location.href = 'index.html';
            }
        });
    }
}

// ===================================
// Modal Functions
// ===================================
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('show');
        document.body.style.overflow = 'auto';
    }
}

// Initialize modal triggers
document.addEventListener('DOMContentLoaded', () => {
    const privacyLink = document.getElementById('privacyLink');
    const termsLink = document.getElementById('termsLink');
    
    if (privacyLink) {
        privacyLink.addEventListener('click', (e) => {
            e.preventDefault();
            openModal('privacyModal');
        });
    }
    
    if (termsLink) {
        termsLink.addEventListener('click', (e) => {
            e.preventDefault();
            openModal('termsModal');
        });
    }
    
    // Close modal when clicking outside
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal(modal.id);
            }
        });
    });
    
    // Close modal with Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const openModal = document.querySelector('.modal.show');
            if (openModal) {
                closeModal(openModal.id);
            }
        }
    });
});