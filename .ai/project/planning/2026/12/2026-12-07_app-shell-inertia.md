# App Shell on Inertia

## Goal

Filament and Livewire are gone. Every signed-in view is served through Inertia inside a
self-built Vue app shell; auth, account and navigation features Filament provided exist as
our own components. Finished when `filament/filament` is removed from `composer.json`, all
four existing views work in the new shell and the test suite is green.

Requirements: `.ai/project/artifacts/2026-12-07_app-shell-requirements.md`.

## Milestones

- [x] Inventory of Filament features in use
- [x] Requirements list drafted
- [x] User confirms scope and open decisions
- [ ] Design variants for the shell shown (`.ai/project/artifacts/2026-12-07_app-shell-variants/`), one chosen
- [ ] Sub-plans in build order, confirmed by the user
- [ ] Build, one sub-plan at a time

## State

Discussion. Nothing built. Filament 5.11 is used only as shell and auth: one panel, four
`IslandPage` pages, custom Login/Register, password reset, profile, app-authenticator MFA
with recovery, `IslandsSearchPlugin` in the topbar. No resources, tables, forms or widgets.
`aaix/laravel-islands` and `-search` each ship an optional Filament plugin; datagrid,
gallery and filemanager have no Filament reference.

## Decisions

- Shell is scoped in its own folder; from the islands packages it uses only the UI helpers —
  the packages are being rebuilt, integration into the islands helpers comes later.
- Project guidelines (`IslandPage`, "Inertia is not used", building blocks) change with this
  work; the source rules live in `aaix/laravel-tall-architect` and `.ai/CLAUDE.playground`.
- Feature views become plain Inertia pages; island mounting is obsolete, only the islands UI
  helpers stay. The four existing views are rewritten.
- Auth logic on Laravel Fortify (approved dependency); screens are ours.
- Search, notifications and user menu sit in a full-width toolbar on top, not in the sidebar.
  Sidebar stays Dashboard + Modules.
- `/admin` stays.
- In scope beyond parity: active sessions, notification centre. Rejected for now: pinned and
  recent pages, shortcut sheet, passkeys, e-mail verification, density, language switch.

## Open

- Which shell design variant.
- Whether the registry is prepared for more than one panel (C-99a).
