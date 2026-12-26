<aside class="dashboard-sidebar">

    <div class="dashboard-sidebar__header">

        <a href="{{ route('dashboard') }}" class="dashboard-sidebar__logo">
            <x-logo width="200" />
        </a>

        <button type="button" class="dashboard-sidebar__close" data-sidebar-close aria-label="Затвори">
            <i class="fa-regular fa-circle-xmark"></i>
        </button>

    </div>


    <nav class="dashboard-sidebar__nav">

        <ul class="dashboard-sidebar__menu">


            @if ($isAdmin)
                <li class="dashboard-sidebar__separator">
                    <span>Администрация</span>
                </li>

                <li
                    class="dashboard-sidebar__item-has-children {{ request()->routeIs('super_admin.*') ? 'is-open' : '' }}">

                    <button type="button"
                        class="dashboard-sidebar__menu-toggle {{ request()->routeIs('super_admin.*') ? 'is-active' : '' }}"
                        data-sidebar-submenu>

                        <span class="dashboard-sidebar__menu-main">

                            <span class="dashboard-sidebar__menu-icon">
                                <i class="fa-solid fa-user-shield"></i>
                            </span>

                            <span>Админ панел</span>

                        </span>

                        <i class="fa-solid fa-chevron-down dashboard-sidebar__arrow"></i>

                    </button>

                    <ul class="dashboard-sidebar__submenu">

                        <li>
                            <a href="{{ route('super_admin.xml.view') }}"
                                class="{{ request()->routeIs('super_admin.vps.*') ? 'is-active' : '' }}">
                                Одиторски файлове
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('super_admin.vps.index') }}"
                                class="{{ request()->routeIs('super_admin.vps.*') ? 'is-active' : '' }}">
                                VPS
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('super_admin.hosting.index') }}"
                                class="{{ request()->routeIs('super_admin.hosting.*') ? 'is-active' : '' }}">
                                Хостинг планове
                            </a>
                        </li>




                        <li>
                            <a href="{{ route('super_admin.blog.index') }}"
                                class="{{ request()->routeIs('super_admin.blog.*') ? 'is-active' : '' }}">
                                Блог
                            </a>
                        </li>

                        <li>
                            <a {{-- href="{{ route('super_admin.users.index') }}" --}}
                                class="{{ request()->routeIs('super_admin.users.*') ? 'is-active' : '' }}">
                                Потребители
                            </a>
                        </li>

                        <li>
                            <a href=""
                                class="{{ request()->routeIs('super_admin.domains.*') ? 'is-active' : '' }}">
                                Домейни
                            </a>
                        </li>


                    </ul>

                </li>
            @endif

            {{-- Dashboard --}}
            <li>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'is-active' : '' }}">

                    <span class="dashboard-sidebar__menu-icon">
                        <i class="fa-solid fa-house"></i>
                    </span>

                    <span>Табло</span>

                </a>
            </li>


            {{-- Websites --}}
            <li
                class="dashboard-sidebar__item-has-children {{ request()->routeIs('backend.websites.*') ? 'is-open' : '' }}">

                <button type="button"
                    class="dashboard-sidebar__menu-toggle {{ request()->routeIs('backend.websites.*') ? 'is-active' : '' }}"
                    data-sidebar-submenu>

                    <span class="dashboard-sidebar__menu-main">

                        <span class="dashboard-sidebar__menu-icon">
                            <i class="fa-solid fa-window-maximize"></i>
                        </span>

                        <span>Уебсайтове</span>

                    </span>

                    <i class="fa-solid fa-chevron-down dashboard-sidebar__arrow"></i>

                </button>


                <ul class="dashboard-sidebar__submenu">

                    <li>
                        <a href="{{ route('backend.websites.index') }}"
                            class="{{ request()->routeIs('backend.websites.*') ? 'is-active' : '' }}">
                            Моите сайтове
                        </a>
                    </li>


                </ul>

            </li>


            {{-- Domains --}}
            <li
                class="dashboard-sidebar__item-has-children {{ request()->routeIs('backend.domain.*') ? 'is-open' : '' }}">

                <button type="button"
                    class="dashboard-sidebar__menu-toggle {{ request()->routeIs('backend.domain.*') ? 'is-active' : '' }}"
                    data-sidebar-submenu>

                    <span class="dashboard-sidebar__menu-main">

                        <span class="dashboard-sidebar__menu-icon">
                            <i class="fa-solid fa-globe"></i>
                        </span>

                        <span>Домейни</span>

                    </span>

                    <i class="fa-solid fa-chevron-down dashboard-sidebar__arrow"></i>

                </button>

                <ul class="dashboard-sidebar__submenu">

                    <li>
                        <a href="{{ route('backend.domain.index') }}"
                            class="{{ request()->routeIs(
                                'backend.domain.index',
                                'backend.domain.show',
                                'backend.domain.dns-records',
                                'backend.domain.manage',
                                'backend.domain.nameservers',
                            )
                                ? 'is-active'
                                : '' }}">
                            Моите домейни
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('backend.domain.transfer') }}"
                            class="{{ request()->routeIs('backend.domain.transfer') ? 'is-active' : '' }}">
                            Трансфер на домейн
                        </a>
                    </li>

                </ul>

            </li>


            {{-- Hosting --}}
            <li
                class="dashboard-sidebar__item-has-children {{ request()->routeIs('backend.hosting-plan.*') ? 'is-open' : '' }}">

                <button type="button"
                    class="dashboard-sidebar__menu-toggle {{ request()->routeIs('backend.hosting-plan.*') ? 'is-active' : '' }}"
                    data-sidebar-submenu>

                    <span class="dashboard-sidebar__menu-main">

                        <span class="dashboard-sidebar__menu-icon">
                            <i class="fa-solid fa-server"></i>
                        </span>

                        <span>Хостинг</span>

                    </span>

                    <i class="fa-solid fa-chevron-down dashboard-sidebar__arrow"></i>

                </button>


                <ul class="dashboard-sidebar__submenu">

                    <li>
                        <a href="{{ route('backend.hosting-plan.index') }}"
                            class="{{ request()->routeIs('backend.hosting-plan.*') ? 'is-active' : '' }}">
                            Моите планове
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('hosting.shared') }}"
                            class="{{ request()->routeIs('hosting.shared') ? 'is-active' : '' }}">
                            Хостинг планове
                        </a>
                    </li>

                </ul>

            </li>


            {{-- Messages
            <li>
                <a href="#" class="{{ request()->routeIs('messages.*') ? 'is-active' : '' }}">

                    <span class="dashboard-sidebar__menu-icon">
                        <i class="fa-regular fa-envelope"></i>
                    </span>

                    <span>Съобщения</span>

                    <span class="dashboard-sidebar__badge">
                        3
                    </span>

                </a>
            </li> --}}




        </ul>

    </nav>

</aside>
