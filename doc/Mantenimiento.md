# Guia de Actualizacion y Limpieza del Servidor (Debian / Ubuntu)

Procedimiento recomendado para mantener actualizado un servidor VPS con **Debian** o **Ubuntu** ejecutando **PirulugCP** y liberar espacio en disco de forma segura.

## 1. Respaldo preventivo (recomendado)

Antes de aplicar actualizaciones mayores del sistema o del panel, genera un respaldo rapido o un snapshot del VPS:

```bash
# Respaldar todos los usuarios (opcional antes de cambios importantes)
v-backup-users
```

## 2. Actualizar Debian / Ubuntu (APT)

Ejecuta como `root`:

```bash
apt update
apt list --upgradable
apt upgrade -y
```

Si existen actualizaciones de kernel o dependencias nuevas que requieren reemplazo de paquetes:

```bash
apt full-upgrade -y
```

Nota sobre paquetes en espera (`hold`): PirulugCP mantiene bloqueados (`apt-mark hold`) los paquetes `hestia`, `hestia-nginx`, `hestia-php` y `hestia-web-terminal` para evitar sobrescrituras accidentales desde repositorios externos. Puedes comprobarlo con:

```bash
apt-mark showhold
```

### Verificar si el servidor requiere reinicio

```bash
if [ -f /var/run/reboot-required ]; then
	echo "El servidor requiere reinicio."
	cat /var/run/reboot-required.pkgs 2>/dev/null || true
else
	echo "No se requiere reinicio."
fi
```

## 3. Actualizar PirulugCP

PirulugCP compila e instala directamente desde `github.com/pirulug/hestiacp` en el propio servidor:

```bash
# Ver versiones disponibles
v-list-sys-hestia-updates

# Actualizar unicamente el panel principal (rapido)
v-update-sys-hestia hestia

# Actualizar todos los componentes (hestia, hestia-nginx, hestia-php, hestia-web-terminal)
v-update-sys-hestia all

# Actualizar un componente especifico desde una rama concreta
v-update-sys-hestia hestia-php main
```

Tambien puedes actualizar desde el panel web en **Actualizaciones** (`/list/updates/`).

## 4. Limpieza segura del servidor

### 4.1 Paquetes huerfanos y cache de APT

```bash
apt autoremove --purge -y
apt autoclean -y
apt clean
```

### 4.2 Logs del sistema (`journald`)

Consulta cuanto espacio ocupan los registros de `systemd` y limitarlos por tiempo o tamaño:

```bash
journalctl --disk-usage
journalctl --vacuum-time=14d
journalctl --vacuum-size=200M
```

### 4.3 Logs rotados antiguos y temporales

```bash
# Eliminar logs comprimidos antiguos (> 14 dias)
find /var/log -type f -name "*.gz" -mtime +14 -delete
find /var/log -type f -name "*.[0-9]" -mtime +14 -delete

# Limpiar residuos de compilacion de PirulugCP si quedaron interrumpidos
rm -rf /root/hestiacp /root/hestiacp-src /tmp/pirulugcp_gh_versions.cache

# Limpiar archivos temporales antiguos en /tmp (> 7 dias) y tmp de usuarios (> 7 dias)
find /tmp -mindepth 1 -mtime +7 -not -name "*.lock" -delete 2>/dev/null || true
find /home/*/tmp -mindepth 1 -mtime +7 -delete 2>/dev/null || true
```

### 4.4 Cache de Nginx (opcional)

```bash
rm -rf /var/cache/nginx/*
systemctl reload nginx
```

### 4.5 Cache de Composer, NPM y PNPM (opcional)

Util si despliegas proyectos con Git/Node/PHP y necesitas recuperar espacio rapido:

```bash
rm -rf /root/.cache/pip /root/.npm /root/.composer/cache
find /home -maxdepth 3 -type d \( -path "*/.npm/_cacache" -o -path "*/.composer/cache" \) -exec rm -rf {} + 2>/dev/null || true
```

### 4.6 Revisar uso de disco y respaldos

```bash
# Espacio libre por particion
df -h

# Directorios mas pesados en la raiz
du -xh --max-depth=1 / | sort -h

# Tamaño ocupado por respaldos locales
du -sh /backup/* 2>/dev/null || true
```

