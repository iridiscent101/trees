# Checkpoints

## 2026-12-01 — Migrations now run on deploy

### Why

Trivia did not appear on the deployed site. Two causes, neither a code defect:
PR #2 was still open, so `main` was five commits behind and that is what Vercel
builds; and nothing in `Dockerfile.vercel`, `Caddyfile`, `vercel.json` or
`composer.json` ran migrations on deploy. The only `artisan migrate` calls were
in `post-create-project-cmd` and `post-root-package-install`, which fire when the
project is scaffolded, never on a deploy.

Merging alone would have half-broken the admin: the public profile would hide the
trivia panel quietly, because Eloquent returns null for a missing attribute, but
saving a species would fail against columns that do not exist.

### Done

Added `entrypoint.sh` at the project root, beside `Caddyfile`, and pointed the
image `CMD` at it. It runs `migrate --force --isolated` and then execs
FrankenPHP.

`--isolated` matters because Vercel runs the entrypoint on every cold start, not
once per deployment, and instances can start together. It takes an atomic cache
lock so one instance migrates while the others move on. The lock lives in
`cache_locks`, which is shared between instances now that the cache is on the
database rather than the filesystem. On a database with no migrations table yet
there is no `cache_locks` to lock against, so the script falls back to a plain
`migrate --force`.

A failed migration stops the instance rather than serving code against a schema
that does not match it. The error reaches the Vercel runtime logs through
`LOG_CHANNEL=stderr`.

Two tests guard the wiring: that the Dockerfile starts through the entrypoint and
the entrypoint still migrates, and that the script has no carriage returns, since
a CRLF shebang makes the container fail to start. `.gitattributes` already sets
`* text=auto eol=lf`, so that second one is belt and braces.

### Still manual

Migrations run automatically now; seed content does not. The species trivia lives
in `TreeReferenceSeeder` and has only ever run locally. Either run
`php artisan db:seed --class=TreeReferenceSeeder` against production, or have
forestry staff enter the trivia through the Species pages in the admin, which is
where it will be maintained anyway. Do not run a bare `db:seed` there: the full
`DatabaseSeeder` also runs `UserSeeder`, which creates the test accounts.

## 2026-12-01 — Record actions, notes wording, and demo content

### Done

- **Record actions live in one place.** Delete, Force delete and Restore moved to
  the View page; the Edit page header is now just View. Force delete went with
  Delete rather than staying behind, since leaving the permanent action on a page
  that no longer offers the reversible one would be worse than either choice.
  Restore has to sit beside them or an archived tree cannot be brought back.
- **Notes relabelled rather than removed.** Both pages now call the section
  Notes and carry the description "Public notes appear on the public tree
  profile. Internal remarks stay inside the admin panel." The view page labels
  read "Public notes (shown on the public page)" and "Internal remarks (staff
  only)". `public_notes` was kept because it is the only per-tree text on the
  public profile; everything else there comes from the species.
- **Demo content.** T-0001 now has a landmark, public notes, internal remarks and
  a second verified monitoring observation, and all eight species carry
  description, educational value, origin, lifespan, wildlife and environmental
  benefits. Verified by fetching the rendered pages: the trivia panel appears on
  T-0001, T-0003, T-0007 and T-0008, and the internal remark does not appear in
  the public HTML.

### Deliberately left empty

- `traditional_name` is set only for Narra (Asana). The older term elders use is
  local knowledge held by the forestry staff; guessing it would put invented
  heritage claims on a public page. `local_name` is filled where a settled
  everyday name exists.
- No tree photos. `tree_photos` is empty and the images cannot be invented.
- `date_planted` on T-0001 stays empty, which is the situation the adviser
  described for old trees. It only appears in the admin, not on the public page.

### Worth checking

The trivia text is accurate for each species in general, but it was not written
by anyone who has looked at these particular trees. Forestry staff should review
it before it is shown publicly, particularly the Narra traditional name.

## 2026-12-01 — ERRORS.docx: species trivia

### Done

Added three nullable columns to `species` (migration `2026_12_01_073857`):
`traditional_name`, `wildlife_supported`, `environmental_benefits`. Exposed in
`SpeciesForm` and `SpeciesInfolist`, and rendered as a "Tree trivia" panel on the
public tree profile, which only appears when at least one value is recorded.

**They went on `species`, not `trees`.** The name elders use for a narra is the
same for every narra on campus, as are the animals it hosts and the benefits it
brings, so recording them per tree would mean retyping the same text for every
planting. The public profile already reads species data for the
"Also known locally as" line, and `PublicTreeController::show()` eager-loads
`species` without a column list, so the new fields were available with no query
change.

### Worth a second look

`species.local_name` already existed and was already displayed on the public
profile. The note asked for the *old* term used by elders, so `traditional_name`
was added alongside it rather than reusing it. If the adviser meant the same
thing `local_name` already holds, drop `traditional_name` and the migration
rather than maintaining two near-identical fields.

No seed content was written for the new fields; inventing botanical facts for the
eight seeded species would have put unverified claims on a public page.

## 2026-12-01 — ERRORS.docx: removed the per-tree measurement fields

### Done

Dropped `trunk_diameter_cm`, `estimated_height_m` and `estimated_age_years` from
`trees` (migration `2026_12_01_073530`). `date_planted` was kept, as the note
asked, because it is meaningful for newly planted trees.

**`tree_monitorings` keeps its own `trunk_diameter_cm` and `estimated_height_m`.**
The note was written on the tree create form, and a measurement tied to an
observation date is exactly what the monitoring workflow is for. Removing those
would have broken `ReviewTreeMonitoring`, whose `reviewed_fields` list names
them.

