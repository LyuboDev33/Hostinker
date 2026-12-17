<x-frontend>

   @section('SEO')
    <title>Трансфер на домейн – Прехвърляне на домейни | HostFox</title>
    <meta name="description" content="Прехвърлете своя домейн към HostFox, към друг доставчик или между потребителски акаунти. Сигурен трансфер чрез EPP код, прозрачни цени и безплатни вътрешни трансфери.">
    <meta name="keywords" content="HostFox, трансфер на домейн, прехвърляне на домейн, трансфер на домейни, смяна на регистратор, EPP код, Auth Code, безплатен трансфер на домейн, вътрешен трансфер, външен трансфер, отключване на домейн, управление на домейни, цена за трансфер на домейн, domain transfer">
    <meta name="robots" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1">
    <meta name="googlebot" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1">
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:locale" content="bg_BG">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="HostFox">
    <meta property="og:title" content="Трансфер на домейн – Вашият домейн. Вашият избор. | HostFox">
    <meta property="og:description" content="Прехвърлете своя домейн към HostFox или друг регистратор. Възползвайте се от безплатни вътрешни трансфери между HostFox акаунти, прозрачни условия и пълен контрол върху домейните си.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image:secure_url" content="{{ asset('assets/img/hostfox-seo.png') }}?v={{ filemtime(public_path('assets/img/hostfox-seo.png')) }}">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:alt" content="HostFox – Сигурен трансфер и управление на домейни">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Трансфер и прехвърляне на домейни | HostFox">
    <meta name="twitter:description" content="Прехвърлете домейна си лесно и сигурно с HostFox. Безплатни вътрешни трансфери, управление на EPP кодове и свобода при избора на регистратор.">
    <meta name="twitter:image" content="{{ asset('assets/img/hostfox-seo.png') }}?v={{ filemtime(public_path('assets/img/hostfox-seo.png')) }}">
    <meta name="twitter:image:alt" content="Външен и безплатен вътрешен трансфер на домейни с HostFox">

    <meta name="author" content="HostFox">
    <meta name="application-name" content="HostFox">
    <meta name="theme-color" content="#ffffff">
