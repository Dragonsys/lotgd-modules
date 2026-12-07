# National Flags

`nationflag.php` · **Category:** Stat Display · **Version:** 1.0 · **Author:** Chris Vorndran, Idea: Robert

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
Players pick their nationality in their preferences from a drop-down built from the flag images in
`modules/nationflag/` (about 190 countries). On a player's bio page the flag and country name are shown, either in the
nav column under "Nationality" or in the bio stats as "Nationality: [flag] (Country)".

## Installing on Resurrection
1. Copy `nationflag.php` and the `nationflag/` folder into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'nationflag'` to `resurrection_bundled_modules()` and
   `'nationflag' => '1.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.
4. The web server must serve the `.jpg` files in `modules/nationflag/` (see Limits).

## Settings
| Setting | Description | Default |
|---|---|---|
| where | Where to display the flag (In Nav / Amongst Bio) | In Nav |

| Preference | Description | Default |
|---|---|---|
| user_nationality | What is your nationality? (one choice per flag file) | None |

## Changes from the original
- Added the entry guard; dropped the closing `?>`.
- Removed the `<br>` from the author text (author text is shown escaped).
- The flag folder is read with an absolute path (`__DIR__`) instead of `./modules/nationflag/`, so the list also builds
  when the module info is read from the command line (upgrade script).
- `closedir()` is only called when the folder opened (PHP 8: `closedir(false)` is a TypeError); a missing folder now
  gives just the "None" choice instead of killing the page.
- The flag list is sorted by name (it was in the folder's arbitrary order); file names containing `,` or `|` are
  skipped because they would break the enum declaration.
- The `acctid` from the hook is read with `?? 0`, and the pref is cast to string.
- The stored file name and the country label are escaped (and URL-encoded in the `src`) before they go into markup
  (doc Notes: raw pref in HTML). Added `alt=''` to the images.

## Limits on Resurrection
- **Images under `modules/`:** Resurrection's sample server rules (`docs/hosting/nginx.conf`, `apache.conf`,
  `htaccess`) refuse every request under `modules/`, so with those rules the flags show as broken images (the
  country name still shows). The host must allow image files under `modules/nationflag/` (e.g. an exception for
  `modules/nationflag/*.jpg`), or also copy the images to `assets/nationflag/` and change the two
  `./modules/nationflag/` `src` paths in the module to `./assets/nationflag/` (keep the copy in `modules/nationflag/`:
  the drop-down is built from that folder).
- The images are local, so the Content Security Policy (`img-src 'self'`) allows them.
- Any non-image file put in the folder still shows up as a nationality, as in the original.

## Original
The unconverted module and its documentation: [`modules/nationflag.php`](../../modules/nationflag.php),
[`modules/nationflag/`](../../modules/nationflag/), [`docs/modules/nationflag.md`](../../docs/modules/nationflag.md).
