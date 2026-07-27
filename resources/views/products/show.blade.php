@extends('layouts.app')

@section('title', 'Detalle de Producto')

@section('content')
    <div class="row">
        <!-- Columna izquierda: Datos del producto -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4><i class="fas fa-box"></i> {{ $product->name }}</h4>
                </div>
                <div class="card-body">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid mb-3" alt="{{ $product->name }}">
                    @else
                        <div class="alert alert-secondary">Sin imagen</div>
                    @endif

                    <p><strong>Categoría:</strong> {{ $product->category->name ?? 'N/A' }}</p>
                    <p><strong>Unidad:</strong> {{ $product->unit->name ?? 'N/A' }}
                        ({{ $product->unit->abbreviation ?? '' }})</p>
                    <p><strong>Precio:</strong> ${{ number_format($product->price, 2) }}</p>
                    <p><strong>Stock actual:</strong> {{ $product->stock }} {{ $product->unit->abbreviation ?? '' }}</p>
                    <p><strong>Descripción:</strong> {{ $product->description ?? 'Sin descripción' }}</p>
                    <p><strong>Fecha de creación:</strong> {{ $product->created_at->format('d/m/Y H:i') }}</p>
                    <p><strong>Última actualización:</strong> {{ $product->updated_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>

        <!-- Columna derecha: Historial de movimientos -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5><i class="fas fa-history"></i> Historial de Movimientos</h5>
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Tipo</th>
                                <th>Cantidad</th>
                                <th>Origen/Destino</th>
                                <th>Usuario</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($product->stockMovements as $movement)
                                <tr>
                                    <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <span class="badge {{ $movement->type == 'entrada' ? 'bg-success' : 'bg-danger' }}">
                                            {{ $movement->type == 'entrada' ? 'Entrada' : 'Salida' }}
                                        </span>
                                    </td>
                                    <td>{{ $movement->quantity }}</td>
                                    <td>
                                        @if($movement->type == 'entrada')
                                            {{ $movement->origin->nombre ?? 'N/A' }}
                                        @else
                                            {{ $movement->destination->nombre ?? 'N/A' }}
                                        @endif
                                    </td>
                                    <td>{{ $movement->user->name ?? 'N/A' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">No hay movimientos para este producto.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection