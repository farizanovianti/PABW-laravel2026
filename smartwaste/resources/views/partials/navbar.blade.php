<nav class="navbar navbar-expand-lg bg-primary" data-bs-theme="dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}"><i class="bi bi-building"></i> SmartWaste</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            @auth
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('titiksampah.index') }}">Titik Sampah/TPS</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('laporan.index') }}">Laporan</a></li>
                </ul>
            @endauth

            <div class="d-flex align-items-center gap-2 ms-auto">
                <button id="btn-tema" type="button" class="btn btn-sm btn-outline-light"><i
                        class="bi bi-moon-stars"></i></button>
                @auth
                    <span class="text-white small">{{ Auth::user()->name }} ({{ Auth::user()->role }})</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-sm btn-light">Logout</button>
                    </form>
                @endauth
            </div>
        </div>
    </div>
</nav>
