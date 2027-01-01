# Guia de Usuarios, Planes y Suscripciones en PirulugCP

PirulugCP permite administrar multiples cuentas de usuario aisladas con cuotas por plan, roles diferenciados, autenticacion de doble factor (2FA), claves SSH, claves de API y control de **tiempo de suscripcion y vencimiento**.

## Uso desde el Panel Web

### 1. Listado de usuarios (`/list/user/`)

Solo accesible para administradores. Desde aqui puedes:

- Ver uso de disco, ancho de banda y contadores de dominios web, DNS, correo, bases de datos y respaldos.
- **Entrar como usuario** (`loginas`) para administrar sus recursos directamente.
- Ver la **insignia de suscripcion** (activa en verde, por vencer o en periodo de gracia en ambar, vencida en rojo) y ordenar usuarios por fecha de **Vencimiento**.
- Abrir el modal rapido de **Suscripcion** (icono de calendario) para renovar en 1 clic (`+1 mes`, `+3 meses`, `+6 meses`, `+1 ano`, fecha exacta o `Ilimitado`) y quitar la suspension automaticamente si estaba bloqueado.

### 2. Crear o editar un usuario (`/add/user/` y `/edit/user/`)

- **Datos basicos**: nombre de usuario, nombre de contacto, correo, contraseña, idioma, tema (claro/oscuro) y rol (`user`, `admin`, `dns-cluster`).
- **Plan (`/list/package/`)**: define cuotas de disco, ancho de banda, dominios web, bases de datos, correos, respaldos y acceso SSH.
- **Seguridad**: deshabilitar acceso al panel, lista blanca de IPs permitidas, 2FA (TOTP con codigo QR), gestion de claves SSH (`/list/key/`) y claves de acceso API (`/list/access-key/`).
- **Suscripcion y vencimiento** (para cuentas no-admin):
  - Duracion contratada: `Sin vencimiento (Ilimitado)`, `1 mes`, `3 meses`, `6 meses`, `1 ano` o `Fecha personalizada`.
  - Casilla **Suspender cuenta automaticamente al vencer** y **Dias de gracia** (`0` a `90`).
  - En modo edicion, botones rapidos `+1 mes`, `+3 meses`, `+6 meses`, `+1 ano` y casilla para quitar suspension si la nueva fecha queda vigente.
  - Los usuarios normales ven su estado y fecha de vencimiento en modo solo lectura.

## Verificacion automatica de suscripciones

El script `v-check-user-subscriptions` se ejecuta diariamente via cron (`05 00 * * *`):

- Envia una notificacion en el panel cuando faltan `<= 7 dias` para el vencimiento.
- Notifica si la cuenta entra en periodo de gracia.
- Suspende automaticamente la cuenta si supera `SUBSCRIPTION_EXPIRE + SUBSCRIPTION_GRACE_DAYS` y `SUBSCRIPTION_AUTO_SUSPEND='yes'`.
- Las cuentas con `ROLE='admin'` o `ROOT_USER` nunca se suspenden automaticamente.

## Uso desde la linea de comandos (CLI)

```bash
# Crear un usuario
v-add-user nuevo_usuario "ContrasenaSegura123" correo@ejemplo.com default "Nombre Completo"

# Listar usuarios
v-list-users
v-list-users json

# Cambiar plan o contraseña
v-change-user-package nuevo_usuario default
v-change-user-password nuevo_usuario "NuevaClave123"

# Configurar o renovar suscripcion (USER EXPIRE [PLAN] [AUTO_SUSPEND] [GRACE_DAYS] [START_DATE] [UNSUSPEND])
v-change-user-subscription nuevo_usuario 2027-02-01 1m yes 3 2027-01-01 yes
v-change-user-subscription nuevo_usuario unlimited

# Ejecutar manualmente la revision de vencimientos
v-check-user-subscriptions

# Suspender, reactivar o eliminar un usuario
v-suspend-user nuevo_usuario
v-unsuspend-user nuevo_usuario
v-delete-user nuevo_usuario
```

## Archivos de configuracion

- **Perfil del usuario**: `/usr/local/hestia/data/users/<usuario>/user.conf`
- **Planes (packages)**: `/usr/local/hestia/data/packages/*.pkg`
- **Cron diario de suscripciones**: `05 00 * * * sudo /usr/local/hestia/bin/v-check-user-subscriptions`
