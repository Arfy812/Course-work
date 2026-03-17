@extends('layouts.app')

@section('title', 'МУП «Водоканал» Сергиев Посад')

@section('content')
<!-- Секция Герой -->

<style>
    /* ===== Базовые настройки и переменные ===== */
:root {
    /* Цветовая палитра — водная тема */
    --color-primary: #1a73b3;
    --color-primary-dark: #0d5a8c;
    --color-primary-light: #e6f4fa;
    --color-secondary: #2d9d78;
    --color-secondary-light: #e8f7f2;
    --color-accent: #f59e0b;

    /* Нейтральные */
    --color-bg: #f8fafc;
    --color-surface: #ffffff;
    --color-text: #1e293b;
    --color-text-muted: #64748b;
    --color-border: #e2e8f0;

    /* Тени и скругления */
    --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
    --shadow-md: 0 4px 12px rgba(0,0,0,0.08);
    --shadow-lg: 0 8px 30px rgba(0,0,0,0.12);
    --radius: 16px;
    --radius-lg: 24px;

    /* Типографика */
    --font-sans: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
    --font-mono: 'SFMono-Regular', Consolas, monospace;

    /* Анимации */
    --transition: 200ms ease;
    --transition-slow: 350ms ease;
  }

  /* Сброс и базовые стили */
  *, *::before, *::after {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  html {
    scroll-behavior: smooth;
    scroll-padding-top: 80px;
  }

  body {
    font-family: var(--font-sans);
    font-size: 16px;
    line-height: 1.6;
    color: var(--color-text);
    background: #ffffff00;
    -webkit-font-smoothing: antialiased;
  }

  /* Утилиты */
  .container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
  }

  .skip-link {
    position: absolute;
    top: -40px;
    left: 0;
    background: var(--color-primary);
    color: white;
    padding: 8px 16px;
    z-index: 1000;
    transition: top var(--transition);
  }
  .skip-link:focus {
    top: 0;
  }

  .section-title {
    font-size: 1.75rem;
    font-weight: 700;
    margin-bottom: 2rem;
    position: relative;
    padding-bottom: 0.75rem;
  }


  /* Кнопки */
  .btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    border-radius: 12px;
    font-weight: 500;
    text-decoration: none;
    cursor: pointer;
    transition: all var(--transition);
    border: none;
    font-size: 1rem;
  }

  .btn--primary {
    background: #1e86d0;
    color: white;
  }
  .btn--primary:hover {
    background: #12486e;
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
  }

  .btn--outline {
    background: transparent;
    color: #3399e1;
    border: 2px solid #3399e1;
  }
  .btn--outline:hover {
    background: var(--color-primary-light);
  }

  .btn--large {
    padding: 14px 32px;
    font-size: 1.05rem;
  }

  .btn--text {
    background: none;
    color: var(--color-primary);
    padding: 8px 0;
  }
  .btn--text:hover {
    text-decoration: underline;
  }

  .btn--icon span {
    font-size: 1.1rem;
  }

  /* ===== Шапка ===== */
  .header {
    position: sticky;
    top: 0;
    z-index: 100;
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid var(--color-border);
    padding: 5px 0;
  }

  .header__inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
  }

  .header__brand {
    flex-shrink: 0;
  }

  .logo {
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
  }
  .nav {
    flex: 1;
    display: flex;
    justify-content: center;
    position: relative;
  }

  .logo__icon {
    font-size: 1.8rem;
    background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }
  .logo__text {
    display: flex;
    flex-direction: column;
    line-height: 1.1;
  }
  .logo__text strong {
    font-size: 1.1rem;
    color: var(--color-text);
  }
  .logo__text small {
    font-size: 0.85rem;
    color: var(--color-text-muted);
  }

  .logo--footer .logo__text strong {
    color: white;
  }
  .logo--footer .logo__text small {
    color: rgba(255,255,255,0.8);
  }

  .header__slogan {
    font-size: 0.9rem;
    color: var(--color-text-muted);
    margin: 0;
    display: none;
  }
  @media (min-width: 768px) {
    .header__slogan {
      display: block;
    }
  }

  /* Навигация */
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
    background: var(--color-text);
    border-radius: 2px;
    transition: var(--transition);
  }
  .nav__toggle[aria-expanded="true"] .nav__toggle-line:nth-child(1) {
    transform: rotate(45deg) translate(5px, 5px);
  }
  .nav__toggle[aria-expanded="true"] .nav__toggle-line:nth-child(2) {
    opacity: 0;
  }
  .nav__toggle[aria-expanded="true"] .nav__toggle-line:nth-child(3) {
    transform: rotate(-45deg) translate(5px, -5px);
  }
  .nav__toggle-icon,
  .nav__toggle-icon::before,
  .nav__toggle-icon::after {
    content: '';
    display: block;
    width: 24px;
    height: 3px;
    background: var(--color-text);
    border-radius: 2px;
    transition: var(--transition);
  }
  .nav__toggle-icon::before { transform: translateY(-8px); }
  .nav__toggle-icon::after { transform: translateY(5px); }

  .nav__menu {
    display: none;
    list-style: none;
    gap: 4px;
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    padding: 16px 20px;
    border-bottom: 1px solid var(--color-border);
    box-shadow: var(--shadow-md);
    flex-direction: column;
  }
  .nav__menu.active {
    display: flex;
  }
  .nav__link {
    display: block;
    padding: 10px 4px;
    color: var(--color-text);
    text-decoration: none;
    font-weight: 500;
    transition: color var(--transition);
  }
  .nav__link:hover {
    color: var(--color-primary);
  }

  @media (min-width: 900px) {
    .nav__toggle { display: none; }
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
      gap: 4px;
      margin: 0;
    }

    .nav__link {
      padding: 8px 12px;
      border-radius: 8px;
      color: var(--color-text);
      text-decoration: none;
      font-weight: 500;
      transition: color var(--transition), background var(--transition);
    }
    .nav__link:hover {
      color: var(--color-primary-dark);
    }
  }
  @media (max-width: 899px) {

    .nav__menu {
      display: none;
      list-style: none;
      gap: 4px;
      position: absolute;
      top: 100%;
      left: 0;
      right: 0;
      background: white;
      padding: 16px 20px;
      border-bottom: 1px solid var(--color-border);
      box-shadow: var(--shadow-md);
      flex-direction: column;
    }
    .nav__menu.active {
      display: flex;
    }
  .nav__toggle {
    display: flex;
    order: 3;
    flex-shrink: 0; /* Бургер справа от логотипа */
  }

  .nav {
    justify-content: flex-start;
    order: 2;
    width: 100%;
  }

  .nav__menu {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    padding: 16px 20px;
    border-bottom: 1px solid var(--color-border);
    box-shadow: var(--shadow-md);
    flex-direction: column;
    list-style: none;
    z-index: 99;
  }

    .nav__link {
      padding: 12px 4px;
      color: var(--color-text);
      text-decoration: none;
      font-weight: 500;
    }
  }

  /* ===== Герой-секция ===== */
  .hero {
    padding: 60px 0 40px;
    background: linear-gradient(135deg, var(--color-primary-dark) 0%, var(--color-primary) 100%);;
    position: relative;
    overflow: hidden;
  }

  .hero__content {
    display: grid;
    gap: 40px;
    align-items: center;
  }
  @media (min-width: 900px) {
    .hero__content {
      grid-template-columns: 1.1fr 0.9fr;
      gap: 60px;
    }
  }

  .hero__text h1 {
    font-size: 2.2rem;
    font-weight: 800;
    line-height: 1.2;
    margin-bottom: 1.2rem;
    color: white;
  }
  @media (min-width: 768px) {
    .hero__text h1 {
      font-size: 2.8rem;
    }
  }

  .hero__text p {
    font-size: 1.1rem;
    color: white;
    margin-bottom: 2rem;
    max-width: 500px;
  }

  .hero__actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 2.5rem;
  }

  .hero-stats {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
    color: white;
  }
  @media (min-width: 480px) {
    .hero-stats { grid-template-columns: repeat(4, 1fr); }
  }
  .stat-card {
    background: rgba(255,255,255,0.12);
    padding: 16px;
    border-radius: 12px;
    text-align: center;
    backdrop-filter: blur(4px);
  }
  .stat-value {
    font-size: 1.5rem;
    font-weight: 700;
    display: block;
    margin-bottom: 4px;
  }
  .stat-label {
    font-size: 14px;
    opacity: 0.9;
  }

  .img {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 30px;
    background: rgba(255, 255, 255, 0.549);
    backdrop-filter: blur(4px);
    border-radius: 50%;
    border: 3px solid rgba(255, 255, 255, 0.549);
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);

    width: 100%;
    max-width: 450px;
    aspect-ratio: 1 / 1;
  }

  .img img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    display: block;
  }

  /* Скрываем на мобильных и планшетах */
  @media (max-width: 899px) {
    .img {
      display: none;
    }

    .hero__content {
      grid-template-columns: 1fr;
    }
  }

  /* Показываем на десктопе */
  @media (min-width: 900px) {
    .hero__content {
      grid-template-columns: 1.1fr 0.9fr;
      gap: 60px;
    }
  }



  @keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-15px); }
  }
  @keyframes ripple {
    0% { transform: scale(0.8); opacity: 0.6; }
    100% { transform: scale(1.5); opacity: 0; }
  }

  /* ===== Быстрые действия ===== */
  .quick-actions {
    padding: 40px 0;
    background: white;
  }
  .actions-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
  }
  @media (min-width: 600px) {
    .actions-grid {
      grid-template-columns: repeat(4, 1fr);
    }
  }

  .action-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 24px 16px;
    background: var(--color-surface);
    border-radius: var(--radius);
    text-decoration: none;
    color: var(--color-text);
    border: 1px solid var(--color-border);
    transition: all var(--transition);
  }
  .action-card:hover {
    border-color: var(--color-primary);
    transform: translateY(-4px);
    box-shadow: var(--shadow-md);
  }
  .action-card__icon {
    font-size: 2rem;
    margin-bottom: 12px;
  }
  .action-card h3 {
    font-size: 1.1rem;
    margin-bottom: 6px;
    font-weight: 600;
  }
  .action-card p {
    font-size: 0.9rem;
    color: var(--color-text-muted);
  }

  /* ===== Услуги ===== */
  .services {
    padding: 70px 0;
  }
  .services-grid {
    display: grid;
    gap: 24px;
  }
  @media (min-width: 768px) {
    .services-grid {
      grid-template-columns: repeat(2, 1fr);
    }
  }
  @media (min-width: 1024px) {
    .services-grid {
      grid-template-columns: repeat(4, 1fr);
    }
  }

  .service-card {
    background: var(--color-surface);
    border-radius: var(--radius);
    padding: 24px;
    border: 1px solid #d0d0d0;
    transition: all var(--transition);
  }
  .service-card:hover {
    border-color: var(--color-primary);
    box-shadow: var(--shadow-md);
  }
  .service-card__header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
  }
  .service-card h3 {
    font-size: 1.2rem;
    font-weight: 600;
  }
  .service-card p {
    color: var(--color-text-muted);
    font-size: 0.95rem;
    margin-bottom: 16px;
  }
  .service-card__link {
    color: var(--color-primary);
    text-decoration: none;
    font-weight: 500;
    font-size: 0.95rem;
  }
  .service-card__link:hover {
    text-decoration: underline;
  }

  /* ===== Тарифы ===== */
  .tariffs {
    padding: 70px 0;
    background: linear-gradient(180deg, #f0f9ff 0%, white 100%);
  }
  .tariffs-wrapper {
    display: grid;
    gap: 24px;
    margin-bottom: 24px;
  }
  @media (min-width: 768px) {
    .tariffs-wrapper {
      grid-template-columns: repeat(2, 1fr);
    }
  }

  .tariff-card {
    background: white;
    border-radius: var(--radius-lg);
    padding: 32px;
    border: 2px solid var(--color-border);
    transition: border-color var(--transition);
  }
  .tariff-card:hover {
    border-color: var(--color-primary);
  }
  .tariff-card--highlight {
    border-color: var(--color-secondary);
    background: linear-gradient(135deg, white, var(--color-secondary-light));
  }
  .tariff-card h3 {
    font-size: 1.4rem;
    margin-bottom: 20px;
    color: var(--color-primary-dark);
  }
  .tariff-list {
    list-style: none;
    margin-bottom: 24px;
  }
  .tariff-list li {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px dashed var(--color-border);
  }
  .tariff-list li:last-child {
    border-bottom: none;
  }
  .tariff-list span {
    color: var(--color-text-muted);
  }
  .tariff-list strong {
    color: var(--color-text);
    font-weight: 600;
  }
  .tariff-card__details {
    color: var(--color-primary);
    text-decoration: none;
    font-weight: 500;
  }
  .tariff-card__details:hover {
    text-decoration: underline;
  }
  .tariffs-note {
    text-align: center;
    color: var(--color-text-muted);
    font-size: 0.9rem;
    font-style: italic;
  }

  /* ===== Графики ===== */
  .schedule {
    padding: 70px 0;
  }
  .schedule-grid {
    display: grid;
    gap: 20px;
    margin-bottom: 32px;
  }
  @media (min-width: 768px) {
    .schedule-grid {
      grid-template-columns: repeat(3, 1fr);
    }
  }
  .schedule-card {
    background: white;
    padding: 24px;
    border-radius: var(--radius);
    border-left: 4px solid var(--color-primary);
    box-shadow: var(--shadow-sm);
  }
  .schedule-card h3 {
    font-size: 1.1rem;
    margin-bottom: 12px;
    color: var(--color-primary-dark);
  }
  .schedule-card ul {
    list-style: none;
    font-size: 0.95rem;
  }
  .schedule-card li {
    padding: 4px 0;
    color: var(--color-text-muted);
  }
  .schedule-card small {
    display: block;
    font-size: 0.85rem;
    opacity: 0.8;
  }
  .schedule__address {
    background: var(--color-primary-light);
    padding: 20px;
    border-radius: var(--radius);
    text-align: center;
  }
  .schedule__address p {
    margin: 4px 0;
  }
  .schedule__address a {
    color: var(--color-primary-dark);
    text-decoration: none;
    font-weight: 500;
  }
  .schedule__address a:hover {
    text-decoration: underline;
  }

  /* ===== FAQ ===== */
  .faq {
    padding: 70px 0;
    background: white;
  }
  .faq-list {
    max-width: 800px;
    margin: 0 auto;
  }
  .faq-item {
    background: var(--color-surface);
    border: 1px solid var(--color-border);
    border-radius: 12px;
    margin-bottom: 12px;
    overflow: hidden;
  }
  .faq-item summary {
    padding: 16px 20px;
    font-weight: 500;
    cursor: pointer;
    list-style: none;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: background var(--transition);
  }
  .faq-item summary::-webkit-details-marker {
    display: none;
  }
  .faq-item summary::after {
    content: '+';
    font-size: 1.2rem;
    color: var(--color-primary);
    transition: transform var(--transition);
  }
  .faq-item[open] summary::after {
    transform: rotate(45deg);
  }
  .faq-item summary:hover {
    background: var(--color-primary-light);
  }
  .faq-item p {
    padding: 0 20px 20px;
    color: var(--color-text-muted);
    line-height: 1.7;
  }

  /* ===== Новости ===== */
  .news {
    padding: 60px 0 0;
  }
  .news-grid {
    display: grid;
    gap: 24px;
    margin-bottom: 32px;
  }
  @media (min-width: 768px) {
    .news-grid {
      grid-template-columns: repeat(3, 1fr);
    }
  }
  .news-card {
    background: white;
    border-radius: var(--radius);
    padding: 24px;
    border: 1px solid var(--color-border);
    transition: transform var(--transition), box-shadow var(--transition);
  }
  .news-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-md);
  }
  .news-card__date {
    display: inline-block;
    font-size: 0.85rem;
    color: var(--color-text-muted);
    margin-bottom: 8px;
  }
  .news-card__tag {
    display: inline-block;
    background: var(--color-accent);
    color: white;
    font-size: 0.75rem;
    padding: 4px 10px;
    border-radius: 20px;
    margin-bottom: 12px;
    font-weight: 500;
  }
  .news-card h3 {
    font-size: 1.15rem;
    margin: 8px 0 12px;
    line-height: 1.4;
  }
  .news-card p {
    color: var(--color-text-muted);
    font-size: 0.95rem;
    margin-bottom: 16px;
  }
  .news-card__link {
    color: var(--color-primary);
    text-decoration: none;
    font-weight: 500;
    font-size: 0.95rem;
  }
  .news-card__link:hover {
    text-decoration: underline;
  }
  .news__more {
    text-align: center;
  }

  /* ===== Стили для нового блока FAQ ===== */

