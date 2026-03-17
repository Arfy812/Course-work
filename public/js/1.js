// Исправленный фрагмент 1.js
document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.querySelector('.nav__toggle');
    const mobileMenu = document.getElementById('mobileMenu');
    
    // Проверка, существуют ли элементы
    if (!toggleBtn || !mobileMenu) return;

    toggleBtn.addEventListener('click', () => {
        const isExpanded = toggleBtn.getAttribute('aria-expanded') === 'true';
        
        toggleBtn.setAttribute('aria-expanded', !isExpanded);
        
        // ИСПРАВЛЕНО: было 'is-active', стало 'active'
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
});

document.addEventListener('DOMContentLoaded', () => {
    const faqItems = document.querySelectorAll('.faq-item');
  
    faqItems.forEach(item => {
      const button = item.querySelector('.faq-question');
      
      button.addEventListener('click', () => {
        // Опционально: закрывать другие при открытии одного (аккордеон)
        // faqItems.forEach(i => {
        //   if (i !== item) i.classList.remove('active');
        // });
  
        item.classList.toggle('active');
        
        // Обновляем атрибут для доступности
        const isExpanded = item.classList.contains('active');
        button.setAttribute('aria-expanded', isExpanded);
      });
    });
  });

  