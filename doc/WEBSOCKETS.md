# Guia de Uso de WebSockets (WS / WSS) en PirulugCP

PirulugCP incluye soporte nativo para crear y administrar endpoints **WebSocket (`ws://` y `wss://`)** por dominio web sin editar manualmente archivos de Nginx ni servicios `systemd`.

## Que permite hacer

- Exponer rutas WebSocket publicas (por ejemplo `/ws`, `/socket.io/`, `/app`) apuntando a un servidor local (`127.0.0.1:<puerto>`).
- Aprovechar automaticamente el certificado SSL del dominio para ofrecer conexiones seguras `wss://`.
- Configurar timeouts extendidos (`86400s` por defecto) y desactivar el buffering de Nginx para evitar cortes prematuros.
- Opcionalmente crear y controlar un servicio `systemd` en segundo plano bajo el usuario propietario del dominio (con reinicio automatico y visor de logs).
- Probar la conexion WebSocket directamente desde el navegador con el probador integrado.

## Uso desde el Panel Web

### 1. Acceder al gestor de WebSockets

Puedes entrar de dos maneras:

1. En **Dominios Web** (`/list/web/`), haz clic en el icono **WebSockets** de la fila del dominio.
2. Dentro de **Editar Dominio Web** (`/edit/web/?domain=tudominio.com`), pulsa el boton **WebSockets** en la barra superior.

La URL directa es:

```text
/edit/websocket/?domain=tudominio.com
```

### 2. Crear un endpoint WebSocket

En la columna **Nuevo WebSocket**:

1. Opcionalmente elige una **plantilla rapida** (`Socket.IO`, `Laravel Reverb`, `Node.js / WS`, `PHP Ratchet` o `Python`) para rellenar ruta, puerto y comando sugerido.
2. Configura los campos principales:
   - **Ruta publica**: ruta expuesta en tu dominio (por ejemplo `/ws` o `/socket.io/`).
   - **Puerto local**: puerto TCP en el que escucha tu aplicacion local (`1024` a `65535`).
   - **Ruta backend (opcional)**: dejar vacio para conservar la misma ruta al reenviar al backend.
   - **Timeout (segundos)**: tiempo maximo de inactividad antes de cerrar la conexion (por defecto `86400`).
3. Si deseas que PirulugCP mantenga vivo el proceso automaticamente, marca **Administrar servidor en segundo plano (systemd)** e indica:
   - **Directorio de trabajo**: ruta dentro de `/home/<usuario>/web/<dominio>/` (por defecto `public_html`).
   - **Comando de inicio**: comando exacto que arranca tu servidor (por ejemplo `node server.js`).
4. Pulsa **Crear WebSocket**. PirulugCP genera la configuracion de Nginx, valida la sintaxis con `nginx -t` (revirtiendo automaticamente si hubiera algun error) y recarga Nginx.

### 3. Opciones de seguridad integradas en el panel

Cada endpoint WebSocket puede protegerse directamente desde `/edit/websocket/?domain=tudominio.com`:

- **Token de acceso (tipo API)**:
  - Activa **Proteger con Token de acceso (tipo API)** y genera o define un token secreto (8 a 128 caracteres).
  - Nginx bloquea con `403 Forbidden` cualquier conexion que no incluya el token valido por alguna de estas tres vias:
    - Query string (ideal para navegadores): `wss://tudominio.com/ws?token=<TOKEN>`
    - Cabecera HTTP: `X-WS-Token: <TOKEN>`
    - Cabecera estandar API: `Authorization: Bearer <TOKEN>`
  - Puedes copiar o rotar el token en cualquier momento con el boton **Rotar token**.
- **Dominios permitidos (`Origin`)**:
  - Lista de dominios u origenes permitidos separados por coma (ejemplo: `https://tudominio.com, app.tudominio.com`). Nginx rechaza con `403 Forbidden` conexiones cuya cabecera `Origin` no coincida, protegiendo contra accesos desde webs externas.
- **IPs permitidas**:
  - Lista de IPs o rangos CIDR separados por coma (ejemplo: `1.2.3.4, 192.168.1.0/24`). Cualquier otra IP recibe `403 Forbidden`.
- **Limite de conexiones simultaneas por IP**:
  - Define cuantas conexiones WebSocket abiertas puede mantener una misma IP al mismo tiempo (`0` = sin limite). Al superarlo, Nginx responde `429 Too Many Requests`.

### 4. Monitorear, controlar y probar

En la columna **Endpoints configurados** veras cada WebSocket con:

- **URL lista para copiar** (`wss://tudominio.com/ws` si SSL esta activo, o `ws://` si no).
- **Estado del puerto**: `Puerto activo` (escuchando) o `Puerto cerrado`.
- **Estado del servicio** (cuando es administrado): `active`, `inactive` o `failed`.
- **Acciones**: `Probar`, `Iniciar`, `Reiniciar`, `Detener`, `Logs` y `Eliminar`.

