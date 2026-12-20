# GM Comments for Players

`classic-lotgd/gm_rp_talk.php` · **Category:** Commentary · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None declared (needs the Shinobi Legends `gmcommentarea` commentary hook)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Lets players use "game master" style comments in role-play fight chat sections. It only works with Shinobi Legends' modified commentary code, which fires the `gmcommentarea` hook.

## Resurrection compatibility
**Not planned for conversion.** It needs Shinobi Legends commentary code.

## What it does
- When the commentary system asks whether GM comments are allowed in a section, it answers yes for any section whose name starts with `fzone-`.
- Everything else (an older rule for `fightingzone-` sections and a tooltip script under a `noclueyet` case) is commented out or dead.

## Settings
None.

## Player preferences
None.

## Hooks
- `gmcommentarea`: sets `allow_gm` for `fzone-` sections. This hook is not in core; in this repo only `rp_chatcommands` documents how it is called.

## Database & files
None.

## Notes
- The `fightingzone` module in this collection uses sections named `fightingzone-N`, not `fzone-N`, so the active rule does not match it.
- The `noclueyet` case is never hooked and refers to an undefined `$row`.
