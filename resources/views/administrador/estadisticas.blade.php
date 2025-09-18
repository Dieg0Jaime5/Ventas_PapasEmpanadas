@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2>Estadísticas del Administrador</h2>

    <div class="row mt-4">
        <!-- Producto más vendido últimos 3 días -->
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5>Producto más vendido (últimos 3 días)</h5>
                    <h4 class="text-primary mt-2">
                        {{ $productoMasVendido ? $productoMasVendido->nombre : 'Ninguno' }}
                    </h4>
                    <p>Cantidad vendida: {{ $productoMasVendido ? $productoMasVendido->total_vendido : 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Total ventas vitrina -->
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5>Total ventas Vitrina</h5>
                    <h4 class="text-success mt-2">${{ number_format($totalVitrina,2) }}</h4>
                </div>
            </div>
        </div>

        <!-- Total ventas factura -->
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h5>Total ventas Factura</h5>
                    <h4 class="text-info mt-2">${{ number_format($totalFactura,2) }}</h4>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
