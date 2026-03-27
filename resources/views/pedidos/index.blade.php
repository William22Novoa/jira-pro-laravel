<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedidos - Lista</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f5f6fa; color:#1f2937; margin:0; padding:0; }
        .container{max-width:960px;margin:2rem auto;padding:1rem;align-items: center;}
        .card{background:#fff;border:1px solid #e5e7eb;padding:1rem;border-radius:0.5rem;}
        .btn{display:inline-block;padding:.5rem .9rem;text-decoration:none;border-radius:.35rem;border:1px solid #2563eb;background:#3b82f6;color:#fff;font-weight:600; align-items: center;}
        .btn-grey{background:#6b7280;border-color:#6b7280;}
        .btn-danger{background:#ef4444;border-color:#ef4444;}
        table{width:100%;border-collapse:collapse;margin-top:.8rem;align-items: center;}
        th,td{padding:.5rem .65rem;border:1px solid #d1d5db;text-align:center;font-size:.95rem;}
        th{background:#f3f4f6;font-weight:700;}
        .message{padding:.75rem 1rem;border-radius:.4rem;background:#dcfce7;color:#166534;margin-bottom:1rem;border:1px solid #86efac;}
        .error{background:#fee2e2;color:#991b1b;border:1px solid #fecaca;}
        .small{font-size:.85rem;color:#6b7280;}
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>Pedidos</h1>
            <p class="small"><a class="btn btn-grey" href="/">Volver a inicio</a></p>

            @if(session('success'))
                <div class="message">{{ session('success') }}</div>
            @endif

            <p><a class="btn" href="{{ route('pedidos.create') }}">Nuevo pedido</a></p>

            @if($pedidos->isEmpty())
                <p>No hay pedidos registrados.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Cantidad</th>
                            <th>Estado</th>
                            <th>Creado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pedidos as $pedido)
                            <tr>
                                <td>{{ $pedido->id }}</td>
                                <td>{{ $pedido->cliente }}</td>
                                <td>{{ $pedido->cantidad }}</td>
                                <td>
                                    <form action="{{ route('pedidos.updateEstado', $pedido) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('PUT')
                                        <select name="estado" onchange="this.form.submit()" style="padding:0.25rem; border:1px solid #d1d5db; border-radius:0.25rem;">
                                            <option value="Pendiente" {{ $pedido->estado == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                                            <option value="En ruta" {{ $pedido->estado == 'En ruta' ? 'selected' : '' }}>En ruta</option>
                                            <option value="Entregadas" {{ $pedido->estado == 'Entregadas' ? 'selected' : '' }}>Entregadas</option>
                                            <option value="Cancelado" {{ $pedido->estado == 'Cancelado' ? 'selected' : '' }}>Cancelado</option>
                                        </select>
                                    </form>
                                </td>
                                <td>{{ $pedido->created_at->format('Y-m-d H:i') }}</td>
                                <td>
                                    <a class="btn btn-grey" style="margin-right:.35rem;" href="{{ route('pedidos.show', $pedido) }}">Ver</a>
                                    <a class="btn btn-grey" style="margin-right:.35rem;" href="{{ route('pedidos.edit', $pedido) }}">Editar</a>
                                    <form action="{{ route('pedidos.destroy', $pedido) }}" method="POST" style="display:inline-block; margin:0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Eliminar pedido #{{ $pedido->id }}?');">Borrar</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <h2 style="margin-top:1.5rem;">Sumatoria de cantidades por estado</h2>
                @if($sumatoriasPorEstado->isEmpty())
                    <p>No hay datos para agrupar por estado.</p>
                @else
                    <table>
                        <thead>
                            <tr>
                                <th>Estado</th>
                                <th>Total Cantidad</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sumatoriasPorEstado as $fila)
                                <tr>
                                    <td>{{ $fila->estado }}</td>
                                    <td>{{ $fila->total_cantidad }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            @endif
        </div>
    </div>
</body>
</html>
