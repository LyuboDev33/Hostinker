<x-frontend>

    @section('SEO')
        <title>Споделен хостинг – бърз и надежден уеб хостинг | HostFox</title>

        <meta name="description"
            content="Споделен хостинг от HostFox с бързо SSD пространство, безплатен SSL сертификат, безплатна миграция на уебсайт и удобен контролен панел. Изберете подходящ хостинг план за вашия личен или бизнес сайт.">

        <meta name="keywords"
            content="HostFox, споделен хостинг, уеб хостинг, хостинг България, SSD хостинг, хостинг за сайт, бизнес хостинг, хостинг услуги, хостинг планове, SSL сертификат, миграция на сайт, web hosting, shared hosting">

        <meta name="robots" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1">
        <meta name="googlebot" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1">

        <link rel="canonical" href="{{ url()->current() }}">

        <meta property="og:locale" content="bg_BG">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="HostFox">

        <meta property="og:title" content="Споделен хостинг – скорост, сигурност и надеждност | HostFox">
        <meta property="og:description"
            content="Осигурете надежден дом за вашия уебсайт със споделен хостинг от HostFox. SSD пространство, безплатен SSL сертификат, безплатна миграция и лесно управление.">

        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:image:secure_url" content="{{ asset('assets/img/seo/shared-hosting.jpg') }}">
        <meta property="og:image:type" content="image/jpeg">
        <meta property="og:image:alt" content="HostFox – бърз, сигурен и надежден споделен хостинг">

        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="Споделен хостинг | HostFox">
        <meta name="twitter:description"
            content="Открийте подходящия споделен хостинг за вашия уебсайт. Бързо SSD пространство, безплатен SSL сертификат и удобно управление.">

        <meta name="twitter:image" content="{{ asset('assets/img/seo/shared-hosting.jpg') }}">
        <meta name="twitter:image:alt" content="Споделен хостинг от HostFox">

        <meta name="author" content="HostFox">
        <meta name="application-name" content="HostFox">
        <meta name="theme-color" content="#ffffff">
    @endsection

    <div class="hf-sh-page">
        <section class="hf-sh-hero">
            <div class="container">
                <div class="row align-items-center g-4">
                    <div class="col-lg-6">
                        <div class="hf-sh-eyebrow"><i class="fa-solid fa-server"></i> Споделен хостинг от HostFox</div>
                        <h1>Бърз и надежден<br>споделен хостинг</h1>
                        <p class="hf-sh-description">Дайте на вашия уебсайт сигурен и надежден дом. Стартирайте нов
                            проект или развивайте своя онлайн бизнес с бърз хостинг и удобно управление.</p>
                        <ul class="hf-sh-checklist">
                            <li><i class="fa-solid fa-circle-check"></i> Безплатна миграция на уебсайт</li>
                            <li><i class="fa-solid fa-shield-halved"></i> Безплатен SSL сертификат</li>
                            <li><i class="fa-solid fa-hard-drive"></i> Висока производителност с SSD</li>
                        </ul>
                        <div class="hf-sh-buttons">
                            <a href="#hosting-plans" class="hf-sh-btn hf-sh-primary">Разгледайте плановете <i
                                    class="fa-solid fa-arrow-right"></i></a>
                            <a href="#shared-benefits" class="hf-sh-btn hf-sh-light">Научете повече</a>
                        </div>
                        <div class="hf-sh-trust">
                            <div><i class="fa-solid fa-server"></i><span><strong>99,9% достъпност</strong>Надеждна
                                    инфраструктура</span></div>

                            <div><i class="fa-solid fa-headset"></i><span><strong>24/7 поддръжка</strong>Винаги до
                                    вас</span></div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="hf-sh-visual">
                            <div class="hf-sh-image-label"><i class="fa-solid fa-server"></i> Споделен хостинг</div>
                            <img src="{{ asset('/assets/img/hosting/b1afd86a-c26d-43e5-8f93-93d39067d30c.png') }}"
                                alt="Споделен хостинг – сървъри и свързани уебсайтове" width="1200" height="800"
                                fetchpriority="high">
                        </div>
                    </div>
                </div>
            </div>
        </section>

           <!-- pricing-area -->
        <section class="pricing__area hf-sh-pricing" id="hosting-plans">
            <div class="container">

                <div class="row">
                    <div class="col-lg-12">
                        <div class="section__title text-center mb-40">

                            <h2 class="title">
                                Хостинг планове, съобразени с вашите нужди
                            </h2>

                            <p>
                                Изберете подходящия споделен хостинг за вашия уебсайт.
                                Получавате надеждна инфраструктура, удобство и сигурност
                                на достъпна цена.
                            </p>

                        </div>
                    </div>
                </div>

                <div class="pricing__item-wrap mt-5">

                    <div class="row justify-content-center">

                        @foreach ($hostingPlans as $hostingPlan)
                            <div class="col-lg-4 col-md-6">

                                <div class="pricing__box pricing__box-two hf-sh-plan">

                                    <div class="pricing__loading">
                                        <img src="/assets/img/loading symbol GIF.gif" alt="Зареждане...">
                                        <p>Моля, изчакайте...</p>
                                    </div>

                                    <div class="hf-sh-plan-icon"><i class="fa-solid fa-server"></i></div>
                                    <div class="pricing__plan">

                                        <h4 class="title">
                                            {{ $hostingPlan->name }}
                                        </h4>

                                        <p>
                                            Бърз и надежден хостинг за вашия уебсайт
                                        </p>

                                    </div>


                                    <div class="pricing__price">

                                        <h2 class="price annual_price">

                                            {{ number_format($hostingPlan->price / 12, 2, '.', '') }} €

                                            <span>
                                                /месец
                                            </span>

                                        </h2>

                                        <p>
                                            {{ number_format($hostingPlan->renewal_price / 12, 2, '.', '') }} €
                                            /месец при подновяване
                                        </p>

                                    </div>


                                    <div class="pricing__btn">

                                        <form method="POST"
                                            action="{{ route('subscription.create', [
                                                'priceId' => $hostingPlan->stripe_price,
                                                'plan' => $hostingPlan->constant_package_name,
                                            ]) }}">

                                            @csrf

                                            <button type="submit" class="tg-btn tg-border-btn">
                                                <svg width="21" height="20" viewBox="0 0 21 20"
                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M9.66797 7.5L12.168 10L9.66797 12.5" stroke="currentColor"
                                                        stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />

                                                    <path
                                                        d="M3 10C3 10.9849 3.19399 11.9602 3.5709 12.8701C3.94781 13.7801 4.50026 14.6069 5.1967 15.3033C5.89314 15.9997 6.71993 16.5522 7.62987 16.9291C8.53982 17.306 9.51509 17.5 10.5 17.5C11.4849 17.5 12.4602 17.306 13.3701 16.9291C14.2801 16.5522 15.1069 15.9997 15.8033 15.3033C16.4997 14.6069 17.0522 13.7801 17.4291 12.8701C17.806 11.9602 18 10.9849 18 10C18 8.01088 17.2098 6.10322 15.8033 4.6967C14.3968 3.29018 12.4891 2.5 10.5 2.5C8.51088 2.5 6.60322 3.29018 5.1967 4.6967C3.79018 6.10322 3 8.01088 3 10Z"
                                                        stroke="currentColor" stroke-width="1.5"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>

                                                Избери план
                                            </button>
                                        </form>

                                    </div>


                                    <div class="pricing__list">

                                        <ul class="list-wrap">

                                            <li>

                                                <div class="icon">

                                                    <svg width="15" height="12" viewBox="0 0 15 12"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">

                                                        <path d="M1.16797 6.00016L5.33464 10.1668L13.668 1.8335"
                                                            stroke="currentColor" stroke-width="2"
                                                            stroke-linecap="round" stroke-linejoin="round" />

                                                    </svg>

                                                </div>

                                                <div class="content">

                                                    <span>
                                                        <strong>
                                                            {{ $hostingPlan->storage_gb }} GB
                                                        </strong>
                                                        SSD пространство
                                                    </span>

                                                </div>

                                            </li>


                                            <li>

                                                <div class="icon">

                                                    <svg width="15" height="12" viewBox="0 0 15 12"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">

                                                        <path d="M1.16797 6.00016L5.33464 10.1668L13.668 1.8335"
                                                            stroke="currentColor" stroke-width="2"
                                                            stroke-linecap="round" stroke-linejoin="round" />

                                                    </svg>

                                                </div>

                                                <div class="content">

                                                    <span>
                                                        Безплатен
                                                        <strong>SSL сертификат</strong>
                                                    </span>

                                                </div>

                                            </li>


                                            <li>

                                                <div class="icon">

                                                    <svg width="15" height="12" viewBox="0 0 15 12"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">

                                                        <path d="M1.16797 6.00016L5.33464 10.1668L13.668 1.8335"
                                                            stroke="currentColor" stroke-width="2"
                                                            stroke-linecap="round" stroke-linejoin="round" />

                                                    </svg>

                                                </div>

                                                <div class="content">

                                                    <span>
                                                        <strong>99.9%</strong>
                                                        гарантиран uptime
                                                    </span>

                                                </div>

                                            </li>


                                            <li>

                                                <div class="icon">

                                                    <svg width="15" height="12" viewBox="0 0 15 12"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">

                                                        <path d="M1.16797 6.00016L5.33464 10.1668L13.668 1.8335"
                                                            stroke="currentColor" stroke-width="2"
                                                            stroke-linecap="round" stroke-linejoin="round" />

                                                    </svg>

                                                </div>

                                                <div class="content">

                                                    <span>
                                                        <strong>Безплатна</strong>
                                                        миграция на уебсайт
                                                    </span>

                                                </div>

                                            </li>

                                            <li>
                                                <div class="icon">
                                                    <svg width="15" height="12" viewBox="0 0 15 12"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">

                                                        <path d="M1.16797 6.00016L5.33464 10.1668L13.668 1.8335"
                                                            stroke="currentColor" stroke-width="2"
                                                            stroke-linecap="round" stroke-linejoin="round" />

                                                    </svg>

                                                </div>

                                                <div class="content">

                                                    <span>
                                                        <strong>24/7</strong>
                                                        техническа поддръжка
                                                    </span>

                                                </div>

                                            </li>


                                            {{-- CONTROL PANEL --}}
                                            <li>
                                                <div class="icon">

                                                    <svg width="15" height="12" viewBox="0 0 15 12"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">

                                                        <path d="M1.16797 6.00016L5.33464 10.1668L13.668 1.8335"
                                                            stroke="currentColor" stroke-width="2"
                                                            stroke-linecap="round" stroke-linejoin="round" />

                                                    </svg>

                                                </div>

                                                <div class="content">

                                                    <span>
                                                        Лесен за използване контролен панел
                                                    </span>

                                                </div>

                                            </li>

                                            <li>
                                                <div class="icon">

                                                    <svg width="15" height="12" viewBox="0 0 15 12"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">

                                                        <path d="M1.16797 6.00016L5.33464 10.1668L13.668 1.8335"
                                                            stroke="currentColor" stroke-width="2"
                                                            stroke-linecap="round" stroke-linejoin="round" />

                                                    </svg>

                                                </div>

                                                <div class="content">

                                                    <span>
                                                        Подходящ за Wordpress
                                                    </span>

                                                </div>

                                            </li>


                                        </ul>

                                    </div>




                                </div>

                            </div>
                        @endforeach

                    </div>

                </div>
            </div>
        </section>
        <!-- pricing-area-end -->

        <section class="hf-sh-benefits" id="shared-benefits">
            <div class="container">
                <div class="hf-sh-heading">
                    <h2>Защо да изберете споделен хостинг от HostFox?</h2>
                    <p>Всичко, от което се нуждае вашият уебсайт, на едно място.</p>
                </div>
                <div class="row g-4">
                    <div class="col-lg-3 col-md-6">
                        <div class="hf-sh-card"><i class="fa-solid fa-gauge-high"></i>
                            <h4>Висока скорост</h4>
                            <p>Бързо SSD пространство за вашите файлове и бази данни.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="hf-sh-card"><i class="fa-solid fa-shield-halved"></i>
                            <h4>Повишена сигурност</h4>
                            <p>Безплатен SSL сертификат за сигурна връзка.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="hf-sh-card"><i class="fa-solid fa-sliders"></i>
                            <h4>Лесно управление</h4>
                            <p>Управлявайте сайтове и домейни от удобен контролен панел.</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="hf-sh-card"><i class="fa-solid fa-cloud-arrow-up"></i>
                            <h4>Резервни копия</h4>
                            <p>Допълнителна защита на файловете и базите данни.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>




        <!-- hosting-area -->
        <section class="hosting__area-three mt-5 mb-5">
            <div class="container">
                <div class="hosting__inner-wrap">

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="section__title text-center mb-60">

                                <h2 class="title text-black">
                                    Всичко необходимо за вашия уебсайт
                                </h2>

                                <p>
                                    Съчетаваме производителност, сигурност и удобство,
                                    за да можете да се съсредоточите върху развитието
                                    на своя онлайн бизнес.
                                </p>

                            </div>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-xl-3 col-lg-4 col-sm-6">
                            <div class="hosting__item-three">
                                <div class="hosting__icon-three">
                                    <img src="{{ asset('assets/img/icon/inner_hosting_icon01.svg') }}"
                                        alt="">
                                </div>
                                <div class="hosting__content-three">
                                    <h4 class="title">99,9% гарантирана достъпност</h4>
                                    <p>
                                        Надеждна хостинг инфраструктура, която се грижи
                                        вашият уебсайт да бъде достъпен по всяко време.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-sm-6">
                            <div class="hosting__item-three">
                                <div class="hosting__icon-three">
                                    <img src="{{ asset('assets/img/icon/inner_hosting_icon02.svg') }}"
                                        alt="">
                                </div>
                                <div class="hosting__content-three">
                                    <h4 class="title">Безплатен SSL сертификат</h4>
                                    <p>
                                        Защитете връзката между вашия уебсайт и неговите
                                        посетители чрез сигурна HTTPS връзка.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-sm-6">
                            <div class="hosting__item-three">
                                <div class="hosting__icon-three">
                                    <img src="{{ asset('assets/img/icon/inner_hosting_icon03.svg') }}"
                                        alt="">
                                </div>
                                <div class="hosting__content-three">
                                    <h4 class="title">Бързо SSD пространство</h4>
                                    <p>
                                        Възползвайте се от бързо дисково пространство
                                        за вашите файлове, приложения и бази данни.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-sm-6">
                            <div class="hosting__item-three">
                                <div class="hosting__icon-three">
                                    <img src="{{ asset('assets/img/icon/inner_hosting_icon04.svg') }}"
                                        alt="">
                                </div>
                                <div class="hosting__content-three">
                                    <h4 class="title">Ежедневни резервни копия</h4>
                                    <p>
                                        Допълнителна защита на вашите файлове и бази данни
                                        чрез автоматизирани резервни копия.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-sm-6">
                            <div class="hosting__item-three">
                                <div class="hosting__icon-three">
                                    <img src="{{ asset('assets/img/icon/inner_hosting_icon05.svg') }}"
                                        alt="">
                                </div>
                                <div class="hosting__content-three">
                                    <h4 class="title">Удобен контролен панел</h4>
                                    <p>
                                        Управлявайте своите хостинг услуги, домейни
                                        и настройки от едно удобно място.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-sm-6">
                            <div class="hosting__item-three">
                                <div class="hosting__icon-three">
                                    <img src="{{ asset('assets/img/icon/inner_hosting_icon06.svg') }}"
                                        alt="">
                                </div>
                                <div class="hosting__content-three">
                                    <h4 class="title">Неограничен трафик</h4>
                                    <p>
                                        Достигайте до повече посетители без фиксиран
                                        лимит на месечния трафик на вашия уебсайт.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-sm-6">
                            <div class="hosting__item-three">
                                <div class="hosting__icon-three">
                                    <img src="{{ asset('assets/img/icon/inner_hosting_icon07.svg') }}"
                                        alt="">
                                </div>
                                <div class="hosting__content-three">
                                    <h4 class="title">Сигурност и защита</h4>
                                    <p>
                                        Защитата на вашия уебсайт и неговите данни
                                        е важна част от нашите хостинг решения.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-4 col-sm-6">
                            <div class="hosting__item-three">
                                <div class="hosting__icon-three">
                                    <img src="{{ asset('assets/img/icon/inner_hosting_icon08.svg') }}"
                                        alt="">
                                </div>
                                <div class="hosting__content-three">
                                    <h4 class="title">Техническа поддръжка</h4>
                                    <p>
                                        Разчитайте на съдействие от нашия екип
                                        при въпроси и технически затруднения.
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>
        <!-- hosting-area-end -->


        <!-- features-area -->
        <section class="features__area-six">
            <div class="container">

                <div class="row">
                    <div class="col-lg-12">
                        <div class="section__title white-title text-center mb-60">

                            <h2 class="title">
                                Прехвърлете своя уебсайт без излишни усилия
                            </h2>

                            <p class="white-content">
                                Вече имате уебсайт при друг хостинг доставчик?
                                Преминете към HostFox с нашата безплатна услуга
                                за миграция. Ще ви съдействаме на всяка стъпка от процеса.
                            </p>

                        </div>
                    </div>
                </div>

                <div class="row">

                    <div class="col-lg-4 col-sm-6">
                        <div class="features__item-twelve">

                            <div class="number">
                                <svg width="12" height="34" viewBox="0 0 12 34" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11 33V1L1 11" stroke="white" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </div>

                            <div class="features__content-eight">
                                <h2 class="title">Подготовка и архивиране</h2>
                                <p>
                                    Подготвяме файловете, базите данни и необходимите
                                    настройки на вашия съществуващ уебсайт.
                                </p>
                            </div>

                        </div>
                    </div>

                    <div class="col-lg-4 col-sm-6">
                        <div class="features__item-twelve">

                            <div class="number">
                                <svg width="18" height="34" viewBox="0 0 18 34" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M1 9C1 6.87827 1.84285 4.84344 3.34315 3.34315C4.84344 1.84285 6.87827 1 9 1C11.1217 1 13.1566 1.84285 14.6569 3.34315C16.1571 4.84344 17 6.87827 17 9C17 11.196 15.872 13.05 14.682 14.63L1 33H17"
                                        stroke="white" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </div>

                            <div class="features__content-eight">
                                <h2 class="title">Миграция и конфигурация</h2>
                                <p>
                                    Прехвърляме вашия уебсайт към HostFox и извършваме
                                    необходимите настройки за неговата работа.
                                </p>
                            </div>

                        </div>
                    </div>

                    <div class="col-lg-4 col-sm-6">
                        <div class="features__item-twelve">

                            <div class="number">
                                <svg width="18" height="34" viewBox="0 0 18 34" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M9 17C10.5823 17 12.129 16.5308 13.4446 15.6518C14.7602 14.7727 15.7855 13.5233 16.391 12.0615C16.9965 10.5997 17.155 8.99113 16.8463 7.43928C16.5376 5.88743 15.7757 4.46197 14.6569 3.34315C13.538 2.22433 12.1126 1.4624 10.5607 1.15372C9.00887 0.84504 7.40034 1.00347 5.93853 1.60897C4.47672 2.21447 3.22729 3.23985 2.34824 4.55544C1.46919 5.87103 1 7.41775 1 9"
                                        stroke="white" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path
                                        d="M1 25C1 26.5823 1.46919 28.129 2.34824 29.4446C3.22729 30.7602 4.47672 31.7855 5.93853 32.391C7.40034 32.9965 9.00887 33.155 10.5607 32.8463C12.1126 32.5376 13.538 31.7757 14.6569 30.6569C15.7757 29.538 16.5376 28.1126 16.8463 26.5607C17.155 25.0089 16.9965 23.4003 16.391 21.9385C15.7855 20.4767 14.7602 19.2273 13.4446 18.3482C12.129 17.4692 10.5823 17 9 17"
                                        stroke="white" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </div>

                            <div class="features__content-eight">
                                <h2 class="title">Тестване и стартиране</h2>
                                <p>
                                    Проверяваме функционалността на вашия уебсайт,
                                    преди да го пуснем в експлоатация на новия хостинг.
                                </p>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- features-area-end -->


        <!-- support-area -->
        <section class="support__area support__area-two mt-5">
            <div class="container">
                <div class="support__inner-wrap-two has-animation">

                    <div class="row align-items-center">

                        <div class="col-lg-5 order-0 order-lg-2">
                            <div class="support__thumb support__thumb-two">
                                <img src="{{ asset('assets/img/images/suport_img02.jpg') }}"
                                    alt="Клиентска и техническа поддръжка от HostFox" data-aos="fade-left"
                                    data-aos-delay="200">
                            </div>
                        </div>

                        <div class="col-lg-7">
                            <div class="support__content support__content-two">

                                <div class="section__title mb-40">
                                    <h2 class="title">
                                        Вашият надежден партньор в онлайн пространството
                                    </h2>
                                </div>

                                <div class="support__list-wrap">

                                    <div class="support__list-item support__list-item-two">

                                        <div class="icon">
                                            <svg width="32" height="33" viewBox="0 0 24 24" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M22 16.92V20a2 2 0 0 1-2.18 2A19.79 19.79 0 0 1 3 5.18 2 2 0 0 1 5 3h3.09a2 2 0 0 1 2 1.72l.5 3.1a2 2 0 0 1-.57 2.11L8.7 11.3a16 16 0 0 0 4 4l1.37-1.32a2 2 0 0 1 2.11-.57l3.1.5A2 2 0 0 1 22 16.92Z"
                                                    stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        </div>

                                        <div class="content">
                                            <h5 class="title">Професионална техническа поддръжка</h5>
                                            <p>
                                                Получете съдействие при технически въпроси,
                                                настройки и управление на вашия хостинг.
                                            </p>
                                        </div>

                                    </div>

                                    <div class="support__list-item support__list-item-two">

                                        <div class="icon">
                                            <svg width="32" height="33" viewBox="0 0 24 24" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M3 14v-3a9 9 0 0 1 18 0v3M3 13h3v7H4a2 2 0 0 1-2-2v-3a2 2 0 0 1 1-2ZM21 13h-3v7h2a2 2 0 0 0 2-2v-3a2 2 0 0 0-1-2ZM18 20c0 2-3 2-6 2"
                                                    stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        </div>

                                        <div class="content">
                                            <h5 class="title">Индивидуално съдействие</h5>
                                            <p>
                                                Ще ви помогнем да изберете подходящия хостинг
                                                план според нуждите на вашия уебсайт.
                                            </p>
                                        </div>

                                    </div>

                                    <div class="support__list-item support__list-item-two">

                                        <div class="icon">
                                            <svg width="32" height="33" viewBox="0 0 24 24" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M7 10v11H3V10h4ZM7 19l3 2h8a2 2 0 0 0 2-1.6l1.5-7A2 2 0 0 0 19.5 10H15l1-5a2 2 0 0 0-3.5-1.5L7 10"
                                                    stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        </div>

                                        <div class="content">
                                            <h5 class="title">Вашето удовлетворение е наш приоритет</h5>
                                            <p>
                                                Стремим се да предоставяме надеждни услуги,
                                                прозрачно обслужване и персонално отношение
                                                към всеки наш клиент.
                                            </p>
                                        </div>

                                    </div>

                                </div>

                                <a href="{{ url('/contacts') }}" class="tg-link-btn">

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

                            </div>
                        </div>

                    </div>

                    <svg class="shape" width="158" height="24" viewBox="0 0 158 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M1 23C30 5 60 0 80 2S60 16 48 18S100 0 108 4S90 14 87 16S130 6 157 7" fill="none"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>

                </div>
            </div>
        </section>
        <!-- support-area-end -->


        <!-- features-area -->
        <section class="features__area-three mt-4 mb-4">
            <div class="container">

                <div class="features__inner-wrap-two" data-background="{{ asset('assets/img/bg/features_bg.jpg') }}">

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="section__title text-center mb-5">

                                <h2 class="title">
                                    Подходящият хостинг за вашия проект
                                </h2>

                                <p>
                                    Независимо дали стартирате първия си уебсайт
                                    или развивате съществуващ онлайн бизнес,
                                    при HostFox ще откриете подходящото решение.
                                </p>

                            </div>
                        </div>
                    </div>

                    <div class="row gutter-y-24">

                        <div class="col-md-6">
                            <div class="features__item-five">

                                <div class="features__content-five">

                                    <h3 class="title">
                                        Хостинг за лични и бизнес сайтове
                                    </h3>

                                    <p>
                                        Стартирайте своя уебсайт с надежден споделен
                                        хостинг, безплатен SSL сертификат и удобен
                                        контролен панел за лесно управление.
                                    </p>

                                    <a href="#hosting-plans" class="tg-btn tg-border-btn-three">
                                        Вижте плановете

                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M8.25 6.75L10.5 9L8.25 11.25" stroke="currentColor"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            <circle cx="9" cy="9" r="7" stroke="currentColor"
                                                stroke-width="1.5" />
                                        </svg>

                                    </a>

                                </div>

                                <div class="features__shape-three">
                                    <img src="{{ asset('assets/img/images/features_shape_icon01.svg') }}"
                                        alt="">
                                </div>

                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="features__item-five features__item-six">

                                <div class="features__content-five">

                                    <h3 class="title">
                                        Хостинг за развиващи се проекти
                                    </h3>

                                    <p>
                                        Вашият бизнес се разраства? Изберете хостинг
                                        план с повече дисково пространство, съобразен
                                        с нуждите на вашия развиващ се уебсайт.
                                    </p>

                                    <a href="#hosting-plans" class="tg-btn tg-border-btn-three">
                                        Вижте плановете

                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M8.25 6.75L10.5 9L8.25 11.25" stroke="currentColor"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            <circle cx="9" cy="9" r="7" stroke="currentColor"
                                                stroke-width="1.5" />
                                        </svg>

                                    </a>

                                </div>

                                <div class="features__shape-three">
                                    <img src="{{ asset('assets/img/images/features_shape_icon02.svg') }}"
                                        alt="">
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>
        <!-- features-area-end -->


    </div>

    <div class="hosting__loading-overlay" role="status" aria-live="polite">
        <div class="bg-white rounded-circle p-5">
            <img src="/assets/img/bouncing-fox.gif" alt="Зареждане...">
            <p>Моля, изчакайте...</p>
        </div>
    </div>


    <x-session-message session-key="needToBeLogged" type="warning" title="Необходим е акаунт"
        text='За да се абонирате е нужно да имате акаунт в нашата система. В случай, че вече имате акаунт, натиснете "Вход" и влезте в профила си. Ако не - направете си регистрация.'
        :modal="true">

        <div class="d-flex gap-2 mt-4">

            <a href="{{ route('login') }}" class="tg-btn tg-border-btn rounded-pill">
                Вход
            </a>

            <a href="{{ route('register') }}" class="tg-btn tg-border-btn rounded-pill">
                Регистрация
            </a>

        </div>

        <hr>

    </x-session-message>


    {{-- NOT ENOUGH SPACE --}}
    <x-session-message session-key="errorNonEnoughSpace" type="warning" title="Момент! Има техническа неизправност."
        :modal="true" text="Моля да ни извините. Свържете се с нас за доп. информация!" />


    {{-- SUBSCRIPTION ALREADY EXISTS --}}
    <x-session-message session-key="subscriptionAlreadyExists" type="warning" title="Вече имате активен абонамент"
        :modal="true" text="Вече имате активен абонамент към нашата услуга." />


    <script>
        let isSubmitting = false;

        document.querySelectorAll('.pricing__box form').forEach(form => {
            form.addEventListener('submit', function(event) {
                if (isSubmitting) {
                    event.preventDefault();
                    return;
                }

                if (!this.checkValidity()) {
                    return;
                }

                isSubmitting = true;

                // Disable all hosting plan buttons.
                document.querySelectorAll('.pricing__box button[type="submit"]').forEach(button => {
                    button.disabled = true;
                });

                // Activate the full-screen loading overlay.
                document.body.classList.add('hosting-is-loading');
            });
        });
    </script>

</x-frontend>
