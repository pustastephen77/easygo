// Modern JavaScript Functions for EasyGo
(function(){
    'use strict';

    // Add page class to body for background styling
    function addPageClass() {
        const path = window.location.pathname;
        const page = path.split('/').pop().replace('.php', '').replace('.html', '') || 'index';
        document.body.classList.add('page-' + page);
    }

    // Smooth scroll animations
    function initScrollAnimations() {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe cards and sections
        document.querySelectorAll('.card, .checkout-form, .auth-form, .section-header').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });
    }

    // Parallax effect for hero sections
    function initParallax() {
        const hero = document.querySelector('.hero');
        if (!hero) return;

        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const rate = scrolled * 0.5;
            hero.style.transform = `translateY(${rate}px)`;
        });
    }

    // Enhanced form validation with real-time feedback
    function initFormValidation() {
        const forms = document.querySelectorAll('form');
        
        forms.forEach(form => {
            const inputs = form.querySelectorAll('input, textarea');
            
            inputs.forEach(input => {
                // Add focus/blur effects
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'scale(1.02)';
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'scale(1)';
                    validateField(this);
                });

                // Real-time validation for email
                if (input.type === 'email') {
                    input.addEventListener('input', function() {
                        validateEmail(this);
                    });
                }

                // Real-time validation for password
                if (input.type === 'password' && input.name === 'password') {
                    input.addEventListener('input', function() {
                        validatePassword(this);
                    });
                }
            });
        });
    }

    function validateField(field) {
        const value = field.value.trim();
        let isValid = true;
        let message = '';

        if (field.hasAttribute('required') && !value) {
            isValid = false;
            message = 'This field is required';
        }

        if (field.type === 'email' && value && !isValidEmail(value)) {
            isValid = false;
            message = 'Please enter a valid email address';
        }

        showFieldFeedback(field, isValid, message);
        return isValid;
    }

    function validateEmail(field) {
        const value = field.value.trim();
        if (!value) return;
        
        const isValid = isValidEmail(value);
        showFieldFeedback(field, isValid, isValid ? '' : 'Please enter a valid email address');
    }

    function validatePassword(field) {
        const value = field.value;
        if (!value) return;
        
        const isValid = value.length >= 6;
        showFieldFeedback(field, isValid, isValid ? '' : 'Password must be at least 6 characters');
    }

    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    function showFieldFeedback(field, isValid, message) {
        // Remove existing feedback
        const existing = field.parentElement.querySelector('.field-feedback');
        if (existing) existing.remove();

        if (message) {
            const feedback = document.createElement('span');
            feedback.className = 'field-feedback';
            feedback.textContent = message;
            feedback.style.cssText = `
                display: block;
                margin-top: 0.5rem;
                font-size: 0.85rem;
                color: ${isValid ? '#06ffa5' : '#ff006e'};
                animation: slideIn 0.3s ease;
            `;
            field.parentElement.appendChild(feedback);
        }

        field.style.borderColor = isValid ? 'var(--primary)' : 'var(--danger)';
    }

    // Button loading states
    function initButtonLoading() {
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn && !submitBtn.disabled) {
                    const originalText = submitBtn.innerHTML;
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="loading"></span> Processing...';
                    submitBtn.style.opacity = '0.7';
                    submitBtn.style.cursor = 'not-allowed';
                    
                    // Re-enable after 5 seconds as fallback
                    setTimeout(() => {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;
                        submitBtn.style.opacity = '1';
                        submitBtn.style.cursor = 'pointer';
                    }, 5000);
                }
            });
        });
    }

    // Enhanced cart count update
    function updateCartCount(){
        fetch('api/cart_count.php').then(r=>r.json()).then(j=>{
            const el = document.querySelector('.cart-count');
            if (!el) return;
            const prev = parseInt(el.textContent||'0',10);
            if (j.count !== prev) {
                el.textContent = j.count;
                el.classList.remove('pop');
                void el.offsetWidth;
                el.classList.add('pop');
                
                // Add glow effect
                el.style.boxShadow = '0 0 20px rgba(255, 0, 110, 0.8)';
                setTimeout(() => {
                    el.style.boxShadow = '';
                }, 500);
            }
        }).catch(()=>{});
    }

    // Payment method toggle with smooth animations
    function pmToggle(){
        const v = document.querySelector('input[name="payment_method"]:checked');
        const groups = {
            'credit': document.getElementById('pm-credit'),
            'paypal': document.getElementById('pm-paypal'),
            'gcash': document.getElementById('pm-gcash')
        };
        
        Object.keys(groups).forEach(k => {
            const el = groups[k];
            if (!el) return;
            
            if (v && v.value === k) {
                el.style.display = 'block';
                el.style.animation = 'slideIn 0.3s ease-out';
            } else {
                el.style.animation = 'slideOut 0.3s ease-out';
                setTimeout(() => {
                    el.style.display = 'none';
                }, 300);
            }
        });
    }

    // Add slideOut animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideOut {
            from {
                opacity: 1;
                transform: translateY(0);
            }
            to {
                opacity: 0;
                transform: translateY(-10px);
            }
        }
    `;
    document.head.appendChild(style);

    // Interactive card effects
    function initCardInteractions() {
        document.querySelectorAll('.card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-12px) scale(1.02) rotateY(2deg)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1) rotateY(0deg)';
            });
        });
    }

    // Floating particles effect (optional, can be disabled for performance)
    function createParticles() {
        const particleCount = 20;
        const particles = [];
        
        for (let i = 0; i < particleCount; i++) {
            const particle = document.createElement('div');
            particle.style.cssText = `
                position: fixed;
                width: 4px;
                height: 4px;
                background: rgba(0, 212, 255, 0.5);
                border-radius: 50%;
                pointer-events: none;
                z-index: 1;
                box-shadow: 0 0 10px rgba(0, 212, 255, 0.8);
            `;
            document.body.appendChild(particle);
            particles.push({
                el: particle,
                x: Math.random() * window.innerWidth,
                y: Math.random() * window.innerHeight,
                vx: (Math.random() - 0.5) * 0.5,
                vy: (Math.random() - 0.5) * 0.5
            });
        }

        function animateParticles() {
            particles.forEach(p => {
                p.x += p.vx;
                p.y += p.vy;
                
                if (p.x < 0 || p.x > window.innerWidth) p.vx *= -1;
                if (p.y < 0 || p.y > window.innerHeight) p.vy *= -1;
                
                p.el.style.left = p.x + 'px';
                p.el.style.top = p.y + 'px';
            });
            requestAnimationFrame(animateParticles);
        }
        
        animateParticles();
    }

    // Smooth number input animations
    function initNumberInputs() {
        document.querySelectorAll('input[type="number"]').forEach(input => {
            input.addEventListener('change', function() {
                this.style.transform = 'scale(1.1)';
                setTimeout(() => {
                    this.style.transform = 'scale(1)';
                }, 200);
            });
        });
    }

    // Keyboard navigation enhancements
    function initKeyboardNav() {
        document.addEventListener('keydown', function(e) {
            // Escape to close modals/notices
            if (e.key === 'Escape') {
                document.querySelectorAll('.notice').forEach(notice => {
                    notice.style.animation = 'slideOut 0.3s ease';
                    setTimeout(() => notice.remove(), 300);
                });
            }
        });
    }

    // Initialize everything when DOM is ready
    function init() {
        addPageClass();
        initScrollAnimations();
        initParallax();
        initFormValidation();
        initButtonLoading();
        initCardInteractions();
        initNumberInputs();
        initKeyboardNav();
        
        // Cart count polling
        setInterval(updateCartCount, 2500);
        updateCartCount();
        
        // Payment method toggle
        document.addEventListener('change', function(e){ 
            if (e.target.name === 'payment_method') pmToggle(); 
        });
        document.addEventListener('DOMContentLoaded', pmToggle);
        pmToggle();
        
        // Optional: Create particles (can be disabled for better performance)
        // createParticles();
    }

    // Run on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    // Expose some functions globally if needed
    window.EasyGo = {
        updateCartCount,
        pmToggle
    };
})();
