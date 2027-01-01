# Changelog

All notable changes to this project will be documented in this file.

## [v2027-01-1] - PirulugCP Release

- Add native WebSocket (`ws://` / `wss://`) management per web domain (`/edit/websocket/?domain=...`, `WebSocketController`, `edit_web_websocket.php`, `webSocketManager.js`) with Nginx reverse proxy rules (`v-add-web-domain-websocket`, `v-change-web-domain-websocket`, `v-manage-web-domain-websocket`, `v-list-web-domain-websockets`, `v-delete-web-domain-websocket`), `proxy_hide_header X-Powered-By` override for `Upgrade` handshakes, optional managed `systemd` background services with live logs, browser WebSocket tester, and endpoint editing modal
- Add WebSocket endpoint security controls in the panel: API access token (`?token=`, `X-WS-Token`, `Authorization: Bearer`) with one-click rotation, allowed domains (`Origin`), allowed IPs/CIDR, and per-IP simultaneous connection limits (`limit_conn`), plus full usage documentation in `doc/WEBSOCKETS.md`
- Add Git commit selection in `/edit/git/` deploy modal (`v-list-web-domain-git-commits`, `v-update-web-domain-git` optional `[COMMIT]` argument, `GitController::fetchCommits`) and fix `git clone` / `fetch` under `user_exec` by enforcing `HOME="$HOMEDIR/$user"` and `GIT_TERMINAL_PROMPT=0` with real Git stderr reporting
- Remove Alpine.js (`alpinejs`, `@alpinejs/collapse`) and migrate notifications, `BulkEdit`, form dirty state, globals, and reactive UI directives to pure Vanilla JS (`vanillaState.js`), and implement Vanilla JS PJAX navigation (`pjax.js`) with top progress bar and `pjax:before-swap` / `pjax:after-swap` lifecycle cleanup
- Replace third-party JS/CSS/PHP dependencies with Vanilla implementations: `nanoid` (`crypto.getRandomValues`), `check-password-strength`, `normalize.css` (reset in `base.css`), `hestiacp/phpquoteshellarg` (`web/inc/quoteshellarg.php`), `divinity76/cloudflare-ip-validator` (`is_cloudflare_ip` with `inet_pton` in `web/inc/helpers.php`), and remove unused `symfony/console`
- Fix UI styling issues across light and dark themes: checkbox overlap over labels in `.form-check`, dark theme `.password-meter` background, `.form-select` arrow contrast, `.form-control.highlighted` dark palette, Bootstrap Icons eye toggle on password fields, and `<dialog>` centering

## [v2026-12-7] - PirulugCP Release

- Add web domain ownership transfer UI for administrators (`POST /change/web/owner`, `WebController::changeOwner`, `_change_owner_modal.php`, `webDomainOwner.js`) from both `/list/web/` and `/edit/web/`, and enhance `bin/v-change-domain-owner` to validate target `WEB_DOMAINS` quota and migrate Git integration config (`git.conf`) and deploy SSH keys
- Add user subscription duration and expiration management (`bin/v-change-user-subscription`, `bin/v-check-user-subscriptions`, daily cron in Debian/Ubuntu installers, `POST /renew/user/subscription`, `UserController::renewSubscription`) with presets (`1m`, `3m`, `6m`, `12m`, `custom`, `unlimited`), grace days, automatic suspension for non-admin accounts, status badges, sorting by expiration, and quick-renewal modal (`_subscription_fields.php`, `userSubscription.js`)
- Add interactive Cron Job command builder and secure user file picker modal (`GET /api/cron/files`, `CronController::files`, `_command_helper.php`, `cronCommandHelper.js`) supporting installed PHP CLI versions, Bash, Node.js, Python 3, `curl`, `wget`, WordPress Cron, Laravel Scheduler, and automatic interpreter detection
- Refine dark and default CSS themes (`default.css`, `dark.css`), login views, layout structure, and maintenance documentation (`README.md`)

## [v2026-12-6] - PirulugCP Release

- Fix `/edit/server/php/` error on multi-PHP servers by selecting a single active `php.ini` in `bin/v-list-sys-php-config` and guarding multi-path values in `ServerController::editService()`
- Make the floating back-to-top button (`.button-floating-top`) appear only after scrolling past 400px with smooth scroll behavior (`web/views/js/src/backToTop.js` and `web/views/css/src/themes/default.css`)
- Remove remaining user-facing HestiaCP / `hestiacp.com` references, external doc links, and branding across web views, API error responses, installers (`hst-install-debian.sh`, `hst-install-ubuntu.sh`), backend scripts, and `.deb` package metadata, rebranding to PirulugCP
- Add workspace skill `.agents/skills/nueva-version/SKILL.md` for standardized PirulugCP release management

