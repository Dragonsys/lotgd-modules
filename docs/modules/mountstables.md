# Mount Stable Spots

`classic-lotgd/mountstables.php` · **Category:** Mounts · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None (uses mountname and prizemount if active)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Lets players keep several mounts by parking them in stable spots and swapping between them, with a daily swap limit.

## What it does
- **Stables page**: shows how many of the `stablecount` spots (default 20) are free.
  - "Stable your <mount>" parks the current mount: its id and custom name (from mountname) go into a spot, and the player is left without a mount and without the mount buff.
  - "Swap to <name>" for each parked mount. This puts the current mount (if any) into a spot, even past the limit, and takes the chosen one out. Swaps are limited to `dailylimit` per day (default 5); after that the swap navs are greyed out.
  - Prize mounts (from the prizemount module) cannot be stabled.
  - When `givebuff` is off (default), a note says mounts come out without a fresh buff.
- When `givebuff` is on, taking a mount out applies a fresh mount buff, which the settings warn can be abused as a free buff refresh.
- New day: resets the swap counter.

## Settings
| Setting | Description | Default |
|---|---|---|
| stablecount | How many spots does he grant | 20 |
| givebuff | Issue a fresh buff (potential abuse) on mount switch from stables? | No |
| dailylimit | How many switches per day are fine? | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| initial | Has initial mount name been purchased (unused) | No |
| name | User's mount's name (unused) | (empty) |
| dailylimitused | How often swapped today | (empty) |

## Hooks
- `newday`: resets `dailylimitused`.
- `stables-nav`: spot count, stable and swap navs.
- `stables-desc`: registered, but there is no handler for it.

## Database & files
- Creates table `mountstables` (id, acctid, mountid, mountname, stabledate). It is not dropped on uninstall.
- Reads the core `mounts` table; sets the mountname module's `name` pref.

## Notes
- The swap confirmation page shows the name of the most recently stabled mount (first row of the list) instead of the chosen one. The swap itself uses the correct id.
- `mountstables_makeCurrentMount()` looks the spot up by id without an `acctid` check. Spot ids only come from the player's own swap navs, so forced navigation keeps this safe.
- With `givebuff` on, the code builds a buff with the mount schema but then applies the unmodified one. It also writes the mountname pref even when mountname is inactive.
- The daily limit is only enforced by hiding the nav; `swap_yes` does not re-check it.
- `stable_yes` removes the current mount twice (harmless). The function's `$ret` and `$mountid` debug values are undefined.