Al pulsar **Probar**, la URL se carga en el **Probador WebSocket en vivo**, se conecta al instante y te permite enviar mensajes de texto o JSON para verificar las respuestas en tiempo real.

## Ejemplos practicos

### Ejemplo 1: Servidor WebSocket en Node.js (`ws`)

Instala la libreria en el directorio de tu sitio:

```bash
cd /home/usuario/web/tudominio.com/public_html
npm init -y
npm install ws
```

Crea `server.js`:

```javascript
const { WebSocketServer } = require("ws");

const wss = new WebSocketServer({ host: "127.0.0.1", port: 8080 });

wss.on("connection", (ws) => {
	ws.send(JSON.stringify({ status: "connected", message: "Hola desde PirulugCP" }));

	ws.on("message", (data) => {
		ws.send(JSON.stringify({ echo: data.toString() }));
	});
});

console.log("WebSocket escuchando en 127.0.0.1:8080");
```

Configuracion en el panel:

- **Ruta publica**: `/ws`
- **Puerto local**: `8080`
- **Administrar servidor en segundo plano**: activado
- **Comando de inicio**: `node server.js`

Conexion desde el cliente (navegador):

```javascript
const socket = new WebSocket("wss://tudominio.com/ws");

socket.addEventListener("open", () => {
	socket.send(JSON.stringify({ event: "ping" }));
});

socket.addEventListener("message", (event) => {
	console.log("Mensaje recibido:", event.data);
});
```

### Ejemplo 2: Socket.IO

- **Ruta publica**: `/socket.io/`
- **Puerto local**: `3000`
- **Comando de inicio**: `node server.js`

Cliente:

```javascript
const socket = io("https://tudominio.com", {
	path: "/socket.io/",
	transports: ["websocket", "polling"],
});
```

### Ejemplo 3: Laravel Reverb

- **Ruta publica**: `/app`
- **Puerto local**: `8080`
- **Directorio de trabajo**: `/home/usuario/web/tudominio.com/public_html`
- **Comando de inicio**: `php artisan reverb:start --host=127.0.0.1 --port=8080`

## Uso desde la linea de comandos (CLI)

Todos los comandos se encuentran en `/usr/local/hestia/bin/`:

### Crear un WebSocket (solo proxy Nginx)

```bash
v-add-web-domain-websocket usuario tudominio.com /ws 8080
```

### Crear un WebSocket con servicio systemd administrado

El comando de inicio debe enviarse codificado en Base64:

```bash
CMD_B64=$(printf "%s" "node server.js" | base64 -w 0)
v-add-web-domain-websocket usuario tudominio.com /ws 8080 127.0.0.1 "" 86400 yes "/home/usuario/web/tudominio.com/public_html" "$CMD_B64"
```

### Listar WebSockets de un dominio

```bash
v-list-web-domain-websockets usuario tudominio.com json
```

### Controlar servicio o reconstruir reglas Nginx

```bash
v-manage-web-domain-websocket usuario tudominio.com <WS_ID> start
v-manage-web-domain-websocket usuario tudominio.com <WS_ID> stop
v-manage-web-domain-websocket usuario tudominio.com <WS_ID> restart
v-manage-web-domain-websocket usuario tudominio.com all rebuild
```

### Eliminar un WebSocket

```bash
v-delete-web-domain-websocket usuario tudominio.com <WS_ID>
```

## Archivos de configuracion y logs

- **Registro de endpoints**: `/usr/local/hestia/data/users/<usuario>/websocket.conf`
- **Reglas Nginx HTTP/HTTPS**:
  - `/home/<usuario>/conf/web/<dominio>/nginx.conf_websocket`
  - `/home/<usuario>/conf/web/<dominio>/nginx.ssl.conf_websocket`
- **Unidad systemd (si aplica)**: `/etc/systemd/system/hestia-ws-<usuario>-<id>.service`
- **Logs del servicio**: `/home/<usuario>/web/<dominio>/log/ws_<id>.log`

Nota: las reglas `nginx.conf_websocket` y `nginx.ssl.conf_websocket` se conservan automaticamente al ejecutar `v-rebuild-web-domain` o renovar certificados SSL. Al eliminar el dominio con `v-delete-web-domain`, los servicios y registros asociados se limpian automaticamente.

## Resolucion de problemas

- **El estado muestra "Puerto cerrado" o error 502 Bad Gateway**:
  - Verifica que tu servidor este escuchando en `127.0.0.1` y en el mismo puerto configurado.
  - Si usas servicio administrado, abre el boton **Logs** en el panel para revisar errores de arranque o dependencias faltantes.
- **No conecta con `wss://`**:
  - Confirma que el dominio tenga SSL activo en **Editar Dominio Web**. Si el dominio no usa HTTPS, utiliza `ws://`.
- **La conexion se cierra tras un tiempo sin mensajes**:
  - Implementa mensajes periodicos `ping`/`pong` en tu aplicacion o verifica que el timeout configurado sea suficiente (hasta `86400` segundos).