## [v2026-12-5] - PirulugCP Release

- Switch installation and update workflow to 100% direct source compilation from GitHub (`pirulug/hestiacp`) on the VPS, removing all active dependencies on `apt.hestiacp.com`, `hestia.list`, and `hestia-keyring.gpg` (`v-list-sys-hestia-updates`, `v-update-sys-hestia`, `v-update-sys-hestia-git`, `hst-install-debian.sh`, `hst-install-ubuntu.sh`, `src/deb/hestia/postinst`, `1.10.2.sh`)
- Upgrade core stack versions: `hestia-php` to `8.6.1` (default `fpm_v="8.6"`), `hestia-nginx` to Mainline `1.31.11`, MariaDB to `13.1`, Node.js to `26.x`, and PNPM to `12.30.1`
- Adapt `web/`, `src/deb/php/php.ini`, 13 Quick Install WebApp installers, and MariaDB phpMyAdmin SSO (`hestia-sso.php`, `v-add-sys-pma-sso`, `v-change-sys-api`) for PHP 8.6 compatibility and the MVC API path
- Rebrand compilation and upgrade CLI output (`src/hst_autocompile.sh`, `build.js`, `func/upgrade.sh`) to PirulugCP in detailed Spanish without emojis
- Prune 305 unused VitePress/Vue/Vitest packages from `package.json` and `package-lock.json`, and refresh `web/composer.lock`

## [v2026-12-4] - PiruHost Fork Release

- Migrate the entire web panel to an MVC Front Controller architecture (`web/index.php`, `Hestia\Http\Router`, `Kernel`, `Request`, `Response`, middleware pipeline, and dedicated OOP controllers) with centralized JSON/HTML 500 error handling and `/index.php` route normalization
- Consolidate 25 `/edit/server/{service}` endpoints into `ServerController::editService()` with an explicit allowlist and 4 service control actions into `ServiceController` with `AdminOnlyMiddleware`
- Reorganize all web templates and static assets (`css`, `js`, `images`, `webfonts`, `error`, `includes`, `pages`) under `web/views/` with static Nginx `alias` blocks and automatic `postinst` upgrade migration
- Translate the full web interface natively to Spanish and remove `web/locale/` and gettext runtime overhead
- Unify Composer dependencies into a single `web/composer.json` / `web/vendor/` (PHPMailer `^7.2`, PSR-4 `Hestia\\` autoloading) and remove legacy `src/autoload.php` and `src/init.php`
- Replace legacy Exo/Inconsolata fonts with self-hosted Fontsource variable fonts (`Manrope Variable` and `Fira Code Variable`)
- Simplify theme management to `dark`, `light`, and `system` modes with a 1-click header toggle and clean `default.css` / `dark.css` stylesheets
- Optimize PHP bootstrap (`PHP_MAJOR_VERSION . "." . PHP_MINOR_VERSION`, 30s session cache for `load_hestia_config()`) and make GitHub repo/branch loading strictly on-demand with capped log polling
- Remove VitePress `docs/` directory and unused `docs:*` scripts

## [v2026-12-3] - PiruHost Fork Release

- Add per-user personal GitHub App setup (`v-add-user-github-app`), OAuth manifest/install callback hardening, and user-scoped webhook routing (`/api/webhook/github/?user=...`)
- Redesign Git and GitHub web UI/UX (`/list/github/` and `/edit/git/`) with responsive two-column workspace layout, skeleton loading states, visibility/linked filters with live counts, sorting, pagination, quick-deploy domain linking, expandable live log terminal, and one-click copy for webhook URLs and secrets
- Extend zero-dependency Rust binary `hestia-core` with `github-user-status-json`, `github-app-status-json`, `github-webhook-match` (pure-Rust HMAC-SHA256 verification), `git-logs-json`, and `git-domain-map-json` with safe Bash/PHP fallbacks
- Optimize GitHub API endpoints (`/api/github/repos.php`, `/api/github/branches.php`) with session TTL caching, `ETag`/`304 Not Modified` conditional requests, and `session_write_close()` lock release
- Add auto-provisioning WireGuard VPN client CLI (`v-auto-vpn-client`) and API endpoint (`/api/vpn/auto.php`)
- Automatically refresh legacy pre-1.10.10 phpMyAdmin SSO endpoints during Debian package upgrades (`src/deb/hestia/postinst`)

