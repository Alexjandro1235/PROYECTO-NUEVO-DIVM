<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Pacientes</title>
    <link rel="stylesheet" href="{{ asset('css/pacientes.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
</head>
<body>
    @include('NavegationViews.header')

    <h2 style="color: white">Registro de Pacientes</h2>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <!-- FORMULARIO -->
    <form action="{{ route('pacientes.store') }}" method="POST">
        @csrf
        <div>
            <label>Nombre *</label>
            <input type="text" name="Nombre" required>
        </div>
        <div>
            <label>Apellido Paterno *</label>
            <input type="text" name="Apaterno" required>
        </div>
        <div>
            <label>Apellido Materno</label>
            <input type="text" name="Amaterno">
        </div>
        <div>
            <label>Edad</label>
            <input type="number" name="edad" min="0">
        </div>
        <div>
            <label>¿Cuenta con diagnóstico? *</label>
            <select name="CDiagnostico" required>
                <option value="">Seleccione...</option>
                <option value="SI">SI</option>
                <option value="NO">NO</option>
            </select>
        </div>
        <div>
            <label>Diagnóstico</label>
            <textarea name="diagnostico"></textarea>
        </div>
        <div>
            <label>Nombre de la Madre</label>
            <input type="text" name="Nombre_Madre">
        </div>
        <div>
            <label>Nombre del Padre</label>
            <input type="text" name="Nombre_Padre">
        </div>
        <button type="submit">Guardar</button>
    </form>

    <!-- TABLA -->
    <h2>Pacientes Registrados</h2>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre Completo</th>
                <th>Edad</th>
                <th>Diagnóstico</th>
                <th>Descripción</th>
                <th>Padres</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pacientes as $p)
            <tr>
                <td>{{ $p->ID_paciente }}</td>
                <td>{{ $p->Nombre }} {{ $p->Apaterno }} {{ $p->Amaterno }}</td>
                <td>{{ $p->edad }}</td>
                <td>{{ $p->CDiagnostico }}</td>
                <td>{{ $p->diagnostico }}</td>
                <td>Madre: {{ $p->Nombre_Madre }}<br>Padre: {{ $p->Nombre_Padre }}</td>
                <td>
                    <!-- Botón Editar abre modal -->
                    <button class="btn-warning btnEditar"
                        data-id="{{ $p->ID_paciente }}"
                        data-nombre="{{ $p->Nombre }}"
                        data-ap="{{ $p->Apaterno }}"
                        data-am="{{ $p->Amaterno }}"
                        data-edad="{{ $p->edad }}"
                        data-cdiagnostico="{{ $p->CDiagnostico }}"
                        data-diagnostico="{{ $p->diagnostico }}"
                        data-madre="{{ $p->Nombre_Madre }}"
                        data-padre="{{ $p->Nombre_Padre }}">
                        Editar
                    </button>

                    <!-- Botón Eliminar abre modal -->
                    <button class="btn-danger btnEliminar"
                        data-id="{{ $p->ID_paciente }}">
                        Eliminar
                    </button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- MODAL EDITAR -->
    <div class="modal" id="modalEditar">
        <div class="modal-content">
            <h3>Editar Paciente</h3>
            <form method="POST" id="formEditar">
                @csrf
                @method('PUT')
                <input type="hidden" id="editID" name="ID_paciente">

                <label>Nombre</label>
                <input type="text" name="Nombre" id="editNombre">

                <label>Apellido Paterno</label>
                <input type="text" name="Apaterno" id="editAp">

                <label>Apellido Materno</label>
                <input type="text" name="Amaterno" id="editAm">

                <label>Edad</label>
                <input type="number" name="edad" id="editEdad">

                <label>Cuenta con diagnóstico</label>
                <select name="CDiagnostico" id="editCDiagnostico">
                    <option value="SI">SI</option>
                    <option value="NO">NO</option>
                </select>

                <label>Diagnóstico</label>
                <textarea name="diagnostico" id="editDiagnostico"></textarea>

                <label>Nombre Madre</label>
                <input type="text" name="Nombre_Madre" id="editMadre">

                <label>Nombre Padre</label>
                <input type="text" name="Nombre_Padre" id="editPadre">

                <br><br>
                <button type="submit" class="btn-primary">Guardar</button>
                <button type="button" id="cerrarEdit" class="btn-secondary">Cancelar</button>
            </form>
        </div>
    </div>



    <script>
    // MODAL EDITAR
    const modalEditar = document.getElementById("modalEditar");

    document.querySelectorAll(".btnEditar").forEach(btn => {
        btn.onclick = () => {
            // Mostrar modal
            modalEditar.style.display = "flex";

            // Llenar campos
            document.getElementById("editID").value = btn.dataset.id;
            document.getElementById("editNombre").value = btn.dataset.nombre;
            document.getElementById("editAp").value = btn.dataset.ap;
            document.getElementById("editAm").value = btn.dataset.am;
            document.getElementById("editEdad").value = btn.dataset.edad;
            document.getElementById("editCDiagnostico").value = btn.dataset.cdiagnostico;
            document.getElementById("editDiagnostico").value = btn.dataset.diagnostico;
            document.getElementById("editMadre").value = btn.dataset.madre;
            document.getElementById("editPadre").value = btn.dataset.padre;

            // Asignar acción del formulario
            document.getElementById("formEditar").action = "/pacientes/" + btn.dataset.id;
        }
    });

    // Cerrar modal
    document.getElementById("cerrarEdit").onclick = () => modalEditar.style.display = "none";

    // BOTONES ELIMINAR: eliminar directo sin modal
    document.querySelectorAll(".btnEliminar").forEach(btn => {
        btn.onclick = () => {
            if(confirm("¿Desea eliminar este paciente?")) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = "/pacientes/" + btn.dataset.id;

                const token = document.createElement('input');
                token.type = 'hidden';
                token.name = '_token';
                token.value = '{{ csrf_token() }}';
                form.appendChild(token);

                const method = document.createElement('input');
                method.type = 'hidden';
                method.name = '_method';
                method.value = 'DELETE';
                form.appendChild(method);

                document.body.appendChild(form);
                form.submit();
            }
        }
    });
    </script>

</body>
</html>
