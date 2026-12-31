---
id: app-shell
created: 2026-12-07
tags: [shell, navigation, panels, search]
---

# App shell

## What is it for?

The shell is the frame around every signed-in view. It gives each page the same toolbar,
navigation and behaviour, so a new feature only has to describe itself — its title, icon,
group and what it shows — and appears in the right places without further wiring. It is
built by us, so its look and behaviour are ours to change.

## How does it work?

### The frame

The frame is the UI package's own app frame in its default look. A header runs across the
full width: the app's mark and name on the left, the search in the middle, the notification
bell and the user menu on the right. Beneath it the sidebar sits on the left at a fixed
width, the page content beside it. In light mode the sidebar stands on a very light grey,
header and content on white. The page scrolls naturally; header and sidebar stay in view.

The sidebar carries only Dashboard and Modules, each with its page's icon, under one "Menu"
heading. The current entry stands on grey with its icon in the primary colour. Anything else
is pinned only on request. It cannot be collapsed. Below 1024 px it becomes a
drawer, opened from a menu button in the header and closed again when a page is chosen.

Moving between pages keeps the frame in place — only the content changes.

### Pages

Every signed-in view is a page that states its title, icon, and optionally a catalog group,
a parent page, a required permission and a place in the sidebar. From that one statement
follow its address, its entry in the Modules catalog, its breadcrumb, its hit in the
search and its place in quick access. A page that names a group is listed in the catalog,
and opening it counts as a visit for quick access. A page someone may not open is neither
shown to them nor reachable by address.

Tools that live outside the shell, such as the Log Viewer, stay listed in the catalog with
their own permission and open as a full page.

### Panels

A panel is an address area with its own access rule, navigation, search sources and primary
colour, drawn by the same shell. There is one panel today, `admin` under `/admin`. Sign-in
is shared; each panel only checks its own access rule. Someone who is signed in but may not
enter a panel sees an "Access denied" page with a way to sign out, and no navigation.

### Search

The search field in the header finds pages and whatever else the panel's search sources
offer. Clicking it, or pressing `Ctrl K` or `⌘K` anywhere, opens the search as a window.
Results are grouped by source, can be walked with the arrow keys and opened with Enter;
recent searches are remembered per person on that device. Escape closes the window.

### User menu and appearance

The avatar on the right opens the user menu: name and e-mail, the account page, the
appearance and sign-out. Appearance is light, dark or following the system; it is stored
per user and applied before the page is drawn, so there is no flash of the wrong theme.

### Messages and errors

A confirmation or failure the server reports appears as a tinted block at the top of the
content, never as a toast. Pages that do not exist, are forbidden, or fail are shown inside
the frame with a way back. When a session has run out, the person lands on the sign-in page
and returns to where they were after signing in.

### Unsaved changes

Leaving a page whose form has been changed but not saved asks first: keep editing or
discard. This covers moving to another page inside the app as well as closing or reloading
the tab. Saving never asks.

### Wording

The shell itself carries no text. Every label it shows comes from the app, so it can be
translated and so the shell can later move into a shared package unchanged.

## Examples

- A new page states the group "Administration" and the parent "Modules". Without further
  work it appears on the Modules page under Administration, shows "Modules › its title"
  above its heading, is found by the toolbar search and shows up in quick access once opened.
- Someone opens the app on a phone. The sidebar is hidden; the menu button in the header
  opens it as a drawer, and choosing Modules closes it again.
- A disabled account that is still signed in opens `/admin/users`: it sees "Access denied"
  and a sign-out button, no sidebar and no search.
- Typing "sys" into the search lists App Settings and Log Viewer, because both belong to
  the System group.
