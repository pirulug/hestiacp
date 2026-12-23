# PirulugCP (Fork de Hestia Control Panel)

**PirulugCP** es un fork personalizado de [Hestia Control Panel](https://github.com/hestiacp/hestiacp) mantenido por **PiruHost / pirulug**, diseñado para compilación 100% autónoma desde código fuente en GitHub (`pirulug/hestiacp`) y despliegues independientes en servidores VPS con Debian y Ubuntu.

Versión actual: `v2026-12-6` (ver historial completo en [CHANGELOG.md](CHANGELOG.md)).

## Sistemas Operativos Soportados

- **Debian**: 12, 13
- **Ubuntu**: 22.04 LTS, 24.04 LTS, 26.04 LTS

## Características Principales

### Arquitectura y Panel Web

- **Arquitectura MVC moderna**: Front Controller (`web/index.php`), enrutador `Hestia\Http\Router`, controladores OOP, middlewares y vistas/assets organizados bajo `web/views/`.
- **Interfaz nativa en español**: Traducida directamente sin sobrecarga de `gettext`.
- **Diseño adaptable y temas**: Modo claro (`light`), oscuro (`dark`) y automático del sistema (`system`) con cambio en 1 clic, tipografías autoalojadas (`Manrope Variable` y `Fira Code Variable`) e iconos semánticos con Bootstrap Icons.
- **Núcleo Rust (`hestia-core`)**: Binario compilado sin dependencias externas (`src/rust/hestia-core`) para acelerar métricas del sistema (`/proc`), listado de clientes WireGuard, estado/logs de Git y verificación HMAC-SHA256 de webhooks, con fallback automático en Bash/PHP.
- **Compilación 100% directa desde GitHub**: Instalación y actualizaciones compiladas directamente desde `pirulug/hestiacp` en el VPS, sin dependencias externas de repositorios `apt.hestiacp.com`.

### Integración Nativa de Git, GitHub App y VPN

- **GitHub App integrada**: Configuración en 1 clic mediante Manifest Flow (a nivel de servidor o por usuario), tokens efímeros RS256 sin credenciales guardadas en disco y selector buscable de repositorios y ramas.
- **Despliegues continuos y webhooks**: Despachador global y por usuario con verificación HMAC-SHA256, bloqueo `flock` por dominio, pipeline de construcción para Node.js, PNPM y Composer, visor de logs en vivo y despliegues Zero-Downtime con rollback (`v-rollback-web-domain-git`).
- **VPN WireGuard nativa**: Administración de servidor y clientes WireGuard desde el panel y CLI (`v-add-sys-vpn`, `v-add-vpn-client`, `v-auto-vpn-client`) con generación de códigos QR.

### Stack de Servicios

- **Servidor Web**: Apache2 / NGINX (`hestia-nginx` 1.31.11 Mainline) con PHP-FPM multi-versión (PHP 5.6 a 8.6, por defecto PHP 8.6; `hestia-php` 8.6.1).
- **Bases de Datos**: MariaDB 13.1 / MySQL y PostgreSQL con inicio de sesión único (SSO) en phpMyAdmin protegido con HMAC-SHA256.
- **Entorno de Desarrollo**: Node.js 26.x, PNPM 12.30.1 y Composer unificado.
- **DNS y Correo**: BIND con DNSSEC y clustering; Exim, Dovecot, ClamAV, SpamAssassin, Roundcube y SnappyMail.
- **Herramientas Integradas**: Gestor de archivos (FileGator con tema propio), terminal web integrada (`hestia-web-terminal`), instalador rápido de aplicaciones web (WordPress, Laravel, Moodle, phpBB y más), certificados SSL gratuitos vía Let's Encrypt y cortafuegos (`iptables`, `fail2ban`, `ipset`).

## Instalación Rápida en VPS Nuevo

Para compilar e instalar PirulugCP directamente desde el código fuente sin depender de repositorios binarios externos:

```bash
# 1. Instalar herramientas base
apt-get update && apt-get install -y git build-essential

# 2. Clonar el repositorio
cd /tmp
rm -rf /tmp/hestiacp /tmp/hestiacp-src
git clone https://github.com/pirulug/hestiacp.git /tmp/hestiacp

# 3. Compilar paquetes .deb locales
cd /tmp/hestiacp/src
./hst_autocompile.sh --all --noinstall --keepbuild "~localsrc"

# 4. Ejecutar el instalador usando los paquetes compilados
# Usar hst-install-debian.sh en Debian o hst-install-ubuntu.sh en Ubuntu
cd /tmp/hestiacp/install
bash hst-install-debian.sh \
  --port "8083" \
  --lang "es" \
  --hostname "hcp.piruhost.xyz" \
  --username "admin" \
  --with-debs /tmp/hestiacp-src/deb \
  --force
```

## Actualización en Servidores Existentes

Para compilar e instalar las últimas actualizaciones directamente desde GitHub en un servidor en producción:

```bash
# Actualizar todos los paquetes (hestia, hestia-nginx, hestia-php, hestia-web-terminal)
v-update-sys-hestia all

# O actualizar solo el panel principal
v-update-sys-hestia hestia
```

También se puede actualizar desde una rama específica o compilar en caliente manualmente:

```bash
v-update-sys-hestia-git pirulug main install
systemctl restart hestia
```

```bash
cd /tmp
rm -rf /tmp/hestiacp /tmp/hestiacp-src
git clone --depth 1 https://github.com/pirulug/hestiacp.git /tmp/hestiacp
chmod +x /tmp/hestiacp/src/*.sh /tmp/hestiacp/bin/* /tmp/hestiacp/install/*.sh
export BUILD_DIR=/tmp/hestiacp-src
cd /tmp/hestiacp/src
./hst_autocompile.sh --hestia --install "~localsrc"
systemctl restart hestia
```

## Compilación de Assets (Desarrollo)

Cualquier modificación en `web/views/css/src/` o `web/views/js/src/` debe compilarse antes de publicar los cambios:

```bash
npm install
node build.js
```

## Documentación y Guías

Toda la documentación operativa, comandos de mantenimiento y notas técnicas se encuentran en [`guias/`](guias/README.md):

| Documento | Descripción |
| :--- | :--- |
| [guias/COMMANDS.md](guias/COMMANDS.md) | Comandos frecuentes de actualización, permisos (`chmod +x`), liberación de espacio, SSL Let's Encrypt y personalización. |
| [guias/OPCIONES.md](guias/OPCIONES.md) | Configuración del Gestor de Archivos (File Manager), SSO en phpMyAdmin y soporte Node.js / PNPM. |
| [guias/VPN_WIREGUARD.md](guias/VPN_WIREGUARD.md) | Guía de instalación, gestión de clientes y automatización de WireGuard VPN. |
| [guias/GUIA_SINCRONIZACION.md](guias/GUIA_SINCRONIZACION.md) | Procedimiento paso a paso para sincronizar el fork con el repositorio oficial (`upstream`). |
| [guias/RAMAS.md](guias/RAMAS.md) | Organización y navegación entre ramas (`main`, `upstream-latest`, `upstream-1.10.5`). |
| [guias/ERROR.md](guias/ERROR.md) | Registro técnico de causas raíz, trazabilidad de commits y resolución de errores críticos. |
| [guias/C2.txt](guias/C2.txt) | Scripts rápidos para compilación en caliente y corrección de permisos en servidor. |

## Sincronización con Upstream

Para integrar novedades y parches de seguridad desde el repositorio oficial de HestiaCP:

```bash
git fetch upstream
git merge upstream/main
git push origin main
```

Consulta [guias/GUIA_SINCRONIZACION.md](guias/GUIA_SINCRONIZACION.md) para el flujo completo y resolución de conflictos.

## Directrices para Desarrolladores y Agentes de IA

| Recurso | Propósito |
| :--- | :--- |
| [CHANGELOG.md](CHANGELOG.md) | Registro detallado de versiones y cambios de PirulugCP. |
| [AGENTS.md](AGENTS.md) | Reglas operativas, convenciones de código, arquitectura y verificaciones obligatorias. |
| [MEMORY.md](MEMORY.md) | Memoria persistente del proyecto y soluciones a problemas conocidos. |
| [.agents/rules/](.agents/rules/) | Reglas modulares de espacio de trabajo para estándares de código y flujo Git. |
| [.agents/skills/](.agents/skills/) | Habilidades automatizadas del repositorio (incluyendo gestión de releases con `nueva-version`). |

## Licencia y Créditos

Este proyecto es un fork de [HestiaCP](https://github.com/hestiacp/hestiacp), distribuido bajo la licencia [GPL v3](LICENSE) y basado originalmente en VestaCP.
