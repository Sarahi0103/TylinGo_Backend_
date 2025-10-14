<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\MercadoPagoConfig;
use MercadoPago\Exceptions\MPApiException;

class MercadoPagoController extends Controller
{
    public function __construct()
    {
        // Configurar el Access Token de MercadoPago
        MercadoPagoConfig::setAccessToken(config('mercadopago.access_token'));
    }

    /**
     * Crear una preferencia de pago
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createPreference(Request $request)
    {
        // Log de debugging para ver qué está pasando
        Log::info('🔒 MercadoPago createPreference - Request recibido', [
            'headers' => $request->headers->all(),
            'user_from_sanctum' => auth('sanctum')->user(),
            'user_from_auth' => auth()->user(),
            'sanctum_check' => auth('sanctum')->check(),
            'auth_check' => auth()->check(),
            'bearer_token' => $request->bearerToken(),
        ]);

        // Verificar que el usuario esté autenticado
        if (!auth('sanctum')->check()) {
            Log::warning('❌ Usuario no autenticado en createPreference');
            return response()->json([
                'success' => false,
                'message' => 'Debes iniciar sesión para proceder con el pago',
                'code' => 'USER_NOT_AUTHENTICATED'
            ], 401);
        }

        Log::info('✅ Usuario autenticado correctamente', [
            'user_id' => auth('sanctum')->user()->id,
            'user_name' => auth('sanctum')->user()->name,
        ]);

        try {
            $validated = $request->validate([
                'items' => 'required|array|min:1',
                'items.*.id' => 'required',
                'items.*.title' => 'required|string|max:255',
                'items.*.quantity' => 'required|integer|min:1',
                'items.*.unit_price' => 'required|numeric|min:0',
                'items.*.description' => 'nullable|string',
                'items.*.picture_url' => 'nullable|url',
                'payer' => 'nullable|array',
                'payer.email' => 'nullable|email',
                'payer.name' => 'nullable|string',
                'external_reference' => 'nullable|string|max:255',
            ]);

            // Preparar los items para MercadoPago
            $items = array_map(function ($item) {
                return [
                    'id' => (string) $item['id'],
                    'title' => $item['title'],
                    'description' => $item['description'] ?? $item['title'],
                    'picture_url' => $item['picture_url'] ?? null,
                    'quantity' => (int) $item['quantity'],
                    'currency_id' => config('mercadopago.currency'),
                    'unit_price' => (float) $item['unit_price'],
                ];
            }, $validated['items']);

            // Preparar el request para MercadoPago
            $backUrls = config('mercadopago.back_urls');
            $preferenceRequest = [
                'items' => $items,
                'back_urls' => $backUrls,
                'statement_descriptor' => config('mercadopago.statement_descriptor'),
                'notification_url' => config('mercadopago.notification_url'),
            ];

            // Solo establecer auto_return si la URL de success no es localhost
            $setAutoReturn = true;
            if (isset($backUrls['success']) && strpos($backUrls['success'], 'localhost') !== false) {
                $setAutoReturn = false;
            }
            if ($setAutoReturn) {
                $preferenceRequest['auto_return'] = 'approved';
            }

                // Log para depuración: verificar que back_urls y preferenceRequest estén bien formados
                Log::info('MercadoPago - back_urls from config', config('mercadopago.back_urls'));
                Log::info('MercadoPago - preferenceRequest to be sent', $preferenceRequest);

            // Agregar external_reference si existe
            if (isset($validated['external_reference'])) {
                $preferenceRequest['external_reference'] = $validated['external_reference'];
            }

            // Agregar información del usuario autenticado
            $user = auth('sanctum')->user();
            $preferenceRequest['payer'] = [
                'email' => $validated['payer']['email'] ?? $user->email,
                'name' => $validated['payer']['name'] ?? $user->name,
            ];
            
            // Agregar external_reference con ID del usuario si no se proporcionó
            if (!isset($validated['external_reference'])) {
                $preferenceRequest['external_reference'] = 'user_' . $user->id . '_' . time();
            }

            // Crear la preferencia en MercadoPago
            $client = new PreferenceClient();
            $preference = $client->create($preferenceRequest);

                // Log de la preferencia creada para depuración
                Log::info('MercadoPago - preference created', [
                    'id' => $preference->id ?? null,
                    'init_point' => $preference->init_point ?? null,
                    'sandbox_init_point' => $preference->sandbox_init_point ?? null,
                ]);

                // Log de la respuesta que vamos a devolver
                $responsePayload = [
                    'success' => true,
                    'preference_id' => $preference->id,
                    'init_point' => $preference->init_point ?? null,
                    'sandbox_init_point' => $preference->sandbox_init_point ?? null,
                ];
                Log::info('MercadoPago - response payload', $responsePayload);
            return response()->json([
                'success' => true,
                'preference_id' => $preference->id,
                'init_point' => $preference->init_point, // URL de pago
                'sandbox_init_point' => $preference->sandbox_init_point, // URL de pago en modo TEST
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Datos de validación incorrectos',
                'errors' => $e->errors()
            ], 422);

        } catch (MPApiException $e) {
            Log::error('MercadoPago API Error', [
                'status_code' => $e->getApiResponse()->getStatusCode(),
                'content' => $e->getApiResponse()->getContent()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al procesar el pago con MercadoPago',
                'error' => $e->getMessage()
            ], 500);

        } catch (\Exception $e) {
            Log::error('Error creating MercadoPago preference', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error interno del servidor',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Webhook para recibir notificaciones de MercadoPago
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function webhook(Request $request)
    {
        try {
            Log::info('MercadoPago Webhook received', $request->all());

            // Obtener el tipo de notificación
            $type = $request->input('type');
            $dataId = $request->input('data.id');

            if ($type === 'payment') {
                // Aquí puedes consultar el pago y actualizar tu base de datos
                Log::info('Payment notification received', [
                    'payment_id' => $dataId,
                    'type' => $type
                ]);

                // TODO: Implementar lógica de actualización de estado de pago en tu BD
                // Ejemplo: Buscar el pedido por external_reference y actualizar su estado
            }

            return response()->json(['success' => true], 200);

        } catch (\Exception $e) {
            Log::error('Error processing webhook', [
                'message' => $e->getMessage(),
                'request' => $request->all()
            ]);

            return response()->json(['success' => false], 500);
        }
    }

    /**
     * Obtener la configuración pública de MercadoPago (para el frontend)
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getPublicConfig()
    {
        return response()->json([
            'public_key' => config('mercadopago.public_key'),
            'currency' => config('mercadopago.currency'),
        ]);
    }
}
