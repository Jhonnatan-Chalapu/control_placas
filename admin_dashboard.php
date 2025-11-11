<?php
require 'config.php';
require_login();
if ($_SESSION['user']['role'] !== 'admin') {
    header('Location: operator_dashboard.php'); exit;
}
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Admin - Dashboard</title>
<link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<div class="container">
  <div class="header">
    <h2>Administrador - <?=htmlspecialchars($_SESSION['user']['full_name'])?></h2>
    <div>
      <a href="access_logs.php">Registros</a> |
      <a href="logout.php">Cerrar sesión</a>
    </div>
  </div>

  <div class="search">
    <input id="q" placeholder="Buscar placa..." />
    <button onclick="buscar()">Buscar</button>
    <button onclick="showAll()">Mostrar todos</button>
    <button onclick="showCreateForm()">+ Agregar vehículo</button>
  </div>

  <div id="createForm" style="display:none; margin-top:12px;">
    <h4>Nuevo Vehículo</h4>
    <form id="formCreate" onsubmit="crearVehiculo(event)">
      <input name="plate" placeholder="PLACA" required>
      <select name="vehicle_type">
        <option value="auto">Auto</option>
        <option value="moto">Moto</option>
        <option value="camion">Camión</option>
        <option value="otro">Otro</option>
      </select>
      <input name="owner_name" placeholder="Propietario">
      <input name="owner_phone" placeholder="Teléfono">
      <label>Autorizado <input type="checkbox" name="authorized" checked></label>
      <button type="submit" class="btn-primary">Crear</button>
      <button type="button" onclick="hideCreateForm()">Cancelar</button>
    </form>
  </div>

  <table class="table" id="vehiclesTable">
    <thead><tr><th>Placa</th><th>Tipo</th><th>Dueño</th><th>Autorizado</th><th>Acciones</th></tr></thead>
    <tbody></tbody>
  </table>

  <div class="gate">
    <div id="bar" class="bar"></div>
    <button onclick="openGate(true)">Abrir barrera manual</button>
    <button onclick="openGate(false)">Cerrar barrera (simular)</button>
  </div>
</div>

<script src="assets/gate.js"></script>
<script>
async function fetchVehicles(q='') {
  const res = await fetch('api_search.php?q='+encodeURIComponent(q));
  return res.json();
}

async function render(q='') {
  const data = await fetchVehicles(q);
  const tbody = document.querySelector('#vehiclesTable tbody');
  tbody.innerHTML = '';
  data.forEach(v => {
    const tr = document.createElement('tr');
    tr.innerHTML = `<td>${v.plate}</td>
                    <td>${v.vehicle_type}</td>
                    <td>${v.owner_name ?? ''}</td>
                    <td>${v.authorized==1?'Sí':'No'}</td>
                    <td>
                      <button onclick="edit(${v.id})">Editar</button>
                      <button onclick="del(${v.id})" class="btn-danger">Eliminar</button>
                      <button onclick="simulateEntry('${v.plate}')">Simular Entrada</button>
                    </td>`;
    tbody.appendChild(tr);
  });
}

function showAll(){ render(); }
function buscar(){ render(document.getElementById('q').value); }

function showCreateForm(){ document.getElementById('createForm').style.display='block'; }
function hideCreateForm(){ document.getElementById('createForm').style.display='none'; }

async function crearVehiculo(e){
  e.preventDefault();
  const form = new FormData(e.target);
  form.set('authorized', form.get('authorized') ? 1 : 0);
  const res = await fetch('vehicles_crud.php?action=create', {method:'POST', body: form});
  const data = await res.json();
  alert(data.message);
  if (data.success) { hideCreateForm(); render(); }
}

async function del(id){
  if(!confirm('Eliminar vehículo?')) return;
  const res = await fetch('vehicles_crud.php?action=delete', {method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({id})});
  const data = await res.json();
  alert(data.message);
  render();
}

function edit(id){
  // simplificado: redirigir a una página de edición o usar modal. Por ahora pedimos datos.
  const plate = prompt('Nueva placa (vacío = cancelar)');
  if (!plate) return;
  fetch('vehicles_crud.php?action=update', {
    method: 'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify({id, plate})
  }).then(r=>r.json()).then(d=>{ alert(d.message); render(); });
}

async function simulateEntry(plate){
  // simula una lectura: verifica si autorizado y agrega registro entry o denied
  const res = await fetch('api_open_gate.php', {
    method:'POST',
    headers:{'Content-Type':'application/json'},
    body: JSON.stringify({plate, simulated: true})
  });
  const data = await res.json();
  alert(data.message);
  render();
}

async function openGate(open){
  const res = await fetch('api_open_gate.php', {
    method:'POST',
    headers:{'Content-Type':'application/json'},
    body: JSON.stringify({manual: true, open: open ? 1 : 0})
  });
  const data = await res.json();
  alert(data.message);
}
document.addEventListener('DOMContentLoaded', ()=>render());
</script>
</body>
</html>