/* Сетка для контента (если info-grid еще не задан) */
.infooo {
  background-color: #ffffff;
}

.info-grid {
  display: grid;
  gap: 24px;
  width: 100%;
}

/* Карточка вопроса */
.info-card {
  margin-top: 20px;
  border: 1px solid #d0d0d0;
  border-radius: var(--radius);
  padding: 24px;
  box-shadow: var(--shadow-sm);
  transition: box-shadow var(--transition);
}

.info-card:hover {
  box-shadow: var(--shadow-md);
}

/* Заголовок карточки */
.info-card-title {
  display: flex;
  align-items: center;
  gap: 12px;
  font-size: 1.25rem;
  font-weight: 700;
  color: var(--color-text);
  margin: 0 0 24px 0;
  padding-bottom: 16px;
  border-bottom: 1px solid #d0d0d0;
}

.info-card-title svg {
  color: var(--color-primary);
  flex-shrink: 0;
}

/* Список вопросов */
.faq-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

/* Элемент вопроса */
.faq-item {
  border: 1px solid #d0d0d0;
  border-radius: 12px;
  overflow: hidden;
  background: var(--color-surface);
  transition: border-color var(--transition);
}

.faq-item.active {
  border-color: var(--color-primary);
}

/* Кнопка вопроса (заголовок) */
.faq-question {
  width: 100%;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 16px 20px;
  background: none;
  border: none;
  cursor: pointer;
  text-align: left;
  font-family: var(--font-sans);
  font-size: 1rem;
  font-weight: 500;
  color: var(--color-text);
  transition: background var(--transition);
}

