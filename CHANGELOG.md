# Changelog

All notable changes to this project will be documented in this file.

## [v2026-12-3] - PiruHost Fork Release

- Add admin-only self-hosted Forgejo Git Server backed by MariaDB (`v-add-sys-git-server`, `v-list-sys-git-server`, `v-change-sys-git-server`, `v-delete-sys-git-server`) accessible at `https://<hostname>/git/` (port 443 like phpMyAdmin) or via dedicated subdomain with Let's Encrypt SSL
- Add per-user 1-click GitHub App setup (`v-add-user-github-app`), SameSite=Strict callback bounce fix, CSRF allowlist for HMAC-verified GitHub callbacks, full repository pagination, live repo search, and Spanish UI
- Modernize panel UX with 100% full-width layout (`32px` side margins), 2-column `/edit/git/` workspace with unified live log tabs, multi-column `/list/github/` grid with pagination, and VPN moved exclusively to Server toolbar
- Add zero-config VPN auto-provisioning API (`/api/vpn/auto.php` and `v-auto-vpn-client`) by device hostname
- Auto-refresh legacy phpMyAdmin SSO endpoints in `postinst` after 1.10.10 HMAC-SHA256 upgrade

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
