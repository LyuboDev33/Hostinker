<x-frontend>

    @section('SEO')
        <title>За нас – Вашият надежден хостинг партньор | HostFox</title>
        <meta name="description"
            content="Научете повече за HostFox – българска платформа за уеб хостинг, регистрация и управление на домейни. Вярваме в личното отношение, прозрачните условия и нуждите на нашите клиенти.">
        <meta name="keywords"
            content="HostFox, за нас, български хостинг, хостинг компания, уеб хостинг, регистрация на домейни, споделен хостинг, надежден хостинг, техническа поддръжка, безплатна миграция, хостинг България">
        <meta name="robots" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1">
        <meta name="googlebot" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1">
        <link rel="canonical" href="{{ url()->current() }}">

        <meta property="og:locale" content="bg_BG">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="HostFox">
        <meta property="og:title" content="Запознайте се с HostFox – Хостинг с лично отношение">
        <meta property="og:description"
            content="Ние вярваме, че добрият хостинг започва с разбирането на нуждите на клиента. Научете повече за нашите услуги, ценности и отношение към вашия онлайн бизнес.">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:image"
            content="{{ asset('assets/img/hostfox-seo.png') }}?v={{ filemtime(public_path('assets/img/hostfox-seo.png')) }}">
        <meta property="og:image:secure_url"
            content="{{ asset('assets/img/hostfox-seo.png') }}?v={{ filemtime(public_path('assets/img/hostfox-seo.png')) }}">
        <meta property="og:image:type" content="image/png">
        <meta property="og:image:alt" content="HostFox – Вашият надежден партньор за хостинг и домейни">

        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="За нас – Хостинг с лично отношение | HostFox">
        <meta name="twitter:description"
            content="Запознайте се с HostFox. Надеждни хостинг решения, прозрачни условия и лично отношение към всеки клиент.">
        <meta name="twitter:image"
            content="{{ asset('assets/img/hostfox-seo.png') }}?v={{ filemtime(public_path('assets/img/hostfox-seo.png')) }}">
        <meta name="twitter:image:alt" content="Запознайте се с HostFox">

        <meta name="author" content="HostFox">
        <meta name="application-name" content="HostFox">
        <meta name="theme-color" content="#ffffff">
    @endsection

    <div class="hf-about-page">

        {{-- ABOUT HERO --}}

        <section class="hf-about-hero">
            <div class="container">

                <div class="hf-about-hero-grid">

                    <div class="hf-about-hero-content">

                        <span class="hf-about-badge">
                            <i class="fa-solid fa-heart"></i>
                            Запознайте се с нас
                        </span>

                        <h1>
                            Повече от хостинг.<br>
                            <span>Вашият партньор онлайн.</span>
                        </h1>

                        <p>
                            HostFox е българска платформа за уеб хостинг,
                            регистрация и управление на домейни, създадена
                            с идеята да направи онлайн присъствието
                            по-достъпно, лесно и сигурно.
                        </p>

                        <p>
                            Независимо дали стартирате своя първи уебсайт,
                            развивате онлайн магазин или управлявате
                            множество проекти, нашата цел е да ви предоставим
                            необходимите инструменти и съдействие.
                        </p>

                        <div class="hf-about-actions">

                            <a href="{{ route('hosting.shared') }}" class="hf-about-btn">
                                Разгледай услугите
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>

                            <a href="{{ route('contact') }}" class="hf-about-btn hf-about-btn-outline">
                                Свържи се с нас
                            </a>

                        </div>

                    </div>

                    <div class="hf-about-visual">

                        <div class="hf-about-logo-card">

                            <img src="{{ asset('assets/img/logo/hostfox-purple.png') }}"
                                alt="HostFox – Български уеб хостинг и домейни">

                            <div class="hf-about-logo-divider"></div>

                            <span>
                                Вашият надежден партньор онлайн
                            </span>

                        </div>

                        <div class="hf-about-floating hf-about-floating-shield">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>

                        <div class="hf-about-floating hf-about-floating-heart">
                            <i class="fa-solid fa-heart"></i>
                        </div>

                    </div>

                </div>

            </div>
        </section>


        {{-- OUR SERVICES --}}

        <section class="hf-about-section">
            <div class="container">

                <div class="hf-about-heading">

                    <span class="hf-about-badge">
                        Какво предлагаме
                    </span>

                    <h2>Всичко необходимо за вашето онлайн присъствие.</h2>

                    <p>
                        Обединяваме основните услуги за създаването,
                        управлението и развитието на вашия уебсайт
                        в една удобна платформа.
                    </p>

                </div>

                <div class="hf-about-services">

                    <article class="hf-about-service">

                        <div class="hf-about-icon">
                            <i class="fa-solid fa-server"></i>
                        </div>

                        <h3>Уеб хостинг</h3>

                        <p>
                            Бързи и сигурни хостинг решения за лични
                            уебсайтове, онлайн магазини и бизнес проекти,
                            с удобно управление на вашите ресурси.
                        </p>

                        <a href="{{ route('hosting.shared') }}" class="hf-about-link">
                            Разгледай хостинг плановете
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </article>

                    <article class="hf-about-service">

                        <div class="hf-about-icon">
                            <i class="fa-solid fa-globe"></i>
                        </div>

                        <h3>Регистрация на домейни</h3>

                        <p>
                            Открийте подходящото домейн име за вашия
                            бизнес. Регистрирайте, прехвърляйте и
                            управлявайте своите домейни на едно място.
                        </p>

                        <a href="{{ route('domain') }}" class="hf-about-link">
                            Намери своя домейн
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </article>

                    <article class="hf-about-service">

                        <div class="hf-about-icon">
                            <i class="fa-solid fa-headset"></i>
                        </div>

                        <h3>Техническо съдействие</h3>

                        <p>
                            Съдействаме ви при избора на хостинг,
                            управлението на услугите и преместването
                            на съществуващ уебсайт към HostFox.
                        </p>

                        <a href="{{ route('contact') }}" class="hf-about-link">
                            Свържи се с нас
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </article>

                </div>

            </div>
        </section>


        {{-- OUR PHILOSOPHY --}}

        <section class="hf-about-section hf-about-last-section">
            <div class="container">

                <div class="hf-about-philosophy">

                    <div class="hf-about-philosophy-content">

                        <span class="hf-about-badge">
                            <i class="fa-solid fa-handshake"></i>
                            Нашата философия
                        </span>

                        <h2>
                            За нас най-важното е<br>
                            <span>да ви чуваме.</span>
                        </h2>

                        <p>
                            В HostFox вярваме, че добрата услуга започва
                            с разбирането на хората, които я използват.
                            Всеки клиент има различни нужди, идеи,
                            цели и предизвикателства.
                        </p>

                        <p>
                            Затова за нас е важно не просто да предоставяме
                            хостинг услуги, а да слушаме нашите клиенти,
                            да разбираме техните потребности и да развиваме
                            платформата си според тяхната обратна връзка.
                        </p>

                        <p>
                            Искаме да изграждаме дългосрочни отношения,
                            основани на доверие, открита комуникация
                            и коректност.
                        </p>

                        <a href="{{ route('contact') }}" class="hf-about-btn">
                            Нека поговорим
                            <i class="fa-regular fa-comments"></i>
                        </a>

                    </div>

                    <div class="hf-about-values">

                        <div class="hf-about-value">

                            <div class="hf-about-value-icon">
                                <i class="fa-regular fa-comments"></i>
                            </div>

                            <div>
                                <h3>Лично отношение</h3>

                                <p>
                                    Слушаме вашите идеи, въпроси
                                    и предложения.
                                </p>
                            </div>

                        </div>

                        <div class="hf-about-value">

                            <div class="hf-about-value-icon">
                                <i class="fa-solid fa-handshake"></i>
                            </div>

                            <div>
                                <h3>Прозрачност и коректност</h3>

                                <p>
                                    Ясни условия, разбираеми цени
                                    и открита комуникация.
                                </p>
                            </div>

                        </div>

                        <div class="hf-about-value">

                            <div class="hf-about-value-icon">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>

                            <div>
                                <h3>Сигурност и надеждност</h3>

                                <p>
                                    Стремим се към стабилна и защитена
                                    среда за вашите онлайн проекти.
                                </p>
                            </div>

                        </div>

                        <div class="hf-about-value">

                            <div class="hf-about-value-icon">
                                <i class="fa-solid fa-arrow-trend-up"></i>
                            </div>

                            <div>
                                <h3>Постоянно развитие</h3>

                                <p>
                                    Подобряваме услугите си, водени
                                    от нуждите на нашите клиенти.
                                </p>
                            </div>

                        </div>

                    </div>

                </div>

                <div class="hf-about-company">

                    <div class="hf-about-company-icon">
                        <i class="fa-regular fa-building"></i>
                    </div>

                    <div>
                        <strong>Българска компания с поглед към бъдещето.</strong>

                        <p>
                            HostFox е платформа на „СОФТЕКС ИТ“ ЕООД,
                            гр. Варна, България.
                        </p>
                    </div>

                </div>

            </div>
        </section>

    </div>

</x-frontend>
