# Git Management

`classic-lotgd/git.php` · **Category:** Administrative · **Version:** 0.2.1 · **Author:** Stephen Kise
**Requires:** changelog 0.1.0
**Source:** lotgd-archivist/lotbd-modules (src)

## Summary
For servers whose game folder is a git checkout: adds a "Pull LotGD Source" button to the Superuser Grotto and posts the latest core and modules commit messages to the changelog. Hard-wired to the author's GitHub repositories.

## Resurrection compatibility
**Not planned for conversion.** The game's own update check and compatible module list already cover it.

## What it does
- Grotto (module managers only): "Pull LotGD Source" under Mechanics, which reloads the Grotto with `git=pull` and runs `git pull` in the game directory.
- On every Grotto visit by a module manager it runs `git log -1` in the game folder and in `modules/`, and if the latest commit differs from the stored one, saves it and writes the commit body plus a link to `github.com/stephenKise/Legend-of-the-Green-Dragon` (core) or `github.com/stephenKise/xythen-modules` (modules) to the game log under the changelog category.

## Settings
| Setting | Description | Default |
|---|---|---|
| core | Recent status of the core (view only) | |
| modules | Recent status of the modules (view only) | |

## Player preferences
None.

## Hooks
- `superuser`: pull button, git pull, commit logging.

## Database & files
Writes to the `gamelog` table via `gamelog()`. Runs `git` through `shell_exec()`, which must be enabled and the web server user must be allowed to update the checkout.

## Notes
- The commit links point to the original author's repositories; change them for your own.
- `gamelog()` is called without `require_once('lib/gamelog.php')`; it works only if the core or another module has already loaded that file.
- `git pull` output is discarded, so failures are silent. The pull is protected by the SU_MANAGE_MODULES check and by the navigation links.
