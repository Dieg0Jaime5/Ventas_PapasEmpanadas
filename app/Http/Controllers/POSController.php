<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Cliente;
use App\Models\Venta;
use App\Models\DetalleVenta;

class POSController extends Controller
{
    public function panel()
    {
        $productos = Producto::all();
        $clientes = Cliente::all();
        return view('pos.panel', compact('productos', 'clientes'));
    }

    public function agregarProducto(Request $request)
    {
        $producto = Producto::find($request->producto_id);
        if(!$producto) return response()->json([]);

        $carrito = session()->get('carrito', []);

        if(isset($carrito[$producto->id])){
            $carrito[$producto->id]['cantidad']++;
            $carrito[$producto->id]['subtotal'] = $carrito[$producto->id]['cantidad'] * $carrito[$producto->id]['precio'];
        } else {
            $carrito[$producto->id] = [
                'nombre' => $producto->nombre,
                'precio' => $producto->precio,
                'cantidad' => 1,
                'subtotal' => $producto->precio
            ];
        }

        session(['carrito' => $carrito]);
        return response()->json($carrito);
    }

    public function finalizarVenta(Request $request)
    {
        $carrito = session()->get('carrito', []);
        if(empty($carrito)) return response()->json(['error' => 'El carrito está vacío']);

        $total = array_sum(array_column($carrito, 'subtotal'));

        $venta = Venta::create([
            'cliente_id' => $request->cliente_id ?: null,
            'total' => $total
        ]);

        foreach($carrito as $id => $item){
            DetalleVenta::create([
                'venta_id' => $venta->id,
                'producto_id' => $id,
                'cantidad' => $item['cantidad'],
                'subtotal' => $item['subtotal']
            ]);
        }

        session()->forget('carrito');
        return response()->json(['success' => 'Venta realizada correctamente']);
    }
}
