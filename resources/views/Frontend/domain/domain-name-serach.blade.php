<x-frontend>

    @section('SEO')
        <title>Регистрация на домейн – Проверка и покупка на домейни | HostFox</title>
        <meta name="description" content="Проверете дали желаният домейн е свободен и го регистрирайте лесно с HostFox. Изберете между .com, .net, .org, .eu и много други домейн разширения.">
        <meta name="keywords" content="HostFox, регистрация на домейн, покупка на домейн, проверка на домейн, свободен домейн, домейни, евтини домейни, DNS управление, трансфер на домейн">
        <meta name="robots" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1">
        <meta name="googlebot" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1">
        <link rel="canonical" href="{{ route('domain') }}">

        <meta property="og:locale" content="bg_BG">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="HostFox">
        <meta property="og:title" content="Регистрирайте своя домейн | HostFox">
        <meta property="og:description" content="Всяка страхотна идея започва с подходящия домейн. Проверете наличността и регистрирайте своето домейн име.">
        <meta property="og:url" content="{{ route('domain') }}">
        <meta property="og:image" content="{{ asset('assets/img/images/domain_img.jpg') }}">
        <meta property="og:image:secure_url" content="{{ asset('assets/img/images/domain_img.jpg') }}">
        <meta property="og:image:type" content="image/jpeg">
        <meta property="og:image:alt" content="Регистрация и управление на домейни с HostFox">

        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="Регистрация на домейн | HostFox">
        <meta name="twitter:description" content="Открийте подходящия домейн за вашия уебсайт и го регистрирайте лесно онлайн.">
        <meta name="twitter:image" content="{{ asset('assets/img/images/domain_img.jpg') }}">
        <meta name="twitter:image:alt" content="Регистрация на домейни от HostFox">

        <meta name="author" content="HostFox">
        <meta name="application-name" content="HostFox">
        <meta name="theme-color" content="#ffffff">
    @endsection

    <div class="hf-domain-page">

        {{-- DOMAIN SEARCH --}}
        <section class="hf-domain-hero" id="domain-search">
            <div class="container">

                <div class="hf-domain-heading">
                    <span class="hf-domain-badge">
                        <i class="fa-solid fa-globe"></i> Вашето онлайн присъствие започва тук
                    </span>

                    <h1>Всяка страхотна идея започва с <span>подходящия домейн.</span></h1>
                    <p>Открийте идеалното име за вашия уебсайт и направете първата крачка към своето онлайн присъствие.</p>
                </div>

                <div class="hf-domain-search-wrap">

                    <form method="POST" action="{{ route('domain.check.availability') }}" class="hf-domain-search-form">
                        @csrf

                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" name="domainName" value="{{ old('domainName') }}" placeholder="Например: mybusiness.com" aria-label="Име на домейн" required>
                        <button type="submit" class="hf-domain-btn">Потърси домейн</button>
                    </form>

                    @error('domainName')
                        <div class="hf-domain-error">{{ $message }}</div>
                    @enderror

                    @if (session('domainAvailable'))
                        <form action="{{ route('domain.add.to.cart', session('domainAvailable.domainName')) }}" method="POST" id="addDomainToCartForm" class="hf-domain-result">
                            @csrf

                            <div class="hf-domain-result-grid">

                                <div id="domainResultHeader">
                                    <span class="domain-result__status">
                                        <i class="fa-solid fa-circle-check"></i> Домейнът е свободен!
                                    </span>

                                    <h3>{{ session('domainAvailable.domainName') }}</h3>

                                    <button type="submit" class="hf-domain-btn">
                                        <i class="fa-solid fa-cart-shopping"></i> Добави в количката
                                    </button>
                                </div>

                                <div class="hf-domain-result-prices">
                                    <div class="hf-domain-result-price">
                                        <span>Цена за регистрация</span>
                                        <strong>{{ number_format(session('domainAvailable.purchasePrice'), 2) }} €</strong>
                                        <small>на година</small>
                                    </div>

                                    <div class="hf-domain-result-price">
                                        <span>Цена за подновяване</span>
                                        <strong>{{ number_format(session('domainAvailable.renewalPrice'), 2) }} €</strong>
                                        <small>на година</small>
                                    </div>
                                </div>

                            </div>

                            <div class="hf-domain-notice">
                                <i class="fa-solid fa-circle-info"></i>
                                След като добавите домейна в количката, ще можете да изберете периода на регистрация.
                            </div>
                        </form>
                    @endif

                    @if (session('domainUnavailable'))
                        <div class="hf-domain-error">
                            <strong><i class="fa-regular fa-circle-xmark"></i> Домейнът не е свободен</strong>
                            <p>{{ session('domainUnavailable') }}</p>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="hf-domain-error">
                            <strong><i class="fa-solid fa-circle-exclamation"></i> Внимание!</strong>
                            <p>{{ session('error') }}</p>
                        </div>
                    @endif

                    <div class="hf-domain-extensions">
                        <span>.com</span>
                        <span>.net</span>
                        <span>.org</span>
                        <span>.eu</span>
                        <span>.online</span>
                        <span>.tech</span>
                        <span>.me</span>
                        <span>.ai</span>
                        <span>.business</span>
                        <span>.app</span>
                        <span>.agency</span>
                        <span>.art</span>
                    </div>

                    <div class="hf-domain-benefits">
                        <span><i class="fa-solid fa-circle-check"></i> Лесна регистрация</span>
                        <span><i class="fa-solid fa-shield-halved"></i> Сигурно управление</span>
                        <span><i class="fa-solid fa-headset"></i> Техническа поддръжка</span>
                    </div>

                </div>
            </div>
        </section>

        {{-- DOMAIN PRICES --}}
        <section class="hf-domain-section">
            <div class="container">

                <div class="hf-domain-heading">
                    <span class="hf-domain-badge">Популярни разширения</span>
                    <h2>Правилният домейн на правилната цена.</h2>
                    <p>Разгледайте цените за регистрация на най-популярните домейн разширения.</p>
                </div>

                <div class="hf-domain-price-grid">

                    <div class="hf-domain-card hf-domain-card-featured">
                        <span class="hf-domain-tld">.com</span>
                        <small>Цена за регистрация</small>
                        <h3>17.99 €</h3>
                        <a href="#domain-search">Регистрирай <i class="fa-solid fa-arrow-right"></i></a>
                    </div>

                    <div class="hf-domain-card">
                        <span class="hf-domain-tld">.net</span>
                        <small>Цена за регистрация</small>
                        <h3>19.99 €</h3>
                        <a href="#domain-search">Регистрирай <i class="fa-solid fa-arrow-right"></i></a>
                    </div>

                    <div class="hf-domain-card">
                        <span class="hf-domain-tld">.org</span>
                        <small>Цена за регистрация</small>
                        <h3>17.99 €</h3>
                        <a href="#domain-search">Регистрирай <i class="fa-solid fa-arrow-right"></i></a>
                    </div>

                    <div class="hf-domain-card">
                        <span class="hf-domain-tld">.eu</span>
                        <small>Цена за регистрация</small>
                        <h3>10.99 €</h3>
                        <a href="#domain-search">Регистрирай <i class="fa-solid fa-arrow-right"></i></a>
                    </div>

                    <div class="hf-domain-card">
                        <span class="hf-domain-tld">.tech</span>
                        <small>Цена за регистрация</small>
                        <h3>13.99 €</h3>
                        <a href="#domain-search">Регистрирай <i class="fa-solid fa-arrow-right"></i></a>
                    </div>

                    <div class="hf-domain-card">
                        <span class="hf-domain-tld">.agency</span>
                        <small>Цена за регистрация</small>
                        <h3>5.99 €</h3>
                        <a href="#domain-search">Регистрирай <i class="fa-solid fa-arrow-right"></i></a>
                    </div>

                    <div class="hf-domain-card">
                        <span class="hf-domain-tld">.me</span>
                        <small>Цена за регистрация</small>
                        <h3>26.99 €</h3>
                        <a href="#domain-search">Регистрирай <i class="fa-solid fa-arrow-right"></i></a>
                    </div>

                    <div class="hf-domain-card">
                        <span class="hf-domain-tld">.art</span>
                        <small>Цена за регистрация</small>
                        <h3>39.99 €</h3>
                        <a href="#domain-search">Регистрирай <i class="fa-solid fa-arrow-right"></i></a>
                    </div>

                    <div class="hf-domain-card">
                        <span class="hf-domain-tld">.business</span>
                        <small>Цена за регистрация</small>
                        <h3>3.99 €</h3>
                        <a href="#domain-search">Регистрирай <i class="fa-solid fa-arrow-right"></i></a>
                    </div>

                    <div class="hf-domain-card">
                        <span class="hf-domain-tld">.studio</span>
                        <small>Цена за регистрация</small>
                        <h3>21.99 €</h3>
                        <a href="#domain-search">Регистрирай <i class="fa-solid fa-arrow-right"></i></a>
                    </div>

                </div>
            </div>
        </section>

        {{-- DOMAIN FEATURES --}}
        <section class="hf-domain-section">
            <div class="container">

                <div class="hf-domain-dark">

                    <div class="hf-domain-heading">
                        <span class="hf-domain-badge">Повече от домейн</span>
                        <h2>Пълен контрол над вашето онлайн присъствие.</h2>
                        <p>Всички необходими инструменти за удобно и сигурно управление на вашите домейни.</p>
                    </div>

                    <div class="hf-domain-feature-grid">

                        <div class="hf-domain-feature">
                            <i class="fa-solid fa-user-shield"></i>
                            <h4>WHOIS защита</h4>
                            <p>Защита на личните ви данни при поддържаните домейн разширения.</p>
                        </div>

                        <div class="hf-domain-feature">
                            <i class="fa-solid fa-arrows-rotate"></i>
                            <h4>Автоматично подновяване</h4>
                            <p>Намалете риска от пропускане на срока за подновяване на вашия домейн.</p>
                        </div>

                        <div class="hf-domain-feature">
                            <i class="fa-solid fa-envelope"></i>
                            <h4>Пренасочване на имейли</h4>
                            <p>Настройвайте пренасочването на имейли според нуждите на вашия проект.</p>
                        </div>

                        <div class="hf-domain-feature">
                            <i class="fa-solid fa-server"></i>
                            <h4>DNS управление</h4>
                            <p>Управлявайте DNS записите и свързвайте домейна с избраните от вас услуги.</p>
                        </div>

                        <div class="hf-domain-feature">
                            <i class="fa-solid fa-layer-group"></i>
                            <h4>Множество домейни</h4>
                            <p>Управлявайте всички свои домейни от един удобен потребителски профил.</p>
                        </div>

                        <div class="hf-domain-feature">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <h4>Бърза проверка</h4>
                            <p>Проверете наличността на желаното домейн име само за няколко секунди.</p>
                        </div>

                        <div class="hf-domain-feature">
                            <i class="fa-solid fa-lock"></i>
                            <h4>Заключване на домейна</h4>
                            <p>Допълнителна защита срещу неоторизирани трансфери при поддържаните разширения.</p>
                        </div>

                        <div class="hf-domain-feature">
                            <i class="fa-solid fa-globe"></i>
                            <h4>Богат избор</h4>
                            <p>Открийте подходящото домейн разширение за вашия бизнес или личен проект.</p>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        {{-- DOMAIN TRANSFER --}}
        <section class="hf-domain-section">
            <div class="container">
                <div class="hf-domain-panel">

                    <div class="hf-domain-panel-content">
                        <span class="hf-domain-badge"><i class="fa-solid fa-right-left"></i> Трансфер на домейн</span>
                        <h2>Вече имате домейн? Преминете към HostFox.</h2>
                        <p>Обединете своите домейни и хостинг услуги на едно място. Нашият екип ще ви съдейства при прехвърлянето на вашия съществуващ домейн.</p>

                        <a href="domain-2.html" class="hf-domain-btn">
                            Прехвърли домейн <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>

                    <div class="hf-domain-panel-image">
                        <img src="{{ asset('assets/img/images/domain_img.jpg') }}" alt="Трансфер на домейн към HostFox" loading="lazy">
                    </div>

                </div>
            </div>
        </section>

        {{-- SUPPORT --}}
        <section class="hf-domain-section">
            <div class="container">
                <div class="hf-domain-support">

                    <div class="hf-domain-support-icon">
                        <i class="fa-solid fa-headset"></i>
                    </div>

                    <div>
                        <h2>Имате нужда от съдействие?</h2>
                        <p>Ще ви помогнем с избора, регистрацията, трансфера и управлението на вашия домейн.</p>
                    </div>

                    <a href="tel:+359894938614" class="hf-domain-btn">
                        <i class="fa-solid fa-phone"></i> 0894 938 614
                    </a>

                </div>
            </div>
        </section>

        {{-- FAQ --}}
        <section class="hf-domain-section hf-domain-faq">
            <div class="container">

                <div class="hf-domain-heading">
                    <span class="hf-domain-badge">Помощен център</span>
                    <h2>Често задавани въпроси</h2>
                    <p>Всичко, което трябва да знаете за регистрацията и управлението на домейни.</p>
                </div>

                <div class="hf-domain-faq-list">

                    <details>
                        <summary>Какво представлява домейнът?</summary>
                        <p>Домейнът е уникалният интернет адрес на вашия уебсайт, чрез който потребителите могат лесно да го открият.</p>
                    </details>

                    <details>
                        <summary>Мога ли да прехвърля съществуващия си домейн?</summary>
                        <p>Да. Можете да прехвърлите своя домейн към HostFox, ако той отговаря на условията за трансфер на съответното разширение.</p>
                    </details>

                    <details>
                        <summary>Необходим ли ми е хостинг, за да регистрирам домейн?</summary>
                        <p>Не. Можете да регистрирате домейн самостоятелно и да закупите хостинг на по-късен етап.</p>
                    </details>

                    <details>
                        <summary>Предлагате ли техническа поддръжка?</summary>
                        <p>Да. Нашият екип ще ви съдейства при въпроси, свързани с регистрацията, настройките и управлението на вашия домейн.</p>
                    </details>

                    <details>
                        <summary>Как мога да защитя своя домейн?</summary>
                        <p>Можете да използвате заключване на домейна и WHOIS защита, когато съответното домейн разширение поддържа тези функционалности.</p>
                    </details>

                </div>
            </div>
        </section>

        {{-- HOSTING SERVICES --}}
        <section class="hf-domain-section">
            <div class="container">

                <div class="hf-domain-heading">
                    <span class="hf-domain-badge">Завършете своя проект</span>
                    <h2>Имате домейн? Време е за хостинг.</h2>
                    <p>Изберете подходящото хостинг решение за вашия нов уебсайт.</p>
                </div>

                <div class="hf-domain-hosting-grid">

                    <div class="hf-domain-hosting-card">
                        <i class="fa-solid fa-server"></i>
                        <h3>Споделен хостинг</h3>
                        <p>Бърз и надежден хостинг с SSD пространство, безплатен SSL сертификат и удобен контролен панел.</p>
                        <a href="hosting.html" class="hf-domain-btn">Разгледай плановете</a>
                    </div>

                    <div class="hf-domain-hosting-card">
                        <i class="fa-brands fa-wordpress"></i>
                        <h3>WordPress хостинг</h3>
                        <p>Хостинг решение за вашия WordPress уебсайт, съчетаващо удобство, производителност и сигурност.</p>
                        <a href="hosting.html" class="hf-domain-btn">Разгледай плановете</a>
                    </div>

                </div>
            </div>
        </section>

    </div>

    @if (session('successDomainAdd'))
        <x-modal title="Домейнът е добавен в количката!" :message="session('successDomainAdd')" :primary-url="route('domain.cart')" primary-text="Към количката" :secondary-url="route('domain')" secondary-text="Затвори" />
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
