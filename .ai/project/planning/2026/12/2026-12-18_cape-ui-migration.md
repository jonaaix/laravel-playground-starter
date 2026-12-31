# Cape UI migration

## Goal

The app uses Cape UI (`@cape-ui/cape-ui`, `cape-ui/laravel-php`) instead of the Laravel Islands
packages. Finished when no file imports `@aaix/laravel-islands*` or `Aaix\LaravelIslands*`, the
islands packages and `aaix/laravel-archipelago` are removed, every page looks and behaves as
before, and the test suite passes. Builds on the shell branch `feature/app-shell-inertia`.

## Milestones

- [x] Install `@cape-ui/cape-ui` and `cape-ui/laravel-php`
- [x] Scope confirmed by Jonas (Cape's `AppShell`, remove all islands packages now)
- [x] Setup: Cape theme CSS and `@source`, `optimizeDeps.exclude`, `app.use(cape, …)` with translator, locale and HTTP client; `cape-development` skill registered
- [x] Look: Cape's default look and `rounded` shape, `shape="compact"` on data tables
- [x] Shell: frame on Cape's `AppShell`, `NavTree`, `Breadcrumbs`, `GlobalSearch`, `Alert`, `Menu`
- [x] Pages: helper imports swapped in `app/Pages/**`
- [x] Users list: datagrid on Cape, saved views and preferences through `cape-ui/laravel-php`
- [x] Global search on Cape's search endpoint and `ModulesSearchSource`
- [x] Remove the islands packages, their Vite plugins and `config/laravel-islands.php`
- [x] Browser check light, dark and mobile; tests green
- [ ] Jonas tests the branch himself

## State

Every page runs on Cape UI; no islands import is left and the packages are removed. The
shell's own components shrank to the header pieces Cape does not ship (notification bell,
user menu, page header around Cape's breadcrumbs). The per-user sidebar preference is gone
with the collapse; appearance is the only shell preference left.

## Decisions

- No merge of the shell branch until Jonas has tested it himself.
- Cape's `AppShell` over our own frame: full-width header, fixed sidebar beneath it, drawer
  below 64rem. Accepted consequences: no collapse.
- The sidebar gets Cape's lightest neutral in light mode, set in `resources/css/app.css`: Cape's
  `AppShell` gives it no surface of its own, and plain white was rejected. Dark mode is unchanged.
- Navigation icons reach Cape's `NavTree` as definitions read from the server's icon markup, keyed
  by page address; the current entry uses Cape's neutral highlight with a primary-coloured icon.
- Cape's default look and radii; data tables keep the smaller radii — recorded in
  `.ai/guidelines/app.md` (Look).
- `blade-ui-kit/blade-heroicons` is a direct dependency now: it came in through islands-search
  before, and the shell's icon markup and the search hits still need it.
- `VerticalTabs` on App Settings stays the page's own component; Cape has no vertical tabs.

## Open

Nothing.