Call sites updated: `Tree` fillable and casts, `TreeFactory`, `TreeForm`,
`TreeInfolist`, `RegisterSurveyTree`, `SurveyPointActions` (both the registration
form inputs and the height prefill from the survey point), `TreesExport`
(headings and mapping), the PDF report view including its `colspan`,
`trees/show.blade.php`, and `PublicTreeController`.

The campus map needed no change: its JS already hides the height row when
`height_m` is absent, and the survey-point branch of the controller supplies its
own `height_m`, which is what `trees/index.blade.php` reads.

### Not recoverable

`down()` re-adds the three columns but cannot restore their values. Whatever the
deployed database held in them is lost once this migration runs there.

### Still open from that document

- Trivia fields: old name used by elders, animals living in the tree, benefits to
  the surroundings.
- The "minsanan" note about View/Delete and the green Edit button.
- Two adviser questions on the create-tree form, for the user to answer.

## 2026-12-01 — ERRORS.docx: four low-risk adviser items

### Done

- **Navigation icon.** `TreeResource` used `Heroicon::OutlinedMapPin`, which reads
  as "locate", not "inventory". Now `OutlinedRectangleStack`, chosen to avoid the
  icons already taken by the other resources.
- **Featured column.** The red ✗ on unfeatured rows looked like a failure state,
  which is what prompted "what is the difference between / and x". Kept the
  boolean icon but made false a grey `MinusCircle` instead of a red cross, and
  added a tooltip on both states naming the public homepage.
- **`TreeStatus::New`.** Added for trees that will be planted soon. No migration
  needed — `status` is a string column — and no `match` anywhere switches on
  `TreeStatus`, so no unhandled case. `scopePublished` still requires `Existing`,
  so a planned tree stays off the public site; that is covered by a new test.
- **Tree ID column.** Hidden by default via
  `toggleable(isToggledHiddenByDefault: true)` rather than deleted, because
  `tree_code` is the QR code's identity and its public URL key. Staff can
  re-enable the column from the column toggle.

### Still open from that document

- Remove trunk diameter, estimated height and estimated age while keeping date
  planted. Needs a migration and drops existing data, so not done unprompted.
- Add trivia fields: the old name elders used, animals that live in the tree, and
  benefits to the surroundings. Needs a migration and content decisions.
- The View/Delete and green Edit button note ("minsanan") is ambiguous; it reads
  as "keep the actions in one place", but the buttons were left alone rather than
  guessed at.
- Two callouts are questions the adviser is asking, not instructions: "what is
  this for" and "what should go in here", both on the create-tree form.

## 2026-12-01 — "Error while loading page" on /admin/trees

### Done

Traced the intermittent Filament error reported in `ERRORS.docx` (screenshot at
5:53 PM failing, same page fine at 5:56 PM) to instance-local session and cache
storage. `SESSION_DRIVER=file` and `CACHE_STORE=file` were set in `.env.example`
and inherited by the deployed container. Each Vercel instance has its own
ephemeral filesystem, so a session written by one instance is invisible to the
instance serving the next request; the Livewire request then fails and Filament
renders exactly that toast. `Dockerfile.vercel` already redirected
`VIEW_COMPILED_PATH` to `/tmp`, so the read-only filesystem had bitten before.

Changed to the `database` driver for both. The `sessions`, `cache` and
`cache_locks` tables all ship in the base migrations, so no new migration was
needed. The drivers are set as `ENV` in `Dockerfile.vercel` so the fix travels
with the image rather than depending on dashboard configuration.
`app:deployment-check` now fails on any instance-local cache or session store
instead of only rejecting `array` cache.

### Ruled out

Enum `match` exhaustiveness in the badge columns (all cases of `TreeCondition`,
`VerificationStatus` and `TreeStatus` are covered), and null-value crashes in the
typed column closures (`descriptive_location`, `species_id` and
`current_condition` are all non-nullable). A new test renders the inventory table
with every enum value and passes.

### Not verified

The production failure was not reproduced. Runtime logs go to stderr
(`LOG_CHANNEL=stderr`) and land in Vercel, which this session cannot read because
of the account mismatch noted below. The diagnosis is from configuration and the
intermittent symptom, not from a stack trace.

### Next

- Set `SESSION_DRIVER=database` and `CACHE_STORE=database` in the Vercel project
  environment as well. A value set there overrides the image's `ENV`, so if
  either is currently pinned to `file` in the dashboard, the dashboard wins and
  the fix will not take effect.
- Confirm the deployed database has the `sessions` and `cache` tables migrated.
- `DeploymentReadinessTest` records the intended final domain as
  `https://trees.nvsu.edu.ph`; `PUBLIC_SITE_URL` should move there once it is live.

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
project cannot be read from this session.

**Corrected later the same day.** `PUBLIC_SITE_URL` was first set to
`https://trees-dumpd7219-3750.vercel.app`, inferred from the SSO redirect being
scoped to the deployment. That was wrong. Screenshots in `ERRORS.docx` showed the
site actually being used at `https://trees-mu-three.vercel.app`, and
`/trees/T-0001` there returns HTTP 200 while the scope-style alias returns 302 to
`vercel.com/sso-api`. `PUBLIC_SITE_URL` is now
`https://trees-mu-three.vercel.app` and all 8 QR codes were regenerated against
it. Lesson: a `*-<scope>.vercel.app` alias is not necessarily the public
production domain, and an SSO redirect proves only that the host belongs to the
team, not that it is the one in use.

Note: `trees.vercel.app` also answers (HTTP 200) but belongs to an unrelated
project. Do not use it.

### Open issues

- ~~Production is behind Vercel Authentication.~~ Withdrawn — this was a
  consequence of the wrong hostname above. The real production domain,
  `https://trees-mu-three.vercel.app`, serves `/trees/T-0001` publicly with
  HTTP 200. No Deployment Protection change is needed.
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
