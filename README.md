# Sterling Properties

WordPress themes and static HTML previews for Sterling Properties and its sub-brands, built by [Brudda's Industries](https://bruddaindustries.com).

## Repo Structure

```
Sterling Properties/
├── sterling-properties/
│   ├── theme/sterling-properties/   ← Base WordPress theme
│   └── elementor-kit/               ← Elementor JSON templates
│
├── rivergate-bordentown/
│   ├── theme/rivergate-bordentown/  ← Property #1 theme (live)
│   ├── preview-1/                   ← Multi-page static preview (Vercel)
│   └── preview/                     ← Earlier preview iteration
│
├── bellclair-montclair/
│   ├── theme/bellclair-montclair/   ← Property #2 theme (live) — the fork base for new properties
│   ├── preview/                     ← Static client preview (Vercel)
│   └── vercel.json                  ← Vercel project root is this folder
│
├── riverbend-florhampark/
│   ├── theme/riverbend-florhampark/ ← Property #3 — WordPress theme (forked from Bellclair), live
│   ├── preview/                     ← Static client preview (Vercel)
│   └── vercel.json                  ← Vercel project root is this folder
│
├── arden-franklin/
│   ├── theme/arden-franklin/        ← Property #4 — WordPress theme for the coming-soon splash (forked from Riverbend 1.0.3)
│   ├── preview/                     ← Coming-soon splash page (Vercel)
│   └── vercel.json                  ← Vercel project root is this folder
│
└── lafayette-morristown/
    ├── theme/lafayette-morristown/  ← Property #5 — assets only so far (global.css, photos, logos); no WordPress theme yet
    ├── preview/                     ← Static client preview (forked from Riverbend's)
    └── vercel.json                  ← Vercel project root is this folder
```

## Sites

| Site | Theme | Status |
|------|-------|--------|
| Sterling Properties | `sterling-properties` | Legacy, inactive |
| Rivergate Bordentown | `rivergate-bordentown` | Live — rivergatenj.com |
| Bellclair at Montclair | `bellclair-montclair` | Live — bellclair.com |
| Riverbend at Florham Park | `riverbend-florhampark` | Live — riverbendatflorhampark.com |
| The Arden | `arden-franklin` | Live — theardennj.com (coming-soon splash); full site due end of December |
| Lafayette Court | `lafayette-morristown` | Static preview — lafayette-morristown-preview.vercel.app; domain lafayettecourtnj.com |

## Quick Links

- [Local dev setup](SETUP.md)
- [Adding a new property](CONTRIBUTING.md)
```

## Tech Stack

- **WordPress Multisite** — CMS (one network, `rivergate-bordentown` is the base theme)
- **Native block editor (Gutenberg)** — pages built from custom dynamic blocks + block patterns ([architecture](CLAUDE.md#block-editor-architecture--how-every-page-is-built)); no Elementor
- **Custom PHP themes** — minimal shells; design lives in blocks/patterns + CSS tokens
- **CSS custom properties** — All design tokens in `assets/css/global.css`
- **Static HTML previews** — Client-facing previews hosted on Vercel
