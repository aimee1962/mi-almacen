@extends('layouts.app')

@section('title', 'Movimientos de Stock')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>📦 Movimientos de Stock</h1>
        <div>
            <a href="{{ route('products.index') }}" class="btn btn-secondary me-2">
                <i class="fas fa-arrow-left"></i> Volver a Productos
            </a>
            <a href="{{ route('movimientos.entrada') }}" class="btn btn-success">
                <i class="fas fa-arrow-down"></i> Nueva Entrada
            </a>
            <a href="{{ route('movimientos.salida') }}" class="btn btn-danger">
                <i class="fas fa-arrow-up"></i> Nueva Salida
            </a>
        </div>
    </div>

    <!-- Filtros -->
    <form method="GET" action="{{ route('movimientos.index') }}" class="mb-3">
        <div class="row g-2">
            <div class="col-md-3">
                <select name="type" class="form-select">
                    <option value="">Todos los tipos</option>
                    <option value="entrada" {{ request('type') == 'entrada' ? 'selected' : '' }}>Entrada</option>
                    <option value="salida" {{ request('type') == 'salida' ? 'selected' : '' }}>Salida</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="product_id" class="form-select">
                    <option value="">Todos los productos</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filtrar</button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('movimientos.index') }}" class="btn btn-secondary w-100">Limpiar</a>
            </div>
        </div>
    </form>

    <!-- Tabla de movimientos -->
    <div class="table-responsive">
        <table class="table table-striped table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Producto</th>
                    <th>Tipo</th>
                    <th>Cantidad</th>
                    <th>Origen/Destino</th>
                    <th>Usuario</th>
                    <th>Notas</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                @forelse($movements as $movement)
                    <tr>
                        <td>{{ $movement->id }}</td>
                        <td>{{ $movement->product->name ?? 'N/A' }}</td>
                        <td>
                            <span class="badge {{ $movement->type == 'entrada' ? 'bg-success' : 'bg-danger' }}">
                                {{ $movement->type == 'entrada' ? 'Entrada' : 'Salida' }}
                            </span>
                        </td>
                        <td>{{ $movement->quantity }}</td>
                        <td>
                            @if($movement->type == 'entrada')
                                @if($movement->origin_type && $movement->origin)
                                    Proveedor: {{ $movement->origin->nombre ?? 'N/A' }}
                                @else
                                    N/A
                                @endif
                            @else
                                @if($movement->destination_type && $movement->destination)
                                    Punto Venta: {{ $movement->destination->nombre ?? 'N/A' }}
                                @else
                                    N/A
                                @endif
                            @endif
                        </td>
                        <td>{{ $movement->user->name ?? 'N/A' }}</td>
                        <td>{{ $movement->notes ?? '-' }}</td>
                        <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">No hay movimientos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $movements->links() }}
@endsection