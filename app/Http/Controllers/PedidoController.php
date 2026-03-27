<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::all(); // Obtiene todos los pedidos

        $sumatoriasPorEstado = Pedido::selectRaw("estado, SUM(cantidad) as total_cantidad")
            ->groupBy('estado')
            ->orderBy('estado')
            ->get();

        return view('pedidos.index', compact('pedidos', 'sumatoriasPorEstado'));
    }

    // Muestra el formulario para crear un nuevo pedido
    public function create()
    {
        return view('pedidos.create');
    }

    // Guarda un nuevo pedido en la base de datos
    public function store(Request $request)
    {
        // Validación de los datos del formulario
        $request->validate([
            'cliente' => 'required|string|max:255',
            'cantidad' => 'required|integer|min:1',
        ]);

        // Establece el estado por defecto a 'Pendiente'
        $request->merge(['estado' => 'Pendiente']);

        // Crea el pedido
        Pedido::create($request->all());

        // Redirige a la lista de pedidos con mensaje de éxito
        return redirect()->route('pedidos.index')->with('success', 'Pedido creado correctamente.');
    }

    // Muestra el formulario para editar un pedido existente
    public function edit(Pedido $pedido)
    {
        return view('pedidos.edit', compact('pedido'));
    }

    // Actualiza un pedido en la base de datos
    public function update(Request $request, Pedido $pedido)
    {
        $request->validate([
            'cliente' => 'required|string|max:255',
            'cantidad' => 'required|integer|min:1',
            'estado' => 'required|in:Pendiente,En ruta,Entregadas,Cancelado',
        ]);

        $pedido->update($request->all());

        return redirect()->route('pedidos.index')->with('success', 'Pedido actualizado correctamente.');
    }

    // Muestra un pedido específico
    public function show(Pedido $pedido)
    {
        return view('pedidos.show', compact('pedido'));
    }

    // Actualiza solo el estado de un pedido
    public function updateEstado(Request $request, Pedido $pedido)
    {
        $request->validate([
            'estado' => 'required|in:Pendiente,En ruta,Entregadas,Cancelado',
        ]);

        $pedido->update(['estado' => $request->estado]);

        return redirect()->route('pedidos.index')->with('success', 'Estado del pedido actualizado correctamente.');
    }
}