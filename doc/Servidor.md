# Guia de Administracion del Servidor en PirulugCP

La seccion **Servidor** (`/list/server/` y `/edit/server/`, exclusiva para administradores) centraliza el estado de servicios, recursos del sistema, firewall, VPN WireGuard, terminal web, personalizacion de marca (whitelabel) y actualizaciones del panel.

## Secciones principales

### 1. Servicios y monitoreo (`/list/server/` y `/list/rrd/`)

- **Estado de servicios**: consulta CPU, RAM y tiempo activo de Nginx, Apache, PHP-FPM, MariaDB, PostgreSQL, Exim4, Dovecot, BIND9, Fail2Ban y Cron, con botones **Reiniciar**, **Iniciar** y **Detener**.
- **Graficos RRD (`/list/rrd/`)**: graficas historicas de carga, memoria, trafico de red y uso de disco (actualizadas cada 5 minutos por `v-update-sys-rrd`).
- **Configuracion de servicios (`/edit/server/{servicio}`)**: edicion directa de `nginx`, `apache2`, `php`, `mariadb`, `postgresql`, `bind9`, `dovecot`, `exim4`, `vsftpd`, `proftpd`, `sshd`, `fail2ban` y `iptables`.

### 2. Configuracion general y Whitelabel (`/edit/server/` y `/edit/server/whitelabel/`)

- Versiones de PHP instaladas y version PHP CLI predeterminada.
- Politicas de seguridad, puertos del panel, respaldo automatico, API del sistema y notificaciones.
- **Whitelabel**: personalizacion del nombre del panel, logotipo claro/oscuro, titulo y textos de marca.

### 3. Firewall y Fail2Ban (`/list/firewall/`)

- Reglas de entrada/salida (`ACCEPT` / `DROP`), listas IPSet (`/list/firewall/ipset/`) y gestion de IPs bloqueadas por Fail2Ban (`/list/firewall/banlist/`).

### 4. VPN WireGuard (`/list/vpn/`)

- Creacion y gestion de clientes WireGuard con descarga directa de perfil `.conf`, codigo QR y endpoint de auto-aprovisionamiento (`/api/vpn/auto`).

### 5. Terminal Web (`/list/terminal/`)

- Consola interactiva en el navegador basada en `xterm.js` + WebGL para administrar el servidor sin abrir un cliente SSH externo.

### 6. Actualizaciones y compilacion directa (`/list/updates/`)

PirulugCP compila y actualiza directamente desde GitHub (`pirulug/hestiacp`) sin depender de repositorios APT externos de HestiaCP.

## Uso desde la linea de comandos (CLI)

```bash
# Ver informacion del sistema y estado de servicios
v-list-sys-info
v-list-sys-services

# Reiniciar un servicio del servidor
v-restart-service nginx
v-restart-service mariadb

# Gestion de versiones PHP instaladas
v-list-sys-php
v-add-web-php 8.4

# Gestion de firewall y Fail2Ban
v-list-firewall
v-add-firewall-rule ACCEPT 0.0.0.0/0 8080 TCP "Custom Port"
v-list-firewall-ban

# Verificar y aplicar actualizaciones de PirulugCP
v-list-sys-hestia-updates
v-update-sys-hestia
```

## Archivos de configuracion clave

- **Configuracion global del panel**: `/usr/local/hestia/conf/hestia.conf`
- **Nginx del panel (puerto 8083)**: `/usr/local/hestia/nginx/conf/nginx.conf`
- **Logs del panel**: `/var/log/hestia/system.log`, `/var/log/hestia/error.log` y `/var/log/hestia/nginx-error.log`
- **Crontab del sistema PirulugCP**: `/var/spool/cron/crontabs/hestiaweb`
