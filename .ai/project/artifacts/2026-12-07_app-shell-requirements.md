# App Shell on Inertia — Requirements

Replaces the Filament panel with a self-built Vue app shell served through Inertia.
Status: built 2026-12-07, except the C-items other than C-99a. Priorities: **M** must (parity or foundation),
**S** should (modern baseline), **C** could (optional, needs a decision).

## 1. What Filament does for us today

Everything in this table has to exist again, or be dropped on purpose.

| # | Filament feature in use | Where | Replacement |
| --- | --- | --- | --- |
| F1 | Panel layout: sidebar, topbar, user menu, page title, dark mode switch | `AdminPanelProvider` | Shell components (section 3) |
| F2 | Sign-in, with the registration hint hidden when registration is off | `App\Filament\Auth\Login` | Auth pages (section 4) |
| F3 | Registration, switchable through the `registration_enabled` setting | `App\Filament\Auth\Register` | Auth pages |
| F4 | Password reset: request link, mail, set new password | `->passwordReset()` | Auth pages |
| F5 | Profile: name, e-mail, password | `->profile()` | Account pages (section 5) |
| F6 | Two-factor sign-in by authenticator app, with recovery codes | `->multiFactorAuthentication()` | Account + auth pages |
| F7 | Session guard: sign-in required, other sessions signed out on password change, `canAccessPanel` | panel middleware, `User` | Plain Laravel middleware + gate |
| F8 | Page registry: pages are discovered, carry label, icon, group, URL and route name | `IslandPage`, `ListedInModules`, `discoverPages` | Page registry (section 6) |
| F9 | Module catalog, quick access and visit tracking read that registry | `ModulesCatalogQuery`, `QuickAccessQuery`, `ModuleVisitRecorder` | Same services, new registry |
| F10 | Global search mounted in the topbar | `IslandsSearchPlugin` | Topbar search (section 3) |
| F11 | Island routes registered inside the panel | `LaravelIslandsPlugin` | Own route group |
| F12 | Heroicon enum and server-rendered icon markup | `Heroicon`, `MarkupIcon.vue` | Icon components (section 7) |
| F13 | Theme: Filament CSS, primary colour, `soft-filament` islands theme | `theme.css` | Own tokens (section 7) |
| F14 | Guest redirect, welcome page links, route names `filament.admin.*` | `bootstrap/app.php`, `welcome.blade.php` | New named routes |

Not in use, so no parity needed: resources, tables, forms, infolists, widgets, actions,
Filament notifications, database notifications, tenancy, SPA mode.

## 2. Foundation

- **M-01** Inertia 2 with Vue 3 serves every signed-in view; one root Blade template.
- **M-02** Persistent layout: sidebar, topbar and open overlays survive navigation without re-mounting.
- **M-03** The shell lives in its own folder with no import from feature code and none from the
  islands packages beyond their UI helpers, so it can move into the islands helpers later as a unit.
- **M-04** Shell components take every label as a prop; the app owns the strings.
- **M-05** Shared page data on every response: user, navigation, permissions, locale, theme, flash.
- **M-06** Feature views are plain Inertia pages. The four existing views (Dashboard, Modules,
  Users, App Settings) are rewritten as such and keep their behaviour, including the datagrid,
  view profiles and preferences. Island mounting, island routes and island controllers go;
  the UI helpers of the islands packages stay in use.
- **M-07** Filament and Livewire are removed from the project once the last page has moved;
  no leftover route, CSS import, trait or test.
- **M-08** Public, indexable pages stay Blade. Inertia server-side rendering is not required.
- **M-09** Asset pipeline keeps working on the online instance (watch build, live reload).
- **M-10** Project rules are rewritten to the new model: `IslandPage`, "Filament is the shell",
  "Inertia is not used" and the building-block list.
- **S-11** Page transitions give feedback: progress bar on slow visits, prefetch on hover intent.
- **S-12** Scroll position and view state (filters, tab, expanded row) restore on back navigation.
- **S-13** Unsaved-changes guard on navigation away from a dirty form.
- **S-14** Deferred props and skeletons in the target's shape for slow page data.

## 3. Shell

### Layout
- **M-20** Collapsible sidebar: full width, icon rail, hidden; state remembered per user.
- **M-21** Content sits on an inset surface beside the sidebar; the page scrolls naturally.
- **M-22** Full-width toolbar on top: brand left, search in the middle, notifications and user
  menu right. Breadcrumbs sit in the page header, not in the toolbar.
- **M-23** Page header component: title, optional description, one primary action, secondary
  actions in a menu, optional tabs.
- **M-24** Mobile: sidebar becomes a drawer, topbar stays, touch targets at control height.
- **M-25** Full-bleed and narrow content widths selectable per page (data tables versus settings).
- **M-26** Sidebar width follows the window: drawer (20rem) below 1024 px, 11rem with tighter
  padding up to 1919 px, 20rem from 1920 px, 4.5rem collapsed. Not adjustable by the user.
