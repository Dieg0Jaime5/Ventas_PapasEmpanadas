<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\Venta;
use App\Models\DetalleVenta;

class VentaController extends Controller
{
        public function index()
    {
        // Traer productos por categoría
        $empanadas = \App\Models\Producto::where('categoria', 'Empanada')->get();
        $papas = \App\Models\Producto::where('categoria', 'Papa')->get();

        return view('pos.ventaRapida', compact('empanadas', 'papas'));
    }


    public function store(Request $request)
    {
        $cliente = null;

        // Si es venta con factura, registramos/verificamos cliente
        if ($request->tipo == 'factura') {
            $cliente = Cliente::firstOrCreate(
                ['correo' => $request->cliente_correo],
                ['nombre' => $request->cliente_nombre, 'telefono' => $request->cliente_telefono]
            );
        }

        // Creamos la venta
        $venta = Venta::create([
            'cliente_id' => $cliente ? $cliente->id : null,
            'total' => $request->total
        ]);

        // Guardamos los productos de la factura
        foreach ($request->productos as $producto) {
            DetalleVenta::create([
                'venta_id' => $venta->id,
                'producto_id' => $producto['id'],
                'cantidad' => $producto['cantidad'],
                'subtotal' => $producto['subtotal']
            ]);

            // Reducimos stock
            $prod = Producto::find($producto['id']);
            $prod->stock -= $producto['cantidad'];
            $prod->save();
        }

        return response()->json(['success' => true, 'venta_id' => $venta->id]);
    }
}
