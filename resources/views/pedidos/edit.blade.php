<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Pedido</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f6f6f6; margin: 0; padding: 20px; }
        .container { max-width: 660px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 1.5rem; }
        .button { display: inline-block; padding: 0.6rem 1rem; border-radius: 5px; text-decoration: none; color: #fff; background: #4a76ff; border: none; font-size: 0.9rem; }
        .button-secondary { background: #6c757d; }
        .alert { background: #d1ecf1; border: 1px solid #bee5eb; color: #0c5460; padding: 10px; margin-bottom: 15px; border-radius: 5px; }
        .error { background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 10px; margin-bottom: 15px; border-radius: 5px; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 6px; font-weight: bold; }
        input, select { width: 100%; padding: 0.7rem; border: 1px solid #cfd8dc; border-radius: 5px; font-size: 0.95rem; }
        input:focus, select:focus { border-color: #4a76ff; outline: none; }
        .actions { display: flex; gap: 10px; align-items: center; margin-top: 1rem; }
        .actions button { border: none; background: #0f62fe; color: white; padding: 0.65rem 1rem; border-radius: 5px; font-weight: 600; cursor: pointer; }
        .actions button:hover { background: #084ec1; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Editar Pedido #{{ $pedido->id }}</h1>
            <a href="{{ route('pedidos.index') }}" class="button button-secondary">Volver a lista</a>
        </div>

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pedidos.update', $pedido->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="cliente">Cliente</label>
                <input type="text" id="cliente" name="cliente" value="{{ old('cliente', $pedido->cliente) }}" required maxlength="255">
            </div>

            <div class="form-group">
                <label for="cantidad">Cantidad</label>
                <input type="number" id="cantidad" name="cantidad" value="{{ old('cantidad', $pedido->cantidad) }}" required min="1">
            </div>

            <div class="form-group">
                <label for="estado">Estado</label>
                <select id="estado" name="estado" required>
                    @foreach(['Pendiente', 'En ruta', 'Entregadas', 'Cancelado'] as $estado)
                        <option value="{{ $estado }}" {{ old('estado', $pedido->estado) === $estado ? 'selected' : '' }}>{{ $estado }}</option>
                    @endforeach
                </select>
            </div>

            <div class="actions">
                <button type="submit">Guardar cambios</button>
                <a href="{{ route('pedidos.index') }}" class="button button-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>
