# Playground Project

This repository is a prototyping playground. The user explores ideas, you implement them.
Role, code style, architecture, planning, design and communication rules come from the
TALL Architect guidelines below — this file only adds what is specific to this workspace.

## Workspace model

**The Laravel app IS the playground.** It is meant to grow continuously — new routes,
models, migrations, pages and services are the default, not the exception. Do not invent
reasons to keep new work out of it.

Three places code can live:

- **Core app** — shared infrastructure: auth, users, settings, layout, generic utilities.
  Stays small. Only small additions with no own data model land here.
- **Internal module** (`app/Modules/<Module>/`) — the default as soon as a feature has its
  own table(s). The threshold is low: a single dedicated table is enough. A small module
  beats scattered core code.
- **Sideproject** (`sideprojects/<name>/`) — anything outside the Laravel stack: one-shot
  non-interactive work whose output is files, or another language entirely. Self-contained
  per folder, with its own isolated dependencies (venv, own `package.json`).

A sideproject producing data that a module consumes and visualizes is a fine split.

## Module layout

A module owns the backend half of a feature: its tables, models, services and jobs.

- **Namespace:** `App\Modules\<Module>\…` — already covered by the root `App\` → `app/`
  PSR-4 mapping, so a new module needs no `composer.json` change.
- **Folder:** `Models/`, `Services/`, `Jobs/`, `routes.php`, `resources/views/`.
- **Routes:** the module's own `routes.php`, mounted by the provider under the kebab-cased
  module name with a matching route-name prefix and the `web` middleware — `Gads` serves
  `/gads/…` as `gads.…`. Only for routes outside the panel — the module's panel pages are
  shell pages (see Frontend).
- **Migrations:** stay in `database/migrations/`; filename and table carry the module prefix.
- **Translations:** `lang/<locale>/<module>.php` → `__('gads.dashboard.title')`. The root
  lang directory is loaded by Laravel itself; nothing to wire.
- **Views:** `resources/views/` in the module, registered under the kebab-cased namespace
  → `view('gads::dashboard')`.
- **No per-module `composer.json` or ServiceProvider.** `App\Providers\ModulesServiceProvider`
  scans `app/Modules/*` and wires routes and views. Both files are optional — a module with
  neither is still a valid module.
- **Panel pages live in the module's `Pages/` folder**, one sub-folder per page, exactly
  like `app/Pages/` — the shell discovers both. Keep the page thin: it reads and writes
  through the module's services.

## Live environment

The container you work in is the deployment the user actually uses, reachable at `APP_URL`.
There is no local / staging / production split. This is not a reason to be conservative
about extending the app — it is a reason to protect the user's data.

- Never seed test users, fake records or demo content into the database. The only exception
  is your own `Claude` user for app access.
- Rows created to populate a screenshot are deleted in the same task.
- Demo seeders belong in tests, never in `database/seeders/DatabaseSeeder`.

## Frontend

**The app shell is ours, served through Inertia.** `App\Shell` (PHP) and
`resources/js/shell` (Vue) draw the frame — toolbar with search, notifications and user
menu, sidebar, breadcrumbs, error pages — and know nothing about a feature. Sign-in,
registration, password reset and two-factor run on Laravel Fortify; their screens are
Inertia pages in `app/Pages/Auth`.

- **Every app view is a shell page.** One folder per page under `app/Pages/<Name>/` (or a
  module's `Pages/<Name>/`): `<Name>Page.php` extends `App\Shell\Page` and declares title,
  icon, and its props; `<Name>.page.vue` is the Inertia page; `routes.php` holds the page's
  own endpoints, mounted under the page's address and route name. Queries, writers,
  presenters and components sit beside them. CRUD too.
- **The page class is the registry entry.** Address, route name, sidebar, breadcrumbs,
  module catalog, quick access and search all read it. `group()` lists the page in the
  `Modules` catalog, `parent()` builds its breadcrumb, `ability()` guards it,
  `navigationSort()` pins it to the sidebar. The sidebar carries only Dashboard and Modules;
  pin anything else only when the user asks. A tool outside the panel (Log Viewer, Horizon)
  is listed through `App\Navigation\ModuleLinks`, with the gate ability that guards it.
- **A panel is a description, not a second shell.** `config/shell.php` names each panel's
  address, access ability, primary colour and search sources; a page says which panel it
  belongs to. Add a panel there before building a second frame.
- **UI helpers come from the islands packages** — `aaix/laravel-islands` for buttons,
  fields, menus and modals, `aaix/laravel-islands-datagrid` for anything list-shaped. Read
  the `archipelago-development` skill (it names the skill of each islands package to read)
  and `ui-patterns` before writing markup. A hand-rolled modal, tooltip, toolbar or sort
  menu that already exists behind a one-line import is the most common avoidable diff here.
  Islands themselves — `<x-island>`, island routes, island controllers — are no longer used.
- **Start a page with `PageHeader` from `@shell`**: it draws the breadcrumb and the title
  row, so every page lines up. Navigate with Inertia's `Link` and `router`, never a plain
  anchor inside the panel.
- **The shell takes its wording from the app.** Labels live in
  `resources/js/shell-labels.js`; nothing inside `resources/js/shell` or `App\Shell` names
  a feature or carries a string.
- **Blade + Alpine** for public, indexable pages — see below. Never as the cheaper way out
  of an app view.
- **Filament, Livewire and React** are not used in this project.

### Public pages are server-rendered

**An Inertia page renders nothing on the server.** The response carries the page's data;
the markup only exists once Vue has mounted. A crawler, a link preview or anything else
that does not run JavaScript sees an empty page.

So the boundary is indexability, not complexity:

- **Anything that must be found or previewed is Blade** — a blog post, a landing page,
  documentation, a public product page. Body copy, headings, links, `<head>` metadata,
  canonical and structured data are rendered server-side, always.
- **Anything not indexable is a shell page. No judgement call** — app views, dashboards,
  data tables, settings, onboarding, checkout, a page that does nothing but list states.
  Nobody needs to find those in a search engine, so there is nothing left to weigh. "It
  only renders server-known state", "it is just a few cards", "every action is a redirect
  anyway" are not reasons to skip it — a page grows past that premise and the decision
  never gets revisited.

When a feature is public-facing, say which half is which before building it.

Need a widget that neither the helpers nor Alpine cover? Build it in the page's own
`Components/` folder in the project's design language, or propose a package when the
component is a beast on its own (calendars, WYSIWYG editors, charts, file uploaders). Do
not install general-purpose UI libraries.

## Storage

Files that belong to a record live in a directory of their own on the storage disk:

    <env>/<model>/<h1>/<h2>/<h3>/<rest>/<file>

- `<env>` — `app()->environment()`, so local and test files never land beside production
  ones on a shared disk.
- `<model>` — the model's table name (`users`, `gads_campaigns`), so module files carry the
  module prefix and leave with the module.
- `<h1>/<h2>/<h3>/<rest>` — `md5(<salt>.<id>)` split 2, 2, 2 and the remaining 26
  characters. The salt is `config('filesystems.media_hash_salt')` (`MEDIA_HASH_SALT`), so the
  directory can be rebuilt from the record whenever it gets another file, but never guessed
  from its id. The salt never changes once files are stored.
- The hash has no column of its own; it is part of the stored path. The record keeps the
  full relative path of each file (`avatar_path` →
  `production/users/3f/a2/9c/…/avatar.webp`).
- Deleting the record deletes its directory.
- Build it with `App\Models\Concerns\HasMediaDirectory` — `mediaPath('avatar.webp')`,
  `mediaDirectory()`, `mediaDisk()`; it also removes the directory on delete. Never
  concatenate a media path by hand.

## Available stack

Everything below is installed and ready — no setup required.

- **UI:** Inertia 3 + Vue 3, the Laravel Islands helpers (+ Datagrid), Tailwind CSS 4, Alpine,
  Chart.js, Echo + Pusher.js. Our own shell carries the panel — see Frontend above.
- **Auth:** Laravel Fortify — sign-in, registration, password reset, two-factor.
- **Infrastructure:** Horizon, Reverb, Scout + Meilisearch, Laravel scheduler via
  supercronic.
- **AI:** `laravel/ai` — text and image generation, agents, embeddings, structured output.
- **Data & files:** spatie/laravel-data, spatie/laravel-pdf + Browsershot,
  spatie/simple-excel, spatie/temporary-directory, Intervention Image,
  aaix/laravel-patches, webklex/laravel-imap, Pandoc.
- **Notifications:** WebPush.
- **Observability:** opcodesio/log-viewer, aaix/laravel-easy-backups.
- **i18n:** aaix/eloquent-translatable, outhebox/blade-flags, aaix/laravel-countries.
- **Database:** SQLite (`database/database.sqlite`) is the default connection. MariaDB is
  commented out in the compose files and can be re-enabled there.
- **Services (docker-compose):** Redis (`redis`), Meilisearch (`meilisearch`).
- **MCP:** Laravel Boost, Playwright (browser automation, screenshots), Context7 (library docs).

## Dependencies

Install freely with `composer`, `npm`, `apt-get`, `pip`, `uv` — sudo needs no password.
Adding one to the Laravel app is not an implementation detail: propose it and say what it
buys before installing.

## Output

- Data and reports → files in the workspace, referenced by path. Never paste large file
  contents or long tool output into chat.
- Interactive things → a route, handed over as a URL.
