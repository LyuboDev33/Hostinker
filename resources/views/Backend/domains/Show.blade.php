<x-backend>

    @section('SEO')
        <title>Управление на {{ $domain->domain_name }}</title>
        <meta name="robots" content="noindex,nofollow">
    @endsection

    <div class="domain-manage">
        <div class="domain-manage__container">

            <div class="domain-manage__heading">
                <div>
                    <span class="domain-manage__eyebrow">МОИТЕ ДОМЕЙНИ</span>
                    <h1>Управление на домейн</h1>
                    <p>Всичко необходимо за управлението на вашия домейн на едно място.</p>
                </div>
            </div>

            @if (!empty($transferMessage))
                <div class="alert {{ $domain->is_active ? 'alert-success' : 'alert-warning' }} mb-4" role="alert">

                    <i class="fa-solid {{ $domain->is_active ? 'fa-circle-check' : 'fa-circle-info' }} me-2"></i>

                    {{ $transferMessage }}

                </div>
            @endif

            <div class="domain-manage__grid">

                {{-- LEFT COLUMN --}}
                <div class="domain-manage__main">

                    <div class="domain-manage__card">

                        <div class="domain-manage__card-heading">
                            <h2>Нека {{ $domain->domain_name }} работи за вас</h2>
                            <p>Настройте вашия домейн и започнете да изграждате онлайн присъствието си.</p>
                        </div>

                        <div class="domain-manage__chips">
                            <span class="domain-manage__chip domain-manage__chip--active">
                                <i class="fa-solid fa-briefcase"></i>
                                За бизнеса
                            </span>

                            <span class="domain-manage__chip">
                                <i class="fa-regular fa-envelope"></i>
                                За имейл
                            </span>

                            <span class="domain-manage__chip">
                                <i class="fa-solid fa-shield-halved"></i>
                                Защита
                            </span>
                        </div>

                        <div class="domain-manage__feature-list">
                            <div class="domain-manage__feature">
                                <div class="domain-manage__feature-icon domain-manage__feature-icon--green">
                                    <i class="fa-regular fa-envelope"></i>
                                </div>

                                <div class="domain-manage__feature-content">
                                    <h3>Професионален имейл</h3>
                                    <p>Използвайте имейл адрес със собствения си домейн.</p>
                                </div>

                                <a href="#" class="domain-manage__outline-button">
                                    Настройки
                                </a>
                            </div>
                        </div>

                    </div>

                    {{-- SECURITY AND TRANSFER --}}
                    <div class="domain-manage__card" id="domain-security">

                        <div class="domain-manage__section-heading">
                            <div>
                                <h2>Сигурност и трансфер</h2>
                                <p>Управлявайте защитата на домейна и настройките за прехвърляне.</p>
                            </div>
                        </div>

                        {{-- EXTERNAL DOMAIN TRANSFER --}}
                        <form action="{{ route('backend.domain.get-auth-code', $domain->domain_name) }}" method="POST"
                            class="domain-manage__setting">

                            @csrf

                            <div class="domain-manage__setting-icon">
                                <i class="fa-solid fa-key"></i>
                            </div>

                            <div class="domain-manage__setting-content">
                                <h3>Код за трансфер (EPP)</h3>
                                <p>Необходим при прехвърляне на домейна към друг регистратор.</p>
                            </div>

                            <button type="submit" class="domain-manage__outline-button">
                                Покажи кода
                            </button>

                        </form>

                        {{-- INTERNAL HOSTFOX DOMAIN TRANSFER --}}
                        <div class="domain-manage__setting">

                            <div class="domain-manage__setting-icon">
                                <i class="fa-solid fa-right-left"></i>
                            </div>

                            <div class="domain-manage__setting-content">
                                <h3>Трансфер между HostFox акаунти</h3>
                                <p>Прехвърлете вашия домейн към друг потребител на HostFox без допълнителни такси.</p>
                            </div>

                            <button type="button" class="domain-manage__outline-button"
                                onclick="document.getElementById('hostfox-transfer-modal').showModal()">
                                Трансферирай към друг HostFox акаунт
                            </button>

                        </div>

                        @if (session('error'))
                            <div class="domain-manage__info">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                <p>{{ session('error') }}</p>
                            </div>
                        @endif

                        <div class="domain-manage__info">
                            <i class="fa-solid fa-circle-info"></i>
                            <p>
                                Новорегистрираните домейни може да имат 60-дневно ограничение за трансфер. Това не влияе
                                върху работата на уебсайта или имейл услугите.
                            </p>
                        </div>

                    </div>

                </div>

                {{-- RIGHT COLUMN --}}
                <aside class="domain-manage__sidebar">

                    {{-- DOMAIN OVERVIEW --}}
                    <div class="domain-manage__card">

                        <div class="domain-manage__domain-heading">
                            <h2>{{ $domain->domain_name }}</h2>

                            <span class="domain-manage__status">
                                <span></span>
                                Активен
                            </span>
                        </div>

                        <div class="domain-manage__expiration">

                            <div class="domain-manage__expiration-circle">
                                <div class="domain-manage__expiration-inner">
                                    <i class="fa-regular fa-calendar"></i>
                                </div>
                            </div>

                            <div class="domain-manage__expiration-info">
                                <span>Дата на изтичане</span>
                                <h3>{{ $domain->expires_at?->format('d.m.Y') ?? '—' }}</h3>
                                <a href="#">Подновяване</a>
                            </div>

                        </div>

                        {{-- <a href="#" class="domain-manage__full-button">
                            <i class="fa-solid fa-arrow-rotate-right"></i>
                            Поднови домейна
                        </a> --}}

                    </div>

                    {{-- DNS AND NAMESERVERS --}}
                    <div class="domain-manage__card">

                        <div class="domain-manage__sidebar-section">

                            <div class="domain-manage__sidebar-title">
                                <h3>DNS / Nameservers</h3>
                            </div>

                            <p class="domain-manage__muted">
                                Управлявайте DNS записите и сървърите на имена за вашия домейн.
                            </p>

                            <div class="domain-manage__detail">
                                <span>
                                    <i class="fa-solid fa-list-ul"></i>
                                    DNS записи
                                </span>

                                <a href="{{ route('backend.domain.dns-records', $domain->domain_name) }}">
                                    Управление на DNS записи
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>

                            <div class="domain-manage__detail">
                                <span>
                                    <i class="fa-solid fa-server"></i>
                                    Nameservers
                                </span>

                                <a href="{{ route('backend.domain.nameservers', $domain->domain_name) }}">
                                    Управление на Nameservers
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>

                        </div>


                    </div>

                </aside>

            </div>
        </div>
    </div>

    {{-- EPP AUTH CODE MODAL --}}
    @if (session('auth_code'))
        <div class="domain-auth-modal">

            <div class="domain-auth-modal__overlay"></div>

            <div class="domain-auth-modal__content">

                <div class="domain-auth-modal__icon">
                    <i class="fa-solid fa-key"></i>
                </div>

                <h2>Код за трансфер (EPP)</h2>

                <p class="domain-auth-modal__description">
                    Използвайте този код при прехвърляне на домейна към друг регистратор.
                </p>

                <div class="domain-auth-modal__code">
                    <span>{{ session('auth_code') }}</span>
                </div>

                <p class="domain-auth-modal__warning">
                    <i class="fa-solid fa-shield-halved"></i>
                    Не споделяйте този код с неоторизирани лица.
                </p>

                <a href="{{ route('backend.domain.manage', $domain->domain_name) }}" class="domain-auth-modal__close">
                    Затвори
                </a>

            </div>

        </div>
    @endif

    {{-- INTERNAL HOSTFOX TRANSFER MODAL --}}
    <dialog id="hostfox-transfer-modal" class="domain-transfer-modal" aria-labelledby="hostfox-transfer-title">

        <div class="domain-auth-modal__content">

            <div class="domain-auth-modal__icon">
                <i class="fa-solid fa-right-left"></i>
            </div>

            <h2 id="hostfox-transfer-title">Трансфер към друг HostFox акаунт</h2>

            <p class="domain-auth-modal__description">
                Въведете имейл адреса на HostFox акаунта, към който желаете да прехвърлите вашия домейн.
            </p>

            <div class="domain-transfer-modal__domain">
                <i class="fa-solid fa-globe"></i>
                <strong>{{ $domain->domain_name }}</strong>
            </div>

            <form action="{{ route('backend.domain-transfers.initiate') }}" method="POST"
                class="domain-transfer-modal__form" id="internal-transfer-form"
                data-find-user-url="{{ route('backend.domain-transfers.find-user') }}">

                @csrf

                <input type="hidden" name="domain_id" value="{{ $domain->id }}">
                <input type="hidden" name="recipient_id" id="recipient_id">

                <div class="domain-transfer-modal__field" id="recipient-email-field">

                    <label for="recipient_email">Имейл адрес на получателя</label>

                    <input type="email" name="recipient_email" id="recipient_email"
                        placeholder="example@email.com" autocomplete="email">

                </div>

                <div class="domain-transfer-modal__confirmation" id="recipient-confirmation" hidden>

                    <div class="domain-transfer-modal__recipient-icon">
                        <i class="fa-solid fa-user-check"></i>
                    </div>

                    <h3>Намерихме потребителя!</h3>

                    <div class="domain-transfer-modal__recipient-details">
                        <strong id="recipient-name"></strong>
                        <span id="recipient-email-display"></span>
                    </div>

                    <p>
                        Потвърждавате ли, че искате да прехвърлите домейна
                        <strong id="transfer-domain-name"></strong>
                        към този HostFox акаунт?
                    </p>

                </div>

                <span id="recipient-email-feedback" class="domain-transfer-modal__feedback alert"
                    aria-live="polite"></span>

                <p class="domain-auth-modal__warning" id="internal-transfer-warning">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    Домейнът ще остане във вашия акаунт, докато получателят не потвърди трансфера.
                </p>

                <div class="domain-transfer-modal__actions">

                    <button type="submit" class="domain-manage__full-button" id="find-recipient-button">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        Намери потребител
                    </button>

                    <button type="button" class="domain-manage__full-button" id="internal-transfer-submit" hidden>
                        <i class="fa-solid fa-right-left"></i>
                        Потвърди трансфера
                    </button>

                    <button type="button" class="domain-auth-modal__close" id="change-recipient-button" hidden>
                        Промени получателя
                    </button>

                    <button type="button" class="domain-auth-modal__close" id="close-transfer-modal"
                        onclick="document.getElementById('hostfox-transfer-modal').close()">
                        Отказ
                    </button>

                </div>

            </form>

        </div>

    </dialog>


    <script>
        $(document).ready(function() {
            findTransferRecipient();
            confirmInternalTransfer();
            changeTransferRecipient();
            resetInternalTransferModal();
        });


        /** Find the transfer recipient */
        function findTransferRecipient() {

            const form = $('#internal-transfer-form');

            if (!form.length) return;

            const feedback = $('#recipient-email-feedback');

            form.on('submit', function(e) {

                e.preventDefault();

                const email = $('#recipient_email');
                const button = $('#find-recipient-button');

                if (button.prop('hidden') || button.prop('disabled')) return;

                feedback.removeClass('is-success alert-danger').text('');

                if (!email.val().trim() || !email[0].checkValidity()) {
                    feedback.addClass('alert-warning').text('Моля, въведете валиден имейл адрес.');
                    return;
                }

                $.ajax({
                    url: form.data('find-user-url'),
                    type: 'POST',
                    data: form.serialize(),
                    dataType: 'json',

                    beforeSend: function() {
                        email.prop('readonly', true);
                        button.prop('disabled', true).html(
                            '<i class="fa-solid fa-spinner fa-spin"></i> Търсене...');
                    },

                    success: function(response) {
                        $('#recipient_id').val(response.recipient.id);
                        $('#recipient_email').val(response.recipient.email);
                        $('#recipient-name').text(response.recipient.name);
                        $('#recipient-email-display').text(response.recipient.email);
                        $('#transfer-domain-name').text(response.domain_name);

                        $('#recipient-email-field, #find-recipient-button').prop('hidden', true);
                        $('#recipient-confirmation, #internal-transfer-submit, #change-recipient-button')
                            .prop('hidden', false);
                    },

                    error: function(xhr) {
                        email.prop('readonly', false);
                        feedback.addClass('alert-danger').text(xhr.responseJSON?.message ||
                            'Възникна грешка при търсенето.');
                    },

                    complete: function() {
                        button.prop('disabled', false).html(
                            '<i class="fa-solid fa-magnifying-glass"></i> Намери потребител');
                    }
                });

            });
        }


        /** Confirm and initiate the internal transfer */
        function confirmInternalTransfer() {

            const form = $('#internal-transfer-form');

            if (!form.length) return;

            const feedback = $('#recipient-email-feedback');

            $('#internal-transfer-submit').on('click', function() {

                const button = $(this);

                if (button.prop('disabled')) return;

                feedback.removeClass('is-success alert-info').text('');

                $.ajax({
                    url: form.attr('action'),
                    type: 'POST',
                    data: form.serialize(),
                    dataType: 'json',

                    beforeSend: function() {
                        button.prop('disabled', true).html(
                            '<i class="fa-solid fa-spinner fa-spin"></i> Обработваме трансфера...');
                        $('#change-recipient-button, #close-transfer-modal').prop('disabled', true);
                    },

                    success: function(response) {
                        feedback.addClass('alert-success').text(response.message);

                        $('#recipient-confirmation, #internal-transfer-submit, #change-recipient-button, #internal-transfer-warning')
                            .prop('hidden', true);

                        $('#close-transfer-modal').text('Затвори');
                    },

                    error: function(xhr) {
                        feedback.addClass('alert-danger').text(xhr.responseJSON?.message ||
                            'Възникна грешка при трансфера.');
                    },

                    complete: function() {
                        button.prop('disabled', false).html(
                            '<i class="fa-solid fa-right-left"></i> Потвърди трансфера');
                        $('#change-recipient-button, #close-transfer-modal').prop('disabled', false);
                    }
                });

            });
        }


        /** Change the selected recipient */
        function changeTransferRecipient() {

            $('#change-recipient-button').on('click', function() {

                $('#recipient_id').val('');
                $('#recipient_email').prop('readonly', false);

                $('#recipient-email-feedback').removeClass('is-success is-error').text('');

                $('#recipient-confirmation, #internal-transfer-submit, #change-recipient-button').prop('hidden',
                    true);
                $('#recipient-email-field, #find-recipient-button').prop('hidden', false);

                $('#recipient_email').trigger('focus');

            });
        }


        /** Reset the internal transfer modal when closed */
        function resetInternalTransferModal() {

            const form = $('#internal-transfer-form');

            if (!form.length) return;

            $('#hostfox-transfer-modal').on('close', function() {

                form[0].reset();

                $('#recipient_id').val('');
                $('#recipient_email').prop('readonly', false);

                $('#recipient-email-feedback').removeClass('is-success is-error').text('');

                $('#recipient-confirmation, #internal-transfer-submit, #change-recipient-button').prop('hidden',
                    true);
                $('#recipient-email-field, #find-recipient-button, #internal-transfer-warning').prop('hidden',
                    false);

                $('#close-transfer-modal').text('Отказ');

            });
        }
    </script>

</x-backend>
