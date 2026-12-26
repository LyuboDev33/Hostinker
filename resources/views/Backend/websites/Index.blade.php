<x-backend>

    @section('SEO')
        <title>Моите уебсайтове</title>
    @endsection

    <section class="backend-domains">
        <div class="p-5">

            <div class="backend-domains__header">

                <div class="backend-domains__heading">

                    <span class="backend-domains__subtitle">
                        Управление на уебсайтове
                    </span>

                    <h2>Моите уебсайтове</h2>

                    <p>
                        Преглеждайте и управлявайте всички ваши
                        уебсайтове според техния хостинг план.
                    </p>

                </div>

            </div>

            <div class="backend-hosting-groups">

                @forelse ($hostings as $hosting)

                    {{-- <h3>{{ $hosting->vps }}</h3> --}}

                    <div class="backend-domains__card backend-hosting-group">

                        <!-- Hosting group header -->
                        <div class="backend-hosting-group__header">

                            <div class="backend-domain-card__hosting">

                                <div class="backend-domain-card__hosting-icon">
                                    <i class="fa-solid fa-server"></i>
                                </div>

                                <div>

                                    <span class="backend-domain-card__hosting-label">
                                        Хостинг план
                                    </span>

                                    <h5>
                                        {{ $hosting->hostingPlan->name }}
                                    </h5>

                                    <span class="backend-hosting-group__count">
                                        {{ $hosting->websites->count() }}
                                        {{ $hosting->websites->count() === 1 ? 'уебсайт' : 'уебсайта' }}
                                    </span>

                                </div>

                            </div>

                            <div class="backend-hosting-group__actions d-lg-flex gap-lg-2">

                                <span class="backend-hosting-group__storage">
                                    <i class="fa-solid fa-hard-drive"></i>
                                    {{ $hosting->storage_gb }} GB
                                </span>

                                <div class="dropdown">

                                    <button type="button" class="tg-btn tg-btn-two dropdown-toggle"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fa-solid fa-plus"></i>
                                        Създай уебсайт
                                    </button>

                                    <ul class="dropdown-menu dropdown-menu-end">

                                        <li>
                                            <a class="dropdown-item"
                                                href="{{ route('backend.websites.create-website', $hosting->id) }}">
                                                <i class="fa-solid fa-code me-2"></i>
                                                Custom PHP/HTML website
                                            </a>
                                        </li>

                                        <li>
                                            <a class="dropdown-item"
                                                href="{{ route('backend.websites.create-wordpress', $hosting->id) }}">
                                                <i class="fa-brands fa-wordpress me-2"></i>
                                                WordPress website
                                            </a>
                                        </li>

                                    </ul>

                                </div>

                            </div>

                        </div>

                        <!-- Websites belonging to this hosting -->
                        <div class="backend-hosting-group__websites">

                            @forelse ($hosting->websites as $website)
                                <div class="backend-hosting-website">

                                    <div class="backend-domain-card__body">

                                        <div class="backend-domain-card__website">

                                            <div class="backend-domain-card__website-icon">

                                                @if ($website->type === 'wordpress')
                                                    <i class="fa-brands fa-wordpress"></i>
                                                @else
                                                    <i class="fa-solid fa-code"></i>
                                                @endif

                                            </div>

                                            <div class="backend-domain-card__website-info">

                                                <h4>
                                                    {{ $website->domain->domain_name }}
                                                </h4>

                                                <div class="backend-domain-card__meta">

                                                    <span>
                                                        @if ($website->type === 'wordpress')
                                                            <i class="fa-brands fa-wordpress"></i>
                                                            WordPress
                                                        @else
                                                            <i class="fa-solid fa-code"></i>
                                                            Custom PHP/HTML
                                                        @endif
                                                    </span>

                                                    <span>
                                                        <i class="fa-regular fa-calendar"></i>
                                                        Добавен на {{ $website->created_at->format('d.m.Y') }}
                                                    </span>

                                                </div>

                                            </div>

                                        </div>

                                        <div class="backend-domain-card__actions">

                                            <a href="{{ route('backend.websites.show', $website->domain->domain_name) }}"
                                                class="backend-domain-card__manage">
                                                <i class="fa-solid fa-gear"></i>
                                                Управление
                                            </a>

                                            <a href="https://{{ $website->domain->domain_name }}" target="_blank"
                                                rel="noopener noreferrer" class="backend-domain-card__visit"
                                                title="Посети уебсайта">
                                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                            </a>

                                        </div>

                                    </div>

                                </div>

                                @empty

                                    <div class="backend-hosting-group__empty">

                                        <div class="backend-hosting-group__empty-icon">
                                            <i class="fa-solid fa-globe"></i>
                                        </div>

                                        <h5>Няма свързани уебсайтове</h5>

                                        <p>
                                            Все още няма уебсайтове,
                                            свързани с този хостинг план.
                                        </p>

                                    </div>
                                @endforelse

                            </div>

                        </div>

                        @empty

                            <div class="backend-domains__card">

                                <div class="backend-domains__empty">

                                    <div class="backend-domains__empty-icon">
                                        <i class="fa-solid fa-server"></i>
                                    </div>

                                    <h4>Все още нямате хостинг план</h4>

                                    <p>
                                        За да създадете уебсайт, първо трябва
                                        да закупите хостинг план.
                                    </p>

                                    <a href="{{ route('hosting.shared') }}" class="tg-btn tg-btn-two">
                                        <i class="fa-solid fa-plus"></i>
                                        Закупете вашия хостинг
                                    </a>

                                </div>

                            </div>

                        @endforelse

                    </div>

                </div>
            </section>

        </x-backend>
