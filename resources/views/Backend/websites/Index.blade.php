<x-backend>

    @section('SEO')
        <title>Моите уебсайтове</title>
    @endsection

    <section class="backend-domains">
        <div class="container">

            <div class="backend-domains__header">
                <div class="backend-domains__heading">
                    <span class="backend-domains__subtitle">
                        Управление на уебсайтове
                    </span>

                    <h2>Моите уебсайтове</h2>

                    <p>
                        Преглеждайте и управлявайте всички ваши
                        уебсайтове, свързани с вашия акаунт.
                    </p>
                </div>

                @if ($hasHosting)
                    <div class="backend-domains__header-action">
                        <div class="dropdown">
                            <button type="button" class="tg-btn tg-btn-two dropdown-toggle" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <i class="fa-solid fa-plus"></i>
                                Създай уебсайт
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="#">
                                        <i class="fa-solid fa-code me-2"></i>
                                        Custom PHP/HTML website
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="#">
                                        <i class="fa-brands fa-wordpress me-2"></i>
                                        WordPress website
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                @endif
            </div>

            <div class="backend-domains__card">

                <div class="backend-domains__card-header">
                    <div>
                        <h4>Уебсайтове</h4>

                        <span>
                            {{ $websites->count() }}
                            {{ $websites->count() === 1 ? 'уебсайт' : 'уебсайта' }}
                        </span>
                    </div>
                </div>

                @if ($websites->isNotEmpty())

                    <div class="backend-domains__list">

                        @foreach ($websites as $domain)
                            <div class="backend-domain-card">

                                <div class="backend-domain-card__header">

                                    <div class="backend-domain-card__hosting">
                                        <div class="backend-domain-card__hosting-icon">
                                            <i class="fa-solid fa-server"></i>
                                        </div>

                                        <div>
                                            <span class="backend-domain-card__hosting-label">
                                                Хостинг план
                                            </span>

                                            <h5>
                                                {{ $domain->userHosting?->hostingPlan?->name ?? 'Няма свързан хостинг план' }}
                                            </h5>
                                        </div>
                                    </div>

                                    <span class="backend-domain-card__badge">
                                        <i class="fa-solid fa-circle-check"></i>
                                        Уебсайт
                                    </span>

                                </div>

                                <div class="backend-domain-card__body">

                                    <div class="backend-domain-card__website">

                                        <div class="backend-domain-card__website-icon">
                                            <i class="fa-solid fa-globe"></i>
                                        </div>

                                        <div class="backend-domain-card__website-info">

                                            <h4>
                                                {{ $domain->domain_name }}
                                            </h4>

                                            <div class="backend-domain-card__meta">

                                                <span>
                                                    <i class="fa-regular fa-calendar"></i>

                                                    @if ($domain->created_at)
                                                        Добавен на {{ $domain->created_at->format('d.m.Y') }}
                                                    @else
                                                        Дата на добавяне не е налична
                                                    @endif
                                                </span>

                                                <span>
                                                    <i class="fa-solid fa-server"></i>
                                                    {{ $domain->userHosting?->hostingPlan?->name ?? 'Без хостинг план' }}
                                                </span>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="backend-domain-card__actions">

                                        <a href="{{ route('backend.websites.show', $domain->domain_name) }}"
                                            class="backend-domain-card__manage">
                                            <i class="fa-solid fa-gear"></i>
                                            Управление
                                        </a>

                                        <a href="{{ 'https://' . $domain->domain_name }}" target="_blank"
                                            rel="noopener noreferrer" class="backend-domain-card__visit"
                                            title="Посети уебсайта">
                                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                        </a>

                                    </div>

                                </div>

                            </div>
                        @endforeach

                    </div>
                @else
                    <div class="backend-domains__empty">

                        <div class="backend-domains__empty-icon">
                            <i class="fa-solid fa-globe"></i>
                        </div>

                        <h4>Все още нямате сайтове</h4>

                        @if ($hasHosting)
                            <p>
                                Създайте своя първи уебсайт, като изберете
                                между Custom PHP/HTML или WordPress.
                            </p>

                            <div class="dropdown">
                                <button type="button" class="tg-btn tg-btn-two dropdown-toggle"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fa-solid fa-plus"></i>
                                    Създай уебсайт
                                </button>

                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <i class="fa-solid fa-code me-2"></i>
                                            Custom PHP/HTML website
                                        </a>
                                    </li>

                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <i class="fa-brands fa-wordpress me-2"></i>
                                            WordPress website
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        @else
                            <p>
                                За да създадете уебсайт, първо трябва
                                да имате активен хостинг план.
                            </p>

                            <a href="{{ route('hosting.shared') }}" class="tg-btn tg-btn-two">
                                <i class="fa-solid fa-plus"></i>
                                Закупете вашия хостинг
                            </a>
                        @endif

                    </div>

                @endif

            </div>

        </div>
    </section>


</x-backend>
