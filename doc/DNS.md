# Guia de Zonas y Registros DNS en PirulugCP

PirulugCP gestiona zonas DNS autoritativas mediante **BIND9**, incluyendo registros estandar (`A`, `AAAA`, `CNAME`, `MX`, `TXT`, `SRV`, `CAA`, `NS`), soporte **DNSSEC** y sincronizacion con **cluster DNS**.

## Uso desde el Panel Web

### 1. Listar zonas DNS (`/list/dns/`)

- Visualiza todos los dominios DNS del usuario, direccion IP, numero de registros, plantilla aplicada y estado de DNSSEC.
- Accede al listado de registros de cada zona haciendo clic en el nombre del dominio.

### 2. Crear una zona DNS (`/add/dns/`)

1. Indica el **Dominio** y la **Direccion IP**.
2. Selecciona la **Plantilla DNS** (crea automaticamente registros base `A`, `www`, `MX`, `SPF`, `DMARC`, etc.).
3. Opcionalmente activa **DNSSEC** y personaliza los servidores de nombres (NS).

### 3. Administrar registros (`/list/dns/?domain=tudominio.com`)

- Agrega, edita o elimina registros (`A`, `AAAA`, `CNAME`, `MX`, `TXT`, `SRV`, `CAA`, `PTR`, `TLSA`).
- Configura TTL personalizado y prioridad en registros `MX` / `SRV`.

## Uso desde la linea de comandos (CLI)

```bash
# Crear una zona DNS
v-add-dns-domain usuario tudominio.com 203.0.113.10

# Listar zonas DNS y registros de una zona
v-list-dns-domains usuario
v-list-dns-records usuario tudominio.com

# Agregar registros DNS (USER DOMAIN RECORD TYPE VALUE [PRIORITY] [ID] [RESTART] [TTL])
v-add-dns-record usuario tudominio.com app A 203.0.113.10
v-add-dns-record usuario tudominio.com api CNAME tudominio.com.
v-add-dns-record usuario tudominio.com "@" TXT "v=spf1 a mx ~all"

# Reconstruir zonas DNS y sincronizar cluster
v-rebuild-dns-domains usuario
v-sync-dns-cluster

# Eliminar un registro por ID o toda la zona DNS
v-delete-dns-record usuario tudominio.com 15
v-delete-dns-domain usuario tudominio.com
```

## Archivos de configuracion

- **Zonas del usuario**: `/usr/local/hestia/data/users/<usuario>/dns.conf` y `/usr/local/hestia/data/users/<usuario>/dns/<dominio>.conf`
- **Archivos de zona BIND9**: `/home/<usuario>/conf/dns/<dominio>.db`
- **Configuracion de BIND9**: `/etc/bind/named.conf`