.faq-question:hover {
  background: var(--color-primary-light);
}

.faq-question span {
  flex: 1;
  padding-right: 16px;
}

/* Иконка стрелки */
.faq-question svg {
  flex-shrink: 0;
  color: var(--color-primary);
  transition: transform var(--transition);
}

/* Поворот стрелки при открытии */
.faq-item.active .faq-question svg {
  transform: rotate(180deg);
}

/* Блок с ответом */
.faq-answer {
  max-height: 0;
  overflow: hidden;
  padding: 0 20px;
  color: var(--color-text-muted);
  font-size: 0.95rem;
  line-height: 1.7;
  transition: max-height var(--transition-slow), padding var(--transition-slow);
  opacity: 0;
}

/* Состояние открытого ответа */
.faq-item.active .faq-answer {
  max-height: 200px; /* Достаточно для текста */
  padding: 0 20px 20px 20px;
  opacity: 1;
}
.section-title {
  color: #1a1a1a;
}

  /* ===== Личный кабинет ===== */
  .cabinet {
    padding: 70px 0;
    background: linear-gradient(135deg, var(--color-primary-dark), var(--color-primary));
    color: white;
  }
  .cabinet-card {
    display: grid;
    gap: 40px;
    align-items: center;
  }
  @media (min-width: 900px) {
    .cabinet-card {
      grid-template-columns: 1.1fr 0.9fr;
    }
  }
  .cabinet-card__content h2 {
    font-size: 1.8rem;
    margin-bottom: 16px;
  }
  .cabinet-card__content p {
    opacity: 0.95;
    margin-bottom: 24px;
    font-size: 1.05rem;
  }
  .cabinet-features {
    list-style: none;
    margin-bottom: 32px;
  }
  .cabinet-features li {
    padding: 6px 0;
    font-size: 1.05rem;
  }
  .cabinet-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
  }
  .cabinet-actions .btn--primary {
    background: white;
    color: var(--color-primary-dark);
  }
  .cabinet-actions .btn--primary:hover {
    background: var(--color-primary-light);
  }
  .cabinet-actions .btn--text {
    color: white;
  }
  .cabinet-actions .btn--text:hover {
    color: var(--color-primary-light);
  }

  /* Мокап телефона */
  .cabinet-card__visual {
    display: flex;
    justify-content: center;
  }
  .phone-mockup {
    width: 240px;
    height: 420px;
    background: #1a1a2e;
    border-radius: 36px;
    padding: 12px;
    position: relative;
    box-shadow: 0 25px 50px rgba(0,0,0,0.3);
  }
  .phone-mockup::before {
    content: '';
    position: absolute;
    top: 8px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 6px;
    background: #333;
    border-radius: 3px;
  }
  .phone-screen {
    background: white;
    border-radius: 28px;
    height: 100%;
    padding: 20px 16px;
    color: var(--color-text);
    font-size: 0.9rem;
  }
  .mockup-header {
    text-align: center;
    font-weight: 600;
    padding: 12px 0;
    border-bottom: 1px solid var(--color-border);
    margin-bottom: 20px;
  }
  .mockup-balance {
    background: var(--color-primary-light);
    padding: 16px;
    border-radius: 12px;
    margin-bottom: 20px;
    text-align: center;
  }
  .mockup-balance strong {
    display: block;
    font-size: 1.4rem;
    color: var(--color-primary-dark);
    margin-top: 4px;
  }
  .mockup-action {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 16px;
    background: var(--color-bg);
    border-radius: 10px;
    margin-bottom: 10px;
    font-weight: 500;
  }

    /* ===== Контакты ===== */
  .contacts {
    padding: 4rem 0;
    background: #ffffff;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    color: #1a1a1a;
    line-height: 1.5;
  }

  .container {
    max-width: 1100px;
    margin: 0 auto;
    padding: 0 1.5rem;
  }

  /* ===== Сетка ===== */
  .contacts-wrapper {
    display: grid;
    grid-template-columns: 1fr 1.2fr;
    gap: 3rem;
    align-items: start;
  }

  /* ===== Заголовок ===== */
  .section-title {
    font-size: 1.5rem;
    font-weight: 600;
    margin: 0 0 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid #d0d0d0;
    letter-spacing: -0.01em;
  }

  /* ===== Список контактов ===== */
  .contacts-list {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
  }

  .contact-row {
    display: grid;
    grid-template-columns: 180px 1fr;
    gap: 1rem;
    align-items: baseline;
  }

  .contact-label {
    font-size: 0.875rem;
    font-weight: 500;
    color: #4a4a4a;
    text-transform: uppercase;
    letter-spacing: 0.05em;
  }

  .contact-value {
    color: #1a1a1a;
    text-decoration: none;
    font-size: 1rem;
    transition: color 0.2s ease;
  }

  .contact-value:hover {
    color: #4a4a4a;
    text-decoration: underline;
  }

  .contact-value.emergency {
    color: #c00;
    font-weight: 600;
    font-family: "SF Mono", "Consolas", "Monaco", monospace;
    font-size: 1.0625rem;
  }

  .contact-value.emergency:hover {
    color: #900;
    text-decoration: none;
  }

  .contact-note {
    display: block;
    font-size: 0.8125rem;
    color: #6b6b6b;
  }

  /* ===== Соцсети (текстовые, строгие) ===== */
  .contacts-social {
    margin-top: 0.5rem;
    padding-top: 1.5rem;

    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 0.875rem;
  }

  .social-link {
    color: #4a4a4a;
    text-decoration: none;
    font-weight: 500;
    padding: 0.25rem 0.5rem;
    border: 1px solid transparent;
    transition: 0.2s ease;
  }



  .social-link:hover {
    color: #1a1a1a;

  }

  .social-separator {
    color: #d0d0d0;
    user-select: none;
  }

  /* ===== Карта ===== */
  .contacts-map {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    margin-top: calc(1.5rem + 40px);
  }

  .map-container {
    border: 1px solid #d0d0d0;
    background: #f5f5f5;
    height: 340px;
    border-radius: 4px;
    overflow: hidden;
  }

  .map-container iframe {
    display: block;
    width: 100%;
    height: 100%;
    border: none;
    filter: grayscale(15%);
    transition: filter 0.2s ease;
  }

  .map-container:hover iframe {
    filter: grayscale(0%);
  }

  .map-external-link {
    align-self: flex-start;
    font-size: 0.875rem;
    color: #4a4a4a;
    text-decoration: none;
    padding: 0.25rem 0;
    border-bottom: 1px dashed #d0d0d0;
    transition: 0.2s ease;
  }

  .map-external-link:hover {
    color: #1a1a1a;
    border-bottom-style: solid;
  }

  /* ===== Графики работы — НОВЫЕ СТИЛИ ===== */
  .schedules-row {
    grid-template-columns: 180px 1fr;
    align-items: start;
  }

  .contact-schedules {
    display: flex;
    flex-direction: column;
    gap: 1rem;
  }

  .schedule-item {
    padding: 0.75rem;
    background: #f9f9f9;
    border-left: 3px solid #4a4a4a;
    border-radius: 0 4px 4px 0;
    transition: background 0.2s ease, border-color 0.2s ease;
  }

  .schedule-item:hover {
    background: #f0f0f0;
    border-left-color: #1a1a1a;
  }

  .schedule-item strong {
    display: block;
    font-size: 0.9375rem;
    color: #1a1a1a;
    margin-bottom: 0.25rem;
    font-weight: 600;
  }

  .schedule-item p {
    margin: 0;
    font-size: 0.875rem;
    color: #4a4a4a;
    line-height: 1.4;
  }

  /* ===== Социальные ссылки в контактах (.social-linkss) — ПЛОТНЫЙ ФОН ===== */
