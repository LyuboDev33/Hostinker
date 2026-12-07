<!-- footer-area -->
<footer class="footer__area-three">
    <div class="shape">
        <img src="{{ asset('assets/img/images/footer_shape.png') }}" alt="">
    </div>

    <div class="container">

  

        <div class="footer__top footer__top-three">
            <div class="footer__top-inner-three">
                <div class="row">

                    <!-- About HostFox -->
                    <div class="col-lg-4 col-md-6">
                        <div class="footer__widget">
                            <div class="footer__logo mb-15">
                                <a href="{{ url('/') }}">
                                    <img src="{{ asset('assets/img/logo/hostfox-purple.png') }}" alt="HostFox">
                                </a>
                            </div>

                            <div class="footer__content footer__content-three">
                                <p>HostFox предлага модерни, сигурни и надеждни хостинг решения, създадени за нуждите на вашия бизнес.</p>
                            </div>

                            <div class="footer__social footer__social-three">
                                <span class="title">Последвайте ни</span>

                                <ul class="list-wrap">
                                    <li>
                                        <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                                            <i class="fab fa-facebook"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                                            <i class="fab fa-instagram"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                                            <i class="fab fa-youtube"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Hosting services -->
                    <div class="col-lg-2 col-md-6">
                        <div class="footer__widget footer__widget-three">
                            <h4 class="footer__widget-title">Хостинг услуги</h4>

                            <div class="footer__link">
                                <ul class="list-wrap">
                                    <li>
                                        <a href="{{ url('/hosting/shared') }}">Споделен хостинг</a>
                                    </li>
                                    <li>
                                        <a href="{{ url('/hosting/wordpress') }}">WordPress хостинг</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Domain services -->
                    <div class="col-lg-3 col-md-6">
                        <div class="footer__widget footer__widget-three">
                            <h4 class="footer__widget-title">Домейни</h4>

                            <div class="footer__link">
                                <ul class="list-wrap">
                                    <li>
                                        <a href="{{ url('/domains') }}">Търсене на домейн</a>
                                    </li>
                                    <li>
                                        <a href="{{ url('/domains') }}">Регистрация на домейн</a>
                                    </li>
                                    <li>
                                        <a href="{{ url('/domains/transfer') }}">Трансфер на домейн</a>
                                    </li>
                                    <li>
                                        <a href="{{ url('/domains/pricing') }}">Цени на домейни</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Privacy and security -->
                    <div class="col-lg-3 col-md-6">
                        <div class="footer__widget footer__widget-three">
                            <h4 class="footer__widget-title">Поверителност и сигурност</h4>

                            <div class="footer__link">
                                <ul class="list-wrap">
                                    <li>
                                        <a href="{{ route('legal.conditions') }}">Общи условия</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('legal.privacy') }}">Политика за поверителност</a>
                                    </li>
                                    <li>
                                        <a href="{{ url('/contact') }}">Контакти и съдействие</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('login') }}">Вход в клиентския панел</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('register') }}">Създаване на акаунт</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div>


        </div>
    </div>

    <!-- Footer bottom -->
    <div class="footer__bottom footer__bottom-three">
        <div class="container">
            <div class="row">

                <div class="col-lg-6 order-0 order-lg-2">
                    <div class="footer__bottom-menu">
                        <ul class="list-wrap">
                            <li>
                                <a href="{{ route('legal.conditions') }}">Общи условия</a>
                            </li>
                            <li>
                                <a href="{{ route('legal.privacy') }}">Политика за поверителност</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="copy-right-text">
                        <p>&copy; {{ date('Y') }} <span>HostFox</span>. Всички права запазени.</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</footer>
<!-- footer-area-end -->
