<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('bands.index') }}">🎵 ZeneAPI</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('bands.index') }}">Zenekarok</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('artists.index') }}">Előadók</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('instruments.index') }}">Hangszerek</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('band-memberships.index') }}">Tagságok</a>
                </li>
            </ul>
        </div>
    </div>
</nav>