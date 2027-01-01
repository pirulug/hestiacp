# Guia de Dominios Web en PirulugCP

PirulugCP permite alojar y administrar sitios PHP, Node.js, estaticos y aplicaciones modernas sobre **Nginx + PHP-FPM** o **Nginx (proxy) + Apache**, con SSL automatico de Let's Encrypt, multi-PHP (incluyendo PHP 8.6), integracion Git, WebSockets y transferencia de propietario.

## Uso desde el Panel Web

### 1. Listar dominios web (`/list/web/`)

Desde el listado de dominios web puedes:

- Consultar IP asignada, uso de disco, ancho de banda, estado de SSL y estadisticas.
- Acceder rapidamente a **Editar**, **Descargar sitio**, **Git / GitHub**, **WebSockets**, **Registros (Logs)**, **Suspender** o **Eliminar**.
- **Cambiar propietario** (solo administradores): pulsa el icono de usuario en la fila o en la barra superior de **Editar Dominio Web** para transferir un dominio completo a otro usuario del servidor.

### 2. Crear y editar un dominio web (`/add/web/` y `/edit/web/`)

Opciones principales al configurar un dominio:

- **Alias**: subdominios o dominios adicionales (por ejemplo `www.tudominio.com`).
- **SSL y Let's Encrypt**: emision y renovacion automatica de certificados, redireccion HTTP a HTTPS (Force SSL) y HSTS.
- **Plantilla Web y Backend PHP**: seleccion de plantilla Nginx/Apache (WordPress, Laravel, Symfony, etc.) y version de PHP-FPM por dominio.
- **Soporte de Proxy y Cache**: extensiones servidas directamente por Nginx (`css, js, webp, avif, woff2, ...`), cache FastCGI/Proxy y boton para purgar cache de Nginx.
- **Directorio raiz personalizado (Custom Document Root)**: util para frameworks como Laravel (`public`) o aplicaciones compiladas (`dist`).
- **Instalacion rapida de aplicaciones (`/add/webapp/`)**: instalador en un clic para WordPress, Laravel, PrestaShop, Moodle, phpBB, Nextcloud y otros.
- **Cuentas FTP adicionales** y **autenticacion HTTP basica**.

## Cambio de propietario de un dominio web

Solo los administradores pueden transferir un dominio entre usuarios. Al confirmar la transferencia:

- Se valida que el usuario destino no haya superado su limite `WEB_DOMAINS` ni este suspendido.
- Se mueven los archivos web, permisos de disco, certificados SSL, cuentas FTP, configuracion de **Git (`git.conf`)** y claves SSH de deploy (`id_git_*`).
- Si existen para el mismo dominio, tambien se transfieren la zona **DNS** y el dominio de **Correo**.

## Uso desde la linea de comandos (CLI)

```bash
# Crear un dominio web
v-add-web-domain usuario tudominio.com

# Habilitar SSL de Let's Encrypt y redireccion HTTPS
v-add-letsencrypt-domain usuario tudominio.com www.tudominio.com
v-add-web-domain-ssl-force usuario tudominio.com

# Cambiar version de PHP-FPM de un dominio
v-change-web-domain-backend-tpl usuario tudominio.com PHP-8_4

# Cambiar directorio raiz personalizado (ejemplo Laravel)
v-change-web-domain-docroot usuario tudominio.com tudominio.com public

# Transferir un dominio a otro usuario
v-change-domain-owner tudominio.com nuevo_usuario

# Reconstruir configuracion web de un dominio o de todo el usuario
v-rebuild-web-domain usuario tudominio.com
v-rebuild-web-domains usuario

# Suspender, reactivar o eliminar un dominio
v-suspend-web-domain usuario tudominio.com
v-unsuspend-web-domain usuario tudominio.com
v-delete-web-domain usuario tudominio.com
```

## Estructura de archivos y logs

- **Archivos publicos del sitio**: `/home/<usuario>/web/<dominio>/public_html`
- **Plantillas y configuracion Nginx/Apache del dominio**: `/home/<usuario>/conf/web/<dominio>/`
- **Logs de acceso y errores**: `/var/log/nginx/domains/<dominio>.log` y `/var/log/nginx/domains/<dominio>.error.log` (y `/home/<usuario>/web/<dominio>/log/`)
- **Registro de dominios del usuario**: `/usr/local/hestia/data/users/<usuario>/web.conf`
