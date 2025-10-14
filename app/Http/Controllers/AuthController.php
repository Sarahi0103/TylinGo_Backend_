<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    /**
     * Register a new user
     */
    public function register(Request $request): JsonResponse
    {
        try {
            // Validación de datos de registro
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255|min:2',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8|confirmed',
                'username' => 'required|string|max:255|min:3|unique:users',
            ], [
                // Mensajes personalizados
                'name.required' => 'El nombre es obligatorio.',
                'name.min' => 'El nombre debe tener al menos 2 caracteres.',
                'email.required' => 'El email es obligatorio.',
                'email.email' => 'El email debe tener un formato válido.',
                'email.unique' => 'Este email ya está registrado.',
                'password.required' => 'La contraseña es obligatoria.',
                'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
                'password.confirmed' => 'Las contraseñas no coinciden.',
                'username.required' => 'El nombre de usuario es obligatorio.',
                'username.min' => 'El nombre de usuario debe tener al menos 3 caracteres.',
                'username.unique' => 'Este nombre de usuario ya está registrado.',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error de validación',
                    'errors' => $validator->errors(),
                ], 422);
            }

            // Crear el usuario
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'role' => 'user', // rol por defecto
            ]);

            // Crear token Sanctum
            $token = $user->createToken('auth_token', ['user'])->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Usuario registrado exitosamente',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'username' => $user->username,
                        'role' => $user->role,
                        'is_admin' => $user->isAdmin(),
                        'created_at' => $user->created_at,
                    ],
                    'token' => $token,
                    'token_type' => 'Bearer',
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error interno del servidor',
                'error' => config('app.debug') ? $e->getMessage() : 'Error inesperado'
            ], 500);
        }
    }

    /**
     * Login user
     */
    public function login(Request $request): JsonResponse
    {
        try {
            // Validación de credenciales
            $validator = Validator::make($request->all(), [
                'username' => 'required|string',
                'password' => 'required|string',
            ], [
                'username.required' => 'El usuario es obligatorio.',
                'password.required' => 'La contraseña es obligatoria.',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Datos de acceso requeridos',
                    'errors' => $validator->errors(),
                ], 422);
            }

            // Buscar usuario por username o email
            $user = User::where('username', $request->username)
                       ->orWhere('email', $request->username)
                       ->first();

            // Verificar usuario y contraseña
            if (!$user || !Hash::check($request->password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Credenciales incorrectas',
                    'errors' => [
                        'credentials' => ['Usuario o contraseña incorrectos.']
                    ]
                ], 401);
            }

            // Revocar tokens anteriores si se solicita
            if ($request->revoke_previous_tokens) {
                $user->tokens()->delete();
            }

            // Crear nuevo token con habilidades según el rol
            $abilities = $user->isAdmin() ? ['admin', 'user'] : ['user'];
            $token = $user->createToken('auth_token', $abilities)->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Inicio de sesión exitoso',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'username' => $user->username,
                        'role' => $user->role,
                        'is_admin' => $user->isAdmin(),
                        'last_login' => now(),
                    ],
                    'token' => $token,
                    'token_type' => 'Bearer',
                    'expires_at' => null, // Sanctum tokens no expiran por defecto
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error interno del servidor',
                'error' => config('app.debug') ? $e->getMessage() : 'Error inesperado'
            ], 500);
        }
    }

    /**
     * Get authenticated user info
     */
    public function user(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'No autenticado',
                ], 401);
            }

            return response()->json([
                'success' => true,
                'message' => 'Usuario autenticado',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'username' => $user->username,
                        'role' => $user->role,
                        'is_admin' => $user->isAdmin(),
                        'email_verified_at' => $user->email_verified_at,
                        'created_at' => $user->created_at,
                        'updated_at' => $user->updated_at,
                    ],
                    'token_valid' => true,
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener usuario',
                'error' => config('app.debug') ? $e->getMessage() : 'Error inesperado'
            ], 500);
        }
    }




    /**
     * Logout user
     */
    public function logout(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'No autenticado',
                ], 401);
            }

            if ($request->revoke_all_tokens) {
                $user->tokens()->delete();
                $message = 'Sesión cerrada en todos los dispositivos';
            } else {
                $request->user()->currentAccessToken()->delete();
                $message = 'Sesión cerrada exitosamente';
            }

            return response()->json([
                'success' => true,
                'message' => $message,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cerrar sesión',
                'error' => config('app.debug') ? $e->getMessage() : 'Error inesperado'
            ], 500);
        }
    }

    /**
     * Validate token and check if it's still active
     */
    public function validateToken(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token inválido',
                    'token_valid' => false,
                ], 401);
            }

            // Verificar que el token existe y es válido
            $token = $request->user()->currentAccessToken();
            
            if (!$token) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token no encontrado',
                    'token_valid' => false,
                ], 401);
            }

            return response()->json([
                'success' => true,
                'message' => 'Token válido',
                'data' => [
                    'token_valid' => true,
                    'user_id' => $user->id,
                    'token_name' => $token->name,
                    'token_abilities' => $token->abilities,
                    'last_used_at' => $token->last_used_at,
                    'created_at' => $token->created_at,
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al validar token',
                'token_valid' => false,
                'error' => config('app.debug') ? $e->getMessage() : 'Error inesperado'
            ], 500);
        }
    }

    /**
     * Get user's active tokens
     */
    public function getTokens(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'No autenticado',
                ], 401);
            }

            $tokens = $user->tokens()->get()->map(function ($token) {
                return [
                    'id' => $token->id,
                    'name' => $token->name,
                    'abilities' => $token->abilities,
                    'last_used_at' => $token->last_used_at,
                    'created_at' => $token->created_at,
                    'is_current' => $token->id === request()->user()->currentAccessToken()->id,
                ];
            });

            return response()->json([
                'success' => true,
                'message' => 'Tokens obtenidos exitosamente',
                'data' => [
                    'tokens' => $tokens,
                    'total_tokens' => $tokens->count(),
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener tokens',
                'error' => config('app.debug') ? $e->getMessage() : 'Error inesperado'
            ], 500);
        }
    }
}