.social-linkss {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 40px;
  height: 40px;
  border-radius: 10px;

  /* ИЗМЕНЕНИЯ ЗДЕСЬ: */
  background: #ffffff;                  /* Белый фон вместо прозрачного */
  border: 1px solid #e2e8f0;
  color: #1e293b;

  text-decoration: none;
  transition: all 200ms ease;
  padding: 0;
  box-shadow: 0 1px 2px rgba(0,0,0,0.05); /* Лёгкая тень для объёма */
}

.social-linkss:hover {
  border-color: transparent;            /* Убираем рамку при наведении */
  transform: translateY(-2px);
}

.social-linkss:focus-visible {
  outline: 2px solid #1a73b3;
  outline-offset: 2px;
}

.social-linkss .social-icon {
  width: 30px;
  height: 30px;
  transition: transform 200ms ease;
  display: block;
}

.social-linkss:hover .social-icon {
  transform: scale(1.05);
}

/* 🔹 ВКонтакте — плотная заливка */
.social-linkss--vk {
  color: #ffffff;
  background: #0077FF;
  border-color: #0077FF;
}
.social-linkss--vk:hover {
  background: #0160d3;
  border-color: #0160d3;
}

/* 🔹 Telegram — плотная заливка */
.social-linkss--telegram {
  color: #ffffff;
  background: #0077FF;
  border-color: #0077FF;
}
.social-linkss--telegram:hover {
  background: #0160d3;
  border-color: #0160d3;
}

