<aside class="website-management-sidebar">

    <div class="website-management-sidebar__heading">

        <div class="website-management-sidebar__heading-icon">
            <i class="fa-solid fa-globe"></i>
        </div>

        <div>
            <strong>Управление</strong>
            <span>Настройки на уебсайта</span>
        </div>

    </div>

    <nav class="website-management-navigation">

        <span class="website-management-navigation__label">
            Основни инструменти
        </span>

        <a href="{{ route('backend.websites.index') }}"
            class="website-management-navigation__link">

            <i class="fa-solid fa-arrow-left"></i>
            <span>Моите уебсайтове</span>

        </a>

        <a href="{{ route('backend.websites.show', request()->route('domainName')) }}"
            class="website-management-navigation__link {{ request()->routeIs('backend.websites.show') ? 'is-active' : '' }}">

            <i class="fa-solid fa-table-columns"></i>
            <span>Табло</span>

        </a>

        <a href="{{ route('backend.files.show', request()->route('domainName')) }}"
            class="website-management-navigation__link {{ request()->routeIs('backend.files.*') ? 'is-active' : '' }}">

            <i class="fa-regular fa-folder"></i>
            <span>Файлов мениджър</span>

        </a>

        <a href="{{ route('backend.websites.database', request()->route('domainName')) }}"
            class="website-management-navigation__link {{ request()->routeIs('backend.websites.database') ? 'is-active' : '' }}">

            <i class="fa-solid fa-database"></i>
            <span>Бази данни</span>

        </a>

        <div class="website-management-navigation__divider"></div>

        <span class="website-management-navigation__label">
            Разширени настройки
        </span>

        <a href="{{ route('backend.websites.php-configuration', request()->route('domainName')) }}"
            class="website-management-navigation__link {{ request()->routeIs('backend.websites.php-configuration') ? 'is-active' : '' }}">

            <i class="fa-brands fa-php"></i>
            <span>PHP конфигурация</span>

        </a>

        <a href="{{ route('backend.websites.ssh-access', request()->route('domainName')) }}"
            class="website-management-navigation__link {{ request()->routeIs('backend.websites.ssh-access') ? 'is-active' : '' }}">

            <i class="fa-solid fa-terminal"></i>
            <span>SSH достъп</span>

        </a>

        <a href="#" class="website-management-navigation__link">

            <i class="fa-solid fa-shield-halved"></i>
            <span>SSL сертификати</span>

        </a>

    </nav>

    <div class="website-management-sidebar__footer">

        <i class="fa-solid fa-server"></i>

        <strong>HostFOX</strong>

        <span>Управление на уеб хостинг</span>

    </div>

</aside>
