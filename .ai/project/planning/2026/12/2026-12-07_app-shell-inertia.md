# App Shell on Inertia

## Goal

Filament and Livewire are gone. Every signed-in view is served through Inertia inside a
self-built Vue app shell; auth, account and navigation features Filament provided exist as
our own components. Finished when `filament/filament` is removed from `composer.json`, all
four existing views work in the new shell and the test suite is green.

Requirements: `.ai/project/artifacts/2026-12-07_app-shell-requirements.md`.

## Milestones

- [x] Inventory, requirements, design variant a) integrated frame
- [x] Foundation: Inertia, shell folders, page registry with panels
- [x] Shell: toolbar, sidebar, page header, breadcrumbs, search, user menu, appearance, error pages, mobile drawer
- [x] Auth on Fortify, enrolled two-factor secrets carried over
- [x] Account: profile, password, two-factor, active sessions
- [x] Dashboard, Modules, Users, App Settings as shell pages
- [x] Notification centre, with its first three notifications (registration, failed backup, new device)
- [x] Filament and Livewire removed, tests replaced, project rules rewritten
- [ ] Deployed: migrations run and compiled views cleared on the online instance
- [x] Dark mode, mobile and remaining auth screens added to the design file
- [x] Unsaved-changes guard (S-13)
- [x] Sidebar width follows the window (replaces S-26, which the user rejected)
- [ ] Shell moved into the islands helper packages after their rebuild

## State

Built on `feature/app-shell-inertia`, not merged. `App\Shell` + `resources/js/shell` are the
shell; pages live in `app/Pages/<Name>/` and are discovered there and in
`app/Modules/*/Pages`. Agreed behaviour: `.ai/project/features/shell/`. Verified in a browser
against a scratch copy of the database (desktop, iPhone width, dark); the dev database has
not been migrated by this work. `composer preview` serves the branch on that copy
(`storage/app/private/preview.sqlite`, port 8123); the user tests there before any merge.

## Decisions

- Built straight onto `/admin` without a temporary path — the user asked for one pass to the end.
- The shell imports only the UI helpers of the islands packages. It provides the helpers'
  translation context itself, through a relative import of the package's context key,
  because the package does not export it.
- Page components are named by their path below `app/` (`Pages/Users/Users`), so module
  pages resolve without a second convention.
- Sessions default to the database driver; the session list needs it. With another driver
  the account page offers only "Sign out other sessions".
- Filament stored recovery codes hashed, so they could not be carried over; the migration
  issues new ones.
- `module_visits.module_ref` holds the page's route name; a migration renames the Filament ones.
- Registry icons are Heroicon names rendered to markup on the server; shell-owned icons are
  Vue components generated from the same set.
- Not built, by the user's choice: pinned and recent pages, shortcut sheet, passkeys, e-mail
  verification, density, language switch.
- Panel notifications are queued and also broadcast on the user's private channel, but only
  when the broadcaster has a key, and through a channel that reports a failed push instead
  of throwing — a Reverb that is down never breaks the action that notifies.
- Leaving a page with a changed form asks first (`useUnsavedChanges` from `@shell`); the
  shell owns the one confirm dialog for it.
- A device counts as known through a long-lived cookie per account — no device table.
- The whole app uses the system font; the Instrument Sans webfont is gone, on the welcome page too.
- `aaix/laravel-tall-architect` still describes Filament as the shell; `.ai/guidelines/CLAUDE.playground.md` overrides it for this project.

## Open

- Whether the islands vite plugin and `config/laravel-islands.php` stay once the packages are rebuilt.
- Frame look as built: full-height sidebar with the logo mark as collapse toggle, translucent blurred toolbar with a bottom line only above the content, appearance picked from an option strip. Surfaces follow Orbit: one hue (`--tint`, 265) at near-zero chroma, in `resources/css/app.css`. In light mode the content and toolbar are plain white and the sidebar and sign-in ground carry the lightest tint (0.985); Orbit's darker second step was too much. Dark mode keeps Orbit's two steps. A strong three-level accent tint was rejected. The helpers run on the package's `soft` theme (filled fields, generous corners), switched on in `resources/js/panel.js` and `resources/css/app.css`; search field, sidebar entries and cards take their radius from the same tokens. Cards still use plain white / gray-900. Under discussion: white sidebar, tinted canvas, frameless white cards (reference screenshot from Jonas). The dashboard content follows.
