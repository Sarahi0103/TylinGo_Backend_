# 🚀 GUÍA DE INTEGRACIÓN MERCADOPAGO - MODO TEST

## 📋 Credenciales de Prueba

**Public Key (Frontend):**
```
TEST-44b36956-1157-427c-973d-fcf66aa1d765
```

**Access Token (Backend):**
```
TEST-635247075767379-101000-c91905da2c6ca5c5a2815938233f608e-1184626980
```

---

## ⚙️ Configuración Backend (Laravel)

### 1. Variables de Entorno (.env)

Agrega estas variables a tu archivo `.env`:

```env
# MercadoPago Configuration
MERCADOPAGO_ACCESS_TOKEN=TEST-635247075767379-101000-c91905da2c6ca5c5a2815938233f608e-1184626980
MERCADOPAGO_PUBLIC_KEY=TEST-44b36956-1157-427c-973d-fcf66aa1d765
MERCADOPAGO_CURRENCY=MXN
MERCADOPAGO_STATEMENT_DESCRIPTOR="TYLINGO SHOP"

# URLs de retorno (ajusta según tu frontend)
FRONTEND_URL=http://localhost:5173
MERCADOPAGO_SUCCESS_URL="${FRONTEND_URL}/pago-exitoso"
MERCADOPAGO_FAILURE_URL="${FRONTEND_URL}/pago-fallido"
MERCADOPAGO_PENDING_URL="${FRONTEND_URL}/pago-pendiente"
MERCADOPAGO_NOTIFICATION_URL="${APP_URL}/api/v1/mercadopago/webhook"
```

### 2. Verifica la instalación del SDK

El SDK ya está instalado con Composer. Verifica que exista:
```bash
composer show mercadopago/dx-php
```

---

## 🧪 Pruebas con Postman/Thunder Client

### Endpoint 1: Obtener configuración pública

```http
GET http://127.0.0.1:8000/api/v1/mercadopago/config
```

**Respuesta esperada:**
```json
{
  "public_key": "TEST-44b36956-1157-427c-973d-fcf66aa1d765",
  "currency": "MXN"
}
```

---

### Endpoint 2: Crear preferencia de pago

⚠️ **Requiere autenticación** (token de Sanctum)

```http
POST http://127.0.0.1:8000/api/v1/mercadopago/create-preference
Content-Type: application/json
Authorization: Bearer {TU_TOKEN_SANCTUM}

{
  "items": [
    {
      "id": "1",
      "title": "Skin Legendaria - Fortnite",
      "description": "Skin exclusiva de Fortnite temporada 2024",
      "quantity": 1,
      "unit_price": 250.00,
      "picture_url": "http://localhost:8000/storage/productos/skin1.png"
    },
    {
      "id": "2",
      "title": "1000 V-Bucks",
      "description": "Moneda virtual de Fortnite",
      "quantity": 2,
      "unit_price": 150.50
    }
  ],
  "payer": {
    "email": "test_user_123456@testuser.com",
    "name": "Juan"
  },
  "external_reference": "PEDIDO-2024-001"
}
```

**Respuesta esperada (201):**
```json
{
  "success": true,
  "preference_id": "123456789-a1b2c3d4-e5f6-7890-abcd-ef1234567890",
  "init_point": "https://www.mercadopago.com.mx/checkout/v1/redirect?pref_id=...",
  "sandbox_init_point": "https://sandbox.mercadopago.com.mx/checkout/v1/redirect?pref_id=..."
}
```

---

### Endpoint 3: Webhook (notificaciones de MercadoPago)

```http
POST http://127.0.0.1:8000/api/v1/mercadopago/webhook
Content-Type: application/json

{
  "type": "payment",
  "data": {
    "id": "1234567890"
  }
}
```

**Respuesta esperada (200):**
```json
{
  "success": true
}
```

---

## 💳 Tarjetas de Prueba

### MasterCard Aprobada
```
Número: 5031 4332 1540 6351
CVV: 123
Fecha de expiración: 11/25
Nombre: APRO
```

### Visa Rechazada
```
Número: 4509 9535 6623 3704
CVV: 123
Fecha de expiración: 11/25
Nombre: OTHE
```

