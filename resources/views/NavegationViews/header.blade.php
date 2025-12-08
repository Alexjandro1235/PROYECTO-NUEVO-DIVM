    <!-- Encabezado -->
  <header class="header">
    <div class="logo"><h1>DIVM</h1></div>

    <nav class="nav">
        
        <a href="{{ route('inicio') }}">Inicio</a>
        <a href="{{ route('ViewUsuarios') }}">Usuarios</a>
        <a href="{{ route('ViewPacientes') }}">Pacientes</a>
        <a href="{{ route('ViewInformes') }}">Informes</a>

        @if(session('rol') == 2)
            <a href="#">Terapeuta</a>
        @endif

        @if(session('rol') == 1)
            <a href="#">Administrador</a>
        @endif

    </nav>

    <!-- AGREGADO: Contenedor para agrupar los botones a la derecha -->
    <div class="header-buttons">
        <button class="login-btn" onclick="window.location.href='{{ url('/') }}'">Cerrar Sesion</button>
    </div>

  </header>