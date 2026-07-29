<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Unit;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with(['category', 'unit'])->get();
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $units = Unit::all();
        return view('products.create', compact('categories', 'units'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'nullable|integer|min:0',
            'max_stock' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'unit_id' => 'required|exists:units,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Validación: max_stock debe ser mayor que min_stock
        if ($request->min_stock !== null && $request->max_stock !== null) {
            if ($request->max_stock <= $request->min_stock) {
                return back()
                    ->withInput()
                    ->withErrors(['max_stock' => 'El stock máximo debe ser mayor al stock mínimo.']);
            }
        }

        // Procesar imagen si existe
        $data = $request->all();
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/products'), $imageName);
            $data['image'] = $imageName;
        }

        Product::create($data);

        return redirect()
            ->route('products.index')
            ->with('success', 'Producto creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $product->load(['category', 'unit', 'stockMovements']);
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        $units = Unit::all();
        return view('products.edit', compact('product', 'categories', 'units'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'nullable|integer|min:0',
            'max_stock' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'unit_id' => 'required|exists:units,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Validación: max_stock debe ser mayor que min_stock
        if ($request->min_stock !== null && $request->max_stock !== null) {
            if ($request->max_stock <= $request->min_stock) {
                return back()
                    ->withInput()
                    ->withErrors(['max_stock' => 'El stock máximo debe ser mayor al stock mínimo.']);
            }
        }

        $data = $request->all();

        // Procesar imagen si se sube una nueva
        if ($request->hasFile('image')) {
            // Eliminar imagen anterior si existe
            if ($product->image && file_exists(public_path('images/products/' . $product->image))) {
                unlink(public_path('images/products/' . $product->image));
            }

            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/products'), $imageName);
            $data['image'] = $imageName;
        }

        $product->update($data);

        return redirect()
            ->route('products.index')
            ->with('success', 'Producto actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        // Eliminar imagen si existe
        if ($product->image && file_exists(public_path('images/products/' . $product->image))) {
            unlink(public_path('images/products/' . $product->image));
        }

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Producto eliminado exitosamente.');
    }

    /**
     * Productos con stock bajo (stock <= min_stock)
     */
    /**
     * Productos con stock bajo (stock <= min_stock)
     */
    public function lowStock()
    {
        $products = Product::with(['category', 'unit'])
            ->whereNotNull('min_stock')
            ->whereColumn('stock', '<=', 'min_stock')
            ->get();

        return view('products.low-stock', compact('products'));
    }

    /**
     * Productos con stock alto (stock >= max_stock)
     */
    public function highStock()
    {
        $products = Product::with(['category', 'unit'])
            ->whereNotNull('max_stock')
            ->whereColumn('stock', '>=', 'max_stock')
            ->get();

        return view('products.high-stock', compact('products'));
    }
    /**
     * Filtrar productos por rango de stock
     */
    public function filterByStock(Request $request)
    {
        $request->validate([
            'min' => 'nullable|integer|min:0',
            'max' => 'nullable|integer|min:0',
        ]);

        $query = Product::with(['category', 'unit']);

        if ($request->has('min') && $request->min !== null) {
            $query->where('stock', '>=', $request->min);
        }

        if ($request->has('max') && $request->max !== null) {
            $query->where('stock', '<=', $request->max);
        }

        $products = $query->get();

        return view('products.filter-stock', compact('products'));
    }
}