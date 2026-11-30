<x-backend>

    @section('SEO')
     <title>Моите хостинг планове</title>
    @endsection

    <section class="hosting-manage">

        <div class="hosting-manage__container">

            {{-- Page heading --}}
            <div class="hosting-manage__header">

                <div class="hosting-manage__heading">

                    <span class="hosting-manage__eyebrow">
                        ХОСТИНГ УСЛУГИ
                    </span>

                    <h1>Моите хостинг планове</h1>

                    <p>
                        Управлявайте вашите хостинг услуги,
                        абонаменти и ресурси от едно място.
                    </p>

                </div>

                <a href="{{ route('hosting.shared') }}" class="hosting-manage__primary-button">

                    <i class="fa-solid fa-plus"></i>
                    Нов хостинг план

                </a>

            </div>

            {{-- Overview --}}
            <div class="hosting-manage__overview">

                <div class="hosting-manage__stat">

                    <div class="hosting-manage__stat-icon">
                        <i class="fa-solid fa-server"></i>
                    </div>

                    <div class="hosting-manage__stat-content">
                        <span>Общо хостинг планове</span>
                        <h3>{{ $hostingPlans->count() }}</h3>
                    </div>

                </div>

                <div class="hosting-manage__stat">

                    <div class="hosting-manage__stat-icon hosting-manage__stat-icon--green">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>

                    <div class="hosting-manage__stat-content">

                        <span>Активни планове</span>

                        <h3>
                            {{ $hostingPlans->where('status', \App\Models\UserHosting::STATUS_ACTIVE)->count() }}
                        </h3>

                    </div>

                </div>

                <div class="hosting-manage__stat">

                    <div class="hosting-manage__stat-icon hosting-manage__stat-icon--blue">
                        <i class="fa-solid fa-hard-drive"></i>
                    </div>

                    <div class="hosting-manage__stat-content">

                        <span>Общо дисково пространство</span>

                        <h3>{{ $hostingPlans->sum('storage_gb') }} GB</h3>

                    </div>

                </div>

            </div>

            {{-- Hosting plans --}}
            <div class="hosting-manage__section-heading">

                <h2>Вашите хостинг услуги</h2>

                <p>
                    Прегледайте и управлявайте закупените от вас хостинг планове.
                </p>

            </div>

            <div class="hosting-manage__list">

                @forelse ($hostingPlans as $hosting)
                    <article class="hosting-manage__card">

                        {{-- Card header --}}
                        <div class="hosting-manage__card-header">

                            <div class="hosting-manage__plan-icon">
                                <i class="fa-solid fa-server"></i>
                            </div>

                            <div class="hosting-manage__plan-heading">

                                <h3>
                                    {{ $hosting->hostingPlan?->name ?? 'Хостинг план' }}
                                </h3>

                                <p>Хостинг услуга #{{ $hosting->id }}</p>

                            </div>

                            {{-- Hosting status --}}
                            <div class="hosting-manage__status hosting-manage__status--{{ $hosting->status }}">

                                <span class="hosting-manage__status-dot"></span>


                                @switch($hosting->status)
                                    @case(\App\Models\UserHosting::STATUS_ACTIVE)
                                        Активен
                                    @break

                                    @case(\App\Models\UserHosting::STATUS_CANCELLATION_REQUESTED)
                                        Предстоящо прекратяване
                                    @break

                                    @case(\App\Models\UserHosting::STATUS_CANCELED)
                                        Прекратен
                                    @break

                                    @case(\App\Models\UserHosting::STATUS_DELETED)
                                        Изтрит
                                    @break

                                    @default
                                        Неизвестен статус
                                @endswitch

                            </div>

                        </div>

                        {{-- Hosting information --}}
                        <div class="hosting-manage__details">

                            <div class="hosting-manage__detail">

                                <span>
                                    <i class="fa-solid fa-hard-drive"></i>
                                    Дисково пространство
                                </span>

                                <strong>{{ $hosting->storage_gb }} GB</strong>

                            </div>

                            <div class="hosting-manage__detail">

                                <span>
                                    <i class="fa-regular fa-calendar"></i>
                                    Активиран на
                                </span>

                                <strong>
                                    {{ $hosting->starts_at?->format('d.m.Y') ?? '—' }}
                                </strong>

                            </div>

                            <div class="hosting-manage__detail">

                                <span>
                                    <i class="fa-regular fa-clock"></i>
                                    Валиден до
                                </span>

                                <strong>
                                    {{ $hosting->expires_at?->format('d.m.Y') ?? '—' }}
                                </strong>

                            </div>

                        </div>

                        {{-- Card footer --}}
                        <div class="hosting-manage__card-footer">

                            <div class="hosting-manage__service-type">

                                <i class="fa-solid fa-cloud"></i>
                                Споделен хостинг

                            </div>

                            <a href="{{ route('backend.hosting-plan.show', $hosting->id) }}"
                                class="hosting-manage__outline-button">

                                Управление

                                <i class="fa-solid fa-arrow-right"></i>

                            </a>

                        </div>

                    </article>

                    @empty

                        {{-- Empty state --}}
                        <div class="hosting-manage__empty">

                            <div class="hosting-manage__empty-icon">
                                <i class="fa-solid fa-server"></i>
                            </div>

                            <h2>Все още нямате хостинг план</h2>

                            <p>
                                Направете първата стъпка към вашето онлайн присъствие.
                                Разгледайте нашите хостинг предложения и изберете
                                подходящия план за вашия уебсайт.
                            </p>

                            <a href="{{ route('hosting.shared') }}" class="hosting-manage__primary-button">

                                Разгледайте хостинг плановете

                                <i class="fa-solid fa-arrow-right"></i>

                            </a>

                        </div>
                    @endforelse

                </div>

            </div>

        </section>

    </x-backend>
