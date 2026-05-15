<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Услуги и цены - Приют Мурринск</title>
    <link rel="stylesheet" href="style2.css">
    <style>
      
        .table-page {
            padding: 60px 0;
            background: #f9f7f3;
            min-height: 80vh;
        }
        
        .table-container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        
        .page-title {
            text-align: center;
            font-size: 36px;
            color: #2d2b2a;
            margin-bottom: 10px;
        }
        
        .page-subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 40px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 30px 0;
            font-family: inherit;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 14px 20px;
            text-align: left;
        }
        
        th {
            background-color: #ff6b4a;
            color: white;
            font-weight: bold;
            font-size: 18px;
        }
        
        tr:nth-child(even) {
            background-color: #fef8f0;
        }
        
        tr:hover {
            background-color: #fff0e6;
        }
        
        .back-link {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 24px;
            background-color: #ff6b4a;
            color: white;
            text-decoration: none;
            border-radius: 30px;
            transition: 0.3s;
        }
        
        .back-link:hover {
            background-color: #e55a3b;
        }
        
        .note {
            background: #fef8f0;
            padding: 15px;
            border-left: 4px solid #ff6b4a;
            margin-top: 30px;
            font-size: 14px;
            color: #666;
        }
        
        @media (max-width: 768px) {
            .table-container {
                padding: 20px;
                margin: 20px;
            }
            th, td {
                padding: 10px;
                font-size: 14px;
            }
            .page-title {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>

    <header class="header">
        <div class="header__container">
            <a href="index2.php" class="header__logo">
                <span class="logo-text">Мурринск</span>
            </a>
            
            <button class="header__burger" id="burgerBtn">
                <span></span><span></span><span></span>
            </button>
            
            <nav class="header__nav" id="navMenu">
                <a href="index.html#about" class="nav__link">О нас</a>
                <a href="index.html#pets" class="nav__link">Питомцы</a>
                <a href="index.html#reviews" class="nav__link">Отзывы</a>
                <a href="index.html#contact" class="nav__link">Контакты</a>
                <a href="index.php" class="nav__link nav__link--highlight">Норильские коты</a>
                <a href="delivery.html" class="nav__link">Услуги и цены</a>
            </nav>
            
            <a href="index.html#contact" class="header__btn">Забрать кота</a>
        </div>
    </header>

    <main class="table-page">
        <div class="table-container">
            <h1 class="page-title"> Услуги и цены</h1>
            <p class="page-subtitle">Приют «Мурринск» — всё для вашего будущего любимца</p>
            
         
            <table>
                <!-- Заголовки таблицы -->
                <thead>
                    <tr>
                        <th>Услуга</th>
                        <th>Стоимость</th>
                        <th>Примечание</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td> Консультация по выбору кота</td>
                        <td><strong>Бесплатно</strong></td>
                        <td>—</td>
                    </tr>
                    <tr>
                        <td> Ветосмотр перед выдачей</td>
                        <td><strong>Бесплатно</strong></td>
                        <td>Входит в стоимость питомца</td>
                    </tr>
                    <tr>
                        <td> Оформление ветпаспорта</td>
                        <td><strong>Бесплатно</strong></td>
                        <td>—</td>
                    </tr>
                    <tr>
                        <td> Доставка котика по городу</td>
                        <td><strong>500 ₽</strong></td>
                        <td>В пределах Норильска</td>
                    </tr>
                    <tr>
                        <td> Доставка за город</td>
                        <td><strong>1500 ₽</strong></td>
                        <td>До 50 км от города</td>
                    </tr>
                    <tr>
                        <td> Подарочный набор (лежанка + миски + игрушка)</td>
                        <td><strong>1000 ₽</strong></td>
                        <td>По желанию</td>
                    </tr>
                    <tr>
                        <td>Корм на первый месяц</td>
                        <td><strong>800 ₽</strong></td>
                        <td>Премиум-класс</td>
                    </tr>
                    <tr>
                        <td>Страховка питомца на 3 месяца</td>
                        <td><strong>1200 ₽</strong></td>
                        <td>Льготная цена для наших хозяев</td>
                    </tr>
                </tbody>
            </table>
            

            <h3 style="margin-top: 40px;">Зоны доставки</h3>
            <table>
                <thead>
                    <tr>
                        <th>Район</th>
                        <th>Бесплатная доставка</th>
                        <th>Платная доставка</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Центральный • Октябрьский • Калининский</td>
                        <td>ОТ 800 ₽</td>
                        <td>200 ₽</td>
                    </tr>
                    <tr>
                        <td>Заельцовский • Железнодорожный • Дзержинский</td>
                        <td>ОТ 1000 ₽</td>
                        <td>300 ₽</td>
                    </tr>
                </tbody>
            </table>
            
            <div class="note">
                *При заказе котика стоимость доставки рассчитывается индивидуально.<br>
                 Акция: при выборе двух котиков — доставка бесплатно!*
            </div>
            
            <a href="index2.php" class="back-link">← Вернуться на главную</a>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer__grid">
                <div class="footer__col">
                    <h4 class="footer__title">Муррино</h4>
                    <p>Помогаем пушистым обрести дом с 2000 года</p>
                </div>
                <div class="footer__col">
                    <h4 class="footer__title">Навигация</h4>
                    <a href="index.html#about">О нас</a>
                    <a href="index.html#pets">Питомцы</a>
                    <a href="index.html#reviews">Отзывы</a>
                    <a href="delivery.php">Услуги и цены</a>
                </div>
                <div class="footer__col">
                    <h4 class="footer__title">Соцсети</h4>
                    <a href="https://t.me/murrinsk">Telegram</a>
                    <a href="https://instagram.com/murrinsk">Instagram</a>
                    <a href="https://vk.com/murrinsk">VKontakte</a>
                </div>
                <div class="footer__col">
                    <h4 class="footer__title">Контакты</h4>
                    <a href="tel:+79991234567">+7 (666) 666-66-66</a>
                    <a href="mailto:hello@murrino.ru">hello@murrino.ru</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        const burger = document.getElementById('burgerBtn');
        const nav = document.getElementById('navMenu');
        burger?.addEventListener('click', () => {
            burger.classList.toggle('active');
            nav.classList.toggle('active');
        });
    </script>

</body>

</html>