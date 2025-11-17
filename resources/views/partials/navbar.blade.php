<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container-xxl">
        <a class="navbar-brand" href="/">
            <i class="fas fa-wallet"></i> Canned Wallet
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                @auth
                    <li class="nav-item">
                        <a class="nav-link @if(Route::currentRouteName() === 'dashboard') active @endif" href="{{ route('dashboard') }}">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(Route::currentRouteName() === 'wallet.topup' || Route::currentRouteName() === 'wallet.history') active @endif" href="{{ route('wallet.topup') }}">
                            <i class="fas fa-plus-circle"></i> Top Up
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(Route::currentRouteName() === 'loyalty.index') active @endif" href="{{ route('loyalty.index') }}">
                            <i class="fas fa-star"></i> Loyalty
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(Route::currentRouteName() === 'voucher.index') active @endif" href="{{ route('voucher.index') }}">
                            <i class="fas fa-ticket-alt"></i> Voucher
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(Route::currentRouteName() === 'promo.index') active @endif" href="{{ route('promo.index') }}">
                            <i class="fas fa-gift"></i> Promo
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(Request::is('history') || Route::currentRouteName() === 'history.index') active @endif" href="{{ route('history.index') }}">
                            <i class="fas fa-history"></i> History
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <!-- Make the username clickable to profile and prevent the toggle from adding a '#' to the URL -->
                        <a class="nav-link dropdown-toggle" href="{{ route('profile.show') }}" id="navbarDropdown" role="button" data-bs-toggle="dropdown" onclick="event.preventDefault(); window.location = '{{ route('profile.show') }}';">
                            <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i class="fas fa-user"></i> Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">
                            <i class="fas fa-user-plus"></i> Register
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
