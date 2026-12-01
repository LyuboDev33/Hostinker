@props([
    'width' => 200,
    'mobileWidth' => 200,
])

<a href="/" class="a-logo">
    <img
        class="d-none d-md-block"
        width="{{ $width }}"
        src="{{ asset('/assets/img/logo/hostfox-purple.png') }}?v={{ filemtime(public_path('assets/img/logo/hostfox-purple.png')) }}"
        alt="Valente Logo"
    >

    <img
        class="d-block d-md-none"
        width="{{ $mobileWidth }}"
        src="{{ asset('/assets/img/logo/hostfox-purple.png') }}?v={{ filemtime(public_path('assets/img/logo/hostfox-purple.png')) }}"
        alt="Valente Logo"
    >
</a>
