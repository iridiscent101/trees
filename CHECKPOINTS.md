# Checkpoints

## 2026-12-01 — Database connection fix, seeding, and QR public URL config

### Done

**1. Local database was unreachable, not empty.**
`.env` had `DB_PORT=4306`, but the MySQL instance holding `trees_db` listens on
`4606` (a second instance runs on `3306` with no project databases). Fixed the
port and added the missing `SEED_PASSWORD`, which `UserSeeder` requires or it
throws. Ran `db:seed`; all four seeders completed. Seeding also repaired 7 QR
`public_url` values that were malformed (`http:localhost:8000/...`, missing the
`//`) from an earlier run with a broken `APP_URL`.

**2. Separated the QR code address from `APP_URL`.**
Commit 92c4c0c had pointed QR codes at `config('app.url')` so a Vercel preview
host could not leak into printed codes. But `APP_URL` locally is a LAN IP
(`http://192.168.100.2:8000`) — deliberately, so phones on the LAN can scan
codes against the dev server — which meant printed codes encoded a LAN-only
address. Added a dedicated `PUBLIC_SITE_URL` env var exposed as
`config('app.public_url')`, resolved through `App\Support\PublicSiteUrl`, which
falls back to `app.url` when unset. `GenerateTreeQrCode` and `TreeDemoSeeder`
both go through the helper, so the seeder now builds its path from the
`trees.show` named route instead of a hardcoded `/trees/` string.

### Current state

- Tests: 62 total, 61 pass. The one failure,
  `HomePageTest::test_home_page_uses_https_assets_behind_a_proxy`, is
  pre-existing and environment-dependent: it asserts built Vite assets, but
  `public/hot` is present while the dev server runs on port 5173, so Blade emits
  dev-server URLs. It passes once `npm run dev` is stopped.
- `vendor/bin/pint --dirty` clean.
- **Not committed.** Changed: `config/app.php`, `app/Actions/GenerateTreeQrCode.php`,
  `database/seeders/TreeDemoSeeder.php`, `tests/Feature/TreeQrCodeManagementTest.php`,
  `.env.example`. Added: `app/Support/PublicSiteUrl.php`,
  `tests/Feature/TreeDemoSeederTest.php`.
- `.env` is gitignored; its `DB_PORT`, `SEED_PASSWORD` and commented
  `PUBLIC_SITE_URL` changes are local only and must be set again on other machines.

**3. Resolved the Vercel domain and regenerated the codes.**
The Vercel project is `trees` (`prj_Xl1vsPvkEkxR2uoTIdUnJcxE7Yzg`) under scope
`dumpd7219-3750` / `team_NlRnuZfsgmHtp1qWnVzBVFR1`, found via the `vercel[bot]`
metadata on PR #1 — **not** the `iridiscent101's projects` Vercel account, which
is the one the Vercel MCP connector is signed into. That connector returns 403
for the scope and 404 when asked to mint a consent link, so Vercel data for this
project cannot be read from this session. Production alias confirmed as
`https://trees-dumpd7219-3750.vercel.app` by its SSO redirect being scoped to the
deployment. Set `PUBLIC_SITE_URL` to it in `.env` and ran
`php artisan trees:generate-qr-codes --force`; all 8 stored `public_url` values
and SVG images were rewritten.

Note: `trees.vercel.app` also answers (HTTP 200) but belongs to an unrelated
project. Do not use it.

### Open issues

- **Production is behind Vercel Authentication.**
  `https://trees-dumpd7219-3750.vercel.app/trees/T-0001` returns 302 to
  `vercel.com/sso-api`, so a public QR scan hits a login wall instead of a tree
  profile. Deployment Protection has to be disabled on that project (or a public
  custom domain attached) before the codes are usable by visitors.
- **A `vercel.app` alias is fragile for printed labels.** It embeds the project
  name and scope hash, so renaming the project or moving scopes breaks every
  printed code. A custom domain is worth attaching before any bulk printing.
- ~~8 orphaned SVG files in `storage/app/private/tree-qr-codes/`.~~ Deleted
  2026-12-01. They were seven `*-v2.svg` from 2026-08-25 plus
  `T-0008-public-qr.svg` from 2026-11-06, referenced by no database row and no
  code, and they encoded the old wrong URLs. The directory now holds exactly the
  8 files the `tree_qr_codes` rows point at, all verified present.

### Next

- Set `PUBLIC_SITE_URL` in the Vercel project environment as well, or deployed
  codes fall back to whatever `APP_URL` is there. This cannot be done from this
  session because of the connector scope mismatch above.
- `.env` is gitignored, so `DB_PORT`, `SEED_PASSWORD` and `PUBLIC_SITE_URL` must
  be set again on any other machine.
