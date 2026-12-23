# Visit a foe

`classic-lotgd/jailvisit.php` · **Category:** Jail · **Version:** 20050426 · **Author:** Sixf00t4 - from Sichae's Estate Break-in
**Requires:** jail 20050310
**Source:** jailvisit.zip from dragonprime-reborn.ca

## Summary
Adds PvP inside the jail: players can attack sleeping characters who are in jail, optionally having to beat the sheriff first or afterwards. Needs Sixf00t4's jail module.

## Resurrection compatibility
**Not planned for conversion.** It adds PvP against sleeping prisoners and needs `jail`, which is not planned.

## What it does
- Adds "Visit a foe" to the jail (via the `sheriff-jail` hook). Requires at least one PvP fight left (`playerfights`); otherwise visiting hours are over.
- The target list is built from players whose `jail` module `playerloc` pref is set, using core's PvP rules (age > `pvpday` or DK/PK/exp > `pvpminexp`, level from yours -1 to +2, alive, logged out). Attacking uses a PvP fight and core `pvpvictory`/`pvpdefeat`, with a news line.
- **Sheriff** (when `sheriff` is on): with `sheriffchance`% odds (strictly `rand(1,100) < chance`), the sheriff must be fought either before the list (`whensheriff` = Before) or after a PvP win (After). The sheriff is the player's level +5, with attack/defense/max HP equal to the player's stats times `atk`/`def`/`hp`. No fleeing from the sheriff.
  - Beating him: news line; with "Before" the player gets to the list, with "After" the player is sent to the village.
  - Losing: if `jailloss` is on, the player is put in jail (`injail`) with 1 HP; otherwise loses 10% experience and is sent to the Shades.
- Mounts are suspended (`allowinpvp`) during the fight.
- Changes the PvP count text for the jail location ("people sleeping in the jail").

## Settings
| Setting | Description | Default |
|---|---|---|
| aliaff | Is alignment affected by visiting | 1 |
| alatk | Alignment is decreased by this much after attacking | 5 |
| sheriff | Does the sheriff protect the jailed? | 1 |
| whensheriff | Does the sheriff attack after or before PvP? (1 After, 2 Before) | (none; 1 if unset) |
| sheriffchance | Chance player will be attacked by sheriff | 100 |
| atk | Multiplier of attacker's attack for sheriff's attack | 1.7 |
| def | Multiplier of attacker's defense for sheriff's defense | 1.7 |
| hp | Multiplier of attacker's max HP for sheriff's hitpoints | 2 |
| jailloss | Player goes to jail if losing to sheriff rather than death | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| sfight | Is user fighting the sheriff | 0 |

## Hooks
- `sheriff-jail` – "Visit a foe" nav in the jail.
- `pvpcount` – custom "people sleeping in the jail" text.

## Database & files
Reads `accounts`, `clans` and `module_userprefs` (jail's `playerloc`). Uses the jail module's `sheriffname` setting and `injail` pref.

## Notes
- The alignment penalty reads `alatk` with `get_module_pref` instead of `get_module_setting`, so it is always empty and no alignment is lost. `align()` is also called without including the alignment module's function file.
- `whensheriff` has no default (the enum string lacks `|value`), so until an admin saves settings neither "Before" nor "After" branch fires and the sheriff never appears.
- With "Before" and a failed sheriff roll, no list nav is offered (only "Back to the jail"); the list is unreachable that visit. Note `sheriffchance` 100 still fails 1% of the time because of `<`.
- With `jailloss` off, a sheriff defeat only removes 10% experience and links to the Shades; it does not set the player dead, and the debuglog says "all gold" though no gold is taken.
- The `pvpcount` check compares against "`7The Jail" while the module elsewhere uses "`7The jail"; whether it matches depends on the jail module's location string.
- The file requires `common.php` and several core libs at load time, which is unusual for a module but harmless.
