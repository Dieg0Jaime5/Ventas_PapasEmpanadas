@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Ventas</h2>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Fecha</th>
                <th>Total</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ventas as $venta)
            <tr>
                <td>{{ $venta->id }}</td>
                <td>{{ $venta->cliente ? $venta->cliente->nombre : 'Genérico' }}</td>
                <td>{{ $venta->fecha }}</td>
                <td>${{ number_format($venta->total,2) }}</td>
                <td>
                    <a href="{{ route('admin.ventas.show', $venta->id) }}" class="btn btn-sm btn-info">Ver</a>
                    <a href="{{ route('admin.ventas.index', ['tipo'=>'vitrina']) }}" class="btn btn-success btn-sm">Vitrina</a>
                    <a href="{{ route('admin.ventas.index', ['tipo'=>'factura']) }}" class="btn btn-info btn-sm">Factura</a>
                    <a href="{{ route('admin.ventas.index') }}" class="btn btn-secondary btn-sm">Todas</a>

                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
