@extends('layouts.app')

@section('header_title', 'Ventas')
@section('header_subtitle', 'Nueva Venta / Historial')

@push('styles')
<style>
    .tabs {
        display: flex;
        gap: 6px;
        margin-bottom: 18px;
        border-bottom: 1px solid var(--border);
        padding-bottom: 10px;
    }
    .tab-btn {
        background: var(--white);
        border: 1px solid var(--border);
        padding: 9px 18px;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
        color: var(--text-muted);
    }
    .tab-btn.active {
        background: var(--forest);
        color: var(--white);
        border-color: var(--forest);
    }

    .pos-grid {
        display: grid;
        grid-template-columns: 1fr 350px;
        gap: 22px;
        align-items: start;
    }
    .card-box {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 22px;
        box-shadow: var(--shadow-sm);
    }

    /* Buscador Autocompletado */
    .autocomplete-container {
        position: relative;
        flex: 1;
    }
    .search-row {
        display: flex;
        gap: 10px;
        align-items: center;
    }
    .search-input {
        width: 100%;
        height: 46px;
        padding: 0 16px 0 42px;
        border: 2px solid var(--forest);
        border-radius: 12px;
        font-size: 14px;
        background: #FAFAF7;
    }
    .search-input:focus {
        outline: none;
        background: var(--white);
        box-shadow: 0 0 0 4px var(--sage-bg);
    }
    .search-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--forest);
        pointer-events: none;
    }
    .autocomplete-dropdown {
        position: absolute;
        top: 52px;
        left: 0;
        right: 0;
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 14px;
        box-shadow: 0 14px 32px rgba(0,0,0,0.14);
        max-height: 280px;
        overflow-y: auto;
        z-index: 999;
        display: none;
    }
    .ac-item {
        padding: 12px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        border-bottom: 1px solid #F1F3EE;
        transition: background 0.15s;
    }
    .ac-item:hover, .ac-item.selected {
        background: var(--sage-bg);
    }
    .ac-code {
        background: var(--forest);
        color: var(--white);
        font-size: 11px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 6px;
        margin-right: 8px;
    }
    .ac-price { font-weight: 700; color: var(--forest-dark); }
    .ac-stock { font-size: 12px; color: var(--text-muted); }

    .btn-orange {
        height: 46px;
        background: #D97706;
        color: var(--white);
        border: none;
        border-radius: 12px;
        padding: 0 22px;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
    }
    .btn-orange:hover { background: #B45309; }

    table { width: 100%; border-collapse: collapse; margin-top: 14px; }
    th { text-align: left; font-size: 12px; text-transform: uppercase; color: var(--text-muted); padding: 11px; border-bottom: 1px solid var(--border); }
    td { padding: 12px 11px; font-size: 13.5px; border-bottom: 1px solid #F1F3EE; }

    /* Panel derecho Datos de la Venta */
    .field-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
        gap: 10px;
    }
    .field-row label { font-size: 13px; font-weight: 600; color: var(--text-main); }
    .field-row select, .field-row input {
        width: 190px;
        height: 38px;
        padding: 0 10px;
        border: 1.5px solid var(--border);
        border-radius: 10px;
        font-size: 13.5px;
        background: #FAFAF7;
    }
    .total-box {
        background: #F4F5F0;
        border: 1.5px solid var(--border);
        border-radius: 14px;
        padding: 16px;
        text-align: right;
        margin: 18px 0;
    }
    .total-box strong { font-size: 30px; color: var(--forest-dark); }
    .btn-save {
        width: 100%;
        height: 46px;
        background: var(--forest);
        color: var(--white);
        border: none;
        border-radius: 12px;
        font-size: 14.5px;
        font-weight: 700;
        cursor: pointer;
        margin-bottom: 10px;
    }
    .btn-save:hover { background: var(--forest-dark); }
    .btn-clear {
        width: 100%;
        height: 40px;
        background: var(--white);
        color: var(--text-main);
        border: 1.5px solid var(--border);
        border-radius: 12px;
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
    }
    .btn-clear:hover { background: #F7F6ED; }
    .qty-control {
        width: 64px;
        height: 32px;
        text-align: center;
        border: 1px solid var(--border);
        border-radius: 8px;
        font-weight: 600;
    }
</style>
@endpush

@section('content')
    <div class="tabs">
        <button type="button" class="tab-btn active" id="tabNuevaBtn" onclick="switchTab('nueva')">Nueva Venta</button>
        <button type="button" class="tab-btn" id="tabHistBtn" onclick="switchTab('historial')">Historial de Ventas</button>
    </div>

    <!-- PESTAÑA 1: NUEVA VENTA CON AUTOCOMPLETADO -->
    <div id="vistaNueva">
        <form action="{{ route('ventas.store') }}" method="POST" id="formVenta">
            @csrf
            <div class="pos-grid">
                <div style="display:flex; flex-direction:column; gap:20px;">
                    <div class="card-box">
                        <label style="display:block; font-size:13.5px; font-weight:700; margin-bottom:10px;">Escanear / Buscar Producto</label>
                        <div class="search-row">
                            <div class="autocomplete-container">
                                <span class="search-icon">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                                </span>
                                <input type="text" id="buscadorProducto" class="search-input" placeholder="Escribe el nombre o escanea el código (ej. Minerva, ART001)..." autocomplete="off">
                                <div id="dropdownResultados" class="autocomplete-dropdown"></div>
                            </div>
                            <button type="button" class="btn-orange" onclick="agregarPrimerResultado()">Agregar</button>
                        </div>
                    </div>

                    <div class="card-box" style="min-height: 340px;">
                        <h3 style="font-size:15px; margin-bottom:10px;">Productos en la venta (<span id="contadorItems">0</span>)</h3>
                        <table>
                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Producto</th>
                                    <th>Precio</th>
                                    <th>Cantidad</th>
                                    <th>Importe</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="carritoBody">
                                <tr>
                                    <td colspan="6" style="text-align:center; color:var(--text-muted); padding:60px 20px;">
                                        <strong>No hay productos en la venta</strong><br>
                                        <span style="font-size:12.5px;">Escanea el código de barras o escribe el nombre del producto arriba para autocompletar.</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Datos de la venta -->
                <div class="card-box">
                    <h3 style="font-size:16px; margin-bottom:18px; padding-bottom:10px; border-bottom:1px solid var(--border);">Datos de la venta</h3>

                    <div class="field-row">
                        <label>Fecha</label>
                        <span style="font-size:13.5px; font-weight:600;">{{ now()->format('d/m/Y') }}</span>
                    </div>

                    <div class="field-row">
                        <label>Cliente</label>
                        <select name="idCliente">
                            @foreach($clientes as $cli)
                                <option value="{{ $cli->idCliente }}">{{ $cli->nombre }} {{ $cli->apellido }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field-row">
                        <label>Método de pago</label>
                        <select name="metodo_pago">
                            @foreach($tiposPago as $tp)
                                <option value="{{ $tp->nombre }}">{{ $tp->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div style="margin-top:18px;">
                        <label style="font-size:13px; font-weight:700;">Total de la venta</label>
                        <div class="total-box">
                            <strong id="txtTotal">$ 0.00</strong>
                        </div>
                    </div>

                    <div style="display:flex; flex-direction:column; align-items:center; gap:10px; margin-bottom:20px;">
                        <label style="font-size:13px; font-weight:700;">Monto recibido</label>
                        <input type="number" step="0.01" name="monto_recibido" id="txtPago" placeholder="0.00" required oninput="calcularCambio()" style="width:140px; height:42px; text-align:center; border:1.5px solid var(--border); border-radius:10px; font-size:16px; font-weight:700;">

                        <label style="font-size:13px; font-weight:700;">Cambio</label>
                        <input type="text" id="txtCambio" readonly value="$ 0.00" style="width:140px; height:38px; text-align:center; background:#F4F5F0; border:1px solid var(--border); border-radius:10px; font-weight:700; color:var(--forest);">
                    </div>

                    <button type="submit" class="btn-save">Guardar Venta</button>
                    <button type="button" class="btn-clear" onclick="limpiarVenta()">Limpiar Venta</button>
                </div>
            </div>
        </form>
    </div>

    <!-- PESTAÑA 2: HISTORIAL DE VENTAS -->
    <div id="vistaHistorial" style="display:none;">
        <div class="card-box">
            <h3 style="font-size:16px; margin-bottom:14px;">Historial Completo de Ventas</h3>
            <table>
                <thead>
                    <tr>
                        <th>Folio</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Responsable</th>
                        <th>Método</th>
                        <th>Total</th>
                        <th>Recibido</th>
                        <th>Cambio</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($historialVentas as $hv)
                        <tr>
                            <td><strong>{{ $hv->numero_salida }}</strong></td>
                            <td>{{ $hv->fecha }}</td>
                            <td>{{ $hv->cliente->nombre ?? 'Público' }} {{ $hv->cliente->apellido ?? 'General' }}</td>
                            <td>{{ $hv->responsable }}</td>
                            <td>{{ $hv->metodo_pago }}</td>
                            <td><strong>${{ number_format($hv->total, 2) }}</strong></td>
                            <td>${{ number_format($hv->monto_recibido, 2) }}</td>
                            <td>${{ number_format($hv->cambio, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" style="text-align:center; padding:24px; color:var(--text-muted);">No hay ventas registradas todavía.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Catálogo cargado en memoria para autocompletado instantáneo
    const catalogoProductos = @json($productos);
    let carrito = [];
    let totalActual = 0;
    let resultadosFiltrados = [];
    let indiceSeleccionado = -1;

    const inputBuscador = document.getElementById('buscadorProducto');
    const dropdown = document.getElementById('dropdownResultados');

    inputBuscador.addEventListener('input', function() {
        const q = this.value.trim().toLowerCase();
        indiceSeleccionado = -1;

        if (!q) {
            dropdown.style.display = 'none';
            resultadosFiltrados = [];
            return;
        }

        // Coincidencia exacta por código de barras (ideal para lector láser + Enter)
        const exacto = catalogoProductos.find(p => p.codigo && p.codigo.toLowerCase() === q);
        if (exacto && q.length >= 5) {
            agregarAlCarrito(exacto);
            this.value = '';
            dropdown.style.display = 'none';
            return;
        }

        resultadosFiltrados = catalogoProductos.filter(p =>
            (p.nomProd && p.nomProd.toLowerCase().includes(q)) ||
            (p.codigo && p.codigo.toLowerCase().includes(q))
        );

        renderDropdown();
    });

    inputBuscador.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            if (resultadosFiltrados.length > 0) {
                indiceSeleccionado = (indiceSeleccionado + 1) % resultadosFiltrados.length;
                renderDropdown();
            }
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            if (resultadosFiltrados.length > 0) {
                indiceSeleccionado = (indiceSeleccionado - 1 + resultadosFiltrados.length) % resultadosFiltrados.length;
                renderDropdown();
            }
        } else if (e.key === 'Enter') {
            e.preventDefault();
            if (indiceSeleccionado >= 0 && resultadosFiltrados[indiceSeleccionado]) {
                seleccionarProducto(resultadosFiltrados[indiceSeleccionado].idEntrada);
            } else if (resultadosFiltrados.length > 0) {
                seleccionarProducto(resultadosFiltrados[0].idEntrada);
            }
        }
    });

    document.addEventListener('click', function(e) {
        if (!e.target.closest('.autocomplete-container')) {
            dropdown.style.display = 'none';
        }
    });

    function renderDropdown() {
        if (resultadosFiltrados.length === 0) {
            dropdown.innerHTML = '<div style="padding:14px; color:var(--text-muted); font-size:13px;">No se encontraron productos coincidentes.</div>';
            dropdown.style.display = 'block';
            return;
        }

        dropdown.innerHTML = resultadosFiltrados.map((p, idx) => `
            <div class="ac-item ${idx === indiceSeleccionado ? 'selected' : ''}" onclick="seleccionarProducto(${p.idEntrada})">
                <div>
                    <span class="ac-code">${p.codigo || 'S/C'}</span>
                    <strong>${p.nomProd}</strong>
                    <div class="ac-stock">Disponible: ${p.stock} unidades</div>
                </div>
                <div class="ac-price">$${parseFloat(p.precioVenta).toFixed(2)}</div>
            </div>
        `).join('');
        dropdown.style.display = 'block';
    }

    function seleccionarProducto(idEntrada) {
        const prod = catalogoProductos.find(p => p.idEntrada == idEntrada);
        if (prod) {
            agregarAlCarrito(prod);
        }
        inputBuscador.value = '';
        dropdown.style.display = 'none';
        inputBuscador.focus();
    }

    function agregarPrimerResultado() {
        if (resultadosFiltrados.length > 0) {
            seleccionarProducto(resultadosFiltrados[0].idEntrada);
        } else {
            inputBuscador.focus();
        }
    }

    function agregarAlCarrito(prod) {
        const existente = carrito.find(item => item.id == prod.idEntrada);
        if (existente) {
            if (existente.cantidad + 1 > prod.stock) {
                alert('Stock máximo alcanzado (' + prod.stock + ' unidades).');
                return;
            }
            existente.cantidad += 1;
        } else {
            carrito.push({
                id: prod.idEntrada,
                codigo: prod.codigo || '',
                nombre: prod.nomProd,
                precio: parseFloat(prod.precioVenta),
                stock: parseInt(prod.stock),
                cantidad: 1
            });
        }
        renderCarrito();
    }

    function cambiarCantidad(index, nuevaCant) {
        nuevaCant = parseInt(nuevaCant);
        if (isNaN(nuevaCant) || nuevaCant <= 0) {
            eliminarItem(index);
            return;
        }
        if (nuevaCant > carrito[index].stock) {
            alert('Stock disponible: ' + carrito[index].stock);
            nuevaCant = carrito[index].stock;
        }
        carrito[index].cantidad = nuevaCant;
        renderCarrito();
    }

    function eliminarItem(index) {
        carrito.splice(index, 1);
        renderCarrito();
    }

    function limpiarVenta() {
        carrito = [];
        document.getElementById('txtPago').value = '';
        renderCarrito();
    }

    function renderCarrito() {
        const tbody = document.getElementById('carritoBody');
        document.getElementById('contadorItems').innerText = carrito.length;
        tbody.innerHTML = '';
        totalActual = 0;

        if (carrito.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" style="text-align:center; color:var(--text-muted); padding:60px 20px;">
                        <strong>No hay productos en la venta</strong><br>
                        <span style="font-size:12.5px;">Escanea el código de barras o escribe el nombre del producto arriba para autocompletar.</span>
                    </td>
                </tr>`;
        }

        carrito.forEach((item, index) => {
            const importe = item.precio * item.cantidad;
            totalActual += importe;

            tbody.innerHTML += `
                <tr>
                    <td><span class="ac-code">${item.codigo}</span></td>
                    <td>
                        <strong>${item.nombre}</strong>
                        <input type="hidden" name="items[${index}][idProducto]" value="${item.id}">
                    </td>
                    <td>$${item.precio.toFixed(2)}</td>
                    <td>
                        <input type="number" name="items[${index}][cantidad]" class="qty-control" value="${item.cantidad}" min="1" max="${item.stock}" onchange="cambiarCantidad(${index}, this.value)">
                    </td>
                    <td><strong>$${importe.toFixed(2)}</strong></td>
                    <td>
                        <button type="button" onclick="eliminarItem(${index})" style="color:#DC2626; background:#FEF2F2; border:none; width:28px; height:28px; border-radius:8px; cursor:pointer; font-weight:bold;">✕</button>
                    </td>
                </tr>`;
        });

        document.getElementById('txtTotal').innerText = '$ ' + totalActual.toFixed(2);
        calcularCambio();
    }

    function calcularCambio() {
        const pago = parseFloat(document.getElementById('txtPago').value) || 0;
        const cambio = pago - totalActual;
        document.getElementById('txtCambio').value = cambio >= 0 ? '$ ' + cambio.toFixed(2) : 'Insuficiente';
    }

    function switchTab(tab) {
        document.getElementById('vistaNueva').style.display = tab === 'nueva' ? 'block' : 'none';
        document.getElementById('vistaHistorial').style.display = tab === 'historial' ? 'block' : 'none';
        document.getElementById('tabNuevaBtn').classList.toggle('active', tab === 'nueva');
        document.getElementById('tabHistBtn').classList.toggle('active', tab === 'historial');
    }
</script>
@endpush
