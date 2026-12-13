<x-frontend>

    @section('SEO')
        <title>WordPress хостинг – бърз и сигурен хостинг | HostFox</title>
        <meta name="description" content="WordPress хостинг от HostFox с автоматична инсталация, бързо SSD пространство, безплатен SSL сертификат и техническа поддръжка.">
        <meta name="robots" content="index,follow">
        <link rel="canonical" href="{{ url()->current() }}">
    @endsection


    <!-- WordPress Hero -->
    <section class="hf-wp-hero">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-6">
                    <div class="hf-wp-hero-content shared-hosting-hero">

                        <div class="hf-wp-eyebrow">
                            <i class="fa-brands fa-wordpress"></i>
                            WordPress хостинг от HostFox
                        </div>

                        <h1 class="title">
                            Специализиран <br>
                            <span>WordPress хостинг</span>
                        </h1>

                        <p class="hf-wp-description">
                            Създайте своя WordPress сайт бързо и лесно.
                            Насладете се на висока производителност,
                            сигурност и удобно управление, докато ние
                            се грижим за вашата хостинг инфраструктура.
                        </p>

                        <ul class="hf-wp-checklist">
                            <li>
                                <i class="fa-solid fa-circle-check"></i>
                                Автоматична инсталация на WordPress
                            </li>
                            <li>
                                <i class="fa-solid fa-shield-halved"></i>
                                Безплатен SSL сертификат и защита
                            </li>
                            <li>
                                <i class="fa-solid fa-hard-drive"></i>
                                Висока производителност с SSD
                            </li>
                        </ul>

                        <div class="hf-wp-buttons">
                            <a href="#hosting-plans" class="hf-wp-btn hf-wp-btn-primary">
                                Разгледайте плановете
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>

                            <a href="#wordpress-benefits" class="hf-wp-btn hf-wp-btn-light">
                                Научете повече
                            </a>
                        </div>

                        <div class="hf-wp-trust">

                            <div class="hf-wp-trust-item">
                                <i class="fa-brands fa-wordpress"></i>
                                <div>
                                    <strong>Създаден за</strong>
                                    <span>WordPress сайтове</span>
                                </div>
                            </div>

                            <div class="hf-wp-trust-item">
                                <i class="fa-regular fa-clock"></i>
                                <div>
                                    <strong>14-дневна гаранция</strong>
                                    <span>За връщане на парите</span>
                                </div>
                            </div>

                            <div class="hf-wp-trust-item">
                                <i class="fa-solid fa-headset"></i>
                                <div>
                                    <strong>Експертна поддръжка</strong>
                                    <span>Винаги до вас</span>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="hf-wp-hero-visual" data-aos="fade-up" data-aos-delay="200">

                        <div class="hf-wp-image-label">
                            <i class="fa-brands fa-wordpress"></i>
                            WordPress хостинг
                        </div>

                        <img src="{{ asset('/assets/img/hosting/WordPress Hosting Illustration.png') }}"
                            alt="WordPress хостинг инфраструктура от HostFox"
                            class="hf-wp-hero-image"
                            fetchpriority="high">

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- WordPress Benefits -->
    <section class="hf-wp-benefits" id="wordpress-benefits">
        <div class="container">

            <div class="hf-wp-section-heading">
                <h2>Защо да изберете WordPress хостинг от HostFox?</h2>
                <p>Всичко, от което се нуждае вашият WordPress сайт, на едно място.</p>
            </div>

            <div class="row g-4">

                <div class="col-lg-3 col-md-6">
                    <div class="hf-wp-benefit-card">
                        <i class="fa-brands fa-wordpress"></i>
                        <h4>Лесна инсталация</h4>
                        <p>
                            Създайте WordPress сайт директно от контролния
                            панел, без сложни технически настройки.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="hf-wp-benefit-card">
                        <i class="fa-solid fa-gauge-high"></i>
                        <h4>Висока скорост</h4>
                        <p>
                            Бързо SSD пространство и надеждна инфраструктура
                            за вашия WordPress уебсайт.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="hf-wp-benefit-card">
                        <i class="fa-solid fa-shield-halved"></i>
                        <h4>Повишена сигурност</h4>
                        <p>
                            Защитена хостинг среда и безплатен SSL сертификат
                            за сигурна връзка с вашите посетители.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="hf-wp-benefit-card">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                        <h4>Резервни копия</h4>
                        <p>
                            Допълнителна защита на вашите файлове
                            и бази данни чрез резервни копия.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Pricing -->
    <section class="pricing__area hf-wp-pricing" id="hosting-plans">
        <div class="container">

            <div class="hf-wp-section-heading">
                <div class="hf-wp-section-label">
                    <i class="fa-brands fa-wordpress"></i>
                    WordPress планове
                </div>

                <h2>Изберете подходящия WordPress хостинг</h2>

                <p>
                    Независимо дали създавате първия си блог или развивате
                    онлайн магазин, имаме подходящо решение за вас.
                </p>
            </div>

            <div class="pricing__item-wrap">
                <div class="row justify-content-center g-4">

                    @foreach ($hostingPlans as $hostingPlan)

                        <div class="col-lg-4 col-md-6">
                            <div class="pricing__box pricing__box-two hf-wp-pricing-card">

                                <div class="pricing__loading">
                                    <img src="/assets/img/loading symbol GIF.gif" alt="Зареждане...">
                                    <p>Моля, изчакайте...</p>
                                </div>

                                <div class="hf-wp-plan-icon">
                                    <i class="fa-brands fa-wordpress"></i>
                                </div>

                                <div class="pricing__plan">
                                    <h4 class="title">
                                        {{ $hostingPlan->name }}
                                    </h4>
                                    <p>Надежден хостинг за вашия WordPress сайт</p>
                                </div>

                                <div class="pricing__price">
                                    <h2 class="price annual_price">
                                        {{ number_format($hostingPlan->price, 2, '.', '') }} €
                                        <span>/месец</span>
                                    </h2>
                                    <p>
                                        {{ number_format($hostingPlan->renewal_price, 2, '.', '') }} €
                                        при подновяване
                                    </p>
                                </div>

                                <div class="pricing__btn">
                                    <form method="POST" action="{{ route('subscription.create', [
                                        'priceId' => $hostingPlan->stripe_price,
                                        'plan' => $hostingPlan->constant_package_name,
                                    ]) }}">

                                        @csrf

                                        <button type="submit" class="tg-btn tg-border-btn">
                                            Избери план
                                            <i class="fa-solid fa-arrow-right"></i>
                                        </button>

                                    </form>
                                </div>

                                <div class="pricing__list">
                                    <ul class="hf-wp-plan-features">

                                        <li>
                                            <i class="fa-solid fa-check"></i>
                                            <span>
                                                <strong>{{ $hostingPlan->storage_gb }} GB</strong>
                                                SSD пространство
                                            </span>
                                        </li>

                                        <li>
                                            <i class="fa-solid fa-check"></i>
                                            <span><strong>Автоматична</strong> WordPress инсталация</span>
                                        </li>

                                        <li>
                                            <i class="fa-solid fa-check"></i>
                                            <span>Безплатен <strong>SSL сертификат</strong></span>
                                        </li>

                                        <li>
                                            <i class="fa-solid fa-check"></i>
                                            <span><strong>99.9%</strong> гарантиран uptime</span>
                                        </li>

                                        <li>
                                            <i class="fa-solid fa-check"></i>
                                            <span><strong>Безплатна</strong> миграция на сайт</span>
                                        </li>

                                        <li>
                                            <i class="fa-solid fa-check"></i>
                                            <span>Поддръжка на <strong>WooCommerce</strong></span>
                                        </li>

                                        <li>
                                            <i class="fa-solid fa-check"></i>
                                            <span>Удобен контролен панел</span>
                                        </li>

                                        <li>
                                            <i class="fa-solid fa-check"></i>
                                            <span><strong>24/7</strong> техническа поддръжка</span>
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

    <!-- WordPress Features -->
    <section class="hf-wp-features">
        <div class="container">

            <div class="hf-wp-section-heading">
                <h2>Вашите идеи. Вашият WordPress. Вашият HostFox.</h2>
                <p>
                    Създайте уебсайт, който отговаря на вашите нужди,
                    без излишни ограничения.
                </p>
            </div>

            <div class="row g-4">

                <div class="col-lg-4 col-md-6">
                    <div class="hf-wp-feature-card">
                        <div class="hf-wp-feature-icon">
                            <i class="fa-solid fa-blog"></i>
                        </div>
                        <h3>Лични сайтове и блогове</h3>
                        <p>
                            Споделяйте своите идеи, истории и проекти
                            с аудиторията си чрез WordPress.
                        </p>
                        <a href="#hosting-plans">
                            Започнете сега <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="hf-wp-feature-card">
                        <div class="hf-wp-feature-icon">
                            <i class="fa-solid fa-briefcase"></i>
                        </div>
                        <h3>Бизнес уебсайтове</h3>
                        <p>
                            Представете бизнеса си професионално
                            с модерен и надежден WordPress уебсайт.
                        </p>
                        <a href="#hosting-plans">
                            Започнете сега <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="hf-wp-feature-card">
                        <div class="hf-wp-feature-icon">
                            <i class="fa-solid fa-cart-shopping"></i>
                        </div>
                        <h3>WooCommerce магазини</h3>
                        <p>
                            Превърнете WordPress сайта си в онлайн магазин
                            и започнете да продавате своите продукти.
                        </p>
                        <a href="#hosting-plans">
                            Започнете сега <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Getting Started -->
    <section class="hf-wp-start">
        <div class="container">

            <div class="hf-wp-section-heading">
                <h2>Вашият WordPress сайт в три лесни стъпки</h2>
                <p>Не са необходими специални технически познания.</p>
            </div>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="hf-wp-step">
                        <div class="hf-wp-step-number">01</div>
                        <i class="fa-solid fa-server"></i>
                        <h4>Изберете хостинг план</h4>
                        <p>
                            Изберете подходящия план според
                            нуждите на вашия проект.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="hf-wp-step">
                        <div class="hf-wp-step-number">02</div>
                        <i class="fa-solid fa-globe"></i>
                        <h4>Добавете вашия домейн</h4>
                        <p>
                            Регистрирайте нов домейн или използвайте
                            вече съществуващ такъв.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="hf-wp-step">
                        <div class="hf-wp-step-number">03</div>
                        <i class="fa-brands fa-wordpress"></i>
                        <h4>Инсталирайте WordPress</h4>
                        <p>
                            Създайте WordPress сайт от контролния панел
                            и започнете да изграждате своето съдържание.
                        </p>
                    </div>
                </div>

            </div>

            <div class="text-center mt-5">
                <a href="#hosting-plans" class="hf-wp-btn hf-wp-btn-light">
                    Създайте своя WordPress сайт
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

        </div>
    </section>

    <!-- Migration -->
    <section class="hf-wp-migration">
        <div class="container">

            <div class="hf-wp-migration-box">
                <div class="row align-items-center g-4">

                    <div class="col-lg-8">

                        <div class="hf-wp-section-label">
                            <i class="fa-solid fa-right-left"></i>
                            Безплатна миграция
                        </div>

                        <h2>Вече имате WordPress сайт?</h2>

                        <p>
                            Преместете своя WordPress уебсайт към HostFox.
                            Нашият екип ще ви съдейства с прехвърлянето
                            на файловете, базата данни и необходимите настройки.
                        </p>

                        <a href="{{ url('/contacts') }}" class="hf-wp-btn hf-wp-btn-primary">
                            Свържете се с нас
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </div>

                    <div class="col-lg-4">
                        <div class="hf-wp-migration-visual">
                            <i class="fa-brands fa-wordpress"></i>
                            <span class="hf-wp-migration-arrow">
                                <i class="fa-solid fa-arrow-right"></i>
                            </span>
                            <i class="fa-solid fa-server"></i>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <!-- FAQ -->
    <section class="hf-wp-faq">
        <div class="container">

            <div class="hf-wp-section-heading">
                <h2>Често задавани въпроси</h2>
                <p>Всичко, което трябва да знаете за WordPress хостинга.</p>
            </div>

            <div class="hf-wp-faq-wrap">

                <details>
                    <summary>Какво представлява WordPress хостингът?</summary>
                    <p>
                        WordPress хостингът е хостинг услуга, предназначена
                        за създаване и управление на WordPress уебсайтове.
                        Получавате необходимата инфраструктура и възможност
                        за автоматична инсталация на WordPress.
                    </p>
                </details>

                <details>
                    <summary>Трябва ли сам да инсталирам WordPress?</summary>
                    <p>
                        Не. Можете да изберете WordPress при създаването
                        на уебсайт от вашия HostFox контролен панел.
                    </p>
                </details>

                <details>
                    <summary>Мога ли да създам онлайн магазин?</summary>
                    <p>
                        Да. Можете да инсталирате WooCommerce и да
                        превърнете своя WordPress сайт в онлайн магазин.
                    </p>
                </details>

                <details>
                    <summary>Мога ли да използвам съществуващ домейн?</summary>
                    <p>
                        Да. Можете да свържете съществуващия си домейн
                        с вашия WordPress хостинг чрез необходимите DNS настройки.
                    </p>
                </details>

                <details>
                    <summary>Мога ли да преместя съществуващ WordPress сайт?</summary>
                    <p>
                        Да. Свържете се с нашия екип и ще ви съдействаме
                        с миграцията на вашия уебсайт към HostFox.
                    </p>
                </details>

            </div>
        </div>
    </section>

    <!-- Loading Overlay -->
    <div class="hosting__loading-overlay" role="status" aria-live="polite">
        <div class="bg-white rounded-circle p-5">
            <img src="/assets/img/bouncing-fox.gif" alt="Зареждане...">
            <p>Моля, изчакайте...</p>
        </div>
    </div>

    <!-- Session Messages -->
    <x-session-message session-key="needToBeLogged" type="warning"
        title="Необходим е акаунт"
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

    <x-session-message session-key="errorNonEnoughSpace" type="warning"
        title="Момент! Има техническа неизправност."
        :modal="true"
        text="Моля да ни извините. Свържете се с нас за доп. информация!" />

    <x-session-message session-key="subscriptionAlreadyExists" type="warning"
        title="Вече имате активен абонамент"
        :modal="true"
        text="Вече имате активен абонамент към нашата услуга." />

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

                document.querySelectorAll('.pricing__box button[type="submit"]').forEach(button => {
                    button.disabled = true;
                });

                document.body.classList.add('hosting-is-loading');
            });
        });
    </script>

</x-frontend>