@endsection

    <div class="hf-transfer-page">

        {{-- HERO --}}

        <section class="hf-transfer-hero">
            <div class="container">

                <div class="hf-transfer-heading">

                    <span class="hf-transfer-badge">
                        <i class="fa-solid fa-right-left"></i>
                        Свобода без ограничения
                    </span>

                    <h1>Вашият домейн.<br><span>Вашият избор.</span></h1>

                    <p>
                        Прехвърлете своя домейн към HostFox, към друг доставчик
                        или към друг потребител в нашата платформа.
                        Вие решавате къде да управлявате своето онлайн присъствие.
                    </p>

                    <div class="hf-transfer-hero-actions">
                        <a href="{{ route('backend.domain.transfer') }}" class="hf-transfer-btn">
                            Прехвърли домейн
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                        <a href="#transfer-types" class="hf-transfer-btn hf-transfer-btn-outline">
                            Научи повече
                        </a>
                    </div>

                </div>

                {{-- Transfer illustration --}}

                <div class="hf-transfer-visual">

                    <div class="hf-transfer-visual-node">

                        <div class="hf-transfer-visual-icon">
                            <i class="fa-solid fa-server"></i>
                        </div>

                        <strong>Друг доставчик</strong>
                        <small>Настоящ регистратор</small>

                    </div>

                    <div class="hf-transfer-visual-connection">
                        <span></span>
                        <i class="fa-solid fa-right-left"></i>
                        <span></span>
                    </div>

                    <div class="hf-transfer-visual-domain">

                        <div class="hf-transfer-visual-domain-icon">
                            <i class="fa-solid fa-globe"></i>
                        </div>

                        <strong>yourdomain.com</strong>

                        <span>
                            <i class="fa-solid fa-shield-halved"></i>
                            Вашият домейн
                        </span>

                    </div>

                    <div class="hf-transfer-visual-connection">
                        <span></span>
                        <i class="fa-solid fa-right-left"></i>
                        <span></span>
                    </div>

                    <div class="hf-transfer-visual-node hf-transfer-visual-hostfox">

                        <div class="hf-transfer-visual-icon">
                            <img src="{{ asset('assets/img/logo/hostfox-purple.png') }}" alt="HostFox">
                        </div>

                        <strong>HostFox</strong>
                        <small>Вашият нов дом</small>

                    </div>

                </div>

                <div class="hf-transfer-hero-benefits">
                    <span><i class="fa-solid fa-circle-check"></i> Пълен контрол</span>
                    <span><i class="fa-solid fa-circle-check"></i> Прозрачни цени</span>
                    <span><i class="fa-solid fa-circle-check"></i> Безплатни вътрешни трансфери</span>
                </div>

            </div>
        </section>


        {{-- TRANSFER TYPES --}}

        <section class="hf-transfer-section" id="transfer-types">
            <div class="container">

                <div class="hf-transfer-heading">

                    <span class="hf-transfer-badge">
                        Възможности за трансфер
                    </span>

                    <h2>Три начина да прехвърлите своя домейн.</h2>

                    <p>
                        Независимо дали сменяте своя доставчик или прехвърляте
                        домейн на друг потребител, HostFox ви предоставя
                        необходимите инструменти.
                    </p>

                </div>

                <div class="hf-transfer-types-grid">

                    {{-- Transfer in --}}

                    <article class="hf-transfer-type-card">

                        <div class="hf-transfer-type-top">

                            <div class="hf-transfer-type-icon">
                                <i class="fa-solid fa-arrow-right-to-bracket"></i>
                            </div>

                            <span class="hf-transfer-tag">
                                Външен трансфер
                            </span>

                        </div>

                        <h3>Трансфер към HostFox</h3>

                        <p>
                            Имате домейн, регистриран при друг доставчик?
                            Прехвърлете го към HostFox и управлявайте
                            своите домейни и хостинг услуги на едно място.
                        </p>

                        <ul class="hf-transfer-checklist">
                            <li>
                                <i class="fa-solid fa-check"></i>
                                Запазвате своето домейн име
                            </li>
                            <li>
                                <i class="fa-solid fa-check"></i>
                                Удобно управление през HostFox
                            </li>
                            <li>
                                <i class="fa-solid fa-check"></i>
                                Трансфер чрез код за оторизация
                            </li>
                            <li>
                                <i class="fa-solid fa-check"></i>
                                Съдействие при необходимост
                            </li>
                        </ul>

                        <div class="hf-transfer-type-price">
                            <small>Цена за трансфер</small>
                            <strong>Според разширението</strong>
                            <span>Еднократна такса</span>
                        </div>

                        <a href="{{ route('backend.domain.transfer') }}" class="hf-transfer-btn">
                            Прехвърли към HostFox
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </article>


                    {{-- Transfer out --}}

                    <article class="hf-transfer-type-card">

                        <div class="hf-transfer-type-top">

                            <div class="hf-transfer-type-icon">
                                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                            </div>

                            <span class="hf-transfer-tag">
                                Външен трансфер
                            </span>

                        </div>

                        <h3>Трансфер от HostFox</h3>

                        <p>
                            Вашият домейн не е обвързан с нашите хостинг услуги.
                            Можете да го прехвърлите към друг доставчик,
                            когато отговаря на условията за трансфер.
                        </p>

                        <ul class="hf-transfer-checklist">
                            <li>
                                <i class="fa-solid fa-check"></i>
                                Свободен избор на доставчик
                            </li>
                            <li>
                                <i class="fa-solid fa-check"></i>
                                Достъп до код за трансфер
                            </li>
                            <li>
                                <i class="fa-solid fa-check"></i>
                                Управление на заключването
                            </li>
                            <li>
                                <i class="fa-solid fa-check"></i>
                                Запазвате правата върху домейна
                            </li>
                        </ul>

                        <div class="hf-transfer-type-price">
                            <small>Цена за трансфер</small>
                            <strong>Според доставчика</strong>
                            <span>Определя се от приемащия регистратор</span>
                        </div>

                        <a href="{{ route('backend.domain.index') }}" class="hf-transfer-btn hf-transfer-btn-outline">
                            Управлявай домейните си
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </article>


                    {{-- Internal transfer --}}

                    <article class="hf-transfer-type-card hf-transfer-type-featured">

                        <div class="hf-transfer-type-top">

                            <div class="hf-transfer-type-icon">
                                <i class="fa-solid fa-users"></i>
                            </div>

                            <span class="hf-transfer-tag hf-transfer-tag-green">
                                Безплатно
                            </span>

                        </div>

                        <h3>Вътрешен трансфер</h3>

                        <p>
                            Прехвърлете домейн към приятел, клиент или друг
                            потребител на HostFox, без да сменяте регистратора
                            и без да заплащате такса за трансфер.
                        </p>

                        <ul class="hf-transfer-checklist">
                            <li>
                                <i class="fa-solid fa-check"></i>
                                Без такса за прехвърляне
                            </li>
                            <li>
                                <i class="fa-solid fa-check"></i>
                                Без необходимост от EPP код
                            </li>
                            <li>
                                <i class="fa-solid fa-check"></i>
                                Незабавно след приемане
                            </li>
                            <li>
                                <i class="fa-solid fa-check"></i>
                                Запазва се срокът на регистрация
                            </li>
                        </ul>

                        <div class="hf-transfer-type-price">
                            <small>Цена за трансфер</small>
                            <strong class="hf-transfer-free-price">0.00 €</strong>
                            <span>Напълно безплатно</span>
                        </div>

                        <a href="{{ route('backend.domain-transfers.index') }}" class="hf-transfer-btn">
                            Вътрешен трансфер
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </article>

                </div>

            </div>
        </section>


        {{-- DOMAIN OWNERSHIP --}}

        <section class="hf-transfer-section">
            <div class="container">

                <div class="hf-transfer-ownership">

                    <div class="hf-transfer-ownership-content">

                        <span class="hf-transfer-badge">
                            <i class="fa-solid fa-shield-halved"></i>
                            Вашата собственост
                        </span>

                        <h2>Домейнът е ваш.<br>Не наш.</h2>

                        <p>
                            Когато регистрирате или прехвърлите домейн чрез HostFox,
                            вие запазвате правото да го използвате и управлявате
                            за срока на неговата регистрация.
                        </p>

                        <p>
                            Ние ви предоставяме услугата и инструментите
                            за управление, но не ви ограничаваме в избора
                            на хостинг доставчик или регистратор.
                        </p>

                        <div class="hf-transfer-ownership-note">

                            <i class="fa-solid fa-circle-info"></i>

                            <span>
                                Регистрацията на домейн е независима от закупуването
                                на хостинг план. Не е необходимо да използвате
                                нашия хостинг, за да управлявате домейна си при нас.
                            </span>

                        </div>

                    </div>

                    <div class="hf-transfer-ownership-features">

                        <div class="hf-transfer-ownership-feature">

                            <div class="hf-transfer-ownership-icon">
                                <i class="fa-solid fa-key"></i>
                            </div>

                            <div>
                                <h4>Пълен контрол</h4>
                                <p>Управлявайте настройките и достъпа до своя домейн.</p>
                            </div>

                        </div>

                        <div class="hf-transfer-ownership-feature">

                            <div class="hf-transfer-ownership-icon">
                                <i class="fa-solid fa-unlock-keyhole"></i>
                            </div>

                            <div>
                                <h4>Свобода на избор</h4>
                                <p>Изберете доставчика, който най-добре отговаря на вашите нужди.</p>
                            </div>

                        </div>

                        <div class="hf-transfer-ownership-feature">

                            <div class="hf-transfer-ownership-icon">
                                <i class="fa-solid fa-handshake"></i>
                            </div>

                            <div>
                                <h4>Прозрачни условия</h4>
                                <p>Информация за цената на трансфера преди заплащане.</p>
                            </div>

                        </div>

                        <div class="hf-transfer-ownership-feature">

                            <div class="hf-transfer-ownership-icon">
                                <i class="fa-solid fa-user-shield"></i>
                            </div>

                            <div>
                                <h4>Сигурно прехвърляне</h4>
                                <p>Механизми за защита срещу неоторизирани трансфери.</p>
                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </section>


        {{-- EXTERNAL TRANSFER STEPS --}}

        <section class="hf-transfer-section">
            <div class="container">

                <div class="hf-transfer-heading">

                    <span class="hf-transfer-badge">
                        Стъпка по стъпка
                    </span>

                    <h2>Как да прехвърлите домейн към HostFox?</h2>

                    <p>
                        Няколко лесни стъпки, за да преместите съществуващия
                        си домейн в нашата платформа.
                    </p>

                </div>

                <div class="hf-transfer-steps">

                    <article class="hf-transfer-step">

                        <span class="hf-transfer-step-number">01</span>

                        <div class="hf-transfer-step-icon">
                            <i class="fa-solid fa-lock-open"></i>
                        </div>

                        <h3>Подгответе домейна</h3>

                        <p>
                            Отключете домейна при настоящия си доставчик,
                            ако съответното разширение изисква това.
                        </p>

                    </article>

                    <article class="hf-transfer-step">

                        <span class="hf-transfer-step-number">02</span>

                        <div class="hf-transfer-step-icon">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>

                        <h3>Проверете цената</h3>

                        <p>
                            Въведете името на домейна в HostFox,
                            проверете условията и заплатете таксата за трансфер.
                        </p>

                    </article>

                    <article class="hf-transfer-step">

                        <span class="hf-transfer-step-number">03</span>

                        <div class="hf-transfer-step-icon">
                            <i class="fa-solid fa-key"></i>
                        </div>

                        <h3>Въведете EPP код</h3>

                        <p>
                            Вземете кода за оторизация от настоящия доставчик
                            и го въведете в HostFox, когато е необходим.
                        </p>

                    </article>

                    <article class="hf-transfer-step">

                        <span class="hf-transfer-step-number">04</span>

                        <div class="hf-transfer-step-icon">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>

                        <h3>Готово!</h3>

                        <p>
                            След успешното приключване на трансфера
                            ще можете да управлявате домейна си в HostFox.
                        </p>

                    </article>

                </div>

                <div class="hf-transfer-info">

                    <div class="hf-transfer-info-icon">
                        <i class="fa-regular fa-clock"></i>
                    </div>

                    <div>
                        <strong>Колко време отнема трансферът?</strong>

                        <p>
                            Външните трансфери обикновено отнемат няколко дни.
                            Срокът зависи от домейн разширението, настоящия
                            регистратор и необходимите потвърждения.
                        </p>
                    </div>

                </div>

            </div>
        </section>


        {{-- INTERNAL TRANSFER --}}

        <section class="hf-transfer-section" id="internal-transfer">
            <div class="container">

                <div class="hf-transfer-internal">

                    <div class="hf-transfer-internal-content">

                        <span class="hf-transfer-badge">
                            <i class="fa-solid fa-bolt"></i>
                            Само в HostFox
                        </span>

                        <h2>Прехвърлете домейн.<br>Не плащайте нищо.</h2>

                        <p>
                            Искате да подарите домейн на приятел, да предадете
                            готов проект на клиент или просто да преместите
                            домейн в друг HostFox акаунт?
                        </p>

                        <p>
                            С вътрешните трансфери можете да го направите
                            безплатно, без код за оторизация и без да чакате
                            дни за обработка от външен регистратор.
                        </p>

                        <div class="hf-transfer-internal-benefits">
                            <span><i class="fa-solid fa-check"></i> Без такси</span>
                            <span><i class="fa-solid fa-check"></i> Без EPP код</span>
                            <span><i class="fa-solid fa-check"></i> Без смяна на регистратор</span>
                        </div>

                        <a href="{{ route('backend.domain-transfers.index') }}" class="hf-transfer-btn">
                            Започни вътрешен трансфер
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </div>

                    <div class="hf-transfer-internal-demo">

                        <div class="hf-transfer-demo-header">
                            <span>
                                <i class="fa-solid fa-right-left"></i>
                                Вътрешен трансфер
                            </span>

                            <span class="hf-transfer-demo-live">
                                <i class="fa-solid fa-circle"></i>
                                HostFox
                            </span>
                        </div>

                        <div class="hf-transfer-demo-account">

                            <div class="hf-transfer-demo-avatar">
                                <i class="fa-solid fa-user"></i>
                            </div>

                            <div>
                                <small>Изпращач</small>
                                <strong>Вашият акаунт</strong>
                            </div>

                            <i class="fa-solid fa-circle-check hf-transfer-demo-check"></i>

                        </div>

                        <div class="hf-transfer-demo-path">
                            <span></span>
                            <i class="fa-solid fa-arrow-down"></i>
                            <span></span>
                        </div>

                        <div class="hf-transfer-demo-domain">

                            <i class="fa-solid fa-globe"></i>

                            <div>
                                <strong>yourdomain.com</strong>
                                <small>Домейн за прехвърляне</small>
                            </div>

                        </div>

                        <div class="hf-transfer-demo-path">
                            <span></span>
                            <i class="fa-solid fa-arrow-down"></i>
                            <span></span>
                        </div>

                        <div class="hf-transfer-demo-account">

                            <div class="hf-transfer-demo-avatar">
                                <i class="fa-solid fa-user"></i>
                            </div>

                            <div>
                                <small>Получател</small>
                                <strong>Друг HostFox акаунт</strong>
                            </div>

                            <i class="fa-solid fa-circle-check hf-transfer-demo-check"></i>

                        </div>

                        <div class="hf-transfer-demo-total">
                            <span>Такса за трансфер</span>
                            <strong>0.00 €</strong>
                        </div>

                        <div class="hf-transfer-demo-success">
                            <i class="fa-solid fa-circle-check"></i>
                            Успешно прехвърлен домейн
                        </div>

                    </div>

                </div>

            </div>
        </section>


        {{-- INTERNAL TRANSFER STEPS --}}

        <section class="hf-transfer-section">
            <div class="container">

                <div class="hf-transfer-heading">

                    <span class="hf-transfer-badge">
                        Бързо и удобно
                    </span>

                    <h2>От един акаунт в друг.</h2>

                    <p>
                        Вътрешният трансфер се извършва изцяло в HostFox.
                        Не е необходимо да сменяте регистратора на домейна.
                    </p>

                </div>

                <div class="hf-transfer-steps hf-transfer-steps-three">

                    <article class="hf-transfer-step">

                        <span class="hf-transfer-step-number">01</span>

                        <div class="hf-transfer-step-icon">
                            <i class="fa-solid fa-globe"></i>
                        </div>

                        <h3>Изберете домейн</h3>

                        <p>
                            Отворете своя потребителски профил и изберете
                            домейна, който желаете да прехвърлите.
                        </p>

                    </article>

                    <article class="hf-transfer-step">

                        <span class="hf-transfer-step-number">02</span>

                        <div class="hf-transfer-step-icon">
                            <i class="fa-solid fa-user-plus"></i>
                        </div>

                        <h3>Посочете получател</h3>

                        <p>
                            Намерете потребителя на HostFox, към когото
                            искате да изпратите заявка за трансфер.
                        </p>

                    </article>

                    <article class="hf-transfer-step">

                        <span class="hf-transfer-step-number">03</span>

                        <div class="hf-transfer-step-icon">
                            <i class="fa-solid fa-bolt"></i>
                        </div>

                        <h3>Потвърждение и готово!</h3>

                        <p>
                            След като получателят приеме заявката,
                            домейнът преминава в неговия HostFox акаунт.
                        </p>

                    </article>

                </div>

            </div>
        </section>


        {{-- COMPARISON --}}

        <section class="hf-transfer-section">
            <div class="container">

                <div class="hf-transfer-heading">

                    <span class="hf-transfer-badge">
                        Външен или вътрешен трансфер
                    </span>

                    <h2>Каква е разликата?</h2>

                    <p>
                        Сравнете двата начина за прехвърляне на домейн
                        и изберете подходящия за вас.
                    </p>

                </div>

                <div class="hf-transfer-table-wrap">

                    <table class="hf-transfer-table">

                        <thead>
                            <tr>
                                <th>Характеристика</th>
                                <th>Външен трансфер</th>
                                <th>
                                    Вътрешен трансфер
                                    <span class="hf-transfer-table-tag">HostFox</span>
                                </th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td>Такса за трансфер</td>
                                <td>Според разширението</td>
                                <td class="hf-transfer-positive">Безплатно</td>
                            </tr>

                            <tr>
                                <td>Време за обработка</td>
                                <td>Обикновено няколко дни</td>
                                <td class="hf-transfer-positive">Веднага след приемане</td>
                            </tr>

                            <tr>
                                <td>Необходим EPP код</td>
                                <td>При повечето разширения</td>
                                <td><i class="fa-solid fa-xmark"></i> Не</td>
                            </tr>

                            <tr>
                                <td>Смяна на регистратор</td>
                                <td><i class="fa-solid fa-check"></i> Да</td>
                                <td><i class="fa-solid fa-xmark"></i> Не</td>
                            </tr>

                            <tr>
                                <td>Удължаване на регистрацията</td>
                                <td>Според разширението</td>
                                <td>Запазва се текущият срок</td>
                            </tr>

                            <tr>
                                <td>Промяна на HostFox акаунта</td>
                                <td>Не е задължителна</td>
                                <td><i class="fa-solid fa-check"></i> Да</td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>
        </section>


        {{-- FAQ --}}

        <section class="hf-transfer-section hf-transfer-faq">
            <div class="container">

                <div class="hf-transfer-heading">

                    <span class="hf-transfer-badge">
                        Помощен център
                    </span>

                    <h2>Често задавани въпроси</h2>

                    <p>
                        Всичко, което трябва да знаете за прехвърлянето
                        на домейни към, от и в рамките на HostFox.
                    </p>

                </div>

                <div class="hf-transfer-faq-list">

                    <details>
                        <summary>Какво представлява трансферът на домейн?</summary>

                        <p>
                            Външният трансфер представлява прехвърляне на
                            регистрацията на съществуващ домейн от един
                            регистратор към друг. Домейн името остава същото,
                            но се променя доставчикът, чрез който го управлявате.
                        </p>
                    </details>

                    <details>
                        <summary>Защо се заплаща такса при външен трансфер?</summary>

                        <p>
                            Външният трансфер се обработва между различни
                            регистратори. Цената зависи от домейн разширението
                            и условията на приемащия доставчик. При много
                            разширения таксата включва и удължаване на
                            регистрацията с една година.
                        </p>
                    </details>

                    <details>
                        <summary>Защо вътрешният трансфер е безплатен?</summary>

                        <p>
                            При вътрешен трансфер домейнът остава при същия
                            регистратор. Променя се единствено потребителският
                            акаунт, чрез който се управлява в HostFox.
                            Поради това не се начислява такса за трансфер.
                        </p>
                    </details>

                    <details>
                        <summary>Мога ли да прехвърля домейна си от HostFox?</summary>

                        <p>
                            Да. Можете да отключите домейна си и да получите
                            необходимия код за оторизация, когато разширението
                            поддържа тези функции. След това можете да започнете
                            трансфер при избран от вас доставчик, при спазване
                            на приложимите условия.
                        </p>
                    </details>

                    <details>
                        <summary>Какво представлява EPP кодът?</summary>

                        <p>
                            EPP кодът, наричан още Auth Code, е уникален код
                            за оторизация, който се използва за потвърждаване
                            на трансфер при много домейн разширения.
                            Можете да го получите от настоящия си регистратор.
                        </p>
                    </details>

                    <details>
                        <summary>Ще спре ли да работи моят уебсайт по време на трансфера?</summary>

                        <p>
                            Самият трансфер на домейн не изисква преместване
                            на файловете на вашия уебсайт. Ако DNS настройките
                            и съществуващите услуги останат активни,
                            сайтът може да продължи да работи нормално.
                            Промени в DNS или прекратяване на стария хостинг
                            могат да доведат до временно прекъсване.
                        </p>
                    </details>

                    <details>
                        <summary>Мога ли да прехвърля току-що регистриран домейн?</summary>

                        <p>
                            Някои домейн разширения имат ограничения за
                            трансфер през първите 60 дни след регистрация
                            или предходен трансфер. Конкретните условия
                            зависят от правилата на съответното разширение.
                        </p>
                    </details>

                    <details>
                        <summary>Прехвърля ли се и хостингът при трансфер на домейн?</summary>

                        <p>
                            Не. Домейнът и хостингът са отделни услуги.
                            Прехвърлянето на домейн не премества автоматично
                            файловете, базите данни, имейлите или хостинг
                            абонамента на вашия уебсайт.
                        </p>
                    </details>

                    <details>
                        <summary>Необходимо ли е получателят да потвърди вътрешния трансфер?</summary>

                        <p>
                            Да. Получателят трябва да приеме заявката за
                            трансфер чрез своя HostFox акаунт. След приемането
                            домейнът преминава в неговия потребителски профил.
                        </p>
                    </details>

                    <details>
                        <summary>Променя ли се срокът на регистрация при вътрешен трансфер?</summary>

                        <p>
                            Не. Домейнът запазва текущата си дата на изтичане.
                            Вътрешният трансфер не представлява подновяване
                            на регистрацията.
                        </p>
                    </details>

                </div>

            </div>
        </section>


        {{-- SUPPORT --}}

        <section class="hf-transfer-section">
            <div class="container">

                <div class="hf-transfer-support">

                    <div class="hf-transfer-support-icon">
                        <i class="fa-solid fa-headset"></i>
                    </div>

                    <div class="hf-transfer-support-content">

                        <h2>Имате нужда от съдействие?</h2>

                        <p>
                            Ще ви помогнем да подготвите своя домейн
                            и да преминете през процеса на прехвърляне.
                        </p>

                    </div>

                    <a href="tel:+359894938614" class="hf-transfer-btn">
                        <i class="fa-solid fa-phone"></i>
                        0894 938 614
                    </a>

                </div>

            </div>
        </section>


        {{-- FINAL CTA --}}

        <section class="hf-transfer-section hf-transfer-final-section">
            <div class="container">

                <div class="hf-transfer-final">

                    <span class="hf-transfer-badge">
                        <i class="fa-solid fa-globe"></i>
                        Направете следващата стъпка
                    </span>

                    <h2>Нов дом за вашия домейн.</h2>

                    <p>
                        Управлявайте своите домейни лесно, сигурно
                        и без излишни ограничения с HostFox.
                    </p>

                    <div class="hf-transfer-hero-actions">

                        <a href="{{ route('backend.domain.transfer') }}" class="hf-transfer-btn">
                            Прехвърли домейн
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                        <a href="{{ route('domain') }}" class="hf-transfer-btn hf-transfer-btn-outline">
                            Регистрирай нов домейн
                        </a>

                    </div>

                </div>

            </div>
        </section>

    </div>

</x-frontend>
