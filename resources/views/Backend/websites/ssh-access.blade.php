<x-websites>

    @section('SEO')
        <title>SSH достъп | HostFox</title>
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

                <span>SSH достъп</span>

            </div>

            {{-- PAGE HEADING --}}
            <div class="php-configuration__heading">

                <div>

                    <h1>SSH достъп</h1>

                    <p>
                        Управлявайте вашата хостинг среда чрез защитена SSH връзка.
                    </p>

                </div>

                <div class="php-configuration__heading-icon">
                    <i class="fa-solid fa-terminal"></i>
                </div>

            </div>

            {{-- SUCCESS MESSAGE --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4">

                    <i class="fa-solid fa-circle-check me-2"></i>

                    {{ session('success') }}

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

                </div>
            @endif

            {{-- ERROR MESSAGE --}}
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4">

                    <i class="fa-solid fa-circle-exclamation me-2"></i>

                    {{ session('error') }}

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

                </div>
            @endif

            {{-- VALIDATION ERRORS --}}
            @if ($errors->any())

                <div class="alert alert-danger mb-4">

                    <strong>Възникнаха следните грешки:</strong>

                    <ul class="mb-0 mt-2">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            @endif

            {{-- SSH ACCESS NOT ENABLED --}}
            @if (is_null($userHosting->ssh_port))
                <div class="row g-4">

                    <div class="col-lg-8">

                        <div class="php-settings-card">

                            <div class="php-settings-card__header">

                                <h4>
                                    <i class="fa-solid fa-terminal me-2"></i>
                                    Активиране на SSH достъп
                                </h4>

                                <p>
                                    SSH достъпът все още не е конфигуриран
                                    за вашия хостинг акаунт.
                                </p>

                            </div>

                            <div class="php-settings-card__body">

                                <div class="php-configuration__notice mb-4">

                                    <i class="fa-solid fa-circle-info"></i>

                                    <div>

                                        <strong>Какво представлява SSH?</strong>

                                        <p>
                                            SSH ви позволява да управлявате файловете
                                            на вашите уебсайтове, да изпълнявате
                                            команди и да използвате инструменти
                                            като Composer, Git и Laravel Artisan.
                                        </p>

                                    </div>

                                </div>

                                {{-- FORM 1: ENABLE SSH ACCESS --}}
                                <form method="POST" id="enableSshForm"
                                    action="{{ route('backend.websites.enable-ssh', $userHosting) }}">

                                    @csrf

                                    <button type="submit" id="enableSshButton" class="php-save-button">

                                        <i class="fa-solid fa-terminal me-2"></i>

                                        Генерирай SSH достъп

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                    <div class="col-lg-4">

                        <div class="php-settings-card">

                            <div class="php-settings-card__header">

                                <h4>Статус на SSH достъпа</h4>

                            </div>

                            <div class="php-settings-card__body">

                                <div class="alert alert-warning mb-3">

                                    <i class="fa-solid fa-circle-exclamation me-2"></i>

                                    Не е активиран

                                </div>

                                <p class="mb-0">
                                    След активиране ще получите необходимите
                                    данни за свързване към вашата хостинг среда.
                                </p>

                            </div>

                        </div>

                    </div>

                </div>
            @else
                {{-- SSH CONNECTION OVERVIEW --}}
                <div class="row g-4 mb-4">

                    <div class="col-lg-4 col-md-6">

                        <div class="php-overview-card">

                            <div class="php-overview-card__icon">
                                <i class="fa-solid fa-server"></i>
                            </div>

                            <span>SSH хост</span>

                            <h3>{{ $userHosting->vps->host }}</h3>

                        </div>

                    </div>

                    <div class="col-lg-4 col-md-6">

                        <div class="php-overview-card">

                            <div class="php-overview-card__icon">
                                <i class="fa-solid fa-network-wired"></i>
                            </div>

                            <span>SSH порт</span>

                            <h3>{{ $userHosting->ssh_port }}</h3>

                        </div>

                    </div>

                    <div class="col-lg-4 col-md-12">

                        <div class="php-overview-card">

                            <div class="php-overview-card__icon">
                                <i class="fa-solid fa-user"></i>
                            </div>

                            <span>Потребителско име</span>

                            <h3>{{ $sshUsername }}</h3>

                            <div class="php-version-status">

                                <span></span>

                                Конфигуриран

                            </div>

                        </div>

                    </div>

                </div>

                <div class="row g-4">

                    {{-- CONNECTION INSTRUCTIONS --}}
                    <div class="col-lg-7">

                        <div class="php-settings-card">

                            <div class="php-settings-card__header">

                                <h4>

                                    <i class="fa-solid fa-terminal me-2"></i>

                                    Свързване чрез SSH

                                </h4>

                                <p>
                                    Използвайте следната команда във вашия терминал.
                                </p>

                            </div>

                            <div class="php-settings-card__body">

                                <label class="php-form-label">
                                    SSH команда
                                </label>

                                <div class="input-group mb-4">

                                    <input type="text" id="sshCommand" class="form-control font-monospace"
                                        value="{{ 'ssh -p ' . $userHosting->ssh_port . ' ' . $sshUsername . '@' . $userHosting->vps->host }}"
                                        onclick="this.select()" readonly>

                                    <button type="button" id="copySshCommand" class="btn btn-outline-secondary">

                                        <i class="fa-solid fa-copy me-1"></i>

                                        Копирай

                                    </button>

                                </div>

                                <div class="php-configuration__notice">

                                    <i class="fa-solid fa-circle-info"></i>

                                    <div>

                                        <strong>Инструкции за свързване</strong>

                                        <ol class="mb-0 mt-2">

                                            <li class="mb-2">
                                                Задайте вашата SSH парола.
                                            </li>

                                            <li class="mb-2">
                                                Отворете терминала на вашия компютър.
                                            </li>

                                            <li class="mb-2">
                                                Копирайте и изпълнете SSH командата.
                                            </li>

                                            <li>
                                                Въведете вашата SSH парола.
                                            </li>

                                        </ol>

                                    </div>

                                </div>

                                <div class="mt-4">

                                    <label class="php-form-label">
                                        Директория на вашите уебсайтове
                                    </label>

                                    <div class="bg-light border rounded p-3 font-monospace">

                                        cd /home/domains

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- SSH PASSWORD SETTINGS --}}
                    <div class="col-lg-5">

                        <div class="php-settings-card">

                            <div class="php-settings-card__header">

                                <h4>

                                    <i class="fa-solid fa-lock me-2"></i>

                                    SSH парола

                                </h4>

                                <p>
                                    Задайте или променете паролата
                                    за вашия SSH достъп.
                                </p>

                            </div>

                            <div class="php-settings-card__body">

                                {{-- FORM 2: UPDATE SSH PASSWORD --}}
                                <form method="POST"
                                    action="{{ route('backend.websites.update-ssh-password', $userHosting) }}">

                                    @csrf

                                    <div class="mb-3">

                                        <label for="ssh_password" class="php-form-label">

                                            Нова парола

                                        </label>

                                        <input type="password" name="password" id="ssh_password" class="form-control"
                                            placeholder="Въведете нова парола" autocomplete="new-password"
                                            minlength="8" required>

                                        @error('password')
                                            <small class="text-danger">
                                                {{ $message }}
                                            </small>
                                        @enderror

                                        <small class="php-form-description">
                                            Минимум 8 символа.
                                        </small>

                                    </div>

                                    <div class="mb-4">

                                        <label for="ssh_password_confirmation" class="php-form-label">

                                            Потвърдете паролата

                                        </label>

                                        <input type="password" name="password_confirmation"
                                            id="ssh_password_confirmation" class="form-control"
                                            placeholder="Повторете паролата" autocomplete="new-password"
                                            minlength="8" required>

                                    </div>

                                    <button type="submit" class="php-save-button">

                                        <i class="fa-solid fa-floppy-disk me-2"></i>

                                        Запази паролата

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>
            @endif

        </div>

    </section>

    {{-- SSH CONFIGURATION LOADING MODAL --}}
    <div class="modal fade" id="sshLoadingModal" tabindex="-1" aria-labelledby="sshLoadingModalTitle"
        aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content border-0 shadow">

                <div class="modal-body text-center p-5">

                    <div class="spinner-border text-primary mb-4" style="width: 55px; height: 55px;" role="status">

                        <span class="visually-hidden">
                            Зареждане...
                        </span>

                    </div>

                    <h4 id="sshLoadingModalTitle" class="mb-3">

                        Конфигуриране на SSH достъп

                    </h4>

                    <p class="text-muted mb-3">

                        Моля, изчакайте, докато конфигурираме
                        вашата SSH връзка.

                    </p>

                    <small class="text-muted">

                        Не затваряйте и не презареждайте страницата.

                    </small>

                </div>

            </div>

        </div>

    </div>

    <script>
        $(document).ready(function() {

            $('#enableSshForm').on('submit', function(event) {

                event.preventDefault();

                const form = this;

                const modalElement = document.getElementById('sshLoadingModal');

                const modal = new bootstrap.Modal(modalElement);

                $('#enableSshButton').prop('disabled', true);

                modalElement.addEventListener('shown.bs.modal', function() {

                    form.submit();

                }, {
                    once: true
                });

                modal.show();

            });

            $('#copySshCommand').on('click', async function() {

                const button = $(this);

                try {

                    await navigator.clipboard.writeText(
                        $('#sshCommand').val()
                    );

                    button.html('<i class="fa-solid fa-check text-success"></i>');

                    setTimeout(function() {

                        button.html('<i class="fa-solid fa-copy"></i>');

                    }, 2000);

                } catch (error) {

                    $('#sshCommand').trigger('select');

                }

            });

        });
    </script>

</x-websites>
