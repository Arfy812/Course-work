// Обработка форм авторизации

document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('login-form');
    const registerForm = document.getElementById('register-form');

    if (loginForm) {
        loginForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            try {
                const response = await fetch('/login', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': getCsrfToken()
                    },
                    body: formData
                });

                const data = await response.json();

                if (response.ok) {
                    showNotification('Вход выполнен успешно!');
                    window.location.href = data.redirect;
                } else {
                    showNotification(data.message || 'Ошибка входа', 'error');
                }
            } catch (error) {
                console.error('Ошибка:', error);
                showNotification('Ошибка соединения', 'error');
            }
        });
    }

    if (registerForm) {
        registerForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            try {
                const response = await fetch('/register', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': getCsrfToken()
                    },
                    body: formData
                });

                if (response.ok) {
                    showNotification('Регистрация успешна!');
                    window.location.href = '/login';
                } else {
                    const data = await response.json();
                    showNotification(data.message || 'Ошибка регистрации', 'error');
                }
            } catch (error) {
                console.error('Ошибка:', error);
                showNotification('Ошибка соединения', 'error');
            }
        });
    }
});

// Выход из системы
function logout() {
    if (confirm('Вы уверены, что хотите выйти?')) {
        document.getElementById('logout-form').submit();
    }
}
