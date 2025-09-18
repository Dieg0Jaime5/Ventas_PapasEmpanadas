<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Ventas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .producto-card { cursor: pointer; transition: 0.2s; }
        .producto-card:hover { background: #e9ecef; transform: scale(1.05); }
        .factura { background: #fff; border-radius: 10px; padding: 15px; box-shadow: 0 0 10px #ccc; }
    </style>
</head>
<body>
<div class="container py-4">
    <h2 class="text-center mb-4">🍟 Sistema de Ventas - Empanadas y Papas</h2>
    <div class="row">
        <!-- Lista Empanadas -->
        <div class="col-md-3">
            <h4>Empanadas</h4>
            @foreach($empanadas as $producto)
                <div class="card producto-card mb-2" onclick="agregarProducto({{ $producto->id }}, '{{ $producto->nombre }}', {{ $producto->precio }})">
                    <div class="card-body text-center">
                        <h6>{{ $producto->nombre }}</h6>
                        <p>${{ number_format($producto->precio,0) }}</p>
                        <small>Stock: {{ $producto->stock }}</small>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Lista Papas -->
        <div class="col-md-3">
            <h4>Papas</h4>
            @foreach($papas as $producto)
                <div class="card producto-card mb-2" onclick="agregarProducto({{ $producto->id }}, '{{ $producto->nombre }}', {{ $producto->precio }})">
                    <div class="card-body text-center">
                        <h6>{{ $producto->nombre }}</h6>
                        <p>${{ number_format($producto->precio,0) }}</p>
                        <small>Stock: {{ $producto->stock }}</small>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Factura -->
        <div class="col-md-6">
            <h4>Factura</h4>
            <div class="factura">
                <table class="table" id="tablaFactura">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cant</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
                <h5 class="text-end">Total: $<span id="total">0</span></h5>

                <div class="mb-3">
                    <label>Tipo de venta:</label>
                    <select id="tipoVenta" class="form-select">
                        <option value="vitrina">Vitrina</option>
                        <option value="factura">Factura</option>
                    </select>
                </div>

                <div id="clienteForm" style="display:none;">
                    <input type="text" id="clienteNombre" class="form-control mb-2" placeholder="Nombre del cliente">
                    <input type="email" id="clienteCorreo" class="form-control mb-2" placeholder="Correo del cliente">
                    <input type="text" id="clienteTelefono" class="form-control mb-2" placeholder="Teléfono">
                </div>

                <button class="btn btn-success w-100" onclick="guardarVenta()">💾 Guardar Venta</button>
            </div>
        </div>
    </div>
</div>

<script>
    let productos = [];
    function agregarProducto(id, nombre, precio) {
        let producto = productos.find(p => p.id === id);
        if(producto){
            producto.cantidad++;
            producto.subtotal = producto.cantidad * precio;
        }else{
            productos.push({id, nombre, precio, cantidad: 1, subtotal: precio});
        }
        renderFactura();
    }

    function renderFactura(){
        let tbody = document.querySelector("#tablaFactura tbody");
        tbody.innerHTML = "";
        let total = 0;
        productos.forEach(p => {
            tbody.innerHTML += `<tr>
                <td>${p.nombre}</td>
                <td>${p.cantidad}</td>
                <td>$${p.subtotal}</td>
            </tr>`;
            total += p.subtotal;
        });
        document.getElementById("total").innerText = total;
    }

    document.getElementById("tipoVenta").addEventListener("change", function(){
        document.getElementById("clienteForm").style.display = this.value === "factura" ? "block" : "none";
    });

    function guardarVenta(){
        let tipo = document.getElementById("tipoVenta").value;
        let cliente_nombre = document.getElementById("clienteNombre").value;
        let cliente_correo = document.getElementById("clienteCorreo").value;
        let cliente_telefono = document.getElementById("clienteTelefono").value;
        let total = document.getElementById("total").innerText;

        fetch("{{ route('ventas.store') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                tipo,
                cliente_nombre,
                cliente_correo,
                cliente_telefono,
                total,
                productos
            })
        })
        .then(res => res.json())
        .then(data => {
            alert("✅ Venta guardada correctamente!");
            location.reload();
        });
    }
</script>
</body>
</html>
