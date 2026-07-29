<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>📦 Productos</h1>
            <div>
                <a href="{{ route('products.create') }}" class="btn btn-primary">+ Nuevo Producto</a>
                <!-- ESTOS SON LOS BOTONES QUE DEBEN IR EN index.blade.php -->
                <a href="{{ route('movimientos.index') }}" class="btn btn-secondary">📦 Movimientos</a>
                <a href="{{ url('/stock-bajo') }}" class="btn btn-warning">⚠️ Stock Bajo</a>
                <a href="{{ url('/stock-alto') }}" class="btn btn-info">📈 Stock Alto</a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Stock Mínimo</th>
                    <th>Stock Máximo</th>
                    <th>Categoría</th>
                    <th>Unidad</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>${{ number_format($product->price, 2) }}</td>
                        <td>
                            <span
                                class="badge @if($product->stock <= $product->min_stock) bg-danger @elseif($product->stock >= $product->max_stock) bg-success @else bg-secondary @endif">
                                {{ $product->stock }}
                            </span>
                        </td>
                        <td>{{ $product->min_stock ?? 'N/A' }}</td>
                        <td>{{ $product->max_stock ?? 'N/A' }}</td>
                        <td>{{ $product->category->name ?? 'Sin categoría' }}</td>
                        <td>{{ $product->unit->name ?? 'Sin unidad' }}</td>
                        <td>
                            <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-info">Ver</a>
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning">Editar</a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('¿Eliminar este producto?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>