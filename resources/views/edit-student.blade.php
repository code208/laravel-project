<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student - Student Management System</title>
    <link rel="stylesheet" href="/css/edit.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
      
    </style>
</head>
<body>
    <div class="update-warning">
        <i class="fas fa-edit"></i> EDIT MODE ACTIVE
    </div>
    
    <div class="container">
        <div class="edit-header">
            <div class="student-avatar">
                {{strtoupper(substr($data->name, 0, 1))}}
            </div>
            <h1>
                <i class="fas fa-user-edit"></i>
                EDIT STUDENT
            </h1>
            <p>Update student information</p>
        </div>

        <div class="form-content">
            <div class="form-info">
                <h3>
                    <i class="fas fa-info-circle"></i>
                    Update Information
                </h3>
                <p>Modify the student details below. All fields marked with an asterisk (*) are required.</p>
            </div>

            <form action="/edit-student/{{$data->id}}" method="post" id="editForm">
                @csrf
                <input type="hidden" name="_method" value="put">
                
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-user"></i>
                        Personal Information
                    </div>

                    <div class="input-group">
                        <label class="input-label required-field">Full Name</label>
                        <div class="input-wrapper">
                            <i class="fas fa-user input-icon"></i>
                            <input type="text" name="name" value="{{$data->name}}" placeholder="Enter full name" required>
                            <div class="input-focus-line"></div>
                        </div>
                        <div class="validation-message">Please enter a valid name</div>
                    </div>

                    <div class="input-group">
                        <label class="input-label required-field">Email Address</label>
                        <div class="input-wrapper">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email" name="email" value="{{$data->email}}" placeholder="Enter email address" required>
                            <div class="input-focus-line"></div>
                        </div>
                        <div class="validation-message">Please enter a valid email address</div>
                    </div>

                    <div class="input-group">
                        <label class="input-label required-field">Phone Number</label>
                        <div class="input-wrapper">
                            <i class="fas fa-phone input-icon"></i>
                            <input type="tel" name="phone" value="{{$data->phone}}" placeholder="Enter phone number" required>
                            <div class="input-focus-line"></div>
                        </div>
                        <div class="validation-message">Please enter a valid phone number</div>
                    </div>
                </div>
                
                <div class="button-group">
                    <button type="submit" class="btn">
                        <i class="fas fa-save"></i>
                        <span class="btn-text">Update Student</span>
                        <div class="loading"></div>
                    </button>
                    <a href="/list" class="btn cancel-btn">
                        <i class="fas fa-times"></i>
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="/js/edit.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('editForm');
            const submitBtn = form.querySelector('button[type="submit"]');
            const btnText = submitBtn.querySelector('.btn-text');
            const loading = submitBtn.querySelector('.loading');
            
            // Form validation
            const inputs = form.querySelectorAll('input[required]');
            inputs.forEach(input => {
                input.addEventListener('blur', validateField);
                input.addEventListener('input', clearValidation);
            });

            function validateField(e) {
                const input = e.target;
                const inputGroup = input.closest('.input-group');
                let isValid = true;

                // Remove previous states
                inputGroup.classList.remove('error', 'success');

                // Validate based on input type
                if (input.type === 'email') {
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    isValid = emailRegex.test(input.value);
                } else if (input.type === 'tel') {
                    const phoneRegex = /^[\+]?[\d\s\-\(\)]{10,}$/;
                    isValid = phoneRegex.test(input.value);
                } else {
                    isValid = input.value.trim().length >= 2;
                }

                // Apply validation state
                if (isValid) {
                    inputGroup.classList.add('success');
                } else {
                    inputGroup.classList.add('error');
                }

                return isValid;
            }

            function clearValidation(e) {
                const inputGroup = e.target.closest('.input-group');
                inputGroup.classList.remove('error', 'success');
            }

            // Form submission
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Validate all fields
                let allValid = true;
                inputs.forEach(input => {
                    if (!validateField({ target: input })) {
                        allValid = false;
                    }
                });

                if (!allValid) {
                    // Shake effect for errors
                    const errorInputs = form.querySelectorAll('.input-group.error input');
                    errorInputs.forEach(input => {
                        input.style.animation = 'shake 0.5s ease-in-out';
                        setTimeout(() => {
                            input.style.animation = '';
                        }, 500);
                    });
                    return;
                }

                // Show loading state
                submitBtn.disabled = true;
                btnText.style.display = 'none';
                loading.style.display = 'block';

                // Simulate form submission delay
                setTimeout(() => {
                    form.submit();
                }, 1000);
            });

            // Add smooth focus animations
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'scale(1.02)';
                });

                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'scale(1)';
                });
            });

            // Add ripple effect to buttons
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(btn => {
                btn.addEventListener('click', function(e) {
                    const ripple = document.createElement('span');
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;
                    
                    ripple.style.width = ripple.style.height = size + 'px';
                    ripple.style.left = x + 'px';
                    ripple.style.top = y + 'px';
                    ripple.classList.add('ripple');
                    
                    this.appendChild(ripple);
                    
                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });
        });

        // Add CSS for animations
        const style = document.createElement('style');
        style.textContent = `
            @keyframes shake {
                0%, 100% { transform: translateX(0); }
                25% { transform: translateX(-5px); }
                75% { transform: translateX(5px); }
            }
            
            .ripple {
                position: absolute;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.6);
                transform: scale(0);
                animation: ripple-animation 0.6s linear;
                pointer-events: none;
            }
            
            @keyframes ripple-animation {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>