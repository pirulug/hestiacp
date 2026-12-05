# Servidor Git Autohosteado (Gogs) para Administrador en HestiaCP

Guia de instalacion y administracion de **Gogs** (servidor Git ultraligero en Go, ~20-40 MB RAM en reposo), respaldado por **MariaDB** e integrado exclusivamente para el administrador en **Servidor -> Git Server** (igual que WireGuard VPN).

## Caracteristicas Principales

* **Motor ultraligero:** Binario unico en Go instalado en `/opt/gogs/gogs` (~30 MB en disco, 20-40 MB RAM en reposo).
* **Base de datos:** MariaDB nativa de HestiaCP (`gogs`, `utf8mb4_unicode_ci`) creada automaticamente.
* **Acceso en `/git/` (puerto 443, igual que phpMyAdmin):** Configurado automaticamente en `https://<hostname>/git/` (por ejemplo `https://hcp.piruhost.xyz/git/`) mediante `nginx.ssl.conf_git` y `nginx.conf_git`, ademas de soportar un subdominio dedicado con SSL Let's Encrypt opcional.
* **Acceso restringido:** Disponible unicamente en **Servidor -> Git Server** para `admin` y con registro publico desactivado (`DISABLE_REGISTRATION = true`).
* **Webhooks nativos:** Compatible con `web/api/webhook/index.php` mediante `X-Gogs-Event` / `X-Gogs-Signature`.

## Comandos de Administracion (`bin/`)

* Instalar Gogs:

```bash
v-add-sys-git-server
```

* Configurar subdominio dedicado con SSL Let's Encrypt:

```bash
v-change-sys-git-server subdomain git.piruhost.xyz yes admin
```

* Volver a `https://<hostname>/git/`:

```bash
v-change-sys-git-server subdomain none
```

* Consultar estado en JSON:

```bash
v-list-sys-git-server json
```

* Desinstalar (pasar `yes` para purgar repositorios y base de datos MariaDB):

```bash
v-delete-sys-git-server
```
