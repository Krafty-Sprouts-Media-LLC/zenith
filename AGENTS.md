# Zenith: agent notes

A Teme theme package (`krafty-sprouts/zenith`, code `zenith`). The workshop's rules are in `../../AGENTS.md`.

One large story, then a simple list. The look comes from static prototypes, listed in `SOURCE.md`; they are reference only and are not in this repository.

## Where things are

| Path | What |
|---|---|
| `teme-theme.json` | The manifest: version, colours, fonts, menus, regions, settings |
| `views/templates/` | One file for each kind of page |
| `views/partials/` | The pieces. Each opens with a comment saying what it is given. `card` draws a story in all its sizes, `feed` a list with the sidebar |
| `assets/css/theme.css` | The stylesheet's source, in `@layer teme.theme` |
| `public/build/` | What `node build.mjs` writes. Committed, never edited by hand |
| `public/fonts/` | Outfit and Nunito, with their licences |
| `lang/` | The words Teme doesn't translate itself. A new word goes in all four files |
| `tests/` | The checks below. They never ship |

## Rules

1. **Only this folder.** Never edit another package or Teme itself.
2. **Only what Teme gives a theme:** the view data and `<x-teme::…>` components in `docs/reference/theme.md`. Never `App\…`; `tests/browser/preview.php` is the one exception, and it never ships.
3. **No Tailwind, no Alpine, no script.** The narrow menu is a `<details>`.
4. **Every colour is a token in `teme-theme.json`,** light and dark. The stylesheet names none.
5. **Every printed word goes through `__()`.**
6. **Never commit a site's articles, people or pictures.** The screenshots use made-up stories and drawn pictures.
7. **Every change that isn't documentation is a new version:** `teme-theme.json` and a `CHANGELOG.md` heading dated `dd/mm/yyyy`.
8. **A release waits for the owner's yes.** Pushing a version tag is the release. Never move or delete a tag.

A badge's colour comes from its category's name (`partials/kicker`), so it needs no setting and stays the same on every page. Two categories may share one of the four colours.

## Check

```bash
node build.mjs            # after any change to the stylesheet
node tests/version.mjs    # one version, its changelog, the size budget
```

From `balafama/`: `TEME_THEME_PATHS=workshop/themes/zenith php artisan teme:theme:check zenith`.

Then every kind of page, with balafama's content and nothing saved to it. Start the preview, and stop it when done:

```bash
TEME_ROOT=C:/Users/kings/Herd/balafama php -S 127.0.0.1:8196 tests/browser/preview.php
node tests/browser/sweep.mjs            # every page, four widths, light and dark
node tests/browser/screenshots.mjs      # screenshots/ and icon.png again, when the look changes
```

Look at the changed pages yourself too: the sweep can't see ugly.
