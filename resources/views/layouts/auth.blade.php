<!DOCTYPE html>
<html lang="bg">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    @yield('SEO')

    <meta name="robots" content="noindex,nofollow">

    <link rel="shortcut icon" type="image/x-icon" href="/assets/img/favicon.png">

    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/animate.min.css">
    <link rel="stylesheet" href="/assets/css/magnific-popup.css">
    <link rel="stylesheet" href="/assets/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="/assets/css/default-icons.css">
    <link rel="stylesheet" href="/assets/css/main.css">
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

    <script src="/assets/js/vendor/jquery-3.6.0.min.js"></script>
    <script src="/assets/js/bootstrap.min.js"></script>
    <script src="/assets/js/wow.min.js"></script>
    <script src="/assets/js/aos.js"></script>
    <script src="/assets/js/main.js"></script>

</body>

</html>
