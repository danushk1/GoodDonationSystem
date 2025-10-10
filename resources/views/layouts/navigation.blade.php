
{{-- resources/views/layouts/navigation.blade.php - Updated with Donations and Issues links --}}
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">Manage Donations</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
       <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav me-auto">
        @auth
            {{-- Dashboard: everyone authenticated --}}
            {{-- @if(auth()->user()->can('view-dashboard')) --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                </li>
            {{-- @endif --}}

            {{-- Products --}}
            @if(auth()->user()->can('view-products'))
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('products.index') }}">Products</a>
                </li>
            @endif

            {{-- Donations --}}
            @if(auth()->user()->can('view-donations'))
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('donations.index') }}">Donations</a>
                </li>
            @endif

            {{-- Issues --}}
            @if(auth()->user()->can('view-issues'))
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('issues.index') }}">Issues</a>
                </li>
            @endif

            {{-- Users --}}
            @if(auth()->user()->can('viewAny', \App\Models\User::class))
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('users.index') }}">Users</a>
                </li>
            @endif
        @endauth
    </ul>
            <ul class="navbar-nav">
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">{{ Auth::user()->name }}</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button class="dropdown-item" type="submit">Log out</button>
                            </form>
                        </ul>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>