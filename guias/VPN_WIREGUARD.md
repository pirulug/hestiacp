# Guia de Servicio VPN WireGuard en HestiaCP

Este documento describe la arquitectura, operacion y mantenimiento del servicio nativo de WireGuard VPN implementado en este fork de Hestia Control Panel.

## Descripcion General

El servicio permite configurar el servidor HestiaCP (Debian / Ubuntu VPS) como un nodo central (Hub / Relay) de VPN para interconectar dispositivos remotos (ej. laptops Windows, dispositivos moviles) y redes locales privadas (ej. servidores Homelab detras de CGNAT o routers residenciales sin apertura de puertos).

## Componentes y Arquitectura

* Servicio systemd: `wg-quick@wg0`
* Interfaz de red: `wg0`
* Subred privada predeterminada: `10.66.66.0/24` (servidor toma `10.66.66.1`)
* Puerto predeterminado: `51820` (UDP)
* Directorio de datos: `$HESTIA/data/vpn/`
  * `server.conf`: Parametros del servidor (puerto, subred, endpoint publico, DNS, llave publica).
  * `peers.conf`: Registro de clientes y subredes enrutadas.
  * `clients/<CLIENT>.conf`: Archivos de configuracion listos para importar.
* Configuracion activa en Linux: `/etc/wireguard/wg0.conf`

## Comandos CLI (`bin/`)

### Administracion del Servidor
* Inicializar VPN:
  `v-add-sys-vpn [PUERTO] [SUBRED] [DNS] [IP_PUBLICA] [MTU]`
  Ejemplo: `v-add-sys-vpn 51820 10.66.66.0/24 "1.1.1.1, 8.8.8.8" "" 1420`
* Consultar estado del servidor:
  `v-list-sys-vpn [FORMAT]`
* Modificar configuracion del servidor:
  `v-change-sys-vpn [PUERTO] [DNS] [IP_PUBLICA] [MTU]`
* Desactivar y eliminar VPN:
  `v-delete-sys-vpn`

### Administracion de Clientes (Peers)
* Agregar cliente:
  `v-add-vpn-client CLIENT [ROUTED_NETS] [TUNNEL_MODE] [DNS] [COMMENT] [MTU]`
  * `CLIENT`: Nombre alfanumerico (ej. `windows-pc`, `homelab`).
  * `ROUTED_NETS`: Subred LAN opcional detras del peer (ej. `192.168.1.0/24`).
  * `TUNNEL_MODE`: `split` (predeterminado, solo enruta subredes VPN/LAN) o `full` (`0.0.0.0/0`).
  * `DNS`: Servidores DNS opcionales.
  * `COMMENT`: Descripcion del peer.
  * `MTU`: MTU opcional (1280-1500); si se omite hereda el del servidor.
* Listar clientes:
  `v-list-vpn-clients [FORMAT]`
* Ver configuracion de un cliente:
  `v-list-vpn-client CLIENT [FORMAT]`
* Rotar llaves de un cliente (conservando su IP asignada):
  `v-change-vpn-client-key CLIENT`
* Suspender / Reactivar cliente:
  `v-suspend-vpn-client CLIENT`
  `v-unsuspend-vpn-client CLIENT`
* Eliminar cliente:
  `v-delete-vpn-client CLIENT`

## Escenario: Conectar Windows a Homelab a traves de HestiaCP

1. Desde el panel web en Server -> VPN (o via CLI con `v-add-vpn-client`):
   * Crear cliente `homelab` con subred enrutada `192.168.1.0/24`.
   * Crear cliente `windows-pc` en modo `split`.
2. En el servidor Homelab:
   * Descargar `homelab.conf` y guardarlo en `/etc/wireguard/wg0.conf`.
   * Habilitar el servicio: `systemctl enable --now wg-quick@wg0`.
   * El tunel enviara keepalive cada 25 segundos atravesando el NAT residencial.
3. En la maquina con Windows:
   * Importar `windows-pc.conf` en el cliente WireGuard para Windows y activar el tunel.
   * Conectarse directamente a la IP VPN del homelab (`10.66.66.3`) o a cualquier equipo de la red `192.168.1.0/24`.

## Escenario: Acceder a Ollama local (Windows) desde el VPS

Permite que aplicaciones alojadas en el VPS (Laravel, Node.js, n8n, Python) consuman modelos de Ollama ejecutandose en tu PC Windows sin exponer el puerto `11434` a Internet.

1. Verificar la IP VPN asignada al PC en **Server -> VPN** (por ejemplo `10.66.66.2`).
2. En Windows, configurar `OLLAMA_HOST` para escuchar en la red VPN (o en `0.0.0.0:11434` si tambien lo usas en `localhost`):
   ```powershell
   setx OLLAMA_HOST "0.0.0.0:11434"
   ```
   Reiniciar Ollama completamente desde la bandeja del sistema y verificar con `netstat -ano | findstr 11434`.
3. En PowerShell como Administrador, restringir el puerto `11434` unicamente a la IP del servidor VPN (`10.66.66.1`):
   ```powershell
   New-NetFirewallRule -DisplayName "Ollama WireGuard Only" -Direction Inbound -Protocol TCP -LocalPort 11434 -RemoteAddress 10.66.66.1 -Action Allow
   ```
4. Verificar conectividad desde el VPS:
   ```bash
   curl http://10.66.66.2:11434/api/tags
   ```
   Configurar `http://10.66.66.2:11434` como endpoint de Ollama en las aplicaciones del VPS (si se usa proxy inverso en Nginx, establecer `proxy_read_timeout 300s;`).

### Consumir Ollama desde un proyecto web alojado en el VPS (ejemplo: pirulug.com)

Cuando un sitio web alojado en el propio VPS necesita comunicarse con Ollama en tu PC a traves del tunel WireGuard, existen dos opciones:

#### Opcion 1 (Recomendada): Llamada directa desde el backend

El frontend del navegador nunca debe conectarse directamente a la IP de la VPN (`10.66.66.2`). El backend de tu proyecto (PHP/Laravel, Node.js, Python) se ejecuta en el mismo VPS y si tiene acceso directo al tunel.

Ejemplo en Laravel / PHP (`.env` y controlador):

```env
OLLAMA_HOST="http://10.66.66.2:11434"
```

```php
$response = Http::timeout(120)->post(env("OLLAMA_HOST") . "/api/generate", [
    "model" => "llama3",
    "prompt" => $request->input("prompt"),
    "stream" => false,
]);
```

Ejemplo en Node.js:

```javascript
const res = await fetch("http://10.66.66.2:11434/api/generate", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ model: "llama3", prompt: "Hola", stream: false }),
});
```

#### Opcion 2 (Opcional): Proxy inverso en Nginx con autenticacion

Si necesitas exponer un endpoint bajo tu dominio (`https://pirulug.com/ollama/`) para que lo consuma otro servicio externo o el frontend, protege la ruta con un token Bearer en `/home/<usuario>/conf/web/pirulug.com/nginx.ssl.conf_ollama`:

```nginx
location /ollama/ {
    if ($http_authorization != "Bearer TU_TOKEN_SECRETO_LARGO") {
        return 401;
    }

    proxy_pass http://10.66.66.2:11434/;
    proxy_http_version 1.1;
    proxy_set_header Host $host;
    proxy_buffering off;
    proxy_read_timeout 300s;
}
```

Validar y recargar Nginx en el VPS:

```bash
nginx -t && systemctl reload nginx
```


