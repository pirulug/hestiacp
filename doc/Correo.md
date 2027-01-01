# Guia de Correo Electronico en PirulugCP

PirulugCP proporciona un servidor de correo completo basado en **Exim4** (SMTP), **Dovecot** (IMAP/POP3), **SpamAssassin / ClamAV** (opcionales) y clientes webmail **Roundcube** o **SnappyMail**, con certificados SSL por dominio y firma **DKIM**.

## Uso desde el Panel Web

### 1. Dominios de correo (`/list/mail/`)

Al crear o editar un dominio de correo (`/add/mail/` y `/edit/mail/`):

- **Soporte DKIM**: genera automaticamente claves DKIM para mejorar la entregabilidad.
- **SSL y Let's Encrypt**: protege `mail.<dominio>` y `webmail.<dominio>` con TLS.
- **Cliente Webmail**: elige `Roundcube`, `SnappyMail` o deshabilitalo por dominio.
- **Catch-All y Rate Limit**: define cuenta receptora por defecto y limite de envios por hora.
- **SMTP Relay**: configura un servidor SMTP externo por dominio si el VPS tiene el puerto 25 restringido.

### 2. Cuentas de correo (`/list/mail/?domain=tudominio.com`)

Desde cada cuenta (`/add/mail/?domain=...` y `/edit/mail/?domain=...&account=...`) puedes configurar:

- Contraseña, cuota de buzon en MB (o ilimitada), alias de correo, reenvios automaticos y respuesta automatica (vacaciones).
- Acceso rapido al **Webmail** desde el listado.

## Configuracion recomendada para clientes IMAP / SMTP

- **Servidor entrante (IMAP)**: `mail.<tudominio.com>`, puerto `993` (SSL/TLS) o `143` (STARTTLS).
- **Servidor saliente (SMTP)**: `mail.<tudominio.com>`, puerto `465` (SSL/TLS) o `587` (STARTTLS).
- **Usuario**: direccion de correo completa (`contacto@tudominio.com`).

## Uso desde la linea de comandos (CLI)

```bash
# Crear un dominio de correo con DKIM y SSL
v-add-mail-domain usuario tudominio.com
v-add-mail-domain-dkim usuario tudominio.com
v-add-letsencrypt-domain usuario mail.tudominio.com "" yes

# Crear, editar y listar cuentas de correo
v-add-mail-account usuario tudominio.com contacto "ContrasenaSegura123" 1024
v-list-mail-accounts usuario tudominio.com
v-change-mail-account-password usuario tudominio.com contacto "NuevaClave123"

# Configurar reenvio y respuesta automatica
v-add-mail-account-forward usuario tudominio.com contacto destino@ejemplo.com
v-add-mail-account-autoreply usuario tudominio.com contacto "Fuera de oficina"

# Reconstruir configuracion de correo
v-rebuild-mail-domains usuario
```

## Archivos de configuracion y logs

- **Configuracion de correo por usuario**: `/usr/local/hestia/data/users/<usuario>/mail.conf`
- **Buzones de correo**: `/home/<usuario>/mail/<dominio>/<cuenta>/`
- **Logs SMTP (Exim4)**: `/var/log/exim4/mainlog` y `/var/log/exim4/rejectlog`
- **Logs IMAP/POP3 (Dovecot)**: `/var/log/dovecot.log`
