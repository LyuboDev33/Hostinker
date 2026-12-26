<!DOCTYPE html>
<html lang="bg">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    @yield('SEO')

    <meta name="robots" content="noindex,nofollow">

     <link rel="shortcut icon" type="image/webp"
        href="/assets/img/favicon-fox.webp?v={{ filemtime(public_path('assets/img/favicon-fox.webp')) }}">


    <link rel="stylesheet"
        href="{{ asset('assets/css/bootstrap.min.css') }}?v={{ filemtime(public_path('assets/css/bootstrap.min.css')) }}">
    <link rel="stylesheet"
        href="{{ asset('assets/css/animate.min.css') }}?v={{ filemtime(public_path('assets/css/animate.min.css')) }}">
    <link rel="stylesheet"
        href="{{ asset('assets/css/magnific-popup.css') }}?v={{ filemtime(public_path('assets/css/magnific-popup.css')) }}">
    <link rel="stylesheet"
        href="{{ asset('assets/css/fontawesome-all.min.css') }}?v={{ filemtime(public_path('assets/css/fontawesome-all.min.css')) }}">
    <link rel="stylesheet"
        href="{{ asset('assets/css/default-icons.css') }}?v={{ filemtime(public_path('assets/css/default-icons.css')) }}">
    <link rel="stylesheet"
        href="{{ asset('assets/css/main.css') }}?v={{ filemtime(public_path('assets/css/main.css')) }}">
    <link rel="stylesheet"
        href="{{ asset('assets/css/auth.css') }}?v={{ filemtime(public_path('assets/css/auth.css')) }}">

    <script src="https://www.google.com/recaptcha/api.js?render={{ env('RECAPTCHA_SITE_KEY') }}"></script>

    <script>
        function onSubmit(token) {
            document.getElementById("demo-form").submit();
        }
    </script>

</head>

<body>

    <section class="login__area">
        <div class="container-fluid p-0">
            <div class="row gx-0">

                <div class="col-md-6">
                    <div class="login__form-inner">

                        <div class="shape">
                            <img src="{{ asset('assets/img/images/login.svg') }}" alt="">
                        </div>

                        <div class="login__form-wrap">

                            <x-logo width="300" />

                            {{ $slot }}

                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    {{ $image }}
                </div>

            </div>
        </div>
    </section>

    <script
        src="{{ asset('assets/js/vendor/jquery-3.6.0.min.js') }}?v={{ filemtime(public_path('assets/js/vendor/jquery-3.6.0.min.js')) }}">
    </script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}?v={{ filemtime(public_path('assets/js/bootstrap.min.js')) }}">
    </script>
    <script src="{{ asset('assets/js/wow.min.js') }}?v={{ filemtime(public_path('assets/js/wow.min.js')) }}"></script>
    <script src="{{ asset('assets/js/aos.js') }}?v={{ filemtime(public_path('assets/js/aos.js')) }}"></script>
    <script src="{{ asset('assets/js/main.js') }}?v={{ filemtime(public_path('assets/js/main.js')) }}"></script>


    <script>
        $(document).ready(function() {
            initializeRecaptcha();
        });

        function initializeRecaptcha() {

            $('.recaptcha-form').on('submit', function(e) {

                e.preventDefault();

                const form = this;
                const action = $(form).data('recaptcha-action');
                const siteKey = @json(env('RECAPTCHA_SITE_KEY'));


                if ($(form).data('recaptcha-pending')) {
                    return;
                }

                $(form).data('recaptcha-pending', true);

                grecaptcha.ready(function() {

                    grecaptcha.execute(siteKey, {
                        action: action
                    }).then(function(token) {

                        $(form)
                            .find('[name="g-recaptcha-response"]')
                            .val(token);

                        HTMLFormElement.prototype.submit.call(form);

                    }).catch(function() {

                        $(form).data('recaptcha-pending', false);

                        alert('Възникна грешка при проверката за сигурност.');

                    });

                });

            });

        }
    </script>


</body>

</html>
