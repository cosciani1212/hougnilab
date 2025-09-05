<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top px-4 px-lg-5 py-3 py-lg-0 shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand p-0" href="{{ route('site.index') }}">
            <img src="assets/img/logo2.png" alt="Hougni Lab" style="height: 70px;">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse"
            aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto py-0">
                <a href="{{ route('site.index') }}" class="nav-item nav-link text-dark">Accueil</a>
                <a href="{{ route('site.about') }}" class="nav-item nav-link text-dark">À propos</a>
                <a href="{{ route('site.services') }}" class="nav-item nav-link text-dark">Services</a>
                <a href="{{ route('site.contact') }}" class="nav-item nav-link text-dark">Contact-nous</a>
            </div>
        </div>
    </div>
</nav>
<!-- Navbar & Hero End -->