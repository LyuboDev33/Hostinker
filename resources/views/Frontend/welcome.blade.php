<x-frontend>

    @section('SEO')
        <title>HostFox – Бърз и надежден уеб хостинг и домейни</title>

        <meta name="description"
            content="Открийте бърз и надежден уеб хостинг, регистрация и трансфер на домейни с HostFox. Безплатен SSL сертификат, миграция на уебсайт, удобен контролен панел и техническа поддръжка.">

        <meta name="keywords"
            content="HostFox, хостинг, уеб хостинг, хостинг България, споделен хостинг, домейни, регистрация на домейн, трансфер на домейн, SSD хостинг, бизнес хостинг, хостинг услуги, хостинг за сайт, SSL сертификат, web hosting, domain registration">

        <meta name="robots" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1">
        <meta name="googlebot" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1">

        <link rel="canonical" href="{{ url('/') }}">

        <meta property="og:locale" content="bg_BG">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="HostFox">

        <meta property="og:title" content="HostFox – Вашият надежден партньор за хостинг и домейни">

        <meta property="og:description"
            content="Вашето онлайн присъствие започва с HostFox. Бърз и сигурен уеб хостинг, регистрация на домейни, безплатен SSL сертификат и лесно управление на вашите услуги на едно място.">

        <meta property="og:url" content="{{ url('/') }}">
        <meta property="og:image:secure_url" content="{{ asset('assets/img/seo/homepage.jpg') }}">
        <meta property="og:image:type" content="image/jpeg">
        <meta property="og:image:alt" content="HostFox – Бърз, сигурен и надежден уеб хостинг и домейни">

        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="HostFox – Уеб хостинг и домейни">

        <meta name="twitter:description"
            content="Дайте надежден дом на вашия уебсайт с HostFox. Бърз уеб хостинг, регистрация на домейни, безплатен SSL сертификат и техническа поддръжка.">

        <meta name="twitter:image" content="{{ asset('assets/img/seo/homepage.jpg') }}">
        <meta name="twitter:image:alt" content="HostFox – Вашият надежден партньор онлайн">

        <meta name="author" content="HostFox">
        <meta name="application-name" content="HostFox">
        <meta name="theme-color" content="#251940">
    @endsection

    <!-- HostFox Hero -->
    <section class="hf-home-hero">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-xl-6 col-lg-6">
                    <div class="hf-home-content">

                        <span class="hf-home-badge">
                            <i class="fa-solid fa-bolt"></i>
                            Вашият надежден партньор онлайн
                        </span>

                        <h1>
                            Бърз и надежден хостинг
                            <span>от HostFox.</span>
                        </h1>

                        <p class="hf-home-description">
                            Всичко необходимо за вашето онлайн присъствие
                            на едно място. Надежден уеб хостинг, уникални
                            домейни и професионални решения за вашия бизнес.
                        </p>

                        <ul class="hf-home-features">
                            <li>
                                <i class="fa-solid fa-circle-check"></i>
                                Безплатна миграция на уебсайт
                            </li>

                            <li>
                                <i class="fa-solid fa-circle-check"></i>
                                Безплатен SSL сертификат
                            </li>

                            <li>
                                <i class="fa-solid fa-circle-check"></i>
                                Бързи и сигурни сървъри
                            </li>
                        </ul>

                        <div class="hf-home-actions">

                            <a href="{{ route('hosting.shared') }}" class="hf-home-btn">
                                Разгледай плановете
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>

                            <div class="hf-home-price">
                                <span>Планове от</span>

                                <div>
                                    <strong>2.99 €</strong>
                                    <small>/ месец</small>
                                </div>
                            </div>

                        </div>

                        <div class="hf-home-benefits">

                            <span>
                                <i class="fa-solid fa-shield-halved"></i>
                                Сигурност
                            </span>

                            <span>
                                <i class="fa-solid fa-gauge-high"></i>
                                Производителност
                            </span>

                            <span>
                                <i class="fa-solid fa-headset"></i>
                                Техническа поддръжка
                            </span>

                        </div>

                    </div>
                </div>

                <div class="col-xl-6 col-lg-6">
                    <div class="hf-home-visual">

                        <div class="hf-home-visual-glow"></div>

                        <img src="/assets/img/banner/h2_hero_img.png" alt="Бърз и надежден уеб хостинг от HostFox"
                            class="hf-home-image" fetchpriority="high">

                        <div class="hf-home-floating hf-home-floating-top">
                            <div class="hf-home-floating-icon">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>

                            <div>
                                <strong>Защитен хостинг</strong>
                                <small>Безплатен SSL сертификат</small>
                            </div>
                        </div>

                        <div class="hf-home-floating hf-home-floating-bottom">
                            <div class="hf-home-floating-icon">
                                <i class="fa-solid fa-bolt"></i>
                            </div>

                            <div>
                                <strong>Висока скорост</strong>
                                <small>Оптимална производителност</small>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- HostFox Hero End -->

    <div class="hf-front-rest">
        <section class="hf-front-section" id="hosting-plans">
            <div class="container">
                <div class="hf-front-heading">
                    <span class="hf-front-label"><i class="fa-solid fa-server"></i> Хостинг решения</span>
                    <h2>Големи идеи. <span>Надежден хостинг.</span></h2>
                    <p>От първия ви уебсайт до развиващия се онлайн бизнес — изберете хостинг според вашите нужди.</p>
                </div>
                <div class="hf-front-services">
                    <article class="hf-front-card hf-front-service">
                        <div class="hf-front-icon"><i class="fa-solid fa-server"></i></div>
                        <h3>Уеб хостинг</h3>
                        <p>Подходящ за бизнес сайтове, онлайн магазини и PHP приложения. Управлявайте своите файлове, бази данни и домейни от едно място.</p>
                        <ul class="hf-front-checks">
                            <li><i class="fa-solid fa-circle-check"></i> Безплатен SSL сертификат</li>
                            <li><i class="fa-solid fa-circle-check"></i> Удобен контролен панел</li>
                            <li><i class="fa-solid fa-circle-check"></i> Техническо съдействие</li>
                        </ul>
                        <a class="hf-front-btn" href="{{ route('hosting.shared') }}">Разгледай плановете <i class="fa-solid fa-arrow-right"></i></a>
                    </article>
                    <article class="hf-front-card hf-front-service hf-front-service-tinted">
                        <div class="hf-front-icon"><i class="fa-brands fa-wordpress"></i></div>
                        <h3>Хостинг за WordPress</h3>
                        <p>Дайте надежден дом на вашия WordPress сайт, блог или WooCommerce магазин с нашите уеб хостинг планове.</p>
                        <ul class="hf-front-checks">
                            <li><i class="fa-solid fa-circle-check"></i> Поддръжка на PHP и MySQL</li>
                            <li><i class="fa-solid fa-circle-check"></i> Безплатна стандартна миграция</li>
                            <li><i class="fa-solid fa-circle-check"></i> Лесно управление на сайта</li>
                        </ul>
                        <a class="hf-front-btn" href="{{ route('hosting.shared') }}">Избери хостинг <i class="fa-solid fa-arrow-right"></i></a>
                    </article>
                </div>
            </div>
        </section>

        <section class="hf-front-domain">
            <div class="container">
                <div class="hf-front-dark hf-front-domain-box">
                    <div class="hf-front-domain-content">
                        <span class="hf-front-label"><i class="fa-solid fa-globe"></i> Регистрация на домейни</span>
                        <h2>Всяка голяма идея започва с <span>едно име.</span></h2>
                        <p>Открийте свободен домейн за вашия бизнес, бранд или следващ онлайн проект.</p>
                        <a href="{{ route('domain') }}" class="hf-front-btn hf-front-btn-white">Провери свободен домейн <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                    <div class="hf-front-domain-visual">
                        <div class="hf-front-address"><i class="fa-solid fa-lock"></i><span>www.</span><strong>yourbrand</strong><span>.com</span></div>
                        <div class="hf-front-extensions">
                            <span>.com</span><span>.net</span><span>.org</span><span>.online</span><span>.me</span><span>.tech</span>
                        </div>
                        <p>Открийте подходящото домейн разширение</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="hf-front-section">
            <div class="container">
                <div class="hf-front-heading">
                    <span class="hf-front-label"><i class="fa-solid fa-layer-group"></i> Вашите предимства</span>
                    <h2>Всичко важно. <span>На едно място.</span></h2>
                    <p>Инструментите, от които се нуждаете, за да управлявате и развивате своя уебсайт.</p>
                </div>
                <div class="hf-front-bento">
                    <article class="hf-front-card hf-front-bento-wide hf-front-panel">
                        <div>
                            <div class="hf-front-icon"><i class="fa-solid fa-sliders"></i></div>
                            <h3>Вашият сайт. Вашият контрол.</h3>
                            <p>Управлявайте уебсайтове, файлове, бази данни и PHP настройки чрез контролния панел на HostFox.</p>
                            <a class="hf-front-link" href="{{ route('hosting.shared') }}">Научи повече <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                        <div class="hf-front-panel-visual" aria-hidden="true">
                            <div class="hf-front-panel-top"><b>HostFox</b><span>•••</span></div>
                            <div class="hf-front-panel-grid">
                                <span><i class="fa-solid fa-globe"></i> Уебсайтове</span>
                                <span><i class="fa-solid fa-folder-open"></i> Файлове</span>
                                <span><i class="fa-solid fa-database"></i> Бази данни</span>
                                <span><i class="fa-solid fa-code"></i> PHP</span>
                            </div>
                        </div>
                    </article>
                    <article class="hf-front-card hf-front-security">
                        <div class="hf-front-icon"><i class="fa-solid fa-shield-halved"></i></div>
                        <h3>Защитена връзка</h3>
                        <p>Безплатен SSL сертификат за криптирана HTTPS връзка с посетителите на вашия сайт.</p>
                        <div class="hf-front-ssl"><i class="fa-solid fa-lock"></i> HTTPS <i class="fa-solid fa-circle-check"></i></div>
                    </article>
                    <article class="hf-front-card">
                        <div class="hf-front-icon"><i class="fa-solid fa-gauge-high"></i></div>
                        <h3>Производителност</h3>
                        <p>Хостинг среда, създадена с фокус върху бързината и стабилната работа на вашите приложения.</p>
                    </article>
                    <article class="hf-front-card">
                        <div class="hf-front-icon"><i class="fa-solid fa-code"></i></div>
                        <h3>Свобода за разработчиците</h3>
                        <p>PHP, MySQL и инструменти за управление на вашите уеб проекти.</p>
                    </article>
                    <article class="hf-front-card">
                        <div class="hf-front-icon"><i class="fa-solid fa-globe"></i></div>
                        <h3>Управление на домейни</h3>
                        <p>Регистрация, трансфер и управление на домейни от един потребителски акаунт.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="hf-front-why">
            <div class="container">
                <div class="hf-front-why-box">
                    <div class="hf-front-why-image">
                        <img src="{{ asset('assets/img/images/h2_choose_img.png') }}" alt="Хостинг услуги и техническо съдействие от HostFox" loading="lazy">
                    </div>
                    <div class="hf-front-why-content">
                        <span class="hf-front-label"><i class="fa-solid fa-heart"></i> Защо HostFox?</span>
                        <h2>За нас е важно <span>да ви чуваме.</span></h2>
                        <p>Вярваме, че добрият хостинг не се изчерпва с технологиите. Той започва с разбирането на хората, които го използват.</p>
                        <p>Слушаме вашите идеи, въпроси и предложения, за да развиваме HostFox според реалните нужди на нашите клиенти.</p>
                        <div class="hf-front-values">
                            <span><i class="fa-solid fa-check"></i> Лично отношение</span>
                            <span><i class="fa-solid fa-check"></i> Прозрачни условия</span>
                            <span><i class="fa-solid fa-check"></i> Техническо съдействие</span>
                            <span><i class="fa-solid fa-check"></i> Постоянно развитие</span>
                        </div>
                        <a class="hf-front-btn" href="{{ route('contact') }}">Нека поговорим <i class="fa-regular fa-comments"></i></a>
                    </div>
                </div>
            </div>
        </section>

        <section class="hf-front-section hf-front-migration">
            <div class="container">
                <div class="hf-front-heading">
                    <span class="hf-front-label"><i class="fa-solid fa-right-left"></i> Безплатна миграция</span>
                    <h2>Нов хостинг. <span>Същият уебсайт.</span></h2>
                    <p>При закупуване на хостинг съдействаме за стандартното преместване на вашия съвместим уебсайт без допълнителна такса.</p>
                </div>
                <div class="hf-front-steps">
                    <article class="hf-front-card"><span class="hf-front-step">01</span><div class="hf-front-icon"><i class="fa-solid fa-comments"></i></div><h3>Уточняваме детайлите</h3><p>Разглеждаме вашия сайт и уточняваме необходимите достъпи и условия за миграция.</p></article>
                    <article class="hf-front-card"><span class="hf-front-step">02</span><div class="hf-front-icon"><i class="fa-solid fa-right-left"></i></div><h3>Преместваме сайта</h3><p>Прехвърляме файловете и базите данни и съдействаме с необходимите настройки.</p></article>
                    <article class="hf-front-card"><span class="hf-front-step">03</span><div class="hf-front-icon"><i class="fa-solid fa-circle-check"></i></div><h3>Проверяваме работата</h3><p>Проверяваме основните функции на сайта след преместването към HostFox.</p></article>
                </div>
                <div class="hf-front-final hf-front-dark">
                    <div><h3>Готови ли сте за ново начало?</h3><p>Разкажете ни за вашия уебсайт. Ще ви съдействаме с преместването.</p></div>
                    <a class="hf-front-btn hf-front-btn-white" href="{{ route('contact') }}">Свържи се с нас <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </section>
    </div>

    <style>

    </style>

</x-frontend>



