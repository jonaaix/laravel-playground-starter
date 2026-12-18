# Cape blocks

## Goal

The screens Cape ships a block for start from that block: the sign-in area from the Sign-in
block, the Users list from the List view block, the other views follow the blocks' width rule.
Finished when every auth page sits in the block's panel with the patterned artwork beside it,
the Users list switches to cards on narrow screens, the Account page takes its width from
`useViewWidth()`, and tests and the browser check pass.

## Milestones

- [x] Design the sign-in screen with the artwork (`.ai/project/designs/2026-12-07_chat-ffa47c7e.fig`)
- [x] Auth frame: the block's panel and the patterned artwork in `AuthShell`
- [x] Sign-in and two-factor on the copied `SignInPanel`
- [x] Register, forgot, reset and confirm password in the same panel look
- [x] Users list: cards on narrow screens as in the List view block
- [x] Account page width from `useViewWidth()`
- [x] Tests green, browser check light, dark and mobile

## State

All milestones are built and checked in the browser (light, dark, 402 px). The Users list remembers its view mode per user (`mode` preference) and switches to cards by itself on narrow screens until someone picks a mode. The two-factor step was not checked in the browser, because no account in the preview has two-factor turned on.

## Decisions

- Scope by Jonas (21a, 22b, 23a): the whole auth area gets the panel, the sign-in shows the
  artwork beside it, the other pages are aligned in the same step.
- The block's frame (panel, top highlight, artwork) lives in `AuthShell`, so every auth page
  shares it and it stays in place between them; the copied `SignInPanel` keeps only the form
  column with its two steps.
- The artwork is an Unsplash photo Jonas chose (`resources/images/auth/sign-in.webp`, 2400 px
  WebP), shown as cover with the crop on its iridescent right part; light mode shows it inverted with the
  hues turned back by 180°, so the blue stays blue. The app hands it to the shell through
  `installShell({ brand: { logo, artwork } })`, so the shell carries no content of its own;
  without an artwork the panel shrinks to the form, without a logo `BrandMark` falls back to a
  square in the primary colour. The logo is the Laravel mark (Jonas, 25c), the app is named
  "Laravel Starter" (`APP_NAME`). Rejected before it: a hexagon pattern (cheap) and generated
  data fields (`.ai/project/artifacts/2026-12-19_auth-artwork-*.html`).
- Form pages pass their own `baseWidth` to `useViewWidth()` instead of the list width of
  1536 px, which stretched every field across the screen: Account 768 px, App Settings 992 px
  (the same 768 px form beside its tab column).

## Open

Nothing.
