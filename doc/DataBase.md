# Guia de Gestion de Bases de Datos en PirulugCP

PirulugCP permite crear, administrar, respaldar y restaurar bases de datos **MariaDB / MySQL** y **PostgreSQL** por usuario, junto con acceso integrado a **phpMyAdmin** (con inicio de sesion unico SSO) y **phpPgAdmin**.

## Motores y herramientas soportadas

- **MariaDB / MySQL**: motor predeterminado (MariaDB 13.1 en instalaciones limpias de PirulugCP), con soporte para `utf8mb4` y phpMyAdmin.
- **PostgreSQL**: soporte opcional seleccionable durante la instalacion, con administracion via phpPgAdmin.
- **Hosts locales y remotos**: por defecto las bases de datos se crean en `localhost`, pero los administradores pueden registrar servidores de base de datos remotos.

## Uso desde el Panel Web

### 1. Listar bases de datos

Accede a **BD** (`/list/db/`). Desde el listado puedes:

- Ver el nombre completo (`<usuario>_<nombre>`), usuario asignado, tipo (`mysql` o `pgsql`), host y uso de disco.
- Abrir **phpMyAdmin** o **phpPgAdmin** (con inicio de sesion automatico si phpMyAdmin SSO esta habilitado).
- **Descargar respaldo SQL** directamente desde la accion de descarga (`/download/database/`).
- **Editar**, **Suspender / Quitar suspension** o **Eliminar** bases de datos individualmente o en lote.

### 2. Crear una base de datos

En **Añadir Base de Datos** (`/add/db/`):

1. **Base de datos**: escribe el nombre corto; PirulugCP agrega automaticamente el prefijo `<usuario>_`.
2. **Usuario**: nombre del usuario de base de datos (tambien lleva el prefijo `<usuario>_`).
3. **Contraseña**: usa el generador automatico o escribe una contraseña segura (minimo 8 caracteres, mayuscula, minuscula y numero).
4. **Tipo**: `mysql` (MariaDB) o `pgsql` (PostgreSQL).
5. **Host**: normalmente `localhost`.
6. **Conjunto de caracteres**: se recomienda `utf8mb4` para compatibilidad completa con acentos y caracteres Unicode.
7. Opcionalmente indica un correo para enviar las credenciales generadas.

### 3. Editar una base de datos

En **Editar Base de Datos** (`/edit/db/?database=<nombre>`) puedes cambiar el **usuario** asignado o actualizar su **contraseña** sin perder los datos existentes.

## Uso desde la linea de comandos (CLI)

Todos los comandos se ejecutan como `root` desde `/usr/local/hestia/bin/`:

### Crear y listar bases de datos

```bash
# Crear una base de datos MariaDB/MySQL
v-add-database usuario nombre_bd usuario_bd "ContrasenaSegura123" mysql localhost utf8mb4

# Listar todas las bases de datos de un usuario
v-list-databases usuario
v-list-databases usuario json

# Ver detalle de una base de datos especifica
v-list-database usuario usuario_nombre_bd json
```

### Modificar usuario, contraseña o propietario

```bash
# Cambiar la contraseña de la base de datos
v-change-database-password usuario usuario_nombre_bd "NuevaContrasena123"

# Cambiar el nombre del usuario de la base de datos
v-change-database-user usuario usuario_nombre_bd usuario_nuevo_user

# Transferir la base de datos a otro usuario del panel
v-change-database-owner usuario_nombre_bd otro_usuario
```

### Exportar e importar respaldos SQL

```bash
# Exportar (dump) a un archivo .sql
v-dump-database usuario usuario_nombre_bd /home/usuario/tmp/respaldo.sql

# Importar un archivo .sql en una base de datos existente
v-import-database usuario usuario_nombre_bd /home/usuario/tmp/respaldo.sql
```

### Suspender, reconstruir y eliminar

```bash
# Suspender y reactivar una base de datos
v-suspend-database usuario usuario_nombre_bd
v-unsuspend-database usuario usuario_nombre_bd

# Reconstruir permisos y configuracion de bases de datos
v-rebuild-databases usuario

# Eliminar una base de datos
v-delete-database usuario usuario_nombre_bd
```

### Administracion de phpMyAdmin SSO y hosts remotos

```bash
# Habilitar o deshabilitar phpMyAdmin Single Sign-On (SSO)
v-add-sys-pma-sso
v-delete-sys-pma-sso

# Restringir o abrir acceso publico a phpMyAdmin
v-add-sys-pma-restrict
v-delete-sys-pma-restrict

# Listar o agregar servidores de bases de datos
v-list-database-hosts
v-add-database-host mysql 10.0.0.20 root "ClaveRootRemota" 500 utf8mb4 3306
```

## Ejemplos de conexion desde aplicaciones

### PHP (PDO con `utf8mb4`)

```php
<?php
$dsn = "mysql:host=127.0.0.1;port=3306;dbname=usuario_miapp;charset=utf8mb4";
$pdo = new PDO($dsn, "usuario_miuser", "ContrasenaSegura123", [
	PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
	PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
	PDO::ATTR_EMULATE_PREPARES => false,
]);
```

### Laravel (`.env`)

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=usuario_miapp
DB_USERNAME=usuario_miuser
DB_PASSWORD="ContrasenaSegura123"
```

### Node.js (`mysql2`)

```javascript
const mysql = require("mysql2/promise");

const pool = mysql.createPool({
	host: "127.0.0.1",
	port: 3306,
	user: "usuario_miuser",
	password: "ContrasenaSegura123",
	database: "usuario_miapp",
	charset: "utf8mb4",
});
```

## Archivos de configuracion y logs

- **Registro de bases de datos del usuario**: `/usr/local/hestia/data/users/<usuario>/db.conf`
- **Configuracion de MariaDB**: `/etc/mysql/mariadb.conf.d/` y `/etc/mysql/my.cnf`
- **Configuracion de PostgreSQL**: `/etc/postgresql/<version>/main/postgresql.conf`
- **Logs de MariaDB**: `/var/log/mysql/error.log` (o `journalctl -u mariadb`)
- **Logs de PostgreSQL**: `/var/log/postgresql/`

## Resolucion de problemas

- **Error `Access denied for user`**:
  - Verifica que el nombre de la base de datos y el usuario incluyan el prefijo `<usuario>_`.
  - Si cambiaste la contraseña manualmente fuera del panel, sincronizala con `v-change-database-password`.
- **No se puede importar un `.sql` grande desde phpMyAdmin**:
  - Sube el archivo por SFTP/File Manager e importalo directamente por CLI con `v-import-database usuario usuario_nombre_bd /ruta/archivo.sql`, o ajusta `upload_max_filesize` y `post_max_size` en `/edit/server/php/`.
- **Error de inicio de sesion automatico en phpMyAdmin (SSO)**:
  - Ejecuta `v-delete-sys-pma-sso && v-add-sys-pma-sso` como `root` para regenerar la configuracion SSO.
- **Uso de disco desactualizado en el listado**:
  - Ejecuta `v-update-databases-disk usuario` para recalcular el tamaño real de las bases de datos.
