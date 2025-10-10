# 🚀 Instrucciones de Instalación y Uso - TylingoShop Backend

## ✅ Archivos Creados

### Configuración
- ✅ `.env` - Variables de entorno configuradas para PostgreSQL
- ✅ `config/database.php` - Configuración de conexión pgsql actualizada

### Modelos Eloquent (STI - Single Table Inheritance)
- ✅ `app/Models/Producto.php` - Modelo abstracto base
- ✅ `app/Models/Personaje.php` - Hereda de Producto (tipo='personaje')
- ✅ `app/Models/Moneda.php` - Hereda de Producto (tipo='moneda')
- ✅ `app/Models/Skin.php` - Hereda de Producto (tipo='skin')
- ✅ `app/Models/Avatar.php` - Hereda de Producto (tipo='avatar')
- ✅ `app/Models/Usuario.php` - Modelo de usuario con roles
- ✅ `app/Models/Admin.php` - Hereda de Usuario (role='admin')
- ✅ `app/Models/Carrito.php` - Modelo de carrito de compras
- ✅ `app/Models/CarritoItem.php` - Items del carrito

### Migraciones
- ✅ `database/migrations/2014_10_12_000000_create_users_table.php` - Tabla users con campo role
- ✅ `database/migrations/2024_01_01_000001_create_productos_table.php` - Tabla productos (STI)
- ✅ `database/migrations/2024_01_01_000002_create_carritos_table.php` - Tabla carritos
- ✅ `database/migrations/2024_01_01_000003_create_carrito_items_table.php` - Tabla carrito_items

### Controladores CRUD
- ✅ `app/Http/Controllers/PersonajeController.php` - CRUD completo + API
- ✅ `app/Http/Controllers/MonedaController.php` - CRUD completo + API
- ✅ `app/Http/Controllers/SkinController.php` - CRUD completo + API
- ✅ `app/Http/Controllers/AvatarController.php` - CRUD completo + API
- ✅ `app/Http/Controllers/CarritoController.php` - API para carrito

### Vistas Blade
- ✅ `resources/views/layouts/admin.blade.php` - Layout base con sidebar
- ✅ `resources/views/admin/dashboard.blade.php` - Dashboard con estadísticas
- ✅ `resources/views/admin/personajes/index.blade.php` - Lista de personajes
- ✅ `resources/views/admin/personajes/create.blade.php` - Crear personaje
- ✅ `resources/views/admin/personajes/edit.blade.php` - Editar personaje
- ✅ `resources/views/admin/monedas/index.blade.php` - Lista de monedas
- ✅ `resources/views/admin/monedas/create.blade.php` - Crear moneda
- ✅ `resources/views/admin/monedas/edit.blade.php` - Editar moneda
- ✅ `resources/views/admin/monedas/form.blade.php` - Formulario compartido
- ✅ `resources/views/admin/skins/index.blade.php` - Lista de skins
- ✅ `resources/views/admin/skins/create.blade.php` - Crear skin
- ✅ `resources/views/admin/skins/edit.blade.php` - Editar skin
- ✅ `resources/views/admin/skins/form.blade.php` - Formulario compartido
- ✅ `resources/views/admin/avatares/index.blade.php` - Lista de avatares
- ✅ `resources/views/admin/avatares/create.blade.php` - Crear avatar
- ✅ `resources/views/admin/avatares/edit.blade.php` - Editar avatar
- ✅ `resources/views/admin/avatares/form.blade.php` - Formulario compartido

### Rutas
- ✅ `routes/web.php` - Rutas del panel de administración
- ✅ `routes/api.php` - Rutas API para frontend Vue

### Seeders
- ✅ `database/seeders/DatabaseSeeder.php` - Datos de ejemplo (usuarios y productos)

### Documentación
- ✅ `README_BACKEND.md` - Documentación completa del proyecto

---

## 📝 PASOS PARA EJECUTAR EL PROYECTO

### 1️⃣ Asegúrate de tener PostgreSQL corriendo

Verifica que PostgreSQL esté instalado y corriendo en tu sistema.

### 2️⃣ Crear la Base de Datos

Abre pgAdmin o ejecuta en terminal:

```sql
CREATE DATABASE tylingoshop;
```

### 3️⃣ Ejecutar las Migraciones

```powershell
cd "c:\Users\jjzg_\Desktop\WEB APPS\Tylingo_Shop\backend"
php artisan migrate
```

### 4️⃣ (Opcional) Cargar Datos de Ejemplo

```powershell
php artisan db:seed
```

Esto creará:
- **Admin**: email: `admin@tylingoshop.com`, password: `admin123`
- **Usuario**: email: `user@tylingoshop.com`, password: `user123`
- 3 Personajes (incluyendo Gerrero Mandaloriano)
- 3 Monedas (V-Bucks, COD Points)
- 3 Skins
- 3 Avatares

### 5️⃣ Iniciar el Servidor

```powershell
php artisan serve
```

El servidor estará disponible en: **http://localhost:8000**

---

## 🎮 CÓMO USAR EL PANEL DE ADMINISTRACIÓN

### Acceder al Panel

Abre tu navegador y ve a: **http://localhost:8000**

Te redirigirá automáticamente a: **http://localhost:8000/admin/dashboard**

### Dashboard
- Muestra contadores de productos por tipo
- Lista de productos recientes

### Crear un Personaje (como el de la imagen)

