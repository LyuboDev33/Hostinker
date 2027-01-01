<x-auth>

    @section('SEO')
        <title>Потвърдете имейла си | HostFOX</title>
        <meta name="description"
            content="Потвърдете своя имейл адрес, за да завършите регистрацията си в HostFOX и да получите достъп до контролния панел.">
        <meta property="og:title" content="Потвърдете имейла си | HostFOX">
        <meta property="og:description"
            content="Потвърдете своя имейл адрес, активирайте акаунта си в HostFOX и започнете да управлявате своите хостинг услуги и домейни.">
        <meta property="og:type" content="website">
    @endsection

    <div class="verify-email__box">

        <div class="verify-email__icon">

            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M3 7C3 5.89543 3.89543 5 5 5H19C20.1046 5 21 5.89543 21 7V17C21 18.1046 20.1046 19 19 19H5C3.89543 19 3 18.1046 3 17V7Z"
                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M3 7L12 13L21 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round" />
            </svg>

        </div>

        <h2 class="title text-center mb-2">
            Потвърдете вашия имейл
        </h2>

        <p class="text-center mb-4">
            Благодарим ви за регистрацията! Изпратихме ви
            линк за потвърждение. Отворете имейла и натиснете
            върху линка, за да активирате профила си.
        </p>

        <div class="verify-email__address">

            <div class="verify-email__address-icon">

                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M3 7C3 5.89543 3.89543 5 5 5H19C20.1046 5 21 5.89543 21 7V17C21 18.1046 20.1046 19 19 19H5C3.89543 19 3 18.1046 3 17V7Z"
                        stroke="currentColor" stroke-width="1.5" />
                    <path d="M3 7L12 13L21 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>

            </div>

            <div class="verify-email__address-content">

                <span>
                    Изпратихме имейл до:
                </span>

                <strong>
                    {{ auth()->user()->email }}
                </strong>

            </div>

        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="verify-email__success">

                <i class="fas fa-check-circle"></i>

                <span>
                    Нов линк за потвърждение беше изпратен
                    успешно на вашия имейл адрес.
                </span>

            </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}" class="login__form mt-4">

            @csrf

            <button type="submit" class="tg-btn tg-btn-two">
                Изпрати отново имейл
            </button>

        </form>

        <div class="verify-email__help text-center mt-3">

            <p>
                Не намирате имейла? Проверете и папка „Спам“.
            </p>

        </div>

        <div class="verify-email__logout">

            <p>
                Влезли сте с грешен имейл адрес?
            </p>

            <form method="POST" action="{{ route('logout') }}">

                @csrf

                <button type="submit">
                    Излезте от профила
                </button>

            </form>

        </div>

    </div>

    <x-slot:image>
        <div class="login__img" data-background="{{ asset('assets/img/images/login_img.jpg') }}"></div>
    </x-slot:image>

</x-auth>
