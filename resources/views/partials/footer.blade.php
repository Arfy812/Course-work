<footer class="footer" role="contentinfo">
    <div class="container footer__grid">
        <div class="footer__col">
            <div class="logo logo--footer">
                <img src="{{ asset('images/17715282504ec1 (1)-Photoroom.png') }}" alt="">
                <div class="logo__text">
                    <strong>МУП «Водоканал»</strong>
                    <small>Сергиев Посад</small>
                </div>
            </div>
            <p class="infoo">Обеспечиваем чистую воду с 1923 года</p>
            <div class="footer__contacts">
                <p>Тел: <a href="tel:+74993023224">+7 (499) 302-32-24</a></p>
                <p>E-mail: <a href="mailto:info@spvodokanal.ru">info@spvodokanal.ru</a></p>
                <p>Московская обл., г. Сергиев Посад, ул. Глинки д.2</p>
            </div>

            <div class="footer__social">
                <span class="footer__social-label">Мы в соцсетях:</span>
                <div class="social-links" role="navigation" aria-label="Социальные сети">
                    <a href="https://vk.com/spvodokanal"
                       class="social-link social-link--vk"
                       target="_blank"
                       rel="noopener noreferrer"
                       aria-label="ВКонтакте">
                        <img src="{{ asset('images/icons8-вконтакте-64.png') }}"
                             alt="ВКонтакте"
                             class="social-icon"
                             width="24"
                             height="24"
                             loading="lazy">
                    </a>

                    <a href="https://t.me/mupvodokanalsp"
                       class="social-link social-link--telegram"
                       target="_blank"
                       rel="noopener noreferrer"
                       aria-label="Telegram">
                        <img src="{{ asset('images/icons8-телеграм-64.png') }}"
                             alt="Telegram"
                             class="social-icon"
                             width="24"
                             height="24"
                             loading="lazy">
                    </a>
                </div>
            </div>
        </div>

        <div class="footer__col">
            <h4>Абонентам</h4>
            <ul>
                <li><a href="#">Тарифы</a></li>
                <li><a href="#">Графики работы</a></li>
                <li><a href="#">Вопросы и ответы</a></li>
                <li><a href="#">Бланки документов</a></li>
            </ul>
        </div>

        <div class="footer__col">
            <h4>Информация</h4>
            <ul>
                <li><a href="#">О предприятии</a></li>
                <li><a href="#">Экология</a></li>
                <li><a href="#">Вакансии</a></li>
                <li><a href="#">Контакты</a></li>
            </ul>
        </div>

        <div class="footer__col">
            <h4>Партнёры</h4>
            <ul>
                <li><a href="https://arki.mosreg.ru/">ГКУ МО АРКИ</a></li>
                <li><a href="https://xn--90aijkdmaud0d.xn--p1ai/">МосОблЕИРЦ</a></li>
                <li><a href="https://mosreg.ru/">Правительство МО</a></li>
            </ul>
        </div>
    </div>

    <div class="footer__bottom">
        <div class="container">
            <p>&copy; {{ date('Y') }} МУП «Водоканал» Сергиев Посад. Все права защищены.</p>
        </div>
    </div>
</footer>
