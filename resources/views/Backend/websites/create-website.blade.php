<x-backend>

    @section('SEO')
        <title>Създайте уебсайт</title>
    @endsection

    <form id="create-website-form" action="{{ route('backend.websites.connect-empty-website', $userHosting->id) }}"
        method="POST">

        @csrf

        <div class="domain-setup">

            <div class="domain-setup__main">

                <div class="domain-setup__container">

                    <div class="domain-setup__heading">
                        <span class="domain-setup__step">СТЪПКА 1 ОТ 3</span>

                        <h1>Изберете домейн, който да свържете с вашия уебсайт</h1>
                    </div>

                    @if (session('errorConfig'))
                        <div class="alert alert-danger" role="alert">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            {{ session('errorConfig') }}
                        </div>
                    @endif

                    <div id="website-error" class="domain-setup__error" style="display: none;"></div>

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
                                    <option value="" selected disabled>
                                        Изберете домейн
                                    </option>

                                    @foreach ($availableDomains as $domain)
                                        <option value="{{ $domain->id }}">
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
                                        <i class="fa-regular fa-image"></i>
                                    </div>

                                </div>

                                <div class="domain-setup__preview-text">
                                    <span></span>
                                    <span></span>
                                </div>

                                <div class="domain-setup__preview-cards">
                                    <div></div>
                                    <div></div>
                                    <div></div>
                                </div>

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
                            Напред
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>

                    </div>

                </div>

            </footer>

        </div>

    </form>

    <!-- Website creation preloader -->
    <div id="website-preloader" class="website-preloader">

        <div class="website-preloader__content">

            <img src="/assets/img/bouncing-fox.gif" alt="Зареждане...">

            <h2>Подготвяме вашия уебсайт</h2>

            <p>Моля, изчакайте, докато конфигурираме вашия уебсайт.</p>

            <span>Не затваряйте и не презареждайте страницата.</span>

        </div>

    </div>

    <script>
        $(document).ready(function() {
            createEmptyWebsite();
        });

        function createEmptyWebsite() {
            $('#create-website-form').on('submit', function() {
                $('#create-website-button').prop('disabled', true);
                $('#website-preloader').addClass('active');
                $('body').addClass('website-is-loading');
            });
        }
    </script>

</x-backend>
