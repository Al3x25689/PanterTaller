<?php

namespace App\Http\Controllers;

use App\Models\Solicitud;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SolicitudController extends Controller
{
    /**
     * Listar solicitudes.
     * - Admin (@panter.com) ve todas.
     * - Usuario normal ve solo las suyas.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user && str_ends_with($user->email, '@panter.com')) {
            $solicitudes = Solicitud::with('producto', 'usuario')->latest()->get();
        } else {
            $solicitudes = Solicitud::where('user_id', $user->id)
                ->with('producto')
                ->latest()
                ->get();
        }

        return view('solicitudes.index', compact('solicitudes'));
    }

    /**
     * Mostrar formulario para crear solicitud.
     */
    public function create()
    {
        $productos = Producto::all();
        return view('solicitudes.create', compact('productos'));
    }

    /**
     * Guardar solicitud (usuarios normales o admin).
     */
    public function store(Request $request)
    {
        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1',
        ]);

        $producto = Producto::findOrFail($request->producto_id);

        // opcional: prevenir solicitar más que el stock (puedes quitar si quieres permitir solicitudes aunque no haya stock)
        if ($request->cantidad > $producto->cantidad) {
            return back()->with('error', 'La cantidad solicitada supera el stock disponible.');
        }

        Solicitud::create([
            'user_id' => Auth::id(),
            'producto_id' => $producto->id,
            'cantidad' => $request->cantidad,
            'estado' => 'pendiente',
        ]);

        return redirect()->route('solicitudes.index')->with('success', 'Solicitud enviada correctamente.');
    }

    /**
     * Aceptar solicitud (solo admin). Descuenta stock de forma segura.
     */
    public function aceptar($id)
    {
        $solicitud = Solicitud::with('producto')->findOrFail($id);

        // doble chequeo de stock
        if ($solicitud->producto->cantidad < $solicitud->cantidad) {
            return back()->with('error', 'No hay stock suficiente para aprobar la solicitud.');
        }

        DB::transaction(function () use ($solicitud) {
            // actualizar producto
            $producto = Producto::lockForUpdate()->find($solicitud->producto->id);
            if ($producto->cantidad < $solicitud->cantidad) {
                // lanzar excepción para abortar la transacción
                throw new \Exception('Stock insuficiente al intentar aprobar.');
            }
            $producto->cantidad -= $solicitud->cantidad;
            $producto->save();

            // actualizar solicitud
            $solicitud->estado = 'aceptada';
            $solicitud->save();
        });

        return back()->with('success', 'Solicitud aceptada y stock actualizado.');
    }

    /**
     * Rechazar solicitud.
     */
    public function rechazar($id)
    {
        $solicitud = Solicitud::findOrFail($id);

        $solicitud->estado = 'rechazada';
        $solicitud->save();

        return back()->with('success', 'Solicitud rechazada.');
    }
}
