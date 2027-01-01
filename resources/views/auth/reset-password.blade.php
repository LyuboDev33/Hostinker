<x-auth>

    @section('SEO')
        <title>Смяна на парола | HostFOX</title>
        <meta name="description"
            content="Създайте нова парола и възстановете достъпа до вашия HostFOX акаунт и контролен панел.">
        <meta property="og:title" content="Смяна на парола | HostFOX">
        <meta property="og:description"
            content="Възстановете сигурно достъпа до вашия HostFOX акаунт и продължете да управлявате своите хостинг услуги, домейни и уебсайтове.">
        <meta property="og:type" content="website">
    @endsection

    <h2 class="title text-center mb-2">
        Създайте нова парола
    </h2>

    <p class="text-center mb-4">
        Въведете вашата нова парола и я потвърдете,
        за да завършите възстановяването на профила си.
    </p>

    <form action="{{ route('password.update') }}" method="POST" class="login__form">

        @csrf
        @method('PUT')

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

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

            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}"
                placeholder="Имейл адрес" autocomplete="username" required autofocus>

        </div>

        @error('email')
            <p class="text-danger mt-2">{{ $message }}</p>
        @enderror

        <div class="form__grp">

            <label for="password">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M12.0028 3C14.3386 5.06658 17.3872 6.14257 20.5028 6C20.9564 7.54302 21.0951 9.16147 20.9109 10.7592C20.7266 12.3569 20.2231 13.9013 19.4302 15.3005C18.6373 16.6998 17.5712 17.9254 16.2952 18.9045C15.0193 19.8836 13.5596 20.5962 12.0028 21C10.446 20.5962 8.98624 19.8836 7.71031 18.9045C6.43437 17.9254 5.36827 16.6998 4.57536 15.3005C3.78245 13.9013 3.279 12.3569 3.09464 10.7592C2.91038 9.16147 3.04917 7.54302 3.50276 6C6.61829 6.14257 9.66693 5.06658 12.0028 3Z"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <circle cx="12" cy="11" r="1" stroke="currentColor" stroke-width="1.5" />
                    <path d="M12 12V14.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </label>

            <input id="password" type="password" name="password" placeholder="Нова парола" autocomplete="new-password"
                required>

        </div>

        @error('password')
            <p class="text-danger mt-2">{{ $message }}</p>
        @enderror

        <div class="form__grp">

            <label for="password_confirmation">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M12.0028 3C14.3386 5.06658 17.3872 6.14257 20.5028 6C20.9564 7.54302 21.0951 9.16147 20.9109 10.7592C20.7266 12.3569 20.2231 13.9013 19.4302 15.3005C18.6373 16.6998 17.5712 17.9254 16.2952 18.9045C15.0193 19.8836 13.5596 20.5962 12.0028 21C10.446 20.5962 8.98624 19.8836 7.71031 18.9045C6.43437 17.9254 5.36827 16.6998 4.57536 15.3005C3.78245 13.9013 3.279 12.3569 3.09464 10.7592C2.91038 9.16147 3.04917 7.54302 3.50276 6C6.61829 6.14257 9.66693 5.06658 12.0028 3Z"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <circle cx="12" cy="11" r="1" stroke="currentColor" stroke-width="1.5" />
                    <path d="M12 12V14.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </label>

            <input id="password_confirmation" type="password" name="password_confirmation"
                placeholder="Потвърдете новата парола" autocomplete="new-password" required>

        </div>

        @error('password_confirmation')
            <p class="text-danger mt-2">{{ $message }}</p>
        @enderror

        <button type="submit" class="tg-btn tg-btn-two">
            Смени паролата
        </button>

    </form>

    <div class="account__switch">
        <p>
            Искате да се върнете обратно?
            <a href="{{ route('login') }}">Вход в профила</a>
        </p>
    </div>

    <x-slot:image>
        <div class="login__img" data-background="{{ asset('assets/img/images/login_img.jpg') }}"></div>
    </x-slot:image>

</x-auth>
