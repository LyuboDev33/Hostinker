<x-backend>

    @section('SEO')
        <title>Въвеждане на EPP код | HostFox</title>
        <meta name="robots" content="noindex, nofollow">
    @endsection

    <section class="backend-domain-transfer">

        <div class="container">

            <div class="backend-domain-transfer__breadcrumb">

                <a href="{{ route('dashboard') }}">
                    <i class="fa-solid fa-house"></i>
                </a>

                <i class="fa-solid fa-chevron-right"></i>

                <a href="{{ route('backend.domain.index') }}">
                    Моите домейни
                </a>

                <i class="fa-solid fa-chevron-right"></i>

                <a href="{{ route('backend.domain.transfer') }}">
                    Трансфер на домейн
                </a>

                <i class="fa-solid fa-chevron-right"></i>

                <span>EPP код</span>

            </div>

            <div class="domain-transfer-alert domain-transfer-alert--success">

                <i class="fa-solid fa-circle-check"></i>

                <span>
                    Трансферът на {{ $domainTransfer->domain_name }}
                    е заплатен успешно.
                </span>

            </div>

            @if(session('transferError'))

                <div class="domain-transfer-alert domain-transfer-alert--error">

                    <i class="fa-solid fa-circle-exclamation"></i>

                    <span>{{ session('transferError') }}</span>

                </div>

            @endif

            @error('epp_code')

                <div class="domain-transfer-alert domain-transfer-alert--error">

                    <i class="fa-solid fa-circle-exclamation"></i>

                    <span>{{ $message }}</span>

                </div>

            @enderror

            <div class="backend-domain-transfer__card">

                <div class="backend-domain-transfer__content">

                    <i class="fa-solid fa-key"></i>

                    <h2>Въведете EPP/Auth код</h2>

                    <p class="mt-3">

                        За да завършите трансфера на

                        <strong>{{ $domainTransfer->domain_name }}</strong>,

                        е необходимо да предоставите кода за оторизация,
                        получен от настоящия ви регистратор.

                    </p>

                    <form
                        action="{{ route('backend.domain.transfer.epp.submit', $domainTransfer->id) }}"
                        method="POST"
                        class="backend-domain-transfer__form mt-4"
                    >

                        @csrf

                        <div class="backend-domain-transfer__form-row">

                            <div class="backend-domain-transfer__input-wrapper">

                                <input
                                    type="password"
                                    name="epp_code"
                                    id="authCode"
                                    class="backend-domain-transfer__input"
                                    placeholder="Въведете вашия EPP/Auth код"
                                    autocomplete="off"
                                    maxlength="255"
                                    required
                                >

                            </div>

                            <button
                                type="submit"
                                class="tg-btn tg-btn-two backend-domain-transfer__submit"
                            >
                                Стартирай трансфера
                            </button>

                        </div>

                    </form>

                    <div class="backend-domain-transfer__pricing">

                        <p>

                            <i class="fa-solid fa-circle-info"></i>

                            EPP кодът е уникален код за оторизация,
                            който можете да получите от настоящия
                            регистратор на вашия домейн.

                        </p>

                        <p>

                            Уверете се, че домейнът е отключен за трансфер,
                            ако неговото разширение изисква това.

                        </p>

                    </div>

                </div>

            </div>

            <div class="domain-transfer-history">

                <div class="domain-transfer-history__heading">

                    <div>

                        <h3>Информация за плащането</h3>

                        <p>Вашето плащане е потвърдено успешно.</p>

                    </div>

                </div>

                <div class="domain-transfer-history__item">

                    <div class="domain-transfer-history__icon">
                        <i class="fa-solid fa-globe"></i>
                    </div>

                    <div class="domain-transfer-history__information">

                        <h4>{{ $domainTransfer->domain_name }}</h4>

                        <span>
                            Платен на {{ $domainTransfer->paid_at?->format('d.m.Y H:i') }}
                        </span>

                    </div>

                    <div class="domain-transfer-history__price">
                        {{ number_format($domainTransfer->price, 2) }} €
                    </div>

                    <span class="domain-transfer-status domain-transfer-status--paid">

                        <i class="fa-solid fa-circle-check"></i>

                        Платен

                    </span>

                </div>

            </div>

        </div>

    </section>

</x-backend>
