
<!DOCTYPE html>
<html lang="es">
<head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
        <title>Gestión de Informes</title>
        <link rel="stylesheet" href="../css/header.css">
        <link rel="stylesheet" href="../css/informes.css">
</head>
<body>
    @include('NavegationViews.header')
  <div class="container">
    <h1>Informes — Captura y Consulta</h1>

    <!-- FORMULARIO -->
    <div class="card">
      <form id="informeForm">
        <div class="form-grid">
          <!-- ID_informe (solo lectura en front; lo asigna autoId) -->
          <div class="form-group">
            <label for="ID_informe">ID informe</label>
            <input type="number" id="ID_informe" name="ID_informe" placeholder="(auto)" disabled />
            <span class="note">Auto_increment simulado... el backend debe asignarlo realmente.</span>
          </div>

          <div class="form-group">
            <label for="ID_paciente">ID paciente *</label>
            <input type="number" id="ID_paciente" name="ID_paciente" min="1" required placeholder="Ej. 1, 2, 3..." />
            <span class="note">Debe existir en tu tabla de pacientes (se valida en backend).</span>
          </div>

          <div class="form-group">
            <label for="fecha_nacimiento">Fecha de nacimiento</label>
            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" />
          </div>

          <div class="form-group">
            <label for="curp">CURP</label>
            <input type="text" id="curp" name="curp" maxlength="18" placeholder="18 caracteres" />
            <span class="note">Se valida formato CURP básico (opcional).</span>
          </div>

          <div class="form-group" style="grid-column:1 / -1;">
            <label for="resultados">Resultados</label>
            <textarea id="resultados" name="resultados" placeholder="Describe resultados..."></textarea>
          </div>

          <div class="form-group" style="grid-column:1 / -1;">
            <label for="observaciones">Observaciones</label>
            <textarea id="observaciones" name="observaciones" placeholder="Observaciones del informe..."></textarea>
          </div>

          <div class="form-group" style="grid-column:1 / -1;">
            <label for="recomendaciones">Recomendaciones</label>
            <textarea id="recomendaciones" name="recomendaciones" placeholder="Recomendaciones finales..."></textarea>
          </div>
        </div>

        <div class="actions">
          <button type="submit" class="btn btn-primary">Guardar</button>
          <button type="reset" class="btn btn-secondary" id="btnReset">Limpiar</button>
        </div>
      </form>
    </div>

    <!-- TABLA -->
    <div class="table-wrapper">
      <div class="card">
        <table id="tablaInformes">
          <thead>
            <tr>
              <th>ID_informe</th>
              <th>ID_paciente</th>
              <th>Fecha nacimiento</th>
              <th>CURP</th>
              <th>Resultados</th>
              <th>Observaciones</th>
              <th>Recomendaciones</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <!-- Filas generadas por JS -->
          </tbody>
        </table>
      </div>
    </div>
  </div>

