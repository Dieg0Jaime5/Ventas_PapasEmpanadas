@extends('layouts.app')

@section('content')
<h2>Panel de Ventas</h2>

<div class="row">
    <!-- Productos -->
    <div class="col-md-6">
        <h4>Productos</h4>
        <div class="row">
            @foreach($productos as $producto)
                <div class="col-6 mb-3">
                    <div class="card p-3 text-center">
                        <strong>{{ $producto->nombre }}</strong><br>
                        <span>${{ number_format($producto->precio,2) }}</span><br>
                        <button class="btn btn-primary btn-agregar mt-2" data-id="{{ $producto->id }}">
                            Agregar
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Factura -->
    <div class="col-md-6">
        <h4>Factura</h4>
        <table class="table table-bordered" id="tabla-carrito">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cant.</th>
                    <th>Precio</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <tr><td colspan="4" class="text-center text-muted">No hay productos</td></tr>
            </tbody>
        </table>
        <h5>Total: $<span id="total">0.00</span></h5>

        <select class="form-select mb-2" id="cliente_id">
            <option value="">Cliente genérico</option>
            @foreach($clientes as $cliente)
                <option value="{{ $cliente->id }}">{{ $cliente->nombre }}</option>
            @endforeach
        </select>

        <button class="btn btn-success" id="finalizar">Finalizar Venta</button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const token = document.querySelector('meta[name="csrf-token"]').content;
    let carrito = {};

    // Función para actualizar tabla de factura
    function actualizarTabla(){
        let tbody = '';
        let total = 0;
        for(let id in carrito){
            tbody += `<tr>
                <td>${carrito[id].nombre}</td>
                <td class="text-center">${carrito[id].cantidad}</td>
                <td class="text-end">$${carrito[id].precio.toFixed(2)}</td>
                <td class="text-end">$${carrito[id].subtotal.toFixed(2)}</td>
            </tr>`;
            total += carrito[id].subtotal;
        }
        document.querySelector('#tabla-carrito tbody').innerHTML = tbody || 
            `<tr><td colspan="4" class="text-center text-muted">No hay productos</td></tr>`;
        document.querySelector('#total').innerText = total.toFixed(2);
    }

    // Botones Agregar
    document.querySelectorAll('.btn-agregar').forEach(btn=>{
        btn.addEventListener('click', ()=>{
            const producto_id = btn.dataset.id;
            fetch("{{ route('pos.agregarProducto') }}", {
                method:'POST',
                headers:{
                    'X-CSRF-TOKEN': token,
                    'Content-Type':'application/json'
                },
                body: JSON.stringify({producto_id})
            })
            .then(res=>res.json())
            .then(data=>{
                carrito = data;          // Actualiza carrito con la respuesta del servidor
                actualizarTabla();       // Actualiza la tabla inmediatamente
            })
            .catch(err=>console.error(err));
        });
    });

    // Botón Finalizar Venta
    document.querySelector('#finalizar').addEventListener('click', ()=>{
        const cliente_id = document.querySelector('#cliente_id').value;
        fetch("{{ route('pos.finalizarVenta') }}", {
            method:'POST',
            headers:{
                'X-CSRF-TOKEN': token,
                'Content-Type':'application/json'
            },
            body: JSON.stringify({cliente_id})
        })
        .then(res=>res.json())
        .then(data=>{
            if(data.success){
                carrito = {};             // Vaciar carrito
                actualizarTabla();        // Limpiar tabla
                alert(data.success);      // Mensaje de éxito
            } else {
                alert(data.error);
            }
        })
        .catch(err=>console.error(err));
    });
});
</script>
@endsection
