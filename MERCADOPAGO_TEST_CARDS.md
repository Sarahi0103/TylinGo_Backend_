# 💳 TARJETAS DE PRUEBA MERCADOPAGO SANDBOX

## 🇲🇽 **TARJETAS MÉXICO (MXN)**

### ✅ **APROBADAS (Pagos Exitosos)**

#### **VISA**
```
Número: 4075 5957 1556 5068
CVV: 123
Fecha: 11/25
Nombre: APRO (cualquier nombre)
```

#### **MASTERCARD**
```
Número: 5031 7557 3453 0604  
CVV: 123
Fecha: 11/25
Nombre: APRO (cualquier nombre)
```

#### **AMERICAN EXPRESS**
```
Número: 3711 8030 3257 522
CVV: 1234
Fecha: 11/25
Nombre: APRO (cualquier nombre)
```

### ❌ **RECHAZADAS (Para probar errores)**

#### **FONDOS INSUFICIENTES**
```
Número: 4013 5406 8274 6260
CVV: 123
Fecha: 11/25
Nombre: FUND (cualquier nombre)
```

#### **TARJETA INVÁLIDA**
```
Número: 4509 9535 6623 3704
CVV: 123
Fecha: 11/25
Nombre: FAIL (cualquier nombre)
```

#### **DATOS INCORRECTOS**
```
Número: 5031 7557 3453 0604
CVV: 123
Fecha: 11/25
Nombre: FORM (cualquier nombre)
```

## 🔧 **CONFIGURACIÓN DE MONTOS ESPECIALES**

### **MONTOS QUE GENERAN RECHAZOS**
- **$1.00 MXN** → Fondos insuficientes  
- **$2.00 MXN** → Tarjeta rechazada por el banco
- **$3.00 MXN** → Error en los datos de la tarjeta
- **$4.00 MXN** → Usuario canceló el pago

### **MONTOS QUE GENERAN APROBACIÓN**
- **Cualquier otro monto** → Pago aprobado

## 👤 **USUARIOS DE PRUEBA**

### **Comprador (Buyer)**
```
Email: test_user_46542185@testuser.com
Password: qatest6567
```

### **Vendedor (Seller)**  
```
Email: test_user_12345678@testuser.com
Password: qatest1234
```

## 🌐 **URLs DE PRUEBA**

### **Sandbox Environment**
- **API Base URL**: `https://api.mercadopago.com`
- **Checkout URL**: `https://www.mercadopago.com.mx/checkout/v1/redirect`

### **Credenciales de Prueba (Ya configuradas)**
```
Public Key: TEST-44b36956-1157-427c-973d-fcf66aa1d765
Access Token: TEST-635247075767379-101000-c91905da2c6ca5c5a2815938233f608e-1184626980
```

## 🎮 **TESTING WORKFLOW**

### **1. Flujo Básico Exitoso**
1. Agregar productos al carrito
2. **Iniciar sesión** (ahora obligatorio)
3. Proceder al checkout
4. Usar tarjeta VISA `4075 5957 1556 5068`
5. CVV `123`, Fecha `11/25`, Nombre `APRO`
6. Verificar pago aprobado

### **2. Flujo de Error - Sin Login**
1. Agregar productos al carrito
2. **NO iniciar sesión**
3. Intentar proceder al checkout
4. Verificar error: "Debes iniciar sesión para proceder con el pago"

### **3. Flujo de Error - Fondos Insuficientes**
1. Usar tarjeta `4013 5406 8274 6260`
2. Verificar rechazo por fondos insuficientes

## ⚠️ **IMPORTANTE**

- ✅ **Nunca uses tarjetas reales** en sandbox
- ✅ **Todas las transacciones son simuladas**
- ✅ **No se cobran montos reales**
- ✅ **Los webhooks funcionan igual que en producción**

## 🔄 **CÓDIGOS DE RESPUESTA ESPERADOS**

### **Exitosos**
- `approved` → Pago aprobado
- `pending` → Pago pendiente

### **Rechazados**  
- `rejected` → Pago rechazado
- `cancelled` → Pago cancelado
- `in_process` → En proceso

---

**💡 Tip**: Usa la tarjeta VISA `4075 5957 1556 5068` para la mayoría de pruebas exitosas.