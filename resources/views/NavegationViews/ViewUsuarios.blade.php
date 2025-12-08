<!DOCTYPE html> 
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios</title>
    <link rel="stylesheet" href="{{ asset('css/usuarios.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
</head>
<body style="background:black" >
    @include('NavegationViews.header')

    <h1 style="color: white">Registro de Usuarios</h1>

    <!-- ============================
            FORMULARIO REGISTRO
    =============================-->
<form action="{{ route('usuarios.store') }}" method="POST" class="form-box">
    @csrf

    <div class="row">
        <div class="col">
            <label class="label">Nombre</label>
            <input type="text" name="Nombre" required>
        </div>

        <div class="col">
            <label class="label">Apellido Paterno</label>
            <input type="text" name="Apaterno" required>
        </div>

        <div class="col">
            <label class="label">Apellido Materno</label>
            <input type="text" name="Amaterno">
        </div>
    </div>

    <div class="row">
        <div class="col">
            <label class="label">Correo</label>
            <input type="email" name="Correo" required>
        </div>

        <div class="col">
            <label class="label">Teléfono</label>
            <input type="text" name="Telefono">
        </div>

        <div class="col">
            <label class="label">Contraseña</label>
            <input type="password" name="Pass" required>
        </div>

        <div class="col">
            <label class="label">Rol</label>
            <select name="ID_rol" required>
                <option value="">Seleccione...</option>
                <option value="1">Administrador</option>
                <option value="2">Terapeuta</option>
            </select>
        </div>
    </div>

    <!-- BOTÓN SUBMIT CORREGIDO -->
    <button type="submit" class="btn-primary">Registrar</button>
</form>


<!-- ============================
            TABLA
=============================-->
<h2 style="color: white">Usuarios Registrados</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Paterno</th>
            <th>Materno</th>
            <th>Correo</th>
            <th>Teléfono</th>
            <th>Rol</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($usuarios as $u)
        <tr>
            <td>{{ $u->ID_usuario }}</td>
            <td>{{ $u->Nombre }}</td>
            <td>{{ $u->Apaterno }}</td>
            <td>{{ $u->Amaterno }}</td>
            <td>{{ $u->Correo }}</td>
            <td>{{ $u->Telefono }}</td>
            <td>{{ $u->ID_rol == 1 ? 'Administrador' : 'Terapeuta' }}</td>

            <td>
                <button class="btn-warning btnEditar"
                    data-id="{{ $u->ID_usuario }}"
                    data-nombre="{{ $u->Nombre }}"
                    data-ap="{{ $u->Apaterno }}"
                    data-am="{{ $u->Amaterno }}"
                    data-correo="{{ $u->Correo }}"
                    data-telefono="{{ $u->Telefono }}"
                    data-rol="{{ $u->ID_rol }}">
                    Editar
                </button>

                <button class="btn-danger btnEliminar"
                    data-id="{{ $u->ID_usuario }}">
                    Eliminar
                </button>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>


<!-- ============================
            MODAL EDITAR
=============================-->
<div class="modal" id="modalEditar">
    <div class="modal-content">

        <h3>Editar Usuario</h3>

        <form method="POST" id="formEditar">
            @csrf
            @method('PUT')

            <input type="hidden" id="editID">

            <label class="label">Nombre</label>
            <input type="text" name="Nombre" id="editNombre">

            <label class="label">Apellido Paterno</label>
            <input type="text" name="Apaterno" id="editAp">

            <label class="label">Apellido Materno</label>
            <input type="text" name="Amaterno" id="editAm">

            <label class="label">Correo</label>
            <input type="email" name="Correo" id="editCorreo">

            <label class="label">Teléfono</label>
            <input type="text" name="Telefono" id="editTelefono">

            <label class="label">Rol</label>
            <select name="ID_rol" id="editRol">
                <option value="1">Administrador</option>
                <option value="2">Terapeuta</option>
            </select>

            <br><br>

            <button type="submit" class="btn-primary">Guardar</button>
            <button type="button" id="cerrarEdit" class="btn-secondary">Cancelar</button>
        </form>

    </div>
</div>


<!-- ============================
        MODAL ELIMINAR
=============================-->
<div class="modal" id="modalEliminar">
    <div class="modal-content">

        <h3>¿Eliminar Usuario?</h3>

        <form method="POST" id="formEliminar">
            @csrf
            @method('DELETE')

            <input type="hidden" id="delID">

            <button class="btn-danger" style="width:100%">Eliminar</button>
        </form>

        <button id="cerrarDel" class="btn-secondary" style="margin-top:10px;width:100%">Cancelar</button>
    </div>
</div>


<script>
    //------ MODAL EDITAR ------
    const modalEditar = document.getElementById("modalEditar");
    const modalEliminar = document.getElementById("modalEliminar");

    document.querySelectorAll(".btnEditar").forEach(btn => {
        btn.onclick = () => {
            modalEditar.style.display = "flex";

            document.getElementById("editID").value = btn.dataset.id;
            document.getElementById("editNombre").value = btn.dataset.nombre;
            document.getElementById("editAp").value = btn.dataset.ap;
            document.getElementById("editAm").value = btn.dataset.am;
            document.getElementById("editCorreo").value = btn.dataset.correo;
            document.getElementById("editTelefono").value = btn.dataset.telefono;
            document.getElementById("editRol").value = btn.dataset.rol;

            document.getElementById("formEditar").action =
                "/usuarios/" + btn.dataset.id;
        }
    });

    document.getElementById("cerrarEdit").onclick = () =>
        modalEditar.style.display = "none";

    //------ MODAL ELIMINAR ------
    document.querySelectorAll(".btnEliminar").forEach(btn => {
        btn.onclick = () => {
            modalEliminar.style.display = "flex";
            document.getElementById("delID").value = btn.dataset.id;
            document.getElementById("formEliminar").action =
                "/usuarios/" + btn.dataset.id;
        }
    });

    document.getElementById("cerrarDel").onclick = () =>
        modalEliminar.style.display = "none";
</script>

</body>
</html>