- **C-27** Secondary panel beside content (detail, filters) as a shell slot.

### Navigation
- **M-30** Sidebar carries Dashboard and Modules, as today; anything else only on request.
- **M-31** Active item, group headings, badges with counts, external-link marker.
- **M-32** Breadcrumbs built from the page registry, each crumb a link.
- **M-33** Entries the user may not open are not shown; the same rule guards the route.

### Search
- **M-40** Search field in the toolbar; `Ctrl K` / `⌘K` focuses it from anywhere.
- **M-41** Reads the existing search sources (`SearchSource`, `ModulesSearchSource`); results
  grouped by source, with icon, subtitle and keyboard selection.
- **C-42** Actions as results: toggle theme, sign out, open settings, create a record.

### User menu
- **M-50** Avatar with initials at the right end of the toolbar; the menu shows name and e-mail.
- **M-51** Links: account, appearance (light, dark, system), sign out.
- **M-52** Appearance stored per user, applied before first paint — no flash.

### Feedback
- **M-60** Flash messages from the server surface in one consistent place.
- **M-61** Error pages inside the shell for 403, 404, 419, 500 and 503, with a way back.
- **M-62** Session expiry: a clear prompt to sign in again, never a silent failure.
- **M-63** Confirmation dialog for irreversible actions, driven from one composable.
- **M-64** Notification centre in the toolbar: bell with unread count, list, mark as read,
  each entry a link to what it is about. Built on Laravel's database notifications.

## 4. Auth pages

- **M-70** Sign-in: e-mail, password, remember me, throttling with a readable wait message.
- **M-71** Registration, switchable by the `registration_enabled` setting; closed means 404 and
  no link on the sign-in page.
- **M-72** Forgot password and reset password, with mail.
- **M-73** Two-factor challenge after sign-in: authenticator code or recovery code.
- **M-74** Sign-out, and sign-out of other sessions on password change.
- **M-75** Guests are redirected to sign-in and returned to the page they asked for.
- **M-76** One auth layout: centred card, brand mark, light and dark.
- **M-77** Existing accounts keep working: passwords, and two-factor secrets already enrolled.
- **M-78** Auth logic runs on Laravel Fortify; every screen is our own.
- **S-79** Password confirmation before sensitive actions.

## 5. Account pages

- **M-85** Profile: name and e-mail.
- **M-86** Password change, current password required.
- **M-87** Two-factor: enable with QR code and confirmation code, show and regenerate recovery
  codes, disable.
- **M-88** Active sessions with device and last activity, sign out others.
- **C-89** Avatar upload, stored through `HasMediaDirectory`.
- **C-90** Delete own account.

## 6. Page registry

- **M-95** One declaration per page: route, title, icon, module group, required ability.
  Sidebar, module catalog, breadcrumbs, command palette and quick access all read it.
- **M-96** Tools outside the shell (Log Viewer, Horizon) stay listed with their gate.
- **M-97** Opening a listed page records a visit, as today.
- **M-98** The app stays under `/admin`; existing addresses keep working.
- **M-99** A module can register its pages without touching core files.
- **C-99a** The registry knows panels (path, navigation, access rule, primary colour), so a
  second panel can be added later without rebuilding the shell. Only `admin` is built.

## 7. Design language

- **M-100** Tokens for colour, radius, spacing, type and motion as CSS variables; light and dark.
- **M-101** Accents derived from one primary; neutral chrome in true gray; status colours fixed.
- **M-102** Heroicons only: shell-owned icons as Vue components, one per icon; the registry names icons by string.
- **M-103** Primitives come from the islands UI helpers (button, menu, modal, tooltip, tabs,
  badge, skeleton, …). The shell adds only what they lack: toolbar, sidebar, drawer, avatar,
  breadcrumb, alert, empty state, keyboard hint.
- **M-104** Control height 36 px, stacking order and motion timings as in the design system.
- **M-105** Accessible by keyboard throughout: focus rings, focus trap in overlays, skip link,
  ARIA roles, reduced-motion respected.
- **S-106** Visual direction of current product UIs: quiet neutral chrome, hairline borders
  instead of boxes, dense type scale, a toolbar that reads as part of the frame rather than
  a band laid over it, no gradients or heavy shadows.

## 8. Quality

- **M-110** Feature tests for every auth flow, the registry, access rules and redirects replace
  the tests under `tests/Feature/Filament`.
- **M-111** Every string translated in all locale files.
- **M-112** Shell renders its frame instantly; no layout shift when data arrives.
- **S-113** Browser checks at 1920×1080 and iPhone 16 Pro for the shell and each auth page.

## 9. Out of scope for this round

- Integration into the islands helper packages — follows once their rebuild has landed.
- New feature modules, tenancy, roles and permissions beyond the existing gate.
- Pinned and recent pages, keyboard shortcut sheet, passkeys, e-mail verification, density
  setting, language switch.
- Server-side rendering.
