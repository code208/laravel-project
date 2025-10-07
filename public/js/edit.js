   // Create floating particles
        function createParticles() {
            for (let i = 0; i < 30; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 6 + 's';
                particle.style.animationDuration = (Math.random() * 3 + 3) + 's';
                document.body.appendChild(particle);
            }
        }

        createParticles();

        // Form validation
        const form = document.querySelector('form');
        const nameInput = document.querySelector('input[name="name"]');
        const emailInput = document.querySelector('input[name="email"]');
        const phoneInput = document.querySelector('input[name="phone"]');
        const submitButton = document.querySelector('button');

        // Email validation function
        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }

        // Phone validation function
        function isValidPhone(phone) {
            const phoneRegex = /^[0-9+\-\s\(\)]+$/;
            return phoneRegex.test(phone) && phone.length >= 10;
        }

        // Real-time validation
        nameInput.addEventListener('input', function() {
            if (this.value.trim().length >= 2) {
                this.classList.remove('error-border');
                this.classList.add('success-border');
            } else {
                this.classList.remove('success-border');
                this.classList.add('error-border');
            }
        });

        emailInput.addEventListener('input', function() {
            if (isValidEmail(this.value)) {
                this.classList.remove('error-border');
                this.classList.add('success-border');
            } else {
                this.classList.remove('success-border');
                this.classList.add('error-border');
            }
        });

        phoneInput.addEventListener('input', function() {
            if (isValidPhone(this.value)) {
                this.classList.remove('error-border');
                this.classList.add('success-border');
            } else {
                this.classList.remove('success-border');
                this.classList.add('error-border');
            }
        });

        // Form submission
        form.addEventListener('submit', function(e) {
            let isValid = true;
            let errorMessage = '';

            // Name validation
            if (nameInput.value.trim().length < 2) {
                nameInput.classList.add('error-border');
                isValid = false;
                errorMessage = '⚠️ WARNING: Name must be at least 2 characters long!';
            }

            // Email validation
            if (!isValidEmail(emailInput.value)) {
                emailInput.classList.add('error-border');
                isValid = false;
                errorMessage = '⚠️ WARNING: Invalid email format detected!';
            }

            // Phone validation
            if (!isValidPhone(phoneInput.value)) {
                phoneInput.classList.add('error-border');
                isValid = false;
                errorMessage = '⚠️ WARNING: Invalid phone number format!';
            }

            if (isValid) {
                // Loading state
                submitButton.classList.add('loading');
                submitButton.disabled = true;
                submitButton.textContent = 'UPDATING...';
                
                // Create screen flash effect
                const flash = document.createElement('div');
                flash.style.position = 'fixed';
                flash.style.top = '0';
                flash.style.left = '0';
                flash.style.width = '100%';
                flash.style.height = '100%';
                flash.style.background = 'rgba(255, 140, 0, 0.3)';
                flash.style.zIndex = '9999';
                flash.style.animation = 'flashEffect 0.5s ease-out';
                document.body.appendChild(flash);
                
                setTimeout(() => {
                    document.body.removeChild(flash);
                }, 500);
            } else {
                e.preventDefault();
                alert(errorMessage);
            }
        });

        // Enhanced input focus effects
        const inputs = document.querySelectorAll('input[type="text"]');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.style.borderColor = '#ff8c00';
                this.style.boxShadow = '0 0 40px rgba(255, 140, 0, 0.6)';
            });

            input.addEventListener('blur', function() {
                if (!this.classList.contains('error-border') && !this.classList.contains('success-border')) {
                    this.style.borderColor = 'rgba(255, 165, 0, 0.3)';
                    this.style.boxShadow = '0 0 20px rgba(255, 165, 0, 0.1)';
                }
            });
        });

        // Cancel button confirmation
        const cancelBtn = document.querySelector('a[href="/list"]');
        cancelBtn.addEventListener('click', function(e) {
            if (!confirm('⚠️ Are you sure you want to cancel? All changes will be lost!')) {
                e.preventDefault();
            }
        });

        // Add flash effect animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes flashEffect {
                0% { opacity: 0; }
                50% { opacity: 1; }
                100% { opacity: 0; }
            }
        `;
        document.head.appendChild(style);
