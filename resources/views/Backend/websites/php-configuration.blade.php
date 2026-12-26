<x-websites>

    @section('SEO')
        <title>PHP Configuration | HostFox</title>
        <meta name="robots" content="noindex, nofollow">
    @endsection

    <section class="php-configuration">

        <div class="container">

            {{-- BREADCRUMBS --}}
            <div class="website-dashboard__breadcrumbs">

                <a href="{{ route('dashboard') }}">
                    <i class="fa-solid fa-house"></i>
                </a>

                <i class="fa-solid fa-chevron-right"></i>

                <a href="{{ route('backend.websites.index') }}">
                    Уебсайтове
                </a>

                <i class="fa-solid fa-chevron-right"></i>

                <a href="{{ route('backend.websites.show', $website->domain_name) }}">
                    {{ $website->domain_name }}
                </a>

                <i class="fa-solid fa-chevron-right"></i>

                <span>PHP конфигурация</span>

            </div>

            {{-- PAGE HEADING --}}
            <div class="php-configuration__heading">

                <div>
                    <h1>PHP Configuration</h1>

                    <p>
                        Manage the PHP version of your hosting environment.
                    </p>
                </div>

                <div class="php-configuration__heading-icon">
                    <i class="fa-brands fa-php"></i>
                </div>

            </div>

            {{-- SUCCESS MESSAGE --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">

                    <i class="fa-solid fa-circle-check me-2"></i>

                    {{ session('success') }}

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

                </div>
            @endif

            {{-- ERROR MESSAGE --}}
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">

                    <i class="fa-solid fa-circle-exclamation me-2"></i>

                    {{ session('error') }}

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

                </div>
            @endif

            {{-- PHP OVERVIEW --}}
            <div class="row g-4 mb-4">

                <div class="col-lg-4 col-md-6">

                    <div class="php-overview-card">

                        <div class="php-overview-card__icon">
                            <i class="fa-brands fa-php"></i>
                        </div>

                        <span>Current PHP CLI version</span>

                        <h3>PHP {{ $currentVersion }}</h3>

                        <div class="php-version-status">
                            <span></span>
                            Active
                        </div>

                    </div>

                </div>

                <div class="col-lg-4 col-md-6">

                    <div class="php-overview-card">

                        <div class="php-overview-card__icon">
                            <i class="fa-solid fa-layer-group"></i>
                        </div>

                        <span>Supported PHP versions</span>

                        <h3>5</h3>

                        <p>PHP versions supported by HostFox</p>

                    </div>

                </div>

                <div class="col-lg-4 col-md-12">

                    <div class="php-overview-card">

                        <div class="php-overview-card__icon">
                            <i class="fa-solid fa-server"></i>
                        </div>

                        <span>Web server</span>

                        <h3>Apache</h3>

                        <p>Hosting environment</p>

                    </div>

                </div>

            </div>

            <div class="row g-4">

                {{-- PHP VERSION CONFIGURATION --}}
                <div class="col-lg-8">

                    <div class="php-settings-card">

                        <div class="php-settings-card__header">

                            <h4>
                                <i class="fa-solid fa-code me-2"></i>
                                PHP Version
                            </h4>

                            <p>
                                Select the PHP CLI version you would like to use
                                for your hosting environment.
                            </p>

                        </div>

                        <div class="php-settings-card__body">

                            <form method="POST"
                                action="{{ route('backend.websites.update-php-configuration', $userHosting) }}">

                                @csrf

                                <div class="mb-4">

                                    <label for="php_version" class="php-form-label">
                                        Select PHP version
                                    </label>

                                    <select name="php_version" id="php_version"
                                        class="php-version-select" required>

                                        <option value="8.6" @selected($currentVersion === '8.6')>
                                            PHP 8.6
                                        </option>

                                        <option value="8.5" @selected($currentVersion === '8.5')>
                                            PHP 8.5
                                        </option>

                                        <option value="8.4" @selected($currentVersion === '8.4')>
                                            PHP 8.4
                                        </option>

                                        <option value="8.3" @selected($currentVersion === '8.3')>
                                            PHP 8.3
                                        </option>

                                        <option value="8.2" @selected($currentVersion === '8.2')>
                                            PHP 8.2
                                        </option>

                                    </select>

                                    @error('php_version')
                                        <small class="text-danger">
                                            {{ $message }}
                                        </small>
                                    @enderror

                                    <small class="php-form-description">
                                        Select your preferred PHP version.
                                    </small>

                                </div>

                                <div class="php-configuration__notice">

                                    <i class="fa-solid fa-circle-info"></i>

                                    <div>

                                        <strong>Before changing your PHP version</strong>

                                        <p>
                                            Make sure your applications and installed
                                            dependencies are compatible with the selected
                                            PHP version. Changes apply to the entire
                                            hosting environment.
                                        </p>

                                    </div>

                                </div>

                                <button type="submit" class="php-save-button">
                                    <i class="fa-solid fa-floppy-disk me-2"></i>
                                    Apply PHP version
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

                {{-- SUPPORTED PHP VERSIONS --}}
                <div class="col-lg-4">

                    <div class="php-settings-card">

                        <div class="php-settings-card__header">

                            <h4>Supported versions</h4>

                            <p>PHP versions supported by HostFox.</p>

                        </div>

                        <div class="php-settings-card__body">

                            {{-- PHP 8.6 --}}
                            <div class="php-installed-version">

                                <div class="php-installed-version__icon">
                                    <i class="fa-brands fa-php"></i>
                                </div>

                                <div class="php-installed-version__info">
                                    <strong>PHP 8.6</strong>
                                    <small>Template dependent</small>
                                </div>

                                @if ($currentVersion === '8.6')
                                    <span class="php-installed-version__badge">
                                        Active CLI
                                    </span>
                                @endif

                            </div>

                            {{-- PHP 8.5 --}}
                            <div class="php-installed-version">

                                <div class="php-installed-version__icon">
                                    <i class="fa-brands fa-php"></i>
                                </div>

                                <div class="php-installed-version__info">
                                    <strong>PHP 8.5</strong>
                                    <small>Supported</small>
                                </div>

                                @if ($currentVersion === '8.5')
                                    <span class="php-installed-version__badge">
                                        Active CLI
                                    </span>
                                @endif

                            </div>

                            {{-- PHP 8.4 --}}
                            <div class="php-installed-version">

                                <div class="php-installed-version__icon">
                                    <i class="fa-brands fa-php"></i>
                                </div>

                                <div class="php-installed-version__info">
                                    <strong>PHP 8.4</strong>
                                    <small>Supported</small>
                                </div>

                                @if ($currentVersion === '8.4')
                                    <span class="php-installed-version__badge">
                                        Active CLI
                                    </span>
                                @endif

                            </div>

                            {{-- PHP 8.3 --}}
                            <div class="php-installed-version">

                                <div class="php-installed-version__icon">
                                    <i class="fa-brands fa-php"></i>
                                </div>

                                <div class="php-installed-version__info">
                                    <strong>PHP 8.3</strong>
                                    <small>Supported</small>
                                </div>

                                @if ($currentVersion === '8.3')
                                    <span class="php-installed-version__badge">
                                        Active CLI
                                    </span>
                                @endif

                            </div>

                            {{-- PHP 8.2 --}}
                            <div class="php-installed-version">

                                <div class="php-installed-version__icon">
                                    <i class="fa-brands fa-php"></i>
                                </div>

                                <div class="php-installed-version__info">
                                    <strong>PHP 8.2</strong>
                                    <small>Supported</small>
                                </div>

                                @if ($currentVersion === '8.2')
                                    <span class="php-installed-version__badge">
                                        Active CLI
                                    </span>
                                @endif

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

</x-websites>
