# Documentacion de PirulugCP

Indice general de guias tecnicas y de usuario para operar todos los modulos de **PirulugCP** desde el panel web y la linea de comandos (`v-*`).

## Guias disponibles

- [Usuarios, Planes y Suscripciones](Usuarios.md): gestion de cuentas, cuotas, roles, 2FA, claves SSH/API y control de tiempo de suscripcion con renovacion rapida y suspension automatica.
- [Dominios Web](Web.md): alojamiento web con Nginx/Apache, multi-PHP, SSL Let's Encrypt, instalacion rapida de apps y cambio de propietario entre usuarios.
- [WebSockets (WS / WSS)](WEBSOCKETS.md): creacion y edicion de endpoints WebSocket por dominio, proxy Nginx, servicios `systemd` administrados, seguridad (Token API, Origin, IPs, limite de conexiones) y probador en vivo.
- [Git y GitHub](Github.md): GitHub App en 1 clic, Deploy Keys SSH, webhooks HMAC-SHA256, Build Pipeline, Zero-Downtime con rollback y seleccion de commits al desplegar.
- [Bases de Datos](DataBase.md): administracion de MariaDB/MySQL y PostgreSQL, phpMyAdmin SSO, phpPgAdmin, importacion/exportacion SQL y ejemplos de conexion.
- [Trabajos Cron](Cron.md): tareas programadas con explorador visual de archivos del usuario, asistente de comandos (PHP CLI, Bash, Node.js, Python, curl/wget, WordPress, Laravel) y generador de horarios.
- [Respaldos y Restauracion](Backup.md): respaldos tradicionales `.tar`/`.zst`, exclusiones, restauracion selectiva y snapshots incrementales con Restic.
- [Zonas y Registros DNS](DNS.md): administracion de zonas BIND9, registros, DNSSEC y cluster DNS.
- [Correo Electronico](Correo.md): dominios y buzones de correo con Exim4/Dovecot, DKIM, SSL, Roundcube y SnappyMail.
- [Administracion del Servidor](Servidor.md): servicios, graficos RRD, firewall, Fail2Ban, VPN WireGuard, terminal web, whitelabel y actualizaciones.
- [Mantenimiento, Actualizacion y Limpieza del Servidor](Mantenimiento.md): actualizacion de paquetes Debian/Ubuntu con APT, actualizacion de PirulugCP (`v-update-sys-hestia`), limpieza segura de disco y consulta de versiones de servicios.
