// ===================================
// Authentication JavaScript
// ===================================

document.addEventListener('DOMContentLoaded', () => {
    initLoginForm();
    initSignupForm();
    initForgotPasswordFlow();
    initPasswordToggle();
    initPasswordStrength();
    initSocialLogin();
});

// ===================================
// Login Form
// ===================================
function initLoginForm() {
    const loginForm = document.getElementById('loginForm');
    if (!loginForm) return;
    
    loginForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const email = document.getElementById('loginEmail').value.trim();
        const password = document.getElementById('loginPassword').value;
        
        if (!validateEmail(email)) {
            showFieldError('loginEmail', 'Please enter a valid email address');
            return;
        }
        
        if (!password) {
            showFieldError('loginPassword', 'Password is required');
            return;
        }
        
        // Show loading state
        const submitBtn = loginForm.querySelector('button[type="submit"]');
        submitBtn.classList.add('loading');
        
        try {
            // Call PHP API - Use absolute path from web root
            const basePath = window.location.pathname.includes('/water_reservation/') ? '/water_reservation' : '';
            const response = await fetch(`${basePath}/php/login.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ email, password })
            });
            
            const data = await response.json();
            
            submitBtn.classList.remove('loading');
            
            if (data.success) {
                showNotification('Login successful! Redirecting...', 'success');
                
                // Store user data in both localStorage and sessionStorage
                const userData = {
                    isLoggedIn: 'true',
                    userId: String(data.user.id),
                    userName: String(data.user.name || data.user.full_name),
                    userEmail: String(data.user.email)
                };
                
                // Set in localStorage
                Object.keys(userData).forEach(key => {
                    localStorage.setItem(key, userData[key]);
                    sessionStorage.setItem(key, userData[key]);
                });
                
                // Debug log
                console.log('Login data saved to localStorage and sessionStorage');
                
                setTimeout(() => {
                    window.location.href = '../user/dashboard.html';
                }, 1500);
            } else {
                showNotification(data.message || 'Login failed', 'error');
            }
        } catch (error) {
            submitBtn.classList.remove('loading');
            showNotification('Connection error. Please try again.', 'error');
            console.error('Login error:', error);
        }
    });
    
    // Real-time validation
    const inputs = loginForm.querySelectorAll('input');
    inputs.forEach(input => {
        input.addEventListener('blur', () => validateLoginField(input));
        input.addEventListener('input', () => clearFieldError(input));
    });
}

function validateLoginField(field) {
    const value = field.value.trim();
    
    if (field.id === 'loginEmail') {
        if (!value) {
            showFieldError(field.id, 'Email is required');
            return false;
        }
        if (!validateEmail(value)) {
            showFieldError(field.id, 'Please enter a valid email address');
            return false;
        }
    }
    
    if (field.id === 'loginPassword') {
        if (!value) {
            showFieldError(field.id, 'Password is required');
            return false;
        }
    }
    
    clearFieldError(field);
    return true;
}

// ===================================
// Signup Form
// ===================================
function initSignupForm() {
    const signupForm = document.getElementById('signupForm');
    if (!signupForm) return;
    
    signupForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const firstName = document.getElementById('firstName').value.trim();
        const lastName = document.getElementById('lastName').value.trim();
        const email = document.getElementById('signupEmail').value.trim();
        const phone = document.getElementById('signupPhone').value.trim();
        const password = document.getElementById('signupPassword').value;
        const confirmPassword = document.getElementById('confirmPassword').value;
        const agreeTerms = document.getElementById('agreeTerms').checked;
        
        let isValid = true;
        
        // Validate all fields
        if (!firstName) {
            showFieldError('firstName', 'First name is required');
            isValid = false;
        }
        
        if (!lastName) {
            showFieldError('lastName', 'Last name is required');
            isValid = false;
        }
        
        if (!validateEmail(email)) {
            showFieldError('signupEmail', 'Please enter a valid email address');
            isValid = false;
        }
        
        if (!validatePhone(phone)) {
            showFieldError('signupPhone', 'Please enter a valid phone number (09XXXXXXXXX)');
            isValid = false;
        }
        
        if (password.length < 8) {
            showFieldError('signupPassword', 'Password must be at least 8 characters');
            isValid = false;
        }
        
        if (password !== confirmPassword) {
            showFieldError('confirmPassword', 'Passwords do not match');
            isValid = false;
        }
        
        if (!agreeTerms) {
            showNotification('Please agree to the Terms & Conditions', 'error');
            isValid = false;
        }
        
        if (!isValid) return;
        
        // Show loading state
        const submitBtn = signupForm.querySelector('button[type="submit"]');
        submitBtn.classList.add('loading');
        
        try {
            // Call PHP API - Use absolute path from web root
            const basePath = window.location.pathname.includes('/water_reservation/') ? '/water_reservation' : '';
            const fullName = `${firstName} ${lastName}`;
            const response = await fetch(`${basePath}/php/signup.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    fullName,
                    email,
                    phone,
                    password
                })
            });
            
            const data = await response.json();
            
            submitBtn.classList.remove('loading');
            
            if (data.success) {
                // Show success popup
                showSuccessPopup(
                    '🎉 Account Created Successfully!',
                    `Welcome ${firstName}! Your account has been created. You can now login with your credentials.`,
                    () => {
                        window.location.href = 'login.html';
                    }
                );
            } else {
                showNotification(data.message || 'Signup failed', 'error');
            }
        } catch (error) {
            submitBtn.classList.remove('loading');
            showNotification('Connection error. Please try again.', 'error');
            console.error('Signup error:', error);
        }
    });
    
    // Real-time validation
    const inputs = signupForm.querySelectorAll('input, textarea');
    inputs.forEach(input => {
        input.addEventListener('input', () => clearFieldError(input));
    });
}

