# Guia de Trabajos Cron en PirulugCP

Los **Trabajos Cron** permiten programar la ejecucion automatica de scripts PHP, Bash, Node.js, Python o peticiones HTTP en horarios definidos por cada usuario.

## Uso desde el Panel Web

### 1. Listar y administrar trabajos Cron (`/list/cron/`)

- Consulta todos los trabajos programados con su comando y expresion de horario (`Minuto`, `Hora`, `Dia`, `Mes`, `Dia de la semana`).
- Activa o desactiva **Notificaciones** de salida por correo (`CRON_REPORTS`).
- Edita, suspende, reactiva o elimina trabajos de forma individual o masiva.

### 2. Crear o editar un trabajo Cron (`/add/cron/` y `/edit/cron/`)

PirulugCP integra tres herramientas para facilitar la configuracion sin errores de sintaxis:

1. **Explorador visual de archivos (boton `Elegir archivo`)**:
   - Abre un modal conectado de forma segura al directorio personal del usuario (`/home/<usuario>`).
   - Incluye accesos rapidos a `Inicio`, `web` y la carpeta `public_html` de cada dominio web del usuario, ademas de breadcrumbs navegables y filtro instantaneo.
   - Detecta automaticamente el interprete recomendado segun el archivo seleccionado (`.php`, `.sh`, `.js`, `.py`, `artisan`, `wp-cron.php`).
2. **Asistente de comandos (boton `Asistente de comando`)**:
   - Permite elegir el tipo de comando y construirlo con vista previa:
     - **PHP CLI** (listando todas las versiones instaladas en el servidor, por ejemplo `/usr/bin/php8.4`).
     - **Script Bash** (`/bin/bash`).
     - **Node.js** (`node`).
     - **Python 3** (`python3`).
     - **Peticion HTTP** (`curl -s` o `wget -q -O -`) autocompletando dominios del usuario.
     - **WordPress Cron** (`wp-cron.php`).
     - **Laravel Scheduler** (`artisan schedule:run`).
   - Incluye la casilla **Silenciar salida (`> /dev/null 2>&1`)** para evitar correos innecesarios.
3. **Generador visual de horario**:
   - Pestanas por `Minutos`, `Cada hora`, `Diariamente`, `Semanalmente` y `Mensualmente` que rellenan automaticamente los 5 campos de horario.

## Ejemplos frecuentes

### Laravel Scheduler (cada minuto)

```text
Minuto: * | Hora: * | Dia: * | Mes: * | Dia de la semana: *
Comando: /usr/bin/php /home/usuario/web/tudominio.com/public_html/artisan schedule:run > /dev/null 2>&1
```

### WordPress Cron (cada 5 minutos)

```text
Minuto: */5 | Hora: * | Dia: * | Mes: * | Dia de la semana: *
Comando: /usr/bin/php /home/usuario/web/tudominio.com/public_html/wp-cron.php > /dev/null 2>&1
```

### Script Bash diario a las 03:00

```text
Minuto: 0 | Hora: 3 | Dia: * | Mes: * | Dia de la semana: *
Comando: /bin/bash /home/usuario/scripts/limpieza.sh > /dev/null 2>&1
```

## Uso desde la linea de comandos (CLI)

```bash
# Agregar un trabajo cron (cada 5 minutos)
v-add-cron-job usuario "*/5" "*" "*" "*" "*" "/usr/bin/php /home/usuario/web/tudominio.com/public_html/cron.php > /dev/null 2>&1"

# Listar trabajos cron de un usuario
v-list-cron-jobs usuario
v-list-cron-jobs usuario json

# Editar trabajo cron por ID de job
v-change-cron-job usuario 1 "0" "2" "*" "*" "*" "/bin/bash /home/usuario/scripts/backup.sh"

# Suspender, reactivar o eliminar un trabajo cron
v-suspend-cron-job usuario 1
v-unsuspend-cron-job usuario 1
v-delete-cron-job usuario 1

# Habilitar o deshabilitar reportes por correo de cron
v-add-cron-reports usuario
v-delete-cron-reports usuario
```

## Archivos de configuracion

- **Registro en PirulugCP**: `/usr/local/hestia/data/users/<usuario>/cron.conf`
- **Crontab del sistema del usuario**: `/var/spool/cron/crontabs/<usuario>`
