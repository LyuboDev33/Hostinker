<x-backend>

    @section('SEO')
        <title>Трансфер на домейн | HostFox</title>
        <meta name="description" content="Прехвърлете домейна си към вашия хостинг акаунт.">
        <meta name="robots" content="noindex, nofollow">
    @endsection

    <section class="backend-domain-transfer">

        <div class="container">

            <div class="backend-domain-transfer__breadcrumb">

                <a href="{{ route('dashboard') }}" aria-label="Начало">
                    <i class="fa-solid fa-house"></i>
                </a>

                <i class="fa-solid fa-chevron-right"></i>

                <a href="{{ route('backend.domain.index') }}">
                    Моите домейни
                </a>

                <i class="fa-solid fa-chevron-right"></i>

                <span>Трансфер на домейн</span>

            </div>

            @if (session('transferError'))
                <div class="domain-transfer-alert domain-transfer-alert--error">

                    <i class="fa-solid fa-circle-exclamation"></i>

                    <span>{{ session('transferError') }}</span>

                </div>
            @endif

            @if (session('success'))
                <div class="domain-transfer-alert domain-transfer-alert--success">

                    <i class="fa-solid fa-circle-check"></i>

                    <span>{{ session('success') }}</span>

                </div>
            @endif

            <div class="backend-domain-transfer__card">

                <div class="backend-domain-transfer__content">

                    <i class="fa-solid fa-earth-americas"></i>

                    <h2>Трансферирайте домейна си при нас</h2>

                    <form method="POST" action="{{ route('backend.domain.transfer.check-pricing') }}"
                        class="backend-domain-transfer__form js-domain-transfer-pricing">

                        @csrf

                        <div class="backend-domain-transfer__form-row">

                            <div class="backend-domain-transfer__input-wrapper">

                                <input type="text" name="domainName" id="domain"
                                    class="backend-domain-transfer__input"
                                    placeholder="Например: mydomain.com" maxlength="253"
                                    value="{{ old('domainName', session('domainTransfer.domain_name')) }}" autocomplete="off"
                                    autocapitalize="none" spellcheck="false" aria-label="Домейн за трансфер"
                                    @error('domainName') aria-invalid="true" aria-describedby="domain-error" @enderror
                                    required>

                                @error('domainName')
                                    <span class="backend-domain-transfer__error" id="domain-error">
                                        {{ $message }}
                                    </span>
                                @enderror

                            </div>

                            <button type="submit" class="tg-btn tg-btn-two backend-domain-transfer__submit">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                Провери цена
                            </button>

                        </div>

                    </form>

                    <div class="backend-domain-transfer__pricing">

                        <p>
                            <strong>Проверете цената за трансфер.</strong>
                            Ще видите сумата преди да преминете към плащане.
                        </p>

                    </div>

                </div>

            </div>

            @if (session('domainTransfer'))
                <form action="{{ route('backend.domain.transfer.payment') }}" method="POST"
                    class="domain-result domain-result--success mt-4 js-domain-transfer-payment">

                    @csrf

                    <input type="hidden" name="domain_name" value="{{ session('domainTransfer.domain_name') }}">

                    <div class="domain-result__content">

                        <div class="domain-result__header">

                            <span class="domain-result__status">

                                <i class="fa-solid fa-circle-check"></i>

                                Цена за трансфер

                            </span>

                            <h3 class="domain-result__domain">
                                {{ session('domainTransfer.domain_name') }}
                            </h3>

                            <button type="submit" class="tg-btn tg-btn-two mt-3">

                                <i class="fa-solid fa-credit-card"></i>

                                Заплати трансфера

                            </button>

                        </div>

                        <div class="domain-result__prices">

                            <div class="domain-result__price">

                                <span>Цена за трансфер</span>

                                <strong>
                                    {{ number_format(session('domainTransfer.price'), 2) }} €
                                </strong>

                            </div>

                            <div class="domain-result__price">

                                <span>Начин на плащане</span>

                                <strong>Еднократно</strong>

                            </div>

                        </div>

                    </div>

                    <hr>

                    <p>

                        <i class="fa-solid fa-circle-info"></i>

                        След успешно плащане ще бъдете пренасочени към страница,
                        на която трябва да въведете EPP/Auth кода на вашия домейн.

                    </p>

                    <p>

                        <i class="fa-solid fa-shield-halved"></i>

                        Плащането се обработва сигурно чрез Stripe.
                        Няма да бъде създаден автоматичен абонамент.

                    </p>

                </form>
            @endif

            @if ($pendingTransfers->isNotEmpty())

                <div class="domain-transfer-history">

                    <div class="domain-transfer-history__heading">

                        <div>

                            <h3>Незавършени трансфери</h3>

                            <p>
                                Продължете започнатите си трансфери. Ако вече сте платили,
                                можете директно да въведете EPP кода.
                            </p>

                        </div>

                        <span class="domain-transfer-history__count">
                            {{ $pendingTransfers->count() }}
                        </span>

                    </div>

                    <div class="domain-transfer-history__list">

                        @foreach ($pendingTransfers as $transfer)
                            <div class="domain-transfer-history__item">

                                <div class="domain-transfer-history__icon">

                                    <i class="fa-solid fa-globe"></i>

                                </div>

                                <div class="domain-transfer-history__information">

                                    <h4>{{ $transfer->domain_name }}</h4>

                                    <span>
                                        Създаден на {{ $transfer->created_at->format('d.m.Y') }}
                                    </span>

                                </div>

                                <div class="domain-transfer-history__price">

                                    {{ number_format($transfer->price, 2) }} €

                                </div>

                                <div class="domain-transfer-history__status">

                                    @if ($transfer->is_paid)
                                        <span class="domain-transfer-status domain-transfer-status--paid">

                                            <i class="fa-solid fa-circle-check"></i>

                                            Платен

                                        </span>
                                    @else
                                        <span class="domain-transfer-status domain-transfer-status--pending">

                                            <i class="fa-solid fa-clock"></i>

                                            Очаква плащане

                                        </span>
                                    @endif

                                </div>

                                <div class="domain-transfer-history__actions">

                                    @if ($transfer->is_paid)
                                        <a href="{{ route('backend.domain.transfer.epp', $transfer->id) }}"
                                            class="domain-transfer-history__button">

                                            Въведи EPP код

                                            <i class="fa-solid fa-arrow-right"></i>

                                        </a>
                                    @else
                                        <form method="POST"
                                            action="{{ route('backend.domain.transfer.payment') }}"
                                            class="js-domain-transfer-payment">

                                            @csrf

                                            <input type="hidden" name="domain_name"
                                                value="{{ $transfer->domain_name }}">


                                            <button type="submit" class="domain-transfer-history__button">

                                                Продължи към плащане

                                                <i class="fa-solid fa-arrow-right"></i>

                                            </button>

                                        </form>
                                    @endif

                                </div>

                            </div>
                        @endforeach

                    </div>

                </div>

            @endif

        </div>

    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const forms = document.querySelectorAll(
                '.js-domain-transfer-payment, .js-domain-transfer-pricing'
            );

            forms.forEach(function (form) {
                const button = form.querySelector('button[type="submit"]');

                if (!button) return;

                const initialContent = button.innerHTML;

                form.addEventListener('submit', function (event) {
                    if (button.disabled) {
                        event.preventDefault();
                        return;
                    }

                    button.disabled = true;
                    button.setAttribute('aria-busy', 'true');
                    button.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Моля, изчакайте...';
                });

                window.addEventListener('pageshow', function () {
                    button.disabled = false;
                    button.removeAttribute('aria-busy');
                    button.innerHTML = initialContent;
                });
            });
        });
    </script>

</x-backend>