// ===================================
// Forgot Password Flow
// ===================================
function initForgotPasswordFlow() {
    const forgotForm = document.getElementById('forgotPasswordForm');
    const verifyForm = document.getElementById('verifyCodeForm');
    const newPasswordForm = document.getElementById('newPasswordForm');
    
    // Step 1: Send Reset Code
    if (forgotForm) {
        forgotForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const email = document.getElementById('resetEmail').value.trim();
            
            if (!validateEmail(email)) {
                showFieldError('resetEmail', 'Please enter a valid email address');
                return;
            }
            
            const submitBtn = forgotForm.querySelector('button[type="submit"]');
            submitBtn.classList.add('loading');
            
            await simulateAPICall(2000);
            
            submitBtn.classList.remove('loading');
            document.getElementById('emailDisplay').textContent = email;
            showStep('step2');
            startCountdown();
        });
    }
    
    // Step 2: Verify Code
    if (verifyForm) {
        const codeInputs = verifyForm.querySelectorAll('.code-input');
        
        // Auto-focus next input
        codeInputs.forEach((input, index) => {
            input.addEventListener('input', (e) => {
                if (e.target.value && index < codeInputs.length - 1) {
                    codeInputs[index + 1].focus();
                }
            });
            
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !e.target.value && index > 0) {
                    codeInputs[index - 1].focus();
                }
            });
        });
        
        verifyForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const code = Array.from(codeInputs).map(input => input.value).join('');
            
            if (code.length !== 6) {
                verifyForm.querySelector('.error-message').textContent = 'Please enter the complete 6-digit code';
                return;
            }
            
            const submitBtn = verifyForm.querySelector('button[type="submit"]');
            submitBtn.classList.add('loading');
            
            await simulateAPICall(1500);
            
            submitBtn.classList.remove('loading');
            showStep('step3');
        });
        
        // Resend button
        const resendBtn = document.getElementById('resendBtn');
        if (resendBtn) {
            resendBtn.addEventListener('click', async () => {
                resendBtn.disabled = true;
                await simulateAPICall(1000);
                showNotification('Verification code resent!', 'success');
                startCountdown();
            });
        }
        
        // Back to email
        const backBtn = document.getElementById('backToEmailBtn');
        if (backBtn) {
            backBtn.addEventListener('click', (e) => {
                e.preventDefault();
                showStep('step1');
            });
        }
    }
    
    // Step 3: New Password
    if (newPasswordForm) {
        newPasswordForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const password = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmNewPassword').value;
            
            if (password.length < 8) {
                showFieldError('newPassword', 'Password must be at least 8 characters');
                return;
            }
            
            if (password !== confirmPassword) {
                showFieldError('confirmNewPassword', 'Passwords do not match');
                return;
            }
            
            const submitBtn = newPasswordForm.querySelector('button[type="submit"]');
            submitBtn.classList.add('loading');
            
            await simulateAPICall(2000);
            
            submitBtn.classList.remove('loading');
            showStep('step4');
        });
    }
}

