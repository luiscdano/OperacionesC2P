# Despliegue - OperacionesC2P

Esta guía resume los pasos para publicar la maqueta en un servidor con PHP, Composer, Node y MySQL.

## Requisitos del servidor

- PHP 8.3 o superior
- Composer
- Node.js y NPM
- MySQL
- Extensiones PHP requeridas por Laravel: `pdo_mysql`, `mbstring`, `openssl`, `ctype`, `fileinfo`, `tokenizer`, `xml`, `curl`, `zip`
- Servidor web apuntando el document root a la carpeta `public`

## Variables de entorno

En el servidor, copiar `.env.production.example` como `.env`:

```bash
cp .env.production.example .env
```

Completar:

```env
APP_KEY=
DB_DATABASE=operacionesc2p
DB_USERNAME=usuario_mysql
DB_PASSWORD=clave_mysql
```

Generar la llave:

```bash
php artisan key:generate
```

## Instalación

```bash
composer install --no-dev --optimize-autoloader
npm install
npm run build
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Permisos

El usuario del servidor web debe poder escribir en:

```bash
storage
bootstrap/cache
```

## Dominio

En el DNS del dominio, apuntar:

```text
A      @      IP_DEL_SERVIDOR
CNAME  www    operacionesc2p.com
```

Luego activar SSL para `operacionesc2p.com` y `www.operacionesc2p.com`.

## Verificación

Abrir:

```text
https://operacionesc2p.com/admin
```

Usuario demo:

```text
admin@operacionesc2p.test
OperacionesC2P2026!
```

Antes de una presentación formal, cambiar la clave del usuario demo o crear un usuario administrativo nuevo.
