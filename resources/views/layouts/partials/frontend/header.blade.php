<!-- Header area -->
<header class="transparent-header">

    <div id="header-fixed-height"></div>

    <div id="sticky-header" class="tg-header__area tg-header__area-two">
        <div class="container-md p-0 m-0 px-sm-3 mx-sm-auto">
            <div class="d-flex">
                <div class="col-12">
                    <div class="tgmenu__wrap">
                        <nav class="tgmenu__nav">

                            <div class="tgmenu__navbar-wrap tgmenu__main-menu">

                                <div class="logo d-flex align-items-center">
                                    <x-logo width="180" mobileWidth="200" />
                                </div>

                                <ul class="navigation d-none d-lg-flex">

                                    <li><a href="/">Начало</a></li>

                                    <li class="menu-item-has-children tg-mega-menu-has-children">
                                        <a>Хостинг</a>

                                        <div class="tg-mega-menu-wrap tg-mega-menu-wrap-two">
                                            <div class="tg-mega-menu-left-side">

                                                <h5 class="mega-menu-title mega-menu-title-two">
                                                    НАДЕЖДЕН ХОСТИНГ ПЛАН
                                                </h5>

                                                <div class="row gutter-y-24 flex-column">

                                                    <div class="col-lg-12">
                                                        <div class="mega-menu-item-two">
                                                            <a href="{{ route('hosting.shared') }}">
                                                                <div class="icon">
                                                                    <img src="/assets/img/icon/hosting_icon04.svg"
                                                                        alt="Хостинг планове">
                                                                </div>

                                                                <div class="content">
                                                                    <strong class="title">Хостинг планове</strong>

                                                                    <span>Открийте бърз, надежден и сигурен хостинг,
                                                                        съобразен с нуждите на вашия уебсайт.</span>

                                                                    <span class="mega-menu-hosting-btn">
                                                                        Разгледай плановете
                                                                        <i class="fa-solid fa-arrow-right"></i>
                                                                    </span>
                                                                </div>
                                                            </a>
                                                        </div>
                                                    </div>

                                                    {{-- <div class="col-lg-12">
                                                        <div class="mega-menu-item-two">
                                                            <a href="{{ route('hosting.wordpress') }}">
                                                                <div class="icon">
                                                                    <img src="/assets/img/icon/hosting_icon02.svg" alt="icon">
                                                                </div>
                                                                <div class="content">
                                                                    <strong class="title">WordPress хостинг</strong>
                                                                    <span>Доставчиците на WordPress хостинг предлагат оптимизиран, сигурен и високопроизводителен хостинг</span>
                                                                </div>
                                                            </a>
                                                        </div>
                                                    </div> --}}

                                                </div>
                                            </div>
                                        </div>
                                    </li>

                                    <li class="menu-item-has-children tg-mega-menu-has-children">
                                        <a>Домейн</a>

                                        <div class="tg-mega-menu-wrap tg-mega-menu-wrap-three">

                                            <div class="tg-mega-menu-left-side-two">

                                                <h5 class="mega-menu-title mega-menu-title-two">ДОМЕЙН</h5>

                                                <div class="mega-menu-item-wrap">

                                                    <div class="mega-menu-item-two mega-menu-item-three">
                                                        <a href="{{ route('domain') }}">
                                                            <div class="icon">
                                                                <img src="/assets/img/icon/domain_icon01.svg"
                                                                    alt="icon">
                                                            </div>
                                                            <div class="content">
                                                                <strong class="title">Търсене на домейн</strong>
                                                                <span>Потърсете своя първи домейн и го
                                                                    регистрирайте</span>
                                                            </div>
                                                        </a>
                                                    </div>

                                                    <div class="mega-menu-item-two mega-menu-item-three">
                                                        <a href="{{ route('domain.transfer') }}">
                                                            <div class="icon">
                                                                <img src="/assets/img/icon/domain_icon02.svg"
                                                                    alt="icon">
                                                            </div>
                                                            <div class="content">
                                                                <strong class="title">Трансфер на домейн</strong>
                                                                <span>Вече имате домейн? Прехвърлете го към
                                                                    HostFox</span>
                                                            </div>
                                                        </a>
                                                    </div>

                                                    <div class="mega-menu-item-two mega-menu-item-three">
                                                        <a href="{{ route('domain.migration') }}">
                                                            <div class="icon">
                                                                <img src="/assets/img/icon/domain_icon03.svg"
                                                                    alt="icon">
                                                            </div>
                                                            <div class="content">
                                                                <strong class="title">Мигрирайте вашия уебсайт</strong>
                                                                <span>Доставчиците на VPS хостинг предлагат мащабируеми,
                                                                    сигурни и високопроизводителни решения</span>
                                                            </div>
                                                        </a>
                                                    </div>

                                                </div>
                                            </div>

                                            {{-- <div class="tg-mega-menu-right-side-two">

                                                <h5 class="mega-menu-title mega-menu-title-two">
                                                    ОФЕРТА ЗА WORDPRESS ХОСТИНГ
                                                </h5>

                                                <div class="reliable__box">
                                                    <h2 class="title">Надежден управляван WordPress хостинг</h2>

                                                    <p>Надеждна, бърза и винаги отзивчива, тази хостинг компания промени вашия бизнес с отлична наличност,</p>

                                                    <a href="{{ route('hosting.wordpress') }}" class="tg-btn tg-border-btn-four">
                                                        Вижте цените
                                                        <i class="fa-solid fa-arrow-right"></i>
                                                    </a>

                                                    <img src="/assets/img/images/reliable_shape.svg" alt="shape" class="shape">
                                                </div>

                                            </div> --}}
                                        </div>
                                    </li>

                                    <li><a href="{{ route('contact') }}">Контакти</a></li>
                                    <li><a href="{{ route('about') }}">За нас</a></li>

                                </ul>

                            </div>

                            <!-- Desktop authentication -->
                            <div class="tgmenu__action tgmenu__action-two d-none d-xl-block">

                                <ul class="list-wrap">

                                    @auth
                                        <li class="header-btn">
                                            <a href="{{ route('dashboard') }}" class="tg-btn tg-btn-two">
                                                <i class="fa-solid fa-right-to-bracket"></i>
                                                Акаунт
                                            </a>
                                        </li>
                                    @else
                                        <li class="header-btn">
                                            <a href="{{ route('login') }}" class="tg-btn tg-btn-two">
                                                <i class="fa-solid fa-right-to-bracket"></i>
                                                Вход
                                            </a>
                                        </li>

                                        <li class="header-btn">
                                            <a href="{{ route('register') }}" class="tg-btn tg-btn-two">
                                                <i class="fa-solid fa-right-to-bracket"></i>
                                                Регистрация
                                            </a>
                                        </li>
                                    @endauth

                                </ul>

                            </div>

                            <!-- Shopping cart -->
                            <a href="{{ route('domain.cart') }}" class="header-cart">
                                <i class="fa-solid fa-basket-shopping header-cart__icon"></i>
                                <span class="header-cart__count">
                                    {{ session()->has('cart.domain') ? 1 : 0 }}
                                </span>
                            </a>

                            <!-- Mobile hamburger -->
                            <button type="button" class="hf-mobile-toggler" aria-label="Отвори менюто"
                                aria-expanded="false">
                                <i class="fa-solid fa-bars"></i>
                            </button>

                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div class="hf-mobile-menu">

        <div class="hf-mobile-header">
            <x-logo width="200" mobileWidth="180" />

            <button type="button" class="hf-mobile-close" aria-label="Затвори менюто">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <nav>
            <ul class="hf-mobile-navigation">

                <li>
                    <a href="/">Начало</a>
                </li>

                <li>
                    <button type="button" class="hf-mobile-dropdown" aria-expanded="false">
                        Хостинг
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>

                    <ul class="hf-mobile-submenu">
                        <li>
                            <a href="{{ route('hosting.shared') }}">Хостинг планове</a>
                        </li>
                        {{-- <li>
                            <a href="{{ route('hosting.wordpress') }}">WordPress хостинг</a>
                        </li> --}}
                    </ul>
                </li>

                <li>
                    <button type="button" class="hf-mobile-dropdown" aria-expanded="false">
                        Домейн
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>

                    <ul class="hf-mobile-submenu">
                        <li>
                            <a href="{{ route('domain') }}">Търсене на домейн</a>
                        </li>
                        <li>
                            <a href="{{ route('domain.transfer') }}">Трансфер на домейн</a>
                        </li>
                        <li>
                            <a href="{{ route('domain.migration') }}">Мигрирайте вашия уебсайт</a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="{{ route('contact') }}">Контакти</a>
                </li>

                <li>
                    <a href="{{ route('about') }}">За нас</a>
                </li>

            </ul>
        </nav>

        <div class="hf-mobile-actions">

            @auth
                <a href="{{ route('dashboard') }}" class="tg-btn tg-btn-two">
                    <i class="fa-solid fa-user"></i>
                    Табло за управление
                </a>
            @else
                <a href="{{ route('login') }}" class="tg-btn tg-btn-two">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    Вход
                </a>

                <a href="{{ route('register') }}" class="tg-btn tg-btn-two">
                    <i class="fa-solid fa-user-plus"></i>
                    Регистрация
                </a>
            @endauth

        </div>

    </div>

    <div class="hf-mobile-backdrop"></div>
    <!-- End Mobile Menu -->

</header>
<!-- Header area end -->