function showStep(stepId) {
    document.querySelectorAll('.auth-step').forEach(step => {
        step.classList.remove('active');
    });
    document.getElementById(stepId).classList.add('active');
}

function startCountdown() {
    const countdownEl = document.getElementById('countdown');
    const resendBtn = document.getElementById('resendBtn');
    const countdownText = document.querySelector('.countdown');
    
    if (!countdownEl || !resendBtn) return;
    
    let seconds = 60;
    resendBtn.disabled = true;
    countdownText.style.display = 'block';
    
    const interval = setInterval(() => {
        seconds--;
        countdownEl.textContent = seconds;
        
        if (seconds <= 0) {
            clearInterval(interval);
            resendBtn.disabled = false;
            countdownText.style.display = 'none';
        }
    }, 1000);
}

// ===================================
// Password Toggle Visibility
// ===================================
function initPasswordToggle() {
    const toggleButtons = document.querySelectorAll('.toggle-password');
    
    toggleButtons.forEach(button => {
        button.addEventListener('click', () => {
            const input = button.previousElementSibling;
            const type = input.type === 'password' ? 'text' : 'password';
            input.type = type;
            
            // Toggle icon (for demonstration)
            button.querySelector('.eye-icon').textContent = type === 'password' ? '👁️' : '🙈';
        });
    });
}

// ===================================
// Password Strength Indicator
// ===================================
function initPasswordStrength() {
    const passwordInputs = document.querySelectorAll('#signupPassword, #newPassword');
    
    passwordInputs.forEach(input => {
        input.addEventListener('input', () => {
            const password = input.value;
            const strengthIndicator = input.closest('.form-group').querySelector('.strength-fill');
            const strengthText = input.closest('.form-group').querySelector('.strength-text');
            
            if (!strengthIndicator) return;
            
            const strength = calculatePasswordStrength(password);
            
            strengthIndicator.className = 'strength-fill';
            
            if (password.length === 0) {
                strengthIndicator.style.width = '0%';
                strengthText.textContent = 'Password Strength';
            } else if (strength < 40) {
                strengthIndicator.classList.add('weak');
                strengthText.textContent = 'Weak Password';
                strengthText.style.color = '#EF4444';
            } else if (strength < 70) {
                strengthIndicator.classList.add('medium');
                strengthText.textContent = 'Medium Password';
                strengthText.style.color = '#F59E0B';
            } else {
                strengthIndicator.classList.add('strong');
                strengthText.textContent = 'Strong Password';
                strengthText.style.color = '#10B981';
            }
        });
    });
}

function calculatePasswordStrength(password) {
    let strength = 0;
    
    if (password.length >= 8) strength += 25;
    if (password.length >= 12) strength += 15;
    if (/[a-z]/.test(password)) strength += 15;
    if (/[A-Z]/.test(password)) strength += 15;
    if (/[0-9]/.test(password)) strength += 15;
    if (/[^a-zA-Z0-9]/.test(password)) strength += 15;
    
    return strength;
}

// ===================================
// Social Login
// ===================================
function initSocialLogin() {
    const googleBtn = document.querySelector('.btn-google');
    const facebookBtn = document.querySelector('.btn-facebook');
    
    if (googleBtn) {
        googleBtn.addEventListener('click', async (e) => {
            e.preventDefault();
            googleBtn.classList.add('loading');
            
            await simulateAPICall(1500);
            
            googleBtn.classList.remove('loading');
            showNotification('Google authentication coming soon!', 'info');
        });
    }
    
    if (facebookBtn) {
        facebookBtn.addEventListener('click', async (e) => {
            e.preventDefault();
            facebookBtn.classList.add('loading');
            
            await simulateAPICall(1500);
            
            facebookBtn.classList.remove('loading');
            showNotification('Facebook authentication coming soon!', 'info');
        });
    }
}

