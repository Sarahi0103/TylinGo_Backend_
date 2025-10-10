# TylingoShop Backend - Laravel API

Sistema de gestión de productos para tienda de videojuegos con panel de administración Blade y API REST para frontend Vue.

## 🚀 Características

- **Modelos STI (Single Table Inheritance)**: Productos con tipos (Personajes, Monedas, Skins, Avatares)
- **Panel de Administración**: Vistas Blade para gestión CRUD completa
- **API REST**: Endpoints para integración con frontend Vue
- **PostgreSQL**: Base de datos configurada
- **Sistema de Carrito**: Gestión de carritos de compra
- **Validación**: Validación de formularios en backend
- **Carga de Imágenes**: Sistema de almacenamiento de archivos

## 📋 Requisitos

- PHP >= 8.1
- PostgreSQL >= 12
- Composer
- Extensión PHP: pdo_pgsql

## 🛠️ Instalación

### 1. Instalar Dependencias

```bash
cd backend
composer install
```

### 2. Configurar Base de Datos

Asegúrate de tener PostgreSQL instalado y crea la base de datos:

```sql
CREATE DATABASE tylingoshop;
```

El archivo `.env` ya está configurado con las credenciales:
- **Base de datos**: tylingoshop
- **Usuario**: postgres
- **Contraseña**: openpgpwd

### 3. Generar Application Key

```bash
php artisan key:generate
```

### 4. Crear Enlace Simbólico para Storage

```bash
php artisan storage:link
```

### 5. Ejecutar Migraciones

```bash
php artisan migrate
```

### 6. Iniciar Servidor de Desarrollo

```bash
php artisan serve
```

El servidor estará disponible en: `http://localhost:8000`

## 📁 Estructura del Proyecto

```
backend/
├── app/
│   ├── Http/Controllers/
│   │   ├── PersonajeController.php
│   │   ├── MonedaController.php
│   │   ├── SkinController.php
│   │   ├── AvatarController.php
│   │   └── CarritoController.php
│   └── Models/
│       ├── Producto.php (abstracto)
│       ├── Personaje.php
│       ├── Moneda.php
│       ├── Skin.php
│       ├── Avatar.php
│       ├── Usuario.php
│       ├── Admin.php
│       ├── Carrito.php
│       └── CarritoItem.php
├── database/migrations/
│   ├── 2014_10_12_000000_create_users_table.php
│   ├── 2024_01_01_000001_create_productos_table.php
│   ├── 2024_01_01_000002_create_carritos_table.php
│   └── 2024_01_01_000003_create_carrito_items_table.php
├── resources/views/
│   ├── layouts/
│   │   └── admin.blade.php
│   └── admin/
│       ├── dashboard.blade.php
│       ├── personajes/
│       ├── monedas/
│       ├── skins/
│       └── avatares/
└── routes/
    ├── web.php
    └── api.php
```

## 🌐 Rutas Disponibles

### Rutas Web (Panel Admin)

- `GET /` → Redirige al dashboard
- `GET /admin/dashboard` → Dashboard principal
- `GET /admin/personajes` → Lista de personajes
- `GET /admin/personajes/create` → Crear personaje
- `POST /admin/personajes` → Guardar personaje
- `GET /admin/personajes/{id}/edit` → Editar personaje
- `PUT /admin/personajes/{id}` → Actualizar personaje
- `DELETE /admin/personajes/{id}` → Eliminar personaje

*Las mismas rutas aplican para: monedas, skins y avatares*

### Rutas API (Para Frontend Vue)

#### Productos Públicos
- `GET /api/v1/personajes` → Listar todos los personajes
- `GET /api/v1/personajes/{id}` → Ver personaje específico
- `GET /api/v1/monedas` → Listar todas las monedas
- `GET /api/v1/monedas/{id}` → Ver moneda específica
- `GET /api/v1/skins` → Listar todos los skins
- `GET /api/v1/skins/{id}` → Ver skin específico
- `GET /api/v1/avatares` → Listar todos los avatares
- `GET /api/v1/avatares/{id}` → Ver avatar específico

#### Carrito (Autenticación requerida)
- `GET /api/v1/carrito` → Ver carritos del usuario
- `GET /api/v1/carrito/{id}` → Ver carrito específico
- `POST /api/v1/carrito` → Agregar producto al carrito
- `PUT /api/v1/carrito/items/{id}` → Actualizar cantidad
- `DELETE /api/v1/carrito/items/{id}` → Eliminar item del carrito
- `POST /api/v1/carrito/{id}/checkout` → Procesar compra

## 🎨 Panel de Administración

Accede al panel en: `http://localhost:8000/admin/dashboard`

### Funcionalidades

1. **Dashboard**: Vista general con estadísticas
2. **Personajes**: CRUD completo con carga de imágenes
3. **Monedas**: CRUD completo (V-Bucks, COD Points, etc.)
4. **Skins**: CRUD completo para skins de juegos
5. **Avatares**: CRUD completo para avatares

### Características de Productos

- Nombre y descripción
- Rareza (común, raro, épico, legendario)
- Precio y precio de oferta
- Etiquetas (acción, festival, romántico)
- Videojuego asociado
- Categoría
- Carga de imagen
- Fecha de publicación (automática)

## 🗄️ Modelos y Relaciones

### Producto (STI - Single Table Inheritance)
- `Personaje` → tipo = 'personaje'
- `Moneda` → tipo = 'moneda'
- `Skin` → tipo = 'skin'
- `Avatar` → tipo = 'avatar'

### Usuario
- Relación con Carritos (hasMany)
- Campo `role` para administradores

### Carrito
- Relación con Usuario (belongsTo)
- Relación con CarritoItems (hasMany)
- Estados: activo, pagado, cancelado

### CarritoItem
- Relación con Carrito (belongsTo)
- Relación con Producto (belongsTo)
- Campo cantidad

## 📝 Ejemplos de Uso API

### Obtener todos los personajes
```bash
curl http://localhost:8000/api/v1/personajes
```

### Agregar producto al carrito (requiere autenticación)
```bash
curl -X POST http://localhost:8000/api/v1/carrito \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "producto_id": 1,
    "cantidad": 2
  }'
```

## 🔒 Seguridad

- Las rutas de administración deberían protegerse con middleware de autenticación
- Las rutas API de carrito están protegidas con Sanctum
- Validación de archivos de imagen (max 2MB)
- Protección CSRF en formularios

## 🚧 Próximos Pasos

1. Implementar sistema de autenticación completo
2. Agregar middleware de autorización para rutas admin
3. Implementar seeders con datos de ejemplo
4. Agregar filtros y búsqueda en API
5. Implementar paginación en API
6. Agregar tests unitarios y de integración

## 📄 Licencia

Este proyecto es parte de TylingoShop.
