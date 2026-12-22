# Mount Naming

`classic-lotgd/mountname.php` · **Category:** Lodge · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** None
**Source:** mountname.zip from dragonprime-reborn.ca

## Summary
A Hunter's Lodge donation-point perk that lets players give their mount a personal name, shown in the stats bar and in bios (e.g. "Thunder the Pony").

## Resurrection compatibility
**Not planned for conversion.** I chose not to convert this Lodge mount-naming perk.

## What it does
- In the Lodge, players with a mount and enough unspent donation points see "Name your Mount (X Points)". The first naming costs `forecost` points, later renames `aftercost`.
- The player types a name of up to `maxchars` characters (colour codes allowed and counted). On success the points are spent.
- The name is shown as "<name> the <mount type>" in the "Equipment Info" line of the character stats and in the mount line of bios.
- The Lodge's points description lists the perk and its costs.

## Settings
| Setting | Description | Default |
|---|---|---|
| forecost | Cost of the initial mount name | 200 |
| aftercost | Cost of each later change | 50 |
| maxchars | Maximum characters | 25 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| initial | Has the initial mount name been purchased | 0 |
| name | The mount's name | (blank) |

## Hooks
- `lodge` – purchase link.
- `pointsdesc` – perk description in the Lodge.
- `bio-mount` – prefixes the name in bios.
- `charstats` – replaces the Equipment Info stat line.

## Database & files
Reads the `mounts` table for the mount's name on every stats render.

## Notes
- Available points are only checked when the Lodge link is shown; the write page deducts the cost without re-checking, and its form target stays an allowed nav after a successful rename, so re-submitting the form spends points again and can push spent points above donated points.
- In `bio-mount` the check uses the viewer's `hashorse` instead of the bio owner's, so whether the name shows depends on whether the viewer owns a mount.
- The name is kept when the player changes or loses their mount.
- The typed name is echoed into the form's `value='...'` attribute unescaped (only affects the player themselves).
- `charstats` builds SQL with the mount id from the session; safe because it is numeric.
