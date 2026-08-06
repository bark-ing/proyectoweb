# Vexia Deluxe

Tienda virtual de ropa y moda construida con **Laravel 12**, **Bootstrap 5** y **SQLite**. Proyecto académico que cubre un flujo de comercio electrónico completo: catálogo, carrito, checkout simulado, pedidos, reportes en PDF y pruebas automatizadas.

## Características

- **Autenticación manual**: registro, inicio de sesión (con límite de intentos `throttle:5,1`), cierre de sesión y actualización de perfil/contraseña.
- **Roles**: usuarios normales y administradores (`is_admin`), con middleware `admin`.
- **Catálogo**: listado paginado (9 productos por página), búsqueda por nombre, filtros por categoría y rango de precios.
- **Productos vistos recientemente**: cookie `ultimos_productos_vistos` (máximo 5, ~30 días) que muestra los últimos productos visitados.
- **Carrito**: agregar, actualizar, eliminar y vaciar; limitado al stock disponible.
- **Checkout simulado**: tarjeta de crédito (validación de algoritmo de Luhn, expiración y CVV) o PayPal, sin procesar pagos reales.
- **Pedidos**: número de seguimiento `VX-...`, historial y detalle por usuario.
- **Reportes PDF**: ventas por mes y por cliente (DomPDF), solo accesibles por administradores.
- **Impuestos y envío**: 15 % de impuesto, $5.00 de envío plano, envío gratis desde $100.00.
- **Pruebas**: 38 tests (PHPUnit) con 108 aserciones.

## Tecnologías

| Componente | Tecnología |
|------------|------------|
| Framework | Laravel 12 (PHP 8.2) |
| Base de datos | SQLite |
| Frontend | Bootstrap 5.3 + Bootstrap Icons (Vite) |
| PDF | barryvdh/laravel-dompdf |
| Tests | PHPUnit 11 |

## Requisitos

- PHP ≥ 8.2 (probado con PHP 8.2.12 en XAMPP)
- Composer ≥ 2.x
- Node.js ≥ 18 (para compilar assets con Vite)
- Extensiones PHP: `pdo_sqlite`, `openssl`, `mbstring`, `fileinfo`

## Instalación

```bash
# 1. Clonar o copiar el proyecto
git clone <URL_DEL_REPOSITORIO> proyectoWeb
cd proyectoWeb

# 2. Instalar dependencias
composer install
npm install

# 3. Configurar el entorno
cp .env.example .env
php artisan key:generate

# 4. Crear la base de datos
# En Windows/PowerShell: New-Item database/database.sqlite
# En Linux/macOS: touch database/database.sqlite

# 5. Migrar y poblar la base de datos (categorías, productos, usuarios de prueba)
php artisan migrate:fresh --seed

# 6. Compilar assets (Bootstrap) y arrancar el servidor
npm run build
php artisan serve
```

La aplicación estará disponible en `http://localhost:8000`.

> Nota: `SESSION_DRIVER=database`, `CACHE_STORE=database` y `QUEUE_CONNECTION=database` están configurados en `.env.example`, por lo que también se crean las tablas `sessions`, `cache` y `jobs` en la migración inicial.

## Usuarios de prueba

| Rol | Correo | Contraseña |
|-----|--------|------------|
| Administrador | `admin@vexia.com` | `password` |
| Cliente | `cliente@vexia.com` | `password` |

El seeder `CatalogSeeder` crea **5 categorías** y **24 productos** (Ropa Mujer, Ropa Hombre, Niños, Calzado y Accesorios) con sus imágenes SVG locales en `public/images/products/`.

## Ejecutar las pruebas

```bash
php artisan test
```

Cubre: autenticación, catálogo y cookies de vistos recientemente, carrito y stock, checkout y número de seguimiento, permisos de reportes y lógica pura del carrito (`CartService`).

## Estructura

```
app/
  Http/Controllers/   Auth, Home, Product, Category, Cart, Checkout, Order, Profile, Admin\Report
  Http/Middleware/    Admin.php
  Models/             User, Category, Product, Order, OrderItem
  Services/           CartService, PaymentService
database/
  migrations/         7 migraciones
  seeders/            DatabaseSeeder, CatalogSeeder
resources/views/      vistas Blade + layout Bootstrap
tests/                Feature y Unit
```

## Documentación

- [Diagrama de caso de uso del proceso de compra](docs/DIAGRAMA_CASO_USO_PROCESS_COMPRA.md)
- [Manual de usuario](docs/MANUAL_USUARIO.md)
- [Despliegue, SSL y hosting](docs/DEPLOYMENT.md)

## Seguridad

- Contraseñas con `bcrypt`.
- Validación de formularios y token CSRF.
- Middlewares `auth` y `admin` en las rutas protegidas.
- Escape automático de Blade (`{{ }}`), consultas con Eloquent (SQL parametrizado).
- Cookie de productos vistos cifrada (middleware `EncryptCookies`).
- Límite de intentos de inicio de sesión.

## Licencia

Proyecto académico. No incluye procesamiento de pagos reales.
