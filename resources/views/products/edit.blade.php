<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h1 class="mb-4">✏️ Editar Producto: {{ $product->name }}</h1>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Nombre *</label>
                    <input type="text" name="name" id="name" class="form-control"
                        value="{{ old('name', $product->name) }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="price" class="form-label">Precio *</label>
                    <input type="number" name="price" id="price" class="form-control" step="0.01"
                        value="{{ old('price', $product->price) }}" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label for="stock" class="form-label">Stock *</label>
                    <input type="number" name="stock" id="stock" class="form-control"
                        value="{{ old('stock', $product->stock) }}" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label for="min_stock" class="form-label">Stock Mínimo</label>
                    <input type="number" name="min_stock" id="min_stock" class="form-control"
                        value="{{ old('min_stock', $product->min_stock ?? 0) }}">
                    <small class="text-muted">Alertar cuando el stock esté por debajo de este valor</small>
                </div>

                <div class="col-md-4 mb-3">
                    <label for="max_stock" class="form-label">Stock Máximo</label>
                    <input type="number" name="max_stock" id="max_stock" class="form-control"
                        value="{{ old('max_stock', $product->max_stock ?? 0) }}">
                    <small class="text-muted">Alertar cuando el stock esté por encima de este valor</small>
                </div>

                <div class="col-md-12 mb-3">
                    <label for="description" class="form-label">Descripción</label>
                    <textarea name="description" id="description" class="form-control"
                        rows="3">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="category_id" class="form-label">Categoría *</label>
                    <select name="category_id" id="category_id" class="form-select" required>
                        <option value="">Seleccione categoría</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="unit_id" class="form-label">Unidad de Medida *</label>
                    <select name="unit_id" id="unit_id" class="form-select" required>
                        <option value="">Seleccione unidad</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}" {{ old('unit_id', $product->unit_id) == $unit->id ? 'selected' : '' }}>
                                {{ $unit->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-12 mb-3">
                    <label for="image" class="form-label">Imagen Actual</label>
                    @if($product->image)
                        <div>
                            <img src="{{ asset('images/products/' . $product->image) }}" alt="Imagen" width="100">
                        </div>
                    @endif
                    <input type="file" name="image" id="image" class="form-control" accept="image/*">
                    <small class="text-muted">Dejar vacío para mantener la imagen actual</small>
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Actualizar Producto</button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</body>

</html>