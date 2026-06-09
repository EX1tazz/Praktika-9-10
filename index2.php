<?php include 'inc/header2.php'; ?>
<section class="hero">
        <div class="hero__overlay"></div>
        <div class="hero__content content">
            <h1 class="hero__title">ПРИЮТ <span>МУРРИНСК</span></h1>
            <p class="hero__subtitle">Каждый кот заслуживает дом и вкусняхи</p>
            <div class="hero__stats">
                <div class="stat"><span class="stat__number">127</span><span class="stat__label">найдено домов</span></div>
                <div class="stat"><span class="stat__number">34</span><span class="stat__label">сейчас ждут</span></div>
                <div class="stat"><span class="stat__number">666 лет</span><span class="stat__label">помогаем</span></div>
            </div>
            <a href="#pets" class="hero__btn">Выбрать котика →</a>
        </div>
    </section>

    <section id="about" class="features">
        <div class="container">
            <h2 class="section-title">Почему <span>мы</span>?</h2>
            <div class="features__grid content">
                <div class="feature__card">
                    <div class="feature__icon"></div>
                    <h3>Домашний уют</h3>
                    <p>Коты живут в домашних условиях, а не в клетках</p>
                </div>
                <div class="feature__card">
                    <div class="feature__icon"></div>
                    <h3>Полное здоровье</h3>
                    <p>Все привиты, стерилизованы, с ветпаспортом</p>
                </div>
                <div class="feature__card">
                    <div class="feature__icon"></div>
                    <h3>Подбор под вас</h3>
                    <p>Поможем выбрать характер идеально подходящий</p>
                </div>
                <div class="feature__card">
                    <div class="feature__icon"></div>
                    <h3>Подарок хозяину</h3>
                    <p>Лежанка, миски и корм на первый месяц</p>
                </div>
            </div>
        </div>
    </section>

    <section id="pets" class="gallery">
        <div class="container">
            <h2 class="section-title">Наши <span>котики</span></h2>
            <p class="section-subtitle">Каждый из них ждёт именно тебя</p>
            
            <div class="gallery__grid content">
                <div class="gallery__item">
                    <img src="foto/KITAY.jpeg" alt="Британец короткошерстный">
                    <div class="gallery__overlay">
                        <h3>Злодей Британец</h3>
                        <p>3 месяца • игривый</p>
                        <span class="gallery__price">3000₽</span>
                        <button class="gallery__btn" data-cat="Британец короткошерстный">Хочу!</button>
                    </div>
                </div>
                <div class="gallery__item">
                    <img src="foto/YELLO.jpeg" alt="YELLO">
                    <div class="gallery__overlay">
                        <h3>YELLO</h3>
                        <p>5 месяцев • ласковый</p>
                        <span class="gallery__price">3500₽</span>
                        <button class="gallery__btn" data-cat="YELLO">Хочу!</button>
                    </div>
                </div>
                <div class="gallery__item">
                    <img src="foto/PUFIK.jpeg" alt="PUFIK">
                    <div class="gallery__overlay">
                        <h3>PUFIK</h3>
                        <p>1 год • умный</p>
                        <span class="gallery__price">2500₽</span>
                        <button class="gallery__btn" data-cat="PUFIK">Хочу!</button>
                    </div>
                </div>
                <div class="gallery__item gallery__item--more">
                    <a href="pr3.php" class="more-link-block">
                        <span></span>
                        <p>Смотреть всех<br>норкотиков</p>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="reviews" class="testimonials">
        <div class="container">
            <h2 class="section-title">Что говорят <span>наши покупатели</span></h2>
            <div class="testimonials__slider content">
                <div class="testimonials__track" id="reviewsTrack">
                    <div class="testimonial__card">
                        <div class="testimonial__avatar"></div>
                        <h4>Дмитрий Кружков</h4>
                        <div class="rating">★★★★★</div>
                        <blockquote>"Забрал Злодея британца домой. Котик сразу освоился и сказал ночью что мне никто не поверит, очень благодарен приюту!"</blockquote>
                    </div>
                    <div class="testimonial__card">
                        <div class="testimonial__avatar"></div>
                        <h4>Ремонт стиралок Уфа</h4>
                        <div class="rating">★★★★★</div>
                        <blockquote>"Yello, очень грустный кот."</blockquote>
                    </div>
                    <div class="testimonial__card">
                        <div class="testimonial__avatar"></div>
                        <h4>Тимофей Каз</h4>
                        <div class="rating">★★★★★</div>
                        <blockquote>"PUFIK стал пофигистом. Умный, воспитанный кот."</blockquote>
                    </div>
                </div>
                <button class="slider__btn prev" id="prevBtn">‹</button>
                <button class="slider__btn next" id="nextBtn">›</button>
            </div>
        </div>
    </section>

    <section id="contact" class="contact">
        <div class="container">
            <div class="contact__card">
                <h2 class="contact__title">ГОТОВ ЗАБРАТЬ КОТА?</h2>
                <div class="contact__phone">
                    <span class="phone__icon"></span>
                    <a href="tel:+79991234567" class="phone__number">+7 (666) 666-66-66</a>
                </div>
                <p class="contact__or">или оставь заявку — мы перезвоним сами</p>
                
                <form action="feedback.php" method="post" enctype="multipart/form-data" class="contact__form" id="contactForm">
                    <div class="form__contact">
                        <input type="text" name="user-name" id="user-name" placeholder="Ваше имя" required>
                        <input type="tel" name="tel-number" id="tel-number" placeholder="Номер телефона" title="например, 89041041706" required>
                    </div>

                    <div class="form__download">
                        <span>ЕСТЬ ФОТО ПРИМЕРА?</span>
                        <label for="download">ЗАГРУЖАЙ ЗДЕСЬ</label>
                        <input type="file" id="download" name="download" accept=".png, .jpg, .jpeg">
                    </div>

                    <div class="form__submit">
                        <div class="checkbox-wrapper">
                            <input type="checkbox" name="personal" id="personal" required>
                            <label for="personal">Я СОГЛАСЕН НА ОБРАБОТКУ ПЕРСОНАЛЬНЫХ ДАННЫХ</label>
                        </div>
                        <input type="submit" value="ПООБЩАТЬСЯ">
                    </div>
                </form>
            </div>
        </div>
    </section>

    <section class="map-section">
        <div class="container">
            <h2 class="section-title">Мы на <span>карте</span></h2>
            <div class="map__wrapper">
                <div class="map__address">
                    <span class="address__icon">📍</span>
                    Мурино, ул. Ереси. дом 67.
                </div>
                <div class="map__frame">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d10057.933602460795!2d30.429361736870895!3d60.047770995696624!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4697cccc4e9d14e1%3A0x82b719baf6106524!2z0JzRg9GA0LjQvdC-LCDQm9C10L3QuNC90LPRgNCw0LTRgdC60LDRjyDQvtCx0Lsu!5e0!3m2!1sru!2sru!4v1774279637787!5m2!1sru!2sru" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </section>
<?php include 'inc/footer2.php'; ?>