/* Адаптивность и prefers-reduced-motion остаются без изменений */
@media (max-width: 480px) {
  .social-linkss {
    width: 36px;
    height: 36px;
    border-radius: 8px;
  }
  .social-linkss .social-icon {
    width: 20px;
    height: 20px;
  }
}

@media (prefers-reduced-motion: reduce) {
  .social-linkss,
  .social-linkss .social-icon {
    transition: none !important;
    transform: none !important;
  }
}

  /* ===== Адаптивность ===== */
  @media (max-width: 900px) {
    .contacts-wrapper {
      grid-template-columns: 1fr;
      gap: 2rem;
    }

    .contact-row,
    .schedules-row {
      grid-template-columns: 1fr;
      gap: 0.25rem;
    }

    .contact-label {
      margin-bottom: 0.125rem;
    }

    .map-container {
      height: 280px;
    }

    .schedule-item {
      padding: 0.625rem 0.75rem;
    }
  }

  @media (max-width: 480px) {
    .contacts {
      padding: 2.5rem 0;
    }

    .section-title {
      font-size: 1.25rem;
    }

    .contacts-list {
      gap: 1rem;
    }

    .contact-value {
      font-size: 0.9375rem;
    }

    .map-container {
      height: 220px;
    }

    .contacts-social {
      flex-wrap: wrap;
    }

    .schedule-item strong {
      font-size: 0.875rem;
    }

    .schedule-item p {
      font-size: 0.8125rem;
    }
  }

  /* ===== Доступность ===== */
  @media (prefers-reduced-motion: reduce) {
    *, *::before, *::after {
      transition: none !important;
    }
  }

  .contact-value:focus-visible,
  .social-link:focus-visible,
  .map-external-link:focus-visible,
  .schedule-item:focus-within {
    outline: 2px solid #1a1a1a;
    outline-offset: 2px;
  }

  /* ===== Печать ===== */
  @media print {
    .contacts {
      padding: 0;
      background: white;
    }

    .contacts-map,
    .contacts-social {
      display: none;
    }

    .contact-value {
      text-decoration: none !important;
      color: #1a1a1a !important;
    }

    .schedule-item {
      break-inside: avoid;
      border: 1px solid #d0d0d0;
      border-left-width: 4px;
    }
  }

  /* ===== Футер ===== */
  .footer {
    background: #0f172a;
    color: rgba(255,255,255,0.9);
    padding-top: 60px;
  }
  .footer__grid {
    display: grid;

    gap: 40px;
    padding-bottom: 40px;
  }
  @media (min-width: 768px) {
    .footer__grid {
      grid-template-columns: 1.5fr repeat(3, 1fr);
    }
  }
  .footer__col h4 {
    color: white;
    font-size: 1.1rem;
    margin-bottom: 16px;
    position: relative;
    padding-bottom: 8px;
  }
  .footer__col h4::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 40px;
    height: 3px;
    background: var(--color-secondary);
    border-radius: 2px;
  }
  .footer__col ul {
    list-style: none;
  }
  .footer__col li {
    margin-bottom: 10px;
  }
  .footer__col a {
    color: rgba(255,255,255,0.8);
    text-decoration: none;
    transition: color var(--transition);
  }
  .footer__col a:hover {
    color: white;
    text-decoration: underline;
  }
  .footer__contacts {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-top: 16px;
  }
  .footer__contacts a {
    color: white;
  }
  .logo--footer img {
    width: 60px !important;
    height: auto !important;
  }
  .logo__icon-wrapper img {
    width: 60px !important;
    height: auto !important;
  }
  .footer__contacts p {

    color: rgba(255,255,255,0.7);
  }

  .footer__bottom {
    border-top: 1px solid rgba(255,255,255,0.1);
    padding: 20px 0;
    font-size: 0.9rem;
    color: rgba(255,255,255,0.7);
    text-align: center;
  }
  .footer__bottom .container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    align-items: center;
    gap: 12px;
  }
  .footer__bottom p {
    margin: 0;
    line-height: 1.5;
    width: 100%;
  }

  .infoo {
    margin-top: 10px;
  }


  /* ===== Адаптивность ===== */
  @media (max-width: 767px) {
    .hero__text h1 {
      font-size: 1.9rem;
    }
    .section-title {
      font-size: 1.5rem;
    }
    .tariff-card,
    .service-card,
    .schedule-card {
      padding: 20px;
    }
  }
  /* ===== Социальные сети в футере ===== */
