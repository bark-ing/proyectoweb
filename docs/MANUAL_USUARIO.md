# Manual de usuario — Vexia Deluxe

## 1. Acceso a la aplicación

Arrancar el servidor desde la carpeta del proyecto:

```bash
php artisan serve
```

Abrir en el navegador: `http://localhost:8000`.

## 2. Cuentas de prueba

| Rol | Correo | Contraseña |
|-----|--------|------------|
| Administrador | `admin@vexia.com` | `password` |
| Cliente | `cliente@vexia.com` | `password` |

También puedes crear una cuenta nueva desde **Registrarse** en la esquina superior derecha.

## 3. Como cliente (visitante)

### Explorar el catálogo
- La página de inicio (`/`) muestra la portada y categorías destacadas.
- **Catálogo** (`/productos`): lista de productos con paginación (9 por página).
  - **Buscar**: escribir en el cuadro de búsqueda y pulsar Enter.
  - **Filtrar por categoría**: seleccionar desde el menú o el desplegable del catálogo.
  - **Filtrar por precio**: indicar un rango mínimo/máximo.
- **Detalle de producto** (`/productos/{id}`): foto, precio, stock, descripción y botón de añadir al carrito. Al final se muestran los **últimos 5 productos vistos** (recuerda tu visita mediante una cookie).

### Carrito
- **Añadir**: elige la cantidad (no puede superar el stock) y pulsa *Agregar al carrito*.
- La sección **Mi carrito** (`/carrito`) muestra el desglose:
  - Subtotal.
  - Impuesto (15 %).
  - Envío ($5.00; **gratis si el subtotal es ≥ $100.00**).
  - Total.
- Puedes **actualizar cantidades**, **eliminar** un producto o **vaciar** el carrito.

## 4. Como cliente (autenticado)

### Comprar (checkout)
1. Pulsa **Pagar ahora** en el carrito.
2. Completa la dirección de envío.
3. Elige el método de pago:
   - **Tarjeta**: usa un número válido (por ejemplo `4242 4242 4242 4242`), una fecha de expiración futura en formato `MM/AA` y un CVV de 3 dígitos. El pago es **simulado** (no se cobra nada).
   - **PayPal**: sin datos adicionales (también simulado).
4. Confirma la compra. Recibirás un **número de seguimiento** con formato `VX-AAAA...` y el resumen del pedido.

### Mis pedidos
- **Mis pedidos** (`/pedidos`): historial de todas tus compras.
- Cada pedido muestra su estado (confirmado), total y número de seguimiento; desde el detalle puedes ver los artículos.

### Perfil
- **Mi perfil** (`/perfil`): consulta y modifica tus datos (nombre, teléfono, dirección).
- Cambia tu contraseña introduciendo la actual y la nueva.

## 5. Como administrador

### Reportes de ventas (PDF)
1. Inicia sesión con `admin@vexia.com` / `password`.
2. Ve a **Reportes** en el menú superior.
3. Opciones disponibles:
   - **Ventas por mes**: tabla mensual de pedidos e ingresos con botón *Descargar PDF*.
   - **Ventas por cliente**: total gastado por cada cliente con botón *Descargar PDF*.

Los PDF se generan al instante con DomPDF y se abren/guardan en el navegador.

## 6. Solución de problemas

| Problema | Solución |
|----------|----------|
| `No application encryption key` | Ejecutar `php artisan key:generate` |
| Tablas no encontradas | Ejecutar `php artisan migrate:fresh --seed` |
| Estilos sin cargar | Ejecutar `npm install` y `npm run build` |
| El envío no baja de $5 | Recordar: es gratis solo desde $100.00 de subtotal |
| Error al pagar con tarjeta | Usar un número que pase la validación de Luhn y una expiración futura |
