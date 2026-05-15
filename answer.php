<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Спасибо | Приют Мурринск</title>
    <link rel="stylesheet" href="style2.css">
</head>

<body>

    <header class="header">
        <div class="header__container">
            <a href="index.php" class="header__logo">
                <img src="jupa.jpeg" alt="Приют Мурринск" class="logo-img" style="height: 150px;">
                <span class="logo-text"></span>
            </a>
            
            <button class="header__burger" id="burgerBtn">
                <span></span><span></span><span></span>
            </button>
            
            <nav class="header__nav" id="navMenu">
                 <a href="#about" class="nav__link">О нас</a>
                <a href="#pets" class="nav__link">Питомцы</a>
                <a href="#reviews" class="nav__link">Отзывы</a>
                <a href="#contact" class="nav__link">Контакты</a>
                <a href="index.php" class="nav__link nav__link--highlight">Норильские коты</a>
                <a href="devilery.php" class="nav__link">Услуги и цены</a>
            </nav>
            
            <a href="#contact" class="header__btn">Забрать кота</a>
        </div>
    </header>

    <main>
        <section class="answer">
            <div class="container">
                <div class="answer__card">
                    <h2>СПАСИБО ЗА ОБРАЩЕНИЕ!</h2>
                    <h3>МЫ СВЯЖЕМСЯ С ВАМИ В БЛИЖАЙШЕЕ ВРЕМЯ!</h3>
                    <a href="pr4.html" class="answer__btn">Вернуться на главную</a>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer__grid">
                <div class="footer__col">
                    <h4 class="footer__title">Муррино</h4>
                    <p>Помогаем пушистым обрести дом с 2000 года</p>
                    <p class="footer__copyright">ООО. Я БОСС ЦИАН УРАН БИОС ГЫЫЫ.<br>Все права защищены</p>
                </div>
                <div class="footer__col">
                    <h4 class="footer__title">Навигация</h4>
                    <a href="#about" class="nav__link">О нас</a>
                <a href="#pets" class="nav__link">Питомцы</a>
                <a href="#reviews" class="nav__link">Отзывы</a>
                    <a href="index.php">Норильские коты</a>
                    <a href="delivery.php">Услуги и цены</a>
                </div>
                <div class="footer__col">
                    <h4 class="footer__title">Соцсети</h4>
                    <a href="https://t.me/murrinsk">
                        <img src="Telegram.png" alt="Telegram" style="width: 20px; height: 20px;"> Телеграм
                    </a>
                    <a href="https://instagram.com/murrinsk">
                        <img src="inst.jpg" alt="Instagram" style="width: 20px; height: 20px;"> Instagram
                    </a>
                    <a href="https://vk.com/murrinsk">
                        <img src="vk.png" alt="VKontakte" style="width: 20px; height: 20px;"> vk
                    </a>
                    <a href="https://wa.me/79991234567">
                        <img src="wp.png" alt="WhatsApp" style="width: 20px; height: 20px;"> whatsapp 
                    </a>
                </div>
                <div class="footer__col">
                    <h4 class="footer__title">Контакты</h4>
                    <a href="tel:+79991234567">+7 (666) 666-66-66</a>
                    <a href="mailto:hello@murrino.ru">hello@murrino.ru</a>
                    <span>Ежедневно 10:00–20:00</span>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Бургер-меню
        const burger = document.getElementById('burgerBtn');
        const nav = document.getElementById('navMenu');
        burger?.addEventListener('click', () => {
            burger.classList.toggle('active');
            nav.classList.toggle('active');
        });
    </script>
</body>

</html>