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
- [ ] User confirms scope and open decisions
- [ ] Design variants for the shell (4–6), one chosen
- [ ] Sub-plans in build order, confirmed by the user
- [ ] Build, one sub-plan at a time

## State

Discussion. Nothing built. Filament 5.11 is used only as shell and auth: one panel, four
`IslandPage` pages, custom Login/Register, password reset, profile, app-authenticator MFA
with recovery, `IslandsSearchPlugin` in the topbar. No resources, tables, forms or widgets.
`aaix/laravel-islands` and `-search` each ship an optional Filament plugin; datagrid,
gallery and filemanager have no Filament reference.

## Decisions

- Shell is scoped in its own folder with no dependency on the islands packages — those are
  being rebuilt; integration into the islands helpers comes later.
- Project guidelines (`IslandPage`, "Inertia is not used", building blocks) change with this
  work; the source rules live in `aaix/laravel-tall-architect` and `.ai/CLAUDE.playground`.

## Open

- How feature views live in Inertia: islands mounted inside an Inertia page, or plain Inertia pages.
- Auth backend: Laravel Fortify or self-built.
- Navigation model and URL prefix.
- Which optional features (C-items) are in scope.
