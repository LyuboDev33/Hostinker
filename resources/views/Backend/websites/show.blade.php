<x-websites>

    @section('SEO')
        <title>{{ $website->domain_name }} - HostFOX</title>
        <meta name="description" content="Управление на вашия уебсайт в HostFOX.">
    @endsection

    <section class="website-dashboard">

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

            <span>{{ $website->domain_name }}</span>

        </div>


        {{-- PAGE HEADING --}}
        <div class="website-dashboard__heading">

            <div>

                <h1>Табло</h1>

                <p>
                    Преглед на информацията и състоянието
                    на вашия уебсайт.
                </p>

            </div>

        </div>


        {{-- WEBSITE OVERVIEW --}}
        <div class="website-dashboard__website-card">

            <div class="website-dashboard__website-top">

                <div class="website-dashboard__website-info">

                    <div class="website-dashboard__website-icon">
                        <i class="fa-solid fa-globe"></i>
                    </div>

                    <div>

                        <div class="website-dashboard__domain">

                            <strong>{{ $website->domain_name }}</strong>

                            <a href="https://{{ $website->domain_name }}"
                                target="_blank"
                                rel="noopener noreferrer">

                                <i class="fa-solid fa-arrow-up-right-from-square"></i>

                            </a>

                        </div>

                        <span class="website-dashboard__created">

                            Създаден:
                            {{ $website->created_at?->format('d.m.Y') }}

                        </span>

                    </div>

                </div>

            </div>


            {{-- WEBSITE STATISTICS --}}
            <div class="website-dashboard__overview-stats">

                <div class="website-overview-stat">

                    <span class="website-overview-stat__label">
                        Статус на домейна
                    </span>

                    @if ($website->status === \App\Models\Domain::STATUSES['active'])

                        <strong class="website-status website-status--success">

                            <i class="fa-solid fa-circle-check"></i>

                            Активен

                        </strong>

                    @else

                        <strong class="website-status website-status--warning">

                            <i class="fa-solid fa-circle-info"></i>

                            {{ $website->status }}

                        </strong>

                    @endif

                </div>

                <div class="website-overview-stat">

                    <span class="website-overview-stat__label">
                        Хостинг среда
                    </span>

                    <strong>
                        <i class="fa-brands fa-linux"></i>
                        Linux
                    </strong>

                </div>

                <div class="website-overview-stat">

                    <span class="website-overview-stat__label">
                        Създаден на
                    </span>

                    <strong>
                        {{ $website->created_at?->format('d.m.Y') }}
                    </strong>

                </div>

            </div>

        </div>


        {{-- RESOURCE USAGE --}}
        <div class="website-dashboard-card">

            <div class="website-dashboard-card__header">

                <div>

                    <h4>Използвани ресурси</h4>

                    <p>
                        Информация за ресурсите, използвани
                        от вашия уебсайт.
                    </p>

                </div>

            </div>

            <div class="website-dashboard__resource-grid">

                <div class="website-resource-card">

                    <div class="website-resource-card__icon">
                        <i class="fa-solid fa-hard-drive"></i>
                    </div>

                    <span>Дисково пространство</span>

                    <strong>—</strong>

                    <small>Няма налични данни</small>

                </div>

                <div class="website-resource-card">

                    <div class="website-resource-card__icon">
                        <i class="fa-solid fa-microchip"></i>
                    </div>

                    <span>Процесор</span>

                    <strong>—</strong>

                    <small>Няма налични данни</small>

                </div>

                <div class="website-resource-card">

                    <div class="website-resource-card__icon">
                        <i class="fa-solid fa-memory"></i>
                    </div>

                    <span>RAM памет</span>

                    <strong>—</strong>

                    <small>Няма налични данни</small>

                </div>

                <div class="website-resource-card">

                    <div class="website-resource-card__icon">
                        <i class="fa-solid fa-network-wired"></i>
                    </div>

                    <span>Мрежов трафик</span>

                    <strong>—</strong>

                    <small>Няма налични данни</small>

                </div>

            </div>

        </div>

    </section>

</x-websites>
