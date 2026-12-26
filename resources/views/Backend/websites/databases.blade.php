<x-websites>

    @section('SEO')
        <title>Управление на бази данни | HostFox</title>
        <meta name="robots" content="noindex, nofollow">
    @endsection

    <section class="website-dashboard">
        <div class="container">

            <!-- BREADCRUMBS -->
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

                <span>Бази данни</span>

            </div>

            <!-- PAGE HEADER -->
            <div class="website-dashboard__page-header">
                <div>
                    <span class="website-dashboard__subtitle">MySQL</span>

                    <h2>Управление на бази данни</h2>

                    <p>
                        Създавайте и управлявайте MySQL базите данни
                        на вашия уебсайт.
                    </p>
                </div>
            </div>

            <!-- SUCCESS MESSAGE -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i>

                    {{ session('success') }}

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- ERROR MESSAGE -->
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <i class="fa-solid fa-circle-exclamation me-2"></i>

                    {{ session('error') }}

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- VALIDATION ERRORS -->
            @if ($errors->any())
                <div class="alert alert-danger mb-4">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <!-- CREATE DATABASE -->
            <div class="website-dashboard-card">

                <div class="website-dashboard-card__header">
                    <h4>
                        <i class="fa-solid fa-circle-plus me-2"></i>
                        Създаване на нова база данни
                    </h4>
                </div>

                <div class="database-card__body">

                    <form action="{{ route('backend.databases.create', $website->domain_name) }}" method="POST"
                        class="database-operation-form" data-loading-title="Създаваме вашата база данни"
                        data-loading-description="Създаваме базата данни и проверяваме достъпа до MySQL сървъра.">

                        @csrf

                        <div class="database-form__grid">

                            <!-- DATABASE NAME -->
                            <div class="database-form__group">

                                <label for="database_name">
                                    Име на базата данни
                                </label>

                                <input type="text" id="database_name" name="database_name"
                                    value="{{ old('database_name') }}" placeholder="Например: my_database"
                                    autocomplete="off" maxlength="40" pattern="[a-zA-Z0-9_]+" required>

                                <small>
                                    Въведете името на новата MySQL база данни.
                                </small>

                            </div>

                            <!-- USERNAME -->
                            <div class="database-form__group">

                                <label for="database_username">
                                    Потребителско име
                                </label>

                                <input type="text" id="database_username" name="database_username"
                                    value="{{ old('database_username') }}" placeholder="Например: my_user"
                                    autocomplete="off" maxlength="16" pattern="[a-zA-Z0-9_]+" required>

                                <small>
                                    Потребителят ще получи достъп до базата данни.
                                </small>

                            </div>

                            <!-- PASSWORD -->
                            <div class="database-form__group database-form__group--full">

                                <label for="database_password">
                                    Парола
                                </label>

                                <input type="password" id="database_password" name="database_password"
                                    placeholder="Въведете сигурна парола" autocomplete="new-password" minlength="8"
                                    maxlength="128" required>

                                <small>
                                    Използвайте парола с поне 8 символа.
                                </small>

                            </div>

                        </div>

                        <div class="database-form__actions">
                            <button type="submit" class="tg-btn">
                                <i class="fa-solid fa-plus"></i>
                                Създай база данни
                            </button>
                        </div>

                    </form>

                </div>

            </div>

            <!-- EXISTING DATABASES -->
            <div class="website-dashboard-card database-list">

                <div class="website-dashboard-card__header">
                    <h4>
                        <i class="fa-solid fa-database me-2"></i>
                        Съществуващи бази данни
                    </h4>
                </div>

                <div class="database-list__table-wrapper">

                    <table class="database-list__table">

                        <thead>
                            <tr>
                                <th>База данни</th>
                                <th>Потребител</th>
                                <th>Създадена на</th>
                                <th>Действия</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($databases as $database)
                                <tr>

                                    <td>
                                        <div class="database-list__name">
                                            <i class="fa-solid fa-database"></i>
                                            {{ $database->database_name }}
                                        </div>
                                    </td>

                                    <td>
                                        {{ $database->database_username }}
                                    </td>

                                    <td>
                                        {{ $database->created_at->format('d.m.Y') }}
                                    </td>

                                    <td>

                                        <div class="database-list__actions">

                                            <!-- PHPMYADMIN -->
                                            <form
                                                action="{{ route('backend.databases.phpmyadmin', [$website->domain_name, $database->id]) }}"
                                                method="POST" target="_blank">

                                                @csrf

                                                <button type="submit"
                                                    class="website-outline-btn website-outline-btn--small">
                                                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                                    phpMyAdmin
                                                </button>

                                            </form>

                                            <!-- UPDATE PASSWORD -->
                                            <button type="button"
                                                class="website-outline-btn website-outline-btn--small"
                                                data-bs-toggle="modal"
                                                data-bs-target="#updateDatabaseModal{{ $database->id }}">

                                                <i class="fa-solid fa-key"></i>
                                                Парола

                                            </button>

                                            <!-- DELETE DATABASE -->
                                            <button type="button"
                                                class="website-outline-btn website-outline-btn--small database-list__delete"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteDatabaseModal{{ $database->id }}">

                                                <i class="fa-solid fa-trash"></i>
                                                Изтрий

                                            </button>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="text-center py-5">

                                        <i class="fa-solid fa-database fa-2x mb-3 text-muted"></i>

                                        <p class="mb-0">
                                            Все още няма създадени бази данни за този уебсайт.
                                        </p>

                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>
    </section>

    @foreach ($databases as $database)
        <!-- UPDATE PASSWORD MODAL -->
        <div class="modal fade database-modal" id="updateDatabaseModal{{ $database->id }}" tabindex="-1"
            aria-labelledby="updateDatabaseModalLabel{{ $database->id }}" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">

                <div class="modal-content">

                    <form action="{{ route('backend.databases.update', [$website->domain_name, $database->id]) }}"
                        method="POST" class="database-operation-form" data-loading-title="Променяме вашата парола"
                        data-loading-description="Обновяваме паролата на MySQL потребителя.">

                        @csrf
                        @method('PUT')

                        <div class="modal-header">

                            <h5 class="modal-title" id="updateDatabaseModalLabel{{ $database->id }}">
                                <i class="fa-solid fa-key me-2"></i>
                                Промяна на парола
                            </h5>

                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Затвори"></button>

                        </div>

                        <div class="modal-body">

                            <div class="database-modal__details">

                                <div class="database-modal__detail">
                                    <span>База данни</span>
                                    <strong>{{ $database->database_name }}</strong>
                                </div>

                                <div class="database-modal__detail">
                                    <span>MySQL потребител</span>
                                    <strong>{{ $database->database_username }}</strong>
                                </div>

                            </div>

                            <div class="database-form__group">

                                <label for="database_password_{{ $database->id }}">
                                    Променете паролата си
                                </label>

                                <input type="password" id="database_password_{{ $database->id }}"
                                    name="database_password" placeholder="Въведете нова парола"
                                    autocomplete="new-password" minlength="8" maxlength="128" required>

                                <small>
                                    Използвайте парола с поне 8 символа.
                                </small>

                            </div>

                            <div class="database-modal__warning">

                                <i class="fa-solid fa-circle-info"></i>

                                <p>
                                    След промяната трябва да обновите паролата
                                    в конфигурационния файл на вашия уебсайт.
                                </p>

                            </div>

                        </div>

                        <div class="modal-footer">

                            <button type="button" class="website-outline-btn" data-bs-dismiss="modal">
                                Отказ
                            </button>

                            <button type="submit" class="tg-btn">
                                <i class="fa-solid fa-floppy-disk me-2"></i>
                                Запази паролата
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

        <!-- DELETE DATABASE MODAL -->
        <div class="modal fade database-modal" id="deleteDatabaseModal{{ $database->id }}" tabindex="-1"
            aria-labelledby="deleteDatabaseModalLabel{{ $database->id }}" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">

                <div class="modal-content">

                    <form action="{{ route('backend.databases.delete', [$website->domain_name, $database->id]) }}"
                        method="POST" class="database-operation-form"
                        data-loading-title="Изтриваме вашата база данни"
                        data-loading-description="Премахваме базата данни и нейния MySQL потребител.">

                        @csrf
                        @method('DELETE')

                        <div class="modal-header">

                            <h5 class="modal-title" id="deleteDatabaseModalLabel{{ $database->id }}">
                                <i class="fa-solid fa-trash me-2"></i>
                                Изтриване на база данни
                            </h5>

                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Затвори"></button>

                        </div>

                        <div class="modal-body">

                            <p class="database-modal__description">
                                Сигурни ли сте, че искате да изтриете тази база данни?
                            </p>

                            <div class="database-modal__details">

                                <div class="database-modal__detail">
                                    <span>База данни</span>
                                    <strong>{{ $database->database_name }}</strong>
                                </div>

                                <div class="database-modal__detail">
                                    <span>MySQL потребител</span>
                                    <strong>{{ $database->database_username }}</strong>
                                </div>

                            </div>

                            <div class="database-modal__warning database-modal__warning--danger">

                                <i class="fa-solid fa-triangle-exclamation"></i>

                                <p>
                                    Всички таблици и данни ще бъдат изтрити
                                    безвъзвратно. Това действие не може да бъде отменено.
                                </p>

                            </div>

                        </div>

                        <div class="modal-footer">

                            <button type="button" class="website-outline-btn" data-bs-dismiss="modal">
                                Отказ
                            </button>

                            <button type="submit" class="database-modal__delete-btn">
                                <i class="fa-solid fa-trash me-2"></i>
                                Изтрий базата данни
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    @endforeach

    <!-- GLOBAL DATABASE LOADING MODAL -->
    <div class="modal database-loading-modal" id="databaseLoadingModal" tabindex="-1" data-bs-backdrop="static"
        data-bs-keyboard="false" aria-labelledby="databaseLoadingTitle" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-body">

                    <img src="{{ asset('assets/img/bouncing-fox.gif') }}" class="database-loading-modal__fox"
                        alt="HostFox">

                    <span class="database-loading-modal__eyebrow">
                        Работим по въпроса
                    </span>

                    <h4 id="databaseLoadingTitle">
                        Моля, изчакайте...
                    </h4>

                    <p id="databaseLoadingDescription">
                        Обработваме вашата заявка.
                    </p>

                    <div class="database-loading-modal__progress">
                        <span></span>
                    </div>

                    <small>
                        Това може да отнеме няколко секунди.
                        Моля, не затваряйте страницата.
                    </small>

                </div>

            </div>

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const loadingModalElement = document.getElementById('databaseLoadingModal');

            if (!loadingModalElement) {
                return;
            }

            const loadingModal = new bootstrap.Modal(loadingModalElement, {
                backdrop: 'static',
                keyboard: false
            });

            const loadingTitle = document.getElementById('databaseLoadingTitle');
            const loadingDescription = document.getElementById('databaseLoadingDescription');

            let isSubmitting = false;

            document.querySelectorAll('.database-operation-form').forEach(function(form) {

                form.addEventListener('submit', function(event) {

                    event.preventDefault();

                    if (isSubmitting) {
                        return;
                    }

                    isSubmitting = true;

                    loadingTitle.textContent = form.dataset.loadingTitle;
                    loadingDescription.textContent = form.dataset.loadingDescription;

                    form.querySelectorAll('button[type="submit"]').forEach(function(button) {
                        button.disabled = true;
                    });

                    const currentModal = form.closest('.modal');

                    const submitForm = function() {

                        loadingModalElement.addEventListener('shown.bs.modal', function() {
                            requestAnimationFrame(function() {
                                requestAnimationFrame(function() {
                                    HTMLFormElement.prototype.submit
                                        .call(form);
                                });
                            });
                        }, {
                            once: true
                        });

                        loadingModal.show();
                    };

                    if (currentModal) {

                        currentModal.addEventListener('hidden.bs.modal', submitForm, {
                            once: true
                        });

                        bootstrap.Modal.getOrCreateInstance(currentModal).hide();

                    } else {

                        submitForm();

                    }

                });

            });

        });
    </script>

</x-websites>
