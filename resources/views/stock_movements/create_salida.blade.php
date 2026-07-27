@extends('layouts.app')

@section('title', 'Nueva Salida de Stock')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-danger text-white">
                <h4 class="mb-0"><i class="fas fa-arrow-up"></i> Registrar Salida de Stock</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('movimientos.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="type" value="salida">

                    <div class="mb-3">
                        <label for="product_id" class="form-label">Producto</label>
                        <select name="product_id" class="form-select @error('product_id') is-invalid @enderror" required>
                            <option value="">Seleccionar producto</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }} (Stock: {{ $product->stock }})
                                </option>
                            @endforeach
                        </select>
                        @error('product_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="punto_venta_id" class="form-label">Punto de Venta</label>
                        <select name="punto_venta_id" class="form-select @error('punto_venta_id') is-invalid @enderror" required>
                            <option value="">Seleccionar punto de venta</option>
                            @foreach($puntosVenta as $punto)
                                <option value="{{ $punto->id }}" {{ old('punto_venta_id') == $punto->id ? 'selected' : '' }}>
                                    {{ $punto->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('punto_venta_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="quantity" class="form-label">Cantidad</label>
                        <input type="number" name="quantity" class="form-control @error('quantity') is-invalid @enderror" 
                               value="{{ old('quantity') }}" min="1" required>
                        @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Notas</label>
                        <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="3">{{ old('notes') }}</textarea>
                        @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('movimientos.index') }}" class="btn btn-secondary">Volver</a>
                        <button type="submit" class="btn btn-danger">Registrar Salida</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection