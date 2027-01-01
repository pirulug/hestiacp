# Guia de Integracion Git y GitHub en PirulugCP

PirulugCP integra despliegues nativos con **Git** y **GitHub App** por dominio web, con soporte para repositorios publicos y privados, webhooks automaticos, Build Pipeline (Composer, Node.js, PNPM, Laravel), despliegues Zero-Downtime con rollback y seleccion manual de commits.

## Metodos de autenticacion soportados

1. **GitHub App (recomendado)**: conexion en 1 clic mediante Manifest Flow (`/list/github/`), usando tokens efimeros RS256 sin guardar credenciales permanentes en `.git/config`. Soporta tanto una GitHub App global del servidor como una App personal por usuario.
2. **Clave SSH (Deploy Key)**: genera automaticamente una llave SSH exclusiva por dominio (`id_git_<dominio>`) para agregar como Deploy Key en GitHub, GitLab o Bitbucket.
3. **Token HTTPS (Personal Access Token)**: inyecta el token para clonar repositorios privados via HTTPS sin exponerlo en la configuracion visible.
4. **Ninguna (Publico HTTPS)**: para clonar repositorios publicos directamente por URL `https://...`.

## Uso desde el Panel Web

### 1. Conectar cuenta de GitHub (`/list/github/`)

- Como administrador puedes crear la GitHub App global en un clic desde `/list/github/`.
- Cada usuario puede conectar su cuenta de GitHub, explorar sus repositorios con buscador, filtros y paginacion, y vincular cualquier repositorio directamente a un dominio web.

### 2. Configurar despliegue de un dominio (`/edit/git/?domain=tudominio.com`)

Desde la vista **Integracion Git / GitHub** puedes:

- Seleccionar repositorio y rama directamente desde GitHub o introducir cualquier URL Git.
- Definir **Directorio de despliegue** (por defecto `public_html`).
- Configurar **Comandos de construccion (Build Pipeline)** que se ejecutan tras cada pull (por ejemplo `composer install --no-dev`, `pnpm install && pnpm build`, `php artisan migrate --force`).
- Activar **Despliegue automatico por Webhook** (incluye URL del webhook y secreto HMAC-SHA256 con boton de rotacion).
- Activar **Zero-Downtime**: despliega cada version en `.git_releases/rel_<timestamp>`, enlaza `.env` y `storage` compartidos desde `.git_shared/`, cambia el symlink de forma atomica y permite hacer **Rollback** a releases anteriores en un clic.
- **Desplegar ahora / Seleccionar commit**: al pulsar **Desplegar ahora**, el modal lista los ultimos 30 commits disponibles de la rama (marcando el commit actual con `[Actual]`), permite sincronizar commits remotos, elegir un commit especifico para desplegar y decidir si ejecutar o no el Build Pipeline.
- Consultar **Build Log** y **Webhook Log** en tiempo real desde la terminal integrada.

## Uso desde la linea de comandos (CLI)

```bash
# Conectar un repositorio Git a un dominio
v-add-web-domain-git usuario tudominio.com "https://github.com/org/repo.git" main public_html none "" "" yes no

# Consultar estado Git de un dominio
v-list-web-domain-git usuario tudominio.com json

# Listar ultimos commits disponibles (30 commits, haciendo fetch remoto)
v-list-web-domain-git-commits usuario tudominio.com 30 yes

# Hacer pull y ejecutar Build Pipeline
v-update-web-domain-git usuario tudominio.com main yes

# Hacer pull omitiendo Build Pipeline
v-update-web-domain-git usuario tudominio.com main no

# Desplegar un commit especifico por hash
v-update-web-domain-git usuario tudominio.com main yes db7f840a18

# Hacer rollback al release anterior (modo Zero-Downtime)
v-rollback-web-domain-git usuario tudominio.com

# Generar o regenerar SSH Deploy Key y rotar secreto de webhook
v-make-web-domain-git-key usuario tudominio.com yes
v-change-web-domain-git-secret usuario tudominio.com

# Desconectar Git de un dominio
v-delete-web-domain-git usuario tudominio.com
```

## Archivos de configuracion y logs

- **Configuracion Git por usuario**: `/usr/local/hestia/data/users/<usuario>/git.conf`
- **Claves SSH de deploy**: `/home/<usuario>/.ssh/id_git_<dominio>` y `.pub`
- **Releases Zero-Downtime**: `/home/<usuario>/web/<dominio>/.git_releases/` y `.git_shared/`
- **Logs de build y webhook**: `/home/<usuario>/web/<dominio>/log/git_build.log` y `git_webhook.log`
