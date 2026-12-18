# Cape UI migration

## Goal

The app uses Cape UI (`@cape-ui/cape-ui`, `cape-ui/laravel-php`) instead of the Laravel Islands
packages. Finished when no file imports `@aaix/laravel-islands*` or `Aaix\LaravelIslands*`, the
islands packages and `aaix/laravel-archipelago` are removed, every page looks and behaves as
before, and the test suite passes. Builds on the shell branch `feature/app-shell-inertia`.

## Milestones

- [x] Install `@cape-ui/cape-ui` and `cape-ui/laravel-php`
- [ ] Scope confirmed by Jonas (shell frame, removal of the islands packages)
- [ ] Setup: Cape theme CSS and `@source`, `optimizeDeps.exclude`, `app.use(cape, …)` with translator, locale and HTTP client in `resources/js/panel.js`; register the `cape-development` skill
- [ ] Look: map the agreed look (standard look, soft radii, standard radii in tables, tinted surfaces) onto Cape's tokens and `shape`
- [ ] Shell components: swap helper imports in `resources/js/shell`
- [ ] Pages: swap helper imports in `app/Pages/**`
- [ ] Users list: datagrid on Cape, saved views and preferences through `cape-ui/laravel-php`
- [ ] Global search on Cape's search endpoint and `ModulesSearchSource`
- [ ] Remove the islands packages, their Vite plugin and `config/laravel-islands.php`
- [ ] Browser check of every page, light and dark; tests green

## State

Both packages are installed. Nothing uses them yet. 28 Vue/JS files import from the islands
helpers, datagrid and core; on the PHP side the shell provider, the modules search source and
the Users page (controller, saved views, preferences) use islands classes.

Cape keeps saved views and preferences in the application's `DatatableViewProfile` and
`DatatablePreference` models, so the existing tables stay as they are.

## Decisions

- No merge of the shell branch until Jonas has tested it himself (applies to this work too).

## Open

- Shell frame: keep our own layout (full-height sidebar, toolbar above the content) built from
  Cape parts, or move to Cape's `AppShell` (full-width header, sidebar beneath it).
- Remove all islands packages in this work, including gallery and file manager, which no page uses.
