<?php include 'inc/header.php'; ?>
    <section class="banner">
        <div class="content"> Мы онлайн магазин по продаже Норкотиков</div>
    </section>
    <section class="why-us">
        <div class="container">
            <h2 class="section-title">Почему нужно выбирать именно нас?</h2>

            <div class="advantages">
                <div class="advantage">Все котики привиты</div>
                <div class="advantage">Бесплатная вет помощь</div>
                <div class="advantage">Бесплатные прививки</div>
                <div class="advantage">Поддержка 24/7</div>
            </div>
        </div>
    </section>
    <section id="catalog" class="catalog">
        <div class="catalog-container">
            <h2 class="catalog-title">Наши норкотики</h2>

            <div class="catalog-grid">
                <div class="cat-card">
                    <div class="cat-photo">
                        <img src="foto/XSANAX.jpg" alt="котик">
                    </div>
                    <div class="cat-info">
                        <h3 class="cat-name">Ксаносик</h3>
                        <p class="cat-description">Мальчик, 3 месяца, привит, лоток приучен, любит бегать</p>
                    </div>
                </div>

                <div class="cat-card">
                    <div class="cat-photo">
                        <img src="foto/MEF.jpg" alt="Серый котик">
                    </div>
                    <div class="cat-info">
                        <h3 class="cat-name">Мефик</h3>
                        <p class="cat-description">Мальчик, 5 месяцев, очень ласковый</p>
                    </div>
                </div>

                <div class="cat-card">
                    <div class="cat-photo">
                        <img src="foto/GERICH.jpg" alt="Черный котик">
                    </div>
                    <div class="cat-info">
                        <h3 class="cat-name">Герич</h3>
                        <p class="cat-description">Мальчик, 1 год, спокойный, воспитанный, умный</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="reviews">
        <div class="reviews-container">
            <h2 class="reviews-title">Отзывы наших клиентов</h2>

            <div class="reviews-grid">

                <div class="review-card">
                    <div class="review-header">
                        <div class="review-avatar"></div>
                        <div class="reviewer-name">Эдуард Кичигин</div>
                    </div>
                    <div class="review-rating">⭐⭐⭐⭐⭐</div>
                    <p class="review-text">Заходил к вам в приют, норкотики очень понравились, зайду еще</p>
                </div>

               
                <div class="review-card">
                    <div class="review-header">
                        <div class="review-avatar"></div>
                        <div class="reviewer-name">Иван Золо</div>
                    </div>
                    <div class="review-rating">⭐</div>
                    <p class="review-text">Заказывал через ваш сайт норкотика, мне скинули координаты я так его и не
                        нашел. УЖАС А НЕ СЕРВИС!!! почему нельзя было отправить точку на карте!!!???</p>
                </div>

            
                <div class="review-card">
                    <div class="review-header">
                        <div class="review-avatar"></div>
                        <div class="reviewer-name">Ренат Автосервис Керч</div>
                    </div>
                    <div class="review-rating">⭐⭐⭐⭐⭐</div>
                    <p class="review-text">Купил котика по кличке мухомор, он понравился всей семье! Его сразу полюбили.
                        Советую данную компанию!</p>
                </div>
            </div>
        </div>
    </section>
    <section class="feedback" id="contact">
        <div class="feedback-container">
            <h2 class="feedback-title">Свяжитесь с нами</h2>

            <div class="feedback-content">
                <!-- Контактная информация -->
                <div class="form__contact">
                    <h3 class="contact-subtitle">Наши контакты</h3>

                    <div class="contact-item">
                        <div class="contact-icon"></div>
                        <div class="contact-text">
                            <div class="contact-label">Телефон</div>
                            <a href="tel:+79991234567" class="contact-link">+7 (666)666 66 66</a>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon"></div>
                        <div class="contact-text">
                            <div class="contact-label">Email</div>
                            <a href="mailto:norilskcats@mail.ru" class="contact-link">norcatiks@mail.ru</a>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon"></div>
                        <div class="contact-text">
                            <div class="contact-label">Режим работы</div>
                            <span class="contact-link">Ежедневно с 10:00 до 20:00</span>
                        </div>
                    </div>
                </div>

                <div class="form__submit">
                    <h3 class="contact-subtitle">Напишите нам</h3>

                    <form class="contact-form">
                        <div class="form-group">
                            <label class="form-label">Ваше имя</label>
                            <input type="text" class="form-input" placeholder="Завулон" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-input" placeholder="ivanzolo@mail.ru" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Телефон</label>
                            <input type="tel" class="form-input" placeholder="+7 (666) 666-66-66">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Сообщение</label>
                            <textarea class="form-textarea" placeholder="Напишите нам..." rows="4" required></textarea>
                        </div>

                        <button type="submit" class="submit-button">Отправить сообщение</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <section id="map" class="map">
    <div class="content">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1406.7275469523772!2d88.2182803771386!3d69.35483897229456!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x44ac5ea37580e149%3A0x6a409dbae1680632!2z0J3QvtGA0LjQu9GM0YHQuiwg0JrRgNCw0YHQvdC-0Y_RgNGB0LrQuNC5INC60YDQsNC5LCA2NjMzMDU!5e0!3m2!1sru!2sru!4v1773073237192!5m2!1sru!2sru"
         width="600" 
         height="450" 
         style="border:0;" 
         allowfullscreen="" 
         loading="lazy" 
         referrerpolicy="no-referrer-when-downgrade"></iframe>
         </div>
</section>
<?php include 'inc/footer.php'; ?>