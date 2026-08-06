# Diagrama de caso de uso del proceso de compra

**Vexia Deluxe** — Flujo completo que sigue un cliente desde que entra al catálogo hasta que recibe la confirmación de su pedido.

## Diagrama de secuencia (Mermaid)

```mermaid
sequenceDiagram
    autonumber
    actor C as Cliente
    participant N as Navegador
    participant A as Aplicación (Laravel)
    participant S as Sesión / Cookie
    participant D as Base de datos

    C->>N: Visita el catálogo /productos
    N->>A: GET /productos
    A->>D: Consulta productos activos (búsqueda/filtros)
    D-->>A: Lista de productos
    A-->>N: Página HTML con catálogo
    N-->>C: Muestra el catálogo

    C->>N: Abre un producto
    N->>A: GET /productos/{id}
    A->>S: Actualiza cookie "ultimos_productos_vistos" (máx. 5)
    S-->>A: Cookie actualizada
    A-->>N: Detalle del producto + vistos recientemente
    N-->>C: Muestra el detalle

    C->>N: Agrega al carrito (cantidad)
    N->>A: POST /carrito/{id}
    A->>A: Valida stock disponible
    A->>S: Guarda item en la sesión (carrito)
    A-->>N: Redirección al carrito
    N-->>C: Carrito con resumen (subtotal, impuesto 15 %, envío)

    C->>N: Inicia sesión / se registra
    N->>A: POST /login o /registro
    A->>D: Autentica al usuario (bcrypt)
    D-->>A: Usuario válido
    A-->>N: Sesión iniciada

    C->>N: Va al checkout (pagar)
    N->>A: GET /checkout
    A->>A: Verifica carrito no vacío y sesión activa
    A-->>N: Formulario de pago (tarjeta o PayPal)

    C->>N: Envía datos de pago
    N->>A: POST /checkout (tarjeta: Luhn + expiración + CVV)
    A->>A: Pago simulado (PaymentService)
    A->>D: Crea Order + OrderItems (estado "confirmado", número VX-...)
    A->>D: Decrementa el stock de los productos
    A->>S: Vacía el carrito
    A-->>N: Redirección a confirmación
    N-->>C: Número de seguimiento y resumen del pedido
```

## Diagrama de flujo del proceso de pago (Mermaid)

```mermaid
flowchart TD
    A[Usuario en el carrito] --> B{¿Está autenticado?}
    B -- No --> C[Redirigir a /login]
    C --> D[Iniciar sesión o registrarse]
    D --> B
    B -- Sí --> E{¿Carrito vacío?}
    E -- Sí --> F[Redirigir al catálogo]
    E -- No --> G[Formulario de checkout]
    G --> H{¿Método de pago?}
    H -- Tarjeta --> I[Validar tarjeta]
    I -- Válida --> J[Procesar pago simulado]
    I -- Inválida --> K[Mostrar error en el formulario]
    K --> G
    H -- PayPal --> J
    J --> L[Crear orden + items]
    L --> M[Decrementar stock]
    M --> N[Vaciar carrito]
    N --> O[Mostrar confirmación con número de seguimiento]
```

## Roles y permisos

| Actor | Acciones permitidas | Rutas |
|-------|--------------------|-------|
| Visitante | Ver catálogo, ver productos, registrarse, iniciar sesión | `GET /productos`, `GET /productos/{id}`, `GET /registro`, `GET /login` |
| Cliente | Todo lo del visitante + carrito, checkout, pedidos propios, perfil | `POST /carrito`, `GET /checkout`, `GET /pedidos`, `GET /perfil` |
| Administrador | Todo lo anterior + reportes de ventas en PDF | `GET /admin/reportes`, `GET /admin/reportes/...` |
