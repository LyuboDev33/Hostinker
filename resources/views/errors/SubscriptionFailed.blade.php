<x-frontend>

    @section('SEO')
        <title>Неуспешно плащане | HostFox</title>
        <meta name="robots" content="noindex, nofollow">
    @endsection

    <section class="hf-domain-hero hf-payment-status">

        <div class="container">

            <div class="hf-payment-card">

                <div class="hf-payment-icon hf-payment-icon--failed">
                    <i class="fa-solid fa-credit-card"></i>

                    <span class="hf-payment-icon__indicator">
                        <i class="fa-solid fa-xmark"></i>
                    </span>
                </div>

                <span class="hf-payment-eyebrow">
                    Неуспешна транзакция
                </span>

                <h1>Плащането е неуспешно</h1>

                <p class="hf-payment-description">
                    За съжаление, не успяхме да обработим вашето плащане.
                    Моля, опитайте отново или се свържете с нашия екип за съдействие.
                </p>

                <div class="hf-payment-information">

                    <h6>Какво можете да направите?</h6>

                    <div class="hf-payment-information__item">
                        <i class="fa-regular fa-circle-check"></i>
                        <span>Проверете данните на вашата карта.</span>
                    </div>

                    <div class="hf-payment-information__item">
                        <i class="fa-regular fa-circle-check"></i>
                        <span>Уверете се, че имате достатъчно средства.</span>
                    </div>

                    <div class="hf-payment-information__item">
                        <i class="fa-regular fa-circle-check"></i>
                        <span>Опитайте с друг метод на плащане.</span>
                    </div>

                </div>

                <div class="hf-payment-actions">

                    <a href="{{ route('contact') }}" class="hf-payment-btn hf-payment-btn--primary">
                        <i class="fa-solid fa-headset"></i>
                        Свържете се с нас
                    </a>

                    <a href="{{ url('/') }}" class="hf-payment-btn hf-payment-btn--secondary">
                        <i class="fa-solid fa-arrow-left"></i>
                        Към началната страница
                    </a>

                </div>

                <div class="hf-payment-footer">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Сигурни и защитени плащания</span>
                </div>

            </div>

        </div>

    </section>

</x-frontend>
