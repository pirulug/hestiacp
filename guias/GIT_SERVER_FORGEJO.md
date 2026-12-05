# Servidor Git Autohosteado (Forgejo) para Administrador en HestiaCP

Guia de instalacion y administracion de **Forgejo** (servidor Git ligero respaldado por MariaDB), integrado exclusivamente para el administrador en **Servidor -> Git Server** (igual que WireGuard VPN).

## Caracteristicas Principales

* **Motor ligero:** Binario unico en Go (~100 MB en disco, 60-120 MB RAM en reposo).
* **Base de datos:** MariaDB nativa de HestiaCP (`forgejo`, `utf8mb4_unicode_ci`) creada automaticamente.
* **Acceso restringido:** Disponible unicamente en **Servidor -> Git Server** para `admin` y con registro publico desactivado (`DISABLE_REGISTRATION = true`).
* **Acceso en `/git/` (puerto 443, igual que phpMyAdmin):** Configurado automaticamente en `https://<hostname>/git/` (por ejemplo `https://hcp.piruhost.xyz/git/`) mediante `nginx.ssl.conf_git` y `nginx.conf_git`, ademas de soportar un subdominio dedicado con SSL Let's Encrypt opcional.
* **Webhooks nativos:** Compatible con `web/api/webhook/index.php` mediante `X-Forgejo-Event` / `X-Forgejo-Signature` y `X-Hub-Signature-256`.

## Comandos de Administracion (`bin/`)

* Instalar Forgejo:

```bash
v-add-sys-git-server
```

* Configurar subdominio dedicado con SSL Let's Encrypt:

```bash
v-change-sys-git-server subdomain git.piruhost.xyz yes admin
```

* Volver a la subruta `/git/` del panel:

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
