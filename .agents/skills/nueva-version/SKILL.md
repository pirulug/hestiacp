---
name: nueva-version
description: >-
  Crea una nueva version y release de PirulugCP (pirulug/hestiacp): revisa commits
  desde la ultima etiqueta, actualiza CHANGELOG.md y archivos de version, normaliza
  LF, valida sintaxis, crea commit/tag en Git, publica GitHub Release y opcionalmente
  compila y sube los paquetes .deb desde WSL Debian.
---

# Crear Nueva Version de PirulugCP

Procedimiento estandar para generar una nueva version (`vYYYY-MM-N`) en este repositorio (`pirulug/hestiacp`).

## Reglas Obligatorias

- No usar emojis en `CHANGELOG.md`, mensajes de commit ni notas de release.
- No usar separadores horizontales `---` en `CHANGELOG.md` ni en notas de release.
- Nunca modificar ramas `upstream-*`; trabajar siempre sobre `main`.
- Al usar `gh release`, especificar siempre `--repo pirulug/hestiacp` para evitar publicar en el repositorio oficial `hestiacp/hestiacp`.

## Paso 1: Auditar Cambios Desde la Ultima Version

1. Consultar la ultima etiqueta y los commits pendientes:

```bash
git tag --sort=-v:refname | head -n 5
git log <ULTIMA_TAG>..HEAD --oneline
git status --short
```

2. Calcular la nueva version usando el formato `vYYYY-MM-N`:
   - Si el ano y mes coinciden con `<ULTIMA_TAG>`, incrementar `N` en 1 (ejemplo: `v2026-12-5` -> `v2026-12-6`).
   - Si cambio el mes o el ano, iniciar en `N=1` (ejemplo: `v2027-01-1`).
   - Para `package.json`, usar puntos en lugar de guiones (`YYYY.MM.N`, ejemplo: `2026.12.6`).

## Paso 2: Actualizar Archivos de Version y CHANGELOG

Actualizar los 5 archivos siguientes con el nuevo numero de version:

1. `CHANGELOG.md`: agregar al inicio (debajo de la introduccion) la seccion `## [vYYYY-MM-N] - PirulugCP Release` resumiendo de forma clara todos los commits y cambios locales desde la ultima version.
2. `src/deb/hestia/control`: actualizar `Version: YYYY-MM-N`.
3. `package.json`: actualizar `"version": "YYYY.MM.N"`.
4. `install/hst-install-debian.sh`: actualizar `HESTIA_INSTALL_VER='YYYY-MM-N'`.
5. `install/hst-install-ubuntu.sh`: actualizar `HESTIA_INSTALL_VER='YYYY-MM-N'`.

## Paso 3: Normalizar LF y Validar Antes de Confirmar

1. Asegurar saltos de linea LF (`\n`, sin `\r\n`) en `src/deb/hestia/control`, `install/hst-install-debian.sh`, `install/hst-install-ubuntu.sh` y cualquier script modificado en `bin/`, `func/` o `src/`.
2. Validar sintaxis:
   - Scripts Bash modificados: `bash -n <archivo>` (en Windows usar `"C:\Program Files\Git\bin\bash.exe" -n`).
   - Archivos PHP modificados: `php -l <archivo>`.
   - Si hubo cambios en `web/views/css/src/` o `web/views/js/src/`: ejecutar `node build.js`.

## Paso 4: Commit, Etiqueta y Push

```bash
git add -A
git commit -m "chore(release): bump to vYYYY-MM-N and update changelog"
git tag -a "vYYYY-MM-N" -m "Release vYYYY-MM-N"
git push origin main
git push origin "vYYYY-MM-N"
```

## Paso 5: Publicar Release en GitHub

Guardar las notas de la nueva version en un archivo temporal (sin `---` ni emojis) y publicar el release:

```bash
gh release create "vYYYY-MM-N" \
  --repo "pirulug/hestiacp" \
  --title "vYYYY-MM-N - PirulugCP Release" \
  --notes-file ".tmp/release_notes_vYYYY-MM-N.md"
```

Eliminar el archivo temporal de notas al finalizar.

## Paso 6 (Opcional): Compilar y Adjuntar Paquetes `.deb` en WSL Debian

Ejecutar solo si el usuario solicita compilar y subir los `.deb` al release:

1. Usar `/root/hestiacp-build` dentro de WSL Debian (nunca `/tmp`, ya que `tmpfs` se vacia al cerrarse WSL).
2. Excluir `.git`, `.tmp`, `.docker`, `.apt`, `.vpn_rust`, `node_modules`, `web/vendor` y `src/rust/hestia-core/target` al copiar el proyecto con `tar`.
3. Ejecutar `./hst_autocompile.sh --hestia --noinstall '~localsrc'` (o `--all` si cambiaron `src/deb/nginx`, `src/deb/php` o `src/deb/web-terminal`).
4. Copiar los `.deb` generados a `.tmp/` y subirlos al release:

```bash
gh release upload "vYYYY-MM-N" .tmp/*.deb --repo "pirulug/hestiacp" --clobber
```
