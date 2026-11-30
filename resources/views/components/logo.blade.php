@props([
    'width' => 200,
    'mobileWidth' => 200,
])

<a href="/" class="a-logo">
    <img
        class="d-none d-md-block"
        width="{{ $width }}"
        src="{{ asset('/assets/img/logo/hostfox-purple.png') }}?v={{ time() }}"
        alt="Valente Logo"
    >

    <img
        class="d-block d-md-none"
        width="{{ $mobileWidth }}"
        src="{{ asset('/assets/img/logo/hostfox-purple.png') }}?v={{ time() }}"
        alt="Valente Logo"
    >
</a>
