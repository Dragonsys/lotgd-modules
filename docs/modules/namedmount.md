# Named Mounts

`classic-lotgd/namedmount.php` · **Category:** Lodge · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None

## Summary
A Hunter's Lodge item that lets donators give their mount a personal name, shown as "Name the Mountname".

## Resurrection compatibility
**Not planned for conversion.** I left the personal mount name item out.

## What it does
Adds "Name Your Mount (N points)" to the Lodge. The first naming costs `initialpoints` (default 300), later renames `extrapoints` (default 50). The player types a name (max 25 characters, comment colour codes allowed, trailing backticks removed), previews it and confirms. Points are deducted and the name is saved. Players without a mount are told they need one.

The name is shown everywhere the player's mount name appears (`Name the Pony`), in the stables and in the player's bio. The name stays with the player, so a new mount carries the old mount's name. It also lists its prices on the points description page.

## Settings
| Setting | Description | Default |
|---|---|---|
| initialpoints | Donator points for the first mount name | 300 |
| extrapoints | Donator points for later name changes | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| mountname | Name of mount (blank = default mount name) | (blank) |
| boughtbefore | Purchased a mount name in the past | 0 |

## Hooks
- `lodge` — adds the nav with the current price.
- `everyhit-loggedin`, `stable-mount` — rewrite the global `$playermount` name.
- `bio-mount` — rewrites the mount name shown in bios.
- `pointsdesc` — describes the cost on the points page.

## Database & files
None.

## Notes
- The preview name is written unescaped into a JavaScript string (`var startname = "..."`), so a name containing a double quote breaks the script on the player's own page.
- A purchase is logged with `debuglog`.
- There is no way for the player to clear the name back to default (blank names are not accepted).
