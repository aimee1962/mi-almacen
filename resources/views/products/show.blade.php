<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h1 class="mb-4">📋 Detalle del Producto</h1>

        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5>Nombre</h5>
                        <p>{{ $product->name }}</p>

                        <h5>Precio</h5>
                        <p>${{ number_format($product->price, 2) }}</p>

                        <h5>Stock</h5>
                        <p><span
                                class="badge @if($product->stock <= $product->min_stock) bg-danger @elseif($product->stock >= $product->max_stock) bg-success @else bg-secondary @endif">{{ $product->stock }}</span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h5>Stock Mínimo</h5>
                        <p>{{ $product->min_stock ?? 'No definido' }}</p>

                        <h5>Stock Máximo</h5>
                        <p>{{ $product->max_stock ?? 'No definido' }}</p>

                        <h5>Categoría</h5>
                        <p>{{ $product->category->name ?? 'Sin categoría' }}</p>

                        <h5>Unidad</h5>
                        <p>{{ $product->unit->name ?? 'Sin unidad' }}</p>
                    </div>
                </div>

                <h5>Descripción</h5>
                <p>{{ $product->description ?? 'Sin descripción' }}</p>

                @if($product->image)
                    <h5>Imagen</h5>
                    <img src="{{ asset('images/products/' . $product->image) }}" alt="Imagen" width="200">
                @endif
            </div>
            <div class="card-footer">
                <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">Editar</a>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Volver</a>
            </div>
        </div>
    </div>
</body>

</html>