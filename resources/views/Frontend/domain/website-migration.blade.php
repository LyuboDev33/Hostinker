<x-frontend>

    @section('SEO')
        <title>Безплатна миграция на уебсайт – Смяна на хостинг | HostFox</title>
        <meta name="description"
            content="Преместете своя уебсайт към HostFox без такса за стандартна миграция. Прехвърляне на файлове, бази данни, DNS настройки и техническо съдействие при смяна на хостинг доставчика.">
        <meta name="keywords"
            content="HostFox, безплатна миграция на уебсайт, миграция на сайт, прехвърляне на сайт, преместване на уебсайт, смяна на хостинг, смяна на хостинг доставчик, WordPress миграция, Laravel миграция, прехвърляне на онлайн магазин, миграция на бази данни, DNS настройки, уеб хостинг, website migration, hosting migration">
        <meta name="robots" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1">
        <meta name="googlebot" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1">
        <link rel="canonical" href="{{ url()->current() }}">

        <meta property="og:locale" content="bg_BG">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="HostFox">
        <meta property="og:title" content="Безплатна миграция на уебсайт – Нов дом за вашия сайт | HostFox">
        <meta property="og:description"
            content="Сменете своя хостинг доставчик без излишни технически затруднения. HostFox ще се погрижи за прехвърлянето на вашите файлове, бази данни и необходимите настройки без допълнителна такса за стандартна миграция.">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:image:secure_url"
            content="{{ asset('assets/img/hostfox-seo.png') }}?v={{ filemtime(public_path('assets/img/hostfox-seo.png')) }}">
        <meta property="og:image:type" content="image/png">
        <meta property="og:image:alt" content="HostFox – Безплатна миграция на уебсайтове и онлайн магазини">

        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="Безплатна миграция на уебсайт | HostFox">
        <meta name="twitter:description"
            content="Плащате за хостинг, не за преместване. Безплатна стандартна миграция на съвместими WordPress, Laravel, PHP и HTML уебсайтове към HostFox.">
        <meta name="twitter:image"
            content="{{ asset('assets/img/hostfox-seo.png') }}?v={{ filemtime(public_path('assets/img/hostfox-seo.png')) }}">
        <meta name="twitter:image:alt" content="Безплатно прехвърляне на уебсайт към HostFox">

        <meta name="author" content="HostFox">
        <meta name="application-name" content="HostFox">
        <meta name="theme-color" content="#ffffff">
    @endsection

    <div class="hf-migration-page">

        {{-- HERO --}}

        <section class="hf-migration-hero">
            <div class="container">

                <div class="hf-migration-hero-grid">

                    <div class="hf-migration-hero-content">

                        <span class="hf-migration-badge">
                            <i class="fa-solid fa-truck-fast"></i>
                            Безплатна миграция на уебсайт
                        </span>

                        <h1>Нов дом за вашия сайт.<br><span>Без такса за преместване.</span></h1>

                        <p>
                            Искате да смените настоящия си хостинг доставчик?
                            Преминете към HostFox, а ние ще се погрижим
                            за прехвърлянето на вашия уебсайт.
                        </p>

                        <p>
                            Без излишни технически затруднения и без
                            допълнителни разходи за самата миграция.
                        </p>

                        <div class="hf-migration-actions">

                            <a href="{{ route('contact') }}" class="hf-migration-btn">
                                Заяви безплатна миграция
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>

                            <a href="{{ route('hosting.shared') }}" class="hf-migration-btn hf-migration-btn-outline">
                                Хостинг планове
                            </a>

                        </div>

                        <div class="hf-migration-hero-benefits">
                            <span><i class="fa-solid fa-circle-check"></i> Без такса за миграция</span>
                            <span><i class="fa-solid fa-circle-check"></i> Техническо съдействие</span>
                            <span><i class="fa-solid fa-circle-check"></i> Внимателно прехвърляне</span>
                        </div>

                    </div>

                    {{-- MIGRATION ILLUSTRATION --}}

                    <div class="hf-migration-visual">

                        <div class="hf-migration-visual-glow"></div>

                        <div class="hf-migration-demo">

                            <div class="hf-migration-demo-header">

                                <div class="hf-migration-demo-dots">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </div>

                                <span>Миграция на уебсайт</span>

                                <i class="fa-solid fa-shield-halved"></i>

                            </div>

                            <div class="hf-migration-demo-body">

                                <div class="hf-migration-demo-website">

                                    <div class="hf-migration-demo-icon">
                                        <i class="fa-solid fa-globe"></i>
                                    </div>

                                    <div>
                                        <small>Вашият уебсайт</small>
                                        <strong>yourwebsite.com</strong>
                                    </div>

                                    <i class="fa-solid fa-circle-check hf-migration-check"></i>

                                </div>

                                <div class="hf-migration-demo-servers">

                                    <div class="hf-migration-demo-server">

                                        <div class="hf-migration-server-icon">
                                            <i class="fa-solid fa-server"></i>
                                        </div>

                                        <strong>Стар хостинг</strong>
                                        <small>Настоящ доставчик</small>

                                    </div>

                                    <div class="hf-migration-demo-arrow">
                                        <span></span>
                                        <i class="fa-solid fa-arrow-right"></i>
                                        <span></span>
                                    </div>

                                    <div class="hf-migration-demo-server hf-migration-demo-hostfox">

                                        <div class="hf-migration-server-icon">
                                            <img src="{{ asset('assets/img/logo/hostfox-purple.png') }}" alt="HostFox">
                                        </div>

                                        <strong>HostFox</strong>
                                        <small>Вашият нов хостинг</small>

                                    </div>

                                </div>

                                <div class="hf-migration-demo-files">

                                    <div>
                                        <i class="fa-regular fa-folder-open"></i>
                                        <span>Файлове</span>
                                        <i class="fa-solid fa-check hf-migration-check"></i>
                                    </div>

                                    <div>
                                        <i class="fa-solid fa-database"></i>
                                        <span>Бази данни</span>
                                        <i class="fa-solid fa-check hf-migration-check"></i>
                                    </div>

                                    <div>
                                        <i class="fa-solid fa-gear"></i>
                                        <span>Настройки</span>
                                        <i class="fa-solid fa-check hf-migration-check"></i>
                                    </div>

                                </div>

                                <div class="hf-migration-demo-progress">
                                    <div>
                                        <span>Примерна миграция</span>
                                        <strong>100%</strong>
                                    </div>
                                    <div class="hf-migration-progress-track">
                                        <span></span>
                                    </div>
                                </div>

                                <div class="hf-migration-demo-success">
                                    <i class="fa-solid fa-circle-check"></i>
                                    Уебсайтът е успешно прехвърлен!
                                </div>

                                <div class="hf-migration-demo-price">
                                    <span>Цена за миграция</span>
                                    <strong>0.00 €</strong>
                                </div>

                            </div>

                        </div>

                        <div class="hf-migration-floating-icon hf-migration-floating-folder">
                            <i class="fa-solid fa-folder-open"></i>
                        </div>

                        <div class="hf-migration-floating-icon hf-migration-floating-shield">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>

                    </div>

                </div>

            </div>
        </section>


        {{-- WHAT IS INCLUDED --}}

        <section class="hf-migration-section">
            <div class="container">

                <div class="hf-migration-heading">

                    <span class="hf-migration-badge">
                        Ние се грижим за техническата част
                    </span>

                    <h2>Какво включва безплатната миграция?</h2>

                    <p>
                        От файловете на вашия сайт до необходимите настройки
                        за работа в новата хостинг среда.
                    </p>

                </div>

                <div class="hf-migration-features">

                    <article class="hf-migration-feature">

                        <div class="hf-migration-feature-icon">
                            <i class="fa-regular fa-folder-open"></i>
                        </div>

                        <h3>Файлове на уебсайта</h3>

                        <p>
                            Прехвърляне на файловете, изображенията,
                            документите и останалото съдържание на вашия сайт.
                        </p>

                    </article>

                    <article class="hf-migration-feature">

                        <div class="hf-migration-feature-icon">
                            <i class="fa-solid fa-database"></i>
                        </div>

                        <h3>Бази данни</h3>

                        <p>
                            Експортиране и импортиране на съвместимите
                            бази данни в новата хостинг среда.
                        </p>

                    </article>

                    <article class="hf-migration-feature">

                        <div class="hf-migration-feature-icon">
                            <i class="fa-solid fa-globe"></i>
                        </div>

                        <h3>DNS настройки</h3>

                        <p>
                            Съдействие при свързването на вашия домейн
                            с новия хостинг и настройването на DNS записите.
                        </p>

                    </article>

                    <article class="hf-migration-feature">

                        <div class="hf-migration-feature-icon">
                            <i class="fa-solid fa-list-check"></i>
                        </div>

                        <h3>Проверка на уебсайта</h3>

                        <p>
                            Проверка на основните функционалности
                            на сайта след неговото прехвърляне.
                        </p>

                    </article>

                </div>

                <div class="hf-migration-platforms">

                    <span>Подходящо за:</span>

                    <div>
                        <i class="fa-brands fa-wordpress"></i>
                        WordPress
                    </div>

                    <div>
                        <i class="fa-brands fa-php"></i>
                        PHP уебсайтове
                    </div>

                    <div>
                        <i class="fa-brands fa-laravel"></i>
                        Laravel
                    </div>

                    <div>
                        <i class="fa-brands fa-html5"></i>
                        HTML уебсайтове
                    </div>

                </div>

            </div>
        </section>


        {{-- HOW IT WORKS --}}

        <section class="hf-migration-section">
            <div class="container">

                <div class="hf-migration-heading">

                    <span class="hf-migration-badge">
                        Само три стъпки
                    </span>

                    <h2>Как протича миграцията?</h2>

                    <p>
                        Не е необходимо да имате технически познания.
                        Нашият екип ще ви съдейства през целия процес.
                    </p>

                </div>

                <div class="hf-migration-steps">

                    <article class="hf-migration-step">

                        <span class="hf-migration-step-number">01</span>

                        <div class="hf-migration-feature-icon">
                            <i class="fa-regular fa-comments"></i>
                        </div>

                        <h3>Свържете се с нас</h3>

                        <p>
                            Разкажете ни повече за вашия уебсайт,
                            настоящия хостинг и услугите, които използвате.
                            Ще уточним необходимите условия за миграцията.
                        </p>

                    </article>

                    <article class="hf-migration-step">

                        <span class="hf-migration-step-number">02</span>

                        <div class="hf-migration-feature-icon">
                            <i class="fa-solid fa-server"></i>
                        </div>

                        <h3>Изберете хостинг план</h3>

                        <p>
                            Изберете подходящия хостинг план за вашия сайт.
                            Предоставете ни необходимия временен достъп
                            до настоящата хостинг среда по сигурен начин.
                        </p>

                    </article>

                    <article class="hf-migration-step">

                        <span class="hf-migration-step-number">03</span>

                        <div class="hf-migration-feature-icon">
                            <i class="fa-solid fa-rocket"></i>
                        </div>

                        <h3>Останалото е наша грижа</h3>

                        <p>
                            Ще прехвърлим вашия сайт, ще проверим
                            работата му и ще координираме преминаването
                            към новия хостинг с вас.
                        </p>

                    </article>

                </div>

            </div>
        </section>


        {{-- PRICING --}}

        <section class="hf-migration-section">
            <div class="container">

                <div class="hf-migration-pricing">

                    <div class="hf-migration-pricing-content">

                        <span class="hf-migration-badge">
                            <i class="fa-solid fa-heart"></i>
                            Без скрити такси за миграция
                        </span>

                        <h2>Плащате за хостинг.<br>Не за преместване.</h2>

                        <p>
                            В HostFox вярваме, че преминаването към нов
                            хостинг доставчик трябва да бъде лесно.
                            Затова не начисляваме допълнителна такса
                            за стандартна миграция на съвместим уебсайт.
                        </p>

                        <p>
                            Заплащате единствено избрания хостинг план
                            и услугите за домейн, ако имате нужда от тях.
                        </p>

                        <a href="{{ route('hosting.shared') }}" class="hf-migration-btn">
                            Разгледай хостинг плановете
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </div>

                    <div class="hf-migration-price-card">

                        <div class="hf-migration-price-header">

                            <div class="hf-migration-price-icon">
                                <i class="fa-solid fa-receipt"></i>
                            </div>

                            <div>
                                <h3>Вашата миграция</h3>
                                <small>Ясни и прозрачни условия</small>
                            </div>

                        </div>

                        <div class="hf-migration-price-row">
                            <span>Прехвърляне на файлове</span>
                            <strong>0.00 €</strong>
                        </div>

                        <div class="hf-migration-price-row">
                            <span>Прехвърляне на бази данни</span>
                            <strong>0.00 €</strong>
                        </div>

                        <div class="hf-migration-price-row">
                            <span>Съдействие при настройките</span>
                            <strong>0.00 €</strong>
                        </div>

                        <div class="hf-migration-price-row">
                            <span>Проверка след миграция</span>
                            <strong>0.00 €</strong>
                        </div>

                        <div class="hf-migration-price-total">
                            <span>Общо за миграцията</span>
                            <strong>0.00 €</strong>
                        </div>

                        <div class="hf-migration-price-note">
                            <i class="fa-solid fa-circle-info"></i>
                            <span>
                                Хостингът и евентуалната регистрация,
                                подновяване или трансфер на домейн
                                се заплащат отделно.
                            </span>
                        </div>

                    </div>

                </div>

            </div>
        </section>


        {{-- FAQ --}}

        <section class="hf-migration-section">
            <div class="container">

                <div class="hf-migration-heading">

                    <span class="hf-migration-badge">
                        Помощен център
                    </span>

                    <h2>Често задавани въпроси</h2>

                    <p>
                        Всичко необходимо, преди да преместите
                        своя уебсайт към HostFox.
                    </p>

                </div>

                <div class="hf-migration-faq">

                    <details>
                        <summary>Наистина ли миграцията е безплатна?</summary>
                        <p>
                            Да. Не начисляваме такса за стандартна миграция
                            на съвместим уебсайт към закупен хостинг план
                            в HostFox. Необходимостта от допълнителна разработка
                            или промени по сайта се уточнява предварително.
                        </p>
                    </details>

                    <details>
                        <summary>Трябва ли да прехвърля и своя домейн?</summary>
                        <p>
                            Не. Можете да запазите домейна си при настоящия
                            регистратор и да го свържете с хостинга в HostFox.
                            Ако желаете да прехвърлите и регистрацията на домейна,
                            се прилага съответната такса за домейн трансфер.
                        </p>
                    </details>

                    <details>
                        <summary>Ще спре ли да работи сайтът ми по време на миграцията?</summary>
                        <p>
                            Стремим се да сведем прекъсванията до минимум,
                            като подготвим новата хостинг среда преди промяната
                            на DNS настройките. Възможно е временно прекъсване
                            в зависимост от спецификата на сайта и неговите услуги.
                        </p>
                    </details>

                    <details>
                        <summary>Колко време отнема миграцията?</summary>
                        <p>
                            Продължителността зависи от размера на уебсайта,
                            базите данни, техническите изисквания и достъпа
                            до настоящия хостинг. Ще уточним очаквания срок
                            след предварителен преглед на вашия сайт.
                        </p>
                    </details>

                    <details>
                        <summary>Можете ли да преместите моя WordPress сайт или онлайн магазин?</summary>
                        <p>
                            Да, когато сайтът е съвместим с нашата хостинг среда.
                            При онлайн магазини предварително уточняваме
                            начина на прехвърляне, за да намалим риска
                            от загуба на нови поръчки и клиентски данни.
                        </p>
                    </details>

                    <details>
                        <summary>Какво се случва с имейлите ми?</summary>
                        <p>
                            Имейл услугите са отделни от файловете на уебсайта.
                            Ако използвате пощенски кутии при настоящия си
                            доставчик, уведомете ни предварително, за да уточним
                            възможностите за тяхното запазване или прехвърляне.
                        </p>
                    </details>

                    <details>
                        <summary>Кога мога да прекратя стария си хостинг?</summary>
                        <p>
                            Препоръчваме да запазите стария хостинг активен,
                            докато миграцията приключи, DNS промените се
                            разпространят и потвърдите, че всички необходими
                            услуги работят правилно.
                        </p>
                    </details>

                </div>

            </div>
        </section>


        {{-- FINAL CTA --}}

        <section class="hf-migration-section hf-migration-final-section">
            <div class="container">

                <div class="hf-migration-final">

                    <div class="hf-migration-final-icon">
                        <i class="fa-solid fa-paper-plane"></i>
                    </div>

                    <h2>Готови ли сте да преминете към HostFox?</h2>

                    <p>
                        Вие се грижите за своя бизнес.
                        Ние ще се погрижим за преместването на вашия уебсайт.
                    </p>

                    <div class="hf-migration-actions">

                        <a href="{{ route('contact') }}" class="hf-migration-btn">
                            Заяви безплатна миграция
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                        <a href="tel:+359894938614" class="hf-migration-btn hf-migration-btn-outline">
                            <i class="fa-solid fa-phone"></i>
                            0894 938 614
                        </a>

                    </div>

                </div>

            </div>
        </section>

    </div>

</x-frontend>
