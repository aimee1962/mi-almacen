<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Proveedor;
use App\Models\PuntoVenta;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $query = StockMovement::with(['product', 'user', 'origin', 'destination']);

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        $movements = $query->latest()->paginate(15);
        $products = Product::all();

        return view('stock_movements.index', compact('movements', 'products'));
    }

    public function createEntrada()
    {
        $products = Product::all();
        $proveedores = Proveedor::all();
        return view('stock_movements.create_entrada', compact('products', 'proveedores'));
    }

    public function createSalida()
    {
        $products = Product::all();
        $puntosVenta = PuntoVenta::all();
        return view('stock_movements.create_salida', compact('products', 'puntosVenta'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'type' => 'required|in:entrada,salida',
            'notes' => 'nullable|string',
        ]);

        if ($request->type === 'entrada') {
            $request->validate([
                'proveedor_id' => 'required|exists:proveedores,id',
            ]);
            $origin_type = 'App\\Models\\Proveedor';
            $origin_id = $request->proveedor_id;
            $destination_type = null;
            $destination_id = null;
        } else {
            $request->validate([
                'punto_venta_id' => 'required|exists:puntos_venta,id',
            ]);
            $origin_type = null;
            $origin_id = null;
            $destination_type = 'App\\Models\\PuntoVenta';
            $destination_id = $request->punto_venta_id;
        }

        if ($request->type === 'salida') {
            $product = Product::find($request->product_id);
            if ($product->stock < $request->quantity) {
                return back()->withErrors(['quantity' => 'No hay suficiente stock. Disponible: ' . $product->stock]);
            }
        }

        $movement = StockMovement::create([
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'type' => $request->type,
            'origin_type' => $origin_type,
            'origin_id' => $origin_id,
            'destination_type' => $destination_type,
            'destination_id' => $destination_id,
            'notes' => $request->notes,
            'user_id' => auth()->id(),
        ]);

        $product = Product::find($request->product_id);
        if ($request->type === 'entrada') {
            $product->stock += $request->quantity;
        } else {
            $product->stock -= $request->quantity;
        }
        $product->save();

        return redirect()->route('movimientos.index')->with('success', 'Movimiento registrado exitosamente.');
    }
}