.footer__social {
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid rgba(255,255,255,0.1);
  }

  .footer__social-label {
    display: block;
    font-size: 0.9rem;
    color: rgba(255,255,255,0.8);
    margin-bottom: 12px;
  }

  .social-links {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
  }

  .social-link {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: rgba(255,255,255,0.1);
    color: white;
    text-decoration: none;
    transition: all var(--transition);
    position: relative;
    overflow: hidden;
  }

  .social-link::before {
    content: '';
    position: absolute;
    inset: 0;
    background: currentColor;
    opacity: 0;
    transition: opacity var(--transition);
    z-index: 0;
  }

  .social-link:hover::before {
    opacity: 0.15;
  }

  .social-link:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-md);
  }

  .social-link:focus {
    outline: 2px solid var(--color-secondary);
    outline-offset: 2px;
  }

  .social-icon {
    width: 30px;
    height: 30px;
    position: relative;
    z-index: 1;
    transition: transform var(--transition);
  }

  .social-link:hover .social-icon {
    transform: scale(1.1);
  }

  /* 🔹 Цвета для каждой платформы */
  .social-link--vk {
    color: #0077FF;
    background: rgba(0, 119, 255, 0.15);
  }
  .social-link--vk:hover {
    background: #0077FF;
  }

  .social-link--telegram {
    color: #0077FF;
    background: rgba(36, 161, 222, 0.15);
  }
  .social-link--telegram:hover {
    background: #0077FF;
  }



  /* Адаптивность для соцсетей */
  @media (max-width: 480px) {
    .social-links {
      gap: 8px;
    }
    .social-link {
      width: 40px;
      height: 40px;
    }
    .social-icon {
      width: 20px;
      height: 20px;
    }
  }

  /* Поддержка тёмной темы (опционально) */
  @media (prefers-color-scheme: dark) {
    .footer__social {
      border-top-color: rgba(255,255,255,0.15);
    }
  }
  /* ===== Плавная прокрутка для якорей ===== */
  @media (prefers-reduced-motion: reduce) {
    html {
      scroll-behavior: auto;
    }
    *, *::before, *::after {
      animation-duration: 0.01ms !important;
      animation-iteration-count: 1 !important;
      transition-duration: 0.01ms !important;
    }
  }