## [v2026-12-2] - PiruHost Fork Release

- Add GitHub App integration (Vercel/Dokploy style) with 1-click Manifest Flow setup (`v-add-sys-github-app`, `v-list-sys-github-app`, `v-delete-sys-github-app`)
- Add per-user GitHub account connection (`v-add-user-github`, `v-list-user-github`, `v-delete-user-github`), `/list/github/` panel tab, and searchable repository/branch picker inside `/edit/git/`
- Add ephemeral RS256 GitHub App installation tokens (`v-get-github-token`) for `v-add-web-domain-git` and `v-update-web-domain-git` without storing credentials in `.git/config`
- Add global HMAC-SHA256 GitHub App webhook dispatcher (`/api/webhook/github/` and `v-dispatch-github-webhook`)

## [v2026-12-1] - PiruHost Fork Release

- Integrate HestiaCP 1.10.10 Service Release (security hardening for phpMyAdmin SSO HMAC-SHA256, exact MySQL grants, v-dump-site, docroot/FTP/cron validation, hestia-nginx 1.30.8, smtp_relay.conf permissions, v-delete-user optional backup removal)
- Add support for PHP 8.6 across backend, installers, and Server Configure UI
- Update SnappyMail to 3.1.4, Roundcube to 1.7.7, Sury repositories for Ubuntu, and non-major dev dependencies including jsdom v31
- Include PHP-FPM pre-restart validation, Force SSL/HSTS/FastCGI preservation on suspend, Exim/Dovecot 2.4 fixes, NAT quick installer fix, and `1.10.10.sh` upgrade script

## [v2026-11-7] - PiruHost Fork Release

- Improve Quick Install App catalog (`list_webapps.php`) with live search, category filters, descriptions, and PHP compatibility status
- Add Moodle (`4.5-latest`) and phpBB (`3.3.16`) Quick Installers
- Remove keyboard shortcuts modal, floating button, and global shortcut listeners

## [v2026-11-6] - PiruHost Fork Release

- Add zero-dependency Rust binary `hestia-core` (`src/rust/hestia-core`) to optimize WireGuard peer JSON listing, Git status/log-tail/atomic `.conf` updates, and VPS `/proc` metrics
- Integrate `hestia-core` compilation into `src/hst_autocompile.sh` with safe Bash/PHP fallbacks

## [v2026-11-5] - PiruHost Fork Release

- Harden Git / Webhook integration with per-domain `flock` locking, asynchronous `202 Accepted` webhook dispatch, real build exit-code propagation, and symlink checks
- Add webhook secret rotation (`v-change-web-domain-git-secret`), optional Zero-Downtime symlink releases with rollback (`v-rollback-web-domain-git`), Node/Symfony/Composer presets, and active-deploy log polling in UI

## [v2026-11-4] - PiruHost Fork Release

- Bump `hestia-php` to `8.5.13`

## [v2026-11-3] - PiruHost Fork Release

- Sync with upstream HestiaCP `1.10.8` (local 2FA QR generation, Fail2Ban Dovecot filter, Nginx `1.30.7`, SnappyMail `3.1.3`, and security fixes)

## [v2026-11-2] - PiruHost Fork Release

- Sync `package-lock.json` with `bootstrap-icons` for clean `npm ci` builds
- Fix WireGuard QR code format-information bit ordering in `web/js/vpnQr.js`

## [v2026-11-1] - PiruHost Fork Release

### PiruHost Fork

- Adopt `v{year}-{month}-{change}` versioning scheme (`v2026-11-1` / package `2026-11-1`)
- Sync with upstream HestiaCP `1.10.6` and `1.10.7`
- Add native WireGuard VPN server and client management (`v-add-sys-vpn`, `v-change-sys-vpn`, `v-list-sys-vpn`, `v-add-vpn-client`, `v-list-vpn-clients`, `v-suspend-vpn-client`, `v-unsuspend-vpn-client`, `v-delete-vpn-client`) and web UI
- Add native Git/GitHub/GitLab domain integration with SSH deploy keys, webhook receiver (`web/api/webhook/index.php`), and Composer/PNPM/Node.js build pipeline
- Add system File Manager installation and repair scripts (`v-add-sys-filemanager`, `v-repair-sys-filemanager`, `v-delete-sys-filemanager`) with custom FileGator theme
- Add dark theme, responsive UI styles, semantic Bootstrap Icons action colors, and `guias/` documentation