// ===================================
// Validation Helpers
// ===================================
function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function validatePhone(phone) {
    const phoneRegex = /^09\d{9}$/;
    return phoneRegex.test(phone.replace(/\s/g, ''));
}

function showFieldError(fieldId, message) {
    const field = document.getElementById(fieldId);
    if (!field) return;
    
    field.classList.add('error');
    field.classList.remove('success');
    
    const errorMsg = field.closest('.form-group').querySelector('.error-message');
    if (errorMsg) {
        errorMsg.textContent = message;
    }
    
    // Shake animation
    field.style.animation = 'shake 0.3s';
    setTimeout(() => field.style.animation = '', 300);
}

function clearFieldError(field) {
    if (typeof field === 'string') {
        field = document.getElementById(field);
    }
    if (!field) return;
    
    field.classList.remove('error');
    
    const errorMsg = field.closest('.form-group').querySelector('.error-message');
    if (errorMsg) {
        errorMsg.textContent = '';
    }
}

function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.textContent = message;
    const bgColor = type === 'success' ? 'linear-gradient(135deg, #10B981, #059669)' : 
                     type === 'info' ? 'linear-gradient(135deg, #3B82F6, #2563EB)' :
                     'linear-gradient(135deg, #EF4444, #DC2626)';
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 1.5rem;
        background: ${bgColor};
        color: white;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        z-index: 10000;
        animation: slideInRight 0.5s ease-out;
        font-weight: 600;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.5s ease-out';
        setTimeout(() => notification.remove(), 500);
    }, 3000);
}

function showSuccessPopup(title, message, onConfirm) {
    // Create modal overlay
    const overlay = document.createElement('div');
    overlay.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(8px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10001;
        animation: fadeIn 0.3s ease-out;
    `;
    
    // Create modal
    const modal = document.createElement('div');
    modal.style.cssText = `
        background: white;
        padding: 2.5rem;
        border-radius: 24px;
        max-width: 450px;
        width: 90%;
        text-align: center;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
        animation: slideInUp 0.4s ease-out;
        position: relative;
    `;
    
    modal.innerHTML = `
        <div style="
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, #10B981, #059669);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            animation: bounceIn 0.6s ease-out;
        ">✓</div>
        <h2 style="
            font-size: 1.75rem;
            color: #1F2937;
            margin-bottom: 1rem;
            font-weight: 700;
        ">${title}</h2>
        <p style="
            color: #6B7280;
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 2rem;
        ">${message}</p>
        <button id="successOkBtn" style="
            width: 100%;
            padding: 1rem 2rem;
            background: linear-gradient(135deg, #3B82F6, #1D4ED8);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: inherit;
        ">Continue to Login</button>
    `;
    
    overlay.appendChild(modal);
    document.body.appendChild(overlay);
    
    // Button hover effect
    const okBtn = modal.querySelector('#successOkBtn');
    okBtn.addEventListener('mouseenter', () => {
        okBtn.style.transform = 'translateY(-2px)';
        okBtn.style.boxShadow = '0 10px 30px rgba(59, 130, 246, 0.4)';
    });
    okBtn.addEventListener('mouseleave', () => {
        okBtn.style.transform = 'translateY(0)';
        okBtn.style.boxShadow = 'none';
    });
    
    // Handle confirm
    okBtn.addEventListener('click', () => {
        overlay.style.animation = 'fadeOut 0.3s ease-out';
        setTimeout(() => {
            overlay.remove();
            if (onConfirm) onConfirm();
        }, 300);
    });
}

// ===================================
// Utility Functions
// ===================================
function simulateAPICall(duration) {
    return new Promise(resolve => setTimeout(resolve, duration));
}

// Add animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    
    @keyframes slideOutRight {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
    
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-10px); }
        75% { transform: translateX(10px); }
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    @keyframes fadeOut {
        from { opacity: 1; }
        to { opacity: 0; }
    }
    
    @keyframes bounceIn {
        0% { transform: scale(0); opacity: 0; }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); opacity: 1; }
    }
`;
document.head.appendChild(style);