<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #1f0468">
    <div class="container-fluid">

        <img src="https://cdn-icons-png.flaticon.com/512/6811/6811628.png" alt="logo" width="50" height="60">

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
            aria-expanded="false" aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">

            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('user/create') }}">Usuario</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('truker/create') }}">..</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('truck/create') }}">..</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('pakages/create') }}">..</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('province/create') }}">Provincias</a>
                </li>

                <li class="nav-item dropdown">

                    <a class="nav-link dropdown-toggle text-white" href="#" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">

                        Listados

                    </a>

                    <ul class="dropdown-menu">

                        <li><a class="dropdown-item" href="{{ route('user.index') }}">Usuarios</a></li>

                        <li><a class="dropdown-item" href="{{ route('truker.index') }}">..</a></li>

                        <li><a class="dropdown-item" href="{{ route('truck.index') }}">..</a></li>

                        <li><a class="dropdown-item" href="{{ route('pakages.index') }}">..</a></li>

                        <li><a class="dropdown-item" href="{{ route('province.index') }}">Provincia</a></li>

                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>