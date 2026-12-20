
<div class="d-flex flex-wrap align-items-center gap-3">

    @auth
        <a class="text-white text-decoration-none" href="{{ route('empleats.index') }}">
            Empleats
        </a>

        <a class="text-white text-decoration-none" href="{{ route('productes.index') }}">
            Productes
        </a>

        <a class="text-white text-decoration-none" href="{{ route('categories.index') }}">
            Categories
        </a>

        <div class="dropdown">
            <button class="btn btn-outline-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                {{ Auth::user()->name }}
            </button>

            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                        Perfil
                    </a>
                </li>

                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item" type="submit">
                            Tancar sessió
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    @else
        <a class="text-white text-decoration-none" href="{{ route('login') }}">
            Iniciar sessió
        </a>

        <a class="text-white text-decoration-none" href="{{ route('register') }}">
            Registrar-se
        </a>
    @endauth

</div>
