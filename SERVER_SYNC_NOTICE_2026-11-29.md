# Server sync notice — 2026-11-29 (PKT)

## Scope

This notice records the source-level changes found on the production worktree and
the synchronization performed into this local repository. The production root
was `/home/u390461415/domains/toolsbydcx.com/public_html`; its pre-sync HEAD was
`9338c47` (`Use attemptSetCookie 4-tier retry for 5s ChatGPT cookie clamp`).

The server had uncommitted frontend/admin changes. Their contents were copied
verbatim into the local working tree so the client frontend work remains intact.
No backup, password-reset, test/debug, installer, mobile-app, or nested `flow/`
worktree artifacts were imported into the main source tree.

## Source changes synchronized

- Homepage redesign/settings: `HomepageDesign` model, admin controller/routes,
  `home-muse.blade.php`, `muse-homepage.json`, and the related admin Blade views.
- User audio features: dubbing controller/view/routes, sound effects, dialogue,
  audiobook and audio-isolation workspace views/routes.
- OpenRadio service updates for TTS speed, dubbing, sound effects, dialogue,
  narration, isolation and task-media retrieval.
- TTS UI/provider branding, speed control and responsive library styling.
- Music-generation modes, per-mode credit costs, ownership filtering and media
  persistence/error handling.
- User/admin/reseller navigation and theme/layout updates, including removal of
  the admin account-listing branch from the normal user home path.
- Homepage/login/dashboard/profile/extension page changes from the server.
- New frontend assets under `assets/`, `images/voice-engines/`,
  `images/chatgpt-plus/`, and the synced logo/support/verification files.

## ChatGPT access fix

The Social popup was requesting `GET /api/extension/cookies/{platformId}/{accountId}`
but the production route/cache was serving only the OPTIONS behavior, producing:
`The GET method is not supported ... Supported methods: OPTIONS.`

The authenticated GET cookies route is present in `core/routes/web.php` and the
production Laravel caches were cleared with `php artisan optimize:clear`.
Live verification now returns HTTP 401 JSON for an unauthenticated request (the
expected authorization response), rather than the method-not-supported error.

## Deliberately not synchronized

Generated extension ZIPs already present locally (including Social v2.8.21,
Flow Guard v1.6.2 and Flow Main v1.2.4) were kept as-is; the server download
aliases were older generated artifacts and must not replace these newer builds.
Server-only backups, archives, temporary inspection/test scripts, `reset_pass.php`,
`.env`, installer files, nested `flow/`, `wemate-*`, and unrelated historical
artifacts were not staged.

## Verification

- PHP syntax checks passed for all synchronized PHP controllers, model and
  services.
- `git diff --check` reported only pre-existing trailing whitespace/newline
  warnings in server-authored Blade files.
- The live cookies endpoint was checked after cache clear and returned the
  expected unauthenticated response.

