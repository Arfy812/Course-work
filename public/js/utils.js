// Общие утилиты и функции

let isMobileMenuOpen = false;

// Переключение мобильного меню
function toggleMobileMenu() {
    isMobileMenuOpen = !isMobileMenuOpen;

    const burgerMenus = document.querySelectorAll('.burger-menu');
    const mobileMenus = document.querySelectorAll('.mobile-menu');

    if (isMobileMenuOpen) {
        burgerMenus.forEach(menu => menu.classList.add('active'));
        mobileMenus.forEach(menu => menu.classList.add('active'));
    } else {
        burgerMenus.forEach(menu => menu.classList.remove('active'));
        mobileMenus.forEach(menu => menu.classList.remove('active'));
    }
}

// Закрытие мобильного меню при клике на ссылку
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.mobile-menu a').forEach(link => {
        link.addEventListener('click', () => {
            isMobileMenuOpen = false;
            document.querySelectorAll('.burger-menu').forEach(menu => menu.classList.remove('active'));
            document.querySelectorAll('.mobile-menu').forEach(menu => menu.classList.remove('active'));
        });
    });

    // Закрытие мобильного меню при изменении размера окна
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            isMobileMenuOpen = false;
            document.querySelectorAll('.burger-menu').forEach(menu => menu.classList.remove('active'));
            document.querySelectorAll('.mobile-menu').forEach(menu => menu.classList.remove('active'));
        }
    });
});

// Получение CSRF токена
// Получение CSRF токена - ИСПРАВЛЕННАЯ ВЕРСИЯ
function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : null;
}

// Форматирование даты
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleString('ru-RU', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Форматирование даты (только дата)
function formatDateShort(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('ru-RU');
}

// Получение текста статуса
function getStatusText(status) {
    const statuses = {
        'new': 'Новая',
        'assigned': 'Назначена',
        'in_progress': 'В работе',
        'completed': 'Выполнена'
    };
    return statuses[status] || status;
}

// Получение класса статуса
function getStatusClass(status) {
    const classes = {
        'new': 'status-new',
        'assigned': 'status-assigned',
        'in_progress': 'status-in-progress',
        'completed': 'status-completed'
    };
    return classes[status] || '';
}

// Получение текста приоритета
function getPriorityText(priority) {
    const priorities = {
        'low': 'Низкий',
        'medium': 'Средний',
        'high': 'Высокий'
    };
    return priorities[priority] || priority;
}

// Получение класса приоритета
function getPriorityClass(priority) {
    const classes = {
        'low': 'priority-low',
        'medium': 'priority-medium',
        'high': 'priority-high'
    };
    return classes[priority] || '';
}

// Показать уведомление
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        background: ${type === 'success' ? '#4CAF50' : '#f44336'};
        color: white;
        border-radius: 5px;
        z-index: 10000;
        animation: slideIn 0.3s ease;
    `;

    document.body.appendChild(notification);

    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Добавить стили для анимации
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
`;
document.head.appendChild(style);

// Открыть фото в модальном окне
function openPhoto(url) {
    const modal = document.createElement('div');
    modal.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.9);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 10000;
        cursor: pointer;
    `;

    modal.innerHTML = `
        <img src="${url}" style="max-width: 90%; max-height: 90%; object-fit: contain;">
        <div style="position: absolute; top: 20px; right: 20px; color: white; font-size: 30px;">×</div>
    `;

    modal.onclick = () => document.body.removeChild(modal);
    document.body.appendChild(modal);
}
