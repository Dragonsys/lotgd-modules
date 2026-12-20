# Title Change

`classic-lotgd/titlechange2.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Billie Kennedy based off of module by JT Traub
**Requires:** None (in practice the core `titlechange` module, see Notes)
**Source:** titlechange2.zip from dragonprime-reborn.ca

## Summary
A free variant of the core title-change module that lets players set a custom title from the village once they have a set number of dragon kills. As shipped its form posts to the other `titlechange` module, so it is not self-contained.

## Resurrection compatibility
**Not planned for conversion.** A free village copy of `titlechange` whose form posts to `titlechange`.

## What it does
- Adds **Customize Title** under "Other" in the village for players with at least `dk` dragon kills (default 0, so everyone).
- The page shows the current title and a 25-character input. Preview strips `` `b ``/`` `i `` if disallowed, removes `` `c ``, `` `H ``, `` `w `` codes and sanitizes HTML; an empty title is allowed if `blank` is on.
- Confirming sets `ctitle`, rebuilds the name and posts a news line. There is no cost.

## Settings
| Setting | Description | Default |
|---|---|---|
| bold | Allow bold | 1 |
| italics | Allow italics | 1 |
| blank | Allow blank titles | 1 |
| dk | Dragon kills needed before the user can choose a title | 0 |

## Player preferences
None.

## Hooks
- `village` – Customize Title link.

## Database & files
None.

## Notes
- Bug: the form action, preview links, confirm link and error redirect all point to `runmodule.php?module=titlechange`, not `titlechange2`. Only the first page belongs to this module; the rest runs the core `titlechange` module (with its cost/rules) if it is installed, and fails otherwise.
- The 25-character limit is only the HTML `maxlength`; the server side does not enforce it.