### Usuarios de Prueba
```
Comprador: test_user_123456@testuser.com
Contraseña: qatest1234
```

---

## 🔄 Flujo de Pago

1. **Frontend:** Usuario agrega productos al carrito
2. **Frontend → Backend:** POST `/api/v1/mercadopago/create-preference`
3. **Backend → MercadoPago:** Crea la preferencia
4. **Backend → Frontend:** Devuelve `init_point` (URL de pago)
5. **Frontend:** Redirige al usuario a `sandbox_init_point`
6. **Usuario:** Completa el pago en MercadoPago
7. **MercadoPago → Backend:** Envía notificación al webhook
8. **MercadoPago → Usuario:** Redirige a URL de éxito/fallo
9. **Backend:** Actualiza estado del pedido en BD

---

## 📝 Ejemplo de Integración en Vue.js

```javascript
// services/mercadoPagoService.js
import api from './api'

export const mercadoPagoService = {
  async createPayment(items, payerInfo, externalRef) {
    try {
      const response = await api.post('/mercadopago/create-preference', {
        items: items.map(item => ({
          id: item.id.toString(),
          title: item.nombre,
          description: item.descripcion || item.nombre,
          quantity: item.cantidad,
          unit_price: parseFloat(item.precio),
          picture_url: item.imagen_url
        })),
        payer: {
          email: payerInfo.email,
          name: payerInfo.nombre
        },
        external_reference: externalRef
      })
      
      return response.data
    } catch (error) {
      console.error('Error creating MercadoPago preference:', error)
      throw error
    }
  },

  async getPublicKey() {
    try {
      const response = await api.get('/mercadopago/config')
      return response.data.public_key
    } catch (error) {
      console.error('Error getting MercadoPago config:', error)
      throw error
    }
  }
}

// En tu componente de Checkout
async function handleCheckout() {
  try {
    const items = cartStore.items // Tus items del carrito
    const payer = {
      email: userStore.email,
      nombre: userStore.nombre
    }
    const externalRef = `PEDIDO-${Date.now()}`
    
    const result = await mercadoPagoService.createPayment(items, payer, externalRef)
    
    // Redirigir al usuario a MercadoPago
    window.location.href = result.sandbox_init_point // Modo TEST
    // window.location.href = result.init_point // Modo PRODUCCIÓN
    
  } catch (error) {
    console.error('Error al procesar pago:', error)
    alert('Error al iniciar el pago. Por favor intenta de nuevo.')
  }
}
```

---

## 🐛 Solución de Problemas

### Error: "Invalid access token"
- Verifica que el token en `.env` sea correcto
- Asegúrate de usar el token TEST (no PRODUCTION)
- Ejecuta `php artisan config:clear`

### Error: "CORS policy"
- Verifica que `config/cors.php` permita tu dominio frontend
- Agrega `'http://localhost:5173'` a `allowed_origins`

### Webhook no recibe notificaciones
- En desarrollo local, usa **ngrok** o similar para exponer tu servidor
- MercadoPago necesita una URL pública para enviar notificaciones

---

## 📚 Documentación Oficial

- [MercadoPago PHP SDK](https://github.com/mercadopago/sdk-php)
- [Checkout Pro Documentation](https://www.mercadopago.com.mx/developers/es/docs/checkout-pro/landing)
- [Testing Cards](https://www.mercadopago.com.mx/developers/es/docs/checkout-api/testing)

---

## ✅ Checklist de Implementación

- [x] SDK de MercadoPago instalado
- [x] Archivo de configuración `config/mercadopago.php` creado
- [x] Variables de entorno en `.env` configuradas
- [x] Controlador `MercadoPagoController` implementado
- [x] Rutas API registradas
- [ ] Probar endpoint de configuración pública
- [ ] Probar creación de preferencia de pago
- [ ] Implementar frontend para redirección a MercadoPago
- [ ] Implementar lógica de webhook para actualizar pedidos
- [ ] Crear vistas de éxito/fallo/pendiente en frontend
- [ ] Probar flujo completo con tarjetas de prueba

---

¡Listo para pruebas! 🎉
