# OperacionesC2P

Maqueta funcional web para centralizar el seguimiento básico de proyectos, materiales, suplidores, solicitudes, compras, entregas y pendientes operativos de Corporación 2 Puntas / C2P.

Esta versión está pensada para validación interna. No representa un sistema final ni una aplicación empresarial completa.

## Objetivo

Demostrar, de forma prudente y navegable, cómo un panel administrativo puede ayudar a consultar y actualizar información operativa sin depender de archivos dispersos o controles manuales.

## Stack

- Laravel 13
- Filament Admin Panel 4
- MySQL
- PHP 8.3 o superior
- Node/NPM para assets front-end

Dominio futuro: `https://operacionesc2p.com/`

## Módulos incluidos

- Dashboard con resúmenes operativos
- Proyectos
- Disciplinas
- Materiales
- Suplidores
- Requerimientos de materiales
- Solicitudes y materiales solicitados
- Compras y líneas de compra
- Entregas
- Pendientes

## Instalación local

1. Instalar dependencias:

```bash
composer install
npm install
```

2. Preparar variables de entorno:

```bash
cp .env.example .env
php artisan key:generate
```

3. Crear la base de datos MySQL:

```sql
CREATE DATABASE operacionesc2p CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

4. Ajustar credenciales en `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=operacionesc2p
DB_USERNAME=root
DB_PASSWORD=
```

5. Migrar y cargar datos demo:

```bash
php artisan migrate:fresh --seed
```

Si MySQL local requiere contraseña, actualizar `DB_PASSWORD` antes de ejecutar migraciones. Para una validación rápida sin MySQL se puede usar SQLite temporalmente:

```bash
DB_CONNECTION=sqlite DB_DATABASE="$(pwd)/database/database.sqlite" php artisan migrate:fresh --seed
```

6. Compilar assets si se modifican vistas o estilos:

```bash
npm run build
```

7. Levantar servidor local:

```bash
php artisan serve
```

Abrir `http://127.0.0.1:8000/admin`.

## Acceso demo

- Correo: `admin@operacionesc2p.test`
- Clave: `OperacionesC2P2026!`

## Comandos principales

```bash
php artisan migrate:fresh --seed
php artisan test
php artisan serve
composer run dev
```

## Despliegue

Ver [DEPLOYMENT.md](DEPLOYMENT.md) para los pasos de servidor, variables de producción, DNS y verificación online.

## Nota de alcance

Esta maqueta valida navegación, captura de datos, filtros, búsquedas y flujo básico entre proyectos, requerimientos, solicitudes, compras, entregas y pendientes. Para una fase productiva se deben revisar roles, permisos, auditoría, reportes, importaciones, trazabilidad documental, respaldos y despliegue formal.
