<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Cliente;
use App\Models\Venta;
use App\Models\DetalleVenta;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    // ================== PRODUCTOS ==================
    public function indexProductos()
    {
        $productos = Producto::all();
        return view('productos.index', compact('productos'));
    }

    public function createProducto()
    {
        return view('admin.productos.create');
    }

    public function storeProducto(Request $request)
    {
        Producto::create($request->all());
        return redirect()->route('admin.productos.index')->with('success','Producto agregado');
    }

    public function editProducto($id)
    {
        $producto = Producto::findOrFail($id);
        return view('admin.productos.edit', compact('producto'));
    }

    public function updateProducto(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);
        $producto->update($request->all());
        return redirect()->route('admin.productos.index')->with('success','Producto actualizado');
    }

    public function destroyProducto($id)
    {
        $producto = Producto::findOrFail($id);
        $producto->delete();
        return redirect()->route('admin.productos.index')->with('success','Producto eliminado');
    }

    // ================== CLIENTES ==================
    public function indexClientes()
    {
        $clientes = Cliente::all();
        return view('clientes.index', compact('clientes'));
    }

    public function createCliente()
    {
        return view('clientes.create');
    }

    public function storeCliente(Request $request)
    {
        // dd($request->all());
        Cliente::create($request->all());
        return redirect()->route('clientes.index')->with('success','Cliente agregado');
    }

    public function editCliente($id)
    {
        $cliente = Cliente::findOrFail($id);
        return view('admin.clientes.edit', compact('cliente'));
    }

    public function updateCliente(Request $request, $id)
    {
        $cliente = Cliente::findOrFail($id);
        $cliente->update($request->all());
        return redirect()->route('admin.clientes.index')->with('success','Cliente actualizado');
    }

    public function destroyCliente($id)
    {
        $cliente = Cliente::findOrFail($id);
        $cliente->delete();
        return redirect()->route('admin.clientes.index')->with('success','Cliente eliminado');
    }

    // ================== VENTAS ==================
    public function indexVentas(Request $request)
    {
        $tipo = $request->get('tipo', null); // 'vitrina' o 'factura'
        $query = Venta::with('cliente')->orderBy('fecha','desc');

        if($tipo && in_array($tipo,['vitrina','factura'])){
            $query->where('tipo',$tipo);
        }

        $ventas = $query->get();

        return view('ventas.index', compact('ventas','tipo'));
    }

    public function showVenta($id)
    {
        $venta = Venta::with(['cliente','detalleVentas.producto'])->findOrFail($id);
        return view('admin.ventas.show', compact('venta'));
    }

    // ================== ESTADÍSTICAS ==================
    public function estadisticas()
    {
        // Productos más vendidos últimos 3 días
        $productos = DB::table('detalle_ventas')
            ->join('ventas','detalle_ventas.venta_id','=','ventas.id')
            ->join('productos','detalle_ventas.producto_id','=','productos.id')
            ->select('productos.nombre', DB::raw('SUM(detalle_ventas.cantidad) as total_vendidos'))
            ->where('ventas.fecha','>=', now()->subDays(3))
            ->groupBy('productos.nombre')
            ->orderByDesc('total_vendidos')
            ->get();

        return view('admin.estadisticas', compact('productos'));
    }
}
