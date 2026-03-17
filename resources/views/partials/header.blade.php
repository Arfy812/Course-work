<style>
    /* Базовые стили для кнопок */
.btn {
    display: inline-block;
    padding: 10px 20px;
    border-radius: 6px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s ease;
    cursor: pointer;
    border: 2px solid transparent;
    font-size: 14px;
}

.btn--small {
    padding: 8px 16px;
    font-size: 13px;
}

/* Outline кнопка (для Войти и Личный кабинет) */
.btn--outline {
    background: transparent;
    border-color: var(--primary-color, #1a73e8);
    color: var(--primary-color, #1a73e8);
}

.btn--outline:hover {
    background: var(--primary-color, #1a73e8);
    color: #0d62d9;
}

/* Primary кнопка (для Регистрация) */
.btn--primary {
    background: var(--primary-color, #1a73e8);
    border-color: var(--primary-color, #1a73e8);
    color: white;
}

.btn--primary:hover {
    background: #0d62d9;
    border-color: #0d62d9;
}

/* Стили для контейнера кнопок авторизации */
.auth-buttons {
    display: flex;
    gap: 10px;
    align-items: center;
    margin-left: auto;
}

/* Медиа-запрос для мобильных устройств */
@media (max-width: 768px) {
    .auth-buttons {
        display: none; /* Прячем кнопки на мобильных, они будут в мобильном меню */
    }

    .mobile-menu .btn {
        width: 100%;
        text-align: center;
        margin: 5px 0;
    }
}

/* Если хотите добавить кнопки в мобильное меню */
.mobile-menu .btn {
    display: block;
    padding: 12px;
    margin: 8px 0;
    text-align: center;
}

/* Дополнительные стили для header */
.header {
    position: sticky;
    top: 0;
    z-index: 100;
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid var(--color-border, #e0e0e0);
    padding: 5px 0;
}

.header__inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
}

/* Стили для бургер-меню */
.nav__toggle {
    display: flex;
    flex-direction: column;
    gap: 5px;
    background: none;
    border: none;
    padding: 8px;
    cursor: pointer;
    z-index: 101;
}

.nav__toggle-line {
    display: block;
    width: 24px;
    height: 3px;
    background: var(--color-text, #333);
    border-radius: 2px;
    transition: all 0.3s ease;
}

/* Анимация бургер-меню при открытии */
.nav__toggle[aria-expanded="true"] .nav__toggle-line:nth-child(1) {
    transform: rotate(45deg) translate(5px, 5px);
}

.nav__toggle[aria-expanded="true"] .nav__toggle-line:nth-child(2) {
    opacity: 0;
}

.nav__toggle[aria-expanded="true"] .nav__toggle-line:nth-child(3) {
    transform: rotate(-45deg) translate(5px, -5px);
}

/* Десктопное меню */
@media (min-width: 900px) {
    .nav__toggle {
        display: none;
    }

    .nav__menu {
        display: flex !important;
        position: static !important;
        flex-direction: row !important;
        justify-content: center;
        background: none !important;
        padding: 0 !important;
        box-shadow: none !important;
        border: none !important;
        list-style: none;
        gap: 2px;
        margin: 0;
    }
}

/* Мобильное меню */
@media (max-width: 899px) {
    .nav__menu {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: white;
        padding: 16px 20px;
        border-bottom: 1px solid var(--color-border, #e0e0e0);
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        flex-direction: column;
        list-style: none;
        z-index: 99;
    }

    .nav__menu.active {
        display: flex;
    }

    .nav__toggle {
        display: flex;
    }
}

/* Цветовые переменные (добавьте в начало CSS) */
:root {
    --primary-color: #1a73e8;
    --color-text: #202124;
    --color-text-muted: #5f6368;
    --color-border: #dadce0;
    --transition: all 0.3s ease;
}
</style>
<header class="header">
    <div class="container header__inner">
        <!-- Логотип с выходом для авторизованных или ссылка на главную для неавторизованных -->
        <div class="logo-wrapper" style="display: flex; align-items: center;">
            @auth
                <form id="logout-form-logo" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form-logo').submit();" class="logo header__brand" style="cursor: pointer;">
                    <div class="logo__icon-wrapper">
                        <img src="{{ asset('images/17715282504ec1 (1)-Photoroom.png') }}" alt="Логотип" class="logo__icon">
                    </div>
                    <div class="logo__text">
                        <strong>МУП «Водоканал»</strong>
                        <small>Сергиев Посад</small>
                    </div>
                </a>
            @else
                <a href="{{ route('home') }}" class="logo header__brand">
                    <div class="logo__icon-wrapper">
                        <img src="{{ asset('images/17715282504ec1 (1)-Photoroom.png') }}" alt="Логотип" class="logo__icon">
                    </div>
                    <div class="logo__text">
                        <strong>МУП «Водоканал»</strong>
                        <small>Сергиев Посад</small>
                    </div>
                </a>
            @endauth
        </div>

        <!-- Навигация -->
        <nav class="nav">
            <ul class="nav__menu" id="mobileMenu">
                <li><a href="#home" class="nav__link nav__mobile-link">Главная</a></li>
                <li><a href="#services" class="nav__link nav__mobile-link">Услуги</a></li>
                <li><a href="#aboutthecompany" class="nav__link nav__mobile-link">О нас</a></li>
                <li><a href="#faq" class="nav__link nav__mobile-link">Вопросы</a></li>
                <li><a href="#news" class="nav__link nav__mobile-link">Новости</a></li>
                <li><a href="#contacts" class="nav__link nav__mobile-link">Контакты</a></li>
            </ul>
        </nav>

        <!-- Кнопки авторизации -->
        <div class="auth-buttons">
            @auth
                @php
                    $dashboardRoute = '#';
                    if(auth()->user()->role === 'admin') {
                        $dashboardRoute = route('admin.dashboard');
                    } elseif(auth()->user()->role === 'dispatcher') {
                        $dashboardRoute = route('dispatcher.dashboard');
                    } else {
                        $dashboardRoute = route('user.profile');
                    }
                @endphp
                <a href="{{ $dashboardRoute }}" class="btn btn--outline btn--small">Личный кабинет</a>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;" id="logout-form-header">
                    @csrf
                    <button type="submit" class="btn btn--outline btn--small">Выйти</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn--outline btn--small">Войти</a>
                <a href="{{ route('register') }}" class="btn btn--primary btn--small">Регистрация</a>
            @endauth
        </div>

        <!-- Бургер меню -->
        <button class="nav__toggle" aria-expanded="false" aria-label="Открыть меню">
            <span class="nav__toggle-line"></span>
            <span class="nav__toggle-line"></span>
            <span class="nav__toggle-line"></span>
        </button>
    </div>
</header>
