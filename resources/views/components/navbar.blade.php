<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

    <a class="navbar-brand" href="{{ route('home') }}">
    Web GIS
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
    <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

    <ul class="navbar-nav me-auto">

    <li class="nav-item">
    <a class="nav-link" href="{{ route('home') }}">Home</a>
    </li>

    <li class="nav-item">
    <a class="nav-link" href="{{ route('peta') }}">Peta</a>
    </li>

    <li class="nav-item">
    <a class="nav-link" href="{{ route('tabel') }}">Tabel</a>
    </li>

    <li class="nav-item">
    <a class="nav-link" href="#">Tambah Data</a>
    </li>

    <li class="nav-item">
    <a class="nav-link" href="#">Tentang</a>
    </li>
    @guest
    <li class="nav-item bg-primary rounded">
        <a class="nav-link text-white" href="{{ route('login') }}"><i class="fa-solid
        fa-circle-info"></i></a>>Login</a>
        </li>
    @endguest
    @auth
    <li class="nav-item bg-danger rounded">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-link text-white"><i
            class="fa-solid fa-right-from-bracket"></i> Logout</button>
        </form>
        </li>
    @endauth
</ul>

</div>
</div>
</nav>