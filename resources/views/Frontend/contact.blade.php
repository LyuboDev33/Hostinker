<x-frontend>

    @section('SEO')
        <title>Контакти | HostFox</title>
        <meta name="description" content="Свържете се с HostFox за въпроси относно хостинг услуги, домейни, трансфери и техническа поддръжка. Запазете час за индивидуална консултация.">
        <meta name="keywords" content="HostFox, контакти, хостинг, домейни, техническа поддръжка, консултация">
        <meta property="og:title" content="Контакти | HostFox">
        <meta property="og:description" content="Нека поговорим за вашия онлайн бизнес. Свържете се с нас или запазете час за консултация.">
        <meta property="og:type" content="website">
    @endsection

    <div class="hostfox-contact">

        <!-- Contact hero -->
        <section class="hostfox-contact__hero">
            <div class="container">
                <div class="hostfox-contact__hero-content">

                    <span class="hostfox-contact__eyebrow">
                        <span class="hostfox-contact__eyebrow-dot"></span>
                        HOSTFOX &bull; КОНТАКТИ
                    </span>

                    <h1 class="hostfox-contact__title">
                        Нека поговорим за вашия
                        <span>онлайн бизнес.</span>
                    </h1>

                    <p class="hostfox-contact__description">
                        Независимо дали стартирате нов проект, търсите по-добър хостинг
                        или имате технически въпроси, ние сме тук, за да ви помогнем.
                    </p>

                </div>
            </div>
        </section>

        <!-- Contact methods -->
        <section class="hostfox-contact__methods">
            <div class="container">
                <div class="hostfox-contact__cards">

                    <!-- Phone contact -->
                    <div class="hostfox-contact__card">

                        <div class="hostfox-contact__card-top">
                            <div class="hostfox-contact__icon">
                                <i class="fa-solid fa-phone-volume" aria-hidden="true"></i>
                            </div>

                            <span class="hostfox-contact__card-label">
                                Директен контакт
                            </span>
                        </div>

                        <h2 class="hostfox-contact__card-title">
                            Обадете ни се
                        </h2>

                        <p class="hostfox-contact__card-description">
                            Предпочитате директен разговор? Свържете се с нас по телефона,
                            за да обсъдим вашите въпроси и да намерим подходящото решение.
                        </p>

                        <div class="hostfox-contact__card-details">
                            <span class="hostfox-contact__detail-label">
                                Телефон за връзка
                            </span>

                            <a href="tel:+359894938614" class="hostfox-contact__phone">
                                0894 938 614
                            </a>
                        </div>

                        <a href="tel:+359894938614" class="hostfox-contact__button hostfox-contact__button-light">
                            <i class="fa-solid fa-phone" aria-hidden="true"></i>
                            Обадете се
                            <i class="fa-solid fa-arrow-right hostfox-contact__button-arrow" aria-hidden="true"></i>
                        </a>

                    </div>

                    <!-- Schedule a consultation -->
                    <div class="hostfox-contact__card hostfox-contact__card-dark">

                        <div class="hostfox-contact__card-top">
                            <div class="hostfox-contact__icon">
                                <i class="fa-regular fa-calendar-days" aria-hidden="true"></i>
                            </div>

                            <span class="hostfox-contact__card-label">
                                Индивидуална консултация
                            </span>
                        </div>

                        <h2 class="hostfox-contact__card-title">
                            Запазете час
                        </h2>

                        <p class="hostfox-contact__card-description">
                            Искате да обсъдим вашия проект по-подробно?
                            Изберете удобен за вас ден и час за разговор с нас.
                        </p>

                        <div class="hostfox-contact__card-details">
                            <span class="hostfox-contact__detail-label">
                                Онлайн консултация
                            </span>

                            <span class="hostfox-contact__schedule-text">
                                В удобно за вас време
                            </span>
                        </div>

                        <!-- Replace the href with your calendar link -->
                        {{-- <a href="#" class="hostfox-contact__button hostfox-contact__button-white">
                            <i class="fa-regular fa-calendar-check" aria-hidden="true"></i>
                            Запази час за консултация
                            <i class="fa-solid fa-arrow-right hostfox-contact__button-arrow" aria-hidden="true"></i>
                        </a> --}}

                    </div>

                </div>
            </div>
        </section>

        <!-- Contact topics -->
        <section class="hostfox-contact__topics">
            <div class="container">

                <div class="hostfox-contact__topics-inner">

                    <div class="hostfox-contact__section-heading">
                        <span class="hostfox-contact__section-label">
                            НИЕ СМЕ ТУК ЗА ВАС
                        </span>

                        <h2>С какво можем да ви помогнем?</h2>

                        <p>
                            Ще ви съдействаме при избора и управлението
                            на услугите, от които се нуждае вашият уебсайт.
                        </p>
                    </div>

                    <div class="hostfox-contact__topics-grid">

                        <div class="hostfox-contact__topic">
                            <div class="hostfox-contact__topic-icon">
                                <i class="fa-solid fa-server" aria-hidden="true"></i>
                            </div>

                            <h3>Хостинг услуги</h3>

                            <p>
                                Съдействие при избора на подходящ план за
                                споделен или WordPress хостинг.
                            </p>
                        </div>

                        <div class="hostfox-contact__topic">
                            <div class="hostfox-contact__topic-icon">
                                <i class="fa-solid fa-globe" aria-hidden="true"></i>
                            </div>

                            <h3>Домейни и трансфери</h3>

                            <p>
                                Въпроси относно регистрацията, подновяването
                                и прехвърлянето на вашите домейни.
                            </p>
                        </div>

                        <div class="hostfox-contact__topic">
                            <div class="hostfox-contact__topic-icon">
                                <i class="fa-solid fa-headset" aria-hidden="true"></i>
                            </div>

                            <h3>Технически въпроси</h3>

                            <p>
                                Съдействие при управлението на вашия хостинг,
                                настройки и възникнали технически затруднения.
                            </p>
                        </div>

                    </div>

                </div>
            </div>
        </section>

        <!-- Existing customers -->
        <section class="hostfox-contact__customers">
            <div class="container">

                <div class="hostfox-contact__customer-box">

                    <div class="hostfox-contact__customer-icon">
                        <i class="fa-solid fa-user-shield" aria-hidden="true"></i>
                    </div>

                    <div class="hostfox-contact__customer-content">
                        <h3>Вече сте клиент на HostFox?</h3>

                        <p>
                            Влезте в клиентския си панел, за да управлявате
                            вашите хостинг услуги, домейни и плащания.
                        </p>
                    </div>

                    <a href="{{ route('login') }}" class="hostfox-contact__customer-button">
                        Клиентски панел
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>

                </div>

            </div>
        </section>

    </div>

</x-frontend>