<script>
  // Estado local (simulación front)
  let autoId = 1;
  let informes = [];

  const form = document.getElementById('informeForm');
  const tbody = document.querySelector('#tablaInformes tbody');

  // Validación simple de CURP (formato general MX: 18 caracteres alfanuméricos con estructura)
  // Nota: es una validación básica; la robusta se haría en backend.
  const curpRegex = /^[A-Z]{4}\d{6}[HM][A-Z]{5}\d{2}$/i;

  function getFormData(){
    return {
      ID_informe: document.getElementById('ID_informe').value ? Number(document.getElementById('ID_informe').value) : null,
      ID_paciente: document.getElementById('ID_paciente').value ? Number(document.getElementById('ID_paciente').value) : null,
      fecha_nacimiento: document.getElementById('fecha_nacimiento').value || null,
      curp: (document.getElementById('curp').value || '').trim() || null,
      resultados: (document.getElementById('resultados').value || '').trim() || null,
      observaciones: (document.getElementById('observaciones').value || '').trim() || null,
      recomendaciones: (document.getElementById('recomendaciones').value || '').trim() || null,
    };
  }

  function validar(data){
    if (!data.ID_paciente || data.ID_paciente < 1 || !Number.isInteger(data.ID_paciente)) {
      return 'ID_paciente es obligatorio y debe ser un entero positivo.';
    }
    if (data.curp && data.curp.length !== 18) {
      return 'La CURP debe tener 18 caracteres.';
    }
    if (data.curp && !curpRegex.test(data.curp)) {
      return 'La CURP no cumple el formato esperado.';
    }
    // fecha_nacimiento es opcional: si existe, debe ser YYYY-MM-DD
    if (data.fecha_nacimiento && !/^\d{4}-\d{2}-\d{2}$/.test(data.fecha_nacimiento)) {
      return 'La fecha de nacimiento debe estar en formato YYYY-MM-DD.';
    }
    return null;
  }

  function renderTabla(){
    tbody.innerHTML = '';
    informes.forEach(inf => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${inf.ID_informe}</td>
        <td>${inf.ID_paciente}</td>
        <td>${inf.fecha_nacimiento ?? ''}</td>
        <td>${inf.curp ?? ''}</td>
        <td>${inf.resultados ?? ''}</td>
        <td>${inf.observaciones ?? ''}</td>
        <td>${inf.recomendaciones ?? ''}</td>
        <td class="td-actions">
          <button class="btn btn-warning" onclick="editarInforme(${inf.ID_informe})">Editar</button>
          <button class="btn btn-danger" onclick="eliminarInforme(${inf.ID_informe})">Eliminar</button>
        </td>
      `;
      tbody.appendChild(tr);
    });
  }

  function limpiarForm(){
    form.reset();
    document.getElementById('ID_informe').value = '';
  }

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const data = getFormData();
    const error = validar(data);
    if (error) { alert(error); return; }

    // Nuevo
    if (!data.ID_informe) {
      data.ID_informe = autoId++;
      informes.push(data);
    } else {
      // Edición
      informes = informes.map(x => x.ID_informe === data.ID_informe ? data : x);
    }
    renderTabla();
    limpiarForm();
  });

  document.getElementById('btnReset').addEventListener('click', () => limpiarForm());

  // Acciones
  window.editarInforme = function(id){
    const inf = informes.find(x => x.ID_informe === id);
    if (!inf) return;
    document.getElementById('ID_informe').value = inf.ID_informe;
    document.getElementById('ID_paciente').value = inf.ID_paciente;
    document.getElementById('fecha_nacimiento').value = inf.fecha_nacimiento ?? '';
    document.getElementById('curp').value = inf.curp ?? '';
    document.getElementById('resultados').value = inf.resultados ?? '';
    document.getElementById('observaciones').value = inf.observaciones ?? '';
    document.getElementById('recomendaciones').value = inf.recomendaciones ?? '';
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  window.eliminarInforme = function(id){
    const ok = confirm('¿Seguro que deseas eliminar este informe?');
    if (!ok) return;
    informes = informes.filter(x => x.ID_informe !== id);
    renderTabla();
  };

  // Datos de ejemplo para ver la tabla
  informes = [
    {
      ID_informe: autoId++,
      ID_paciente: 1,
      fecha_nacimiento: '2004-05-12',
      curp: 'ABCD040512HPLXYZ09', // ejemplo
      resultados: 'Resultados clínicos dentro de parámetros.',
      observaciones: 'Presenta alergia leve a polvo.',
      recomendaciones: 'Evitar exposición prolongada; uso de mascarilla.',
    },
    {
      ID_informe: autoId++,
      ID_paciente: 2,
      fecha_nacimiento: null,
      curp: null,
      resultados: 'Análisis pendiente.',
      observaciones: null,
      recomendaciones: 'Reagendar estudios complementarios.',
    }
  ];
  renderTabla();
</script>
</body>
</html>
