# Despliegue, SSL y hosting — Vexia Deluxe

## 1. Preparar el entorno de producción

```bash
composer install --optimize-autoloader --no-dev
npm ci && npm run build

cp .env.example .env
php artisan key:generate
```

Editar `.env` para producción:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://tudominio.com
SESSION_SECURE_COOKIE=true
```

Crear la base de datos y poblarla:

```bash
# Linux/macOS
touch database/database.sqlite
# Windows PowerShell
New-Item database/database.sqlite

php artisan migrate --force
php artisan db:seed --force   # opcional: datos de ejemplo
```

Caches de configuración (opcional pero recomendado):

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 2. Hosting compartido (XAMPP / cPanel)

El proyecto debe ubicarse en el **document root** (por ejemplo `htdocs/proyectoWeb` en XAMPP) o publicarse mediante el `.htaccess` raíz para redirigir a `public/`:

```apache
# .htaccess en la raíz del proyecto (fuera de public/)
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

Requisitos del servidor:
- PHP ≥ 8.2 con extensiones `pdo_sqlite`, `openssl`, `mbstring`, `fileinfo`, `dom`, `xml`, `gd` (para PDF con DomPDF).
- Apache con `mod_rewrite` activado (XAMPP lo trae por defecto).
- El archivo `database/database.sqlite` debe tener permisos de escritura.

## 3. HTTPS con Let's Encrypt (Certbot)

### En un VPS con Apache (Ubuntu/Debian)

```bash
sudo apt install certbot python3-certbot-apache
sudo certbot --apache -d tudominio.com -d www.tudominio.com
```

Certbot configura Apache, renueva el certificado automáticamente (systemd timer) y deja el sitio servido por HTTPS.

### Forzar HTTPS

En `public/.htaccess`:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
</IfModule>
```

### Redirigir HTTP → HTTPS en Nginx

```nginx
server {
    listen 80;
    server_name tudominio.com www.tudominio.com;
    return 301 https://$host$request_uri;
}
```

## 4. Verificación final

- [ ] `https://tudominio.com` responde por HTTPS (candado válido).
- [ ] Sin errores 500 en la consola del navegador.
- [ ] `php artisan test` pasa en el entorno de desarrollo.
- [ ] `APP_DEBUG=false` y `APP_ENV=production` activos.
- [ ] La cookie `ultimos_productos_vistos` se marca como `Secure` y `HttpOnly`.
