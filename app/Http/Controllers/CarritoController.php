<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\CarritoItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarritoController extends Controller
{
    // API Methods para frontend Vue
    public function apiIndex()
    {
        $carritos = Carrito::with(['items.producto', 'usuario'])
            ->where('user_id', Auth::id())
            ->get();
        return response()->json($carritos);
    }

    public function apiShow(Carrito $carrito)
    {
        if ($carrito->user_id !== Auth::id()) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $carrito->load(['items.producto', 'usuario']);
        return response()->json($carrito);
    }

    public function apiStore(Request $request)
    {
        $validated = $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'cantidad' => 'required|integer|min:1',
        ]);

        // Obtener o crear carrito activo del usuario
        $carrito = Carrito::firstOrCreate(
            ['user_id' => Auth::id(), 'estado' => 'activo'],
            ['moneda' => 'MXN']
        );

        // Verificar si el producto ya está en el carrito
        $item = CarritoItem::where('carrito_id', $carrito->id)
            ->where('producto_id', $validated['producto_id'])
            ->first();

        if ($item) {
            $item->cantidad += $validated['cantidad'];
            $item->save();
        } else {
            CarritoItem::create([
                'carrito_id' => $carrito->id,
                'producto_id' => $validated['producto_id'],
                'cantidad' => $validated['cantidad'],
            ]);
        }

        return response()->json([
            'message' => 'Producto agregado al carrito',
            'carrito' => $carrito->load(['items.producto'])
        ]);
    }

    public function apiUpdateItem(Request $request, CarritoItem $item)
    {
        if ($item->carrito->user_id !== Auth::id()) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $validated = $request->validate([
            'cantidad' => 'required|integer|min:1',
        ]);

        $item->update($validated);

        return response()->json([
            'message' => 'Cantidad actualizada',
            'item' => $item->load('producto')
        ]);
    }

    public function apiDestroyItem(CarritoItem $item)
    {
        if ($item->carrito->user_id !== Auth::id()) {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $item->delete();

        return response()->json(['message' => 'Producto eliminado del carrito']);
    }

    public function apiCheckout(Carrito $carrito)
    {
        // Verificar autenticación
        if (!Auth::check()) {
            return response()->json([
                'error' => 'Debes iniciar sesión para proceder con el checkout',
                'code' => 'USER_NOT_AUTHENTICATED'
            ], 401);
        }

        // Verificar autorización
        if ($carrito->user_id !== Auth::id()) {
            return response()->json([
                'error' => 'No autorizado para acceder a este carrito',
                'code' => 'UNAUTHORIZED_CART_ACCESS'
            ], 403);
        }

        // Verificar que el carrito tenga items
        if ($carrito->items->isEmpty()) {
            return response()->json([
                'error' => 'El carrito está vacío',
                'code' => 'EMPTY_CART'
            ], 400);
        }

        // Verificar que el carrito esté activo
        if ($carrito->estado !== 'activo') {
            return response()->json([
                'error' => 'Este carrito ya no está activo',
                'code' => 'INACTIVE_CART'
            ], 400);
        }

        $carrito->update(['estado' => 'pagado']);

        return response()->json([
            'message' => 'Compra realizada exitosamente',
            'carrito' => $carrito->load(['items.producto'])
        ]);
    }
}
