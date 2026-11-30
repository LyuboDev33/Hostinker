<x-frontend>

    @section('SEO')
        <!-- Primary Meta Tags -->
        <title>Регистрация на Домейн | Проверка и Купуване на Домейни</title>
        <meta name="description"
            content="Проверете дали желаният домейн е свободен и го регистрирайте бързо и лесно. Изберете между популярни домейн разширения като .com, .net, .org, .eu, .tech и други.">
        <meta name="keywords"
            content="регистрация на домейн, купуване на домейн, проверка на домейн, свободен домейн, домейни, домейн име, регистрация на домейни, проверка за свободен домейн, .com домейн, .eu домейн, .net домейн, DNS управление">

        <!-- Open Graph / Facebook -->
        <meta property="og:title" content="Регистрация на Домейн | Проверка и Купуване на Домейни">
        <meta property="og:description"
            content="Намерете подходящия домейн за вашия сайт. Проверете свободен ли е желаният домейн, изберете разширение и го регистрирайте лесно онлайн.">
        <meta property="og:url" content="{{ route('domain') }}">
        <meta property="og:image" content="{{ asset('assets/img/images/domain_img.jpg') }}">

        <!-- Twitter -->
        <meta name="twitter:title" content="Регистрация на Домейн | Проверка и Купуване на Домейни">
        <meta name="twitter:description"
            content="Проверете дали желаният домейн е свободен и регистрирайте .com, .net, .org, .eu, .tech и други домейн разширения лесно онлайн.">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:image" content="{{ asset('assets/img/images/domain_img.jpg') }}">
    @endsection

    <!-- domain__search-area -->
    <section class="domain__search-area-two has-animation domain__search-bg"
        data-background="assets/img/bg/domain_search_bg02.jpg">
        <div class="container">
            <div class="domain__inner-wrap-two">
                <svg class="shape" width="158" height="24" viewBox="0 0 158 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M69.7142 0.0317909C69.4741 0.0498856 68.6882 0.107126 67.9677 0.158902C53.4981 1.19988 34.1707 5.85317 21.0452 11.4561C9.81998 16.2478 -0.151768 22.0278 0.00174959 23.6538C0.036767 24.0241 0.388425 24.03 1.50042 23.679C2.49951 23.3636 2.43332 23.3196 1.31241 23.5539C0.196222 23.7872 0.154568 23.7417 0.85841 23.0576C3.79498 20.2033 18.3601 13.2228 28.3442 9.8847C44.6053 4.44797 60.6901 1.44434 73.7749 1.40098C78.7808 1.38441 80.0623 1.60549 80.0623 2.48568C80.0623 3.6793 75.0054 7.01195 71.7227 7.98181C61.7857 10.9175 48.8795 15.9927 47.4536 17.5254C46.9788 18.0358 47.2131 18.7167 47.8636 18.7167C49.1436 18.7167 59.1241 14.9004 67.2255 11.3132C70.0471 10.0639 70.4362 9.94553 78.5777 7.86168C90.9303 4.70004 97.3086 3.65879 105.299 3.49943C108.587 3.43395 108.916 3.50606 108.442 4.18855C107.487 5.56411 100.384 9.0906 88.1399 14.2674C85.9769 15.1819 85.4413 15.8101 86.1793 16.5671L86.4457 16.8403L87.38 16.7934C88.0872 16.7579 88.8848 16.6139 90.6589 16.2015C96.6864 14.8001 108.106 12.4839 113.639 11.5406C123.048 9.93639 133.353 8.81649 147.914 7.81564C150.085 7.66649 151.792 7.49818 152.979 7.31651C153.963 7.16584 155.496 6.97191 156.384 6.88565L158 6.7287L156.908 6.6634C156.308 6.62748 155.031 6.48917 154.07 6.35606C149.741 5.75616 142.692 6.14072 127.262 7.8186C117.316 8.90007 105.433 10.9882 94.6183 13.5546C93.9069 13.7235 93.2585 13.8603 93.1775 13.8586C93.0964 13.8569 93.9732 13.4408 95.1259 12.9338C108.252 7.16037 111.235 5.14542 109.991 2.89146C109.489 1.98368 108.637 1.7721 105.474 1.77058C97.8514 1.76682 89.901 3.033 79.0626 5.97688C77.4871 6.40479 77.4915 6.40694 78.5001 5.69838C82.2859 3.03846 82.1052 0.939927 78.0256 0.187026C77.3427 0.0610802 70.9178 -0.0590409 69.7142 0.0317909Z" />
                </svg>
                <div class="section__title text-center mb-40">
                    <h2 class="title">25% отстъпка при регистрация на нов домейн!</h2>
                </div>
                <div class="domain__search-wrap domain__search-wrap-two">
                    <form method="POST" action="{{ route('domain.check.availability') }}"
                        class="domain__search-form domain__search-form-two">
                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M6 15.3333C6 16.559 6.24141 17.7727 6.71046 18.905C7.1795 20.0374 7.86699 21.0663 8.73367 21.933C9.60035 22.7997 10.6292 23.4872 11.7616 23.9562C12.894 24.4253 14.1077 24.6667 15.3333 24.6667C16.559 24.6667 17.7727 24.4253 18.905 23.9562C20.0374 23.4872 21.0663 22.7997 21.933 21.933C22.7997 21.0663 23.4872 20.0374 23.9562 18.905C24.4253 17.7727 24.6667 16.559 24.6667 15.3333C24.6667 14.1077 24.4253 12.894 23.9562 11.7616C23.4872 10.6292 22.7997 9.60035 21.933 8.73367C21.0663 7.86699 20.0374 7.1795 18.905 6.71046C17.7727 6.24141 16.559 6 15.3333 6C14.1077 6 12.894 6.24141 11.7616 6.71046C10.6292 7.1795 9.60035 7.86699 8.73367 8.73367C7.86699 9.60035 7.1795 10.6292 6.71046 11.7616C6.24141 12.894 6 14.1077 6 15.3333Z"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M26 26L22 22" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                        <input type="text" name="domainName" value="{{ old('domainName') }}"
                            placeholder="Напишете домейна, който искате да закупите">


                        <div class="domain__search-action">

                            <button type="submit" class="tg-btn tg-btn-two">Потърси домейн</button>
                        </div>
                    </form>
                    @error('domainName')
                        <div class="alert alert-danger mt-2 rounded-pill w-fit">
                            {{ $message }}
                        </div>
                    @enderror

                    @if (session('domainAvailable'))
                        <form action="{{ route('domain.add.to.cart', session('domainAvailable.domainName')) }}"
                            method="POST" id="addDomainToCartForm" class="domain-result domain-result--success">

                            @csrf

                            <div class="domain-result__content">

                                <div class="domain-result__header" id="domainResultHeader">

                                    <span class="domain-result__status">
                                        <i class="fa-solid fa-circle-check"></i>
                                        Домейнът е свободен!
                                    </span>

                                    <h3 class="domain-result__domain">
                                        {{ session('domainAvailable.domainName') }}
                                    </h3>

                                    <button type="submit" class="tg-btn tg-btn-two mt-3">
                                        Добави в количката
                                    </button>

                                </div>

                                <div class="domain-result__prices">

                                    <div class="domain-result__price">
                                        <span>Цена за регистрация</span>

                                        <strong>
                                            {{ number_format(session('domainAvailable.purchasePrice'), 2) }} € / година
                                        </strong>
                                    </div>

                                    <div class="domain-result__price">
                                        <span>Цена за подновяване / година</span>

                                        <strong>
                                            {{ number_format(session('domainAvailable.renewalPrice'), 2) }} €
                                        </strong>
                                    </div>

                                </div>

                            </div>

                            <hr>

                            <p>
                                <i class="fa-solid fa-circle-info"></i>
                                След като добавите продукта в количката, ще можете да изберете периода за който искате
                                да притежавате домейна.
                            </p>

                        </form>
                    @endif


                    @if (session('domainUnavailable'))
                        <div class="domain-result domain-result--error w-fit">

                            <div class="domain-result__content">

                                <span class="domain-result__status">
                                    <i class="fa-regular fa-circle-xmark"></i>
                                    Домейнът не е свободен
                                </span>

                                <p class="domain-result__message">
                                    {{ session('domainUnavailable') }}
                                </p>

                            </div>
                        </div>
                    @endif


                    @if (session('error'))
                        <div class="domain-result domain-result--error w-fit">
                            <div class="domain-result__content">

                                <span class="domain-result__status">
                                    <i class="fa-regular fa-circle-xmark"></i>
                                    Внимание!
                                </span>

                                <p class="domain-result__message">
                                    {{ session('error') }}
                                </p>

                            </div>
                        </div>
                    @endif


                </div>
                <div class="domain__list">
                    <ul class="list-wrap">
                        <li>.com</li>
                        <li>.net</li>
                        <li>.org</li>
                        <li>.online</li>
                        <li>.me</li>
                        <li>.ai</li>
                        <li>.business</li>
                        <li>.biz</li>
                        <li>.edu</li>
                        <li>.net</li>
                        <li>.asia</li>
                        <li>.app</li>
                        <li>.agency</li>
                        <li>.tech</li>
                        <li>.ea</li>
                        <li>.art</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="domain__shape domain__shape-two">
            <img src="/assets/img/images/domain_shape01.svg" alt="shape" data-aos="fade-right" data-aos-delay="200">
            <img src="/assets/img/images/domain_shape02.svg" alt="shape" data-aos="fade-left" data-aos-delay="200">
        </div>
    </section>
    <!-- domain__search-area-end -->

    <!-- domain-price-area -->
    <section class="domain__price-area section-pt-120 section-pb-90">
        <div class="container">

            <div class="row">
                <div class="col-lg-12">
                    <div class="section__title text-center mb-60">

                        <h2 class="title">
                            Изберете подходящ домейн за вашия проект
                        </h2>

                        <p>
                            Разгледайте актуалните цени за регистрация на най-популярните домейн разширения.
                        </p>

                    </div>
                </div>
            </div>


            <div class="domain__price-item-wrap">

                <div class="row gutter-30">


                    <div class="col-xl-3 col-lg-4 col-6">
                        <div class="domain__price-item">

                            <h3 class="name">
                                .com
                            </h3>

                            <span class="intro-price">
                                Цена за регистрация
                            </span>

                            <h2 class="price">
                                17.99 €
                            </h2>

                            <div class="domain__price-btn">

                                <a href="{{ route('domain') }}" class="tg-btn tg-btn-two">
                                    Регистрирай
                                </a>

                            </div>

                        </div>
                    </div>


                    <div class="col-xl-3 col-lg-4 col-6">
                        <div class="domain__price-item">

                            <h3 class="name">
                                .net
                            </h3>

                            <span class="intro-price">
                                Цена за регистрация
                            </span>

                            <h2 class="price">
                                19.99 €
                            </h2>

                            <div class="domain__price-btn">

                                <a href="{{ route('domain') }}" class="tg-btn tg-btn-two">
                                    Регистрирай
                                </a>

                            </div>
                        </div>
                    </div>


                    <div class="col-xl-3 col-lg-4 col-6">
                        <div class="domain__price-item">

                            <h3 class="name">
                                .org
                            </h3>

                            <span class="intro-price">
                                Цена за регистрация
                            </span>

                            <h2 class="price">
                                17.99 €
                            </h2>

                            <div class="domain__price-btn">

                                <a href="{{ route('domain') }}" class="tg-btn tg-btn-two">
                                    Регистрирай
                                </a>

                            </div>

                        </div>
                    </div>


                    <div class="col-xl-3 col-lg-4 col-6">
                        <div class="domain__price-item">

                            <h3 class="name">
                                .eu
                            </h3>

                            <span class="intro-price">
                                Цена за регистрация
                            </span>

                            <h2 class="price">
                                10.99 €
                            </h2>

                            <div class="domain__price-btn">

                                <a href="{{ route('domain') }}" class="tg-btn tg-btn-two">
                                    Регистрирай
                                </a>

                            </div>

                        </div>
                    </div>


                    <div class="col-xl-3 col-lg-4 col-6">
                        <div class="domain__price-item">

                            <h3 class="name">
                                .tech
                            </h3>

                            <span class="intro-price">
                                Цена за регистрация
                            </span>

                            <h2 class="price">
                                13.99 €
                            </h2>

                            <div class="domain__price-btn">

                                <a href="{{ route('domain') }}" class="tg-btn tg-btn-two">
                                    Регистрирай
                                </a>
                            </div>

                        </div>
                    </div>


                    <div class="col-xl-3 col-lg-4 col-6">
                        <div class="domain__price-item">

                            <h3 class="name">
                                .agency
                            </h3>

                            <span class="intro-price">
                                Цена за регистрация
                            </span>

                            <h2 class="price">
                                5.99 €
                            </h2>

                            <div class="domain__price-btn">

                                <a href="{{ route('domain') }}" class="tg-btn tg-btn-two">
                                    Регистрирай
                                </a>

                            </div>
                        </div>
                    </div>


                    <div class="col-xl-3 col-lg-4 col-6">
                        <div class="domain__price-item">

                            <h3 class="name">
                                .me
                            </h3>

                            <span class="intro-price">
                                Цена за регистрация
                            </span>

                            <h2 class="price">
                                26.99 €
                            </h2>

                            <div class="domain__price-btn">

                                <a href="{{ route('domain') }}" class="tg-btn tg-btn-two">
                                    Регистрирай
                                </a>

                            </div>
                        </div>
                    </div>


                    <div class="col-xl-3 col-lg-4 col-6">
                        <div class="domain__price-item">

                            <h3 class="name">
                                .art
                            </h3>

                            <span class="intro-price">
                                Цена за регистрация
                            </span>

                            <h2 class="price">
                                39.99 €
                            </h2>

                            <div class="domain__price-btn">

                                <a href="{{ route('domain') }}" class="tg-btn tg-btn-two">
                                    Регистрирай
                                </a>

                            </div>
                        </div>
                    </div>


                    <div class="col-xl-3 col-lg-4 col-6">
                        <div class="domain__price-item">

                            <h3 class="name">
                                .business
                            </h3>

                            <span class="intro-price">
                                Цена за регистрация
                            </span>

                            <h2 class="price">
                                3.99 €
                            </h2>

                            <div class="domain__price-btn">

                                <a href="{{ route('domain') }}" class="tg-btn tg-btn-two">
                                    Регистрирай
                                </a>

                            </div>
                        </div>
                    </div>


                    <div class="col-xl-3 col-lg-4 col-6">
                        <div class="domain__price-item">

                            <h3 class="name">
                                .studio
                            </h3>

                            <span class="intro-price">
                                Цена за регистрация
                            </span>

                            <h2 class="price">
                                21.99 €
                            </h2>

                            <div class="domain__price-btn">

                                <a href="{{ route('domain') }}" class="tg-btn tg-btn-two">
                                    Регистрирай
                                </a>

                            </div>
                        </div>
                    </div>


                </div>

            </div>

        </div>
    </section>
    <!-- domain-price-area-end -->

    <!-- features-area -->
    <section class="features__area-seven">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section__title white-title text-center mb-60">
                        <h2 class="title">Извлечете максимума от вашия домейн с ключови функционалности</h2>
                        <p>Възползвайте се от висока скорост, надеждност и безпроблемна работа на вашия домейн навсякъде
                            по света.</p>
                    </div>
                </div>
            </div>
            <div class="features__inner-wrap-three">
                <div class="row">
                    <div class="col-xl-3 col-lg-4 col-sm-6">
                        <div class="features__item-thirteen">
                            <div class="features__icon-three">
                                <svg width="40" height="40" viewBox="0 0 40 40" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M34.8051 17.5896C34.3615 14.8652 33.1748 12.316 31.3756 10.2227C29.5764 8.12936 27.2344 6.57308 24.6076 5.7252C21.9808 4.87731 19.1709 4.77069 16.4874 5.41709C13.8038 6.06348 11.3507 7.43781 9.39802 9.38878C7.44535 11.3397 6.06888 13.7917 5.42015 16.4747C4.77142 19.1576 4.87559 21.9676 5.72119 24.5952C6.56679 27.2227 8.12102 29.566 10.2128 31.3671C12.3045 33.1681 14.8527 34.357 17.5767 34.803"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M6 15H34" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M6 25H17.5" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                    <path
                                        d="M19.1684 5C16.8688 8.68455 15.447 12.8485 15.0129 17.17C14.5789 21.4916 15.1442 25.855 16.6651 29.9233"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M20.832 5C23.2213 8.82908 24.6613 13.1735 25.032 17.6717"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path
                                        d="M23.332 30.0007C23.332 31.7688 24.0344 33.4645 25.2847 34.7147C26.5349 35.9649 28.2306 36.6673 29.9987 36.6673C31.7668 36.6673 33.4625 35.9649 34.7127 34.7147C35.963 33.4645 36.6654 31.7688 36.6654 30.0007C36.6654 28.2325 35.963 26.5368 34.7127 25.2866C33.4625 24.0364 31.7668 23.334 29.9987 23.334C28.2306 23.334 26.5349 24.0364 25.2847 25.2866C24.0344 26.5368 23.332 28.2325 23.332 30.0007Z"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M30 27.5V30L30.8333 30.8333" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                            <div class="features__content-nine">
                                <h4 class="title">Безплатна WHOIS защита</h4>
                                <p>Скрийте личните си данни за контакт от публичните бази данни за повече поверителност
                                    и сигурност.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-sm-6">
                        <div class="features__item-thirteen">
                            <div class="features__icon-three">
                                <svg width="40" height="40" viewBox="0 0 40 40" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M27.925 3.33398H12.075C10.1436 3.33398 9.17785 3.33398 8.39898 3.605C6.92203 4.11891 5.76247 5.31263 5.26326 6.83309C5 7.6349 5 8.62907 5 10.6174V33.9576C5 35.388 6.64166 36.147 7.68016 35.1967C8.29029 34.6384 9.20971 34.6384 9.81984 35.1967L10.625 35.9334C11.6943 36.9119 13.3057 36.9119 14.375 35.9334C15.4443 34.9549 17.0557 34.9549 18.125 35.9334C19.1943 36.9119 20.8057 36.9119 21.875 35.9334C22.9443 34.9549 24.5557 34.9549 25.625 35.9334C26.6943 36.9119 28.3057 36.9119 29.375 35.9334L30.1802 35.1967C30.7903 34.6384 31.7097 34.6384 32.3198 35.1967C33.3583 36.147 35 35.388 35 33.9576V10.6174C35 8.62907 35 7.6349 34.7367 6.83309C34.2375 5.31263 33.078 4.11891 31.601 3.605C30.8222 3.33398 29.8564 3.33398 27.925 3.33398Z"
                                        stroke="currentColor" stroke-width="2" />
                                    <path d="M15.8359 17.334L18.2169 20.0007L24.1693 13.334" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M12.5 25.834H27.5" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" />
                                </svg>
                            </div>
                            <div class="features__content-nine">
                                <h4 class="title">Автоматично подновяване</h4>
                                <p>Подновявайте домейна си автоматично, за да избегнете изтичане на срока и евентуална
                                    загуба на собствеността.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-sm-6">
                        <div class="features__item-thirteen">
                            <div class="features__icon-three">
                                <svg width="40" height="40" viewBox="0 0 40 40" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M30.0026 10.1699C32.1695 10.3831 33.628 10.8648 34.7166 11.9534C36.6693 13.906 36.6693 17.0487 36.6693 23.3341C36.6693 29.6195 36.6693 32.7622 34.7166 34.7148C32.764 36.6674 29.6213 36.6674 23.3359 36.6674H16.6693C10.3839 36.6674 7.24118 36.6674 5.28856 34.7148C3.33594 32.7622 3.33594 29.6195 3.33594 23.3341C3.33594 17.0487 3.33594 13.906 5.28856 11.9534C6.3772 10.8648 7.83575 10.3831 10.0026 10.1699"
                                        stroke="currentColor" stroke-width="2" />
                                    <path d="M16.6641 10H23.3307" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" />
                                    <path d="M18.3359 15H21.6693" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" />
                                    <path
                                        d="M13.5982 19.6658L11.4393 17.8667C10.7315 17.2769 10.3776 16.982 10.1888 16.5789C10 16.1757 10 15.7151 10 14.7938V11.6673C10 7.73895 10 5.77476 11.2204 4.55437C12.4408 3.33398 14.405 3.33398 18.3333 3.33398H21.6667C25.595 3.33398 27.5592 3.33398 28.7796 4.55437C30 5.77476 30 7.73895 30 11.6673V14.7938C30 15.7151 30 16.1757 29.8112 16.5789C29.6224 16.982 29.2685 17.2769 28.5607 17.8667L26.4018 19.6658C23.3408 22.2167 21.8102 23.4921 20 23.4921C18.1898 23.4921 16.6592 22.2167 13.5982 19.6658Z"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                                    <path
                                        d="M10 16.666L13.5982 19.6645C16.6592 22.2154 18.1898 23.4908 20 23.4908C21.8102 23.4908 23.3408 22.2154 26.4018 19.6645L30 16.666"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                                </svg>
                            </div>
                            <div class="features__content-nine">
                                <h4 class="title">Пренасочване на имейли</h4>
                                <p>Създавайте професионални имейл адреси (например info@yourdomain.com) и ги
                                    пренасочвайте към вашата пощенска кутия.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-sm-6">
                        <div class="features__item-thirteen">
                            <div class="features__icon-three">
                                <svg width="40" height="40" viewBox="0 0 40 40" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M6.66797 10C6.66797 12.7617 12.638 15 20.0013 15C27.3646 15 33.3346 12.7617 33.3346 10C33.3346 7.23833 27.3646 5 20.0013 5C12.638 5 6.66797 7.23833 6.66797 10Z"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path
                                        d="M6.66797 10V20C6.66797 22.7617 12.638 25 20.0013 25C21.428 25 22.8013 24.9167 24.0913 24.76M33.3346 20V10"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path
                                        d="M6.66797 20V30C6.66797 32.7617 12.638 35 20.0013 35C20.2863 35 20.5696 34.9967 20.8513 34.99"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M31.668 36.666V26.666" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M36.668 31.666L31.668 26.666L26.668 31.666" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                            <div class="features__content-nine">
                                <h4 class="title">Управление на DNS</h4>
                                <p>Пълен контрол върху DNS записите за свързване на домейна с уебсайтове, имейли и други
                                    услуги.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-sm-6">
                        <div class="features__item-thirteen">
                            <div class="features__icon-three">
                                <svg width="40" height="40" viewBox="0 0 40 40" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M25.6575 6.75673L24.9885 7.50002L25.6575 6.75673ZM32.2555 12.6949L31.5865 13.4382L32.2555 12.6949ZM36.0926 16.9241L35.1791 17.331V17.331L36.0926 16.9241ZM5.28856 34.7147L5.99567 34.0076H5.99567L5.28856 34.7147ZM34.7166 34.7147L34.0095 34.0076L34.7166 34.7147ZM23.3359 36.6673V35.6673H16.6693V36.6673V37.6673H23.3359V36.6673ZM3.33594 23.334H4.33594V16.6673H3.33594H2.33594V23.334H3.33594ZM36.6693 22.6055H35.6693V23.334H36.6693H37.6693V22.6055H36.6693ZM25.6575 6.75673L24.9885 7.50002L31.5865 13.4382L32.2555 12.6949L32.9244 11.9516L26.3265 6.01343L25.6575 6.75673ZM36.6693 22.6055H37.6693C37.6693 19.7695 37.6895 18.0517 37.0061 16.5173L36.0926 16.9241L35.1791 17.331C35.6491 18.3863 35.6693 19.5928 35.6693 22.6055H36.6693ZM32.2555 12.6949L31.5865 13.4382C33.8258 15.4536 34.7091 16.2757 35.1791 17.331L36.0926 16.9241L37.0061 16.5173C36.3228 14.9829 35.0324 13.8488 32.9244 11.9516L32.2555 12.6949ZM16.7189 3.33398V4.33398C19.3363 4.33398 20.3864 4.34942 21.3264 4.71014L21.6846 3.77651L22.0429 2.84289C20.6765 2.31855 19.1849 2.33398 16.7189 2.33398V3.33398ZM25.6575 6.75673L26.3265 6.01343C24.5025 4.37188 23.4092 3.36719 22.0429 2.84289L21.6846 3.77651L21.3264 4.71014C22.2665 5.0709 23.053 5.758 24.9885 7.50002L25.6575 6.75673ZM16.6693 36.6673V35.6673C13.4983 35.6673 11.2207 35.6652 9.48737 35.4322C7.78284 35.203 6.75521 34.7671 5.99567 34.0076L5.28856 34.7147L4.58145 35.4218C5.77453 36.6149 7.29456 37.1553 9.22088 37.4143C11.1184 37.6694 13.5548 37.6673 16.6693 37.6673V36.6673ZM3.33594 23.334H2.33594C2.33594 26.4484 2.33381 28.8848 2.58893 30.7824C2.84792 32.7087 3.38837 34.2287 4.58145 35.4218L5.28856 34.7147L5.99567 34.0076C5.23612 33.248 4.80027 32.2204 4.5711 30.5159C4.33806 28.7826 4.33594 26.505 4.33594 23.334H3.33594ZM23.3359 36.6673V37.6673C26.4504 37.6673 28.8868 37.6694 30.7843 37.4143C32.7106 37.1553 34.2307 36.6149 35.4238 35.4218L34.7166 34.7147L34.0095 34.0076C33.25 34.7671 32.2224 35.203 30.5178 35.4322C28.7845 35.6652 26.5069 35.6673 23.3359 35.6673V36.6673ZM36.6693 23.334H35.6693C35.6693 26.505 35.6671 28.7826 35.4341 30.5159C35.2049 32.2204 34.7691 33.248 34.0095 34.0076L34.7166 34.7147L35.4238 35.4218C36.6168 34.2287 37.1573 32.7087 37.4163 30.7824C37.6714 28.8848 37.6693 26.4484 37.6693 23.334H36.6693ZM3.33594 16.6673H4.33594C4.33594 13.4964 4.33806 11.2187 4.5711 9.48542C4.80027 7.78088 5.23612 6.75325 5.99567 5.99371L5.28856 5.28661L4.58145 4.5795C3.38837 5.77258 2.84792 7.29261 2.58893 9.21892C2.33381 11.1165 2.33594 13.5529 2.33594 16.6673H3.33594ZM16.7189 3.33398V2.33398C13.5879 2.33398 11.1394 2.33188 9.23388 2.5869C7.30041 2.84567 5.77531 3.38564 4.58145 4.5795L5.28856 5.28661L5.99567 5.99371C6.75443 5.23495 7.78527 4.79861 9.49919 4.56922C11.2411 4.33609 13.5315 4.33398 16.7189 4.33398V3.33398Z"
                                        fill="currentColor" />
                                    <path
                                        d="M21.6641 4.16602V8.33268C21.6641 12.2611 21.6641 14.2252 22.8845 15.4456C24.1048 16.666 26.069 16.666 29.9974 16.666H36.6641"
                                        stroke="currentColor" stroke-width="2" />
                                    <path d="M10 26L13.6667 30L21 22" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                            <div class="features__content-nine">
                                <h4 class="title">Регистрация на множество домейни</h4>
                                <p>Регистрирайте и управлявайте няколко домейна едновременно — идеално за бизнеси и
                                    реселъри.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-sm-6">
                        <div class="features__item-thirteen">
                            <div class="features__icon-three">
                                <svg width="40" height="40" viewBox="0 0 40 40" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="19.1693" cy="19.1673" r="15.8333" stroke="currentColor"
                                        stroke-width="2" />
                                    <path d="M30.8359 30.834L36.6693 36.6673" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" />
                                    <path
                                        d="M15 19.1667H19.1667M19.1667 19.1667H23.3333M19.1667 19.1667V23.3333M19.1667 19.1667V15"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                                </svg>
                            </div>
                            <div class="features__content-nine">
                                <h4 class="title">Инструмент за търсене на домейни</h4>
                                <p>Проверявайте лесно дали даден домейн е свободен и открийте подходящото име с
                                    предложения за различни разширения.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-sm-6">
                        <div class="features__item-thirteen">
                            <div class="features__icon-three">
                                <svg width="40" height="40" viewBox="0 0 40 40" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M19.1019 34.7433C14.084 33.1879 9.87964 29.7206 7.39723 25.0908C4.91482 20.4609 4.35373 15.0402 5.8352 10C11.0278 10.2376 16.1088 8.44429 20.0019 5C23.8949 8.44429 28.976 10.2376 34.1685 10C35.2997 13.8485 35.2474 17.9482 34.0185 21.7667"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M25 31.6673L28.3333 35.0007L35 28.334" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                            <div class="features__content-nine">
                                <h4 class="title">Заключване на домейна</h4>
                                <p>Предотвратете неоторизирани трансфери или промени по домейна чрез заключване срещу
                                    външен достъп.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-sm-6">
                        <div class="features__item-thirteen">
                            <div class="features__icon-three">
                                <svg width="40" height="40" viewBox="0 0 40 40" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M36.6693 20.0007C36.6693 22.1893 36.2382 24.3566 35.4006 26.3787C34.563 28.4008 33.3354 30.2381 31.7877 31.7858C30.2401 33.3334 28.4028 34.5611 26.3807 35.3986C24.3586 36.2362 22.1913 36.6673 20.0026 36.6673C17.8139 36.6673 15.6466 36.2362 13.6245 35.3986C11.6025 34.5611 9.76513 33.3334 8.21749 31.7858C6.66985 30.2381 5.44219 28.4008 4.60461 26.3787C3.76703 24.3566 3.33594 22.1893 3.33594 20.0006C3.33594 17.812 3.76703 15.6447 4.60461 13.6226C5.44219 11.6005 6.66985 9.76318 8.21749 8.21554C9.76514 6.66789 11.6025 5.44024 13.6245 4.60266C15.6466 3.76508 17.8139 3.33398 20.0026 3.33398C22.1913 3.33398 24.3586 3.76508 26.3807 4.60266C28.4028 5.44024 30.2401 6.6679 31.7877 8.21554C33.3354 9.76318 34.563 11.6005 35.4006 13.6226C36.2382 15.6447 36.6693 17.812 36.6693 20.0007L36.6693 20.0007Z"
                                        stroke="currentColor" stroke-width="2" />
                                    <path
                                        d="M26.6693 20.0007C26.6693 22.1893 26.4968 24.3566 26.1618 26.3787C25.8268 28.4008 25.3357 30.2381 24.7166 31.7858C24.0976 33.3334 23.3627 34.5611 22.5538 35.3986C21.745 36.2362 20.8781 36.6673 20.0026 36.6673C19.1271 36.6673 18.2602 36.2362 17.4514 35.3986C16.6425 34.5611 15.9076 33.3334 15.2886 31.7858C14.6695 30.2381 14.1784 28.4008 13.8434 26.3787C13.5084 24.3566 13.3359 22.1893 13.3359 20.0006C13.3359 17.812 13.5084 15.6447 13.8434 13.6226C14.1784 11.6005 14.6695 9.76318 15.2886 8.21554C15.9076 6.66789 16.6425 5.44024 17.4514 4.60266C18.2602 3.76508 19.1271 3.33398 20.0026 3.33398C20.8781 3.33398 21.745 3.76508 22.5538 4.60266C23.3627 5.44024 24.0976 6.6679 24.7166 8.21554C25.3357 9.76318 25.8268 11.6005 26.1618 13.6226C26.4968 15.6447 26.6693 17.812 26.6693 20.0007L26.6693 20.0007Z"
                                        stroke="currentColor" stroke-width="2" />
                                    <path d="M3.33594 20H36.6693" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" />
                                </svg>
                            </div>
                            <div class="features__content-nine">
                                <h4 class="title">Богат избор от домейн разширения</h4>
                                <p>Изберете между популярни (.com, .net, .org), специализирани или национални разширения
                                    (.tech, .store, .in и други).</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="shape">
            <img src="/assets/img/images/features_shape.svg" alt="">
        </div>
    </section>
    <!-- features-area-end -->

    <!-- domain-transfer-area -->
    <section class="domain__transfer-area section-py-120">
        <div class="container">
            <div class="domain__transfer-inner">
                <div class="row align-items-center justify-content-center">
                    <div class="col-lg-6 col-md-8 order-0 order-lg-2">
                        <div class="domain__transfer-img" data-aos="fade-left" data-aos-delay="200">
                            <img src="/assets/img/images/domain_img.jpg" alt="img">
                            <img src="/assets/img/images/domain_shape.svg" alt="shape">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="domain__transfer-content">
                            <div class="section__title mb-15">
                                <h2 class="title">Вече имате домейн? Прехвърлете го бързо към Hostinker</h2>
                            </div>
                            <p>Преминете към по-добър хостинг още днес! Прехвърлете сайта си лесно с помощта на нашия
                                екип. Започнете сега!</p>
                            <a href="domain-2.html" class="tg-link-btn">
                                <span class="link-effect">
                                    <span class="effect-1">Прехвърли домейн</span>
                                    <span class="effect-1">Прехвърли домейн</span>
                                </span>
                                <svg width="18" height="19" viewBox="0 0 18 19" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12.75 5.75L5.25 13.25" stroke="currentColor" stroke-width="1.2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M6 5.75H12.75V12.5" stroke="currentColor" stroke-width="1.2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- domain-transfer-area-end -->


    <!-- support-area -->
    <section class="support__area support__area-two section-pt-120">
        <div class="container">
            <div class="support__inner-wrap-two has-animation">
                <div class="row align-items-center">
                    <div class="col-lg-5 order-0 order-lg-2">
                        <div class="support__thumb support__thumb-two">
                            <img src="/assets/img/images/suport_img02.jpg" alt="img" data-aos="fade-left"
                                data-aos-delay="200">
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="support__content support__content-two">
                            <div class="section__title mb-40">
                                <h2 class="title">Професионална поддръжка от отличен екип</h2>
                            </div>
                            <div class="support__list-wrap">
                                <div class="support__list-item support__list-item-two">
                                    <div class="icon">
                                        <svg width="32" height="33" viewBox="0 0 32 33" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M26.2033 25.2907L21.9329 22.8254C21.1031 22.3463 20.0323 22.6317 19.5535 23.4623L19.385 23.7547C18.9583 24.4948 18.3019 24.9665 17.4651 25.138C16.6316 25.3087 15.8367 25.13 15.1562 24.6195C13.7594 23.5716 12.4399 22.4146 11.2054 21.1801C9.97118 19.9458 8.81418 18.6265 7.76662 17.2299C7.25605 16.5492 7.07674 15.7543 7.24749 14.9205C7.41887 14.0838 7.89162 13.4284 8.6313 13.0015L8.92337 12.833C9.32843 12.5992 9.61199 12.2253 9.73312 11.774C9.85368 11.3247 9.7938 10.8567 9.56112 10.4537L7.09549 6.18328C6.65768 5.42497 5.75424 5.12403 4.94143 5.43597L4.88837 5.45634C4.05062 5.77772 1.74168 6.62109 1.12118 7.24159C-0.713759 9.07659 0.0713659 12.3962 0.889991 14.5087C2.32368 18.2083 5.04324 21.7692 7.83024 24.5558C10.6169 27.3421 14.1776 30.0625 17.8768 31.4961C19.1603 31.9935 20.6046 32.3861 21.9902 32.3861C23.1498 32.3861 24.3041 32.1053 25.1445 31.2649C25.736 30.6734 26.6133 28.2922 26.9348 27.4835L26.9555 27.4315C27.2764 26.6242 26.9533 25.7237 26.2033 25.2907ZM24.8879 8.53859C25.2917 8.68328 25.5609 9.06634 25.5609 9.49503V14.3576H25.7502C26.3109 14.3576 26.7662 14.8129 26.7662 15.3736C26.7662 15.9349 26.3116 16.3896 25.7502 16.3896H25.5609V17.5143C25.5609 18.0757 25.1057 18.53 24.5449 18.53C23.9839 18.53 23.5292 18.0757 23.5292 17.5143V16.3896H19.7069C19.3139 16.3896 18.956 16.1628 18.7882 15.8079C18.6205 15.4523 18.6726 15.0321 18.9221 14.7287L23.7602 8.84916C24.0324 8.51828 24.4841 8.39397 24.8879 8.53859ZM23.5292 14.3577H21.8591L23.5292 12.3283V14.3577ZM16.6433 12.3517C16.8299 11.6678 16.7203 11.1586 16.3156 10.8384C15.8451 10.4664 15.0615 10.4005 14.5313 10.6892C14.1497 10.8971 13.9882 11.2475 14.0371 11.7612C14.0912 12.3198 13.6821 12.8165 13.1235 12.8698C12.5646 12.924 12.0689 12.5142 12.0149 11.9562C11.8864 10.6212 12.4492 9.50872 13.559 8.90428C14.8101 8.22378 16.4624 8.36334 17.5766 9.24547C18.6327 10.0808 19.0072 11.4087 18.6034 12.8868C18.3285 13.8942 17.3771 14.6358 16.371 15.4218C15.9415 15.7567 15.485 16.1128 15.0711 16.4983H18.0232C18.5843 16.4983 19.039 16.9536 19.039 17.5143C19.039 18.0757 18.5843 18.53 18.0232 18.53H13.0028C12.6529 18.53 12.3274 18.3503 12.1417 18.0538C11.9557 17.7575 11.9362 17.3858 12.0887 17.071C12.78 15.6468 14.0779 14.6337 15.1206 13.8199C15.7555 13.324 16.5459 12.7072 16.6433 12.3517ZM32 13.8454C32 17.3796 30.6234 20.702 28.1244 23.2013C27.9257 23.3993 27.6661 23.499 27.4058 23.499C27.1461 23.499 26.8856 23.3993 26.6876 23.2013C26.2907 22.8044 26.2907 22.161 26.6876 21.7642C28.8026 19.6492 29.968 16.8365 29.968 13.8454C29.968 7.66934 24.9439 2.64528 18.7679 2.64528C15.7764 2.64528 12.9641 3.81047 10.8489 5.92547C10.452 6.32234 9.80887 6.32234 9.41199 5.92547C9.01511 5.52859 9.01511 4.88547 9.41199 4.48859C11.9113 1.98991 15.2337 0.613281 18.7679 0.613281C26.0639 0.613344 32 6.54916 32 13.8454Z"
                                                fill="currentColor" />
                                        </svg>
                                    </div>
                                    <div class="content">
                                        <h5 class="title">Експертна поддръжка 24/7</h5>
                                        <p>Получавайте помощ по всяко време, когато имате нужда.</p>
                                    </div>
                                </div>
                                <div class="support__list-item support__list-item-two">
                                    <div class="icon">
                                        <svg width="32" height="33" viewBox="0 0 32 33" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M29.8821 14.691L28.4999 14.0002C28.4999 7.09575 22.903 1.5 16 1.5C9.09625 1.5 3.49975 7.09575 3.49975 14.0002L2.11825 14.691C1.50325 14.9985 1 15.813 1 16.5V19.0001C1 19.6871 1.50325 20.5016 2.11825 20.8091L3.49975 21.4999H5.37475V14.0002C5.37475 8.14087 10.1414 3.375 16 3.375C21.8582 3.375 26.6249 8.14087 26.6249 14.0002V24C26.6249 27.1065 24.1068 29.625 20.9999 29.625H17.2499V27.75H14.7498V31.5H20.9999C25.1418 31.5 28.4999 28.1419 28.4999 24V21.4999L29.8821 20.8091C30.4971 20.5016 31 19.6871 31 19.0001V16.5C31 15.813 30.4971 14.9985 29.8821 14.691Z"
                                                fill="currentColor" />
                                            <path
                                                d="M21.1429 10.9545H16.9645V8.37855C17.7228 8.13491 18.25 7.61855 18.25 7.01491C18.25 6.17818 17.2433 5.5 16.0002 5.5C14.757 5.5 13.75 6.17818 13.75 7.01491C13.75 7.61855 14.2772 8.13636 15.0359 8.37855V10.9545H10.8571C8.72799 10.9545 7 12.5833 7 14.5909V19.4393C7 22.7844 9.88088 25.5 13.429 25.5H18.5717C22.1199 25.5 25 22.7844 25 19.4393V14.5909C25 12.5833 23.2724 10.9545 21.1429 10.9545ZM11.5005 17.0153V15.8033C11.5005 15.1327 12.0767 14.5909 12.7857 14.5909C13.4954 14.5909 14.0716 15.1327 14.0716 15.8033V17.0153C14.0716 17.6865 13.4954 18.2273 12.7857 18.2273C12.0767 18.2273 11.5005 17.6865 11.5005 17.0153ZM19.2143 21.8636L16.6432 22.4698H15.3576L12.7857 21.8636V20.6516H19.2143V21.8636ZM20.5003 17.0153C20.5003 17.6865 19.924 18.2273 19.2143 18.2273C18.505 18.2273 17.9288 17.6865 17.9288 17.0153V15.8033C17.9288 15.1327 18.505 14.5909 19.2143 14.5909C19.924 14.5909 20.5003 15.1327 20.5003 15.8033V17.0153Z"
                                                fill="currentColor" />
                                        </svg>
                                    </div>
                                    <div class="content">
                                        <h5 class="title">Незабавна помощ с AI асистент</h5>
                                        <p>Получавайте помощ по всяко време, когато имате нужда.</p>
                                    </div>
                                </div>
                                <div class="support__list-item support__list-item-two">
                                    <div class="icon">
                                        <svg width="32" height="33" viewBox="0 0 32 33" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M10 19.5H7.98347C6.89256 19.5 6 20.371 6 21.4355V29.5645C6 30.6398 6.89256 31.5 7.98347 31.5H10V19.5Z"
                                                fill="currentColor" />
                                            <path
                                                d="M25.8879 22.4916L23.9619 29.3279C23.6022 30.6083 22.4304 31.5 21.0729 31.5H12V18.7419L15.8287 13.4031C16.2348 12.843 16.8961 12.5 17.6039 12.5C18.8337 12.5 19.7735 13.4946 19.7735 14.6378C19.7735 14.8321 19.7503 15.0265 19.6923 15.2208L18.6829 18.7419H22.9989C24.9829 18.7419 26.4216 20.6053 25.8879 22.4916Z"
                                                fill="currentColor" />
                                            <path
                                                d="M5.03674 5.81011L5.96338 7.55225C6.05098 7.71604 6.21879 7.83058 6.41497 7.85693L8.48665 8.1364C8.97773 8.20284 9.17392 8.76293 8.81856 9.08479L7.3194 10.4409C7.17874 10.5692 7.11335 10.7525 7.14666 10.9334L7.50078 12.8485C7.58469 13.3033 7.0714 13.6492 6.6309 13.435L4.77762 12.5313C4.60365 12.4465 4.39512 12.4465 4.21991 12.5313L2.36663 13.435C1.92737 13.6492 1.41284 13.3033 1.49675 12.8485L1.85087 10.9334C1.88418 10.7525 1.82002 10.5692 1.67813 10.4409L0.181437 9.08479C-0.173919 8.76293 0.0222665 8.20284 0.513349 8.1364L2.58503 7.85693C2.77998 7.83058 2.94902 7.71604 3.03662 7.55225L3.96326 5.81011C4.18289 5.39663 4.81711 5.39663 5.03674 5.81011Z"
                                                fill="currentColor" />
                                            <path
                                                d="M16.4771 1.81011L17.3008 3.55225C17.3787 3.71604 17.5278 3.83058 17.7022 3.85693L19.5437 4.1364C19.9802 4.20284 20.1546 4.76293 19.8387 5.08479L18.5061 6.44093C18.3811 6.56921 18.323 6.75248 18.3526 6.93345L18.6674 8.84854C18.7419 9.30326 18.2857 9.64917 17.8941 9.43498L16.2468 8.53127C16.0921 8.44651 15.9068 8.44651 15.751 8.53127L14.1037 9.43498C13.7132 9.64917 13.2559 9.30326 13.3304 8.84854L13.6452 6.93345C13.6748 6.75248 13.6178 6.56921 13.4917 6.44093L12.1613 5.08479C11.8454 4.76293 12.0198 4.20284 12.4563 4.1364L14.2978 3.85693C14.4711 3.83058 14.6213 3.71719 14.6992 3.55225L15.5229 1.81011C15.7181 1.39663 16.2819 1.39663 16.4771 1.81011Z"
                                                fill="currentColor" />
                                            <path
                                                d="M28.0378 5.81011L28.9642 7.55225C29.0518 7.71604 29.2196 7.83058 29.4157 7.85693L31.4868 8.1364C31.9777 8.20284 32.1739 8.76293 31.8186 9.08479L30.3199 10.4409C30.1792 10.5692 30.1139 10.7525 30.1472 10.9334L30.5012 12.8485C30.5851 13.3033 30.0719 13.6492 29.6316 13.435L27.7788 12.5313C27.6048 12.4465 27.3964 12.4465 27.2212 12.5313L25.3684 13.435C24.9293 13.6492 24.4149 13.3033 24.4988 12.8485L24.8528 10.9334C24.8861 10.7525 24.822 10.5692 24.6801 10.4409L23.1814 9.08479C22.8261 8.76293 23.0223 8.20284 23.5132 8.1364L25.5843 7.85693C25.7792 7.83058 25.9482 7.71719 26.0358 7.55225L26.9622 5.81011C27.1842 5.39663 27.8183 5.39663 28.0378 5.81011Z"
                                                fill="currentColor" />
                                        </svg>
                                    </div>
                                    <div class="content">
                                        <h5 class="title">99% удовлетвореност на клиентите</h5>
                                        <p>Получавайте помощ по всяко време, когато имате нужда.</p>
                                    </div>
                                </div>
                            </div>
                            <a href="contact.html" class="tg-link-btn">
                                <span class="link-effect">
                                    <span class="effect-1">Разгледайте нашата поддръжка</span>
                                    <span class="effect-1">Разгледайте нашата поддръжка</span>
                                </span>
                                <svg width="18" height="19" viewBox="0 0 18 19" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12.75 5.75L5.25 13.25" stroke="currentColor" stroke-width="1.2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M6 5.75H12.75V12.5" stroke="currentColor" stroke-width="1.2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <svg class="shape" width="158" height="24" viewBox="0 0 158 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M69.7142 0.0317909C69.4741 0.0498856 68.6882 0.107126 67.9677 0.158902C53.4981 1.19988 34.1707 5.85317 21.0452 11.4561C9.81998 16.2478 -0.151768 22.0278 0.00174959 23.6538C0.036767 24.0241 0.388425 24.03 1.50042 23.679C2.49951 23.3636 2.43332 23.3196 1.31241 23.5539C0.196222 23.7872 0.154568 23.7417 0.85841 23.0576C3.79498 20.2033 18.3601 13.2228 28.3442 9.8847C44.6053 4.44797 60.6901 1.44434 73.7749 1.40098C78.7808 1.38441 80.0623 1.60549 80.0623 2.48568C80.0623 3.6793 75.0054 7.01195 71.7227 7.98181C61.7857 10.9175 48.8795 15.9927 47.4536 17.5254C46.9788 18.0358 47.2131 18.7167 47.8636 18.7167C49.1436 18.7167 59.1241 14.9004 67.2255 11.3132C70.0471 10.0639 70.4362 9.94553 78.5777 7.86168C90.9303 4.70004 97.3086 3.65879 105.299 3.49943C108.587 3.43395 108.916 3.50606 108.442 4.18855C107.487 5.56411 100.384 9.0906 88.1399 14.2674C85.9769 15.1819 85.4413 15.8101 86.1793 16.5671L86.4457 16.8403L87.38 16.7934C88.0872 16.7579 88.8848 16.6139 90.6589 16.2015C96.6864 14.8001 108.106 12.4839 113.639 11.5406C123.048 9.93639 133.353 8.81649 147.914 7.81564C150.085 7.66649 151.792 7.49818 152.979 7.31651C153.963 7.16584 155.496 6.97191 156.384 6.88565L158 6.7287L156.908 6.6634C156.308 6.62748 155.031 6.48917 154.07 6.35606C149.741 5.75616 142.692 6.14072 127.262 7.8186C117.316 8.90007 105.433 10.9882 94.6183 13.5546C93.9069 13.7235 93.2585 13.8603 93.1775 13.8586C93.0964 13.8569 93.9732 13.4408 95.1259 12.9338C108.252 7.16037 111.235 5.14542 109.991 2.89146C109.489 1.98368 108.637 1.7721 105.474 1.77058C97.8514 1.76682 89.901 3.033 79.0626 5.97688C77.4871 6.40479 77.4915 6.40694 78.5001 5.69838C82.2859 3.03846 82.1052 0.939927 78.0256 0.187026C77.3427 0.0610802 70.9178 -0.0590409 69.7142 0.0317909Z" />
                </svg>
            </div>
        </div>
    </section>
    <!-- support-area-end -->

    <!-- faq-area -->
    <section class="faq__area-two section-py-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="faq__inner-wrap-two">
                        <div class="section__title text-center mb-60">
                            <h2 class="title">Помощен център – Често задавани въпроси за домейни</h2>
                            <p>Преминете към по-добър хостинг още днес! Прехвърлете сайта си лесно с помощта на нашия
                                екип. Започнете сега!</p>
                        </div>
                        <div class="faq__wrap faq__wrap-two">
                            <div class="accordion" id="accordionExample">
                                <div class="accordion-item active">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseOne" aria-expanded="true"
                                            aria-controls="collapseOne">
                                            <span>1.</span> Какво представлява домейнът?
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show"
                                        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p>Тук сме, за да ви помогнем с въпросите относно домейните, регистрацията,
                                                управлението и услугите, свързани с тях.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseTwo"
                                            aria-expanded="false" aria-controls="collapseTwo">
                                            <span>2.</span> Мога ли да прехвърля съществуващия си домейн към вашата
                                            услуга?
                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse"
                                        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p>Тук сме, за да ви помогнем с въпросите относно домейните, регистрацията,
                                                управлението и услугите, свързани с тях.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseThree"
                                            aria-expanded="false" aria-controls="collapseThree">
                                            <span>3.</span> Предлагате ли имейл услуги заедно с домейна?
                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse"
                                        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p>Тук сме, за да ви помогнем с въпросите относно домейните, регистрацията,
                                                управлението и услугите, свързани с тях.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseFour"
                                            aria-expanded="false" aria-controls="collapseFour">
                                            <span>4.</span> Предлагате ли техническа поддръжка при нужда?
                                        </button>
                                    </h2>
                                    <div id="collapseFour" class="accordion-collapse collapse"
                                        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p>Тук сме, за да ви помогнем с въпросите относно домейните, регистрацията,
                                                управлението и услугите, свързани с тях.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseFive"
                                            aria-expanded="false" aria-controls="collapseFive">
                                            <span>5.</span> Колко сигурен е домейнът ми при използване на вашата услуга?
                                        </button>
                                    </h2>
                                    <div id="collapseFive" class="accordion-collapse collapse"
                                        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p>Тук сме, за да ви помогнем с въпросите относно домейните, регистрацията,
                                                управлението и услугите, свързани с тях.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="faq__bottom-content">
                            <p>Не открихте отговора, който търсите? Не се колебайте да
                                <a href="contact.html" class="tg-link-btn">
                                    <span class="link-effect">
                                        <span class="effect-1">Свържете се с нас</span>
                                        <span class="effect-1">Свържете се с нас</span>
                                    </span>
                                    <svg width="18" height="19" viewBox="0 0 18 19" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12.75 5.75L5.25 13.25" stroke="currentColor" stroke-width="1.2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M6 5.75H12.75V12.5" stroke="currentColor" stroke-width="1.2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- faq-area-end -->

    <!-- features-area -->
    <section class="features__area-three">
        <div class="container">
            <div class="features__inner-wrap-two" data-background="assets/img/bg/features_bg.jpg">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section__title text-center mb-50">
                            <h2 class="title">Подходящ хостинг план за всяка нужда</h2>
                            <p>Преминете към по-добър хостинг още днес! Прехвърлете сайта си лесно с помощта на нашия
                                екип. Започнете сега!</p>
                        </div>
                    </div>
                </div>
                <div class="row gutter-y-24">
                    <div class="col-md-6">
                        <div class="features__item-five">
                            <div class="features__content-five">
                                <h3 class="title">Лесен и напълно управляван WordPress хостинг</h3>
                                <p>Получете бърз, сигурен и лесен WordPress хостинг с автоматични актуализации,
                                    ежедневни резервни копия и експертна поддръжка.</p>
                                <a href="hosting.html" class="tg-btn tg-border-btn-three">Вижте цените
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M8.25 6.75L10.5 9L8.25 11.25" stroke="currentColor"
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        <path
                                            d="M2.25 9C2.25 9.88642 2.42459 10.7642 2.76381 11.5831C3.10303 12.4021 3.60023 13.1462 4.22703 13.773C4.85382 14.3998 5.59794 14.897 6.41689 15.2362C7.23583 15.5754 8.11358 15.75 9 15.75C9.88642 15.75 10.7642 15.5754 11.5831 15.2362C12.4021 14.897 13.1462 14.3998 13.773 13.773C14.3998 13.1462 14.897 12.4021 15.2362 11.5831C15.5754 10.7642 15.75 9.88642 15.75 9C15.75 7.20979 15.0388 5.4929 13.773 4.22703C12.5071 2.96116 10.7902 2.25 9 2.25C7.20979 2.25 5.4929 2.96116 4.22703 4.22703C2.96116 5.4929 2.25 7.20979 2.25 9Z"
                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </a>
                            </div>
                            <div class="features__shape-three">
                                <img src="/assets/img/images/features_shape_icon01.svg" alt="shape">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="features__item-five features__item-six">
                            <div class="features__content-five">
                                <h3 class="title">Мощен и мащабируем Cloud хостинг</h3>
                                <p>Получете бърз, сигурен и лесен WordPress хостинг с автоматични актуализации,
                                    ежедневни резервни копия и експертна поддръжка.</p>
                                <a href="hosting.html" class="tg-btn tg-border-btn-three">Вижте цените
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M8.25 6.75L10.5 9L8.25 11.25" stroke="currentColor"
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        <path
                                            d="M2.25 9C2.25 9.88642 2.42459 10.7642 2.76381 11.5831C3.10303 12.4021 3.60023 13.1462 4.22703 13.773C4.85382 14.3998 5.59794 14.897 6.41689 15.2362C7.23583 15.5754 8.11358 15.75 9 15.75C9.88642 15.75 10.7642 15.5754 11.5831 15.2362C12.4021 14.897 13.1462 14.3998 13.773 13.773C14.3998 13.1462 14.897 12.4021 15.2362 11.5831C15.5754 10.7642 15.75 9.88642 15.75 9C15.75 7.20979 15.0388 5.4929 13.773 4.22703C12.5071 2.96116 10.7902 2.25 9 2.25C7.20979 2.25 5.4929 2.96116 4.22703 4.22703C2.96116 5.4929 2.25 7.20979 2.25 9Z"
                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </a>
                            </div>
                            <div class="features__shape-three">
                                <img src="/assets/img/images/features_shape_icon02.svg" alt="shape">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- features-area-end -->


    @if (session('successDomainAdd'))
        <x-modal title="Домейнът е добавен в количката!" :message="session('successDomainAdd')" :primary-url="route('domain.cart')"
            primary-text="Към количката" :secondary-url="route('domain')" secondary-text="Затвори" />
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('addDomainToCartForm');
            const header = document.getElementById('domainResultHeader');

            if (!form || !header) return;

            let isSubmitting = false;

            form.addEventListener('submit', function(event) {
                if (isSubmitting) {
                    event.preventDefault();
                    return;
                }

                isSubmitting = true;

                header.innerHTML = `
                    <div class="domain-result__loading" role="status">
                        <img class="preloading-gif" src="/assets/img/bouncing-fox.gif" alt="">
                        <p>Моля, изчакайте един момент...</p>
                    </div>
                `;
            });
        });
    </script>


</x-frontend>
