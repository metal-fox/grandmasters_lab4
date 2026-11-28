<nav class="navbar navbar-expand-lg navbar-dark site-navbar">
    <div class="container">
        <a class="navbar-brand" href="{{ route('grandmasters.index') }}">♞ Гроссмейстеры</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            @auth
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('grandmasters.index') ? 'active' : '' }}" href="{{ route('grandmasters.index') }}">Все гроссмейстеры</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('users.index') ? 'active' : '' }}" href="{{ route('users.index') }}">Пользователи</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('users/'.Auth::user()->username) ? 'active' : '' }}" href="{{ route('users.show', Auth::user()) }}">Мои гроссмейстеры</a>
                    </li>
                </ul>

                <div class="d-flex flex-column flex-lg-row gap-2 align-items-lg-center">
                    @can('create-grandmaster')
                        <a class="btn upload-button" href="{{ route('grandmasters.create') }}">Добавить</a>
                    @endcan

                    <div class="dropdown">
                        <button class="btn btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            {{ Auth::user()->name }}
                            @if (Auth::user()->is_admin)
                                <span class="badge text-bg-warning ms-1">админ</span>
                            @endif
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text text-muted">{{ '@'.Auth::user()->username }}</span></li>
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Профиль</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Выйти</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            @else
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Вход</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}">Регистрация</a></li>
                </ul>
            @endauth
        </div>
    </div>
</nav>