1. Click en **"Personajes"** en el menú lateral
2. Click en **"Nuevo Personaje"**
3. Llena el formulario:
   - **Nombre**: Gerrero Mandaloriano
   - **Descripción**: Edición especial Star Wars
   - **Videojuego**: Fortnite
   - **Categoría**: Star Wars
   - **Rareza**: Legendario
   - **Etiqueta**: star-wars
   - **Precio**: 1355.00
   - **Precio Oferta**: 1200.00
   - ✅ **Marcar como oferta**
   - **Imagen**: Sube una imagen (JPG, PNG, GIF - máx 2MB)
4. Click en **"Guardar Personaje"**

### Crear Monedas (V-Bucks, COD Points)

1. Click en **"Monedas"** en el menú lateral
2. Click en **"Nueva Moneda"**
3. Ejemplo V-Bucks:
   - **Nombre**: V-Bucks 1000
   - **Descripción**: Moneda premium de Fortnite
   - **Videojuego**: Fortnite
   - **Precio**: 100.00
   - **Imagen**: Sube el logo de V-Bucks

### Crear Skins

Similar al proceso de personajes, pero en la sección **"Skins"**

### Crear Avatares

Similar al proceso de personajes, pero en la sección **"Avatares"**

---

## 🔌 API ENDPOINTS PARA FRONTEND VUE

### Productos (Públicos - No requieren autenticación)

```javascript
// Obtener todos los personajes
GET http://localhost:8000/api/v1/personajes

// Obtener un personaje específico
GET http://localhost:8000/api/v1/personajes/1

// Obtener todas las monedas
GET http://localhost:8000/api/v1/monedas

// Obtener todos los skins
GET http://localhost:8000/api/v1/skins

// Obtener todos los avatares
GET http://localhost:8000/api/v1/avatares
```

### Carrito (Requiere autenticación con Laravel Sanctum)

```javascript
// Ver carritos del usuario
GET http://localhost:8000/api/v1/carrito
Headers: { Authorization: 'Bearer {token}' }

// Agregar producto al carrito
POST http://localhost:8000/api/v1/carrito
Headers: { Authorization: 'Bearer {token}' }
Body: {
  "producto_id": 1,
  "cantidad": 2
}

// Actualizar cantidad de un item
PUT http://localhost:8000/api/v1/carrito/items/1
Headers: { Authorization: 'Bearer {token}' }
Body: {
  "cantidad": 3
}

// Eliminar item del carrito
DELETE http://localhost:8000/api/v1/carrito/items/1
Headers: { Authorization: 'Bearer {token}' }

// Procesar compra
POST http://localhost:8000/api/v1/carrito/1/checkout
Headers: { Authorization: 'Bearer {token}' }
```

---

## 📊 ESTRUCTURA DE LA BASE DE DATOS

### Tabla `users`
```
- id
- name
- email (único)
- password (encriptado)
- role (user | admin)
- email_verified_at
- remember_token
- timestamps
```

### Tabla `productos` (Single Table Inheritance)
```
- id
- nombre
- descripcion
- rareza (comun | raro | epico | legendario)
- fecha_publicacion (default: now)
- etiqueta
- precio
- precio_oferta
- es_oferta (boolean)
- categoria
- videojuego
- imagen_path
- tipo (personaje | moneda | skin | avatar) ← Discriminador STI
- timestamps
```

### Tabla `carritos`
```
- id
- user_id (FK a users)
- estado (activo | pagado | cancelado)
- moneda (MXN | USD)
- timestamps
```

### Tabla `carrito_items`
```
- id
- carrito_id (FK a carritos)
- producto_id (FK a productos)
- cantidad
- timestamps
```

---

## 🎨 CARACTERÍSTICAS DE LAS VISTAS BLADE

### Layout Responsive
- Sidebar con navegación
- Bootstrap 5
- Bootstrap Icons
- Alertas de éxito/error
- Diseño moderno

### Formularios
- Validación frontend y backend
- Campos condicionales
- Preview de imágenes
- Badges de rareza con colores
- Checkbox para ofertas

### Tablas
- Paginación automática
- Botones de acciones (editar, eliminar)
- Confirmación antes de eliminar
- Imágenes en miniatura

---

## 🔥 PRÓXIMOS PASOS RECOMENDADOS

1. **Implementar Autenticación**:
   ```powershell
   php artisan make:auth
   ```

2. **Proteger Rutas Admin** (en `routes/web.php`):
   ```php
   Route::middleware(['auth'])->prefix('admin')->group(function () {
       // rutas aquí
   });
   ```

3. **Implementar API Auth con Sanctum**:
   ```powershell
   php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
   php artisan migrate
   ```

4. **Crear Tests**:
   ```powershell
   php artisan make:test ProductoTest
   ```

5. **Agregar Filtros en API**:
   - Por rareza
   - Por videojuego
   - Por rango de precio
   - Productos en oferta

---

## ❓ TROUBLESHOOTING

### Error de conexión a PostgreSQL
```
Verifica en .env:
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=tylingoshop
DB_USERNAME=postgres
DB_PASSWORD=openpgpwd
```

### Error "Class not found"
```powershell
composer dump-autoload
php artisan clear-compiled
php artisan config:clear
```

### Error al subir imágenes
```powershell
php artisan storage:link
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

---

## 📞 SOPORTE

Para más información consulta el archivo `README_BACKEND.md`

**¡Tu backend está listo para usar! 🎉**
