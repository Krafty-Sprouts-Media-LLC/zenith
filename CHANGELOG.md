# Changelog

All notable changes to this theme are documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and versioning follows [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [0.4.0] - 27/12/2026

The first release with every kind of page.

### Added

- Articles: the picture beside the title, the writers with their pictures or initials, a share button, tags, an author box, related stories and comments.
- Pages for categories, tags, dates, writers, search, plain pages, password-protected items, later pages of comments, comment replies, errors and addresses with nothing at them.
- A soft colour for every category, picked from its name, on its badge and on top of its page.
- The Outfit and Nunito fonts, served from the site itself.
- Places for the site's own content: beside articles and lists, after the article, and two ad places.
- Settings: colour scheme, the site's brand colour, the featured image's place, and what an article shows.
- The site's logo in the header, search suggestions, menus with sub-items, and a light, dark or system switch in the footer.
- Spanish, French, German and Brazilian Portuguese.

### Changed

- The lead story runs across the front page, and the list takes the whole width when nothing is beside it.
- Zenith now needs Teme 1.23 or later. It runs on Teme 2, 3 and 4 too.

### Fixed

- Links to a story's writer and category can be clicked in the list.

## [0.3.1] - 23/11/2026

### Changed

- Composer package renamed to `krafty-sprouts/zenith` (same vendor as the other Krafty Sprouts packages).

## [0.3.0] - 22/11/2026

### Added

- `latest` template: simple list feed (lead, featured, then the rest) with thumb + title rows.
- Partials: `card`, `kicker`, `byline`, `pagination`.

## [0.2.1] - 22/11/2026

### Fixed

- Prose tables: borders, padding, header background, and horizontal scroll (border uses a stronger contrast mix so cells are visible on white).
- Prose lists: restore bullets/numbers (nav-only `list-style: none`).
- Built CSS filename includes the version so browsers drop a stale `theme.css`.

## [0.2.0] - 22/11/2026

### Added

- Layout shell: `layouts/base`, header, footer, search form (no JavaScript; narrow nav via `<details>`).
- Stylesheet in `@layer teme.theme` with committed Vite-style `public/build`.
- Footer navigation slot.

## [0.1.0] - 22/11/2026

### Added

- Package foundation: `teme-theme.json` (v0.1.0), Composer package `kraftysprouts/zenith`, licence, agent and human docs.
- Floor templates: `index` and `single` (enough for `teme:theme:check` and a readable site before the skin lands).
- Brand tokens (indigo accent, Outfit/Nunito stacks) in the manifest for later CSS work.
- Description kept plain: a simple list-shaped theme.
