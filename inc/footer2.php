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
                <a href="#about">О нас</a>
                <a href="#pets">Питомцы</a>
                <a href="#reviews">Отзывы</a>
                <a href="index.php">Норильские коты</a>
                <a href="devilery.php">Услуги и цены</a>
            </div>
            <div class="footer__col">
                <h4 class="footer__title">Соцсети</h4>
                <a href="https://t.me/murrinsk">
                    <img src="/foto/Telegram.png" alt="Telegram" style="width: 20px; height: 20px;"> Телеграм
                </a>
                <a href="https://instagram.com/murrinsk">
                    <img src="/foto/inst.jpg" alt="Instagram" style="width: 20px; height: 20px;"> Instagram
                </a>
                <a href="https://vk.com/murrinsk">
                    <img src="/foto/Vk.png" alt="VKontakte" style="width: 20px; height: 20px;"> vk
                </a>
                <a href="https://wa.me/79991234567">
                    <img src="/foto/wp.png" alt="WhatsApp" style="width: 20px; height: 20px;"> whatsapp 
                </a>
            </div>
            <div class="footer__col">
                <h4 class="footer__title">Контакты</h4>
                <a href="tel:+79991234567">+7 (666) 666-66-66</a>
                <a href="mailto:hello@murrino.ru">hello@murrino.ru</a>
                <span>Ежедневно 10:00–20:00</span>
            </div>
        </div>
        <div class="footer__bottom"></div>
    </div>
</footer>

<script>
    // JavaScript для бургер-меню
    const burger = document.getElementById('burgerBtn');
    const nav = document.getElementById('navMenu');
    burger?.addEventListener('click', () => {
        burger.classList.toggle('active');
        nav.classList.toggle('active');
    });

    // Слайдер отзывов
    const track = document.getElementById('reviewsTrack');
    const prev = document.getElementById('prevBtn');
    const next = document.getElementById('nextBtn');
    let currentIndex = 0;
    const cards = document.querySelectorAll('.testimonial__card');
    let cardsPerView = window.innerWidth >= 768 ? 2 : 1;
    
    function updateCarousel() {
        if (!track || cards.length === 0) return;
        const cardWidth = cards[0]?.offsetWidth + 30 || 350;
        track.style.transform = `translateX(-${currentIndex * cardWidth}px)`;
    }
    
    next?.addEventListener('click', () => {
        cardsPerView = window.innerWidth >= 768 ? 2 : 1;
        if (currentIndex < cards.length - cardsPerView) currentIndex++;
        else currentIndex = 0;
        updateCarousel();
    });
    
    prev?.addEventListener('click', () => {
        cardsPerView = window.innerWidth >= 768 ? 2 : 1;
        if (currentIndex > 0) currentIndex--;
        else currentIndex = Math.max(0, cards.length - cardsPerView);
        updateCarousel();
    });
    
    window.addEventListener('resize', () => {
        cardsPerView = window.innerWidth >= 768 ? 2 : 1;
        updateCarousel();
    });
    
    setTimeout(updateCarousel, 100);

    // Форма
    const form = document.getElementById('contactForm');
    if (form) {
        form.addEventListener('submit', (e) => {
            const checkbox = document.getElementById('personal');
            if (checkbox && !checkbox.checked) {
                e.preventDefault();
                alert('Пожалуйста, согласитесь на обработку персональных данных');
                return false;
            }
        });
    }
    
    // Кнопки "Хочу!"
    document.querySelectorAll('.gallery__btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const catName = btn.getAttribute('data-cat') || 'котика';
            alert(`Вы выбрали ${catName}! Заполните форму, и мы свяжемся с вами 💕`);
            document.getElementById('contact')?.scrollIntoView({ behavior: 'smooth' });
        });
    });
</script>
</body>
</html>