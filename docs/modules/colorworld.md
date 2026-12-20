# Color World Store

`classic-lotgd/colorworld.php` · **Category:** Village · **Version:** 5.2 · **Author:** DaveS
**Requires:** None (allprefseditor for the admin page)
**Source:** colorworld.zip from dragonprime-reborn.ca

## Summary
A village shop where veteran players can recolour their name and, later, their title, once per dragon kill by default, with a fee that grows with dragon kills.

## What it does
- **Village** (market nav in `colorshoploc`): shown to players with at least `dkenter` dragon kills (default 10).
- **Name colour**: pick one of 17 colours (Navy, Blue, Bright Aqua, Aqua, Green, Forest, Yellow, Gold, Orange, Bright Red, Red, Bright Purple, Purple, White, Black, Brown). The name's existing colour codes are stripped and the chosen colour applied to the whole base name. Allowed once per dragon kill if `perdkname` is on.
- **Title colour**: same, for players with `dkenter` + `dktitle` dragon kills (default 35). Once per dragon kill if `perdktitle` is on.
- **Fees**: from `dkncharge` DKs (default 25) a name change costs `dkncost1` gold and `dkncost2` gems for every `dkncostx` DKs beyond that (default 100 gold + 1 gem per 10 DKs). Titles likewise from `dktcharge` (30) at `dktcost1`/`dktcost2` (200 gold + 1 gem) per `dktcostx` (10) DKs.
- Dragon kill resets the "changed this DK" flags.
- **Admin**: with the Allprefs Editor installed, superusers (Edit Users) can edit a player's Color World flags from that editor.

## Settings
| Setting | Description | Default |
|---|---|---|
| colorshoploc | Where the shop appears | main village |
| storename | Store name | Color Shop (coloured) |
| owner | Store owner | Douglas |
| dkenter | DKs needed to enter and change name colour | 10 |
| perdkname | Name colour once per DK | 1 |
| dkncharge | Start charging for name colour after DKs | 25 |
| dkncost1 | Gold per x DKs for name colour | 100 |
| dkncost2 | Gems per x DKs for name colour | 1 |
| dkncostx | x = DKs between price increases (name) | 10 |
| dktitle | Extra DKs (beyond dkenter) to change title colour | 25 |
| perdktitle | Title colour once per DK | 1 |
| dktcharge | Start charging for title colour after DKs | 30 |
| dktcost1 | Gold per x DKs for title colour | 200 |
| dktcost2 | Gems per x DKs for title colour | 1 |
| dktcostx | x = DKs between price increases (title) | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allprefs | Serialized: `first` (has visited), `namecolordk`, `titlecolordk` | empty |

## Hooks
- `village`: shop nav.
- `dragonkill`: resets the per-DK flags.
- `allprefs`, `allprefnavs`: link from the Allprefs Editor.
- `changesetting`: follows a village rename.
- `newday`: registered, does nothing.

## Database & files
None. Run code in `modules/colorworld/colorworld.php` (duplicate in `modules/colorworld/colorworld/`).

## Notes
- The dragon-kill hook clears `nametitledk` instead of `titlecolordk`, so with `perdktitle` on a player can change their title colour only once ever.
- Name changes go through core `change_player_name`, so custom (bought) names keep their structure; the shop warns there are no refunds.
- The admin save path (`op=superuser` without `subop=edit`) does not check superuser flags; it relies on the Allprefs Editor nav.
- Settings `dkboth`/`perdkboth` are read but not defined (leftover).
