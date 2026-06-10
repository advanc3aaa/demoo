<?php include_once "./session.php"; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Водить.РФ — Курсы вождения речного транспорта</title>
</head>
<body>
    <?php include "./nav.php"; ?>

    <h2>Добро пожаловать на портал Водить.РФ</h2>
    <p style="color: #1a5276;">Запишитесь на курсы обучения вождению речного транспорта: катера, круизные лайнеры и яхты.</p>

    <!-- Слайдер -->
    <div class="slider-container">
        <img class="active" src="https://images.unsplash.com/photo-1567416661576-659e35aa4f51?w=900&q=80" alt="Катер">
        <img src="https://images.unsplash.com/photo-1505118380757-91f5f5632de0?w=900&q=80" alt="Яхта">
        <img src="https://images.unsplash.com/photo-1548438294-1ad5d5f4f063?w=900&q=80" alt="Круизный лайнер">
        <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=900&q=80" alt="Река">

        <button class="slider-btn prev" onclick="changeSlide(-1)">❮</button>
        <button class="slider-btn next" onclick="changeSlide(1)">❯</button>

        <div class="slider-dots" id="dots"></div>
    </div>

    <div style="display: flex; gap: 15px; flex-wrap: wrap; margin-top: 5px;">
        <div style="flex:1; min-width:180px; background:white; padding:15px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.08);">
            <strong style="color:#0a3d62;">⛵ Катер</strong>
            <p style="font-size:0.85em; color:#666; margin-top:5px;">Базовый курс управления моторным катером на реке</p>
        </div>
        <div style="flex:1; min-width:180px; background:white; padding:15px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.08);">
            <strong style="color:#0a3d62;">🚢 Круизный лайнер</strong>
            <p style="font-size:0.85em; color:#666; margin-top:5px;">Профессиональный курс для речных круизных судов</p>
        </div>
        <div style="flex:1; min-width:180px; background:white; padding:15px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.08);">
            <strong style="color:#0a3d62;">⛵ Яхта</strong>
            <p style="font-size:0.85em; color:#666; margin-top:5px;">Курс парусной и моторной яхты, управление в любых условиях</p>
        </div>
    </div>

    <script>
        const images = document.querySelectorAll('.slider-container img');
        const dotsContainer = document.getElementById('dots');
        let current = 0;
        let interval;

        images.forEach((_, i) => {
            const dot = document.createElement('div');
            dot.className = 'slider-dot' + (i === 0 ? ' active' : '');
            dot.onclick = () => { goTo(i); resetInterval(); };
            dotsContainer.appendChild(dot);
        });

        function goTo(index) {
            images[current].classList.remove('active');
            document.querySelectorAll('.slider-dot')[current].classList.remove('active');
            current = (index + images.length) % images.length;
            images[current].classList.add('active');
            document.querySelectorAll('.slider-dot')[current].classList.add('active');
        }

        function changeSlide(step) {
            goTo(current + step);
            resetInterval();
        }

        function resetInterval() {
            clearInterval(interval);
            interval = setInterval(() => goTo(current + 1), 3000);
        }

        resetInterval();
    </script>
</body>
</html>
