@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Venta #{{ $venta->id }}</h2>
    <p><strong>Cliente:</strong> {{ $venta->cliente ? $venta->cliente->nombre : 'Genérico' }}</p>
    <p><strong>Fecha:</strong> {{ $venta->fecha }}</p>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($venta->detalle as $item)
            <tr>
                <td>{{ $item->producto->nombre }}</td>
                <td>{{ $item->cantidad }}</td>
                <td>${{ number_format($item->producto->precio,2) }}</td>
                <td>${{ number_format($item->subtotal,2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <h4>Total: ${{ number_format($venta->total,2) }}</h4>
</div>
@endsection
