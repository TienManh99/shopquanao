// AUTHENTICATION & ACCOUNT MANAGEMENT SCRIPT
// Include this script in all pages to sync login state

(function() {
    // Get elements
    const loginModal = document.getElementById('loginModal');
    const registerModal = document.getElementById('registerModal');
    const loginLinkHeader = document.getElementById('loginLink');
    const accountBtn = document.getElementById('accountBtn');
    const accountPanel = document.getElementById('accountPanel');
    const accName = document.getElementById('accName');
    const accEmail = document.getElementById('accEmail');
    const accPhone = document.getElementById('accPhone');
    const accLogout = document.getElementById('accLogout');
    const accAdminLink = document.getElementById('accAdminLink');

    if (!loginModal || !registerModal || !loginLinkHeader || !accountBtn || !accountPanel) {
        console.warn('Some auth elements are missing');
        return;
    }

    // Modal functions
    function openLoginModal() {
        if (loginModal) {
            loginModal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            if (registerModal) registerModal.style.display = 'none';
        }
    }

    function closeModal() {
        if (loginModal) {
            loginModal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    }

    function switchToRegisterModal() {
        if (loginModal) loginModal.style.display = 'none';
        if (registerModal) {
            registerModal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
    }

    function closeRegisterModal() {
        if (registerModal) {
            registerModal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    }

    function switchToLoginModal() {
        if (registerModal) registerModal.style.display = 'none';
        openLoginModal();
    }

    function togglePassword() {
        const passwordField = document.getElementById('password');
        const toggleIcon = document.querySelector('.password-toggle');
        if (passwordField && toggleIcon) {
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.textContent = '🔒';
            } else {
                passwordField.type = 'password';
                toggleIcon.textContent = '👁️';
            }
        }
    }

    function toggleRegisterPassword() {
        const passwordField = document.getElementById('register_password');
        const toggleIcon = document.querySelector('#registerModal .password-toggle');
        if (passwordField && toggleIcon) {
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.textContent = '🔒';
            } else {
                passwordField.type = 'password';
                toggleIcon.textContent = '👁️';
            }
        }
    }

    // Update UI after login
    function updateUI(isLoggedIn, user = null) {
        if (isLoggedIn && user) {
            if (loginLinkHeader) loginLinkHeader.style.display = 'none';
            if (accountBtn) accountBtn.style.display = 'inline-block';
            if (accName) accName.textContent = user.full_name || '';
            if (accEmail) accEmail.textContent = user.email || '';
            if (accPhone) accPhone.textContent = user.phone_number || '';
            if (user.role === 'admin' && accAdminLink) {
                accAdminLink.style.display = 'block';
            } else if (accAdminLink) {
                accAdminLink.style.display = 'none';
            }
            localStorage.setItem('isLoggedIn', 'true');
            localStorage.setItem('userData', JSON.stringify(user));
        } else {
            if (loginLinkHeader) loginLinkHeader.style.display = 'inline-block';
            if (accountBtn) accountBtn.style.display = 'none';
            if (accountPanel) accountPanel.style.display = 'none';
            if (accAdminLink) accAdminLink.style.display = 'none';
            localStorage.removeItem('isLoggedIn');
            localStorage.removeItem('userData');
        }
    }

    // Check session on page load
    async function checkSession() {
        try {
            const response = await fetch('check_session.php');
            const result = await response.json();
            
            if (result.success && result.user) {
                updateUI(true, result.user);
            } else {
                const savedLogin = localStorage.getItem('isLoggedIn');
                const savedUser = localStorage.getItem('userData');
                if (savedLogin === 'true' && savedUser) {
                    try {
                        const user = JSON.parse(savedUser);
                        updateUI(true, user);
                    } catch (e) {
                        updateUI(false);
                    }
                } else {
                    updateUI(false);
                }
            }
        } catch (error) {
            console.error('Lỗi kiểm tra session:', error);
            const savedLogin = localStorage.getItem('isLoggedIn');
            const savedUser = localStorage.getItem('userData');
            if (savedLogin === 'true' && savedUser) {
                try {
                    const user = JSON.parse(savedUser);
                    updateUI(true, user);
                } catch (e) {
                    updateUI(false);
                }
            }
        }
    }

    // Event listeners
    if (loginLinkHeader) {
        loginLinkHeader.addEventListener('click', (e) => {
            e.preventDefault();
            openLoginModal();
        });
    }

    const registerLink = document.querySelector('.footer-links .register-link');
    if (registerLink) {
        registerLink.addEventListener('click', (e) => {
            e.preventDefault();
            switchToRegisterModal();
        });
    }

    if (accountBtn) {
        accountBtn.addEventListener('click', (e) => {
            e.preventDefault();
            if (accountPanel) {
                accountPanel.style.display = accountPanel.style.display === 'none' ? 'block' : 'none';
            }
        });
    }

    if (accLogout) {
        accLogout.addEventListener('click', async (e) => {
            e.preventDefault();
            try {
                await fetch('logout.php');
                updateUI(false);
                if (accountPanel) accountPanel.style.display = 'none';
                window.location.reload();
            } catch (error) {
                console.error('Lỗi đăng xuất:', error);
                updateUI(false);
                if (accountPanel) accountPanel.style.display = 'none';
            }
        });
    }

    // Login form handler
    const loginForm = document.querySelector('#loginModal .login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const email_phone = document.getElementById('email_phone').value;
            const password = document.getElementById('password').value;
            const loginData = { email_phone, password };
            
            try {
                const response = await fetch('login.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(loginData)
                });
                const result = await response.json();
                
                if (result.success) {
                    alert(result.message);
                    closeModal();
                    updateUI(true, result.user);
                    window.location.reload();
                } else {
                    alert('Lỗi Đăng nhập: ' + result.message);
                }
            } catch (error) {
                console.error('Lỗi khi gửi yêu cầu:', error);
                alert('Đã xảy ra lỗi kết nối với máy chủ.');
            }
        });
    }

    // Register form handler
    const registerForm = document.querySelector('#registerModal #registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const registerData = {
                full_name: document.getElementById('full_name').value,
                phone_number: document.getElementById('phone_number').value,
                email: document.getElementById('register_email').value,
                password: document.getElementById('register_password').value
            };
            
            try {
                const response = await fetch('register.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(registerData)
                });
                const result = await response.json();
                
                if (result.success) {
                    alert(result.message);
                    closeRegisterModal();
                    switchToLoginModal();
                } else {
                    alert('Lỗi Đăng ký: ' + result.message);
                }
            } catch (error) {
                console.error('Lỗi kết nối server:', error);
                alert('Đã xảy ra lỗi kết nối với máy chủ.');
            }
        });
    }

    // Make functions global for onclick handlers
    window.closeModal = closeModal;
    window.closeRegisterModal = closeRegisterModal;
    window.switchToLoginModal = switchToLoginModal;
    window.togglePassword = togglePassword;
    window.toggleRegisterPassword = toggleRegisterPassword;

    // Check session when page loads
    checkSession();
})();

