(function() {
    "use strict";

    const demoForm = document.getElementById('demoForm');
    const demoMessage = document.getElementById('demoMessage');

    if (demoForm) {
        demoForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const name = document.getElementById('demoName')?.value.trim() || '';
            const email = document.getElementById('demoEmail')?.value.trim() || '';
            const phone = document.getElementById('demoPhone')?.value.trim() || '';

            if (!name || !email || !phone) {
                demoMessage.innerHTML = '<i class="fas fa-exclamation-circle"></i> Пожалуйста, заполните имя, email и телефон.';
                demoMessage.style.color = '#b35e5e';
            } else if (!email.includes('@') || !email.includes('.')) {
                demoMessage.innerHTML = '<i class="fas fa-exclamation-circle"></i> Введите корректный email.';
                demoMessage.style.color = '#b35e5e';
            } else {
                demoMessage.innerHTML = '<i class="fas fa-check-circle"></i> Форма валидна. Отправка на PHP (эмуляция). Спасибо!';
                demoMessage.style.color = '#2b6c62';
            }
        });
    }

    const loginBtn = document.querySelector('.login-btn');
    const cabinetDrop = document.querySelector('.cabinet-drop');

    if (loginBtn && cabinetDrop) {
        loginBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            cabinetDrop.style.display = cabinetDrop.style.display === 'block' ? 'none' : 'block';
        });
        document.addEventListener('click', function(e) {
            if (!loginBtn.contains(e.target) && !cabinetDrop.contains(e.target)) {
                cabinetDrop.style.display = 'none';
            }
        });
    }
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            }
        });
    });

    console.log('✅ Типовая страница загружена');
})();