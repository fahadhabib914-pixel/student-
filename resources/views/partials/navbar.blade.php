<div class="smart-topbar d-flex align-items-center justify-content-between">
    <div class="d-flex align-items-center gap-3">
        @guest
            <a class="fw-bold text-decoration-none text-primary fs-5" href="{{ route('login') }}">
                <i class="bi bi-mortarboard-fill me-1"></i> Smart SMS
            </a>
        @else
            @can('is-admin')
                <form action="{{ route('students.index') }}" method="GET" class="d-none d-md-flex">
                    <div class="input-group input-group-sm" style="width: 260px;">
                        <input type="text" name="search" value="{{ request('search') }}"
                               class="form-control bg-light border-end-0" placeholder="Search student...">
                        <button class="btn btn-light border border-start-0" type="submit">
                            <i class="bi bi-search text-muted"></i>
                        </button>
                    </div>
                </form>
            @else
                <span class="fw-semibold text-dark small">@yield('title', 'Dashboard')</span>
            @endcan
        @endguest
    </div>

    <div class="d-flex align-items-center gap-2">
        @auth
            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle">
                {{ auth()->user()->role->name ?? 'User' }}
            </span>
            <span class="small text-dark fw-semibold d-none d-sm-inline me-2">
                {{ auth()->user()->name }}
            </span>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        @endauth

        @guest
            <span class="text-muted small me-2">Welcome, Guest!</span>
            <a href="{{ route('login') }}" class="btn btn-sm btn-primary py-1 px-3">Login</a>
            <a href="{{ route('register') }}" class="btn btn-sm btn-outline-primary py-1 px-3">Register</a>
        @endguest
    </div>
</div>