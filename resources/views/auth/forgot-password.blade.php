<x-auth>

    @section('SEO')
        <title>Забравена парола | HostFOX</title>
        <meta name="description"
            content="Възстановете достъпа до вашия HostFOX акаунт и контролен панел чрез вашия имейл адрес.">
        <meta property="og:title" content="Забравена парола | HostFOX">
        <meta property="og:description"
            content="Забравили сте паролата си? Възстановете лесно и сигурно достъпа до вашия HostFOX акаунт, хостинг услуги и домейни.">
        <meta property="og:type" content="website">
    @endsection

    <h2 class="title text-center mb-2">
        Забравена парола?
    </h2>

    {{-- <p class="text-center mb-4">
        Въведете имейл адреса, с който сте се регистрирали.
        Ще получите линк за възстановяване на вашата парола.
    </p> --}}

    @if (session('status'))
        <div class="alert alert-success mb-4">
            {{ session('status') }}
        </div>
    @endif

    <form id="forgot-password-form" action="{{ route('password.email') }}" method="POST" class="login__form">

        @csrf

        <div class="form__grp">

            <label for="email">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M3 7C3 6.46957 3.21071 5.96086 3.58579 5.58579C3.96086 5.21071 4.46957 5 5 5H19C19.5304 5 20.0391 5.21071 20.4142 5.58579C20.7893 5.96086 21 6.46957 21 7V17C21 17.5304 20.7893 18.0391 20.4142 18.4142C20.0391 18.7893 19.5304 19 19 19H5C4.46957 19 3.96086 18.7893 3.58579 18.4142C3.21071 18.0391 3 17.5304 3 17V7Z"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M3 7L12 13L21 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </label>

            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Имейл адрес"
                autocomplete="email" required autofocus>

        </div>

        @error('email')
            <p class="text-danger mt-2">{{ $message }}</p>
        @enderror

        <button type="submit" id="reset-password-button" class="tg-btn tg-btn-two">
            Изпрати линк за възстановяване
        </button>

    </form>

    <div class="account__switch">
        <p>
            Спомнихте си паролата?
            <a href="{{ route('login') }}">Влезте в профила си</a>
        </p>
    </div>

    <x-slot:image>
        <div class="login__img" data-background="{{ asset('assets/img/images/login_img.jpg') }}"></div>
    </x-slot:image>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const form = document.getElementById('forgot-password-form');
            const button = document.getElementById('reset-password-button');

            if (!form || !button) return;

            form.addEventListener('submit', function () {

                button.disabled = true;

                button.innerHTML = `
                    <span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>
                    Изпращаме парола...
                `;

            });

        });
    </script>

</x-auth>