</style>
<section class="hero" id="hero">
    <div class="container">
        <div class="hero__content">
            <div class="hero__text">
                <h1>Надёжное водоснабжение Сергиева Посада с 1923 года</h1>
                <p>
                    Обеспечиваем бесперебойную подачу качественной питьевой воды и экологичное водоотведение для жителей и предприятий городского округа.
                </p>

                <div class="hero__actions">
                    <a href="#cabinet" class="btn btn--primary">
                        О компании
                    </a>
                    @auth
        {{-- Если пользователь авторизован --}}
        <a href="{{ route('applications.create') }}" class="btn btn--outline">
            Подать заявку
        </a>
    @else
        {{-- Если НЕ авторизован --}}
        <a href="{{ route('login') }}" class="btn btn--outline">
            Войти и подать заявку
        </a>
    @endauth
                </div>

                <div class="hero-stats">
                    <div class="stat-card">
                        <span class="stat-value">{{ $stats['water_intakes'] }}</span>
                        <span class="stat-label">водозаборных узлов</span>
                    </div>
                    <div class="stat-card">
                        <span class="stat-value">{{ $stats['wells'] }}</span>
                        <span class="stat-label">артезианских скважин</span>
                    </div>
                    <div class="stat-card">
                        <span class="stat-value">{{ $stats['water_networks'] }}</span>
                        <span class="stat-label">водопроводных сетей</span>
                    </div>
                    <div class="stat-card">
                        <span class="stat-value">{{ $stats['experience'] }}</span>
                        <span class="stat-label">лет опыта</span>
                    </div>
                </div>
            </div>

            <div class="img">
                <img src="{{ asset('images/17715282504ec1 (1)-Photoroom.png') }}" alt="">
            </div>
        </div>
    </div>
