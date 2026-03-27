<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido #{{ $pedido->id }}</title>
    <style>
        body{font-family:Arial, sans-serif;background:#f5f6fa;color:#1f2937;margin:0;padding:0;}
        .container{max-width:760px;margin:2rem auto;padding:1rem;}
        .card{background:#fff;border:1px solid #e5e7eb;padding:1rem;border-radius:.5rem;}
        .btn{display:inline-block;padding:.5rem .9rem;text-decoration:none;border-radius:.35rem;border:1px solid #3b82f6;background:#3b82f6;color:#fff;font-weight:600;}
        .btn-grey{background:#6b7280;border-color:#6b7280;}
        .field{margin:.5rem 0;}
        .label{font-weight:700;color:#374151;}
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>Pedido #{{ $pedido->id }}</h1>
            <p>
                <a class="btn btn-grey" href="{{ route('pedidos.index') }}">Volver</a>
                <a class="btn" href="{{ route('pedidos.edit', $pedido) }}">Editar</a>
            </p>

            <div class="field"><span class="label">Cliente:</span> {{ $pedido->cliente }}</div>
            <div class="field"><span class="label">Cantidad:</span> {{ $pedido->cantidad }}</div>
            <div class="field"><span class="label">Estado:</span> {{ $pedido->estado }}</div>
            <div class="field"><span class="label">Creado:</span> {{ $pedido->created_at->format('Y-m-d H:i') }}</div>
            <div class="field"><span class="label">Actualizado:</span> {{ $pedido->updated_at->format('Y-m-d H:i') }}</div>
        </div>
    </div>
</body>
</html>
