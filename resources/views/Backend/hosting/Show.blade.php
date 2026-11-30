<x-backend>

    @section('SEO')
        <title>Управление на абонамента</title>
    @endsection

    <section class="hosting-manage hosting-show">

        <div>

            <a href="{{ route('backend.hosting-plan.index') }}" class="hosting-show__back">

                <i class="fa-solid fa-arrow-left"></i>
                Моите хостинг планове

            </a>

            <div class="hosting-manage__heading mb-4">

                <h1>Управление на абонамента</h1>

                <p>
                    Прегледайте информацията за вашия абонамент
                    и управлявайте вашия хостинг план.
                </p>

            </div>


            {{-- Notifications --}}

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('error_noSubscription'))
                <div class="alert alert-warning">
                    {{ session('error_noSubscription') }}
                </div>
            @endif

            <div class="d-lg-flex justify-content-center gap-4">
                {{-- Subscription information --}}
                <div class="hosting-manage__card mb-4">

                    @if ($subscriptionError)

                        <div class="hosting-show__status hosting-show__status--warning">

                            <i class="fa-solid fa-circle-exclamation"></i>

                            <div>

                                <h2>Информацията е недостъпна</h2>

                                <p>{{ $subscriptionError }}</p>

                            </div>

                        </div>
                    @elseif (!($subscription['has_subscription'] ?? false))
                        <div class="hosting-show__status">

                            <i class="fa-solid fa-circle-info"></i>

                            <div>

                                <h2>Нямате свързан абонамент</h2>

                                <p>
                                    Към този хостинг план няма
                                    свързан абонамент.
                                </p>

                            </div>

                        </div>
                    @else
                        {{-- Subscription status --}}

                        @switch($subscription['status'] ?? null)
                            @case('active')
                            @case('trialing')
                                @if ($subscription['is_cancellation_scheduled'] ?? false)
                                    <div class="hosting-show__status hosting-show__status--warning">

                                        <i class="fa-solid fa-clock"></i>

                                        <div>

                                            <h2>Предстоящо прекратяване</h2>

                                            <p>
                                                Вашият абонамент няма
                                                да бъде подновен.
                                            </p>

                                        </div>

                                    </div>
                                @else
                                    <div class="hosting-show__status hosting-show__status--success">

                                        <i class="fa-solid fa-circle-check"></i>

                                        <div>

                                            @if ($subscription['status'] === 'trialing')
                                                <h2>Пробен период</h2>
                                            @else
                                                <h2>Активен абонамент</h2>
                                            @endif

                                            <p>
                                                Вашият абонамент се
                                                подновява автоматично.
                                            </p>

                                        </div>

                                    </div>
                                @endif
                            @break

                            @case('canceled')
                                <div class="hosting-show__status hosting-show__status--danger">

                                    <i class="fa-solid fa-circle-xmark"></i>

                                    <div>

                                        <h2>Прекратен абонамент</h2>

                                        <p>
                                            Вашият абонамент е прекратен
                                            и няма да бъде подновен.
                                        </p>

                                    </div>

                                </div>
                            @break

                            @case('past_due')
                            @case('unpaid')
                                <div class="hosting-show__status hosting-show__status--warning">

                                    <i class="fa-solid fa-circle-exclamation"></i>

                                    <div>

                                        <h2>Неплатен абонамент</h2>

                                        <p>
                                            Имате непогасено плащане
                                            по вашия абонамент.
                                        </p>

                                    </div>

                                </div>
                            @break

                            @case('incomplete')
                                <div class="hosting-show__status hosting-show__status--warning">

                                    <i class="fa-solid fa-clock"></i>

                                    <div>

                                        <h2>Незавършено плащане</h2>

                                        <p>
                                            Първоначалното плащане
                                            все още не е завършено.
                                        </p>

                                    </div>

                                </div>
                            @break

                            @case('incomplete_expired')
                                <div class="hosting-show__status hosting-show__status--danger">

                                    <i class="fa-solid fa-circle-xmark"></i>

                                    <div>

                                        <h2>Изтекъл абонамент</h2>

                                        <p>
                                            Абонаментът е изтекъл поради
                                            незавършено плащане.
                                        </p>

                                    </div>

                                </div>
                            @break

                            @case('paused')
                                <div class="hosting-show__status hosting-show__status--warning">

                                    <i class="fa-solid fa-circle-pause"></i>

                                    <div>

                                        <h2>Временно спрян абонамент</h2>

                                        <p>
                                            Вашият абонамент е временно спрян.
                                        </p>

                                    </div>

                                </div>
                            @break

                            @default
                                <div class="hosting-show__status">

                                    <i class="fa-solid fa-circle-info"></i>

                                    <div>

                                        <h2>Неизвестен статус</h2>

                                        <p>
                                            Не можем да определим текущия
                                            статус на абонамента.
                                        </p>

                                    </div>

                                </div>

                        @endswitch


                        {{-- Subscription details --}}

                        <div class="hosting-show__details">

                            {{-- Start date --}}

                            <div class="hosting-manage__detail">

                                <span>
                                    <i class="fa-regular fa-calendar me-1"></i>
                                    Начало на абонамента
                                </span>

                                <strong>
                                    {{ $subscription['started_at'] ?? '—' }}
                                </strong>

                            </div>


                            {{-- Billing interval --}}

                            <div class="hosting-manage__detail">

                                <span>
                                    <i class="fa-solid fa-arrows-rotate me-1"></i>
                                    Период на таксуване
                                </span>

                                <strong>

                                    @switch($subscription['interval'] ?? null)
                                        @case('1 month')
                                            1 месец
                                        @break

                                        @case('2 month')
                                            2 месеца
                                        @break

                                        @case('3 month')
                                            3 месеца
                                        @break

                                        @case('6 month')
                                            6 месеца
                                        @break

                                        @case('12 month')
                                        @case('1 year')
                                            1 година
                                        @break

                                        @case('2 year')
                                            2 години
                                        @break

                                        @case('3 year')
                                            3 години
                                        @break

                                        @default
                                            {{ $subscription['interval'] ?? '—' }}
                                    @endswitch

                                </strong>

                            </div>


                            {{-- Initial payment --}}

                            <div class="hosting-manage__detail">

                                <span>
                                    <i class="fa-solid fa-credit-card me-1"></i>
                                    Първоначално плащане
                                </span>

                                <strong class="hosting-show__amount">

                                    {{ $subscription['initial_payment'] ?? 'Няма информация' }}

                                </strong>

                            </div>


                            {{-- Upcoming payment --}}

                            @if (($subscription['status'] ?? null) === 'active' && !($subscription['is_cancellation_scheduled'] ?? false))
                                <div class="hosting-manage__detail">

                                    <span>
                                        <i class="fa-solid fa-wallet me-1"></i>
                                        Сума при подновяване
                                    </span>

                                    <strong class="hosting-show__amount">

                                        {{ $subscription['next_payment'] ?? 'Няма информация' }}

                                    </strong>

                                </div>

                                <div class="hosting-manage__detail">

                                    <span>
                                        <i class="fa-regular fa-calendar-check me-1"></i>
                                        Следващо плащане
                                    </span>

                                    <strong>

                                        {{ $subscription['current_period_end'] ?? '—' }}

                                    </strong>

                                </div>
                            @endif


                            {{-- Scheduled subscription termination --}}

                            @if ($subscription['is_cancellation_scheduled'] ?? false)
                                <div class="hosting-manage__detail">

                                    <span>
                                        <i class="fa-regular fa-calendar-xmark me-1"></i>
                                        Край на абонамента
                                    </span>

                                    <strong>

                                        {{ $subscription['ends_at'] ?? '—' }}

                                    </strong>

                                </div>

                                <div class="hosting-manage__detail">

                                    <span>
                                        <i class="fa-solid fa-credit-card me-1"></i>
                                        Следващо подновяване
                                    </span>

                                    <strong>

                                        Няма предстоящо подновяване

                                    </strong>

                                </div>
                            @endif


                            {{-- Completely terminated subscription --}}

                            @if (($subscription['status'] ?? null) === 'canceled')
                                <div class="hosting-manage__detail">

                                    <span>
                                        <i class="fa-regular fa-calendar-xmark me-1"></i>
                                        Прекратен на
                                    </span>

                                    <strong>

                                        {{ $subscription['ended_at'] ?? '—' }}

                                    </strong>

                                </div>
                            @endif

                        </div>


                        {{-- Cancellation notification --}}

                        @if (($subscription['is_cancellation_scheduled'] ?? false) && ($subscription['status'] ?? null) === 'active')

                            <div class="alert alert-warning mt-4 mb-0">

                                <i class="fa-solid fa-circle-info me-1"></i>

                                Вие сте заявили прекратяване на вашия абонамент,
                                но ресурсите ви ще останат налични до края
                                на текущия платен период

                                @if (!empty($subscription['ends_at']))
                                    :

                                    <strong>
                                        {{ $subscription['ends_at'] }} г.
                                    </strong>
                                @else
                                    .
                                @endif

                            </div>
                        @elseif ($subscription['is_cancellation_scheduled'] ?? false)
                            <div class="alert alert-warning mt-4 mb-0">

                                Заявили сте прекратяване на вашия абонамент.
                                Той няма да бъде подновен автоматично.

                            </div>

                        @endif


                        {{-- Cancel subscription --}}

                        @if (
                            !($subscription['is_cancellation_scheduled'] ?? false) &&
                                in_array($subscription['status'] ?? null, ['active', 'trialing', 'past_due', 'unpaid'], true))
                            <div class="hosting-show__cancel">

                                <div>

                                    <h3>Прекратяване на абонамента</h3>

                                    <p>
                                        Можете да прекратите абонамента си
                                        по всяко време.
                                    </p>

                                </div>

                                <form action="{{ route('backend.hosting-plan.cancel', $hosting->id) }}" method="POST">

                                    @csrf

                                    <button type="submit" class="hosting-show__cancel-button">

                                        Спри абонамента

                                    </button>

                                </form>

                            </div>
                        @endif


                        {{-- Purchase a new hosting plan --}}

                        @if (in_array($subscription['status'] ?? null, ['canceled', 'incomplete_expired'], true))
                            <div class="hosting-show__cancel">

                                <div>

                                    <h3>Необходим ви е нов хостинг?</h3>

                                    <p>
                                        Разгледайте нашите хостинг предложения.
                                    </p>

                                </div>

                                <a href="{{ route('hosting.shared') }}" class="hosting-manage__primary-button">

                                    Хостинг планове

                                    <i class="fa-solid fa-arrow-right"></i>

                                </a>

                            </div>
                        @endif

                    @endif

                </div>


                <div class="hosting-manage__card">

                    {{-- Hosting plan information --}}
                    <div class="hosting-manage__section-heading">
                        <h2>Вашият хостинг план</h2>
                    </div>

                    <div class="hosting-manage__card-header">

                        <div class="hosting-manage__plan-icon">

                            <i class="fa-solid fa-server"></i>

                        </div>

                        <div class="hosting-manage__plan-heading">

                            <h3>

                                {{ $hosting->hostingPlan?->name ?? 'Хостинг план' }}

                            </h3>

                            <p>Споделен хостинг</p>

                        </div>

                    </div>

                    <div class="hosting-show__plan-details">

                        <div class="domain-manage__detail">

                            <span>

                                <i class="fa-solid fa-hard-drive me-2"></i>
                                Дисково пространство

                            </span>

                            <strong>

                                {{ $hosting->storage_gb }} GB

                            </strong>

                        </div>

                        <div class="domain-manage__detail">

                            <span>

                                <i class="fa-solid fa-server me-2"></i>
                                Номер на услугата

                            </span>

                            <strong>

                                #{{ $hosting->id }}

                            </strong>

                        </div>

                    </div>

                </div>
            </div>

            {{-- Payment information --}}

            <div class="hosting-show__footer">

                <i class="fa-solid fa-lock"></i>

                Сигурни плащания чрез

                <i class="fa-brands fa-stripe"></i>

            </div>

        </div>

    </section>

</x-backend>
