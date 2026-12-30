<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @yield('SEO')

    <link rel="shortcut icon" type="image/webp"
        href="/assets/img/favicon-fox.webp?v={{ filemtime(public_path('assets/img/favicon-fox.webp')) }}">

    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets/css/bootstrap.min.css') }}?v={{ filemtime(public_path('assets/css/bootstrap.min.css')) }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css"
        integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg=="
        crossorigin="anonymous" referrerpolicy="no-referrer">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.1/dist/fancybox/fancybox.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css">

    <link rel="stylesheet" href="https://unpkg.com/lenis@1.3.23/dist/lenis.css">


    {{-- CSS --}}
    <link rel="stylesheet"
        href="{{ asset('assets/css/dashboard.css') }}?v={{ filemtime(public_path('assets/css/dashboard.css')) }}">

    <link rel="stylesheet"
        href="{{ asset('assets/css/main.css') }}?v={{ filemtime(public_path('assets/css/main.css')) }}">

    <link rel="stylesheet"
        href="{{ asset('assets/css/custom.css') }}?v={{ filemtime(public_path('assets/css/custom.css')) }}">

    <link rel="stylesheet"
        href="{{ asset('assets/css/backend/websites.css') }}?v={{ filemtime(public_path('assets/css/backend/websites.css')) }}">


    {{-- JavaScript --}}
    <script
        src="{{ asset('assets/js/vendor/jquery-3.6.0.min.js') }}?v={{ filemtime(public_path('assets/js/vendor/jquery-3.6.0.min.js')) }}">
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous">
    </script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.css">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>

    <script src="https://unpkg.com/lenis@1.3.23/dist/lenis.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.1/dist/fancybox/fancybox.umd.js"></script>



</head>

<body>

    <div class="dashboard-shell">

        {{-- MAIN BACKEND SIDEBAR --}}
        @include('layouts.partials.backend.sidebar')


        <div class="dashboard-main">

            {{-- BACKEND HEADER --}}
            @include('layouts.partials.backend.header')


            {{-- WEBSITE MANAGEMENT --}}
            <div class="website-management-shell">

                {{-- SECONDARY WEBSITE SIDEBAR --}}
                @include('layouts.partials.backend.website-sidebar')


                {{-- PAGE CONTENT --}}
                <main id="content" class="dashboard-content shadow">

                    {{ $slot }}

                </main>

            </div>

        </div>

    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            initializeFancybox();
            initDashboardDropdown();
            initSidebarToggle();
            initDashboardDropdowns();
        });


        function initializeFancybox() {

            if (typeof Fancybox === 'undefined') {
                return;
            }

            const fancyboxElements = document.querySelectorAll('[data-fancybox]');

            if (!fancyboxElements.length) {
                return;
            }

            Fancybox.bind('[data-fancybox]', {});
        }


        function initDashboardDropdown() {

            const submenuTriggers = document.querySelectorAll('[data-sidebar-submenu]');

            submenuTriggers.forEach((trigger) => {

                trigger.addEventListener('click', function() {

                    const menuItem = this.closest('.dashboard-sidebar__item-has-children');

                    if (menuItem) {
                        menuItem.classList.toggle('is-open');
                    }

                });

            });

        }


        function initSidebarToggle() {

            document.addEventListener('click', function(e) {

                if (e.target.closest('[data-sidebar-toggle]')) {
                    document.body.classList.toggle('sidebar-open');
                }

                if (
                    e.target.closest('[data-sidebar-close]') ||
                    (
                        document.body.classList.contains('sidebar-open') &&
                        !e.target.closest('.dashboard-sidebar') &&
                        !e.target.closest('[data-sidebar-toggle]')
                    )
                ) {
                    document.body.classList.remove('sidebar-open');
                }

            });

        }


        function initDashboardDropdowns() {

            const dropdowns = document.querySelectorAll('.dashboard-dropdown');

            dropdowns.forEach((dropdown) => {

                const toggle = dropdown.querySelector('[data-dropdown-toggle]');

                if (!toggle) {
                    return;
                }

                toggle.addEventListener('click', function() {
                    dropdown.classList.toggle('is-open');
                });

            });

        }


    </script>

    <script src="https://cdn.jsdelivr.net/npm/monaco-editor@0.55.1/min/vs/loader.js"></script>


    {{-- FOLDER OPEN / CLOSE --}}
    <script
        src="{{ asset('assets/js/dashboard/files.js') }}?v={{ filemtime(public_path('assets/js/dashboard/files.js')) }}">
    </script>

     <script
        src="{{ asset('assets/js/dashboard/folder.js') }}?v={{ filemtime(public_path('assets/js/dashboard/folder.js')) }}">
    </script>



</body>

</html>
