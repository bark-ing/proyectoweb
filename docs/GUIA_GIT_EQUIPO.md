# Guía de trabajo en equipo con Git — Vexia Deluxe

Organización del repositorio para **5 integrantes**:

- El código base completo vive en la rama **`main`**.
- Cada integrante trabaja en **su propia rama** (por ejemplo `rama-ana`, `rama-luis`).
- Cada mejora se integra mediante un **Pull Request (PR)** en GitHub.

## Flujo general

```
main (base)
  └── rama-ana   → mejora 1 (módulo/sesión)  → PR → merge
  └── rama-luis  → mejora 2 (módulo/estilos) → PR → merge
  └── rama-maria → mejora 3 → PR → merge
  └── rama-juan  → mejora 4 → PR → merge
  └── rama-pedro → mejora 5 → PR → merge
```

## Paso 0 (solo una vez) — líder del equipo

1. Crear una cuenta en [github.com](https://github.com).
2. En GitHub, botón **New repository**:
   - Nombre: `proyectoWeb`.
   - Público o privado (cualquiera sirve).
   - **NO marcar** "Add a README", "Add .gitignore" ni licencia (evita conflictos).
3. Copiar la URL del repositorio (formato `https://github.com/USUARIO/proyectoWeb.git`).
4. Con el proyecto abierto en esta máquina (líder):

```bash
git remote add origin https://github.com/USUARIO/proyectoWeb.git
git push -u origin main
```

## Paso 1 — cada integrante clona el proyecto

Cada uno en su propia computadora:

```bash
git clone https://github.com/USUARIO/proyectoWeb.git
cd proyectoWeb
git config user.name "Nombre Apellido"     # el tuyo
git config user.email "tu@correo.com"      # el tuyo
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
npm install && npm run build
php artisan serve
```

## Paso 2 — cada integrante crea su rama y hace su mejora

```bash
git checkout -b rama-TUNOMBRE
```

Hacer la mejora (editar archivos), probarla y luego:

```bash
git add .
git commit -m "Descripción de la mejora"
git push -u origin rama-TUNOMBRE
```

## Paso 3 — Pull Request en GitHub

1. En github.com, GitHub muestra el aviso "Compare & pull request" para la rama recién subida.
2. Crear el PR hacia **`main`**, describir la mejora.
3. El líder revisa y pulsa **Merge pull request**.

## Paso 4 — el líder actualiza su copia

```bash
git checkout main
git pull origin main
```

## Mantener la rama actualizada (si el PR tarda)

```bash
git checkout rama-TUNOMBRE
git pull origin main
```

Si hay conflictos, se resuelven manualmente en los archivos marcados y luego:

```bash
git add .
git commit -m "Resuelve conflictos"
git push
```

## Reglas simples

- Trabajar solo en **tu rama**, nunca directo en `main`.
- Commits en español y descriptivos (`git commit -m "Agrega búsqueda por talla"`).
- Antes de crear el PR, ejecutar `php artisan test` para verificar que todo sigue funcionando.
- Si dos personas editan el mismo archivo, la última en integrarse resuelve los conflictos.
