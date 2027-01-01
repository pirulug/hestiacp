# Guia de Respaldos y Restauracion en PirulugCP

PirulugCP ofrece dos sistemas complementarios de respaldo por usuario: **Respaldos tradicionales en archivo (`.tar` / `.zst`)** y **Respaldos incrementales con Restic**.

## Tipos de respaldo

1. **Respaldos tradicionales (`/list/backup/`)**:
   - Generan un archivo comprimido por usuario con configuracion, dominios web, zonas DNS, correos, bases de datos y trabajos cron.
   - Permiten descarga directa, restauracion completa o restauracion selectiva (solo un dominio web, una base de datos, un correo o un trabajo cron).
   - Soportan almacenamiento local (`/backup`) y remoto (FTP, SFTP, Rclone / S3 / B2).
2. **Respaldos incrementales con Restic (`/list/backup/incremental/`)**:
   - Guardan snapshots deduplicados e incrementales consumiendo mucho menos espacio y ancho de banda.
   - Permiten explorar archivos dentro de un snapshot y restaurar carpetas, sitios o bases de datos especificas.

## Uso desde el Panel Web

### 1. Crear un respaldo manual

1. Entra a **Respaldos** (`/list/backup/`).
2. Pulsa **Crear Respaldo** (`/schedule/backup/`). El proceso se encola en segundo plano y notifica al finalizar.

### 2. Configurar exclusiones (`/list/backup/exclusions/`)

Puedes excluir carpetas pesadas o temporales (como `node_modules`, `cache`, logs o dominios especificos) para acelerar los respaldos y reducir uso de disco.

### 3. Restaurar un respaldo

1. Haz clic sobre la fecha del respaldo deseado en `/list/backup/`.
2. Elige restaurar toda la cuenta o selecciona unicamente los elementos concretos (por ejemplo un dominio web o una base de datos) y pulsa **Restaurar**.

## Uso desde la linea de comandos (CLI)

```bash
# Crear respaldo inmediato de un usuario
v-backup-user usuario

# Crear respaldo de todos los usuarios (tarea programada diaria)
v-backup-users

# Listar respaldos disponibles de un usuario
v-list-user-backups usuario

# Restaurar un respaldo completo
v-restore-user usuario usuario.2027-01-01_05-10-00.tar

# Restaurar solo un dominio web o una base de datos especifica
v-restore-user usuario usuario.2027-01-01_05-10-00.tar tudominio.com no no no no
v-restore-user usuario usuario.2027-01-01_05-10-00.tar no no no usuario_miapp no

# Eliminar un respaldo especifico
v-delete-user-backup usuario usuario.2027-01-01_05-10-00.tar

# Respaldos incrementales con Restic
v-backup-user-restic usuario
v-list-user-backups-restic usuario
```

## Rutas y programacion

- **Directorio local de respaldos**: `/backup/`
- **Cron diario de respaldos**: `10 05 * * * sudo /usr/local/hestia/bin/v-backup-users` (en `/var/spool/cron/crontabs/hestiaweb`)
- **Logs de respaldos**: `/var/log/hestia/backup.log`
- **Exclusiones del usuario**: `/usr/local/hestia/data/users/<usuario>/backup-exclusions.conf`
