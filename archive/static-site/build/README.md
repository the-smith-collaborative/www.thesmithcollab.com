# thesmithcollab.com — CSS build

## What this is

Source styles live in `assets/css/` as modular files connected by native
CSS `@import` (see `assets/css/main.css`). This build step resolves that
import graph and produces one bundled, minified file at
`dist/styles.min.css` — what actually gets linked in production. Native
`@import` is render-blocking and serial in the browser, so
`assets/css/main.css` itself should never be linked directly on a live
page.

## Architecture: tokens → theme → components

```
assets/css/
  tokens/       raw values only — no selectors that do visual work
    typography.css   font families, fluid type scale, .h1–.h6/.body/.caption utility classes
    color.css        brand palette + status hues (raw hex, no surface logic)
    spacing.css       4px-based spacing scale, --radius
    state.css         focus ring, disabled, interactive-border tokens
    motion.css        duration/easing tokens + global prefers-reduced-motion override
  theme/
    surfaces.css      .surface / .surface-charcoal / .surface-blush / .surface-crimson —
                       reads color.css tokens, doesn't define new colors
  components/         one file per UI component — reads tokens + theme
    buttons.css
    form-fields.css   text input, textarea, select, checkbox, radio, segmented control
    toggle-switch.css
    tags.css
    tabs.css          pairs with assets/js/components/tabs.js
    overlay-scrim.css pairs with assets/js/components/overlay-scrim.js
    cards.css         Panel + Card — Panel's CTA depends on buttons.css
    accordion.css
  main.css            the @import entry point — order matters, see its own header comment

assets/js/components/
  tabs.js             roving-tabindex, arrow-key tab switching
  overlay-scrim.js     focus trap, Escape/scrim-click close, inert background
```

Import order in `main.css` follows the dependency chain: tokens first
(nothing depends on anything else in this layer), then theme (reads
color tokens), then components (read tokens and theme, and in Cards'
case, Buttons directly — Panel's CTA is a `.btn`).

## Commands

```
npm install
npm run build:css     # one-time production build -> dist/styles.min.css
npm run watch:css      # rebuilds on file change, for local development
npm start / npm run dev   # live-server preview at :8080 (unrelated to the CSS build)
```

## Adding a new token module

1. Create the file under `assets/css/tokens/` (or `theme/` if it's
   surface/context-scoped rather than a raw token set, or `components/`
   if it's a UI component).
2. Add an `@import` line for it in `assets/css/main.css`, in dependency
   order — anything that reads another module's custom properties must
   be imported after what it depends on.
3. Run `npm run build:css` to confirm it resolves cleanly.

## Relationship to the standalone component demo files

`assets/design instructions/first Built/smith-collaborative-*.html`
(plus `toggle-switch-component.html`) are self-contained, single-file
demos for education/reference — each one re-declares its own copy of
the tokens it needs rather than importing from `assets/css/`, so they
work standalone with no build step. They are documentation and design
rationale, not the production stylesheet. **They are not auto-synced**
with `assets/css/components/` — if a value changes in the real
components, it needs to be carried over to the matching demo file by
hand, or the two will drift. Each canonical component file's header
comment names its matching demo file and states this explicitly.

`index-theme-test.html` (repo root) is a side-by-side preview of the
current coming-soon page (`index.html`) restyled with the real token
system — it links the actual `dist/styles.min.css`, not a local token
copy. It is a test page, not wired into production; `index.html` and
`assets/css/styles.css` are the live site and are intentionally
untouched by this token system so far, since their markup uses a
different class vocabulary than the component library.

## Accessibility notes worth knowing before changing tokens

- `--color-slate` (`#8C8983`) is 3.49:1 against white — passes the 3:1
  WCAG minimum for non-text UI (icons, borders) but fails the 4.5:1
  minimum for body text. It's used for icons/dots/borders throughout;
  anywhere text needs a muted gray, the components use `#5B5854`
  (7.07:1) instead. Don't reach for `--color-slate` as a text color.
- `--color-crimson` never carries text — every component that could
  put a label on or in Crimson uses `--color-deep-red` for the text
  instead (Crimson only clears 4.23:1 against white, under the 4.5:1
  text minimum; Deep-Red clears 6.33:1).
- Focus ring opacities (`--focus-ring`, `-strong`, `-danger` in
  `tokens/state.css`) are calibrated to clear the WCAG 2.4.11 3:1
  non-text contrast minimum against the surfaces they land on — see
  that file's header comment for the actual numbers. Don't lower them
  without re-running the math.
