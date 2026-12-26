<x-backend>

    @section('SEO')
        <title>Dashboard</title>
    @endsection


    {{-- =========================================================
        DASHBOARD INTRO
    ========================================================== --}}
    <section class="hosting__area-two pt-60 pb-60">

        <div class="container">

            <div class="row align-items-center">
                <div class="col-xl-7 col-lg-8">

                    <div class="hosting__content-wrap">

                        <div class="section__title mb-15">
                            <span class="sub-title">
                                Вашият контролен панел
                            </span>

                            <h3>
                                Здравейте, {{ Auth::user()->name }} 👋
                            </h3>
                        </div>

                        <p>
                            Управлявайте вашите уебсайтове, домейни,
                            хостинг услуги и съобщения от едно място.
                        </p>

                    </div>

                </div>

                <div class="col-xl-5 col-lg-4 text-lg-end">

                    <a href="#" class="tg-btn tg-btn-two add-new-website">
                        <svg width="21" height="20" viewBox="0 0 21 20" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M9.66797 7.5L12.168 10L9.66797 12.5"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round" />

                            <path
                                d="M3 10C3 14.1421 6.35786 17.5 10.5 17.5C14.6421 17.5 18 14.1421 18 10C18 5.85786 14.6421 2.5 10.5 2.5C6.35786 2.5 3 5.85786 3 10Z"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>

                        Добави нов сайт
                    </a>

                </div>
            </div>

        </div>

    </section>

    <hr>

    {{-- =========================================================
        SERVICES / DASHBOARD MENU
    ========================================================== --}}
    <section class="hosting__area-two mt-4">

        <div class="container">

            <div class="hosting__item-wrap-two">

                <div class="row gutter-y-24">


                    {{-- Heading --}}
                    {{-- <div class="col-xl-6 col-lg-8">

                        <div class="hosting__content-wrap">

                            <div class="section__title mb-15">

                                <span class="sub-title">
                                    Вашите услуги
                                </span>

                                <h2>
                                    Управлявайте всички ваши услуги бързо и лесно
                                от контролния панел.
                                </h2>

                            </div>



                        </div>

                    </div> --}}



                    {{-- Websites --}}
                    <div class="col-xl-3 col-lg-4 col-sm-6">

                        <div class="hosting__item-two">

                            <div class="hosting__item-top">

                                <div class="hosting__icon hosting__icon-two">
                                    <img src="/assets/img/icon/hosting_icon01.svg" alt="Websites">
                                </div>

                                <div class="hosting__content-top">

                                    <h4 class="title">
                                        Уебсайтове
                                    </h4>

                                    <span>
                                        Вашите уебсайтове
                                    </span>

                                </div>

                            </div>


                            <div class="hosting__content-two">

                                <p>
                                    Управлявайте всички сайтове, свързани
                                    с вашия акаунт.
                                </p>

                            </div>


                            <div class="hosting__btn-two">

                                <a href="#">

                                    <svg class="left-icon"
                                        width="20"
                                        height="20"
                                        viewBox="0 0 20 20"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg">

                                        <path d="M9.16797 7.5L11.668 10L9.16797 12.5"
                                            stroke="currentColor"
                                            stroke-width="1.5"
                                            stroke-linecap="round"
                                            stroke-linejoin="round" />

                                        <path
                                            d="M2.5 10C2.5 14.1421 5.85786 17.5 10 17.5C14.1421 17.5 17.5 14.1421 17.5 10C17.5 5.85786 14.1421 2.5 10 2.5C5.85786 2.5 2.5 5.85786 2.5 10Z"
                                            stroke="currentColor"
                                            stroke-width="1.5"
                                            stroke-linecap="round"
                                            stroke-linejoin="round" />

                                    </svg>

                                    <span class="text">
                                        Управление
                                    </span>

                                    <svg class="right-icon"
                                        width="20"
                                        height="20"
                                        viewBox="0 0 20 20"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg">

                                        <path d="M9.16797 7.5L11.668 10L9.16797 12.5"
                                            stroke="currentColor"
                                            stroke-width="1.5"
                                            stroke-linecap="round"
                                            stroke-linejoin="round" />

                                        <path
                                            d="M2.5 10C2.5 14.1421 5.85786 17.5 10 17.5C14.1421 17.5 17.5 14.1421 17.5 10C17.5 5.85786 14.1421 2.5 10 2.5C5.85786 2.5 2.5 5.85786 2.5 10Z"
                                            stroke="currentColor"
                                            stroke-width="1.5"
                                            stroke-linecap="round"
                                            stroke-linejoin="round" />

                                    </svg>

                                </a>

                            </div>

                            <span class="hosting__badge">
                                3 активни
                            </span>

                        </div>

                    </div>



                    {{-- Domains --}}
                    <div class="col-xl-3 col-lg-4 col-sm-6">

                        <div class="hosting__item-two">

                            <div class="hosting__item-top">

                                <div class="hosting__icon hosting__icon-two">
                                    <img src="/assets/img/icon/hosting_icon02.svg" alt="Domains">
                                </div>

                                <div class="hosting__content-top">

                                    <h4 class="title">
                                        Домейни
                                    </h4>

                                    <span>
                                        Домейни и DNS
                                    </span>

                                </div>

                            </div>


                            <div class="hosting__content-two">

                                <p>
                                    Преглеждайте, регистрирайте и управлявайте
                                    вашите домейн имена.
                                </p>

                            </div>


                            <div class="hosting__btn-two">

                                <a href="{{ route('backend.domain.index') }}" class="text">
                                        Моите домейни


                                    <svg class="right-icon"
                                        width="20"
                                        height="20"
                                        viewBox="0 0 20 20"
                                        fill="none">

                                        <path d="M9.16797 7.5L11.668 10L9.16797 12.5"
                                            stroke="currentColor"
                                            stroke-width="1.5"
                                            stroke-linecap="round"
                                            stroke-linejoin="round" />

                                        <circle cx="10"
                                            cy="10"
                                            r="7.5"
                                            stroke="currentColor"
                                            stroke-width="1.5" />

                                    </svg>

                                          </a>



                            </div>

                        </div>

                    </div>



                    {{-- Hosting --}}
                    <div class="col-xl-3 col-lg-4 col-sm-6">

                        <div class="hosting__item-two">

                            <div class="hosting__item-top">

                                <div class="hosting__icon hosting__icon-two">
                                    <img src="/assets/img/icon/hosting_icon03.svg" alt="Hosting">
                                </div>

                                <div class="hosting__content-top">

                                    <h4 class="title">
                                        Хостинг
                                    </h4>

                                    <span>
                                        Управление на услугите
                                    </span>

                                </div>

                            </div>


                            <div class="hosting__content-two">

                                <p>
                                    Следете вашите активни хостинг планове,
                                    ресурси и периоди на подновяване.
                                </p>

                            </div>


                            <div class="hosting__btn-two">

                                <a href="#">

                                    <svg class="left-icon"
                                        width="20"
                                        height="20"
                                        viewBox="0 0 20 20"
                                        fill="none">

                                        <path d="M9.16797 7.5L11.668 10L9.16797 12.5"
                                            stroke="currentColor"
                                            stroke-width="1.5"
                                            stroke-linecap="round"
                                            stroke-linejoin="round" />

                                        <circle cx="10"
                                            cy="10"
                                            r="7.5"
                                            stroke="currentColor"
                                            stroke-width="1.5" />

                                    </svg>

                                    <span class="text">
                                        Управление
                                    </span>

                                    <svg class="right-icon"
                                        width="20"
                                        height="20"
                                        viewBox="0 0 20 20"
                                        fill="none">

                                        <path d="M9.16797 7.5L11.668 10L9.16797 12.5"
                                            stroke="currentColor"
                                            stroke-width="1.5"
                                            stroke-linecap="round"
                                            stroke-linejoin="round" />

                                        <circle cx="10"
                                            cy="10"
                                            r="7.5"
                                            stroke="currentColor"
                                            stroke-width="1.5" />

                                    </svg>

                                </a>

                            </div>

                            <span class="hosting__badge hosting__badge-two">
                                Активен
                            </span>

                        </div>

                    </div>



                </div>

            </div>

        </div>

    </section>

    <hr>




</x-backend>
