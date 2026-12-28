<x-backend>

    @section('SEO')
        <title>Инсталиране на WordPress</title>
    @endsection

    <form id="create-website-form" action="{{ route('backend.websites.connect-wordpress', $userHosting->id) }}"
        method="POST">

        @csrf

        <div class="domain-setup">

            <div class="domain-setup__main">

                <div class="domain-setup__container">

                    <div class="domain-setup__heading">

                        <h1>Създайте своя WordPress уебсайт</h1>

                        <p>
                            Изберете домейн и настройте вашия WordPress акаунт.
                            Ние ще се погрижим за останалото.
                        </p>

                    </div>

                    @if (session('errorConfig'))
                        <div class="alert alert-danger" role="alert">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            {{ session('errorConfig') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">

                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach

                        </div>
                    @endif

                    <div id="website-error" class="domain-setup__error" style="display: none;">
                    </div>

                    <div class="domain-setup__browser">

                        <div class="domain-setup__browser-header">

                            <div class="domain-setup__browser-dots">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>

                            <div class="domain-setup__browser-address">

                                <i class="fa-solid fa-lock"></i>

                                <select id="domain" name="domain" required>

                                    <option value="" disabled @selected(!old('domain'))>
                                        Изберете домейн
                                    </option>

                                    @foreach ($availableDomains as $domain)
                                        <option value="{{ $domain->id }}" @selected(old('domain') == $domain->id)>
                                            {{ $domain->domain_name }}
                                        </option>
                                    @endforeach

                                </select>

                                <i class="fa-solid fa-chevron-down"></i>

                            </div>

                        </div>

                        <div class="domain-setup__browser-body">

                            <div class="domain-setup__preview">

                                <div class="domain-setup__preview-line"></div>

                                <div class="domain-setup__preview-hero">

                                    <div class="domain-setup__preview-hero-content">
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                    </div>

                                    <div class="domain-setup__preview-hero-image">
                                        <i class="fa-brands fa-wordpress"></i>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- WordPress account configuration -->
                    <div class="wordpress-setup">

                        <div class="wordpress-setup__heading">

                            <i class="fa-brands fa-wordpress"></i>

                            <div>

                                <h2>Вашият WordPress акаунт</h2>

                                <p>
                                    Използвайте тези данни, за да влезете
                                    в администрацията на вашия уебсайт.
                                </p>

                            </div>

                        </div>

                        <div class="d-flex gap-2">
                            <!-- Administrator email -->
                            <div class="wordpress-setup__field col-lg-4">

                                <label for="admin_email">
                                    Имейл адрес на администратора
                                </label>

                                <input type="email" id="admin_email" name="admin_email"
                                    placeholder="example@email.com" autocomplete="email" required>

                                @error('admin_email')
                                    <small class="text-danger">
                                        {{ $message }}
                                    </small>
                                @enderror

                            </div>

                            <!-- WordPress administrator password -->
                            <div class="wordpress-setup__field col-lg-4">

                                <label for="admin_password">
                                    Парола на администратора
                                </label>

                                <input type="password" id="admin_password" name="admin_password"
                                    placeholder="Въведете парола" autocomplete="new-password" minlength="12"
                                    maxlength="128" required>

                                <small>
                                    Използвайте поне 12 символа, включително главни и малки
                                    букви, цифри и специални символи.
                                </small>

                                @error('admin_password')
                                    <small class="text-danger">
                                        {{ $message }}
                                    </small>
                                @enderror

                            </div>

                            <!-- WordPress language -->
                            <div class="wordpress-setup__field col-lg-4">

                                <label for="language">
                                    Език на WordPress
                                </label>

                                <select id="language" name="language" required>

                                    <option value="bg_BG" @selected(old('language', 'bg_BG') === 'bg_BG')>
                                        Български
                                    </option>

                                    <option value="en_US" @selected(old('language') === 'en_US')>
                                        English (US)
                                    </option>

                                </select>

                                @error('language')
                                    <small class="text-danger">
                                        {{ $message }}
                                    </small>
                                @enderror

                            </div>
                        </div>

                    </div>

                </div>

            </div>

            <footer class="domain-setup__footer">

                <div class="domain-setup__footer-inner">

                    <a href="{{ route('backend.websites.index') }}" class="domain-setup__back">

                        <i class="fa-solid fa-arrow-left"></i>
                        Назад

                    </a>

                    <div class="domain-setup__footer-actions">

                        <button type="submit" class="domain-setup__next" id="create-website-button">

                            <i class="fa-brands fa-wordpress"></i>

                            Инсталирай WordPress

                            <i class="fa-solid fa-arrow-right"></i>

                        </button>

                    </div>

                </div>

            </footer>

        </div>

    </form>

    <!-- WordPress installation preloader -->
    <div id="website-preloader" class="website-preloader">

        <div class="website-preloader__content">

            <img src="/assets/img/bouncing-fox.gif" alt="Зареждане...">

            <h2>Инсталираме вашия WordPress уебсайт</h2>

            <p>
                Моля, изчакайте, докато подготвим вашия уебсайт,
                конфигурираме базата данни и инсталираме WordPress.
            </p>

            <span>
                Не затваряйте и не презареждайте страницата.
            </span>

        </div>

    </div>

    <script>
        $(document).ready(function() {
            createWordPressWebsite();
        });

        function createWordPressWebsite() {
            $('#create-website-form').on('submit', function() {
                $('#create-website-button').prop('disabled', true);
                $('#website-preloader').addClass('active');
                $('body').addClass('website-is-loading');
            });
        }
    </script>

</x-backend>