</section>

<!-- Секция Услуги -->
<section class="services" id="services">
    <div class="container">
        <h2 class="section-title">Наши услуги</h2>

        <div class="services-grid">
            @foreach($services as $service)
                <article class="service-card animate-on-scroll">
                    <div class="service-card__header">
                        <div class="service-card__icon"></div>
                        <h3>{{ $service['title'] }}</h3>
                    </div>
                    <p>{{ $service['description'] }}</p>
                    <a href="#" class="service-card__link">Подробнее →</a>
                </article>
            @endforeach
        </div>
    </div>
</section>

<!-- Секция FAQ -->
<section class="section" id="schedule">
    <div class="container infooo">
        <div class="info-grid">
            <div class="info-card" id="faq">
                <h3 class="info-card-title">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                    Частые вопросы
                </h3>
                <div class="faq-list">
                    <div class="faq-item">
                        <button class="faq-question" aria-expanded="false">
                            <span>Где передать показания счётчиков?</span>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </button>
                        <div class="faq-answer">
                            Показания принимаются с 10 по 25 число: через личный кабинет, в кассе МУП «Водоканал» или в ящик для показаний рядом с кабинетом №103.
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question" aria-expanded="false">
                            <span>Нужно ли менять счётчик после поверки?</span>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </button>
                        <div class="faq-answer">
                            Нет, срок службы счётчика — минимум 12 лет. Поверка проводится каждые 4–6 лет. Замена до срока поверки считается повторной опломбировкой (1470 ₽).
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question" aria-expanded="false">
                            <span>Почему приходят счета от Теплосети и Водоканала?</span>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </button>
                        <div class="faq-answer">
                            В Теплосеть вы платите за горячее водоснабжение и отопление, а в Водоканал — за водоотведение (канализацию) использованной горячей воды.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Секция Новости -->
<section class="news" id="news">
    <div class="container">
        <h2 class="section-title">Последние новости</h2>

        <div class="news-grid">
            @foreach($news as $item)
                <article class="news-card">
                    <time datetime="{{ $item['date'] }}" class="news-card__date">{{ $item['date'] }}</time>
                    <span class="news-card__tag">{{ $item['tag'] }}</span>
                    <h3>{{ $item['title'] }}</h3>
                    <p>{{ $item['description'] }}</p>
                    <a href="#" class="news-card__link">Читать далее →</a>
                </article>
            @endforeach
        </div>

        <div class="news__more">
            <a href="#" class="btn btn--outline btn--large">Все новости</a>
        </div>
    </div>
</section>

<!-- Секция Контакты -->
@include('partials.contacts')

<!-- Футер -->
@endsection
@push('scripts')
<script>
    // JS для бургер-меню
    document.addEventListener('DOMContentLoaded', () => {
        const toggleBtn = document.querySelector('.nav__toggle');
        const mobileMenu = document.getElementById('mobileMenu');

        if (toggleBtn && mobileMenu) {
            toggleBtn.addEventListener('click', () => {
                const isExpanded = toggleBtn.getAttribute('aria-expanded') === 'true';

                toggleBtn.setAttribute('aria-expanded', !isExpanded);

                if (!isExpanded) {
                    mobileMenu.classList.add('active');
                } else {
                    mobileMenu.classList.remove('active');
                }
            });

            // Закрывать меню при клике на ссылку
            const mobileLinks = document.querySelectorAll('.nav__mobile-link');
            mobileLinks.forEach(link => {
                link.addEventListener('click', () => {
                    toggleBtn.setAttribute('aria-expanded', 'false');
                    mobileMenu.classList.remove('active');
                });
            });
        }

        // JS для FAQ аккордеона
        const faqItems = document.querySelectorAll('.faq-item');

        faqItems.forEach(item => {
            const button = item.querySelector('.faq-question');

            button.addEventListener('click', () => {
                // Закрыть другие при открытии одного
                faqItems.forEach(i => {
                    if (i !== item) {
                        i.classList.remove('active');
                        const btn = i.querySelector('.faq-question');
                        if (btn) btn.setAttribute('aria-expanded', 'false');
                    }
                });

                item.classList.toggle('active');

                const isExpanded = item.classList.contains('active');
                button.setAttribute('aria-expanded', isExpanded);
            });
        });
    });
</script>
@endpush