Si `/backup/` ocupa demasiado espacio, elimina respaldos antiguos desde `/list/backup/` o con `v-delete-user-backup <usuario> <archivo.tar>`.

## 5. Comando rapido de actualizacion y limpieza (todo en uno)

```bash
apt update && apt upgrade -y && apt autoremove --purge -y && apt clean && journalctl --vacuum-time=14d && rm -rf /root/hestiacp /root/hestiacp-src && df -h
```

## 6. Verificacion posterior

Comprueba que todos los servicios criticos respondan correctamente tras actualizar:

```bash
nginx -t
v-list-sys-services
```

## 7. Ver versiones de todos los servicios instalados

Ejecuta este comando como `root` para obtener un resumen completo de las versiones de sistema, panel, servidores web, PHP, bases de datos, correo, DNS y herramientas de desarrollo:

```bash
bash -c '
C="\033[1;36m"
G="\033[1;32m"
Y="\033[1;33m"
W="\033[0;37m"
R="\033[0m"

section() { printf "\n${C}=== %s ===${R}\n" "$1"; }
row() { printf "  ${G}%-20s${R} ${Y}%s${R}\n" "$1" "$2"; }

section "Sistema"
row "OS" "$(grep PRETTY_NAME /etc/os-release | cut -d= -f2 | tr -d "\"")"
row "Kernel" "$(uname -r)"

section "PirulugCP"
dpkg-query -W -f="${Package}|${Version}\n" hestia hestia-nginx hestia-php hestia-web-terminal 2>/dev/null | while IFS="|" read -r pkg ver; do
	row "$pkg" "$ver"
done

section "Web y Proxy"
command -v nginx >/dev/null && row "Nginx" "$(nginx -v 2>&1)"
command -v apache2 >/dev/null && row "Apache2" "$(apache2 -v | head -n 1)"

section "PHP (CLI y Multi-PHP)"
command -v php >/dev/null && row "PHP CLI default" "$(php -v | head -n 1)"
for bin in /usr/bin/php[0-9]*; do
	[ -x "$bin" ] && row "$(basename "$bin")" "$("$bin" -v | head -n 1)"
done

section "Bases de Datos"
if command -v mariadb >/dev/null; then
	row "MariaDB" "$(mariadb --version)"
elif command -v mysql >/dev/null; then
	row "MySQL" "$(mysql --version)"
fi
command -v psql >/dev/null && row "PostgreSQL" "$(psql --version)"

section "Correo, DNS y Seguridad"
command -v exim4 >/dev/null && row "Exim4" "$(exim4 -bV | head -n 1)"
command -v dovecot >/dev/null && row "Dovecot" "$(dovecot --version)"
command -v named >/dev/null && row "BIND9" "$(named -v)"
command -v fail2ban-server >/dev/null && row "Fail2Ban" "$(fail2ban-server --version | head -n 1)"
command -v openssl >/dev/null && row "OpenSSL" "$(openssl version)"

section "Herramientas de Desarrollo"
command -v node >/dev/null && row "Node.js" "$(node -v)"
command -v npm >/dev/null && row "NPM" "$(npm -v)"
command -v pnpm >/dev/null && row "PNPM" "$(pnpm -v)"
command -v composer >/dev/null && row "Composer" "$(composer --version 2>/dev/null)"
command -v git >/dev/null && row "Git" "$(git --version)"
command -v python3 >/dev/null && row "Python 3" "$(python3 --version)"
printf "${W}\n${R}"
'
```

## 8. Actualizar Node.js a la version 26 (NodeSource)

Para actualizar un servidor con Node.js 24 (u otra version anterior) a **Node.js 26.x** en Debian / Ubuntu como `root`:

```bash
ARCH=$(dpkg --print-architecture)
curl -fsSL https://deb.nodesource.com/gpgkey/nodesource-repo.gpg.key | gpg --dearmor --yes -o /usr/share/keyrings/nodejs.gpg
echo "deb [arch=${ARCH} signed-by=/usr/share/keyrings/nodejs.gpg] https://deb.nodesource.com/node_26.x nodistro main" > /etc/apt/sources.list.d/nodejs.list
apt update && apt install -y nodejs
rm -f /usr/bin/pnpm /usr/bin/pnpx
npm install -g pnpm
hash -r
node -v && npm -v && pnpm -v
```
