@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Panel de Administrador</h2>

    <div class="row">
        <!-- Productos -->
        <div class="col-md-4 mb-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h4 class="card-title">Gestión de Productos</h4>
                    <p class="card-text">Agregar, editar y eliminar productos.</p>
                    <a href="{{ route('admin.productos.index') }}" class="btn btn-primary w-100">Ir a Productos</a>
                </div>
            </div>
        </div>

        <!-- Clientes -->
        <div class="col-md-4 mb-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h4 class="card-title">Gestión de Clientes</h4>
                    <p class="card-text">Agregar, editar y eliminar clientes.</p>
                    <a href="{{ route('admin.clientes.index') }}" class="btn btn-success w-100">Ir a Clientes</a>
                </div>
            </div>
        </div>

        <!-- Ventas -->
        <div class="col-md-4 mb-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h4 class="card-title">Gestión de Ventas</h4>
                    <p class="card-text">Ver todas las ventas registradas y detalles.</p>
                    <a href="{{ route('admin.ventas.index') }}" class="btn btn-info w-100">Ir a Ventas</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
