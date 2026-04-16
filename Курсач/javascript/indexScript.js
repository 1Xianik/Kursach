// indexScript.js
(function() {
    "use strict";

    // ===== 1. ВАЛИДАЦИЯ ФОРМЫ =====
    const joinForm = document.querySelector('.form-join form');

    if (joinForm) {
        joinForm.addEventListener('submit', function(e) {
            const name  = document.getElementById('name')?.value.trim()  || '';
            const phone = document.getElementById('phone')?.value.trim() || '';
            const email = document.getElementById('email')?.value.trim() || '';

            if (!name || !phone || !email) {
                e.preventDefault();
                alert('⚠️ Пожалуйста, заполните имя, телефон и email.');
            }
        });
    }

    // ===== 2. ДРОПДАУН ЛИЧНОГО КАБИНЕТА =====
    const loginBtn = document.querySelector('.login-btn');
    const cabinetDrop = document.querySelector('.cabinet-drop');

    if (loginBtn && cabinetDrop) {
        loginBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const isVisible = cabinetDrop.style.display === 'block';
            document.querySelectorAll('.cabinet-drop').forEach(drop => {
                drop.style.display = 'none';
            });
            cabinetDrop.style.display = isVisible ? 'none' : 'block';
        });

        document.addEventListener('click', function(e) {
            if (!loginBtn.contains(e.target) && !cabinetDrop.contains(e.target)) {
                cabinetDrop.style.display = 'none';
            }
        });
    }

    // ===== 3. ПЛАВНЫЙ СКРОЛЛ =====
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

    // ===== 4. УВЕДОМЛЕНИЕ ПОСЛЕ ОТПРАВКИ =====
    const params = new URLSearchParams(window.location.search);
    const msg = params.get('success') || params.get('error') || params.get('info');
    if (msg) {
        alert(decodeURIComponent(msg));
        history.replaceState({}, '', window.location.pathname);
    }

    console.log('Главная страница загружена');
})();